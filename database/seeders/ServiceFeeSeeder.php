<?php

namespace Database\Seeders;

use App\Models\ServiceFee;
use Illuminate\Database\Seeder;

class ServiceFeeSeeder extends Seeder
{
    public function run(): void
    {
        ServiceFee::create([
            'nama_biaya' => 'Pergantian LCD',
            'harga' => 25000,
            'estimasi_waktu' => 30,
        ]);

        ServiceFee::create([
            'nama_biaya' => 'Pergantian Baterai',
            'harga' => 30000,
            'estimasi_waktu' => 30,
        ]);
    }
}
