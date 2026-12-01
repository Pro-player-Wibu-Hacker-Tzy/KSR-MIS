<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Program extends Model
{
    protected $fillable = [
        'nama',
        'kategori',
        'penanggung_jawab',
        'tanggal_mulai',
        'target_selesai',
        'status',
        'progress',
        'deskripsi',
        'image',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'target_selesai' => 'date',
            'progress' => 'integer',
        ];
    }
}
