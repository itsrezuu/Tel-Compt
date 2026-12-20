@extends(auth()->user()?->role === 'kaprodi' ? 'layouts.kaprodi' : 'layouts.dosen')
@use('App\Models\Bimbingan')
@use('Illuminate\Support\Str')

@section('title', 'Permintaan Konsultasi')
@section('page_title', 'Permintaan Konsultasi')

@php
    $tabs = ['menunggu' => 'Menunggu', 'ditanggapi' => 'Ditanggapi', 'ditolak' => 'Perlu perbaikan'];
@endphp

@section('content')
<div class="bm-page dosen-request-page">
    @include('bimbingan._errors')

    <header class="dosen-request-heading">
        <div class="dosen-request-heading-copy">
            <p class="dosen-request-eyebrow">Pendampingan mahasiswa</p>
            <h2>Permintaan konsultasi</h2>
            <p>Tinjau log dari mahasiswa bimbingan Anda, lalu berikan arahan atau minta perbaikan.</p>
        </div>
        <div class="dosen-request-summary" aria-label="Ringkasan permintaan konsultasi">
            <div><span>Total log</span><strong>{{ collect($counts)->sum() }}</strong></div>
            <div><span>Perlu ditinjau</span><strong>{{ $counts['menunggu'] ?? 0 }}</strong></div>
        </div>
    </header>

    <section class="dosen-request-controls" aria-label="Filter dan pencarian konsultasi">
        <div class="dosen-request-filter">
            <div class="dosen-request-controls-heading">
                <h3>Status konsultasi</h3>
                <p>Pilih status untuk menyaring log.</p>
            </div>
            <nav class="bm-tabs" aria-label="Filter status konsultasi">
            @foreach ($tabs as $key => $label)
                <a href="{{ route('dosen.konsultasi.index', ['status' => $key, 'q' => $q ?: null]) }}"
                   class="bm-tab {{ $status === $key ? 'active' : '' }}"
                   @if ($status === $key) aria-current="page" @endif>
                    {{ $label }}<span class="bm-tab-count">{{ $counts[$key] ?? 0 }}</span>
                </a>
            @endforeach
            </nav>
        </div>

        <form class="dosen-request-search" method="GET" action="{{ route('dosen.konsultasi.index') }}">
            <input type="hidden" name="status" value="{{ $status }}">
            <label class="dosen-request-search-label" for="q">Cari log konsultasi</label>
            <div class="dosen-request-search-row">
                <div class="bm-search">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    <input id="q" name="q" type="search" value="{{ $q }}" placeholder="Mahasiswa, topik, atau isi log">
                </div>
                <button class="bm-btn bm-btn-primary" type="submit">Cari</button>
                @if ($q !== '')
                    <a class="bm-link dosen-request-clear" href="{{ route('dosen.konsultasi.index', ['status' => $status]) }}">Hapus</a>
                @endif
            </div>
        </form>
    </section>

    <div class="dosen-request-list-heading">
        <div>
            <p class="dosen-request-eyebrow">Daftar konsultasi</p>
            <p class="bm-meta dosen-result-count">{{ $items->count() }} log pada status {{ strtolower($tabs[$status] ?? $status) }}.</p>
        </div>
        <span class="dosen-request-list-total">{{ $items->count() }} ditampilkan</span>
    </div>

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
                        <td data-label="Log konsultasi">
                            <div class="dosen-request-record">
                                <span class="dosen-request-code">{{ $item->kode }}</span>
                                <span class="strong">{{ Str::limit($item->bimbingan->topik_judul, 42) }}</span>
                            </div>
                            <span class="sub dosen-request-excerpt">{{ Str::limit($item->pertanyaan, 92) }}</span>
                        </td>
                        <td data-label="Mahasiswa / tim">
                            <div class="dosen-request-person">
                                <span class="dosen-request-person-name">{{ $item->mahasiswa->name }}</span>
                                <span class="dosen-request-person-detail">Tim · {{ $item->bimbingan->nama_tim }}</span>
                            </div>
                        </td>
                        <td data-label="Diterima"><time datetime="{{ $item->created_at?->toIso8601String() }}">{{ Bimbingan::formatWaktu($item->created_at) }}</time></td>
                        <td data-label="Status">@include('bimbingan._status', ['status' => $item->status])</td>
                        <td data-label="Aksi">
                            <a class="bm-link dosen-request-action" href="{{ route('dosen.konsultasi.show', $item) }}">
                                {{ $item->status === 'menunggu' ? 'Tinjau log' : 'Lihat keputusan' }} <span aria-hidden="true">→</span>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="empty">
                        <div class="dosen-request-empty-state">
                            <span class="dosen-request-empty-icon" aria-hidden="true">✓</span>
                            <strong>{{ $q !== '' ? 'Log konsultasi tidak ditemukan' : 'Belum ada log di sini' }}</strong>
                            <span>{{ $q !== '' ? 'Coba kata kunci lain atau hapus pencarian.' : 'Log konsultasi dengan status ini akan tampil di sini.' }}</span>
                            @if ($q !== '')
                                <a class="bm-link" href="{{ route('dosen.konsultasi.index', ['status' => $status]) }}">Hapus pencarian</a>
                            @endif
                        </div>
                    </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
