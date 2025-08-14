<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DemografiDesa extends Model
{
    protected $fillable = [
        'judul',
        'luas_wilayah',
        'jumlah_kk',
        'jumlah_penduduk',
        'jumlah_laki',
        'jumlah_perempuan',
        'kelompok_umur',
        'total_dusun',
        'total_rt',
        'total_rw',
    ];
}
