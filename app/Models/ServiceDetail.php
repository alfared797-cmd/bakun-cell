<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ServiceDetail extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'service_id',
        'sparepart_id',
        'jumlah',
        'harga_satuan',
        'subtotal',
    ];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function sparepart()
    {
        return $this->belongsTo(Sparepart::class);
    }
}
