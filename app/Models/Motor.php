<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Motor extends Model
{
    protected $fillable = [
        'kode',
        'alternatif',
        'merek',
        'tahun',
        'kategori',
        'klasifikasi_komuter',
        'harga_otr',
        'konsumsi_bbm',
        'kapasitas_mesin',
        'tenaga',
        'berat',
        'kesesuaian_kategori',
    ];

    protected $casts = [
        'tahun'               => 'integer',
        'harga_otr'           => 'float',
        'konsumsi_bbm'        => 'float',
        'kapasitas_mesin'     => 'float',
        'tenaga'              => 'float',
        'berat'               => 'float',
        'kesesuaian_kategori' => 'integer',
    ];

    // Scope untuk filter pencarian & merek di halaman Dataset
    public function scopeFilter($query, array $filters)
    {
        $query->when($filters['search'] ?? null, function ($q, $search) {
            $q->where(function ($sub) use ($search) {
                $sub->where('alternatif', 'like', "%{$search}%")
                    ->orWhere('kode', 'like', "%{$search}%");
            });
        });

        $query->when($filters['merek'] ?? null, fn($q, $merek) => $q->where('merek', $merek));
        $query->when($filters['kategori'] ?? null, fn($q, $kat) => $q->where('kategori', $kat));
    }
}