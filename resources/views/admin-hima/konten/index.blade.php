@extends('layouts.admin-hima')
@section('title', 'Kelola Konten')
@section('page_title', 'Kelola Konten')


@section('content')
<x-admin.hero eyebrow="Kelola konten" title="Kelola Galeri Prestasi"
    subtitle="Atur publikasi prestasi yang telah diverifikasi." />

<div class="kc-label">Konten terkurasi</div>

<nav class="kc-tabs" aria-label="Status publikasi">
    @foreach (['semua' => 'Semua', 'dipublikasikan' => 'Dipublikasikan', 'draf' => 'Draf'] as $key => $label)
        <a href="{{ route('admin.konten.index', $key === 'semua' ? [] : ['status' => $key]) }}"
           class="{{ $status === $key ? 'active' : '' }}"
           @if ($status === $key) aria-current="page" @endif>
            {{ $label }} ({{ $counts[$key] }})
        </a>
    @endforeach
</nav>

<form class="kc-search" method="GET" action="{{ route('admin.konten.index') }}">
    <input type="hidden" name="status" value="{{ $status }}">
    <label for="konten-q">Cari konten</label>
    <input id="konten-q" name="q" type="search" value="{{ request('q') }}"
           placeholder="Cari judul, lomba atau nama mahasiswa">
    <button type="submit">Cari</button>
    @if (request()->filled('q'))
        <a class="search-clear" href="{{ route('admin.konten.index', ['status' => $status]) }}">Hapus filter</a>
    @endif
</form>

<div class="kc-table">
    <table>
        <thead>
            <tr>
                <th>Judul konten</th>
                <th>Sumber</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        @forelse ($content as $item)
            <tr>
                <td data-label="Judul konten">
                    <span class="title">{{ $item->prestasi_hasil }}</span>
                    <small>{{ $item->lomba }}</small>
                </td>
                <td data-label="Sumber">{{ $item->mahasiswa?->name ?? '—' }}</td>
                <td data-label="Status">
                    <span class="kc-badge {{ $item->publikasikan_prestasi ? '' : 'draft' }}">
                        {{ $item->publikasikan_prestasi ? 'Dipublikasikan' : 'Draf / disembunyikan' }}
                    </span>
                </td>
                <td data-label="Aksi">
                    <div class="kc-action">
                        <form method="POST" action="{{ route('admin.konten.galeri.publikasi', $item) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit">
                                {{ $item->publikasikan_prestasi ? 'Tarik publikasi' : 'Publikasikan' }}
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td class="empty" colspan="4">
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
