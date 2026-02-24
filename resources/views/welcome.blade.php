@extends('layouts.app')

@section('content')
<div class="bg-[#FDFDFC] dark:bg-[#0a0a0a] min-h-screen py-12">
    <div class="container lg:max-w-6xl mx-auto px-6">
        <main>
            <div class="text-center mb-16">
                <h1 class="text-5xl lg:text-7xl font-display font-bold mb-6 tracking-tight dark:text-white">
                    Explora <span class="accent-gradient bg-clip-text text-transparent italic">lo Extraordinario</span>
                </h1>
                <p class="text-gray-500 dark:text-gray-400 text-xl font-light max-w-2xl mx-auto mb-10">
                    Una colección curada de productos excepcionales para tu estilo de vida.
                </p>

                @auth
                    <div class="flex justify-center gap-4 mb-12">
                        <a href="{{ route('home') }}" class="px-8 py-3 bg-accent text-white font-semibold rounded-2xl shadow-lg shadow-accent/20 hover:scale-105 transition-all">
                            Panel de Control
                        </a>
                        <a href="{{ route('productos.create') }}" class="px-8 py-3 bg-white dark:bg-white/5 text-gray-700 dark:text-white font-semibold rounded-2xl border border-gray-100 dark:border-white/10 hover:bg-gray-50 dark:hover:bg-white/10 transition-all">
                            Añadir Producto
                        </a>
                    </div>
                @endauth

                {{-- Search Bar --}}
                <div class="max-w-2xl mx-auto mb-12 relative group">
                    <form action="{{ route('welcome') }}" method="GET" class="relative">
                        <div class="absolute inset-y-0 left-6 flex items-center pointer-events-none">
                            <svg class="w-5 h-5 text-gray-400 group-focus-within:text-accent transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}" 
                               placeholder="Buscar por nombre de producto..." 
                               class="w-full pl-16 pr-24 py-5 bg-white dark:bg-white/5 border border-gray-100 dark:border-white/10 rounded-[2rem] shadow-xl focus:ring-4 focus:ring-accent/10 focus:border-accent outline-none transition-all text-lg placeholder:text-gray-400 dark:text-white">
                        <button type="submit" class="absolute right-3 top-3 bottom-3 px-8 bg-accent text-white font-semibold rounded-[1.5rem] hover:shadow-lg hover:shadow-accent/30 transition-all flex items-center justify-center">
                            Buscar
                        </button>
                    </form>

                    @if(request('search'))
                        <div class="mt-4 flex items-center justify-center gap-2">
                            <span class="text-sm text-gray-400">Resultados para: <span class="text-accent font-medium">"{{ request('search') }}"</span></span>
                            <a href="{{ route('welcome') }}" class="text-xs font-bold uppercase tracking-widest text-gray-500 hover:text-accent flex items-center gap-1 transition-colors">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"/></svg>
                                Limpiar Filtro
                            </a>
                        </div>
                    @endif
                </div>
                
                @if($products->total() > 0)
                    <div class="inline-flex items-center gap-2 px-6 py-2 glass-badge rounded-full shadow-sm border-gray-100 dark:border-white/5">
                        <span class="flex h-2 w-2 rounded-full bg-accent animate-pulse"></span>
                        <span class="text-gray-600 dark:text-gray-300 text-sm font-medium tracking-wide uppercase">
                            {{ request('search') ? "Encontrados: {$products->total()} Artículos" : "Página {$products->currentPage()} de {$products->lastPage()} • {$products->total()} Artículos" }}
                        </span>
                    </div>
                @endif
            </div>

            <div class="flex flex-col items-center">
                {{-- Catalog Section --}}
                @if($products->count() > 0)
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                        @foreach($products as $product)
                            <div class="premium-card group">
                                {{-- Image Section --}}
                                <div class="relative aspect-[4/5] overflow-hidden">
                                    @if($product->hasImage())
                                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" 
                                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out">
                                    @else
                                        <div class="w-full h-full bg-gray-50 dark:bg-gray-800 flex items-center justify-center">
                                            <svg class="w-12 h-12 text-gray-200 dark:text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                        </div>
                                    @endif
                                    
                                    {{-- Overlay Price Badge --}}
                                    <div class="absolute top-6 right-6">
                                        <div class="glass-badge px-4 py-2 rounded-2xl shadow-lg border-white/40">
                                            <span class="text-gray-900 dark:text-white font-bold text-lg">${{ number_format($product->price, 2) }}</span>
                                        </div>
                                    </div>


                                    {{-- Hover Action --}}
                                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                                        <div class="flex flex-col gap-3">
                                            <button class="px-8 py-3 bg-white text-black font-semibold rounded-full transform translate-y-4 group-hover:translate-y-0 transition-all duration-500 hover:bg-accent hover:text-white flex items-center gap-2 add-to-cart-btn"
                                                    data-id="{{ $product->id }}"
                                                    data-name="{{ $product->name }}"
                                                    data-price="{{ $product->price }}"
                                                    data-image="{{ $product->image_url }}">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                                                Añadir al Carrito
                                            </button>
                                            <button class="px-8 py-3 bg-white/20 backdrop-blur-md text-white font-semibold rounded-full transform translate-y-4 group-hover:translate-y-0 transition-all duration-500 hover:bg-white/40 delay-75">
                                                Ver Detalles
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                {{-- Info Section --}}
                                <div class="p-8">
                                    <div class="mb-2">
                                        <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-accent/80 dark:text-accent">Colección 2026</span>
                                    </div>
                                    <h3 class="font-display font-semibold text-2xl mb-3 dark:text-white line-clamp-1 group-hover:text-accent transition-colors duration-300">
                                        {{ $product->name }}
                                    </h3>
                                    <p class="text-gray-500 dark:text-gray-400 text-sm leading-relaxed line-clamp-2 h-[2.5rem] mb-6">
                                        {{ $product->description ?? 'Sin descripción disponible.' }}
                                    </p>
                                    
                                    <button class="w-full py-3.5 bg-gray-50 dark:bg-white/5 text-gray-900 dark:text-white font-bold rounded-2xl border border-gray-100 dark:border-white/10 hover:bg-accent hover:text-white hover:border-accent transition-all flex items-center justify-center gap-2 add-to-cart-btn"
                                            data-id="{{ $product->id }}"
                                            data-name="{{ $product->name }}"
                                            data-price="{{ $product->price }}"
                                            data-image="{{ $product->image_url }}">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                        Añadir al Carrito
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @elseif(request('search'))
                    <div class="text-center py-32 bg-white dark:bg-[#161615] rounded-[3rem] border border-gray-100 dark:border-white/5 shadow-sm">
                        <div class="accent-gradient w-20 h-20 rounded-3xl flex items-center justify-center mx-auto mb-8 shadow-xl">
                            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <h2 class="text-3xl font-display font-bold mb-4 dark:text-white">Sin resultados</h2>
                        <p class="text-gray-500 dark:text-gray-400 text-lg max-w-md mx-auto mb-10 font-light">No encontramos productos que coincidan con "<span class="text-accent font-medium">{{ request('search') }}</span>".</p>
                        <a href="{{ route('welcome') }}" class="inline-flex items-center gap-3 px-10 py-4 accent-gradient text-white rounded-full hover:shadow-[0_20px_40px_rgba(245,48,3,0.3)] transition-all duration-500 font-semibold tracking-wide">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                            Limpiar Búsqueda
                        </a>
                    </div>
                @else
                    <div class="text-center py-32 bg-white dark:bg-[#161615] rounded-[3rem] border border-gray-100 dark:border-white/5 shadow-sm">
                        <div class="accent-gradient w-20 h-20 rounded-3xl flex items-center justify-center mx-auto mb-8 shadow-xl">
                            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                            </svg>
                        </div>
                        <h2 class="text-3xl font-display font-bold mb-4 dark:text-white">Próximamente</h2>
                        <p class="text-gray-500 dark:text-gray-400 text-lg max-w-md mx-auto mb-10 font-light">Estamos curando una selección exclusiva de productos excepcionales para ti.</p>
                        @auth
                            <a href="{{ route('productos.create') }}" class="inline-flex items-center gap-3 px-10 py-4 accent-gradient text-white rounded-full hover:shadow-[0_20px_40px_rgba(245,48,3,0.3)] transition-all duration-500 font-semibold tracking-wide">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                                </svg>
                                Añadir Primer Producto
                            </a>
                        @endauth
                    </div>
                @endif

                {{-- Premium Pagination --}}
                @if($products->hasPages())
                    <div class="mt-24 flex justify-center">
                        <nav class="inline-flex items-center gap-2 p-2 glass-badge rounded-[2rem] shadow-sm border-gray-100 dark:border-white/5">
                            {{-- Previous --}}
                            @if ($products->onFirstPage())
                                <span class="w-12 h-12 flex items-center justify-center rounded-2xl text-gray-300 dark:text-gray-700 cursor-not-allowed">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                                </span>
                            @else
                                <a href="{{ $products->previousPageUrl() }}" class="w-12 h-12 flex items-center justify-center rounded-2xl text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-white/5 transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                                </a>
                            @endif

                            {{-- Page numbers --}}
                            @foreach ($products->getUrlRange(1, $products->lastPage()) as $page => $url)
                                @if ($page == $products->currentPage())
                                    <span class="w-12 h-12 flex items-center justify-center rounded-2xl bg-accent text-white font-bold shadow-lg shadow-accent/20">
                                        {{ $page }}
                                    </span>
                                @else
                                    <a href="{{ $url }}" class="w-12 h-12 flex items-center justify-center rounded-2xl text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-white/5 transition-colors">
                                        {{ $page }}
                                    </a>
                                @endif
                            @endforeach

                            {{-- Next --}}
                            @if ($products->hasMorePages())
                                <a href="{{ $products->nextPageUrl() }}" class="w-12 h-12 flex items-center justify-center rounded-2xl text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-white/5 transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </a>
                            @else
                                <span class="w-12 h-12 flex items-center justify-center rounded-2xl text-gray-300 dark:text-gray-700 cursor-not-allowed">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </span>
                            @endif
                        </nav>
                    </div>
                @endif
            </div>
        </main>
    </div>
</div>

@endsection
