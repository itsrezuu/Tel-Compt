<?php

use App\Models\BidangKeahlian;
use App\Models\Lomba;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

function bimbinganDirectoryUser(string $role, string $name): User
{
    $user = User::factory()->create();

    $user->forceFill([
        'role' => $role,
        'name' => $name,
    ])->save();

    return $user->refresh();
}

function bimbinganDirectoryLomba(string $title): Lomba
{
    return Lomba::create([
        'judul_lomba' => $title,
        'penyelenggara' => 'Penyelenggara Contoh',
        'kategori' => 'Teknologi',
        'tingkat' => 'Nasional',
        'pendaftaran_dibuka' => now()->subDay()->toDateString(),
        'tenggat_pendaftaran' => now()->addMonth()->toDateString(),
        'link_pendaftaran' => 'https://example.test/daftar',
        'jenis_pendampingan' => 'pembimbing resmi wajib',
        'status_publikasi' => 'dipublikasikan',
    ]);
}

it('shows lecturer profile photos, names, NIP, study programs, and expertise tags from profile data', function (): void {
    Storage::fake('public');
    $student = bimbinganDirectoryUser('mahasiswa', 'Nadia Mahasiswa');
    $lecturer = bimbinganDirectoryUser('dosen', 'Dimas Arunika, M.Kom.');
    $lecturer->forceFill([
        'nim_nip' => '25990026',
        'program_studi' => 'Sistem Informasi',
        'deskripsi_keahlian' => 'Riset sistem cerdas dan pembelajaran mesin.',
        'foto_profil' => 'foto-profil/dimas.png',
    ])->save();
    Storage::disk('public')->put('foto-profil/dimas.png', 'profile-photo');
    $expertise = BidangKeahlian::create(['nama_bidang' => 'Machine Learning']);
    $lecturer->keahlian()->attach($expertise->getKey());
    $lecturerWithoutStoredPhoto = bimbinganDirectoryUser('dosen', 'Dosen Foto Kosong, M.Kom.');
    $lecturerWithoutStoredPhoto->forceFill(['foto_profil' => 'foto-profil/tidak-ada.png'])->save();
    bimbinganDirectoryUser('admin', 'Admin Tidak Ditampilkan');
    bimbinganDirectoryLomba('Kompetisi Direktori Foto');

    $this->actingAs($student)
        ->get(route('bimbingan.index'))
        ->assertOk()
        ->assertSee('Temukan Dosen Pembimbing')
        ->assertSee('Dimas Arunika, S.Kom., M.Kom.')
        ->assertSee('NIP 25990026')
        ->assertSee('Sistem Informasi')
        ->assertSee('Riset sistem cerdas dan pembelajaran mesin.')
        ->assertSee('Machine Learning')
        ->assertSee('src="'.Storage::disk('public')->url('foto-profil/dimas.png').'"', false)
        ->assertSee('Foto profil belum tersedia')
        ->assertSee(route('bimbingan.create', ['dosen_id' => $lecturer->getKey()]), false)
        ->assertSee('Ajukan Bimbingan')
        ->assertDontSee('Admin Tidak Ditampilkan');
});

it('filters lecturers by name and expertise tags', function (): void {
    $student = bimbinganDirectoryUser('mahasiswa', 'Mahasiswa Penguji');
    $firstLecturer = bimbinganDirectoryUser('dosen', 'Amanda Rizky Rossitika, S.Kom., M.Kom.');
    $secondLecturer = bimbinganDirectoryUser('kaprodi', 'Rizqi Ramadhan, S.T., M.Kom.');
    $firstTag = BidangKeahlian::create(['nama_bidang' => 'Artificial Intelligence']);
    $secondTag = BidangKeahlian::create(['nama_bidang' => 'Jaringan Komputer']);
    $firstLecturer->keahlian()->attach($firstTag->getKey());
    $secondLecturer->keahlian()->attach($secondTag->getKey());

    $this->actingAs($student)
        ->get(route('bimbingan.index', ['q' => 'Amanda Rizky']))
        ->assertOk()
        ->assertSee('Amanda Rizky Rossitika')
        ->assertDontSee('Rizqi Ramadhan');

    $this->get(route('bimbingan.index', ['q' => 'jaringan komputer']))
        ->assertOk()
        ->assertSee('Rizqi Ramadhan')
        ->assertDontSee('Amanda Rizky');
});

it('shows an explicit no-results state for a search with no matching lecturer', function (): void {
    $student = bimbinganDirectoryUser('mahasiswa', 'Mahasiswa Penguji');
    bimbinganDirectoryUser('dosen', 'Dosen Dengan Keahlian Lain');

    $this->actingAs($student)
        ->get(route('bimbingan.index', ['q' => 'kuantum-unik']))
        ->assertOk()
        ->assertSee('Tidak ada dosen yang cocok')
        ->assertSee('kuantum-unik')
        ->assertSee('Hapus pencarian');
});

it('preselects the lecturer card choice and submits through the existing application validation', function (): void {
    $student = bimbinganDirectoryUser('mahasiswa', 'Ketua Mahasiswa');
    $lecturer = bimbinganDirectoryUser('dosen', 'Dosen Pilihan, M.Kom.');
    $competition = bimbinganDirectoryLomba('Kompetisi Direktori Bimbingan');

    $this->actingAs($student)
        ->get(route('bimbingan.index'))
        ->assertOk()
        ->assertSee(route('bimbingan.create', ['dosen_id' => $lecturer->getKey()]), false);

    $this->get(route('bimbingan.create', ['dosen_id' => $lecturer->getKey()]))
        ->assertOk()
        ->assertSee('value="Dosen Pilihan, M.Kom."', false)
        ->assertSee('value="'.$lecturer->getKey().'" selected', false);

    $this->post(route('bimbingan.store'), [
        'lomba_id' => $competition->getKey(),
        'dosen_id' => $lecturer->getKey(),
        'topik_judul' => 'Topik dari direktori dosen',
        'ringkasan_kebutuhan' => 'Membutuhkan arahan untuk mengembangkan proposal.',
        'nama_tim' => 'Tim Direktori',
        'ketua_tim' => $student->name,
        'anggota_tim_ids' => [$student->getKey()],
    ])->assertRedirect(route('bimbingan.index'));

    $this->assertDatabaseHas('bimbingan', [
        'mahasiswa_id' => $student->getKey(),
        'dosen_id' => $lecturer->getKey(),
        'lomba_id' => $competition->getKey(),
    ]);
});

it('keeps the lecturer directory restricted to students', function (): void {
    $lecturer = bimbinganDirectoryUser('dosen', 'Dosen Bukan Mahasiswa');

    $this->actingAs($lecturer)
        ->get(route('bimbingan.index'))
        ->assertForbidden();
});
