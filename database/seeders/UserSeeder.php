<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Admin
        User::create([
            'name' => 'Admin Bakun Cell',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '081234567890',
            'email_verified_at' => now(),
        ]);

        // 2. Technicians
        $technicians = [
            ['name' => 'Budi Santoso', 'email' => 'budi@gmail.com'],
            ['name' => 'Andi Wijaya', 'email' => 'andi@gmail.com'],
        ];

        foreach ($technicians as $tech) {
            User::create([
                'name' => $tech['name'],
                'email' => $tech['email'],
                'password' => Hash::make('password'),
                'role' => 'teknisi',
                'phone' => '0822' . rand(10000000, 99999999),
                'email_verified_at' => now(),
            ]);
        }

        // 2.5 Couriers
        $couriers = [
            ['name' => 'Feri Kurir', 'email' => 'feri@gmail.com'],
            ['name' => 'Guntur Kurir', 'email' => 'guntur@gmail.com'],
        ];

        foreach ($couriers as $cour) {
            User::create([
                'name' => $cour['name'],
                'email' => $cour['email'],
                'password' => Hash::make('password'),
                'role' => 'kurir',
                'phone' => '0899' . rand(10000000, 99999999),
                'email_verified_at' => now(),
            ]);
        }

        // 3. Customers
        $customers = [
            ['name' => 'Rizky Pratama', 'email' => 'rizky@gmail.com'],
            ['name' => 'Siti Aminah', 'email' => 'siti@gmail.com'],
            ['name' => 'Dewi Lestari', 'email' => 'dewi@gmail.com'],
            ['name' => 'Ahmad Fauzi', 'email' => 'ahmad@gmail.com'],
        ];

        foreach ($customers as $cust) {
            User::create([
                'name' => $cust['name'],
                'email' => $cust['email'],
                'password' => Hash::make('password'),
                'role' => 'customer',
                'phone' => '0853' . rand(10000000, 99999999),
                'email_verified_at' => now(),
            ]);
        }
    }
}
