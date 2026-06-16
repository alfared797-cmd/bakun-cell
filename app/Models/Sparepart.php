<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Sparepart extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'nama_sparepart',
        'kategori',
        'deskripsi',
        'stok',
        'stok_indent',
        'harga_beli',
        'harga_jual',
        'image_url',
    ];

    public function getMarginAttribute()
    {
        if ($this->harga_beli > 0) {
            $profit = $this->harga_jual - $this->harga_beli;
            return ($profit / $this->harga_beli) * 100;
        }
        return 0;
    }
}
