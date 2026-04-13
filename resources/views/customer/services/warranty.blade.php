<x-customer-layout title="Garansi Perangkat">
    <div class="mb-10">
        <h3 class="text-2xl font-black text-[#14325a] mb-2">Perlindungan Garansi</h3>
        <p class="text-gray-500 font-medium">Daftar perangkat Anda yang masih dalam masa proteksi garansi.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8">
        @forelse($services as $service)
            @php
                $warranty = $service->warranty;
                $daysElapsed = $service->tanggal_selesai ? $service->tanggal_selesai->diffInDays(now()) : 0;
                $daysRemaining = $warranty ? max(0, $warranty->masa_berlaku_hari - $daysElapsed) : 0;
                $percentage = $warranty && $warranty->masa_berlaku_hari > 0 ? ($daysRemaining / $warranty->masa_berlaku_hari) * 100 : 0;
            @endphp
            <div class="bg-white rounded-[40px] shadow-sm border border-gray-100 p-8 hover:shadow-2xl hover:shadow-blue-500/5 transition-all duration-500 relative overflow-hidden group">
                <!-- Status Badge -->
                <div class="absolute top-8 right-8">
                    @if($daysRemaining > 0)
                        <span class="bg-emerald-50 text-emerald-600 text-[10px] font-black uppercase tracking-widest px-3 py-1 rounded-full border border-emerald-100">Aktif</span>
                    @else
                        <span class="bg-red-50 text-red-600 text-[10px] font-black uppercase tracking-widest px-3 py-1 rounded-full border border-red-100">Expired</span>
                    @endif
                </div>

                <div class="w-16 h-16 bg-blue-50 text-blue-600 rounded-3xl flex items-center justify-center text-3xl mb-8 group-hover:scale-110 transition-transform">
                    <i class="fa-solid fa-shield-check"></i>
                </div>

                <h4 class="text-xl font-black text-[#14325a] mb-2">{{ $service->jenis_perangkat }}</h4>
                <p class="text-[11px] font-black text-blue-500 uppercase tracking-widest mb-6">Kategori: {{ $warranty->kategori_garansi ?? 'Standar' }}</p>

                <div class="space-y-4 mb-8">
                    <div class="flex justify-between text-xs font-bold">
                        <span class="text-gray-400">Sisa Proteksi</span>
                        <span class="text-[#14325a]">{{ $daysRemaining }} Hari</span>
                    </div>
                    <div class="w-full h-3 bg-gray-50 rounded-full overflow-hidden border border-gray-100">
                        <div class="h-full bg-gradient-to-r {{ $percentage > 30 ? 'from-emerald-400 to-emerald-500' : 'from-orange-400 to-red-500' }} transition-all duration-1000" style="width: {{ $percentage }}%"></div>
                    </div>
                </div>

                <div class="pt-6 border-t border-gray-50 flex items-center justify-between">
                    <div>
                        <p class="text-[9px] font-black text-gray-300 uppercase tracking-widest leading-none mb-1">Berlaku Hingga</p>
                        <p class="text-xs font-black text-gray-600">{{ $service->tanggal_selesai ? $service->tanggal_selesai->addDays($warranty->masa_berlaku_hari ?? 0)->format('d M Y') : '-' }}</p>
                    </div>
                    <a href="{{ route('customer.services.show', $service->id) }}" class="w-10 h-10 bg-gray-50 rounded-xl flex items-center justify-center text-gray-400 hover:bg-[#14325a] hover:text-white transition-all">
                        <i class="fa-solid fa-chevron-right"></i>
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-full py-20 bg-white rounded-[40px] border border-gray-100 border-dashed text-center">
                <div class="w-20 h-20 bg-gray-50 text-gray-300 rounded-3xl flex items-center justify-center mx-auto mb-6">
                    <i class="fa-solid fa-shield-slash text-3xl"></i>
                </div>
                <h4 class="text-lg font-black text-gray-400 mb-2">Tidak Ada Garansi Aktif</h4>
                <p class="text-gray-400 text-sm font-medium">Anda belum memiliki perangkat yang terproteksi garansi saat ini.</p>
            </div>
        @endforelse
    </div>
</x-customer-layout>
