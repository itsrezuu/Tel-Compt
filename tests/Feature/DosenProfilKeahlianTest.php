<?php

use App\Models\BidangKeahlian;
use App\Models\ProgramStudi;
use App\Models\User;
use Database\Seeders\UserDemoSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;

uses(LazilyRefreshDatabase::class);

it('shows a lecturer program study from the account as read-only', function (): void {
    $dosen = User::factory()->create();
    $dosen->forceFill([
        'role' => 'dosen',
        'program_studi' => 'Sistem Informasi',
        'deskripsi_keahlian' => 'Keahlian dosen contoh.',
    ])->save();

    $response = $this->actingAs($dosen)->get(route('dosen.profil-keahlian'));

    $response->assertOk()
        ->assertSee('Program Studi')
        ->assertSee('value="Sistem Informasi"', false)
        ->assertSee('aria-readonly="true"', false)
        ->assertDontSee('name="program_studi"', false);
});

it('prefers the linked program study record for a lecturer', function (): void {
    $programStudi = ProgramStudi::query()->create([
        'nama_prodi' => 'Informatika',
        'jenjang' => 'S1',
        'kampus' => 'Telkom University',
    ]);
    $dosen = User::factory()->create();
    $dosen->forceFill([
        'role' => 'dosen',
        'program_studi' => 'Bisnis Digital',
        'program_studi_id' => $programStudi->getKey(),
    ])->save();

    $response = $this->actingAs($dosen)->get(route('dosen.profil-keahlian'));

    $response->assertOk()
        ->assertSee('value="Informatika (S1)"', false)
        ->assertDontSee('value="Bisnis Digital"', false);
});

it('preserves a lecturer program study when updating other profile details', function (): void {
    $dosen = User::factory()->create();
    $dosen->forceFill([
        'role' => 'dosen',
        'program_studi' => 'Sistem Informasi',
        'deskripsi_keahlian' => 'Keahlian lama.',
    ])->save();
    $bidang = BidangKeahlian::query()->create(['nama_bidang' => 'Data Mining']);
    $dosen->keahlian()->attach($bidang);

    $response = $this->actingAs($dosen)->post(route('dosen.profil-keahlian.update'), [
        'name' => 'Dosen Contoh Baru',
        'program_studi' => 'Informatika',
        'deskripsi_keahlian' => 'Keahlian yang diperbarui.',
        'tags' => ['Data Mining'],
        'hapus_foto_profil' => '0',
    ]);

    $response->assertRedirect(route('dosen.profil-keahlian'))
        ->assertSessionHasNoErrors();

    $this->assertDatabaseHas('users', [
        'id' => $dosen->getKey(),
        'name' => 'Dosen Contoh Baru',
        'program_studi' => 'Sistem Informasi',
        'deskripsi_keahlian' => 'Keahlian yang diperbarui.',
    ]);
});

it('seeds every demo lecturer with a supported program study', function (): void {
    $this->seed(UserDemoSeeder::class);

    $dosen = User::query()
        ->where('role', 'dosen')
        ->get(['email', 'program_studi']);
    $programStudiTersedia = [
        'Sistem Informasi',
        'Bisnis Digital',
        'Informatika',
    ];

    expect($dosen)->toHaveCount(20);

    foreach ($dosen as $lecturer) {
        expect($programStudiTersedia)->toContain($lecturer->program_studi);
    }

    $dimas = $dosen->firstWhere('email', 'dimasarunika@telkomuniversity.ac.id');

    expect($dimas?->program_studi)->toBe('Sistem Informasi');
});
