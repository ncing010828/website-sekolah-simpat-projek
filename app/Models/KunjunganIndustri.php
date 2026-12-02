<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KunjunganIndustri extends Model
{
    protected $fillable = [
        'guru_pembimbing',
        'perusahaan',
        'kelas',
        'peserta',
        'tanggal_kunjungan',
        'waktu_kunjungan',
        'status',
        'catatan',
        'dokumentasi',
    ];

    protected $casts = [
        'tanggal_kunjungan' => 'date',
        'dokumentasi' => 'array',
    ];
}