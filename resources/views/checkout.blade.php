@extends('layouts.app')

@section('content')
<div class="container py-8">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="mb-12">
                <h1 class="text-4xl font-display font-bold dark:text-white">Finalizar <span class="accent-gradient bg-clip-text text-transparent italic">Compra</span></h1>
                <p class="text-gray-500 mt-2 font-light">Selecciona tu método de pago preferido para completar el pedido.</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                {{-- Left: Order Summary --}}
                <div class="space-y-6">
                    <div class="premium-card p-8">
                        <h2 class="text-2xl font-display font-bold mb-6 dark:text-white border-b border-gray-100 dark:border-white/5 pb-4">Resumen de tu Pedido</h2>
                        <div id="checkout-items" class="space-y-4 max-h-[400px] overflow-y-auto pr-2 mb-6">
                            <!-- Items from JS -->
                        </div>
                        <div class="pt-6 border-t border-gray-100 dark:border-white/5 space-y-2">
                            <div class="flex justify-between items-center text-gray-400">
                                <span>Subtotal</span>
                                <span id="checkout-subtotal" class="font-bold text-gray-600 dark:text-white">$0.00</span>
                            </div>
                            <div class="flex justify-between items-center text-gray-400">
                                <span>Envío</span>
                                <span class="text-green-500 font-bold">GRATIS</span>
                            </div>
                            <div class="flex justify-between items-center pt-4">
                                <span class="text-xl font-bold dark:text-white">Total</span>
                                <span id="checkout-total" class="text-3xl font-display font-bold text-accent">$0.00</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Right: Payment Methods --}}
                <div class="space-y-6">
                    <div class="premium-card p-8">
                        <h2 class="text-2xl font-display font-bold mb-8 dark:text-white">Método de Pago</h2>
                        
                        <div class="space-y-4" id="payment-options">
                            {{-- Bank Reference --}}
                            <label class="payment-method-label cursor-pointer block">
                                <input type="radio" name="payment_method" value="bank_reference" class="hidden peer" checked onchange="togglePaymentUI('bank')">
                                <div class="p-6 rounded-2xl border-2 border-gray-100 dark:border-white/5 peer-checked:border-accent peer-checked:bg-accent/5 transition-all flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-xl bg-gray-100 dark:bg-white/5 flex items-center justify-center text-gray-400 peer-checked:text-accent">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                                    </div>
                                    <div class="flex-1">
                                        <h3 class="font-bold dark:text-white uppercase tracking-wider text-sm">Referencia Bancaria</h3>
                                        <p class="text-xs text-gray-400">Paga en ventanilla o transferencia</p>
                                    </div>
                                </div>
                            </label>

                            <div id="bank-ui" class="p-6 bg-gray-50 dark:bg-white/5 rounded-2xl border border-gray-100 dark:border-white/10 mt-2 space-y-4">
                                <div class="bg-blue-50 dark:bg-blue-900/20 p-4 rounded-xl border border-blue-100 dark:border-blue-800">
                                    <p class="text-xs text-blue-600 dark:text-blue-400 italic">Se generará una referencia única para tu pago al finalizar.</p>
                                </div>
                                <button onclick="processBankPayment()" class="w-full py-4 accent-gradient text-white rounded-2xl font-bold shadow-lg shadow-accent/20 hover:scale-[1.02] active:scale-95 transition-all">
                                    Generar Referencia y Finalizar
                                </button>
                            </div>

                            {{-- Stripe --}}
                            <label class="payment-method-label cursor-pointer block">
                                <input type="radio" name="payment_method" value="stripe" class="hidden peer" onchange="togglePaymentUI('stripe')">
                                <div class="p-6 rounded-2xl border-2 border-gray-100 dark:border-white/5 peer-checked:border-indigo-600 peer-checked:bg-indigo-50 dark:peer-checked:bg-indigo-900/10 transition-all flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-xl bg-gray-100 dark:bg-white/5 flex items-center justify-center text-gray-400 peer-checked:text-indigo-600">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    </div>
                                    <div class="flex-1">
                                        <h3 class="font-bold dark:text-white uppercase tracking-wider text-sm italic">Stripe Payments</h3>
                                        <p class="text-xs text-gray-400">Tarjeta de crédito o débito</p>
                                    </div>
                                </div>
                            </label>

                            <div id="stripe-ui" class="hidden p-6 bg-gray-50 dark:bg-white/5 rounded-2xl border border-gray-100 dark:border-white/10 mt-2">
                                <p class="text-xs text-center text-gray-400 mb-4 italic">Esta es una demostración integrada</p>
                                <button onclick="processStripeMock()" class="w-full py-4 bg-indigo-600 text-white rounded-2xl font-bold hover:bg-indigo-700 transition-all">
                                    Pagar con Stripe Demo
                                </button>
                            </div>

                            {{-- PayPal --}}
                            <label class="payment-method-label cursor-pointer block">
                                <input type="radio" name="payment_method" value="paypal" class="hidden peer" onchange="togglePaymentUI('paypal')">
                                <div class="p-6 rounded-2xl border-2 border-gray-100 dark:border-white/5 peer-checked:border-yellow-500 peer-checked:bg-yellow-50 dark:peer-checked:bg-yellow-900/10 transition-all flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-xl bg-gray-100 dark:bg-white/5 flex items-center justify-center text-gray-400 peer-checked:text-yellow-600">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                    </div>
                                    <div class="flex-1">
                                        <h3 class="font-bold dark:text-white uppercase tracking-wider text-sm font-serif">PayPal</h3>
                                        <p class="text-xs text-gray-400">Paga de forma rápida y segura</p>
                                    </div>
                                </div>
                            </label>

                            <div id="paypal-ui" class="hidden p-6 bg-gray-50 dark:bg-white/5 rounded-2xl border border-gray-100 dark:border-white/10 mt-2">
                                <div id="paypal-button-container"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://www.paypal.com/sdk/js?client-id={{ config('services.paypal.client_id') }}&currency=USD"></script>
