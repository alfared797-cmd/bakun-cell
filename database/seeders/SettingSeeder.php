<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Setting::updateOrCreate(
            ['key' => 'shop_latitude'],
            ['value' => '-7.940102']
        );
        \App\Models\Setting::updateOrCreate(
            ['key' => 'shop_longitude'],
            ['value' => '111.971311']
        );
        \App\Models\Setting::updateOrCreate(
            ['key' => 'default_biaya_cek_awal'],
            ['value' => '20000']
        );
    }
}
