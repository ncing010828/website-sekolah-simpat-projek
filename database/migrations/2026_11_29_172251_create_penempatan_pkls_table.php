<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penempatan_pkls', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pengajuan_id')
                ->unique()
                ->constrained('pengajuan_pkls')
                ->cascadeOnDelete();

            $table->string('nama_pembimbing_industri')->nullable();
            $table->string('no_hp_pembimbing')->nullable();

            $table->enum('status', [
                'aktif',
                'selesai',
                'dibatalkan',
            ])->default('aktif');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penempatan_pkls');
    }
};