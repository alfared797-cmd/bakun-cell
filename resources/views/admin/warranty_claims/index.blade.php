<x-admin-layout title="Klaim Garansi">
    <div class="mb-8 flex flex-col">
        <h2 class="text-[28px] font-extrabold text-[#14325a] tracking-tight leading-tight">Klaim Garansi</h2>
        <p class="text-gray-500 mt-1.5 text-[15px] font-medium">Kelola pelanggan yang ingin mengklaim garansi dan lihat garansi aktif.</p>
    </div>

    <!-- Garansi Aktif Table Section -->
    <div class="bg-white rounded-[20px] border border-gray-100 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] overflow-hidden mb-8">
        <div class="p-6 border-b border-gray-50 flex justify-between items-center bg-white">
            <div>
                <h3 class="font-extrabold text-[#14325a] text-[17px]">Garansi Pelanggan Aktif</h3>
                <p class="text-[13px] font-medium text-gray-500 mt-1">Daftar garansi yang masih berlaku</p>
            </div>
            <div class="bg-emerald-50 text-emerald-600 px-4 py-1.5 rounded-full text-[13px] font-bold border border-emerald-100">
                {{ $activeWarranties->count() }} Aktif
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm whitespace-nowrap">
                <thead class="bg-[#f8fafc] text-gray-500 font-bold text-[11px] uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-4 border-b border-gray-100">No. Referensi</th>
                        <th class="px-6 py-4 border-b border-gray-100">Pelanggan</th>
                        <th class="px-6 py-4 border-b border-gray-100">Device</th>
                        <th class="px-6 py-4 border-b border-gray-100">Tipe Garansi</th>
                        <th class="px-6 py-4 border-b border-gray-100 text-center">Sisa Garansi</th>
                        <th class="px-6 py-4 border-b border-gray-100 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($activeWarranties as $service)
                    @php
                        $endDate = $service->tanggal_selesai->copy()->addDays($service->warranty->masa_berlaku_hari);
                        $remainingDays = ceil(now()->diffInDays($endDate, false));
                    @endphp
                    <tr class="hover:bg-blue-50/30 transition-colors">
                        <td class="px-6 py-4 font-extrabold text-[#14325a] text-[13px]">{{ $service->no_referensi }}</td>
                        <td class="px-6 py-4 font-bold text-gray-800 text-[13px]">{{ optional($service->customer)->name ?? '-' }}</td>
                        <td class="px-6 py-4 text-gray-500 font-medium text-[13px]">{{ $service->jenis_perangkat }}</td>
                        <td class="px-6 py-4 text-gray-500 font-medium text-[13px]">{{ optional($service->warranty)->kategori_garansi }}</td>
                        <td class="px-6 py-4 text-center">
                            @if($remainingDays > 0)
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-600 border border-emerald-100">
                                    <i class="fa-solid fa-clock-rotate-left mr-1.5 text-[10px]"></i> {{ $remainingDays }} Hari Lagi
                                </span>
                            @else
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-bold bg-amber-50 text-amber-600 border border-amber-100">
                                    <i class="fa-solid fa-clock-rotate-left mr-1.5 text-[10px]"></i> Hari Terakhir
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center">
                            <a href="{{ route('admin.services.show', $service->id) }}" class="text-[#0f76cd] bg-blue-50 hover:bg-[#0f76cd] hover:text-white px-3.5 py-1.5 rounded-lg text-xs font-bold inline-flex items-center transition-all shadow-sm" title="Lihat Detail Transaksi">
                                <i class="fa-solid fa-circle-info mr-1.5"></i> Detail
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-16 text-center">
                            <div class="flex flex-col items-center justify-center text-gray-400">
                                <div class="w-16 h-16 bg-[#eff4f8] rounded-[20px] flex items-center justify-center mb-4 border border-blue-50">
                                    <i class="fa-solid fa-shield text-gray-400 text-2xl"></i>
                                </div>
                                <h4 class="font-bold text-[15px] text-[#14325a] mb-1">Tidak ada garansi aktif</h4>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($activeWarranties->total() > 0)
        <div class="px-6 py-4 border-t border-gray-50 bg-white">
            {{ $activeWarranties->links('components.custom-pagination') }}
        </div>
        @endif
    </div>

    <!-- Daftar Klaim Garansi Table Section -->
    <div class="bg-white rounded-[20px] border border-gray-100 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] overflow-hidden mb-8">
        <div class="p-6 border-b border-gray-50 flex justify-between items-center bg-white">
            <div>
                <h3 class="font-extrabold text-[#14325a] text-[17px]">Daftar Klaim Garansi Masuk</h3>
                <p class="text-[13px] font-medium text-gray-500 mt-1">Kelola permohonan klaim dari pelanggan</p>
            </div>
            <div class="bg-blue-50 text-[#0f76cd] px-4 py-1.5 rounded-full text-[13px] font-bold border border-blue-100">
                {{ $claims->count() }} Klaim
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm whitespace-nowrap">
                <thead class="bg-[#f8fafc] text-gray-500 font-bold text-[11px] uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-4 border-b border-gray-100">Waktu Klaim</th>
                        <th class="px-6 py-4 border-b border-gray-100">No. Ref Asli</th>
                        <th class="px-6 py-4 border-b border-gray-100">Pelanggan</th>
                        <th class="px-6 py-4 border-b border-gray-100 text-center">Status</th>
                        <th class="px-6 py-4 border-b border-gray-100 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($claims as $claim)
                    <tr class="hover:bg-blue-50/30 transition-colors">
                        <td class="px-6 py-4 text-gray-500 text-[13px]">{{ $claim->created_at->format('d M Y H:i') }}</td>
                        <td class="px-6 py-4 font-extrabold text-[#14325a] text-[13px]">{{ optional($claim->originalService)->no_referensi ?? '-' }}</td>
                        <td class="px-6 py-4 font-bold text-gray-800 text-[13px]">{{ optional($claim->originalService->customer)->name ?? '-' }}</td>
                        <td class="px-6 py-4 text-center">
                            @if($claim->status == 'pending')
                                <span class="bg-orange-50 text-orange-600 border border-orange-200 px-3 py-1 rounded-lg text-[11px] font-bold uppercase tracking-wider">Pending</span>
                            @elseif($claim->status == 'diproses')
                                <span class="bg-blue-50 text-blue-600 border border-blue-200 px-3 py-1 rounded-lg text-[11px] font-bold uppercase tracking-wider">Diproses</span>
                            @else
                                <span class="bg-green-50 text-green-600 border border-green-200 px-3 py-1 rounded-lg text-[11px] font-bold uppercase tracking-wider">{{ $claim->status }}</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center">
                            <a href="{{ route('admin.warranty_claims.show', $claim->id) }}" class="text-[#0f76cd] bg-blue-50 hover:bg-[#0f76cd] hover:text-white w-8 h-8 rounded-lg inline-flex items-center justify-center transition-colors" title="Lihat Detail">
                                <i class="fa-solid fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-16 text-center">
                            <div class="flex flex-col items-center justify-center text-gray-400">
                                <div class="w-16 h-16 bg-[#eff4f8] rounded-[20px] flex items-center justify-center mb-4 border border-blue-50">
                                    <i class="fa-solid fa-folder-open text-gray-400 text-2xl"></i>
                                </div>
                                <h4 class="font-bold text-[15px] text-[#14325a] mb-1">Belum ada klaim garansi masuk</h4>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($claims->total() > 0)
        <div class="px-6 py-4 border-t border-gray-50 bg-white">
            {{ $claims->links('components.custom-pagination') }}
        </div>
        @endif
    </div>

    <!-- Riwayat Klaim Garansi Table Section -->
    <div class="bg-white rounded-[20px] border border-gray-100 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] overflow-hidden">
        <div class="p-6 border-b border-gray-50 flex flex-col sm:flex-row justify-between items-start sm:items-center bg-white gap-4">
            <div>
                <h3 class="font-extrabold text-[#14325a] text-[17px]">Riwayat Klaim Garansi</h3>
                <p class="text-[13px] font-medium text-gray-500 mt-1">Daftar klaim garansi yang sudah selesai</p>
            </div>
            <div class="flex flex-wrap items-center gap-3 w-full sm:w-auto">
                <form action="{{ route('admin.warranty_claims.index') }}" method="GET" class="relative flex items-center w-full sm:w-64">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari riwayat..." class="w-full bg-gray-50 border border-gray-200 text-gray-700 placeholder-gray-400 rounded-xl px-4 py-2 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all pr-12">
                    <button type="submit" class="absolute right-3 text-gray-400 hover:text-blue-500 transition-colors">
                        <i class="fa-solid fa-magnifying-glass text-xs"></i>
                    </button>
                    @if(request('search'))
                        <a href="{{ route('admin.warranty_claims.index') }}" class="absolute right-8 text-gray-400 hover:text-red-500 transition-colors">
                            <i class="fa-solid fa-xmark text-xs"></i>
                        </a>
                    @endif
                </form>
                <div class="bg-emerald-50 text-emerald-600 px-4 py-1.5 rounded-full text-[13px] font-bold border border-emerald-100 shrink-0">
                    {{ $historyClaims->count() }} Selesai
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm whitespace-nowrap">
                <thead class="bg-[#f8fafc] text-gray-500 font-bold text-[11px] uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-4 border-b border-gray-100">Waktu Selesai</th>
                        <th class="px-6 py-4 border-b border-gray-100">No. Ref Asli</th>
                        <th class="px-6 py-4 border-b border-gray-100">Pelanggan</th>
                        <th class="px-6 py-4 border-b border-gray-100 text-center">Status</th>
                        <th class="px-6 py-4 border-b border-gray-100 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($historyClaims as $claim)
                    <tr class="hover:bg-blue-50/30 transition-colors">
                        <td class="px-6 py-4 text-gray-500 text-[13px]">{{ $claim->updated_at->format('d M Y H:i') }}</td>
                        <td class="px-6 py-4 font-extrabold text-[#14325a] text-[13px]">{{ optional($claim->originalService)->no_referensi ?? '-' }}</td>
                        <td class="px-6 py-4 font-bold text-gray-800 text-[13px]">{{ optional($claim->originalService->customer)->name ?? '-' }}</td>
                        <td class="px-6 py-4 text-center">
                            <span class="bg-green-50 text-green-600 border border-green-200 px-3 py-1 rounded-lg text-[11px] font-bold uppercase tracking-wider">Selesai</span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <a href="{{ route('admin.warranty_claims.show', $claim->id) }}" class="text-[#0f76cd] bg-blue-50 hover:bg-[#0f76cd] hover:text-white w-8 h-8 rounded-lg inline-flex items-center justify-center transition-colors" title="Lihat Detail">
                                <i class="fa-solid fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-16 text-center">
                            <div class="flex flex-col items-center justify-center text-gray-400">
                                <div class="w-16 h-16 bg-[#eff4f8] rounded-[20px] flex items-center justify-center mb-4 border border-blue-50">
                                    <i class="fa-solid fa-folder-open text-gray-400 text-2xl"></i>
                                </div>
                                <h4 class="font-bold text-[15px] text-[#14325a] mb-1">Tidak ada riwayat klaim garansi</h4>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($historyClaims->total() > 0)
        <div class="px-6 py-4 border-t border-gray-50 bg-white">
            {{ $historyClaims->links('components.custom-pagination') }}
        </div>
        @endif
    </div>
</x-admin-layout>
