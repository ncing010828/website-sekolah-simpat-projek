<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PembimbingPerusahaan extends Model
{
    protected $table = 'pembimbing_perusahaans';

    protected $fillable = [
        'perusahaan_id',
        'guru_user_id',
        'tanggal_mulai',
        'tanggal_selesai',
        'status',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
    ];

    // Relasi ke akun Guru
    public function guru(): BelongsTo
    {
        return $this->belongsTo(User::class, 'guru_user_id');
    }

    // Relasi ke Perusahaan
    public function perusahaan(): BelongsTo
    {
        return $this->belongsTo(Perusahaan::class, 'perusahaan_id');
    }

    // Mengambil seluruh pengajuan PKL perusahaan
    public function pengajuanPkls(): HasMany
    {
        return $this->hasMany(
            PengajuanPkl::class,
            'perusahaan_id',
            'perusahaan_id'
        );
    }
}
