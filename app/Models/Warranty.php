<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Warranty extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'kategori_garansi',
        'deskripsi_garansi',
        'masa_berlaku_hari',
    ];

    protected $appends = ['formatted_masa_berlaku'];

    public function getFormattedMasaBerlakuAttribute()
    {
        $hari = $this->masa_berlaku_hari;
        $bulan = intdiv($hari, 30);
        $sisaHari = $hari % 30;
        
        $result = [];
        if ($bulan > 0) $result[] = "$bulan bulan";
        if ($sisaHari > 0) $result[] = "$sisaHari hari";
        
        return implode(', ', $result) ?: '0 hari';
    }
}
