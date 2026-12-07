@extends('layouts.mahasiswa')

@section('title', 'Lomba Saya')
@section('page_title', 'Lomba Saya')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/lomba-saya.css') }}?v={{ filemtime(public_path('css/lomba-saya.css')) }}">
@endpush

@section('content')
<div class="lomba-saya">
    <section class="ls-hero" aria-labelledby="ls-title">
        <div class="ls-hero-copy">
            <span class="ls-eyebrow">Ruang kompetisi kamu</span>
            <h1 id="ls-title">Lomba Saya</h1>
            <p>Pantau kompetisi pilihanmu, cek jadwal, dan lanjutkan ke informasi pendaftaran.</p>
            <p class="ls-summary">{{ $stats['total'] }} lomba tersimpan di daftar kamu.</p>
        </div>
        <a href="{{ route('mahasiswa.lomba.index') }}" class="ls-button ls-button-light">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
            Jelajahi katalog
        </a>
    </section>

    @if (session('success'))
        <div class="ls-flash" role="status">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m5 12 4 4L19 6"/></svg>
            {{ session('success') }}
        </div>
    @endif

    <section class="ls-stats" aria-label="Ringkasan lomba tersimpan">
        <article class="ls-stat ls-stat-primary">
            <span class="ls-stat-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24"><path d="M6 3h12v18l-6-4-6 4z"/></svg>
            </span>
            <div>
                <span class="ls-stat-label">Lomba tersimpan</span>
                <strong>{{ $stats['total'] }}</strong>
                <span class="ls-stat-note">Total pilihanmu</span>
            </div>
        </article>
        <article class="ls-stat">
            <span class="ls-stat-icon ls-icon-green" aria-hidden="true">
                <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M8 12h8M12 8v8"/></svg>
            </span>
            <div>
                <span class="ls-stat-label">Pendaftaran aktif</span>
                <strong>{{ $stats['aktif'] }}</strong>
                <span class="ls-stat-note">Bisa segera diikuti</span>
            </div>
        </article>
        <article class="ls-stat">
            <span class="ls-stat-icon ls-icon-amber" aria-hidden="true">
                <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
            </span>
            <div>
                <span class="ls-stat-label">Segera ditutup</span>
                <strong>{{ $stats['segera_ditutup'] }}</strong>
                <span class="ls-stat-note">Dalam 7 hari ke depan</span>
            </div>
        </article>
        <article class="ls-stat">
            <span class="ls-stat-icon ls-icon-purple" aria-hidden="true">
                <svg viewBox="0 0 24 24"><path d="M4 19V5M4 19h16M8 15l4-4 3 2 5-6"/></svg>
            </span>
            <div>
                <span class="ls-stat-label">Akan dibuka</span>
                <strong>{{ $stats['akan_datang'] }}</strong>
                <span class="ls-stat-note">Menunggu masa pendaftaran</span>
            </div>
        </article>
    </section>

    <form method="GET" action="{{ route('mahasiswa.lomba-saya.index') }}" class="ls-filter" role="search">
        <div class="ls-filter-heading">
            <div>
                <h2>Temukan lomba tersimpan</h2>
                <p>Cari berdasarkan nama atau penyelenggara, lalu persempit daftar dengan filter.</p>
            </div>
        </div>

        <div class="ls-search">
            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>
            <input type="search" name="q" value="{{ $filter['q'] ?? '' }}" maxlength="100"
                   placeholder="Cari judul atau penyelenggara" aria-label="Cari judul atau penyelenggara">
        </div>

        <div class="ls-filter-grid">
            <div class="ls-field">
                <label for="ls-kategori">Kategori</label>
                <select id="ls-kategori" name="kategori">
                    <option value="">Semua kategori</option>
                    @foreach ($daftarKategori as $kategori)
                        <option value="{{ $kategori }}" @selected(($filter['kategori'] ?? '') === $kategori)>{{ $kategori }}</option>
                    @endforeach
                </select>
            </div>
            <div class="ls-field">
                <label for="ls-tingkat">Tingkat</label>
                <select id="ls-tingkat" name="tingkat">
                    <option value="">Semua tingkat</option>
                    @foreach ($daftarTingkat as $tingkat)
                        <option value="{{ $tingkat }}" @selected(($filter['tingkat'] ?? '') === $tingkat)>{{ $tingkat }}</option>
                    @endforeach
                </select>
            </div>
            <div class="ls-field">
                <label for="ls-status">Status pendaftaran</label>
                <select id="ls-status" name="status">
                    <option value="">Semua status</option>
                    <option value="aktif" @selected(($filter['status'] ?? '') === 'aktif')>Pendaftaran dibuka</option>
                    <option value="segera-ditutup" @selected(($filter['status'] ?? '') === 'segera-ditutup')>Segera ditutup</option>
                    <option value="akan-datang" @selected(($filter['status'] ?? '') === 'akan-datang')>Akan dibuka</option>
                    <option value="ditutup" @selected(($filter['status'] ?? '') === 'ditutup')>Pendaftaran ditutup</option>
                </select>
            </div>
        </div>

        <div class="ls-filter-actions">
            <button type="submit" class="ls-button ls-button-primary">Terapkan filter</button>
            <a href="{{ route('mahasiswa.lomba-saya.index') }}" class="ls-button ls-button-outline">Atur ulang</a>
        </div>
    </form>

    <div class="ls-results">
        <div>
            <h2>Kompetisi tersimpan</h2>
            <p>{{ $daftarLomba->total() }} lomba ditemukan</p>
        </div>
        @if ($stats['total'] > 0)
            <span class="ls-result-total">{{ $stats['total'] }} tersimpan</span>
        @endif
    </div>

    @if ($stats['total'] === 0)
        <section class="ls-empty">
            <span class="ls-empty-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24"><path d="M6 3h12v18l-6-4-6 4z"/><path d="M9 9h6"/></svg>
            </span>
            <h2>Belum ada lomba tersimpan</h2>
            <p>Simpan kompetisi dari katalog untuk memantau jadwal dan menemukan kembali lomba yang menarik bagimu.</p>
            <a href="{{ route('mahasiswa.lomba.index') }}" class="ls-button ls-button-primary">Jelajahi katalog lomba</a>
        </section>
    @elseif ($daftarLomba->isEmpty())
        <section class="ls-empty ls-empty-compact">
            <span class="ls-empty-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>
            </span>
            <h2>Tidak ada lomba yang cocok</h2>
            <p>Coba kata kunci lain atau ubah filter untuk melihat lebih banyak kompetisi tersimpan.</p>
            <a href="{{ route('mahasiswa.lomba-saya.index') }}" class="ls-button ls-button-outline">Hapus semua filter</a>
        </section>
    @else
        <div class="ls-grid">
            @foreach ($daftarLomba as $lomba)
                <article class="ls-card">
                    <div class="ls-card-top">
                        <span class="ls-tag">{{ $lomba->kategori }} <span aria-hidden="true">·</span> {{ $lomba->tingkat }}</span>
                        <span class="ls-status ls-status-{{ $lomba->status_pendaftaran }}">
                            <span class="ls-status-dot" aria-hidden="true"></span>
                            {{ $lomba->status_pendaftaran_label }}
                        </span>
                    </div>

                    <h3>{{ $lomba->judul_lomba }}</h3>
                    <p class="ls-organizer">{{ $lomba->penyelenggara }}</p>

                    <dl class="ls-details">
                        <div>
                            <dt>Batas pendaftaran</dt>
                            <dd>
                                @if ($lomba->tenggat_pendaftaran)
                                    <time datetime="{{ $lomba->tenggat_pendaftaran->toDateString() }}">
                                        {{ $lomba->tenggat_pendaftaran->locale('id')->translatedFormat('d M Y') }}
                                    </time>
                                @else
                                    Jadwal belum tersedia
                                @endif
                            </dd>
                        </div>
                        <div>
                            <dt>Jadwal pendaftaran</dt>
                            <dd>
                                @if ($lomba->pendaftaran_dibuka)
                                    {{ $lomba->pendaftaran_dibuka->locale('id')->translatedFormat('d M') }}
                                    – {{ $lomba->tenggat_pendaftaran?->locale('id')->translatedFormat('d M Y') }}
                                @else
                                    Belum diinformasikan
                                @endif
                            </dd>
                        </div>
                    </dl>

                    @if ($lomba->deskripsi)
                        <p class="ls-description">{{ $lomba->deskripsi }}</p>
                    @endif

                    <div class="ls-card-actions">
                        @if ($lomba->detail_tersedia)
                            <a href="{{ route('mahasiswa.lomba.show', $lomba) }}" class="ls-button ls-button-outline">Lihat detail</a>
                        @else
                            <span class="ls-detail-unavailable">Detail tidak tersedia</span>
                        @endif

                        <a href="{{ $lomba->link_pendaftaran }}" class="ls-external-link" target="_blank" rel="noopener noreferrer">
                            Situs pendaftaran <span aria-hidden="true">↗</span>
                        </a>

                        <form method="POST" action="{{ route('mahasiswa.lomba-saya.destroy', $lomba) }}"
                              onsubmit="return confirm('Hapus lomba ini dari daftar tersimpan?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="ls-remove" aria-label="Hapus dari Lomba Saya: {{ $lomba->judul_lomba }}">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h18M8 6V4h8v2M6 6l1 15h10l1-15M10 11v6M14 11v6"/></svg>
                                Hapus simpanan
                            </button>
                        </form>
                    </div>
                </article>
            @endforeach
        </div>

        @if ($daftarLomba->hasPages())
            <div class="ls-pagination">
                {{ $daftarLomba->links('mahasiswa.lomba._pagination') }}
            </div>
        @endif
    @endif
</div>
@endsection