@extends('layouts.app')
@php $hideNav = true; @endphp

@section('title', 'Bakun Cell - Jasa Service HP & Laptop Profesional')

@section('body_class', 'landing-page-active')

@section('content')

{{-- NAVBAR --}}
<nav id="navbar" class="fixed top-0 left-0 right-0 z-50 transition-all duration-500 bg-transparent">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20">
            <a href="/" class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-gradient-to-br from-blue-600 to-blue-400 rounded-xl flex items-center justify-center shadow-lg">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                </div>
                <span class="text-2xl font-extrabold tracking-tight"><span class="text-blue-600">Bakun</span><span id="nav-text" class="text-white"> Cell</span></span>
            </a>
            <div class="hidden md:flex items-center space-x-1">
                <a href="#tentang" class="nav-link px-4 py-2 rounded-lg text-sm font-medium text-white/90 hover:text-white hover:bg-white/10 transition-all">Tentang Kami</a>
                <a href="#layanan" class="nav-link px-4 py-2 rounded-lg text-sm font-medium text-white/90 hover:text-white hover:bg-white/10 transition-all">Layanan</a>
                <a href="#info" class="nav-link px-4 py-2 rounded-lg text-sm font-medium text-white/90 hover:text-white hover:bg-white/10 transition-all">Info</a>
                @auth
                    <a href="/dashboard/{{ auth()->user()->role }}" class="ml-2 px-5 py-2.5 bg-white text-blue-600 rounded-xl text-sm font-semibold hover:bg-blue-50 transition-all shadow-lg shadow-blue-500/20">Dashboard</a>
                @else
                    <a href="/login" id="nav-login-btn" class="ml-2 px-5 py-2.5 border-2 border-white/30 text-white rounded-xl text-sm font-semibold hover:bg-white/10 transition-all">Login</a>
                    <a href="/register" class="px-5 py-2.5 bg-white text-blue-600 rounded-xl text-sm font-semibold hover:bg-blue-50 transition-all shadow-lg shadow-blue-500/20">Registrasi</a>
                @endauth
            </div>
            <button id="mobile-menu-btn" class="md:hidden text-white p-2">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
        </div>
    </div>
    <div id="mobile-menu" class="hidden md:hidden bg-white/95 backdrop-blur-xl border-t border-blue-100 shadow-xl">
        <div class="px-4 py-4 space-y-2">
            <a href="#tentang" class="block px-4 py-3 rounded-xl text-gray-700 font-medium hover:bg-blue-50 transition">Tentang Kami</a>
            <a href="#layanan" class="block px-4 py-3 rounded-xl text-gray-700 font-medium hover:bg-blue-50 transition">Layanan</a>
            <a href="#info" class="block px-4 py-3 rounded-xl text-gray-700 font-medium hover:bg-blue-50 transition">Info</a>
            @auth
                <a href="/dashboard/{{ auth()->user()->role }}" class="block px-4 py-3 bg-blue-600 text-white text-center rounded-xl font-semibold">Dashboard</a>
            @else
                <a href="/login" class="block px-4 py-3 border-2 border-blue-600 text-blue-600 text-center rounded-xl font-semibold">Login</a>
                <a href="/register" class="block px-4 py-3 bg-blue-600 text-white text-center rounded-xl font-semibold">Registrasi</a>
            @endauth
        </div>
    </div>
</nav>

