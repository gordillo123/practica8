@extends('layouts.app')

@section('content')
<div class="min-h-[80vh] flex items-center justify-center px-6 py-12">
    <div class="w-full max-w-[480px]">
        {{-- Intro Header --}}
        <div class="text-center mb-10">
            <h1 class="text-4xl font-display font-bold dark:text-white mb-3">
                Crea tu <span class="accent-gradient bg-clip-text text-transparent italic">cuenta</span>
            </h1>
            <p class="text-gray-500 dark:text-gray-400">
                Únete a nuestra comunidad y comienza a comprar hoy
            </p>
        </div>

        {{-- Register Card --}}
        <div class="premium-card p-8 md:p-10 shadow-xl dark:bg-[#161615]">
            <form method="POST" action="{{ route('register') }}" class="space-y-6">
                @csrf

                {{-- Name Field --}}
                <div class="space-y-2">
                    <label for="name" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 ml-1">
                        Nombre Completo
                    </label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="bi bi-person text-gray-400 group-focus-within:text-accent transition-colors"></i>
                        </div>
                        <input id="name" type="text" 
                               class="w-full pl-11 pr-4 py-3 bg-gray-50 dark:bg-white/5 border border-gray-100 dark:border-white/10 rounded-2xl focus:ring-2 focus:ring-accent/20 focus:border-accent outline-none transition-all dark:text-white @error('name') border-red-500 @enderror" 
                               name="name" value="{{ old('name') }}" required autocomplete="name" autofocus
                               placeholder="Tu nombre">
                    </div>
                    @error('name')
                        <p class="text-red-500 text-xs mt-1 font-medium ml-1">{{ $message }}</p>
                    @enderror
                </div>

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
                               class="w-full pl-11 pr-4 py-3 bg-gray-50 dark:bg-white/5 border border-gray-100 dark:border-white/10 rounded-2xl focus:ring-2 focus:ring-accent/20 focus:border-accent outline-none transition-all dark:text-white @error('email') border-red-500 @enderror" 
                               name="email" value="{{ old('email') }}" required autocomplete="email"
                               placeholder="tu@correo.com">
                    </div>
                    @error('email')
                        <p class="text-red-500 text-xs mt-1 font-medium ml-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    {{-- Password Field --}}
                    <div class="space-y-2">
                        <label for="password" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 ml-1">
                            Contraseña
                        </label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="bi bi-shield-lock text-gray-400 group-focus-within:text-accent transition-colors"></i>
                            </div>
                            <input id="password" type="password" 
                                   class="w-full pl-11 pr-4 py-3 bg-gray-50 dark:bg-white/5 border border-gray-100 dark:border-white/10 rounded-2xl focus:ring-2 focus:ring-accent/20 focus:border-accent outline-none transition-all dark:text-white @error('password') border-red-500 @enderror" 
                                   name="password" required autocomplete="new-password"
                                   placeholder="••••••••">
                        </div>
                    </div>

                    {{-- Confirm Password Field --}}
                    <div class="space-y-2">
                        <label for="password-confirm" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 ml-1">
                            Confirmar
                        </label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="bi bi-shield-check text-gray-400 group-focus-within:text-accent transition-colors"></i>
                            </div>
                            <input id="password-confirm" type="password" 
                                   class="w-full pl-11 pr-4 py-3 bg-gray-50 dark:bg-white/5 border border-gray-100 dark:border-white/10 rounded-2xl focus:ring-2 focus:ring-accent/20 focus:border-accent outline-none transition-all dark:text-white" 
                                   name="password_confirmation" required autocomplete="new-password"
                                   placeholder="••••••••">
                        </div>
                    </div>
                </div>
                @error('password')
                    <p class="text-red-500 text-xs mt-1 font-medium ml-1">{{ $message }}</p>
                @enderror

                {{-- Submit Button --}}
                <button type="submit" id="registerBtn" class="w-full py-4 accent-gradient text-white font-bold rounded-2xl shadow-lg shadow-accent/20 hover:scale-[1.02] active:scale-[0.98] transition-all duration-300 text-lg flex items-center justify-center gap-2">
                    Crear Cuenta
                </button>
            </form>
        </div>

        {{-- Footer Link --}}
        <div class="mt-8 text-center">
            <p class="text-gray-500 dark:text-gray-400">
                ¿Ya tienes una cuenta? 
                <a href="{{ route('login') }}" class="font-bold text-accent hover:underline">
                    Inicia sesión aquí
                </a>
            </p>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.querySelector('form');
        const submitBtn = document.getElementById('registerBtn');
        const originalText = submitBtn.innerHTML;
        let isSubmitting = false;

        form.addEventListener('submit', function(e) {
            if (isSubmitting) {
                e.preventDefault();
                return false;
            }
            isSubmitting = true;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Registrando...';

            setTimeout(function() {
                if (document.querySelector('.text-red-500')) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalText;
                    isSubmitting = false;
                }
            }, 1500);
        });
    });
</script>
@endpush
@endsection
