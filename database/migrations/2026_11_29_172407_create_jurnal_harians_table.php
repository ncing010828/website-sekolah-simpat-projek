<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jurnal_harians', function (Blueprint $table) {
            $table->id();

            $table->foreignId('penempatan_id')
                ->constrained('penempatan_pkls')
                ->cascadeOnDelete();

            $table->date('tanggal');

            $table->enum('jenis_kegiatan', [
                'kegiatan',
                'libur',
            ])->default('kegiatan');

            $table->time('jam_mulai')->nullable();
            $table->time('jam_selesai')->nullable();

            $table->string('judul_kegiatan')->nullable();
            $table->text('deskripsi')->nullable();

            $table->enum('status', [
                'menunggu',
                'disetujui',
                'revisi',
            ])->default('menunggu');

            $table->text('catatan_guru')->nullable();

            $table->timestamps();

            $table->unique(['penempatan_id', 'tanggal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jurnal_harians');
    }
};