{{-- HERO SECTION --}}
<section class="relative min-h-screen flex items-center overflow-hidden bg-gradient-to-br from-blue-900 via-blue-800 to-blue-600">
    {{-- Background Elements --}}
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute top-20 left-10 w-72 h-72 bg-blue-400/20 rounded-full blur-3xl animate-float"></div>
        <div class="absolute bottom-20 right-10 w-96 h-96 bg-blue-300/15 rounded-full blur-3xl animate-float-reverse"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-blue-500/10 rounded-full blur-3xl animate-pulse"></div>
        {{-- Grid pattern --}}
        <div class="absolute inset-0 opacity-[0.03]" style="background-image: linear-gradient(rgba(255,255,255,.1) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.1) 1px, transparent 1px); background-size: 60px 60px;"></div>
        {{-- Particles --}}
        @for($i = 0; $i < 15; $i++)
        <div class="absolute rounded-full bg-white/20 animate-particle" style="width: {{ rand(4,10) }}px; height: {{ rand(4,10) }}px; top: {{ rand(10,90) }}%; left: {{ rand(5,95) }}%; animation-duration: {{ rand(5,12) }}s; animation-delay: {{ rand(0,5) }}s;"></div>
        @endfor
    </div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-32">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            {{-- Left Content --}}
            <div class="text-center lg:text-left">
                <div class="animate-slide-up">
                    <span class="inline-flex items-center px-4 py-1.5 rounded-full text-sm font-medium bg-white/10 text-blue-200 border border-white/20 mb-6 backdrop-blur-sm">
                        <span class="w-2 h-2 bg-green-400 rounded-full mr-2 animate-pulse"></span>
                        Buka Setiap Hari 08:00 - 21:00
                    </span>
                </div>
                <h1 class="animate-slide-up delay-200 text-4xl sm:text-5xl lg:text-6xl font-black text-white leading-tight mb-6">
                    Solusi Terbaik<br>
                    <span class="bg-gradient-to-r from-blue-200 via-blue-100 to-white bg-clip-text text-transparent">Service HP &amp; Laptop</span><br>
                    Profesional
                </h1>
                <p class="animate-slide-up delay-300 text-lg text-blue-100/80 mb-10 max-w-lg mx-auto lg:mx-0 leading-relaxed">
                    Bakun Cell memberikan layanan perbaikan handphone dan laptop berkualitas tinggi dengan teknisi bersertifikat dan garansi resmi.
                </p>
                <div class="animate-slide-up delay-400 flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                    <a href="#layanan" class="group px-8 py-4 bg-white text-blue-700 rounded-2xl font-bold text-lg hover:bg-blue-50 transition-all shadow-2xl shadow-blue-900/30 flex items-center justify-center gap-2">
                        Lihat Layanan
                        <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                    <a href="https://wa.me/6282335416749" class="px-8 py-4 border-2 border-white/30 text-white rounded-2xl font-bold text-lg hover:bg-white/10 transition-all flex items-center justify-center gap-2 backdrop-blur-sm">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/><path d="M12 0C5.373 0 0 5.373 0 12c0 2.625.846 5.059 2.284 7.034L.789 23.492a.75.75 0 00.913.913l4.458-1.495A11.952 11.952 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 22c-2.336 0-4.512-.767-6.262-2.064l-.348-.27-3.636 1.22 1.22-3.636-.27-.348A9.96 9.96 0 012 12C2 6.477 6.477 2 12 2s10 4.477 10 10-4.477 10-10 10z"/></svg>
                        Hubungi Kami
                    </a>
                </div>
                {{-- Stats --}}
                <div class="animate-slide-up delay-500 mt-14 grid grid-cols-3 gap-6">
                    <div class="text-center lg:text-left">
                        <div class="text-3xl font-black text-white">5K+</div>
                        <div class="text-sm text-blue-200/70 mt-1">Device Diperbaiki</div>
                    </div>
                    <div class="text-center lg:text-left">
                        <div class="text-3xl font-black text-white">98%</div>
                        <div class="text-sm text-blue-200/70 mt-1">Pelanggan Puas</div>
                    </div>
                    <div class="text-center lg:text-left">
                        <div class="text-3xl font-black text-white">10+</div>
                        <div class="text-sm text-blue-200/70 mt-1">Teknisi Ahli</div>
                    </div>
                </div>
            </div>

            {{-- Right: Animated Device Illustration --}}
            <div class="hidden lg:block relative">
                <div class="relative w-full h-[500px]">
                    {{-- Rotating ring --}}
                    <div class="absolute inset-0 flex items-center justify-center">
                        <div class="w-80 h-80 border-2 border-dashed border-white/10 rounded-full animate-rotate-slow"></div>
                    </div>
                    <div class="absolute inset-0 flex items-center justify-center">
                        <div class="w-[400px] h-[400px] border border-white/5 rounded-full animate-rotate-slow" style="animation-direction: reverse; animation-duration: 30s;"></div>
                    </div>
                    {{-- Phone SVG --}}
                    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 animate-float">
                        <div class="relative">
                            <div class="w-48 h-80 bg-gradient-to-br from-gray-800 to-gray-900 rounded-[2rem] p-2 shadow-2xl shadow-black/50 animate-pulse-glow">
                                <div class="w-full h-full bg-gradient-to-br from-blue-500 to-blue-700 rounded-[1.5rem] flex flex-col items-center justify-center overflow-hidden relative">
                                    <div class="absolute top-0 left-0 right-0 h-8 bg-black/20 flex items-center justify-center">
                                        <div class="w-16 h-4 bg-black/30 rounded-full"></div>
                                    </div>
                                    <svg class="w-16 h-16 text-white/90 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    <span class="text-white text-sm font-bold">REPAIRING...</span>
                                    <div class="mt-3 w-24 h-2 bg-white/20 rounded-full overflow-hidden">
                                        <div class="h-full bg-white rounded-full animate-shimmer" style="width: 70%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- Laptop SVG --}}
                    <div class="absolute bottom-8 left-4 animate-float-reverse">
                        <div class="w-44 h-28 bg-gradient-to-br from-gray-700 to-gray-800 rounded-t-lg p-1 shadow-xl">
                            <div class="w-full h-full bg-gradient-to-br from-blue-400 to-blue-600 rounded-t-md flex items-center justify-center">
                                <svg class="w-10 h-10 text-white/80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            </div>
                        </div>
                        <div class="w-52 h-3 bg-gradient-to-r from-gray-600 to-gray-700 rounded-b-lg -ml-4 shadow-lg"></div>
                    </div>
                    {{-- Floating tool icons --}}
                    <div class="absolute top-16 right-8 animate-bounce-subtle delay-200">
                        <div class="w-14 h-14 bg-white/10 backdrop-blur-sm rounded-2xl flex items-center justify-center border border-white/20 shadow-lg">
                            <svg class="w-7 h-7 text-yellow-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 4a2 2 0 114 0v1a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-1a2 2 0 100 4h1a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-1a2 2 0 10-4 0v1a1 1 0 01-1 1H7a1 1 0 01-1-1v-3a1 1 0 00-1-1H4a2 2 0 110-4h1a1 1 0 001-1V7a1 1 0 011-1h3a1 1 0 001-1V4z"/></svg>
                        </div>
                    </div>
                    <div class="absolute bottom-32 right-16 animate-bounce-subtle delay-500">
                        <div class="w-14 h-14 bg-white/10 backdrop-blur-sm rounded-2xl flex items-center justify-center border border-white/20 shadow-lg">
                            <svg class="w-7 h-7 text-green-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                    </div>
                    <div class="absolute top-32 left-2 animate-bounce-subtle delay-700">
                        <div class="w-14 h-14 bg-white/10 backdrop-blur-sm rounded-2xl flex items-center justify-center border border-white/20 shadow-lg">
                            <svg class="w-7 h-7 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- Wave divider --}}
    <div class="absolute bottom-0 left-0 right-0">
        <svg viewBox="0 0 1440 120" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0 120L48 108C96 96 192 72 288 66C384 60 480 72 576 78C672 84 768 84 864 78C960 72 1056 60 1152 60C1248 60 1344 72 1392 78L1440 84V120H1392C1344 120 1248 120 1152 120C1056 120 960 120 864 120C768 120 672 120 576 120C480 120 384 120 288 120C192 120 96 120 48 120H0Z" fill="white"/></svg>
    </div>
