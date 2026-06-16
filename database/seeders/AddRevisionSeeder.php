<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class AddRevisionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $customers = User::where('role', 'customer')->get();
        $technicians = User::where('role', 'teknisi')->get();

        if ($customers->isEmpty() || $technicians->isEmpty()) {
            $this->command->error('Customers or technicians list is empty. Please run UserSeeder first.');
            return;
        }

        $failedServices = [
            [
                'device' => 'Samsung Galaxy S20',
                'keluhan' => 'Mati total setelah masuk air',
                'alasan' => 'CPU short circuit/konslet parah setelah terendam air laut.',
                'status' => 'tidak_bisa_diperbaiki'
            ],
            [
                'device' => 'iPhone X',
                'keluhan' => 'No signal / IMEI terblokir',
                'alasan' => 'Baseband IC rusak parah dan jalur pcb terkelupas.',
                'status' => 'tidak_bisa_diperbaiki'
            ],
            [
                'device' => 'Xiaomi Redmi Note 9',
                'keluhan' => 'Bootloop / Stuck logo',
                'alasan' => 'Chipset EMMC lemah/mati, tidak terbaca saat diflash.',
                'status' => 'tidak_bisa_diperbaiki'
            ],
            [
                'device' => 'Asus ROG Phone 5',
                'keluhan' => 'Mati total tiba-tiba saat main game',
                'alasan' => 'IC Power dan CPU short circuit parah akibat overheat.',
                'status' => 'tidak_bisa_diperbaiki'
            ],
        ];

        $returnedServices = [
            [
                'device' => 'iPhone 11 Pro',
                'keluhan' => 'Face ID tidak berfungsi',
                'alasan' => 'Pelanggan membatalkan perbaikan karena biaya penggantian modul kamera Truedepth terlalu mahal.',
                'status' => 'dikembalikan'
            ],
            [
                'device' => 'Samsung Galaxy Note 10+',
                'keluhan' => 'Back glass retak dan layar blank',
                'alasan' => 'Sparepart LCD original kosong dan pelanggan tidak bersedia menunggu indent.',
                'status' => 'dikembalikan'
            ],
            [
                'device' => 'iPad Air 4',
                'keluhan' => 'Konektor charger rusak',
                'alasan' => 'Unit diambil kembali oleh pelanggan sebelum dikerjakan karena butuh mendesak untuk kerja.',
                'status' => 'dikembalikan'
            ],
        ];

        $allMock = array_merge($failedServices, $returnedServices);

        foreach ($allMock as $index => $item) {
            $cust = $customers[$index % $customers->count()];
            $tech = $technicians[$index % $technicians->count()];
            $date = now()->subDays(rand(1, 5))->subMinutes(rand(10, 600));

            $prefix = 'TRX' . Carbon::parse($date)->format('Ymd');
            $noReferensi = $prefix . str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT);

            Service::create([
                'customer_id' => $cust->id,
                'teknisi_id' => $tech->id,
                'no_referensi' => $noReferensi,
                'jenis_perangkat' => $item['device'],
                'keluhan_utama' => $item['keluhan'],
                'status' => $item['status'],
                'keterangan_batal' => $item['alasan'],
                'biaya_jasa' => 0,
                'metode_pengiriman' => 'antar_langsung_offline',
                'created_at' => $date,
                'updated_at' => $date,
            ]);
        }

        $this->command->info('Successfully seeded 4 cannot be repaired services and 3 returned services.');
    }
}
