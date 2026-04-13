<?php

namespace Database\Seeders;

use App\Models\Warranty;
use Illuminate\Database\Seeder;

class WarrantySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $warranties = [
            [
                'kategori_garansi' => 'Coba Tempat',
                'deskripsi_garansi' => 'Garansi hanya berlaku saat pengetesan di toko.',
                'masa_berlaku_hari' => 0,
            ],
            [
                'kategori_garansi' => 'Software / Flash',
                'deskripsi_garansi' => 'Garansi untuk perbaikan sistem, tidak termasuk hardware.',
                'masa_berlaku_hari' => 7,
            ],
            [
                'kategori_garansi' => 'Servis Ringan',
                'deskripsi_garansi' => 'Garansi untuk pengerjaan standar (Baterai, Konektor Cas).',
                'masa_berlaku_hari' => 30,
            ],
            [
                'kategori_garansi' => 'Servis Berat',
                'deskripsi_garansi' => 'Garansi untuk pengerjaan mesin atau layar original.',
                'masa_berlaku_hari' => 90,
            ],
            [
                'kategori_garansi' => 'Garansi Full',
                'deskripsi_garansi' => 'Garansi menyeluruh untuk perangkat tertentu.',
                'masa_berlaku_hari' => 180,
            ],
        ];

        foreach ($warranties as $w) {
            Warranty::create($w);
        }
    }
}
