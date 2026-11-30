@extends('layouts.mahasiswa')

@section('title', 'Beranda Mahasiswa')
@section('page_title', 'Beranda')

@push('styles')
<style>
    .beranda { display: flex; flex-direction: column; gap: 21px; }
    .beranda-hero {
        display: flex; align-items: center; justify-content: space-between; gap: 26px;
        padding: 29px 31px; border-radius: 17px; color: #fff;
        background: linear-gradient(120deg, #34278f 0%, #5144c5 58%, #756be0 100%);
        position: relative; overflow: hidden; box-shadow: 0 14px 32px rgba(50, 40, 155, .16);
    }
    .beranda-hero::after {
        content: ''; position: absolute; width: 270px; height: 270px; right: 10%; top: -190px;
        border: 1px solid rgba(255,255,255,.14); border-radius: 50%;
        box-shadow: 0 0 0 28px rgba(255,255,255,.04), 0 0 0 58px rgba(255,255,255,.035);
        pointer-events: none;
    }
    .hero-copy, .hero-aside { position: relative; z-index: 1; }
    .hero-kicker { margin: 0 0 7px; color: #d8d4ff; font-size: 11px; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
    .hero-title { margin: 0; color: #fff; font-size: clamp(24px, 3vw, 32px); line-height: 1.2; letter-spacing: -.03em; }
    .hero-description { max-width: 620px; margin: 10px 0 0; color: #e6e3ff; font-size: 14px; }
    .hero-date { margin: 13px 0 0; color: #d0ccff; font-size: 12px; }
    .hero-actions { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 20px; }
    .hero-button {
        min-height: 40px; display: inline-flex; align-items: center; justify-content: center; gap: 8px;
        padding: 9px 14px; border-radius: 9px; font-size: 12px; font-weight: 700;
        transition: transform .16s ease, background .16s ease;
    }
    .hero-button:hover { transform: translateY(-1px); }
    .hero-button.primary { color: #30258c; background: #fff; }
    .hero-button.secondary { color: #fff; border: 1px solid rgba(255,255,255,.38); background: rgba(255,255,255,.08); }
    .hero-button svg, .shortcut-icon svg { width: 17px; height: 17px; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
    .hero-aside {
        width: 205px; flex: 0 0 205px; padding: 17px; border: 1px solid rgba(255,255,255,.2);
        border-radius: 13px; background: rgba(255,255,255,.1); backdrop-filter: blur(8px);
    }
    .hero-aside-label { margin: 0; color: #dedaff; font-size: 11px; }
    .hero-aside-value { margin: 5px 0 0; color: #fff; font-size: 14px; font-weight: 700; line-height: 1.4; }
    .hero-aside-divider { height: 1px; margin: 13px 0; background: rgba(255,255,255,.18); }
    .hero-aside-link { display: inline-flex; align-items: center; gap: 6px; margin-top: 9px; color: #fff; font-size: 11px; font-weight: 700; }
    .hero-aside-link:hover { text-decoration: underline; }
    .hero-aside-link svg { width: 14px; height: 14px; fill: none; stroke: currentColor; stroke-width: 1.8; }

    .summary-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(178px, 1fr)); gap: 13px; }
    .summary-card {
        min-width: 0; display: flex; align-items: flex-start; gap: 12px; padding: 16px;
        border: 1px solid #e3e8f2; border-radius: 13px; background: #fff;
        box-shadow: 0 3px 12px rgba(31,47,89,.025);
    }
    .summary-icon {
        width: 36px; height: 36px; flex: 0 0 36px; display: grid; place-items: center;
        border-radius: 10px; color: #5144c5; background: #f0efff;
    }
    .summary-icon svg { width: 19px; height: 19px; fill: none; stroke: currentColor; stroke-width: 1.7; stroke-linecap: round; stroke-linejoin: round; }
    .summary-copy { min-width: 0; }
    .summary-label { margin: 1px 0 0; color: #65738e; font-size: 11px; font-weight: 600; }
    .summary-value { margin: 4px 0 0; color: #1c2850; font-size: 25px; font-weight: 700; line-height: 1.1; letter-spacing: -.04em; }
    .summary-note { margin: 6px 0 0; color: #8490a7; font-size: 10px; line-height: 1.4; }

    .dashboard-grid { display: grid; grid-template-columns: minmax(0, 1.5fr) minmax(285px, .86fr); gap: 18px; align-items: start; }
    .dashboard-main, .dashboard-aside { display: flex; flex-direction: column; gap: 18px; min-width: 0; }
    .panel {
        padding: 21px; border: 1px solid #e2e8f2; border-radius: 14px; background: #fff;
        box-shadow: 0 4px 16px rgba(31,47,89,.025);
    }
    .panel-heading { display: flex; align-items: flex-start; justify-content: space-between; gap: 15px; }
    .panel-eyebrow { margin: 0 0 3px; color: #7165d5; font-size: 10px; font-weight: 700; letter-spacing: .09em; text-transform: uppercase; }
    .panel-title { margin: 0; color: #1e2b50; font-size: 17px; line-height: 1.35; letter-spacing: -.015em; }
    .panel-link { flex: 0 0 auto; display: inline-flex; align-items: center; gap: 5px; color: #4a40b5; font-size: 11px; font-weight: 700; }
    .panel-link:hover { text-decoration: underline; }
    .panel-description { margin: 7px 0 0; color: #7a879d; font-size: 12px; }
    .panel-link svg { width: 14px; height: 14px; fill: none; stroke: currentColor; stroke-width: 1.8; }
    .competition-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; margin-top: 17px; }
    .competition-card {
        min-width: 0; display: flex; flex-direction: column; padding: 15px;
        border: 1px solid #e6eaf3; border-radius: 12px; background: linear-gradient(180deg,#fff,#fcfdff);
        transition: border-color .16s ease, transform .16s ease, box-shadow .16s ease;
    }
    .competition-card:hover { transform: translateY(-2px); border-color: #c9c5f6; box-shadow: 0 8px 20px rgba(48,37,140,.07); }
    .competition-tags { display: flex; flex-wrap: wrap; gap: 6px; }
    .competition-tag { padding: 4px 8px; border-radius: 999px; color: #5144bc; background: #f0efff; font-size: 9px; font-weight: 700; }
    .competition-title { margin: 11px 0 3px; color: #222e4f; font-size: 14px; font-weight: 700; line-height: 1.4; }
    .competition-organizer { margin: 0; color: #7c899f; font-size: 11px; }
    .competition-deadline { display: flex; align-items: center; gap: 7px; margin-top: 15px; padding-top: 11px; border-top: 1px solid #edf0f6; color: #5b6881; font-size: 10px; }
    .competition-deadline svg { width: 15px; height: 15px; flex: 0 0 15px; fill: none; stroke: #7368ca; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
    .competition-deadline strong { color: #313d5d; font-size: 10px; }
    .competition-detail { display: inline-flex; align-items: center; gap: 5px; margin-top: 12px; color: #5144bc; font-size: 11px; font-weight: 700; }
    .competition-detail:hover { text-decoration: underline; }
    .competition-detail svg { width: 14px; height: 14px; fill: none; stroke: currentColor; stroke-width: 1.8; }
    .empty-state { margin-top: 16px; padding: 20px; border: 1px dashed #d9dfeb; border-radius: 11px; text-align: center; color: #74819a; background: #fbfcff; }
    .empty-state strong { display: block; margin-bottom: 4px; color: #34405d; font-size: 12px; }
    .empty-state p { margin: 0; font-size: 11px; }
    .empty-state a { display: inline-flex; margin-top: 11px; color: #4f43bc; font-weight: 700; }

    .submission-list { display: flex; flex-direction: column; gap: 0; margin-top: 13px; }
    .submission-item { display: flex; align-items: flex-start; gap: 11px; padding: 13px 0; border-bottom: 1px solid #edf0f5; }
    .submission-item:last-child { padding-bottom: 2px; border-bottom: 0; }
    .submission-mark { width: 31px; height: 31px; flex: 0 0 31px; display: grid; place-items: center; border-radius: 9px; color: #574bc1; background: #f0efff; }
    .submission-mark svg { width: 16px; height: 16px; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
    .submission-content { min-width: 0; flex: 1; }
    .submission-top { display: flex; align-items: flex-start; justify-content: space-between; gap: 7px; }
    .submission-title { margin: 0; color: #283451; font-size: 11px; font-weight: 700; line-height: 1.45; }
    .submission-title a:hover { color: #5144bc; }
    .submission-kind { margin: 4px 0 0; color: #8792a7; font-size: 10px; }
    .submission-date { margin: 6px 0 0; color: #76839b; font-size: 10px; }
    .status-badge { flex: 0 0 auto; padding: 4px 7px; border-radius: 999px; font-size: 9px; font-weight: 700; line-height: 1.2; }
    .status-badge.waiting, .status-badge.process { color: #94651b; background: #fff5de; }
    .status-badge.published, .status-badge.approved { color: #167648; background: #e8f7ee; }
    .status-badge.rejected { color: #a13a4b; background: #fdecef; }
    .panel-footer-link { display: flex; justify-content: center; margin-top: 15px; padding-top: 13px; border-top: 1px solid #edf0f5; color: #5144bc; font-size: 11px; font-weight: 700; }
    .panel-footer-link:hover { text-decoration: underline; }

    .shortcut-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 9px; margin-top: 15px; }
    .shortcut-link { min-width: 0; display: flex; align-items: center; gap: 9px; padding: 10px; border: 1px solid #e8ebf3; border-radius: 10px; color: #39445f; background: #fff; transition: background .15s ease, border-color .15s ease; }
    .shortcut-link:hover { border-color: #d4d0f8; background: #faf9ff; }
    .shortcut-icon { width: 29px; height: 29px; flex: 0 0 29px; display: grid; place-items: center; border-radius: 8px; color: #5144bc; background: #f0efff; }
    .shortcut-link span:last-child { min-width: 0; font-size: 10px; font-weight: 700; line-height: 1.3; }
    .notification-panel { display: flex; align-items: flex-start; gap: 12px; padding: 15px; border: 1px solid #e4e2fb; border-radius: 12px; background: #f7f6ff; }
    .notification-icon { width: 34px; height: 34px; flex: 0 0 34px; display: grid; place-items: center; border-radius: 10px; color: #5144bc; background: #ebe9ff; }
    .notification-icon svg { width: 18px; height: 18px; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
    .notification-copy { min-width: 0; }
    .notification-copy h3 { margin: 1px 0 3px; color: #2f3b5a; font-size: 12px; }
    .notification-copy p { margin: 0; color: #75819a; font-size: 10px; line-height: 1.5; }
    .notification-copy a { display: inline-flex; margin-top: 8px; color: #5144bc; font-size: 10px; font-weight: 700; }
    .notification-copy a:hover { text-decoration: underline; }

    @media (max-width: 1100px) { .dashboard-grid { grid-template-columns: minmax(0, 1.2fr) minmax(265px, .8fr); } }
    @media (max-width: 900px) {
        .dashboard-grid { grid-template-columns: 1fr; }
        .dashboard-aside { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); align-items: start; }
        .dashboard-aside .notification-panel { grid-column: 1 / -1; }
    }
    @media (max-width: 600px) {
        .beranda { gap: 15px; }
        .beranda-hero { align-items: flex-start; padding: 23px 19px; }
        .hero-aside { display: none; }
        .hero-title { font-size: 25px; }
        .hero-description { font-size: 12px; }
        .summary-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 9px; }
        .summary-card { gap: 9px; padding: 12px 10px; }
        .summary-icon { width: 31px; height: 31px; flex-basis: 31px; }
        .summary-value { font-size: 22px; }
        .summary-label { font-size: 10px; }
        .summary-note { font-size: 9px; }
        .dashboard-aside { display: flex; }
        .panel { padding: 16px; }
        .competition-grid { grid-template-columns: 1fr; }
    }
    @media (max-width: 390px) {
        .summary-grid, .shortcut-grid { grid-template-columns: 1fr; }
        .panel-heading { flex-direction: column; }
    }
</style>
@endpush

@section('content')
<div class="beranda">
    <section class="beranda-hero" aria-labelledby="beranda-title">
        <div class="hero-copy">
            <p class="hero-kicker">Ruang prestasi mahasiswa</p>
            <h2 class="hero-title" id="beranda-title">Selamat datang, {{ $mahasiswa->name }}</h2>
            <p class="hero-description">Temukan peluang kompetisi, pantau pengajuan, dan lanjutkan langkahmu bersama TEL-COMPT.</p>
            <p class="hero-date">{{ now('Asia/Jakarta')->locale('id')->translatedFormat('l, d F Y') }}</p>
            <div class="hero-actions">
                <a href="{{ route('mahasiswa.lomba.index') }}" class="hero-button primary">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M8 21h8M12 17v4M7 4h10l-1 8-4 3-4-3-1-8Z"/><path d="M7 6H4v3c0 2 1 3 4 3M17 6h3v3c0 2-1 3-4 3"/></svg>
                    Jelajahi lomba
                </a>
                <a href="{{ route('mahasiswa.prestasi.create') }}" class="hero-button secondary">
                    Catat prestasi
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                </a>
            </div>
        </div>
        <div class="hero-aside">
            <p class="hero-aside-label">Program studi</p>
            <p class="hero-aside-value">{{ $programStudiLabel }}</p>
            <div class="hero-aside-divider"></div>
            <p class="hero-aside-label">Pusat aktivitas mahasiswa</p>
            <a href="{{ route('mahasiswa.riwayat.index') }}" class="hero-aside-link">
                Buka riwayat aktivitas
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
            </a>
        </div>
    </section>

    <section class="summary-grid" aria-label="Ringkasan aktivitas">
        @foreach ($ringkasan as $item)
            <article class="summary-card">
                <span class="summary-icon" aria-hidden="true">
                    @switch($item['ikon'])
                        @case('trophy')
                            <svg viewBox="0 0 24 24"><path d="M8 21h8M12 17v4M7 4h10l-1 8-4 3-4-3-1-8Z"/><path d="M7 6H4v3c0 2 1 3 4 3M17 6h3v3c0 2-1 3-4 3"/></svg>
                            @break
                        @case('bookmark')
                            <svg viewBox="0 0 24 24"><path d="M6 4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18l-6-4-6 4V4Z"/></svg>
                            @break
                        @case('document')
                            <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/><path d="M14 2v6h6M8 13h8M8 17h6"/></svg>
                            @break
                        @case('people')
                            <svg viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                            @break
                        @default
                            <svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="6"/><path d="m15.5 13 1.5 9-5-3-5 3 1.5-9"/></svg>
                    @endswitch
                </span>
                <div class="summary-copy">
                    <p class="summary-label">{{ $item['label'] }}</p>
                    <p class="summary-value">{{ number_format($item['nilai'], 0, ',', '.') }}</p>
                    <p class="summary-note">{{ $item['catatan'] }}</p>
                </div>
            </article>
        @endforeach
    </section>

    <div class="dashboard-grid">
        <div class="dashboard-main">
            <section class="panel" aria-labelledby="lomba-terdekat-title">
                <div class="panel-heading">
                    <div>
                        <p class="panel-eyebrow">Peluang kompetisi</p>
                        <h2 class="panel-title" id="lomba-terdekat-title">Lomba yang segera ditutup</h2>
                        <p class="panel-description">Lomba tayang dengan tenggat pendaftaran paling dekat.</p>
                    </div>
                    <a href="{{ route('mahasiswa.lomba.index') }}" class="panel-link">
                        Semua lomba
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </a>
                </div>

                @forelse ($daftarLomba as $lomba)
                    @if ($loop->first)
                        <div class="competition-grid">
                    @endif
                    <article class="competition-card">
                        <div class="competition-tags">
                            <span class="competition-tag">{{ $lomba->kategori }}</span>
                            <span class="competition-tag">{{ $lomba->tingkat }}</span>
                        </div>
                        <h3 class="competition-title">{{ $lomba->judul_lomba }}</h3>
                        <p class="competition-organizer">{{ $lomba->penyelenggara }}</p>
                        <div class="competition-deadline">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="4" width="18" height="17" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                            <span>Batas daftar</span>
                            <strong>{{ $lomba->batas_label }}</strong>
                        </div>
                        <a href="{{ route('mahasiswa.lomba.show', $lomba) }}" class="competition-detail">
                            Lihat detail
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                        </a>
                    </article>
                    @if ($loop->last)
                        </div>
                    @endif
                @empty
                    <div class="empty-state">
                        <strong>Belum ada lomba yang mendekati tenggat</strong>
                        <p>Lihat katalog untuk menemukan kompetisi yang masih membuka pendaftaran.</p>
                        <a href="{{ route('mahasiswa.lomba.index') }}">Buka katalog lomba</a>
                    </div>
                @endforelse
            </section>

            <section class="panel" aria-labelledby="jalan-pintas-title">
                <div class="panel-heading">
                    <div>
                        <p class="panel-eyebrow">Akses cepat</p>
                        <h2 class="panel-title" id="jalan-pintas-title">Lanjutkan aktivitasmu</h2>
                    </div>
                </div>
                <div class="shortcut-grid">
                    <a href="{{ route('bimbingan.index') }}" class="shortcut-link">
                        <span class="shortcut-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5Z"/></svg></span>
                        <span>Bimbingan</span>
                    </a>
                    <a href="{{ route('mahasiswa.usulan.create') }}" class="shortcut-link">
                        <span class="shortcut-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg></span>
                        <span>Usulkan lomba</span>
                    </a>
                    <a href="{{ route('mahasiswa.prestasi.index') }}" class="shortcut-link">
                        <span class="shortcut-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M6 3h12a2 2 0 0 1 2 2v16l-8-4-8 4V5a2 2 0 0 1 2-2Z"/></svg></span>
                        <span>Riwayat prestasi</span>
                    </a>
                    <a href="{{ route('mahasiswa.riwayat.index') }}" class="shortcut-link">
                        <span class="shortcut-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M3 12a9 9 0 1 0 2.64-6.36L3 8"/><path d="M3 3v5h5M12 7v5l3 2"/></svg></span>
                        <span>Riwayat aktivitas</span>
                    </a>
                </div>
            </section>
        </div>

        <aside class="dashboard-aside">
            <section class="panel" aria-labelledby="pengajuan-terbaru-title">
                <div class="panel-heading">
                    <div>
                        <p class="panel-eyebrow">Aktivitasmu</p>
                        <h2 class="panel-title" id="pengajuan-terbaru-title">Pengajuan terbaru</h2>
                    </div>
                </div>

                @forelse ($pengajuanTerbaru as $pengajuan)
                    @if ($loop->first)
                        <div class="submission-list">
                    @endif
                    <article class="submission-item">
                        <span class="submission-mark" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/><path d="M14 2v6h6M8 13h8M8 17h5"/></svg>
                        </span>
                        <div class="submission-content">
                            <div class="submission-top">
                                <h3 class="submission-title"><a href="{{ $pengajuan['tautan'] }}">{{ $pengajuan['judul'] }}</a></h3>
                                <span class="status-badge {{ $pengajuan['statusClass'] }}">{{ $pengajuan['status'] }}</span>
                            </div>
                            <p class="submission-kind">{{ $pengajuan['jenis'] }}</p>
                            <p class="submission-date">Dikirim {{ $pengajuan['tanggal']->locale('id')->translatedFormat('d M Y') }}</p>
                        </div>
                    </article>
                    @if ($loop->last)
                        </div>
                    @endif
                @empty
                    <div class="empty-state">
                        <strong>Belum ada pengajuan baru</strong>
                        <p>Usulan lomba dan prestasi yang kamu kirim akan muncul di sini.</p>
                    </div>
                @endforelse

                @if ($pengajuanTerbaru->isNotEmpty())
                    <a href="{{ route('mahasiswa.riwayat.index') }}" class="panel-footer-link">Lihat riwayat aktivitas</a>
                @endif
            </section>

        </aside>
    </div>
</div>
@endsection