</section>

{{-- TENTANG KAMI --}}
<section id="tentang" class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            <div>
                <span class="text-blue-600 font-semibold text-sm tracking-widest uppercase">Tentang Kami</span>
                <h2 class="mt-3 text-4xl font-black text-gray-900 leading-tight">Kenapa Memilih<br><span class="gradient-text">Bakun Cell?</span></h2>
                <p class="mt-6 text-gray-600 leading-relaxed text-lg">Bakun Cell adalah pusat service handphone dan laptop terpercaya yang telah melayani ribuan pelanggan. Kami berkomitmen memberikan layanan terbaik dengan teknisi berpengalaman dan spare part berkualitas.</p>
                <div class="mt-10 space-y-5">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-900">Garansi Resmi</h3>
                            <p class="text-gray-500 text-sm mt-1">Setiap perbaikan dilengkapi garansi untuk ketenangan Anda</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-900">Pengerjaan Cepat</h3>
                            <p class="text-gray-500 text-sm mt-1">Estimasi waktu pengerjaan yang jelas dan tepat waktu</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-900">Teknisi Bersertifikat</h3>
                            <p class="text-gray-500 text-sm mt-1">Tim teknisi ahli berpengalaman lebih dari 5 tahun</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="relative flex items-center justify-center p-2 sm:p-4 card-tentang-wrapper" style="height: 450px;">
                <div class="relative w-full max-w-lg h-full rounded-[2rem] overflow-hidden shadow-2xl card-tentang cursor-pointer">
                    <img src="{{ asset('images/tentang.jpg') }}" alt="Teknisi Bakun Cell" class="w-full h-full object-cover img-tentang">
                    <div class="absolute inset-0 overlay-tentang"></div>
                    <div class="absolute bottom-6 left-6 right-6 text-tentang">
                        <div class="bg-white/20 backdrop-blur-md rounded-xl p-5 border border-white/30 text-white shadow-lg">
                            <p class="font-bold text-lg flex items-center gap-2">
                                Professional Service
                                <svg class="w-5 h-5 text-blue-300" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                            </p>
                            <p class="text-sm text-blue-100 mt-1">Berpengalaman menangani berbagai jenis kerusakan perangkat Anda.</p>
                        </div>
                    </div>
                </div>
                <style>
                    @media (min-width: 1024px) { .card-tentang-wrapper { height: 500px !important; } }
                    .card-tentang { transition: all 0.5s ease; box-shadow: 0 25px 50px -12px rgba(30, 58, 138, 0.25); }
                    .card-tentang:hover { transform: translateY(-12px); box-shadow: 0 25px 50px -12px rgba(59, 130, 246, 0.4); }
                    .img-tentang { transition: transform 0.7s ease; }
                    .card-tentang:hover .img-tentang { transform: scale(1.1); }
                    .overlay-tentang { 
                        background: linear-gradient(to top, rgba(30, 58, 138, 0.9), rgba(30, 58, 138, 0.3), transparent); 
                        opacity: 0.4; transition: opacity 0.7s ease-out; 
                    }
                    .card-tentang:hover .overlay-tentang { opacity: 1; }
                    .text-tentang { transform: translateY(48px); opacity: 0; transition: all 0.5s ease-out; }
                    .card-tentang:hover .text-tentang { transform: translateY(0); opacity: 1; }
                </style>
            </div>
        </div>
    </div>
