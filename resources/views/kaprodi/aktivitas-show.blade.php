@extends('layouts.kaprodi')
@use('App\Models\Bimbingan')
@use('App\Support\LecturerProfilePhoto')

@section('title', 'Detail Aktivitas')
@section('page_title', 'Detail Aktivitas')

@push('styles')
    @include('partials.dasbor-styles')
    @include('partials.kaprodi-aktivitas-styles')
@endpush

@php
    $inisial = collect(explode(' ', $nama))->filter()->take(2)->map(fn ($k) => mb_strtoupper(mb_substr($k, 0, 1)))->implode('');
    $maksMinggu = max(1, collect($mingguan)->max('jumlah'));
    $photoUrl = LecturerProfilePhoto::urlFor($dosen);
@endphp

@section('content')
<div class="dsh-page kaprodi-activity-page">
    <section class="ka-hero ka-detail-hero" aria-labelledby="detail-aktivitas-title">
        <div class="ka-hero-copy">
            <a class="ka-backlink" href="{{ route('kaprodi.aktivitas.index', ['periode' => $periodeKey]) }}">← Aktivitas Dosen</a>
            <p class="ka-hero-eyebrow">Pemantauan dosen</p>
            <h2 id="detail-aktivitas-title">Detail aktivitas</h2>
            <p class="ka-hero-description">Rangkuman konsultasi, bimbingan, dan waktu tanggapan dosen pada periode terpilih.</p>
            <div class="ka-hero-meta">
                <span>{{ $nama }}</span>
                <span>Periode {{ $periodeLabel }}</span>
            </div>
        </div>
        <div class="ka-hero-aside" aria-label="Kelengkapan keahlian dosen">
            <span class="ka-hero-aside-label">Tag keahlian</span>
            <strong class="ka-hero-aside-value">{{ $tags->count() }} bidang</strong>
            <span class="ka-hero-aside-note">Data hingga {{ Bimbingan::formatWaktu($dataHingga) }}</span>
        </div>
    </section>

    <section class="dsh-card" aria-label="Profil dosen">
        <div class="dsh-profile ka-detail-profile">
            <div class="dsh-avatar">
                @if ($photoUrl)
                    <img src="{{ $photoUrl }}" alt="Foto {{ $nama }}">
                @else
                    {{ $inisial }}
                @endif
            </div>
            <div class="ka-detail-profile-copy">
                <h3>{{ $dosen->name }}</h3>
                <p class="meta">Dosen · {{ $dosen->program_studi ?: 'Sistem Informasi' }}</p>
                @if ($dosen->deskripsi_keahlian)
                    <p class="meta">{{ \Illuminate\Support\Str::limit($dosen->deskripsi_keahlian, 140) }}</p>
                @endif

                @if ($tags->isNotEmpty())
                    <div class="dsh-tags">
                        @foreach ($tags as $tag)
                            <span class="dsh-tag">{{ $tag }}</span>
                        @endforeach
                    </div>
                    <p class="meta">
                        Keahlian lengkap · {{ $tags->count() }} tag
                        @if ($diperbarui) · Diperbarui {{ Bimbingan::formatWaktu($diperbarui) }} @endif
                    </p>
                @else
                    <p class="meta">Tag keahlian belum diisi.</p>
                @endif
            </div>
        </div>
    </section>

    <section aria-label="Ringkasan aktivitas {{ $nama }}">
        <div class="dsh-stats">
            <div class="dsh-stat">
                <div class="label">Konsultasi ditanggapi</div>
                <div class="value">{{ $m['konsultasi_ditanggapi'] }}</div>
                <div class="sub">{{ $m['konsultasi_menunggu'] }} masih menunggu</div>
            </div>
            <div class="dsh-stat">
                <div class="label">Bimbingan diproses</div>
                <div class="value">{{ $m['bimbingan_diproses'] }}</div>
                <div class="sub">
                    {{ $m['bimbingan_setuju'] }} setuju · {{ $m['bimbingan_tolak'] }} tolak
                    @if ($m['bimbingan_otomatis'] > 0) · {{ $m['bimbingan_otomatis'] }} tidak direspons @endif
                </div>
            </div>
            <div class="dsh-stat">
                <div class="label">Waktu tanggapan</div>
                <div class="value">{{ $durasi }}</div>
                <div class="sub">Rata-rata periode terpilih</div>
            </div>
            <div class="dsh-stat">
                <div class="label">Tag keahlian</div>
                <div class="value">{{ $m['tag'] > 0 ? 'Lengkap' : 'Belum diisi' }}</div>
                <div class="sub">{{ $m['tag'] }} bidang keahlian</div>
            </div>
        </div>
    </section>

    <section class="dsh-card" aria-labelledby="aktivitas-mingguan-title">
        <div class="ka-panel-heading">
            <div>
                <h3 id="aktivitas-mingguan-title">Aktivitas mingguan</h3>
                <p>Jumlah konsultasi dan bimbingan yang mendapat respons.</p>
            </div>
            <span class="ka-count-pill">{{ $periodeLabel }}</span>
        </div>
        <div class="ka-week-list">
            @foreach ($mingguan as $minggu)
                <div class="dsh-week">
                    <span>{{ $minggu['label'] }} · {{ $minggu['jumlah'] }} aktivitas diproses</span>
                    <div class="bar" role="img" aria-label="{{ $minggu['label'] }}: {{ $minggu['jumlah'] }} aktivitas diproses">
                        <span style="width: {{ number_format($minggu['jumlah'] / $maksMinggu * 100, 2, '.', '') }}%"></span>
                    </div>
                </div>
            @endforeach
        </div>
        <p class="hint">
            {{ $m['konsultasi_ditanggapi'] }} konsultasi ditanggapi + {{ $m['bimbingan_diproses'] }} bimbingan diproses
            · Data hingga {{ Bimbingan::formatWaktu($dataHingga) }}
        </p>
    </section>

    <section class="dsh-card" aria-labelledby="rincian-aktivitas-title">
        <div class="ka-panel-heading">
            <div>
                <h3 id="rincian-aktivitas-title">Rincian aktivitas</h3>
                <p>Permintaan pada periode {{ $periodeLabel }}, dengan aktivitas terbaru di bagian atas.</p>
            </div>
            <span class="ka-count-pill">{{ $rincian->count() }} aktivitas</span>
        </div>
        <div class="ka-table-wrap">
            <table class="ka-table">
                <thead>
                    <tr>
                        <th>Permintaan</th>
                        <th>Jenis</th>
                        <th>Waktu tanggapan</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rincian as $baris)
                        <tr>
                            <td data-label="Permintaan"><span class="ka-dosen-name">{{ $baris['judul'] }}</span></td>
                            <td data-label="Jenis">{{ $baris['jenis'] }}</td>
                            <td data-label="Waktu tanggapan">{{ $baris['waktu'] }}</td>
                            <td data-label="Status"><span class="dsh-badge {{ $baris['badge'] }}">{{ $baris['status'] }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="ka-empty-state">Belum ada aktivitas pada periode ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <div class="ka-detail-footer">
        <a class="dsh-btn" href="{{ route('kaprodi.aktivitas.index', ['periode' => $periodeKey]) }}">← Kembali ke aktivitas dosen</a>
    </div>
</div>
@endsection
