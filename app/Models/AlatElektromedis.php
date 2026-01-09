<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AlatElektromedis extends Model
{
    use HasFactory;

    protected $table = 'alat_elektromedis';

    protected $fillable = [
        'nama_alat',
        'tipe_alat',
        'kondisi',
        'lokasi_alat',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
