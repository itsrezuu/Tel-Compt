<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Bimbingan;
use App\Models\Lomba;
use App\Models\PengajuanPrestasi;
use App\Models\User;
use App\Models\UsulanLomba;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BerandaController extends Controller
{
    public function index(Request $request): View
    {
        $mahasiswa = $request->user();
        abort_unless($mahasiswa instanceof User && $mahasiswa->role === 'mahasiswa', 403);

        $mahasiswa->loadMissing('programStudi');
        $mahasiswaId = (int) $mahasiswa->getKey();

        $jumlahLombaTersedia = Lomba::query()
            ->tayang()
            ->masihBuka()
            ->count();

        $daftarLomba = Lomba::query()
            ->tayang()
            ->masihBuka()
            ->orderBy('tenggat_pendaftaran')
            ->orderBy('lomba_id')
            ->limit(3)
            ->get([
                'lomba_id',
                'judul_lomba',
                'penyelenggara',
                'kategori',
                'tingkat',
                'tenggat_pendaftaran',
                'jenis_pendampingan',
            ]);

        $lombaTersimpan = $mahasiswa->lombaTersimpan()->count();

        $usulanAktif = UsulanLomba::query()
            ->where('pengaju_id', $mahasiswaId)
            ->whereIn('status', ['menunggu', 'diproses'])
            ->count();

        $prestasiAktif = $mahasiswa->prestasiDiajukan()
            ->where(function (Builder $query): void {
                $query
                    ->where('status', PengajuanPrestasi::STATUS_MENUNGGU_VERIFIKASI)
                    ->orWhere(function (Builder $query): void {
                        $query
                            ->where('status', PengajuanPrestasi::STATUS_DISETUJUI)
                            ->where('status_arsip', PengajuanPrestasi::STATUS_ARSIP_MENUNGGU);
                    });
            })
            ->count();

        $bimbinganAktif = Bimbingan::query()
            ->aktif()
            ->where('mahasiswa_id', $mahasiswaId)
            ->count();

        $prestasiDisetujui = $mahasiswa->prestasiDiajukan()
            ->where('status', PengajuanPrestasi::STATUS_DISETUJUI)
            ->count();

        $usulanTerbaru = UsulanLomba::query()
            ->where('pengaju_id', $mahasiswaId)
            ->latest()
            ->latest('usulan_id')
            ->limit(5)
            ->get(['usulan_id', 'judul_lomba', 'status', 'created_at']);

        $prestasiTerbaru = $mahasiswa->prestasiDiajukan()
            ->latest()
            ->latest('pengajuan_id')
            ->limit(5)
            ->get(['pengajuan_id', 'lomba', 'status', 'status_arsip', 'created_at']);

        $pengajuanTerbaru = $usulanTerbaru
            ->map(fn (UsulanLomba $usulan): array => [
                'judul' => $usulan->nomor.' · '.$usulan->judul_lomba,
                'jenis' => 'Usulan lomba',
                'status' => $usulan->status_label,
                'statusClass' => $usulan->badge_class,
                'tanggal' => $usulan->created_at,
                'tautan' => route('mahasiswa.usulan.index'),
            ])
            ->concat($prestasiTerbaru->map(function (PengajuanPrestasi $pengajuan): array {
                $status = match (true) {
                    $pengajuan->status === PengajuanPrestasi::STATUS_DISETUJUI
                        && $pengajuan->status_arsip === PengajuanPrestasi::STATUS_ARSIP_MENUNGGU => 'Arsip menunggu',
                    $pengajuan->status === PengajuanPrestasi::STATUS_DISETUJUI
                        && $pengajuan->status_arsip === PengajuanPrestasi::STATUS_ARSIP_DITOLAK => 'Arsip perlu revisi',
                    default => $pengajuan->status_label,
                };

                return [
                    'judul' => $pengajuan->nomor_pengajuan.' · '.$pengajuan->lomba,
                    'jenis' => 'Prestasi & arsip',
                    'status' => $status,
                    'statusClass' => match ($pengajuan->status) {
                        PengajuanPrestasi::STATUS_DISETUJUI, 'selesai' => 'approved',
                        PengajuanPrestasi::STATUS_DITOLAK => 'rejected',
                        default => 'waiting',
                    },
                    'tanggal' => $pengajuan->created_at,
                    'tautan' => route('mahasiswa.prestasi.index'),
                ];
            }))
            ->sortByDesc(fn (array $pengajuan): int => $pengajuan['tanggal']->getTimestamp())
            ->take(5)
            ->values();

        $ringkasan = [
            [
                'label' => 'Lomba terbuka',
                'nilai' => $jumlahLombaTersedia,
                'catatan' => 'Pendaftaran yang masih berlangsung',
                'ikon' => 'trophy',
            ],
            [
                'label' => 'Lomba tersimpan',
                'nilai' => $lombaTersimpan,
                'catatan' => 'Semua yang kamu simpan',
                'ikon' => 'bookmark',
            ],
            [
                'label' => 'Pengajuan aktif',
                'nilai' => $usulanAktif + $prestasiAktif,
                'catatan' => 'Usulan, prestasi, atau arsip menunggu tinjauan',
                'ikon' => 'document',
            ],
            [
                'label' => 'Bimbingan aktif',
                'nilai' => $bimbinganAktif,
                'catatan' => 'Permohonan yang belum diarsipkan',
                'ikon' => 'people',
            ],
            [
                'label' => 'Prestasi disetujui',
                'nilai' => $prestasiDisetujui,
                'catatan' => 'Prestasi yang sudah diverifikasi',
                'ikon' => 'medal',
            ],
        ];

        $programStudiLabel = $mahasiswa->programStudi?->nama_prodi
            ?: ($mahasiswa->program_studi ?: 'Program studi belum diatur');
        $unreadNotifications = $mahasiswa->unreadNotifications()->count();

        return view('mahasiswa.beranda', compact(
            'mahasiswa',
            'daftarLomba',
            'pengajuanTerbaru',
            'programStudiLabel',
            'ringkasan',
            'unreadNotifications',
        ));
    }
}
