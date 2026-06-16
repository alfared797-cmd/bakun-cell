# RENCANA PENGERJAAN REVISI (PLANNING)
Dokumen ini merangkum rencana pengerjaan teknis untuk fitur **Penjadwalan Pickup Terdekat (Jarak)** dan **Antrean Teknisi Akurat** pada sistem Bakun Cell (Laravel & Android).

---

## 1. Skema Database (Migration)
Kita akan membuat migration baru untuk menambahkan kolom-kolom pendukung berikut pada tabel `services`:

```php
Schema::table('services', function (Blueprint $table) {
    // Estimasi jam tiba kurir jemput di rumah customer
    $table->timestamp('estimasi_pickup')->nullable()->after('waktu_pickup');
    
    // Urutan antrean penjemputan pada sesi terkait
    $table->integer('no_antrian_pickup')->nullable()->after('estimasi_pickup');
});
```

---

## 2. Alur Logika Penjadwalan & Estimasi Pickup (Greedy TSP)
Untuk merealisasikan penjemputan dari jarak terdekat, alur kerjanya adalah sebagai berikut:

1. **Pendaftaran oleh Customer**:
   - Customer memilih metode `pickup` dan menentukan `pickup_date`, `pickup_time` (sesi), alamat, serta menandai lokasi di peta (mendapatkan koordinat `latitude` & `longitude`).
   - Sistem secara otomatis menghitung `jarak_lokasi` (KM) dari toko dan `biaya_antar_jemput` menggunakan formula Haversine yang sudah ada.

2. **Optimasi Rute & Perkiraan Jam Tiba (Greedy TSP)**:
   Setiap kali ada pengajuan pickup baru, perubahan sesi, perubahan koordinat, atau penghapusan pickup, backend Laravel akan memicu fungsi kalkulasi rute terpendek (`recalculatePickupQueue($waktuPickup)`):
   - **Data Input**: Semua transaksi berstatus `pending` atau `kurir_mengambil` yang memiliki metode pengiriman `pickup` dan jadwal `waktu_pickup` pada sesi yang sama (Tanggal & Jam Sesi yang sama).
   - **Langkah Algoritma**:
     - Posisi awal = Koordinat Toko (`shop_latitude` & `shop_longitude` dari tabel `settings`).
     - Waktu berjalan (`current_time`) = Waktu mulai sesi pickup (misalnya, pukul 09:00:00).
     - Selama masih ada pelanggan yang belum dipetakan:
       - Cari pelanggan terdekat dari posisi saat ini.
       - Hitung jarak $d$ (KM) dari posisi saat ini ke pelanggan tersebut.
       - Perjalanan dihitung dengan asumsi kecepatan rata-rata 30 KM/Jam (1 KM membutuhkan waktu 2 menit).
       - Perkiraan kurir sampai di rumah pelanggan = `current_time + (jarak x 2 menit)`.
       - Urutan antrean pickup (`no_antrian_pickup`) diisi sesuai urutan proses.
       - Waktu penanganan di rumah pelanggan (packing HP, dll) diset konstan 15 menit.
       - Perbarui `current_time = waktu_tiba + 15 menit`.
       - Perbarui posisi acuan kurir menjadi lokasi pelanggan tersebut (kemudian cari pelanggan terdekat berikutnya dari titik ini).
       - Simpan data `no_antrian_pickup` dan `estimasi_pickup` ke database.

---

## 3. Alur Logika Antrean & Durasi Pengerjaan Teknisi (Akurat)
Untuk membuat estimasi waktu pengerjaan di sisi teknisi sangat akurat:

1. **Nomor Antrean Aktif (`no_antrian_aktif`)**:
   - Berbeda dengan `no_antrian` statis yang saat ini dikelompokkan per hari, kita menambahkan **antrean aktif secara real-time** (`no_antrian_aktif`). Atribut ini menghitung dinamis posisi perangkat di antara tugas-tugas berstatus aktif (`penugasan`, `pemeriksaan`, `perbaikan`, `sparepart`, `claim garansi`, `menunggu_persetujuan_pelanggan`, `pelanggan_menyetujui`) milik teknisi tersebut.
   - Jika perangkat sebelumnya selesai, antrean aktif perangkat di belakangnya akan otomatis berkurang.

