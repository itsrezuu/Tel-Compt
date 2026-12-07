<?php

use App\Http\Controllers\AdminHima\KontenController;
use App\Http\Controllers\AdminHima\LombaController;
use App\Http\Controllers\AdminHima\VerifikasiPrestasiController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Dosen\DashboardController;
use App\Http\Controllers\Dosen\ProfilKeahlianController;
use App\Http\Controllers\Dosen\RiwayatController;
use App\Http\Controllers\Mahasiswa\BerandaController;
use App\Http\Controllers\Mahasiswa\LombaController as MahasiswaLombaController;
use App\Http\Controllers\Mahasiswa\LombaSayaController;
use App\Http\Controllers\Mahasiswa\PengetahuanPrestasiController;
use App\Http\Controllers\Mahasiswa\PrestasiController as MahasiswaPrestasiController;
use App\Http\Controllers\Mahasiswa\ProfilController;
use App\Http\Controllers\Mahasiswa\RiwayatAktivitasController;
use App\Http\Controllers\NotificationController;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])
        ->middleware('throttle:6,1') // batasi 6 percobaan per menit
        ->name('login.store');
});

Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('admin-hima')->name('admin.lomba.')->group(function () {
    Route::get('/lomba', [LombaController::class, 'index'])->name('index');
    Route::get('/lomba/create', [LombaController::class, 'create'])->name('create');
    Route::post('/lomba', [LombaController::class, 'store'])->name('store');
    Route::get('/lomba/{lomba}/edit', [LombaController::class, 'edit'])->name('edit');
    Route::put('/lomba/{lomba}', [LombaController::class, 'update'])->name('update');
    Route::delete('/lomba/{lomba}', [LombaController::class, 'destroy'])->name('destroy');
});

Route::prefix('admin-hima/konten')
    ->name('admin.konten.')
    ->middleware('auth')
    ->group(function () {
        Route::get('/', [KontenController::class, 'index'])->name('index');
        Route::get('/create', [KontenController::class, 'create'])->name('create');
        Route::post('/', [KontenController::class, 'store'])->name('store');
        Route::get('/{article}/edit', [KontenController::class, 'edit'])
            ->whereNumber('article')
            ->name('edit');
        Route::put('/{article}', [KontenController::class, 'update'])
            ->whereNumber('article')
            ->name('update');
        Route::patch('/{article}/publikasi', [KontenController::class, 'toggleArticlePublication'])
            ->whereNumber('article')
            ->name('publikasi');
        Route::patch('/galeri/{pengajuan}/publikasi', [KontenController::class, 'toggleAchievementPublication'])
            ->whereNumber('pengajuan')
            ->name('galeri.publikasi');
    });

Route::prefix('pengetahuan-prestasi')
    ->name('mahasiswa.pengetahuan.')
    ->middleware('auth')
    ->group(function () {
        Route::get('/', [PengetahuanPrestasiController::class, 'index'])->name('index');
        Route::get('/arsip/{article}', [PengetahuanPrestasiController::class, 'showArticle'])
            ->whereNumber('article')
            ->name('artikel');
        Route::get('/prestasi/{pengajuan}', [PengetahuanPrestasiController::class, 'showAchievement'])
            ->whereNumber('pengajuan')
            ->name('prestasi');
        Route::get('/prestasi/{pengajuan}/berkas/{jenis}', [PengetahuanPrestasiController::class, 'downloadAchievementFile'])
            ->whereNumber('pengajuan')
            ->whereIn('jenis', ['bukti', 'keluaran'])
            ->name('berkas');
    });

require __DIR__.'/usulan.php';

Route::prefix('admin-hima/verifikasi')->name('admin.verifikasi.')->middleware('auth')->group(function () {
    Route::get('/', [VerifikasiPrestasiController::class, 'index'])->name('index');
    Route::get('/{pengajuan}', [VerifikasiPrestasiController::class, 'show'])->whereNumber('pengajuan')->name('show');
    Route::get('/{pengajuan}/berkas/{jenis}', [VerifikasiPrestasiController::class, 'download'])
        ->whereNumber('pengajuan')->name('berkas');
    Route::patch('/{pengajuan}/setujui', [VerifikasiPrestasiController::class, 'setujui'])
        ->whereNumber('pengajuan')->name('setujui');
    Route::patch('/{pengajuan}/tolak', [VerifikasiPrestasiController::class, 'tolak'])
        ->whereNumber('pengajuan')->name('tolak');
});

