@extends('layouts.mahasiswa')
@section('title', 'Prestasi · '.$pengajuan->prestasi_hasil)
@section('page_title', 'Galeri Prestasi')

@push('styles')
<style>
.pa-wrap{max-width:920px}
.pa-back{display:inline-flex;margin-bottom:20px;color:var(--primary);font-weight:600}
.pa-card{padding:28px;border:1px solid var(--line);border-radius:12px;background:#fff}
.pa-meta{color:var(--muted);font-size:14px}
.pa-section{padding-top:22px;margin-top:22px;border-top:1px solid var(--line)}
.pa-section h4{margin:0 0 10px;font-size:16px}
.pa-section p{line-height:1.75;white-space:pre-line}
@media(max-width:640px){.pa-card{padding:20px}}
</style>
@endpush

@section('content')
<div class="pa-wrap">
    <a class="pa-back" href="{{ route('mahasiswa.pengetahuan.index') }}">
        ← Kembali ke Pengetahuan &amp; Prestasi
    </a>

    <x-mahasiswa.page-hero
        compact
        kicker="Terverifikasi HIMA"
        :title="$pengajuan->prestasi_hasil"
        :description="$pengajuan->lomba"
    />

    <article class="pa-card">

        <p class="pa-meta">
            {{ $pengajuan->mahasiswa?->name }} · {{ $pengajuan->peserta_tim }}<br>
            {{ $pengajuan->tanggal_pencapaian?->translatedFormat('d M Y') }}
            · Diverifikasi {{ $pengajuan->ditinjau_pada?->translatedFormat('d M Y') }}
        </p>

        <section class="pa-section">
            <h4>Pengalaman mengikuti lomba</h4>
            <p>{{ $pengajuan->pengalaman_proses }}</p>
        </section>

        <section class="pa-section">
            <h4>Pembelajaran dan saran</h4>
            <p>{{ $pengajuan->pembelajaran_saran }}</p>
        </section>

    </article>
</div>
@endsection
