@extends('layouts.app')
@php $hideNav = true; @endphp

@section('title', 'Daftar Akun - Bakun Cell')

@section('body_class', 'bg-gradient-to-br from-blue-900 via-blue-800 to-blue-600 min-h-screen flex items-center justify-center p-4 py-12')

@section('content')
<div class="w-full max-w-[500px] animate-slide-up">
    {{-- Logo --}}
    <div class="flex items-center justify-center mb-8 space-x-3">
        <div class="w-12 h-12 bg-white/20 backdrop-blur-md rounded-xl flex items-center justify-center border border-white/30 shadow-lg">
            <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
        </div>
        <span class="text-3xl font-extrabold tracking-tight text-white">Bakun <span class="text-blue-200">Cell</span></span>
    </div>

    {{-- Register Card --}}
    <div class="bg-white rounded-[32px] p-8 md:p-10 shadow-2xl">
        <div class="text-center mb-10">
            <h1 class="text-3xl font-black text-gray-900 mb-2">Buat Akun Baru</h1>
            <p class="text-gray-500 font-medium">Daftar untuk menggunakan layanan kami</p>
        </div>

        <form method="POST" action="{{ route('register') }}" class="space-y-5">
            @csrf

            {{-- Name --}}
            <div>
                <label for="name" class="block text-sm font-bold text-gray-700 mb-2 ml-1">Nama Lengkap</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus placeholder="Nama lengkap Anda" 
                    class="w-full px-5 py-4 bg-gray-50 border border-gray-100 rounded-2xl text-gray-700 font-semibold focus:bg-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all outline-none">
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            {{-- Email --}}
            <div>
                <label for="email" class="block text-sm font-bold text-gray-700 mb-2 ml-1">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required placeholder="nama@email.com" 
                    class="w-full px-5 py-4 bg-gray-50 border border-gray-100 rounded-2xl text-gray-700 font-semibold focus:bg-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all outline-none">
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            {{-- Phone --}}
            <div>
                <label for="phone" class="block text-sm font-bold text-gray-700 mb-2 ml-1">No. Telepon</label>
                <input id="phone" type="text" name="phone" value="{{ old('phone') }}" required placeholder="08xxxxxxxxxx" 
                    class="w-full px-5 py-4 bg-gray-50 border border-gray-100 rounded-2xl text-gray-700 font-semibold focus:bg-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all outline-none">
                <x-input-error :messages="$errors->get('phone')" class="mt-2" />
            </div>

            {{-- Password --}}
            <div>
                <label for="password" class="block text-sm font-bold text-gray-700 mb-2 ml-1">Password</label>
                <input id="password" type="password" name="password" required placeholder="Minimal 8 karakter" 
                    class="w-full px-5 py-4 bg-gray-50 border border-gray-100 rounded-2xl text-gray-700 font-semibold focus:bg-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all outline-none">
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            {{-- Confirm Password --}}
            <div>
                <label for="password_confirmation" class="block text-sm font-bold text-gray-700 mb-2 ml-1">Konfirmasi Password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required placeholder="Ulangi password" 
                    class="w-full px-5 py-4 bg-gray-50 border border-gray-100 rounded-2xl text-gray-700 font-semibold focus:bg-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all outline-none">
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>

            {{-- Submit Button --}}
            <div class="pt-2">
                <button type="submit" class="w-full bg-blue-600 text-white py-4 rounded-2xl font-black text-lg hover:bg-blue-700 transition-all shadow-xl shadow-blue-600/30 active:scale-[0.98]">
                    Daftar Sekarang
                </button>
            </div>
        </form>

        <div class="mt-10 text-center">
            <p class="text-gray-500 font-bold text-sm">
                Sudah punya akun? 
                <a href="{{ route('login') }}" class="text-blue-600 hover:underline ml-1">Masuk</a>
            </p>
        </div>
    </div>
</div>
@endsection
