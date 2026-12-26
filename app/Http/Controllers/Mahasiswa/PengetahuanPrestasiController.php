<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\PengajuanPrestasi;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PengetahuanPrestasiController extends Controller
{
    public function index(Request $request): View
    {
        $this->mahasiswa();
        $search = trim($request->string('q')->toString());

        $stories = PengajuanPrestasi::query()
            ->with('mahasiswa:id,name')
            ->where('status', PengajuanPrestasi::STATUS_DISETUJUI)
            ->where('persetujuan_publikasi', true)
            ->where('publikasikan_prestasi', true)
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $matches) use ($search): void {
                    $matches->where('prestasi_hasil', 'like', "%{$search}%")
                        ->orWhere('lomba', 'like', "%{$search}%")
                        ->orWhere('peserta_tim', 'like', "%{$search}%")
                        ->orWhereHas('mahasiswa', fn (Builder $student) => $student
                            ->where('name', 'like', "%{$search}%"));
                });
            })
            ->latest('tanggal_pencapaian')
            ->latest('pengajuan_id')
            ->paginate(9)
            ->withQueryString();

        return view('mahasiswa.pengetahuan-prestasi.index', compact('stories', 'search'));
    }

    public function showAchievement(
        Request $request,
        PengajuanPrestasi $pengajuan
    ): View {
        $this->mahasiswa();

        abort_unless($this->achievementIsPublished($pengajuan), 404);
        $pengajuan->load('mahasiswa:id,name');

        return view(
            'mahasiswa.pengetahuan-prestasi.achievement',
            compact('pengajuan')
        );
    }

    /** Foto pengalaman dari disk privat, hanya untuk prestasi yang tayang dan arsipnya disetujui. */
    public function showPhoto(PengajuanPrestasi $pengajuan): StreamedResponse
    {
        $this->mahasiswa();

        abort_unless(
            $this->achievementIsPublished($pengajuan)
                && $pengajuan->foto_publik_url !== null
                && Storage::disk('local')->exists($pengajuan->dokumen_pengalaman_path),
            404
        );

        return Storage::disk('local')->response($pengajuan->dokumen_pengalaman_path, null, [
            'Cache-Control' => 'private, no-cache',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    private function achievementIsPublished(PengajuanPrestasi $pengajuan): bool
    {
        return $pengajuan->status === PengajuanPrestasi::STATUS_DISETUJUI
            && $pengajuan->persetujuan_publikasi
            && $pengajuan->publikasikan_prestasi;
    }

    private function mahasiswa(): User
    {
        $user = Auth::user();

        abort_unless($user instanceof User && $user->role === 'mahasiswa', 403);

        return $user;
    }
}
