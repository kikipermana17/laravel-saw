<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PengajuanCuti extends Model
{
    use HasFactory;

    protected $table = 'pengajuan_cutis';

    protected $fillable = [
        'user_id',
        'tanggal_mulai',
        'tanggal_selesai',
        'type',
        'alasan',
        'status',
        'disetujui_oleh',
        'alasan_penolakan',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function disetujui()
    {
        return $this->belongsTo(User::class, 'disetujui_oleh');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'Disetujui')
            ->where('tanggal_mulai', '<=', now()->format('Y-m-d'))
            ->where('tanggal_selesai', '>=', now()->format('Y-m-d'));
    }

    public function isActive()
    {
        return $this->status === 'Disetujui' && 
            now()->between(
                Carbon::parse($this->tanggal_mulai),
                Carbon::parse($this->tanggal_selesai)
            );
    }
}
