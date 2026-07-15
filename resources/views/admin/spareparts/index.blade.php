<x-admin-layout title="Data Sparepart">
    <!-- Welcome Section -->
    <div class="mb-8 flex justify-between items-end">
        <div class="flex flex-col">
            <h2 class="text-[28px] font-extrabold text-[#14325a] tracking-tight leading-tight">Data Sparepart</h2>
            <p class="text-gray-500 mt-1.5 text-[15px] font-medium">Kelola inventaris sparepart, harga beli, harga jual, dan stok tersedia.</p>
        </div>
        <div>
            <a href="{{ route('admin.spareparts.create') }}" class="bg-[#0f76cd] text-white px-5 py-3 rounded-xl font-bold hover:bg-[#0c62ab] transition-all shadow-lg shadow-blue-500/30 flex items-center">
                <i class="fa-solid fa-plus mr-2"></i> Tambah Sparepart
            </a>
        </div>
    </div>

    <!-- Stats row -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Card 1 -->
        <div class="bg-white rounded-[20px] p-6 border border-gray-100 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] relative overflow-hidden group hover:shadow-[0_8px_25px_-5px_rgba(15,118,205,0.15)] transition-all duration-300">
            <div class="flex justify-between items-start mb-5 relative z-10">
                <div class="w-10 h-10 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center text-lg shadow-sm border border-blue-100/50">
                    <i class="fa-solid fa-cube"></i>
                </div>
                <span class="px-3.5 py-1 bg-blue-50 text-[#0f76cd] text-[11px] font-bold rounded-full border border-blue-100/80">Total</span>
            </div>
            <div class="relative z-10">
                <p class="text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-1 font-sans">Total Sparepart</p>
                <h3 class="text-4xl font-extrabold text-[#14325a] leading-none">{{ $totalSpareparts }}</h3>
            </div>
        </div>

        <!-- Card 2 -->
        <div class="bg-white rounded-[20px] p-6 border border-gray-100 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] relative overflow-hidden group hover:shadow-[0_8px_25px_-5px_rgba(239,68,68,0.15)] transition-all duration-300">
            <div class="flex justify-between items-start mb-5 relative z-10">
                <div class="w-10 h-10 bg-red-50 text-red-500 rounded-xl flex items-center justify-center text-lg shadow-sm border border-red-100/50">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
                <span class="px-3.5 py-1 bg-red-50 text-red-500 text-[11px] font-bold rounded-full border border-red-100/80 flex items-center"><i class="fa-solid fa-fire text-[9px] mr-1"></i> Kritis</span>
            </div>
            <div class="relative z-10">
                <p class="text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-1 font-sans">Stok Menipis</p>
                <h3 class="text-4xl font-extrabold text-[#14325a] leading-none">{{ $stokMenipis }}</h3>
            </div>
        </div>

        <!-- Card 3 -->
        <div class="bg-white rounded-[20px] p-6 border border-gray-100 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] relative overflow-hidden group hover:shadow-[0_8px_25px_-5px_rgba(34,197,94,0.15)] transition-all duration-300">
            <div class="flex justify-between items-start mb-5 relative z-10">
                <div class="w-10 h-10 bg-green-50 text-green-500 rounded-xl flex items-center justify-center text-lg shadow-sm border border-green-100/50">
                    <i class="fa-regular fa-circle-check"></i>
                </div>
                <span class="px-3.5 py-1 bg-green-50 text-green-600 text-[11px] font-bold rounded-full border border-green-100/80">Aman</span>
            </div>
            <div class="relative z-10">
                <p class="text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-1 font-sans">Stok Aman</p>
                <h3 class="text-4xl font-extrabold text-[#14325a] leading-none">{{ $stokAman }}</h3>
            </div>
        </div>

        <!-- Card 4 -->
        <div class="bg-white rounded-[20px] p-6 border border-gray-100 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] relative overflow-hidden group hover:shadow-[0_8px_25px_-5px_rgba(14,116,144,0.15)] transition-all duration-300">
            <div class="flex justify-between items-start mb-5 relative z-10">
                <div class="w-10 h-10 bg-cyan-50 text-cyan-500 rounded-xl flex items-center justify-center text-lg shadow-sm border border-cyan-100/50">
                    <i class="fa-solid fa-chart-simple"></i>
                </div>
                <span class="px-3.5 py-1 bg-cyan-50 text-cyan-600 text-[11px] font-bold rounded-full border border-cyan-100/80">Halaman</span>
            </div>
            <div class="relative z-10">
                <p class="text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-1 font-sans">Menampilkan</p>
                <h3 class="text-4xl font-extrabold text-[#14325a] leading-none">
                    {{ $spareparts->firstItem() ?? 0 }}-{{ $spareparts->lastItem() ?? 0 }}
                </h3>
            </div>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white rounded-[20px] p-5 px-6 border border-gray-100 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] mb-8">
        <p class="text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-3">Pencarian & Filter</p>
        <form method="GET" action="{{ route('admin.spareparts.index') }}" class="flex flex-col md:flex-row md:items-center space-y-4 md:space-y-0 md:space-x-4">
            <!-- Search -->
            <div class="flex-1 relative">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <i class="fa-solid fa-magnifying-glass text-gray-400"></i>
                </div>
                <input type="text" name="search" value="{{ $search }}" class="w-full pl-11 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-[14px] font-bold text-gray-700 focus:bg-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all placeholder-gray-400" placeholder="Cari nama atau deskripsi sparepart...">
            </div>
            
            <!-- Sort -->
            <div class="relative min-w-[180px]">
                <select name="sort" class="w-full pl-4 pr-10 py-3 bg-gray-50 border border-gray-200 rounded-xl text-[14px] font-bold text-gray-700 appearance-none focus:bg-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all cursor-pointer">
                    <option value="terbaru" {{ $sort == 'terbaru' ? 'selected' : '' }}>Urutkan: Terbaru</option>
                    <option value="terlama" {{ $sort == 'terlama' ? 'selected' : '' }}>Urutkan: Terlama</option>
                </select>
                <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                    <i class="fa-solid fa-caret-down text-gray-400"></i>
                </div>
            </div>

            <!-- Kritis Filter -->
            <label class="flex items-center cursor-pointer bg-gray-50 border border-gray-200 px-4 py-3 rounded-xl hover:bg-gray-100 transition-colors {{ $kritis ? 'bg-red-50 border-red-200 text-red-600' : 'text-gray-600' }}">
                <input type="checkbox" name="kritis" value="1" onchange="this.form.submit()" class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500 mr-2.5" {{ $kritis ? 'checked' : '' }}>
                <i class="fa-solid fa-triangle-exclamation mr-2 text-[12px] {{ $kritis ? 'text-red-500' : 'text-gray-400' }}"></i>
                <span class="text-[13px] font-bold">Stok Menipis Saja</span>
            </label>

            <!-- Buttons -->
            <button type="submit" class="bg-[#0f76cd] text-white px-6 py-3 rounded-xl font-bold hover:bg-[#0c62ab] transition-all shadow-md shadow-blue-500/20 flex items-center justify-center">
                <i class="fa-solid fa-magnifying-glass mr-2"></i> Cari
            </button>
            <a href="{{ route('admin.spareparts.index') }}" class="bg-gray-100 text-gray-600 px-5 py-3 rounded-xl font-bold hover:bg-gray-200 transition-all flex items-center justify-center border border-gray-200">
                <i class="fa-solid fa-rotate-right mr-2"></i> Reset
            </a>
        </form>
    </div>

    @if(isset($indentRequests) && $indentRequests->isNotEmpty())
    <!-- Section Request Indent -->
    <div class="bg-white rounded-[20px] border border-red-100 bg-red-50/10 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] mb-8 overflow-hidden" x-data="{ indentModalOpen: false, serviceId: null, sparepartName: '', refNo: '' }">
        <div class="p-6 border-b border-red-50 flex justify-between items-center bg-red-50/10">
            <div>
                <h3 class="font-extrabold text-[#14325a] text-[17px] flex items-center">
                    <i class="fa-solid fa-truck-fast mr-2 text-red-500 animate-pulse"></i> Permintaan Indent Sparepart dari Teknisi
                </h3>
                <p class="text-[13px] font-medium text-gray-500 mt-1">Daftar perbaikan yang membutuhkan sparepart yang belum terdaftar di sistem.</p>
            </div>
            <span class="bg-red-500 text-white px-3 py-1 rounded-full text-[11px] font-black uppercase tracking-wider">
                {{ $indentRequests->count() }} Permintaan
            </span>
        </div>
        <div class="overflow-x-auto p-4">
            <table class="w-full text-left text-sm whitespace-nowrap">
                <thead class="text-gray-500 font-bold text-[11px] uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-3 border-b border-gray-150">Order Ref</th>
                        <th class="px-6 py-3 border-b border-gray-150">Jenis Perangkat</th>
                        <th class="px-6 py-3 border-b border-gray-150">Nama Sparepart</th>
                        <th class="px-6 py-3 border-b border-gray-150">Teknisi</th>
                        <th class="px-6 py-3 border-b border-gray-150 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($indentRequests as $req)
                    <tr class="hover:bg-red-50/30 transition-colors">
                        <td class="px-6 py-4 font-black text-blue-600 text-[14px]">#{{ $req->no_referensi }}</td>
                        <td class="px-6 py-4 font-bold text-gray-800">{{ $req->jenis_perangkat }}</td>
                        <td class="px-6 py-4 font-extrabold text-red-700 bg-red-50/30 rounded-xl px-3 py-1 inline-block mt-2">{{ $req->nama_sparepart_indent }}</td>
                        <td class="px-6 py-4 text-gray-500 font-medium">{{ $req->teknisi->name ?? '-' }}</td>
                        <td class="px-6 py-4 text-center">
                            <button type="button" @click="indentModalOpen = true; serviceId = {{ $req->id }}; sparepartName = '{{ addslashes($req->nama_sparepart_indent) }}'; refNo = '{{ $req->no_referensi }}'" class="bg-[#0f76cd] text-white px-4 py-2 rounded-xl text-[12px] font-bold hover:bg-[#0c62ab] transition-all shadow-md shadow-blue-500/10 flex items-center justify-center mx-auto">
                                <i class="fa-solid fa-coins mr-1.5"></i> Tentukan Harga & Waktu
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Indent Modal -->
        <div x-show="indentModalOpen" class="fixed inset-0 z-[100] flex items-center justify-center bg-[#14325a]/40 backdrop-blur-sm" x-transition.opacity style="display: none;">
            <div @click.away="indentModalOpen = false" class="bg-white rounded-[24px] p-8 max-w-md w-full mx-4 shadow-2xl relative"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-8 scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 scale-100">
                
                <h3 class="text-xl font-extrabold text-[#14325a] mb-5 flex items-center">
                    <i class="fa-solid fa-truck-fast text-blue-500 mr-2"></i> Tentukan Rincian Indent
                </h3>
                
                <div class="mb-5 bg-blue-50/50 border border-blue-100 rounded-2xl p-4">
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Order / Sparepart</p>
                    <p class="font-bold text-[#14325a] text-sm">Order: <span class="font-extrabold text-blue-600" x-text="refNo"></span></p>
                    <p class="font-bold text-[#14325a] text-sm">Sparepart: <span class="font-extrabold text-red-700" x-text="sparepartName"></span></p>
                </div>

                <form x-bind:action="'/admin/spareparts/indent/' + serviceId" method="POST">
                    @csrf
                    <div class="space-y-4 mb-8">
                        <div>
                            <label class="block text-[11px] font-black text-gray-400 uppercase tracking-widest mb-2">Harga Jual (Rp)</label>
                            <input type="number" name="harga_sparepart_indent" required min="0" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 focus:bg-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all font-bold text-gray-700" placeholder="Masukkan harga jual sparepart...">
                        </div>
                        <div>
                            <label class="block text-[11px] font-black text-gray-400 uppercase tracking-widest mb-2">Estimasi Waktu Indent (Hari)</label>
                            <input type="number" name="estimasi_hari_indent" required min="1" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 focus:bg-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all font-bold text-gray-700" placeholder="Contoh: 5">
                        </div>
                    </div>
                    
                    <div class="flex space-x-3">
                        <button type="button" @click="indentModalOpen = false" class="flex-1 px-4 py-3.5 bg-gray-50 text-gray-600 font-bold rounded-xl hover:bg-gray-100 transition-colors border border-gray-200">
                            Batal
                        </button>
                        <button type="submit" class="flex-1 px-4 py-3.5 bg-blue-600 text-white font-bold rounded-xl hover:bg-blue-700 transition-colors shadow-lg shadow-blue-500/30">
                            Kirim ke Pelanggan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif

    @if(isset($activeIndents) && $activeIndents->isNotEmpty())
    <!-- Section Sparepart Sedang Indent -->
    <div class="bg-white rounded-[20px] border border-blue-100 bg-blue-50/5 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] mb-8 overflow-hidden">
        <div class="p-6 border-b border-blue-50 flex justify-between items-center bg-blue-50/10">
            <div>
                <h3 class="font-extrabold text-[#14325a] text-[17px] flex items-center">
                    <i class="fa-solid fa-hourglass-half mr-2 text-[#0f76cd] animate-pulse"></i> Daftar Sparepart Sedang Indent (Disetujui Pelanggan)
                </h3>
                <p class="text-[13px] font-medium text-gray-500 mt-1">Daftar sparepart yang telah disetujui oleh pelanggan dan dalam proses indent.</p>
            </div>
            <span class="bg-[#0f76cd] text-white px-3 py-1 rounded-full text-[11px] font-black uppercase tracking-wider">
                {{ $activeIndents->count() }} Sparepart
            </span>
        </div>
        <div class="overflow-x-auto p-4">
            <table class="w-full text-left text-sm whitespace-nowrap">
                <thead class="text-gray-500 font-bold text-[11px] uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-3 border-b border-gray-150">Order Ref</th>
                        <th class="px-6 py-3 border-b border-gray-150">Nama Sparepart</th>
                        <th class="px-6 py-3 border-b border-gray-150">Harga Jual</th>
                        <th class="px-6 py-3 border-b border-gray-150">Sisa Waktu Indent</th>
                        <th class="px-6 py-3 border-b border-gray-150">Tanggal Konfirmasi</th>
                        <th class="px-6 py-3 border-b border-gray-150 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($activeIndents as $active)
                    @php
                        $days = intval($active->estimasi_hari_indent ?? 0);
                        $expiry = $active->indent_confirmed_at ? $active->indent_confirmed_at->copy()->addDays($days) : null;
                        $remainingDays = $expiry ? ceil(now()->diffInHours($expiry, false) / 24) : 0;
                    @endphp
                    <tr class="hover:bg-blue-50/20 transition-colors">
                        <td class="px-6 py-4 font-black text-blue-600 text-[14px]">
                            <a href="/admin/services/{{ $active->id }}" class="hover:underline">#{{ $active->no_referensi }}</a>
                        </td>
                        <td class="px-6 py-4 font-extrabold text-[#14325a]">{{ $active->nama_sparepart_indent }}</td>
                        <td class="px-6 py-4 font-bold text-gray-800">Rp {{ number_format($active->harga_sparepart_indent, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 font-bold text-orange-600">
                            @if($remainingDays > 0)
                                <span class="bg-orange-50 text-orange-600 px-3 py-1 rounded-xl border border-orange-100 flex items-center inline-flex">
                                    <i class="fa-solid fa-clock mr-1 text-[12px]"></i> {{ $remainingDays }} hari lagi
                                </span>
                            @else
                                <span class="bg-green-50 text-green-600 px-3 py-1 rounded-xl border border-green-100 flex items-center inline-flex">
                                    <i class="fa-solid fa-circle-check mr-1 text-[12px]"></i> Siap diproses
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-gray-500 font-medium">
                            {{ $active->indent_confirmed_at ? $active->indent_confirmed_at->format('d M Y, H:i') : '-' }}
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="bg-blue-100 text-blue-800 text-[11px] font-bold px-2.5 py-0.5 rounded-full">
                                Sedang Indent
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    <!-- Table Section -->
    <div class="bg-white rounded-[20px] border border-gray-100 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] mb-8 overflow-hidden" x-data="{ modalOpen: false, deleteId: null, deleteName: '' }">
        <div class="p-6 border-b border-gray-50 flex justify-between items-center bg-white">
            <div>
                <h3 class="font-extrabold text-[#14325a] text-[17px]">Daftar Sparepart</h3>
                <p class="text-[13px] font-medium text-gray-500 mt-1">Menampilkan inventaris sparepart terdaftar</p>
            </div>
            <div class="flex items-center space-x-3">
                @if($stokMenipis > 0)
                <div class="bg-red-50 text-red-600 px-4 py-1.5 rounded-full text-[12px] font-bold border border-red-100/80 flex items-center">
                    <i class="fa-solid fa-fire mr-1.5 text-[10px]"></i> {{ $stokMenipis }} stok kritis
                </div>
                @endif
                <div class="bg-[#eff4f8] text-[#0f76cd] px-4 py-1.5 rounded-full text-[12px] font-bold border border-blue-100">
                    {{ $spareparts->total() }} item
                </div>
            </div>
        </div>
        <div class="overflow-x-auto p-2">
            <table class="w-full text-left text-sm whitespace-nowrap">
                <thead class="text-gray-500 font-bold text-[11px] uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-4 border-b border-gray-100 w-12 text-center">#</th>
                        <th class="px-6 py-4 border-b border-gray-100">Gambar</th>
                        <th class="px-6 py-4 border-b border-gray-100">Nama Sparepart</th>
                        <th class="px-6 py-4 border-b border-gray-100">Deskripsi</th>
                        <th class="px-6 py-4 border-b border-gray-100 text-center">Stok</th>
                        <th class="px-6 py-4 border-b border-gray-100">Harga Beli</th>
                        <th class="px-6 py-4 border-b border-gray-100">Harga Jual</th>
                        <th class="px-6 py-4 border-b border-gray-100">Margin</th>
                        <th class="px-6 py-4 border-b border-gray-100 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($spareparts as $index => $sparepart)
                    <tr class="hover:bg-blue-50/30 transition-colors group">
                        <td class="px-6 py-4 text-center text-gray-400 font-medium text-[13px]">{{ $spareparts->firstItem() + $index }}</td>
                        <td class="px-6 py-4">
                            <div class="w-12 h-12 bg-gray-50 rounded-xl border border-gray-100 flex items-center justify-center overflow-hidden">
                                @if($sparepart->image_url)
                                    <img src="{{ Storage::url($sparepart->image_url) }}" class="w-full h-full object-cover">
                                @else
                                    <i class="fa-solid fa-cube text-gray-300 text-xl"></i>
                                @endif
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-normal min-w-[200px]">
                            <p class="font-extrabold text-[#14325a] text-[14px]">{{ $sparepart->nama_sparepart }}</p>
                            @if($sparepart->stok < 5)
                            <span class="text-[11px] font-bold text-red-500 mt-1 flex items-center"><i class="fa-solid fa-circle-exclamation mr-1 text-[10px]"></i> Menipis</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-gray-400 font-medium text-[13px] max-w-[250px] truncate" title="{{ $sparepart->deskripsi }}">
                            {{ Str::limit($sparepart->deskripsi ?? '-', 50) }}
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex flex-col items-center justify-center space-y-1.5">
                                @if($sparepart->stok < 5)
                                    <span class="inline-flex items-center justify-center min-w-[36px] px-2 h-8 rounded-lg text-[13px] font-extrabold bg-red-50 text-red-600 border border-red-200" title="Stok Fisik">
                                        <i class="fa-solid fa-box mr-1.5 text-[11px]"></i> {{ $sparepart->stok }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center justify-center min-w-[36px] px-2 h-8 rounded-lg text-[13px] font-extrabold text-green-600 border border-green-200/50 bg-green-50/50" title="Stok Fisik">
                                        <i class="fa-solid fa-box mr-1.5 text-[11px]"></i> {{ $sparepart->stok }}
                                    </span>
                                @endif

                                @if($sparepart->stok_indent > 0)
                                    <span class="inline-flex items-center justify-center min-w-[36px] px-2 h-6 rounded-md text-[11px] font-bold bg-blue-50 text-[#0f76cd] border border-blue-100" title="Stok Indent (Dalam Perjalanan/Dipesan)">
                                        <i class="fa-solid fa-truck-fast mr-1 text-[10px]"></i> +{{ $sparepart->stok_indent }}
                                    </span>
                                @endif
                            </div>
                        </td>
                        <td class="px-6 py-4 text-gray-500 font-medium text-[14px]">Rp {{ number_format($sparepart->harga_beli, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 font-extrabold text-gray-800 text-[14px]">
                            <div class="flex flex-col">
                                <span class="text-[10px] text-gray-400 font-bold mb-0.5">Rp</span>
                                <span>{{ number_format($sparepart->harga_jual, 0, ',', '.') }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="font-bold text-[#0f76cd] text-[13px]">{{ number_format($sparepart->margin, 1, ',', '') }}%</span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex items-center justify-center space-x-2">
                                <a href="{{ route('admin.spareparts.edit', $sparepart->id) }}" class="text-[#0f76cd] hover:text-white bg-blue-50/80 hover:bg-[#0f76cd] px-3 py-1.5 rounded-lg text-[12px] font-bold border border-blue-100/80 transition-colors shadow-sm flex items-center">
                                    <i class="fa-solid fa-pen-to-square mr-1.5"></i> Edit
                                </a>
                                <button type="button" @click="modalOpen = true; deleteId = {{ $sparepart->id }}; deleteName = '{{ addslashes($sparepart->nama_sparepart) }}'" class="text-red-500 hover:text-white bg-red-50 hover:bg-red-500 w-8 h-8 rounded-lg text-[12px] font-bold border border-red-100/80 transition-colors shadow-sm flex items-center justify-center">
                                    <i class="fa-regular fa-trash-can"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="px-6 py-12 text-center bg-gray-50/30">
                            <div class="flex flex-col items-center justify-center text-gray-400">
                                <i class="fa-solid fa-box-open text-4xl mb-4 text-gray-300"></i>
                                <p class="font-bold text-[15px] text-gray-500">Belum ada data sparepart.</p>
                                <p class="text-[13px] mt-1">Silakan tambahkan data sparepart pertama Anda.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        @if($spareparts->total() > 0)
        <div class="px-6 py-4 border-t border-gray-50 bg-white">
            {{ $spareparts->links('components.custom-pagination') }}
        </div>
        @endif

        <!-- Delete Modal -->
        <div x-show="modalOpen" class="fixed inset-0 z-[100] flex items-center justify-center bg-[#14325a]/40 backdrop-blur-sm" x-transition.opacity style="display: none;">
            <div @click.away="modalOpen = false" class="bg-white rounded-[24px] p-8 max-w-sm w-full mx-4 shadow-2xl relative"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-8 scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                 x-transition:leave-end="opacity-0 translate-y-8 scale-95">
                
                <div class="text-center">
                    <div class="w-16 h-16 bg-red-50 text-red-500 rounded-2xl flex items-center justify-center text-2xl mx-auto mb-5 border border-red-100">
                        <i class="fa-regular fa-trash-can"></i>
                    </div>
                    <h3 class="text-xl font-extrabold text-[#14325a] mb-2">Hapus Sparepart?</h3>
                    <p class="text-[14px] text-gray-500 mb-4 font-medium">Anda akan menghapus sparepart berikut secara permanen:</p>
                    
                    <div class="bg-[#eff4f8] border border-blue-100 rounded-[14px] py-3.5 px-4 mb-4">
                        <span class="font-extrabold text-[#14325a]" x-text="deleteName"></span>
                    </div>
                    
                    <p class="text-[13px] text-gray-400 mb-8 px-2 font-medium leading-relaxed">Tindakan ini tidak dapat dibatalkan dan data terkait akan ikut terhapus.</p>
                    
                    <div class="flex space-x-3">
                        <button @click="modalOpen = false" class="flex-1 px-4 py-3.5 bg-gray-50 text-gray-600 font-bold rounded-xl hover:bg-gray-100 transition-colors border border-gray-200">
                            Batal
                        </button>
                        <form x-bind:action="'/admin/spareparts/' + deleteId" method="POST" class="flex-1">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full px-4 py-3.5 bg-red-600 text-white font-bold rounded-xl hover:bg-red-700 transition-colors shadow-lg shadow-red-500/30">
                                Ya, Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
