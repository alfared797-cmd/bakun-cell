# RENCANA KONSEP REVISI - SISTEM BAKUN CELL
Dokumen ini menyajikan rancangan konsep teknis dan alur sistem untuk mengakomodasi poin-poin revisi yang telah diselaraskan. Alur ini mencakup integrasi antara website Laravel (Admin & Customer) dan aplikasi Android (Teknisi).

---

## 1. Konsep Garansi & Kategori Kerusakan (Otomatis dari Master)

### A. Alur Kerja
1. **Sisi Customer (Form Pengajuan)**:
   - Pelanggan **hanya** memasukkan nama perangkat (`jenis_perangkat`), metode pengiriman, dan deskripsi kerusakan awal (`keluhan_utama`). Pelanggan tidak memilih garansi atau kategori kerusakan di awal.
2. **Sisi Teknisi (Pemeriksaan & Kategori Kerusakan)**:
   - Saat memeriksa perangkat (status: `pemeriksaan`), Teknisi menentukan kategori kerusakan melalui sistem (aplikasi Android/Web): **Ringan**, **Sedang**, atau **Berat**.
   - Pilihan kategori kerusakan ini diambil langsung dari master data manajemen garansi (`warranties`).
3. **Sisi Sistem (Pemetaan Otomatis)**:
   - Begitu Teknisi menyimpan kategori kerusakan (misal: *Ringan*), sistem secara otomatis mengasosiasikan `warranty_id` pada transaksi tersebut sesuai dengan konfigurasi master garansi (contoh: Ringan = 7 hari, Sedang = 30 hari, Berat = 90 hari).

### B. Perubahan Skema Database
* **Tabel `services`**:
  - Tambahkan kolom `kategori_kerusakan` (enum/string: `ringan`, `sedang`, `berat`, `NULL`).
  - Kolom `warranty_id` akan diisi otomatis di backend berdasarkan pencocokan kolom `kategori_kerusakan` dengan `kategori_garansi` pada tabel `warranties`.

---

## 2. Manajemen Antrean & Durasi Pengerjaan

### A. Alur Kerja & Perhitungan
1. **Durasi Pengerjaan Perangkat**:
   - Ditentukan dari jumlah total `estimasi_waktu` (menit) dari semua `service_fees` (biaya jasa) yang dipilih untuk perangkat tersebut.
2. **Penentuan Nomor Antrean**:
   - Setiap transaksi yang masuk ke status `perbaikan` (atau sedang dalam antrean) akan mendapatkan nomor urut antrean (`no_antrian`) berdasarkan waktu masuk tugas.
3. **Prakiraan Waktu Selesai**:
   - **Waktu Mulai Kerja**: Waktu saat ini + Total estimasi durasi semua perangkat yang masih mengantre di teknisi yang sama sebelum perangkat tersebut.
   - **Waktu Selesai**: Waktu Mulai Kerja + Durasi Pengerjaan perangkat saat ini.
   - Formula:
     $$\text{Estimasi Selesai} = \text{Waktu Mulai Kerja} + \sum (\text{Estimasi Jasa Servis}) + \text{Waktu Antrean Sebelumnya}$$

### B. Perubahan Skema Database
* **Tabel `services`**:
  - Tambahkan kolom `estimasi_selesai` (timestamp) untuk menyimpan hasil perhitungan waktu selesai pengerjaan.

---

## 3. Biaya Layanan Antar-Jemput & Cek Awal

