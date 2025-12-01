<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Challenge extends Model
{
     protected $fillable = [
        'judul',
        'deskripsi',
        'kategori',
        'poin',
        'progress',
        'gambar',
    ];
}
