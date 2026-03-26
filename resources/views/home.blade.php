@extends('layouts.app')

@section('content')
<div class="container py-8">
    <div class="row justify-content-center">
        <div class="col-md-11">
            <div class="mb-12 flex flex-col md:flex-row md:items-end justify-between gap-6 font-display">
                <div>
                    <h1 class="text-4xl font-bold dark:text-white tracking-tight">Panel de <span class="accent-gradient bg-clip-text text-transparent italic">Control</span></h1>
                    <p class="text-gray-500 mt-2 font-light">Bienvenido de nuevo, {{ Auth::user()->name }}. Gestiona tu inventario con facilidad.</p>
                </div>
                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('productos.index') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-white dark:bg-white/5 text-gray-700 dark:text-white font-semibold rounded-2xl border border-gray-100 dark:border-white/10 hover:bg-gray-50 dark:hover:bg-white/10 transition-all shadow-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                        Ver Listado
                    </a>
                    <a href="{{ route('productos.create') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-accent text-white font-semibold rounded-2xl hover:shadow-xl hover:shadow-accent/30 transition-all shadow-lg shadow-accent/20">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Añadir Producto
                    </a>
                    <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-white dark:bg-white/5 text-accent font-semibold rounded-2xl border border-accent hover:bg-accent/5 transition-all shadow-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                        Historial de Compras
                    </a>
                </div>
            </div>

            {{-- Custom Search Bar for Dashboard --}}
            <div class="max-w-2xl mb-12 relative group">
                <form action="{{ route('home') }}" method="GET" class="relative">
                    <div class="absolute inset-y-0 left-6 flex items-center pointer-events-none">
                        <svg class="w-5 h-5 text-gray-400 group-focus-within:text-accent transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}" 
                           placeholder="Buscar productos en tu catálogo..." 
                           class="w-full pl-16 pr-24 py-4 bg-white dark:bg-white/5 border border-gray-100 dark:border-white/10 rounded-2xl shadow-sm focus:ring-4 focus:ring-accent/10 focus:border-accent outline-none transition-all placeholder:text-gray-400 dark:text-white">
                    <button type="submit" class="absolute right-2 top-2 bottom-2 px-6 bg-accent text-white font-semibold rounded-xl hover:shadow-lg transition-all">
                        Buscar
                    </button>
                </form>
            </div>

            @if($products->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                    @foreach($products as $product)
                        <div class="premium-card group">
                            {{-- Image Section --}}
                            <div class="relative aspect-[4/5] overflow-hidden">
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" 
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out">
                                @else
                                    <div class="w-full h-full bg-gray-50 dark:bg-gray-800 flex items-center justify-center">
                                        <svg class="w-12 h-12 text-gray-200 dark:text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                @endif
                                
                                {{-- Overlay Price Badge --}}
                                <div class="absolute top-5 right-5">
                                    <div class="glass-badge px-3 py-1.5 rounded-xl shadow-lg border-white/40">
                                        <span class="text-gray-900 dark:text-white font-bold">${{ number_format($product->price, 2) }}</span>
                                    </div>
                                </div>

                                
                                {{-- Hover Action --}}
                                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                                    <button class="px-6 py-2.5 bg-white text-black font-semibold rounded-full transform translate-y-4 group-hover:translate-y-0 transition-all duration-500 hover:bg-accent hover:text-white flex items-center gap-2 add-to-cart-btn"
                                            data-id="{{ $product->id }}"
                                            data-name="{{ $product->name }}"
                                            data-price="{{ $product->price }}"
                                            data-image="{{ asset('storage/' . $product->image) }}">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                                        Añadir al Carrito
                                    </button>
                                </div>
                            </div>

                            {{-- Info Section --}}
                            <div class="p-6">
                                <h3 class="font-display font-semibold text-xl mb-2 dark:text-white line-clamp-1 group-hover:text-accent transition-colors duration-300">
                                    {{ $product->name }}
                                </h3>
                                <p class="text-gray-500 dark:text-gray-400 text-sm leading-relaxed line-clamp-2 h-[2.5rem] mb-4">
                                    {{ $product->description ?? 'Sin descripción disponible.' }}
                                </p>
                                
                                <button class="w-full py-2.5 bg-gray-50 dark:bg-white/5 text-gray-900 dark:text-white font-bold rounded-xl border border-gray-100 dark:border-white/10 hover:bg-accent hover:text-white hover:border-accent transition-all flex items-center justify-center gap-2 add-to-cart-btn"
                                        data-id="{{ $product->id }}"
                                        data-name="{{ $product->name }}"
                                        data-price="{{ $product->price }}"
                                        data-image="{{ asset('storage/' . $product->image) }}">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                    Añadir al Carrito
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Dashboard Pagination --}}
                <div class="mt-16 flex justify-center">
                    {{ $products->links() }}
                </div>
            @else
                <div class="text-center py-24 bg-white dark:bg-[#161615] rounded-3xl border border-gray-100 dark:border-white/5 shadow-sm">
                    <div class="accent-gradient w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-6">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" /></svg>
                    </div>
                    <h2 class="text-2xl font-display font-bold mb-2 dark:text-white">No hay productos disponibles</h2>
                    <p class="text-gray-500 dark:text-gray-400 font-light mb-8">Comienza añadiendo algunos productos a tu tienda.</p>
                </div>
            @endif
        </div>
    </div>
</div>

@endsection
