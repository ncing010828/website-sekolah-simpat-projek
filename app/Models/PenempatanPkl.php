<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PenempatanPkl extends Model
{
    protected $fillable = [
        'pengajuan_id',
        'nama_pembimbing_industri',
        'no_hp_pembimbing',
        'status',
    ];

    public function pengajuan(): BelongsTo
    {
        return $this->belongsTo(PengajuanPkl::class);
    }

    public function jurnalHarians(): HasMany
    {
        return $this->hasMany(JurnalHarian::class, 'penempatan_id');
    }
}