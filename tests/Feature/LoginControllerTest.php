<?php

use App\Models\Bimbingan;
use App\Models\Lomba;
use App\Models\User;
use Database\Seeders\LombaSeeder;
use Database\Seeders\UserDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('seeds demo accounts for every role without duplicating email addresses', function (): void {
    $legacyDimas = User::factory()->create([
        'email' => 'dimas.arunika@telkomuniversity.ac.id',
        'role' => 'dosen',
        'nim_nip' => '20990001',
    ]);
    $legacyLaras = User::factory()->create([
        'email' => 'laras.senandika@telkomuniversity.ac.id',
        'role' => 'dosen',
        'nim_nip' => '20990002',
    ]);
    $legacyKaprodi = User::factory()->create([
        'email' => 'kaprodi@telkomuniversity.ac.id',
        'role' => 'kaprodi',
        'nim_nip' => 'KAPRODI01',
    ]);
    $this->seed(UserDemoSeeder::class);
    $this->seed(UserDemoSeeder::class);

    expect($legacyDimas->fresh()->email)->toBe('dimasarunika@telkomuniversity.ac.id');
    expect($legacyLaras->fresh()->email)->toBe('larassenandika@telkomuniversity.ac.id');
    expect($legacyKaprodi->fresh()->email)->toBe('kaprodisisteminformasi@telkomuniversity.ac.id');
    $this->assertDatabaseCount('users', 44);
    expect(User::query()->where('role', 'mahasiswa')->count())->toBe(20);
    expect(User::query()->where('role', 'dosen')->count())->toBe(20);
    expect(User::query()->where('role', 'kaprodi')->count())->toBe(3);
    expect(User::query()->where('email', 'kaprodisisteminformasi@telkomuniversity.ac.id')->value('program_studi'))->toBe('Sistem Informasi');
    expect(User::query()->where('email', 'kaprodiinformatika@telkomuniversity.ac.id')->value('program_studi'))->toBe('Informatika');
    expect(User::query()->where('email', 'kaprodibisnisdigital@telkomuniversity.ac.id')->value('program_studi'))->toBe('Bisnis Digital');
    expect(User::query()->where('role', 'admin')->count())->toBe(1);
    expect(User::query()->distinct()->count('email'))->toBe(44);

    foreach (User::query()->where('role', 'dosen')->pluck('email') as $email) {
        expect(explode('@', $email, 2)[0])->not->toContain('.');
    }
});

it('signs in demo accounts and redirects each role to its own area', function (string $email, string $role, string $path) {
    $this->seed(UserDemoSeeder::class);
    $user = User::where('email', $email)->firstOrFail();

    $this->postJson('/login', [
        'email' => $email,
        'password' => 'password',
    ])
        ->assertOk()
        ->assertJsonPath('redirect', url($path));

    $this->assertAuthenticatedAs($user);
    $page = $this->get($path)->assertOk();
    $page->assertSee('method="POST"', false)
        ->assertSee('action="'.route('logout').'"', false)
        ->assertSee('onclick="return confirm(\'Yakin ingin keluar?\')"', false);
    expect($user->role)->toBe($role);
})->with([
    'Mahasiswa' => ['nadia@student.telkomuniversity.ac.id', 'mahasiswa', '/mahasiswa/beranda'],
    'Admin HIMA' => ['adminhima@student.telkomuniversity.ac.id', 'admin', '/admin-hima/notifikasi'],
    'Dosen' => ['dimasarunika@telkomuniversity.ac.id', 'dosen', '/dosen/permintaan-bimbingan'],
    'Kaprodi Sistem Informasi' => ['kaprodisisteminformasi@telkomuniversity.ac.id', 'kaprodi', '/kaprodi/dashboard'],
    'Kaprodi Informatika' => ['kaprodiinformatika@telkomuniversity.ac.id', 'kaprodi', '/kaprodi/dashboard'],
    'Kaprodi Bisnis Digital' => ['kaprodibisnisdigital@telkomuniversity.ac.id', 'kaprodi', '/kaprodi/dashboard'],
]);

