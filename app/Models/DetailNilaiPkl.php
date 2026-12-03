<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailNilaiPkl extends Model
{
    protected $table = 'detail_nilai_pkls';

    protected $fillable = [
        'penilaian_id',
        'kode_indikator',
        'nilai',
    ];

    protected $casts = [
        'nilai' => 'integer',
    ];

    public function penilaian(): BelongsTo
    {
        return $this->belongsTo(PenilaianPkl::class, 'penilaian_id');
    }
}
