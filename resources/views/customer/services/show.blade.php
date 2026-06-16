<x-customer-layout title="Detail Perbaikan">
    <!-- Back Button -->
    <a href="{{ url()->previous() }}" class="inline-flex items-center text-gray-400 hover:text-[#14325a] font-black text-[10px] uppercase tracking-widest mb-8 group transition-all">
        <div class="w-8 h-8 bg-white rounded-lg shadow-sm border border-gray-100 flex items-center justify-center mr-3 group-hover:bg-blue-500 group-hover:text-white group-hover:border-blue-500 transition-all">
            <i class="fa-solid fa-arrow-left"></i>
        </div>
        Kembali ke Daftar
    </a>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
        
        <!-- Main Service Detail -->
        <div class="lg:col-span-2 space-y-10">
            <!-- Header Card -->
            <div class="bg-white rounded-[40px] shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-8 md:p-12">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-10">
                        <div class="flex items-center">
                            <div class="w-20 h-20 bg-blue-50 text-blue-600 rounded-[28px] flex items-center justify-center text-4xl shadow-inner mr-6">
                                <i class="fa-solid fa-mobile-screen-button"></i>
                            </div>
                            <div>
                                <span class="text-[10px] font-black uppercase text-blue-500 tracking-widest bg-blue-50 px-3 py-1 rounded-full mb-2 inline-block">Order #{{ $service->no_referensi }}</span>
                                <h2 class="text-3xl font-black text-[#14325a]">{{ $service->jenis_perangkat }}</h2>
                            </div>
                        </div>
                        <div class="flex flex-col items-end">
                            <span class="text-[11px] font-black uppercase text-gray-400 tracking-[0.2em] mb-2 px-1">Current Status</span>
                            <span class="px-6 py-2 rounded-2xl text-[12px] font-black uppercase tracking-widest border
                                @if($service->status == 'pending' || $service->status == 'kurir_mengambil') bg-orange-50 text-orange-600 border-orange-100
                                @elseif($service->status == 'penugasan' || $service->status == 'unit_sampai_toko') bg-indigo-50 text-indigo-600 border-indigo-100
                                @elseif($service->status == 'pemeriksaan') bg-cyan-50 text-cyan-600 border-cyan-100
                                @elseif($service->status == 'perbaikan' || $service->status == 'kurir_mengembalikan') bg-blue-50 text-blue-600 border-blue-100
                                @elseif($service->status == 'sparepart') bg-purple-50 text-purple-600 border-purple-100
                                @elseif($service->status == 'selesai' || $service->status == 'pelanggan_menerima') bg-emerald-50 text-emerald-600 border-emerald-100
                                @elseif($service->status == 'tidak_bisa_diperbaiki') bg-red-50 text-red-600 border-red-100
                                @elseif($service->status == 'dikembalikan') bg-gray-50 text-gray-600 border-gray-100
                                @else bg-red-50 text-red-600 border-red-100 @endif">
                                {{ $service->status_label }}
                            </span>
                        </div>
                    </div>

                    @if($service->status == 'selesai')
                    <div class="mb-10 flex items-center justify-between p-6 bg-blue-50/50 rounded-[32px] border border-blue-100">
                        <div class="flex items-center text-blue-900">
                            <div class="w-12 h-12 bg-blue-600 text-white rounded-2xl flex items-center justify-center mr-4 shadow-lg shadow-blue-500/20">
                                <i class="fa-solid fa-file-invoice"></i>
                            </div>
                            <div>
                                <h4 class="font-black text-sm uppercase tracking-widest">Nota Digital Tersedia</h4>
                                <p class="text-xs font-bold opacity-60">Transaksi ini telah selesai dan dilunasi.</p>
                            </div>
                        </div>
                        <button onclick="document.getElementById('modal-nota').classList.remove('hidden')" class="bg-blue-600 text-white px-6 py-3 rounded-2xl font-black text-[10px] uppercase tracking-widest hover:bg-[#14325a] transition-all shadow-lg shadow-blue-500/10">
                            Lihat Nota <i class="fa-solid fa-arrow-up-right-from-square ml-2"></i>
                        </button>
                    </div>
                    @endif

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 p-8 bg-gray-50/50 rounded-[32px] border border-gray-50">
                        <div>
                            <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 px-1">Metode Pengiriman</p>
                            <p class="font-black text-[#14325a] flex items-center mb-1">
                                <i class="fa-solid {{ $service->metode_pengiriman == 'pickup' ? 'fa-truck-pickup' : 'fa-store' }} mr-2 opacity-30"></i>
                                @if($service->metode_pengiriman === 'antar_langsung_offline')
                                    Antar Langsung (Offline)
                                @else
                                    {{ ucwords(str_replace('_', ' ', $service->metode_pengiriman)) }}
                                @endif
                            </p>
                            @if($service->metode_pengiriman === 'pickup')
                                <p class="text-[11px] text-cyan-600 font-bold">
                                    Jarak: {{ $service->jarak_lokasi }} KM<br>
                                    Ongkir: Rp {{ number_format($service->biaya_antar_jemput, 0, ',', '.') }}
                                </p>
                            @endif
                        </div>
                        <div>
                            <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 px-1">Biaya Perbaikan</p>
                            <p class="font-black text-[#14325a] text-lg mb-1">
                                @if($service->total_biaya > 0 || $service->status === 'batal')
                                    Rp {{ number_format($service->total_biaya, 0, ',', '.') }}
                                @else
                                    <span class="text-orange-500 text-sm">Menunggu Cek Admin</span>
                                @endif
                            </p>
                            <p class="text-[11px] text-gray-400 font-bold leading-tight">
                                Biaya Cek: Rp {{ number_format($service->biaya_cek_awal, 0, ',', '.') }}<br>
                                <span class="italic text-[10px] text-orange-500/80">(Hanya bayar cek jika servis dibatalkan)</span>
                            </p>
                        </div>
                        <div>
                            <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 px-1">Diajukan Pada</p>
                            <p class="font-black text-[#14325a] mb-1">{{ $service->created_at->format('d M Y, H:i') }}</p>
                            @if($service->waktu_pickup)
                                <p class="text-[11px] text-cyan-600 font-bold">
                                    Jadwal Jemput:<br>
                                    @if($service->waktu_pickup->format('H:i') == '09:00')
                                        {{ $service->waktu_pickup->format('d M Y') }} (Sesi 1 09:00-12:00)
                                    @elseif($service->waktu_pickup->format('H:i') == '13:00')
                                        {{ $service->waktu_pickup->format('d M Y') }} (Sesi 2 13:00-15:00)
                                    @elseif($service->waktu_pickup->format('H:i') == '16:00')
                                        {{ $service->waktu_pickup->format('d M Y') }} (Sesi 3 16:00-18:00)
                                    @else
                                        {{ $service->waktu_pickup->format('d M Y (H:i)') }}
                                    @endif
                                    @if($service->no_antrian_pickup)
                                        <br><span class="text-xs font-black uppercase text-cyan-700 bg-cyan-50 px-2.5 py-0.5 rounded-md mt-1.5 inline-block">Urutan Rute: ke-{{ $service->no_antrian_pickup }}</span>
                                    @endif
                                    @if($service->estimasi_pickup)
                                        <br><span class="text-xs font-black uppercase text-blue-700 bg-blue-50 px-2.5 py-0.5 rounded-md mt-1 inline-block">Prakiraan Tiba: {{ $service->estimasi_pickup->format('H:i') }} WIB</span>
                                    @endif
                                </p>
                            @endif
                        </div>
                    </div>

                    @if($service->estimasi_waktu > 0 || $service->no_antrian || $service->estimasi_selesai || $service->deadline_perbaikan || $service->is_one_stop)
                    <div class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-6 p-8 bg-blue-50/30 rounded-[32px] border border-blue-100/50">
                        @if($service->estimasi_waktu > 0)
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-white rounded-2xl flex items-center justify-center text-blue-500 shadow-sm mr-4">
                                <i class="fa-solid fa-clock text-blue-500"></i>
                            </div>
                            <div>
                                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Estimasi Pengerjaan</p>
                                <p class="font-black text-[#14325a]">{{ $service->estimasi_waktu }} Menit</p>
                            </div>
                        </div>
                        @endif

                        @if($service->no_antrian_aktif)
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-white rounded-2xl flex items-center justify-center text-blue-500 shadow-sm mr-4">
                                <i class="fa-solid fa-list-ol text-blue-500"></i>
                            </div>
                            <div>
                                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Nomor Antrean Anda (Aktif)</p>
                                <p class="font-black text-[#14325a]">No. #{{ $service->no_antrian_aktif }} @if($service->no_antrian_aktif > 1) <span class="text-[10px] font-medium text-gray-400">({{ $service->no_antrian_aktif - 1 }} antrean di depan Anda)</span> @else <span class="text-[10px] font-black text-green-500">(Sedang dikerjakan/diperiksa)</span> @endif</p>
                            </div>
                        </div>
                        @elseif($service->no_antrian)
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-white rounded-2xl flex items-center justify-center text-blue-500 shadow-sm mr-4">
                                <i class="fa-solid fa-list-ol text-blue-500"></i>
                            </div>
                            <div>
                                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Nomor Antrean Anda</p>
                                <p class="font-black text-[#14325a]">No. #{{ $service->no_antrian }}</p>
                            </div>
                        </div>
                        @endif

                        @if($service->estimasi_selesai)
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-white rounded-2xl flex items-center justify-center text-blue-500 shadow-sm mr-4">
                                <i class="fa-solid fa-hourglass-half text-blue-500"></i>
                            </div>
                            <div>
                                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Prakiraan Selesai</p>
                                <p class="font-black text-[#14325a]">{{ $service->estimasi_selesai->format('d M Y, H:i') }} WIB</p>
                            </div>
                        </div>
                        @endif

                        @if($service->deadline_perbaikan)
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-white rounded-2xl flex items-center justify-center text-red-500 shadow-sm mr-4">
                                <i class="fa-solid fa-circle-exclamation text-red-500"></i>
                            </div>
                            <div>
                                <p class="text-[10px] font-black text-red-400 uppercase tracking-widest mb-1">Target Selesai (SLA)</p>
                                <p class="font-black text-red-600">{{ $service->deadline_perbaikan->format('d M Y, H:i') }}</p>
                            </div>
                        </div>
                        @endif
                        
                        @if($service->is_one_stop)
                        <div class="flex items-center col-span-2">
                            <div class="w-12 h-12 bg-emerald-500 text-white rounded-2xl flex items-center justify-center shadow-lg shadow-emerald-500/20 mr-4">
                                <i class="fa-solid fa-bolt"></i>
                            </div>
                            <div>
                                <p class="text-[10px] font-black text-emerald-600 uppercase tracking-widest mb-1">Status Layanan</p>
                                <p class="font-black text-[#14325a]">One Stop Service <span class="text-[10px] text-emerald-500 ml-1">(Langsung Jadi)</span></p>
                            </div>
                        </div>
                        @endif
                    </div>
                    @endif
                </div>
            </div>

            <!-- Estimate Confirmation Logic -->
            @if(($service->service_fee_id || $service->serviceFees->count() > 0) && $service->persetujuan_biaya == 'pending' && !in_array($service->status, ['selesai', 'batal']))
            <div class="bg-gradient-to-br from-blue-50 to-white rounded-[40px] border-2 border-blue-100 p-10 md:p-14 shadow-xl shadow-blue-500/5 relative overflow-hidden">
                <div class="absolute right-[-2%] top-[-10%] opacity-5">
                    <i class="fa-solid fa-file-invoice-dollar text-[200px]"></i>
                </div>
                <div class="relative z-10">
                    <h3 class="text-2xl font-black text-blue-700 mb-4 flex items-center">
                        <i class="fa-solid fa-circle-info mr-3 animate-pulse"></i> Konfirmasi Perbaikan
                    </h3>
                    <div class="space-y-4 mb-8">
                        <p class="text-blue-900/70 font-bold leading-relaxed">
                            Teknisi telah menentukan biaya dan estimasi waktu perbaikan:
                        </p>
                        <div class="flex flex-wrap gap-4">
                            <div class="bg-white px-6 py-4 rounded-2xl border border-blue-100 shadow-sm">
                                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Total Biaya</p>
                                <p class="text-xl font-black text-[#14325a]">Rp {{ number_format($service->total_biaya, 0, ',', '.') }}</p>
                            </div>
                            @if($service->estimasi_waktu > 0)
                            <div class="bg-white px-6 py-4 rounded-2xl border border-blue-100 shadow-sm">
                                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Estimasi Waktu</p>
                                <p class="text-xl font-black text-[#14325a]">{{ $service->estimasi_waktu }} Menit</p>
                            </div>
                            @endif
                            @if($service->estimasi_selesai)
                            <div class="bg-white px-6 py-4 rounded-2xl border border-blue-100 shadow-sm">
                                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Prakiraan Selesai</p>
                                <p class="text-xl font-black text-blue-600">{{ $service->estimasi_selesai->format('d M Y, H:i') }}</p>
                            </div>
                            @endif
                        </div>
                        <p class="text-blue-900/70 font-bold leading-relaxed">
                            Apakah Anda setuju untuk melanjutkan perbaikan ini? Jika tidak, perbaikan akan otomatis dibatalkan.
                        </p>
                    </div>
                    <div class="flex flex-wrap gap-4">
                        <form action="{{ route('customer.services.confirm', $service->id) }}" method="POST" class="inline">
                            @csrf
                            <input type="hidden" name="decision" value="setuju">
                            <button class="bg-blue-600 text-white px-10 py-4 rounded-2xl font-black text-sm hover:bg-[#14325a] hover:shadow-lg transition-all uppercase tracking-widest flex items-center">
                                <i class="fa-solid fa-check mr-2"></i> Setuju & Lanjutkan
                            </button>
                        </form>
                        <form action="{{ route('customer.services.confirm', $service->id) }}" method="POST" class="inline">
                            @csrf
                            <input type="hidden" name="decision" value="tolak">
                            <button class="bg-white text-red-600 border border-red-100 px-10 py-4 rounded-2xl font-black text-sm hover:bg-red-50 transition-all uppercase tracking-widest flex items-center">
                                <i class="fa-solid fa-xmark mr-2"></i> Batalkan Service
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endif

            <!-- Courier Returning Confirmation -->
            @if($service->metode_pengiriman === 'pickup' && $service->status === 'kurir_mengembalikan')
            <div class="bg-gradient-to-br from-cyan-50 to-white rounded-[40px] border-2 border-cyan-100 p-10 md:p-14 shadow-xl shadow-cyan-500/5 relative overflow-hidden">
                <div class="absolute right-[-2%] top-[-10%] opacity-5">
                    <i class="fa-solid fa-truck-pickup text-[200px]"></i>
                </div>
                <div class="relative z-10">
                    <h3 class="text-2xl font-black text-cyan-700 mb-4 flex items-center">
                        <i class="fa-solid fa-circle-info mr-3 animate-pulse"></i> Konfirmasi Perangkat Diterima
                    </h3>
                    <div class="space-y-4 mb-8">
                        <p class="text-cyan-900/70 font-bold leading-relaxed">
                            Kurir sedang dalam perjalanan mengembalikan perangkat Anda. Setelah unit Anda terima dengan baik, harap lakukan konfirmasi penerimaan unit di bawah ini.
                        </p>
                    </div>
                    <div>
                        <form action="{{ route('customer.services.receive_unit', $service->id) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="bg-cyan-600 text-white px-10 py-4 rounded-2xl font-black text-sm hover:bg-[#14325a] hover:shadow-lg transition-all uppercase tracking-widest flex items-center">
                                <i class="fa-solid fa-check mr-2"></i> Konfirmasi Unit Sudah Diterima
                            </button>
                        </form>
                        <p class="text-[11px] text-gray-400 font-bold mt-3 italic">
                            * NB: Harap lakukan konfirmasi penerimaan hanya setelah Anda menerima perangkat fisik Anda dari kurir kami.
                        </p>
                    </div>
                </div>
            </div>
            @endif

            <!-- Description Card -->
            <div class="bg-white rounded-[40px] shadow-sm border border-gray-100 p-10 md:p-14">
                <div class="space-y-10">
                    <div>
                        <h4 class="text-xs font-black text-gray-400 uppercase tracking-[0.2em] mb-4 flex items-center">
                            <i class="fa-solid fa-comment-dots mr-2 text-blue-500"></i> Keluhan Utama
                        </h4>
                        <p class="text-gray-700 font-bold text-lg italic leading-relaxed">"{{ $service->keluhan_utama }}"</p>
                    </div>

                    @if($service->deskripsi_perbaikan)
                    <div>
                        <h4 class="text-xs font-black text-gray-400 uppercase tracking-[0.2em] mb-4 flex items-center">
                            <i class="fa-solid fa-screwdriver-wrench mr-2 text-gray-400"></i> Catatan Perbaikan Admin/Teknisi
                        </h4>
                        <div class="bg-gray-50 p-8 rounded-3xl border border-gray-100 font-medium text-gray-600 leading-relaxed">
                            {{ $service->deskripsi_perbaikan }}
                        </div>
                    </div>
                    @endif

                    @if($service->status == 'selesai' && !$service->rating)
                    <div class="pt-8 border-t border-gray-100">
                        <h4 class="text-lg font-black text-[#14325a] mb-6">Berikan Penilaian Anda</h4>
                        <form action="{{ route('customer.services.rate', $service->id) }}" method="POST" class="space-y-6">
                            @csrf
                            <div class="flex items-center space-x-2 text-3xl" x-data="{ rating: 0 }">
                                <template x-for="i in 5">
                                    <button type="button" @click="rating = i; $refs.ratingInput.value = i" 
                                            class="transition-all hover:scale-125 focus:outline-none"
                                            :class="i <= rating ? 'text-yellow-400' : 'text-gray-200'">
                                        <i class="fa-solid fa-star"></i>
                                    </button>
                                </template>
                                <input type="hidden" name="rating" x-ref="ratingInput" required>
                            </div>
                            <textarea name="ulasan" placeholder="Ceritakan pengalaman Anda..." 
                                      class="w-full bg-gray-50 border-gray-100 rounded-2xl px-6 py-4 focus:ring-4 focus:ring-blue-500/10 transition-all font-bold text-sm"></textarea>
                            <button class="bg-blue-600 text-white px-8 py-3 rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-blue-700 transition-all">Kirim Ulasan</button>
                        </form>
                    </div>
                    @elseif($service->rating)
                    <div class="pt-8 border-t border-gray-100">
                        <h4 class="text-xs font-black text-gray-400 uppercase tracking-[0.2em] mb-4 flex items-center">
                            <i class="fa-solid fa-star mr-2 text-yellow-500"></i> Penilaian & Ulasan Anda
                        </h4>
                        <div class="bg-blue-50/30 p-8 rounded-[32px] border border-blue-100/50">
                            <div class="flex items-center mb-4 text-yellow-400">
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= $service->rating)
                                        <i class="fa-solid fa-star text-lg"></i>
                                    @else
                                        <i class="fa-regular fa-star text-lg"></i>
                                    @endif
                                @endfor
                                <span class="ml-3 text-xs font-black text-blue-400 uppercase tracking-widest">{{ $service->rating }}.0 Rating</span>
                            </div>
                            <p class="text-gray-700 font-bold italic leading-relaxed text-sm">"{{ $service->ulasan ?? 'Tidak ada ulasan tertulis.' }}"</p>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Sidebar Timeline & Info -->
        <div class="space-y-10">
            <!-- Journey Progress -->
            <div class="bg-white rounded-[40px] shadow-sm border border-gray-100 p-10">
                <h4 class="text-sm font-black text-[#14325a] uppercase tracking-widest mb-8">Service Journey</h4>
                
                <div class="relative space-y-8">
                    <!-- Line -->
                    <div class="absolute left-6 top-2 bottom-2 w-0.5 bg-gray-100"></div>

                    <!-- Steps -->
                    <div class="relative flex items-start group">
                        <div class="z-10 w-12 h-12 rounded-2xl flex items-center justify-center shadow-lg {{ $service->created_at ? 'bg-emerald-500 text-white' : 'bg-gray-100 text-gray-400' }}">
                            <i class="fa-solid fa-paper-plane text-xs"></i>
                        </div>
                        <div class="ml-6 flex-1">
                            <h5 class="text-sm font-black text-[#14325a] mb-1">Diajukan</h5>
                            <p class="text-[10px] text-gray-400 font-bold uppercase">{{ $service->created_at->format('d M Y, H:i') }}</p>
                        </div>
                    </div>

                    <div class="relative flex items-start group">
                        <div class="z-10 w-12 h-12 rounded-2xl flex items-center justify-center shadow-lg {{ $service->total_biaya > 0 ? 'bg-emerald-500 text-white' : 'bg-gray-100 text-gray-400' }}">
                            <i class="fa-solid fa-calculator text-xs"></i>
                        </div>
                        <div class="ml-6 flex-1">
                            <h5 class="text-sm font-black text-[#14325a] mb-1">Estimasi Biaya</h5>
                            <p class="text-[10px] text-gray-400 font-bold uppercase italic">
                                @if($service->persetujuan_biaya == 'setuju') Disetujui Pelanggan
                                @elseif($service->persetujuan_biaya == 'tolak') Ditolak Pelanggan
                                @elseif($service->total_biaya > 0) Menunggu Persetujuan
                                @else Menunggu Admin @endif
                            </p>
                        </div>
                    </div>

                    <div class="relative flex items-start group">
                        <div class="z-10 w-12 h-12 rounded-2xl flex items-center justify-center shadow-lg {{ in_array($service->status, ['perbaikan', 'sparepart', 'selesai']) ? 'bg-blue-500 text-white' : 'bg-gray-100 text-gray-400' }}">
                            <i class="fa-solid fa-gears text-sm {{ in_array($service->status, ['perbaikan', 'sparepart']) ? 'animate-spin-slow' : '' }}"></i>
                        </div>
                        <div class="ml-6 flex-1">
                            <h5 class="text-sm font-black text-[#14325a] mb-1">Sedang Dikerjakan</h5>
                            <p class="text-[10px] text-gray-400 font-bold uppercase italic">
                                @if($service->status == 'perbaikan') Sedang Diperbaiki
                                @elseif($service->status == 'sparepart') Tunggu Sparepart
                                @elseif($service->status == 'selesai') Selesai Dikerjakan
                                @else Belum Dimulai @endif
                            </p>
                        </div>
                    </div>

                    <div class="relative flex items-start group">
                        <div class="z-10 w-12 h-12 rounded-2xl flex items-center justify-center shadow-lg {{ $service->status == 'selesai' ? 'bg-emerald-500 text-white' : 'bg-gray-100 text-gray-400' }}">
                            <i class="fa-solid fa-check-double text-xs"></i>
                        </div>
                        <div class="ml-6 flex-1">
                            <h5 class="text-sm font-black text-[#14325a] mb-1">Unit Selesai</h5>
                            <p class="text-[10px] text-gray-400 font-bold uppercase">
                                @if($service->tanggal_selesai) {{ $service->tanggal_selesai->format('d M Y, H:i') }} WIB
                                @elseif($service->estimasi_selesai) Estimasi: {{ $service->estimasi_selesai->format('d M Y, H:i') }} WIB
                                @else Estimasi: - @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Technician Card -->
            @if($service->teknisi)
            <div class="bg-[#14325a] rounded-[40px] p-10 text-white shadow-2xl shadow-blue-900/40 relative overflow-hidden">
                <div class="absolute right-[-10%] bottom-[-10%] opacity-10">
                    <i class="fa-solid fa-user-gear text-9xl"></i>
                </div>
                <div class="relative z-10">
                    <h4 class="text-[10px] font-black text-blue-300 uppercase tracking-widest mb-6">Handled By</h4>
                    <div class="flex items-center space-x-4 mb-8">
                        <div class="w-14 h-14 bg-blue-500/30 rounded-2xl flex items-center justify-center font-black text-xl border border-white/10">
                            {{ substr($service->teknisi->name, 0, 1) }}
                        </div>
                        <div>
                            <p class="font-black text-lg leading-none mb-1">{{ $service->teknisi->name }}</p>
                            <p class="text-[10px] font-bold text-blue-300 uppercase italic opacity-60">Pro Technician</p>
                        </div>
                    </div>
                    <a href="https://wa.me/{{ $service->teknisi->phone }}" target="_blank" class="w-full bg-white text-[#14325a] py-3.5 rounded-2xl font-black text-xs uppercase tracking-widest text-center block hover:bg-cyan-400 transition-all">
                        Hubungi via WA
                    </a>
                </div>
            </div>
            @endif

            <!-- Device Photo Card -->
            @if($service->foto_perangkat)
            <div class="bg-white rounded-[40px] shadow-sm border border-gray-100 p-10">
                <h4 class="text-xs font-black text-gray-400 uppercase tracking-[0.2em] mb-6 flex items-center">
                    <i class="fa-solid fa-camera mr-2 text-blue-500"></i> Foto Kondisi Perangkat
                </h4>
                <div class="aspect-video rounded-[32px] overflow-hidden border border-gray-100 shadow-inner group relative">
                    <img src="{{ Storage::url($service->foto_perangkat) }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity flex items-end p-8">
                        <p class="text-white text-xs font-bold italic">Bukti foto perangkat saat pendaftaran</p>
                    </div>
                </div>
            </div>
            @endif

            <!-- Technician Photos Card -->
            @if($service->foto_sebelum || $service->foto_sesudah)
            <div class="bg-white rounded-[40px] shadow-sm border border-gray-100 p-10">
                <h4 class="text-xs font-black text-gray-400 uppercase tracking-[0.2em] mb-6 flex items-center">
                    <i class="fa-solid fa-screwdriver-wrench mr-2 text-blue-500"></i> Foto Pengerjaan Teknisi
                </h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @if($service->foto_sebelum)
                    <div>
                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 px-1">Sebelum Perbaikan</p>
                        <div class="aspect-video rounded-[24px] overflow-hidden border border-gray-100 shadow-inner relative group">
                            <img src="{{ Storage::url($service->foto_sebelum) }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                        </div>
                    </div>
                    @endif
                    @if($service->foto_sesudah)
                    <div>
                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 px-1">Setelah Perbaikan</p>
                        <div class="aspect-video rounded-[24px] overflow-hidden border border-gray-100 shadow-inner relative group">
                            <img src="{{ Storage::url($service->foto_sesudah) }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                        </div>
                    </div>
                    @endif
                </div>
            </div>
            @endif
        </div>
    </div>

    <style>
        .animate-spin-slow { animation: spin 4s linear infinite; }
        @keyframes spin { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
    </style>

    @if($service->status == 'selesai')
    <!-- Modal Nota -->
    <div id="modal-nota" class="fixed inset-0 z-[100] hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-[#14325a]/90 backdrop-blur-sm transition-opacity" aria-hidden="true" onclick="document.getElementById('modal-nota').classList.add('hidden')"></div>

            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <div class="inline-block align-bottom bg-white rounded-[40px] text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full">
                <div class="relative bg-white">
                    <!-- Close Button -->
                    <button onclick="document.getElementById('modal-nota').classList.add('hidden')" class="absolute right-8 top-8 w-10 h-10 bg-gray-50 text-gray-400 rounded-xl flex items-center justify-center hover:bg-red-50 hover:text-red-500 transition-all z-10">
                        <i class="fa-solid fa-xmark"></i>
                    </button>

                    <!-- Invoice Content -->
                    <div class="p-10 sm:p-16" id="printable-nota">
                        <!-- Invoice Header -->
                        <div class="flex justify-between items-start mb-12">
                            <div>
                                <h1 class="text-3xl font-black text-[#14325a] mb-2 tracking-tighter">BAKUN CELL</h1>
                                <p class="text-[10px] font-black text-blue-500 uppercase tracking-[0.2em]">Service & Sparepart Center</p>
                            </div>
                            <div class="text-right">
                                <h2 class="text-xl font-black text-gray-800 mb-1 uppercase tracking-widest">Nota Servis</h2>
                                <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">#{{ $service->no_referensi }}</p>
                            </div>
                        </div>

                        <!-- Info Grid -->
                        <div class="grid grid-cols-2 gap-10 mb-12 pb-12 border-b-2 border-dashed border-gray-100">
                            <div>
                                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-4">Pelanggan</p>
                                <p class="font-black text-[#14325a] text-lg mb-1">{{ Auth::user()->name }}</p>
                                <p class="text-xs font-bold text-gray-400">{{ Auth::user()->phone ?? Auth::user()->email }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-4">Tanggal Selesai</p>
                                <p class="font-black text-[#14325a] text-lg mb-1">{{ $service->tanggal_selesai ? $service->tanggal_selesai->format('d F Y') : '-' }}</p>
                                <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Status: Lunas</p>
                            </div>
                        </div>

                        <!-- Items Table -->
                        <div class="mb-12">
                            <table class="w-full">
                                <thead>
                                    <tr class="text-[10px] font-black text-gray-400 uppercase tracking-widest text-left border-b border-gray-100">
                                        <th class="pb-4">Deskripsi Perbaikan / Item</th>
                                        <th class="pb-4 text-center">Qty</th>
                                        <th class="pb-4 text-right">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-50">
                                    <!-- Jasa Servis -->
                                    <tr>
                                        <td class="py-6">
                                            <p class="font-black text-[#14325a] text-sm mb-1">Jasa Perbaikan / Pengecekan</p>
                                            <p class="text-[10px] font-bold text-gray-400 italic">Biaya jasa teknisi profesional</p>
                                        </td>
                                        <td class="py-6 text-center font-bold text-gray-600 text-sm">1</td>
                                        <td class="py-6 text-right font-black text-[#14325a] text-sm">Rp {{ number_format($service->biaya_jasa, 0, ',', '.') }}</td>
                                    </tr>

                                    <!-- Spareparts -->
                                    @foreach($service->details as $detail)
                                    <tr>
                                        <td class="py-6">
                                            <p class="font-black text-[#14325a] text-sm mb-1">{{ $detail->sparepart->nama_sparepart }}</p>
                                            <p class="text-[10px] font-bold text-gray-400 italic">Harga satuan: Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</p>
                                        </td>
                                        <td class="py-6 text-center font-bold text-gray-600 text-sm">{{ $detail->jumlah }}</td>
                                        <td class="py-6 text-right font-black text-[#14325a] text-sm">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                                    </tr>
                                    @endforeach

                                    <!-- Biaya Antar Jemput (Pickup) -->
                                    @if($service->metode_pengiriman === 'pickup' && $service->biaya_antar_jemput > 0)
                                    <tr>
                                        <td class="py-6">
                                            <p class="font-black text-[#14325a] text-sm mb-1">Biaya Antar Jemput (Pickup)</p>
                                            <p class="text-[10px] font-bold text-gray-400 italic">Tarif pengiriman kurir</p>
                                        </td>
                                        <td class="py-6 text-center font-bold text-gray-600 text-sm">1</td>
                                        <td class="py-6 text-right font-black text-[#14325a] text-sm">Rp {{ number_format($service->biaya_antar_jemput, 0, ',', '.') }}</td>
                                    </tr>
                                    @endif
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="2" class="pt-10 text-right">
                                            <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Total Pembayaran</p>
                                        </td>
                                        <td class="pt-10 text-right">
                                            <p class="text-3xl font-black text-blue-600 tracking-tighter">Rp {{ number_format($service->total_biaya, 0, ',', '.') }}</p>
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                        <!-- Footer Note -->
                        <div class="bg-gray-50 rounded-3xl p-8 flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="w-12 h-12 bg-white rounded-2xl flex items-center justify-center text-blue-500 shadow-sm mr-4">
                                    <i class="fa-solid fa-shield-halved"></i>
                                </div>
                                <div>
                                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Garansi Layanan</p>
                                    <p class="text-xs font-black text-[#14325a]">
                                        @if($service->warranty)
                                            Berlaku s/d {{ $service->tanggal_selesai->addDays($service->warranty->durasi_hari)->format('d M Y') }}
                                        @else
                                            Tidak Ada Garansi
                                        @endif
                                    </p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="text-[9px] font-bold text-gray-400 uppercase italic leading-tight">Nota ini adalah bukti pembayaran sah<br>Simpan nota ini untuk klaim garansi.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Modal Actions -->
                    <div class="px-10 pb-16 flex gap-4">
                        <button onclick="window.print()" class="flex-1 bg-[#14325a] text-white py-4 rounded-2xl font-black text-xs uppercase tracking-[0.2em] hover:bg-blue-600 transition-all flex items-center justify-center">
                            <i class="fa-solid fa-print mr-3"></i> Cetak Nota
                        </button>
                        <button onclick="document.getElementById('modal-nota').classList.add('hidden')" class="flex-1 bg-gray-50 text-gray-400 py-4 rounded-2xl font-black text-xs uppercase tracking-[0.2em] hover:bg-gray-100 transition-all">
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        @media print {
            body * { visibility: hidden; }
            #printable-nota, #printable-nota * { visibility: visible; }
            #printable-nota { position: absolute; left: 0; top: 0; width: 100%; }
        }
    </style>
    @endif
</x-customer-layout>
