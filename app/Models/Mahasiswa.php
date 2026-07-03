<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    protected $fillable = [
        'nim',
        'nama',
        'jenis_kelamin',
        'prodi',
        'angkatan',
        'semester',
        'ipk',
        'status',
        'bio',
        'motivasi',
    ];

    protected function casts(): array
    {
        return [
            'angkatan' => 'integer',
            'semester' => 'integer',
            'ipk' => 'decimal:2',
        ];
    }
}
