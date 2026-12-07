<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Lomba;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LombaSayaController extends Controller
{
    private const PER_HALAMAN = 9;

    private const STATUS_PENDAFTARAN = [
        'aktif',
        'segera-ditutup',
        'akan-datang',
        'ditutup',
    ];

    /**
     * Menampilkan lomba yang disimpan mahasiswa.
     */
    public function index(Request $request): View
    {
        $mahasiswa = $request->user();

        abort_unless($mahasiswa && $mahasiswa->role === 'mahasiswa', 403);

        $filter = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'kategori' => ['nullable', Rule::in(Lomba::KATEGORI)],
            'tingkat' => ['nullable', Rule::in(Lomba::TINGKAT)],
            'status' => ['nullable', Rule::in(self::STATUS_PENDAFTARAN)],
        ]);

        $hariIni = today()->toDateString();
        $batasSegeraDitutup = today()->addDays(7)->toDateString();
        $bookmarks = $mahasiswa->lombaTersimpan();
        $queryDasar = clone $bookmarks->getQuery();

        $pendaftaranSudahDimulai = static fn (Builder $query): Builder => $query
            ->where(fn (Builder $jadwal): Builder => $jadwal
                ->whereNull('pendaftaran_dibuka')
                ->orWhereDate('pendaftaran_dibuka', '<=', $hariIni));

        $stats = [
            'total' => (clone $queryDasar)->count(),
            'aktif' => $pendaftaranSudahDimulai(
                (clone $queryDasar)->whereDate('tenggat_pendaftaran', '>=', $hariIni)
            )->count(),
            'segera_ditutup' => $pendaftaranSudahDimulai(
                (clone $queryDasar)->whereBetween('tenggat_pendaftaran', [$hariIni, $batasSegeraDitutup])
            )->count(),
            'akan_datang' => (clone $queryDasar)
                ->whereDate('pendaftaran_dibuka', '>', $hariIni)
                ->whereDate('tenggat_pendaftaran', '>=', $hariIni)
                ->count(),
        ];

        $queryDaftar = $bookmarks->getQuery();
        $queryDaftar->select('lomba.*')
            ->cari($filter['q'] ?? null)
            ->saring($filter)
            ->when($filter['status'] ?? null, function (Builder $query, string $status) use ($hariIni, $batasSegeraDitutup, $pendaftaranSudahDimulai): Builder {
                return match ($status) {
                    'aktif' => $pendaftaranSudahDimulai(
                        $query->whereDate('tenggat_pendaftaran', '>=', $hariIni)
                    ),
                    'segera-ditutup' => $pendaftaranSudahDimulai(
                        $query->whereBetween('tenggat_pendaftaran', [$hariIni, $batasSegeraDitutup])
                    ),
                    'akan-datang' => $query
                        ->whereDate('pendaftaran_dibuka', '>', $hariIni)
                        ->whereDate('tenggat_pendaftaran', '>=', $hariIni),
                    'ditutup' => $query->whereDate('tenggat_pendaftaran', '<', $hariIni),
                };
            });

        $daftarLomba = $bookmarks
            ->orderByPivot('created_at', 'desc')
            ->orderBy('lomba.lomba_id')
            ->paginate(self::PER_HALAMAN)
            ->withQueryString();

        $daftarLomba->getCollection()->each(function (Lomba $lomba) use ($hariIni, $batasSegeraDitutup): void {
            $tanggalBuka = $lomba->pendaftaran_dibuka?->toDateString();
            $tenggat = $lomba->tenggat_pendaftaran?->toDateString();

            $status = match (true) {
                $tenggat === null || $tenggat < $hariIni => 'ditutup',
                $tanggalBuka !== null && $tanggalBuka > $hariIni => 'akan-datang',
                $tenggat <= $batasSegeraDitutup => 'segera-ditutup',
                default => 'aktif',
            };

            $lomba->setAttribute('status_pendaftaran', $status);
            $lomba->setAttribute('status_pendaftaran_label', match ($status) {
                'aktif' => 'Pendaftaran dibuka',
                'segera-ditutup' => 'Segera ditutup',
                'akan-datang' => 'Akan dibuka',
                'ditutup' => 'Pendaftaran ditutup',
            });
            $lomba->setAttribute('detail_tersedia', $lomba->status_publikasi === Lomba::STATUS_TAYANG);
        });

        return view('mahasiswa.lomba-saya.index', [
            'daftarLomba' => $daftarLomba,
            'filter' => $filter,
            'stats' => $stats,
            'daftarKategori' => Lomba::KATEGORI,
            'daftarTingkat' => Lomba::TINGKAT,
        ]);
    }

    /**
     * Menghapus bookmark milik mahasiswa yang sedang masuk.
     */
    public function destroy(Request $request, Lomba $lomba): RedirectResponse
    {
        $mahasiswa = $request->user();

        abort_unless($mahasiswa && $mahasiswa->role === 'mahasiswa', 403);

        $mahasiswa->lombaTersimpan()->detach($lomba->getKey());

        return to_route('mahasiswa.lomba-saya.index')
            ->with('success', 'Lomba dihapus dari daftar tersimpan.');
    }
}
