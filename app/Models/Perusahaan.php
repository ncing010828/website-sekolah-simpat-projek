<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Perusahaan extends Model
{
    protected $fillable = [
        'nama_perusahaan',
        'bidang_usaha',
        'alamat',
        'no_hp',
        'email',
        'website',
        'deskripsi',
    ];

    public function pengajuanPkls(): HasMany
    {
        return $this->hasMany(PengajuanPkl::class);
    }
}