</section>

{{-- LAYANAN / SERVICES --}}
{{-- ===== SERVICE MODALS ===== --}}
@php
$serviceDetails = [
    [
        'id'       => 'modal-lcd',
        'title'    => 'Ganti LCD / Layar',
        'badge'    => 'Display Repair',
        'image'    => 'gambar-chart-lcd.png',
        'desc'     => 'Layanan penggantian LCD dan layar sentuh untuk semua jenis handphone dan laptop. Kami menggunakan komponen original maupun OEM berkualitas tinggi yang telah melalui proses seleksi ketat.',
        'color'    => 'from-blue-500 to-blue-700',
        'features' => [
            'LCD original & OEM tersedia',
            'Garansi penggantian 30 hari',
            'Pengerjaan cepat 1-2 jam',
            'Teknisi berpengalaman & bersertifikat',
            'Tersedia untuk semua merek HP & Laptop',
            'Uji kelayakan sebelum dipasang',
        ],
        'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>',
    ],
    [
        'id'       => 'modal-baterai',
        'title'    => 'Ganti Baterai',
        'badge'    => 'Battery Replacement',
        'image'    => 'gambar-chart-baterai.png',
        'desc'     => 'Baterai yang menurun drastis atau tidak dapat terisi? Kami menyediakan layanan penggantian baterai original untuk semua merek dengan proses yang aman dan cepat.',
        'color'    => 'from-amber-500 to-orange-600',
        'features' => [
            'Baterai original & bergaransi',
            'Proses penggantian aman & cepat',
            'Kapasitas baterai diuji ulang',
            'Tersedia untuk semua merek HP & Laptop',
            'Garansi baterai hingga 3 bulan',
            'Konsultasi gratis sebelum penggantian',
        ],
        'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z"/>',
    ],
    [
        'id'       => 'modal-software',
        'title'    => 'Perbaikan Software',
        'badge'    => 'Software Service',
        'image'    => 'gambar-chart-software.png',
        'desc'     => 'Masalah pada sistem operasi, virus, atau software? Tim kami siap menangani install ulang OS, flashing firmware, rootin, unlock bootloader, dan berbagai layanan software lainnya.',
        'color'    => 'from-green-500 to-emerald-600',
        'features' => [
            'Install ulang OS Android & iOS',
            'Flashing & Update firmware',
            'Hapus virus & malware',
            'Unlock bootloader & root',
            'Backup & restore data',
            'Aktivasi sistem & aplikasi',
        ],
        'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/>',
    ],
    [
        'id'       => 'modal-hardware',
        'title'    => 'Perbaikan Hardware',
        'badge'    => 'Hardware Repair',
        'image'    => 'gambar-chart-hardware.png',
        'desc'     => 'Kerusakan pada komponen fisik perangkat Anda? Kami menangani perbaikan level komponen seperti IC, motherboard, konektor, tombol fisik, kamera, speaker, dan mikrofon.',
        'color'    => 'from-red-500 to-rose-600',
        'features' => [
            'Perbaikan IC & chip motherboard',
            'Ganti konektor charger & headphone',
            'Perbaikan tombol power & volume',
            'Servis kamera depan & belakang',
            'Perbaikan speaker & mikrofon',
            'Diagnosa kerusakan gratis',
        ],
        'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>',
    ],
    [
        'id'       => 'modal-recovery',
        'title'    => 'Recovery Data',
        'badge'    => 'Data Recovery',
        'image'    => 'gambar-chart-recovery.png',
        'desc'     => 'Kehilangan data penting akibat perangkat mati, rusak, atau terhapus? Kami memiliki tools khusus untuk memulihkan data dari berbagai kondisi kerusakan.',
        'color'    => 'from-purple-500 to-violet-600',
        'features' => [
            'Pemulihan data HP mati total',
            'Recovery foto, video & dokumen',
            'Pemulihan dari memori & SD Card rusak',
            'Proses aman tanpa merusak data lain',
            'Tingkat keberhasilan tinggi',
            'Konsultasi awal gratis',
        ],
        'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"/>',
    ],
    [
        'id'       => 'modal-cleaning',
        'title'    => 'Cleaning & Maintenance',
        'badge'    => 'Device Maintenance',
        'image'    => 'gambar-chart-cleaning.png',
        'desc'     => 'Perangkat Anda lambat, panas berlebih, atau kipas berisik? Layanan cleaning kami akan membersihkan debu, mengganti pasta thermal, dan melakukan perawatan menyeluruh agar performa kembali optimal.',
        'color'    => 'from-cyan-500 to-teal-600',
        'features' => [
            'Pembersihan debu internal menyeluruh',
            'Penggantian pasta thermal prosesor',
            'Pembersihan kipas & heatsink',
            'Uji suhu & performa setelah servis',
            'Pembersihan port & konektor',
            'Cocok untuk laptop & PC gaming',
        ],
        'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>',
    ],
];
@endphp

