<?php

namespace Database\Seeders;

use App\Models\Sparepart;
use Illuminate\Database\Seeder;

class SparepartSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $spareparts = [
            [
                'nama_sparepart' => 'LCD iPhone 11 (Ori)',
                'kategori' => 'Display',
                'deskripsi' => 'Layar original copotan atau grade A++',
                'stok' => 4,
                'harga_beli' => 850000,
                'harga_jual' => 1250000,
            ],
            [
                'nama_sparepart' => 'Baterai iPhone X',
                'kategori' => 'Battery',
                'deskripsi' => 'Baterai kualitas premium kapasitas standar',
                'stok' => 2,
                'harga_beli' => 150000,
                'harga_jual' => 350000,
            ],
            [
                'nama_sparepart' => 'Kabel Flex Charging Samsung A50',
                'kategori' => 'Component',
                'deskripsi' => 'Flexibel cas original unit',
                'stok' => 12,
                'harga_beli' => 25000,
                'harga_jual' => 85000,
            ],
            [
                'nama_sparepart' => 'IC Power Xiaomi Note 10',
                'kategori' => 'IC Chip',
                'deskripsi' => 'IC Power asli untuk perbaikan mati total',
                'stok' => 3,
                'harga_beli' => 120000,
                'harga_jual' => 250000,
            ],
            [
                'nama_sparepart' => 'Back Glass iPhone 12 Pro',
                'kategori' => 'Body',
                'deskripsi' => 'Kaca belakang kualitas original',
                'stok' => 8,
                'harga_beli' => 250000,
                'harga_jual' => 450000,
            ],
            [
                'nama_sparepart' => 'Konektor Handsfree Universal',
                'kategori' => 'Component',
                'deskripsi' => 'Jack audio 3.5mm replacement',
                'stok' => 25,
                'harga_beli' => 5000,
                'harga_jual' => 25000,
            ],
            [
                'nama_sparepart' => 'LCD Touchscreen Redmi Note 10 Pro',
                'kategori' => 'Display',
                'deskripsi' => 'Layar LCD + Touchscreen Redmi Note 10 Pro kualitas premium',
                'stok' => 5,
                'harga_beli' => 230000,
                'harga_jual' => 250000,
            ],
            [
                'nama_sparepart' => 'Baterai Samsung Galaxy A12',
                'kategori' => 'Battery',
                'deskripsi' => 'Baterai Samsung Galaxy A12 kapasitas 5000mAh original OEM',
                'stok' => 8,
                'harga_beli' => 65000,
                'harga_jual' => 85000,
            ],
            [
                'nama_sparepart' => 'Flexibel Charger Board Oppo A53 2020',
                'kategori' => 'Component',
                'deskripsi' => 'Papan konektor charger plus mic Oppo A53 / A33 2020',
                'stok' => 10,
                'harga_beli' => 15000,
                'harga_jual' => 35000,
            ],
            [
                'nama_sparepart' => 'Kamera Belakang Xiaomi Redmi Note 8',
                'kategori' => 'Component',
                'deskripsi' => 'Modul kamera belakang utama Xiaomi Redmi Note 8',
                'stok' => 4,
                'harga_beli' => 50000,
                'harga_jual' => 70000,
            ],
            [
                'nama_sparepart' => 'Backdoor Casing Samsung Galaxy M21',
                'kategori' => 'Body',
                'deskripsi' => 'Tutup casing belakang Samsung Galaxy M21 presisi',
                'stok' => 6,
                'harga_beli' => 30000,
                'harga_jual' => 50000,
            ],
            [
                'nama_sparepart' => 'Kaca Kamera Belakang Realme 5 Pro',
                'kategori' => 'Body',
                'deskripsi' => 'Kaca pelindung lensa kamera belakang Realme 5 Pro dengan lem',
                'stok' => 15,
                'harga_beli' => 8000,
                'harga_jual' => 28000,
            ],
            [
                'nama_sparepart' => 'Flexibel Power Volume Vivo Y12/Y15/Y17',
                'kategori' => 'Component',
                'deskripsi' => 'Kabel flexibel tombol switch on off dan volume Vivo Y12 Y15 Y17',
                'stok' => 20,
                'harga_beli' => 10000,
                'harga_jual' => 30000,
            ],
            [
                'nama_sparepart' => 'IC Power PM8150',
                'kategori' => 'IC Chip',
                'deskripsi' => 'IC Power PM8150 untuk perbaikan tegangan ponsel Android flagship',
                'stok' => 3,
                'harga_beli' => 45000,
                'harga_jual' => 65000,
            ],
            [
                'nama_sparepart' => 'Buzzer Speaker Ringer Asus Max Pro M1',
                'kategori' => 'Component',
                'deskripsi' => 'Speaker musik / ringer buzzer bagian bawah Asus Zenfone Max Pro M1',
                'stok' => 7,
                'harga_beli' => 12000,
                'harga_jual' => 32000,
            ],
            [
                'nama_sparepart' => 'Konektor Charger Type-C Universal',
                'kategori' => 'Component',
                'deskripsi' => 'Konektor cas port USB Type-C solderan universal Android',
                'stok' => 50,
                'harga_beli' => 5000,
                'harga_jual' => 25000,
            ],
        ];

        foreach ($spareparts as $sp) {
            Sparepart::updateOrCreate(
                ['nama_sparepart' => $sp['nama_sparepart']],
                $sp
            );
        }
    }
}
