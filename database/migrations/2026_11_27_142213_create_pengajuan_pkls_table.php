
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
                ->restrictOnDelete();

            $table->string('posisi_pkl', 100);
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->string('surat_penerimaan');

            $table->enum('status', ['pending', 'approved', 'rejected', 'revisi'])
                ->default('pending');

            $table->text('catatan_admin')->nullable();
            $table->date('tanggal_pengajuan');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengajuan_pkls');
    }
};
