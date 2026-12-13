<?php

use App\Models\BidangKeahlian;
use App\Models\ProgramStudi;
use App\Models\User;
use Database\Seeders\UserDemoSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;

uses(LazilyRefreshDatabase::class);

it('hides campus and description fields while showing program study and interest tags', function (): void {
    $programStudi = ProgramStudi::query()->create([
        'nama_prodi' => 'Sistem Informasi',
        'jenjang' => 'S1',
        'kampus' => 'Bandung',
    ]);
    $mahasiswa = User::factory()->create();
    $mahasiswa->forceFill(['role' => 'mahasiswa'])->save();
    $mahasiswa->forceFill(['program_studi_id' => $programStudi->getKey()])->save();
    $bidang = BidangKeahlian::query()->create(['nama_bidang' => 'Data Mining']);
    $mahasiswa->minatBidang()->attach($bidang);

    $response = $this->actingAs($mahasiswa)->get(route('mahasiswa.profil.index'));

    $response->assertOk()
        ->assertSee('Program Studi')
        ->assertSee('Sistem Informasi (S1)')
        ->assertSee('id="program-studi"', false)
        ->assertSee('aria-readonly="true"', false)
        ->assertSee('Bidang Minat Kompetisi')
        ->assertSee('id="student-interest-tags"', false)
        ->assertSee('profile-card-number', false)
        ->assertSee('Tambah Bidang Minat')
        ->assertSee('data-tag-editor', false)
        ->assertSee('Data Mining')
        ->assertDontSee('Belum ada bidang minat yang dipilih.')
        ->assertDontSee('name="program_studi_id"', false)
        ->assertDontSee('Pilih Program Studi')
        ->assertDontSee('Kampus')
        ->assertDontSee('Deskripsi Minat dan Keahlian');
});

it('shows the program study stored in the student account when no relation is assigned', function (): void {
    $mahasiswa = User::factory()->create();
    $mahasiswa->forceFill([
        'role' => 'mahasiswa',
        'program_studi' => 'Sistem Informasi',
    ])->save();

    $response = $this->actingAs($mahasiswa)->get(route('mahasiswa.profil.index'));

    $response->assertOk()
        ->assertSee('id="program-studi"', false)
        ->assertSee('value="Sistem Informasi"', false)
        ->assertSee('aria-readonly="true"', false);
});

it('provides an empty state when the student has not selected any interests', function (): void {
    $mahasiswa = User::factory()->create();
    $mahasiswa->forceFill(['role' => 'mahasiswa'])->save();

    $response = $this->actingAs($mahasiswa)->get(route('mahasiswa.profil.index'));

    $response->assertOk()
        ->assertSee('data-empty-message="Belum ada minat kompetensi yang dipilih."', false);
});

it('saves and removes free-form interest tags without clearing the old description', function (): void {
    $programStudi = ProgramStudi::query()->create([
        'nama_prodi' => 'Sistem Informasi',
        'jenjang' => 'S1',
        'kampus' => 'Bandung',
    ]);
    $mahasiswa = User::factory()->create();
    $mahasiswa->forceFill(['role' => 'mahasiswa'])->save();
    $mahasiswa->forceFill([
        'program_studi_id' => $programStudi->getKey(),
        'program_studi' => 'Sistem Informasi',
        'deskripsi_keahlian' => 'Deskripsi lama yang tetap tersimpan.',
    ])->save();

    $response = $this->actingAs($mahasiswa)->put(route('mahasiswa.profil.update'), [
        'tags' => ['Data Mining', 'Robotika'],
    ]);

    $response->assertRedirect(route('mahasiswa.profil.index'))
        ->assertSessionHasNoErrors();

    $dataMining = BidangKeahlian::query()->where('nama_bidang', 'Data Mining')->firstOrFail();
    $robotika = BidangKeahlian::query()->where('nama_bidang', 'Robotika')->firstOrFail();

    $this->assertDatabaseHas('minat_mahasiswa', [
        'user_id' => $mahasiswa->getKey(),
        'bidang_keahlian_id' => $dataMining->getKey(),
    ]);
    $this->assertDatabaseHas('minat_mahasiswa', [
        'user_id' => $mahasiswa->getKey(),
        'bidang_keahlian_id' => $robotika->getKey(),
    ]);

    $response = $this->put(route('mahasiswa.profil.update'), [
        'tags' => ['Robotika'],
    ]);

    $response->assertRedirect(route('mahasiswa.profil.index'))
        ->assertSessionHasNoErrors();

    $this->assertDatabaseMissing('minat_mahasiswa', [
        'user_id' => $mahasiswa->getKey(),
        'bidang_keahlian_id' => $dataMining->getKey(),
    ]);
    $this->assertDatabaseHas('minat_mahasiswa', [
        'user_id' => $mahasiswa->getKey(),
        'bidang_keahlian_id' => $robotika->getKey(),
    ]);
    $this->assertDatabaseHas('users', [
        'id' => $mahasiswa->getKey(),
        'program_studi_id' => $programStudi->getKey(),
        'program_studi' => 'Sistem Informasi',
        'deskripsi_keahlian' => 'Deskripsi lama yang tetap tersimpan.',
    ]);
});

it('seeds every demo student with a supported program study', function (): void {
    $this->seed(UserDemoSeeder::class);

    $mahasiswa = User::query()
        ->where('role', 'mahasiswa')
        ->get(['email', 'program_studi']);
    $programStudiTersedia = [
        'Sistem Informasi',
        'Bisnis Digital',
        'Informatika',
    ];

    expect($mahasiswa)->toHaveCount(20);

    foreach ($mahasiswa as $student) {
        expect($programStudiTersedia)->toContain($student->program_studi);
    }

    $nadia = $mahasiswa->firstWhere('email', 'nadia@student.telkomuniversity.ac.id');
    $putri = $mahasiswa->firstWhere('email', 'putri@student.telkomuniversity.ac.id');

    expect($nadia?->program_studi)->toBe('Sistem Informasi');
    expect($putri?->program_studi)->toBe('Bisnis Digital');
});

it('rejects duplicate interest tags without changing the saved interests', function (): void {
    $mahasiswa = User::factory()->create();
    $mahasiswa->forceFill(['role' => 'mahasiswa'])->save();
    $existingBidang = BidangKeahlian::query()->create(['nama_bidang' => 'Desain Produk']);
    $mahasiswa->minatBidang()->attach($existingBidang);

    $response = $this->actingAs($mahasiswa)->put(route('mahasiswa.profil.update'), [
        'tags' => ['Desain Produk', 'desain produk'],
    ]);

    $response->assertSessionHasErrors('tags.1');

    $this->assertDatabaseHas('minat_mahasiswa', [
        'user_id' => $mahasiswa->getKey(),
        'bidang_keahlian_id' => $existingBidang->getKey(),
    ]);
    $this->assertDatabaseCount('bidang_keahlian', 1);
});