{{-- Modals --}}
@foreach($serviceDetails as $svc)
<div id="{{ $svc['id'] }}" class="fixed inset-0 z-[999] hidden items-center justify-center p-4">
    {{-- Backdrop --}}
    <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="closeModal('{{ $svc['id'] }}')"></div>
    {{-- Modal Card --}}
    <div class="relative bg-white rounded-[2.5rem] shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-y-auto animate-slide-up">
        {{-- Image Header --}}
        <div class="relative h-56 bg-gradient-to-br {{ $svc['color'] }} rounded-t-[2.5rem] overflow-hidden flex items-center justify-center">
            <img src="{{ asset('images/' . $svc['image']) }}" alt="{{ $svc['title'] }}" 
                 class="absolute inset-0 w-full h-full object-cover mix-blend-overlay opacity-60"
                 onerror="this.style.display='none'">
            <div class="relative text-center px-6">
                <div class="w-20 h-20 bg-white/20 rounded-3xl flex items-center justify-center mx-auto mb-4 border border-white/30 backdrop-blur-sm">
                    <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">{!! $svc['icon'] !!}</svg>
                </div>
            </div>
            {{-- Close button --}}
            <button onclick="closeModal('{{ $svc['id'] }}')" class="absolute top-5 right-5 w-10 h-10 bg-white/20 hover:bg-white/30 rounded-full flex items-center justify-center border border-white/30 text-white transition-all backdrop-blur-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        {{-- Content --}}
        <div class="p-8">
            <div class="mb-1">
                <span class="inline-block px-3 py-1 rounded-full text-xs font-black uppercase tracking-widest bg-blue-50 text-blue-600 border border-blue-100">{{ $svc['badge'] }}</span>
            </div>
            <h3 class="text-2xl font-black text-gray-900 mt-3 mb-4">{{ $svc['title'] }}</h3>
            <p class="text-gray-500 leading-relaxed mb-8">{{ $svc['desc'] }}</p>
            {{-- Features --}}
            <div class="bg-gray-50 rounded-2xl p-6 mb-8">
                <h4 class="text-sm font-black text-gray-900 uppercase tracking-widest mb-5">Yang Kami Tangani</h4>
                <ul class="space-y-3">
                    @foreach($svc['features'] as $feat)
                    <li class="flex items-center gap-3 text-gray-700 text-sm font-medium">
                        <div class="w-5 h-5 bg-gradient-to-br {{ $svc['color'] }} rounded-full flex items-center justify-center shrink-0">
                            <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        {{ $feat }}
                    </li>
                    @endforeach
                </ul>
            </div>
            {{-- CTA --}}
            <a href="https://wa.me/6282335416749?text=Halo%2C%20saya%20ingin%20konsultasi%20tentang%20layanan%20{{ urlencode($svc['title']) }}" 
               target="_blank"
               class="flex items-center justify-center gap-3 w-full bg-gradient-to-r {{ $svc['color'] }} text-white py-4 rounded-2xl font-black text-lg hover:opacity-90 transition-all shadow-xl active:scale-[0.98]">
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/></svg>
                Konsultasi via WhatsApp
            </a>
        </div>
    </div>
