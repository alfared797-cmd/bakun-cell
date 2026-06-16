<x-admin-layout title="Transaksi Servis">
    <div class="mb-8 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h2 class="text-[28px] font-extrabold text-[#14325a] tracking-tight leading-tight">Transaksi Servis</h2>
            <p class="text-gray-500 mt-1.5 text-[15px] font-medium">Kelola semua pengajuan service masuk dan proses teknisi.</p>
        </div>
        <div>
            <a href="{{ route('admin.services.create_offline') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-black px-6 py-3.5 rounded-2xl text-[13px] uppercase tracking-wider inline-flex items-center shadow-lg shadow-blue-500/20 transition-all hover:-translate-y-0.5">
                <i class="fa-solid fa-plus mr-2.5"></i> Tambah Servis Offline
            </a>
        </div>
    </div>

    <!-- Top Section: Pengajuan Pending -->
    <div class="bg-white rounded-[20px] border border-gray-100 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] mb-8 overflow-hidden">
        <div class="p-5 border-b border-gray-50 flex justify-between items-center bg-white">
            <div class="flex items-center">
                <i class="fa-regular fa-clock text-[#0f76cd] mr-3 text-lg"></i>
                <h3 class="font-extrabold text-[#14325a] text-[16px]">Pengajuan Pending</h3>
            </div>
            <div class="bg-yellow-50 text-yellow-600 px-4 py-1.5 rounded-full text-[13px] font-bold border border-yellow-200/50">
                {{ $pendingServices->count() }} item
            </div>
        </div>
        <div class="p-10 flex flex-col items-center justify-center text-center">
            @if($pendingServices->isEmpty())
                <div class="w-16 h-16 bg-[#eff4f8] rounded-[20px] flex items-center justify-center mb-5 border border-blue-50">
                    <i class="fa-regular fa-circle-check text-gray-400 text-2xl"></i>
                </div>
                <h4 class="text-[17px] font-extrabold text-[#14325a] mb-2">Tidak ada pengajuan pending</h4>
                <p class="text-[14px] text-gray-400 font-medium">Semua pengajuan sudah diproses</p>
            @else
                <!-- Loop pending items if any -->
                <div class="w-full text-left">
                    <p class="text-gray-500">Terdapat {{ $pendingServices->count() }} pengajuan pending.</p>
                </div>
            @endif
        </div>
    </div>



    <!-- Transaksi Terbaru Table Section -->
    <div class="bg-white rounded-[20px] border border-gray-100 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] overflow-hidden">
        <div class="p-6 border-b border-gray-50 flex flex-col lg:flex-row lg:justify-between lg:items-center gap-4 bg-white">
            <div>
                <h3 class="font-extrabold text-[#14325a] text-[17px]">Daftar Transaksi</h3>
                <p class="text-[13px] font-medium text-gray-500 mt-1">Kelola dan filter data perbaikan</p>
            </div>
            
            <div class="flex flex-wrap items-center gap-3">
                @php $currentFilter = request('filter', 'all'); @endphp
                <div class="flex flex-wrap gap-2 border border-gray-100 bg-gray-50/50 p-1 rounded-2xl">
                    <a href="{{ route('admin.services.index', ['filter' => 'all']) }}" 
                       class="px-4 py-2 rounded-xl text-[11px] font-extrabold tracking-wider transition-all {{ $currentFilter === 'all' ? 'bg-[#0f76cd] text-white shadow-sm' : 'text-gray-500 hover:text-[#0f76cd]' }}">
                        SEMUA
                    </a>
                    <a href="{{ route('admin.services.index', ['filter' => 'belum_selesai']) }}" 
                       class="px-4 py-2 rounded-xl text-[11px] font-extrabold tracking-wider transition-all {{ $currentFilter === 'belum_selesai' ? 'bg-[#0f76cd] text-white shadow-sm' : 'text-gray-500 hover:text-[#0f76cd]' }}">
                        BELUM SELESAI
                    </a>
                    <a href="{{ route('admin.services.index', ['filter' => 'selesai']) }}" 
                       class="px-4 py-2 rounded-xl text-[11px] font-extrabold tracking-wider transition-all {{ $currentFilter === 'selesai' ? 'bg-[#0f76cd] text-white shadow-sm' : 'text-gray-500 hover:text-[#0f76cd]' }}">
                        SELESAI
                    </a>
                    <a href="{{ route('admin.services.index', ['filter' => 'tidak_bisa_diperbaiki']) }}" 
                       class="px-4 py-2 rounded-xl text-[11px] font-extrabold tracking-wider transition-all {{ $currentFilter === 'tidak_bisa_diperbaiki' ? 'bg-[#0f76cd] text-white shadow-sm' : 'text-gray-500 hover:text-[#0f76cd]' }}">
                        TIDAK BISA DIPERBAIKI
                    </a>
                    <a href="{{ route('admin.services.index', ['filter' => 'dikembalikan']) }}" 
                       class="px-4 py-2 rounded-xl text-[11px] font-extrabold tracking-wider transition-all {{ $currentFilter === 'dikembalikan' ? 'bg-[#0f76cd] text-white shadow-sm' : 'text-gray-500 hover:text-[#0f76cd]' }}">
                        DIKEMBALIKAN
                    </a>
                    <a href="{{ route('admin.services.index', ['filter' => 'claim_garansi']) }}" 
                       class="px-4 py-2 rounded-xl text-[11px] font-extrabold tracking-wider transition-all {{ $currentFilter === 'claim_garansi' ? 'bg-[#0f76cd] text-white shadow-sm' : 'text-gray-500 hover:text-[#0f76cd]' }}">
                        KLAIM GARANSI
                    </a>
                </div>
                <div class="bg-blue-50 text-[#0f76cd] px-4 py-2 rounded-xl text-xs font-black border border-blue-100/50">
                    {{ $latestServices->total() }} Total
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm whitespace-nowrap">
                <thead class="bg-[#f8fafc] text-gray-500 font-bold text-[11px] uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-4 border-b border-gray-100">No. Referensi</th>
                        <th class="px-6 py-4 border-b border-gray-100">Pelanggan</th>
                        <th class="px-6 py-4 border-b border-gray-100">Device</th>
                        <th class="px-6 py-4 border-b border-gray-100">Teknisi</th>
                        <th class="px-6 py-4 border-b border-gray-100 text-center">Status</th>
                        <th class="px-6 py-4 border-b border-gray-100 text-right">Total Biaya</th>
                        <th class="px-6 py-4 border-b border-gray-100 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($latestServices as $service)
                    <tr class="hover:bg-blue-50/30 transition-colors">
                        <td class="px-6 py-4 font-extrabold text-[#14325a] text-[13px]">{{ $service->no_referensi }}</td>
                        <td class="px-6 py-4 font-bold text-gray-800 text-[13px]">{{ optional($service->customer)->name ?? '-' }}</td>
                        <td class="px-6 py-4 text-gray-500 font-medium text-[13px]">{{ $service->jenis_perangkat }}</td>
                        <td class="px-6 py-4 text-gray-500 text-[13px]">{{ optional($service->teknisi)->name ?? '-' }}</td>
                        <td class="px-6 py-4 text-center">
                            @php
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
                            <span class="{{ $statusClasses[$color] ?? 'bg-gray-50 text-gray-600 border-gray-200' }} px-3 py-1 rounded-lg text-[11px] font-bold border uppercase tracking-wider">
                                {{ $service->status_label }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right font-extrabold text-gray-800 text-[13px]">
                            Rp {{ number_format($service->total_biaya, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4 text-center">
                            <a href="{{ route('admin.services.show', $service->id) }}" class="text-[#0f76cd] bg-blue-50 hover:bg-[#0f76cd] hover:text-white w-8 h-8 rounded-lg inline-flex items-center justify-center transition-colors">
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-16 text-center">
                            <div class="flex flex-col items-center justify-center text-gray-400">
                                <div class="w-16 h-16 bg-[#eff4f8] rounded-[20px] flex items-center justify-center mb-4 border border-blue-50">
                                    <i class="fa-regular fa-clipboard text-gray-400 text-2xl"></i>
                                </div>
                                <h4 class="font-bold text-[15px] text-[#14325a] mb-1">Tidak ada transaksi</h4>
                                <p class="text-[13px] font-medium text-gray-400">Belum ada riwayat transaksi servis.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($latestServices->hasPages())
        <div class="px-6 py-4 border-t border-gray-50 bg-white">
            {{ $latestServices->links('components.custom-pagination') }}
        </div>
        @endif
    </div>
</x-admin-layout>
