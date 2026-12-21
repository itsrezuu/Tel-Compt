@extends('layouts.mahasiswa')
@section('title', 'Prestasi · '.$pengajuan->prestasi_hasil)
@section('page_title', 'Galeri Prestasi')

@include('mahasiswa.pengetahuan-prestasi._story-styles')
@include('mahasiswa.pengetahuan-prestasi._article-styles')

@section('content')
<div class="pa-wrap">
    <a class="pa-back" href="{{ route('mahasiswa.pengetahuan.index') }}">
        ← Kembali ke Pengetahuan &amp; Prestasi
    </a>

    <article class="pa-article">
        <div class="pp-cover pa-cover {{ $cover ? '' : 'is-prestasi' }}">
            @if ($cover)
                <img src="{{ $cover }}" alt="Foto prestasi {{ $pengajuan->prestasi_hasil }} di {{ $pengajuan->lomba }}">
            @else
                <span class="pp-cover-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/></svg>
                </span>
            @endif
            @if ($pengajuan->tanggal_pencapaian)
                <span class="pp-date">
                    <span class="day">{{ $pengajuan->tanggal_pencapaian->locale('id')->translatedFormat('d M') }}</span>
                    <span class="year">{{ $pengajuan->tanggal_pencapaian->format('Y') }}</span>
                </span>
            @endif
        </div>

        <div class="pa-body">
            <span class="pp-kind prestasi">{{ $pengajuan->prestasi_hasil }} · Terverifikasi HIMA</span>
            <h2 class="pa-title">{{ $pengajuan->judul_arsip ?: $pengajuan->prestasi_hasil.' · '.$pengajuan->lomba }}</h2>

            <p class="pp-meta">
                <span>
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    Oleh {{ $pengajuan->mahasiswa?->name ?? $pengajuan->peserta_tim }}
                </span>
                <span>
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    {{ $pengajuan->peserta_tim }}
                </span>
                <span>
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M8 21h8M12 17v4M7 4h10l-1 8-4 3-4-3-1-8Z"/></svg>
                    {{ $pengajuan->lomba }}
                </span>
                @if ($pengajuan->ditinjau_pada)
                    <span>
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m5 12 4 4L19 6"/></svg>
                        Diverifikasi {{ $pengajuan->ditinjau_pada->locale('id')->translatedFormat('d M Y') }}
                    </span>
                @endif
            </p>
            <hr class="pp-rule">

            <section class="pa-section">
                <h3>Pengalaman mengikuti lomba</h3>
                <p>{{ $pengajuan->pengalaman_proses }}</p>
            </section>

            <section class="pa-section">
                <h3>Pembelajaran dan saran</h3>
                <p>{{ $pengajuan->pembelajaran_saran }}</p>
            </section>

            @if ($pengajuan->bukti_pendukung_path || $pengajuan->keluaran_lomba_path)
                <div class="pa-files">
                    @if ($pengajuan->bukti_pendukung_path)
                        <a class="pa-file" href="{{ route('mahasiswa.pengetahuan.berkas', [$pengajuan, 'bukti']) }}">Unduh bukti prestasi</a>
                    @endif
                    @if ($pengajuan->keluaran_lomba_path)
                        <a class="pa-file" href="{{ route('mahasiswa.pengetahuan.berkas', [$pengajuan, 'keluaran']) }}">Unduh keluaran lomba</a>
                    @endif
                </div>
            @endif
        </div>
    </article>
</div>
@endsection