it('invalidates the session and rotates the CSRF token when each role logs out', function (string $email) {
    $this->seed(UserDemoSeeder::class);
    $user = User::where('email', $email)->firstOrFail();

    $this->actingAs($user)->withSession(['logout_probe' => 'present']);
    $previousToken = $this->app['session.store']->token();

    $response = $this->post('/logout');
    $response->assertRedirect(route('login'))
        ->assertSessionMissing('logout_probe');
    $this->assertGuest();

    expect($this->app['session.store']->token())->not->toBe($previousToken);
})->with([
    'Mahasiswa' => ['nadia@student.telkomuniversity.ac.id'],
    'Admin HIMA' => ['adminhima@student.telkomuniversity.ac.id'],
    'Dosen' => ['dimasarunika@telkomuniversity.ac.id'],
    'Kaprodi Sistem Informasi' => ['kaprodisisteminformasi@telkomuniversity.ac.id'],
    'Kaprodi Informatika' => ['kaprodiinformatika@telkomuniversity.ac.id'],
    'Kaprodi Bisnis Digital' => ['kaprodibisnisdigital@telkomuniversity.ac.id'],
]);

it('rejects login attempts from email domains outside the campus accounts', function () {
    $this->postJson('/login', [
        'email' => 'demo@example.test',
        'password' => 'password',
    ])->assertForbidden();

    $this->assertGuest();
});

it('connects student requests, lecturer decisions, notifications, and the lecturer profile', function () {
    $this->seed(UserDemoSeeder::class);
    $student = User::where('email', 'nadia@student.telkomuniversity.ac.id')->firstOrFail();
    $lecturer = User::where('email', 'dimasarunika@telkomuniversity.ac.id')->firstOrFail();
    $this->seed(LombaSeeder::class);
    $lomba = Lomba::query()->where('status_publikasi', 'dipublikasikan')->firstOrFail();

    $this->postJson('/login', [
        'email' => $student->email,
        'password' => 'password',
    ])->assertOk();

    $this->post('/bimbingan', [
        'lomba_id' => $lomba->getKey(),
        'dosen_id' => $lecturer->id,
        'topik_judul' => 'Pendampingan Kompetisi Demo',
        'ringkasan_kebutuhan' => 'Membutuhkan arahan penyusunan proposal.',
        'nama_tim' => 'Tim Demo Tel-Compt',
        'ketua_tim' => $student->name,
        'anggota_tim_ids' => [$student->getKey()],
        'rencana_kegiatan' => 'Menyusun proposal dan jadwal latihan.',
    ])->assertRedirect(route('bimbingan.index'));

    $bimbingan = Bimbingan::query()->firstOrFail();
    expect($bimbingan->status)->toBe(Bimbingan::MENUNGGU);
    expect($lecturer->notifications()->count())->toBe(1);

    $this->post('/logout')->assertRedirect(route('login'));
    $this->postJson('/login', [
        'email' => $lecturer->email,
        'password' => 'password',
    ])->assertOk();

    $this->get('/dosen/profil-keahlian')->assertOk();
    $this->get('/dosen/notifikasi')
        ->assertOk()
        ->assertSee('Permintaan bimbingan baru')
        ->assertSee('Pendampingan Kompetisi Demo');
    $this->get(route('dosen.bimbingan.show', $bimbingan))
        ->assertOk()
        ->assertSee('Pendampingan Kompetisi Demo');

    $this->patch(route('dosen.bimbingan.respond', $bimbingan), [
        'aksi' => 'setuju',
        'catatan' => 'Saya bersedia membimbing tim ini.',
    ])->assertRedirect();

    expect($bimbingan->fresh()->status)->toBe(Bimbingan::DISETUJUI);

    $this->post('/logout')->assertRedirect(route('login'));
    $this->postJson('/login', [
        'email' => $student->email,
        'password' => 'password',
    ])->assertOk();

    $this->get(route('bimbingan.show', $bimbingan))
        ->assertOk()
        ->assertSee('Disetujui')
        ->assertSee('Saya bersedia membimbing tim ini.');
    $this->get('/notifikasi')
        ->assertOk()
        ->assertSee('Keputusan bimbingan');
});
