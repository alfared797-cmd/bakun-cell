<x-admin-layout title="Manajemen Garansi">
    <!-- Welcome Section -->
    <div class="mb-8 flex justify-between items-end">
        <div class="flex flex-col">
            <h2 class="text-[28px] font-extrabold text-[#14325a] tracking-tight leading-tight">Manajemen Garansi</h2>
            <p class="text-gray-500 mt-1.5 text-[15px] font-medium">Kelola kategori garansi, keterangan, dan masa berlaku.</p>
        </div>
        <div>
            <a href="{{ route('admin.warranties.create') }}" class="bg-[#0f76cd] text-white px-5 py-3 rounded-xl font-bold hover:bg-[#0c62ab] transition-all shadow-lg shadow-blue-500/30 flex items-center">
                <i class="fa-solid fa-plus mr-2"></i> Tambah Garansi
            </a>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white rounded-[20px] p-5 px-6 border border-gray-100 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] mb-8">
        <p class="text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-3">Filter & Pencarian</p>
        <form method="GET" action="{{ route('admin.warranties.index') }}" class="flex flex-col md:flex-row md:items-center space-y-4 md:space-y-0 md:space-x-4">
            <!-- Search -->
            <div class="flex-1 relative">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <i class="fa-solid fa-magnifying-glass text-gray-400"></i>
                </div>
                <input type="text" name="search" value="{{ $search }}" class="w-full pl-11 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-[14px] font-medium text-gray-700 focus:bg-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all placeholder-gray-400" placeholder="Cari kategori atau deskripsi...">
            </div>
            
            <!-- Sort -->
            <div class="relative min-w-[180px]">
                <select name="sort" class="w-full pl-4 pr-10 py-3 bg-gray-50 border border-gray-200 rounded-xl text-[14px] font-bold text-gray-700 appearance-none focus:bg-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all cursor-pointer">
                    <option value="terbaru" {{ $sort == 'terbaru' ? 'selected' : '' }}>Terbaru</option>
                    <option value="terlama" {{ $sort == 'terlama' ? 'selected' : '' }}>Terlama</option>
                </select>
                <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                    <i class="fa-solid fa-caret-down text-gray-400"></i>
                </div>
            </div>

            <!-- Buttons -->
            <button type="submit" class="bg-[#0f76cd] text-white px-6 py-3 rounded-xl font-bold hover:bg-[#0c62ab] transition-all shadow-md shadow-blue-500/20 flex items-center justify-center">
                <i class="fa-solid fa-magnifying-glass mr-2"></i> Cari
            </button>
            <a href="{{ route('admin.warranties.index') }}" class="bg-gray-100 text-gray-600 px-5 py-3 rounded-xl font-bold hover:bg-gray-200 transition-all flex items-center justify-center border border-gray-200">
                <i class="fa-solid fa-rotate-right mr-2"></i> Reset
            </a>
        </form>
    </div>

    <!-- Table Section -->
    <div class="bg-white rounded-[20px] border border-gray-100 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] overflow-hidden" x-data="{ modalOpen: false, deleteId: null, deleteName: '' }">
        <div class="p-6 border-b border-gray-50 flex justify-between items-center bg-white">
            <div>
                <h3 class="font-extrabold text-[#14325a] text-[17px]">Daftar Kategori Garansi</h3>
                <p class="text-[13px] font-medium text-gray-500 mt-1">Data lengkap kategori garansi yang tersedia</p>
            </div>
            <div class="bg-[#eff4f8] text-[#0f76cd] px-4 py-1.5 rounded-full text-[12px] font-bold border border-blue-100">
                {{ $totalWarranties }} Kategori
            </div>
        </div>
        
        <div class="overflow-x-auto p-2">
            <table class="w-full text-left text-sm whitespace-nowrap">
                <thead class="text-gray-500 font-bold text-[11px] uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-4 border-b border-gray-100">Kategori Garansi</th>
                        <th class="px-6 py-4 border-b border-gray-100">Deskripsi</th>
                        <th class="px-6 py-4 border-b border-gray-100">Masa Berlaku</th>
                        <th class="px-6 py-4 border-b border-gray-100 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($warranties as $warranty)
                    <tr class="hover:bg-blue-50/30 transition-colors">
                        <td class="px-6 py-5 font-extrabold text-[#14325a] text-[15px]">{{ $warranty->kategori_garansi }}</td>
                        <td class="px-6 py-5 text-gray-400 font-medium text-[13px] whitespace-normal max-w-[300px]">
                            {{ $warranty->deskripsi_garansi ?? '-' }}
                        </td>
                        <td class="px-6 py-5">
                            <span class="inline-flex items-center text-[#0bc0a3] bg-[#ebfbf8] border border-[#baf3e9] px-4 py-1.5 rounded-full text-[13px] font-extrabold shadow-sm">
                                {{ $warranty->formatted_masa_berlaku }}
                            </span>
                        </td>
                        <td class="px-6 py-5 text-right">
                            <div class="flex items-center justify-end space-x-2">
                                <a href="{{ route('admin.warranties.edit', $warranty->id) }}" class="text-[#0f76cd] bg-blue-50 hover:bg-[#0f76cd] hover:text-white px-3 py-1.5 rounded-lg text-[12px] font-bold border border-blue-100 transition-colors flex items-center">
                                    <i class="fa-solid fa-pen-to-square mr-1.5"></i> Edit
                                </a>
                                <button type="button" @click="modalOpen = true; deleteId = {{ $warranty->id }}; deleteName = '{{ addslashes($warranty->kategori_garansi) }}'" class="text-red-500 bg-red-50 hover:bg-red-500 hover:text-white px-3 py-1.5 rounded-lg text-[12px] font-bold border border-red-100 transition-colors flex items-center">
                                    <i class="fa-regular fa-trash-can mr-1.5"></i> Hapus
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-12 text-center bg-gray-50/30">
                            <div class="flex flex-col items-center justify-center text-gray-400">
                                <i class="fa-solid fa-shield-blank text-4xl mb-4 text-gray-300"></i>
                                <p class="font-bold text-[15px] text-gray-500">Belum ada kategori garansi.</p>
                                <p class="text-[13px] mt-1">Silakan tambahkan kategori garansi pertama Anda.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($warranties->total() > 0)
        <div class="px-6 py-4 border-t border-gray-50 bg-white">
            {{ $warranties->links('components.custom-pagination') }}
        </div>
        @endif

        <!-- Delete Modal -->
        <div x-show="modalOpen" class="fixed inset-0 z-[100] flex items-center justify-center bg-[#14325a]/40 backdrop-blur-sm" x-transition.opacity style="display: none;">
            <div @click.away="modalOpen = false" class="bg-white rounded-[24px] p-8 max-w-sm w-full mx-4 shadow-xl relative mt-10"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-8 scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                 x-transition:leave-end="opacity-0 translate-y-8 scale-95">
                
                <div class="text-center">
                    <div class="w-16 h-16 bg-red-50 text-red-500 rounded-2xl flex items-center justify-center text-2xl mx-auto mb-5 border border-red-100 relative">
                        <i class="fa-solid fa-shield-halved"></i>
                        <div class="absolute -bottom-1 -right-1 bg-white rounded-full w-5 h-5 flex items-center justify-center">
                            <i class="fa-solid fa-xmark text-xs text-red-600 font-extrabold"></i>
                        </div>
                    </div>
                    <h3 class="text-xl font-extrabold text-[#14325a] mb-2">Hapus Kategori Garansi?</h3>
                    <p class="text-[14px] text-gray-500 mb-4 font-medium leading-relaxed">Tindakan ini tidak dapat dibatalkan. Pastikan Anda yakin ingin menghapus kategori garansi ini.</p>
                    
                    <div class="bg-white border border-gray-200 shadow-sm rounded-[14px] py-3.5 px-4 mb-8">
                        <span class="font-extrabold text-[#14325a] text-[15px]" x-text="deleteName"></span>
                    </div>
                    
                    <div class="flex space-x-3">
                        <button @click="modalOpen = false" class="flex-1 px-4 py-3.5 bg-gray-50 text-gray-600 font-bold rounded-xl hover:bg-gray-100 transition-colors border border-gray-200">
                            Batal
                        </button>
                        <form x-bind:action="'/admin/warranties/' + deleteId" method="POST" class="flex-1">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full px-4 py-3.5 bg-red-600 text-white font-bold rounded-xl hover:bg-red-700 transition-colors shadow-lg shadow-red-500/30">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
