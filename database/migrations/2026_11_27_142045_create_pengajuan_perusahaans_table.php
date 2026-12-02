<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengajuan_perusahaans', function (Blueprint $table) {
            $table->id();

            $table->foreignId('siswa_id')
                ->constrained('siswas')
                ->cascadeOnDelete();

            $table->string('nama_perusahaan', 150);
            $table->string('bidang_usaha', 100);
            $table->text('alamat');
            $table->string('kota', 100);
            $table->string('no_telepon', 20);
            $table->string('email', 100)->nullable();
            $table->string('website', 150)->nullable();
            $table->text('deskripsi')->nullable();

            $table->enum('status', ['pending', 'approved', 'rejected'])
                ->default('pending');

            $table->text('catatan_admin')->nullable();

            $table->foreignId('perusahaan_id')
                ->nullable()
                ->constrained('perusahaans')
                ->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengajuan_perusahaans');
    }
};
