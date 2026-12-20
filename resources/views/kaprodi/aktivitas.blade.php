@extends('layouts.kaprodi')

@section('title', 'Aktivitas Dosen')
@section('page_title', 'Aktivitas Dosen')

@push('styles')
    @include('partials.dasbor-styles')
    @include('partials.kaprodi-aktivitas-styles')
@endpush

@section('content')
<div class="dsh-page kaprodi-activity-page">
    <section class="ka-hero" aria-labelledby="aktivitas-dosen-title">
        <div class="ka-hero-copy">
            <p class="ka-hero-eyebrow">Pemantauan program studi</p>
            <h2 id="aktivitas-dosen-title">Aktivitas dosen</h2>
            <p class="ka-hero-description">Pantau konsultasi, bimbingan, waktu tanggapan, dan kelengkapan keahlian dosen dalam satu periode.</p>
            <div class="ka-hero-meta">
                <span>Periode {{ $periodeLabel }}</span>
                <span>Aktivitas konsultasi dan bimbingan</span>
            </div>
        </div>
        <div class="ka-hero-aside" aria-label="Cakupan dosen">
            <span class="ka-hero-aside-label">Dosen dipantau</span>
            <strong class="ka-hero-aside-value">{{ $ringkasan->count() }} dosen</strong>
            <span class="ka-hero-aside-note">Mengikuti filter yang dipilih</span>
        </div>
    </section>

    <section class="ka-filter-panel" aria-labelledby="aktivitas-filter-title">
        <div>
            <h3 class="ka-filter-heading" id="aktivitas-filter-title">Atur cakupan aktivitas</h3>
            <p class="ka-filter-description">Pilih periode dan dosen untuk memperbarui ringkasan.</p>
        </div>
        <div>
            @include('kaprodi._filter', ['rute' => 'kaprodi.aktivitas.index'])
        </div>
    </section>

    <section aria-label="Ringkasan aktivitas dosen">
        @include('kaprodi._stats')
    </section>

    <section class="dsh-card" aria-labelledby="ringkasan-dosen-title">
        <div class="ka-panel-heading">
            <div>
                <h3 id="ringkasan-dosen-title">Ringkasan per dosen</h3>
                <p>Bandingkan jumlah aktivitas dan kelengkapan profil pada periode terpilih.</p>
            </div>
            <span class="ka-count-pill">{{ $ringkasan->count() }} dosen</span>
        </div>

        <div class="ka-table-wrap">
            <table class="ka-table">
                <thead>
                    <tr>
                        <th>Dosen</th>
                        <th>Konsultasi</th>
                        <th>Bimbingan</th>
                        <th>Waktu tanggapan</th>
                        <th>Keahlian</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($ringkasan as $baris)
                        <tr>
                            <td data-label="Dosen">
                                <span class="ka-dosen-name">{{ $baris['nama'] }}</span>
                                <span class="ka-dosen-program">{{ $baris['dosen']->program_studi ?: 'Program studi belum diatur' }}</span>
                            </td>
                            <td data-label="Konsultasi">
                                <span class="ka-metric"><strong>{{ $baris['m']['konsultasi_ditanggapi'] }}</strong> ditanggapi</span>
                            </td>
                            <td data-label="Bimbingan">
                                <span class="ka-metric"><strong>{{ $baris['m']['bimbingan_diproses'] }}</strong> diproses</span>
                                @if ($baris['m']['bimbingan_otomatis'] > 0)
                                    <span class="ka-cell-note">{{ $baris['m']['bimbingan_otomatis'] }} tidak direspons otomatis</span>
                                @endif
                            </td>
                            <td data-label="Waktu tanggapan">
                                <span class="ka-metric"><strong>{{ $baris['durasi'] }}</strong></span>
                                <span class="ka-cell-note">Rata-rata permintaan</span>
                            </td>
                            <td data-label="Keahlian">
                                <span class="ka-tag-status {{ $baris['m']['tag'] > 0 ? 'is-complete' : 'is-missing' }}">{{ $baris['keahlian'] }}</span>
                            </td>
                            <td class="ka-action-cell" data-label="Aksi">
                                <a class="ka-action-link" href="{{ route('kaprodi.aktivitas.show', ['dosen' => $baris['dosen'], 'periode' => $periodeKey]) }}">
                                    Lihat aktivitas <span aria-hidden="true">→</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="ka-empty-state">Belum ada dosen yang dapat ditampilkan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    @if (count($stat['belum_lengkap']) > 0)
        <div class="dsh-alert warn ka-alert" role="status">
            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="12"/><line x1="12" x2="12.01" y1="16" y2="16"/></svg>
            <div>
                <strong>{{ count($stat['belum_lengkap']) }} profil keahlian belum lengkap</strong>
                <p>{{ implode(', ', $stat['belum_lengkap']) }} belum mengisi tag keahlian. Kelengkapan membantu mahasiswa menemukan pendamping yang sesuai.</p>
            </div>
        </div>
    @endif

    <section class="dsh-card ka-guide-card" aria-labelledby="cara-baca-title">
        <span class="ka-guide-icon" aria-hidden="true">i</span>
        <div>
            <h3 id="cara-baca-title">Cara membaca aktivitas</h3>
            <p>Konsultasi dihitung saat dosen memberi tanggapan. Bimbingan dihitung saat dosen memberi keputusan, dan waktu tanggapan menunjukkan rata-rata jeda dari pengajuan sampai respons pertama.</p>
            <p>Angka menunjukkan aktivitas pada periode terpilih, bukan penilaian atau peringkat dosen. Penolakan otomatis karena tidak direspons ditampilkan terpisah.</p>
        </div>
    </section>

    <div class="dsh-alert info ka-alert" role="note">
        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="16" y2="12"/><line x1="12" x2="12.01" y1="8" y2="8"/></svg>
        <div>
            <strong>Akses permintaan dosen</strong>
            <p>Gunakan menu Permintaan Konsultasi atau Permintaan Bimbingan di samping untuk membuka dan meninjau permintaan.</p>
        </div>
    </div>
</div>
@endsection
