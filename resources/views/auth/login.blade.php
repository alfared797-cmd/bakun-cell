@extends('layouts.app')
@php $hideNav = true; @endphp

@section('title', 'Login - Bakun Cell')

@section('body_class', 'bg-gradient-to-br from-blue-900 via-blue-800 to-blue-600 min-h-screen flex items-center justify-center p-4')

@section('content')
<div class="w-full max-w-[450px] animate-slide-up">
    {{-- Logo --}}
    <div class="flex items-center justify-center mb-8 space-x-3">
        <div class="w-12 h-12 bg-white/20 backdrop-blur-md rounded-xl flex items-center justify-center border border-white/30 shadow-lg">
            <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
        </div>
        <span class="text-3xl font-extrabold tracking-tight text-white">Bakun <span class="text-blue-200">Cell</span></span>
    </div>

    {{-- Login Card --}}
    <div class="bg-white rounded-[32px] p-8 md:p-10 shadow-2xl">
        <div class="text-center mb-10">
            <h1 class="text-3xl font-black text-gray-900 mb-2">Selamat Datang!</h1>
            <p class="text-gray-500 font-medium">Masuk ke akun Anda untuk melanjutkan</p>
        </div>

        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" class="space-y-6">
            @csrf

            {{-- Email --}}
            <div>
                <label for="email" class="block text-sm font-bold text-gray-700 mb-2 ml-1">Email</label>
                <div class="relative">
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="nama@email.com" 
                        class="w-full px-5 py-4 bg-gray-50 border border-gray-100 rounded-2xl text-gray-700 font-semibold focus:bg-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all outline-none">
                </div>
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            {{-- Password --}}
            <div>
                <div class="flex justify-between items-center mb-2 ml-1">
                    <label for="password" class="block text-sm font-bold text-gray-700">Password</label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-xs font-bold text-blue-600 hover:underline">Lupa Password?</a>
                    @endif
                </div>
                <div class="relative flex items-center">
                    <input id="password" type="password" name="password" required placeholder="••••••••" 
                        class="w-full px-5 py-4 pr-14 bg-gray-50 border border-gray-100 rounded-2xl text-gray-700 font-semibold focus:bg-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all outline-none">
                    <button type="button" onclick="togglePasswordVisibility()" class="absolute right-4 text-gray-400 hover:text-blue-600 transition-colors focus:outline-none">
                        <svg id="eye-icon" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <!-- Eye icon path -->
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                    </button>
                </div>
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
                
                <script>
                    function togglePasswordVisibility() {
                        const passwordField = document.getElementById('password');
                        const eyeIcon = document.getElementById('eye-icon');
                        if (passwordField.type === 'password') {
                            passwordField.type = 'text';
                            // Swapped to Eye Slash (hidden) icon
                            eyeIcon.innerHTML = `
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                            `;
                        } else {
                            passwordField.type = 'password';
                            // Back to regular Eye icon
                            eyeIcon.innerHTML = `
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            `;
                        }
                    }
                </script>
            </div>

            {{-- Remember Me --}}
            <div class="flex items-center ml-1">
                <input id="remember_me" type="checkbox" name="remember" class="w-5 h-5 rounded-lg border-gray-200 text-blue-600 focus:ring-blue-500/20 transition-all cursor-pointer">
                <label for="remember_me" class="ml-3 text-sm font-bold text-gray-500 cursor-pointer">Ingat saya</label>
            </div>

            {{-- Submit Button --}}
            <button type="submit" class="w-full bg-blue-600 text-white py-4 rounded-2xl font-black text-lg hover:bg-blue-700 transition-all shadow-xl shadow-blue-600/30 active:scale-[0.98]">
                Masuk
            </button>
        </form>

        <div class="mt-10 text-center">
            <p class="text-gray-500 font-bold text-sm">
                Belum punya akun? 
                <a href="{{ route('register') }}" class="text-blue-600 hover:underline ml-1">Daftar Sekarang</a>
            </p>
        </div>
    </div>
</div>
@endsection
