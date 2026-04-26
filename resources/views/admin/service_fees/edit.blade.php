<x-admin-layout title="Edit Biaya Jasa">
    <!-- Header Section -->
    <div class="mb-8 flex justify-between items-end">
        <div class="flex flex-col">
            <h2 class="text-[28px] font-extrabold text-[#14325a] tracking-tight leading-tight">Edit Biaya Jasa</h2>
            <p class="text-gray-500 mt-1.5 text-[15px] font-medium">Perbarui informasi tarif layanan: <span class="font-bold text-[#14325a]">{{ $serviceFee->nama_biaya }}</span></p>
        </div>
        <div>
            <a href="{{ route('admin.service_fees.index') }}" class="bg-white text-gray-600 border border-gray-200 px-5 py-2.5 rounded-xl font-bold hover:bg-gray-50 transition-all flex items-center shadow-sm">
                <i class="fa-solid fa-arrow-left mr-2"></i> Kembali
            </a>
        </div>
    </div>

    <!-- Form Section -->
    <form action="{{ route('admin.service_fees.update', $serviceFee->id) }}" method="POST" class="pb-24">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Basic Info Card -->
            <div class="bg-white rounded-[20px] p-8 border border-gray-100 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)]">
                <div class="flex items-start mb-8">
                    <div class="w-10 h-10 bg-blue-50 text-[#0f76cd] rounded-xl flex items-center justify-center text-lg mr-4 border border-blue-100/50">
                        <i class="fa-regular fa-clipboard"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-extrabold text-[#14325a]">Informasi Layanan</h3>
                        <p class="text-[13px] text-gray-500 font-medium mt-1">Nama layanan dan tarif jasa</p>
                    </div>
                </div>

                <div class="space-y-6">
                    <div>
                        <label class="block text-[11px] font-extrabold text-[#14325a] uppercase tracking-widest mb-2">Nama Layanan <span class="text-red-500">*</span></label>
                        <input type="text" name="nama_biaya" value="{{ old('nama_biaya', $serviceFee->nama_biaya) }}" required
                               class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-[14px] font-medium text-gray-800 focus:bg-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all @error('nama_biaya') border-red-500 focus:ring-red-500/20 focus:border-red-500 @enderror"
                               placeholder="Contoh: Pergantian LCD">
                        @error('nama_biaya')
                            <p class="text-red-500 text-[12px] mt-1.5 font-medium"><i class="fa-solid fa-triangle-exclamation mr-1"></i>{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-[11px] font-extrabold text-[#14325a] uppercase tracking-widest mb-2">Harga Jasa <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <span class="text-[#0f76cd] font-bold text-[14px]">Rp</span>
                            </div>
                            <input type="number" name="harga" value="{{ old('harga', $serviceFee->harga) }}" required min="0"
                                   class="w-full pl-12 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-[14px] font-bold text-gray-800 focus:bg-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all @error('harga') border-red-500 focus:ring-red-500/20 focus:border-red-500 @enderror"
                                   placeholder="0">
                        </div>
                        @error('harga')
                            <p class="text-red-500 text-[12px] mt-1.5 font-medium"><i class="fa-solid fa-triangle-exclamation mr-1"></i>{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Estimation Card -->
            <div class="bg-white rounded-[20px] p-8 border border-gray-100 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)]">
                <div class="flex items-start mb-8">
                    <div class="w-10 h-10 bg-teal-50 text-teal-500 rounded-xl flex items-center justify-center text-lg mr-4 border border-teal-100/50">
                        <i class="fa-regular fa-clock"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-extrabold text-[#14325a]">Estimasi Waktu</h3>
                        <p class="text-[13px] text-gray-500 font-medium mt-1">Waktu rata-rata pengerjaan</p>
                    </div>
                </div>

                <div class="space-y-6">
                    <div>
                        <label class="block text-[11px] font-extrabold text-[#14325a] uppercase tracking-widest mb-2">Estimasi (Menit) <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <input type="number" name="estimasi_waktu" value="{{ old('estimasi_waktu', $serviceFee->estimasi_waktu) }}" required min="1"
                                   class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-[14px] font-bold text-gray-800 focus:bg-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all @error('estimasi_waktu') border-red-500 focus:ring-red-500/20 focus:border-red-500 @enderror">
                            <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                                <span class="text-gray-400 font-bold text-[13px]">Menit</span>
                            </div>
                        </div>
                        @error('estimasi_waktu')
                            <p class="text-red-500 text-[12px] mt-1.5 font-medium"><i class="fa-solid fa-triangle-exclamation mr-1"></i>{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="bg-blue-50 rounded-xl p-5 border border-blue-100">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[11px] font-bold text-blue-500 uppercase tracking-widest">Metadata</span>
                            <span class="text-[10px] text-blue-400 font-medium">ID: #{{ $serviceFee->id }}</span>
                        </div>
                        <p class="text-[12px] text-blue-700/60 font-medium">
                            Terakhir diupdate: {{ $serviceFee->updated_at->format('d M Y, H:i') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sticky Footer Bar -->
        <div class="fixed bottom-0 left-0 md:left-64 right-0 bg-white border-t border-gray-100 px-8 py-5 flex items-center justify-between shadow-[0_-4px_20px_-4px_rgba(0,0,0,0.02)] z-30">
            <div class="text-[13px] text-gray-400 font-medium">
                Field bertanda <span class="text-red-500 mx-0.5">*</span> wajib diisi.
            </div>
            <div class="flex space-x-3">
                <a href="{{ route('admin.service_fees.index') }}" class="px-6 py-3.5 bg-gray-50 text-gray-600 font-bold rounded-xl hover:bg-gray-100 transition-colors border border-gray-200">
                    Batal
                </a>
                <button type="submit" class="px-6 py-3.5 bg-[#0f76cd] text-white font-bold rounded-xl hover:bg-[#0c62ab] transition-all shadow-lg shadow-blue-500/30 flex items-center">
                    <i class="fa-solid fa-floppy-disk mr-2"></i> Perbarui Biaya Jasa
                </button>
            </div>
        </div>
    </form>
</x-admin-layout>
