<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            ALTER TABLE jurnal_harians
            MODIFY status ENUM(
                'menunggu',
                'disetujui',
                'revisi',
                'tercatat'
            ) NOT NULL DEFAULT 'tercatat'
        ");

        DB::table('jurnal_harians')->update([
            'status' => 'tercatat'
        ]);

        DB::statement("
            ALTER TABLE jurnal_harians
            MODIFY status ENUM('tercatat')
            NOT NULL DEFAULT 'tercatat'
        ");
    }

    public function down(): void
    {
        DB::statement("
            ALTER TABLE jurnal_harians
            MODIFY status ENUM(
                'menunggu',
                'disetujui',
                'revisi',
                'tercatat'
            ) NOT NULL DEFAULT 'menunggu'
        ");

        DB::table('jurnal_harians')->update([
            'status' => 'menunggu'
        ]);

        DB::statement("
            ALTER TABLE jurnal_harians
            MODIFY status ENUM(
                'menunggu',
                'disetujui',
                'revisi'
            ) NOT NULL DEFAULT 'menunggu'
        ");
    }
};