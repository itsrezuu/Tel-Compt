@extends('layouts.dosen')

@section('title', 'Dasbor Dosen')
@section('page_title', 'Dasbor')

@section('content')
<div class="dosen-dashboard">
    <section class="dosen-hero" aria-labelledby="dosen-dashboard-title">
        <div class="dosen-hero-copy">
            <p class="dosen-hero-kicker">Ruang pendampingan akademik</p>
            <h2 id="dosen-dashboard-title">Selamat datang, {{ $user->name }}</h2>
            <p>Pantau konsultasi, tinjau pengajuan bimbingan, dan lanjutkan pendampingan mahasiswa dari satu tempat.</p>
            <p class="dosen-hero-date">{{ now('Asia/Jakarta')->locale('id')->translatedFormat('l, d F Y') }}</p>
        </div>
        <div class="dosen-hero-actions">
            <a class="dosen-hero-button primary" href="{{ route('dosen.bimbingan.index', ['status' => 'menunggu']) }}">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/><path d="M14 2v6h6M12 18v-6M9 15h6"/></svg>
                Tinjau bimbingan
            </a>
            <a class="dosen-hero-button" href="{{ route('dosen.profil-keahlian') }}">Perbarui profil</a>
        </div>
    </section>

    <section class="dosen-stats" aria-label="Ringkasan aktivitas">
        <a class="dosen-stat" href="{{ route('dosen.konsultasi.index', ['status' => 'menunggu']) }}">
            <span class="dosen-stat-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M21 15a4 4 0 0 1-4 4H8l-5 3V7a4 4 0 0 1 4-4h10a4 4 0 0 1 4 4z"/><path d="M8 10h8M8 14h5"/></svg></span>
            <span class="dosen-stat-copy"><span class="dosen-stat-label">Konsultasi menunggu</span><span class="dosen-stat-value">{{ $konsultasiMenunggu }}</span><span class="dosen-stat-note">Log perlu ditinjau</span></span>
        </a>
        <a class="dosen-stat" href="{{ route('dosen.bimbingan.index', ['status' => 'menunggu']) }}">
            <span class="dosen-stat-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg></span>
            <span class="dosen-stat-copy"><span class="dosen-stat-label">Bimbingan menunggu</span><span class="dosen-stat-value">{{ $bimbinganMenunggu }}</span><span class="dosen-stat-note">Pengajuan perlu keputusan</span></span>
        </a>
        <article class="dosen-stat">
            <span class="dosen-stat-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M20 7 10 17l-5-5"/><path d="M21 12a9 9 0 1 1-2.64-6.36"/></svg></span>
            <span class="dosen-stat-copy"><span class="dosen-stat-label">Konsultasi ditanggapi</span><span class="dosen-stat-value">{{ $konsultasiDitanggapi }}</span><span class="dosen-stat-note">Tanggapan bulan ini</span></span>
        </article>
        <article class="dosen-stat">
            <span class="dosen-stat-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 3v18M3 12h18"/><circle cx="12" cy="12" r="9"/></svg></span>
            <span class="dosen-stat-copy"><span class="dosen-stat-label">Bimbingan diproses</span><span class="dosen-stat-value">{{ $bimbinganDiproses }}</span><span class="dosen-stat-note">{{ $bimbinganDisetujui }} disetujui · {{ $bimbinganDitolak }} ditolak</span></span>
        </article>
    </section>

    <div class="dosen-dashboard-grid">
        <div class="dosen-dashboard-main">
            <section class="dosen-panel" aria-labelledby="latest-requests-title">
                <div class="dosen-panel-heading">
                    <div>
                        <p class="dosen-panel-eyebrow">Perlu perhatian</p>
                        <h3 class="dosen-panel-title" id="latest-requests-title">Permintaan terbaru</h3>
                        <p class="dosen-panel-description">Aktivitas konsultasi dan bimbingan yang baru masuk.</p>
                    </div>
                    <a class="dosen-panel-link" href="{{ route('dosen.riwayat') }}">Buka riwayat <span aria-hidden="true">→</span></a>
                </div>

                <div class="dosen-table-wrap">
                    <table class="dosen-table">
                        <thead><tr><th>Permintaan</th><th>Mahasiswa / tim</th><th>Diterima</th><th>Status</th><th>Aksi</th></tr></thead>
                        <tbody>
                            @forelse ($permintaanTerbaru as $item)
                                <tr>
                                    <td data-label="Permintaan">{{ $item['jenis'] === 'Konsultasi' ? $item['judul'] : $item['kode'].' · '.$item['judul'] }}<span class="sub">{{ $item['jenis'] }}</span></td>
                                    <td data-label="Mahasiswa / tim">{{ $item['nama'] }}</td>
                                    <td data-label="Diterima">{{ $item['tanggal']->locale('id')->translatedFormat('d M Y') }}</td>
                                    <td data-label="Status"><span class="dosen-status status-{{ $item['status'] }}">{{ ucfirst($item['status']) }}</span></td>
                                    <td data-label="Aksi"><a href="{{ $item['url'] }}" class="dosen-action-link">{{ $item['status'] === 'menunggu' ? ($item['jenis'] === 'Konsultasi' ? 'Tanggapi' : 'Tinjau') : 'Lihat' }}</a></td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="empty-state">Belum ada permintaan masuk. Permintaan baru akan tampil di sini.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="dosen-panel" aria-labelledby="popular-competitions-title">
                <div class="dosen-panel-heading">
                    <div>
                        <p class="dosen-panel-eyebrow">Peluang mahasiswa</p>
                        <h3 class="dosen-panel-title" id="popular-competitions-title">Lomba yang banyak disimpan</h3>
                        <p class="dosen-panel-description">Jumlah simpan memberi gambaran minat mahasiswa.</p>
                    </div>
                </div>
                @if ($lombaPopuler->isNotEmpty())
                    <div class="dosen-competition-grid">
                        @foreach ($lombaPopuler as $lomba)
                            <article class="dosen-competition-card">
                                <span class="dosen-competition-category">{{ $lomba->kategori }} · {{ $lomba->tingkat }}</span>
                                <h4>{{ $lomba->judul_lomba }}</h4>
                                <p>{{ $lomba->penyelenggara }}</p>
                                <div class="dosen-saved-count">{{ $lomba->jumlah_simpan }} mahasiswa menyimpan</div>
                            </article>
                        @endforeach
                    </div>
                @else
                    <div class="dosen-empty">Data lomba populer belum tersedia.</div>
                @endif
            </section>
        </div>

        <aside class="dosen-dashboard-aside" aria-label="Ringkasan personal">
            <section class="dosen-panel" aria-labelledby="activity-title">
                <p class="dosen-panel-eyebrow">Respons dosen</p>
                <h3 class="dosen-panel-title" id="activity-title">Aktivitas bulan ini</h3>
                <div class="dosen-activity-metric">{{ $rataRataHari !== null ? number_format($rataRataHari, 1, ',', '.') . ' hari' : '-' }}</div>
                <p class="dosen-activity-copy">Rata-rata waktu tanggapan dari permintaan yang sudah diproses.</p>
                <ul class="dosen-activity-list">
                    <li><span>Konsultasi ditanggapi</span><strong>{{ $konsultasiDitanggapi }}</strong></li>
                    <li><span>Bimbingan diproses</span><strong>{{ $bimbinganDiproses }}</strong></li>
                    <li><span>Masih menunggu</span><strong>{{ $konsultasiMenunggu + $bimbinganMenunggu }}</strong></li>
                </ul>
            </section>

            <section class="dosen-panel" aria-labelledby="quick-links-title">
                <p class="dosen-panel-eyebrow">Akses cepat</p>
                <h3 class="dosen-panel-title" id="quick-links-title">Lanjutkan pekerjaan</h3>
                <p class="dosen-panel-description">Buka menu yang sering digunakan.</p>
                <ul class="dosen-activity-list">
                    <li><a class="dosen-panel-link" href="{{ route('dosen.konsultasi.index', ['status' => 'menunggu']) }}">Tinjau konsultasi <span aria-hidden="true">→</span></a><strong>{{ $konsultasiMenunggu }}</strong></li>
                    <li><a class="dosen-panel-link" href="{{ route('dosen.bimbingan.index', ['status' => 'menunggu']) }}">Putuskan bimbingan <span aria-hidden="true">→</span></a><strong>{{ $bimbinganMenunggu }}</strong></li>
                    <li><a class="dosen-panel-link" href="{{ route('dosen.profil-keahlian') }}">Kelola keahlian <span aria-hidden="true">→</span></a></li>
                </ul>
            </section>
        </aside>
    </div>
</div>
@endsection
