<?php

use App\Models\Lomba;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function lombaSayaMahasiswa(): User
{
    $user = User::factory()->create();
    $user->forceFill(['role' => 'mahasiswa'])->save();

    return $user->refresh();
}
function buatLombaSaya(array $atribut = []): Lomba
{
    return Lomba::create($atribut + [
        'judul_lomba' => 'Kompetisi Pilihan',
        'penyelenggara' => 'Penyelenggara Telkom',
        'kategori' => 'Teknologi',
        'tingkat' => 'Nasional',
        'pendaftaran_dibuka' => today()->subDays(3)->toDateString(),
        'tenggat_pendaftaran' => today()->addDays(20)->toDateString(),
        'deskripsi' => 'Informasi singkat mengenai kompetisi.',
        'link_pendaftaran' => 'https://contoh.example/daftar',
        'status_publikasi' => 'dipublikasikan',
    ]);
}

it('menampilkan hanya lomba milik mahasiswa yang masuk beserta jumlah tersimpan', function () {
    $mahasiswa = lombaSayaMahasiswa();
    $lombaPertama = buatLombaSaya(['judul_lomba' => 'Inovasi Kampus']);
    $lombaKedua = buatLombaSaya(['judul_lomba' => 'Kompetisi Desain']);
    $lombaMahasiswaLain = buatLombaSaya(['judul_lomba' => 'Pilihan Mahasiswa Lain']);
    $mahasiswaLain = lombaSayaMahasiswa();

    $mahasiswa->lombaTersimpan()->attach([$lombaPertama->getKey(), $lombaKedua->getKey()]);
    $mahasiswaLain->lombaTersimpan()->attach($lombaMahasiswaLain->getKey());

    $this->actingAs($mahasiswa)
        ->get(route('mahasiswa.lomba-saya.index'))
        ->assertOk()
        ->assertSee('2 lomba tersimpan')
        ->assertSee('Inovasi Kampus')
        ->assertSee('Penyelenggara Telkom')
        ->assertSee('Pendaftaran dibuka')
        ->assertDontSee('Pilihan Mahasiswa Lain')
        ->assertDontSee('Pendampingan')
        ->assertDontSee('jenis_pendampingan');
});

it('mencari berdasarkan judul dan penyelenggara serta menerapkan filter lomba tersimpan', function () {
    $mahasiswa = lombaSayaMahasiswa();
    $lombaTeknologi = buatLombaSaya([
        'judul_lomba' => 'Inovasi Digital',
        'penyelenggara' => 'Telkom Indonesia',
        'kategori' => 'Teknologi',
        'tingkat' => 'Nasional',
        'tenggat_pendaftaran' => today()->addDays(3)->toDateString(),
    ]);
    $lombaDesain = buatLombaSaya([
        'judul_lomba' => 'Poster Kreatif',
        'penyelenggara' => 'Telkom Indonesia',
        'kategori' => 'Desain',
        'tingkat' => 'Regional',
    ]);
    $lombaAkanDatang = buatLombaSaya([
        'judul_lomba' => 'Hackathon Kampus',
        'penyelenggara' => 'Unit Inovasi',
        'pendaftaran_dibuka' => today()->addDays(4)->toDateString(),
        'tenggat_pendaftaran' => today()->addDays(10)->toDateString(),
    ]);
    $lombaDitutup = buatLombaSaya([
        'judul_lomba' => 'Kompetisi Lama',
        'penyelenggara' => 'Unit Arsip',
        'tenggat_pendaftaran' => today()->subDay()->toDateString(),
    ]);

    $mahasiswa->lombaTersimpan()->attach([
        $lombaTeknologi->getKey(),
        $lombaDesain->getKey(),
        $lombaAkanDatang->getKey(),
        $lombaDitutup->getKey(),
    ]);

    $this->actingAs($mahasiswa)
        ->get(route('mahasiswa.lomba-saya.index', ['q' => 'Inovasi']))
        ->assertOk()
        ->assertSee('Inovasi Digital')
        ->assertDontSee('Poster Kreatif');

    $this->get(route('mahasiswa.lomba-saya.index', ['q' => 'Telkom']))
        ->assertOk()
        ->assertSee('Inovasi Digital')
        ->assertSee('Poster Kreatif')
        ->assertDontSee('Kompetisi Lama');

    $this->get(route('mahasiswa.lomba-saya.index', [
        'kategori' => 'Teknologi',
        'tingkat' => 'Nasional',
        'status' => 'segera-ditutup',
    ]))
        ->assertOk()
        ->assertSee('Inovasi Digital')
        ->assertDontSee('Poster Kreatif')
        ->assertDontSee('Hackathon Kampus')
        ->assertDontSee('Kompetisi Lama');

    $this->get(route('mahasiswa.lomba-saya.index', ['status' => 'akan-datang']))
        ->assertOk()
        ->assertSee('Hackathon Kampus')
        ->assertDontSee('Inovasi Digital');
});

