<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Models\User;
use App\Models\Setting;
use App\Models\Warranty;
use App\Models\ServiceFee;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServiceRevisionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Seed settings
        Setting::create(['key' => 'shop_latitude', 'value' => '-7.940102']);
        Setting::create(['key' => 'shop_longitude', 'value' => '111.971311']);
        Setting::create(['key' => 'default_biaya_cek_awal', 'value' => '20000']);

        // Seed warranties
        Warranty::create([
            'kategori_garansi' => 'Ringan',
            'deskripsi_garansi' => 'Garansi standard 30 hari',
            'masa_berlaku_hari' => 30
        ]);
        Warranty::create([
            'kategori_garansi' => 'Sedang',
            'deskripsi_garansi' => 'Garansi sedang 60 hari',
            'masa_berlaku_hari' => 60
        ]);
        Warranty::create([
            'kategori_garansi' => 'Berat',
            'deskripsi_garansi' => 'Garansi berat 90 hari',
            'masa_berlaku_hari' => 90
        ]);
    }

    public function test_calculate_distance_formula()
    {
        // Check distance calculation
        // Shop to nearby location
        $lat1 = -7.940102;
        $lon1 = 111.971311;
        $lat2 = -7.943000;
        $lon2 = 111.973000;

        $distance = Service::calculateDistance($lat1, $lon1, $lat2, $lon2);
        $this->assertGreaterThan(0, $distance);
        $this->assertLessThan(2, $distance); // should be around 0.45 km
    }

    public function test_pickup_fee_calculation()
    {
        // 0 km or negative -> 0
        $this->assertEquals(0, Service::getPickupFee(0));
        // <= 5 km -> 5000
        $this->assertEquals(5000, Service::getPickupFee(4.5));
        // <= 10 km -> 10000
        $this->assertEquals(10000, Service::getPickupFee(8.2));
        // <= 20 km -> 15000
        $this->assertEquals(15000, Service::getPickupFee(15));
        // > 20 km -> 15000 + 5000 per 5 km
        $this->assertEquals(20000, Service::getPickupFee(21));
        $this->assertEquals(25000, Service::getPickupFee(28));
    }

    public function test_service_observer_computes_fields_on_pickup()
    {
        $customer = User::create([
            'name' => 'Customer User',
            'email' => 'customer@test.com',
            'phone' => '081234567890',
            'password' => bcrypt('password'),
            'role' => 'customer'
        ]);

        // Nearby point
        $service = Service::create([
            'customer_id' => $customer->id,
            'no_referensi' => 'SRV-001',
            'jenis_perangkat' => 'iPhone 13',
            'keluhan_utama' => 'Layar Pecah',
            'metode_pengiriman' => 'pickup',
            'latitude' => -7.943000,
            'longitude' => 111.973000,
            'status' => 'pending',
            'biaya_jasa' => 0,
        ]);

        $this->assertGreaterThan(0, $service->jarak_lokasi);
        $this->assertEquals(5000, $service->biaya_antar_jemput);
        $this->assertEquals(20000, $service->biaya_cek_awal);
    }

    public function test_service_observer_computes_fields_on_dropoff()
    {
        $customer = User::create([
            'name' => 'Customer User',
            'email' => 'customer@test.com',
            'phone' => '081234567890',
            'password' => bcrypt('password'),
            'role' => 'customer'
        ]);

        $service = Service::create([
            'customer_id' => $customer->id,
            'no_referensi' => 'SRV-002',
            'jenis_perangkat' => 'iPhone 13',
            'keluhan_utama' => 'Layar Pecah',
            'metode_pengiriman' => 'dropoff',
            'status' => 'pending',
            'biaya_jasa' => 0,
        ]);

        $this->assertEquals(0, $service->jarak_lokasi);
        $this->assertEquals(0, $service->biaya_antar_jemput);
        $this->assertEquals(20000, $service->biaya_cek_awal);
    }

    public function test_auto_warranty_mapping()
    {
        $customer = User::create([
            'name' => 'Customer User',
            'email' => 'customer@test.com',
            'phone' => '081234567890',
            'password' => bcrypt('password'),
            'role' => 'customer'
        ]);

        $service = Service::create([
            'customer_id' => $customer->id,
            'no_referensi' => 'SRV-003',
            'jenis_perangkat' => 'iPhone 13',
            'keluhan_utama' => 'Layar Pecah',
            'metode_pengiriman' => 'dropoff',
            'kategori_kerusakan' => 'ringan',
            'status' => 'pending',
            'biaya_jasa' => 0,
        ]);

        $warranty = Warranty::where('kategori_garansi', 'Ringan')->first();
        $this->assertEquals($warranty->id, $service->warranty_id);
    }

    public function test_sla_calculation_when_status_changes_to_perbaikan()
    {
        $customer = User::create([
            'name' => 'Customer User',
            'email' => 'customer@test.com',
            'phone' => '081234567890',
            'password' => bcrypt('password'),
            'role' => 'customer'
        ]);

        $service = Service::create([
            'customer_id' => $customer->id,
            'no_referensi' => 'SRV-004',
            'jenis_perangkat' => 'iPhone 13',
            'keluhan_utama' => 'Mati Total',
            'metode_pengiriman' => 'dropoff',
            'kategori_kerusakan' => 'berat',
            'status' => 'pending',
            'biaya_jasa' => 0,
        ]);

        $this->assertNull($service->deadline_perbaikan);

        $service->status = 'perbaikan';
        $service->save();

        $this->assertNotNull($service->deadline_perbaikan);
        $this->assertEquals(now()->addDays(7)->toDateString(), $service->deadline_perbaikan->toDateString());
    }

    public function test_total_biaya_recalculation_on_rejection_or_cancellation()
    {
        $customer = User::create([
            'name' => 'Customer User',
            'email' => 'customer@test.com',
            'phone' => '081234567890',
            'password' => bcrypt('password'),
            'role' => 'customer'
        ]);

        $service = Service::create([
            'customer_id' => $customer->id,
            'no_referensi' => 'SRV-005',
            'jenis_perangkat' => 'iPhone 13',
            'keluhan_utama' => 'Mati Total',
            'metode_pengiriman' => 'pickup',
            'latitude' => -7.943000,
            'longitude' => 111.973000,
            'biaya_jasa' => 150000,
            'status' => 'pending',
        ]);

        // When persetujuan_biaya is pending, total_biaya = biaya_jasa + pickup fee
        // (150000 + 5000 = 155000)
        $this->assertEquals(155000, $service->total_biaya);

        // When persetujuan_biaya is rejected/tolak, total_biaya = biaya_cek_awal + pickup fee
        // (20000 + 5000 = 25000)
        $service->persetujuan_biaya = 'tolak';
        $service->save();

        $this->assertEquals(25000, $service->total_biaya);
    }

    public function test_queue_recalculation_for_technician()
    {
        $customer = User::create([
            'name' => 'Customer User',
            'email' => 'customer@test.com',
            'phone' => '081234567890',
            'password' => bcrypt('password'),
            'role' => 'customer'
        ]);

        $teknisi = User::create([
            'name' => 'Teknisi User',
            'email' => 'teknisi@test.com',
            'phone' => '081234567891',
            'password' => bcrypt('password'),
            'role' => 'teknisi'
        ]);

        $fee1 = ServiceFee::create(['nama_biaya' => 'Ganti Baterai', 'harga' => 50000, 'estimasi_waktu' => 30]);
        $fee2 = ServiceFee::create(['nama_biaya' => 'Ganti Layar', 'harga' => 100000, 'estimasi_waktu' => 45]);

        $service1 = Service::create([
            'customer_id' => $customer->id,
            'no_referensi' => 'SRV-006',
            'jenis_perangkat' => 'iPhone 13',
            'keluhan_utama' => 'Baterai Kembung',
            'metode_pengiriman' => 'dropoff',
            'status' => 'penugasan',
            'teknisi_id' => $teknisi->id,
            'biaya_jasa' => 0,
        ]);
        $service1->serviceFees()->attach($fee1);

        $service2 = Service::create([
            'customer_id' => $customer->id,
            'no_referensi' => 'SRV-007',
            'jenis_perangkat' => 'Xiaomi Mi 11',
            'keluhan_utama' => 'Layar Pecah',
            'metode_pengiriman' => 'dropoff',
            'status' => 'penugasan',
            'teknisi_id' => $teknisi->id,
            'biaya_jasa' => 0,
        ]);
        $service2->serviceFees()->attach($fee2);

        // Run queue recalculation explicitly or via observer trigger
        Service::recalculateQueue($teknisi->id);

        $service1->refresh();
        $service2->refresh();

        $this->assertEquals(1, $service1->no_antrian);
        $this->assertEquals(2, $service2->no_antrian);

        $this->assertNotNull($service1->estimasi_selesai);
        $this->assertNotNull($service2->estimasi_selesai);

        // service2's estimated complete time should be 45 minutes after service1's estimated complete time
        $diffMinutes = abs($service2->estimasi_selesai->diffInMinutes($service1->estimasi_selesai));
        $this->assertEquals(45, $diffMinutes);

        // Add a third service scheduled for tomorrow (should reset to antrian 1)
        $service3 = Service::create([
            'customer_id' => $customer->id,
            'no_referensi' => 'SRV-008',
            'jenis_perangkat' => 'iPhone 12',
            'keluhan_utama' => 'Kamera Buram',
            'metode_pengiriman' => 'pickup',
            'waktu_pickup' => now()->addDay()->setTime(13, 0, 0),
            'status' => 'penugasan',
            'teknisi_id' => $teknisi->id,
            'biaya_jasa' => 0,
        ]);
        $service3->serviceFees()->attach($fee1);

        Service::recalculateQueue($teknisi->id);
        $service3->refresh();

        $this->assertEquals(1, $service3->no_antrian);
    }

    public function test_customer_can_schedule_pickup_with_new_sessions()
    {
        $user = User::create([
            'name' => 'Customer User',
            'email' => 'customer_new@test.com',
            'phone' => '081234567895',
            'password' => bcrypt('password'),
            'role' => 'customer'
        ]);

        $response = $this->actingAs($user)->post(route('customer.services.store'), [
            'jenis_perangkat' => 'Samsung Galaxy S22',
            'keluhan_utama' => 'Layar bergaris',
            'metode_pengiriman' => 'pickup',
            'alamat_pickup' => 'Jl. Sudirman No. 12',
            'pickup_date' => now()->addDay()->toDateString(),
            'pickup_time' => '13-15',
        ]);

        $response->assertRedirect(route('customer.services.index'));
        $this->assertDatabaseHas('services', [
            'customer_id' => $user->id,
            'metode_pengiriman' => 'pickup',
            'waktu_pickup' => now()->addDay()->toDateString() . ' 13:00:00',
        ]);
    }

    public function test_admin_creates_offline_service_creates_customer_with_phone_email()
    {
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@test.com',
            'phone' => '081234567891',
            'password' => bcrypt('password'),
            'role' => 'admin'
        ]);

        $teknisi = User::create([
            'name' => 'Teknisi User',
            'email' => 'teknisi@test.com',
            'phone' => '081234567892',
            'password' => bcrypt('password'),
            'role' => 'teknisi'
        ]);

        $response = $this->actingAs($admin)->post(route('admin.services.store_offline'), [
            'customer_name' => 'Radar Customer',
            'customer_phone' => '082765437658',
            'jenis_perangkat' => 'Xiaomi Redmi Note 10',
            'keluhan_utama' => 'Mati total',
            'teknisi_id' => $teknisi->id,
        ]);

        $response->assertRedirect(route('admin.services.index'));
        
        $customer = User::where('phone', '082765437658')->first();
        $this->assertNotNull($customer);
        $this->assertEquals('082765437658@gmail.com', $customer->email);

        $service = Service::where('customer_id', $customer->id)->first();
        $this->assertNotNull($service);
        $this->assertEquals('antar_langsung_offline', $service->metode_pengiriman);
    }

    public function test_admin_reports_bypasses_date_filters_for_pending_and_proses()
    {
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin_rep@test.com',
            'phone' => '081234567894',
            'password' => bcrypt('password'),
            'role' => 'admin'
        ]);

        $customer = User::create([
            'name' => 'Customer User',
            'email' => 'cust_rep@test.com',
            'phone' => '081234567895',
            'password' => bcrypt('password'),
            'role' => 'customer'
        ]);

        // Create a service in the past with pending status
        $s1 = Service::create([
            'customer_id' => $customer->id,
            'no_referensi' => 'SRV-REP-01',
            'jenis_perangkat' => 'Phone A',
            'keluhan_utama' => 'Broken',
            'status' => 'pending',
            'biaya_jasa' => 0,
            'created_at' => now()->subDays(30)
        ]);

        // Create a service today with perbaikan status (which is a process status)
        $s2 = Service::create([
            'customer_id' => $customer->id,
            'no_referensi' => 'SRV-REP-02',
            'jenis_perangkat' => 'Phone B',
            'keluhan_utama' => 'Broken 2',
            'status' => 'perbaikan',
            'biaya_jasa' => 0,
            'created_at' => now()
        ]);

        // Query reports for pending with today's date range - should ignore dates and return $s1
        $response1 = $this->actingAs($admin)->get(route('admin.reports.generate', [
            'type' => 'service',
            'status' => 'pending',
            'start_date' => now()->subDay()->toDateString(),
            'end_date' => now()->toDateString()
        ]));

        $response1->assertStatus(200);
        $results1 = $response1->viewData('results');
        $this->assertCount(1, $results1);
        $this->assertEquals($s1->id, $results1->first()->id);

        // Query reports for proses with past date range - should ignore dates and return $s2
        $response2 = $this->actingAs($admin)->get(route('admin.reports.generate', [
            'type' => 'service',
            'status' => 'proses',
            'start_date' => now()->subDays(40)->toDateString(),
            'end_date' => now()->subDays(20)->toDateString()
        ]));

        $response2->assertStatus(200);
        $results2 = $response2->viewData('results');
        $this->assertCount(1, $results2);
        $this->assertEquals($s2->id, $results2->first()->id);
    }

    public function test_admin_reports_new_statuses()
    {
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin_rep2@test.com',
            'phone' => '081234567896',
            'password' => bcrypt('password'),
            'role' => 'admin'
        ]);

        $customer = User::create([
            'name' => 'Customer User',
            'email' => 'cust_rep2@test.com',
            'phone' => '081234567897',
            'password' => bcrypt('password'),
            'role' => 'customer'
        ]);

        $s1 = Service::create([
            'customer_id' => $customer->id,
            'no_referensi' => 'SRV-REP-03',
            'jenis_perangkat' => 'Phone C',
            'keluhan_utama' => 'Broken 3',
            'status' => 'tidak_bisa_diperbaiki',
            'biaya_jasa' => 0,
            'created_at' => now()
        ]);

        $s2 = Service::create([
            'customer_id' => $customer->id,
            'no_referensi' => 'SRV-REP-04',
            'jenis_perangkat' => 'Phone D',
            'keluhan_utama' => 'Broken 4',
            'status' => 'dikembalikan',
            'biaya_jasa' => 0,
            'created_at' => now()
        ]);

        // 1. Check reports table generation for tidak_bisa_diperbaiki
        $response = $this->actingAs($admin)->get(route('admin.reports.generate', [
            'type' => 'service',
            'status' => 'tidak_bisa_diperbaiki',
            'start_date' => now()->subDay()->toDateString(),
            'end_date' => now()->toDateString()
        ]));

        $response->assertStatus(200);
        $response->assertSee('Tidak Bisa Diperbaiki');
        $response->assertSee('tidak bisa diperbaiki');
        $this->assertCount(1, $response->viewData('results'));

        // 2. Check reports table generation for dikembalikan
        $response2 = $this->actingAs($admin)->get(route('admin.reports.generate', [
            'type' => 'service',
            'status' => 'dikembalikan',
            'start_date' => now()->subDay()->toDateString(),
            'end_date' => now()->toDateString()
        ]));

        $response2->assertStatus(200);
        $response2->assertSee('dikembalikan');
        $this->assertCount(1, $response2->viewData('results'));

        // 3. Test PDF export view rendering without underscores
        $responsePdf = $this->actingAs($admin)->get(route('admin.reports.export', [
            'type' => 'service',
            'format' => 'pdf',
            'status' => 'tidak_bisa_diperbaiki',
            'start_date' => now()->subDay()->toDateString(),
            'end_date' => now()->toDateString()
        ]));
        $responsePdf->assertStatus(200);
        // Note: PDF output content is binary pdf stream, but let's check view variables or render directly if needed.
        // Actually, we can test GeneralExport maps properly
        $export = new \App\Exports\GeneralExport(collect([$s1, $s2]), 'service');
        $row1 = $export->map($s1);
        $row2 = $export->map($s2);

        $this->assertEquals('Tidak Bisa Diperbaiki', $row1[6]);
        $this->assertEquals('Dikembalikan', $row2[6]);
    }

    public function test_admin_reports_warranty_module()
    {
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin_rep3@test.com',
            'phone' => '081234567898',
            'password' => bcrypt('password'),
            'role' => 'admin'
        ]);

        $customer = User::create([
            'name' => 'Customer User',
            'email' => 'cust_rep3@test.com',
            'phone' => '081234567899',
            'password' => bcrypt('password'),
            'role' => 'customer'
        ]);

        $warranty = Warranty::first(); // Standard 30 days seeded in setUp

        // Completed service with active warranty (5 days ago, valid for 30 days)
        $activeService = Service::create([
            'customer_id' => $customer->id,
            'no_referensi' => 'SRV-ACT-01',
            'jenis_perangkat' => 'Phone X',
            'keluhan_utama' => 'Broken X',
            'status' => 'selesai',
            'biaya_jasa' => 100000,
            'warranty_id' => $warranty->id,
            'tanggal_selesai' => now()->subDays(5),
            'created_at' => now()->subDays(5)
        ]);

        // Completed service with expired warranty (40 days ago, valid for 30 days)
        $expiredService = Service::create([
            'customer_id' => $customer->id,
            'no_referensi' => 'SRV-EXP-01',
            'jenis_perangkat' => 'Phone Y',
            'keluhan_utama' => 'Broken Y',
            'status' => 'selesai',
            'biaya_jasa' => 100000,
            'warranty_id' => $warranty->id,
            'tanggal_selesai' => now()->subDays(40),
            'created_at' => now()->subDays(40)
        ]);

        // Completed service with active warranty that starts a claim
        $claimServiceOriginal = Service::create([
            'customer_id' => $customer->id,
            'no_referensi' => 'SRV-CLM-ORG',
            'jenis_perangkat' => 'Phone Z',
            'keluhan_utama' => 'Layar berkedip',
            'status' => 'claim garansi',
            'biaya_jasa' => 100000,
            'warranty_id' => $warranty->id,
            'tanggal_selesai' => now()->subDays(2),
            'created_at' => now()->subDays(2)
        ]);

        // Claim in progress (incoming claim)
        $claimServiceNew = Service::create([
            'customer_id' => $customer->id,
            'no_referensi' => 'SRV-CLM-NEW',
            'jenis_perangkat' => 'Phone Z',
            'keluhan_utama' => 'Klaim Garansi',
            'status' => 'proses',
            'biaya_jasa' => 0,
        ]);

        $incomingClaim = \App\Models\WarrantyClaim::create([
            'service_id' => $claimServiceOriginal->id,
            'new_service_id' => $claimServiceNew->id,
            'keluhan' => 'Layar masih kedip',
            'status' => 'proses',
        ]);

        // Claim completed (history claim)
        $historyClaim = \App\Models\WarrantyClaim::create([
            'service_id' => $activeService->id,
            'keluhan' => 'Tombol keras',
            'status' => 'selesai',
        ]);

        // 1. Verify 'aktif' status report
        $response = $this->actingAs($admin)->get(route('admin.reports.generate', [
            'type' => 'garansi',
            'status' => 'aktif',
        ]));
        $response->assertStatus(200);
        $response->assertSee('SRV-ACT-01');
        $response->assertDontSee('SRV-EXP-01');
        $this->assertCount(1, $response->viewData('results'));

        // 2. Verify 'masuk' status report
        $response2 = $this->actingAs($admin)->get(route('admin.reports.generate', [
            'type' => 'garansi',
            'status' => 'masuk',
        ]));
        $response2->assertStatus(200);
        $response2->assertSee('SRV-CLM-ORG');
        $response2->assertDontSee('SRV-ACT-01');
        $this->assertCount(1, $response2->viewData('results'));

        // 3. Verify 'riwayat' status report
        $response3 = $this->actingAs($admin)->get(route('admin.reports.generate', [
            'type' => 'garansi',
            'status' => 'riwayat',
        ]));
        $response3->assertStatus(200);
        $response3->assertSee('SRV-ACT-01');
        $response3->assertDontSee('SRV-CLM-ORG');
        $this->assertCount(1, $response3->viewData('results'));

        // 4. Verify GeneralExport maps objects of both types correctly
        $export = new \App\Exports\GeneralExport(collect([$activeService, $incomingClaim]), 'garansi');
        $row1 = $export->map($activeService);
        $row2 = $export->map($incomingClaim);
        $this->assertEquals('Aktif', $row1[6]);
        $this->assertEquals('Proses', $row2[6]);
    }

    public function test_admin_reports_teknisi_performance_breakdown()
    {
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin_rep4@test.com',
            'phone' => '081234567810',
            'password' => bcrypt('password'),
            'role' => 'admin'
        ]);

        $teknisi = User::create([
            'name' => 'Teknisi A',
            'email' => 'teknisi_a@test.com',
            'phone' => '081234567811',
            'password' => bcrypt('password'),
            'role' => 'teknisi'
        ]);

        $customer = User::create([
            'name' => 'Customer A',
            'email' => 'customer_a@test.com',
            'phone' => '081234567812',
            'password' => bcrypt('password'),
            'role' => 'customer'
        ]);

        // 1. Ringan task
        Service::create([
            'customer_id' => $customer->id,
            'teknisi_id' => $teknisi->id,
            'no_referensi' => 'SRV-TK-01',
            'jenis_perangkat' => 'Device 1',
            'keluhan_utama' => 'Layar bergaris',
            'kategori_kerusakan' => 'ringan',
            'status' => 'selesai',
            'biaya_jasa' => 50000,
        ]);

        // 2. Sedang task
        Service::create([
            'customer_id' => $customer->id,
            'teknisi_id' => $teknisi->id,
            'no_referensi' => 'SRV-TK-02',
            'jenis_perangkat' => 'Device 2',
            'keluhan_utama' => 'Baterai drop',
            'kategori_kerusakan' => 'sedang',
            'status' => 'selesai',
            'biaya_jasa' => 100000,
        ]);

        // 3. Berat task
        Service::create([
            'customer_id' => $customer->id,
            'teknisi_id' => $teknisi->id,
            'no_referensi' => 'SRV-TK-03',
            'jenis_perangkat' => 'Device 3',
            'keluhan_utama' => 'Mati total',
            'kategori_kerusakan' => 'berat',
            'status' => 'perbaikan',
            'biaya_jasa' => 0,
        ]);

        // 4. Claim task
        Service::create([
            'customer_id' => $customer->id,
            'teknisi_id' => $teknisi->id,
            'no_referensi' => 'SRV-TK-04',
            'jenis_perangkat' => 'Device 4',
            'keluhan_utama' => 'Klaim Garansi',
            'status' => 'claim garansi',
            'biaya_jasa' => 0,
        ]);

        // Request reports teknisi page
        $response = $this->actingAs($admin)->get(route('admin.reports.generate', [
            'type' => 'teknisi',
        ]));

        $response->assertStatus(200);
        
        $results = $response->viewData('results');
        $this->assertCount(1, $results);
        $t = $results->first();

        $this->assertEquals(4, $t->total_tasks);
        $this->assertEquals(2, $t->completed_tasks);
        $this->assertEquals(2, $t->active_tasks);
        $this->assertEquals(1, $t->ringan_tasks);
        $this->assertEquals(1, $t->sedang_tasks);
        $this->assertEquals(1, $t->berat_tasks);
        $this->assertEquals(1, $t->claim_tasks);

        // Verify excel export map
        $export = new \App\Exports\GeneralExport(collect([$t]), 'teknisi');
        $row = $export->map($t);
        $this->assertEquals(1, $row[5]); // ringan
        $this->assertEquals(1, $row[6]); // sedang
        $this->assertEquals(1, $row[7]); // berat
        $this->assertEquals(1, $row[8]); // claim
    }

    public function test_customer_confirms_pickup_unit_received()
    {
        $customer = User::create([
            'name' => 'Customer User',
            'email' => 'customer_recv@test.com',
            'phone' => '081234567815',
            'password' => bcrypt('password'),
            'role' => 'customer'
        ]);

        $service = Service::create([
            'customer_id' => $customer->id,
            'no_referensi' => 'SRV-RECV-01',
            'jenis_perangkat' => 'Phone X',
            'keluhan_utama' => 'Layar bergaris',
            'metode_pengiriman' => 'pickup',
            'status' => 'kurir_mengembalikan',
            'biaya_jasa' => 0,
        ]);

        // 1. Visit details page as customer, verify button and notice text exist
        $response = $this->actingAs($customer)->get(route('customer.services.show', $service->id));
        $response->assertStatus(200);
        $response->assertSee('Konfirmasi Perangkat Diterima');
        $response->assertSee('Harap lakukan konfirmasi penerimaan hanya setelah Anda menerima perangkat fisik Anda');

        // 2. Post to confirm receipt route
        $responsePost = $this->actingAs($customer)->post(route('customer.services.receive_unit', $service->id));
        $responsePost->assertRedirect();
        
        $service->refresh();
        $this->assertEquals('pelanggan_menerima', $service->status);
    }

    public function test_offline_service_cost_approval_flow()
    {
        $customer = User::create([
            'name' => 'Offline Customer',
            'email' => 'off_cust@test.com',
            'phone' => '081234567899',
            'password' => bcrypt('password'),
            'role' => 'customer'
        ]);

        $teknisi = User::create([
            'name' => 'Teknisi User',
            'email' => 'teknisi_off@test.com',
            'phone' => '081234567892',
            'password' => bcrypt('password'),
            'role' => 'teknisi'
        ]);

        $fee = ServiceFee::create(['nama_biaya' => 'Ganti LCD', 'harga' => 120000, 'estimasi_waktu' => 60]);

        // 1. Create offline service (starts as penugasan/pemeriksaan)
        $service = Service::create([
            'customer_id' => $customer->id,
            'teknisi_id' => $teknisi->id,
            'no_referensi' => 'OFFTEST123',
            'jenis_perangkat' => 'Oppo F3+',
            'keluhan_utama' => 'Layar retak',
            'metode_pengiriman' => 'antar_langsung_offline',
            'status' => 'pemeriksaan',
            'biaya_jasa' => 0,
        ]);

        // Verify estimasi_selesai is null initially (no fees set yet)
        $service->refresh();
        $this->assertNull($service->estimasi_selesai);

        // 2. Technician updates status and sets service fees via API
        $response = $this->actingAs($teknisi)->patchJson('/api/technician/tasks/' . $service->id . '/status', [
            'status' => 'pemeriksaan',
            'service_fee_ids' => [$fee->id],
        ]);

        $response->assertStatus(200);
        $service->refresh();

        // 3. Status should automatically transition to 'menunggu_persetujuan_pelanggan'
        $this->assertEquals('menunggu_persetujuan_pelanggan', $service->status);
        $this->assertEquals('pending', $service->persetujuan_biaya);
        $this->assertNotNull($service->estimasi_selesai);

        // 4. Admin views details and updates status to 'pelanggan_menyetujui'
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin_off@test.com',
            'phone' => '081234567893',
            'password' => bcrypt('password'),
            'role' => 'admin'
        ]);

        $responseAdmin = $this->actingAs($admin)->put(route('admin.services.update', $service->id), [
            'status' => 'pelanggan_menyetujui',
        ]);

        $service->refresh();
        $this->assertEquals('pelanggan_menyetujui', $service->status);
        $this->assertEquals('setuju', $service->persetujuan_biaya);

        // 5. Technician updates status to 'perbaikan'
        $responsePerbaikan = $this->actingAs($teknisi)->patchJson('/api/technician/tasks/' . $service->id . '/status', [
            'status' => 'perbaikan',
            'service_fee_ids' => [$fee->id],
        ]);

        $responsePerbaikan->assertStatus(200);
        $service->refresh();
        $this->assertEquals('perbaikan', $service->status);
        $this->assertEquals('setuju', $service->persetujuan_biaya);

        // 6. Technician updates status to 'selesai'
        $responseSelesai = $this->actingAs($teknisi)->patchJson('/api/technician/tasks/' . $service->id . '/status', [
            'status' => 'selesai',
            'service_fee_ids' => [$fee->id],
        ]);

        $responseSelesai->assertStatus(200);
        $service->refresh();
        $this->assertEquals('selesai', $service->status);
        $this->assertEquals('setuju', $service->persetujuan_biaya);
    }

    public function test_technician_history_api_returns_completed_cancelled_failed_services()
    {
        $customer = User::create([
            'name' => 'Test Customer',
            'email' => 'customer_hist@test.com',
            'phone' => '081234567812',
            'password' => bcrypt('password'),
            'role' => 'customer'
        ]);

        $teknisi = User::create([
            'name' => 'Teknisi User',
            'email' => 'teknisi_hist@test.com',
            'phone' => '081234567813',
            'password' => bcrypt('password'),
            'role' => 'teknisi'
        ]);

        // 1. Create a selesai task
        $s1 = Service::create([
            'customer_id' => $customer->id,
            'teknisi_id' => $teknisi->id,
            'no_referensi' => 'HIST-001',
            'jenis_perangkat' => 'Phone 1',
            'keluhan_utama' => 'Layar retak',
            'status' => 'selesai',
            'biaya_jasa' => 100000,
        ]);

        // 2. Create a batal task
        $s2 = Service::create([
            'customer_id' => $customer->id,
            'teknisi_id' => $teknisi->id,
            'no_referensi' => 'HIST-002',
            'jenis_perangkat' => 'Phone 2',
            'keluhan_utama' => 'Mati total',
            'status' => 'batal',
            'biaya_jasa' => 0,
        ]);

        // 3. Create a tidak_bisa_diperbaiki task
        $s3 = Service::create([
            'customer_id' => $customer->id,
            'teknisi_id' => $teknisi->id,
            'no_referensi' => 'HIST-003',
            'jenis_perangkat' => 'Phone 3',
            'keluhan_utama' => 'Kena air',
            'status' => 'tidak_bisa_diperbaiki',
            'biaya_jasa' => 0,
        ]);

        // 5. Create a dikembalikan task
        $s5 = Service::create([
            'customer_id' => $customer->id,
            'teknisi_id' => $teknisi->id,
            'no_referensi' => 'HIST-005',
            'jenis_perangkat' => 'Phone 5',
            'keluhan_utama' => 'Batal perbaiki',
            'status' => 'dikembalikan',
            'biaya_jasa' => 0,
        ]);

        // 6. Create a pelanggan_menerima task
        $s6 = Service::create([
            'customer_id' => $customer->id,
            'teknisi_id' => $teknisi->id,
            'no_referensi' => 'HIST-006',
            'jenis_perangkat' => 'Phone 6',
            'keluhan_utama' => 'Ganti LCD',
            'status' => 'pelanggan_menerima',
            'biaya_jasa' => 120000,
        ]);

        // 4. Create an active task (should NOT be returned in history)
        $s4 = Service::create([
            'customer_id' => $customer->id,
            'teknisi_id' => $teknisi->id,
            'no_referensi' => 'HIST-004',
            'jenis_perangkat' => 'Phone 4',
            'keluhan_utama' => 'Baterai drop',
            'status' => 'pemeriksaan',
            'biaya_jasa' => 0,
        ]);

        // Call the API endpoint
        $response = $this->actingAs($teknisi, 'sanctum')->getJson('/api/technician/history');

        $response->assertStatus(200);
        $data = $response->json();
        
        // Assert that s1, s2, s3, s5, and s6 are returned, but s4 is not
        $ids = collect($data)->pluck('id')->toArray();
        $this->assertContains($s1->id, $ids);
        $this->assertContains($s2->id, $ids);
        $this->assertContains($s3->id, $ids);
        $this->assertContains($s5->id, $ids);
        $this->assertContains($s6->id, $ids);
        $this->assertNotContains($s4->id, $ids);
    }

    public function test_admin_can_filter_by_claim_garansi()
    {
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin_filter@test.com',
            'phone' => '081234567800',
            'password' => bcrypt('password'),
            'role' => 'admin'
        ]);

        $customer = User::create([
            'name' => 'Test Customer',
            'email' => 'cust_filter@test.com',
            'phone' => '081234567801',
            'password' => bcrypt('password'),
            'role' => 'customer'
        ]);

        // Create a claim garansi service
        $s1 = Service::create([
            'customer_id' => $customer->id,
            'no_referensi' => 'CLAIM-001',
            'jenis_perangkat' => 'Phone 1',
            'keluhan_utama' => 'Claim layar shadow',
            'status' => 'claim garansi',
            'biaya_jasa' => 0,
        ]);

        // Create a non-claim garansi service
        $s2 = Service::create([
            'customer_id' => $customer->id,
            'no_referensi' => 'REG-001',
            'jenis_perangkat' => 'Phone 2',
            'keluhan_utama' => 'Baterai drop',
            'status' => 'selesai',
            'biaya_jasa' => 0,
        ]);

        $response = $this->actingAs($admin)->get('/admin/services?filter=claim_garansi');

        $response->assertStatus(200);
        $response->assertSee('CLAIM-001');
        $response->assertDontSee('REG-001');
    }

    public function test_admin_can_filter_by_selesai()
    {
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin_filter_selesai@test.com',
            'phone' => '081234567891',
            'password' => bcrypt('password'),
            'role' => 'admin'
        ]);

        $customer = User::create([
            'name' => 'Test Customer',
            'email' => 'cust_filter_selesai@test.com',
            'phone' => '081234567892',
            'password' => bcrypt('password'),
            'role' => 'customer'
        ]);

        // Create completed services
        $s1 = Service::create([
            'customer_id' => $customer->id,
            'no_referensi' => 'COMPLETED-001',
            'jenis_perangkat' => 'Phone 1',
            'keluhan_utama' => 'Layar pecah',
            'status' => 'selesai',
            'biaya_jasa' => 0,
        ]);

        $s2 = Service::create([
            'customer_id' => $customer->id,
            'no_referensi' => 'COMPLETED-002',
            'jenis_perangkat' => 'Phone 2',
            'keluhan_utama' => 'Baterai drop',
            'status' => 'pelanggan_menerima',
            'biaya_jasa' => 0,
        ]);

        // Create in-progress service
        $s3 = Service::create([
            'customer_id' => $customer->id,
            'no_referensi' => 'PROGRESS-001',
            'jenis_perangkat' => 'Phone 3',
            'keluhan_utama' => 'Kamera mati',
            'status' => 'perbaikan',
            'biaya_jasa' => 0,
        ]);

        $response = $this->actingAs($admin)->get('/admin/services?filter=selesai');

        $response->assertStatus(200);
        $response->assertSee('COMPLETED-001');
        $response->assertSee('COMPLETED-002');
        $response->assertDontSee('PROGRESS-001');
    }


    public function test_queue_numbers_do_not_shift_when_preceding_task_is_completed_and_estimations_cascade()
    {
        $customer = User::create([
            'name' => 'Customer User',
            'email' => 'cust_q@test.com',
            'phone' => '081234567802',
            'password' => bcrypt('password'),
            'role' => 'customer'
        ]);

        $teknisi = User::create([
            'name' => 'Teknisi User',
            'email' => 'tek_q@test.com',
            'phone' => '081234567803',
            'password' => bcrypt('password'),
            'role' => 'teknisi'
        ]);

        $fee = ServiceFee::create(['nama_biaya' => 'Ganti LCD', 'harga' => 100000, 'estimasi_waktu' => 30]);

        // Create Task A (Queue 1)
        $s1 = Service::create([
            'customer_id' => $customer->id,
            'no_referensi' => 'QA-001',
            'jenis_perangkat' => 'Phone 1',
            'status' => 'penugasan',
            'teknisi_id' => $teknisi->id,
            'biaya_jasa' => 0,
            'keluhan_utama' => 'Layar pecah',
            'waktu_pickup' => now()->setTime(19, 0, 0),
        ]);
        $s1->serviceFees()->attach($fee);

        // Create Task B (Queue 2)
        $s2 = Service::create([
            'customer_id' => $customer->id,
            'no_referensi' => 'QB-002',
            'jenis_perangkat' => 'Phone 2',
            'status' => 'penugasan',
            'teknisi_id' => $teknisi->id,
            'biaya_jasa' => 0,
            'keluhan_utama' => 'Layar pecah 2',
            'waktu_pickup' => now()->setTime(19, 10, 0),
        ]);
        $s2->serviceFees()->attach($fee);

        Service::recalculateQueue($teknisi->id);
        $s1->refresh();
        $s2->refresh();

        $this->assertEquals(1, $s1->no_antrian);
        $this->assertEquals(2, $s2->no_antrian);

        // Assert estimations cascade: s1 finishes at 19:30, s2 finishes at 20:00 (19:30 + 30 mins)
        $this->assertEquals('19:30', $s1->estimasi_selesai->format('H:i'));
        $this->assertEquals('20:00', $s2->estimasi_selesai->format('H:i'));

        // Mark Task A (Queue 1) as selesai
        $s1->update(['status' => 'selesai']);

        Service::recalculateQueue($teknisi->id);
        $s1->refresh();
        $s2->refresh();

        // Task A is completed, so it gets no queue number display (returns null)
        $this->assertNull($s1->no_antrian);

        // Task B remains active, and its queue number MUST still be 2 (not shifted to 1!)
        $this->assertEquals(2, $s2->no_antrian);

        // Task B's estimated completion time MUST still finish at 20:00 (retaining sequential queue baseline)
        $this->assertEquals('20:00', $s2->estimasi_selesai->format('H:i'));
    }

    public function test_queue_recalculation_falls_back_to_estimasi_waktu_and_defaults_to_30_minutes()
    {
        $customer = User::create([
            'name' => 'Customer User',
            'email' => 'cust_fallback@test.com',
            'phone' => '081234567804',
            'password' => bcrypt('password'),
            'role' => 'customer'
        ]);

        $teknisi = User::create([
            'name' => 'Teknisi User',
            'email' => 'tek_fallback@test.com',
            'phone' => '081234567805',
            'password' => bcrypt('password'),
            'role' => 'teknisi'
        ]);

        // Create a service with status 'pemeriksaan' and estimasi_waktu column set to 50, but no serviceFees
        $service = Service::create([
            'customer_id' => $customer->id,
            'no_referensi' => 'FB-001',
            'jenis_perangkat' => 'Phone A',
            'status' => 'pemeriksaan',
            'teknisi_id' => $teknisi->id,
            'biaya_jasa' => 0,
            'keluhan_utama' => 'Layar retak',
            'estimasi_waktu' => 50,
            'waktu_pickup' => now()->setTime(10, 0, 0),
        ]);

        Service::recalculateQueue($teknisi->id);
        $service->refresh();

        // Should use the 50 minutes duration from the estimasi_waktu column
        $this->assertNotNull($service->estimasi_selesai);
        $this->assertEquals('10:50', $service->estimasi_selesai->format('H:i'));

        // Update the service to set estimasi_waktu to null (0) to check 30 minutes default for active task
        $service->update(['estimasi_waktu' => null]);
        
        // Triggers recalculation since estimasi_waktu changed
        $service->refresh();
        $this->assertNotNull($service->estimasi_selesai);
        // Should default to 30 minutes
        $this->assertEquals('10:30', $service->estimasi_selesai->format('H:i'));
    }
}
