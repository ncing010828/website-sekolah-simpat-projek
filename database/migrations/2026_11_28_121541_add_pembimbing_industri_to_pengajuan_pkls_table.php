<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengajuan_pkls', function (Blueprint $table) {
            $table->string('nama_pembimbing_industri', 100)->nullable();
            $table->string('no_hp_pembimbing', 20)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('pengajuan_pkls', function (Blueprint $table) {
            $table->dropColumn([
                'nama_pembimbing_industri',
                'no_hp_pembimbing',
            ]);
        });
    }
};