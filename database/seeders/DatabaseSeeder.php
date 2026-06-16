<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            SparepartSeeder::class,
            WarrantySeeder::class,
            ServiceSeeder::class,
            SettingSeeder::class,
            ServiceTransactionSeeder::class,
        ]);
    }
}
