@extends(auth()->user()?->role === 'kaprodi' ? 'layouts.kaprodi' : 'layouts.dosen')
@use('App\Models\Bimbingan')
@use('Illuminate\Support\Str')

@section('title', 'Permintaan Bimbingan')
@section('page_title', 'Permintaan Bimbingan')

@php
    $tabs = ['menunggu' => 'Menunggu', 'disetujui' => 'Disetujui', 'selesai' => 'Selesai', 'ditolak' => 'Ditolak'];
@endphp

@section('content')
<div class="bm-page dosen-request-page">
    @include('bimbingan._errors')

    <header class="dosen-request-heading">
        <div class="dosen-request-heading-copy">
            <p class="dosen-request-eyebrow">Ruang pendampingan</p>
            <h2>Permintaan bimbingan formal</h2>
            <p>Tinjau topik, anggota tim, dan kebutuhan pendampingan sebelum memberi keputusan.</p>
        </div>
        <div class="dosen-request-summary" aria-label="Ringkasan permintaan bimbingan">
            <div><span>Total pengajuan</span><strong>{{ collect($counts)->sum() }}</strong></div>
            <div><span>Menunggu keputusan</span><strong>{{ $counts['menunggu'] ?? 0 }}</strong></div>
        </div>
    </header>

    <section class="dosen-request-controls" aria-label="Filter dan pencarian pengajuan">
        <div class="dosen-request-filter">
            <div class="dosen-request-controls-heading">
                <h3>Status pengajuan</h3>
                <p>Pilih status untuk menyaring daftar.</p>
            </div>
            <nav class="bm-tabs" aria-label="Filter status bimbingan">
            @foreach ($tabs as $key => $label)
                <a href="{{ route('dosen.bimbingan.index', ['status' => $key, 'q' => $q ?: null]) }}"
                   class="bm-tab {{ $status === $key ? 'active' : '' }}"
                   @if ($status === $key) aria-current="page" @endif>
                    {{ $label }}<span class="bm-tab-count">{{ $counts[$key] ?? 0 }}</span>
                </a>
            @endforeach
            </nav>
        </div>

        <form class="dosen-request-search" method="GET" action="{{ route('dosen.bimbingan.index') }}">
            <input type="hidden" name="status" value="{{ $status }}">
            <label class="dosen-request-search-label" for="q">Cari pengajuan</label>
            <div class="dosen-request-search-row">
                <div class="bm-search">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    <input id="q" name="q" type="search" value="{{ $q }}" placeholder="Tim, topik, atau lomba">
                </div>
                <button class="bm-btn bm-btn-primary" type="submit">Cari</button>
                @if ($q !== '')
                    <a class="bm-link dosen-request-clear" href="{{ route('dosen.bimbingan.index', ['status' => $status]) }}">Hapus</a>
                @endif
            </div>
        </form>
    </section>

    <div class="dosen-request-list-heading">
        <div>
            <p class="dosen-request-eyebrow">Daftar pengajuan</p>
            <p class="bm-meta dosen-result-count">{{ $items->count() }} permintaan pada status {{ strtolower($tabs[$status] ?? $status) }}.</p>
        </div>
        <span class="dosen-request-list-total">{{ $items->count() }} ditampilkan</span>
    </div>

    <div class="bm-table-wrap">
        <table class="bm-table">
            <thead>
                <tr>
                    <th>Topik / lomba</th>
                    <th>Tim / ketua</th>
                    <th>Diterima</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    <tr class="{{ $pilih && $pilih->bimbingan_id === $item->bimbingan_id ? 'selected' : '' }}">
                        <td data-label="Topik / lomba">
                            <div class="dosen-request-record">
                                <span class="dosen-request-code">{{ $item->kode }}</span>
                                <span class="strong">{{ Str::limit($item->topik_judul, 42) }}</span>
                            </div>
                        </td>
                        <td data-label="Tim / ketua">
                            <div class="dosen-request-person">
                                <span class="dosen-request-person-name">{{ $item->nama_tim }}</span>
                                <span class="dosen-request-person-detail">Ketua · {{ $item->mahasiswa->name }}</span>
                            </div>
                        </td>
                        <td data-label="Diterima"><time datetime="{{ $item->created_at?->toIso8601String() }}">{{ Bimbingan::formatWaktu($item->created_at) }}</time></td>
                        <td data-label="Status">
                            @include('bimbingan._status', ['status' => $item->status])
                            @if ($item->status === 'menunggu')
                                <span class="sub">Batas {{ Bimbingan::formatWaktu($item->batas_respons_at, true) }}</span>
                            @elseif ($item->ditolak_otomatis)
                                <span class="sub">otomatis</span>
                            @endif
                        </td>
                        <td data-label="Aksi">
                            <a class="bm-link dosen-request-action" href="{{ route('dosen.bimbingan.index', ['status' => $status, 'q' => $q ?: null, 'pilih' => $item->bimbingan_id]) }}">Tinjau detail <span aria-hidden="true">→</span></a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="empty">
                        <div class="dosen-request-empty-state">
                            <span class="dosen-request-empty-icon" aria-hidden="true">✓</span>
                            <strong>{{ $q !== '' ? 'Pengajuan tidak ditemukan' : 'Belum ada pengajuan di sini' }}</strong>
                            <span>{{ $q !== '' ? 'Coba kata kunci lain atau hapus pencarian.' : 'Pengajuan bimbingan dengan status ini akan tampil di sini.' }}</span>
                            @if ($q !== '')
                                <a class="bm-link" href="{{ route('dosen.bimbingan.index', ['status' => $status]) }}">Hapus pencarian</a>
                            @endif
                        </div>
                    </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($pilih)
        <section class="bm-card dosen-request-selected">
            <h3>Ringkasan terpilih · {{ $pilih->kode }}</h3>
            <p style="margin:0 0 12px">@include('bimbingan._status', ['status' => $pilih->status])</p>
            <p class="bm-title">{{ $pilih->topik_judul }}</p>
            <p class="bm-text" style="margin-bottom:6px">
                @if ($pilih->lomba_judul){{ $pilih->lomba_judul }} · @endif{{ $pilih->nama_tim }} · {{ $pilih->anggota_jumlah }} anggota
            </p>
            <p class="bm-text" style="color:var(--muted)">Kebutuhan: {{ Str::limit($pilih->ringkasan_kebutuhan, 160) }}</p>
            <a href="{{ route('dosen.bimbingan.show', $pilih) }}" class="bm-btn bm-btn-primary">
                {{ $pilih->status === 'menunggu' ? 'Buka detail & putuskan' : 'Buka detail' }}
            </a>
        </section>
    @endif
</div>
@endsection
