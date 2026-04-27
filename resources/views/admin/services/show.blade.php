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
                        </div>
                        <div>
                            <p class="text-[11px] font-black text-gray-400 uppercase tracking-widest mb-1">Device</p>
                            <p class="font-bold text-[#14325a] text-[15px]"><i class="fa-solid fa-mobile-screen bg-gray-50 p-1 rounded-md border border-gray-200 text-gray-400 mr-2"></i>{{ $service->jenis_perangkat }}</p>
                        </div>
                        <div class="col-span-2 md:col-span-1">
                            <p class="text-[11px] font-black text-gray-400 uppercase tracking-widest mb-1">Metode Pengiriman</p>
                            <p class="font-bold text-[#14325a] text-[15px]">
                                @if($service->metode_pengiriman === 'pickup')
                                    <span class="text-cyan-600"><i class="fa-solid fa-truck-pickup bg-cyan-50 p-1 rounded-md border border-cyan-100 mr-2"></i>Pickup Teknisi</span>
                                @else
                                    <span class="text-blue-600"><i class="fa-solid fa-store bg-blue-50 p-1 rounded-md border border-blue-100 mr-2"></i>Antar Langsung</span>
                                @endif
                            </p>
                        </div>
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
                                        <option value="selesai" {{ $service->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                        <option value="batal" {{ $service->status == 'batal' ? 'selected' : '' }}>Batal</option>
                                    </select>
                                    <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none">
                                        <i class="fa-solid fa-chevron-down text-gray-400 text-[10px]"></i>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Assign Teknisi -->
                            <div>
                                <label class="block text-[12px] font-bold text-gray-700 uppercase tracking-widest mb-2">Pilih Teknisi</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fa-solid fa-user-gear text-gray-400"></i>
                                    </div>
                                    <select name="teknisi_id" class="w-full bg-gray-50 border border-gray-200 text-gray-800 text-sm rounded-xl focus:ring-[#0f76cd] focus:border-[#0f76cd] block pl-10 pr-10 py-3 outline-none font-bold appearance-none">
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
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Estimasi Waktu (Contoh field, bisa disesuaikan DB) -->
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
                            
                            <!-- Pilih Garansi -->
                            <div>
                                <label class="block text-[12px] font-bold text-gray-700 uppercase tracking-widest mb-2">Terapkan Garansi</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fa-solid fa-shield-halved text-gray-400"></i>
                                    </div>
                                    <select name="warranty_id" class="w-full bg-gray-50 border border-gray-200 text-gray-800 text-sm rounded-xl focus:ring-[#0f76cd] focus:border-[#0f76cd] block pl-10 pr-10 py-3 outline-none font-medium appearance-none">
                                        <option value="">-- Tanpa Garansi --</option>
                                        @foreach($warranties as $w)
                                            <option value="{{ $w->id }}" {{ $service->warranty_id == $w->id ? 'selected' : '' }}>{{ $w->kategori_garansi }} ({{ $w->masa_berlaku_hari }} Hari)</option>
                                        @endforeach
                                    </select>
                                    <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none">
                                        <i class="fa-solid fa-chevron-down text-gray-400 text-[10px]"></i>
                                    </div>
                                </div>
                                <p class="text-[11px] text-gray-400 mt-1 font-medium">Hanya aktif ketika status = Selesai.</p>
                            </div>
                        </div>
                        
                        <!-- Deskripsi Final / Catatan perbaikan -->
                        <div>
                            <label class="block text-[12px] font-bold text-gray-700 uppercase tracking-widest mb-2">Catatan Teknisi / Tindakan</label>
                            <textarea name="deskripsi_perbaikan" rows="3" class="w-full bg-gray-50 border border-gray-200 text-gray-800 text-sm rounded-xl focus:ring-[#0f76cd] focus:border-[#0f76cd] block p-3 outline-none font-medium" placeholder="Tuliskan tindakan yang telah dilakukan pada perangkat ini...">{{ old('deskripsi_perbaikan', $service->deskripsi_perbaikan) }}</textarea>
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
                    
                    <div class="pt-4 border-t border-dashed border-gray-200"></div>
                    
                    <div class="flex justify-between items-center">
                        <span class="font-black text-[#14325a] text-[15px] uppercase tracking-wider">Total</span>
                        <span class="font-black text-[#0f76cd] text-[18px]">Rp {{ number_format($service->total_biaya ?? 0, 0, ',', '.') }}</span>
                    </div>
                    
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
