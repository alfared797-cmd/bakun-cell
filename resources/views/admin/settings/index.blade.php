<x-admin-layout title="Pengaturan">
    <div class="mb-10">
        <h2 class="text-3xl font-bold text-[#14325a] mb-2">Pengaturan</h2>
        <p class="text-gray-500 font-medium">Kelola profil akun, keamanan, dan informasi sistem Anda.</p>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-2 gap-8 mb-8">
        <!-- Pengaturan Profil Card -->
        <div class="bg-white rounded-[32px] shadow-sm border border-gray-100 overflow-hidden flex flex-col">
            <div class="p-8 border-b border-gray-50 flex items-center">
                <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center text-xl mr-4">
                    <i class="fa-solid fa-user-gear"></i>
                </div>
                <div>
                    <h3 class="font-bold text-[#14325a]">Pengaturan Profil</h3>
                    <p class="text-[11px] text-gray-400 font-bold uppercase tracking-widest leading-none mt-1">Nama, nomor telepon, dan info akun</p>
                </div>
            </div>
            
            <div class="p-8 flex-1 flex flex-col items-center">
                <div class="mb-8 text-center">
                    <div class="w-24 h-24 bg-[#0f76cd] rounded-[32px] flex items-center justify-center text-white text-4xl font-black shadow-xl shadow-blue-500/20 mx-auto mb-4">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    <h4 class="text-xl font-black text-[#14325a] mb-1">{{ $user->name }}</h4>
                    <span class="inline-flex items-center bg-blue-600 text-white text-[10px] font-black px-3 py-1 rounded-full uppercase tracking-widest ring-4 ring-blue-50">
                        <i class="fa-solid fa-shield-check mr-1.5"></i> Admin
                    </span>
                </div>

                <form action="{{ route('admin.settings.update-profile') }}" method="POST" class="w-full space-y-6">
                    @csrf
                    @method('PATCH')
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 px-1">
                            <i class="fa-solid fa-user text-blue-500 mr-1.5"></i> NAMA PENGGUNA <span class="text-red-500 font-bold">*</span>
                        </label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                               class="w-full bg-gray-50 border-gray-50 rounded-2xl px-6 py-4 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all font-bold text-gray-700">
                    </div>

                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 px-1">
                            <i class="fa-solid fa-envelope text-blue-500 mr-1.5"></i> EMAIL
                        </label>
                        <input type="email" value="{{ $user->email }}" disabled
                               class="w-full bg-gray-50 border-gray-50 rounded-2xl px-6 py-4 font-bold text-gray-400 cursor-not-allowed">
                        <p class="text-[10px] text-gray-400 mt-2 px-1 italic">Email tidak dapat diubah.</p>
                    </div>

                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 px-1">
                            <i class="fa-solid fa-phone text-blue-500 mr-1.5"></i> NO. TELEPON
                        </label>
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                               class="w-full bg-gray-50 border-gray-100 rounded-2xl px-6 py-4 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all font-bold text-gray-700">
                    </div>

                    <button type="submit" class="w-full bg-[#0f76cd] text-white py-5 rounded-2xl font-black text-sm uppercase tracking-widest hover:bg-[#0c62ab] hover:shadow-xl hover:shadow-blue-500/20 transition-all flex items-center justify-center">
                        <i class="fa-solid fa-floppy-disk mr-2"></i> Simpan Perubahan Profil
                    </button>
                </form>
            </div>
        </div>

        <!-- Ubah Password Card -->
        <div class="bg-white rounded-[32px] shadow-sm border border-gray-100 overflow-hidden flex flex-col">
            <div class="p-8 border-b border-gray-50 flex items-center">
                <div class="w-12 h-12 bg-cyan-50 text-cyan-600 rounded-2xl flex items-center justify-center text-xl mr-4">
                    <i class="fa-solid fa-lock"></i>
                </div>
                <div>
                    <h3 class="font-bold text-[#14325a]">Ubah Password</h3>
                    <p class="text-[11px] text-gray-400 font-bold uppercase tracking-widest leading-none mt-1">Perbarui keamanan akun Anda</p>
                </div>
            </div>

            <div class="p-8 space-y-8 flex-1">
                <!-- Advice Box -->
                <div class="bg-blue-50 border border-blue-100/50 rounded-3xl p-6">
                    <h5 class="text-xs font-black text-blue-700 uppercase tracking-widest mb-4 flex items-center">
                        <i class="fa-solid fa-circle-info mr-2"></i> Saran Password yang Kuat
                    </h5>
                    <ul class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-3">
                        <li class="flex items-center text-[11px] font-bold text-blue-600/80">
                            <i class="fa-solid fa-circle-check text-emerald-500 mr-2 opacity-50"></i> Minimal 8 karakter
                        </li>
                        <li class="flex items-center text-[11px] font-bold text-blue-600/80">
                            <i class="fa-solid fa-circle-check text-emerald-500 mr-2 opacity-50"></i> Mengandung simbol (!@#$%)
                        </li>
                        <li class="flex items-center text-[11px] font-bold text-blue-600/80">
                            <i class="fa-solid fa-circle-check text-emerald-500 mr-2 opacity-50"></i> Huruf Besar (A-Z)
                        </li>
                        <li class="flex items-center text-[11px] font-bold text-blue-600/80">
                            <i class="fa-solid fa-circle-check text-emerald-500 mr-2 opacity-50"></i> Angka (0-9)
                        </li>
                    </ul>
                </div>

                <form action="{{ route('admin.settings.update-password') }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PATCH')
                    
                    <div x-data="{ show: false }">
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 px-1">
                            <i class="fa-solid fa-key text-blue-500 mr-1.5"></i> PASSWORD SAAT INI <span class="text-red-500 font-bold">*</span>
                        </label>
                        <div class="relative">
                            <input :type="show ? 'text' : 'password'" name="current_password" required
                                   class="w-full bg-gray-50 border-gray-50 rounded-2xl px-6 py-4 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all font-bold text-gray-700">
                            <button type="button" @click="show = !show" class="absolute right-6 top-1/2 -translate-y-1/2 text-gray-300 hover:text-blue-500 transition-colors">
                                <i class="fa-solid" :class="show ? 'fa-eye-slash' : 'fa-eye'"></i>
                            </button>
                        </div>
                        @error('current_password', 'updatePassword') <p class="text-red-500 text-[10px] font-bold mt-2 px-1">{{ $message }}</p> @enderror
                    </div>

                    <div x-data="{ show: false }">
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 px-1">
                            <i class="fa-solid fa-lock-open text-blue-500 mr-1.5"></i> PASSWORD BARU <span class="text-red-500 font-bold">*</span>
                        </label>
                        <div class="relative">
                            <input :type="show ? 'text' : 'password'" name="password" required
                                   class="w-full bg-gray-50 border-gray-50 rounded-2xl px-6 py-4 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all font-bold text-gray-700">
                            <button type="button" @click="show = !show" class="absolute right-6 top-1/2 -translate-y-1/2 text-gray-300 hover:text-blue-500 transition-colors">
                                <i class="fa-solid" :class="show ? 'fa-eye-slash' : 'fa-eye'"></i>
                            </button>
                        </div>
                        @error('password', 'updatePassword') <p class="text-red-500 text-[10px] font-bold mt-2 px-1">{{ $message }}</p> @enderror
                    </div>

                    <div x-data="{ show: false }">
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 px-1">
                            <i class="fa-solid fa-shield-check text-blue-500 mr-1.5"></i> KONFIRMASI PASSWORD BARU <span class="text-red-500 font-bold">*</span>
                        </label>
                        <div class="relative">
                            <input :type="show ? 'text' : 'password'" name="password_confirmation" required
                                   class="w-full bg-gray-50 border-gray-50 rounded-2xl px-6 py-4 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all font-bold text-gray-700">
                            <button type="button" @click="show = !show" class="absolute right-6 top-1/2 -translate-y-1/2 text-gray-300 hover:text-blue-500 transition-colors">
                                <i class="fa-solid" :class="show ? 'fa-eye-slash' : 'fa-eye'"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-cyan-600 text-white py-5 rounded-2xl font-black text-sm uppercase tracking-widest hover:bg-cyan-700 hover:shadow-xl hover:shadow-cyan-500/20 transition-all flex items-center justify-center">
                        <i class="fa-solid fa-shield-halved mr-2"></i> Ubah Password Sekarang
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Pengaturan Toko Card -->
    <div class="bg-white rounded-[32px] shadow-sm border border-gray-100 overflow-hidden mb-8">
        <div class="p-8 border-b border-gray-50 flex items-center">
            <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center text-xl mr-4">
                <i class="fa-solid fa-store"></i>
            </div>
            <div>
                <h3 class="font-bold text-[#14325a]">Pengaturan Toko</h3>
                <p class="text-[11px] text-gray-400 font-bold uppercase tracking-widest leading-none mt-1">Koordinat lokasi toko dan biaya cek awal</p>
            </div>
        </div>
        <div class="p-8">
            <form action="{{ route('admin.settings.update-shop') }}" method="POST" class="space-y-6">
                @csrf
                @method('PATCH')
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 px-1">
                            <i class="fa-solid fa-map-pin text-emerald-500 mr-1.5"></i> LATITUDE TOKO <span class="text-red-500 font-bold">*</span>
                        </label>
                        <input type="text" name="shop_latitude" value="{{ old('shop_latitude', $shopLat) }}" required
                               class="w-full bg-gray-50 border-gray-100 rounded-2xl px-6 py-4 focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 transition-all font-bold text-gray-700">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 px-1">
                            <i class="fa-solid fa-map-pin text-emerald-500 mr-1.5"></i> LONGITUDE TOKO <span class="text-red-500 font-bold">*</span>
                        </label>
                        <input type="text" name="shop_longitude" value="{{ old('shop_longitude', $shopLng) }}" required
                               class="w-full bg-gray-50 border-gray-100 rounded-2xl px-6 py-4 focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 transition-all font-bold text-gray-700">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 px-1">
                            <i class="fa-solid fa-money-bill-wave text-emerald-500 mr-1.5"></i> BIAYA CEK AWAL (RP) <span class="text-red-500 font-bold">*</span>
                        </label>
                        <input type="number" name="default_biaya_cek_awal" value="{{ old('default_biaya_cek_awal', $defaultBiayaCek) }}" required
                               class="w-full bg-gray-50 border-gray-100 rounded-2xl px-6 py-4 focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 transition-all font-bold text-gray-700">
                    </div>
                </div>
                
                <div class="border-t border-gray-50 my-6 pt-6">
                    <h4 class="text-xs font-black text-[#14325a] uppercase tracking-widest mb-4 flex items-center">
                        <i class="fa-solid fa-credit-card text-emerald-500 mr-2"></i> Rekening & Metode Pembayaran Toko
                    </h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 px-1">
                                Bank BRI Norek
                            </label>
                            <input type="text" name="bank_bri_norek" value="{{ old('bank_bri_norek', $bankBriNorek) }}"
                                   class="w-full bg-gray-50 border-gray-100 rounded-2xl px-6 py-4 focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 transition-all font-bold text-gray-700">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 px-1">
                                Bank BCA Norek
                            </label>
                            <input type="text" name="bank_bca_norek" value="{{ old('bank_bca_norek', $bankBcaNorek) }}"
                                   class="w-full bg-gray-50 border-gray-100 rounded-2xl px-6 py-4 focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 transition-all font-bold text-gray-700">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 px-1">
                                E-Wallet Number (DANA, ShopeePay, OVO, GoPay)
                            </label>
                            <input type="text" name="wallet_number" value="{{ old('wallet_number', $walletNumber) }}"
                                   class="w-full bg-gray-50 border-gray-100 rounded-2xl px-6 py-4 focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 transition-all font-bold text-gray-700">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 px-1">
                                Nama Pemilik Rekening / Atas Nama
                            </label>
                            <input type="text" name="payment_owner_name" value="{{ old('payment_owner_name', $paymentOwnerName) }}"
                                   class="w-full bg-gray-50 border-gray-100 rounded-2xl px-6 py-4 focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 transition-all font-bold text-gray-700">
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 px-1">
                                Persentase Down Payment (DP) (%) <span class="text-red-500 font-bold">*</span>
                            </label>
                            <input type="number" name="dp_percentage" value="{{ old('dp_percentage', $dpPercentage) }}" required min="0" max="100"
                                   class="w-full bg-gray-50 border-gray-100 rounded-2xl px-6 py-4 focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 transition-all font-bold text-gray-700">
                        </div>
                    </div>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="bg-[#0f76cd] text-white py-4 px-8 rounded-2xl font-black text-sm uppercase tracking-widest hover:bg-[#0c62ab] hover:shadow-xl hover:shadow-blue-500/20 transition-all flex items-center justify-center">
                        <i class="fa-solid fa-floppy-disk mr-2"></i> Simpan Pengaturan Toko
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Informasi Akun Card -->
    <div class="bg-white rounded-[32px] shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-8 border-b border-gray-50 flex items-center">
            <div class="w-12 h-12 bg-purple-50 text-purple-600 rounded-2xl flex items-center justify-center text-xl mr-4">
                <i class="fa-solid fa-circle-nodes"></i>
            </div>
            <div>
                <h3 class="font-bold text-[#14325a]">Informasi Akun</h3>
                <p class="text-[11px] text-gray-400 font-bold uppercase tracking-widest leading-none mt-1">Detail akun dan histori akses</p>
            </div>
        </div>
        <div class="p-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-6">
                    <div class="flex items-center justify-between py-4 border-b border-gray-50">
                        <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Nama Pengguna</span>
                        <span class="text-sm font-black text-[#14325a]">{{ $user->name }}</span>
                    </div>
                    <div class="flex items-center justify-between py-4 border-b border-gray-50">
                        <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Email Utama</span>
                        <span class="text-sm font-black text-[#14325a] opacity-60">{{ $user->email }}</span>
                    </div>
                </div>
                <div class="space-y-6">
                    <div class="flex items-center justify-between py-4 border-b border-gray-50">
                        <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Role Akses</span>
                        <span class="bg-blue-50 text-blue-600 text-[9px] font-black px-3 py-1 rounded-full uppercase tracking-widest">{{ $user->role }}</span>
                    </div>
                    <div class="flex items-center justify-between py-4 border-b border-gray-50">
                        <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Bergabung Sejak</span>
                        <span class="text-sm font-black text-[#14325a]">{{ $user->created_at->format('d F Y, H:i') }}</span>
                    </div>
                    <div class="flex items-center justify-between py-4 border-b border-gray-50">
                        <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Terakhir Diperbarui</span>
                        <span class="text-sm font-black text-[#14325a]">{{ $user->updated_at->format('d F Y, H:i') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
