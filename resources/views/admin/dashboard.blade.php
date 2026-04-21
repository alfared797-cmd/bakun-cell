<x-admin-layout>
    <!-- Welcome Section -->
    <div class="flex justify-between items-end mb-8">
        <div>
            <h2 class="text-[28px] font-extrabold text-gray-800 tracking-tight leading-tight">Dashboard</h2>
            <p class="text-gray-500 mt-1 text-[15px]">Selamat datang kembali, <span class="font-bold text-blue-700">Admin Bakun Cell</span>! Pantau operasional Bakun Cell secara real-time.</p>
        </div>
        <div class="bg-white px-5 py-3 rounded-xl border border-gray-100 shadow-sm flex flex-col items-end">
            <span class="font-bold text-gray-800 text-[15px]">Monday, 13 April 2026</span>
            <span class="text-[12px] font-medium text-gray-400 mt-0.5">Terakhir diperbarui: <span class="text-gray-500">baru saja</span></span>
        </div>
    </div>

    <!-- Stats row -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Card 1 -->
        <div class="bg-white rounded-[20px] p-6 border border-gray-100 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] relative overflow-hidden group hover:shadow-[0_8px_25px_-5px_rgba(15,118,205,0.15)] transition-all duration-300">
            <div class="absolute -right-6 -top-6 w-24 h-24 bg-blue-50 rounded-full opacity-50 group-hover:scale-110 transition-transform duration-500"></div>
            <div class="flex justify-between items-start mb-5 relative z-10">
                <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center text-xl shadow-sm border border-blue-100/50">
                    <i class="fa-solid fa-clipboard-check"></i>
                </div>
                <span class="px-3.5 py-1 bg-blue-50 text-blue-600 text-[11px] font-bold rounded-full border border-blue-100/80">Hari Ini</span>
            </div>
            <div class="relative z-10">
                <p class="text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-1.5 font-sans">Antrean Servis</p>
                <div class="flex items-end">
                    <h3 class="text-4xl font-extrabold text-[#14325a] leading-none">{{ $antreanServis }}</h3>
                </div>

            </div>
        </div>

        <!-- Card 2 -->
        <div class="bg-white rounded-[20px] p-6 border border-gray-100 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] relative overflow-hidden group hover:shadow-[0_8px_25px_-5px_rgba(16,185,129,0.15)] transition-all duration-300">
            <div class="absolute -right-6 -top-6 w-24 h-24 bg-teal-50 rounded-full opacity-50 group-hover:scale-110 transition-transform duration-500"></div>
            <div class="flex justify-between items-start mb-5 relative z-10">
                <div class="w-12 h-12 bg-teal-50 text-teal-500 rounded-2xl flex items-center justify-center text-xl shadow-sm border border-teal-100/50">
                    <i class="fa-solid fa-money-bill-wave"></i>
                </div>
                <div class="flex items-center space-x-1 px-3.5 py-1 bg-blue-50 text-blue-600 text-[11px] font-bold rounded-full cursor-pointer hover:bg-blue-100 transition-colors border border-blue-100/80">
                    <span>Total</span>
                </div>
            </div>
            <div class="relative z-10">
                <p class="text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-1.5 font-sans">Total Pendapatan</p>
                <div class="flex items-end">
                    <h3 class="text-2xl font-extrabold text-[#14325a] leading-none">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h3>
                </div>
                <p class="text-[13px] text-green-500 font-bold mt-3 flex items-center">
                    <i class="fa-solid fa-check-circle mr-1.5 text-[10px]"></i>
                    Hanya status selesai
                </p>
            </div>
        </div>

        <!-- Card 3 -->
        <div class="bg-white rounded-[20px] p-6 border border-gray-100 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] relative overflow-hidden group hover:shadow-[0_8px_25px_-5px_rgba(239,68,68,0.15)] transition-all duration-300">
            <div class="absolute -right-6 -top-6 w-24 h-24 bg-red-50 rounded-full opacity-50 group-hover:scale-110 transition-transform duration-500"></div>
            <div class="flex justify-between items-start mb-5 relative z-10">
                <div class="w-12 h-12 bg-orange-50 text-orange-500 rounded-2xl flex items-center justify-center text-xl shadow-sm border border-orange-100/50">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
                <span class="px-3.5 py-1 bg-red-50 text-red-500 text-[11px] font-bold rounded-full border border-red-100/80 flex items-center"><i class="fa-solid fa-fire text-[10px] mr-1.5"></i> Perhatian</span>
            </div>
            <div class="relative z-10">
                <p class="text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-1.5 font-sans">Sparepart Menipis</p>
                <div class="flex items-end">
                    <h3 class="text-4xl font-extrabold text-[#14325a] leading-none">{{ $sparepartMenipisCount }}</h3>
                </div>
                <p class="text-[13px] text-orange-500 font-bold mt-3 flex items-center">
                    <i class="fa-solid fa-circle-exclamation mr-1.5 text-[12px]"></i>
                    Stok < 5 unit
                </p>
            </div>
        </div>

        <!-- Card 4 -->
        <div class="bg-white rounded-[20px] p-6 border border-gray-100 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] relative overflow-hidden group hover:shadow-[0_8px_25px_-5px_rgba(139,92,246,0.15)] transition-all duration-300">
            <div class="absolute -right-6 -top-6 w-24 h-24 bg-purple-50 rounded-full opacity-50 group-hover:scale-110 transition-transform duration-500"></div>
            <div class="flex justify-between items-start mb-5 relative z-10">
                <div class="w-12 h-12 bg-purple-50 text-purple-600 rounded-2xl flex items-center justify-center text-xl shadow-sm border border-purple-100/50">
                    <i class="fa-solid fa-star"></i>
                </div>
                <span class="px-3.5 py-1 bg-purple-50 text-purple-600 text-[11px] font-bold rounded-full border border-purple-100/80 flex items-center"><i class="fa-solid fa-star text-[9px] mr-1"></i> {{ $ratingText }}</span>
            </div>
            <div class="relative z-10">
                <p class="text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-1.5 font-sans">Layanan Kami</p>
                <div class="flex items-end">
                    <h3 class="text-4xl font-extrabold text-[#14325a] leading-none">{{ number_format($averageRating, 1) }}</h3>
                </div>
                <p class="text-[13px] text-green-500 font-bold mt-3 flex items-center">
                    <i class="fa-solid fa-check-double mr-1.5 text-[10px]"></i>
                    <span class="text-gray-400 font-medium ml-1">Siap melayani 24/7</span>
                </p>
            </div>
        </div>
    </div>

    <!-- Main Content Area Grids -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        
        <!-- Graph Area -->
        <div class="lg:col-span-2 bg-white rounded-[20px] p-6 border border-gray-100 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)]">
            <div class="flex justify-between items-start mb-6">
                <div>
                    <h3 class="font-extrabold text-gray-800 text-[17px]">Performa Layanan Bulanan</h3>
                    <p class="text-[13px] font-medium text-gray-500">Tren jumlah servis sepanjang tahun</p>
                </div>
                <div class="px-4 py-1.5 bg-[#0f76cd] text-white text-[13px] font-bold rounded-full shadow-lg shadow-blue-500/20">
                    {{ date('Y') }}
                </div>
            </div>
            
            <div class="h-[280px] w-full pt-4">
                <canvas id="performanceChart"></canvas>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-white rounded-[20px] p-6 border border-gray-100 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)]">
            <h3 class="font-extrabold text-gray-800 text-[17px]">Aksi Cepat</h3>
            <p class="text-[13px] font-medium text-gray-500 mb-5">Shortcut menu penting</p>
            
            <div class="space-y-3.5">
                <a href="{{ route('admin.services.index') }}" class="w-full flex items-center justify-start px-5 py-3.5 bg-[#0f76cd] text-white rounded-[16px] shadow-lg shadow-blue-500/20 hover:bg-[#0c62ab] hover:-translate-y-0.5 transition-all duration-300 group text-left">
                    <div class="bg-white/20 p-2.5 rounded-xl mr-4 group-hover:scale-110 transition-transform duration-300">
                        <i class="fa-solid fa-plus text-sm"></i>
                    </div>
                    <span class="font-bold text-[14px]">Input Transaksi Baru</span>
                </a>
                
                <a href="{{ route('admin.spareparts.index') }}" class="w-full flex items-center justify-start px-5 py-3.5 bg-orange-50 text-orange-700 rounded-[16px] hover:bg-orange-100 hover:-translate-y-0.5 transition-all duration-300 border border-orange-100/50 group text-left">
                    <div class="text-orange-500 p-2.5 rounded-xl mr-4 group-hover:scale-110 transition-transform duration-300 bg-white shadow-sm">
                        <i class="fa-solid fa-triangle-exclamation text-sm"></i>
                    </div>
                    <span class="font-bold text-[14px]">Lihat Stok Menipis</span>
                </a>
                
                <a href="{{ route('admin.users.index') }}" class="w-full flex items-center justify-start px-5 py-3.5 bg-green-50 text-green-700 rounded-[16px] hover:bg-green-100 hover:-translate-y-0.5 transition-all duration-300 border border-green-100/50 group text-left">
                    <div class="text-green-500 p-2.5 rounded-xl mr-4 group-hover:scale-110 transition-transform duration-300 bg-white shadow-sm">
                        <i class="fa-solid fa-user-plus text-sm"></i>
                    </div>
                    <span class="font-bold text-[14px]">Tambah User Baru</span>
                </a>
                
                <a href="{{ route('admin.reports.index') }}" class="w-full flex items-center justify-start px-5 py-3.5 bg-purple-50 text-purple-700 rounded-[16px] hover:bg-purple-100 hover:-translate-y-0.5 transition-all duration-300 border border-purple-100/50 group text-left">
                    <div class="text-purple-500 p-2.5 rounded-xl mr-4 group-hover:scale-110 transition-transform duration-300 bg-white shadow-sm">
                        <i class="fa-solid fa-file-lines text-sm"></i>
                    </div>
                    <span class="font-bold text-[14px]">Lihat Laporan Detail</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Table Section Terbaru -->
    <div class="bg-white rounded-[20px] border border-gray-100 shadow-[0_4px_200px_-4px_rgba(0,0,0,0.05)] mb-8 overflow-hidden">
        <div class="p-6 border-b border-gray-50 flex justify-between items-center bg-white">
            <div>
                <h3 class="font-extrabold text-gray-800 text-[17px]">Transaksi Terbaru</h3>
                <p class="text-[13px] font-medium text-gray-500 mt-1">5 transaksi servis terakhir</p>
            </div>
            <a href="{{ route('admin.services.index') }}" class="text-[#0f76cd] text-[13px] font-bold hover:text-white transition-colors bg-blue-50 hover:bg-[#0f76cd] px-5 py-2.5 rounded-xl border border-blue-100/80 group">
                Lihat Semua <i class="fa-solid fa-chevron-right ml-1.5 text-[10px] group-hover:translate-x-1 transition-transform"></i>
            </a>
        </div>
        <div class="overflow-x-auto p-2">
            <table class="w-full text-left text-sm whitespace-nowrap">
                <thead class="text-gray-400 font-bold text-[11px] uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-4 border-b border-gray-100">No. Referensi</th>
                        <th class="px-6 py-4 border-b border-gray-100">Pelanggan</th>
                        <th class="px-6 py-4 border-b border-gray-100">Jenis Device</th>
                        <th class="px-6 py-4 border-b border-gray-100">Nominal</th>
                        <th class="px-6 py-4 border-b border-gray-100">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($latestTransactions as $tx)
                    <tr class="hover:bg-blue-50/50 transition-colors group cursor-pointer">
                        <td class="px-6 py-4">
                            <span class="font-extrabold text-[#0f76cd] bg-blue-50/50 px-3 py-1.5 rounded-lg border border-blue-100/50 text-[13px]">#{{ $tx->no_referensi }}</span>
                        </td>
                        <td class="px-6 py-4 font-bold text-gray-800 text-[14px]">{{ $tx->customer->name ?? '-' }}</td>
                        <td class="px-6 py-4 text-gray-500 font-medium text-[14px]">{{ $tx->jenis_perangkat }}</td>
                        <td class="px-6 py-4 font-extrabold text-gray-800 text-[14px]">Rp {{ number_format($tx->total_biaya, 0, ',', '.') }}</td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-3 py-1.5 rounded-full text-[11px] font-extrabold uppercase
                                @if($tx->status == 'selesai') bg-green-50 text-green-600 border border-green-100
                                @elseif($tx->status == 'proses') bg-blue-50 text-blue-600 border border-blue-100
                                @elseif($tx->status == 'pending') bg-yellow-50 text-yellow-600 border border-yellow-100
                                @else bg-red-50 text-red-600 border border-red-100 @endif">
                                {{ $tx->status }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-10 text-center text-gray-400 font-medium italic">Belum ada transaksi terdaftar.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Table Sparepart Menipis -->
    <div class="bg-white rounded-[20px] shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] mb-8 overflow-hidden relative">
        <!-- Red decorative left border -->
        <div class="absolute left-0 top-0 bottom-0 w-1.5 bg-red-500"></div>
        <div class="p-6 border-b border-gray-50 flex justify-between items-center pl-8 bg-white">
            <div>
                <h3 class="font-extrabold text-red-600 text-[17px] flex items-center"><i class="fa-solid fa-triangle-exclamation mr-2.5"></i> Sparepart dengan Stok Menipis</h3>
                <p class="text-[13px] font-medium text-gray-500 mt-1">Sparepart yang perlu segera direstok ({{ $sparepartMenipisCount }} unit)</p>
            </div>
            <a href="{{ route('admin.spareparts.index') }}" class="text-[#0f76cd] text-[13px] font-bold hover:text-white transition-colors bg-blue-50 hover:bg-[#0f76cd] px-5 py-2.5 rounded-xl border border-blue-100/80 group">
                Kelola Stok <i class="fa-solid fa-chevron-right ml-1.5 text-[10px] group-hover:translate-x-1 transition-transform"></i>
            </a>
        </div>
        <div class="overflow-x-auto p-2 pl-4">
            <table class="w-full text-left text-sm whitespace-nowrap">
                <thead class="text-gray-400 font-bold text-[11px] uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-4 border-b border-gray-100 w-1/3">Nama Sparepart</th>
                        <th class="px-6 py-4 border-b border-gray-100 text-center">Stok Saat Ini</th>
                        <th class="px-6 py-4 border-b border-gray-100">Harga Beli</th>
                        <th class="px-6 py-4 border-b border-gray-100">Harga Jual</th>
                        <th class="px-6 py-4 border-b border-gray-100">Potensi Margin</th>
                        <th class="px-6 py-4 border-b border-gray-100 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($lowStockSpareparts as $p)
                    <tr class="hover:bg-red-50/20 transition-colors">
                        <td class="px-6 py-4 font-bold text-gray-800 text-[14px]">{{ $p->nama_sparepart }}</td>
                        <td class="px-6 py-4 text-center">
                            <span class="inline-flex items-center justify-center min-w-[60px] px-2.5 py-1.5 rounded-lg text-[13px] font-extrabold bg-red-50 text-red-600 border border-red-100/80">
                                {{ $p->stok }} unit
                            </span>
                        </td>
                        <td class="px-6 py-4 text-gray-500 font-medium text-[14px]">Rp {{ number_format($p->harga_beli, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 font-bold text-green-600 text-[14px]">Rp {{ number_format($p->harga_jual, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 font-extrabold text-blue-600 text-[14px]">Rp {{ number_format($p->harga_jual - $p->harga_beli, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('admin.spareparts.edit', $p->id) }}" class="text-[#0f76cd] hover:text-white bg-blue-50/80 hover:bg-[#0f76cd] px-4 py-2 rounded-lg text-[12px] font-bold border border-blue-100/80 inline-flex items-center transition-colors">
                                <i class="fa-solid fa-pen-to-square mr-1.5"></i> Edit
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-10 text-center text-gray-400 font-medium italic">Tidak ada stok yang menipis. Bagus!</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Rating dan Ulasan Pelanggan Section -->
    <div class="bg-white rounded-[20px] border border-gray-100 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] mb-8 overflow-hidden">
        <div class="p-6 border-b border-gray-50 flex justify-between items-center bg-white">
            <div>
                <h3 class="font-extrabold text-gray-800 text-[17px]">Rating & Ulasan Pelanggan</h3>
                <p class="text-[13px] font-medium text-gray-500 mt-1">Umpan balik terbaru dari pelanggan kami</p>
            </div>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($latestReviews as $review)
                <div class="bg-gray-50/50 rounded-2xl p-5 border border-gray-100/50 hover:border-blue-200 transition-all duration-300">
                    <div class="flex justify-between items-start mb-4">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center font-bold text-sm mr-3">
                                {{ strtoupper(substr($review->customer->name ?? 'P', 0, 1)) }}
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-800 text-[14px] leading-tight">{{ $review->customer->name ?? 'Pelanggan' }}</h4>
                                <p class="text-[11px] text-gray-400 font-medium">#{{ $review->no_referensi }}</p>
                            </div>
                        </div>
                        <div class="flex text-orange-400 text-[10px]">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= $review->rating)
                                    <i class="fa-solid fa-star"></i>
                                @else
                                    <i class="fa-regular fa-star"></i>
                                @endif
                            @endfor
                        </div>
                    </div>
                    <p class="text-gray-600 text-[13px] italic leading-relaxed line-clamp-3 mb-4">"{{ $review->ulasan ?? 'Tidak ada ulasan.' }}"</p>
                    <div class="flex justify-between items-center pt-4 border-t border-gray-100">
                        <span class="text-[11px] font-bold text-gray-400">{{ $review->updated_at->diffForHumans() }}</span>
                        <span class="text-[11px] font-extrabold text-[#0f76cd] bg-blue-50 px-2 py-1 rounded text-[10px]">{{ $review->jenis_perangkat }}</span>
                    </div>
                </div>
                @empty
                <div class="col-span-full py-10 text-center text-gray-400 font-medium italic bg-gray-50/30 rounded-2xl border border-dashed border-gray-200">
                    Belum ada ulasan yang masuk.
                </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Script for chart generation -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('performanceChart').getContext('2d');
            
            // Modern Gradient for line
            let gradientLine = ctx.createLinearGradient(0, 0, 0, 300);
            gradientLine.addColorStop(0, 'rgba(15, 118, 205, 0.4)');
            gradientLine.addColorStop(1, 'rgba(15, 118, 205, 0.01)');

            Chart.defaults.font.family = "'Inter', sans-serif";
            
            const performanceChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: {!! json_encode($labels) !!},
                    datasets: [
                        {
                            label: 'Jumlah Servis',
                            data: {!! json_encode($chartData) !!},
                            borderColor: '#0f76cd',
                            backgroundColor: gradientLine,
                            borderWidth: 3.5,
                            fill: true,
                            tension: 0.4,
                            pointBackgroundColor: '#ffffff',
                            pointBorderColor: '#0f76cd',
                            pointBorderWidth: 2.5,
                            pointRadius: 4,
                            pointHoverRadius: 7,
                            pointHoverBackgroundColor: '#0f76cd',
                            pointHoverBorderColor: '#ffffff',
                            pointHoverBorderWidth: 2,
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'right',
                            align: 'center',
                            labels: {
                                usePointStyle: true,
                                boxWidth: 8,
                                boxHeight: 8,
                                padding: 20,
                                font: {
                                    family: "'Inter', sans-serif",
                                    size: 13,
                                    weight: '600'
                                },
                                color: '#64748b'
                            }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(20, 50, 90, 0.95)',
                            titleFont: { family: "'Inter', sans-serif", size: 13, weight: '700' },
                            bodyFont: { family: "'Inter', sans-serif", size: 13, weight: '500' },
                            padding: 12,
                            cornerRadius: 10,
                            displayColors: true,
                            boxPadding: 4,
                            usePointStyle: true,
                            callbacks: {
                                label: function(context) {
                                    return ' ' + context.dataset.label + ': ' + context.parsed.y + ' unit';
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: '#f8fafc',
                                drawBorder: false,
                                tickLength: 0
                            },
                            ticks: {
                                font: { family: "'Inter', sans-serif", size: 12, weight: '500' },
                                color: '#94a3b8',
                                stepSize: 10,
                                padding: 15
                            },
                            border: {
                                display: false
                            }
                        },
                        x: {
                            grid: {
                                display: false,
                                drawBorder: false,
                            },
                            ticks: {
                                font: { family: "'Inter', sans-serif", size: 12, weight: '500' },
                                color: '#94a3b8',
                                padding: 10
                            },
                            border: {
                                display: false
                            }
                        }
                    },
                    interaction: {
                        intersect: false,
                        mode: 'index',
                    },
                }
            });
        });
    </script>
</x-admin-layout>
