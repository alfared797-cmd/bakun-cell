<x-admin-layout title="Edit Sparepart">
    <!-- Header Section -->
    <div class="mb-8 flex justify-between items-end">
        <div class="flex flex-col">
            <h2 class="text-[28px] font-extrabold text-[#14325a] tracking-tight leading-tight">Edit Sparepart</h2>
            <p class="text-gray-500 mt-1.5 text-[15px] font-medium">Perbarui informasi sparepart: <span class="font-bold text-[#14325a]">{{ $sparepart->nama_sparepart }}</span></p>
        </div>
        <div>
            <a href="{{ route('admin.spareparts.index') }}" class="bg-white text-gray-600 border border-gray-200 px-5 py-2.5 rounded-xl font-bold hover:bg-gray-50 transition-all flex items-center shadow-sm">
                <i class="fa-solid fa-arrow-left mr-2"></i> Kembali
            </a>
        </div>
    </div>

    <!-- Info Banner -->
    <div class="bg-[#eff4f8] rounded-[20px] p-6 border border-blue-100 mb-8 flex flex-col md:flex-row md:items-center justify-between shadow-sm relative overflow-hidden">
        <div class="absolute left-0 top-0 bottom-0 w-1.5 bg-[#0f76cd]"></div>
        <div class="flex items-center pl-2">
            <div class="w-12 h-12 bg-white text-[#0f76cd] rounded-xl flex items-center justify-center text-xl mr-5 shadow-sm border border-blue-100">
                <i class="fa-solid fa-circle-info"></i>
            </div>
            <div>
                <h4 class="text-[15px] font-extrabold text-[#14325a]">{{ $sparepart->nama_sparepart }}</h4>
                <div class="mt-1 flex flex-wrap items-center text-[12px] text-gray-500 font-medium">
                    <span class="mr-4">Dibuat: <span class="font-bold text-gray-700">{{ $sparepart->created_at->format('d M Y, H:i') }}</span></span>
                    <span class="mr-4">Diperbarui: <span class="font-bold text-gray-700">{{ $sparepart->updated_at->format('d M Y, H:i') }}</span></span>
                    <span>Nilai Stok: <span class="font-extrabold text-[#14325a]">Rp {{ number_format($sparepart->harga_beli * $sparepart->stok, 0, ',', '.') }}</span></span>
                </div>
            </div>
        </div>
        <div class="mt-4 md:mt-0 flex items-center">
            @if($sparepart->stok < 5)
            <div class="bg-red-50 text-red-600 px-5 py-2 rounded-xl text-[13px] font-extrabold border border-red-200 flex items-center shadow-sm">
                Stok: {{ $sparepart->stok }} unit (Kritis)
            </div>
            @else
            <div class="bg-white text-orange-600 px-5 py-2 rounded-xl text-[13px] font-extrabold border border-orange-200 flex items-center shadow-sm whitespace-nowrap">
                Stok: {{ $sparepart->stok }} unit
            </div>
            @endif
        </div>
    </div>

    <!-- Form Section -->
    <form action="{{ route('admin.spareparts.update', $sparepart->id) }}" method="POST" enctype="multipart/form-data" 
          x-data="sparepartForm()" 
          class="pb-24">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Left Column -->
            <div class="lg:col-span-2 space-y-8">
                
                <!-- Basic Info Card -->
                <div class="bg-white rounded-[20px] p-8 border border-gray-100 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)]">
                    <div class="flex items-start mb-8">
                        <div class="w-10 h-10 bg-blue-50 text-[#0f76cd] rounded-xl flex items-center justify-center text-lg mr-4 border border-blue-100/50">
                            <i class="fa-regular fa-clipboard"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-extrabold text-[#14325a]">Informasi Dasar</h3>
                            <p class="text-[13px] text-gray-500 font-medium mt-1">Nama, deskripsi, dan jumlah stok</p>
                        </div>
                    </div>

                    <div class="space-y-6">
                        <div>
                            <label class="block text-[11px] font-extrabold text-[#14325a] uppercase tracking-widest mb-2">Nama Sparepart <span class="text-red-500">*</span></label>
                            <input type="text" name="nama_sparepart" value="{{ old('nama_sparepart', $sparepart->nama_sparepart) }}" required
                                   class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-[14px] font-medium text-gray-800 focus:bg-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all @error('nama_sparepart') border-red-500 focus:ring-red-500/20 focus:border-red-500 @enderror">
                            @error('nama_sparepart')
                                <p class="text-red-500 text-[12px] mt-1.5 font-medium"><i class="fa-solid fa-triangle-exclamation mr-1"></i>{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-[11px] font-extrabold text-[#14325a] uppercase tracking-widest mb-2">Deskripsi</label>
                            <textarea name="deskripsi" rows="4"
                                      class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-[14px] font-medium text-gray-800 focus:bg-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all resize-y min-h-[120px] @error('deskripsi') border-red-500 focus:ring-red-500/20 focus:border-red-500 @enderror">{{ old('deskripsi', $sparepart->deskripsi) }}</textarea>
                            @error('deskripsi')
                                <p class="text-red-500 text-[12px] mt-1.5 font-medium"><i class="fa-solid fa-triangle-exclamation mr-1"></i>{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-[11px] font-extrabold text-[#14325a] uppercase tracking-widest mb-2">Jumlah Stok <span class="text-red-500">*</span></label>
                                <div class="relative flex items-center">
                                    <input type="number" name="stok" value="{{ old('stok', $sparepart->stok) }}" required min="0" x-model="stokValue" @input="checkStokStatus"
                                           class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-[14px] font-medium text-gray-800 focus:bg-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all @error('stok') border-red-500 focus:ring-red-500/20 focus:border-red-500 @enderror">
                                    <div class="absolute right-3" x-show="stokStatus">
                                        <span class="px-2.5 py-1 rounded-md text-[10px] font-bold uppercase tracking-wider" :class="stokClass" x-text="stokStatus"></span>
                                    </div>
                                </div>
                                <p class="text-[12px] text-gray-400 mt-2 font-medium">Stok fisik saat ini.</p>
                                @error('stok')
                                    <p class="text-red-500 text-[12px] mt-1.5 font-medium"><i class="fa-solid fa-triangle-exclamation mr-1"></i>{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="block text-[11px] font-extrabold text-[#14325a] uppercase tracking-widest mb-2">Stok Indent</label>
                                <input type="number" name="stok_indent" value="{{ old('stok_indent', $sparepart->stok_indent) }}" min="0"
                                       class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-[14px] font-medium text-gray-800 focus:bg-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all @error('stok_indent') border-red-500 focus:ring-red-500/20 focus:border-red-500 @enderror">
                                <p class="text-[12px] text-gray-400 mt-2 font-medium">Stok dalam pemesanan.</p>
                                @error('stok_indent')
                                    <p class="text-red-500 text-[12px] mt-1.5 font-medium"><i class="fa-solid fa-triangle-exclamation mr-1"></i>{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column -->
            <div class="lg:col-span-1 space-y-8">
                
                <!-- Pricing Card -->
                <div class="bg-white rounded-[20px] p-8 border border-gray-100 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)]">
                    <div class="flex items-start mb-8">
                        <div class="w-10 h-10 bg-teal-50 text-teal-500 rounded-xl flex items-center justify-center text-lg mr-4 border border-teal-100/50">
                            <i class="fa-solid fa-money-bill-wave text-[15px]"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-extrabold text-[#14325a]">Harga & Margin</h3>
                            <p class="text-[13px] text-gray-500 font-medium mt-1">Harga beli, jual, dan kalkulasi profit</p>
                        </div>
                    </div>

                    <div class="space-y-6">
                        <div>
                            <label class="block text-[11px] font-extrabold text-[#14325a] uppercase tracking-widest mb-2">Harga Beli <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <span class="text-[#0f76cd] font-bold text-[14px]">Rp</span>
                                </div>
                                <input type="number" x-model="hargaBeli" @input="calculateMargin" name="harga_beli" value="{{ old('harga_beli', $sparepart->harga_beli) }}" required min="0" step="0.01"
                                       class="w-full pl-12 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-[14px] font-bold text-gray-800 focus:bg-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all @error('harga_beli') border-red-500 focus:ring-red-500/20 focus:border-red-500 @enderror">
                            </div>
                            @error('harga_beli')
                                <p class="text-red-500 text-[12px] mt-1.5 font-medium"><i class="fa-solid fa-triangle-exclamation mr-1"></i>{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-[11px] font-extrabold text-[#14325a] uppercase tracking-widest mb-2">Harga Jual <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <span class="text-[#0f76cd] font-bold text-[14px]">Rp</span>
                                </div>
                                <input type="number" x-model="hargaJual" @input="calculateMargin" name="harga_jual" value="{{ old('harga_jual', $sparepart->harga_jual) }}" required min="0" step="0.01"
                                       class="w-full pl-12 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-[14px] font-bold text-gray-800 focus:bg-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all @error('harga_jual') border-red-500 focus:ring-red-500/20 focus:border-red-500 @enderror">
                            </div>
                            @error('harga_jual')
                                <p class="text-red-500 text-[12px] mt-1.5 font-medium"><i class="fa-solid fa-triangle-exclamation mr-1"></i>{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Margin Calculation Display -->
                        <div class="bg-green-50/50 rounded-xl p-5 border border-green-100/80">
                            <label class="block text-[11px] font-extrabold text-[#14325a] uppercase tracking-widest mb-3">Kalkulasi Margin Profit</label>
                            <div class="flex justify-between items-end">
                                <div class="flex-1">
                                    <span class="text-[10px] text-gray-500 font-bold uppercase tracking-wider block mb-1">Margin</span>
                                    <span class="text-[20px] font-extrabold text-green-500" x-text="marginText">0%</span>
                                </div>
                                <div class="h-10 border-l border-green-200 mx-4"></div>
                                <div class="flex-1 text-right">
                                    <span class="text-[10px] text-gray-500 font-bold uppercase tracking-wider block mb-1">Keuntungan / Unit</span>
                                    <span class="text-[16px] font-extrabold text-green-600" x-text="profitText">Rp 0</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Image Card -->
                <div class="bg-white rounded-[20px] p-8 border border-gray-100 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)]">
                    <div class="flex items-start mb-6">
                        <div class="w-10 h-10 bg-indigo-50 text-indigo-500 rounded-xl flex items-center justify-center text-lg mr-4 border border-indigo-100/50">
                            <i class="fa-regular fa-image text-[15px]"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-extrabold text-[#14325a]">Foto Sparepart</h3>
                            <p class="text-[13px] text-gray-500 font-medium mt-1">Ganti foto atau biarkan tetap sama</p>
                        </div>
                    </div>

                    <div class="border-2 border-dashed border-gray-200 rounded-[16px] p-8 text-center hover:bg-gray-50 hover:border-blue-300 transition-colors cursor-pointer relative"
                         x-on:dragover.prevent="$el.classList.add('bg-blue-50', 'border-blue-400')"
                         x-on:dragleave.prevent="$el.classList.remove('bg-blue-50', 'border-blue-400')"
                         x-on:drop.prevent="$el.classList.remove('bg-blue-50', 'border-blue-400'); $refs.fileInput.files = $event.dataTransfer.files; previewImage()">
                        
                        <input type="file" name="image" id="image" x-ref="fileInput" @change="previewImage" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" accept="image/*">
                        
                        <div x-show="!imagePreview" class="pointer-events-none">
                            <div class="w-12 h-12 bg-blue-50 text-[#0f76cd] rounded-full mx-auto flex items-center justify-center mb-3 text-xl font-bold">
                                <i class="fa-solid fa-cloud-arrow-up"></i>
                            </div>
                            <span class="block text-[14px] font-extrabold text-[#14325a] mb-1">Klik atau seret foto ke sini</span>
                            <span class="block text-[12px] font-medium text-gray-400">JPG, PNG, GIF — maksimal 2MB</span>
                        </div>
                        
                        <div x-show="imagePreview" style="display: none;" class="pointer-events-none relative rounded-lg overflow-hidden flex items-center justify-center aspect-square bg-gray-100">
                            <img :src="imagePreview" class="object-cover w-full h-full max-h-[200px]" alt="Preview" />
                             <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 flex items-center justify-center transition-opacity">
                                <span class="text-white text-sm font-bold"><i class="fa-solid fa-pen mr-2"></i>Ganti Foto</span>
                            </div>
                        </div>
                    </div>
                    @error('image')
                        <p class="text-red-500 text-[12px] mt-2 font-medium"><i class="fa-solid fa-triangle-exclamation mr-1"></i>{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Sticky Footer Bar -->
        <div class="fixed bottom-0 left-0 md:left-64 right-0 bg-white border-t border-gray-100 px-8 py-5 flex items-center justify-between shadow-[0_-4px_20px_-4px_rgba(0,0,0,0.02)] z-30">
            <div class="text-[13px] text-gray-400 font-medium">
                <i class="fa-regular fa-circle-info mr-1.5"></i> Field bertanda <span class="text-red-500 mx-0.5">*</span> wajib diisi.
            </div>
            <div class="flex space-x-3">
                <a href="{{ route('admin.spareparts.index') }}" class="px-6 py-3.5 bg-gray-50 text-gray-600 font-bold rounded-xl hover:bg-gray-100 transition-colors border border-gray-200">
                    <i class="fa-solid fa-xmark mr-1.5"></i> Batal
                </a>
                <button type="submit" class="px-6 py-3.5 bg-[#0f76cd] text-white font-bold rounded-xl hover:bg-[#0c62ab] transition-all shadow-lg shadow-blue-500/30 flex items-center">
                    <i class="fa-solid fa-floppy-disk mr-2"></i> Simpan Perubahan
                </button>
            </div>
        </div>
    </form>

    <script>
        function sparepartForm() {
            return {
                hargaBeli: '{{ old('harga_beli', $sparepart->harga_beli) }}',
                hargaJual: '{{ old('harga_jual', $sparepart->harga_jual) }}',
                marginText: '0%',
                profitText: 'Rp 0',
                imagePreview: '{{ $sparepart->image_url ? Storage::url($sparepart->image_url) : '' }}',
                stokValue: '{{ old('stok', $sparepart->stok) }}',
                stokStatus: '',
                stokClass: '',
                
                checkStokStatus() {
                    const stok = parseInt(this.stokValue);
                    if (isNaN(stok)) {
                        this.stokStatus = '';
                    } else if (stok < 5) {
                        this.stokStatus = 'Kritis';
                        this.stokClass = 'bg-red-100 text-red-600 border border-red-200';
                    } else if (stok < 10) {
                        this.stokStatus = 'Sedikit';
                        this.stokClass = 'bg-orange-100 text-orange-600 border border-orange-200';
                    } else {
                        this.stokStatus = 'Aman';
                        this.stokClass = 'bg-green-100 text-green-600 border border-green-200';
                    }
                },
                
                calculateMargin() {
                    const beli = parseFloat(this.hargaBeli);
                    const jual = parseFloat(this.hargaJual);
                    
                    if (beli > 0 && jual > 0) {
                        const profit = jual - beli;
                        const margin = (profit / beli) * 100;
                        
                        this.marginText = margin.toFixed(1) + '%';
                        this.profitText = 'Rp ' + new Intl.NumberFormat('id-ID').format(profit);
                        
                        document.querySelector('[x-text="marginText"]').className = 
                            margin > 0 ? 'text-[20px] font-extrabold text-green-500' : 
                            (margin < 0 ? 'text-[20px] font-extrabold text-red-500' : 'text-[20px] font-extrabold text-[#0f76cd]');
                            
                        document.querySelector('[x-text="profitText"]').className = 
                            profit > 0 ? 'text-[16px] font-extrabold text-green-600' : 
                            (profit < 0 ? 'text-[16px] font-extrabold text-red-600' : 'text-[16px] font-extrabold text-gray-800');
                    } else {
                        this.marginText = '0%';
                        this.profitText = 'Rp 0';
                        document.querySelector('[x-text="marginText"]').className = 'text-[20px] font-extrabold text-[#0f76cd]';
                        document.querySelector('[x-text="profitText"]').className = 'text-[16px] font-extrabold text-gray-800';
                    }
                },
                
                previewImage(event) {
                    const file = event ? event.target.files[0] : this.$refs.fileInput.files[0];
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = (e) => {
                            this.imagePreview = e.target.result;
                        };
                        reader.readAsDataURL(file);
                    } else {
                        this.imagePreview = '{{ $sparepart->image_url ? Storage::url($sparepart->image_url) : '' }}';
                    }
                },
                
                init() {
                    if(this.hargaBeli && this.hargaJual) {
                        this.calculateMargin();
                    }
                    this.checkStokStatus();
                    
                    // Show existing image properly
                    if (this.imagePreview !== '') {
                        this.$refs.fileInput.removeAttribute('required');
                    }
                }
            }
        }
    </script>
</x-admin-layout>
