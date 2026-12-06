<?php

namespace App\Support;

final class LecturerDisplayName
{
    private const LEGACY_NAMES = [
        'dimas arunika, m.kom.' => 'Dimas Arunika, S.Kom., M.Kom.',
        'laras senandika, m.t.' => 'Laras Senandika, S.T., M.T.',
        'agus santoso, m.kom.' => 'Agus Santoso, S.Kom., M.Kom.',
        'budi hartono, m.t.' => 'Budi Hartono, S.T., M.T.',
        'citra wulandari, m.kom.' => 'Citra Wulandari, S.Kom., M.Kom.',
        'dewi anggraini, m.t.' => 'Dewi Anggraini, S.T., M.T.',
        'eko prasetyo, m.kom.' => 'Eko Prasetyo, S.Kom., M.Kom.',
        'fajar nugroho, m.t.' => 'Fajar Nugroho, S.T., M.T.',
        'galih permana, m.kom.' => 'Galih Permana, S.Kom., M.Kom.',
        'hani pertiwi, m.t.' => 'Hani Pertiwi, S.T., M.T.',
        'indra saputra, m.kom.' => 'Indra Saputra, S.Kom., M.Kom.',
        'joko wirawan, m.t.' => 'Joko Wirawan, S.T., M.T.',
        'kartika sari, m.kom.' => 'Kartika Sari, S.Kom., M.Kom.',
        'laila kusuma, m.t.' => 'Laila Kusuma, S.T., M.T.',
        'miko setiawan, m.kom.' => 'Miko Setiawan, S.Kom., M.Kom.',
        'nanda putri, m.t.' => 'Nanda Putri, S.T., M.T.',
        'oki wibowo, m.kom.' => 'Oki Wibowo, S.Kom., M.Kom.',
        'rina maharani, m.t.' => 'Rina Maharani, S.T., M.T.',
        'suryo wicaksono, m.kom.' => 'Suryo Wicaksono, S.Kom., M.Kom.',
        'tia oktaviani, m.t.' => 'Tia Oktaviani, S.T., M.T.',
        'bayu aksara, m.kom.' => 'Bayu Aksara, S.Kom., M.Kom.',
        'ahmad arunika yahya, m.kom.' => 'Ahmad Arunika Yahya, S.Kom., M.Kom.',
        'amanda rizky rossitika, m.kom.' => 'Amanda Rizky Rossitika, S.Kom., M.Kom.',
    ];

    public static function resolve(?string $name): ?string
    {
        if ($name === null) {
            return null;
        }

        return self::LEGACY_NAMES[mb_strtolower(trim($name))] ?? $name;
    }
}
