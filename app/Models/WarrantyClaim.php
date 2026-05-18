<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WarrantyClaim extends Model
{
    protected $fillable = [
        'service_id',
        'new_service_id',
        'keluhan',
        'foto',
        'status',
    ];

    public function originalService()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }

    public function newService()
    {
        return $this->belongsTo(Service::class, 'new_service_id');
    }
}
