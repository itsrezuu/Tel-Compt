<?php

use App\Models\Bimbingan;
use App\Models\Lomba;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;

uses(RefreshDatabase::class);

function selesaiOtomatisUser(string $role): User
{
    $user = User::factory()->create();
    $user->forceFill(['role' => $role])->save();

    return $user->refresh();
}

function selesaiOtomatisHari(int $selisih): string
{
    return Carbon::now('Asia/Jakarta')->addDays($selisih)->toDateString();
}

/**
 * @param  array<string, string|null>  $tanggal  tanggal_final, batas_pengumpulan, tenggat_pendaftaran
 */
function selesaiOtomatisLomba(array $tanggal): Lomba
{
    return Lomba::create($tanggal + [
        'judul_lomba' => 'Lomba contoh',
        'penyelenggara' => 'Penyelenggara contoh',
        'kategori' => 'Teknologi',
        'tingkat' => 'Nasional',
        'tenggat_pendaftaran' => selesaiOtomatisHari(-30),
        'link_pendaftaran' => 'https://contoh.example/lomba',
        'status_publikasi' => 'dipublikasikan',
    ]);
}

function selesaiOtomatisBimbingan(User $mahasiswa, User $dosen, ?Lomba $lomba, string $status = Bimbingan::DISETUJUI): Bimbingan
{
    return Bimbingan::create([
        'mahasiswa_id' => $mahasiswa->id,
        'dosen_id' => $dosen->id,
        'lomba_id' => $lomba?->lomba_id,
        'topik_judul' => 'Topik bimbingan contoh',
        'ringkasan_kebutuhan' => 'Membutuhkan arahan.',
        'nama_tim' => 'Tim Contoh',
        'ketua_tim' => $mahasiswa->name,
        'anggota_tim' => 'Anggota 1',
        'rencana_kegiatan' => 'Menyusun rencana.',
        'status' => $status,
        'batas_respons_at' => now()->addDay(),
        'responded_at' => $status === Bimbingan::MENUNGGU ? null : now(),
    ])->refresh();
}

it('finishes an approved bimbingan automatically after its lomba has ended and notifies the student', function (): void {
    $mahasiswa = selesaiOtomatisUser('mahasiswa');
    $dosen = selesaiOtomatisUser('dosen');
    $bimbingan = selesaiOtomatisBimbingan($mahasiswa, $dosen, selesaiOtomatisLomba(['tanggal_final' => selesaiOtomatisHari(-1)]));

    expect(Bimbingan::selesaikanOtomatis())->toBe(1);

    $bimbingan->refresh();
    expect($bimbingan->status)->toBe(Bimbingan::SELESAI)
        ->and($bimbingan->selesai_otomatis)->toBeTrue()
        ->and($mahasiswa->notifications()->count())->toBe(1)
        ->and($mahasiswa->notifications()->first()->data['title'])->toBe('Bimbingan selesai otomatis');

    // Dijalankan ulang tidak menggandakan apa pun.
    expect(Bimbingan::selesaikanOtomatis())->toBe(0)
        ->and($mahasiswa->notifications()->count())->toBe(1);
});

it('keeps the bimbingan open while the lomba is still running or has no lomba', function (?int $selisihHari): void {
    $mahasiswa = selesaiOtomatisUser('mahasiswa');
    $dosen = selesaiOtomatisUser('dosen');

    $lomba = $selisihHari === null ? null : selesaiOtomatisLomba(['tanggal_final' => selesaiOtomatisHari($selisihHari)]);
    $bimbingan = selesaiOtomatisBimbingan($mahasiswa, $dosen, $lomba);

    expect(Bimbingan::selesaikanOtomatis())->toBe(0)
        ->and($bimbingan->refresh()->status)->toBe(Bimbingan::DISETUJUI)
        ->and($bimbingan->selesai_otomatis)->toBeFalse();
})->with([
    'tanpa lomba' => [null],
    'lomba berakhir hari ini' => [0],
    'lomba masih berjalan' => [14],
]);

it('only touches approved bimbingan', function (string $status): void {
    $mahasiswa = selesaiOtomatisUser('mahasiswa');
    $dosen = selesaiOtomatisUser('dosen');
    $lomba = selesaiOtomatisLomba(['tanggal_final' => selesaiOtomatisHari(-1)]);
    $bimbingan = selesaiOtomatisBimbingan($mahasiswa, $dosen, $lomba, $status);

    expect(Bimbingan::selesaikanOtomatis())->toBe(0)
        ->and($bimbingan->refresh()->status)->toBe($status)
        ->and($bimbingan->selesai_otomatis)->toBeFalse();
})->with([Bimbingan::MENUNGGU, Bimbingan::DITOLAK, Bimbingan::SELESAI]);