</div>
@endforeach

{{-- Service Section --}}
<section id="layanan" class="py-24 bg-gradient-to-b from-white to-blue-50/50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="text-blue-600 font-semibold text-sm tracking-widest uppercase">Layanan Kami</span>
            <h2 class="mt-3 text-4xl font-black text-gray-900">Layanan Service <span class="gradient-text">Profesional</span></h2>
            <p class="mt-4 text-gray-500 text-lg max-w-2xl mx-auto">Berbagai layanan perbaikan handphone dan laptop dengan kualitas terjamin</p>
        </div>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($serviceDetails as $svc)
            <div class="service-card group bg-white rounded-3xl p-8 shadow-lg shadow-gray-200/50 border border-gray-100 hover:border-blue-200 relative overflow-hidden cursor-pointer" onclick="openModal('{{ $svc['id'] }}')">
                <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br {{ $svc['color'] }} opacity-5 rounded-full -translate-y-8 translate-x-8 group-hover:scale-150 transition-transform duration-700"></div>
                <div class="w-16 h-16 bg-gradient-to-br {{ $svc['color'] }} rounded-2xl flex items-center justify-center mb-6 shadow-lg relative">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">{!! $svc['icon'] !!}</svg>
                    <div class="absolute inset-0 bg-white/20 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity"></div>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">{{ $svc['title'] }}</h3>
                <p class="text-gray-500 leading-relaxed text-sm">{{ $svc['desc'] }}</p>
                <div class="mt-6 flex items-center text-blue-600 font-semibold text-sm group-hover:gap-3 gap-2 transition-all">
                    <span>Selengkapnya</span>
                    <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- LOCATION & CONTACT SECTION (Minimalist Version) --}}
