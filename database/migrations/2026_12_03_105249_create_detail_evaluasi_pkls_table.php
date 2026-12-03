
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_evaluasi_pkls', function (Blueprint $table) {
            $table->id();

            $table->foreignId('penilaian_id')
                ->constrained('penilaian_pkls')
                ->cascadeOnDelete();

            // Contoh kode: A1, A2, B1, C1, dan seterusnya
            $table->string('kode_indikator', 10);

            // Skala penilaian 1 sampai 5
            $table->unsignedTinyInteger('nilai');

            $table->timestamps();

            // Satu indikator hanya boleh muncul sekali
            // dalam satu penilaian
            $table->unique(
                ['penilaian_id', 'kode_indikator'],
                'evaluasi_penilaian_kode_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_evaluasi_pkls');
    }
};
