<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Siswa extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nisn',
        'nama',
        'kelas',
        'jurusan',
        'no_hp',
        'alamat',
    ];

    // Relasi ke Guru Pembimbing
    public function gurus(): BelongsToMany
    {
        return $this->belongsToMany(Guru::class, 'guru_siswa');
    }

    // Relasi ke akun User
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke pengajuan perusahaan baru
    public function pengajuanPerusahaans(): HasMany
    {
        return $this->hasMany(PengajuanPerusahaan::class);
    }

    // Relasi ke pengajuan PKL
    public function pengajuanPkls(): HasMany
    {
        return $this->hasMany(PengajuanPkl::class);
    }

    // Relasi ke riwayat perubahan pengajuan PKL
    public function perubahanPengajuanPkls(): HasMany
    {
        return $this->hasMany(PerubahanPengajuanPkl::class);
    }

    // Relasi ke seluruh penempatan PKL siswa
    public function penempatanPkls(): HasManyThrough
    {
        return $this->hasManyThrough(
            PenempatanPkl::class,
            PengajuanPkl::class,
            'siswa_id',
            'pengajuan_id',
            'id',
            'id'
        );
    }
}