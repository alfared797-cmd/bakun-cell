<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    // Model for future global app settings if needed
    protected $fillable = ['key', 'value'];
}
