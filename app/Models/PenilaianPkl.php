<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PenilaianPkl extends Model
{
    protected $table = 'penilaian_pkls';

    protected $fillable = [
        'penempatan_id',
        'jumlah_nilai',
        'rata_rata',
        'sakit',
        'izin',
        'tanpa_keterangan',
    ];

    protected $casts = [
        'jumlah_nilai' => 'integer',
        'rata_rata' => 'decimal:2',
        'sakit' => 'integer',
        'izin' => 'integer',
        'tanpa_keterangan' => 'integer',
    ];

    public function penempatan(): BelongsTo
    {
        return $this->belongsTo(PenempatanPkl::class, 'penempatan_id');
    }

    public function detailEvaluasi(): HasMany
    {
        return $this->hasMany(DetailEvaluasiPkl::class, 'penilaian_id');
    }

    public function detailNilai(): HasMany
    {
        return $this->hasMany(DetailNilaiPkl::class, 'penilaian_id');
    }
}
