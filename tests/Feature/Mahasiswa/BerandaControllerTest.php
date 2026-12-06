<?php

use App\Models\Bimbingan;
use App\Models\Lomba;
use App\Models\PengajuanPrestasi;
use App\Models\User;
use App\Models\UsulanLomba;
use App\Notifications\ActivityNotification;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Carbon;

uses(LazilyRefreshDatabase::class);

function mahasiswaBerandaUser(string $role = 'mahasiswa', array $attributes = []): User
{
    $user = User::factory()->create($attributes);
    $user->forceFill(['role' => $role])->save();

    return $user->refresh();
}

function mahasiswaBerandaLomba(array $attributes = []): Lomba
{
    return Lomba::create(array_merge([
        'judul_lomba' => 'Kompetisi TEL-COMPT',
        'penyelenggara' => 'Penyelenggara Kampus',
        'kategori' => 'Teknologi',
        'tingkat' => 'Nasional',
        'pendaftaran_dibuka' => now()->subDay()->toDateString(),
        'tenggat_pendaftaran' => now()->addDays(10)->toDateString(),
        'link_pendaftaran' => 'https://contoh.test/daftar',
        'jenis_pendampingan' => 'konsultasi ringan',
        'status_publikasi' => 'dipublikasikan',
    ], $attributes));
}

function mahasiswaBerandaUsulan(User $mahasiswa, array $attributes = []): UsulanLomba
{
    $createdAt = $attributes['created_at'] ?? null;
    unset($attributes['created_at']);

    $usulan = UsulanLomba::create(array_merge([
        'pengaju_id' => $mahasiswa->getKey(),
        'judul_lomba' => 'Usulan Kompetisi Mahasiswa',
        'link_resmi' => 'https://contoh.test/usulan',
        'deskripsi' => 'Rincian kompetisi yang diusulkan.',
        'status' => 'menunggu',
    ], $attributes));

    if ($createdAt !== null) {
        $usulan->forceFill(['created_at' => $createdAt])->saveQuietly();
    }

    return $usulan;
}

function mahasiswaBerandaPrestasi(User $mahasiswa, array $attributes = []): PengajuanPrestasi
{
    $createdAt = $attributes['created_at'] ?? null;
    unset($attributes['created_at']);

    $prestasi = PengajuanPrestasi::create(array_merge([
        'mahasiswa_id' => $mahasiswa->getKey(),
        'lomba' => 'Kompetisi Prestasi',
        'prestasi_hasil' => 'Finalis nasional',
        'tanggal_pencapaian' => now()->subMonth()->toDateString(),
        'peserta_tim' => 'Tim Mahasiswa',
        'bukti_pendukung_path' => 'prestasi/bukti.pdf',
        'keluaran_lomba_path' => 'prestasi/keluaran.pdf',
        'judul_arsip' => 'Pengalaman mengikuti kompetisi',
        'pengalaman_proses' => 'Persiapan dan pelaksanaan kompetisi.',
        'pembelajaran_saran' => 'Mencatat proses sejak awal.',
        'persetujuan_publikasi' => true,
        'status' => PengajuanPrestasi::STATUS_MENUNGGU_VERIFIKASI,
        'status_arsip' => PengajuanPrestasi::STATUS_ARSIP_BELUM_DITINJAU,
    ], $attributes));

    if ($createdAt !== null) {
        $prestasi->forceFill(['created_at' => $createdAt])->saveQuietly();
    }

    return $prestasi;
}

function mahasiswaBerandaBimbingan(
    User $mahasiswa,
    User $dosen,
    string $status,
    ?int $lombaId = null,
): Bimbingan {
    return Bimbingan::create([
        'mahasiswa_id' => $mahasiswa->getKey(),
        'dosen_id' => $dosen->getKey(),
        'lomba_id' => $lombaId,
        'topik_judul' => 'Persiapan kompetisi',
        'ringkasan_kebutuhan' => 'Arahan untuk rencana kompetisi.',
        'nama_tim' => 'Tim Mahasiswa',
        'ketua_tim' => $mahasiswa->name,
        'anggota_tim' => 'Anggota 1',
        'rencana_kegiatan' => 'Menyusun rencana dan latihan.',
        'status' => $status,
        'batas_respons_at' => now()->addDay(),
        'responded_at' => $status === Bimbingan::MENUNGGU ? null : now(),
    ]);
}

