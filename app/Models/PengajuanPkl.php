<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PengajuanPkl extends Model
{
    protected $table = 'pengajuan_pkls';

    protected $fillable = [
        'siswa_id',
        'perusahaan_id',
        'posisi_pkl',
        'tanggal_mulai',
        'tanggal_selesai',
        'surat_penerimaan',
        'status',
        'catatan',
        'divisi',
        'alamat_penempatan',
        'kota_penempatan',
        'nama_pembimbing_industri',
        'no_hp_pembimbing',
        'catatan_admin',
        'tanggal_pengajuan',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        'tanggal_pengajuan' => 'date',
    ];

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class);
    }

    public function perusahaan(): BelongsTo
    {
        return $this->belongsTo(Perusahaan::class);
    }

    public function penempatan(): HasOne
    {
        return $this->hasOne(PenempatanPkl::class, 'pengajuan_id');
    }

    public function perubahan(): HasMany
    {
        return $this->hasMany(PerubahanPengajuanPkl::class, 'pengajuan_id');
    }
}