2. **Kalkulasi Estimasi Selesai Berantai**:
   Backend akan memicu `recalculateQueue($teknisiId)` ketika terjadi perubahan tugas teknisi:
   - Urutan tugas didasarkan pada urutan prioritas pengerjaan (kronologis penugasan).
   - `running_time` awal = `now()`.
   - Untuk setiap tugas aktif:
     - Jika durasi perbaikan (`serviceFees()->sum('estimasi_waktu')`) belum diinput oleh teknisi (karena masih berstatus `penugasan` atau `pemeriksaan` awal), sistem akan memberikan **durasi default 30 menit** (sebagai penaksir awal bagi customer) daripada membiarkannya kosong.
     - Jika statusnya sedang dikerjakan (`perbaikan` atau `pemeriksaan`):
       - Jika waktu `tanggal_mulai + durasi` masih di masa depan, maka target selesainya adalah waktu tersebut.
       - Jika sudah lewat (overdue), asumsikan butuh 10 menit lagi dari sekarang untuk menyelesaikan.
       - Perbarui `running_time` sesuai waktu selesai tugas ini.
     - Jika statusnya masih mengantre:
       - Waktu mulai = `running_time`.
       - Estimasi selesai = `running_time + durasi`.
       - Perbarui `running_time = estimasi_selesai`.
     - Simpan hasil `estimasi_selesai` ke masing-masing transaksi di database.

---

## 4. Rincian Berkas yang Perlu Dimodifikasi

### A. Sisi Laravel Backend (Web & API)
- **Model**: `app/Models/Service.php` (menambahkan logika kalkulasi Greedy TSP untuk pickup, pembaruan metode antrean berantai teknisi, dan event boot saved/deleted).
- **Controller Customer**: `app/Http/Controllers/Customer/ServiceController.php` (memicu kalkulasi ulang pickup saat submit pengajuan baru).
- **Controller Admin**: `app/Http/Controllers/Admin/ServiceController.php` (memicu kalkulasi pickup dan antrean saat pembaruan status/teknisi).
- **Controller API**: `app/Http/Controllers/Api/TechnicianApiController.php` (memicu kalkulasi antrean saat teknisi mengubah status pekerjaan di aplikasi mobile).
- **View Customer**: `resources/views/customer/services/show.blade.php` (menampilkan estimasi jam pickup, urutan pickup, antrean aktif, dan estimasi waktu selesai).
- **View Admin**: `resources/views/admin/services/show.blade.php` (menampilkan estimasi pickup, urutan penjemputan, dan status beban antrean aktif).

### B. Sisi Android Aplikasi Teknisi
- **Model API**: `Service.kt` (menambahkan field `noAntrianPickup`, `estimasiPickup`, dan `noAntrianAktif`).
- **Screen UI**: `HomeScreen.kt` & `TaskDetailScreen.kt` (menampilkan informasi penjemputan berbasis antrean terdekat jika statusnya pickup, serta menampilkan urutan antrean kerja aktif teknisi).

---

## 5. Skenario Uji Coba (Verifikasi)
1. **Pengujian Pickup**:
   - Daftarkan 3 transaksi pickup pada tanggal & sesi yang sama dengan koordinat jarak: Cust A (6KM), Cust B (2KM), Cust C (4KM).
   - Verifikasi apakah urutan penjemputan berubah menjadi: Cust B (ke-1), Cust C (ke-2), Cust A (ke-3).
   - Verifikasi estimasi jam tiba kurir bertingkat logis (Cust B paling awal, Cust A paling akhir).
2. **Pengujian Antrean Teknisi**:
   - Berikan 3 tugas ke Teknisi X.
   - Periksa perkiraan selesai pada akun customer masing-masing.
   - Selesaikan tugas ke-1, pastikan estimasi selesai tugas ke-2 dan ke-3 langsung bergeser maju menyesuaikan waktu riil saat ini.
