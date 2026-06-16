@props(['title' => 'Dashboard'])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} - Bakun Cell</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#eff4f8] font-sans text-gray-800 antialiased selection:bg-blue-500 selection:text-white">

    <div class="flex h-screen overflow-hidden">
        
        <!-- Sidebar -->
        <aside class="w-64 bg-[#14325a] text-white flex flex-col hidden md:flex shrink-0 z-20">
            <!-- Logo area -->
            <div class="h-20 flex items-center px-6">
                <div class="w-10 h-10 bg-blue-500 rounded-lg flex items-center justify-center text-white font-bold text-xl mr-3 shadow-lg shadow-blue-500/30">
                    <i class="fa-solid fa-mobile-screen"></i>
                </div>
                <div>
                    <h1 class="text-lg font-bold leading-tight tracking-wide">Bakun Cell</h1>
                    <span class="text-[10px] text-blue-200 uppercase tracking-widest font-semibold opacity-80">Management System</span>
                </div>
            </div>

            <!-- Navigation -->
            <div class="flex-1 overflow-y-auto py-4 px-4 custom-scrollbar">
                <p class="text-[10px] font-bold text-blue-300/40 uppercase tracking-widest mb-3 px-2">Menu Utama</p>
                <nav class="space-y-1">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-3 {{ request()->routeIs('admin.dashboard') ? 'bg-[#0f76cd] text-white shadow-[0_4px_10px_rgba(15,118,205,0.3)]' : 'text-blue-200 hover:bg-[#1a4175] hover:text-white' }} rounded-xl transition-all">
                        <i class="fa-solid fa-border-all w-5 {{ request()->routeIs('admin.dashboard') ? '' : 'opacity-80' }}"></i>
                        <span class="ml-3 {{ request()->routeIs('admin.dashboard') ? 'font-semibold' : 'font-medium' }} text-sm">Dashboard</span>
                    </a>
                    <a href="{{ route('admin.users.index') }}" class="flex items-center px-4 py-3 {{ request()->routeIs('admin.users.*') ? 'bg-[#0f76cd] text-white shadow-[0_4px_10px_rgba(15,118,205,0.3)]' : 'text-blue-200 hover:bg-[#1a4175] hover:text-white' }} rounded-xl transition-all">
                        <i class="fa-solid fa-user-gear w-5 {{ request()->routeIs('admin.users.*') ? '' : 'opacity-80' }}"></i>
                        <span class="ml-3 {{ request()->routeIs('admin.users.*') ? 'font-semibold' : 'font-medium' }} text-sm">Kelola Pengguna</span>
                    </a>
                    <a href="{{ route('admin.spareparts.index') }}" class="flex items-center px-4 py-3 {{ request()->routeIs('admin.spareparts.*') ? 'bg-[#0f76cd] text-white shadow-[0_4px_10px_rgba(15,118,205,0.3)]' : 'text-blue-200 hover:bg-[#1a4175] hover:text-white' }} rounded-xl transition-all">
                        <i class="fa-solid fa-box w-5 {{ request()->routeIs('admin.spareparts.*') ? '' : 'opacity-80' }}"></i>
                        <span class="ml-3 {{ request()->routeIs('admin.spareparts.*') ? 'font-semibold' : 'font-medium' }} text-sm">Data Sparepart</span>
                    </a>
                    <a href="{{ route('admin.service_fees.index') }}" class="flex items-center px-4 py-3 {{ request()->routeIs('admin.service_fees.*') ? 'bg-[#0f76cd] text-white shadow-[0_4px_10px_rgba(15,118,205,0.3)]' : 'text-blue-200 hover:bg-[#1a4175] hover:text-white' }} rounded-xl transition-all">
                        <i class="fa-solid fa-tags w-5 {{ request()->routeIs('admin.service_fees.*') ? '' : 'opacity-80' }}"></i>
                        <span class="ml-3 {{ request()->routeIs('admin.service_fees.*') ? 'font-semibold' : 'font-medium' }} text-sm">Data Biaya Jasa</span>
                    </a>
                    <a href="{{ route('admin.services.index') }}" class="flex items-center px-4 py-3 {{ request()->routeIs('admin.services.*') ? 'bg-[#0f76cd] text-white shadow-[0_4px_10px_rgba(15,118,205,0.3)]' : 'text-blue-200 hover:bg-[#1a4175] hover:text-white' }} rounded-xl transition-all">
                        <i class="fa-solid fa-clipboard-list w-5 {{ request()->routeIs('admin.services.*') ? '' : 'opacity-80' }}"></i>
                        <span class="ml-3 {{ request()->routeIs('admin.services.*') ? 'font-semibold' : 'font-medium' }} text-sm">Transaksi Servis</span>
                    </a>
                    <a href="{{ route('admin.warranties.index') }}" class="flex items-center px-4 py-3 {{ request()->routeIs('admin.warranties.*') ? 'bg-[#0f76cd] text-white shadow-[0_4px_10px_rgba(15,118,205,0.3)]' : 'text-blue-200 hover:bg-[#1a4175] hover:text-white' }} rounded-xl transition-all">
                        <i class="fa-solid fa-shield-halved w-5 {{ request()->routeIs('admin.warranties.*') ? '' : 'opacity-80' }}"></i>
                        <span class="ml-3 {{ request()->routeIs('admin.warranties.*') ? 'font-semibold' : 'font-medium' }} text-sm">Manajemen Garansi</span>
                    </a>
                    <a href="{{ route('admin.warranty_claims.index') }}" class="flex items-center px-4 py-3 {{ request()->routeIs('admin.warranty_claims.*') ? 'bg-[#0f76cd] text-white shadow-[0_4px_10px_rgba(15,118,205,0.3)]' : 'text-blue-200 hover:bg-[#1a4175] hover:text-white' }} rounded-xl transition-all">
                        <i class="fa-solid fa-file-invoice w-5 {{ request()->routeIs('admin.warranty_claims.*') ? '' : 'opacity-80' }}"></i>
                        <span class="ml-3 {{ request()->routeIs('admin.warranty_claims.*') ? 'font-semibold' : 'font-medium' }} text-sm">Klaim Garansi</span>
                    </a>
                    <a href="{{ route('admin.reports.index') }}" class="flex items-center px-4 py-3 {{ request()->routeIs('admin.reports.index') ? 'bg-[#0f76cd] text-white shadow-[0_4px_10px_rgba(15,118,205,0.3)]' : 'text-blue-200 hover:bg-[#1a4175] hover:text-white' }} rounded-xl transition-all">
                        <i class="fa-solid fa-chart-simple w-5 {{ request()->routeIs('admin.reports.index') ? '' : 'opacity-80' }}"></i>
                        <span class="ml-3 {{ request()->routeIs('admin.reports.index') ? 'font-semibold' : 'font-medium' }} text-sm">Laporan</span>
                    </a>
                </nav>

                <p class="text-[10px] font-bold text-blue-300/40 uppercase tracking-widest mt-8 mb-3 px-2">Sistem</p>
                <nav class="space-y-1">
                    <a href="{{ route('admin.settings.index') }}" class="flex items-center px-4 py-3 {{ request()->routeIs('admin.settings.*') ? 'bg-[#0f76cd] text-white shadow-[0_4px_10px_rgba(15,118,205,0.3)]' : 'text-blue-200 hover:bg-[#1a4175] hover:text-white' }} rounded-xl transition-all">
                        <i class="fa-solid fa-gear w-5 {{ request()->routeIs('admin.settings.*') ? '' : 'opacity-80' }}"></i>
                        <span class="ml-3 {{ request()->routeIs('admin.settings.*') ? 'font-semibold' : 'font-medium' }} text-sm">Pengaturan</span>
                    </a>
                </nav>
            </div>

            <!-- Profile -->
            <div class="px-4 py-4 mt-auto mb-4">
                <div class="flex items-center bg-[#0d2a4e] p-3 rounded-xl border border-blue-400/10 hover:bg-[#0f2e56] transition-colors cursor-pointer group">
                    <div class="w-10 h-10 bg-[#0f76cd] rounded-lg flex items-center justify-center text-white font-bold group-hover:scale-105 transition-transform">
                        A
                    </div>
                    <div class="ml-3 flex-1 overflow-hidden">
                        <p class="text-sm font-bold text-white truncate">Admin Bakun Cell</p>
                        <p class="text-xs text-blue-300 truncate opacity-80">Administrator</p>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 flex flex-col relative overflow-y-auto">
            <!-- Header -->
            <header class="h-20 bg-white shadow-sm sticky top-0 flex items-center justify-between px-8 z-10 transition-all">
                <div class="flex items-center">
                    <!-- Mobile menu button -->
                    <button class="md:hidden mr-4 text-gray-500 hover:text-gray-700">
                        <i class="fa-solid fa-bars text-xl"></i>
                    </button>
                    <!-- Breadcrumbs -->
                    <span class="text-gray-400 text-sm font-medium">Beranda / <span class="text-blue-600 font-bold">{{ $title }}</span></span>
                </div>
                <div class="flex items-center space-x-3">
                    <button class="w-10 h-10 bg-gray-50 rounded-full flex items-center justify-center text-gray-400 hover:bg-gray-100 hover:text-gray-600 transition-colors border border-gray-100">
                        <i class="fa-solid fa-magnifying-glass text-sm"></i>
                    </button>
                    <button class="w-10 h-10 bg-gray-50 rounded-full flex items-center justify-center text-gray-400 hover:bg-gray-100 hover:text-gray-600 transition-colors border border-gray-100 relative">
                        <i class="fa-regular fa-bell"></i>
                        <span class="absolute top-2.5 right-2 w-2 h-2 bg-red-500 border-2 border-white rounded-full"></span>
                    </button>
                    <div class="h-6 border-l border-gray-200 mx-1"></div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="flex items-center space-x-2 bg-red-50 text-red-600 px-4 py-2 rounded-lg font-semibold text-sm hover:bg-red-100 transition-all border border-red-100">
                            <i class="fa-solid fa-arrow-right-from-bracket text-xs"></i>
                            <span>Logout</span>
                        </button>
                    </form>
                </div>
            </header>

            <!-- Page Content -->
            <div class="p-8 max-w-7xl mx-auto w-full">
                {{ $slot }}
            </div>
        </main>
    </div>

    <!-- Chart.js setup for main layout -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Scrollbar Styling -->
    <style>
        .custom-scrollbar::-webkit-scrollbar { width: 4px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(255, 255, 255, 0.2); border-radius: 10px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: rgba(255, 255, 255, 0.3); }
        
        /* For Firefox */
        .custom-scrollbar {
            scrollbar-width: thin;
            scrollbar-color: rgba(255, 255, 255, 0.2) transparent;
        }
    </style>
    @stack('scripts')
</body>
</html>