it('menolak nilai kategori dan status yang tidak dikenal', function () {
    $mahasiswa = lombaSayaMahasiswa();

    $this->actingAs($mahasiswa)
        ->get(route('mahasiswa.lomba-saya.index', ['kategori' => 'Tidak ada']))
        ->assertSessionHasErrors('kategori');

    $this->get(route('mahasiswa.lomba-saya.index', ['status' => 'tidak-valid']))
        ->assertSessionHasErrors('status');
});

it('menampilkan ajakan ke katalog saat daftar tersimpan masih kosong', function () {
    $mahasiswa = lombaSayaMahasiswa();

    $this->actingAs($mahasiswa)
        ->get(route('mahasiswa.lomba-saya.index'))
        ->assertOk()
        ->assertSee('Belum ada lomba tersimpan')
        ->assertSee('Simpan kompetisi dari katalog')
        ->assertSee(route('mahasiswa.lomba.index'), false);
});

it('menghapus bookmark milik mahasiswa sendiri secara aman dan berulang', function () {
    $mahasiswa = lombaSayaMahasiswa();
    $mahasiswaLain = lombaSayaMahasiswa();
    $lomba = buatLombaSaya();

    $mahasiswa->lombaTersimpan()->attach($lomba->getKey());
    $mahasiswaLain->lombaTersimpan()->attach($lomba->getKey());

    $this->actingAs($mahasiswa)
        ->delete(route('mahasiswa.lomba-saya.destroy', $lomba))
        ->assertRedirect(route('mahasiswa.lomba-saya.index'));

    $this->assertDatabaseMissing('lomba_bookmarks', [
        'user_id' => $mahasiswa->getKey(),
        'lomba_id' => $lomba->getKey(),
    ]);
    $this->assertDatabaseHas('lomba_bookmarks', [
        'user_id' => $mahasiswaLain->getKey(),
        'lomba_id' => $lomba->getKey(),
    ]);

    $this->delete(route('mahasiswa.lomba-saya.destroy', $lomba))
        ->assertRedirect(route('mahasiswa.lomba-saya.index'));

    $this->assertDatabaseHas('lomba_bookmarks', [
        'user_id' => $mahasiswaLain->getKey(),
        'lomba_id' => $lomba->getKey(),
    ]);
});

it('menolak akses pengguna selain mahasiswa ke halaman dan aksi hapus', function () {
    $dosen = lombaSayaMahasiswa();
    $dosen->forceFill(['role' => 'dosen'])->save();
    $lomba = buatLombaSaya();
    $dosen->lombaTersimpan()->attach($lomba->getKey());

    $this->actingAs($dosen)
        ->get(route('mahasiswa.lomba-saya.index'))
        ->assertForbidden();

    $this->delete(route('mahasiswa.lomba-saya.destroy', $lomba))
        ->assertForbidden();

    $this->assertDatabaseHas('lomba_bookmarks', [
        'user_id' => $dosen->getKey(),
        'lomba_id' => $lomba->getKey(),
    ]);
});

it('mengalihkan pengguna yang belum masuk ke halaman login', function () {
    $this->get(route('mahasiswa.lomba-saya.index'))
        ->assertRedirect(route('login'));
});
