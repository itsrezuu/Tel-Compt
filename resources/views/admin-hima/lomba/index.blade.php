@extends('layouts.admin-hima')

@section('title', 'Kelola Lomba')
@section('page_title', 'Kelola Lomba')


@section('content')
@php
    $total   = $lombas->total();
    $shown   = $lombas->count();
    $current = $lombas->currentPage();
    $last    = $lombas->lastPage();

    $statusClass = ['dipublikasikan' => 'published', 'diproses' => 'process', 'draf' => 'draft', 'pending' => 'draft'];
    $statusLabel = ['dipublikasikan' => 'Dipublikasikan', 'diproses' => 'Diproses', 'draf' => 'Draf', 'pending' => 'Menunggu'];
@endphp

<x-admin.hero eyebrow="Kelola lomba" title="Kelola lomba"
    subtitle="Tambah, perbarui atau hapus informasi lomba terkurasi." />

<div class="toolbar">
    <div class="count">{{ $total }} lomba · {{ $shown }} ditampilkan</div>
    <a href="{{ route('admin.lomba.create') }}" class="btn-primary">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
        Tambah lomba
    </a>
</div>

<form method="GET" action="{{ route('admin.lomba.index') }}" role="search">
    <label for="q" class="search-label">Cari lomba</label>
    <div class="search-row">
        <div class="search-box">
            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
            <input type="search" id="q" name="q" value="{{ request('q') }}" placeholder="Judul atau penyelenggara" autocomplete="off">
        </div>
        <button class="search-submit" type="submit">Cari lomba</button>
        @if (request()->filled('q'))
            <a class="search-clear" href="{{ route('admin.lomba.index') }}">Hapus filter</a>
        @endif
    </div>
</form>

<div class="table-wrap">
    <table class="lomba-table">
        <thead>
            <tr>
                <th scope="col">Lomba</th>
                <th scope="col">Kategori / tingkat</th>
                <th scope="col">Tenggat</th>
                <th scope="col">Status</th>
                <th scope="col">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($lombas as $lomba)
                @php $status = strtolower($lomba->status_publikasi ?? 'draf'); @endphp
                <tr>
                    <td class="judul" data-label="Lomba">
                        {{ $lomba->judul_lomba }}
                        @if (!empty($lomba->penyelenggara))
                            <span class="penyelenggara">{{ $lomba->penyelenggara }}</span>
                        @endif
                    </td>
                    <td data-label="Kategori / tingkat">{{ $lomba->kategori }} · {{ $lomba->tingkat }}</td>
                    <td data-label="Tenggat">
                        @if ($lomba->tenggat_pendaftaran)
                            {{ \Illuminate\Support\Carbon::parse($lomba->tenggat_pendaftaran)->locale('id')->translatedFormat('d M Y') }}
                        @else
                            -
                        @endif
                    </td>
                    <td data-label="Status">
                        <span class="badge {{ $statusClass[$status] ?? 'draft' }}">
                            {{ $statusLabel[$status] ?? ucfirst($status) }}
                        </span>
                    </td>
                    <td data-label="Aksi">
                        <div class="aksi">
                            <a href="{{ route('admin.lomba.edit', $lomba) }}">Edit</a>
                            <span aria-hidden="true">·</span>
                            <form method="POST"
                                  action="{{ route('admin.lomba.destroy', $lomba) }}"
                                  onsubmit="return confirm('Hapus lomba ini? Tindakan ini tidak bisa dibatalkan.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="link">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="empty">
                        @if (request()->filled('q'))
                            Tidak ada lomba yang cocok dengan "{{ request('q') }}". Coba kata kunci lain.
                        @else
                            Belum ada lomba. Klik "Tambah lomba" untuk menambahkan yang pertama.
                        @endif
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="table-foot">
    <div class="info">Menampilkan {{ $shown }} dari {{ $total }} data</div>

    @if ($last > 1)
        <nav class="pager" aria-label="Halaman">
            @if ($lombas->onFirstPage())
                <span class="disabled" aria-disabled="true">Sebelumnya</span>
            @else
                <a href="{{ $lombas->previousPageUrl() }}" rel="prev">Sebelumnya</a>
            @endif

            @php
                $start = max(1, $current - 2);
                $end   = min($last, $current + 2);
            @endphp

            @if ($start > 1)
                <a href="{{ $lombas->url(1) }}">1</a>
                @if ($start > 2)<span class="gap">…</span>@endif
            @endif

            @for ($page = $start; $page <= $end; $page++)
                @if ($page === $current)
                    <span class="current" aria-current="page">{{ $page }}</span>
                @else
                    <a href="{{ $lombas->url($page) }}">{{ $page }}</a>
                @endif
            @endfor

            @if ($end < $last)
                @if ($end < $last - 1)<span class="gap">…</span>@endif
                <a href="{{ $lombas->url($last) }}">{{ $last }}</a>
            @endif

            @if ($lombas->hasMorePages())
                <a href="{{ $lombas->nextPageUrl() }}" rel="next">Berikutnya</a>
            @else
                <span class="disabled" aria-disabled="true">Berikutnya</span>
            @endif
        </nav>
    @endif
</div>

<p class="note">Informasi ditambahkan dan diperbarui secara manual oleh Admin HIMA.</p>
@endsection
