@extends('layouts.kaprodi')

@section('title', 'Dasbor')
@section('page_title', 'Dasbor')

@push('styles')
    @include('partials.kaprodi-dashboard-styles')
    @include('partials.dasbor-styles')
@endpush

@section('content')
<div class="dsh-page kaprodi-dashboard">
    <section class="kp-hero" aria-labelledby="kaprodi-dashboard-title">
        <div class="kp-hero-copy">
            <p class="kp-eyebrow">Ruang kendali program studi</p>
            <h2 id="kaprodi-dashboard-title">Pantau aktivitas dosen</h2>
            <p>Ringkasan aktivitas konsultasi dan bimbingan dosen dalam periode terpilih.</p>
            <div class="kp-hero-meta">
                <span>{{ now('Asia/Jakarta')->locale('id')->translatedFormat('l, d F Y') }}</span>
                <span class="kp-meta-divider" aria-hidden="true"></span>
                <span>Periode {{ $periodeLabel }}</span>
            </div>
        </div>
        <a class="kp-hero-action" href="{{ route('kaprodi.aktivitas.index', ['periode' => $periodeKey, 'dosen' => $dosenId]) }}">
            Lihat aktivitas dosen <span aria-hidden="true">→</span>
        </a>
    </section>

    <section class="kp-filter-panel" aria-labelledby="kaprodi-filter-title">
        <div class="kp-filter-copy">
            <p class="kp-section-eyebrow">Filter laporan</p>
            <h3 id="kaprodi-filter-title">Atur cakupan aktivitas</h3>
            <p>Pilih periode dan dosen untuk memperbarui angka serta grafik.</p>
        </div>
        <div class="kp-filter-controls">
            @include('kaprodi._filter', ['rute' => 'kaprodi.dashboard'])
        </div>
    </section>

    <section class="kp-stats-section" aria-labelledby="kaprodi-summary-title">
        <div class="kp-section-heading">
            <div>
                <p class="kp-section-eyebrow">Gambaran singkat</p>
                <h3 id="kaprodi-summary-title">Ringkasan keaktifan</h3>
            </div>
            <span class="kp-period-pill">{{ $periodeLabel }}</span>
        </div>
        @include('kaprodi._stats')
    </section>

    <section class="kp-chart-section" aria-labelledby="kaprodi-charts-title">
        <div class="kp-section-heading">
            <div>
                <p class="kp-section-eyebrow">Pola aktivitas</p>
                <h3 id="kaprodi-charts-title">Rincian dalam grafik</h3>
            </div>
        </div>

        <div class="kp-chart-grid">
            <article class="dsh-card kp-chart-card kp-chart-card-wide">
                <h3>Aktivitas per dosen</h3>
                <p class="desc">Dosen tanpa aktivitas pada periode ini tidak ditampilkan.</p>
                @include('partials.kaprodi-chart-grouped', [
                    'labels' => $grafik['perDosen']['labels'],
                    'series' => $grafik['perDosen']['series'],
                    'ariaLabel' => 'Grafik batang berkelompok jumlah konsultasi ditanggapi dan bimbingan diproses per dosen yang memiliki aktivitas',
                ])
            </article>

            <article class="dsh-card kp-chart-card">
                <h3>Kecepatan tanggapan dosen</h3>
                <p class="desc">Durasi respons diurutkan dari yang tercepat hingga terlama.</p>
                @include('partials.kaprodi-chart-response', [
                    'labels' => $grafik['waktu']['labels'],
                    'values' => $grafik['waktu']['values'],
                    'teks' => $grafik['waktu']['teks'],
                    'color' => '#4c40b3',
                    'ariaLabel' => 'Grafik batang rata-rata waktu tanggapan per dosen',
                ])
            </article>

            <article class="dsh-card kp-chart-card">
                <h3>Status bimbingan</h3>
                <p class="desc">Rangkuman status pengajuan pada periode terpilih.</p>
                @include('partials.kaprodi-chart-donut', [
                    'items' => collect($grafik['keputusan']['series'])->map(fn (array $series): array => [
                        'name' => $series['name'],
                        'color' => $series['color'],
                        'value' => array_sum($series['values']),
                    ])->all(),
                    'ariaLabel' => 'Diagram donat status pengajuan bimbingan pada periode terpilih',
                ])
            </article>

            <article class="dsh-card kp-chart-card kp-chart-card-wide">
                <h3>Aktivitas mingguan</h3>
                <p class="desc">Konsultasi dan bimbingan yang diproses setiap minggu pada {{ $periodeLabel }}.</p>
                @include('partials.chart-columns', [
                    'labels' => $grafik['mingguan']['labels'],
                    'series' => $grafik['mingguan']['series'],
                    'ariaLabel' => 'Grafik kolom aktivitas dosen yang diproses per minggu',
                ])
            </article>
        </div>
    </section>

    <section class="kp-reading-note" aria-labelledby="kaprodi-reading-title">
        <span class="kp-reading-icon" aria-hidden="true">i</span>
        <div class="kp-reading-copy">
            <p class="kp-section-eyebrow">Panduan</p>
            <h3 id="kaprodi-reading-title">Angka menunjukkan aktivitas, bukan peringkat</h3>
            <p>Konsultasi dihitung saat dosen memberi tanggapan. Bimbingan dihitung saat dosen memberi keputusan; pengajuan yang ditolak otomatis karena tidak direspons ditampilkan terpisah.</p>
        </div>
        <a href="{{ route('kaprodi.aktivitas.index', ['periode' => $periodeKey, 'dosen' => $dosenId]) }}" class="kp-reading-link">
            Buka rincian <span aria-hidden="true">→</span>
        </a>
    </section>
</div>
@endsection
