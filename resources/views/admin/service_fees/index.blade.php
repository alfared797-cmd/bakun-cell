<x-admin-layout title="Data Biaya Jasa">
    <!-- Welcome Section -->
    <div class="mb-8 flex justify-between items-end">
        <div class="flex flex-col">
            <h2 class="text-[28px] font-extrabold text-[#14325a] tracking-tight leading-tight">Data Biaya Jasa</h2>
            <p class="text-gray-500 mt-1.5 text-[15px] font-medium">Kelola daftar layanan servis, harga jasa, dan estimasi waktu pengerjaan.</p>
        </div>
        <div>
            <a href="{{ route('admin.service_fees.create') }}" class="bg-[#0f76cd] text-white px-5 py-3 rounded-xl font-bold hover:bg-[#0c62ab] transition-all shadow-lg shadow-blue-500/30 flex items-center">
                <i class="fa-solid fa-plus mr-2"></i> Tambah Biaya Jasa
            </a>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white rounded-[20px] p-5 px-6 border border-gray-100 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] mb-8">
        <p class="text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-3">Pencarian</p>
        <form method="GET" action="{{ route('admin.service_fees.index') }}" class="flex flex-col md:flex-row md:items-center space-y-4 md:space-y-0 md:space-x-4">
            <!-- Search -->
            <div class="flex-1 relative">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <i class="fa-solid fa-magnifying-glass text-gray-400"></i>
                </div>
                <input type="text" name="search" value="{{ $search }}" class="w-full pl-11 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-[14px] font-bold text-gray-700 focus:bg-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all placeholder-gray-400" placeholder="Cari nama biaya jasa...">
            </div>
            
            <!-- Buttons -->
            <button type="submit" class="bg-[#0f76cd] text-white px-6 py-3 rounded-xl font-bold hover:bg-[#0c62ab] transition-all shadow-md shadow-blue-500/20 flex items-center justify-center">
                <i class="fa-solid fa-magnifying-glass mr-2"></i> Cari
            </button>
            <a href="{{ route('admin.service_fees.index') }}" class="bg-gray-100 text-gray-600 px-5 py-3 rounded-xl font-bold hover:bg-gray-200 transition-all flex items-center justify-center border border-gray-200">
                <i class="fa-solid fa-rotate-right mr-2"></i> Reset
            </a>
        </form>
    </div>

    <!-- Table Section -->
    <div class="bg-white rounded-[20px] border border-gray-100 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] mb-8 overflow-hidden" x-data="{ modalOpen: false, deleteId: null, deleteName: '' }">
        <div class="p-6 border-b border-gray-50 flex justify-between items-center bg-white">
            <div>
                <h3 class="font-extrabold text-[#14325a] text-[17px]">Daftar Biaya Jasa</h3>
                <p class="text-[13px] font-medium text-gray-500 mt-1">Menampilkan tarif layanan servis terdaftar</p>
            </div>
            <div class="bg-[#eff4f8] text-[#0f76cd] px-4 py-1.5 rounded-full text-[12px] font-bold border border-blue-100">
                {{ $serviceFees->total() }} layanan
            </div>
        </div>
        <div class="overflow-x-auto p-2">
            <table class="w-full text-left text-sm whitespace-nowrap">
                <thead class="text-gray-500 font-bold text-[11px] uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-4 border-b border-gray-100 w-12 text-center">#</th>
                        <th class="px-6 py-4 border-b border-gray-100">Nama Layanan</th>
                        <th class="px-6 py-4 border-b border-gray-100">Harga Jasa</th>
                        <th class="px-6 py-4 border-b border-gray-100">Estimasi Waktu</th>
                        <th class="px-6 py-4 border-b border-gray-100 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($serviceFees as $index => $fee)
                    <tr class="hover:bg-blue-50/30 transition-colors group">
                        <td class="px-6 py-4 text-center text-gray-400 font-medium text-[13px]">{{ $serviceFees->firstItem() + $index }}</td>
                        <td class="px-6 py-4">
                            <p class="font-extrabold text-[#14325a] text-[14px]">{{ $fee->nama_biaya }}</p>
                        </td>
                        <td class="px-6 py-4 font-extrabold text-gray-800 text-[14px]">
                            <div class="flex flex-col">
                                <span class="text-[10px] text-gray-400 font-bold mb-0.5">Rp</span>
                                <span>{{ number_format($fee->harga, 0, ',', '.') }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center text-gray-600 font-bold">
                                <i class="fa-regular fa-clock mr-2 text-blue-400"></i>
                                {{ $fee->estimasi_waktu }} Menit
                            </div>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex items-center justify-center space-x-2">
                                <a href="{{ route('admin.service_fees.edit', $fee->id) }}" class="text-[#0f76cd] hover:text-white bg-blue-50/80 hover:bg-[#0f76cd] px-3 py-1.5 rounded-lg text-[12px] font-bold border border-blue-100/80 transition-colors shadow-sm flex items-center">
                                    <i class="fa-solid fa-pen-to-square mr-1.5"></i> Edit
                                </a>
                                <button type="button" @click="modalOpen = true; deleteId = {{ $fee->id }}; deleteName = '{{ addslashes($fee->nama_biaya) }}'" class="text-red-500 hover:text-white bg-red-50 hover:bg-red-500 w-8 h-8 rounded-lg text-[12px] font-bold border border-red-100/80 transition-colors shadow-sm flex items-center justify-center">
                                    <i class="fa-regular fa-trash-can"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center bg-gray-50/30">
                            <div class="flex flex-col items-center justify-center text-gray-400">
                                <i class="fa-solid fa-hand-holding-dollar text-4xl mb-4 text-gray-300"></i>
                                <p class="font-bold text-[15px] text-gray-500">Belum ada data biaya jasa.</p>
                                <p class="text-[13px] mt-1">Silakan tambahkan data biaya jasa pertama Anda.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        @if($serviceFees->total() > 0)
        <div class="px-6 py-4 border-t border-gray-50 bg-white">
            {{ $serviceFees->links('components.custom-pagination') }}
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
                    <h3 class="text-xl font-extrabold text-[#14325a] mb-2">Hapus Biaya Jasa?</h3>
                    <p class="text-[14px] text-gray-500 mb-4 font-medium">Anda akan menghapus biaya jasa berikut secara permanen:</p>
                    
                    <div class="bg-[#eff4f8] border border-blue-100 rounded-[14px] py-3.5 px-4 mb-4">
                        <span class="font-extrabold text-[#14325a]" x-text="deleteName"></span>
                    </div>
                    
                    <p class="text-[13px] text-gray-400 mb-8 px-2 font-medium leading-relaxed">Tindakan ini tidak dapat dibatalkan.</p>
                    
                    <div class="flex space-x-3">
                        <button @click="modalOpen = false" class="flex-1 px-4 py-3.5 bg-gray-50 text-gray-600 font-bold rounded-xl hover:bg-gray-100 transition-colors border border-gray-200">
                            Batal
                        </button>
                        <form x-bind:action="'/admin/service_fees/' + deleteId" method="POST" class="flex-1">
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