Route::middleware('auth')->group(function () {
    Route::get('/prestasi-arsip', [MahasiswaPrestasiController::class, 'create'])
        ->name('mahasiswa.prestasi.create');
    Route::post('/prestasi-arsip', [MahasiswaPrestasiController::class, 'store'])
        ->name('mahasiswa.prestasi.store');
    Route::get('/riwayat-pengajuan', [MahasiswaPrestasiController::class, 'index'])
        ->name('mahasiswa.prestasi.index');
    Route::get('/riwayat-pengajuan/{pengajuan}/berkas/{jenis}', [MahasiswaPrestasiController::class, 'download'])
        ->whereNumber('pengajuan')
        ->name('mahasiswa.prestasi.berkas');
});

Route::prefix('dosen')->name('dosen.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/profil-keahlian', [ProfilKeahlianController::class, 'index'])
        ->name('profil-keahlian');

    Route::post('/profil-keahlian', [ProfilKeahlianController::class, 'update'])
        ->name('profil-keahlian.update');

    Route::get('/riwayat', [RiwayatController::class, 'index'])
        ->name('riwayat');
});

Route::prefix('mahasiswa')
    ->name('mahasiswa.')
    ->middleware('auth')
    ->group(function () {
        Route::get('/beranda', [BerandaController::class, 'index'])
            ->name('beranda');

        // Katalog lomba
        Route::get('/lomba', [MahasiswaLombaController::class, 'index'])
            ->name('lomba.index');

        Route::get('/lomba/{lomba}', [MahasiswaLombaController::class, 'show'])
            ->name('lomba.show');

        Route::post('/lomba/{lomba}/simpan', [MahasiswaLombaController::class, 'simpan'])
            ->name('lomba.simpan');

        // Lomba Saya (bookmark mahasiswa)
        Route::get('/lomba-saya', [LombaSayaController::class, 'index'])
            ->name('lomba-saya.index');

        Route::delete('/lomba-saya/{lomba}', [LombaSayaController::class, 'destroy'])
            ->whereNumber('lomba')
            ->name('lomba-saya.destroy');

        // Profil dan minat mahasiswa
        Route::get('/profil', [ProfilController::class, 'index'])
            ->name('profil.index');

        Route::put('/profil', [ProfilController::class, 'update'])
            ->name('profil.update');

        // Riwayat aktivitas mahasiswa
        Route::get('/riwayat', [RiwayatAktivitasController::class, 'index'])
            ->name('riwayat.index');
    });

require __DIR__.'/bimbingan.php';
require __DIR__.'/dasbor.php';
require __DIR__.'/dosen-dashboard.php';

Route::prefix('notifikasi')->name('mahasiswa.notifikasi.')->group(function () {
    Route::get('/', [NotificationController::class, 'index'])->name('index');
    Route::post('/read-all', [NotificationController::class, 'markAllRead'])->name('read-all');
    Route::post('/{notification}/read', [NotificationController::class, 'markRead'])->name('read');
});

Route::prefix('admin-hima/notifikasi')->name('admin-hima.notifikasi.')->group(function () {
    Route::get('/', [NotificationController::class, 'index'])->name('index');
    Route::post('/read-all', [NotificationController::class, 'markAllRead'])->name('read-all');
    Route::post('/{notification}/read', [NotificationController::class, 'markRead'])->name('read');
});

Route::prefix('dosen/notifikasi')->name('dosen.notifikasi.')->group(function () {
    Route::get('/', [NotificationController::class, 'index'])->name('index');
    Route::post('/read-all', [NotificationController::class, 'markAllRead'])->name('read-all');
    Route::post('/{notification}/read', [NotificationController::class, 'markRead'])->name('read');
});

// Login khusus development lokal
if (app()->environment('local')) {
    Route::get('/dev/login/{role}', function (string $role) {
        $query = User::where('role', $role);

        if (request()->filled('id')) {
            $query->whereKey(request()->integer('id'));
        }

        $user = $query->orderBy('id')->firstOrFail();
        Auth::login($user);

        return redirect(match ($role) {
            'mahasiswa' => route('mahasiswa.beranda'),
            'dosen' => route('dosen.bimbingan.index'),
            'admin' => route('admin-hima.notifikasi.index'),
        });
    })->whereIn('role', ['mahasiswa', 'dosen', 'admin']);
}