<section id="lokasi" class="py-20 bg-[#0a0f1d] relative overflow-hidden">
    {{-- Subtle ambient glows --}}
    <div class="absolute top-0 right-0 w-[400px] h-[400px] bg-blue-600/10 rounded-full blur-[100px] -translate-y-1/2 translate-x-1/4"></div>
    <div class="absolute bottom-0 left-0 w-[300px] h-[300px] bg-blue-500/10 rounded-full blur-[80px] translate-y-1/4 -translate-x-1/4"></div>
    
    <div class="relative max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white/5 backdrop-blur-3xl rounded-[3rem] border border-white/10 overflow-hidden shadow-2xl">
            <div class="grid lg:grid-cols-5 items-stretch">
                {{-- Left Side: Info (2/5 columns) --}}
                <div class="lg:col-span-2 p-8 lg:p-12 flex flex-col justify-center bg-gradient-to-br from-white/[0.03] to-transparent">
                    <div class="mb-10">
                        <span class="inline-block px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest bg-blue-500/10 text-blue-400 border border-blue-500/20 mb-4">Pusat Layanan</span>
                        <h2 class="text-3xl font-black text-white leading-tight">Hubungi &<br><span class="text-blue-500">Kunjungi Kami</span></h2>
                    </div>

                    <div class="space-y-8">
                        {{-- Address --}}
                        <div class="flex gap-5 group">
                            <div class="w-12 h-12 bg-white/5 rounded-2xl flex items-center justify-center shrink-0 border border-white/10 group-hover:bg-blue-600/20 group-hover:border-blue-500/30 transition-all duration-300">
                                <svg class="w-6 h-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </div>
                            <div>
                                <p class="text-[10px] font-black text-blue-400/60 uppercase tracking-widest mb-1">Alamat</p>
                                <p class="text-gray-300 text-sm leading-relaxed">Banjaranyar Dsn. Cangkring, RT.1/RW.7<br>Kras, Kab. Kediri, Jawa Timur</p>
                            </div>
                        </div>

                        {{-- Operation --}}
                        <div class="flex gap-5 group">
                            <div class="w-12 h-12 bg-white/5 rounded-2xl flex items-center justify-center shrink-0 border border-white/10 group-hover:bg-blue-600/20 group-hover:border-blue-500/30 transition-all duration-300">
                                <svg class="w-6 h-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <div>
                                <p class="text-[10px] font-black text-blue-400/60 uppercase tracking-widest mb-1">Operasional</p>
                                <p class="text-gray-300 text-sm leading-relaxed">Setiap Hari &bull; 08:00 - 21:00 WIB</p>
                            </div>
                        </div>

                        {{-- Contact --}}
                        <div class="flex gap-5 group">
                            <div class="w-12 h-12 bg-white/5 rounded-2xl flex items-center justify-center shrink-0 border border-white/10 group-hover:bg-blue-600/20 group-hover:border-blue-500/30 transition-all duration-300">
                                <svg class="w-6 h-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            </div>
                            <div>
                                <p class="text-[10px] font-black text-blue-400/60 uppercase tracking-widest mb-1">Kontak</p>
                                <p class="text-gray-300 text-sm font-bold">+62 823-3541-6749</p>
                                <p class="text-gray-500 text-xs mt-0.5">info@bakuncell.com</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Right Side: Map (3/5 columns) --}}
                <div class="lg:col-span-3 h-[400px] lg:h-auto min-h-[400px] border-l border-white/5 relative">
                    <iframe 
                        width="100%" 
                        height="100%" 
                        style="border:0; filter: grayscale(0.2) contrast(1.1) brightness(0.9);" 
                        src="https://maps.google.com/maps?q=SPESIALIS%20HP%20DAN%20LAPTOP%20KRAS&t=&z=16&ie=UTF8&iwloc=&output=embed" 
                        allowfullscreen="" 
                        loading="lazy"
                        class="absolute inset-0"
                    ></iframe>
                    {{-- Subtle overlay finish --}}
                    <div class="absolute inset-0 pointer-events-none shadow-[inset_0_0_80px_rgba(10,15,29,0.4)]"></div>
                </div>
            </div>
        </div>
    </div>
</section>





