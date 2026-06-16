<x-customer-layout title="Ajukan Perbaikan">
    <div id="service-form-container" class="max-w-4xl mx-auto" x-data="{ deliveryMethod: 'antar_langsung', loadingLocation: false }">
        <div class="bg-white rounded-[40px] shadow-2xl shadow-blue-900/5 overflow-hidden border border-gray-100 mb-12">
            <!-- Form Header Decor -->
            <div class="bg-gradient-to-r from-[#14325a] to-[#0f76cd] p-10 md:p-14 text-white relative overflow-hidden">
                <div class="relative z-10">
                    <h3 class="text-3xl font-black mb-2 uppercase tracking-tight">Formulir <span class="text-cyan-400">Pengajuan</span></h3>
                    <p class="text-blue-100/70 font-medium">Lengkapi data berikut untuk memulai proses perbaikan perangkat Anda.</p>
                </div>
                <div class="absolute right-[-5%] top-[-20%] opacity-10">
                    <i class="fa-solid fa-file-signature text-[200px] -rotate-12"></i>
                </div>
            </div>

            <form action="{{ route('customer.services.store') }}" method="POST" enctype="multipart/form-data" class="p-10 md:p-14 space-y-10">
                @csrf
                
                <!-- Section: Device Details -->
                <div class="space-y-6">
                    <div class="flex items-center space-x-4 mb-2">
                        <div class="w-10 h-10 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center font-black">01</div>
                        <h4 class="text-lg font-black text-[#14325a] uppercase tracking-wider">Informasi Perangkat</h4>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div>
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2 px-1">Jenis Perangkat / Model</label>
                            <input type="text" name="jenis_perangkat" placeholder="Contoh: iPhone 13 Pro Max" required
                                   class="w-full bg-gray-50 border-gray-100 rounded-2xl px-6 py-4 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all font-bold text-gray-700">
                        </div>
                        <div>
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2 px-1">Foto Kondisi (Optional)</label>
                            <div class="relative group h-48" x-data="{ photoPreview: null }">
                                <input type="file" name="foto_perangkat" accept="image/*"
                                       @change="const file = $event.target.files[0]; if (file) { const reader = new FileReader(); reader.onload = (e) => { photoPreview = e.target.result; }; reader.readAsDataURL(file); }"
                                       class="absolute inset-0 opacity-0 cursor-pointer z-10">
                                <template x-if="!photoPreview">
                                    <div class="w-full h-full bg-gray-50 border-2 border-dashed border-gray-100 rounded-2xl px-6 py-4 flex flex-col items-center justify-center space-y-3 group-hover:border-blue-500 group-hover:bg-blue-50 transition-all">
                                        <i class="fa-solid fa-camera text-gray-300 group-hover:text-blue-500 text-2xl"></i>
                                        <span class="text-sm font-bold text-gray-400 group-hover:text-blue-600">Pilih Foto Perangkat</span>
                                    </div>
                                </template>
                                <template x-if="photoPreview">
                                    <div class="w-full h-full rounded-2xl overflow-hidden border-2 border-blue-500 relative bg-gray-100 shadow-inner">
                                        <img :src="photoPreview" class="w-full h-full object-cover">
                                        <div class="absolute inset-0 bg-black/40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                                            <span class="text-white text-xs font-black uppercase tracking-widest">Ganti Foto</span>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2 px-1">Deskripsi Keluhan</label>
                        <textarea name="keluhan_utama" rows="4" placeholder="Jelaskan secara detail masalah perangkat Anda..." required
                                  class="w-full bg-gray-50 border-gray-100 rounded-3xl px-6 py-4 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all font-bold text-gray-700"></textarea>
                    </div>
                </div>

                <!-- Section: Delivery Method -->
                <div class="space-y-6">
                    <div class="flex items-center space-x-4 mb-2">
                        <div class="w-10 h-10 bg-cyan-50 text-cyan-600 rounded-xl flex items-center justify-center font-black">02</div>
                        <h4 class="text-lg font-black text-[#14325a] uppercase tracking-wider">Metode Pengiriman</h4>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <label class="relative cursor-pointer group">
                            <input type="radio" name="metode_pengiriman" value="antar_langsung" x-model="deliveryMethod" class="peer hidden">
                            <div class="p-6 rounded-3xl border-2 border-gray-50 bg-white shadow-sm peer-checked:border-blue-500 peer-checked:bg-blue-50 transition-all">
                                <div class="flex items-center space-x-4">
                                    <div class="w-12 h-12 bg-white rounded-2xl flex items-center justify-center text-xl shadow-sm text-blue-600 border border-gray-50">
                                        <i class="fa-solid fa-store"></i>
                                    </div>
                                    <div>
                                        <p class="font-black text-[#14325a] text-sm group-hover:text-blue-600">Antar Langsung</p>
                                        <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider">Datang ke Outlet Kami</p>
                                    </div>
                                </div>
                            </div>
                        </label>

                        <label class="relative cursor-pointer group">
                            <input type="radio" name="metode_pengiriman" value="pickup" x-model="deliveryMethod" class="peer hidden">
                            <div class="p-6 rounded-3xl border-2 border-gray-50 bg-white shadow-sm peer-checked:border-cyan-500 peer-checked:bg-cyan-50 transition-all">
                                <div class="flex items-center space-x-4">
                                    <div class="w-12 h-12 bg-white rounded-2xl flex items-center justify-center text-xl shadow-sm text-cyan-600 border border-gray-50">
                                        <i class="fa-solid fa-truck-pickup"></i>
                                    </div>
                                    <div>
                                        <p class="font-black text-[#14325a] text-sm group-hover:text-cyan-600">Pickup Teknisi</p>
                                        <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider">Kami Jemput ke Lokasi</p>
                                    </div>
                                </div>
                            </div>
                        </label>
                    </div>

                    <!-- Location Section (Pickup Only) -->
                    <div x-show="deliveryMethod === 'pickup'" x-transition 
                         class="bg-cyan-50/50 p-8 rounded-[32px] border border-cyan-100/50 space-y-6">
                        
                        <div>
                            <label class="block text-xs font-black text-cyan-700 uppercase tracking-widest mb-3 px-1">Alamat Penjemputan Lengkap</label>
                            <textarea name="alamat_pickup" placeholder="Nama jalan, Nomor rumah, RT/RW, dan patokan..." 
                                      class="w-full bg-white border-cyan-100 rounded-3xl px-6 py-4 focus:ring-4 focus:ring-cyan-500/10 focus:border-cyan-500 transition-all font-bold text-gray-700"></textarea>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-xs font-black text-cyan-700 uppercase tracking-widest mb-3 px-1">Tanggal Penjemputan <span class="text-red-500 font-bold">*</span></label>
                                <input type="date" name="pickup_date" min="{{ date('Y-m-d') }}"
                                       class="w-full bg-white border-cyan-100 rounded-3xl px-6 py-4 focus:ring-4 focus:ring-cyan-500/10 focus:border-cyan-500 transition-all font-bold text-gray-700">
                            </div>
                            <div>
                                <label class="block text-xs font-black text-cyan-700 uppercase tracking-widest mb-3 px-1">Sesi Waktu <span class="text-red-500 font-bold">*</span></label>
                                <div class="relative">
                                    <select name="pickup_time" class="w-full bg-white border-cyan-100 rounded-3xl px-6 py-4 focus:ring-4 focus:ring-cyan-500/10 focus:border-cyan-500 transition-all font-bold text-gray-700 appearance-none">
                                        <option value="9-12">Sesi 1 (09:00 - 12:00)</option>
                                        <option value="13-15">Sesi 2 (13:00 - 15:00)</option>
                                        <option value="16-18">Sesi 3 (16:00 - 18:00)</option>
                                    </select>
                                    <div class="absolute inset-y-0 right-0 flex items-center px-4 pointer-events-none">
                                        <i class="fa-solid fa-chevron-down text-cyan-500 text-xs"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="flex flex-col md:flex-row gap-6">
                            <div class="flex-1 space-y-6">
                                <button type="button" @click="getLocation()"
                                        class="w-full bg-white border border-cyan-200 text-cyan-600 px-6 py-4 rounded-2xl font-black text-sm hover:bg-cyan-600 hover:text-white transition-all flex items-center justify-center shadow-sm">
                                    <template x-if="!loadingLocation">
                                        <span class="flex items-center"><i class="fa-solid fa-location-dot mr-3"></i> Gunakan Lokasi Saat Ini</span>
                                    </template>
                                    <template x-if="loadingLocation">
                                        <span class="flex items-center"><i class="fa-solid fa-circle-notch animate-spin mr-3"></i> Mengambil Lokasi...</span>
                                    </template>
                                </button>
                                
                                <!-- Map Preview -->
                                <div id="map-display" class="w-full h-64 rounded-[32px] border-4 border-white shadow-xl overflow-hidden z-0">
                                    <div class="w-full h-full bg-gray-100 flex items-center justify-center">
                                        <p class="text-[10px] font-black tracking-widest text-gray-300 uppercase italic">Tampilan Peta Akan Muncul Di Sini</p>
                                    </div>
                                </div>

                                <p class="text-[10px] text-cyan-700/60 font-bold mt-3 px-1 italic">
                                    <i class="fa-solid fa-info-circle mr-1"></i> Izin akses lokasi diperlukan untuk geotagging akurat.
                                </p>
                            </div>
                            <div class="flex gap-4">
                                <input type="hidden" name="latitude" id="latitude">
                                <input type="hidden" name="longitude" id="longitude">
                                <div class="bg-white border border-cyan-100 rounded-2xl p-4 flex flex-col justify-center min-w-[120px]">
                                    <span class="text-[9px] font-black text-gray-300 uppercase leading-none mb-1">Status GPS</span>
                                    <span id="gps-status" class="text-xs font-black text-red-400 uppercase italic">Not Set</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="pt-6">
                    <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-[#14325a] text-white py-6 rounded-3xl font-black text-lg uppercase tracking-widest hover:shadow-2xl hover:shadow-blue-500/40 hover:-translate-y-1 transition-all">
                        Kirim Form Pengajuan
                    </button>
                    <p class="text-center text-gray-400 font-bold text-xs mt-6">
                        Dengan menekan tombol di atas, saya menyetujui <span class="text-blue-500 hover:underline cursor-pointer">Syarat & Ketentuan</span> perbaikan di Bakun Cell.
                    </p>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        let map, marker;

        function initMap(lat, lng) {
            if (!map) {
                map = L.map('map-display').setView([lat, lng], 15);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '© OpenStreetMap'
                }).addTo(map);
                marker = L.marker([lat, lng]).addTo(map);
            } else {
                map.setView([lat, lng], 15);
                marker.setLatLng([lat, lng]);
            }
            
            // Fix Leaflet rendering issues when container visibility changes
            setTimeout(() => {
                map.invalidateSize();
            }, 300);
        }

        async function getAddressFromCoords(lat, lng) {
            try {
                const response = await fetch(`https://nominatim.openstreetmap.org/reverse?lat=${lat}&lon=${lng}&format=json`);
                const data = await response.json();
                if (data.display_name) {
                    document.querySelector('textarea[name="alamat_pickup"]').value = data.display_name;
                }
            } catch (error) {
                console.error("Gagal mengambil alamat:", error);
            }
        }

        function getLocation() {
            const container = document.getElementById('service-form-container');
            if (container && container._x_dataStack) {
                container._x_dataStack[0].loadingLocation = true;
            }
            
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    (position) => {
                        const lat = position.coords.latitude;
                        const lng = position.coords.longitude;
                        
                        document.getElementById('latitude').value = lat;
                        document.getElementById('longitude').value = lng;
                        document.getElementById('gps-status').innerText = 'LOKASI TERKUNCI';
                        document.getElementById('gps-status').className = 'text-xs font-black text-emerald-500 uppercase italic';
                        
                        initMap(lat, lng);
                        getAddressFromCoords(lat, lng);
                        
                        if (container && container._x_dataStack) {
                            container._x_dataStack[0].loadingLocation = false;
                        }
                    },
                    (error) => {
                        alert("Gagal mengambil lokasi: " + error.message);
                        if (container && container._x_dataStack) {
                            container._x_dataStack[0].loadingLocation = false;
                        }
                    }
                );
            } else {
                alert("Browser tidak mendukung geolokasi.");
                if (container && container._x_dataStack) {
                    container._x_dataStack[0].loadingLocation = false;
                }
            }
        }
    </script>
    @endpush
</x-customer-layout>
