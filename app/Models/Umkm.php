<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Umkm extends Model
{
    protected $fillable = [
        'nama_umkm',
        'no_telp',
        'alamat',
        'nama_pemilik',
    ];
}
