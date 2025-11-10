<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Facades\Storage;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'luxand_uuid',
        'status_aktif',
        'nip',
        'jabatan',
        'departemen',
        'foto',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'status_aktif' => 'boolean',
        'created_at' => 'datetime',
    ];

    // opsional, supaya otomatis ikut saat toArray()/toJson()
    protected $appends = ['foto_url'];

    public function absensi()
    {
        return $this->hasMany(Absensi::class);
    }

    public function kinerja()
    {
        return $this->hasMany(Kinerja::class);
    }

    public function pengajuanCuti()
    {
        return $this->hasMany(PengajuanCuti::class);
    }

    public function getFotoUrlAttribute()
    {
        // jika ada nama file dan filenya ada di disk public/wajah
        if ($this->foto && Storage::disk('public')->exists('wajah/'.$this->foto)) {
            return asset('storage/wajah/'.$this->foto);
        }

        // fallback (avatar default lama Anda)
        return asset('assets/avatars/face-1.jpg');
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isManager()
    {
        return $this->role === 'manager';
    }

    public function isKaryawan()
    {
        return $this->role === 'staf';
    }
}
