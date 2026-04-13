<x-admin-layout title="Pengaturan">
    <!-- Header -->
    <div class="mb-8">
        <h2 class="text-[28px] font-extrabold text-[#14325a] tracking-tight leading-tight">Pengaturan</h2>
        <p class="text-gray-500 mt-1.5 text-[15px] font-medium">Kelola profil akun, keamanan, dan informasi sistem Anda.</p>
    </div>

    <!-- Alert Messages (Success) -->
    @if(session('success'))
        <div class="bg-green-50 text-green-700 px-5 py-4 rounded-[14px] border border-green-200 mb-8 font-bold flex items-center">
            <i class="fa-solid fa-circle-check mr-3 text-lg"></i> {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
        <!-- Pengaturan Profil Box -->
        <div class="bg-white rounded-[20px] p-8 border border-gray-100 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)]">
            <div class="flex items-center mb-8">
                <div class="w-12 h-12 rounded-xl bg-blue-50 text-[#0f76cd] flex items-center justify-center mr-4">
                    <i class="fa-regular fa-user text-xl"></i>
                </div>
                <div>
                    <h3 class="text-[17px] font-extrabold text-[#14325a]">Pengaturan Profil</h3>
                    <p class="text-[13px] text-gray-400 font-medium mt-0.5">Nama, nomor telepon, dan info akun</p>
                </div>
            </div>

            <!-- Avatar -->
            <div class="flex flex-col items-center justify-center mb-10 pb-8 border-b border-gray-50">
                <div class="w-20 h-20 bg-[#0f76cd] text-white text-3xl font-extrabold flex items-center justify-center rounded-[20px] shadow-lg shadow-blue-500/30 mb-4">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <h4 class="text-[18px] font-extrabold text-[#14325a]">{{ $user->name }}</h4>
                <div class="mt-2 bg-[#0f76cd] text-white px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-widest flex items-center shadow-sm">
                    <i class="fa-solid fa-shield-halved mr-1.5 opacity-80"></i> Admin
                </div>
            </div>

            <!-- Form -->
            <form action="{{ route('admin.settings.profile') }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="mb-5">
                    <label for="name" class="block text-[12px] font-extrabold text-[#14325a] mb-2 uppercase tracking-wide flex items-center">
                        <i class="fa-regular fa-user text-[#0f76cd] mr-2"></i> Nama Pengguna <span class="text-red-500 ml-1">*</span>
                    </label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required
                        class="w-full px-4 py-3.5 bg-gray-50 border border-gray-200 rounded-xl text-[14px] font-bold text-gray-800 focus:bg-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none">
                    @error('name')
                        <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-5">
                    <label class="block text-[12px] font-extrabold text-[#14325a] mb-2 uppercase tracking-wide flex items-center">
                        <i class="fa-regular fa-envelope text-[#0f76cd] mr-2"></i> Email
                    </label>
                    <input type="email" value="{{ $user->email }}" disabled
                        class="w-full px-4 py-3.5 bg-gray-100 border border-gray-200 rounded-xl text-[14px] font-bold text-gray-500 cursor-not-allowed">
                    <p class="text-[11px] text-gray-400 mt-2 font-medium">Email tidak dapat diubah.</p>
                </div>

                <div class="mb-8">
                    <label for="phone" class="block text-[12px] font-extrabold text-[#14325a] mb-2 uppercase tracking-wide flex items-center">
                        <i class="fa-solid fa-phone text-[#0f76cd] mr-2"></i> No. Telepon
                    </label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone', $user->phone ?? '') }}"
                        class="w-full px-4 py-3.5 bg-gray-50 border border-gray-200 rounded-xl text-[14px] font-bold text-gray-800 focus:bg-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none"
                        placeholder="Masukkan nomor telepon aktif">
                    @error('phone')
                        <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="w-full bg-[#0f76cd] text-white px-6 py-4 rounded-xl font-bold hover:bg-[#0c62ab] transition-all shadow-lg shadow-blue-500/30 flex items-center justify-center text-[14px]">
                    <i class="fa-regular fa-floppy-disk mr-2 text-lg"></i> Simpan Perubahan Profil
                </button>
            </form>
        </div>

        <!-- Ubah Password Box -->
        <div class="bg-white rounded-[20px] p-8 border border-gray-100 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] h-fit">
            <div class="flex items-center mb-8">
                <div class="w-12 h-12 rounded-xl bg-[#ebfbf8] text-[#0bc0a3] flex items-center justify-center mr-4">
                    <i class="fa-solid fa-lock text-xl"></i>
                </div>
                <div>
                    <h3 class="text-[17px] font-extrabold text-[#14325a]">Ubah Password</h3>
                    <p class="text-[13px] text-gray-400 font-medium mt-0.5">Perbarui keamanan akun Anda</p>
                </div>
            </div>

            <!-- Password Info Box -->
            <div class="bg-[#f0fcf9] border border-[#baf3e9] rounded-xl p-5 mb-8">
                <h4 class="text-[13px] font-extrabold text-[#0bc0a3] mb-3 flex items-center">
                    <i class="fa-regular fa-circle-check mr-2"></i> Saran Password yang Kuat
                </h4>
                <ul class="space-y-2 text-[12px] font-medium text-gray-500">
                    <li class="flex items-center"><i class="fa-solid fa-circle text-[#0bc0a3] text-[6px] mr-3"></i> Minimal 8 karakter</li>
                    <li class="flex items-center"><i class="fa-solid fa-circle text-[#0bc0a3] text-[6px] mr-3"></i> Mengandung huruf besar (A-Z)</li>
                    <li class="flex items-center"><i class="fa-solid fa-circle text-[#0bc0a3] text-[6px] mr-3"></i> Mengandung huruf kecil (a-z)</li>
                    <li class="flex items-center"><i class="fa-solid fa-circle text-[#0bc0a3] text-[6px] mr-3"></i> Mengandung angka (0-9)</li>
                    <li class="flex items-center"><i class="fa-solid fa-circle text-[#0bc0a3] text-[6px] mr-3"></i> Mengandung simbol (!@#$%^&*)</li>
                </ul>
            </div>

            <form action="{{ route('admin.settings.password') }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="mb-5" x-data="{ show: false }">
                    <label for="current_password" class="block text-[12px] font-extrabold text-[#14325a] mb-2 uppercase tracking-wide flex items-center">
                        <i class="fa-solid fa-key text-[#0f76cd] mr-2"></i> Password Saat Ini <span class="text-red-500 ml-1">*</span>
                    </label>
                    <div class="relative">
                        <input :type="show ? 'text' : 'password'" id="current_password" name="current_password" required
                            class="w-full px-4 py-3.5 bg-gray-50 border border-gray-200 rounded-xl text-[14px] font-bold text-gray-800 focus:bg-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none"
                            placeholder="Masukkan password saat ini">
                        <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400 hover:text-gray-600 focus:outline-none">
                            <i class="fa-regular fa-eye" x-show="!show"></i>
                            <i class="fa-regular fa-eye-slash" x-show="show" x-cloak></i>
                        </button>
                    </div>
                    @error('current_password', 'updatePassword')
                        <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-5" x-data="{ show: false }">
                    <label for="password" class="block text-[12px] font-extrabold text-[#14325a] mb-2 uppercase tracking-wide flex items-center">
                        <i class="fa-solid fa-lock text-[#0f76cd] mr-2"></i> Password Baru <span class="text-red-500 ml-1">*</span>
                    </label>
                    <div class="relative">
                        <input :type="show ? 'text' : 'password'" id="password" name="password" required
                            class="w-full px-4 py-3.5 bg-gray-50 border border-gray-200 rounded-xl text-[14px] font-bold text-gray-800 focus:bg-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none"
                            placeholder="Masukkan password baru">
                        <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400 hover:text-gray-600 focus:outline-none">
                            <i class="fa-regular fa-eye" x-show="!show"></i>
                            <i class="fa-regular fa-eye-slash" x-show="show" x-cloak></i>
                        </button>
                    </div>
                    @error('password', 'updatePassword')
                        <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-8" x-data="{ show: false }">
                    <label for="password_confirmation" class="block text-[12px] font-extrabold text-[#14325a] mb-2 uppercase tracking-wide flex items-center">
                        <i class="fa-regular fa-circle-check text-[#0f76cd] mr-2"></i> Konfirmasi Password Baru <span class="text-red-500 ml-1">*</span>
                    </label>
                    <div class="relative">
                        <input :type="show ? 'text' : 'password'" id="password_confirmation" name="password_confirmation" required
                            class="w-full px-4 py-3.5 bg-gray-50 border border-gray-200 rounded-xl text-[14px] font-bold text-gray-800 focus:bg-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none"
                            placeholder="Ulangi password baru">
                        <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400 hover:text-gray-600 focus:outline-none">
                            <i class="fa-regular fa-eye" x-show="!show"></i>
                            <i class="fa-regular fa-eye-slash" x-show="show" x-cloak></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="w-full bg-[#0bc0a3] text-white px-6 py-4 rounded-xl font-bold hover:bg-[#0aa68d] transition-all shadow-lg shadow-[#0bc0a3]/30 flex items-center justify-center text-[14px]">
                    <i class="fa-solid fa-lock mr-2 text-lg"></i> Ubah Password
                </button>
            </form>
        </div>
    </div>

    <!-- Informasi Akun -->
    <div class="bg-white rounded-[20px] p-8 border border-gray-100 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)]">
        <div class="flex items-center mb-6 pb-6 border-b border-gray-50">
            <div class="w-12 h-12 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center mr-4">
                <i class="fa-solid fa-circle-info text-xl"></i>
            </div>
            <div>
                <h3 class="text-[17px] font-extrabold text-[#14325a]">Informasi Akun</h3>
                <p class="text-[13px] text-gray-400 font-medium mt-0.5">Detail akun dan histori akses</p>
            </div>
        </div>

        <div class="divide-y divide-gray-50 text-[14px]">
            <div class="py-4 flex justify-between items-center hover:bg-gray-50/50 px-2 rounded-lg transition-colors">
                <span class="text-gray-500 font-medium">Nama Pengguna</span>
                <span class="font-bold text-[#14325a]">{{ $user->name }}</span>
            </div>
            <div class="py-4 flex justify-between items-center hover:bg-gray-50/50 px-2 rounded-lg transition-colors">
                <span class="text-gray-500 font-medium">Email</span>
                <span class="font-bold text-gray-800 tracking-wide">{{ $user->email }}</span>
            </div>
            <div class="py-4 flex justify-between items-center hover:bg-gray-50/50 px-2 rounded-lg transition-colors">
                <span class="text-gray-500 font-medium">Role</span>
                <span class="bg-[#0f76cd] text-white px-3 py-1 rounded-full text-[11px] font-bold uppercase flex items-center shadow-sm">
                    <i class="fa-regular fa-circle-check mr-1.5"></i> {{ ucfirst($user->role ?? 'Admin') }}
                </span>
            </div>
            <div class="py-4 flex justify-between items-center hover:bg-gray-50/50 px-2 rounded-lg transition-colors">
                <span class="text-gray-500 font-medium">Bergabung Sejak</span>
                <span class="font-bold text-[#14325a]">{{ $user->created_at->translatedFormat('d F Y, H:i') }}</span>
            </div>
            <div class="py-4 flex justify-between items-center hover:bg-gray-50/50 px-2 rounded-lg transition-colors">
                <span class="text-gray-500 font-medium">Update Terakhir</span>
                <span class="font-bold text-[#14325a]">{{ $user->updated_at->translatedFormat('d F Y, H:i') }}</span>
            </div>
        </div>
    </div>
</x-admin-layout>
