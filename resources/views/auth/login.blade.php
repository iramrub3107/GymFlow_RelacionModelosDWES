@extends('layouts.app')

@section('content')
<div class="min-h-[75vh] flex flex-col items-center justify-center px-4">
    <div class="w-full max-w-md bg-white p-8 rounded-2xl border border-gray-100 shadow-sm space-y-6">
        
        <div class="text-center space-y-2">
            <h2 class="text-3xl font-black text-gray-900 tracking-tight">Inicia sesión en GymFlow</h2>
            <p class="text-sm text-gray-500">Introduce tus credenciales para acceder a tu zona de entrenamiento</p>
        </div>

        <form action="{{ route('login') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-1">Tu correo</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                       class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm outline-none focus:border-indigo-500 transition-all bg-gray-50/30">
            </div>

            <div>
                <label for="password" class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-1">Tu contraseña</label>
                <div class="relative flex items-center">
                    <input type="password" id="password" name="password" required
                           class="w-full px-4 py-2.5 pr-12 rounded-xl border border-gray-200 text-sm outline-none focus:border-indigo-500 transition-all bg-gray-50/30">
                    
                    <button type="button" id="togglePassword" class="absolute right-4 text-gray-400 hover:text-indigo-600 transition cursor-pointer select-none">
                        <svg id="eyeOpenIcon" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                        <svg id="eyeCloseIcon" class="w-5 h-5 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a10.025 10.025 0 014.132-5.4M9.9 4.24a9.13 9.13 0 012.1-.24c4.478 0 8.268 2.943 9.542 7a10.025 10.025 0 01-4.132 5.4M15 12a3 3 0 11-6 0 3 3 0 016 0zm-9.9 9l13.8-13.8" />
                        </svg>
                    </button>
                </div>
            </div>

            <div class="flex items-center justify-between pt-1">
                <label class="flex items-center gap-2 cursor-pointer select-none">
                    <input type="checkbox" name="remember" class="w-4 h-4 text-indigo-600 border-gray-300 rounded-md focus:ring-indigo-500">
                    <span class="text-xs font-semibold text-gray-500">Recuérdame</span>
                </label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-xs font-bold text-indigo-600 hover:underline">¿Olvidaste tu contraseña?</a>
                @endif
            </div>

            <button type="submit" class="w-full mt-2 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl text-sm shadow-sm hover:shadow transition-all tracking-wide">
                Entrar a entrenar
            </button>
        </form>

    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const passwordInput = document.getElementById('password');
        const toggleButton = document.getElementById('togglePassword');
        const eyeOpenIcon = document.getElementById('eyeOpenIcon');
        const eyeCloseIcon = document.getElementById('eyeCloseIcon');

        toggleButton.addEventListener('click', function () {
            // Para que podamos ver la contraseña, cambiamos el input
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeOpenIcon.classList.add('hidden');
                eyeCloseIcon.classList.remove('hidden');
            } else {
                passwordInput.type = 'password';
                eyeOpenIcon.classList.remove('hidden');
                eyeCloseIcon.classList.add('hidden');
            }
        });
    });
</script>
@endsection