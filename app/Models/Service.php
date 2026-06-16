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

            // Recalculate total_biaya
            if ($service->persetujuan_biaya === 'tolak' || $service->status === 'batal') {
                $service->total_biaya = floatval($service->biaya_cek_awal) + floatval($service->biaya_antar_jemput);
            } else {
                $biayaJasa = floatval($service->biaya_jasa ?? 0);
                $sparepartsCost = floatval($service->details()->sum('subtotal') ?? 0);
                $antarJemput = floatval($service->biaya_antar_jemput ?? 0);
                $service->total_biaya = $biayaJasa + $sparepartsCost + $antarJemput;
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
            // Recalculate queue if technician_id, status, or estimasi_waktu changes
            if ($service->isDirty('teknisi_id') || $service->isDirty('status') || $service->isDirty('estimasi_waktu')) {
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
        'service_fee_id',
        'is_one_stop',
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
    ];

    protected $casts = [
        'tanggal_mulai' => 'datetime',
        'tanggal_selesai' => 'datetime',
        'is_one_stop' => 'boolean',
        'waktu_pickup' => 'datetime',
        'estimasi_selesai' => 'datetime',
        'deadline_perbaikan' => 'datetime',
        'estimasi_pickup' => 'datetime',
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
                    $service->estimasi_selesai = clone $runningTime;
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
            'pending' => 'Pending (Menunggu)',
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
            'unit_sampai_toko' => 'Unit Sudah Sampai Toko',
            'kurir_mengembalikan' => 'Kurir Sedang Dalam Perjalanan Mengembalikan',
            'pelanggan_menerima' => 'Pelanggan Sudah Menerima Unit',
            'menunggu_persetujuan_pelanggan' => 'Menunggu Persetujuan Pelanggan',
            'pelanggan_menyetujui' => 'Pelanggan Menyetujui',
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
            'claim garansi' => 'indigo',
            'tidak_bisa_diperbaiki' => 'red',
            'dikembalikan' => 'gray',
            'kurir_mengambil' => 'orange',
            'unit_sampai_toko' => 'indigo',
            'kurir_mengembalikan' => 'blue',
            'pelanggan_menerima' => 'emerald',
            'menunggu_persetujuan_pelanggan' => 'orange',
            'pelanggan_menyetujui' => 'emerald',
        ][$this->status] ?? 'gray';
    }
}
