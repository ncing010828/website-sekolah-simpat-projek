<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JurnalBerkas extends Model
{
    protected $table = 'jurnal_berkas';

    protected $fillable = [
        'jurnal_id',
        'nama_file',
    ];

    public function jurnal(): BelongsTo
    {
        return $this->belongsTo(JurnalHarian::class, 'jurnal_id');
    }
}