{{-- FOOTER --}}
<footer class="bg-gray-900 text-white pt-16 pb-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-12 mb-12">
            <div>
                <div class="flex items-center space-x-3 mb-5">
                    <div class="w-10 h-10 bg-gradient-to-br from-blue-600 to-blue-400 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                    </div>
                    <span class="text-xl font-extrabold"><span class="text-blue-400">Bakun</span> Cell</span>
                </div>
                <p class="text-gray-400 text-sm leading-relaxed">Pusat service handphone & laptop profesional terpercaya. Melayani dengan kualitas dan integritas.</p>
            </div>
            <div>
                <h4 class="text-white font-bold mb-5">Navigasi</h4>
                <ul class="space-y-3 text-sm">
                    <li><a href="#tentang" class="text-gray-400 hover:text-blue-400 transition">Tentang Kami</a></li>
                    <li><a href="#layanan" class="text-gray-400 hover:text-blue-400 transition">Layanan</a></li>
                    <li><a href="#info" class="text-gray-400 hover:text-blue-400 transition">Informasi</a></li>
                    <li><a href="/login" class="text-gray-400 hover:text-blue-400 transition">Login</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-white font-bold mb-5">Layanan</h4>
                <ul class="space-y-3 text-sm">
                    @foreach($serviceDetails as $svc)
                    <li>
                        <a href="javascript:void(0)" onclick="openModal('{{ $svc['id'] }}')" class="text-gray-400 hover:text-blue-400 transition cursor-pointer">
                            {{ $svc['title'] }}
                        </a>
                    </li>
                    @endforeach
                </ul>
            </div>
            <div>
                <h4 class="text-white font-bold mb-5">Kontak</h4>
                <ul class="space-y-3 text-sm text-gray-400">
                    <li class="flex items-center gap-2"><svg class="w-4 h-4 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>+62 823-3541-6749</li>
                    <li class="flex items-center gap-2"><svg class="w-4 h-4 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>info@bakuncell.com</li>
                    <li class="flex items-start gap-2"><svg class="w-4 h-4 text-blue-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>Desa Banjaranyar Dusun Cangkring, RT.1/RW.7, Kec. Kras, Kabupaten Kediri, Jawa Timur</li>
                </ul>
            </div>
        </div>

        <div class="border-t border-gray-800 pt-8 flex flex-col md:flex-row items-center justify-between gap-4">
            <p class="text-gray-500 text-sm">&copy; {{ date('Y') }} Bakun Cell. All rights reserved.</p>
            <div class="flex space-x-6 text-sm text-gray-500">
                <a href="#" class="hover:text-blue-400 transition">Privacy Policy</a>
                <a href="#" class="hover:text-blue-400 transition">Terms of Service</a>
            </div>
        </div>
    </div>
</footer>

@push('scripts')
<script>
    // Navbar scroll effect
    const navbar = document.getElementById('navbar');
    const navText = document.getElementById('nav-text');
    window.addEventListener('scroll', () => {
        if (window.scrollY > 80) {
            navbar.classList.add('navbar-scrolled');
            navText.classList.remove('text-white');
            navText.classList.add('text-gray-800');
            document.querySelectorAll('.nav-link').forEach(l => {
                l.classList.remove('text-white/90', 'hover:text-white', 'hover:bg-white/10');
                l.classList.add('text-gray-600', 'hover:text-blue-600', 'hover:bg-blue-50');
            });
            const loginBtn = document.getElementById('nav-login-btn');
            if (loginBtn) {
                loginBtn.classList.remove('border-white/30', 'text-white', 'hover:bg-white/10');
                loginBtn.classList.add('border-blue-600', 'text-blue-600', 'hover:bg-blue-50');
            }
        } else {
            navbar.classList.remove('navbar-scrolled');
            navText.classList.add('text-white');
            navText.classList.remove('text-gray-800');
            document.querySelectorAll('.nav-link').forEach(l => {
                l.classList.add('text-white/90', 'hover:text-white', 'hover:bg-white/10');
                l.classList.remove('text-gray-600', 'hover:text-blue-600', 'hover:bg-blue-50');
            });
            const loginBtn = document.getElementById('nav-login-btn');
            if (loginBtn) {
                loginBtn.classList.remove('border-blue-600', 'text-blue-600', 'hover:bg-blue-50');
                loginBtn.classList.add('border-white/30', 'text-white', 'hover:bg-white/10');
            }
        }
    });
    // Mobile menu
    const menuBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    if(menuBtn && mobileMenu) {
        menuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
    }
    // Modal functions
    function openModal(id) {
        const modal = document.getElementById(id);
        if (modal) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.style.overflow = 'hidden';
        }
    }
    function closeModal(id) {
        const modal = document.getElementById(id);
        if (modal) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.style.overflow = '';
        }
    }
    // Close modal with Escape key
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            document.querySelectorAll('[id^="modal-"]').forEach(m => {
                m.classList.add('hidden');
                m.classList.remove('flex');
            });
            document.body.style.overflow = '';
        }
    });
</script>
@endpush
@endsection
