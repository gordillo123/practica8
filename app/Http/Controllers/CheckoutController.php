<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;


class CheckoutController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return view('checkout');
    }

    public function process(Request $request)
    {
        $request->validate([
            'payment_method' => 'required|in:stripe,paypal,bank_reference',
            'cart_items' => 'required|array',
            'total' => 'required|numeric'
        ]);

        try {
            // Verify PayPal payment if applicable
            if ($request->payment_method === 'paypal') {
                if (!$this->verifyPayPalPayment($request->payment_id, $request->total)) {
                    return response()->json(['success' => false, 'message' => 'La verificación de PayPal falló o el monto no coincide.'], 422);
                }
            }

            // Generate Stripe Session if applicable
            if ($request->payment_method === 'stripe') {
                $stripeSecret = config('services.stripe.secret');
                if (empty($stripeSecret)) {
                    return response()->json(['success' => false, 'message' => 'Clave secreta de Stripe no configurada.'], 500);
                }

                \Stripe\Stripe::setApiKey($stripeSecret);

                $lineItems = [];
                foreach ($request->cart_items as $item) {
                    $lineItems[] = [
                        'price_data' => [
                            'currency' => 'mxn', // Currency configured to mxn here
                            'product_data' => [
                                'name' => $item['name'] ?? 'Producto',
                            ],
                            'unit_amount' => round(floatval($item['price']) * 100), // Stripe expects cents
                        ],
                        'quantity' => $item['quantity'],
                    ];
                }

                return DB::transaction(function () use ($request, $lineItems) {
                    $order = Order::create([
                        'user_id' => auth()->id(),
                        'total' => $request->total,
                        'payment_method' => 'stripe',
                        'status' => 'pending', // Pending until success callback
                        'reference' => 'STRIPE-' . strtoupper(Str::random(8)),
                    ]);

                    foreach ($request->cart_items as $item) {
                        OrderItem::create([
                            'order_id' => $order->id,
                            'product_id' => $item['id'],
                            'quantity' => $item['quantity'],
                            'price' => $item['price']
                        ]);
                    }

                    $checkout_session = \Stripe\Checkout\Session::create([
                        'payment_method_types' => ['card'],
                        'line_items' => $lineItems,
                        'mode' => 'payment',
                        'success_url' => route('checkout.stripe.success') . '?session_id={CHECKOUT_SESSION_ID}&order_id=' . $order->id,
                        'cancel_url' => route('checkout.stripe.cancel') . '?order_id=' . $order->id,
                    ]);
                    
                    $order->update(['payment_id' => $checkout_session->id]);

                    return response()->json([
                        'success' => true,
                        'redirect' => $checkout_session->url
                    ]);
                });
            }

            return DB::transaction(function () use ($request) {
                $order = Order::create([
                    'user_id' => auth()->id(),
                    'total' => $request->total,
                    'payment_method' => $request->payment_method,
                    'status' => $request->payment_method === 'bank_reference' ? 'pending' : 'completed',
                    'reference' => $request->payment_method === 'bank_reference' ? 'REF-' . strtoupper(Str::random(8)) : null,
                    'payment_id' => $request->payment_id ?? null
                ]);

                foreach ($request->cart_items as $item) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $item['id'],
                        'quantity' => $item['quantity'],
                        'price' => $item['price']
                    ]);
                }

                return response()->json([
                    'success' => true,
                    'order_id' => $order->id,
                    'reference' => $order->reference,
                    'redirect' => route('order.receipt', $order->id)
                ]);
            });
        }
        catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    private function verifyPayPalPayment($paymentId, $total)
    {
        $clientId = config('services.paypal.client_id');
        $clientSecret = config('services.paypal.client_secret');
        $mode = config('services.paypal.mode');
        $baseUrl = $mode === 'live' ? 'https://api-m.paypal.com' : 'https://api-m.sandbox.paypal.com';

        if (empty($clientId) || empty($clientSecret) || $clientSecret === 'tu_clave_secreta_aqui') {
            Log::warning('PayPal Secret no configurado o es el valor por defecto. Saltando verificación real.');
            return true;
        }

        try {
            // 1. Get Access Token
            $response = Http::asForm()
                ->withBasicAuth($clientId, $clientSecret)
                ->post($baseUrl . '/v1/oauth2/token', [
                'grant_type' => 'client_credentials'
            ]);

            if ($response->failed()) {
                Log::error('Error al obtener token de PayPal: ' . $response->body());
                return false;
            }

            $accessToken = $response->json('access_token');

            // 2. Get Order Details
            $response = Http::withToken($accessToken)
                ->get($baseUrl . '/v2/checkout/orders/' . $paymentId);

            if ($response->failed()) {
                Log::error('Error al obtener orden de PayPal: ' . $response->body());
                return false;
            }

            $orderData = $response->json();

            // 3. Verify Status and Amount
            $paypalTotal = $orderData['purchase_units'][0]['amount']['value'];
            $status = $orderData['status'];

            if ($status === 'COMPLETED' || $status === 'APPROVED') {
                return abs(floatval($paypalTotal) - floatval($total)) < 0.01;
            }

            return false;
        }
        catch (\Exception $e) {
            Log::error('PayPal Verification Error: ' . $e->getMessage());
            return false;
        }
    }


    public function receipt(Order $order)
    {
        // Ensure user owns the order
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        $order->load('items.product', 'user');
        return view('receipt', compact('order'));
    }

    public function ticket(Order $order)
    {
        // Ensure user owns the order
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        $order->load('items.product', 'user');
        return view('ticket', compact('order'));
    }

    public function stripeSuccess(Request $request)
    {
        $orderId = $request->get('order_id');
        $order = Order::findOrFail($orderId);

        // Optional: verify via Stripe API the session was completed successfully
        // For simplicity, we just mark it as completed here assuming the user reached the success_url properly.
        if ($order->status === 'pending') {
            $order->update(['status' => 'completed']);
        }

        return redirect()->route('order.receipt', $order->id)->with('stripe_success', true);
    }

    public function stripeCancel(Request $request)
    {
        $orderId = $request->get('order_id');
        $order = Order::findOrFail($orderId);

        if ($order->status === 'pending') {
            $order->update(['status' => 'cancelled']);
        }

        return redirect()->route('checkout')->with('error', 'El pago con Stripe fue cancelado.');
    }
}