### A. Alur Kerja
1. **Biaya Antar-Jemput Berdasarkan Jarak Rumah (Pickup Fee)**:
   - Biaya penjemputan/antar-jemput tidak menggunakan tarif flat, melainkan **dihitung dinamis berdasarkan jarak** dari toko ke lokasi rumah pelanggan (koordinat latitude/longitude) dengan skema tarif:
     - **Jarak 1 - 5 KM**: Rp 5.000
     - **Jarak 5.01 - 10 KM**: Rp 10.000
     - **Jarak 10.01 - 20 KM**: Rp 15.000
     - **Jarak > 20 KM**: Kelipatan per 5 KM tambahan dikenakan biaya tambahan Rp 5.000 (Formula: $\text{Tarif} = 15.000 + (\text{ceil}((\text{Jarak} - 20) / 5) \times 5.000)$).
   - Jarak dihitung otomatis oleh sistem menggunakan formula *Haversine* berdasarkan koordinat toko (yang disimpan di modul settings/config) dan koordinat yang ditandai oleh pelanggan saat pengajuan.

2. **Biaya Cek Awal (Diagnostic Fee)**:
   - Diberlakukan untuk mengompensasi waktu pengecekan teknisi jika perbaikan dibatalkan oleh pelanggan (misal, setelah teknisi melakukan pemeriksaan dan memberikan rincian biaya, pelanggan menolak).
   - Jika pelanggan menyetujui perbaikan (`persetujuan_biaya` = `setuju`), `biaya_cek_awal` diabaikan/digratiskan (atau dimasukkan ke biaya jasa).
   - Jika pelanggan menolak (`persetujuan_biaya` = `tolak`), status servis menjadi `batal` dan tagihan yang harus dibayar hanya mencakup `biaya_cek_awal` + `biaya_antar_jemput` (jika ada).

### B. Perubahan Skema Database & Sistem
* **Tabel `services`**:
  - Tambahkan kolom `jarak_lokasi` DECIMAL(8, 2) untuk mencatat jarak dalam kilometer.
  - Tambahkan kolom `biaya_antar_jemput` (decimal, default: 0).
  - Tambahkan kolom `biaya_cek_awal` (decimal, default: 0).
* **Tabel `settings` / Konfigurasi Global**:
  - Menyimpan koordinat Latitude & Longitude Toko Bakun Cell.
  - Menyimpan nilai master `default_biaya_cek_awal`.

---

## 4. Penjadwalan Pick Up Handphone

### A. Alur Kerja
1. Saat mengajukan perbaikan di website dan memilih `metode_pengiriman` = `pickup`, pelanggan wajib mengisi form tambahan:
   - **Tanggal Pick Up** (DatePicker)
   - **Waktu/Sesi Pick Up** (TimePicker atau opsi dropdown sesi, misal: Pagi 09:00 - 12:00, Sore 13:00 - 17:00).
2. Data ini dikirim ke server dan ditampilkan di dashboard admin agar admin dapat menjadwalkan penjemputan hp secara teratur.

### B. Perubahan Skema Database
* **Tabel `services`**:
  - Tambahkan kolom `waktu_pickup` (datetime/timestamp) untuk mencatat waktu penjemputan yang diinginkan pelanggan.

---

## 5. Penjadwalan Perbaikan (SLA Ringan, Sedang, Berat)

### A. Alur Kerja
Sistem akan menetapkan SLA (Service Level Agreement) otomatis berdasarkan tingkat kerusakan:
1. **Kerusakan Ringan**: Maksimal pengerjaan 1 hari kerja setelah disetujui.
2. **Kerusakan Sedang**: Maksimal pengerjaan 3 hari kerja setelah disetujui.
3. **Kerusakan Berat**: Maksimal pengerjaan 7 hari kerja setelah disetujui.
Sistem akan menghitung target tanggal selesai (`deadline_perbaikan`) otomatis saat status berubah menjadi `perbaikan` setelah persetujuan pelanggan.

### B. Perubahan Skema Database
* **Tabel `services`**:
  - Tambahkan kolom `deadline_perbaikan` (timestamp) untuk memantau keterlambatan pengerjaan teknisi.

---

## 6. Penanganan Pelanggan Offline (Walk-in / Langsung ke Toko)

