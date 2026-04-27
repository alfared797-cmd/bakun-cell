<x-customer-layout title="Sertifikat Garansi">
    <!-- Back Button -->
    <a href="{{ route('customer.services.warranty') }}" class="inline-flex items-center text-gray-400 hover:text-[#14325a] font-black text-[10px] uppercase tracking-widest mb-8 group transition-all">
        <div class="w-8 h-8 bg-white rounded-lg shadow-sm border border-gray-100 flex items-center justify-center mr-3 group-hover:bg-blue-500 group-hover:text-white group-hover:border-blue-500 transition-all">
            <i class="fa-solid fa-arrow-left"></i>
        </div>
        Kembali ke Daftar Garansi
    </a>

    @php
        $warranty = $service->warranty;
        $endDate = $service->tanggal_selesai && $warranty ? $service->tanggal_selesai->copy()->addDays($warranty->masa_berlaku_hari) : null;
        $isExpired = $endDate ? $endDate->isPast() : true;
    @endphp

    <div class="max-w-4xl mx-auto">
        <!-- Main Certificate Layout -->
        <div class="bg-white rounded-[50px] shadow-2xl shadow-blue-900/10 border border-gray-100 overflow-hidden relative">
            <!-- Decorative Elements -->
            <div class="absolute top-0 right-0 w-64 h-64 bg-blue-50 rounded-full blur-3xl -mr-32 -mt-32 opacity-50"></div>
            <div class="absolute bottom-0 left-0 w-64 h-64 bg-emerald-50 rounded-full blur-3xl -ml-32 -mb-32 opacity-50"></div>
            
            <div class="relative z-10">
                <!-- Certificate Header -->
                <div class="p-10 md:p-16 text-center border-b border-dashed border-gray-100">
                    <div class="inline-flex items-center justify-center w-24 h-24 bg-gradient-to-tr from-[#14325a] to-blue-700 rounded-[35px] text-white text-4xl shadow-2xl shadow-blue-500/40 mb-8 relative">
                        <svg class="w-12 h-12 text-white/90" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                        </svg>
                        @if(!$isExpired)
                            <div class="absolute -top-2 -right-2 w-8 h-8 bg-emerald-500 border-4 border-white rounded-full flex items-center justify-center">
                                <i class="fa-solid fa-check text-[10px]"></i>
                            </div>
                        @else
                            <div class="absolute -top-2 -right-2 w-8 h-8 bg-red-500 border-4 border-white rounded-full flex items-center justify-center">
                                <i class="fa-solid fa-xmark text-[10px]"></i>
                            </div>
                        @endif
                    </div>
                    <h2 class="text-3xl font-black text-[#14325a] mb-2">E-Sertifikat Garansi</h2>
                    <p class="text-blue-500 font-black uppercase tracking-[0.3em] text-[11px]">Bakun Cell Protection Program</p>
                </div>

                <!-- Main Info Section -->
                <div class="p-10 md:p-16 grid grid-cols-1 md:grid-cols-2 gap-12">
                    <!-- Left: Device & Warranty Info -->
                    <div class="space-y-10">
                        <div>
                            <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3">Unit Perangkat</p>
                            <h3 class="text-2xl font-black text-[#14325a]">{{ $service->jenis_perangkat }}</h3>
                            <p class="text-sm font-bold text-gray-400 mt-1">ID Transaksi: #{{ $service->no_referensi }}</p>
                        </div>

                        <div>
                            <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3">Tipe Proteksi</p>
                            <div class="flex items-center">
                                <div class="px-4 py-2 bg-blue-50 text-blue-600 rounded-2xl border border-blue-100 font-black text-xs uppercase tracking-widest">
                                    {{ $warranty->kategori_garansi }}
                                </div>
                            </div>
                            <p class="text-gray-500 text-sm font-medium mt-4 leading-relaxed italic">
                                "{{ $warranty->deskripsi_garansi }}"
                            </p>
                        </div>

                        <div class="pt-8 border-t border-gray-50">
                            <div class="flex items-center space-x-4">
                                <div class="w-12 h-12 bg-gray-50 rounded-2xl flex items-center justify-center text-[#14325a] text-xl">
                                    <i class="fa-solid fa-user-shield"></i>
                                </div>
                                <div>
                                    <p class="text-[9px] font-black text-gray-400 uppercase tracking-widest">Teknisi Penanggung Jawab</p>
                                    <p class="font-black text-[#14325a]">{{ $service->teknisi->name ?? 'Bakun Cell Team' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Countdown & Status -->
                    <div class="bg-gray-50/50 rounded-[40px] p-10 border border-gray-100 flex flex-col justify-center text-center">
                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-6">Status Proteksi</p>
                        
                        @if(!$isExpired)
                            <div class="mb-8">
                                <span class="px-6 py-2 bg-emerald-100 text-emerald-700 rounded-full font-black text-[10px] uppercase tracking-widest border border-emerald-200">Aktif & Terlindungi</span>
                            </div>
                            <div class="space-y-2">
                                <h4 class="text-[40px] font-black text-[#14325a] leading-none countdown-timer" data-end-date="{{ $endDate->toIso8601String() }}">
                                    -- -- -- --
                                </h4>
                                <p class="text-[11px] font-black text-gray-400 uppercase tracking-widest">Sisa Waktu Garansi</p>
                            </div>
                        @else
                            <div class="mb-8">
                                <span class="px-6 py-2 bg-red-100 text-red-700 rounded-full font-black text-[10px] uppercase tracking-widest border border-red-200">Masa Garansi Habis</span>
                            </div>
                            <div class="opacity-30 flex flex-col items-center">
                                <i class="fa-solid fa-clock-rotate-left text-5xl mb-4"></i>
                                <p class="text-[11px] font-black text-gray-400 uppercase tracking-widest">Expired pada {{ $endDate->format('d M Y') }}</p>
                            </div>
                        @endif

                        <div class="mt-10 pt-8 border-t border-gray-200/50">
                            <p class="text-[9px] font-black text-gray-300 uppercase tracking-widest mb-2">Validitas Sertifikat</p>
                            <p class="text-xs font-bold text-gray-400">
                                @if($service->tanggal_selesai && $endDate)
                                    {{ $service->tanggal_selesai->format('d M Y') }} - {{ $endDate->format('d M Y') }}
                                @else
                                    Data belum lengkap
                                @endif
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Footer / Action -->
                <div class="bg-[#14325a] p-8 md:p-12 text-center text-white">
                    <p class="text-blue-200 text-xs font-medium mb-6 flex items-center justify-center">
                        <i class="fa-solid fa-circle-info mr-2 opacity-50"></i>
                        Simpan e-sertifikat ini sebagai bukti klaim garansi di toko kami.
                    </p>
                    <div class="flex flex-wrap justify-center gap-4">
                        <button onclick="window.print()" class="bg-blue-500 hover:bg-blue-600 text-white px-10 py-4 rounded-2xl font-black text-[11px] uppercase tracking-widest transition-all shadow-xl shadow-blue-500/20">
                            <i class="fa-solid fa-print mr-2"></i> Cetak Sertifikat
                        </button>
                        <a href="https://wa.me/6282335416749?text=Halo%20Bakun%20Cell%2C%20saya%20ingin%20konsultasi%20klaim%20garansi%20untuk%20perangkat%20{{ urlencode($service->jenis_perangkat) }}%20 dengan%20no%20referensi%20%23{{ $service->no_referensi }}" target="_blank" class="bg-white/10 hover:bg-white/20 text-white border border-white/10 px-10 py-4 rounded-2xl font-black text-[11px] uppercase tracking-widest transition-all">
                            <i class="fa-solid fa-message mr-2"></i> Konsultasi Klaim
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        @media print {
            aside, header, .back-btn, button, footer { display: none !important; }
            body { background: white !important; }
            .max-w-4xl { max-width: 100% !important; margin: 0 !important; }
            .rounded-[50px] { border-radius: 0 !important; border: 1px solid #eee !important; box-shadow: none !important; }
        }
    </style>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const timer = document.querySelector('.countdown-timer');
            if(!timer) return;

            function updateCountdown() {
                const now = new Date().getTime();
                const endDate = new Date(timer.getAttribute('data-end-date')).getTime();
                const distance = endDate - now;
                
                if (distance < 0) {
                    timer.innerHTML = "EXPIRED";
                    return;
                }
                
                const days = Math.floor(distance / (1000 * 60 * 60 * 24));
                const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((distance % (1000 * 60)) / 1000);
                
                let display = '';
                if (days > 0) display += days + 'h ';
                display += hours.toString().padStart(2, '0') + 'j ';
                display += minutes.toString().padStart(2, '0') + 'm ';
                display += seconds.toString().padStart(2, '0') + 'd';
                
                timer.innerHTML = display;
            }
            
            updateCountdown();
            setInterval(updateCountdown, 1000);
        });
    </script>
    @endpush
</x-customer-layout>
