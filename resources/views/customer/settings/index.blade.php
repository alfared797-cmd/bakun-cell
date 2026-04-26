<x-customer-layout title="Profile Customer">
    <div class="mb-10">
        <h2 class="text-3xl font-bold text-[#14325a] mb-2">Profile Customer</h2>
        <p class="text-gray-500 font-medium">Kelola profil akun, keamanan, dan informasi sistem Anda.</p>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-2 gap-8 mb-8">
        <!-- Profile Customer Card -->
        <div class="bg-white rounded-[32px] shadow-sm border border-gray-100 overflow-hidden flex flex-col">
            <div class="p-8 border-b border-gray-50 flex items-center">
                <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center text-xl mr-4">
                    <i class="fa-solid fa-user"></i>
                </div>
                <div>
                    <h3 class="font-bold text-[#14325a]">Profile Customer</h3>
                    <p class="text-[11px] text-gray-400 font-bold uppercase tracking-widest leading-none mt-1">Nama, nomor telepon, dan info akun</p>
                </div>
            </div>
            
            <div class="p-8 flex-1 flex flex-col items-center">
                <div class="mb-8 text-center">
                    <div class="w-24 h-24 bg-gradient-to-br from-blue-600 to-blue-500 rounded-[32px] flex items-center justify-center text-white text-4xl font-black shadow-xl shadow-blue-500/20 mx-auto mb-4">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    <h4 class="text-xl font-black text-[#14325a] mb-1">{{ $user->name }}</h4>
                    <span class="inline-flex items-center bg-cyan-100 text-cyan-700 text-[10px] font-black px-3 py-1 rounded-full uppercase tracking-widest border border-cyan-200">
                        <i class="fa-solid fa-user-check mr-1.5"></i> Customer
                    </span>
                </div>

                <form action="{{ route('customer.settings.update-profile') }}" method="POST" class="w-full space-y-6">
                    @csrf
                    @method('PATCH')
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 px-1">
                            <i class="fa-solid fa-id-card text-blue-500 mr-1.5"></i> NAMA LENGKAP <span class="text-red-500 font-bold">*</span>
                        </label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                               class="w-full bg-gray-50 border-gray-50 rounded-2xl px-6 py-4 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all font-bold text-gray-700">
                    </div>

                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 px-1">
                            <i class="fa-solid fa-envelope text-blue-500 mr-1.5"></i> EMAIL TERDAFTAR
                        </label>
                        <input type="email" value="{{ $user->email }}" disabled
                               class="w-full bg-gray-50 border-gray-50 rounded-2xl px-6 py-4 font-bold text-gray-400 cursor-not-allowed">
                        <p class="text-[10px] text-gray-400 mt-2 px-1 italic">Email digunakan untuk login dan notifikasi.</p>
                    </div>

                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 px-1">
                            <i class="fa-solid fa-mobile-button text-blue-500 mr-1.5"></i> NOMOR WHATSAPP
                        </label>
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="Contoh: 0812..."
                               class="w-full bg-gray-50 border-gray-100 rounded-2xl px-6 py-4 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all font-bold text-gray-700">
                    </div>

                    <button type="submit" class="w-full bg-[#0f76cd] text-white py-5 rounded-2xl font-black text-sm uppercase tracking-widest hover:bg-[#0c62ab] hover:shadow-xl hover:shadow-blue-500/20 transition-all flex items-center justify-center">
                         Simpan Perubahan Profil
                    </button>
                </form>
            </div>
        </div>

        <!-- Ubah Password Card -->
        <div class="bg-white rounded-[32px] shadow-sm border border-gray-100 overflow-hidden flex flex-col">
            <div class="p-8 border-b border-gray-50 flex items-center">
                <div class="w-12 h-12 bg-orange-50 text-orange-600 rounded-2xl flex items-center justify-center text-xl mr-4">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <div>
                    <h3 class="font-bold text-[#14325a]">Keamanan Akun</h3>
                    <p class="text-[11px] text-gray-400 font-bold uppercase tracking-widest leading-none mt-1">Perbarui kata sandi Anda</p>
                </div>
            </div>

            <div class="p-8 space-y-8 flex-1">
                <div class="bg-orange-50/50 border border-orange-100 rounded-3xl p-6">
                    <h5 class="text-xs font-black text-orange-700 uppercase tracking-widest mb-4 flex items-center">
                        <i class="fa-solid fa-triangle-exclamation mr-2"></i> Keamanan Sangat Penting
                    </h5>
                    <p class="text-[11px] font-bold text-orange-800/60 leading-relaxed mb-4">Pastikan password Anda kuat dan tidak mudah ditebak oleh orang lain.</p>
                    <ul class="space-y-2">
                        <li class="flex items-center text-[11px] font-black text-orange-700">
                            <i class="fa-solid fa-check-circle mr-2 opacity-40"></i> Minimal 8 Karakter
                        </li>
                        <li class="flex items-center text-[11px] font-black text-orange-700">
                            <i class="fa-solid fa-check-circle mr-2 opacity-40"></i> Kombinasi Huruf & Angka
                        </li>
                    </ul>
                </div>

                <form action="{{ route('customer.settings.update-password') }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PATCH')
                    
                    <div x-data="{ show: false }">
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 px-1">PASSWORD SAAT INI</label>
                        <div class="relative">
                            <input :type="show ? 'text' : 'password'" name="current_password" required
                                   class="w-full bg-gray-50 border-gray-50 rounded-2xl px-6 py-4 focus:ring-4 focus:ring-blue-500/10 transition-all font-bold text-gray-700">
                            <button type="button" @click="show = !show" class="absolute right-6 top-1/2 -translate-y-1/2 text-gray-300">
                                <i class="fa-solid" :class="show ? 'fa-eye-slash' : 'fa-eye'"></i>
                            </button>
                        </div>
                    </div>

                    <div x-data="{ show: false }">
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 px-1">PASSWORD BARU</label>
                        <div class="relative">
                            <input :type="show ? 'text' : 'password'" name="password" required
                                   class="w-full bg-gray-50 border-gray-50 rounded-2xl px-6 py-4 focus:ring-4 focus:ring-blue-500/10 transition-all font-bold text-gray-700">
                            <button type="button" @click="show = !show" class="absolute right-6 top-1/2 -translate-y-1/2 text-gray-300">
                                <i class="fa-solid" :class="show ? 'fa-eye-slash' : 'fa-eye'"></i>
                            </button>
                        </div>
                    </div>

                    <div x-data="{ show: false }">
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 px-1">KONFIRMASI PASSWORD</label>
                        <div class="relative">
                            <input :type="show ? 'text' : 'password'" name="password_confirmation" required
                                   class="w-full bg-gray-50 border-gray-50 rounded-2xl px-6 py-4 focus:ring-4 focus:ring-blue-500/10 transition-all font-bold text-gray-700">
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-[#14325a] text-white py-5 rounded-2xl font-black text-sm uppercase tracking-widest hover:bg-black transition-all">
                        Update Password
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Informasi Akun -->
    <div class="bg-white rounded-[40px] shadow-sm border border-gray-100 p-10 md:p-14">
        <div class="flex items-center mb-10">
            <div class="w-14 h-14 bg-emerald-50 text-emerald-600 rounded-[22px] flex items-center justify-center text-2xl mr-6 shadow-inner">
                <i class="fa-solid fa-circle-info"></i>
            </div>
            <div>
                <h3 class="text-xl font-black text-[#14325a]">Detail Akun</h3>
                <p class="text-sm font-bold text-gray-400">Status pendaftaran dan histori akun</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
            <div class="space-y-8">
                <div class="flex flex-col">
                    <span class="text-[10px] font-black text-gray-300 uppercase tracking-[0.2em] mb-2">Member Sejak</span>
                    <span class="text-lg font-black text-[#14325a]">{{ $user->created_at->format('d M Y') }}</span>
                </div>
                <div class="flex flex-col">
                    <span class="text-[10px] font-black text-gray-300 uppercase tracking-[0.2em] mb-2">Total Servis Dilakukan</span>
                    <span class="text-lg font-black text-blue-600">{{ \App\Models\Service::where('customer_id', $user->id)->count() }} Transaksi</span>
                </div>
            </div>
            <div class="space-y-8">
                <div class="flex flex-col">
                    <span class="text-[10px] font-black text-gray-300 uppercase tracking-[0.2em] mb-2">Verifikasi Email</span>
                    <span class="inline-flex items-center text-emerald-500 font-black text-lg">
                        <i class="fa-solid fa-circle-check mr-2"></i> Terverifikasi
                    </span>
                </div>
                <div class="flex flex-col">
                    <span class="text-[10px] font-black text-gray-300 uppercase tracking-[0.2em] mb-2">Update Profil Terakhir</span>
                    <span class="text-lg font-black text-[#14325a]">{{ $user->updated_at->diffForHumans() }}</span>
                </div>
            </div>
        </div>
    </div>
</x-customer-layout>
