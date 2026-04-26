<x-customer-layout title="Riwayat Servis">
    <div class="mb-10">
        <h3 class="text-2xl font-black text-[#14325a] mb-2">Riwayat Transaksi</h3>
        <p class="text-gray-500 font-medium">Lihat kembali histori perbaikan perangkat Anda yang telah selesai.</p>
    </div>

    <div class="bg-white rounded-[40px] shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto p-4 md:p-8">
            <table class="w-full text-left whitespace-nowrap">
                <thead class="text-gray-400 font-black text-[11px] uppercase tracking-widest ">
                    <tr class="border-b border-gray-100">
                        <th class="px-6 py-6">Unit Perangkat</th>
                        <th class="px-6 py-6">No. Referensi</th>
                        <th class="px-6 py-6">Tgl Selesai</th>
                        <th class="px-6 py-6">Total Biaya</th>
                        <th class="px-6 py-6">Rating/Ulasan</th>
                        <th class="px-6 py-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($services as $service)
                        <tr class="hover:bg-gray-50/50 transition-colors group">
                            <td class="px-6 py-6">
                                <p class="font-black text-gray-800 text-sm leading-none mb-1.5">{{ $service->jenis_perangkat }}</p>
                                <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">{{ $service->status_label }}</p>
                            </td>
                            <td class="px-6 py-6 font-black text-gray-500 text-sm">#{{ $service->no_referensi }}</td>
                            <td class="px-6 py-6 font-bold text-gray-600 text-sm">{{ $service->tanggal_selesai ? $service->tanggal_selesai->format('d M Y') : $service->updated_at->format('d M Y') }}</td>
                            <td class="px-6 py-6 font-black text-[#14325a] text-sm">Rp {{ number_format($service->total_biaya, 0, ',', '.') }}</td>
                            <td class="px-6 py-6">
                                @if($service->rating)
                                    <div class="flex text-yellow-400 text-xs">
                                        @for($i=1; $i<=5; $i++)
                                            <i class="fa-solid fa-star {{ $i <= $service->rating ? '' : 'opacity-20' }}"></i>
                                        @endfor
                                    </div>
                                @else
                                    <span class="text-[10px] italic text-gray-300 font-bold uppercase">Belum dinilai</span>
                                @endif
                            </td>
                            <td class="px-6 py-6 text-right">
                                <a href="{{ route('customer.services.show', $service->id) }}" class="inline-flex items-center text-xs font-black text-blue-600 uppercase tracking-widest hover:text-[#14325a] transition-colors">
                                    Detail <i class="fa-solid fa-chevron-right ml-2"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-20 text-center">
                                <div class="w-16 h-16 bg-gray-50 text-gray-300 rounded-2xl flex items-center justify-center mx-auto mb-4">
                                    <i class="fa-solid fa-history text-2xl"></i>
                                </div>
                                <h4 class="font-black text-gray-400 uppercase tracking-widest text-xs">Belum ada riwayat</h4>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($services->total() > 0)
            <div class="px-6 py-4 border-t border-gray-50 bg-white">
                {{ $services->links('components.custom-pagination') }}
            </div>
        @endif
    </div>
</x-customer-layout>
