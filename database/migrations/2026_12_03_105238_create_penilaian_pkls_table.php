
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penilaian_pkls', function (Blueprint $table) {
            $table->id();

            // Satu penempatan hanya memiliki satu penilaian
            $table->foreignId('penempatan_id')
                ->unique()
                ->constrained('penempatan_pkls')
                ->cascadeOnDelete();

            // Rekap nilai dari formulir kedua
            $table->unsignedInteger('jumlah_nilai')->default(0);
            $table->decimal('rata_rata', 5, 2)->default(0);

            // Rekap ketidakhadiran
            $table->unsignedInteger('sakit')->default(0);
            $table->unsignedInteger('izin')->default(0);
            $table->unsignedInteger('tanpa_keterangan')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penilaian_pkls');
    }
};
