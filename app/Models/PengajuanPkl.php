<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PengajuanPkl extends Model
{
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