<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengajuan_pkls', function (Blueprint $table) {
            $table->id();

            $table->foreignId('siswa_id')
                ->constrained('siswas')
                ->cascadeOnDelete();

            $table->foreignId('perusahaan_id')
                ->constrained('perusahaans')
                ->cascadeOnDelete();

            $table->string('posisi_pkl');
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');

            $table->string('surat_penerimaan')->nullable();

            $table->enum('status', [
                'pending',
                'approved',
                'rejected',
                'revisi',
            ])->default('pending');

            $table->text('catatan')->nullable();

            $table->string('divisi')->nullable();
            $table->text('alamat_penempatan')->nullable();
            $table->string('kota_penempatan')->nullable();

            $table->string('nama_pembimbing_industri')->nullable();
            $table->string('no_hp_pembimbing')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengajuan_pkls');
    }
};