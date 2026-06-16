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
                'kategori_garansi' => 'Ringan',
                'deskripsi_garansi' => 'Garansi standard pengerjaan ringan.',
                'masa_berlaku_hari' => 30,
            ],
            [
                'kategori_garansi' => 'Sedang',
                'deskripsi_garansi' => 'Garansi standard pengerjaan sedang.',
                'masa_berlaku_hari' => 60,
            ],
            [
                'kategori_garansi' => 'Berat',
                'deskripsi_garansi' => 'Garansi standard pengerjaan berat.',
                'masa_berlaku_hari' => 90,
            ],
        ];

        foreach ($warranties as $w) {
            Warranty::updateOrCreate(
                ['kategori_garansi' => $w['kategori_garansi']],
                $w
            );
        }
    }
}
