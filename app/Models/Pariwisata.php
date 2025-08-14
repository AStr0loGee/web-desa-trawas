<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pariwisata extends Model
{
    protected $fillable = [
        'nama_tempat',
        'gambar',
        'lokasi',
        'deskripsi',
        
    ];
}
