
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_nilai_pkls', function (Blueprint $table) {
            $table->id();

            $table->foreignId('penilaian_id')
                ->constrained('penilaian_pkls')
                ->cascadeOnDelete();

            // Contoh kode: 1.1, 1.2, 2.1, 3.1
            $table->string('kode_indikator', 10);

            // Nilai angka 0 sampai 100
            $table->unsignedTinyInteger('nilai');

            $table->timestamps();

            // Satu indikator hanya boleh muncul sekali
            // dalam satu penilaian
            $table->unique(
                ['penilaian_id', 'kode_indikator'],
                'nilai_penilaian_kode_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_nilai_pkls');
    }
};
