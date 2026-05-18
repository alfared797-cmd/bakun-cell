<x-admin-layout title="Detail Klaim Garansi">
    <div class="mb-8 flex items-center justify-between">
        <div>
            <div class="flex items-center space-x-3 mb-2">
                <a href="{{ route('admin.warranty_claims.index') }}" class="text-[#0f76cd] bg-blue-50 hover:bg-[#0f76cd] hover:text-white w-10 h-10 rounded-xl inline-flex items-center justify-center transition-all">
                    <i class="fa-solid fa-arrow-left"></i>
                </a>
                <h2 class="text-[28px] font-extrabold text-[#14325a] tracking-tight leading-tight">Detail Klaim Garansi</h2>
            </div>
            <p class="text-gray-500 mt-1.5 text-[15px] font-medium ml-13">Lihat informasi klaim garansi yang diajukan pelanggan.</p>
        </div>
        
        @if($warrantyClaim->status === 'pending')
            <div class="bg-orange-50 text-orange-600 border border-orange-200 px-4 py-2 rounded-xl text-[13px] font-bold uppercase tracking-wider flex items-center shadow-sm">
                <i class="fa-solid fa-clock mr-2"></i> Menunggu Proses
            </div>
        @else
            <div class="bg-blue-50 text-blue-600 border border-blue-200 px-4 py-2 rounded-xl text-[13px] font-bold uppercase tracking-wider flex items-center shadow-sm">
                <i class="fa-solid fa-check mr-2"></i> {{ ucfirst($warrantyClaim->status) }}
            </div>
        @endif
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Left: Claim Details -->
        <div class="lg:col-span-2 space-y-8">
            <div class="bg-white rounded-[24px] shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] border border-gray-100 overflow-hidden">
                <div class="p-8">
                    <h3 class="text-xl font-extrabold text-[#14325a] mb-6 flex items-center">
                        <i class="fa-solid fa-file-invoice text-[#0f76cd] mr-3"></i>
                        Informasi Klaim & Keluhan
                    </h3>
                    
                    <div class="space-y-6">
                        <div class="grid grid-cols-2 gap-6">
                            <div class="bg-gray-50 p-4 rounded-xl border border-gray-100">
                                <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-1">No. Referensi Asli</p>
                                <p class="font-extrabold text-[#14325a] text-[15px]">{{ optional($warrantyClaim->originalService)->no_referensi }}</p>
                            </div>
                            <div class="bg-gray-50 p-4 rounded-xl border border-gray-100">
                                <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-1">Tanggal Klaim</p>
                                <p class="font-extrabold text-[#14325a] text-[15px]">{{ $warrantyClaim->created_at->format('d M Y, H:i') }}</p>
                            </div>
                        </div>

                        <div>
                            <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-2">Keluhan Pelanggan</p>
                            <div class="bg-red-50/50 p-5 rounded-2xl border border-red-100">
                                <p class="text-gray-700 font-medium leading-relaxed">
                                    {{ $warrantyClaim->keluhan }}
                                </p>
                            </div>
                        </div>

                        @if($warrantyClaim->foto)
                        <div>
                            <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-2">Foto / Bukti Kerusakan</p>
                            <div class="rounded-2xl overflow-hidden border border-gray-200">
                                <img src="{{ asset('storage/' . $warrantyClaim->foto) }}" alt="Foto Bukti" class="w-full max-h-[400px] object-cover">
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-[#14325a] to-blue-900 rounded-[24px] shadow-lg overflow-hidden relative">
                <div class="absolute top-0 right-0 w-32 h-32 bg-white/5 rounded-full blur-2xl -mr-16 -mt-16"></div>
                <div class="p-8 relative z-10">
                    <h3 class="text-xl font-extrabold text-white mb-2 flex items-center">
                        <i class="fa-solid fa-wrench text-blue-300 mr-3"></i>
                        Status Pengerjaan Klaim
                    </h3>
                    <p class="text-blue-200 text-sm mb-6">Klaim garansi ini ditangani langsung menggunakan ID Servis yang sama.</p>
                    
                    <div class="bg-white/10 border border-white/20 rounded-2xl p-5 flex items-center justify-between">
                        <div>
                            <p class="text-blue-200 text-xs font-medium uppercase tracking-wider mb-1">ID Servis</p>
                            <p class="text-white font-extrabold text-lg">{{ optional($warrantyClaim->originalService)->no_referensi }}</p>
                        </div>
                        <a href="{{ route('admin.services.show', $warrantyClaim->service_id) }}" class="bg-white text-[#14325a] hover:bg-blue-50 px-5 py-2.5 rounded-xl font-bold text-sm transition-all">
                            Lihat Detail Servis
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right: Original Service & Tech Details -->
        <div class="space-y-8">
            <!-- Customer & Device -->
            <div class="bg-white rounded-[24px] shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] border border-gray-100 overflow-hidden">
                <div class="p-6 border-b border-gray-50 bg-gray-50/50">
                    <h3 class="font-extrabold text-[#14325a] text-[16px]">Data Pelanggan & Perangkat</h3>
                </div>
                <div class="p-6 space-y-5">
                    <div>
                        <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-1">Nama Pelanggan</p>
                        <p class="font-extrabold text-gray-800">{{ optional(optional($warrantyClaim->originalService)->customer)->name }}</p>
                        <p class="text-sm text-gray-500">{{ optional(optional($warrantyClaim->originalService)->customer)->email }}</p>
                    </div>
                    <div class="pt-4 border-t border-gray-100">
                        <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-1">Perangkat</p>
                        <p class="font-extrabold text-[#0f76cd]">{{ optional($warrantyClaim->originalService)->jenis_perangkat }}</p>
                    </div>
                </div>
            </div>

            <!-- Technician Details -->
            <div class="bg-white rounded-[24px] shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] border border-gray-100 overflow-hidden">
                <div class="p-6 border-b border-gray-50 bg-gray-50/50 flex items-center justify-between">
                    <h3 class="font-extrabold text-[#14325a] text-[16px]">Teknisi Pengerja Asli</h3>
                    <div class="w-8 h-8 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center">
                        <i class="fa-solid fa-user-gear"></i>
                    </div>
                </div>
                <div class="p-6">
                    @if(optional($warrantyClaim->originalService)->teknisi)
                        <div class="flex items-center space-x-4 mb-4">
                            <div class="w-12 h-12 rounded-full bg-[#14325a] text-white flex items-center justify-center font-bold text-lg">
                                {{ substr(optional($warrantyClaim->originalService->teknisi)->name, 0, 1) }}
                            </div>
                            <div>
                                <p class="font-extrabold text-gray-800">{{ optional($warrantyClaim->originalService->teknisi)->name }}</p>
                                <p class="text-xs text-gray-500 bg-gray-100 px-2 py-0.5 rounded inline-block mt-1">Tim Teknisi</p>
                            </div>
                        </div>
                        <p class="text-sm text-gray-500 mt-2">
                            Teknisi ini yang secara otomatis ditugaskan kembali untuk menangani klaim garansi ini.
                        </p>
                    @else
                        <p class="text-gray-500 text-sm italic">Belum ada teknisi yang tercatat pada servis asli.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
