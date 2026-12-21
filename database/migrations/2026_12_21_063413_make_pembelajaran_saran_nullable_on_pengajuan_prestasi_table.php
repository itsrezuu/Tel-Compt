<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Isian "Pembelajaran & saran" tidak lagi diminta di form pengajuan prestasi.
     * Kolom dipertahankan (boleh kosong) agar data lama tetap tersimpan.
     */
    public function up(): void
    {
        Schema::table('pengajuan_prestasi', function (Blueprint $table): void {
            $table->text('pembelajaran_saran')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('pengajuan_prestasi', function (Blueprint $table): void {
            $table->text('pembelajaran_saran')->nullable(false)->change();
        });
    }
};
