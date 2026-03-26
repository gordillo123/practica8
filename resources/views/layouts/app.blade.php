<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Jose Luis</title>
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css">
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    @stack('styles')
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
    <style type="text/tailwindcss">
        @theme {
            --font-sans: 'Inter', ui-sans-serif, system-ui;
            --font-display: 'Outfit', sans-serif;
            --color-accent: #f53003;
        }
        @layer components {
            .premium-card {
                @apply relative bg-white dark:bg-[#161615] border border-gray-100 dark:border-[#3E3E3A] rounded-[2rem] overflow-hidden transition-all duration-500;
            }
            .premium-card:hover {
                @apply shadow-[0_22px_44px_rgba(0,0,0,0.08)] -translate-y-2;
            }
            .glass-badge {
                @apply backdrop-blur-md bg-white/70 dark:bg-black/50 border border-white/20 dark:border-white/10;
            }
            .accent-gradient {
                @apply bg-gradient-to-br from-[#f53003] to-[#ff750f];
            }
        }
    </style>
</head>
<body>
    <div id="app">
        <nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm">
            <div class="container">
                <a class="navbar-brand fw-bold" href="{{ url('/') }}">Jose Luis</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto">
                        @auth
                            <li class="nav-item">
                                <a class="nav-link fw-semibold" href="{{ route('orders.index') }}"><i class="bi bi-bag-check me-1"></i>Mis Compras</a>
                            </li>
                        @endauth
                    </ul>
                    <ul class="navbar-nav ms-auto align-items-center gap-2">

                        @guest
                            {{-- Guest: cart icon that opens auth modal --}}
                            <li class="nav-item">
                                <button onclick="document.getElementById('auth-modal').style.display='flex'" class="btn btn-link p-2 text-secondary position-relative" style="text-decoration:none;">
                                    <svg width="22" height="22" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                </button>
                            </li>
                            @if (Route::has('login'))
                                <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Iniciar Sesión</a></li>
                            @endif
                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a class="btn btn-sm px-3 py-2 text-white fw-semibold" href="{{ route('register') }}" style="background:linear-gradient(135deg,#f53003,#ff750f);border-radius:10px;text-decoration:none;">
                                        Registrarse
                                    </a>
                                </li>
                            @endif

                        @else
                            {{-- Auth: cart + user name + logout visible directly --}}
                            <li class="nav-item">
                                <a href="{{ route('cart') }}" class="btn btn-link p-2 text-secondary position-relative" style="text-decoration:none;">
                                    <svg width="22" height="22" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                    <span id="cart-nav-badge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill text-white" style="font-size:10px;background:#f53003;display:none;">0</span>
                                </a>
                            </li>
                            <li class="nav-item d-flex align-items-center">
                                <span style="width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,#f53003,#ff750f);color:white;font-weight:800;font-size:14px;display:flex;align-items:center;justify-content:center;margin-right:8px;">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </span>
                                <span class="fw-semibold me-3" style="color:#333;font-size:14px;">{{ Auth::user()->name }}</span>
                                <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-danger fw-semibold d-flex align-items-center gap-1" style="border-radius:10px;">
                                        <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                        Logout
                                    </button>
                                </form>
                            </li>
                        @endguest

                    </ul>
                </div>
            </div>
        </nav>
        <main class="py-4">
            @yield('content')
        </main>
    </div>

    {{-- Floating Action Area (Bottom Right) --}}
    <div class="fixed bottom-8 right-8 z-50 flex flex-col items-end gap-3">
        @guest
            <a href="{{ route('register') }}" class="glass-badge py-2 px-4 rounded-xl text-sm font-bold text-gray-700 dark:text-white hover:bg-accent hover:text-white transition-all shadow-lg" style="text-decoration:none;">
                Registrarse
            </a>
            <a href="{{ route('login') }}" class="glass-badge py-2 px-4 rounded-xl text-sm font-bold text-gray-700 dark:text-white hover:bg-accent hover:text-white transition-all shadow-lg" style="text-decoration:none;">
                Iniciar Sesión
            </a>
            <button onclick="document.getElementById('auth-modal').style.display='flex'" class="p-4 accent-gradient text-white rounded-full shadow-2xl hover:scale-110 transition-transform flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
            </button>
        @else
            <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                @csrf
                <button type="submit" class="glass-badge py-2 px-4 rounded-xl text-sm font-bold text-red-500 hover:bg-red-500 hover:text-white transition-all shadow-lg border-0 mb-1" style="background:white; cursor:pointer; width:100%; text-align:right;">
                    <i class="bi bi-box-arrow-right mr-1"></i> Cerrar Sesión
                </button>
            </form>
            <a href="{{ route('cart') }}" id="floating-cart-btn" class="p-4 accent-gradient text-white rounded-full shadow-2xl hover:scale-110 transition-transform flex items-center gap-3 group" style="text-decoration:none;">
                <div class="relative">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    <span id="cart-badge" style="display:none; position:absolute; top:-8px; right:-8px; background:white; color:#f53003; font-size:10px; font-weight:bold; width:20px; height:20px; border-radius:50%; border:2px solid #f53003; align-items:center; justify-content:center;">0</span>
                </div>
                <span class="font-bold pr-2 hidden group-hover:block">Mi Carrito</span>
            </a>
        @endguest
    </div>

    <div id="toast-container" style="position:fixed; top:32px; left:50%; transform:translateX(-50%); z-index:9999; pointer-events:none; display:flex; flex-direction:column; gap:8px;"></div>

    {{-- Auth Required Modal (for guests) --}}
    <div id="auth-modal" style="display:none; position:fixed; inset:0; z-index:10000; align-items:center; justify-content:center;">
        <div onclick="document.getElementById('auth-modal').style.display='none'" style="position:absolute; inset:0; background:rgba(0,0,0,0.55); backdrop-filter:blur(4px);"></div>
        <div style="position:relative; background:white; border-radius:32px; padding:48px 40px; max-width:500px; width:95%; box-shadow:0 32px 80px rgba(0,0,0,0.25); text-align:center; overflow:hidden;">
            {{-- Header --}}
            <div style="margin-bottom:32px;">
                <div style="width:72px; height:72px; background:linear-gradient(135deg,#f53003,#ff750f); border-radius:22px; display:flex; align-items:center; justify-content:center; margin:0 auto 20px; box-shadow:0 12px 24px rgba(245,48,3,0.2);">
                    <svg style="width:36px;height:36px;color:white;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 11H4L5 9z"/></svg>
                </div>
                <h2 style="font-size:26px; font-weight:800; color:#111; margin-bottom:10px; font-family:'Outfit', sans-serif;">¡Casi listo!</h2>
                <p style="color:#666; font-size:15px; line-height:1.6;">Para añadir este producto al carrito, por favor elige una opción:</p>
            </div>

            {{-- Options --}}
            <div style="display:grid; grid-template-columns: 1fr 1fr; gap:16px; margin-bottom:24px;">
                {{-- Login Path --}}
                <a href="{{ route('login') }}" style="text-decoration:none; padding:24px 16px; border:2px solid #f0f0f0; border-radius:24px; transition:all 0.3s; display:flex; flex-direction:column; align-items:center; gap:12px; group" onmouseover="this.style.borderColor='#f53003'; this.style.backgroundColor='#fff5f2'" onmouseout="this.style.borderColor='#f0f0f0'; this.style.backgroundColor='transparent'">
                    <i class="bi bi-box-arrow-in-right" style="font-size:28px; color:#f53003;"></i>
                    <span style="font-weight:800; color:#111; font-size:14px;">Ya tengo cuenta</span>
                    <span style="font-size:12px; color:#888;">Iniciar Sesión</span>
                </a>

                {{-- Register Path --}}
                <a href="{{ route('register') }}" style="text-decoration:none; padding:24px 16px; background:linear-gradient(135deg,#f53003,#ff750f); border-radius:24px; transition:all 0.3s; display:flex; flex-direction:column; align-items:center; gap:12px; box-shadow:0 8px 16px rgba(245,48,3,0.15);" onmouseover="this.style.transform='translateY(-4px)'" onmouseout="this.style.transform='translateY(0)'">
                    <i class="bi bi-person-plus" style="font-size:28px; color:white;"></i>
                    <span style="font-weight:800; color:white; font-size:14px;">Soy nuevo</span>
                    <span style="font-size:12px; color:rgba(255,255,255,0.8);">Registrarse gratis</span>
                </a>
            </div>

            <button onclick="document.getElementById('auth-modal').style.display='none'" style="background:none; border:none; color:#999; font-size:14px; font-weight:600; cursor:pointer; padding:8px 16px; border-radius:12px; transition:0.2s;" onmouseover="this.style.color='#666'; this.style.backgroundColor='#f5f5f5'" onmouseout="this.style.color='#999'; this.style.backgroundColor='transparent'">
                Tal vez después
            </button>
        </div>
    </div>


    <script>
    // Shim for potentially stale compiled JS
    window.addLogoutConfirmation = window.addLogoutConfirmation || function() {};

    // =====================================================
    // CART SYSTEM
    // =====================================================
    var CART_STORAGE_KEY = 'mi_carrito_v2';
    var IS_AUTH = {{ Auth::check() ? 'true' : 'false' }};
    var CART_URL = '{{ route("cart") }}';
    var REGISTER_URL = '{{ route("register") }}';

    function cartLoad() {
        try {
            var raw = localStorage.getItem(CART_STORAGE_KEY);
            if (!raw) return [];
            var parsed = JSON.parse(raw);
            return Array.isArray(parsed) ? parsed : [];
        } catch(e) {
            return [];
        }
    }

    function cartSave(items) {
        localStorage.setItem(CART_STORAGE_KEY, JSON.stringify(items));
        cartRefreshBadges();
    }

    function cartRefreshBadges() {
        var items = cartLoad();
        var total = 0;
        for (var i = 0; i < items.length; i++) {
            total += parseInt(items[i].quantity) || 0;
        }
        var badge = document.getElementById('cart-badge');
        var navBadge = document.getElementById('cart-nav-badge');
        if (badge) {
            badge.textContent = total;
            badge.style.display = total > 0 ? 'flex' : 'none';
        }
        if (navBadge) {
            navBadge.textContent = total;
            navBadge.style.display = total > 0 ? 'flex' : 'none';
        }
    }

    function addToCart(id, name, price, image) {
        if (!IS_AUTH) {
            document.getElementById('auth-modal').style.display = 'flex';
            return;
        }

        var idStr = String(id);
        var items = cartLoad();
        var found = false;

        for (var i = 0; i < items.length; i++) {
            if (String(items[i].id) === idStr) {
                items[i].quantity = (parseInt(items[i].quantity) || 0) + 1;
                found = true;
                break;
            }
        }

        if (!found) {
            items.push({
                id: idStr,
                name: String(name),
                price: parseFloat(price) || 0,
                quantity: 1,
                image: String(image || '')
            });
        }

        cartSave(items);
        cartShowToast(name + ' añadido al carrito');

        setTimeout(function() {
            window.location.href = CART_URL;
        }, 700);
    }

    function removeFromCart(id) {
        var idStr = String(id);
        var items = cartLoad().filter(function(item) {
            return String(item.id) !== idStr;
        });
        cartSave(items);
        if (typeof renderFullCart === 'function') renderFullCart();
    }

    function updateCartQuantity(id, delta) {
        var idStr = String(id);
        var items = cartLoad();
        for (var i = 0; i < items.length; i++) {
            if (String(items[i].id) === idStr) {
                items[i].quantity = (parseInt(items[i].quantity) || 0) + delta;
                if (items[i].quantity <= 0) items.splice(i, 1);
                break;
            }
        }
        cartSave(items);
        if (typeof renderFullCart === 'function') renderFullCart();
    }

    function clearCart() {
        if (confirm('¿Vaciar todo el listado?')) {
            cartClear();
        }
    }

    function cartClear() {
        cartSave([]);
        if (typeof renderFullCart === 'function') renderFullCart();
    }

    function cartShowToast(msg) {
        var c = document.getElementById('toast-container');
        if (!c) return;
        var t = document.createElement('div');
        t.style.cssText = 'background:rgba(17,17,17,0.95);color:white;padding:12px 24px;border-radius:16px;font-family:sans-serif;font-size:14px;box-shadow:0 8px 32px rgba(0,0,0,0.3);pointer-events:auto;transition:opacity 0.5s;display:flex;align-items:center;gap:10px;';
        t.innerHTML = '<span style="background:linear-gradient(135deg,#f53003,#ff750f);width:28px;height:28px;border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;">✓</span><span>' + msg + '</span>';
        c.appendChild(t);
        setTimeout(function() { t.style.opacity='0'; setTimeout(function(){ t.remove(); },500); }, 3000);
    }

    // Also expose window aliases for legacy code
    window.addToCart = addToCart;
    window.removeFromCart = removeFromCart;
    window.updateQuantity = updateCartQuantity;
    window.clearCart = clearCart;

    // Init on load
    document.addEventListener('DOMContentLoaded', function() {
        cartRefreshBadges();

        // Listen for buttons with .add-to-cart-btn class
        document.addEventListener('click', function(e) {
            var btn = e.target.closest('.add-to-cart-btn');
            if (!btn) return;
            e.preventDefault();
            e.stopPropagation();
            addToCart(
                btn.dataset.id || btn.getAttribute('data-id'),
                btn.dataset.name || btn.getAttribute('data-name'),
                btn.dataset.price || btn.getAttribute('data-price'),
                btn.dataset.image || btn.getAttribute('data-image')
            );
        });
    });
    </script>

    @stack('scripts')
</body>
</html>
