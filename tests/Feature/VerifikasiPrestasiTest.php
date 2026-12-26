<?php

use App\Models\PengajuanPrestasi;
use App\Models\User;
use App\Notifications\ActivityNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

function scrum31User(string $role): User
{
    $user = User::factory()->create();
    $user->forceFill(['role' => $role])->save();

    return $user->refresh();
}

function scrum31Pengajuan(User $mahasiswa, array $overrides = []): PengajuanPrestasi
{
    return PengajuanPrestasi::create(array_merge([
        'mahasiswa_id' => $mahasiswa->id,
        'lomba' => 'Kompetisi Desain Aksesibel',
        'prestasi_hasil' => 'Juara 2 · Nasional',
        'tanggal_pencapaian' => '2025-11-20',
        'peserta_tim' => 'Tim Akses',
        'bukti_pendukung_path' => 'prestasi/sertifikat.pdf',
        'keluaran_lomba_path' => 'prestasi/prototype.png',
        'judul_arsip' => 'Menguji aksesibilitas prototipe',
        'pengalaman_proses' => 'Tim menguji navigasi dengan peserta.',
        'pembelajaran_saran' => 'Dokumentasikan temuan sejak awal.',
        'dokumen_pengalaman_path' => 'prestasi/catatan.pdf',
        'persetujuan_publikasi' => true,
        'status' => PengajuanPrestasi::STATUS_MENUNGGU_VERIFIKASI,
    ], $overrides));
}

it('lists, searches, filters, and opens applications only for Admin HIMA', function (): void {
    $student = scrum31User('mahasiswa');
    $record = scrum31Pengajuan($student);
    $other = scrum31Pengajuan($student, ['lomba' => 'Lomba Berbeda']);

    $this->get('/admin-hima/verifikasi')->assertRedirect(route('login'));
    $this->actingAs(scrum31User('dosen'))->get('/admin-hima/verifikasi')->assertForbidden();
    $this->actingAs($student)->get('/admin-hima/verifikasi/'.$record->getKey())->assertForbidden();

    $admin = scrum31User('admin');
    $this->actingAs($admin)->get('/admin-hima/verifikasi?status=menunggu_verifikasi&q=P-001')
        ->assertOk()->assertSee($record->nomor_pengajuan)->assertDontSee($other->lomba);
    $this->get('/admin-hima/verifikasi/'.$record->getKey())->assertOk()
        ->assertSee('Prestasi &amp; bukti', false)->assertSee('Moderasi pengalaman');
    $approved = scrum31Pengajuan($student, ['status' => 'disetujui', 'status_arsip' => 'menunggu']);
    $this->get('/admin-hima/verifikasi?status=arsip_menunggu')->assertOk()->assertSee($approved->nomor_pengajuan);
});

it('shows green, yellow, and red status badges on the verification detail page', function (): void {
    $student = scrum31User('mahasiswa');
    $admin = scrum31User('admin');
    $waiting = scrum31Pengajuan($student, ['status' => 'menunggu_verifikasi']);
    $approved = scrum31Pengajuan($student, ['status' => 'disetujui']);
    $finished = scrum31Pengajuan($student, ['status' => 'selesai']);
    $rejected = scrum31Pengajuan($student, ['status' => 'ditolak']);

    $this->actingAs($admin)->get('/admin-hima/verifikasi/'.$approved->getKey())
        ->assertOk()->assertSee('<span class="rv-status success">', false);
    $this->get('/admin-hima/verifikasi/'.$finished->getKey())
        ->assertOk()->assertSee('<span class="rv-status success">', false);
    $this->get('/admin-hima/verifikasi/'.$waiting->getKey())
        ->assertOk()->assertSee('<span class="rv-status waiting">', false);
    $this->get('/admin-hima/verifikasi/'.$rejected->getKey())
        ->assertOk()->assertSee('<span class="rv-status rejected">', false);
});

it('renders one decision note field for both approval and rejection actions', function (): void {
    $student = scrum31User('mahasiswa');
    $record = scrum31Pengajuan($student);

    $response = $this->actingAs(scrum31User('admin'))
        ->get('/admin-hima/verifikasi/'.$record->getKey())
        ->assertOk()
        ->assertSee('formaction="'.route('admin.verifikasi.tolak', $record).'"', false)
        ->assertSee('formnovalidate', false)
        ->assertDontSee('<label class="rv-field">Alasan penolakan', false);

    expect(substr_count($response->getContent(), 'name="catatan_keputusan"'))->toBe(1);
});
it('serves uploaded evidence only through an authorized private route', function (): void {
    Storage::fake('local');
    $student = scrum31User('mahasiswa');
    $record = scrum31Pengajuan($student);
    Storage::disk('local')->put($record->bukti_pendukung_path, 'private evidence');

    $this->get('/admin-hima/verifikasi/'.$record->getKey().'/berkas/bukti-pendukung')->assertRedirect(route('login'));
    $this->actingAs(scrum31User('dosen'))->get('/admin-hima/verifikasi/'.$record->getKey().'/berkas/bukti-pendukung')->assertForbidden();
    $this->actingAs(scrum31User('admin'))->get('/admin-hima/verifikasi/'.$record->getKey().'/berkas/bukti-pendukung')->assertOk();
    $this->get('/admin-hima/verifikasi/'.$record->getKey().'/berkas/unknown')->assertNotFound();
});

