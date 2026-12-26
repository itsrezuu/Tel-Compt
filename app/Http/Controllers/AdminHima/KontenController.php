<?php

namespace App\Http\Controllers\AdminHima;

use App\Http\Controllers\Controller;
use App\Models\PengajuanPrestasi;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KontenController extends Controller
{
    public function index(Request $request): View
    {
        $this->admin($request);
        $status = in_array($request->query('status'), ['dipublikasikan', 'draf'], true)
            ? $request->query('status')
            : 'semua';
        $search = trim($request->string('q')->toString());

        $layakTayang = PengajuanPrestasi::query()
            ->where('status', PengajuanPrestasi::STATUS_DISETUJUI)
            ->where('persetujuan_publikasi', true);

        $counts = [
            'semua' => (clone $layakTayang)->count(),
            'dipublikasikan' => (clone $layakTayang)->where('publikasikan_prestasi', true)->count(),
            'draf' => (clone $layakTayang)->where('publikasikan_prestasi', false)->count(),
        ];

        $content = (clone $layakTayang)
            ->with('mahasiswa:id,name')
            ->when($status !== 'semua', fn (Builder $query) => $query
                ->where('publikasikan_prestasi', $status === 'dipublikasikan'))
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $matches) use ($search): void {
                    $matches->where('prestasi_hasil', 'like', "%{$search}%")
                        ->orWhere('lomba', 'like', "%{$search}%")
                        ->orWhereHas('mahasiswa', fn (Builder $student) => $student
                            ->where('name', 'like', "%{$search}%"));
                });
            })
            ->latest('updated_at')
            ->latest('pengajuan_id')
            ->paginate(8)
            ->withQueryString();

        return view('admin-hima.konten.index', compact('content', 'status', 'counts'));
    }

    public function toggleAchievementPublication(
        Request $request,
        PengajuanPrestasi $pengajuan
    ): RedirectResponse {
        $this->admin($request);

        abort_unless(
            $pengajuan->status === PengajuanPrestasi::STATUS_DISETUJUI
                && $pengajuan->persetujuan_publikasi,
            404
        );

        $pengajuan->update([
            'publikasikan_prestasi' => ! $pengajuan->publikasikan_prestasi,
        ]);

        return back()->with(
            'success',
            $pengajuan->publikasikan_prestasi
                ? 'Prestasi ditampilkan di Galeri Prestasi.'
                : 'Publikasi prestasi telah ditarik.'
        );
    }

    private function admin(Request $request): User
    {
        $user = $request->user();

        abort_unless($user instanceof User && $user->role === 'admin', 403);

        return $user;
    }
}
