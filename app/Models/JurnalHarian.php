<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JurnalHarian extends Model
{
    protected $fillable = [
        'penempatan_id',
        'tanggal',
        'jenis_kegiatan',
        'jam_mulai',
        'jam_selesai',
        'judul_kegiatan',
        'deskripsi',
        'status',
        'catatan_guru',
    ];

    public function penempatan(): BelongsTo
    {
        return $this->belongsTo(PenempatanPkl::class, 'penempatan_id');
    }

    public function berkas(): HasMany
    {
        return $this->hasMany(JurnalBerkas::class, 'jurnal_id');
    }
}