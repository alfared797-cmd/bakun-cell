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
        'is_one_stop' => 'boolean',
    ];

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
        ][$this->status] ?? 'gray';
    }
}
