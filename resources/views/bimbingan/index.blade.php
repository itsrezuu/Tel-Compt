@extends('layouts.mahasiswa')
@use('App\Models\Bimbingan')
@use('App\Support\LecturerProfilePhoto')

@section('title', 'Bimbingan')
@section('page_title', 'Bimbingan')

@push('styles')
    @include('bimbingan._styles')
    <style>
        .bm-directory-page { display: grid; gap: 28px; }
        .bm-directory-hero { padding: clamp(24px, 4vw, 42px); border-radius: 20px; color: #fff; background: linear-gradient(125deg, #33208f 0%, #4338ca 58%, #315fd7 100%); box-shadow: 0 18px 40px rgba(49, 46, 129, .16); }
        .bm-directory-eyebrow { margin: 0 0 10px; color: #d9d6ff; font-size: .76rem; font-weight: 800; letter-spacing: .12em; text-transform: uppercase; }
        .bm-directory-hero h2 { margin: 0; color: #fff; font-size: clamp(1.65rem, 3vw, 2.25rem); line-height: 1.2; }
        .bm-directory-intro { max-width: 680px; margin: 10px 0 24px; color: #e6e8ff; line-height: 1.6; }
        .bm-directory-search { max-width: 780px; }
        .bm-directory-search label { display: block; margin-bottom: 8px; color: #fff; font-size: .9rem; font-weight: 700; }
        .bm-directory-search-row { display: flex; gap: 10px; padding: 6px; border-radius: 14px; background: #fff; box-shadow: 0 8px 24px rgba(25, 25, 80, .16); }
        .bm-directory-search input { min-width: 0; flex: 1; border: 0; border-radius: 10px; padding: 12px 14px; color: #172554; font: inherit; outline: none; }
        .bm-directory-search input:focus-visible { box-shadow: inset 0 0 0 2px #a5b4fc; }
        .bm-directory-search button, .bm-directory-action { display: inline-flex; align-items: center; justify-content: center; gap: 8px; min-height: 46px; border: 0; border-radius: 10px; padding: 0 18px; color: #fff; background: #2563eb; font: inherit; font-weight: 750; text-decoration: none; cursor: pointer; transition: background .18s ease, transform .18s ease, box-shadow .18s ease; }
        .bm-directory-search button:hover, .bm-directory-action:hover { color: #fff; background: #1d4ed8; box-shadow: 0 6px 16px rgba(37, 99, 235, .24); transform: translateY(-1px); }
        .bm-directory-unavailable { margin: 14px 0 0; color: #e0e7ff; font-size: .9rem; }
        .bm-directory-section { display: grid; gap: 16px; }
        .bm-directory-section-head, .bm-applications-head { display: flex; align-items: end; justify-content: space-between; gap: 16px; }
        .bm-directory-section-head h2, .bm-applications-head h2 { margin: 0; color: #172554; font-size: 1.35rem; }
        .bm-directory-count, .bm-applications-head p { margin: 5px 0 0; color: #64748b; font-size: .94rem; }
        .bm-lecturer-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18px; }
        .bm-lecturer-card { display: grid; grid-template-columns: 160px minmax(0, 1fr); overflow: hidden; min-width: 0; padding: 0; border: 1px solid #e3e8f2; border-radius: 17px; background: #fff; box-shadow: 0 5px 18px rgba(28, 45, 90, .055); transition: box-shadow .18s ease, transform .18s ease; }
        .bm-lecturer-card:hover { box-shadow: 0 12px 30px rgba(28, 45, 90, .12); transform: translateY(-2px); }
        .bm-lecturer-photo { position: relative; align-self: start; width: 100%; aspect-ratio: 4 / 5; overflow: hidden; background: linear-gradient(145deg, #eef2ff, #f8fafc); }
        .bm-lecturer-photo img { display: block; width: 100%; height: 100%; min-height: 0; object-fit: cover; object-position: center; }
        .bm-lecturer-photo-fallback { display: grid; width: 100%; height: 100%; min-height: 0; place-items: center; color: #4338ca; background: radial-gradient(circle at 50% 35%, #fff 0, #eef2ff 62%, #e0e7ff 100%); font-size: 3rem; font-weight: 800; }
        .bm-lecturer-body { display: flex; flex-direction: column; align-items: flex-start; gap: 12px; min-width: 0; padding: 20px; }
        .bm-lecturer-role { display: inline-flex; align-items: center; gap: 7px; color: #4338ca; font-size: .76rem; font-weight: 800; letter-spacing: .05em; text-transform: uppercase; }
        .bm-lecturer-role::before { width: 7px; height: 7px; border-radius: 50%; background: #6366f1; content: ''; }
        .bm-lecturer-body h3 { margin: 0; color: #172554; font-size: 1.12rem; line-height: 1.35; overflow-wrap: anywhere; }
        .bm-lecturer-meta { display: flex; flex-wrap: wrap; gap: 5px 12px; margin: -5px 0 0; color: #64748b; font-size: .83rem; }
        .bm-lecturer-description { display: -webkit-box; overflow: hidden; margin: -2px 0 0; color: #475569; font-size: .9rem; line-height: 1.5; -webkit-box-orient: vertical; -webkit-line-clamp: 2; }
        .bm-expertise-label { margin: 0 0 7px; color: #475569; font-size: .78rem; font-weight: 750; }
        .bm-expertise-tags { display: flex; flex-wrap: wrap; gap: 7px; }
        .bm-expertise-tag { display: inline-flex; align-items: center; border: 1px solid #dbeafe; border-radius: 999px; padding: 5px 10px; color: #1e40af; background: #eff6ff; font-size: .76rem; font-weight: 650; line-height: 1.35; }
        .bm-expertise-empty { color: #64748b; font-size: .82rem; }
        .bm-directory-action { width: 100%; min-height: 42px; margin-top: auto; border-radius: 9px; font-size: .9rem; }
        .bm-directory-action[disabled] { color: #64748b; background: #e2e8f0; box-shadow: none; cursor: not-allowed; transform: none; }
        .bm-directory-empty { padding: 34px 24px; border: 1px dashed #cbd5e1; border-radius: 16px; color: #475569; background: #fff; text-align: center; }
        .bm-directory-empty strong { display: block; margin-bottom: 7px; color: #172554; font-size: 1.08rem; }
        .bm-directory-empty p { margin: 0; line-height: 1.55; }
        .bm-directory-empty a { display: inline-flex; margin-top: 13px; color: #1d4ed8; font-weight: 700; text-decoration: none; }
        .bm-directory-pagination { display: flex; align-items: center; justify-content: space-between; gap: 14px; padding-top: 4px; color: #64748b; font-size: .9rem; }
        .bm-directory-pagination a, .bm-directory-pagination span { display: inline-flex; align-items: center; min-height: 38px; border: 1px solid #dbe2ee; border-radius: 9px; padding: 0 12px; background: #fff; }
        .bm-directory-pagination a { color: #1d4ed8; font-weight: 700; text-decoration: none; }
        .bm-directory-pagination span[aria-disabled="true"] { color: #94a3b8; background: #f8fafc; }
        .bm-applications { display: grid; gap: 14px; padding-top: 8px; }
        .bm-applications-head { padding-bottom: 2px; }
        @media (max-width: 1100px) { .bm-lecturer-grid { grid-template-columns: 1fr; } }
        @media (max-width: 680px) {
            .bm-directory-page { gap: 22px; }
            .bm-directory-hero { border-radius: 15px; }
            .bm-directory-search-row { flex-direction: column; }
            .bm-directory-search button { width: 100%; }
            .bm-lecturer-card { grid-template-columns: 1fr; }
            .bm-lecturer-photo { width: 100%; height: 220px; min-height: 220px; aspect-ratio: auto; }
            .bm-lecturer-photo img, .bm-lecturer-photo-fallback { height: 100%; min-height: 0; }
            .bm-lecturer-body { padding: 17px; }
            .bm-directory-pagination { flex-wrap: wrap; }
            .bm-directory-section-head, .bm-applications-head { align-items: flex-start; flex-direction: column; }
        }
        @media (prefers-reduced-motion: reduce) { .bm-lecturer-card, .bm-directory-action { transition: none; } }
    </style>
@endpush

@section('content')
<div class="bm-page">
    @include('bimbingan._errors')

    <div class="bm-directory-page">
        <section class="bm-directory-hero" aria-labelledby="bm-directory-title">
            <p class="bm-directory-eyebrow">Bimbingan mahasiswa</p>
            <h2 id="bm-directory-title">Temukan Dosen Pembimbing</h2>
            <p class="bm-directory-intro">Pilih dosen sesuai bidang yang kamu butuhkan. Cari berdasarkan nama atau keahlian yang tercantum pada profil dosen.</p>
            <form class="bm-directory-search" method="GET" action="{{ route('bimbingan.index') }}" role="search">
                <label for="bm-lecturer-search">Cari dosen</label>
                <div class="bm-directory-search-row">
                    <input id="bm-lecturer-search" type="search" name="q" value="{{ $search }}"
                           placeholder="Contoh: nama dosen atau machine learning" maxlength="100"
                           aria-label="Cari nama dosen atau bidang keahlian">
                    <button type="submit">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 5 5"/></svg>
                        Cari Dosen
                    </button>
                </div>
            </form>
            @unless ($adaLombaTersedia)
                <p class="bm-directory-unavailable">Saat ini belum ada lomba yang tersedia untuk pengajuan baru.</p>
            @endunless
        </section>

        <section class="bm-directory-section" aria-labelledby="bm-lecturer-list-title">
            <div class="bm-directory-section-head">
                <div>
                    <h2 id="bm-lecturer-list-title">Daftar Dosen</h2>
                    <p class="bm-directory-count" role="status" aria-live="polite">
                        @if ($lecturers->total() > 0)
                            Menampilkan {{ $lecturers->firstItem() }}–{{ $lecturers->lastItem() }} dari {{ $lecturers->total() }} dosen
                        @else
                            0 dosen ditemukan
                        @endif
                    </p>
                </div>
            </div>

            @if ($lecturers->isNotEmpty())
                <div class="bm-lecturer-grid">
                    @foreach ($lecturers as $lecturer)
                        <article class="bm-lecturer-card">
                            <div class="bm-lecturer-photo">
                                @php
                                    $photoUrl = LecturerProfilePhoto::urlFor($lecturer);
                                @endphp
                                @if ($photoUrl)
                                    <img src="{{ $photoUrl }}"
                                         alt="Foto {{ $lecturer->name }}" loading="lazy" width="320" height="400">
                                @else
                                    <div class="bm-lecturer-photo-fallback" role="img" aria-label="Foto profil belum tersedia">
                                        {{ mb_strtoupper(mb_substr($lecturer->name, 0, 1)) }}
                                    </div>
                                @endif
                            </div>
                            <div class="bm-lecturer-body">
                                <span class="bm-lecturer-role">Dosen pembimbing</span>
                                <h3>{{ $lecturer->name }}</h3>
                                <div class="bm-lecturer-meta">
                                    @if ($lecturer->nim_nip)
                                        <span>NIP {{ $lecturer->nim_nip }}</span>
                                    @endif
                                    @if ($lecturer->program_studi)
                                        <span>{{ $lecturer->program_studi }}</span>
                                    @endif
                                </div>
                                @if ($lecturer->deskripsi_keahlian)
                                    <p class="bm-lecturer-description">{{ $lecturer->deskripsi_keahlian }}</p>
                                @endif
                                <div>
                                    <p class="bm-expertise-label">Bidang keahlian</p>
                                    <div class="bm-expertise-tags">
                                        @forelse ($lecturer->keahlian as $keahlian)
                                            <span class="bm-expertise-tag">{{ $keahlian->nama_bidang }}</span>
                                        @empty
                                            <span class="bm-expertise-empty">Belum ada data keahlian.</span>
                                        @endforelse
                                    </div>
                                </div>
                                @if ($adaLombaTersedia)
                                    <a class="bm-directory-action"
                                       href="{{ route('bimbingan.create', ['dosen_id' => $lecturer->getKey()]) }}"
                                       aria-label="Ajukan bimbingan dengan {{ $lecturer->name }}">
                                        Ajukan Bimbingan
                                    </a>
                                @else
                                    <button class="bm-directory-action" type="button" disabled>Ajukan Bimbingan</button>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>

                @if ($lecturers->hasPages())
                    <nav class="bm-directory-pagination" aria-label="Navigasi halaman dosen">
                        @if ($lecturers->onFirstPage())
                            <span aria-disabled="true">Sebelumnya</span>
                        @else
                            <a href="{{ $lecturers->previousPageUrl() }}">Sebelumnya</a>
                        @endif
                        <span>Halaman {{ $lecturers->currentPage() }} dari {{ $lecturers->lastPage() }}</span>
                        @if ($lecturers->hasMorePages())
                            <a href="{{ $lecturers->nextPageUrl() }}">Selanjutnya</a>
                        @else
                            <span aria-disabled="true">Selanjutnya</span>
                        @endif
                    </nav>
                @endif
            @else
                <div class="bm-directory-empty" role="status">
                    @if ($search !== '')
                        <strong>Tidak ada dosen yang cocok</strong>
                        <p>Belum ada dosen dengan nama atau bidang keahlian yang cocok dengan “{{ $search }}”. Coba kata pencarian lain.</p>
                        <a href="{{ route('bimbingan.index') }}">Hapus pencarian</a>
                    @else
                        <strong>Belum ada dosen yang terdaftar</strong>
                        <p>Daftar dosen akan tampil setelah profil dosen tersedia.</p>
                    @endif
                </div>
            @endif
        </section>
    </div>

    @if (session('terkirim'))
        <div class="bm-banner ok">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="m9 11 3 3L22 4"/></svg>
            <div>
                <strong>{{ session('terkirim.judul') }}</strong>
                <p>{{ session('terkirim.isi') }}</p>
            </div>
        </div>
    @endif

    <section class="bm-applications" aria-labelledby="bm-applications-title">
        <div class="bm-applications-head">
            <div>
                <h2 id="bm-applications-title">Pengajuan Saya</h2>
                <p>Satu pengajuan untuk setiap lomba. Pengajuan untuk lomba lain dapat berjalan bersamaan.</p>
            </div>
        </div>

    @forelse ($items as $item)
        <article class="bm-card bm-item">
            <div class="bm-item-top">
                <strong>{{ $item->kode }} · {{ $item->topik_judul }}</strong>
                <div class="bm-actions">
                    @if ($item->archived_at)
                        <span class="bm-badge arsip">Arsip riwayat</span>
                    @endif
                    @include('bimbingan._status', ['status' => $item->status])
                </div>
            </div>
            @if ($item->lomba_judul)
                <p class="bm-text" style="margin:0">{{ $item->lomba_judul }}</p>
            @endif
            <p class="bm-text" style="margin:0">{{ $item->ringkasan_kebutuhan }}</p>
            <p class="bm-meta" style="margin:0">Tim {{ $item->nama_tim }} · Dosen tujuan: {{ $item->dosen->name }}</p>

            @if ($item->status === Bimbingan::MENUNGGU)
                <p class="bm-meta" style="margin:0">
                    Diajukan {{ Bimbingan::formatWaktu($item->batas_respons_at?->copy()->subHours(Bimbingan::BATAS_RESPONS_JAM)) }}.
                    Batas respons: {{ Bimbingan::formatWaktu($item->batas_respons_at, true) }}.
                </p>
            @elseif ($item->catatan_dosen)
                <div class="bm-box {{ $item->status === Bimbingan::DITOLAK ? 'bad' : 'ok' }}">
                    <strong>
                        @if ($item->ditolak_otomatis) Ditolak otomatis
                        @elseif ($item->status === Bimbingan::DITOLAK) Alasan penolakan
                        @else Arahan dosen @endif
                    </strong>
                    {{ $item->catatan_dosen }}
                    @if ($item->responded_at)
                        <p class="bm-meta">{{ Bimbingan::formatWaktu($item->responded_at, true) }}</p>
                    @endif
                </div>
            @endif

            @if ($item->archived_at)
                <p class="bm-meta">Pengajuan lama ini disimpan sebagai riwayat dan tidak dapat diajukan ulang.</p>
            @endif

            <div>
                <a href="{{ route('bimbingan.show', $item) }}" class="bm-link">
                    {{ $item->status === Bimbingan::DISETUJUI ? 'Buka detail & log →' : 'Lihat detail →' }}
                </a>
            </div>
        </article>
    @empty
        <div class="bm-empty">Belum ada pengajuan bimbingan. Pilih dosen dan lomba untuk mulai.</div>
    @endforelse
    </section>
</div>
@endsection
