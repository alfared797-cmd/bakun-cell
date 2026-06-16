<x-admin-layout title="Laporan">
    <div class="mb-8 flex justify-between items-end">
        <div class="flex flex-col">
            <h2 class="text-[28px] font-extrabold text-[#14325a] tracking-tight leading-tight">Laporan & Analitik</h2>
            <p class="text-gray-500 mt-1.5 text-[15px] font-medium">Pantau performa bisnis dan ekspor data ke PDF/Excel.</p>
        </div>
    </div>

    <!-- Quick Stats Overview -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white p-6 rounded-[24px] border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center">
                    <i class="fa-solid fa-clipboard-list text-xl"></i>
                </div>
            </div>
            <p class="text-[14px] font-bold text-gray-400 mb-1">Total Servis</p>
            <h4 class="text-[24px] font-extrabold text-[#14325a]">{{ $stats['total_services'] }}</h4>
        </div>
        <div class="bg-white p-6 rounded-[24px] border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-green-50 text-green-600 rounded-2xl flex items-center justify-center">
                    <i class="fa-solid fa-money-bill-trend-up text-xl"></i>
                </div>
            </div>
            <p class="text-[14px] font-bold text-gray-400 mb-1">Total Pendapatan</p>
            <h4 class="text-[24px] font-extrabold text-[#14325a]">Rp {{ number_format($stats['revenue'], 0, ',', '.') }}</h4>
        </div>
        <div class="bg-white p-6 rounded-[24px] border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-purple-50 text-purple-600 rounded-2xl flex items-center justify-center">
                    <i class="fa-solid fa-boxes-stacked text-xl"></i>
                </div>
            </div>
            <p class="text-[14px] font-bold text-gray-400 mb-1">Data Sparepart</p>
            <h4 class="text-[24px] font-extrabold text-[#14325a]">{{ $stats['total_parts'] }}</h4>
        </div>
        <div class="bg-white p-6 rounded-[24px] border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-orange-50 text-orange-600 rounded-2xl flex items-center justify-center">
                    <i class="fa-solid fa-users text-xl"></i>
                </div>
            </div>
            <p class="text-[14px] font-bold text-gray-400 mb-1">Total Pelanggan</p>
            <h4 class="text-[24px] font-extrabold text-[#14325a]">{{ $stats['total_customers'] }}</h4>
        </div>
    </div>

    <!-- Main Filter Hub -->
    <div class="bg-white rounded-[24px] p-8 border border-gray-100 shadow-lg mb-8" 
         x-data="{ 
             type: '{{ $type ?? 'service' }}', 
             status: '{{ $filters['status'] ?? 'all' }}',
             init() {
                 this.$watch('type', value => {
                     if (value === 'garansi') {
                         this.status = 'aktif';
                     } else if (value === 'service') {
                         this.status = 'all';
                     }
                 });
             }
         }">
        <form action="{{ route('admin.reports.generate') }}" method="GET">
            <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
                <!-- Select Module -->
                <div class="flex flex-col">
                    <label class="text-[12px] font-extrabold text-[#14325a] mb-2 uppercase tracking-wide">Pilih Modul</label>
                    <div class="relative">
                        <select name="type" x-model="type" class="w-full pl-4 pr-10 py-3 bg-gray-50 border border-gray-200 rounded-xl text-[14px] font-bold text-gray-700 appearance-none focus:bg-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all cursor-pointer">
                            <option value="service" {{ (isset($type) && $type == 'service') ? 'selected' : '' }}>Servis Transaksi</option>
                            <option value="sparepart" {{ (isset($type) && $type == 'sparepart') ? 'selected' : '' }}>Inventaris Sparepart</option>
                            <option value="user" {{ (isset($type) && $type == 'user') ? 'selected' : '' }}>Data Pengguna</option>
                            <option value="teknisi" {{ (isset($type) && $type == 'teknisi') ? 'selected' : '' }}>Kinerja Teknisi</option>
                            <option value="garansi" {{ (isset($type) && $type == 'garansi') ? 'selected' : '' }}>Laporan Klaim Garansi</option>
                        </select>
                        <i class="fa-solid fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none"></i>
                    </div>
                </div>

                <!-- Date Start -->
                <div class="flex flex-col" x-show="!(type === 'service' && (status === 'pending' || status === 'proses'))">
                    <label class="text-[12px] font-extrabold text-[#14325a] mb-2 uppercase tracking-wide">Dari Tanggal</label>
                    <input type="date" name="start_date" value="{{ $filters['start_date'] ?? '' }}" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-[14px] font-bold text-gray-700 focus:bg-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none">
                </div>

                <!-- Date End -->
                <div class="flex flex-col" x-show="!(type === 'service' && (status === 'pending' || status === 'proses'))">
                    <label class="text-[12px] font-extrabold text-[#14325a] mb-2 uppercase tracking-wide">Sampai Tanggal</label>
                    <input type="date" name="end_date" value="{{ $filters['end_date'] ?? '' }}" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-[14px] font-bold text-gray-700 focus:bg-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none">
                </div>

                <!-- Action Button -->
                <div class="flex flex-col justify-end">
                    <button type="submit" class="w-full bg-[#0f76cd] text-white px-6 py-3.5 rounded-xl font-bold hover:bg-[#0c62ab] transition-all shadow-lg shadow-blue-500/30 flex items-center justify-center">
                        <i class="fa-solid fa-bolt mr-2"></i> Tampilkan Data
                    </button>
                </div>
            </div>

            <!-- Additional Filters (Conditional) -->
            <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 mt-4" x-show="type === 'service' || type === 'user' || type === 'garansi'" x-transition>
                <div class="flex flex-col" x-show="type === 'service' || type === 'garansi'">
                    <label class="text-[12px] font-extrabold text-[#14325a] mb-2 uppercase tracking-wide">Status</label>
                    <div class="relative">
                        <!-- Select Status for Service -->
                        <select name="status" x-model="status" x-show="type === 'service'" :disabled="type !== 'service'" class="w-full pl-4 pr-10 py-3 bg-gray-50 border border-gray-200 rounded-xl text-[14px] font-bold text-gray-700 appearance-none focus:bg-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all cursor-pointer">
                            <option value="all">Semua Status</option>
                            <option value="pending" {{ ($filters['status'] ?? '') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="proses" {{ ($filters['status'] ?? '') == 'proses' ? 'selected' : '' }}>Proses</option>
                            <option value="selesai" {{ ($filters['status'] ?? '') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                            <option value="batal" {{ ($filters['status'] ?? '') == 'batal' ? 'selected' : '' }}>Batal</option>
                            <option value="tidak_bisa_diperbaiki" {{ ($filters['status'] ?? '') == 'tidak_bisa_diperbaiki' ? 'selected' : '' }}>Tidak Bisa Diperbaiki</option>
                            <option value="dikembalikan" {{ ($filters['status'] ?? '') == 'dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                        </select>

                        <!-- Select Status for Garansi -->
                        <select name="status" x-model="status" x-show="type === 'garansi'" :disabled="type !== 'garansi'" class="w-full pl-4 pr-10 py-3 bg-gray-50 border border-gray-200 rounded-xl text-[14px] font-bold text-gray-700 appearance-none focus:bg-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all cursor-pointer">
                            <option value="aktif" {{ ($filters['status'] ?? '') == 'aktif' ? 'selected' : '' }}>Garansi Pelanggan Aktif</option>
                            <option value="masuk" {{ ($filters['status'] ?? '') == 'masuk' ? 'selected' : '' }}>Daftar Garansi yang Masuk</option>
                            <option value="riwayat" {{ ($filters['status'] ?? '') == 'riwayat' ? 'selected' : '' }}>Riwayat Klaim Garansi</option>
                        </select>
                        <i class="fa-solid fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none"></i>
                    </div>
                </div>

                <div class="flex flex-col" x-show="type === 'user'">
                    <label class="text-[12px] font-extrabold text-[#14325a] mb-2 uppercase tracking-wide">Role Pengguna</label>
                    <div class="relative">
                        <select name="role" class="w-full pl-4 pr-10 py-3 bg-gray-50 border border-gray-200 rounded-xl text-[14px] font-bold text-gray-700 appearance-none focus:bg-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all cursor-pointer">
                            <option value="all">Semua Role</option>
                            <option value="admin" {{ ($filters['role'] ?? '') == 'admin' ? 'selected' : '' }}>Admin</option>
                            <option value="teknisi" {{ ($filters['role'] ?? '') == 'teknisi' ? 'selected' : '' }}>Teknisi</option>
                            <option value="customer" {{ ($filters['role'] ?? '') == 'customer' ? 'selected' : '' }}>Customer</option>
                        </select>
                        <i class="fa-solid fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none"></i>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- Results Table -->
    @if(isset($results))
    <div class="bg-white rounded-[24px] border border-gray-100 shadow-xl overflow-hidden mb-8 slide-up">
        <div class="p-6 border-b border-gray-50 flex flex-col md:flex-row justify-between items-center bg-gray-50/50 gap-4">
            <div>
                <h3 class="font-extrabold text-[#14325a] text-[17px] flex items-center">
                    <i class="fa-solid fa-table-list mr-2 text-blue-600"></i> Hasil Laporan {{ ucfirst($type) }}
                </h3>
                <p class="text-[13px] font-medium text-gray-500 mt-1">Ditemukan {{ $results->count() }} data sesuai kriteria.</p>
            </div>
            
            <div class="flex items-center space-x-3">
                <!-- Export PDF -->
                <form action="{{ route('admin.reports.export') }}" method="GET" target="_blank">
                    @foreach($filters as $key => $val) <input type="hidden" name="{{ $key }}" value="{{ $val }}"> @endforeach
                    <input type="hidden" name="format" value="pdf">
                    <button type="submit" class="bg-red-50 text-red-600 px-5 py-2.5 rounded-xl font-bold hover:bg-red-100 transition-all border border-red-100 flex items-center shadow-sm">
                        <i class="fa-solid fa-file-pdf mr-2"></i> PDF
                    </button>
                </form>

                <!-- Export Excel -->
                <form action="{{ route('admin.reports.export') }}" method="GET">
                    @foreach($filters as $key => $val) <input type="hidden" name="{{ $key }}" value="{{ $val }}"> @endforeach
                    <input type="hidden" name="format" value="excel">
                    <button type="submit" class="bg-emerald-50 text-emerald-600 px-5 py-2.5 rounded-xl font-bold hover:bg-emerald-100 transition-all border border-emerald-100 flex items-center shadow-sm">
                        <i class="fa-solid fa-file-excel mr-2"></i> Excel
                    </button>
                </form>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm whitespace-nowrap">
                <thead class="bg-white border-b border-gray-100 text-gray-400 font-bold text-[11px] uppercase tracking-wider">
                    <tr>
                        @if($type === 'service')
                            <th class="px-6 py-4">No. Ref</th>
                            <th class="px-6 py-4">Tanggal</th>
                            <th class="px-6 py-4">Pelanggan</th>
                            <th class="px-6 py-4 text-center">Status</th>
                            <th class="px-6 py-4 text-right">Total Biaya</th>
                        @elseif($type === 'sparepart')
                            <th class="px-6 py-4">Sparepart</th>
                            <th class="px-6 py-4">Kategori</th>
                            <th class="px-6 py-4 text-center">Stok</th>
                            <th class="px-6 py-4 text-right">H. Jual</th>
                            <th class="px-6 py-4 text-right">Potensi Margin</th>
                        @elseif($type === 'user')
                            <th class="px-6 py-4">Nama</th>
                            <th class="px-6 py-4">Email</th>
                            <th class="px-6 py-4">Role</th>
                            <th class="px-6 py-4">Phone</th>
                            <th class="px-6 py-4">Join Date</th>
                        @elseif($type === 'teknisi')
                            <th class="px-6 py-4">Nama Teknisi</th>
                            <th class="px-6 py-4">Email</th>
                            <th class="px-6 py-4 text-center">Total Tugas</th>
                            <th class="px-6 py-4 text-center">Selesai</th>
                            <th class="px-6 py-4 text-center">Aktif</th>
                            <th class="px-6 py-4 text-center">Ringan</th>
                            <th class="px-6 py-4 text-center">Sedang</th>
                            <th class="px-6 py-4 text-center">Berat</th>
                            <th class="px-6 py-4 text-center">Klaim Garansi</th>
                            <th class="px-6 py-4 text-right">Pendapatan Jasa</th>
                        @elseif($type === 'garansi')
                            <th class="px-6 py-4">No. Ref</th>
                            <th class="px-6 py-4">Pelanggan</th>
                            <th class="px-6 py-4">Device</th>
                            <th class="px-6 py-4">Tipe Garansi</th>
                            <th class="px-6 py-4">{{ ($filters['status'] ?? '') === 'aktif' ? 'Mulai Garansi' : 'Tanggal Klaim' }}</th>
                            <th class="px-6 py-4 text-center">Status</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($results as $item)
                        <tr class="hover:bg-blue-50/20 transition-colors">
                            @if($type === 'service')
                                <td class="px-6 py-4 font-extrabold text-[#14325a]">{{ $item->no_referensi }}</td>
                                <td class="px-6 py-4 text-gray-500 font-medium">{{ $item->created_at->format('d M Y') }}</td>
                                <td class="px-6 py-4 font-bold text-gray-800">{{ $item->customer->name ?? '-' }}</td>
                                <td class="px-6 py-4 text-center">
                                    @php
                                        $displayStatus = in_array($item->status, ['penugasan', 'pemeriksaan', 'perbaikan', 'sparepart']) ? 'proses' : $item->status;
                                    @endphp
                                    <span class="px-3 py-1 rounded-full text-[10px] font-extrabold uppercase border
                                        @if($displayStatus == 'pending') bg-yellow-50 text-yellow-600 border-yellow-200
                                        @elseif($displayStatus == 'proses') bg-blue-50 text-blue-600 border-blue-200
                                        @elseif($displayStatus == 'selesai') bg-green-50 text-green-600 border-green-200
                                        @elseif($displayStatus == 'dikembalikan') bg-gray-50 text-gray-600 border-gray-200
                                        @else bg-red-50 text-red-600 border-red-200 @endif">
                                        {{ str_replace('_', ' ', $displayStatus) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right font-extrabold text-[#14325a]">Rp {{ number_format($item->total_biaya, 0, ',', '.') }}</td>
                            @elseif($type === 'sparepart')
                                <td class="px-6 py-4 font-bold text-[#14325a]">{{ $item->nama_sparepart }}</td>
                                <td class="px-6 py-4 text-gray-500 font-medium">{{ $item->kategori }}</td>
                                <td class="px-6 py-4 text-center font-bold {{ $item->stok < 5 ? 'text-red-500' : 'text-emerald-500' }}">{{ $item->stok }}</td>
                                <td class="px-6 py-4 text-right font-bold">Rp {{ number_format($item->harga_jual, 0, ',', '.') }}</td>
                                <td class="px-6 py-4 text-right font-extrabold text-blue-600">Rp {{ number_format($item->harga_jual - $item->harga_beli, 0, ',', '.') }}</td>
                            @elseif($type === 'user')
                                <td class="px-6 py-4 font-bold text-[#14325a]">{{ $item->name }}</td>
                                <td class="px-6 py-4 text-gray-500">{{ $item->email }}</td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 rounded-lg text-[10px] font-bold uppercase {{ $item->role == 'admin' ? 'bg-purple-100 text-purple-700' : 'bg-gray-100 text-gray-600' }}">
                                        {{ $item->role }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-gray-500">{{ $item->phone ?? '-' }}</td>
                                <td class="px-6 py-4 text-gray-500 font-medium">{{ $item->created_at->format('d/m/Y') }}</td>
                            @elseif($type === 'teknisi')
                                <td class="px-6 py-4 font-bold text-[#14325a]">{{ $item->name }}</td>
                                <td class="px-6 py-4 text-gray-500">{{ $item->email }}</td>
                                <td class="px-6 py-4 text-center font-bold text-gray-700">{{ $item->total_tasks }}</td>
                                <td class="px-6 py-4 text-center font-bold text-emerald-600">{{ $item->completed_tasks }}</td>
                                <td class="px-6 py-4 text-center font-bold text-blue-600">{{ $item->active_tasks }}</td>
                                <td class="px-6 py-4 text-center font-bold text-yellow-600">{{ $item->ringan_tasks ?? 0 }}</td>
                                <td class="px-6 py-4 text-center font-bold text-orange-600">{{ $item->sedang_tasks ?? 0 }}</td>
                                <td class="px-6 py-4 text-center font-bold text-red-600">{{ $item->berat_tasks ?? 0 }}</td>
                                <td class="px-6 py-4 text-center font-bold text-indigo-600">{{ $item->claim_tasks ?? 0 }}</td>
                                <td class="px-6 py-4 text-right font-extrabold text-[#14325a]">Rp {{ number_format($item->revenue_generated, 0, ',', '.') }}</td>
                            @elseif($type === 'garansi')
                                @if(($filters['status'] ?? '') === 'aktif')
                                    <td class="px-6 py-4 font-extrabold text-[#14325a]">{{ $item->no_referensi }}</td>
                                    <td class="px-6 py-4 font-bold text-gray-800">{{ $item->customer->name ?? '-' }}</td>
                                    <td class="px-6 py-4 text-gray-500 font-medium">{{ $item->jenis_perangkat }}</td>
                                    <td class="px-6 py-4 text-gray-500 font-medium">{{ $item->warranty->kategori_garansi ?? '-' }}</td>
                                    <td class="px-6 py-4 text-gray-500 font-medium">{{ $item->tanggal_selesai ? $item->tanggal_selesai->format('d M Y') : '-' }}</td>
                                    <td class="px-6 py-4 text-center">
                                        <span class="px-3 py-1 rounded-full text-[10px] font-extrabold uppercase border bg-green-50 text-green-600 border-green-200">
                                            Aktif
                                        </span>
                                    </td>
                                @else
                                    <td class="px-6 py-4 font-extrabold text-[#14325a]">{{ optional($item->originalService)->no_referensi ?? '-' }}</td>
                                    <td class="px-6 py-4 font-bold text-gray-800">{{ optional($item->originalService->customer)->name ?? '-' }}</td>
                                    <td class="px-6 py-4 text-gray-500 font-medium">{{ optional($item->originalService)->jenis_perangkat ?? '-' }}</td>
                                    <td class="px-6 py-4 text-gray-500 font-medium">{{ optional($item->originalService->warranty)->kategori_garansi ?? '-' }}</td>
                                    <td class="px-6 py-4 text-gray-500 font-medium">{{ $item->created_at->format('d M Y H:i') }}</td>
                                    <td class="px-6 py-4 text-center">
                                        @php
                                            $isSelesai = ($item->status === 'selesai' || (optional($item->originalService)->status === 'selesai'));
                                        @endphp
                                        <span class="px-3 py-1 rounded-full text-[10px] font-extrabold uppercase border
                                            @if($isSelesai) bg-green-50 text-green-600 border-green-200
                                            @elseif($item->status == 'pending') bg-yellow-50 text-yellow-600 border-yellow-200
                                            @else bg-blue-50 text-blue-600 border-blue-200 @endif">
                                            {{ $isSelesai ? 'Selesai' : str_replace('_', ' ', $item->status) }}
                                        </span>
                                    </td>
                                @endif
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-20 text-center text-gray-400 font-medium">
                                <i class="fa-solid fa-box-open text-4xl mb-4 block opacity-20"></i>
                                Tidak ada data yang ditemukan untuk kriteria filter ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @else
    <div class="bg-blue-50/50 rounded-[24px] p-20 border border-blue-100 border-dashed flex flex-col items-center justify-center text-center">
        <div class="w-20 h-20 bg-white rounded-3xl flex items-center justify-center shadow-sm mb-6">
            <i class="fa-solid fa-chart-line text-blue-500 text-3xl"></i>
        </div>
        <h3 class="text-xl font-extrabold text-[#14325a] mb-2">Pilih Filter Laporan</h3>
        <p class="text-gray-500 max-w-sm font-medium">Silakan pilih modul laporan dan rentang tanggal untuk mulai menganalisa performa bisnis Bakun Cell.</p>
    </div>
    @endif

</x-admin-layout>
