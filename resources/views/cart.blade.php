@extends('layouts.app')

@section('content')
<div class="container py-8">
    <div class="row justify-content-center">
        <div class="col-md-11">
            {{-- Cart Header --}}
            <div class="mb-12">
                <h1 class="text-4xl font-display font-bold dark:text-white">Tu <span class="accent-gradient bg-clip-text text-transparent italic">Listado de Compras</span></h1>
                <p class="text-gray-500 mt-2 font-light">Gestiona los productos que has añadido y modifícalos antes de finalizar.</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
                {{-- Items List --}}
                <div class="lg:col-span-2 space-y-6">
                    <div id="full-cart-items" class="space-y-6">
                        <!-- Items injected by JS -->
                    </div>
                </div>

                {{-- Order Summary --}}
                <div class="lg:col-span-1">
                    <div class="premium-card p-8 sticky top-8">
                        <h2 class="text-2xl font-display font-bold mb-8 dark:text-white border-b border-gray-100 dark:border-white/5 pb-4">Resumen de Compra</h2>
                        
                        <div class="space-y-4 mb-8">
                            <div class="flex justify-between text-gray-500 dark:text-gray-400">
                                <span>Subtotal</span>
                                <span id="full-cart-subtotal" class="font-bold dark:text-white">$0.00</span>
                            </div>
                            <div class="flex justify-between text-gray-500 dark:text-gray-400">
                                <span>Envío Estimado</span>
                                <span class="text-green-500 font-bold uppercase text-xs">Gratis</span>
                            </div>
                            <div class="pt-4 border-t border-gray-100 dark:border-white/5 flex justify-between items-center">
                                <span class="text-lg font-bold dark:text-white">Total a Pagar</span>
                                <span id="full-cart-total" class="text-3xl font-display font-bold text-accent">$0.00</span>
                            </div>
                        </div>

                        <a href="{{ route('checkout') }}" class="w-full py-4 accent-gradient text-white rounded-2xl font-bold shadow-lg shadow-accent/20 hover:scale-[1.02] active:scale-95 transition-all text-lg flex items-center justify-center" style="text-decoration:none;">
                            Proceder al Pago
                        </a>
                        
                        <a href="{{ route('home') }}" class="w-full mt-4 py-3 bg-gray-50 dark:bg-white/5 text-gray-700 dark:text-white rounded-2xl font-bold flex items-center justify-center gap-2 border border-gray-100 dark:border-white/10 hover:bg-gray-100 dark:hover:bg-white/10 transition-all" style="text-decoration:none;">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                            Seguir Comprando
                        </a>

                        <button onclick="clearCart()" class="w-full mt-6 py-2 text-gray-400 hover:text-red-500 text-sm font-medium transition-colors">
                            Vaciar Todo el Listado
                        </button>

                        <div class="mt-8 flex items-center justify-center gap-4 text-gray-400 dark:text-gray-500 border-t border-gray-100 dark:border-white/5 pt-8">
                            <div class="flex flex-col items-center gap-1">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                <span class="text-[10px] uppercase font-bold tracking-widest">Seguro</span>
                            </div>
                            <div class="flex flex-col items-center gap-1">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                                <span class="text-[10px] uppercase font-bold tracking-widest">Tarjetas</span>
                            </div>
                            <div class="flex flex-col items-center gap-1">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span class="text-[10px] uppercase font-bold tracking-widest">Soporte</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function renderFullCart() {
        var container = document.getElementById('full-cart-items');
        var subtotalEl = document.getElementById('full-cart-subtotal');
        var totalEl = document.getElementById('full-cart-total');

        if (!container) return;

        var items = cartLoad();

        if (!items || items.length === 0) {
            container.innerHTML = '<div class="text-center py-24 bg-white dark:bg-[#161615] rounded-3xl border border-gray-100 dark:border-white/5 shadow-sm">' +
                '<div class="accent-gradient w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-6">' +
                '<svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" /></svg>' +
                '</div>' +
                '<h2 class="text-2xl font-display font-bold mb-2 dark:text-white">Tu listado de compras está vacío</h2>' +
                '<p class="text-gray-500 dark:text-gray-400 font-light mb-8">Explora nuestro catálogo y añade algo increíble.</p>' +
                '<a href="{{ route("home") }}" class="inline-flex items-center gap-2 px-8 py-3 bg-accent text-white font-semibold rounded-xl hover:shadow-lg transition-all">Volver a la Tienda</a>' +
                '</div>';
            if (subtotalEl) subtotalEl.textContent = '$0.00';
            if (totalEl) totalEl.textContent = '$0.00';
            return;
        }

        var html = '';
        for (var i = 0; i < items.length; i++) {
            var item = items[i];
            var price = parseFloat(item.price) || 0;
            var qty = parseInt(item.quantity) || 0;
            var imgSrc = item.image || '/images/placeholder-product.png';
            html += '<div class="premium-card p-6 flex flex-col md:flex-row items-center gap-8">' +
                '<div class="w-24 h-32 bg-gray-50 rounded-2xl overflow-hidden flex-shrink-0 border border-gray-100">' +
                '<img src="' + imgSrc + '" alt="' + item.name + '" class="w-full h-full object-cover" onerror="this.src=\'/images/placeholder-product.png\'">' +
                '</div>' +
                '<div class="flex-1 w-full">' +
                '<div class="flex justify-between items-start mb-2">' +
                '<div><span class="text-[10px] font-bold uppercase tracking-widest text-accent mb-1 block">Mi listado</span>' +
                '<h3 class="text-xl font-display font-bold dark:text-white">' + item.name + '</h3></div>' +
                '<button onclick="removeFromCart(\'' + item.id + '\')" class="p-2 text-gray-300 hover:text-red-500 rounded-xl transition-all">' +
                '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>' +
                '</button></div>' +
                '<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-6 mt-4">' +
                '<div class="space-y-4">' +
                '<p class="text-3xl font-display font-bold text-accent">$' + price.toFixed(2) + '</p>' +
                '<div class="flex items-center gap-1 bg-gray-100 p-1.5 rounded-2xl w-fit border border-gray-100">' +
                '<button onclick="updateCartQuantity(\'' + item.id + '\', -1)" class="w-12 h-12 flex items-center justify-center bg-white rounded-xl text-gray-400 hover:text-accent font-bold text-2xl transition-all shadow-sm">-</button>' +
                '<span class="font-display font-bold dark:text-white text-2xl w-14 text-center">' + qty + '</span>' +
                '<button onclick="updateCartQuantity(\'' + item.id + '\', 1)" class="w-12 h-12 flex items-center justify-center bg-white rounded-xl text-gray-400 hover:text-accent font-bold text-2xl transition-all shadow-sm">+</button>' +
                '</div></div>' +
                '<div class="text-right">' +
                '<span class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-1 block">Total</span>' +
                '<p class="text-2xl font-display font-bold dark:text-white">$' + (price * qty).toFixed(2) + '</p>' +
                '</div></div></div></div>';
        }
        container.innerHTML = html;

        var total = 0;
        for (var j = 0; j < items.length; j++) {
            total += (parseFloat(items[j].price) || 0) * (parseInt(items[j].quantity) || 0);
        }
        var fmt = '$' + total.toFixed(2);
        if (subtotalEl) subtotalEl.textContent = fmt;
        if (totalEl) totalEl.textContent = fmt;
    }

    document.addEventListener('DOMContentLoaded', function() {
        renderFullCart();
    });
</script>
@endpush
@endsection