### A. Alur Kerja
Untuk pelanggan yang langsung datang ke toko tanpa mendaftar di sistem:
1. **Registrasi oleh Admin melalui Tombol Khusus**:
   - Di panel admin, pada menu **"Transaksi Servis"** (`admin/services/index.blade.php`), ditambahkan tombol berwarna biru dengan tulisan **"Servis Offline"** atau **"Tambah Servis Offline"**.
   - Ketika tombol ini diklik, sistem akan membuka halaman form pembuatan servis walk-in.
   - Admin memasukkan nama pelanggan, nomor telepon, tipe perangkat, keluhan, dan langsung menugaskan teknisi.
2. **Penciptaan Akun Otomatis**:
   - Jika nomor telepon pelanggan belum terdaftar, sistem akan otomatis membuatkan akun `user` baru dengan role `customer` di latar belakang.
   - Username/Email default akan digenerasikan (misal: `phone_08xxxxxx@bakuncell.com` atau sejenisnya) dengan password default menggunakan nomor telepon mereka sendiri demi kemudahan login mandiri pelanggan di kemudian hari.
   - Akun ini berguna untuk rekap riwayat servis di database, serta memungkinkan pelanggan tersebut masuk ke web di kemudian hari menggunakan nomor HP untuk melihat riwayat atau nota digital mereka.
3. **Proses Servis**:
   - Setelah disimpan oleh admin, servis masuk ke status `pemeriksaan` / `penugasan` secara otomatis dan langsung terdistribusi ke aplikasi mobile teknisi.

---

## 7. Penampilan Filter Status Khusus (Dashboard & Tabel)

### A. Status & Outcome Baru
Untuk menangani kondisi khusus (seperti hp yang tidak bisa diperbaiki), kita dapat merancang alur status sebagai berikut:
* **Pending / Belum Selesai**:
  - Menampilkan semua transaksi dengan status: `pending`, `penugasan`, `pemeriksaan`, `perbaikan`, `sparepart`, `claim garansi`.
* **Tidak Bisa Diperbaiki & Dikembalikan**:
  - Kita dapat menambahkan status khusus atau kolom hasil akhir (`outcome`):
    - Status baru: `tidak_bisa_diperbaiki` (atau status `batal` dengan kolom `keterangan_batal` = 'Perangkat tidak dapat diperbaiki').
    - Status baru: `dikembalikan` (perangkat telah diserahkan kembali ke pelanggan dalam kondisi belum selesai/rusak).

### B. Desain Halaman Admin
* Admin Dashboard akan ditambahkan tab / widget filter cepat:
  1. **"Belum Selesai"**: Menampilkan hp yang sedang aktif dalam antrean perbaikan.
  2. **"Tidak Bisa Diperbaiki"**: Menampilkan daftar hp yang gagal diperbaiki.
  3. **"Dikembalikan"**: Menampilkan hp yang dikembalikan ke pelanggan (baik karena dibatalkan oleh user atau karena tidak bisa diperbaiki).

---

## Ringkasan Perubahan Teknis (Rancangan Database Baru)

```sql
ALTER TABLE services 
  ADD COLUMN kategori_kerusakan VARCHAR(50) NULL AFTER keluhan_utama,
  ADD COLUMN jarak_lokasi DECIMAL(8, 2) DEFAULT 0 AFTER latitude,
  ADD COLUMN biaya_antar_jemput DECIMAL(12, 2) DEFAULT 0 AFTER biaya_jasa,
  ADD COLUMN biaya_cek_awal DECIMAL(12, 2) DEFAULT 0 AFTER biaya_antar_jemput,
  ADD COLUMN waktu_pickup TIMESTAMP NULL AFTER alamat_pickup,
  ADD COLUMN estimasi_selesai TIMESTAMP NULL AFTER tanggal_mulai,
  ADD COLUMN deadline_perbaikan TIMESTAMP NULL AFTER estimasi_selesai,
  ADD COLUMN keterangan_batal VARCHAR(255) NULL AFTER deskripsi_perbaikan;
```

*Dokumen konsep ini siap diimplementasikan ke dalam kode website Laravel dan aplikasi Android teknisi setelah disetujui.*
