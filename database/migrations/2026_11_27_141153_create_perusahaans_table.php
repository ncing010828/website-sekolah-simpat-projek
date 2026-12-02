<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('perusahaans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_perusahaan', 150);
            $table->string('logo')->nullable();
            $table->string('bidang_usaha', 100);
            $table->text('alamat');
            $table->string('kota', 100);
            $table->string('no_telepon', 20);
            $table->string('email', 100);
            $table->string('website', 150)->nullable();
            $table->text('deskripsi')->nullable();
            $table->json('jurusan_tersedia');
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('perusahaans');
    }
};
