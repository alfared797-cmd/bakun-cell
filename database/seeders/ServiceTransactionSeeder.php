<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\ServiceDetail;
use App\Models\Sparepart;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class ServiceTransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Get existing customers and technicians
        $rizky = User::where('email', 'rizky@gmail.com')->first();
        $siti = User::where('email', 'siti@gmail.com')->first();
        $dewi = User::where('email', 'dewi@gmail.com')->first();
        $ahmad = User::where('email', 'ahmad@gmail.com')->first();
        
        $budi = User::where('email', 'budi@gmail.com')->first();
        $andi = User::where('email', 'andi@gmail.com')->first();

        // 2. Create 2 new offline customers
        $hendra = User::updateOrCreate(
            ['email' => 'hendra@gmail.com'],
            [
                'name' => 'Hendra Wijaya',
                'password' => Hash::make('password'),
                'role' => 'customer',
                'phone' => '085711223344',
                'email_verified_at' => now(),
            ]
        );

        $larasati = User::updateOrCreate(
            ['email' => 'larasati@gmail.com'],
            [
                'name' => 'Larasati Putri',
                'password' => Hash::make('password'),
                'role' => 'customer',
                'phone' => '085755667788',
                'email_verified_at' => now(),
            ]
        );

        // Get spare parts
        $lcdRedmi = Sparepart::where('nama_sparepart', 'LCD Touchscreen Redmi Note 10 Pro')->first();
        $batSamsung = Sparepart::where('nama_sparepart', 'Baterai Samsung Galaxy A12')->first();
        $flexOppo = Sparepart::where('nama_sparepart', 'Flexibel Charger Board Oppo A53 2020')->first();
        $camXiaomi = Sparepart::where('nama_sparepart', 'Kamera Belakang Xiaomi Redmi Note 8')->first();
        $backSamsung = Sparepart::where('nama_sparepart', 'Backdoor Casing Samsung Galaxy M21')->first();
        $flexVivo = Sparepart::where('nama_sparepart', 'Flexibel Power Volume Vivo Y12/Y15/Y17')->first();

        $today = Carbon::today()->format('Y-m-d');

        $servicesToSeed = [
            // 2 Online - Antar Langsung
            [
                'customer_id' => $rizky->id,
                'teknisi_id' => $budi->id,
                'no_referensi' => 'TRX' . Carbon::today()->format('Ymd') . '101',
                'jenis_perangkat' => 'Xiaomi Redmi Note 10 Pro',
                'keluhan_utama' => 'LCD blank hitam setelah jatuh',
                'status' => 'proses',
                'metode_pengiriman' => 'antar_langsung',
                'biaya_jasa' => 100000,
                'total_biaya' => 100000 + ($lcdRedmi ? $lcdRedmi->harga_jual : 250000),
                'created_at' => Carbon::createFromFormat('Y-m-d H:i:s', $today . ' 10:00:00'),
                'updated_at' => Carbon::createFromFormat('Y-m-d H:i:s', $today . ' 10:00:00'),
                'sparepart' => $lcdRedmi,
            ],
            [
                'customer_id' => $siti->id,
                'teknisi_id' => $andi->id,
                'no_referensi' => 'TRX' . Carbon::today()->format('Ymd') . '102',
                'jenis_perangkat' => 'Samsung Galaxy A12',
                'keluhan_utama' => 'Baterai cepat habis / drop',
                'status' => 'selesai',
                'metode_pengiriman' => 'antar_langsung',
                'biaya_jasa' => 50000,
                'total_biaya' => 50000 + ($batSamsung ? $batSamsung->harga_jual : 85000),
                'tanggal_mulai' => Carbon::createFromFormat('Y-m-d H:i:s', $today . ' 11:00:00'),
                'tanggal_selesai' => Carbon::createFromFormat('Y-m-d H:i:s', $today . ' 12:30:00'),
                'created_at' => Carbon::createFromFormat('Y-m-d H:i:s', $today . ' 10:45:00'),
                'updated_at' => Carbon::createFromFormat('Y-m-d H:i:s', $today . ' 12:30:00'),
                'sparepart' => $batSamsung,
            ],
            // 2 Online - Pickup
            [
                'customer_id' => $dewi->id,
                'teknisi_id' => $budi->id,
                'no_referensi' => 'TRX' . Carbon::today()->format('Ymd') . '103',
                'jenis_perangkat' => 'Oppo A53',
                'keluhan_utama' => 'Tidak bisa dicas / konektor longgar',
                'status' => 'proses',
                'metode_pengiriman' => 'pickup',
                'alamat_pickup' => 'Jl. Merdeka No. 12, Bandung',
                'waktu_pickup' => Carbon::createFromFormat('Y-m-d H:i:s', $today . ' 09:30:00'),
                'biaya_jasa' => 60000,
                'total_biaya' => 60000 + ($flexOppo ? $flexOppo->harga_jual : 35000),
                'created_at' => Carbon::createFromFormat('Y-m-d H:i:s', $today . ' 09:15:00'),
                'updated_at' => Carbon::createFromFormat('Y-m-d H:i:s', $today . ' 09:15:00'),
                'sparepart' => $flexOppo,
            ],
            [
                'customer_id' => $ahmad->id,
                'teknisi_id' => $andi->id,
                'no_referensi' => 'TRX' . Carbon::today()->format('Ymd') . '104',
                'jenis_perangkat' => 'Xiaomi Redmi Note 8',
                'keluhan_utama' => 'Kamera belakang buram / retak',
                'status' => 'selesai',
                'metode_pengiriman' => 'pickup',
                'alamat_pickup' => 'Jl. Sudirman No. 45, Bandung',
                'waktu_pickup' => Carbon::createFromFormat('Y-m-d H:i:s', $today . ' 13:00:00'),
                'biaya_jasa' => 80000,
                'total_biaya' => 80000 + ($camXiaomi ? $camXiaomi->harga_jual : 70000),
                'tanggal_mulai' => Carbon::createFromFormat('Y-m-d H:i:s', $today . ' 14:00:00'),
                'tanggal_selesai' => Carbon::createFromFormat('Y-m-d H:i:s', $today . ' 15:30:00'),
                'created_at' => Carbon::createFromFormat('Y-m-d H:i:s', $today . ' 11:15:00'),
                'updated_at' => Carbon::createFromFormat('Y-m-d H:i:s', $today . ' 15:30:00'),
                'sparepart' => $camXiaomi,
            ],
            // 2 Offline
            [
                'customer_id' => $hendra->id,
                'teknisi_id' => $budi->id,
                'no_referensi' => 'TRX' . Carbon::today()->format('Ymd') . '105',
                'jenis_perangkat' => 'Samsung Galaxy M21',
                'keluhan_utama' => 'Casing belakang pecah / retak',
                'status' => 'selesai',
                'metode_pengiriman' => 'antar_langsung_offline',
                'biaya_jasa' => 40000,
                'total_biaya' => 40000 + ($backSamsung ? $backSamsung->harga_jual : 50000),
                'tanggal_mulai' => Carbon::createFromFormat('Y-m-d H:i:s', $today . ' 16:30:00'),
                'tanggal_selesai' => Carbon::createFromFormat('Y-m-d H:i:s', $today . ' 17:30:00'),
                'created_at' => Carbon::createFromFormat('Y-m-d H:i:s', $today . ' 16:15:00'),
                'updated_at' => Carbon::createFromFormat('Y-m-d H:i:s', $today . ' 17:30:00'),
                'sparepart' => $backSamsung,
            ],
            [
                'customer_id' => $larasati->id,
                'teknisi_id' => $andi->id,
                'no_referensi' => 'TRX' . Carbon::today()->format('Ymd') . '106',
                'jenis_perangkat' => 'Vivo Y12',
                'keluhan_utama' => 'Tombol power keras / tidak fungsi',
                'status' => 'proses',
                'metode_pengiriman' => 'antar_langsung_offline',
                'biaya_jasa' => 50000,
                'total_biaya' => 50000 + ($flexVivo ? $flexVivo->harga_jual : 30000),
                'created_at' => Carbon::createFromFormat('Y-m-d H:i:s', $today . ' 18:30:00'),
                'updated_at' => Carbon::createFromFormat('Y-m-d H:i:s', $today . ' 18:30:00'),
                'sparepart' => $flexVivo,
            ],
        ];

        foreach ($servicesToSeed as $sData) {
            $sparepart = $sData['sparepart'];
            unset($sData['sparepart']);

            $service = Service::updateOrCreate(
                ['no_referensi' => $sData['no_referensi']],
                $sData
            );

            // Add service details if spare part is available
            if ($sparepart) {
                ServiceDetail::updateOrCreate(
                    [
                        'service_id' => $service->id,
                        'sparepart_id' => $sparepart->id,
                    ],
                    [
                        'jumlah' => 1,
                        'harga_satuan' => $sparepart->harga_jual,
                        'subtotal' => $sparepart->harga_jual,
                    ]
                );
            }
        }
    }
}
