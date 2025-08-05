<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Absensi extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'tanggal',
        'waktu_masuk',
        'waktu_keluar',
        'status',
        'keterangan',
        'foto_masuk',
        'foto_keluar',
    ];

    protected $casts = [
        'waktu_masuk' => 'datetime',
        'waktu_keluar' => 'datetime',
        'tanggal' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function isTerlambat()
    {
        if (!$this->waktu_masuk) return false;
        
        $batasWaktu = Carbon::createFromTime(8, 0, 0); // 08:00
        $waktuMasuk = Carbon::parse($this->waktu_masuk);
        
        return $waktuMasuk->gt($batasWaktu);
    }
}
