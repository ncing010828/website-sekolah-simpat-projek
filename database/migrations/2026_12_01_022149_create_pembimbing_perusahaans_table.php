
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembimbing_perusahaans', function (Blueprint $table) {
            $table->id();

            $table->foreignId('perusahaan_id')
                ->constrained('perusahaans')
                ->restrictOnDelete();

            $table->foreignId('guru_user_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai')->nullable();

            $table->enum('status', ['aktif', 'tidak_aktif'])
                ->default('aktif');

            $table->timestamps();

            $table->index(['perusahaan_id', 'status']);
            $table->index(['guru_user_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembimbing_perusahaans');
    }
};
