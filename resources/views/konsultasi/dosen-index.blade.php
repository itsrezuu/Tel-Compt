@extends('layouts.dosen')
@use('App\Models\Bimbingan')
@use('Illuminate\Support\Str')

@section('title', 'Permintaan Konsultasi')
@section('page_title', 'Permintaan Konsultasi')

@php
    $tabs = ['menunggu' => 'Menunggu', 'ditanggapi' => 'Ditanggapi', 'ditolak' => 'Perlu perbaikan'];
@endphp

@section('content')
<div class="bm-page">
    @include('bimbingan._errors')

    <div class="bm-head">
        <div>
            <h2>Permintaan konsultasi</h2>
            <p>Tinjau log dari mahasiswa bimbingan Anda, lalu berikan arahan atau minta perbaikan.</p>
        </div>
    </div>

    <div class="dosen-request-toolbar">
        <nav class="bm-tabs" aria-label="Filter status konsultasi">
        @foreach ($tabs as $key => $label)
            <a href="{{ route('dosen.konsultasi.index', ['status' => $key, 'q' => $q ?: null]) }}"
               class="bm-tab {{ $status === $key ? 'active' : '' }}"
               @if ($status === $key) aria-current="page" @endif>
                {{ $label }}<span class="bm-tab-count">{{ $counts[$key] ?? 0 }}</span>
            </a>
        @endforeach
        </nav>

        <form class="dosen-request-search" method="GET" action="{{ route('dosen.konsultasi.index') }}">
            <input type="hidden" name="status" value="{{ $status }}">
            <label class="bm-visually-hidden" for="q">Cari konsultasi</label>
            <div class="bm-search">
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                <input id="q" name="q" type="search" value="{{ $q }}" placeholder="Cari mahasiswa, topik, atau isi log">
            </div>
            <button class="bm-btn bm-btn-primary" type="submit">Cari</button>
            @if ($q !== '')
                <a class="bm-link" href="{{ route('dosen.konsultasi.index', ['status' => $status]) }}">Hapus</a>
            @endif
        </form>
    </div>

    <p class="bm-meta dosen-result-count">{{ $items->count() }} log ditampilkan pada status {{ strtolower($tabs[$status] ?? $status) }}.</p>

    <div class="bm-table-wrap">
        <table class="bm-table">
            <thead>
                <tr>
                    <th>Log konsultasi</th>
                    <th>Mahasiswa / tim</th>
                    <th>Diterima</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    <tr>
                        <td data-label="Permintaan">
                            <span class="strong">{{ $item->kode }} · {{ Str::limit($item->bimbingan->topik_judul, 30) }}</span>
                            <span class="sub">{{ Str::limit($item->pertanyaan, 70) }}</span>
                        </td>
                        <td data-label="Mahasiswa / tim">{{ $item->mahasiswa->name }} · {{ $item->bimbingan->nama_tim }}</td>
                        <td data-label="Diterima">{{ Bimbingan::formatWaktu($item->created_at) }}</td>
                        <td data-label="Status">@include('bimbingan._status', ['status' => $item->status])</td>
                        <td data-label="Aksi">
                            <a class="bm-link" href="{{ route('dosen.konsultasi.show', $item) }}">
                                {{ $item->status === 'menunggu' ? 'Tinjau log' : 'Lihat keputusan' }}
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="empty">
                        @if ($q !== '')
                            Tidak ada log yang cocok dengan pencarian ini. <a class="bm-link" href="{{ route('dosen.konsultasi.index', ['status' => $status]) }}">Hapus pencarian</a>
                        @else
                            Tidak ada log konsultasi pada status ini.
                        @endif
                    </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
