<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sejarah extends Model
{
    protected $fillable = [
        'judul',
        'isi',
        'narasumber',
        'narasumber_foto',
    ];
}