it('shows only the signed in student’s real opportunities and progress', function (): void {
    $this->travelTo(Carbon::parse('2026-11-30 08:00:00', 'Asia/Jakarta'));

    $mahasiswa = mahasiswaBerandaUser('mahasiswa', ['name' => 'Nadia Pramesti']);
    $mahasiswaLain = mahasiswaBerandaUser('mahasiswa', ['name' => 'Mahasiswa Lain']);
    $dosen = mahasiswaBerandaUser('dosen');

    $lombaSegera = mahasiswaBerandaLomba([
        'judul_lomba' => 'Kompetisi yang segera ditutup',
        'tenggat_pendaftaran' => now()->addDays(4)->toDateString(),
    ]);
    $lombaBerikutnya = mahasiswaBerandaLomba([
        'judul_lomba' => 'Kompetisi berikutnya',
        'tenggat_pendaftaran' => now()->addDays(14)->toDateString(),
    ]);
    mahasiswaBerandaLomba([
        'judul_lomba' => 'Kompetisi yang sudah ditutup',
        'tenggat_pendaftaran' => now()->subDay()->toDateString(),
    ]);
    mahasiswaBerandaLomba([
        'judul_lomba' => 'Kompetisi yang belum tayang',
        'status_publikasi' => 'pending',
    ]);

    $mahasiswa->lombaTersimpan()->attach($lombaSegera->getKey());

    $usulan = mahasiswaBerandaUsulan($mahasiswa, [
        'judul_lomba' => 'Usulan milik Nadia',
        'created_at' => now()->subDays(3),
    ]);
    mahasiswaBerandaUsulan($mahasiswaLain, ['judul_lomba' => 'Usulan milik mahasiswa lain']);

    mahasiswaBerandaPrestasi($mahasiswa, [
        'lomba' => 'Prestasi yang menunggu',
        'created_at' => now()->subDays(2),
    ]);
    mahasiswaBerandaPrestasi($mahasiswa, [
        'lomba' => 'Prestasi dengan arsip menunggu',
        'status' => PengajuanPrestasi::STATUS_DISETUJUI,
        'status_arsip' => PengajuanPrestasi::STATUS_ARSIP_MENUNGGU,
        'created_at' => now()->subDay(),
    ]);
    mahasiswaBerandaPrestasi($mahasiswa, [
        'lomba' => 'Prestasi yang disetujui',
        'status' => PengajuanPrestasi::STATUS_DISETUJUI,
        'status_arsip' => PengajuanPrestasi::STATUS_ARSIP_DISETUJUI,
        'created_at' => now(),
    ]);
    mahasiswaBerandaPrestasi($mahasiswaLain, ['lomba' => 'Prestasi milik mahasiswa lain']);

    mahasiswaBerandaBimbingan($mahasiswa, $dosen, Bimbingan::DISETUJUI, (int) $lombaSegera->getKey());
    mahasiswaBerandaBimbingan($mahasiswa, $dosen, Bimbingan::MENUNGGU, (int) $lombaBerikutnya->getKey());
    mahasiswaBerandaBimbingan($mahasiswa, $dosen, Bimbingan::DITOLAK);

    $mahasiswa->notify(new ActivityNotification(
        'Bimbingan diperbarui',
        'Status bimbingan sudah berubah.',
        'bimbingan_status',
        1,
        route('bimbingan.index'),
    ));

    $response = $this->actingAs($mahasiswa)
        ->get(route('mahasiswa.beranda'))
        ->assertOk()
        ->assertSee('Selamat datang, Nadia Pramesti')
        ->assertSee('Kompetisi yang segera ditutup')
        ->assertSee('Kompetisi berikutnya')
        ->assertSee('Usulan milik Nadia')
        ->assertSee('Prestasi dengan arsip menunggu')
        ->assertDontSee('Kompetisi yang sudah ditutup')
        ->assertDontSee('Kompetisi yang belum tayang')
        ->assertDontSee('Usulan milik mahasiswa lain')
        ->assertDontSee('Prestasi milik mahasiswa lain')
        ->assertViewHas('ringkasan', fn (array $ringkasan): bool => array_column($ringkasan, 'nilai') === [2, 1, 3, 2, 2])
        ->assertViewHas('unreadNotifications', 1)
        ->assertDontSee('Ada 1 notifikasi yang belum dibaca.')
        ->assertDontSee('Buka pusat notifikasi')
        ->assertViewHas('pengajuanTerbaru', function ($pengajuanTerbaru): bool {

            $judulTerbaru = $pengajuanTerbaru->pluck('judul')
                ->map(fn (string $judul): string => explode(' · ', $judul, 2)[1] ?? $judul)
                ->all();

            return $judulTerbaru === [
                'Prestasi yang disetujui',
                'Prestasi dengan arsip menunggu',
                'Prestasi yang menunggu',
                'Usulan milik Nadia',
            ];
        });

    expect($response->getContent())->toContain('Arsip menunggu');
});

it('shows empty states and omits the profile fallback card when the student has no activity', function (): void {
    $mahasiswa = mahasiswaBerandaUser();

    $this->actingAs($mahasiswa)
        ->get(route('mahasiswa.beranda'))
        ->assertOk()
        ->assertSee('Belum ada lomba yang mendekati tenggat')
        ->assertSee('Belum ada pengajuan baru')
        ->assertDontSee("hero-aside");
});

it('redirects guests and forbids other roles from opening the student dashboard', function (): void {
    $this->get(route('mahasiswa.beranda'))
        ->assertRedirect(route('login'));

    $this->actingAs(mahasiswaBerandaUser('admin'))
        ->get(route('mahasiswa.beranda'))
        ->assertForbidden();
});

it('redirects a signed in student to the dashboard', function (): void {
    $mahasiswa = mahasiswaBerandaUser('mahasiswa', [
        'email' => 'dashboard@student.telkomuniversity.ac.id',
    ]);

    $this->postJson(route('login.store'), [
        'email' => $mahasiswa->email,
        'password' => 'password',
    ])
        ->assertOk()
        ->assertJsonPath('redirect', route('mahasiswa.beranda'));
});
