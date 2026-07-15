<x-admin-layout title="Edit Kurir">
    <div class="mb-8 flex flex-col">
        <div class="flex items-center space-x-3 mb-2">
            <a href="{{ route('admin.users.index', ['role' => 'kurir']) }}" class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center text-gray-500 hover:bg-gray-200 transition-colors">
                <i class="fa-solid fa-arrow-left"></i>
            </a>
            <h2 class="text-[28px] font-extrabold text-[#14325a] tracking-tight leading-tight">Edit Kurir</h2>
        </div>
        <p class="text-gray-500 mt-1.5 text-[15px] font-medium ml-11">Perbarui informasi akun kurir.</p>
    </div>

    <div class="bg-white rounded-[20px] p-8 border border-gray-100 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] max-w-3xl">
        <div class="flex items-center gap-3 mb-6 pb-5 border-b border-gray-100">
            <div class="w-12 h-12 bg-orange-500 text-white rounded-xl flex items-center justify-center text-2xl font-extrabold shadow-sm">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div>
                <p class="font-extrabold text-[#14325a] text-[16px]">{{ $user->name }}</p>
                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[11px] font-bold bg-orange-50 text-orange-600 border border-orange-100 mt-1">
                    <i class="fa-solid fa-truck mr-1.5 text-[10px]"></i> Kurir
                </span>
            </div>
        </div>

        @if(session('success'))
        <div class="mb-6 bg-green-50 text-green-700 px-5 py-4 rounded-2xl border border-green-100 flex items-center">
            <i class="fa-solid fa-circle-check text-green-500 mr-3"></i>
            <span class="font-medium text-[14px]">{{ session('success') }}</span>
        </div>
        @endif

        <form action="{{ route('admin.users.kurir.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')

            <!-- Name -->
            <div class="mb-6">
                <label for="name" class="block text-[13px] font-bold text-gray-700 mb-2">Nama Lengkap <span class="text-red-500">*</span></label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <i class="fa-solid fa-user text-gray-400"></i>
                    </div>
                    <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" class="pl-11 w-full bg-gray-50 border border-gray-200 text-gray-800 text-[14px] rounded-xl focus:ring-orange-400 focus:border-orange-400 block p-3 transition-colors @error('name') border-red-500 @enderror" required>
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
                    <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" class="pl-11 w-full bg-gray-50 border border-gray-200 text-gray-800 text-[14px] rounded-xl focus:ring-orange-400 focus:border-orange-400 block p-3 transition-colors @error('email') border-red-500 @enderror" required>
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
                    <input type="number" name="phone" id="phone" value="{{ old('phone', $user->phone) }}" class="pl-11 w-full bg-gray-50 border border-gray-200 text-gray-800 text-[14px] rounded-xl focus:ring-orange-400 focus:border-orange-400 block p-3 transition-colors @error('phone') border-red-500 @enderror" placeholder="Contoh: 08123456789">
                </div>
                @error('phone')
                    <p class="mt-2 text-[12px] text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div class="p-4 bg-amber-50 rounded-xl border border-amber-100 mb-6">
                <p class="text-[12px] font-bold text-amber-700"><i class="fa-solid fa-circle-info mr-2"></i>Kosongkan field password di bawah jika tidak ingin mengubah password.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <!-- Password -->
                <div>
                    <label for="password" class="block text-[13px] font-bold text-gray-700 mb-2">Password Baru</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fa-solid fa-lock text-gray-400"></i>
                        </div>
                        <input type="password" name="password" id="password" class="pl-11 w-full bg-gray-50 border border-gray-200 text-gray-800 text-[14px] rounded-xl focus:ring-orange-400 focus:border-orange-400 block p-3 transition-colors @error('password') border-red-500 @enderror" placeholder="Minimal 8 karakter">
                    </div>
                    @error('password')
                        <p class="mt-2 text-[12px] text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password Confirmation -->
                <div>
                    <label for="password_confirmation" class="block text-[13px] font-bold text-gray-700 mb-2">Konfirmasi Password Baru</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fa-solid fa-lock text-gray-400"></i>
                        </div>
                        <input type="password" name="password_confirmation" id="password_confirmation" class="pl-11 w-full bg-gray-50 border border-gray-200 text-gray-800 text-[14px] rounded-xl focus:ring-orange-400 focus:border-orange-400 block p-3 transition-colors" placeholder="Ulangi password baru">
                    </div>
                </div>
            </div>

            <div class="flex items-center space-x-4 pt-4 border-t border-gray-100">
                <button type="submit" class="px-6 py-3 bg-orange-500 text-white font-bold rounded-xl hover:bg-orange-600 transition-colors shadow-lg shadow-orange-500/30">
                    <i class="fa-regular fa-save mr-2"></i> Simpan Perubahan
                </button>
                <a href="{{ route('admin.users.index', ['role' => 'kurir']) }}" class="px-6 py-3 bg-gray-50 text-gray-600 font-bold rounded-xl hover:bg-gray-100 border border-gray-200 transition-colors">
                    Batal
                </a>
            </div>
        </form>
    </div>
</x-admin-layout>
