<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengguna extends Model
{
    protected $fillable = [
        'nama',
        'jabatan',
        'aset_id',
        'tanggal_penggunaan'
    ];

    public function aset()
    {
        return $this->belongsTo(Asset::class, 'aset_id');
    }
}