it('approves the achievement, keeps an unapproved archive pending, and honors student consent', function (): void {
    $student = scrum31User('mahasiswa');
    $admin = scrum31User('admin');
    $record = scrum31Pengajuan($student);

    $this->actingAs($admin)->patch('/admin-hima/verifikasi/'.$record->getKey().'/setujui', [
        'bukti_sesuai' => '1', 'publikasikan_prestasi' => '1', 'catatan_keputusan' => 'Catatan persetujuan dari textarea bersama.',
    ])->assertRedirect(route('admin.verifikasi.show', $record));

    expect($record->fresh()->status)->toBe('disetujui');
    expect($record->fresh()->status_arsip)->toBe('menunggu');
    expect($record->fresh()->catatan_keputusan)->toBe('Catatan persetujuan dari textarea bersama.');
    expect($record->fresh()->publikasikan_prestasi)->toBeTrue();
    expect($student->notifications()->where('type', ActivityNotification::class)->count())->toBe(1);

    $recordTanpaConsent = scrum31Pengajuan($student, ['persetujuan_publikasi' => false]);
    $this->patch('/admin-hima/verifikasi/'.$recordTanpaConsent->getKey().'/setujui', [
        'bukti_sesuai' => '1', 'pengalaman_layak' => '1',
        'publikasikan_prestasi' => '1',
    ])->assertRedirect();
    expect($recordTanpaConsent->fresh()->publikasikan_prestasi)->toBeFalse();
});

it('approves an archive through a separate moderation step', function (): void {
    $student = scrum31User('mahasiswa');
    $record = scrum31Pengajuan($student, ['status' => 'disetujui', 'status_arsip' => 'menunggu', 'publikasikan_prestasi' => true]);
    $admin = scrum31User('admin');

    $this->actingAs($admin)->get(route('admin.verifikasi.show', $record))
        ->assertOk()
        ->assertSee('Publikasikan prestasi di Galeri Prestasi')
        ->assertDontSee('Publikasikan pengalaman di Basis Pengetahuan');

    $this->actingAs($admin)->patch('/admin-hima/verifikasi/'.$record->getKey().'/setujui', [
        'bukti_sesuai' => '1', 'pengalaman_layak' => '1',
    ])->assertRedirect();

    expect($record->fresh()->status)->toBe('disetujui');
    expect($record->fresh()->status_arsip)->toBe('disetujui');
    expect($record->fresh()->publikasikan_prestasi)->toBeTrue();
    expect($student->notifications()->where('type', ActivityNotification::class)->count())->toBe(1);
});

it('rejects an archive separately without reversing an approved achievement', function (): void {
    $student = scrum31User('mahasiswa');
    $record = scrum31Pengajuan($student, ['status' => 'disetujui', 'status_arsip' => 'menunggu', 'publikasikan_prestasi' => true]);
    $this->actingAs(scrum31User('admin'))->patch('/admin-hima/verifikasi/'.$record->getKey().'/tolak', [
        'catatan_keputusan' => 'Arsip memuat data pribadi peserta.',
    ])->assertRedirect();

    expect($record->fresh()->status)->toBe('disetujui');
    expect($record->fresh()->status_arsip)->toBe('ditolak');
    expect($record->fresh()->catatan_keputusan)->toBe('Arsip memuat data pribadi peserta.');
    expect($record->fresh()->publikasikan_prestasi)->toBeTrue();
    expect($student->notifications()->where('type', ActivityNotification::class)->count())->toBe(1);
});

it('requires decision evidence and a rejection reason and notifies the student', function (): void {
    $student = scrum31User('mahasiswa');
    $admin = scrum31User('admin');
    $record = scrum31Pengajuan($student);

    $this->actingAs($admin)->patch('/admin-hima/verifikasi/'.$record->getKey().'/setujui', [])->assertSessionHasErrors(['bukti_sesuai']);
    expect($record->fresh()->status)->toBe('menunggu_verifikasi');
    $this->patch('/admin-hima/verifikasi/'.$record->getKey().'/tolak', [])->assertSessionHasErrors('catatan_keputusan');
    $this->patch('/admin-hima/verifikasi/'.$record->getKey().'/tolak', ['catatan_keputusan' => 'Bukti hasil tidak cocok.'])->assertRedirect();

    expect($record->fresh()->status)->toBe('ditolak');
    expect($record->fresh()->catatan_keputusan)->toBe('Bukti hasil tidak cocok.');
    expect($record->fresh()->publikasikan_prestasi)->toBeFalse();
    expect($student->notifications()->where('type', ActivityNotification::class)->firstOrFail()->data['type'])->toBe('prestasi_status');
});

