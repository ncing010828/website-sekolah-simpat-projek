<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'status',
        'kelas',
        'nisn',
        'nip',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Relasi ke tabel Guru
    public function guru(): HasOne
    {
        return $this->hasOne(Guru::class);
    }

    // Relasi ke tabel Siswa
    public function siswa(): HasOne
    {
        return $this->hasOne(Siswa::class);
    }

    // Relasi ke tabel Notifikasi
    public function notifikasis(): HasMany
    {
        return $this->hasMany(Notifikasi::class);
    }

    // Relasi ke riwayat penugasan Guru Pembimbing
    public function pembimbingPerusahaans(): HasMany
    {
        return $this->hasMany(
            PembimbingPerusahaan::class,
            'guru_user_id'
        );
    }
}
