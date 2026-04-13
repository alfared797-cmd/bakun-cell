<x-customer-layout title="Lacak Status Servis">
    <div class="mb-10">
        <h3 class="text-2xl font-black text-[#14325a] mb-2">Daftar Pengajuan</h3>
        <p class="text-gray-500 font-medium">Pantau status pengerjaan perangkat Anda secara berkala.</p>
    </div>

    <div class="bg-white rounded-[40px] shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto p-4 md:p-8">
            <table class="w-full text-left whitespace-nowrap">
                <thead class="text-gray-400 font-black text-[11px] uppercase tracking-widest ">
                    <tr class="border-b border-gray-100">
                        <th class="px-6 py-6 ring-inset">Unit Perangkat</th>
                        <th class="px-6 py-6">No. Referensi</th>
                        <th class="px-6 py-6">Metode</th>
                        <th class="px-6 py-6">Biaya Estimasi</th>
                        <th class="px-6 py-6">Status Pengerjaan</th>
                        <th class="px-6 py-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($services as $service)
                        <tr class="hover:bg-blue-50/30 transition-colors group">
                            <td class="px-6 py-6">
                                <div class="flex items-center">
                                    <div class="w-12 h-12 bg-gray-50 rounded-2xl flex items-center justify-center text-xl text-[#14325a] shadow-sm mr-4 group-hover:bg-white transition-all">
                                        <i class="fa-solid fa-mobile-screen"></i>
                                    </div>
                                    <div>
                                        <p class="font-black text-gray-800 text-sm leading-none mb-1.5">{{ $service->jenis_perangkat }}</p>
                                        <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">Tgl: {{ $service->created_at->format('d M Y') }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-6 font-black text-blue-600 text-sm">#{{ $service->no_referensi }}</td>
                            <td class="px-6 py-6">
                                <span class="text-[10px] font-black uppercase tracking-widest px-3 py-1.5 rounded-lg border border-gray-100 text-gray-500">
                                    {{ str_replace('_', ' ', $service->metode_pengiriman) }}
                                </span>
                            </td>
                            <td class="px-6 py-6">
                                <p class="font-black text-gray-800 text-sm">
                                    @if($service->total_biaya > 0)
                                        Rp {{ number_format($service->total_biaya, 0, ',', '.') }}
                                    @else
                                        <span class="text-xs text-orange-400 font-bold">Menunggu Admin</span>
                                    @endif
                                </p>
                            </td>
                            <td class="px-6 py-6">
                                @php
                                    $statusClasses = [
                                        'pending' => 'bg-orange-50 text-orange-600 border-orange-100',
                                        'proses' => 'bg-blue-50 text-blue-600 border-blue-100',
                                        'selesai' => 'bg-emerald-50 text-emerald-600 border-emerald-100',
                                        'batal' => 'bg-red-50 text-red-600 border-red-100',
                                    ];
                                @endphp
                                <span class="px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest border {{ $statusClasses[$service->status] ?? 'bg-gray-100 text-gray-600' }}">
                                    {{ $service->status }}
                                </span>
                            </td>
                            <td class="px-6 py-6 text-right">
                                <a href="{{ route('customer.services.show', $service->id) }}" class="inline-flex items-center justify-center w-11 h-11 bg-white border border-gray-100 text-blue-600 rounded-2xl hover:bg-blue-600 hover:text-white hover:shadow-lg hover:shadow-blue-500/30 transition-all">
                                    <i class="fa-solid fa-arrow-right-long"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-20 text-center">
                                <div class="w-16 h-16 bg-gray-50 text-gray-300 rounded-2xl flex items-center justify-center mx-auto mb-4">
                                    <i class="fa-solid fa-magnifying-glass text-2xl"></i>
                                </div>
                                <h4 class="font-black text-gray-400 uppercase tracking-widest text-xs">Data Tidak Ditemukan</h4>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($services->hasPages())
            <div class="px-8 py-6 bg-gray-50/50 border-t border-gray-50">
                {{ $services->links() }}
            </div>
        @endif
    </div>
</x-customer-layout>
