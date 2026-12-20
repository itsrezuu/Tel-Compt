@extends('layouts.admin-hima')

@section('title', 'Verifikasi & Arsip')
@section('page_title', 'Verifikasi & Arsip')

@section('content')
@php
    $labels = [
        'menunggu_verifikasi' => 'Menunggu Verifikasi',
        'arsip_menunggu' => 'Arsip menunggu',
        'disetujui' => 'Disetujui',
        'ditolak' => 'Ditolak',
    ];
@endphp

<x-admin.hero eyebrow="Verifikasi & arsip" title="Verifikasi prestasi & moderasi arsip"
    subtitle="Periksa bukti prestasi, keluaran lomba dan kelayakan pengalaman untuk publikasi." />

<nav class="vh-tabs" aria-label="Filter status">
    @foreach ($labels as $key => $label)
        <a href="{{ route('admin.verifikasi.index', ['status' => $key]) }}"
           class="{{ $tab === $key ? 'active' : '' }}"
           @if ($tab === $key) aria-current="page" @endif>
            {{ $label }}
            @if (isset($counts[$key]))
                <span class="filter-count">{{ $counts[$key] }}</span>
            @endif
        </a>
    @endforeach
</nav>

<form class="vh-search" method="GET" action="{{ route('admin.verifikasi.index') }}" role="search">
    <input type="hidden" name="status" value="{{ $tab }}">
    <label for="q">Cari pengajuan</label>
    <div class="search-row">
        <div class="search-box">
            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
            <input id="q" name="q" type="search" value="{{ request('q') }}" placeholder="Nomor, mahasiswa atau nama lomba">
        </div>
        <button class="search-submit" type="submit">Cari pengajuan</button>
        @if (request()->filled('q'))
            <a class="search-clear" href="{{ route('admin.verifikasi.index', ['status' => $tab]) }}">Hapus filter</a>
        @endif
    </div>
</form>

<div class="vh-table">
    <table>
        <thead>
            <tr>
                <th scope="col">Prestasi / arsip</th>
                <th scope="col">Mahasiswa</th>
                <th scope="col">Berkas</th>
                <th scope="col">Status</th>
                <th scope="col">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($pengajuans as $pengajuan)
                <tr>
                    <td data-label="Prestasi / arsip">
                        <strong>{{ $pengajuan->nomor_pengajuan }} · {{ $pengajuan->lomba }}</strong>
                        <span class="table-subtitle">{{ $pengajuan->judul_arsip }}</span>
                    </td>
                    <td data-label="Mahasiswa">{{ $pengajuan->mahasiswa?->name ?? '-' }}</td>
                    <td data-label="Berkas">{{ $pengajuan->dokumen_pengalaman_path ? '3 berkas lengkap' : '2 berkas' }}</td>
                    <td data-label="Status">
                        <span class="vh-badge {{ $pengajuan->status === 'ditolak' ? 'rejected' : ($pengajuan->status === 'disetujui' ? 'done' : '') }}">
                            {{ $pengajuan->status === 'menunggu_verifikasi' ? 'Menunggu Verifikasi' : ($pengajuan->status_arsip === 'menunggu' ? 'Arsip menunggu' : $pengajuan->status_label) }}
                        </span>
                    </td>
                    <td data-label="Aksi"><a href="{{ route('admin.verifikasi.show', $pengajuan) }}">Tinjau bukti &amp; arsip</a></td>
                </tr>
            @empty
                <tr><td class="empty" colspan="5">Belum ada pengajuan pada status ini.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="vh-foot">
    <span>Menampilkan {{ $pengajuans->count() }} dari {{ $pengajuans->total() }} data</span>
    @include('partials.pager', ['paginator' => $pengajuans])
</div>
@endsection
