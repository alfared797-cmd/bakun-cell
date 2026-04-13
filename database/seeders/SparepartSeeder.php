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
        ];

        foreach ($spareparts as $sp) {
            Sparepart::create($sp);
        }
    }
}
