<x-admin-layout title="Tambah Kurir">
    <div class="mb-8 flex flex-col">
        <div class="flex items-center space-x-3 mb-2">
            <a href="{{ route('admin.users.index', ['role' => 'kurir']) }}" class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center text-gray-500 hover:bg-gray-200 transition-colors">
                <i class="fa-solid fa-arrow-left"></i>
            </a>
            <h2 class="text-[28px] font-extrabold text-[#14325a] tracking-tight leading-tight">Tambah Kurir</h2>
        </div>
        <p class="text-gray-500 mt-1.5 text-[15px] font-medium ml-11">Buat akun baru untuk role kurir pengiriman.</p>
    </div>

    <div class="bg-white rounded-[20px] p-8 border border-gray-100 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] max-w-3xl">
        <div class="flex items-center gap-3 mb-6 pb-5 border-b border-gray-100">
            <div class="w-10 h-10 bg-orange-50 text-orange-500 rounded-xl flex items-center justify-center text-lg border border-orange-100">
                <i class="fa-solid fa-truck"></i>
            </div>
            <div>
                <p class="font-extrabold text-[#14325a] text-[15px]">Informasi Akun Kurir</p>
                <p class="text-[12px] text-gray-400 font-medium">Kurir dapat login ke aplikasi mobile dengan akun ini.</p>
            </div>
        </div>

        <form action="{{ route('admin.users.kurir.store') }}" method="POST">
            @csrf

            <!-- Name -->
            <div class="mb-6">
                <label for="name" class="block text-[13px] font-bold text-gray-700 mb-2">Nama Lengkap <span class="text-red-500">*</span></label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <i class="fa-solid fa-user text-gray-400"></i>
                    </div>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" class="pl-11 w-full bg-gray-50 border border-gray-200 text-gray-800 text-[14px] rounded-xl focus:ring-orange-400 focus:border-orange-400 block p-3 transition-colors @error('name') border-red-500 @enderror" placeholder="Masukkan nama lengkap kurir" required>
                </div>
                @error('name')
                    <p class="mt-2 text-[12px] text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <!-- Email -->
            <div class="mb-6">
                <label for="email" class="block text-[13px] font-bold text-gray-700 mb-2">Email <span class="text-red-500">*</span></label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <i class="fa-solid fa-envelope text-gray-400"></i>
                    </div>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" class="pl-11 w-full bg-gray-50 border border-gray-200 text-gray-800 text-[14px] rounded-xl focus:ring-orange-400 focus:border-orange-400 block p-3 transition-colors @error('email') border-red-500 @enderror" placeholder="email@contoh.com" required>
                </div>
                @error('email')
                    <p class="mt-2 text-[12px] text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <!-- Phone -->
            <div class="mb-6">
                <label for="phone" class="block text-[13px] font-bold text-gray-700 mb-2">Nomor Telepon (WhatsApp)</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <i class="fa-solid fa-phone text-gray-400"></i>
                    </div>
                    <input type="number" name="phone" id="phone" value="{{ old('phone') }}" class="pl-11 w-full bg-gray-50 border border-gray-200 text-gray-800 text-[14px] rounded-xl focus:ring-orange-400 focus:border-orange-400 block p-3 transition-colors @error('phone') border-red-500 @enderror" placeholder="Contoh: 08123456789">
                </div>
                @error('phone')
                    <p class="mt-2 text-[12px] text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <!-- Password -->
                <div>
                    <label for="password" class="block text-[13px] font-bold text-gray-700 mb-2">Password <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fa-solid fa-lock text-gray-400"></i>
                        </div>
                        <input type="password" name="password" id="password" class="pl-11 w-full bg-gray-50 border border-gray-200 text-gray-800 text-[14px] rounded-xl focus:ring-orange-400 focus:border-orange-400 block p-3 transition-colors @error('password') border-red-500 @enderror" placeholder="Minimal 8 karakter" required>
                    </div>
                    @error('password')
                        <p class="mt-2 text-[12px] text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password Confirmation -->
                <div>
                    <label for="password_confirmation" class="block text-[13px] font-bold text-gray-700 mb-2">Konfirmasi Password <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fa-solid fa-lock text-gray-400"></i>
                        </div>
                        <input type="password" name="password_confirmation" id="password_confirmation" class="pl-11 w-full bg-gray-50 border border-gray-200 text-gray-800 text-[14px] rounded-xl focus:ring-orange-400 focus:border-orange-400 block p-3 transition-colors" placeholder="Ulangi password" required>
                    </div>
                </div>
            </div>

            <div class="flex items-center space-x-4 pt-4 border-t border-gray-100">
                <button type="submit" class="px-6 py-3 bg-orange-500 text-white font-bold rounded-xl hover:bg-orange-600 transition-colors shadow-lg shadow-orange-500/30">
                    <i class="fa-regular fa-save mr-2"></i> Simpan Kurir
                </button>
                <a href="{{ route('admin.users.index', ['role' => 'kurir']) }}" class="px-6 py-3 bg-gray-50 text-gray-600 font-bold rounded-xl hover:bg-gray-100 border border-gray-200 transition-colors">
                    Batal
                </a>
            </div>
        </form>
    </div>
</x-admin-layout>
