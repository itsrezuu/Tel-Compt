<?php

use App\Models\Bimbingan;
use App\Models\Konsultasi;
use App\Models\Lomba;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function cetakLogUser(string $role, ?string $name = null): User
{
    $user = User::factory()->create();

    $user->forceFill([
        'role' => $role,
        'name' => $name ?? $user->name,
    ])->save();

    return $user->refresh();
}

function cetakLogBimbingan(User $student, User $lecturer, string $status): Bimbingan
{
    $lomba = Lomba::create([
        'judul_lomba' => 'Kompetisi Cetak Log',
        'penyelenggara' => 'Penyelenggara Demo',
        'kategori' => 'Teknologi',
        'tingkat' => 'Nasional',
        'pendaftaran_dibuka' => now()->subDay()->toDateString(),
        'tenggat_pendaftaran' => now()->addMonth()->toDateString(),
        'link_pendaftaran' => 'https://example.test/daftar',
        'jenis_pendampingan' => 'pembimbing resmi wajib',
        'status_publikasi' => 'dipublikasikan',
    ]);

    return Bimbingan::create([
        'mahasiswa_id' => $student->getKey(),
        'dosen_id' => $lecturer->getKey(),
        'lomba_id' => $lomba->getKey(),
        'topik_judul' => 'Topik cetak log',
        'ringkasan_kebutuhan' => 'Membutuhkan arahan menyusun proposal.',
        'nama_tim' => 'Tim Cetak',
        'ketua_tim' => $student->name,
        'anggota_tim' => 'Anggota Satu',
        'rencana_kegiatan' => 'Menyusun proposal.',
        'status' => $status,
        'catatan_dosen' => 'gas gas',
        'batas_respons_at' => now()->addDay(),
        'responded_at' => now(),
    ]);
}

function cetakLogKonsultasi(Bimbingan $bimbingan, string $isi, string $status, ?string $arahan = null): Konsultasi
{
    return Konsultasi::create([
        'bimbingan_id' => $bimbingan->getKey(),
        'mahasiswa_id' => $bimbingan->mahasiswa_id,
        'dosen_id' => $bimbingan->dosen_id,
        'pertanyaan' => $isi,
        'jawaban_arahan' => $arahan,
        'status' => $status,
        'responded_at' => $status === Konsultasi::MENUNGGU ? null : now(),
    ]);
}

it('shows the print template with only approved logs', function (): void {
    $student = cetakLogUser('mahasiswa', 'Nadia Pramesti');
    $lecturer = cetakLogUser('dosen', 'Dimas Arunika');
    $bimbingan = cetakLogBimbingan($student, $lecturer, Bimbingan::DISETUJUI);

    cetakLogKonsultasi($bimbingan, 'Log disetujui pertama', Konsultasi::DITANGGAPI, 'Lanjutkan ke prototipe.');
    cetakLogKonsultasi($bimbingan, 'Log yang masih ditolak', Konsultasi::DITOLAK, 'Perbaiki dulu.');

    $this->actingAs($student)
        ->get(route('bimbingan.cetak-log', $bimbingan))
        ->assertOk()
        ->assertSee('Log Bimbingan Lomba')
        ->assertSee('Kompetisi Cetak Log')
        ->assertSee('Log disetujui pertama')
        ->assertSee('Lanjutkan ke prototipe.')
        ->assertDontSee('Log yang masih ditolak');
});

it('redirects back when there is no approved log yet', function (): void {
    $student = cetakLogUser('mahasiswa');
    $lecturer = cetakLogUser('dosen');
    $bimbingan = cetakLogBimbingan($student, $lecturer, Bimbingan::DISETUJUI);

    cetakLogKonsultasi($bimbingan, 'Masih menunggu', Konsultasi::MENUNGGU);

    $this->actingAs($student)
        ->get(route('bimbingan.cetak-log', $bimbingan))
        ->assertRedirect(route('bimbingan.show', $bimbingan))
        ->assertSessionHas('error');
});

it('redirects back when the guidance request is not approved', function (): void {
    $student = cetakLogUser('mahasiswa');
    $lecturer = cetakLogUser('dosen');
    $bimbingan = cetakLogBimbingan($student, $lecturer, Bimbingan::DITOLAK);

    $this->actingAs($student)
        ->get(route('bimbingan.cetak-log', $bimbingan))
        ->assertRedirect(route('bimbingan.show', $bimbingan))
        ->assertSessionHas('error');
});

it('forbids other students and lecturers from printing the log', function (): void {
    $student = cetakLogUser('mahasiswa');
    $otherStudent = cetakLogUser('mahasiswa');
    $lecturer = cetakLogUser('dosen');
    $bimbingan = cetakLogBimbingan($student, $lecturer, Bimbingan::DISETUJUI);

    cetakLogKonsultasi($bimbingan, 'Log rahasia', Konsultasi::DITANGGAPI, 'Oke.');

    $this->actingAs($otherStudent)
        ->get(route('bimbingan.cetak-log', $bimbingan))
        ->assertForbidden();

    $this->actingAs($lecturer)
        ->get(route('bimbingan.cetak-log', $bimbingan))
        ->assertForbidden();
});

it('shows an active download button only when an approved log exists', function (): void {
    $student = cetakLogUser('mahasiswa');
    $lecturer = cetakLogUser('dosen');
    $bimbingan = cetakLogBimbingan($student, $lecturer, Bimbingan::DISETUJUI);

    $this->actingAs($student)
        ->get(route('bimbingan.show', $bimbingan))
        ->assertOk()
        ->assertSee('Tombol unduh aktif setelah ada log yang disetujui dosen.')
        ->assertDontSee(route('bimbingan.cetak-log', $bimbingan));

    cetakLogKonsultasi($bimbingan, 'Log disetujui', Konsultasi::DITANGGAPI, 'Bagus.');

    $this->get(route('bimbingan.show', $bimbingan))
        ->assertOk()
        ->assertSee('Unduh log bimbingan')
        ->assertSee(route('bimbingan.cetak-log', $bimbingan));
});