<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\User;
use App\Models\Warranty;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $customers = User::where('role', 'customer')->get();
        $technicians = User::where('role', 'teknisi')->get();
        $warranties = Warranty::all();

        if ($customers->isEmpty() || $technicians->isEmpty()) {
            return;
        }

        $services = [
            [
                'customer_id' => $customers[0]->id,
                'teknisi_id' => $technicians[0]->id,
                'jenis_perangkat' => 'iPhone 11',
                'keluhan_utama' => 'Layar bergaris dan pecah',
                'status' => 'selesai',
                'biaya_jasa' => 250000,
                'total_biaya' => 1250000,
                'warranty_id' => $warranties->where('kategori_garansi', 'Servis Berat')->first()->id ?? null,
                'created_at' => now()->subDays(10),
            ],
            [
                'customer_id' => $customers[1]->id,
                'teknisi_id' => $technicians[1]->id,
                'jenis_perangkat' => 'Samsung A51',
                'keluhan_utama' => 'Baterai boros dan kembung',
                'status' => 'selesai',
                'biaya_jasa' => 100000,
                'total_biaya' => 450000,
                'warranty_id' => $warranties->where('kategori_garansi', 'Servis Ringan')->first()->id ?? null,
                'created_at' => now()->subDays(5),
            ],
            [
                'customer_id' => $customers[2]->id,
                'teknisi_id' => $technicians[0]->id,
                'jenis_perangkat' => 'Xiaomi Note 10',
                'keluhan_utama' => 'Mati total setelah jatuh',
                'status' => 'proses',
                'biaya_jasa' => 200000,
                'total_biaya' => 200000,
                'created_at' => now()->subDays(2),
            ],
            [
                'customer_id' => $customers[3]->id,
                'teknisi_id' => null,
                'jenis_perangkat' => 'iPhone 12 Pro',
                'keluhan_utama' => 'Kaca belakang retak seribu',
                'status' => 'pending',
                'biaya_jasa' => 0,
                'total_biaya' => 0,
                'created_at' => now(),
            ],
            [
                'customer_id' => $customers[0]->id,
                'teknisi_id' => $technicians[1]->id,
                'jenis_perangkat' => 'Redmi 9',
                'keluhan_utama' => 'Lupa pola / PIN',
                'status' => 'selesai',
                'biaya_jasa' => 75000,
                'total_biaya' => 75000,
                'warranty_id' => $warranties->where('kategori_garansi', 'Software / Flash')->first()->id ?? null,
                'created_at' => now()->subDays(15),
            ],
        ];

        foreach ($services as $s) {
            $prefix = 'TRX' . Carbon::parse($s['created_at'])->format('Ymd');
            $s['no_referensi'] = $prefix . str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT);
            Service::create($s);
        }
    }
}
