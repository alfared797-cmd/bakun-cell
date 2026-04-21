<x-customer-layout title="Garansi Perangkat">
    <div class="mb-10">
        <h3 class="text-2xl font-black text-[#14325a] mb-2">Perlindungan Garansi</h3>
        <p class="text-gray-500 font-medium">Daftar perangkat Anda yang masih dalam masa proteksi garansi.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8">
        @forelse($services as $service)
            @php
                $warranty = $service->warranty;
                $endDate = $service->tanggal_selesai && $warranty ? $service->tanggal_selesai->copy()->addDays($warranty->masa_berlaku_hari) : null;
                $isExpired = $endDate ? $endDate->isPast() : true;
                
                if ($endDate && $warranty->masa_berlaku_hari > 0 && !$isExpired) {
                    $totalSeconds = $warranty->masa_berlaku_hari * 24 * 60 * 60;
                    $secondsRemaining = $endDate->diffInSeconds(now());
                    $percentage = ($secondsRemaining / $totalSeconds) * 100;
                } else {
                    $percentage = 0;
                }
            @endphp
            <div class="bg-white rounded-[40px] shadow-sm border border-gray-100 p-8 hover:shadow-2xl hover:shadow-blue-500/5 transition-all duration-500 relative overflow-hidden group">
                <!-- Status Badge -->
                <div class="absolute top-8 right-8">
                    @if(!$isExpired)
                        <span class="bg-emerald-50 text-emerald-600 text-[10px] font-black uppercase tracking-widest px-3 py-1 rounded-full border border-emerald-100">Aktif</span>
                    @else
                        <span class="bg-red-50 text-red-600 text-[10px] font-black uppercase tracking-widest px-3 py-1 rounded-full border border-red-100">Expired</span>
                    @endif
                </div>

                <div class="w-16 h-16 bg-gradient-to-br from-blue-600 to-blue-400 text-white rounded-3xl flex items-center justify-center text-3xl mb-8 group-hover:scale-110 transition-all shadow-lg shadow-blue-500/20">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                    </svg>
                </div>

                <h4 class="text-xl font-black text-[#14325a] mb-2">{{ $service->jenis_perangkat }}</h4>
                <p class="text-[11px] font-black text-blue-500 uppercase tracking-widest mb-6">Kategori: {{ $warranty->kategori_garansi ?? 'Standar' }}</p>

                <div class="space-y-4 mb-8">
                    <div class="flex justify-between text-[11px] font-black items-center uppercase tracking-widest">
                        <span class="text-gray-400">Sisa Proteksi</span>
                        @if($endDate && !$isExpired)
                            <span class="text-blue-600 countdown-timer bg-blue-50 px-2.5 py-1 rounded-lg border border-blue-100 font-mono" data-end-date="{{ $endDate->toIso8601String() }}">Menghitung...</span>
                        @else
                            <span class="text-red-500 bg-red-50 px-2.5 py-1 rounded-lg border border-red-100 font-mono">Expired</span>
                        @endif
                    </div>
                    <div class="w-full h-3 bg-gray-100 rounded-full overflow-hidden p-[2px] border border-gray-200/50 shadow-inner">
                        <div class="h-full rounded-full transition-all duration-[1500ms] ease-out shadow-sm
                            {{ $percentage > 50 ? 'bg-gradient-to-r from-emerald-400 to-emerald-600' : ($percentage > 20 ? 'bg-gradient-to-r from-orange-400 to-orange-600' : 'bg-gradient-to-r from-red-500 to-red-700') }}" 
                            style="width: {{ $percentage }}%">
                            <div class="w-full h-full bg-white/20 animate-pulse"></div>
                        </div>
                    </div>
                </div>

                <div class="pt-6 border-t border-gray-50 flex items-center justify-between">
                    <div>
                        <p class="text-[9px] font-black text-gray-300 uppercase tracking-widest leading-none mb-1">Berlaku Hingga</p>
                        <p class="text-xs font-black text-gray-600">{{ $endDate ? $endDate->format('d M Y') : '-' }}</p>
                    </div>
                    <a href="{{ route('customer.services.warranty_detail', $service->id) }}" class="w-10 h-10 bg-gray-50 rounded-xl flex items-center justify-center text-gray-400 hover:bg-[#14325a] hover:text-white transition-all">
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

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const timers = document.querySelectorAll('.countdown-timer');
        
        function updateCountdowns() {
            const now = new Date().getTime();
            
            timers.forEach(timer => {
                const endDate = new Date(timer.getAttribute('data-end-date')).getTime();
                const distance = endDate - now;
                
                if (distance < 0) {
                    timer.innerHTML = "EXPIRED";
                    timer.classList.remove('text-[#14325a]', 'bg-blue-50', 'border-blue-100');
                    timer.classList.add('text-red-500', 'bg-red-50', 'border-red-100');
                    return;
                }
                
                const days = Math.floor(distance / (1000 * 60 * 60 * 24));
                const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((distance % (1000 * 60)) / 1000);
                
                let display = '';
                if (days > 0) display += days + 'h ';
                display += hours.toString().padStart(2, '0') + 'j ';
                display += minutes.toString().padStart(2, '0') + 'm ';
                display += seconds.toString().padStart(2, '0') + 'd';
                
                timer.innerHTML = display;
            });
        }
        
        // Initial update and set interval
        if (timers.length > 0) {
            updateCountdowns();
            setInterval(updateCountdowns, 1000);
        }
    });
</script>
@endpush
