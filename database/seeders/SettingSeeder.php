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
        \App\Models\Setting::updateOrCreate(
            ['key' => 'bank_bri_norek'],
            ['value' => '627501024494537']
        );
        \App\Models\Setting::updateOrCreate(
            ['key' => 'bank_bca_norek'],
            ['value' => '004541967316']
        );
        \App\Models\Setting::updateOrCreate(
            ['key' => 'wallet_number'],
            ['value' => '082335416749']
        );
        \App\Models\Setting::updateOrCreate(
            ['key' => 'payment_owner_name'],
            ['value' => 'Yosanda Nurfriyandika']
        );
        \App\Models\Setting::updateOrCreate(
            ['key' => 'dp_percentage'],
            ['value' => '50']
        );
    }
}
