<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LokasiAbsen extends Model
{
    use HasFactory;
    protected $fillable = [
        'nama',
        'deskripsi',
        'latitude',
        'longitude',
        'radius_meter',
        'aktif',
    ];

    protected $casts = [
        'latitude' => 'float',
        'longitude' => 'float',
        'aktif' => 'boolean',
        'radius_meter' => 'integer',
    ];
}
