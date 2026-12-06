<?php

use App\Models\User;
use App\Support\LecturerProfilePhoto;
use Illuminate\Support\Facades\Storage;

it('uses the generated portrait for a matching placeholder record and keeps later uploads', function (): void {
    Storage::fake('public');

    $generatedPath = 'foto-profil/dosen-ai/20990001-dimas-arunika.jpg';
    Storage::disk('public')->put($generatedPath, 'generated portrait');

    $dimas = (new User)->forceFill([
        'name' => 'Dimas Arunika, M.Kom.',
        'role' => 'dosen',
        'nim_nip' => '20990001',
        'foto_profil' => null,
    ]);

    expect(LecturerProfilePhoto::pathFor($dimas))->toBe($generatedPath)
        ->and(LecturerProfilePhoto::urlFor($dimas))->toBe(Storage::disk('public')->url($generatedPath));

    $uploadedPath = 'foto-profil/dimas-upload.png';
    Storage::disk('public')->put($uploadedPath, 'uploaded portrait');
    $dimas->setAttribute('foto_profil', $uploadedPath);

    expect(LecturerProfilePhoto::pathFor($dimas))->toBe($uploadedPath)
        ->and(LecturerProfilePhoto::urlFor($dimas))->toBe(Storage::disk('public')->url($uploadedPath));
});

it('keeps Agus Santoso on the initials fallback', function (): void {
    $agus = (new User)->forceFill([
        'name' => 'Agus Santoso, M.Kom.',
        'role' => 'dosen',
        'nim_nip' => '20990003',
        'foto_profil' => null,
    ]);

    expect(LecturerProfilePhoto::pathFor($agus))->toBeNull()
        ->and(LecturerProfilePhoto::urlFor($agus))->toBeNull();
});

it('matches the lecturer without a staff number by exact normalized name', function (): void {
    Storage::fake('public');

    $generatedPath = 'foto-profil/dosen-ai/ahmad-arunika-yahya.jpg';
    Storage::disk('public')->put($generatedPath, 'generated portrait');

    $ahmad = (new User)->forceFill([
        'name' => 'Ahmad Arunika Yahya, M.Kom.',
        'role' => 'dosen',
        'nim_nip' => null,
        'foto_profil' => 'foto-profil/vtYR7dEIKGFnCtdjV8hbje12yvACnbvv0oSAojpm.png',
    ]);

    expect(LecturerProfilePhoto::pathFor($ahmad))->toBe($generatedPath)
        ->and(LecturerProfilePhoto::urlFor($ahmad))->toBe(Storage::disk('public')->url($generatedPath));
});