it('shows the experience story publicly only after its archive is approved', function (string $statusArsip, bool $tampil): void {
    $student = scrum31User('mahasiswa');
    $record = scrum31Pengajuan($student, [
        'status' => PengajuanPrestasi::STATUS_DISETUJUI,
        'status_arsip' => $statusArsip,
        'publikasikan_prestasi' => true,
    ]);
    $this->actingAs($student);

    foreach ([route('mahasiswa.pengetahuan.index'), route('mahasiswa.pengetahuan.prestasi', $record)] as $url) {
        $response = $this->get($url)->assertOk()->assertSee($record->lomba);

        if ($tampil) {
            $response->assertSee($record->judul_arsip)->assertSee($record->pengalaman_proses);
        } else {
            $response->assertDontSee($record->judul_arsip)->assertDontSee($record->pengalaman_proses);
        }
    }
})->with([
    'menunggu' => [PengajuanPrestasi::STATUS_ARSIP_MENUNGGU, false],
    'ditolak' => [PengajuanPrestasi::STATUS_ARSIP_DITOLAK, false],
    'disetujui' => [PengajuanPrestasi::STATUS_ARSIP_DISETUJUI, true],
]);

it('lets Admin HIMA manage only gallery achievements from the content page', function (): void {
    $student = scrum31User('mahasiswa');
    $published = scrum31Pengajuan($student, [
        'lomba' => 'Lomba Tayang',
        'status' => PengajuanPrestasi::STATUS_DISETUJUI,
        'publikasikan_prestasi' => true,
    ]);
    scrum31Pengajuan($student, ['lomba' => 'Lomba Draf', 'status' => PengajuanPrestasi::STATUS_DISETUJUI]);
    scrum31Pengajuan($student, ['lomba' => 'Lomba Belum Diverifikasi']);

    $this->actingAs(scrum31User('admin'))
        ->get(route('admin.konten.index'))
        ->assertOk()
        ->assertViewHas('counts', ['semua' => 2, 'dipublikasikan' => 1, 'draf' => 1])
        ->assertSee('Lomba Tayang')
        ->assertSee('Lomba Draf')
        ->assertDontSee('Lomba Belum Diverifikasi')
        ->assertDontSee('Basis Pengetahuan')
        ->assertDontSee('Tambah konten');

    $this->get(route('admin.konten.index', ['status' => 'draf', 'q' => 'Draf']))
        ->assertOk()
        ->assertSee('Lomba Draf')
        ->assertDontSee('Lomba Tayang');

    $this->patch(route('admin.konten.galeri.publikasi', $published))->assertRedirect();
    expect($published->fresh()->publikasikan_prestasi)->toBeFalse();
});

it('serves the experience photo in the gallery only when it is approved and published', function (array $overrides, bool $tampil): void {
    Storage::fake('local');
    Storage::disk('local')->put('prestasi/foto.jpg', 'isi-foto');
    Storage::disk('local')->put('prestasi/catatan.pdf', 'isi-pdf');
    $record = scrum31Pengajuan(scrum31User('mahasiswa'), array_merge([
        'status' => PengajuanPrestasi::STATUS_DISETUJUI,
        'status_arsip' => PengajuanPrestasi::STATUS_ARSIP_DISETUJUI,
        'publikasikan_prestasi' => true,
        'dokumen_pengalaman_path' => 'prestasi/foto.jpg',
    ], $overrides));
    $photoUrl = route('mahasiswa.pengetahuan.foto', $record);

    $this->get($photoUrl)->assertRedirect(route('login'));
    $this->actingAs(scrum31User('mahasiswa'));

    if ($tampil) {
        $this->get($photoUrl)->assertOk()->assertStreamedContent('isi-foto');
        $this->get(route('mahasiswa.pengetahuan.index'))->assertSee($photoUrl, false);
        $this->get(route('mahasiswa.pengetahuan.prestasi', $record))->assertOk()->assertSee($photoUrl, false);
    } else {
        $this->get($photoUrl)->assertNotFound();
        $this->get(route('mahasiswa.pengetahuan.index'))->assertOk()->assertDontSee($photoUrl, false);
    }
})->with([
    'disetujui' => [[], true],
    'arsip menunggu' => [['status_arsip' => PengajuanPrestasi::STATUS_ARSIP_MENUNGGU], false],
    'publikasi ditarik' => [['publikasikan_prestasi' => false], false],
    'dokumen lama berupa PDF' => [['dokumen_pengalaman_path' => 'prestasi/catatan.pdf'], false],
    'tanpa foto' => [['dokumen_pengalaman_path' => null], false],
]);
