@use('App\Models\Bimbingan')
{{-- Template log bimbingan lomba. Halaman mandiri (tanpa layout aplikasi) agar bersih saat dicetak / disimpan PDF.
     Variabel: $item (Bimbingan + dosen, mahasiswa, lomba), $daftarLog (Konsultasi disetujui, urut lama ke baru), $dicetakPada --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Log Bimbingan {{ $item->kode }} - {{ $item->nama_tim }}</title>
    <style>
        @page { size: A4; margin: 18mm 16mm; }
        * { box-sizing: border-box; }
        body { margin: 0; background: #eef1f6; color: #111827; font-family: "Times New Roman", Times, serif; font-size: 12pt; line-height: 1.45; }
        .toolbar { position: sticky; top: 0; z-index: 5; display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; padding: 12px 20px; background: #1f2a7a; color: #fff; font-family: system-ui, sans-serif; font-size: 14px; }
        .toolbar a, .toolbar button { padding: 9px 16px; border-radius: 8px; border: 0; font: inherit; font-weight: 600; cursor: pointer; text-decoration: none; }
        .toolbar .btn-print { background: #2563eb; color: #fff; }
        .toolbar .btn-back { background: #fff; color: #1f2a7a; }
        .toolbar .actions { display: flex; gap: 8px; }
        .paper { width: 210mm; max-width: 100%; margin: 20px auto; padding: 18mm 16mm; background: #fff; box-shadow: 0 2px 12px rgba(15, 23, 42, .12); }
        .kop { text-align: center; border-bottom: 3px double #111827; padding-bottom: 10px; margin-bottom: 18px; }
        .kop .instansi { margin: 0; font-size: 11pt; letter-spacing: .5px; }
        .kop h1 { margin: 4px 0 2px; font-size: 16pt; letter-spacing: .5px; text-transform: uppercase; }
        .kop .kode { margin: 0; font-size: 10.5pt; }
        h2 { margin: 18px 0 6px; font-size: 12pt; text-transform: uppercase; letter-spacing: .3px; }
        table { width: 100%; border-collapse: collapse; }
        table.info td { padding: 2px 0; vertical-align: top; }
        table.info td.k { width: 36%; }
        table.info td.s { width: 3%; }
        table.log { margin-top: 6px; font-size: 11pt; }
        table.log th, table.log td { border: 1px solid #111827; padding: 6px 8px; vertical-align: top; }
        table.log th { background: #f1f3f7; text-align: center; }
        table.log td.c { text-align: center; white-space: nowrap; }
        table.log tr { page-break-inside: avoid; }
        .teks { white-space: pre-line; overflow-wrap: anywhere; margin: 0; }
        .ttd { margin-top: 28px; display: grid; grid-template-columns: 1fr 1fr; gap: 24px; page-break-inside: avoid; }
        .ttd .kotak { text-align: center; }
        .ttd .ruang { height: 70px; }
        .ttd .nama { font-weight: 700; text-decoration: underline; }
        .catatan { margin-top: 22px; font-size: 10pt; color: #374151; }
        @media print {
            body { background: #fff; }
            .toolbar { display: none; }
            .paper { width: auto; margin: 0; padding: 0; box-shadow: none; }
        }
        @media (max-width: 700px) { .paper { padding: 14px; } }
    </style>
</head>
<body>
    <div class="toolbar">
        <span>Pratinjau log bimbingan. Klik Cetak, lalu pilih "Simpan sebagai PDF" untuk mengunduh.</span>
        <div class="actions">
            <a class="btn-back" href="{{ route('bimbingan.show', $item) }}">Kembali</a>
            <button type="button" class="btn-print" onclick="window.print()">Cetak / Simpan PDF</button>
        </div>
    </div>

    <main class="paper">
        <header class="kop">
            <p class="instansi">TEL-COMPT · TELKOM UNIVERSITY</p>
            <h1>Log Bimbingan Lomba</h1>
            <p class="kode">Nomor bimbingan: {{ $item->kode }}</p>
        </header>

        <h2>A. Informasi Lomba dan Bimbingan</h2>
        <table class="info">
            <tr><td class="k">Nama lomba</td><td class="s">:</td><td>{{ $item->lomba_judul ?? '-' }}</td></tr>
            @if ($item->lomba?->penyelenggara)
                <tr><td class="k">Penyelenggara</td><td class="s">:</td><td>{{ $item->lomba->penyelenggara }}</td></tr>
            @endif
            <tr><td class="k">Topik bimbingan</td><td class="s">:</td><td>{{ $item->topik_judul }}</td></tr>
            <tr><td class="k">Dosen pembimbing</td><td class="s">:</td><td>{{ $item->dosen->name }}@if (filled($item->dosen->nim_nip)) (NIP/NIDN {{ $item->dosen->nim_nip }})@endif</td></tr>
            <tr><td class="k">Tanggal pengajuan</td><td class="s">:</td><td>{{ Bimbingan::formatWaktu($item->created_at) }}</td></tr>
            <tr><td class="k">Tanggal disetujui</td><td class="s">:</td><td>{{ Bimbingan::formatWaktu($item->responded_at) }}</td></tr>
            <tr><td class="k">Status bimbingan</td><td class="s">:</td><td>{{ ucfirst($item->status) }}</td></tr>
        </table>

        <h2>B. Informasi Tim</h2>
        <table class="info">
            <tr><td class="k">Nama tim</td><td class="s">:</td><td>{{ $item->nama_tim }}</td></tr>
            <tr><td class="k">Ketua tim</td><td class="s">:</td><td>{{ $item->ketua_tim }}</td></tr>
            <tr>
                <td class="k">Anggota tim</td><td class="s">:</td>
                <td>
                    @foreach (preg_split('/\r\n|\r|\n/', (string) $item->anggota_tim) as $anggota)
                        @if (trim($anggota) !== '')
                            {{ trim($anggota) }}<br>
                        @endif
                    @endforeach
                </td>
            </tr>
        </table>

        <h2>C. Kebutuhan dan Rencana Kegiatan</h2>
        <p class="teks"><strong>Ringkasan kebutuhan:</strong> {{ $item->ringkasan_kebutuhan }}</p>
        @if (filled($item->rencana_kegiatan))
            <p class="teks" style="margin-top:6px"><strong>Rencana kegiatan:</strong> {{ $item->rencana_kegiatan }}</p>
        @endif
        @if (filled($item->catatan_dosen))
            <p class="teks" style="margin-top:6px"><strong>Catatan persetujuan dosen:</strong> {{ $item->catatan_dosen }}</p>
        @endif

        <h2>D. Riwayat Bimbingan</h2>
        <table class="log">
            <thead>
                <tr>
                    <th style="width:6%">No</th>
                    <th style="width:16%">Tanggal</th>
                    <th>Isi Log Bimbingan</th>
                    <th style="width:30%">Catatan / Arahan Dosen</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($daftarLog as $log)
                    <tr>
                        <td class="c">{{ $loop->iteration }}</td>
                        <td class="c">{{ Bimbingan::formatWaktu($log->created_at) }}</td>
                        <td><p class="teks">{{ $log->pertanyaan }}</p></td>
                        <td>
                            <p class="teks">{{ $log->jawaban_arahan ?: '-' }}</p>
                            <p class="teks" style="font-size:9.5pt;color:#374151;margin-top:4px">Disetujui {{ Bimbingan::formatWaktu($log->responded_at) }}</p>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <p class="catatan">Total {{ $daftarLog->count() }} log bimbingan yang telah disetujui dosen pembimbing.</p>

        <section class="ttd">
            <div class="kotak">
                <p>Mengetahui,<br>Dosen Pembimbing</p>
                <div class="ruang"></div>
                <p class="nama">{{ $item->dosen->name }}</p>
                @if (filled($item->dosen->nim_nip))
                    <p style="margin:0">NIP/NIDN {{ $item->dosen->nim_nip }}</p>
                @endif
            </div>
            <div class="kotak">
                <p>Surabaya, {{ Bimbingan::formatWaktu($dicetakPada) }}<br>Ketua Tim</p>
                <div class="ruang"></div>
                <p class="nama">{{ $item->ketua_tim }}</p>
            </div>
        </section>

        <p class="catatan">Dokumen ini dibuat otomatis oleh sistem Tel-Compt pada {{ Bimbingan::formatWaktu($dicetakPada, true) }} WIB dari data bimbingan {{ $item->kode }}.</p>
    </main>
</body>
</html>