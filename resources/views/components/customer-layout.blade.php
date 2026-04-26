@props(['title' => 'Customer Dashboard'])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} - Bakun Cell</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f8fafc] font-sans text-gray-800 antialiased selection:bg-blue-500 selection:text-white">

    <div class="flex h-screen overflow-hidden" x-data="{ sidebarOpen: false }">
        
        <!-- Sidebar for Mobile Overlay -->
        <div x-show="sidebarOpen" class="fixed inset-0 z-40 bg-black/50 backdrop-blur-sm md:hidden" @click="sidebarOpen = false" x-transition:opacity></div>

        <!-- Sidebar -->
        <aside class="fixed inset-y-0 left-0 z-50 w-64 bg-[#14325a] text-white flex flex-col transition-transform duration-300 md:relative md:translate-x-0 md:flex shrink-0 shadow-2xl"
               :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">
            
            <!-- Logo area -->
            <div class="h-20 flex items-center px-6 border-b border-white/5">
                <div class="w-10 h-10 bg-gradient-to-tr from-blue-500 to-blue-600 rounded-lg flex items-center justify-center text-white font-bold text-xl mr-3 shadow-lg shadow-blue-500/30">
                    <i class="fa-solid fa-mobile-screen"></i>
                </div>
                <div>
                    <h1 class="text-lg font-bold leading-tight tracking-wide">Bakun Cell</h1>
                    <span class="text-[10px] text-blue-200 uppercase tracking-widest font-semibold opacity-80">Customer Portal</span>
                </div>
            </div>

            <!-- Navigation -->
            <div class="flex-1 overflow-y-auto py-4 px-4 custom-scrollbar">
                <p class="text-[10px] font-bold text-blue-300/40 uppercase tracking-widest mb-3 px-2">Main Access</p>
                <nav class="space-y-1">
                    <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-3 {{ request()->routeIs('dashboard') ? 'bg-[#0f76cd] text-white shadow-[0_4px_10px_rgba(15,118,205,0.3)]' : 'text-blue-200/70 hover:bg-[#1a4175] hover:text-white' }} rounded-xl transition-all duration-300 group">
                        <i class="fa-solid fa-house-chimney w-5 text-sm {{ request()->routeIs('dashboard') ? 'text-white' : 'group-hover:text-blue-300' }}"></i>
                        <span class="ml-3 font-semibold text-sm">Beranda</span>
                    </a>
                    <a href="{{ route('customer.services.create') }}" class="flex items-center px-4 py-3 {{ request()->routeIs('customer.services.create') ? 'bg-[#0f76cd] text-white shadow-[0_4px_10px_rgba(15,118,205,0.3)]' : 'text-blue-200/70 hover:bg-[#1a4175] hover:text-white' }} rounded-xl transition-all duration-300 group">
                        <i class="fa-solid fa-circle-plus w-5 text-sm {{ request()->routeIs('customer.services.create') ? 'text-white' : 'group-hover:text-blue-300' }}"></i>
                        <span class="ml-3 font-semibold text-sm">Ajukan Servis</span>
                    </a>
                </nav>

                <p class="text-[10px] font-bold text-blue-300/40 uppercase tracking-widest mt-8 mb-3 px-2">Monitoring</p>
                <nav class="space-y-1">
                    <a href="{{ route('customer.services.index') }}" class="flex items-center px-4 py-3 {{ request()->routeIs('customer.services.index') ? 'bg-[#0f76cd] text-white shadow-[0_4px_10px_rgba(15,118,205,0.3)]' : 'text-blue-200/70 hover:bg-[#1a4175] hover:text-white' }} rounded-xl transition-all duration-300 group">
                        <i class="fa-solid fa-compass w-5 text-sm {{ request()->routeIs('customer.services.index') ? 'text-white' : 'group-hover:text-blue-300' }}"></i>
                        <span class="ml-3 font-semibold text-sm">Lacak Status</span>
                        @php $pendingCount = \App\Models\Service::where('customer_id', auth()->id())->whereIn('status', ['pending', 'proses'])->count(); @endphp
                        @if($pendingCount > 0)
                            <span class="ml-auto bg-cyan-400 text-[#14325a] text-[9px] font-black px-1.5 py-0.5 rounded-md">{{ $pendingCount }}</span>
                        @endif
                    </a>
                    <a href="{{ route('customer.services.history') }}" class="flex items-center px-4 py-3 {{ request()->routeIs('customer.services.history') ? 'bg-[#0f76cd] text-white shadow-[0_4px_10px_rgba(15,118,205,0.3)]' : 'text-blue-200/70 hover:bg-[#1a4175] hover:text-white' }} rounded-xl transition-all duration-300 group">
                        <i class="fa-solid fa-clock-rotate-left w-5 text-sm {{ request()->routeIs('customer.services.history') ? 'text-white' : 'group-hover:text-blue-300' }}"></i>
                        <span class="ml-3 font-semibold text-sm">Riwayat Servis</span>
                    </a>
                    <a href="{{ route('customer.services.warranty') }}" class="flex items-center px-4 py-3 {{ request()->routeIs('customer.services.warranty') ? 'bg-[#0f76cd] text-white shadow-[0_4px_10px_rgba(15,118,205,0.3)]' : 'text-blue-200/70 hover:bg-[#1a4175] hover:text-white' }} rounded-xl transition-all duration-300 group">
                        <i class="fa-solid fa-shield-halved w-5 text-sm {{ request()->routeIs('customer.services.warranty') ? 'text-white' : 'group-hover:text-blue-300' }}"></i>
                        <span class="ml-3 font-semibold text-sm">Garansi Saya</span>
                    </a>
                </nav>

                <p class="text-[10px] font-bold text-blue-300/40 uppercase tracking-widest mt-8 mb-3 px-2">Sistem</p>
                <nav class="space-y-1">
                    <a href="{{ route('customer.settings.index') }}" class="flex items-center px-4 py-3 {{ request()->routeIs('customer.settings.*') ? 'bg-[#0f76cd] text-white shadow-[0_4px_10px_rgba(15,118,205,0.3)]' : 'text-blue-200/70 hover:bg-[#1a4175] hover:text-white' }} rounded-xl transition-all duration-300 group">
                        <i class="fa-solid fa-gear w-5 text-sm {{ request()->routeIs('customer.settings.*') ? 'text-white' : 'group-hover:text-blue-300' }}"></i>
                        <span class="ml-3 font-semibold text-sm">Profile Customer</span>
                    </a>
                </nav>
            </div>

            <!-- Profile Area -->
            <div class="px-4 py-4 border-t border-white/5">
                <div class="flex items-center bg-[#0d2a4e] p-3 rounded-xl border border-blue-400/10 hover:bg-[#0f2e56] transition-colors group">
                    <div class="w-10 h-10 bg-[#0f76cd] rounded-lg flex items-center justify-center text-white font-bold text-lg shadow-inner group-hover:scale-105 transition-transform">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="ml-3 flex-1 overflow-hidden">
                        <p class="text-sm font-bold text-white truncate">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-blue-300 truncate opacity-80 uppercase tracking-tighter">Customer</p>
                    </div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="text-blue-300/50 hover:text-white transition-colors">
                            <i class="fa-solid fa-arrow-right-from-bracket"></i>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main Content Area -->
        <main class="flex-1 flex flex-col relative overflow-hidden bg-[#f0f4f8]">
            <!-- Header -->
            <header class="h-24 bg-white/80 backdrop-blur-xl border-b border-gray-100 sticky top-0 flex items-center justify-between px-8 md:px-12 z-40">
                <div class="flex items-center">
                    <button @click="sidebarOpen = true" class="md:hidden mr-6 p-2 bg-gray-50 rounded-xl text-[#14325a] hover:bg-gray-100">
                        <i class="fa-solid fa-bars-staggered text-xl"></i>
                    </button>
                    <div>
                        <nav class="flex text-gray-400 text-[11px] font-bold uppercase tracking-widest mb-1">
                            <span class="hover:text-blue-500 cursor-pointer transition-colors">Portal</span>
                            <span class="mx-2 opacity-30">/</span>
                            <span class="text-blue-600 underline underline-offset-4 decoration-2">Customer</span>
                        </nav>
                        <h2 class="text-xl font-black text-[#14325a]">{{ $title }}</h2>
                    </div>
                </div>

                <div class="flex items-center space-x-4">
                    <button class="w-11 h-11 bg-white border border-gray-100 rounded-2xl flex items-center justify-center text-gray-400 hover:text-blue-500 hover:shadow-xl hover:shadow-blue-500/10 transition-all duration-300 relative group">
                        <i class="fa-solid fa-bell text-lg"></i>
                        <span class="absolute top-2.5 right-2.5 w-2.5 h-2.5 bg-orange-500 border-2 border-white rounded-full group-hover:animate-ping"></span>
                    </button>
                </div>
            </header>

            <!-- Page Content scroll area -->
            <div class="flex-1 overflow-y-auto p-8 md:p-12 custom-scrollbar">
                @if(session('success'))
                    <div class="mb-8 flex items-center p-5 bg-emerald-50 border border-emerald-100 rounded-3xl text-emerald-700 shadow-sm animate-fade-in divide-x divide-emerald-200">
                        <div class="pr-4 flex items-center">
                            <i class="fa-solid fa-circle-check text-xl animate-bounce"></i>
                        </div>
                        <div class="pl-4 font-bold text-sm">
                            {{ session('success') }}
                        </div>
                    </div>
                @endif
                
                {{ $slot }}
            </div>
        </main>
    </div>

    <!-- Scrollbar Styling -->
    <style>
        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
        
        @keyframes fade-in {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in { animation: fade-in 0.4s ease-out forwards; }
    </style>
    @stack('scripts')
</body>
</html>
