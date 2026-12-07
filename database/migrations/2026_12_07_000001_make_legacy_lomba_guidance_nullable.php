<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Keep legacy values intact while allowing new records to omit the retired field.
     */
    public function up(): void
    {
        Schema::table('lomba', function (Blueprint $table): void {
            $table->enum('jenis_pendampingan', [
                'tanpa pendampingan',
                'konsultasi ringan',
                'pembimbing resmi wajib',
            ])->nullable()->change();
        });
    }

    /**
     * Restore the old required column for older application versions.
     */
    public function down(): void
    {
        DB::table('lomba')
            ->whereNull('jenis_pendampingan')
            ->update(['jenis_pendampingan' => 'tanpa pendampingan']);

        Schema::table('lomba', function (Blueprint $table): void {
            $table->enum('jenis_pendampingan', [
                'tanpa pendampingan',
                'konsultasi ringan',
                'pembimbing resmi wajib',
            ])->nullable(false)->change();
        });
    }
};
