<?php

use App\Models\User;

it('completes legacy degrees for dummy lecturer names', function (string $legacyName, string $expectedName): void {
    $lecturer = (new User)->forceFill(['name' => $legacyName]);

    expect($lecturer->name)->toBe($expectedName);
})->with([
    'Dimas Arunika' => ['Dimas Arunika, M.Kom.', 'Dimas Arunika, S.Kom., M.Kom.'],
    'Laras Senandika' => ['Laras Senandika, M.T.', 'Laras Senandika, S.T., M.T.'],
    'Agus Santoso' => ['Agus Santoso, M.Kom.', 'Agus Santoso, S.Kom., M.Kom.'],
    'Budi Hartono' => ['Budi Hartono, M.T.', 'Budi Hartono, S.T., M.T.'],
    'Citra Wulandari' => ['Citra Wulandari, M.Kom.', 'Citra Wulandari, S.Kom., M.Kom.'],
    'Dewi Anggraini' => ['Dewi Anggraini, M.T.', 'Dewi Anggraini, S.T., M.T.'],
    'Eko Prasetyo' => ['Eko Prasetyo, M.Kom.', 'Eko Prasetyo, S.Kom., M.Kom.'],
    'Fajar Nugroho' => ['Fajar Nugroho, M.T.', 'Fajar Nugroho, S.T., M.T.'],
    'Galih Permana' => ['Galih Permana, M.Kom.', 'Galih Permana, S.Kom., M.Kom.'],
    'Hani Pertiwi' => ['Hani Pertiwi, M.T.', 'Hani Pertiwi, S.T., M.T.'],
    'Indra Saputra' => ['Indra Saputra, M.Kom.', 'Indra Saputra, S.Kom., M.Kom.'],
    'Joko Wirawan' => ['Joko Wirawan, M.T.', 'Joko Wirawan, S.T., M.T.'],
    'Kartika Sari' => ['Kartika Sari, M.Kom.', 'Kartika Sari, S.Kom., M.Kom.'],
    'Laila Kusuma' => ['Laila Kusuma, M.T.', 'Laila Kusuma, S.T., M.T.'],
    'Miko Setiawan' => ['Miko Setiawan, M.Kom.', 'Miko Setiawan, S.Kom., M.Kom.'],
    'Nanda Putri' => ['Nanda Putri, M.T.', 'Nanda Putri, S.T., M.T.'],
    'Oki Wibowo' => ['Oki Wibowo, M.Kom.', 'Oki Wibowo, S.Kom., M.Kom.'],
    'Rina Maharani' => ['Rina Maharani, M.T.', 'Rina Maharani, S.T., M.T.'],
    'Suryo Wicaksono' => ['Suryo Wicaksono, M.Kom.', 'Suryo Wicaksono, S.Kom., M.Kom.'],
    'Tia Oktaviani' => ['Tia Oktaviani, M.T.', 'Tia Oktaviani, S.T., M.T.'],
    'Bayu Aksara' => ['Bayu Aksara, M.Kom.', 'Bayu Aksara, S.Kom., M.Kom.'],
    'Ahmad Arunika Yahya' => ['Ahmad Arunika Yahya, M.Kom.', 'Ahmad Arunika Yahya, S.Kom., M.Kom.'],
    'Amanda Rizky Rossitika' => ['Amanda Rizky Rossitika, M.Kom.', 'Amanda Rizky Rossitika, S.Kom., M.Kom.'],
]);

it('preserves completed and unlisted lecturer degrees', function (): void {
    $complete = (new User)->forceFill(['name' => 'Amanda Rizky Rossitika, S.Kom., M.Kom.']);
    $unlisted = (new User)->forceFill(['name' => 'Dosen Akademik, M.Kom.']);

    expect($complete->name)->toBe('Amanda Rizky Rossitika, S.Kom., M.Kom.');
    expect($unlisted->name)->toBe('Dosen Akademik, M.Kom.');
});