it('is triggered only by the lomba final date', function (array $tanggal, int $diharapkan): void {
    $mahasiswa = selesaiOtomatisUser('mahasiswa');
    $dosen = selesaiOtomatisUser('dosen');
    selesaiOtomatisBimbingan($mahasiswa, $dosen, selesaiOtomatisLomba($tanggal));

    expect(Bimbingan::selesaikanOtomatis())->toBe($diharapkan);
})->with([
    'tanggal final sudah lewat' => [['tanggal_final' => selesaiOtomatisHari(-2)], 1],
    'tanggal final masih ke depan walau tenggat dan batas pengumpulan lewat' => [['tanggal_final' => selesaiOtomatisHari(5), 'batas_pengumpulan' => selesaiOtomatisHari(-3), 'tenggat_pendaftaran' => selesaiOtomatisHari(-10)], 0],
    'lomba lama tanpa tanggal final walau batas pengumpulan lewat' => [['tanggal_final' => null, 'batas_pengumpulan' => selesaiOtomatisHari(-3)], 0],
    'lomba lama tanpa tanggal final walau tenggat pendaftaran lewat' => [['tanggal_final' => null, 'tenggat_pendaftaran' => selesaiOtomatisHari(-1)], 0],
]);

it('finishes automatically when the student opens the bimbingan page', function (): void {
    $mahasiswa = selesaiOtomatisUser('mahasiswa');
    $dosen = selesaiOtomatisUser('dosen');
    $bimbingan = selesaiOtomatisBimbingan($mahasiswa, $dosen, selesaiOtomatisLomba(['tanggal_final' => selesaiOtomatisHari(-1)]));

    $this->actingAs($mahasiswa)->get(route('bimbingan.index'))->assertOk();

    expect($bimbingan->refresh()->status)->toBe(Bimbingan::SELESAI)
        ->and($bimbingan->selesai_otomatis)->toBeTrue();

    $this->get(route('bimbingan.show', $bimbingan))
        ->assertOk()
        ->assertSee('Bimbingan selesai otomatis');
});

it('leaves archived bimbingan untouched', function (): void {
    $mahasiswa = selesaiOtomatisUser('mahasiswa');
    $dosen = selesaiOtomatisUser('dosen');
    $bimbingan = selesaiOtomatisBimbingan($mahasiswa, $dosen, selesaiOtomatisLomba(['tanggal_final' => selesaiOtomatisHari(-1)]));
    $bimbingan->forceFill(['archived_at' => now()])->saveQuietly();

    expect(Bimbingan::selesaikanOtomatis())->toBe(0)
        ->and($bimbingan->refresh()->status)->toBe(Bimbingan::DISETUJUI);
});

it('tells the lecturer when the bimbingan will finish by itself and still offers the manual button', function (): void {
    $mahasiswa = selesaiOtomatisUser('mahasiswa');
    $dosen = selesaiOtomatisUser('dosen');
    $bimbingan = selesaiOtomatisBimbingan($mahasiswa, $dosen, selesaiOtomatisLomba(['tanggal_final' => selesaiOtomatisHari(10)]));

    $this->actingAs($dosen)->get(route('dosen.bimbingan.show', $bimbingan))
        ->assertOk()
        ->assertSee('Tandai bimbingan selesai')
        ->assertSee('selesai otomatis setelah');
});

it('offers lomba while registration is open regardless of the final date', function (): void {
    $pendaftaranTerbuka = selesaiOtomatisLomba([
        'tanggal_final' => selesaiOtomatisHari(-1),
        'tenggat_pendaftaran' => selesaiOtomatisHari(10),
    ]);
    $pendaftaranDitutup = selesaiOtomatisLomba([
        'tanggal_final' => selesaiOtomatisHari(10),
        'tenggat_pendaftaran' => selesaiOtomatisHari(-1),
    ]);
    $tanpaTanggalFinal = selesaiOtomatisLomba([
        'tanggal_final' => null,
        'tenggat_pendaftaran' => selesaiOtomatisHari(10),
    ]);

    $mahasiswa = selesaiOtomatisUser('mahasiswa');
    $dosen = selesaiOtomatisUser('dosen');

    $this->actingAs($mahasiswa)->get(route('bimbingan.index'))
        ->assertOk()
        ->assertViewHas('adaLombaTersedia', true)
        ->assertSee(route('bimbingan.create', ['dosen_id' => $dosen->getKey()]), false)
        ->assertDontSee('type="button" disabled>Ajukan Bimbingan', false);

    $this->get(route('bimbingan.create'))
        ->assertOk()
        ->assertViewHas('lombaOptions', fn (array $opsi): bool => array_key_exists($pendaftaranTerbuka->lomba_id, $opsi)
            && array_key_exists($tanpaTanggalFinal->lomba_id, $opsi)
            && ! array_key_exists($pendaftaranDitutup->lomba_id, $opsi));
});

it('reports both automatic actions from the artisan command', function (): void {
    $mahasiswa = selesaiOtomatisUser('mahasiswa');
    $dosen = selesaiOtomatisUser('dosen');
    selesaiOtomatisBimbingan($mahasiswa, $dosen, selesaiOtomatisLomba(['tanggal_final' => selesaiOtomatisHari(-1)]));

    $this->artisan('bimbingan:tolak-kadaluarsa')
        ->expectsOutputToContain('1 bimbingan selesai otomatis karena lomba berakhir.')
        ->assertSuccessful();
});
