<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Asset extends Model
{
    protected $fillable = [
        'nama_aset',
        'kode_aset',
        'kategori',
        'jumlah',
        'lokasi'
    ];
}
