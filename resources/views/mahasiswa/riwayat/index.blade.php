@extends('layouts.mahasiswa')

@section('title', 'Riwayat Aktivitas')
@section('page_title', 'Riwayat Aktivitas')

@section('content')

<style>
    .history-page {
        width: 100%;
    }

    .history-summary {
        display: flex;
        gap: 12px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }

    .history-summary-card {
        background: #fff;
        border: 1px solid var(--line);
        border-radius: 12px;
        padding: 16px 20px;
        flex: 1;
        min-width: 180px;
    }

    .history-summary-card span {
        display: block;
        color: var(--muted);
        font-size: 14px;
        margin-bottom: 6px;
    }

    .history-summary-card strong {
        font-size: 24px;
        color: var(--ink);
    }

    .history-list {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .history-item {
        display: flex;
        gap: 16px;
        padding: 18px;
        background: #fff;
        border: 1px solid var(--line);
        border-radius: 12px;
    }

    .history-icon {
        width: 42px;
        height: 42px;
        min-width: 42px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        background: #f0efff;
        color: var(--primary);
    }

    .history-icon svg {
        width: 19px;
        height: 19px;
        fill: none;
        stroke: currentColor;
        stroke-width: 1.8;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .history-detail {
        flex: 1;
        min-width: 0;
    }

    .history-top {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 6px;
    }

    .history-type {
        color: var(--muted);
        font-size: 13px;
        font-weight: 600;
    }

    .history-date {
        color: var(--muted);
        font-size: 13px;
    }

    .history-title {
        font-size: 16px;
        font-weight: 700;
        color: var(--ink);
        margin: 0 0 6px;
    }

    .history-description {
        color: var(--muted);
        font-size: 14px;
        margin: 0 0 12px;
        overflow-wrap: anywhere;
    }

    .history-bottom {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .history-status {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        background: #f0efff;
        color: #5144bc;
        font-size: 13px;
        font-weight: 600;
    }

    .history-link {
        color: var(--primary);
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
    }

    .history-link:hover {
        text-decoration: underline;
    }

    .history-empty {
        text-align: center;
        padding: 48px 20px;
        background: #fff;
        border: 1px dashed var(--line);
        border-radius: 12px;
    }

    .history-empty h3 {
        color: var(--ink);
        margin-bottom: 8px;
    }

    .history-empty p {
        color: var(--muted);
        margin: 0;
    }

    @media (max-width: 600px) {
        .history-item {
            padding: 14px;
        }

        .history-summary-card {
            min-width: 130px;
        }
    }
</style>

<div class="history-page">

    <x-mahasiswa.page-hero
        kicker="Jejak aktivitas"
        title="Riwayat Aktivitas"
        description="Pantau seluruh aktivitasmu di Tel-Compt dalam satu halaman."
    />

    <div class="history-summary">
        <div class="history-summary-card">
            <span>Total Aktivitas</span>
            <strong>{{ $aktivitas->count() }}</strong>
        </div>

        <div class="history-summary-card">
            <span>Aktivitas Terbaru</span>
            <strong>
                {{ $aktivitas->isNotEmpty() ? $aktivitas->first()['tanggal']->format('d/m/Y') : '-' }}
            </strong>
        </div>
    </div>

    @if ($aktivitas->isEmpty())

        <div class="history-empty">
            <h3>Belum Ada Aktivitas</h3>
            <p>
                Aktivitasmu akan muncul di sini setelah kamu menggunakan
                fitur Tel-Compt.
            </p>
        </div>

    @else

        <div class="history-list">

            @foreach ($aktivitas as $item)

                <article class="history-item">

                    <div class="history-icon">
                        @switch($item['jenis'])
                            @case('Bookmark Lomba')
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 3h12a2 2 0 0 1 2 2v16l-8-4-8 4V5a2 2 0 0 1 2-2Z"/></svg>
                                @break
                            @case('Usulan Lomba')
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/><path d="M14 2v6h6M12 18v-6M9 15h6"/></svg>
                                @break
                            @case('Pengajuan Prestasi')
                                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/></svg>
                                @break
                            @case('Bimbingan')
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                                @break
                            @case('Konsultasi')
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2Z"/></svg>
                                @break
                            @default
                                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="3"/></svg>
                        @endswitch
                    </div>

                    <div class="history-detail">

                        <div class="history-top">
                            <span class="history-type">
                                {{ $item['jenis'] }}
                            </span>

                            <span class="history-date">
                                {{ $item['tanggal']->format('d M Y, H:i') }}
                            </span>
                        </div>

                        <h3 class="history-title">
                            {{ $item['judul'] }}
                        </h3>

                        <p class="history-description">
                            {{ $item['deskripsi'] }}
                        </p>

                        <div class="history-bottom">
                            <span class="history-status">
                                {{ $item['status'] }}
                            </span>

                            @if (!empty($item['url']))
                                <a href="{{ $item['url'] }}" class="history-link">
                                    Lihat Detail →
                                </a>
                            @endif
                        </div>

                    </div>

                </article>

            @endforeach

        </div>

    @endif

</div>

@endsection
