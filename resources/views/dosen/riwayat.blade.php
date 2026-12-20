@extends(auth()->user()?->role === 'kaprodi' ? 'layouts.kaprodi' : 'layouts.dosen')
@use('App\Models\Bimbingan')
@use('Illuminate\Support\Carbon')
@use('Illuminate\Support\Str')

@section('title', 'Riwayat')
@section('page_title', 'Riwayat')

@php
    $jenisFilter = [
        'semua' => 'Semua',
        'konsultasi' => 'Konsultasi',
        'bimbingan' => 'Bimbingan',
    ];
@endphp

@section('content')
<div class="bm-page dosen-history-page">
    <header class="dosen-request-heading" aria-labelledby="history-page-title">
        <div class="dosen-request-heading-copy">
            <p class="dosen-request-eyebrow">Arsip pendampingan</p>
            <h2 id="history-page-title">Riwayat pendampingan</h2>
            <p>Temukan kembali keputusan dan arahan yang telah diberikan kepada mahasiswa.</p>
        </div>
        <div class="dosen-request-summary" aria-label="Ringkasan riwayat">
            <div><span>Catatan ditemukan</span><strong>{{ $items->total() }}</strong></div>
            <div><span>Jenis tampilan</span><strong class="history-summary-kind">{{ $jenisFilter[$jenis] ?? 'Semua' }}</strong></div>
        </div>
    </header>

    <section class="dosen-history-controls" aria-label="Filter riwayat pendampingan">
        <div class="dosen-request-filter">
            <div class="dosen-request-controls-heading">
                <h3>Jenis pendampingan</h3>
                <p>Pilih catatan yang ingin ditampilkan.</p>
            </div>
            <nav class="bm-tabs" aria-label="Filter jenis permintaan">
                @foreach ($jenisFilter as $key => $label)
                    <a
                        href="{{ route('dosen.riwayat', ['jenis' => $key, 'periode' => $periode ?: null]) }}"
                        class="bm-tab {{ $jenis === $key ? 'active' : '' }}"
                        @if ($jenis === $key) aria-current="page" @endif
                    >{{ $label }}</a>
                @endforeach
            </nav>
        </div>

        <form class="dosen-history-period" method="GET" action="{{ route('dosen.riwayat') }}">
            <input type="hidden" name="jenis" value="{{ $jenis }}">
            <div class="history-period-field">
                <label for="periode">Saring menurut bulan</label>
                <input class="bm-input" type="month" id="periode" name="periode" value="{{ $periode }}">
            </div>
            <button class="bm-btn bm-btn-primary" type="submit">Terapkan</button>
            @if ($periode !== '')
                <a class="bm-link history-clear-filter" href="{{ route('dosen.riwayat', ['jenis' => $jenis]) }}">Hapus filter</a>
            @endif
        </form>
    </section>

    <div class="dosen-request-list-heading">
        <div>
            <p class="dosen-request-eyebrow">Catatan aktivitas</p>
            <p class="bm-meta dosen-result-count">{{ $items->total() }} catatan{{ $periode ? ' pada '.$periode : '' }}.</p>
        </div>
        <span class="dosen-request-list-total">{{ $items->count() }} di halaman ini</span>
    </div>

    <div class="bm-table-wrap history-table-wrap">
        <table class="bm-table history-table">
            <thead>
                <tr>
                    <th>Permintaan</th>
                    <th>Mahasiswa / tim</th>
                    <th>Waktu respons</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    <tr class="{{ $pilih && $pilih->kode === $item->kode ? 'selected' : '' }}">
                        <td data-label="Permintaan">
                            <div class="history-record-type">
                                <span class="dosen-request-code">{{ $item->kode }}</span>
                                <span class="history-kind-pill {{ $item->jenis }}">{{ $item->jenis === 'konsultasi' ? 'Konsultasi' : 'Bimbingan' }}</span>
                            </div>
                            <span class="strong history-record-title">{{ Str::limit($item->permintaan, 72) }}</span>
                        </td>
                        <td data-label="Mahasiswa / tim">
                            <div class="dosen-request-person">
                                <span class="dosen-request-person-name">{{ $item->jenis === 'bimbingan' ? $item->nama_tim : $item->mahasiswa }}</span>
                                <span class="dosen-request-person-detail">{{ $item->jenis === 'bimbingan' ? 'Ketua · '.$item->mahasiswa : 'Anggota tim · '.$item->nama_tim }}</span>
                            </div>
                        </td>
                        <td data-label="Waktu respons"><time datetime="{{ Carbon::parse($item->selesai)->toIso8601String() }}">{{ Bimbingan::formatWaktu(Carbon::parse($item->selesai)) }}</time></td>
                        <td data-label="Status">@include('bimbingan._status', ['status' => $item->status])</td>
                        <td data-label="Aksi">
                            <a
                                class="bm-link dosen-request-action"
                                href="{{ route('dosen.riwayat', [
                                    'jenis' => $jenis,
                                    'periode' => $periode ?: null,
                                    'pilih' => $item->jenis.':'.$item->id,
                                    'page' => $items->currentPage(),
                                ]) }}"
                            >
                                @if ($item->status === 'ditolak')
                                    Lihat alasan
                                @elseif ($item->jenis === 'konsultasi')
                                    Lihat tanggapan
                                @else
                                    Lihat keputusan
                                @endif
                                <span aria-hidden="true">→</span>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="empty">
                            <div class="dosen-request-empty-state">
                                <span class="dosen-request-empty-icon" aria-hidden="true">↺</span>
                                <strong>{{ $jenis !== 'semua' || $periode !== '' ? 'Tidak ada catatan pada filter ini' : 'Belum ada riwayat pendampingan' }}</strong>
                                <span>{{ $jenis !== 'semua' || $periode !== '' ? 'Coba pilih jenis pendampingan atau bulan yang berbeda.' : 'Keputusan dan tanggapan yang sudah diberikan akan tersimpan di sini.' }}</span>
                                @if ($jenis !== 'semua' || $periode !== '')
                                    <a class="bm-link" href="{{ route('dosen.riwayat') }}">Hapus semua filter</a>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="history-pagination">
        <p>
            Menampilkan {{ $items->firstItem() ?? 0 }}–{{ $items->lastItem() ?? 0 }}
            dari {{ $items->total() }} catatan
        </p>
        @include('partials.pager', ['paginator' => $items])
    </div>

    @if ($pilih)
        <section class="bm-card history-selection" aria-labelledby="history-selection-title">
            <div class="history-selection-heading">
                <div>
                    <p class="dosen-request-eyebrow">Rincian riwayat</p>
                    <h3 id="history-selection-title">
                        {{ $pilih->jenis === 'bimbingan' ? 'Keputusan bimbingan' : 'Tanggapan konsultasi' }}
                        <span class="dosen-request-code">{{ $pilih->kode }}</span>
                    </h3>
                </div>
                <div class="history-selection-status">
                    @include('bimbingan._status', ['status' => $pilih->status])
                    <time datetime="{{ Carbon::parse($pilih->selesai)->toIso8601String() }}">{{ Bimbingan::formatWaktu(Carbon::parse($pilih->selesai)) }}</time>
                </div>
            </div>
            <p class="bm-text history-selection-request">{{ Str::limit($pilih->permintaan, 150) }}</p>
            <div class="history-selection-note">
                <strong>{{ $pilih->status === 'ditolak' ? 'Alasan atau catatan perbaikan' : 'Arahan dan catatan dosen' }}</strong>
                <p class="bm-text history-note">{{ $pilih->catatan }}</p>
            </div>
            <p class="bm-meta">Tanggapan dan keputusan ini juga tercatat pada riwayat mahasiswa.</p>
        </section>
    @endif
</div>
@endsection