<script>

    function renderCheckoutSummary() {
        var container = document.getElementById('checkout-items');
        var subtotalEl = document.getElementById('checkout-subtotal');
        var totalEl = document.getElementById('checkout-total');
        var items = cartLoad();

        if (!items || items.length === 0) {
            window.location.href = "{{ route('cart') }}";
            return;
        }

        var html = '';
        var total = 0;
        items.forEach(item => {
            var price = parseFloat(item.price) || 0;
            var qty = parseInt(item.quantity) || 0;
            total += price * qty;
            html += `
                <div class="flex items-center gap-4 py-3 border-b border-gray-50 dark:border-white/5 last:border-0">
                    <img src="${item.image || '/images/placeholder-product.png'}" class="w-12 h-16 object-cover rounded-lg">
                    <div class="flex-1">
                        <h4 class="text-sm font-bold dark:text-white line-clamp-1">${item.name}</h4>
                        <p class="text-xs text-gray-400">${qty} x $${price.toFixed(2)}</p>
                    </div>
                    <p class="font-bold dark:text-white">$${(price * qty).toFixed(2)}</p>
                </div>
            `;
        });

        container.innerHTML = html;
        subtotalEl.textContent = '$' + total.toFixed(2);
        totalEl.textContent = '$' + total.toFixed(2);
    }

    function togglePaymentUI(method) {
        document.getElementById('bank-ui').classList.toggle('hidden', method !== 'bank');
        document.getElementById('stripe-ui').classList.toggle('hidden', method !== 'stripe');
        document.getElementById('paypal-ui').classList.toggle('hidden', method !== 'paypal');
    }

    async function processPayment(method, paymentId = null) {
        var items = cartLoad();
        var total = items.reduce((sum, i) => sum + (i.price * i.quantity), 0);

        try {
            const response = await fetch("{{ route('checkout.process') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    payment_method: method,
                    cart_items: items,
                    total: total,
                    payment_id: paymentId
                })
            });

            const data = await response.json();
            if (data.success) {
                // Do not clear cart immediately for Stripe, as user will be redirected to payment page.
                // It will be cleared on the receipt page.
                if (method !== 'stripe') {
                    cartClear();
                }
                window.location.href = data.redirect;
            } else {
                alert('Error: ' + data.message);
            }
        } catch (error) {
            console.error('Error processing checkout:', error);
            alert('Error interno al procesar el pedido.');
        }
    }

    function processBankPayment() {
        processPayment('bank_reference');
    }

    function processStripeMock() {
        // Trigger real Stripe integration
        processPayment('stripe');
    }

    // PayPal JS SDK
    if (typeof paypal !== 'undefined') {
        paypal.Buttons({
            style: {
                layout: 'vertical',
                color:  'gold',
                shape:  'rect',
                label:  'paypal'
            },
            createOrder: function(data, actions) {
                var items = cartLoad();
                var total = items.reduce((sum, i) => sum + (parseFloat(i.price) * parseInt(i.quantity)), 0);
                
                console.log('Creando orden PayPal por total:', total.toFixed(2));
                
                return actions.order.create({
                    purchase_units: [{
                        amount: {
                            currency_code: 'USD',
                            value: total.toFixed(2)
                        }
                    }]
                });
            },
            onApprove: function(data, actions) {
                return actions.order.capture().then(function(details) {
                    console.log('Pago capturado satisfactoriamente:', details.id);
                    processPayment('paypal', details.id);
                });
            },
            onError: function (err) {
                console.error('Error en PayPal Buttons:', err);
                alert('Hubo un error con el botón de PayPal. Por favor, verifica tus credenciales.');
            }
        }).render('#paypal-button-container').catch(err => {
            console.error('Fallo al renderizar PayPal Buttons:', err);
        });
    } else {
        console.error('PayPal SDK no cargó. Verifica el Client ID en el .env');
        const container = document.getElementById('paypal-button-container');
        if (container) {
            container.innerHTML = '<p class="text-red-500 text-sm font-bold p-4 bg-red-50 rounded-xl">Error: El SDK de PayPal no pudo cargar. Revisa tu Client ID.</p>';
        }
    }


    document.addEventListener('DOMContentLoaded', renderCheckoutSummary);
</script>
@endpush
@endsection
