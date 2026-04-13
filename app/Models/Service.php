<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Service extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'customer_id',
        'teknisi_id',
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
        'persetujuan_biaya',
        'rating',
        'ulasan',
        'warranty_id',
        'foto_sebelum',
        'foto_sesudah',
    ];

    protected $casts = [
        'tanggal_mulai' => 'datetime',
        'tanggal_selesai' => 'datetime',
    ];

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function teknisi()
    {
        return $this->belongsTo(User::class, 'teknisi_id');
    }

    public function details()
    {
        return $this->hasMany(ServiceDetail::class);
    }

    public function warranty()
    {
        return $this->belongsTo(Warranty::class);
    }
}
