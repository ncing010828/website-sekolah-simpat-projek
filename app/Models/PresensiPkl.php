<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PresensiPkl extends Model
{
    protected $table = 'presensi_pkls';

    protected $fillable = [
        'penempatan_id',
        'tanggal',
        'status',
        'jam_masuk',
        'jam_pulang',
        'latitude',
        'longitude',
        'foto',
        'keterangan',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function penempatan()
    {
        return $this->belongsTo(PenempatanPkl::class, 'penempatan_id');
    }
}
