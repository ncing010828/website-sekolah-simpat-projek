<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengajuan_pkls', function (Blueprint $table) {
            $table->string('divisi', 100)->nullable();
            $table->text('alamat_penempatan')->nullable();
            $table->string('kota_penempatan', 100)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('pengajuan_pkls', function (Blueprint $table) {
            $table->dropColumn([
                'divisi',
                'alamat_penempatan',
                'kota_penempatan',
            ]);
        });
    }
};
