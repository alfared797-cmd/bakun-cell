<x-admin-layout title="Detail Transaksi {{ $service->no_referensi }}">
    <div class="mb-8 flex items-center justify-between">
        <div>
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.services.index') }}" class="w-8 h-8 rounded-full bg-white border border-gray-200 flex items-center justify-center text-gray-500 hover:bg-gray-50 hover:text-[#0f76cd] transition-colors">
                    <i class="fa-solid fa-arrow-left text-sm"></i>
                </a>
                <h2 class="text-[24px] font-extrabold text-[#14325a] tracking-tight leading-tight">Detail Transaksi</h2>
            </div>
            <p class="text-gray-500 mt-1.5 text-[15px] font-medium ml-11">Kelola data perbaikan, teknisi, suku cadang, dan garansi.</p>
        </div>
        
        <div>
            @php
                $statusIcons = [
                    'pending' => 'fa-regular fa-clock bg-orange-100',
                    'penugasan' => 'fa-solid fa-user-plus bg-indigo-100',
                    'pemeriksaan' => 'fa-solid fa-microscope bg-cyan-100',
                    'perbaikan' => 'fa-solid fa-screwdriver-wrench bg-blue-100',
                    'sparepart' => 'fa-solid fa-gears bg-purple-100',
                    'selesai' => 'fa-solid fa-check bg-green-100',
                    'batal' => 'fa-solid fa-xmark bg-red-100',
                    'tidak_bisa_diperbaiki' => 'fa-solid fa-circle-xmark bg-red-100',
                    'dikembalikan' => 'fa-solid fa-rotate-left bg-gray-100',
                    'claim garansi' => 'fa-solid fa-shield-halved bg-indigo-100',
                    'kurir_mengambil' => 'fa-solid fa-truck-pickup bg-orange-100',
                    'kurir_membawa' => 'fa-solid fa-truck-ramp-box bg-orange-100',
                    'unit_sampai_toko' => 'fa-solid fa-store bg-indigo-100',
                    'kurir_mengembalikan' => 'fa-solid fa-truck bg-blue-100',
                    'pelanggan_menerima' => 'fa-solid fa-house-chimney-user bg-green-100',
                    'pelunasan' => 'fa-solid fa-receipt bg-cyan-100',
                ];
                $color = $service->status_color;
                $statusClasses = [
                    'orange' => 'bg-orange-50 text-orange-600 border-orange-200',
                    'indigo' => 'bg-indigo-50 text-indigo-600 border-indigo-200',
                    'cyan' => 'bg-cyan-50 text-cyan-600 border-cyan-200',
                    'blue' => 'bg-blue-50 text-blue-600 border-blue-200',
                    'purple' => 'bg-purple-50 text-purple-600 border-purple-200',
                    'emerald' => 'bg-green-50 text-green-600 border-green-200',
                    'red' => 'bg-red-50 text-red-600 border-red-200',
                    'gray' => 'bg-gray-50 text-gray-600 border-gray-200',
                ];
            @endphp
            <span class="{{ $statusClasses[$color] ?? 'bg-gray-50 text-gray-600 border-gray-200' }} px-4 py-2 rounded-xl text-[13px] font-bold border uppercase tracking-widest flex items-center">
                <i class="{{ $statusIcons[$service->status] ?? 'fa-solid fa-info bg-gray-100' }} p-1 rounded-md mr-2"></i> 
                {{ $service->status_label }}
            </span>
        </div>
    </div>

    @if(session('success'))
    <div class="mb-6 bg-green-50 text-green-700 px-5 py-4 rounded-2xl border border-green-100 flex items-center shadow-sm">
        <i class="fa-solid fa-circle-check text-green-500 mr-3 text-lg"></i>
        <span class="font-medium text-[14px]">{{ session('success') }}</span>
    </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- KOLOM KIRI: Informasi & Bukti -->
        <div class="lg:col-span-2 space-y-8">
            
            <!-- Detail Informasi -->
            <div class="bg-white rounded-[24px] border border-gray-100 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] overflow-hidden">
                <div class="px-6 py-5 border-b border-gray-50 flex items-center justify-between">
                    <h3 class="font-extrabold text-[#14325a] text-[16px]"><i class="fa-solid fa-info-circle text-[#0f76cd] mr-2"></i>Informasi Servis</h3>
                    <div class="text-[12px] font-bold text-gray-400 bg-gray-50 px-3 py-1 rounded-lg border border-gray-100">{{ $service->no_referensi }}</div>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <p class="text-[11px] font-black text-gray-400 uppercase tracking-widest mb-1">Pelanggan</p>
                            <p class="font-bold text-[#14325a] text-[15px]"><i class="fa-regular fa-user text-gray-400 mr-2 border border-gray-200 p-1 rounded-md bg-gray-50"></i>{{ optional($service->customer)->name ?? '-' }}</p>
                            @if(optional($service->customer)->phone)
                                <div class="mt-2 flex items-center flex-wrap gap-2 ml-10">
                                    <span class="text-xs text-gray-600 font-bold flex items-center bg-gray-50 px-2 py-1 rounded-lg border border-gray-100">
                                        <i class="fa-solid fa-phone text-gray-400 mr-1.5 text-[11px]"></i>{{ $service->customer->phone }}
                                    </span>
                                    @php
                                        $cleanPhone = preg_replace('/[^0-9]/', '', $service->customer->phone);
                                        if (str_starts_with($cleanPhone, '0')) {
                                            $cleanPhone = '62' . substr($cleanPhone, 1);
                                        }
                                    @endphp
                                    <a href="https://wa.me/{{ $cleanPhone }}" target="_blank" class="text-[10px] font-black text-green-600 hover:text-green-700 bg-green-50 hover:bg-green-100 px-2.5 py-1.5 rounded-lg transition-all flex items-center gap-1 border border-green-200 shadow-sm">
                                        <i class="fa-brands fa-whatsapp text-[12px]"></i> WhatsApp
                                    </a>
                                </div>
                            @endif
                        </div>
                        <div>
                            <p class="text-[11px] font-black text-gray-400 uppercase tracking-widest mb-1">Device</p>
                            <p class="font-bold text-[#14325a] text-[15px]"><i class="fa-solid fa-mobile-screen bg-gray-50 p-1 rounded-md border border-gray-200 text-gray-400 mr-2"></i>{{ $service->jenis_perangkat }}</p>
                        </div>
                        <div>
                            <p class="text-[11px] font-black text-gray-400 uppercase tracking-widest mb-1">Metode Pengiriman</p>
                            <p class="font-bold text-[#14325a] text-[15px]">
                                @if($service->metode_pengiriman === 'pickup')
                                    <span class="text-cyan-600"><i class="fa-solid fa-truck-pickup bg-cyan-50 p-1 rounded-md border border-cyan-100 mr-2"></i>Pickup Kurir</span>
                                @elseif($service->metode_pengiriman === 'antar_langsung_offline')
                                    <span class="text-blue-600"><i class="fa-solid fa-store bg-blue-50 p-1 rounded-md border border-blue-100 mr-2"></i>Antar Langsung (Offline)</span>
                                @else
                                    <span class="text-blue-600"><i class="fa-solid fa-store bg-blue-50 p-1 rounded-md border border-blue-100 mr-2"></i>Antar Langsung</span>
                                @endif
                            </p>
                        </div>
                        @if($service->metode_pengiriman === 'pickup')
                        <div>
                            <p class="text-[11px] font-black text-gray-400 uppercase tracking-widest mb-1">Jarak & Jadwal Jemput</p>
                            <p class="font-bold text-[#14325a] text-[13px]">
                                Jarak: <span class="text-cyan-600 font-extrabold">{{ $service->jarak_lokasi }} KM</span><br>
                                Waktu: <span class="text-cyan-600 font-extrabold">
                                    @if($service->waktu_pickup)
                                        @if($service->waktu_pickup->format('H:i') == '09:00')
                                            {{ $service->waktu_pickup->format('d M Y') }} (Sesi 1 09:00-12:00)
                                        @elseif($service->waktu_pickup->format('H:i') == '13:00')
                                            {{ $service->waktu_pickup->format('d M Y') }} (Sesi 2 13:00-15:00)
                                        @elseif($service->waktu_pickup->format('H:i') == '16:00')
                                            {{ $service->waktu_pickup->format('d M Y') }} (Sesi 3 16:00-18:00)
                                        @else
                                            {{ $service->waktu_pickup->format('d M Y (H:i)') }}
                                        @endif
                                    @else
                                        -
                                    @endif
                                </span>
                                @if($service->no_antrian_pickup)
                                    <br>Urutan Rute: <span class="text-cyan-600 font-extrabold">ke-{{ $service->no_antrian_pickup }}</span>
                                @endif
                                @if($service->estimasi_pickup)
                                    <br>Prakiraan Tiba: <span class="text-blue-600 font-extrabold">{{ $service->estimasi_pickup->format('H:i') }} WIB</span>
                                @endif
                                @if($service->kurir)
                                    <br>Kurir: <span class="text-indigo-600 font-extrabold">{{ $service->kurir->name }}</span>
                                @endif
                            </p>
                        </div>
                        @endif

                        @if($service->no_antrian_aktif)
                        <div>
                            <p class="text-[11px] font-black text-gray-400 uppercase tracking-widest mb-1">Nomor Antrean (Aktif)</p>
                            <p class="font-bold text-blue-600 text-[15px]">No. #{{ $service->no_antrian_aktif }} @if($service->no_antrian_aktif > 1) <span class="text-[11px] font-medium text-gray-400">({{ $service->no_antrian_aktif - 1 }} antrean di depan)</span> @else <span class="text-[11px] font-black text-green-500">(Sedang diproses)</span> @endif</p>
                        </div>
                        @elseif($service->no_antrian)
                        <div>
                            <p class="text-[11px] font-black text-gray-400 uppercase tracking-widest mb-1">Nomor Antrean</p>
                            <p class="font-bold text-blue-600 text-[15px]">No. #{{ $service->no_antrian }}</p>
                        </div>
                        @endif

                        <div>
                            <p class="text-[11px] font-black text-gray-400 uppercase tracking-widest mb-1">Prakiraan Selesai</p>
                            <p class="font-bold text-[#14325a] text-[13px]">
                                @if($service->estimasi_waktu > 0 && $service->estimasi_selesai)
                                    {{ $service->estimasi_selesai->format('d M Y, H:i') }}
                                @else
                                    -
                                @endif
                            </p>
                        </div>

                        @if($service->deadline_perbaikan)
                        <div>
                            <p class="text-[11px] font-black text-red-400 uppercase tracking-widest mb-1">Target Selesai (SLA)</p>
                            <p class="font-bold text-red-600 text-[13px]">{{ $service->deadline_perbaikan->format('d M Y, H:i') }}</p>
                        </div>
                        @endif

                        @if($service->keterangan_batal)
                        <div class="col-span-2">
                            <p class="text-[11px] font-black text-red-400 uppercase tracking-widest mb-1">Keterangan Batal</p>
                            <div class="bg-red-50 text-red-700 p-4 rounded-xl border border-red-100 font-medium text-[14px]">
                                {{ $service->keterangan_batal }}
                            </div>
                        </div>
                        @endif

                        <div class="col-span-2">
                            <p class="text-[11px] font-black text-gray-400 uppercase tracking-widest mb-1">Keluhan Utama</p>
                            <div class="bg-gray-50/50 p-4 rounded-xl border border-gray-100 text-[14px] text-gray-600 leading-relaxed font-medium">
                                {{ $service->keluhan_utama }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @if($service->metode_pengiriman === 'pickup')
            <!-- Informasi Pickup -->
            <div class="bg-white rounded-[24px] border border-cyan-100 shadow-[0_4px_20px_-4px_rgba(6,182,212,0.1)] overflow-hidden">
                <div class="px-6 py-5 border-b border-cyan-50 flex items-center justify-between bg-cyan-50/30">
                    <h3 class="font-extrabold text-[#14325a] text-[16px]"><i class="fa-solid fa-truck-pickup text-cyan-600 mr-2"></i>Informasi Pickup (Jemput Lokasi)</h3>
                    <span class="px-3 py-1 bg-cyan-100 text-cyan-700 text-[10px] font-black rounded-lg uppercase tracking-widest">Active Pickup</span>
                </div>
                <div class="p-6">
                    <div class="space-y-6">
                        <div>
                            <p class="text-[11px] font-black text-gray-400 uppercase tracking-widest mb-2 px-1">Alamat Penjemputan</p>
                            <div class="bg-gray-50 p-4 rounded-xl border border-gray-100 text-[14px] text-gray-700 font-medium leading-relaxed">
                                <i class="fa-solid fa-map-pin text-red-500 mr-2"></i> {{ $service->alamat_pickup }}
                            </div>
                        </div>

                        @if($service->latitude && $service->longitude)
                        <div>
                            <p class="text-[11px] font-black text-gray-400 uppercase tracking-widest mb-3 px-1">Titik Koordinat (GPS)</p>
                            <div id="admin-map" class="w-full h-64 rounded-2xl border border-gray-100 shadow-inner overflow-hidden z-0"></div>
                            <div class="mt-3 flex flex-wrap gap-4">
                                <div class="bg-gray-50 border border-gray-100 rounded-xl px-4 py-2 flex-1 min-w-[150px]">
                                    <span class="text-[9px] font-black text-gray-400 uppercase block mb-0.5">Latitude</span>
                                    <span class="text-xs font-bold text-gray-700">{{ $service->latitude }}</span>
                                </div>
                                <div class="bg-gray-50 border border-gray-100 rounded-xl px-4 py-2 flex-1 min-w-[150px]">
                                    <span class="text-[9px] font-black text-gray-400 uppercase block mb-0.5">Longitude</span>
                                    <span class="text-xs font-bold text-gray-700">{{ $service->longitude }}</span>
                                </div>
                                <a href="https://www.google.com/maps/search/?api=1&query={{ $service->latitude }},{{ $service->longitude }}" target="_blank" 
                                   class="bg-white border border-[#0f76cd] text-[#0f76cd] hover:bg-[#0f76cd] hover:text-white px-5 py-2.5 rounded-xl text-xs font-black transition-all flex items-center shadow-sm">
                                    <i class="fa-solid fa-external-link mr-2"></i> BUKA GOOGLE MAPS
                                </a>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            @endif

            <!-- Verifikasi Pembayaran Awal Card -->
            @if($service->status_pembayaran_awal === 'menunggu_verifikasi')
            <div class="bg-white rounded-[24px] border-2 border-orange-100 shadow-[0_8px_30px_-4px_rgba(249,115,22,0.1)] overflow-hidden mb-8" x-data="{ showReject: false }">
                <div class="px-6 py-5 border-b border-orange-50 bg-orange-50/20 flex items-center justify-between">
                    <h3 class="font-extrabold text-orange-950 text-[16px]"><i class="fa-solid fa-money-check-dollar text-orange-500 mr-2"></i>Verifikasi Pembayaran Awal</h3>
                    <span class="px-3 py-1 bg-orange-100 text-orange-700 text-[10px] font-black rounded-lg uppercase tracking-widest">Awaiting Verification</span>
                </div>
                <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <div class="space-y-4 font-bold text-gray-700 text-sm">
                            <div>
                                <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest block mb-1">Opsi Pembayaran</span>
                                <span class="text-sm font-black text-[#14325a] uppercase">{{ $service->pilihan_pembayaran_awal === 'dp' ? 'Down Payment (DP 50%)' : 'Lunas Upfront (100%)' }}</span>
                            </div>
                            <div>
                                <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest block mb-1">Nominal yang Ditransfer</span>
                                <span class="text-lg font-black text-orange-600">Rp {{ number_format($service->nominal_pembayaran_awal, 0, ',', '.') }}</span>
                            </div>
                        </div>
                        
                        <div class="mt-6 flex flex-wrap gap-3">
                            <form action="{{ route('admin.services.verify_dp', $service->id) }}" method="POST" class="inline">
                                @csrf
                                <input type="hidden" name="action" value="setuju">
                                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-black px-6 py-3 rounded-xl text-xs uppercase tracking-wider shadow-md shadow-green-500/20 transition-all">
                                    <i class="fa-solid fa-check mr-2"></i> Setujui Pembayaran
                                </button>
                            </form>
                            <button type="button" @click="showReject = !showReject" class="bg-red-50 text-red-600 border border-red-100 hover:bg-red-100 font-black px-6 py-3 rounded-xl text-xs uppercase tracking-wider transition-all">
                                <i class="fa-solid fa-xmark mr-2"></i> Tolak Pembayaran
                            </button>
                        </div>
                        
                        <form action="{{ route('admin.services.verify_dp', $service->id) }}" method="POST" x-show="showReject" class="mt-6 p-4 bg-red-50/50 border border-red-100 rounded-2xl space-y-3">
                            @csrf
                            <input type="hidden" name="action" value="tolak">
                            <label class="block text-[10px] font-black text-red-700 uppercase tracking-widest">Alasan Penolakan</label>
                            <input type="text" name="catatan_penolakan_awal" required placeholder="Contoh: Bukti transfer buram / nominal tidak sesuai" class="w-full bg-white border border-red-200 text-gray-800 text-xs rounded-xl focus:ring-red-500 focus:border-red-500 block p-3 outline-none font-medium">
                            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-black px-4 py-2.5 rounded-xl text-[10px] uppercase tracking-wider w-full transition-all">
                                Kirim Penolakan
                            </button>
                        </form>
                    </div>
                    
                    <div>
                        <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest block mb-2">Pratinjau Bukti Pembayaran</span>
                        @if($service->bukti_pembayaran_awal)
                            <a href="{{ Storage::url($service->bukti_pembayaran_awal) }}" target="_blank" class="block aspect-[4/3] rounded-xl overflow-hidden border border-gray-200 shadow-sm relative group">
                                <img src="{{ Storage::url($service->bukti_pembayaran_awal) }}" class="w-full h-full object-cover">
                                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                    <span class="text-white font-black text-xs uppercase tracking-widest"><i class="fa-solid fa-expand mr-1.5"></i> Perbesar</span>
                                </div>
                            </a>
                        @else
                            <div class="aspect-[4/3] rounded-xl border border-dashed border-gray-200 flex items-center justify-center text-gray-400 bg-gray-50">Tidak ada file bukti</div>
                        @endif
                    </div>
                </div>
            </div>
            @endif

            <!-- Verifikasi Pelunasan Akhir Card -->
            @if($service->status_pembayaran_akhir === 'menunggu_verifikasi')
            <div class="bg-white rounded-[24px] border-2 border-emerald-100 shadow-[0_8px_30px_-4px_rgba(16,185,129,0.1)] overflow-hidden mb-8" x-data="{ showReject: false }">
                <div class="px-6 py-5 border-b border-emerald-50 bg-emerald-50/20 flex items-center justify-between">
                    <h3 class="font-extrabold text-emerald-950 text-[16px]"><i class="fa-solid fa-receipt text-emerald-500 mr-2"></i>Verifikasi Pelunasan Akhir</h3>
                    <span class="px-3 py-1 bg-emerald-100 text-emerald-700 text-[10px] font-black rounded-lg uppercase tracking-widest">Awaiting Verification</span>
                </div>
                <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <div class="space-y-4 font-bold text-gray-700 text-sm">
                            <div>
                                <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest block mb-1">Status Pembayaran Awal</span>
                                <span class="text-sm font-black text-[#14325a] uppercase">DP Terbayar (Rp {{ number_format($service->dp_dibayar, 0, ',', '.') }})</span>
                            </div>
                            <div>
                                <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest block mb-1">Nominal Pelunasan</span>
                                <span class="text-lg font-black text-emerald-600">Rp {{ number_format($service->total_biaya - $service->dp_dibayar, 0, ',', '.') }}</span>
                            </div>
                        </div>
                        
                        <div class="mt-6 flex flex-wrap gap-3">
                            <form action="{{ route('admin.services.verify_pelunasan', $service->id) }}" method="POST" class="inline">
                                @csrf
                                <input type="hidden" name="action" value="setuju">
                                <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-black px-6 py-3 rounded-xl text-xs uppercase tracking-wider shadow-md shadow-emerald-500/20 transition-all">
                                    <i class="fa-solid fa-check mr-2"></i> Setujui Pelunasan
                                </button>
                            </form>
                            <button type="button" @click="showReject = !showReject" class="bg-red-50 text-red-600 border border-red-100 hover:bg-red-100 font-black px-6 py-3 rounded-xl text-xs uppercase tracking-wider transition-all">
                                <i class="fa-solid fa-xmark mr-2"></i> Tolak Pelunasan
                            </button>
                        </div>
                        
                        <form action="{{ route('admin.services.verify_pelunasan', $service->id) }}" method="POST" x-show="showReject" class="mt-6 p-4 bg-red-50/50 border border-red-100 rounded-2xl space-y-3">
                            @csrf
                            <input type="hidden" name="action" value="tolak">
                            <label class="block text-[10px] font-black text-red-700 uppercase tracking-widest">Alasan Penolakan</label>
                            <input type="text" name="catatan_penolakan_akhir" required placeholder="Contoh: Bukti transfer tidak sesuai sisa tagihan" class="w-full bg-white border border-red-200 text-gray-800 text-xs rounded-xl focus:ring-red-500 focus:border-red-500 block p-3 outline-none font-medium">
                            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-black px-4 py-2.5 rounded-xl text-[10px] uppercase tracking-wider w-full transition-all">
                                Kirim Penolakan
                            </button>
                        </form>
                    </div>
                    
                    <div>
                        <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest block mb-2">Pratinjau Bukti Pelunasan</span>
                        @if($service->bukti_pembayaran_akhir)
                            <a href="{{ Storage::url($service->bukti_pembayaran_akhir) }}" target="_blank" class="block aspect-[4/3] rounded-xl overflow-hidden border border-gray-200 shadow-sm relative group">
                                <img src="{{ Storage::url($service->bukti_pembayaran_akhir) }}" class="w-full h-full object-cover">
                                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                    <span class="text-white font-black text-xs uppercase tracking-widest"><i class="fa-solid fa-expand mr-1.5"></i> Perbesar</span>
                                </div>
                            </a>
                        @else
                            <div class="aspect-[4/3] rounded-xl border border-dashed border-gray-200 flex items-center justify-center text-gray-400 bg-gray-50">Tidak ada file bukti</div>
                        @endif
                    </div>
                </div>
            </div>
            @endif

            <!-- Handover Tunai Toko Card -->
            @if($service->status === 'pelunasan' && $service->metode_pelunasan === 'tunai_toko' && $service->status_pembayaran_akhir !== 'lunas')
            <div class="bg-white rounded-[24px] border-2 border-emerald-100 shadow-[0_8px_30px_-4px_rgba(16,185,129,0.1)] p-6 flex flex-col md:flex-row md:items-center justify-between gap-6 mb-8">
                <div class="flex-1">
                    <h3 class="font-extrabold text-[#14325a] text-[16px] mb-2"><i class="fa-solid fa-store text-emerald-500 mr-2"></i>Serah Terima & Pelunasan Tunai di Toko</h3>
                    <p class="text-xs text-gray-500 font-bold leading-relaxed">
                        Pelanggan memilih pelunasan secara langsung di counter kasir. Pastikan Anda telah menerima uang tunai pelunasan sebesar <strong>Rp {{ number_format($service->total_biaya - $service->dp_dibayar, 0, ',', '.') }}</strong> sebelum menyerahkan perangkat.
                    </p>
                </div>
                <form action="{{ route('admin.services.handover_offline', $service->id) }}" method="POST" class="shrink-0">
                    @csrf
                    <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-black px-6 py-4 rounded-xl text-xs uppercase tracking-wider shadow-md shadow-emerald-500/20 transition-all flex items-center">
                        <i class="fa-solid fa-handshake mr-2"></i> Serahkan Unit & Lunasi
                    </button>
                </form>
            </div>
            @endif

            <!-- Panel Pengaturan Transaksi (Form Update) -->
            <div class="bg-white rounded-[24px] border border-blue-100 shadow-[0_8px_30px_-4px_rgba(15,118,205,0.05)] overflow-hidden relative">
                <div class="absolute top-0 right-0 w-32 h-32 bg-blue-50 rounded-bl-[100px] -z-10 opacity-50"></div>
                
                <form action="{{ route('admin.services.update', $service->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="px-6 py-5 border-b border-blue-50">
                        <h3 class="font-extrabold text-[#14325a] text-[16px]"><i class="fa-solid fa-sliders text-[#0f76cd] mr-2"></i>Pengaturan Transaksi</h3>
                        <p class="text-[12px] text-gray-500 font-medium mt-1 ml-6">Perbarui status, teknisi, dan estimasi biaya.</p>
                    </div>
                    
                    <div class="p-6 space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Status Update -->
                            <div>
                                <label class="block text-[12px] font-bold text-gray-700 uppercase tracking-widest mb-2">Update Status</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fa-solid fa-bars-progress text-gray-400"></i>
                                    </div>
                                    <select name="status" class="w-full bg-gray-50 border border-gray-200 text-gray-800 text-sm rounded-xl focus:ring-[#0f76cd] focus:border-[#0f76cd] block pl-10 pr-10 py-3 outline-none font-medium appearance-none">
                                        <option value="pending" {{ $service->status == 'pending' ? 'selected' : '' }}>Pending (Menunggu)</option>
                                        <option value="penugasan" {{ $service->status == 'penugasan' ? 'selected' : '' }}>Penugasan Teknisi</option>
                                        <option value="pemeriksaan" {{ $service->status == 'pemeriksaan' ? 'selected' : '' }}>Pemeriksaan Teknisi</option>
                                        <option value="perbaikan" {{ $service->status == 'perbaikan' ? 'selected' : '' }}>Perbaikan Teknisi</option>
                                        <option value="sparepart" {{ $service->status == 'sparepart' ? 'selected' : '' }}>Pergantian Sparepart</option>
                                        <option value="menunggu_persetujuan_pelanggan" {{ $service->status == 'menunggu_persetujuan_pelanggan' ? 'selected' : '' }}>Menunggu Persetujuan Pelanggan</option>
                                        <option value="pelanggan_menyetujui" {{ $service->status == 'pelanggan_menyetujui' ? 'selected' : '' }}>Pelanggan Menyetujui</option>
                                        <option value="selesai" {{ $service->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                        <option value="pelunasan" {{ $service->status == 'pelunasan' ? 'selected' : '' }}>Pelunasan</option>
                                        <option value="batal" {{ $service->status == 'batal' ? 'selected' : '' }}>Batal</option>
                                        <option value="tidak_bisa_diperbaiki" {{ $service->status == 'tidak_bisa_diperbaiki' ? 'selected' : '' }}>Tidak Bisa Diperbaiki</option>
                                        <option value="dikembalikan" {{ $service->status == 'dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                                        @if($service->metode_pengiriman === 'pickup')
                                            <option value="kurir_mengambil" {{ $service->status == 'kurir_mengambil' ? 'selected' : '' }}>Kurir Sedang Dalam Perjalanan Mengambil</option>
                                            <option value="kurir_membawa" {{ $service->status == 'kurir_membawa' ? 'selected' : '' }}>Kurir Sudah Membawa Unit & Menuju Kantor</option>
                                            <option value="unit_sampai_toko" {{ $service->status == 'unit_sampai_toko' ? 'selected' : '' }}>Unit Sudah Sampai Toko</option>
                                            <option value="kurir_mengembalikan" {{ $service->status == 'kurir_mengembalikan' ? 'selected' : '' }}>Kurir Sedang Dalam Perjalanan Mengembalikan</option>
                                            <option value="pelanggan_menerima" {{ $service->status == 'pelanggan_menerima' ? 'selected' : '' }}>Pelanggan Sudah Menerima Unit</option>
                                        @endif
                                    </select>
                                    <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none">
                                        <i class="fa-solid fa-chevron-down text-gray-400 text-[10px]"></i>
                                    </div>
                                </div>
                            </div>
                            
                            @if($service->metode_pengiriman === 'pickup')
                            <!-- Pilih Kurir -->
                            <div>
                                <label class="block text-[12px] font-bold text-gray-700 uppercase tracking-widest mb-2">
                                    @if($service->status === 'selesai')
                                        Tugaskan Kurir Pengembalian
                                    @else
                                        Pilih Kurir
                                    @endif
                                </label>
                                @if($service->status === 'selesai')
                                    <div class="mb-2 p-3 bg-blue-50 rounded-xl border border-blue-100 text-[12px] text-blue-700 font-bold">
                                        <i class="fa-solid fa-circle-info mr-1"></i> Pilih kurir untuk mengembalikan unit yang sudah selesai ke pelanggan. Status akan berubah menjadi "Kurir Sedang Mengembalikan".
                                    </div>
                                @endif
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fa-solid fa-truck text-gray-400"></i>
                                    </div>
                                    <select name="kurir_id" class="w-full bg-gray-50 border border-gray-200 text-gray-800 text-sm rounded-xl focus:ring-[#0f76cd] focus:border-[#0f76cd] block pl-10 pr-10 py-3 outline-none font-bold appearance-none">
                                        <option value="">-- Belum Ditugaskan --</option>
                                        @foreach($kurirs as $kurir)
                                            <option value="{{ $kurir->id }}" {{ $service->kurir_id == $kurir->id ? 'selected' : '' }}>
                                                {{ $kurir->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none">
                                        <i class="fa-solid fa-chevron-down text-gray-400 text-[10px]"></i>
                                    </div>
                                </div>
                            </div>
                            @endif
                            
                            <!-- Assign Teknisi -->
                            @php
                                $isCourierStep = $service->metode_pengiriman === 'pickup' && in_array($service->status, ['pending', 'kurir_mengambil', 'kurir_membawa']);
                            @endphp
                            <div class="{{ $service->metode_pengiriman === 'pickup' ? 'md:col-span-2' : '' }}">
                                <label class="block text-[12px] font-bold text-gray-700 uppercase tracking-widest mb-2">Pilih Teknisi</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fa-solid fa-user-gear text-gray-400"></i>
                                    </div>
                                    <select name="teknisi_id" {{ $isCourierStep ? 'disabled' : '' }} class="w-full bg-gray-50 border border-gray-200 text-gray-800 text-sm rounded-xl focus:ring-[#0f76cd] focus:border-[#0f76cd] block pl-10 pr-10 py-3 outline-none font-bold appearance-none disabled:bg-gray-100 disabled:text-gray-400 disabled:cursor-not-allowed">
                                        <option value="">-- Belum Ditugaskan --</option>
                                        @foreach($teknisis as $teknisi)
                                            <option value="{{ $teknisi->id }}" {{ $service->teknisi_id == $teknisi->id ? 'selected' : '' }}>
                                                {{ $teknisi->name }} — (Antrean: {{ $teknisi->active_tasks_count }} Tugas Aktif)
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none">
                                        <i class="fa-solid fa-chevron-down text-gray-400 text-[10px]"></i>
                                    </div>
                                </div>
                                @if($isCourierStep)
                                    <p class="text-[11px] text-orange-500 mt-1.5 font-bold"><i class="fa-solid fa-circle-exclamation mr-1"></i> Teknisi belum dapat ditugaskan karena unit sedang dalam proses pickup oleh Kurir.</p>
                                @endif
                            </div>
                        </div>

                                <!-- Dynamic Workload Details Container -->
                                <div id="technician-jobs-container" class="mt-4 hidden space-y-3 bg-gray-50/50 p-4 rounded-xl border border-gray-100">
                                    <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest px-1">Daftar Tugas Aktif Teknisi</label>
                                    @foreach($teknisis as $teknisi)
                                        <div id="tech-jobs-{{ $teknisi->id }}" class="tech-jobs-list hidden space-y-3">
                                            @if($teknisi->services->isEmpty())
                                                <div class="text-xs font-bold text-gray-400 py-2 text-center">
                                                    Tidak ada tugas aktif (Teknisi senggang)
                                                </div>
                                            @else
                                                <div class="max-h-80 overflow-y-auto pr-1 grid grid-cols-1 sm:grid-cols-2 gap-3">
                                                    @foreach($teknisi->services as $activeService)
                                                        <div class="bg-white border border-gray-100 rounded-xl p-3 text-xs flex justify-between items-start hover:border-blue-100 transition-all shadow-sm">
                                                            <div class="space-y-1">
                                                                <span class="font-extrabold text-[#0f76cd] block">{{ $activeService->no_referensi }}</span>
                                                                <span class="font-black text-[#14325a] block">{{ $activeService->jenis_perangkat }}</span>
                                                                @if($activeService->kategori_kerusakan)
                                                                    <span class="text-[10px] font-black text-orange-600 uppercase tracking-wider block">Kerusakan: {{ $activeService->kategori_kerusakan }}</span>
                                                                @endif
                                                                <span class="text-gray-500 font-medium block">Keluhan: {{ Str::limit($activeService->keluhan_utama, 45) }}</span>
                                                            </div>
                                                            <div class="text-right ml-2 shrink-0">
                                                                <span class="px-2 py-0.5 bg-blue-50 text-[#0f76cd] font-black rounded-lg text-[9px] uppercase tracking-wider block mb-1.5 border border-blue-100/30">
                                                                    {{ $activeService->status_label }}
                                                                </span>
                                                                @if($activeService->estimasi_selesai)
                                                                    <span class="text-[9px] font-bold text-gray-400 block">Selesai: {{ $activeService->estimasi_selesai->format('H:i') }}</span>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>

                                <script>
                                    document.addEventListener('DOMContentLoaded', function() {
                                        const select = document.querySelector('select[name="teknisi_id"]');
                                        const container = document.getElementById('technician-jobs-container');
                                        const lists = document.querySelectorAll('.tech-jobs-list');

                                        function updateTechJobs() {
                                            const val = select.value;
                                            // Hide container and all child lists first
                                            container.classList.add('hidden');
                                            lists.forEach(list => list.classList.add('hidden'));

                                            if (val) {
                                                const activeList = document.getElementById('tech-jobs-' + val);
                                                if (activeList) {
                                                    container.classList.remove('hidden');
                                                    activeList.classList.remove('hidden');
                                                }
                                            }
                                        }

                                        select.addEventListener('change', updateTechJobs);
                                        updateTechJobs();
                                    });
                                </script>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Biaya Jasa -->
                            <div>
                                <label class="block text-[12px] font-bold text-gray-700 uppercase tracking-widest mb-2">Biaya Jasa (Rp)</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <span class="text-gray-500 font-bold">Rp</span>
                                    </div>
                                    <input type="number" name="biaya_jasa" value="{{ old('biaya_jasa', $service->biaya_jasa) }}" class="w-full bg-gray-50 border border-gray-200 text-gray-800 text-sm rounded-xl focus:ring-[#0f76cd] focus:border-[#0f76cd] block pl-10 pr-3 py-3 outline-none font-bold" placeholder="0">
                                </div>
                                <p class="text-[11px] text-gray-400 mt-1 font-medium">Belum termasuk biaya suku cadang.</p>
                            </div>
                            
                            <!-- Pilih Kategori Kerusakan -->
                            <div>
                                <label class="block text-[12px] font-bold text-gray-700 uppercase tracking-widest mb-2">Kategori Kerusakan (Garansi Otomatis)</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fa-solid fa-triangle-exclamation text-gray-400"></i>
                                    </div>
                                    <select name="kategori_kerusakan" class="w-full bg-gray-50 border border-gray-200 text-gray-800 text-sm rounded-xl focus:ring-[#0f76cd] focus:border-[#0f76cd] block pl-10 pr-10 py-3 outline-none font-medium appearance-none">
                                        <option value="" {{ $service->kategori_kerusakan === null ? 'selected' : '' }}>-- Belum Ditentukan --</option>
                                        @foreach($warranties as $warranty)
                                            @php
                                                $val = strtolower($warranty->kategori_garansi);
                                            @endphp
                                            <option value="{{ $val }}" {{ $service->kategori_kerusakan == $val ? 'selected' : '' }}>
                                                {{ ucfirst($warranty->kategori_garansi) }} (Garansi {{ $warranty->formatted_masa_berlaku ?: ($warranty->masa_berlaku_hari . ' Hari') }})
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none">
                                        <i class="fa-solid fa-chevron-down text-gray-400 text-[10px]"></i>
                                    </div>
                                </div>
                                <p class="text-[11px] text-gray-400 mt-1 font-medium">
                                    @if($service->warranty)
                                        Garansi Terpilih: {{ $service->warranty->kategori_garansi }} ({{ $service->warranty->formatted_masa_berlaku }})
                                    @else
                                        Garansi akan ditentukan otomatis berdasarkan kategori.
                                    @endif
                                </p>
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Keterangan Batal -->
                            <div>
                                <label class="block text-[12px] font-bold text-gray-700 uppercase tracking-widest mb-2">Keterangan Batal / Gagal</label>
                                <input type="text" name="keterangan_batal" value="{{ old('keterangan_batal', $service->keterangan_batal) }}" class="w-full bg-gray-50 border border-gray-200 text-gray-800 text-sm rounded-xl focus:ring-[#0f76cd] focus:border-[#0f76cd] block p-3 outline-none font-medium" placeholder="Tulis alasan jika perbaikan dibatalkan/tidak bisa diperbaiki...">
                            </div>
                            
                            <!-- Catatan Perbaikan / Tindakan -->
                            <div>
                                <label class="block text-[12px] font-bold text-gray-700 uppercase tracking-widest mb-2">Catatan Teknisi / Tindakan</label>
                                <textarea name="deskripsi_perbaikan" rows="2" class="w-full bg-gray-50 border border-gray-200 text-gray-800 text-sm rounded-xl focus:ring-[#0f76cd] focus:border-[#0f76cd] block p-3 outline-none font-medium" placeholder="Tuliskan tindakan yang telah dilakukan...">{{ old('deskripsi_perbaikan', $service->deskripsi_perbaikan) }}</textarea>
                            </div>
                        </div>
                        
                    </div>
                    
                    <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-end">
                        <button type="submit" class="bg-[#0f76cd] hover:bg-blue-700 text-white font-bold py-2.5 px-6 rounded-xl shadow-[0_4px_15px_-4px_rgba(15,118,205,0.4)] transition-all">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
            
        </div>
        
        <!-- KOLOM KANAN: Side Panel -->
        <div class="space-y-6">
            
            <!-- Ringkasan Biaya -->
            <div class="bg-white rounded-[24px] border border-gray-100 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] overflow-hidden">
                <div class="px-6 py-5 border-b border-gray-50">
                    <h3 class="font-extrabold text-[#14325a] text-[16px]"><i class="fa-solid fa-file-invoice text-[#0f76cd] mr-2"></i>Ringkasan Biaya</h3>
                </div>
                <div class="p-6 space-y-4">
                    <div class="flex justify-between items-center text-[14px]">
                        <span class="text-gray-500 font-medium">Biaya Jasa</span>
                        <span class="font-bold text-gray-800">Rp {{ number_format($service->biaya_jasa ?? 0, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between items-center text-[14px]">
                        <span class="text-gray-500 font-medium">Suku Cadang</span>
                        <span class="font-bold text-gray-800">Rp {{ number_format($service->details->sum('subtotal') ?? 0, 0, ',', '.') }}</span>
                    </div>
                    @if($service->metode_pengiriman === 'pickup' && $service->biaya_antar_jemput > 0)
                    <div class="flex justify-between items-center text-[14px]">
                        <span class="text-gray-500 font-medium">Biaya Antar Jemput (Pickup)</span>
                        <span class="font-bold text-gray-800">Rp {{ number_format($service->biaya_antar_jemput, 0, ',', '.') }}</span>
                    </div>
                    @endif
                    
                    <div class="pt-4 border-t border-dashed border-gray-200"></div>
                    
                    <div class="flex justify-between items-center">
                        <span class="font-black text-[#14325a] text-[14px] uppercase tracking-wider">Total</span>
                        <span class="font-bold text-gray-800 text-[15px]">Rp {{ number_format($service->total_biaya ?? 0, 0, ',', '.') }}</span>
                    </div>

                    @if($service->dp_dibayar > 0)
                    <div class="flex justify-between items-center text-[14px] text-green-600 mt-2">
                        <span class="font-bold">DP Terbayar</span>
                        <span class="font-bold">- Rp {{ number_format($service->dp_dibayar, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between items-center text-[14px] mt-2 pt-2 border-t border-gray-100">
                        <span class="font-black text-[#14325a] uppercase tracking-wider">Sisa Pelunasan</span>
                        <span class="font-black text-[#0f76cd] text-[18px]">Rp {{ number_format($service->total_biaya - $service->dp_dibayar, 0, ',', '.') }}</span>
                    </div>
                    @else
                    <div class="flex justify-between items-center text-[14px] mt-2 pt-2 border-t border-gray-100">
                        <span class="font-black text-[#14325a] uppercase tracking-wider">Sisa Pelunasan</span>
                        <span class="font-black text-[#0f76cd] text-[18px]">Rp {{ number_format($service->total_biaya ?? 0, 0, ',', '.') }}</span>
                    </div>
                    @endif
                    
                    @if($service->persetujuan_biaya)
                    <div class="mt-4 flex items-center justify-center p-3 rounded-xl border {{ $service->persetujuan_biaya == 'setuju' ? 'bg-green-50 border-green-200 text-green-700' : 'bg-red-50 border-red-200 text-red-700' }}">
                        <i class="fa-solid {{ $service->persetujuan_biaya == 'setuju' ? 'fa-check-circle' : 'fa-xmark-circle' }} mr-2"></i>
                        <span class="font-bold text-[13px] uppercase tracking-wider">Customer: {{ $service->persetujuan_biaya }}</span>
                    </div>
                    @else
                    <div class="mt-4 flex items-center justify-center p-3 rounded-xl border bg-gray-50 border-gray-200 text-gray-500">
                        <i class="fa-solid fa-clock-rotate-left mr-2"></i>
                        <span class="font-bold text-[13px] uppercase tracking-wider">Menunggu Konfirmasi</span>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Media/Foto Perangkat -->
            <div class="bg-white rounded-[24px] border border-gray-100 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] overflow-hidden">
                <div class="px-6 py-5 border-b border-gray-50">
                    <h3 class="font-extrabold text-[#14325a] text-[16px]"><i class="fa-regular fa-images text-[#0f76cd] mr-2"></i>Foto Perangkat</h3>
                </div>
                <div class="p-6">
                    @if($service->foto_perangkat)
                        <div class="aspect-[4/3] rounded-xl overflow-hidden border border-gray-200 shadow-sm relative group">
                            <img src="{{ Storage::url($service->foto_perangkat) }}" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-110">
                            <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center pointer-events-none">
                                <i class="fa-solid fa-magnifying-glass text-white text-3xl"></i>
                            </div>
                        </div>
                    @else
                        <div class="aspect-[4/3] rounded-xl border-2 border-dashed border-gray-200 flex flex-col items-center justify-center text-gray-400 bg-gray-50">
                            <i class="fa-regular fa-image text-3xl mb-2 text-gray-300"></i>
                            <span class="text-[12px] font-bold">Tidak ada foto</span>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Foto Pengerjaan Teknisi -->
            @if($service->foto_sebelum || $service->foto_sesudah)
            <div class="bg-white rounded-[24px] border border-gray-100 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] overflow-hidden">
                <div class="px-6 py-5 border-b border-gray-50">
                    <h3 class="font-extrabold text-[#14325a] text-[16px]"><i class="fa-solid fa-screwdriver-wrench text-[#0f76cd] mr-2"></i>Foto Pengerjaan Teknisi</h3>
                </div>
                <div class="p-6 space-y-6">
                    @if($service->foto_sebelum)
                        <div>
                            <span class="text-[11px] font-black text-gray-400 uppercase tracking-widest block mb-2">Sebelum Perbaikan</span>
                            <div class="aspect-[4/3] rounded-xl overflow-hidden border border-gray-200 shadow-sm relative group">
                                <img src="{{ Storage::url($service->foto_sebelum) }}" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-110">
                            </div>
                        </div>
                    @endif
                    @if($service->foto_sesudah)
                        <div>
                            <span class="text-[11px] font-black text-gray-400 uppercase tracking-widest block mb-2">Setelah Perbaikan</span>
                            <div class="aspect-[4/3] rounded-xl overflow-hidden border border-gray-200 shadow-sm relative group">
                                <img src="{{ Storage::url($service->foto_sesudah) }}" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-110">
                            </div>
                        </div>
                    @endif
                </div>
            </div>
            @endif

        </div>
    </div>
    @if($service->latitude && $service->longitude && $service->metode_pengiriman === 'pickup')
    @push('scripts')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const map = L.map('admin-map').setView([{{ $service->latitude }}, {{ $service->longitude }}], 16);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap'
            }).addTo(map);
            L.marker([{{ $service->latitude }}, {{ $service->longitude }}]).addTo(map)
                .bindPopup('Lokasi Penjemputan Customer')
                .openPopup();
            
            // Fix rendering for hidden/showing containers
            setTimeout(() => {
                map.invalidateSize();
            }, 500);
        });
    </script>
    @endpush
    @endif
</x-admin-layout>
