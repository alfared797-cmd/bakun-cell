<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Service extends Model
{
    use HasFactory, SoftDeletes;

    protected $appends = ['no_antrian', 'status_label', 'status_color', 'no_antrian_aktif'];

    protected static function booted()
    {
        static::saving(function ($service) {
            // Calculate jarak_lokasi and biaya_antar_jemput if it's pickup
            if ($service->metode_pengiriman === 'pickup' && $service->latitude && $service->longitude) {
                $shopLat = \App\Models\Setting::where('key', 'shop_latitude')->value('value') ?? -7.940102;
                $shopLng = \App\Models\Setting::where('key', 'shop_longitude')->value('value') ?? 111.971311;
                $service->jarak_lokasi = self::calculateDistance($shopLat, $shopLng, $service->latitude, $service->longitude);
                $service->biaya_antar_jemput = self::getPickupFee($service->jarak_lokasi);
            } else {
                $service->jarak_lokasi = 0;
                $service->biaya_antar_jemput = 0;
            }

            // Set default_biaya_cek_awal if not set
            if ($service->biaya_cek_awal === null || floatval($service->biaya_cek_awal) == 0) {
                $service->biaya_cek_awal = \App\Models\Setting::where('key', 'default_biaya_cek_awal')->value('value') ?? 20000;
            }

            // Auto map warranty_id based on kategori_kerusakan
            if ($service->kategori_kerusakan) {
                $warranty = \App\Models\Warranty::whereRaw('LOWER(kategori_garansi) = ?', [strtolower($service->kategori_kerusakan)])->first();
                if (!$warranty) {
                    $warranty = \App\Models\Warranty::where('kategori_garansi', 'like', '%' . $service->kategori_kerusakan . '%')->first();
                }
                if ($warranty) {
                    $service->warranty_id = $warranty->id;
                }
            }

            // Calculate deadline_perbaikan if status changes to 'perbaikan'
            if ($service->isDirty('status') && $service->status === 'perbaikan') {
                $days = 1;
                $kategori = strtolower($service->kategori_kerusakan);
                if (str_contains($kategori, 'sedang')) {
                    $days = 3;
                } elseif (str_contains($kategori, 'berat')) {
                    $days = 7;
                }
                $service->deadline_perbaikan = now()->addDays($days);
            }

            // Auto-set indent_confirmed_at when status_indent transitions to confirmed
            if ($service->isDirty('status_indent') && $service->status_indent === 'confirmed' && !$service->indent_confirmed_at) {
                $service->indent_confirmed_at = now();
            }

            // Auto map biaya_jasa based on kategori_kerusakan
            if ($service->kategori_kerusakan) {
                $kategori = strtolower(trim($service->kategori_kerusakan));
                if (str_contains($kategori, 'ringan')) {
                    $service->biaya_jasa = 30000;
                } elseif (str_contains($kategori, 'sedang')) {
                    $service->biaya_jasa = 40000;
                } elseif (str_contains($kategori, 'berat')) {
                    $service->biaya_jasa = 50000;
                } elseif (str_contains($kategori, 'garansi')) {
                    $service->biaya_jasa = 50000;
                }
            }

            // Recalculate total_biaya
            if ($service->persetujuan_biaya === 'tolak' || 
                in_array($service->status, ['batal', 'tidak_bisa_diperbaiki', 'dikembalikan']) ||
                in_array($service->status_sebelum_pelunasan, ['batal', 'tidak_bisa_diperbaiki', 'dikembalikan'])
            ) {
                $service->total_biaya = floatval($service->biaya_cek_awal) + floatval($service->biaya_antar_jemput);
            } else {
                $biayaJasa = floatval($service->biaya_jasa ?? 0);
                $sparepartsCost = floatval($service->details()->sum('subtotal') ?? 0);
                $antarJemput = floatval($service->biaya_antar_jemput ?? 0);
                $indentCost = ($service->status_indent === 'completed') ? 0 : floatval($service->harga_sparepart_indent ?? 0);
                $service->total_biaya = $biayaJasa + $sparepartsCost + $antarJemput + $indentCost;
            }
        });

        static::created(function ($service) {
            if ($service->teknisi_id) {
                self::recalculateQueue($service->teknisi_id);
            }
            if ($service->metode_pengiriman === 'pickup' && $service->waktu_pickup) {
                self::recalculatePickupQueue($service->waktu_pickup);
            }
        });

        static::updated(function ($service) {
            // Recalculate queue if technician_id, status, estimasi_waktu, or indent fields change
            if ($service->isDirty('teknisi_id') || $service->isDirty('status') || $service->isDirty('estimasi_waktu') || $service->isDirty('is_indent') || $service->isDirty('estimasi_hari_indent') || $service->isDirty('status_indent')) {
                if ($service->getOriginal('teknisi_id')) {
                    self::recalculateQueue($service->getOriginal('teknisi_id'));
                }
                if ($service->teknisi_id) {
                    self::recalculateQueue($service->teknisi_id);
                }
            }

            // Recalculate pickup queue if pickup details changed
            if ($service->metode_pengiriman === 'pickup') {
                if ($service->isDirty('waktu_pickup') || $service->isDirty('latitude') || $service->isDirty('longitude') || $service->isDirty('status') || $service->isDirty('metode_pengiriman')) {
                    if ($service->getOriginal('waktu_pickup')) {
                        self::recalculatePickupQueue($service->getOriginal('waktu_pickup'));
                    }
                    if ($service->waktu_pickup) {
                        self::recalculatePickupQueue($service->waktu_pickup);
                    }
                }
            } elseif ($service->getOriginal('metode_pengiriman') === 'pickup' && $service->isDirty('metode_pengiriman')) {
                // If it changed from pickup to something else, recalculate the old pickup queue
                if ($service->getOriginal('waktu_pickup')) {
                    self::recalculatePickupQueue($service->getOriginal('waktu_pickup'));
                }
            }

            // If status changed to batal
            if ($service->isDirty('status') && $service->status === 'batal') {
                foreach ($service->details as $detail) {
                    if ($detail->sparepart_id) {
                        $sparepart = \App\Models\Sparepart::find($detail->sparepart_id);
                        if ($sparepart) {
                            $sparepart->increment('stok', $detail->jumlah);
                        }
                    }
                }
            }
        });

        static::deleted(function ($service) {
            if ($service->teknisi_id) {
                self::recalculateQueue($service->teknisi_id);
            }
            if ($service->metode_pengiriman === 'pickup' && $service->waktu_pickup) {
                self::recalculatePickupQueue($service->waktu_pickup);
            }
        });

        static::restored(function ($service) {
            if ($service->teknisi_id) {
                self::recalculateQueue($service->teknisi_id);
            }
            if ($service->metode_pengiriman === 'pickup' && $service->waktu_pickup) {
                self::recalculatePickupQueue($service->waktu_pickup);
            }
        });
    }

    protected $fillable = [
        'customer_id',
        'teknisi_id',
        'kurir_id',
        'service_fee_id',
        'is_one_stop',
        'is_indent',
        'nama_sparepart_indent',
        'estimasi_hari_indent',
        'harga_sparepart_indent',
        'status_indent',
        'indent_confirmed_at',
        'no_referensi',
        'jenis_perangkat',
        'keluhan_utama',
        'metode_pengiriman',
        'alamat_pickup',
        'latitude',
        'longitude',
        'foto_perangkat',
        'deskripsi_perbaikan',
        'status',
        'tanggal_mulai',
        'tanggal_selesai',
        'biaya_jasa',
        'total_biaya',
        'estimasi_waktu',
        'persetujuan_biaya',
        'rating',
        'ulasan',
        'warranty_id',
        'foto_sebelum',
        'foto_sesudah',
        'is_selesai_notified',
        'kategori_kerusakan',
        'jarak_lokasi',
        'biaya_antar_jemput',
        'biaya_cek_awal',
        'waktu_pickup',
        'estimasi_selesai',
        'deadline_perbaikan',
        'keterangan_batal',
        'estimasi_pickup',
        'no_antrian_pickup',
        'pilihan_pembayaran_awal',
        'nominal_pembayaran_awal',
        'dp_dibayar',
        'bukti_pembayaran_awal',
        'status_pembayaran_awal',
        'catatan_penolakan_awal',
        'metode_pelunasan',
        'bukti_pembayaran_akhir',
        'status_pembayaran_akhir',
        'catatan_penolakan_akhir',
        'status_sebelum_pelunasan',
    ];

    protected $casts = [
        'tanggal_mulai' => 'datetime',
        'tanggal_selesai' => 'datetime',
        'is_one_stop' => 'boolean',
        'is_indent' => 'boolean',
        'waktu_pickup' => 'datetime',
        'estimasi_selesai' => 'datetime',
        'deadline_perbaikan' => 'datetime',
        'estimasi_pickup' => 'datetime',
        'indent_confirmed_at' => 'datetime',
    ];

    public static function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        if (!$lat1 || !$lon1 || !$lat2 || !$lon2) return 0;
        
        $earthRadius = 6371; // in KM
        
        $latDelta = deg2rad(floatval($lat2) - floatval($lat1));
        $lonDelta = deg2rad(floatval($lon2) - floatval($lon1));
        
        $a = sin($latDelta / 2) * sin($latDelta / 2) +
             cos(deg2rad(floatval($lat1))) * cos(deg2rad(floatval($lat2))) *
             sin($lonDelta / 2) * sin($lonDelta / 2);
             
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        
        return $earthRadius * $c; // in KM
    }

    public static function getPickupFee($distance)
    {
        if ($distance <= 0) return 0;
        if ($distance <= 5) return 5000;
        if ($distance <= 10) return 10000;
        if ($distance <= 20) return 15000;
        
        return 15000 + (ceil(($distance - 20) / 5) * 5000);
    }

    public static function recalculateQueue($teknisiId)
    {
        if (!$teknisiId) return;

        // Fetch all tasks for the technician (both active and finished) to build the correct chronological timeline baseline
        $allServices = self::where('teknisi_id', $teknisiId)
            ->orderBy('id', 'asc')
            ->get();

        $grouped = $allServices->groupBy(function($service) {
            return $service->waktu_pickup ? $service->waktu_pickup->toDateString() : ($service->created_at ? $service->created_at->toDateString() : now()->toDateString());
        });

        foreach ($grouped as $dateStr => $services) {
            $runningTime = null;
            foreach ($services as $service) {
                $duration = (int) ($service->serviceFees()->sum('estimasi_waktu') ?: 0);
                if ($duration === 0) {
                    $duration = (int) ($service->estimasi_waktu ?: 0);
                }
                
                $hasEstimated = ($duration > 0);

                if ($duration === 0 && in_array($service->status, ['penugasan', 'pemeriksaan', 'perbaikan', 'sparepart', 'claim garansi', 'menunggu_persetujuan_pelanggan', 'pelanggan_menyetujui'])) {
                    if ($service->metode_pengiriman !== 'antar_langsung_offline') {
                        $duration = 30; // default 30 minutes for active statuses (excluding offline initial state)
                    }
                }
                
                $submissionTime = $service->waktu_pickup ?: $service->created_at;
                if (!$submissionTime) {
                    $submissionTime = now();
                }
                
                if ($submissionTime->isFuture()) {
                    $baseTime = $submissionTime;
                } else {
                    if ($submissionTime->isToday()) {
                        $baseTime = $submissionTime;
                    } else {
                        $todayTime = now()->setTime($submissionTime->hour, $submissionTime->minute, $submissionTime->second);
                        $baseTime = $todayTime->isFuture() ? $todayTime : now();
                    }
                }
                
                if ($runningTime === null) {
                    $runningTime = clone $baseTime;
                }
                
                if ($duration === 0) {
                    $service->estimasi_selesai = null;
                } else {
                    $runningTime->addMinutes($duration);
                    $estimatedCompletion = clone $runningTime;
                    if ($service->is_indent && $service->estimasi_hari_indent > 0) {
                        $estimatedCompletion->addDays((int) $service->estimasi_hari_indent);
                    }
                    
                    if ($hasEstimated) {
                        $service->estimasi_selesai = $estimatedCompletion;
                    } else {
                        $service->estimasi_selesai = null;
                    }
                }
                
                $service->saveQuietly();
            }
        }
    }

    public static function recalculatePickupQueue($waktuPickup)
    {
        if (!$waktuPickup) return;

        $pickupTime = $waktuPickup instanceof \Carbon\Carbon ? $waktuPickup : \Carbon\Carbon::parse($waktuPickup);
        
        // Find all active pickups in the exact same session (date and hour)
        $services = self::where('metode_pengiriman', 'pickup')
            ->whereIn('status', ['pending', 'kurir_mengambil'])
            ->where('waktu_pickup', $pickupTime)
            ->get();

        if ($services->isEmpty()) return;

        // Load Shop coordinates
        $shopLat = floatval(\App\Models\Setting::where('key', 'shop_latitude')->value('value') ?? -7.940102);
        $shopLng = floatval(\App\Models\Setting::where('key', 'shop_longitude')->value('value') ?? 111.971311);

        $currentLat = $shopLat;
        $currentLng = $shopLng;
        $currentTime = clone $pickupTime;

        $unsequenced = $services->all();
        $position = 1;

        while (!empty($unsequenced)) {
            $closestIndex = null;
            $minDistance = null;

            foreach ($unsequenced as $index => $service) {
                if ($service->latitude && $service->longitude) {
                    $dist = self::calculateDistance($currentLat, $currentLng, $service->latitude, $service->longitude);
                    if ($minDistance === null || $dist < $minDistance) {
                        $minDistance = $dist;
                        $closestIndex = $index;
                    }
                }
            }

            if ($closestIndex === null) {
                $closestIndex = array_key_first($unsequenced);
                $minDistance = 0;
            }

            $targetService = $unsequenced[$closestIndex];

            // Speed: 30 km/h (2 mins per km)
            $travelTime = (int) ceil($minDistance * 2);
            $arrivalTime = (clone $currentTime)->addMinutes($travelTime);

            $targetService->no_antrian_pickup = $position;
            $targetService->estimasi_pickup = $arrivalTime;
            $targetService->saveQuietly();

            // Next start time is arrival time + 15 minutes handling buffer
            $currentTime = (clone $arrivalTime)->addMinutes(15);
            $currentLat = floatval($targetService->latitude ?? $currentLat);
            $currentLng = floatval($targetService->longitude ?? $currentLng);

            unset($unsequenced[$closestIndex]);
            $position++;
        }
    }

    public static function processExpiredIndents()
    {
        $expiredServices = self::where('is_indent', true)
            ->where('status_indent', 'confirmed')
            ->whereNotNull('indent_confirmed_at')
            ->get();

        foreach ($expiredServices as $service) {
            $days = intval($service->estimasi_hari_indent ?? 0);
            $expiryDate = $service->indent_confirmed_at->copy()->addDays($days);

            if (now()->greaterThanOrEqualTo($expiryDate)) {
                // Time has run out! Process this indent.
                
                // 1. Add to spareparts table if not exists, or increment if exists
                $sparepart = \App\Models\Sparepart::where('nama_sparepart', $service->nama_sparepart_indent)->first();
                if (!$sparepart) {
                    $sparepart = \App\Models\Sparepart::create([
                        'nama_sparepart' => $service->nama_sparepart_indent,
                        'harga_jual' => $service->harga_sparepart_indent,
                        'harga_beli' => $service->harga_sparepart_indent * 0.8, // 80% of selling price as default cost
                        'stok' => 1,
                        'deskripsi' => 'Otomatis ditambahkan dari indent pengerjaan #' . $service->no_referensi,
                    ]);
                } else {
                    $sparepart->increment('stok', 1);
                }

                // 2. Create Service Detail
                // First check if it's already added to avoid duplicates
                $exists = \App\Models\ServiceDetail::where('service_id', $service->id)
                    ->where('sparepart_id', $sparepart->id)
                    ->exists();

                if (!$exists) {
                    \App\Models\ServiceDetail::create([
                        'service_id' => $service->id,
                        'sparepart_id' => $sparepart->id,
                        'jumlah' => 1,
                        'harga_satuan' => $service->harga_sparepart_indent,
                        'subtotal' => $service->harga_sparepart_indent,
                    ]);

                    // Decrement stock since it's used for this service
                    $sparepart->decrement('stok', 1);
                }

                // 3. Update status indent and service status
                $updateData = [
                    'status_indent' => 'completed',
                ];

                // If service is currently waiting for sparepart or in confirmed customer state,
                // update its status to 'perbaikan' (repairing) so technician can proceed.
                if ($service->status === 'sparepart' || $service->status === 'pelanggan_menyetujui') {
                    $updateData['status'] = 'perbaikan';
                }

                $service->update($updateData);
                
                // Recalculate queue since status has updated
                if ($service->teknisi_id) {
                    self::recalculateQueue($service->teknisi_id);
                }
            }
        }
    }

    public function getNoAntrianAttribute()
    {
        if (!in_array($this->status, ['penugasan', 'pemeriksaan', 'perbaikan', 'sparepart', 'claim garansi', 'menunggu_persetujuan_pelanggan', 'pelanggan_menyetujui'])) {
            return null;
        }
        
        if (!$this->teknisi_id) return null;
        
        $allServices = self::where('teknisi_id', $this->teknisi_id)
            ->orderBy('id', 'asc')
            ->get();

        $targetDate = $this->waktu_pickup ? $this->waktu_pickup->toDateString() : ($this->created_at ? $this->created_at->toDateString() : now()->toDateString());

        $position = 0;
        foreach ($allServices as $service) {
            $serviceDate = $service->waktu_pickup ? $service->waktu_pickup->toDateString() : ($service->created_at ? $service->created_at->toDateString() : now()->toDateString());
            if ($serviceDate === $targetDate) {
                $position++;
                if ($service->id === $this->id) {
                    return $position;
                }
            }
        }

        return null;
    }

    public function getNoAntrianAktifAttribute()
    {
        if (!in_array($this->status, [
            'penugasan', 'pemeriksaan', 'perbaikan', 'sparepart', 
            'claim garansi', 'menunggu_persetujuan_pelanggan', 'pelanggan_menyetujui'
        ])) {
            return null;
        }

        if (!$this->teknisi_id) return null;

        $activeServices = self::where('teknisi_id', $this->teknisi_id)
            ->whereIn('status', [
                'penugasan', 'pemeriksaan', 'perbaikan', 'sparepart', 
                'claim garansi', 'menunggu_persetujuan_pelanggan', 'pelanggan_menyetujui'
            ])
            ->orderBy('id', 'asc')
            ->pluck('id')
            ->toArray();

        $index = array_search($this->id, $activeServices);

        return $index !== false ? $index + 1 : null;
    }

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function teknisi()
    {
        return $this->belongsTo(User::class, 'teknisi_id');
    }

    public function kurir()
    {
        return $this->belongsTo(User::class, 'kurir_id');
    }

    public function serviceFee()
    {
        return $this->belongsTo(ServiceFee::class, 'service_fee_id');
    }

    public function serviceFees()
    {
        return $this->belongsToMany(ServiceFee::class, 'service_service_fee');
    }

    public function details()
    {
        return $this->hasMany(ServiceDetail::class);
    }

    public function warranty()
    {
        return $this->belongsTo(Warranty::class);
    }

    public function getStatusLabelAttribute()
    {
        return [
            'pending' => $this->metode_pengiriman === 'pickup' ? 'Sedang Menunggu Kurir' : 'Pending (Menunggu)',
            'penugasan' => 'Penugasan Teknisi',
            'pemeriksaan' => 'Pemeriksaan Teknisi',
            'perbaikan' => 'Perbaikan Teknisi',
            'sparepart' => 'Pergantian Sparepart',
            'selesai' => 'Selesai',
            'batal' => 'Batal',
            'claim garansi' => 'Klaim Garansi',
            'tidak_bisa_diperbaiki' => 'Tidak Bisa Diperbaiki',
            'dikembalikan' => 'Dikembalikan',
            'kurir_mengambil' => 'Kurir Sedang Dalam Perjalanan Mengambil',
            'kurir_membawa' => 'Kurir Sudah Membawa Unit & Menuju Kantor',
            'unit_sampai_toko' => 'Unit Sudah Sampai Toko',
            'kurir_mengembalikan' => 'Kurir Sedang Dalam Perjalanan Mengembalikan',
            'pelanggan_menerima' => 'Pelanggan Sudah Menerima Unit',
            'menunggu_persetujuan_pelanggan' => 'Menunggu Persetujuan Pelanggan',
            'pelanggan_menyetujui' => 'Pelanggan Menyetujui',
            'menunggu_pembayaran_awal' => 'Menunggu Pembayaran Awal (DP/Lunas)',
            'menunggu_verifikasi_awal' => 'Menunggu Verifikasi Pembayaran Awal',
            'menunggu_pembayaran_akhir' => 'Menunggu Pembayaran Pelunasan',
            'menunggu_verifikasi_akhir' => 'Menunggu Verifikasi Pelunasan',
            'pelunasan' => 'Pelunasan',
        ][$this->status] ?? $this->status;
    }

    public function getStatusColorAttribute()
    {
        return [
            'pending' => 'orange',
            'penugasan' => 'indigo',
            'pemeriksaan' => 'cyan',
            'perbaikan' => 'blue',
            'sparepart' => 'purple',
            'selesai' => 'emerald',
            'batal' => 'red',
            'tidak_bisa_diperbaiki' => 'red',
            'claim garansi' => 'indigo',
            'dikembalikan' => 'gray',
            'kurir_mengambil' => 'blue',
            'kurir_membawa' => 'orange',
            'unit_sampai_toko' => 'indigo',
            'kurir_mengembalikan' => 'blue',
            'pelanggan_menerima' => 'emerald',
            'menunggu_persetujuan_pelanggan' => 'orange',
            'pelanggan_menyetujui' => 'emerald',
            'menunggu_pembayaran_awal' => 'orange',
            'menunggu_verifikasi_awal' => 'cyan',
            'menunggu_pembayaran_akhir' => 'orange',
            'menunggu_verifikasi_akhir' => 'cyan',
            'pelunasan' => 'cyan',
        ][$this->status] ?? 'gray';
    }
}
