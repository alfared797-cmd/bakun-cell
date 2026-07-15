<x-admin-layout title="Kelola Pengguna">
    <!-- Welcome Section -->
    <div class="mb-8 flex flex-col">
        <h2 class="text-[28px] font-extrabold text-[#14325a] tracking-tight leading-tight">Kelola Pengguna</h2>
        <p class="text-gray-500 mt-1.5 text-[15px] font-medium">Manage semua akun pelanggan dan teknisi yang terdaftar di sistem.</p>
    </div>

    <!-- Stats row -->
    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-5 gap-5 mb-8">
        <!-- Card 1 -->
        <div class="bg-white rounded-[20px] p-6 border border-gray-100 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] relative overflow-hidden group hover:shadow-[0_8px_25px_-5px_rgba(15,118,205,0.15)] transition-all duration-300">
            <div class="flex justify-between items-start mb-5 relative z-10">
                <div class="w-10 h-10 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center text-lg shadow-sm border border-blue-100/50">
                    <i class="fa-solid fa-users"></i>
                </div>
                <span class="px-3.5 py-1 bg-blue-50 text-[#0f76cd] text-[11px] font-bold rounded-full border border-blue-100/80">Total</span>
            </div>
            <div class="relative z-10">
                <p class="text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-1 font-sans">Semua Pengguna</p>
                <h3 class="text-3xl font-extrabold text-[#14325a] leading-none">{{ $totalUsers }}</h3>
            </div>
        </div>

        <!-- Card 2 -->
        <div class="bg-white rounded-[20px] p-6 border border-gray-100 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] relative overflow-hidden group hover:shadow-[0_8px_25px_-5px_rgba(16,185,129,0.15)] transition-all duration-300">
            <div class="flex justify-between items-start mb-5 relative z-10">
                <div class="w-10 h-10 bg-teal-50 text-teal-500 rounded-xl flex items-center justify-center text-lg shadow-sm border border-teal-100/50">
                    <i class="fa-solid fa-user"></i>
                </div>
                <span class="px-3.5 py-1 bg-teal-50 text-teal-600 text-[11px] font-bold rounded-full border border-teal-100/80">Aktif</span>
            </div>
            <div class="relative z-10">
                <p class="text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-1 font-sans">Total Pelanggan</p>
                <h3 class="text-3xl font-extrabold text-[#14325a] leading-none">{{ $totalPelanggan }}</h3>
            </div>
        </div>

        <!-- Card 3 -->
        <div class="bg-white rounded-[20px] p-6 border border-gray-100 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] relative overflow-hidden group hover:shadow-[0_8px_25px_-5px_rgba(34,197,94,0.15)] transition-all duration-300">
            <div class="flex justify-between items-start mb-5 relative z-10">
                <div class="w-10 h-10 bg-green-50 text-green-500 rounded-xl flex items-center justify-center text-lg shadow-sm border border-green-100/50">
                    <i class="fa-solid fa-user-gear"></i>
                </div>
                <span class="px-3.5 py-1 bg-green-50 text-green-600 text-[11px] font-bold rounded-full border border-green-100/80">Tim</span>
            </div>
            <div class="relative z-10">
                <p class="text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-1 font-sans">Total Teknisi</p>
                <h3 class="text-3xl font-extrabold text-[#14325a] leading-none">{{ $totalTeknisi }}</h3>
            </div>
        </div>

        <!-- Card 3b: Total Kurir -->
        <div class="bg-white rounded-[20px] p-6 border border-gray-100 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] relative overflow-hidden group hover:shadow-[0_8px_25px_-5px_rgba(234,88,12,0.15)] transition-all duration-300">
            <div class="flex justify-between items-start mb-5 relative z-10">
                <div class="w-10 h-10 bg-orange-50 text-orange-500 rounded-xl flex items-center justify-center text-lg shadow-sm border border-orange-100/50">
                    <i class="fa-solid fa-truck"></i>
                </div>
                <span class="px-3.5 py-1 bg-orange-50 text-orange-600 text-[11px] font-bold rounded-full border border-orange-100/80">Kurir</span>
            </div>
            <div class="relative z-10">
                <p class="text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-1 font-sans">Total Kurir</p>
                <h3 class="text-3xl font-extrabold text-[#14325a] leading-none">{{ $totalKurir }}</h3>
            </div>
        </div>

        <!-- Card 4 -->
        <div class="bg-white rounded-[20px] p-6 border border-gray-100 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] relative overflow-hidden group hover:shadow-[0_8px_25px_-5px_rgba(168,85,247,0.15)] transition-all duration-300">
            <div class="flex justify-between items-start mb-5 relative z-10">
                <div class="w-10 h-10 bg-purple-50 text-purple-500 rounded-xl flex items-center justify-center text-lg shadow-sm border border-purple-100/50">
                    <i class="fa-regular fa-calendar-check"></i>
                </div>
                <span class="px-3.5 py-1 bg-purple-50 text-purple-600 text-[11px] font-bold rounded-full border border-purple-100/80">Baru</span>
            </div>
            <div class="relative z-10">
                <p class="text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-1 font-sans">Daftar Bulan Ini</p>
                <h3 class="text-3xl font-extrabold text-[#14325a] leading-none">{{ $newThisMonth }}</h3>
            </div>
        </div>
    </div>

    <!-- Filter Role and Search -->
    <div class="bg-white rounded-[20px] p-5 px-6 border border-gray-100 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] mb-8 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-4">
        <div class="flex flex-col sm:flex-row items-start sm:items-center space-y-4 sm:space-y-0 sm:space-x-6 w-full lg:w-auto">
            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest hidden sm:block">Filter & Cari</span>
            <div class="flex flex-wrap items-center gap-2 sm:gap-3">
                <a href="?role=&search={{ request('search') }}" class="px-5 py-2.5 rounded-xl text-[13px] font-bold transition-all {{ request('role') == '' ? 'bg-[#0f76cd] text-white shadow-md shadow-blue-500/30' : 'bg-gray-50 text-gray-600 hover:bg-gray-100 border border-gray-200' }}">Semua Pengguna</a>
                
                <a href="?role=customer&search={{ request('search') }}" class="px-5 py-2.5 rounded-xl text-[13px] font-bold transition-all flex items-center {{ request('role') == 'customer' ? 'bg-[#0f76cd] text-white shadow-md shadow-blue-500/30' : 'bg-gray-50 text-gray-600 hover:bg-gray-100 border border-gray-200' }}">
                    <i class="fa-solid fa-user mr-2 text-[11px] {{ request('role') == 'customer' ? 'text-white' : 'text-gray-400' }}"></i> Pelanggan
                </a>
                
                <a href="?role=teknisi&search={{ request('search') }}" class="px-5 py-2.5 rounded-xl text-[13px] font-bold transition-all flex items-center {{ request('role') == 'teknisi' ? 'bg-[#0f76cd] text-white shadow-md shadow-blue-500/30' : 'bg-gray-50 text-gray-600 hover:bg-gray-100 border border-gray-200' }}">
                    <i class="fa-solid fa-user-gear mr-2 text-[11px] {{ request('role') == 'teknisi' ? 'text-white' : 'text-gray-400' }}"></i> Teknisi
                </a>

                <a href="?role=kurir&search={{ request('search') }}" class="px-5 py-2.5 rounded-xl text-[13px] font-bold transition-all flex items-center {{ request('role') == 'kurir' ? 'bg-orange-500 text-white shadow-md shadow-orange-500/30' : 'bg-gray-50 text-gray-600 hover:bg-gray-100 border border-gray-200' }}">
                    <i class="fa-solid fa-truck mr-2 text-[11px] {{ request('role') == 'kurir' ? 'text-white' : 'text-gray-400' }}"></i> Kurir
                </a>
            </div>

            <!-- Search Form -->
            <form action="{{ route('admin.users.index') }}" method="GET" class="relative w-full sm:w-[380px] ml-0 sm:ml-4">
                @if(request('role'))
                    <input type="hidden" name="role" value="{{ request('role') }}">
                @endif
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari pengguna..." class="w-full pl-9 pr-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-[12px] font-medium text-gray-700 focus:bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all placeholder-gray-400">
                <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-[12px]"></i>
            </form>
        </div>

        @if(request('role') == 'teknisi')
        <div>
            <a href="{{ route('admin.users.teknisi.create') }}" class="px-5 py-2.5 rounded-xl text-[13px] font-bold transition-all flex items-center bg-[#0f76cd] text-white shadow-md shadow-blue-500/30 hover:bg-[#0d65b0]">
                <i class="fa-solid fa-plus mr-2 text-[11px]"></i> Tambah Teknisi
            </a>
        </div>
        @elseif(request('role') == 'kurir')
        <div>
            <a href="{{ route('admin.users.kurir.create') }}" class="px-5 py-2.5 rounded-xl text-[13px] font-bold transition-all flex items-center bg-orange-500 text-white shadow-md shadow-orange-500/30 hover:bg-orange-600">
                <i class="fa-solid fa-plus mr-2 text-[11px]"></i> Tambah Kurir
            </a>
        </div>
        @endif
    </div>

    <!-- Table Section -->
    <div class="bg-white rounded-[20px] border border-gray-100 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] mb-8 overflow-hidden" x-data="{ modalOpen: false, userToDelete: null, userName: '' }">
        <div class="p-6 border-b border-gray-50 flex justify-between items-center bg-white">
            <div>
                <h3 class="font-extrabold text-[#14325a] text-[17px]">Daftar Pengguna</h3>
                <p class="text-[13px] font-medium text-gray-500 mt-1">Menampilkan pengguna yang terdaftar di sistem</p>
            </div>
            <div class="bg-[#eff4f8] text-[#0f76cd] px-4 py-1.5 rounded-full text-[12px] font-bold border border-blue-100">
                {{ $users->total() }} pengguna
            </div>
        </div>
        <div class="overflow-x-auto p-2">
            <table class="w-full text-left text-sm whitespace-nowrap">
                <thead class="text-gray-500 font-bold text-[11px] uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-4 border-b border-gray-100">Nama Pengguna</th>
                        <th class="px-6 py-4 border-b border-gray-100">Email</th>
                        <th class="px-6 py-4 border-b border-gray-100">Telepon</th>
                        <th class="px-6 py-4 border-b border-gray-100">Role</th>
                        <th class="px-6 py-4 border-b border-gray-100">Terdaftar</th>
                        <th class="px-6 py-4 border-b border-gray-100">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($users as $user)
                    <tr class="hover:bg-blue-50/30 transition-colors group">
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <div class="w-10 h-10 rounded-xl bg-[#0f76cd] text-white flex items-center justify-center font-bold text-lg shadow-inner shadow-blue-400 mr-4">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                <div>
                                    <p class="font-extrabold text-gray-800 text-[14px]">{{ $user->name }}</p>
                                    <p class="text-gray-400 text-[12px] font-medium">#{{ str_pad($user->id, 4, '0', STR_PAD_LEFT) }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-gray-500 font-medium text-[14px]">{{ $user->email }}</td>
                        <td class="px-6 py-4 text-gray-500 font-medium text-[14px]">{{ $user->phone ?? '-' }}</td>
                        <td class="px-6 py-4">
                            @if($user->role == 'admin')
                                <span class="inline-flex items-center px-3 py-1.5 rounded-lg text-[12px] font-bold bg-purple-50 text-purple-600 border border-purple-100">
                                    <i class="fa-solid fa-shield mr-2"></i> Admin
                                </span>
                            @elseif($user->role == 'customer')
                                <span class="inline-flex items-center px-3 py-1.5 rounded-lg text-[12px] font-bold bg-[#eff4f8] text-[#0f76cd] border border-blue-100">
                                    <i class="fa-solid fa-user mr-2 text-[#0f76cd]/70 text-[10px]"></i> Pelanggan
                                </span>
                            @elseif($user->role == 'kurir')
                                <span class="inline-flex items-center px-3 py-1.5 rounded-lg text-[12px] font-bold bg-orange-50 text-orange-600 border border-orange-100">
                                    <i class="fa-solid fa-truck mr-2 text-orange-500/70 text-[10px]"></i> Kurir
                                </span>
                            @else
                                <span class="inline-flex items-center px-3 py-1.5 rounded-lg text-[12px] font-bold bg-green-50 text-green-600 border border-green-100">
                                    <i class="fa-solid fa-user-gear mr-2 text-green-500/70 text-[10px]"></i> Teknisi
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-gray-400 font-medium text-[13px]">{{ $user->created_at->format('d M Y') }}</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center space-x-2">
                                @if($user->role == 'teknisi')
                                    <a href="{{ route('admin.users.teknisi.edit', $user->id) }}" class="text-blue-500 hover:text-white bg-blue-50 hover:bg-blue-500 px-4 py-2 rounded-lg text-[12px] font-bold border border-blue-100/80 inline-flex items-center transition-colors shadow-sm">
                                        <i class="fa-regular fa-pen-to-square mr-1.5"></i> Edit
                                    </a>
                                @elseif($user->role == 'kurir')
                                    <a href="{{ route('admin.users.kurir.edit', $user->id) }}" class="text-orange-500 hover:text-white bg-orange-50 hover:bg-orange-500 px-4 py-2 rounded-lg text-[12px] font-bold border border-orange-100/80 inline-flex items-center transition-colors shadow-sm">
                                        <i class="fa-regular fa-pen-to-square mr-1.5"></i> Edit
                                    </a>
                                @endif
                                <button @click="modalOpen = true; userToDelete = {{ $user->id }}; userName = '{{ addslashes($user->name) }}'" class="text-red-500 hover:text-white bg-red-50 hover:bg-red-500 px-4 py-2 rounded-lg text-[12px] font-bold border border-red-100/80 inline-flex items-center transition-colors shadow-sm">
                                    <i class="fa-regular fa-trash-can mr-1.5"></i> Hapus
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-gray-400 font-medium bg-gray-50/50">Belum ada data pengguna.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        @if($users->hasPages())
        <div class="px-6 py-4 border-t border-gray-50 bg-white">
            {{ $users->links('components.custom-pagination') }}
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
                    <h3 class="text-xl font-extrabold text-[#14325a] mb-2">Hapus Pengguna?</h3>
                    <p class="text-[14px] text-gray-500 mb-4 font-medium">Anda akan menghapus pengguna berikut secara permanen:</p>
                    
                    <div class="bg-[#eff4f8] border border-blue-100 rounded-[14px] py-3.5 px-4 mb-4">
                        <span class="font-extrabold text-[#14325a]" x-text="userName"></span>
                    </div>
                    
                    <p class="text-[13px] text-gray-400 mb-8 px-2 font-medium leading-relaxed">Tindakan ini tidak dapat dibatalkan dan semua data terkait akan ikut terhapus.</p>
                    
                    <div class="flex space-x-3">
                        <button @click="modalOpen = false" class="flex-1 px-4 py-3.5 bg-gray-50 text-gray-600 font-bold rounded-xl hover:bg-gray-100 transition-colors border border-gray-200">
                            Batal
                        </button>
                        <form x-bind:action="'/admin/users/' + userToDelete" method="POST" class="flex-1">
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
