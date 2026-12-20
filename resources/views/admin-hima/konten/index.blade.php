@extends('layouts.admin-hima')
@section('title', 'Kelola Konten')
@section('page_title', 'Kelola Konten')


@section('content')
<x-admin.hero eyebrow="Kelola konten" title="Kelola Basis Pengetahuan & Galeri Prestasi"
    subtitle="Kelola artikel dan atur publikasi prestasi yang telah diverifikasi." />

<div class="kc-head" style="justify-content:flex-end">
    <a class="kc-add" href="{{ route('admin.konten.create') }}">＋ Tambah konten</a>
</div>

<div class="kc-label">Konten terkurasi</div>

<nav class="kc-tabs" aria-label="Jenis konten">
    @foreach (['semua' => 'Semua', 'basis_pengetahuan' => 'Basis Pengetahuan', 'galeri_prestasi' => 'Galeri Prestasi', 'draf' => 'Draf'] as $key => $label)
        <a
            href="{{ route('admin.konten.index', $key === 'draf' ? ['status' => 'draf'] : ['jenis' => $key]) }}"
            class="{{ ($key === 'draf' ? $status === 'draf' : $jenis === $key && $status === 'semua') ? 'active' : '' }}"
            @if (($key === 'draf' ? $status === 'draf' : $jenis === $key && $status === 'semua')) aria-current="page" @endif
        >
            {{ $label }} ({{ $counts[$key] }})
        </a>
    @endforeach
</nav>

<form class="kc-search" method="GET" action="{{ route('admin.konten.index') }}">
    <input type="hidden" name="jenis" value="{{ $jenis }}">
    <input type="hidden" name="status" value="{{ $status }}">
    <label for="konten-q">Cari konten</label>
    <input id="konten-q" name="q" type="search" value="{{ request('q') }}"
           placeholder="Cari judul, lomba atau nama mahasiswa">
    <button type="submit">Cari</button>
    @if (request()->filled('q'))
        <a class="search-clear" href="{{ route('admin.konten.index', ['jenis' => $jenis, 'status' => $status]) }}">Hapus filter</a>
    @endif
</form>

<div class="kc-table">
    <table>
        <thead>
            <tr>
                <th>Judul konten</th>
                <th>Jenis</th>
                <th>Sumber</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        @forelse ($content as $item)
            <tr>
                <td data-label="Judul konten">
                    <span class="title">{{ $item->judul }}</span>
                    <small>{{ $item->subjudul ?: 'Tanpa nama lomba' }}</small>
                </td>
                <td data-label="Jenis">{{ $item->jenis === 'basis_pengetahuan' ? 'Basis Pengetahuan' : 'Galeri Prestasi' }}</td>
                <td data-label="Sumber">{{ $item->sumber ?: '—' }}</td>
                <td data-label="Status">
                    <span class="kc-badge {{ $item->status === 'draf' ? 'draft' : '' }}">
                        {{ $item->status === 'draf' ? 'Draf / disembunyikan' : 'Dipublikasikan' }}
                    </span>
                </td>
                <td data-label="Aksi">
                    <div class="kc-action">
                    @if ($item->jenis === 'basis_pengetahuan')
                        <a href="{{ route('admin.konten.edit', $item->id) }}">Edit</a>
                        <form method="POST" action="{{ route('admin.konten.publikasi', $item->id) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit">
                                {{ $item->status === 'dipublikasikan' ? 'Tarik publikasi' : 'Publikasikan' }}
                            </button>
                        </form>
                    @else
                        <form method="POST" action="{{ route('admin.konten.galeri.publikasi', $item->id) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit">
                                {{ $item->status === 'dipublikasikan' ? 'Tarik publikasi' : 'Publikasikan' }}
                            </button>
                        </form>
                    @endif
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td class="empty" colspan="5">
                    Belum ada konten yang cocok dengan filter ini.
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>

<div class="kc-footer">
    <span>Menampilkan {{ $content->count() }} dari {{ $content->total() }} data</span>
    @include('partials.pager', ['paginator' => $content])
</div>

<p class="kc-note">
    Galeri Prestasi hanya mengambil pengajuan dengan prestasi terverifikasi dan persetujuan publikasi.
</p>
@endsection
