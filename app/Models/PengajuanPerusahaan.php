<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PengajuanPerusahaan extends Model
{
    protected $table = 'pengajuan_perusahaans';

    protected $fillable = [
        'siswa_id',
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
        'catatan_admin',
        'perusahaan_id',
    ];

    protected $casts = [
        'jurusan_tersedia' => 'array',
    ];

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class);
    }

    public function perusahaan(): BelongsTo
    {
        return $this->belongsTo(Perusahaan::class);
    }
}