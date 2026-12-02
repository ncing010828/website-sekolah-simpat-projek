<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Perusahaan extends Model
{
    use HasFactory;

    protected $table = 'perusahaans';

    protected $fillable = [
        'nama_perusahaan',
        'logo',
        'bidang_usaha',
        'alamat',
        'kota',
        'no_telepon',
        'email',
        'website',
        'deskripsi',
        'jurusan_tersedia',
        'status',
    ];

    protected $casts = [
        'jurusan_tersedia' => 'array',
    ];

    // Relasi ke pengajuan perusahaan
    public function pengajuanPerusahaans(): HasMany
    {
        return $this->hasMany(PengajuanPerusahaan::class);
    }

    // Relasi ke pengajuan PKL
    public function pengajuanPkls(): HasMany
    {
        return $this->hasMany(PengajuanPkl::class);
    }

    // Relasi ke riwayat Guru Pembimbing perusahaan
    public function pembimbingPerusahaans(): HasMany
    {
        return $this->hasMany(
            PembimbingPerusahaan::class,
            'perusahaan_id'
        );
    }
}
