<x-admin-layout title="Edit Kategori Garansi">
    <div class="mb-8 flex justify-between items-center">
        <div>
            <h2 class="text-[28px] font-extrabold text-[#14325a] tracking-tight leading-tight">Edit Kategori Garansi</h2>
            <p class="text-gray-500 mt-1.5 text-[15px] font-medium">Ubah detail kategori garansi: {{ $warranty->kategori_garansi }}</p>
        </div>
        <a href="{{ route('admin.warranties.index') }}" class="bg-white text-gray-600 px-5 py-3 rounded-xl font-bold hover:bg-gray-50 transition-all border border-gray-200 shadow-sm flex items-center">
            <i class="fa-solid fa-angle-left mr-2"></i> Kembali
        </a>
    </div>

    <div class="bg-white rounded-[20px] p-8 border border-gray-100 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] max-w-3xl">
        <form action="{{ route('admin.warranties.update', $warranty->id) }}" method="POST" x-data="warrantyForm()">
            @csrf
            @method('PUT')

            <!-- Kategori Garansi -->
            <div class="mb-6">
                <label for="kategori_garansi" class="block text-[14px] font-extrabold text-[#14325a] mb-2">
                    Kategori Garansi <span class="text-red-500">*</span>
                </label>
                <input type="text" id="kategori_garansi" name="kategori_garansi" value="{{ old('kategori_garansi', $warranty->kategori_garansi) }}" required
                    class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-[14px] font-medium text-gray-700 focus:bg-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none"
                    placeholder="Contoh: Ringan, Sedang, Berat">
                <p class="text-[12px] text-gray-400 mt-2 font-medium">Nama kategori yang jelas dan unik</p>
                @error('kategori_garansi')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Keterangan Garansi -->
            <div class="mb-6">
                <label for="deskripsi_garansi" class="block text-[14px] font-extrabold text-[#14325a] mb-2">
                    Keterangan Garansi (Opsional)
                </label>
                <textarea id="deskripsi_garansi" name="deskripsi_garansi" rows="4"
                    class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-[14px] font-medium text-gray-700 focus:bg-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none resize-none"
                    placeholder="Jelaskan detail garansi ini, apa yang dicakup, dan ketentuan khusus...">{{ old('deskripsi_garansi', $warranty->deskripsi_garansi) }}</textarea>
                <p class="text-[12px] text-gray-400 mt-2 font-medium">Deskripsi untuk menjelaskan jenis garansi ini</p>
                @error('deskripsi_garansi')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Masa Berlaku -->
            <div class="mb-8">
                <label for="masa_berlaku_hari" class="block text-[14px] font-extrabold text-[#14325a] mb-2">
                    Masa Berlaku (Hari) <span class="text-red-500">*</span>
                </label>
                <input type="number" id="masa_berlaku_hari" name="masa_berlaku_hari" x-model="hari" min="0" required
                    class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-[14px] font-medium text-gray-700 focus:bg-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none"
                    placeholder="Contoh: 30, 90, 180">
                
                <div class="flex items-center justify-between mt-2">
                    <p class="text-[12px] text-gray-400 font-medium">Berapa hari garansi berlaku (misal: 30, 90, 180 hari)</p>
                    <div x-show="formattedTime !== ''" x-transition class="bg-[#ebfbf8] border border-[#baf3e9] text-[#0bc0a3] px-3 py-1 rounded-full text-[11px] font-extrabold inline-flex items-center">
                        <i class="fa-regular fa-clock mr-1.5"></i> <span x-text="formattedTime"></span>
                    </div>
                </div>
                @error('masa_berlaku_hari')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Buttons -->
            <div class="flex space-x-3 pt-4 border-t border-gray-50">
                <button type="submit" class="bg-[#0f76cd] text-white px-6 py-3.5 rounded-xl font-bold hover:bg-[#0c62ab] transition-all shadow-lg shadow-blue-500/30 flex items-center">
                    <i class="fa-solid fa-pen-to-square mr-2"></i> Perbarui Kategori
                </button>
                <a href="{{ route('admin.warranties.index') }}" class="bg-gray-50 text-gray-600 px-6 py-3.5 rounded-xl font-bold hover:bg-gray-100 transition-all border border-gray-200 flex items-center">
                    <i class="fa-solid fa-xmark mr-2 text-gray-400"></i> Batal
                </a>
            </div>
        </form>
    </div>

    <!-- Alpine Script for Live Formatting -->
    @push('scripts')
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('warrantyForm', () => ({
                hari: '{{ old('masa_berlaku_hari', $warranty->masa_berlaku_hari) }}',
                get formattedTime() {
                    const h = parseInt(this.hari);
                    if (isNaN(h) || h <= 0) return '';
                    
                    const bulan = Math.floor(h / 30);
                    const sisaHari = h % 30;
                    
                    let parts = [];
                    if (bulan > 0) parts.push(`${bulan} bulan`);
                    if (sisaHari > 0) parts.push(`${sisaHari} hari`);
                    
                    return parts.join(', ');
                }
            }))
        })
    </script>
    @endpush
</x-admin-layout>
