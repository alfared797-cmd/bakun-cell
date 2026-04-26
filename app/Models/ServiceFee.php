<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceFee extends Model
{
    protected $fillable = [
        'nama_biaya',
        'harga',
        'estimasi_waktu',
    ];
}
