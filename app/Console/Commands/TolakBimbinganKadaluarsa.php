<?php

namespace App\Console\Commands;

use App\Models\Bimbingan;
use Illuminate\Console\Command;

class TolakBimbinganKadaluarsa extends Command
{
    protected $signature = 'bimbingan:tolak-kadaluarsa';

    protected $description = 'Tolak otomatis pengajuan bimbingan yang tidak direspons dosen dalam 1 hari, dan selesaikan otomatis bimbingan yang lombanya sudah berakhir';

    public function handle(): int
    {
        $selesai = Bimbingan::selesaikanOtomatis();
        $ditolak = Bimbingan::tolakKadaluarsa();

        $this->info("{$ditolak} pengajuan bimbingan ditolak otomatis.");
        $this->info("{$selesai} bimbingan selesai otomatis karena lomba berakhir.");

        return self::SUCCESS;
    }
}
