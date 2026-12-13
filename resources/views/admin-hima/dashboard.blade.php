@extends('layouts.admin-hima')
@use('App\Models\Bimbingan')

@section('title', 'Dasbor')
@section('page_title', 'Ringkasan')

@push('styles')
    @include('partials.dasbor-styles')
@endpush

@section('content')
<div class="dsh-page">
    <section class="dsh-head dsh-hero" aria-labelledby="admin-dashboard-heading">
        <div class="dsh-hero-copy">
            <p class="dsh-eyebrow">Ruang kerja Admin HIMA</p>
            <h2 id="admin-dashboard-heading">Ringkasan operasional</h2>
            <p>Prioritaskan tinjauan usulan, verifikasi prestasi dan moderasi arsip.</p>
            <p class="dsh-date dsh-hero-date">{{ now('Asia/Jakarta')->locale('id')->translatedFormat('l, d F Y') }}</p>
        </div>
    </section>

    <div class="dsh-stats">
        <a href="{{ route('admin.usulan.index', ['status' => 'menunggu']) }}" class="dsh-stat dsh-stat-link">
            <span class="dsh-stat-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/></svg></span>
            <span class="dsh-stat-copy"><span class="label">Usulan menunggu</span><span class="value">{{ $usulanMenunggu }}</span><span class="sub">{{ $usulanBaru }} baru hari ini</span></span>
        </a>
        <a href="{{ route('admin.verifikasi.index', ['status' => 'menunggu_verifikasi']) }}" class="dsh-stat dsh-stat-link">
            <span class="dsh-stat-icon icon-teal" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 3 4 6v5c0 5 3.4 8.5 8 10 4.6-1.5 8-5 8-10V6l-8-3Z"/><path d="m9 12 2 2 4-4"/></svg></span>
            <span class="dsh-stat-copy"><span class="label">Prestasi menunggu</span><span class="value">{{ $prestasiMenunggu }}</span><span class="sub">Perlu verifikasi bukti</span></span>
        </a>
        <a href="{{ route('admin.verifikasi.index', ['status' => 'arsip_menunggu']) }}" class="dsh-stat dsh-stat-link">
            <span class="dsh-stat-icon icon-amber" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 4h16v4H4zM5 8v12h14V8M9 12h6"/></svg></span>
            <span class="dsh-stat-copy"><span class="label">Arsip menunggu</span><span class="value">{{ $arsipMenunggu }}</span><span class="sub">Perlu moderasi</span></span>
        </a>
        <a href="{{ route('admin.lomba.index') }}" class="dsh-stat dsh-stat-link">
            <span class="dsh-stat-icon icon-green" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M6 3h12v6a6 6 0 0 1-12 0V3ZM4 21h16M12 15v6M6 6H3v2a4 4 0 0 0 4 4M18 6h3v2a4 4 0 0 1-4 4"/></svg></span>
            <span class="dsh-stat-copy"><span class="label">Lomba aktif</span><span class="value">{{ $lombaAktif }}</span><span class="sub">Lihat lomba terkurasi</span></span>
        </a>
    </div>

    @if ($lombaMendekatiTenggat > 0)
        <div class="dsh-alert warn" role="status">
            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="12"/><line x1="12" x2="12.01" y1="16" y2="16"/></svg>
            <div>
                <strong>{{ $lombaMendekatiTenggat }} lomba mendekati tenggat</strong>
                <p>Tenggat pendaftarannya dalam 7 hari. Periksa tanggal dan tautan penyelenggara sebelum informasi dipublikasikan.</p>
            </div>
        </div>
    @endif

    <section class="dsh-card">
        <h3>Antrean prioritas</h3>
        <p class="desc">Pengajuan yang paling lama menunggu ditampilkan paling atas.</p>
        <div class="dsh-table-wrap">
            <table class="dsh-table">
                <thead>
                    <tr>
                        <th>Pengajuan</th>
                        <th>Jenis</th>
                        <th>Diterima</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($antrean as $baris)
                        <tr>
                            <td class="strong" data-label="Pengajuan">{{ $baris['kode'] }}</td>
                            <td data-label="Jenis">{{ $baris['jenis'] }}</td>
                            <td data-label="Diterima">{{ Bimbingan::formatWaktu($baris['diterima']) }}</td>
                            <td data-label="Status"><span class="dsh-badge {{ $baris['badge'] }}">{{ $baris['status'] }}</span></td>
                            <td data-label="Aksi"><a class="dsh-link" href="{{ $baris['url'] }}">{{ $baris['aksi'] }}</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="empty">Tidak ada pengajuan yang menunggu. Semua sudah ditinjau.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="dsh-grid-2" aria-label="Grafik operasional">
        <div class="dsh-card">
            <h3>Pengajuan masuk per bulan</h3>
            <p class="desc">Usulan lomba dan pengajuan prestasi &amp; arsip, enam bulan terakhir.</p>
            @include('partials.chart-columns', [
                'labels' => $grafik['tren']['labels'],
                'series' => $grafik['tren']['series'],
                'ariaLabel' => 'Grafik batang pengajuan usulan lomba dan prestasi per bulan selama enam bulan terakhir',
            ])
        </div>

        <div class="dsh-card">
            <h3>Status usulan lomba</h3>
            <p class="desc">Sebaran seluruh usulan mahasiswa menurut tahap pemrosesan.</p>
            @include('partials.chart-donut', [
                'items' => $grafik['usulan'],
                'pusat' => 'usulan',
                'ariaLabel' => 'Grafik donat jumlah usulan lomba menurut status',
            ])
        </div>

        <div class="dsh-card">
            <h3>Lomba tayang per kategori</h3>
            <p class="desc">Dipisah menurut asal: usulan mahasiswa atau dikelola langsung admin.</p>
            @include('partials.chart-stack', [
                'labels' => $grafik['kategori']['labels'],
                'series' => $grafik['kategori']['series'],
                'ariaLabel' => 'Grafik batang jumlah lomba tayang per kategori menurut asalnya',
            ])
        </div>

        <div class="dsh-card">
            <h3>Prestasi &amp; arsip menurut tahap</h3>
            <p class="desc">Posisi seluruh pengajuan prestasi dan arsip pengalaman.</p>
            @include('partials.chart-bars', [
                'labels' => $grafik['prestasi']['labels'],
                'values' => $grafik['prestasi']['values'],
                'teks' => $grafik['prestasi']['values'],
                'color' => '#2563eb',
                'ariaLabel' => 'Grafik batang jumlah pengajuan prestasi dan arsip menurut tahap verifikasi',
            ])
        </div>
    </section>

    <section class="dsh-grid-2">
        <div class="dsh-card">
            <h3>Kurasi lomba</h3>
            <p class="text">Periksa kelengkapan informasi dan sumber resmi. Tidak ada pengambilan data otomatis.</p>
            <div class="btn-row"><a class="dsh-btn primary" href="{{ route('admin.lomba.index') }}">Kelola lomba</a></div>
        </div>
        <div class="dsh-card">
            <h3>Publikasi terverifikasi</h3>
            <p class="text">Prestasi dan pengalaman hanya dipublikasikan setelah bukti dan isi selesai ditinjau.</p>
            <div class="btn-row"><a class="dsh-btn" href="{{ route('admin.konten.index') }}">Kelola konten</a></div>
        </div>
    </section>
</div>
@endsection
