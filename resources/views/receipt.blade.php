@extends('layouts.app')

@section('content')
<div class="container py-12">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div id="printable-receipt" class="premium-card p-12 bg-white dark:bg-[#161615] shadow-2xl rounded-[2rem] border border-gray-100 dark:border-white/5">
                {{-- Header --}}
                <div class="flex flex-col md:flex-row justify-between items-start gap-8 mb-12 border-b border-gray-100 dark:border-white/5 pb-8">
                    <div>
                        <h1 class="text-3xl font-display font-bold dark:text-white mb-2">Comprobante de <span class="accent-gradient bg-clip-text text-transparent italic">Pedido</span></h1>
                        <p class="text-gray-400 font-light">Orden #{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</p>
                        <p class="text-gray-400 font-light text-sm">{{ $order->created_at->format('d M, Y H:i') }}</p>
                    </div>
                    <div class="text-right flex flex-col items-end">
                        <div class="px-4 py-2 rounded-full text-xs font-bold uppercase tracking-widest {{ $order->status === 'completed' ? 'bg-green-100 text-green-600' : 'bg-yellow-100 text-yellow-600' }}">
                            {{ $order->status === 'completed' ? 'Pagado' : 'Pendiente de Pago' }}
                        </div>
                        <p class="mt-4 text-sm font-bold dark:text-white italic">Jose Luis Store</p>
                    </div>
                </div>

                {{-- Client Info --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-12">
                    <div>
                        <h3 class="text-xs font-bold uppercase tracking-widest text-accent mb-3">Cliente</h3>
                        <p class="font-bold dark:text-white">{{ $order->user->name }}</p>
                        <p class="text-gray-500 text-sm">{{ $order->user->email }}</p>
                    </div>
                    <div>
                        <h3 class="text-xs font-bold uppercase tracking-widest text-accent mb-3">Método de Pago</h3>
                        <p class="font-bold dark:text-white uppercase tracking-wider">{{ str_replace('_', ' ', $order->payment_method) }}</p>
                        @if($order->payment_id)
                            <p class="text-gray-500 text-xs">Transacción: {{ $order->payment_id }}</p>
                        @endif
                    </div>
                </div>

                {{-- Items Table --}}
                <div class="mb-12">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="text-xs font-bold uppercase tracking-widest text-gray-400 border-b border-gray-100 dark:border-white/5">
                                <th class="pb-4">Producto</th>
                                <th class="pb-4 text-center">Cant.</th>
                                <th class="pb-4 text-right">Precio</th>
                                <th class="pb-4 text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50 dark:divide-white/5">
                            @foreach($order->items as $item)
                            <tr>
                                <td class="py-6">
                                    <div class="flex items-center gap-4">
                                        <img src="{{ $item->product->image ?? '/images/placeholder-product.png' }}" class="w-10 h-10 object-cover rounded-lg">
                                        <span class="font-bold dark:text-white">{{ $item->product->name }}</span>
                                    </div>
                                </td>
                                <td class="py-6 text-center dark:text-gray-300">{{ $item->quantity }}</td>
                                <td class="py-6 text-right dark:text-gray-300">${{ number_format($item->price, 2) }}</td>
                                <td class="py-6 text-right font-bold dark:text-white">${{ number_format($item->price * $item->quantity, 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" class="pt-8 text-right font-bold text-gray-400 uppercase tracking-widest text-xs">Total del Pedido</td>
                                <td class="pt-8 text-right text-3xl font-display font-bold text-accent">${{ number_format($order->total, 2) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                {{-- Bank Reference Box --}}
                @if($order->payment_method === 'bank_reference')
                <div class="bg-blue-50 dark:bg-blue-900/20 p-8 rounded-3xl border-2 border-dashed border-blue-200 dark:border-blue-800 mb-12">
                    <h3 class="text-blue-800 dark:text-blue-400 font-bold mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Instrucciones de Pago
                    </h3>
                    <div class="flex flex-col md:flex-row justify-between items-center gap-6">
                        <div>
                            <p class="text-sm text-blue-700 dark:text-blue-300">Usa esta referencia para tu transferencia:</p>
                            <p class="text-4xl font-display font-bold text-blue-900 dark:text-white mt-1 letter-spacing-widest">{{ $order->reference }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-xs text-blue-600 dark:text-blue-400 uppercase tracking-widest font-bold">Banco Ejemplo</p>
                            <p class="text-sm text-blue-700 dark:text-blue-300">Cuenta: 1234 5678 9012</p>
                            <p class="text-sm text-blue-700 dark:text-blue-300">CLABE: 0123 4567 8901 2345 67</p>
                        </div>
                    </div>
                </div>
                @endif

                <div class="text-center text-gray-400 text-xs italic mt-12">
                    <p>Gracias por tu compra en Jose Luis Store. Este es un comprobante electrónico.</p>
                </div>
            </div>

</div>

<style>
@media print {
    body * { visibility: hidden; }
    #printable-receipt, #printable-receipt * { visibility: visible; }
    #printable-receipt {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        box-shadow: none;
        border: none;
        padding: 0;
    }
    .no-print { display: none !important; }
}
</style>
@push('scripts')
<script>
    @if(session('stripe_success'))
        document.addEventListener('DOMContentLoaded', function() {
            if(typeof cartClear === 'function') {
                cartClear();
            }
            setTimeout(() => { window.open('{{ route("order.ticket", $order->id) }}', 'Ticket', 'width=350,height=600'); }, 1000);
        });
    @endif
</script>
@endpush
@endsection
