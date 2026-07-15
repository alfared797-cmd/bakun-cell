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
                    </div>

                    @if($service->status == 'selesai' && $service->status_pembayaran_akhir === 'lunas')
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
                                @if($service->kurir)
                                    <span class="mt-3 block text-xs bg-cyan-50 border border-cyan-200 text-cyan-800 rounded-xl p-3 font-bold shadow-sm leading-relaxed">
                                        <i class="fa-solid fa-user-ninja mr-1.5"></i>Kurir: <strong>{{ $service->kurir->name }}</strong>
                                        @if($service->kurir->phone)
                                            <br><i class="fa-solid fa-phone mr-1.5"></i>{{ $service->kurir->phone }}
                                        @endif
                                    </span>
                                @endif
                            @endif
                        </div>
                        <div>
                            <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 px-1">Biaya Perbaikan</p>
                            <p class="font-black text-[#14325a] text-lg mb-1">
                                @if(in_array($service->status, ['batal', 'tidak_bisa_diperbaiki', 'dikembalikan']))
                                    Rp {{ number_format($service->total_biaya - $service->biaya_antar_jemput, 0, ',', '.') }}
                                @elseif(($service->total_biaya - $service->biaya_antar_jemput) > 0)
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

                    @if($service->estimasi_waktu > 0 || $service->no_antrian || $service->deadline_perbaikan || $service->is_one_stop)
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

                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-white rounded-2xl flex items-center justify-center text-blue-500 shadow-sm mr-4">
                                <i class="fa-solid fa-hourglass-half text-blue-500"></i>
                            </div>
                            <div>
                                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Prakiraan Selesai</p>
                                <p class="font-black text-[#14325a]">
                                    @if($service->estimasi_waktu > 0 && $service->estimasi_selesai)
                                        {{ $service->estimasi_selesai->format('d M Y, H:i') }} WIB
                                    @else
                                        -
                                    @endif
                                </p>
                            </div>
                        </div>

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

            @if($service->is_indent && in_array($service->status_indent, ['requested', 'approved', 'confirmed']))
            <div class="mb-6 p-6 rounded-[32px] border border-orange-100 bg-orange-50/50 flex items-start text-orange-900 shadow-sm relative overflow-hidden">
                <div class="w-12 h-12 bg-orange-500 text-white rounded-2xl flex items-center justify-center mr-4 shadow-lg shadow-orange-500/20 text-xl">
                    <i class="fa-solid fa-truck-fast"></i>
                </div>
                <div>
                    <h4 class="font-black text-sm uppercase tracking-widest mb-1">Informasi Indent Sparepart</h4>
                    @if($service->status_indent === 'requested')
                        <p class="text-xs font-bold opacity-80">
                            Perangkat Anda membutuhkan sparepart <span class="font-extrabold text-orange-700">"{{ $service->nama_sparepart_indent }}"</span> yang tidak tersedia di toko. Teknisi telah mengajukan permintaan indent, saat ini sedang menunggu admin untuk menentukan harga dan waktu indent.
                        </p>
                    @elseif($service->status_indent === 'approved')
                        <p class="text-xs font-bold opacity-80">
                            Perangkat Anda membutuhkan sparepart <span class="font-extrabold text-orange-700">"{{ $service->nama_sparepart_indent }}"</span> seharga <span class="font-extrabold text-[#14325a]">Rp {{ number_format($service->harga_sparepart_indent, 0, ',', '.') }}</span> dengan estimasi waktu indent <span class="font-extrabold text-orange-700">{{ $service->estimasi_hari_indent }} hari</span>.
                        </p>
                        <p class="text-[11px] font-semibold text-gray-500 mt-1">Silakan lakukan konfirmasi biaya di bawah untuk melanjutkan atau membatalkan.</p>
                    @elseif($service->status_indent === 'confirmed')
                        <p class="text-xs font-bold opacity-80 font-sans">
                            Indent sparepart <span class="font-extrabold text-orange-700">"{{ $service->nama_sparepart_indent }}"</span> telah disetujui dan sedang dalam proses pengadaan (Estimasi datang dalam <span class="font-extrabold text-orange-700">{{ $service->estimasi_hari_indent }} hari</span>).
                        </p>
                    @endif
                </div>
            </div>
            @endif

            <!-- Estimate Confirmation Logic -->
            @if($service->biaya_jasa > 0 && (!$service->is_indent || $service->status_indent === 'approved') && $service->persetujuan_biaya == 'pending' && !in_array($service->status, ['selesai', 'batal']))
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
                        
                        <!-- Detailed Breakdown component -->
                        <div class="bg-white rounded-3xl p-6 border border-blue-100 shadow-sm space-y-3 font-sans">
                            <h4 class="text-xs font-black text-[#14325a] uppercase tracking-widest flex items-center mb-3">
                                <i class="fa-solid fa-list-ul mr-2 text-blue-500"></i> Rincian Biaya Perbaikan
                            </h4>
                            <div class="divide-y divide-gray-100 text-xs">
                                <!-- Biaya Jasa -->
                                <div class="flex justify-between items-center py-2">
                                    <span class="text-gray-500 font-bold">Biaya Jasa Perbaikan</span>
                                    <span class="font-extrabold text-[#14325a]">Rp {{ number_format($service->biaya_jasa, 0, ',', '.') }}</span>
                                </div>
                                <!-- Spareparts list -->
                                @if($service->details->isNotEmpty())
                                    @foreach($service->details as $detail)
                                    @if($detail->sparepart)
                                    <div class="flex justify-between items-center py-2">
                                        <span class="text-gray-500 font-medium">{{ $detail->sparepart->nama_sparepart }} ({{ $detail->jumlah }}x)</span>
                                        <span class="font-bold text-gray-700">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</span>
                                    </div>
                                    @endif
                                    @endforeach
                                @endif
                                <!-- Indent Sparepart -->
                                @if($service->is_indent && in_array($service->status_indent, ['approved', 'confirmed']))
                                <div class="flex justify-between items-start py-3 bg-red-50/30 rounded-xl px-3 my-1">
                                    <div>
                                        <span class="block text-red-800 font-extrabold">{{ $service->nama_sparepart_indent }} <span class="bg-red-500 text-white text-[9px] font-bold px-1.5 py-0.5 rounded-full ml-1 uppercase">Indent</span></span>
                                        <span class="block text-[10px] text-gray-400 font-semibold mt-0.5">Estimasi waktu indent: {{ $service->estimasi_hari_indent }} hari</span>
                                    </div>
                                    <span class="font-extrabold text-red-700">Rp {{ number_format($service->harga_sparepart_indent, 0, ',', '.') }}</span>
                                </div>
                                @endif
                                <!-- Biaya Antar-Jemput -->
                                @if($service->metode_pengiriman === 'pickup' && $service->biaya_antar_jemput > 0)
                                <div class="flex justify-between items-center py-2">
                                    <span class="text-gray-500 font-bold">Biaya Antar-Jemput (Pickup)</span>
                                    <span class="font-extrabold text-[#14325a]">Rp {{ number_format($service->biaya_antar_jemput, 0, ',', '.') }}</span>
                                </div>
                                @endif
                                <!-- Biaya Cek Detail -->
                                <div class="flex justify-between items-center py-2 text-gray-500">
                                    <span class="font-medium">Biaya Cek (Hanya dibayar jika batal)</span>
                                    <span class="font-bold">Rp {{ number_format($service->biaya_cek_awal, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between items-center py-2 text-green-600">
                                    <span class="font-bold">Potongan Biaya Cek (Servis Dilanjutkan)</span>
                                    <span class="font-extrabold">-Rp {{ number_format($service->biaya_cek_awal, 0, ',', '.') }}</span>
                                </div>
                                <!-- Grand Total -->
                                <div class="flex justify-between items-center pt-3 border-t-2 border-gray-200">
                                    <span class="text-[#14325a] font-extrabold text-sm">Total Keseluruhan</span>
                                    <span class="font-black text-[#14325a] text-lg">Rp {{ number_format($service->total_biaya, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="flex flex-wrap gap-4 mt-6">
                            @if($service->estimasi_waktu > 0)
                            <div class="bg-white px-6 py-4 rounded-2xl border border-blue-100 shadow-sm">
                                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1 font-sans">Estimasi Waktu Kerja</p>
                                <p class="text-xl font-black text-[#14325a]">{{ $service->estimasi_waktu }} Menit</p>
                            </div>
                            @endif
                            @if($service->estimasi_waktu > 0 && $service->estimasi_selesai)
                            <div class="bg-white px-6 py-4 rounded-2xl border border-blue-100 shadow-sm">
                                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1 font-sans">Prakiraan Selesai</p>
                                <p class="text-xl font-black text-blue-600">{{ $service->estimasi_selesai->format('d M Y, H:i') }} WIB</p>
                            </div>
                            @endif
                        </div>
                        <p class="text-blue-900/70 font-bold leading-relaxed">
                            Apakah Anda setuju untuk melanjutkan perbaikan ini? Jika tidak, perbaikan akan otomatis dibatalkan.
                        </p>
                    </div>
                    
                    <form action="{{ route('customer.services.confirm', $service->id) }}" method="POST">
                        @csrf
                        <input type="hidden" name="decision" value="setuju">
                        
                        <div class="mb-8 p-6 bg-white rounded-3xl border border-blue-100 shadow-sm space-y-4">
                            <h4 class="text-xs font-black text-[#14325a] uppercase tracking-widest flex items-center">
                                <i class="fa-solid fa-credit-card mr-2 text-blue-500"></i> Pilih Opsi Pembayaran Awal
                            </h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <label class="border-2 border-blue-100 hover:border-blue-500 rounded-2xl p-5 flex items-center justify-between cursor-pointer transition-all relative">
                                    <div class="flex items-center">
                                        <input type="radio" name="pilihan_pembayaran_awal" value="dp" checked class="mr-3 text-blue-600 focus:ring-blue-500">
                                        <div>
                                            <span class="block font-black text-sm text-[#14325a]">Bayar DP (50%)</span>
                                            <span class="block text-[11px] font-bold text-gray-400 mt-0.5">Mulai dengan uang muka</span>
                                        </div>
                                    </div>
                                    <span class="font-black text-blue-600 text-sm">Rp {{ number_format($service->total_biaya * 0.5, 0, ',', '.') }}</span>
                                </label>
                                <label class="border-2 border-blue-100 hover:border-blue-500 rounded-2xl p-5 flex items-center justify-between cursor-pointer transition-all relative">
                                    <div class="flex items-center">
                                        <input type="radio" name="pilihan_pembayaran_awal" value="lunas" class="mr-3 text-blue-600 focus:ring-blue-500">
                                        <div>
                                            <span class="block font-black text-sm text-[#14325a]">Bayar Lunas (100%)</span>
                                            <span class="block text-[11px] font-bold text-gray-400 mt-0.5">Bebas repot pelunasan nanti</span>
                                        </div>
                                    </div>
                                    <span class="font-black text-[#14325a] text-sm">Rp {{ number_format($service->total_biaya, 0, ',', '.') }}</span>
                                </label>
                            </div>
                        </div>
                        
                        <div class="flex flex-wrap gap-4">
                            <button type="submit" class="bg-blue-600 text-white px-10 py-4 rounded-2xl font-black text-sm hover:bg-[#14325a] hover:shadow-lg transition-all uppercase tracking-widest flex items-center">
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

                    <!-- Keterangan Biaya Cek (Jika Batal) -->
                    <div class="mt-6 p-6 bg-red-50/50 rounded-3xl border border-red-100/50 text-xs text-red-800 space-y-2">
                        <p class="font-black uppercase tracking-wider flex items-center">
                            <i class="fa-solid fa-circle-exclamation mr-2 text-red-600 animate-pulse"></i> Informasi Pembatalan Servis
                        </p>
                        <p class="font-bold">
                            Jika Anda memilih untuk <span class="underline">tidak melanjutkan servis (Batalkan Service)</span>, maka Anda hanya akan dikenakan biaya pemeriksaan (Biaya Cek) dan biaya pengantaran (ongkir jika ada):
                        </p>
                        <ul class="list-disc pl-5 space-y-1 font-semibold">
                            <li>Biaya Cek Awal: <span class="font-black">Rp {{ number_format($service->biaya_cek_awal, 0, ',', '.') }}</span></li>
                            @if($service->metode_pengiriman === 'pickup' && $service->biaya_antar_jemput > 0)
                                <li>Biaya Antar-Jemput (Pickup): <span class="font-black">Rp {{ number_format($service->biaya_antar_jemput, 0, ',', '.') }}</span></li>
                                <li class="font-black text-red-700">Total Yang Harus Dibayar: Rp {{ number_format($service->biaya_cek_awal + $service->biaya_antar_jemput, 0, ',', '.') }}</li>
                            @else
                                <li class="font-black text-red-700">Total Yang Harus Dibayar: Rp {{ number_format($service->biaya_cek_awal, 0, ',', '.') }}</li>
                            @endif
                        </ul>
                    </div>
                </div>
            </div>
            @endif

            @php
                $bankBri = \App\Models\Setting::where('key', 'bank_bri_norek')->value('value');
                $bankBca = \App\Models\Setting::where('key', 'bank_bca_norek')->value('value');
                $walletNum = \App\Models\Setting::where('key', 'wallet_number')->value('value');
                $ownerName = \App\Models\Setting::where('key', 'payment_owner_name')->value('value');
                $sisaTagihan = floatval($service->total_biaya) - floatval($service->dp_dibayar);
            @endphp

            <!-- Menunggu Pembayaran Awal (DP / Lunas Upfront) -->
            @if($service->status === 'menunggu_pembayaran_awal')
            <div class="bg-gradient-to-br from-orange-50 to-white rounded-[40px] border-2 border-orange-100 p-10 md:p-14 shadow-xl shadow-orange-500/5 relative overflow-hidden">
                <div class="absolute right-[-2%] top-[-10%] opacity-5">
                    <i class="fa-solid fa-wallet text-[200px]"></i>
                </div>
                <div class="relative z-10">
                    <h3 class="text-2xl font-black text-orange-700 mb-4 flex items-center">
                        <i class="fa-solid fa-money-bill-transfer mr-3"></i> Pembayaran Awal
                    </h3>
                    
                    @if($service->status_pembayaran_awal === 'ditolak')
                        <div class="mb-6 p-5 bg-red-50 rounded-2xl border border-red-100 flex items-start text-red-800">
                            <i class="fa-solid fa-circle-exclamation text-xl mr-3 mt-0.5"></i>
                            <div>
                                <h5 class="font-black text-xs uppercase tracking-wider mb-1">Bukti Transfer Sebelumnya Ditolak</h5>
                                <p class="text-xs font-bold opacity-80">Alasan: "{{ $service->catatan_penolakan_awal }}"</p>
                                <p class="text-[11px] font-bold opacity-60 mt-1">Silakan lakukan transfer ulang dan unggah bukti transfer yang valid di bawah.</p>
                            </div>
                        </div>
                    @endif

                    <div class="space-y-6 mb-8">
                        <p class="text-orange-950/70 font-bold leading-relaxed">
                            Silakan lakukan transfer sesuai dengan opsi pembayaran yang Anda pilih:
                        </p>
                        <div class="bg-white p-6 rounded-3xl border border-orange-100/50 shadow-sm max-w-md">
                            <span class="text-[10px] font-black uppercase text-gray-400 tracking-widest block mb-1">JUMLAH YANG HARUS DITRANSFER</span>
                            <span class="text-2xl font-black text-orange-600 block">Rp {{ number_format($service->nominal_pembayaran_awal, 0, ',', '.') }}</span>
                            <span class="text-[11px] font-bold text-gray-400 mt-1 block uppercase tracking-wide">Tipe: {{ $service->pilihan_pembayaran_awal === 'dp' ? 'DP (Uang Muka 50%)' : 'Lunas Upfront (100%)' }}</span>
                        </div>
                        
                        <div class="bg-orange-50/50 p-6 rounded-3xl border border-orange-100/30 space-y-4">
                            <h5 class="text-xs font-black text-orange-800 uppercase tracking-widest flex items-center">
                                <i class="fa-solid fa-building-columns mr-2"></i> Rekening Tujuan Transfer
                            </h5>
                            <ul class="space-y-3 font-bold text-[#14325a] text-xs">
                                @if($bankBri)
                                <li class="flex justify-between items-center py-2 border-b border-orange-100/30">
                                    <span>Bank BRI</span>
                                    <span class="font-black text-sm">{{ $bankBri }}</span>
                                </li>
                                @endif
                                @if($bankBca)
                                <li class="flex justify-between items-center py-2 border-b border-orange-100/30">
                                    <span>Bank BCA / Blu</span>
                                    <span class="font-black text-sm">{{ $bankBca }}</span>
                                </li>
                                @endif
                                @if($walletNum)
                                <li class="flex justify-between items-center py-2 border-b border-orange-100/30">
                                    <span>E-Wallet (OVO/DANA/Gopay/SPay)</span>
                                    <span class="font-black text-sm">{{ $walletNum }}</span>
                                </li>
                                @endif
                                @if($ownerName)
                                <li class="flex justify-between items-center py-2">
                                    <span class="text-gray-400 uppercase tracking-wider text-[10px]">Atas Nama</span>
                                    <span class="font-black uppercase tracking-wide text-orange-800">{{ $ownerName }}</span>
                                </li>
                                @endif
                            </ul>
                        </div>
                    </div>
                    
                    <form action="{{ route('customer.services.upload_dp', $service->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4 max-w-md">
                        @csrf
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 px-1">Unggah Bukti Transfer (Gambar/Foto)</label>
                            <input type="file" name="bukti_pembayaran_awal" required accept="image/*"
                                   class="w-full bg-white border border-gray-200 rounded-2xl px-6 py-4 focus:ring-4 focus:ring-orange-500/10 focus:border-orange-500 transition-all font-bold text-gray-700">
                        </div>
                        <button type="submit" class="bg-orange-600 text-white px-8 py-4 rounded-2xl font-black text-sm hover:bg-[#14325a] transition-all uppercase tracking-widest flex items-center justify-center w-full shadow-lg shadow-orange-500/15">
                            <i class="fa-solid fa-cloud-arrow-up mr-2"></i> Unggah Bukti Pembayaran
                        </button>
                    </form>
                </div>
            </div>
            @endif

            <!-- Menunggu Verifikasi Pembayaran Awal -->
            @if($service->status === 'menunggu_verifikasi_awal')
            <div class="bg-gradient-to-br from-cyan-50 to-white rounded-[40px] border-2 border-cyan-100 p-10 md:p-14 shadow-xl shadow-cyan-500/5 relative overflow-hidden">
                <div class="absolute right-[-2%] top-[-10%] opacity-5">
                    <i class="fa-solid fa-hourglass-half text-[200px]"></i>
                </div>
                <div class="relative z-10 flex flex-col items-center text-center max-w-lg mx-auto">
                    <div class="w-16 h-16 bg-cyan-100 text-cyan-600 rounded-[22px] flex items-center justify-center text-2xl mb-6 shadow-inner">
                        <i class="fa-solid fa-spinner animate-spin"></i>
                    </div>
                    <h3 class="text-2xl font-black text-[#14325a] mb-3">Menunggu Verifikasi Bukti Pembayaran</h3>
                    <p class="text-gray-500 font-bold leading-relaxed text-sm">
                        Anda telah mengunggah bukti transfer pembayaran awal. Admin kami sedang memverifikasi transaksi tersebut. Perbaikan akan segera dimulai setelah verifikasi selesai.
                    </p>
                </div>
            </div>
            @endif

            <!-- Pelunasan Sisa Biaya -->
            @if(in_array($service->status, ['selesai', 'batal', 'tidak_bisa_diperbaiki', 'dikembalikan']) && $sisaTagihan > 0 && $service->status_pembayaran_akhir !== 'lunas')
            <div class="bg-gradient-to-br from-emerald-50 to-white rounded-[40px] border-2 border-emerald-100 p-10 md:p-14 shadow-xl shadow-emerald-500/5 relative overflow-hidden">
                <div class="absolute right-[-2%] top-[-10%] opacity-5">
                    <i class="fa-solid fa-money-check-dollar text-[200px]"></i>
                </div>
                <div class="relative z-10">
                    <h3 class="text-2xl font-black text-emerald-700 mb-4 flex items-center">
                        <i class="fa-solid fa-receipt mr-3"></i> Pelunasan Sisa Biaya
                    </h3>
                    
                    @if($service->status_pembayaran_akhir === 'ditolak')
                        <div class="mb-6 p-5 bg-red-50 rounded-2xl border border-red-100 flex items-start text-red-800">
                            <i class="fa-solid fa-circle-exclamation text-xl mr-3 mt-0.5"></i>
                            <div>
                                <h5 class="font-black text-xs uppercase tracking-wider mb-1">Bukti Pelunasan Sebelumnya Ditolak</h5>
                                <p class="text-xs font-bold opacity-80">Alasan: "{{ $service->catatan_penolakan_akhir }}"</p>
                                <p class="text-[11px] font-bold opacity-60 mt-1">Silakan lakukan transfer ulang dan unggah bukti yang valid di bawah.</p>
                            </div>
                        </div>
                    @endif

                    <div class="space-y-6 mb-8">
                        <p class="text-emerald-950/70 font-bold leading-relaxed">
                            @if(in_array($service->status, ['batal', 'tidak_bisa_diperbaiki', 'dikembalikan']))
                                Servis Anda dibatalkan / tidak bisa diperbaiki. Sesuai dengan ketentuan, Anda tetap dikenakan biaya cek awal dan biaya antar jemput (ongkir) jika ada. Rincian tagihan Anda adalah sebagai berikut:
                            @else
                                Perangkat Anda selesai diperbaiki. Rincian sisa tagihan Anda adalah sebagai berikut:
                            @endif
                        </p>
                        <div class="flex flex-wrap gap-4">
                            <div class="bg-white px-6 py-4 rounded-2xl border border-emerald-100 shadow-sm">
                                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Total Biaya</p>
                                <p class="text-lg font-black text-gray-500">Rp {{ number_format($service->total_biaya, 0, ',', '.') }}</p>
                            </div>
                            <div class="bg-white px-6 py-4 rounded-2xl border border-emerald-100 shadow-sm">
                                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">DP Telah Dibayar</p>
                                <p class="text-lg font-black text-emerald-600">Rp {{ number_format($service->dp_dibayar, 0, ',', '.') }}</p>
                            </div>
                            <div class="bg-white px-6 py-4 rounded-2xl border border-emerald-200 shadow-sm bg-emerald-50/20">
                                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Sisa Pembayaran</p>
                                <p class="text-xl font-black text-emerald-700">Rp {{ number_format($sisaTagihan, 0, ',', '.') }}</p>
                            </div>
                        </div>
                    </div>

                    <div x-data="{ method: 'transfer' }" class="space-y-6">
                        <div>
                            <span class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 px-1">Pilih Metode Pelunasan</span>
                            <div class="flex flex-wrap gap-4">
                                <button type="button" @click="method = 'transfer'" 
                                        :class="method === 'transfer' ? 'bg-emerald-600 text-white shadow-lg shadow-emerald-500/20' : 'bg-white text-gray-500 border border-gray-100'"
                                        class="px-6 py-3.5 rounded-2xl font-black text-[11px] uppercase tracking-wider transition-all">
                                    <i class="fa-solid fa-money-bill-transfer mr-2"></i> Transfer Bank & Kirim/Ambil
                                </button>
                                <button type="button" @click="method = 'tunai_toko'" 
                                        :class="method === 'tunai_toko' ? 'bg-emerald-600 text-white shadow-lg shadow-emerald-500/20' : 'bg-white text-gray-500 border border-gray-100'"
                                        class="px-6 py-3.5 rounded-2xl font-black text-[11px] uppercase tracking-wider transition-all">
                                    <i class="fa-solid fa-store mr-2"></i> Bayar Tunai di Toko (Saat Pengambilan)
                                </button>
                            </div>
                        </div>

                        <!-- Form Transfer Pelunasan -->
                        <div x-show="method === 'transfer'" class="space-y-6">
                            <div class="bg-emerald-50/50 p-6 rounded-3xl border border-emerald-100/30 space-y-4 max-w-md">
                                <h5 class="text-xs font-black text-emerald-800 uppercase tracking-widest flex items-center">
                                    <i class="fa-solid fa-building-columns mr-2"></i> Rekening Tujuan Transfer
                                </h5>
                                <ul class="space-y-3 font-bold text-[#14325a] text-xs">
                                    @if($bankBri)
                                    <li class="flex justify-between items-center py-2 border-b border-emerald-100/30">
                                        <span>Bank BRI</span>
                                        <span class="font-black text-sm">{{ $bankBri }}</span>
                                    </li>
                                    @endif
                                    @if($bankBca)
                                    <li class="flex justify-between items-center py-2 border-b border-emerald-100/30">
                                        <span>Bank BCA / Blu</span>
                                        <span class="font-black text-sm">{{ $bankBca }}</span>
                                    </li>
                                    @endif
                                    @if($walletNum)
                                    <li class="flex justify-between items-center py-2 border-b border-emerald-100/30">
                                        <span>E-Wallet (OVO/DANA/Gopay/SPay)</span>
                                        <span class="font-black text-sm">{{ $walletNum }}</span>
                                    </li>
                                    @endif
                                    @if($ownerName)
                                    <li class="flex justify-between items-center py-2">
                                        <span class="text-gray-400 uppercase tracking-wider text-[10px]">Atas Nama</span>
                                        <span class="font-black uppercase tracking-wide text-emerald-800">{{ $ownerName }}</span>
                                    </li>
                                    @endif
                                </ul>
                            </div>

                            <form action="{{ route('customer.services.select_pelunasan', $service->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4 max-w-md">
                                @csrf
                                <input type="hidden" name="metode_pelunasan" value="transfer">
                                <div>
                                    <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 px-1">Unggah Bukti Transfer Pelunasan</label>
                                    <input type="file" name="bukti_pembayaran_akhir" required accept="image/*"
                                           class="w-full bg-white border border-gray-200 rounded-2xl px-6 py-4 focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 transition-all font-bold text-gray-700">
                                </div>
                                <button type="submit" class="bg-emerald-600 text-white px-8 py-4 rounded-2xl font-black text-sm hover:bg-[#14325a] transition-all uppercase tracking-widest flex items-center justify-center w-full shadow-lg shadow-emerald-500/10">
                                    <i class="fa-solid fa-cloud-arrow-up mr-2"></i> Unggah Bukti Pelunasan
                                </button>
                            </form>
                        </div>

                        <!-- Bayar Tunai Toko -->
                        <div x-show="method === 'tunai_toko'" class="bg-gray-50 border border-gray-100 rounded-3xl p-6 space-y-4 max-w-lg">
                            <h5 class="text-xs font-black text-gray-700 uppercase tracking-widest flex items-center">
                                <i class="fa-solid fa-circle-check text-emerald-500 mr-2"></i> Konfirmasi Bayar di Toko
                            </h5>
                            <p class="text-xs text-gray-500 font-bold leading-relaxed">
                                Silakan kunjungi Toko Bakun Cell untuk mengambil perangkat Anda. Sisa pelunasan sebesar <strong>Rp {{ number_format($sisaTagihan, 0, ',', '.') }}</strong> diselesaikan langsung di depan kasir/admin counter saat unit diserahkan.
                            </p>
                            <form action="{{ route('customer.services.select_pelunasan', $service->id) }}" method="POST">
                                @csrf
                                <input type="hidden" name="metode_pelunasan" value="tunai_toko">
                                <button type="submit" class="bg-[#14325a] text-white px-8 py-4 rounded-2xl font-black text-sm hover:bg-blue-900 transition-all uppercase tracking-widest flex items-center justify-center">
                                    <i class="fa-solid fa-check mr-2"></i> Konfirmasi Pengambilan di Toko
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- Menunggu Verifikasi Pelunasan Akhir -->
            @if($service->status === 'pelunasan' && $service->metode_pelunasan === 'transfer')
            <div class="bg-gradient-to-br from-cyan-50 to-white rounded-[40px] border-2 border-cyan-100 p-10 md:p-14 shadow-xl shadow-cyan-500/5 relative overflow-hidden">
                <div class="absolute right-[-2%] top-[-10%] opacity-5">
                    <i class="fa-solid fa-hourglass-half text-[200px]"></i>
                </div>
                <div class="relative z-10 flex flex-col items-center text-center max-w-lg mx-auto">
                    <div class="w-16 h-16 bg-cyan-100 text-cyan-600 rounded-[22px] flex items-center justify-center text-2xl mb-6 shadow-inner">
                        <i class="fa-solid fa-spinner animate-spin"></i>
                    </div>
                    <h3 class="text-2xl font-black text-[#14325a] mb-3">Menunggu Verifikasi Pelunasan</h3>
                    <p class="text-gray-500 font-bold leading-relaxed text-sm">
                        Anda telah mengunggah bukti pelunasan sisa biaya. Admin kami sedang memverifikasi transaksi tersebut. Perangkat Anda akan segera dikirimkan oleh kurir (atau siap diserahterimakan) setelah verifikasi disetujui.
                    </p>
                </div>
            </div>
            @endif

            <!-- Menunggu Pengambilan & Pelunasan Tunai di Toko -->
            @if($service->status === 'pelunasan' && $service->metode_pelunasan === 'tunai_toko')
            <div class="bg-gradient-to-br from-emerald-50 to-white rounded-[40px] border-2 border-emerald-100 p-10 md:p-14 shadow-xl shadow-emerald-500/5 relative overflow-hidden">
                <div class="absolute right-[-2%] top-[-10%] opacity-5">
                    <i class="fa-solid fa-store text-[200px]"></i>
                </div>
                <div class="relative z-10 flex flex-col items-center text-center max-w-lg mx-auto">
                    <div class="w-16 h-16 bg-emerald-100 text-emerald-600 rounded-[22px] flex items-center justify-center text-2xl mb-6 shadow-inner">
                        <i class="fa-solid fa-store"></i>
                    </div>
                    <h3 class="text-2xl font-black text-[#14325a] mb-3">Siap Diambil di Toko</h3>
                    <p class="text-gray-500 font-bold leading-relaxed text-sm">
                        Anda telah memilih metode pelunasan secara tunai di toko. Silakan kunjungi Toko Bakun Cell untuk mengambil perangkat Anda. Sisa pelunasan sebesar <strong>Rp {{ number_format($sisaTagihan, 0, ',', '.') }}</strong> diselesaikan langsung di depan kasir/admin counter saat unit diserahkan.
                    </p>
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

                    @if($service->status == 'selesai' && $service->status_pembayaran_akhir === 'lunas' && !$service->rating)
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
                    @elseif($service->status == 'selesai' && $service->status_pembayaran_akhir === 'lunas' && $service->rating)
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
                                @elseif($service->estimasi_waktu > 0 && $service->estimasi_selesai) Estimasi: {{ $service->estimasi_selesai->format('d M Y, H:i') }} WIB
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
                    <div class="flex items-center space-x-4">
                        <div class="w-14 h-14 bg-blue-500/30 rounded-2xl flex items-center justify-center font-black text-xl border border-white/10">
                            {{ substr($service->teknisi->name, 0, 1) }}
                        </div>
                        <div>
                            <p class="font-black text-lg leading-none mb-1">{{ $service->teknisi->name }}</p>
                            <p class="text-[10px] font-bold text-blue-300 uppercase italic opacity-60">Pro Technician</p>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- Hubungi Toko Card -->
            @php
                $walletNum = $walletNum ?? \App\Models\Setting::where('key', 'wallet_number')->value('value');
                $cleanWalletNum = $walletNum ? preg_replace('/[^0-9]/', '', $walletNum) : '6282335416749';
                if ($walletNum && str_starts_with($cleanWalletNum, '0')) {
                    $cleanWalletNum = '62' . substr($cleanWalletNum, 1);
                }
            @endphp
            <div class="bg-white rounded-[40px] shadow-sm border border-gray-100 p-8 flex flex-col items-center text-center">
                <div class="w-12 h-12 bg-green-50 text-green-600 rounded-2xl flex items-center justify-center text-xl mb-4 shadow-inner">
                    <i class="fa-brands fa-whatsapp"></i>
                </div>
                <h5 class="text-sm font-black text-[#14325a] mb-2">Butuh Bantuan?</h5>
                <p class="text-xs text-gray-500 font-bold leading-relaxed mb-6">
                    Jika ada pertanyaan atau kendala mengenai perbaikan Anda, silakan hubungi WA Toko.
                </p>
                <a href="https://wa.me/{{ $cleanWalletNum }}" target="_blank" class="w-full bg-[#25d366] hover:bg-[#20ba5a] text-white py-3.5 rounded-2xl font-black text-xs uppercase tracking-widest text-center block transition-all">
                    Hubungi WA Toko
                </a>
            </div>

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

    @if($service->status == 'selesai' && $service->status_pembayaran_akhir === 'lunas')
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
                                            <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Total Biaya</p>
                                        </td>
                                        <td class="pt-10 text-right">
                                            <p class="text-xl font-black text-[#14325a] tracking-tight">Rp {{ number_format($service->total_biaya, 0, ',', '.') }}</p>
                                        </td>
                                    </tr>
                                    @if($service->dp_dibayar > 0)
                                    <tr>
                                        <td colspan="2" class="pt-4 text-right">
                                            <p class="text-[10px] font-black text-emerald-500 uppercase tracking-[0.2em]">DP Telah Dibayar</p>
                                        </td>
                                        <td class="pt-4 text-right">
                                            <p class="text-xl font-black text-emerald-600 tracking-tight">- Rp {{ number_format($service->dp_dibayar, 0, ',', '.') }}</p>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="2" class="pt-4 text-right">
                                            <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Sisa Pelunasan</p>
                                        </td>
                                        <td class="pt-4 text-right">
                                            <p class="text-3xl font-black text-blue-600 tracking-tighter">Rp {{ number_format($service->total_biaya - $service->dp_dibayar, 0, ',', '.') }}</p>
                                        </td>
                                    </tr>
                                    @else
                                    <tr>
                                        <td colspan="2" class="pt-4 text-right">
                                            <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Total Pembayaran</p>
                                        </td>
                                        <td class="pt-4 text-right">
                                            <p class="text-3xl font-black text-blue-600 tracking-tighter">Rp {{ number_format($service->total_biaya, 0, ',', '.') }}</p>
                                        </td>
                                    </tr>
                                    @endif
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
