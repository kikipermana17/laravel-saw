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
        'waktu_masuk' => 'datetime:H:i:s',
        'waktu_keluar' => 'datetime:H:i:s',
        'tanggal' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function isTerlambat()
    {
        if (!$this->waktu_masuk) return false;
        
        $batasWaktu = Carbon::createFromTime(8, 0, 0); // 08:00
        $waktuMasuk = Carbon::parse($this->waktu_masuk);
        
        return $waktuMasuk->gt($batasWaktu);
    }
}
