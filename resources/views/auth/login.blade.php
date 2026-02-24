@extends('layouts.app')

@section('content')
<div class="min-h-[80vh] flex items-center justify-center px-6 py-12">
    <div class="w-full max-w-[440px]">
        {{-- Intro Header --}}
        <div class="text-center mb-10">
            <h1 class="text-4xl font-display font-bold dark:text-white mb-3">
                Bienvenido <span class="accent-gradient bg-clip-text text-transparent italic">de nuevo</span>
            </h1>
            <p class="text-gray-500 dark:text-gray-400">
                Ingresa tus credenciales para acceder a tu cuenta
            </p>
        </div>

        {{-- Login Card --}}
        <div class="premium-card p-8 md:p-10 shadow-xl dark:bg-[#161615]">
            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf

                {{-- Email Field --}}
                <div class="space-y-2">
                    <label for="email" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 ml-1">
                        Correo Electrónico
                    </label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="bi bi-envelope text-gray-400 group-focus-within:text-accent transition-colors"></i>
                        </div>
                        <input id="email" type="email" 
                               class="w-full pl-11 pr-4 py-3.5 bg-gray-50 dark:bg-white/5 border border-gray-100 dark:border-white/10 rounded-2xl focus:ring-2 focus:ring-accent/20 focus:border-accent outline-none transition-all dark:text-white @error('email') border-red-500 @enderror" 
                               name="email" value="{{ old('email') }}" required autocomplete="email" autofocus
                               placeholder="tu@correo.com">
                    </div>
                    @error('email')
                        <p class="text-red-500 text-xs mt-1 font-medium ml-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Password Field --}}
                <div class="space-y-2">
                    <div class="flex items-center justify-between px-1">
                        <label for="password" class="block text-sm font-semibold text-gray-700 dark:text-gray-300">
                            Contraseña
                        </label>
                        @if (Route::has('password.request'))
                            <a class="text-xs font-semibold text-accent hover:underline" href="{{ route('password.request') }}">
                                ¿La olvidaste?
                            </a>
                        @endif
                    </div>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="bi bi-shield-lock text-gray-400 group-focus-within:text-accent transition-colors"></i>
                        </div>
                        <input id="password" type="password" 
                               class="w-full pl-11 pr-4 py-3.5 bg-gray-50 dark:bg-white/5 border border-gray-100 dark:border-white/10 rounded-2xl focus:ring-2 focus:ring-accent/20 focus:border-accent outline-none transition-all dark:text-white @error('password') border-red-500 @enderror" 
                               name="password" required autocomplete="current-password"
                               placeholder="••••••••">
                    </div>
                    @error('password')
                        <p class="text-red-500 text-xs mt-1 font-medium ml-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Remember Me --}}
                <div class="flex items-center ml-1">
                    <input class="w-4 h-4 text-accent border-gray-300 rounded focus:ring-accent cursor-pointer" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                    <label class="ml-2 block text-sm text-gray-600 dark:text-gray-400 cursor-pointer" for="remember">
                        Mantener sesión iniciada
                    </label>
                </div>

                {{-- Submit Button --}}
                <button type="submit" class="w-full py-4 accent-gradient text-white font-bold rounded-2xl shadow-lg shadow-accent/20 hover:scale-[1.02] active:scale-[0.98] transition-all duration-300 text-lg">
                    Iniciar Sesión
                </button>
            </form>
        </div>

        {{-- Footer Link --}}
        <div class="mt-8 text-center">
            <p class="text-gray-500 dark:text-gray-400">
                ¿No tienes cuenta? 
                <a href="{{ route('register') }}" class="font-bold text-accent hover:underline">
                    Regístrate gratis
                </a>
            </p>
        </div>
    </div>
</div>
@endsection
