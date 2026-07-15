<x-customer-layout title="Beranda">
    <!-- Welcome Header -->
    <div class="mb-10 relative overflow-hidden bg-gradient-to-br from-[#14325a] to-[#0f76cd] rounded-[40px] p-10 md:p-14 text-white shadow-2xl shadow-blue-900/40">
        <div class="relative z-10 max-w-2xl">
            <h1 class="text-4xl md:text-5xl font-black mb-4 leading-tight">Halo, <span class="text-cyan-400 capitalize">{{ Auth::user()->name }}</span>! 👋</h1>
            <p class="text-blue-100/80 text-lg font-medium leading-relaxed">Selamat datang di portal servis Bakun Cell. Anda dapat memantau status perbaikan perangkat Anda secara real-time di sini.</p>
            
            <div class="mt-8 flex flex-wrap gap-4">
                <a href="{{ route('customer.services.create') }}" class="bg-white text-[#14325a] px-8 py-4 rounded-2xl font-black text-sm hover:bg-cyan-400 hover:shadow-xl transition-all duration-300 flex items-center group">
                    <i class="fa-solid fa-plus-circle mr-3 group-hover:rotate-90 transition-transform"></i>
                    Ajukan Perbaikan Baru
                </a>
            </div>
        </div>
        
        <!-- Decoration Icons -->
        <div class="absolute right-[-10%] bottom-[-10%] opacity-10 hidden lg:block">
            <i class="fa-solid fa-screwdriver-wrench text-[300px]"></i>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 mb-12">
        <div class="bg-white p-8 rounded-[32px] border border-gray-100 shadow-sm hover:shadow-xl transition-all duration-500 group">
            <div class="w-14 h-14 bg-orange-50 text-orange-500 rounded-2xl flex items-center justify-center text-2xl mb-6 shadow-sm group-hover:bg-orange-500 group-hover:text-white transition-all">
                <i class="fa-solid fa-spinner animate-spin-slow"></i>
            </div>
            <h4 class="text-gray-400 font-bold text-xs uppercase tracking-widest mb-1">Servis Aktif</h4>
            <p class="text-3xl font-black text-[#14325a]">{{ $activeServices->count() }} <span class="text-sm font-bold text-gray-300 ml-1 tracking-normal">Perangkat</span></p>
        </div>

        <div class="bg-white p-8 rounded-[32px] border border-gray-100 shadow-sm hover:shadow-xl transition-all duration-500 group">
            <div class="w-14 h-14 bg-emerald-50 text-emerald-500 rounded-2xl flex items-center justify-center text-2xl mb-6 shadow-sm group-hover:bg-emerald-500 group-hover:text-white transition-all">
                <i class="fa-solid fa-circle-check"></i>
            </div>
            <h4 class="text-gray-400 font-bold text-xs uppercase tracking-widest mb-1">Total Selesai</h4>
            <p class="text-3xl font-black text-[#14325a]">{{ $completedServicesCount }} <span class="text-sm font-bold text-gray-300 ml-1 tracking-normal">Transaksi</span></p>
        </div>

        <div class="bg-white p-8 rounded-[32px] border border-gray-100 shadow-sm hover:shadow-xl transition-all duration-500 group">
            <div class="w-14 h-14 bg-blue-50 text-blue-500 rounded-2xl flex items-center justify-center text-2xl mb-6 shadow-sm group-hover:bg-blue-500 group-hover:text-white transition-all">
                <i class="fa-solid fa-shield-heart"></i>
            </div>
            <h4 class="text-gray-400 font-bold text-xs uppercase tracking-widest mb-1">Garansi Aktif</h4>
            <p class="text-3xl font-black text-[#14325a]">{{ $activeWarrantiesCount }} <span class="text-sm font-bold text-gray-300 ml-1 tracking-normal">Perangkat</span></p>
        </div>

        <div class="bg-white p-8 rounded-[32px] border border-gray-100 shadow-sm hover:shadow-xl transition-all duration-500 group">
            <div class="w-14 h-14 bg-red-50 text-red-500 rounded-2xl flex items-center justify-center text-2xl mb-6 shadow-sm group-hover:bg-red-500 group-hover:text-white transition-all">
                <i class="fa-solid fa-circle-xmark"></i>
            </div>
            <h4 class="text-gray-400 font-bold text-xs uppercase tracking-widest mb-1">Batal / Gagal</h4>
            <p class="text-3xl font-black text-[#14325a]">{{ $canceledOrFailedCount }} <span class="text-sm font-bold text-gray-300 ml-1 tracking-normal">Perangkat</span></p>
        </div>
    </div>

    <!-- Active Services Section -->
    <div class="mb-12">
        <div class="flex items-center justify-between mb-8">
            <h3 class="text-2xl font-black text-[#14325a]">Daftar Perbaikan Saat Ini</h3>
            <a href="{{ route('customer.services.index') }}" class="text-blue-600 font-bold text-sm hover:underline">Lihat Semua</a>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-2 gap-8">
            @forelse($activeServices as $service)
                <div class="bg-white rounded-[32px] border border-gray-50 shadow-sm overflow-hidden flex flex-col md:flex-row hover:shadow-2xl hover:shadow-blue-500/5 transition-all duration-500 group">
                    <div class="md:w-1/3 bg-gray-50 flex items-center justify-center p-6 border-r border-gray-50">
                        @if($service->foto_perangkat)
                            <img src="{{ asset('storage/' . $service->foto_perangkat) }}" class="w-full h-40 object-cover rounded-2xl shadow-md">
                        @else
                            <div class="text-center">
                                <i class="fa-solid fa-mobile-screen opacity-10 text-7xl mb-2 text-[#14325a]"></i>
                                <span class="block text-[10px] uppercase font-black text-gray-400 tracking-tighter">No Photo</span>
                            </div>
                        @endif
                    </div>
                    <div class="p-8 flex-1">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <span class="text-[10px] font-black uppercase text-blue-500 tracking-widest bg-blue-50 px-3 py-1 rounded-full mb-3 inline-block">Ref: #{{ $service->no_referensi }}</span>
                                <h4 class="text-xl font-black text-[#14325a]">{{ $service->jenis_perangkat }}</h4>
                            </div>
                            <span class="px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest border
                                @if($service->status == 'pending' || $service->status == 'kurir_membawa') bg-orange-50 text-orange-600 border-orange-100
                                @elseif($service->status == 'kurir_mengambil') bg-blue-50 text-blue-600 border-blue-100
                                @elseif($service->status == 'penugasan' || $service->status == 'unit_sampai_toko') bg-indigo-50 text-indigo-600 border-indigo-100
                                @elseif($service->status == 'pemeriksaan') bg-cyan-50 text-cyan-600 border-cyan-100
                                @elseif($service->status == 'perbaikan' || $service->status == 'kurir_mengembalikan') bg-blue-50 text-blue-600 border-blue-100
                                @elseif($service->status == 'sparepart') bg-purple-50 text-purple-600 border-purple-100
                                @elseif($service->status == 'selesai' || $service->status == 'pelanggan_menerima') bg-emerald-50 text-emerald-600 border-emerald-100
                                @elseif($service->status == 'pelunasan') bg-cyan-50 text-cyan-600 border-cyan-100
                                @elseif($service->status == 'tidak_bisa_diperbaiki') bg-red-50 text-red-600 border-red-100
                                @elseif($service->status == 'dikembalikan') bg-gray-50 text-gray-600 border-gray-100
                                @else bg-red-50 text-red-600 border-red-100 @endif">
                                {{ $service->status_label }}
                            </span>
                        </div>
                        
                        <div class="space-y-4 mb-6">
                            <p class="text-gray-500 text-sm line-clamp-2 italic font-medium">"{{ $service->keluhan_utama }}"</p>
                            <div class="flex items-center text-xs font-bold text-gray-400">
                                <i class="fa-regular fa-clock mr-2"></i> Update: {{ $service->updated_at->diffForHumans() }}
                            </div>
                        </div>

                        <div class="flex gap-3">
                            <a href="{{ route('customer.services.show', $service->id) }}" class="flex-1 bg-gray-50 text-gray-700 font-black text-[11px] uppercase tracking-widest py-3 rounded-xl text-center hover:bg-[#14325a] hover:text-white transition-all">
                                Detail Progress
                            </a>
                            <button class="bg-[#14325a] text-white px-5 rounded-xl hover:bg-black transition-all">
                                <i class="fa-solid fa-headset text-sm"></i>
                            </button>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-20 bg-white rounded-[40px] border border-gray-100 border-dashed text-center">
                    <div class="w-20 h-20 bg-gray-50 text-gray-300 rounded-3xl flex items-center justify-center mx-auto mb-6">
                        <i class="fa-solid fa-box-open text-3xl"></i>
                    </div>
                    <h4 class="text-lg font-black text-gray-400 mb-2">Tidak Ada Servis Aktif</h4>
                    <p class="text-gray-400 text-sm font-medium mb-8">Saat ini Anda tidak memiliki perangkat dalam proses perbaikan.</p>
                    <a href="{{ route('customer.services.create') }}" class="bg-blue-600 text-white px-8 py-3.5 rounded-2xl font-black text-xs hover:bg-blue-700 transition-all uppercase tracking-widest shadow-lg shadow-blue-500/30">
                        Mulai Perbaikan Baru
                    </a>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Quick Info / Help Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div class="bg-[#0bc0a3]/5 border border-[#0bc0a3]/20 rounded-[40px] p-8 flex items-start">
            <div class="w-14 h-14 bg-white text-[#0bc0a3] rounded-2xl flex items-center justify-center text-2xl mr-6 shadow-sm shrink-0">
                <i class="fa-solid fa-truck-fast"></i>
            </div>
            <div>
                <h4 class="text-lg font-black text-[#14325a] mb-2">Layanan Pickup Tersedia</h4>
                <p class="text-[#14325a]/60 text-sm font-medium leading-relaxed">Terlalu sibuk untuk ke toko? Kurir kami siap menjemput perangkat Anda. Cukup pilih opsi 'Pickup Kurir' saat mengajukan perbaikan.</p>
            </div>
        </div>
        <div class="bg-purple-50 border border-purple-100 rounded-[40px] p-8 flex items-start">
            <div class="w-14 h-14 bg-white text-purple-600 rounded-2xl flex items-center justify-center text-2xl mr-6 shadow-sm shrink-0">
                <i class="fa-solid fa-shield-check"></i>
            </div>
            <div>
                <h4 class="text-lg font-black text-[#14325a] mb-2">Garansi Terproteksi</h4>
                <p class="text-[#14325a]/60 text-sm font-medium leading-relaxed">Setiap perbaikan di Bakun Cell dilengkapi dengan garansi resmi. Pantau masa berlaku garansi Anda di menu 'Garansi Saya'.</p>
            </div>
        </div>
    </div>

    <style>
        .animate-spin-slow { animation: spin 3s linear infinite; }
        @keyframes spin { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
    </style>
</x-customer-layout>
