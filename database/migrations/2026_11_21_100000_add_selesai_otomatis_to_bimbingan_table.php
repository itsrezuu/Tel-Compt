<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bimbingan', function (Blueprint $table) {
            // true bila bimbingan ditutup sistem karena lomba terkait sudah berakhir (bukan oleh dosen).
            $table->boolean('selesai_otomatis')->default(false)->after('ditolak_otomatis');
        });
    }

    public function down(): void
    {
        Schema::table('bimbingan', function (Blueprint $table) {
            $table->dropColumn('selesai_otomatis');
        });
    }
};
