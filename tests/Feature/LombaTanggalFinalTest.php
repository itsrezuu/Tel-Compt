<?php

use App\Models\Lomba;
use App\Models\User;
use App\Models\UsulanLomba;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;

uses(RefreshDatabase::class);

function lombaFinalAdmin(): User
{
    $user = User::factory()->create();
    $user->forceFill(['role' => 'admin'])->save();

    return $user->refresh();
}

function lombaFinalHari(int $selisih): string
{
    return Carbon::now('Asia/Jakarta')->addDays($selisih)->toDateString();
}

/**
 * @param  array<string, mixed>  $ubah
 * @return array<string, mixed>
 */
function lombaFinalPayload(array $ubah = []): array
{
    return $ubah + [
        'judul_lomba' => 'Lomba contoh',
        'penyelenggara' => 'Penyelenggara contoh',
        'kategori' => 'Teknologi',
        'tingkat' => 'Nasional',
        'pendaftaran_dibuka' => lombaFinalHari(-5),
        'tenggat_pendaftaran' => lombaFinalHari(10),
        'batas_pengumpulan' => null,
        'tanggal_final' => lombaFinalHari(20),
        'link_pendaftaran' => 'https://contoh.example/daftar',
        'deskripsi' => 'Deskripsi contoh.',
    ];
}

it('marks the final date as required on the lomba form', function (): void {
    $this->actingAs(lombaFinalAdmin())->get(route('admin.lomba.create'))
        ->assertOk()
        ->assertSee('Tanggal final *')
        ->assertSee('selesai otomatis setelah tanggal ini')
        ->assertDontSee('Jenis pendampingan')
        ->assertDontSee('name="jenis_pendampingan"');
});

it('rejects a new lomba without a final date', function (): void {
    $this->actingAs(lombaFinalAdmin())
        ->post(route('admin.lomba.store'), lombaFinalPayload(['tanggal_final' => null]))
        ->assertSessionHasErrors('tanggal_final');

    expect(Lomba::count())->toBe(0);
});

it('rejects a final date before the registration deadline', function (): void {
    $this->actingAs(lombaFinalAdmin())
        ->post(route('admin.lomba.store'), lombaFinalPayload(['tanggal_final' => lombaFinalHari(5)]))
        ->assertSessionHasErrors('tanggal_final');

    expect(Lomba::count())->toBe(0);
});

it('creates a lomba when the final date is filled in', function (): void {
    $this->actingAs(lombaFinalAdmin())
        ->post(route('admin.lomba.store'), lombaFinalPayload())
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('admin.lomba.index'));

    expect(Lomba::firstOrFail()->tanggal_final->toDateString())->toBe(lombaFinalHari(20));
});

it('does not let an admin clear the final date when editing a lomba', function (): void {
    $admin = lombaFinalAdmin();
    $this->actingAs($admin)->post(route('admin.lomba.store'), lombaFinalPayload());
    $lomba = Lomba::firstOrFail();

    $this->put(route('admin.lomba.update', $lomba), lombaFinalPayload(['tanggal_final' => null]))
        ->assertSessionHasErrors('tanggal_final');

    expect($lomba->refresh()->tanggal_final)->not->toBeNull();
});

it('requires the final date when publishing a student proposal as a lomba', function (): void {
    $usulan = UsulanLomba::create([
        'pengaju_id' => User::factory()->create()->id,
        'judul_lomba' => 'Usulan contoh',
        'link_resmi' => 'https://contoh.example/usulan',
        'deskripsi' => 'Deskripsi contoh.',
        'status' => 'menunggu',
    ]);

    $admin = lombaFinalAdmin();
    $this->actingAs($admin)
        ->get(route('admin.usulan.show', $usulan))
        ->assertOk()
        ->assertDontSee('Jenis pendampingan')
        ->assertDontSee('name="jenis_pendampingan"');

    $this->actingAs($admin)
        ->post(route('admin.usulan.publikasikan', $usulan), lombaFinalPayload(['tanggal_final' => null]))
        ->assertSessionHasErrors('tanggal_final');

    expect(Lomba::count())->toBe(0)
        ->and($usulan->refresh()->status)->toBe('menunggu');

    $this->post(route('admin.usulan.publikasikan', $usulan), lombaFinalPayload())
        ->assertSessionHasNoErrors();

    expect(Lomba::count())->toBe(1)
        ->and($usulan->refresh()->status)->toBe('dipublikasikan')
        ->and(Lomba::firstOrFail()->tanggal_final->toDateString())->toBe(lombaFinalHari(20));
});
