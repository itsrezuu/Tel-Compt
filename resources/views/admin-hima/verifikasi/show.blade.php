@extends('layouts.admin-hima')

@section('title', 'Tinjau ' . $pengajuan->nomor_pengajuan)
@section('page_title', 'Verifikasi & Arsip')

@section('content')
<header class="rv-head">
    <div>
        <h2>Tinjau prestasi &amp; arsip {{ $pengajuan->nomor_pengajuan }}</h2>
        <p>{{ $pengajuan->mahasiswa?->name }} · {{ $pengajuan->peserta_tim }} · Dikirim {{ $pengajuan->created_at->locale('id')->translatedFormat('d M Y') }}</p>
    </div>
    <a href="{{ route('admin.verifikasi.index') }}">← Kembali ke daftar</a>
</header>

<span class="rv-status {{ in_array($pengajuan->status, ['disetujui', 'selesai'], true) ? 'success' : ($pengajuan->status === 'ditolak' ? 'rejected' : 'waiting') }}">
    {{ $pengajuan->status === 'menunggu_verifikasi' ? 'Menunggu Verifikasi' : $pengajuan->status_label }}
    @if ($pengajuan->status_arsip === 'menunggu')
        · Arsip menunggu
    @endif
</span>

<div class="rv-grid">
    <section class="rv-card">
        <h3>Prestasi &amp; bukti</h3>
        <h4>{{ $pengajuan->prestasi_hasil }}</h4>
        <p>{{ $pengajuan->lomba }}</p>
        <p>{{ $pengajuan->tanggal_pencapaian->locale('id')->translatedFormat('d M Y') }} · {{ $pengajuan->peserta_tim }}</p>

        <div class="rv-document-group">
            <strong>Sertifikat</strong>
            <a class="rv-file" href="{{ route('admin.verifikasi.berkas', [$pengajuan, 'bukti-pendukung']) }}">
                <span>Lihat bukti pendukung</span><strong>Unduh berkas privat →</strong>
            </a>
        </div>
        <div class="rv-document-group">
            <strong>Keluaran lomba</strong>
            <a class="rv-file" href="{{ route('admin.verifikasi.berkas', [$pengajuan, 'keluaran-lomba']) }}">
                <span>Lihat keluaran lomba</span><strong>Unduh berkas privat →</strong>
            </a>
        </div>
    </section>

    <section class="rv-card">
        <h3>Moderasi pengalaman</h3>
        <h4>{{ $pengajuan->judul_arsip }}</h4>
        <p>{{ $pengajuan->pengalaman_proses }}</p>
        @if ($pengajuan->pembelajaran_saran)
            <p><strong>Pembelajaran:</strong> {{ $pengajuan->pembelajaran_saran }}</p>
        @endif

        <div class="rv-document-group">
            <strong>Arsip pendukung</strong>
            @if ($pengajuan->dokumen_pengalaman_path)
                <a class="rv-file" href="{{ route('admin.verifikasi.berkas', [$pengajuan, 'dokumen-pengalaman']) }}">
                    <span>Lihat arsip pengalaman</span><strong>Unduh berkas privat →</strong>
                </a>
            @else
                <p class="rv-muted">Tidak ada dokumen tambahan.</p>
            @endif
        </div>
    </section>
</div>

<form method="POST" action="{{ route('admin.verifikasi.setujui', $pengajuan) }}">
    @csrf
    @method('PATCH')

    <section class="rv-card rv-decision-card">
        <div class="rv-section-heading">
            <div>
                <h3>Keputusan verifikasi &amp; publikasi</h3>
                <p>Centang pemeriksaan yang sudah selesai sebelum menyetujui pengajuan.</p>
            </div>
        </div>

        <label class="rv-check">
            <input type="checkbox" name="bukti_sesuai" value="1" required @checked(old('bukti_sesuai', $pengajuan->bukti_sesuai))>
            <span>Bukti sesuai nama, lomba dan hasil</span>
        </label>
        @error('bukti_sesuai')<span class="rv-error">{{ $message }}</span>@enderror

        <label class="rv-check">
            <input type="checkbox" name="keluaran_lomba_tersedia" value="1" required @checked(old('keluaran_lomba_tersedia', $pengajuan->keluaran_lomba_tersedia))>
            <span>Keluaran lomba tersedia</span>
        </label>
        @error('keluaran_lomba_tersedia')<span class="rv-error">{{ $message }}</span>@enderror

        <label class="rv-check">
            <input type="checkbox" name="pengalaman_layak" value="1" @checked(old('pengalaman_layak', $pengajuan->pengalaman_layak))>
            <span>Pengalaman relevan dan tanpa data pribadi peserta</span>
        </label>

        <div class="rv-field">
            <label for="catatan_keputusan">Catatan keputusan / alasan penolakan</label>
            <textarea id="catatan_keputusan" name="catatan_keputusan" maxlength="2000">{{ old('catatan_keputusan', $pengajuan->catatan_keputusan) }}</textarea>
            @error('catatan_keputusan')<span class="rv-error">{{ $message }}</span>@enderror
        </div>

        <label class="rv-check">
            <input type="checkbox" name="publikasikan_prestasi" value="1" @checked(old('publikasikan_prestasi', $pengajuan->publikasikan_prestasi)) @disabled(!$pengajuan->persetujuan_publikasi || $pengajuan->status !== 'menunggu_verifikasi')>
            <span>Publikasikan prestasi di Galeri Prestasi
                @unless ($pengajuan->persetujuan_publikasi)<small>(belum disetujui mahasiswa)</small>@endunless
            </span>
        </label>

        <label class="rv-check">
            <input type="checkbox" name="publikasikan_arsip" value="1" @checked(old('publikasikan_arsip', $pengajuan->publikasikan_arsip)) @disabled(!$pengajuan->persetujuan_publikasi)>
            <span>Publikasikan pengalaman di Basis Pengetahuan
                @unless ($pengajuan->persetujuan_publikasi)<small>(belum disetujui mahasiswa)</small>@endunless
            </span>
        </label>

        <div class="rv-actions">
            <button type="submit">Setujui &amp; publikasikan</button>
            <button class="danger" type="submit" formaction="{{ route('admin.verifikasi.tolak', $pengajuan) }}" formnovalidate>
                Tolak {{ $pengajuan->status === 'disetujui' ? 'arsip' : 'pengajuan' }}
            </button>
        </div>
    </section>
</form>
@endsection
