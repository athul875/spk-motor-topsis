<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kriteria extends Model
{
    protected $table = 'kriterias';

    protected $fillable = [
        'kode',
        'nama',
        'kolom_db',
        'tipe',
        'bobot',
        'satuan',
    ];

    protected $casts = [
        'bobot' => 'float',
    ];
}