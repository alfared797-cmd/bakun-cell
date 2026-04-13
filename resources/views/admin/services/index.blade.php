<x-admin-layout title="Transaksi Servis">
    <div class="mb-8 flex justify-between items-end">
        <div class="flex flex-col">
            <h2 class="text-[28px] font-extrabold text-[#14325a] tracking-tight leading-tight">Transaksi Servis</h2>
            <p class="text-gray-500 mt-1.5 text-[15px] font-medium">Kelola semua pengajuan service masuk dan proses teknisi.</p>
        </div>
        <div>
            <a href="#" class="bg-[#0f76cd] text-white px-5 py-3 rounded-xl font-bold hover:bg-[#0c62ab] transition-all shadow-lg shadow-blue-500/30 flex items-center">
                <i class="fa-solid fa-plus mr-2"></i> Buat Transaksi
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

    <!-- Papan Kerja (Workboard Tabs) -->
    <div class="mb-8" x-data="{ activeTab: 1 }">
        <div class="flex overflow-x-auto scroller-hide bg-white rounded-t-[20px] border-b border-gray-100 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.03)]">
            <!-- Tab 1 -->
            <button @click="activeTab = 1" class="relative px-6 py-4 text-[14px] font-bold whitespace-nowrap transition-colors" :class="activeTab === 1 ? 'text-[#0f76cd] bg-blue-50/20' : 'text-gray-500 hover:text-gray-700'">
                <div class="absolute top-0 left-0 right-0 h-1" :class="activeTab === 1 ? 'bg-[#0f76cd]' : 'bg-transparent'"></div>
                <i class="fa-regular fa-circle-check mr-2" :class="activeTab === 1 ? 'text-[#0f76cd]' : 'text-gray-400'"></i> Verifikasi Pengajuan
            </button>
            <!-- Tab 2 -->
            <button @click="activeTab = 2" class="relative px-6 py-4 text-[14px] font-bold whitespace-nowrap transition-colors" :class="activeTab === 2 ? 'text-[#0f76cd] bg-blue-50/20' : 'text-gray-500 hover:text-gray-700'">
                <div class="absolute top-0 left-0 right-0 h-1" :class="activeTab === 2 ? 'bg-[#0f76cd]' : 'bg-transparent'"></div>
                <i class="fa-solid fa-file-invoice-dollar mr-2" :class="activeTab === 2 ? 'text-[#0f76cd]' : 'text-gray-400'"></i> Estimasi & Konfirmasi
            </button>
            <!-- Tab 3 -->
            <button @click="activeTab = 3" class="relative px-6 py-4 text-[14px] font-bold whitespace-nowrap transition-colors" :class="activeTab === 3 ? 'text-[#0f76cd] bg-blue-50/20' : 'text-gray-500 hover:text-gray-700'">
                <div class="absolute top-0 left-0 right-0 h-1" :class="activeTab === 3 ? 'bg-[#0f76cd]' : 'bg-transparent'"></div>
                <i class="fa-solid fa-user-gear mr-2" :class="activeTab === 3 ? 'text-[#0f76cd]' : 'text-gray-400'"></i> Penugasan Teknisi
            </button>
            <!-- Tab 4 -->
            <button @click="activeTab = 4" class="relative px-6 py-4 text-[14px] font-bold whitespace-nowrap transition-colors" :class="activeTab === 4 ? 'text-[#0f76cd] bg-blue-50/20' : 'text-gray-500 hover:text-gray-700'">
                <div class="absolute top-0 left-0 right-0 h-1" :class="activeTab === 4 ? 'bg-[#0f76cd]' : 'bg-transparent'"></div>
                <i class="fa-solid fa-boxes-packing mr-2" :class="activeTab === 4 ? 'text-[#0f76cd]' : 'text-gray-400'"></i> Administrasi Sparepart
            </button>
            <!-- Tab 5 -->
            <button @click="activeTab = 5" class="relative px-6 py-4 text-[14px] font-bold whitespace-nowrap transition-colors" :class="activeTab === 5 ? 'text-[#0f76cd] bg-blue-50/20' : 'text-gray-500 hover:text-gray-700'">
                <div class="absolute top-0 left-0 right-0 h-1" :class="activeTab === 5 ? 'bg-[#0f76cd]' : 'bg-transparent'"></div>
                <i class="fa-solid fa-shield-halved mr-2" :class="activeTab === 5 ? 'text-[#0f76cd]' : 'text-gray-400'"></i> Penyelesaian & Garansi
            </button>
        </div>

        <div class="bg-white rounded-b-[20px] p-8 border border-t-0 border-gray-100 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)]">
            
            <!-- Tab 1 Concept -->
            <div x-show="activeTab === 1">
                <h3 class="text-xl font-extrabold text-[#14325a] mb-1">Verifikasi Pengajuan <span class="text-[#0f76cd]">(Tahap 1)</span></h3>
                <p class="text-[14px] text-gray-500 font-medium mb-6">Admin melakukan pemeriksaan awal terhadap pengajuan yang masuk dari pelanggan.</p>
                
                <div class="bg-[#eff4f8] text-[#14325a] px-5 py-4 rounded-[14px] border border-blue-100 flex items-center mb-10 text-[13px] font-semibold">
                    <i class="fa-solid fa-circle-info text-[#0f76cd] mr-3"></i>
                    Alur: Pelanggan &rarr; Booking Service &rarr; Masuk sistem &rarr; Admin verifikasi &rarr; Input estimasi &rarr; Tunggu konfirmasi Customer
                </div>

                <div class="flex flex-col items-center justify-center text-center py-8">
                    <div class="w-16 h-16 bg-[#eff4f8] rounded-[20px] flex items-center justify-center mb-5 border border-blue-50">
                        <i class="fa-regular fa-circle-check text-gray-400 text-2xl"></i>
                    </div>
                    <h4 class="text-[16px] font-extrabold text-[#14325a] mb-2">Semua pengajuan sudah diverifikasi</h4>
                    <p class="text-[13px] text-gray-400 font-medium">Tidak ada pengajuan pending yang menunggu verifikasi</p>
                </div>
            </div>

            <!-- Tab 2 Concept -->
            <div x-show="activeTab === 2" style="display: none;">
                <h3 class="text-xl font-extrabold text-[#14325a] mb-1">Estimasi & Konfirmasi Pelanggan <span class="text-[#0f76cd]">(Tahap 2)</span></h3>
                <p class="text-[14px] text-gray-500 font-medium mb-6">Input estimasi biaya perbaikan dan waktu pengerjaan untuk dikonfirmasi pelanggan.</p>
                
                <div class="bg-green-50 text-green-800 px-5 py-4 rounded-[14px] border border-green-200 flex items-center mb-10 text-[13px] font-semibold">
                    <i class="fa-solid fa-circle-info text-green-600 mr-3"></i>
                    Workflow: Verifikasi &check; &rarr; Estimasi Biaya (Saat Ini) &rarr; Tunggu Konfirmasi Customer &rarr; Penugasan Teknisi
                </div>

                <div class="flex flex-col items-center justify-center text-center py-8">
                    <div class="w-16 h-16 bg-[#eff4f8] rounded-[20px] flex items-center justify-center mb-5 border border-blue-50">
                        <i class="fa-regular fa-circle-check text-gray-400 text-2xl"></i>
                    </div>
                    <h4 class="text-[16px] font-extrabold text-[#14325a] mb-2">Tidak ada transaksi menunggu estimasi</h4>
                </div>
            </div>

            <!-- Tab 3 Concept -->
            <div x-show="activeTab === 3" style="display: none;">
                <h3 class="text-xl font-extrabold text-[#14325a] mb-1">Penugasan Teknisi <span class="text-[#0f76cd]">(Tahap 3)</span></h3>
                <p class="text-[14px] text-gray-500 font-medium mb-6">Tugaskan teknisi yang tersedia untuk menangani perbaikan device.</p>
                
                <div class="bg-yellow-50 text-yellow-800 px-5 py-4 rounded-[14px] border border-yellow-200 flex items-center mb-10 text-[13px] font-semibold">
                    <i class="fa-solid fa-circle-info text-yellow-600 mr-3"></i>
                    Workflow: Verifikasi &check; &rarr; Estimasi &check; &rarr; Konfirmasi Customer &check; &rarr; Penugasan Teknisi (Saat Ini)
                </div>

                <div class="flex flex-col items-center justify-center text-center py-8">
                    <div class="w-16 h-16 bg-[#eff4f8] rounded-[20px] flex items-center justify-center mb-5 border border-blue-50">
                        <i class="fa-regular fa-circle-check text-gray-400 text-2xl"></i>
                    </div>
                    <h4 class="text-[16px] font-extrabold text-[#14325a] mb-2">Tidak ada transaksi yang siap ditugaskan</h4>
                    <p class="text-[13px] text-gray-400 font-medium">Semua transaksi sudah ditugaskan atau belum di-approve customer</p>
                </div>
            </div>

            <!-- Tab 4 Concept -->
            <div x-show="activeTab === 4" style="display: none;">
                <h3 class="text-xl font-extrabold text-[#14325a] mb-1">Pencatatan Suku Cadang & Kalkulasi Harga</h3>
                <p class="text-[14px] text-gray-500 font-medium mb-6">Kelola suku cadang yang digunakan per transaksi dan lihat kalkulasi otomatis total biaya.</p>
                
                <div class="bg-[#eff4f8] text-[#14325a] px-5 py-4 rounded-[14px] border border-blue-100 flex items-center mb-10 text-[13px] font-semibold">
                    <i class="fa-solid fa-circle-info text-[#0f76cd] mr-3"></i>
                    Buka detail transaksi untuk menambah atau mengedit suku cadang yang digunakan.
                </div>

                @if($sparepartServices->isEmpty())
                <div class="flex flex-col items-center justify-center text-center py-8">
                    <div class="w-16 h-16 bg-[#eff4f8] rounded-[20px] flex items-center justify-center mb-5 border border-blue-50">
                        <i class="fa-solid fa-box-open text-gray-400 text-2xl"></i>
                    </div>
                    <h4 class="text-[16px] font-extrabold text-[#14325a] mb-2">Belum ada kebutuhan pencatatan sparepart</h4>
                    <p class="text-[13px] text-gray-400 font-medium">Transaksi belum mencapai tahap ini</p>
                </div>
                @else
                <div class="space-y-4 w-full">
                    @foreach($sparepartServices as $srv)
                    <div class="p-4 border border-gray-100 rounded-xl flex items-center justify-between">
                        <div>
                            <p class="font-extrabold text-[#14325a]">{{ $srv->no_referensi }}</p>
                            <p class="text-[13px] text-gray-500">{{ $srv->jenis_perangkat }}</p>
                        </div>
                        <a href="{{ route('admin.services.show', $srv->id) }}" class="text-[#0f76cd] font-bold text-[13px] hover:underline">Buka Detail &rarr;</a>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>

            <div x-show="activeTab === 5" style="display: none;">
                <h3 class="text-xl font-extrabold text-[#14325a] mb-1">Penyelesaian & Garansi</h3>
                <p class="text-[14px] text-gray-500 font-medium mb-8">Kelola penyelesaian transaksi, terbitkan garansi, dan cetak laporan.</p>
                
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">
                    <div>
                        <h4 class="text-[15px] font-extrabold text-[#14325a] mb-6">Transaksi Siap Diselesaikan</h4>
                        @if($penyelesaianServices->isEmpty())
                        <div class="flex flex-col items-center justify-center text-center py-12">
                            <div class="w-14 h-14 bg-gray-50 rounded-2xl flex items-center justify-center mb-4 border border-gray-100">
                                <i class="fa-solid fa-info text-gray-300 text-xl"></i>
                            </div>
                            <h4 class="text-[15px] font-extrabold text-[#14325a] mb-1">Tidak ada yang siap diselesaikan</h4>
                        </div>
                        @else
                        <div class="space-y-4 w-full">
                            @foreach($penyelesaianServices as $srv)
                            <div class="p-4 border border-gray-100 rounded-xl flex items-center justify-between">
                                <div>
                                    <p class="font-extrabold text-[#14325a]">{{ $srv->no_referensi }}</p>
                                    <p class="text-[13px] text-gray-500">{{ $srv->jenis_perangkat }}</p>
                                </div>
                                <a href="{{ route('admin.services.show', $srv->id) }}" class="text-[#0f76cd] font-bold text-[13px] border border-blue-200 px-3 py-1.5 rounded-lg hover:bg-blue-50 transition-colors">Selesaikan</a>
                            </div>
                            @endforeach
                        </div>
                        @endif
                    </div>
                    
                    <div>
                        <h4 class="text-[15px] font-extrabold text-[#14325a] mb-6">Panduan Masa Garansi</h4>
                        <div class="border border-gray-100 rounded-xl overflow-hidden shadow-sm">
                            <table class="w-full text-left text-sm">
                                <thead class="bg-gray-50 text-gray-500 font-bold text-[11px] uppercase tracking-wider">
                                    <tr>
                                        <th class="px-5 py-3.5 border-b border-gray-100">Kategori</th>
                                        <th class="px-5 py-3.5 border-b border-gray-100 text-right min-w-[100px]">Garansi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-50 bg-white">
                                    @forelse($warranties as $warranty)
                                    <tr>
                                        <td class="px-5 py-4">
                                            <span class="font-bold text-gray-800 text-[13px]">{{ $warranty->kategori_garansi }}</span> <span class="text-gray-400 font-medium text-[12px] ml-1">({{ $warranty->deskripsi_garansi }})</span>
                                        </td>
                                        <td class="px-5 py-4 text-right">
                                            <div class="inline-flex flex-col items-center justify-center min-w-[50px] px-3 py-1.5 rounded-full text-[12px] font-extrabold text-green-500 bg-white border border-green-200 shadow-sm leading-tight">
                                                <span>{{ $warranty->masa_berlaku_hari }}</span>
                                                <span class="text-[9px] uppercase tracking-widest mt-[-1px]">Hari</span>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="2" class="px-5 py-8 text-center text-gray-400 text-[13px]">
                                            <i class="fa-solid fa-database text-gray-300 text-2xl mb-2 block"></i>
                                            Tabel Panduan Garansi masih kosong.<br>Silakan tambahkan data di menu Garansi.
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="bg-blue-50/70 text-blue-800 px-5 py-4 rounded-[14px] border border-blue-100 flex items-start mt-6 text-[13px] font-medium leading-relaxed">
                            <i class="fa-regular fa-circle-info text-[#0f76cd] mr-3 mt-0.5"></i>
                            <div>
                                <span class="text-[#0f76cd] font-bold">Garansi otomatis aktif saat transaksi selesai.</span> Customer mendapat notifikasi garansi.
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Transaksi Terbaru Table Section -->
    <div class="bg-white rounded-[20px] border border-gray-100 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] overflow-hidden">
        <div class="p-6 border-b border-gray-50 flex justify-between items-center bg-white">
            <div>
                <h3 class="font-extrabold text-[#14325a] text-[17px]">Transaksi Terbaru</h3>
                <p class="text-[13px] font-medium text-gray-500 mt-1">Riwayat transaksi service terkini</p>
            </div>
            <div class="flex items-center space-x-3">
                <div class="bg-blue-50 text-[#0f76cd] px-4 py-1.5 rounded-full text-[13px] font-bold border border-blue-100">
                    {{ $latestServices->count() }} transaksi
                </div>
                <a href="#" class="bg-white text-[#0f76cd] px-4 py-1.5 rounded-xl border border-blue-200 text-[13px] font-bold hover:bg-blue-50 transition-colors">
                    Lihat Semua
                </a>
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
                            @if($service->status === 'pending')
                                <span class="bg-yellow-50 text-yellow-600 px-3 py-1 rounded-lg text-[11px] font-bold border border-yellow-200 uppercase">Pending</span>
                            @elseif($service->status === 'proses')
                                <span class="bg-blue-50 text-blue-600 px-3 py-1 rounded-lg text-[11px] font-bold border border-blue-200 uppercase">Proses</span>
                            @elseif($service->status === 'selesai')
                                <span class="bg-green-50 text-green-600 px-3 py-1 rounded-lg text-[11px] font-bold border border-green-200 uppercase">Selesai</span>
                            @else
                                <span class="bg-red-50 text-red-600 px-3 py-1 rounded-lg text-[11px] font-bold border border-red-200 uppercase">Batal</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right font-extrabold text-gray-800 text-[13px]">
                            Rp {{ number_format($service->total_biaya, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4 text-center">
                            <a href="#" class="text-[#0f76cd] bg-blue-50 hover:bg-[#0f76cd] hover:text-white w-8 h-8 rounded-lg inline-flex items-center justify-center transition-colors">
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
    </div>
</x-admin-layout>
