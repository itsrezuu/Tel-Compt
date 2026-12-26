<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Isian "Keluaran lomba" tidak lagi diminta di form pengajuan prestasi.
     * Kolom dibuat boleh kosong agar berkas pada data lama tetap tersimpan.
     */
    public function up(): void
    {
        Schema::table('pengajuan_prestasi', function (Blueprint $table) {
            $table->string('keluaran_lomba_path')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('pengajuan_prestasi', function (Blueprint $table) {
            $table->string('keluaran_lomba_path')->nullable(false)->change();
        });
    }
};