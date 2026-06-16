<x-admin-layout title="Tambah Servis Offline">
    <div class="max-w-4xl mx-auto">
        <div class="mb-8 flex items-center gap-3">
            <a href="{{ route('admin.services.index') }}" class="w-8 h-8 rounded-full bg-white border border-gray-200 flex items-center justify-center text-gray-500 hover:bg-gray-50 hover:text-[#0f76cd] transition-colors">
                <i class="fa-solid fa-arrow-left text-sm"></i>
            </a>
            <div>
                <h2 class="text-[24px] font-extrabold text-[#14325a] tracking-tight leading-tight">Tambah Servis Offline (Walk-in)</h2>
                <p class="text-gray-500 mt-1.5 text-[15px] font-medium">Registrasi perangkat customer yang datang langsung ke toko.</p>
            </div>
        </div>

        <div class="bg-white rounded-[32px] shadow-sm border border-gray-100 overflow-hidden relative">
            <div class="absolute top-0 right-0 w-32 h-32 bg-blue-50 rounded-bl-[100px] -z-10 opacity-50"></div>
            
            <form action="{{ route('admin.services.store_offline') }}" method="POST" class="p-8 space-y-8">
                @csrf

                <!-- Section: Customer Info -->
                <div class="space-y-6">
                    <div class="flex items-center space-x-4 mb-2">
                        <div class="w-10 h-10 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center font-black">01</div>
                        <h4 class="text-lg font-black text-[#14325a] uppercase tracking-wider">Data Pelanggan</h4>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 px-1">Nama Pelanggan <span class="text-red-500 font-bold">*</span></label>
                            <input type="text" name="customer_name" required placeholder="Contoh: Budi Santoso"
                                   class="w-full bg-gray-50 border-gray-100 rounded-2xl px-6 py-4 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all font-bold text-gray-700">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 px-1">No. Telepon / WhatsApp <span class="text-red-500 font-bold">*</span></label>
                            <input type="text" name="customer_phone" required placeholder="Contoh: 08123456789"
                                   class="w-full bg-gray-50 border-gray-100 rounded-2xl px-6 py-4 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all font-bold text-gray-700">
                            <p class="text-[10px] text-gray-400 mt-2 px-1 italic">Jika nomor belum terdaftar, sistem akan otomatis membuatkan akun baru dengan password default menggunakan nomor telepon ini.</p>
                        </div>
                    </div>
                </div>

                <hr class="border-gray-100">

                <!-- Section: Device & Complaint -->
                <div class="space-y-6">
                    <div class="flex items-center space-x-4 mb-2">
                        <div class="w-10 h-10 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center font-black">02</div>
                        <h4 class="text-lg font-black text-[#14325a] uppercase tracking-wider">Perangkat & Keluhan</h4>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 px-1">Tipe Perangkat / Model <span class="text-red-500 font-bold">*</span></label>
                            <input type="text" name="jenis_perangkat" required placeholder="Contoh: iPhone X / Samsung S20"
                                   class="w-full bg-gray-50 border-gray-100 rounded-2xl px-6 py-4 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all font-bold text-gray-700">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 px-1">Ditugaskan Kepada (Teknisi) <span class="text-red-500 font-bold">*</span></label>
                            <div class="relative">
                                <select name="teknisi_id" required class="w-full bg-gray-50 border border-gray-100 text-gray-800 text-sm rounded-2xl focus:ring-blue-500 focus:border-blue-500 block px-6 py-4 outline-none font-bold appearance-none">
                                    <option value="">-- Pilih Teknisi --</option>
                                    @foreach($teknisis as $teknisi)
                                        <option value="{{ $teknisi->id }}">
                                            {{ $teknisi->name }} (Antrean: {{ $teknisi->active_tasks_count }} Tugas Aktif)
                                        </option>
                                    @endforeach
                                </select>
                                <div class="absolute inset-y-0 right-0 flex items-center px-4 pointer-events-none">
                                    <i class="fa-solid fa-chevron-down text-gray-400 text-xs"></i>
                                </div>
                            </div>
                        </div>
                        <div class="col-span-2">
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 px-1">Deskripsi Kerusakan / Keluhan Utama <span class="text-red-500 font-bold">*</span></label>
                            <textarea name="keluhan_utama" rows="4" required placeholder="Jelaskan kondisi kerusakan perangkat..."
                                      class="w-full bg-gray-50 border-gray-100 rounded-3xl px-6 py-4 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all font-bold text-gray-700"></textarea>
                        </div>
                    </div>
                </div>

                <div class="pt-4 flex justify-end">
                    <button type="submit" class="bg-gradient-to-r from-blue-600 to-[#14325a] text-white py-4 px-8 rounded-2xl font-black text-sm uppercase tracking-widest hover:shadow-lg hover:shadow-blue-500/20 transition-all">
                        Simpan & Tugaskan Teknisi
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>
