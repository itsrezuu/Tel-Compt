{{--
    Partial form lomba, dipakai bersama oleh create & edit.
    Variabel: $lomba (null saat create), $action, $method (POST|PUT), $submitLabel
--}}

@php
    $lomba = $lomba ?? null;

    // Nilai field: old() lebih dulu, lalu data lomba (saat edit), lalu default.
    $val = fn ($f, $default = null) => old($f, $lomba?->{$f} ?? $default);
    $date = fn ($f) => old($f, $lomba?->{$f}?->format('Y-m-d'));

    $kategoriOptions = ['Teknologi', 'Desain', 'Bisnis', 'Karya tulis'];
    $tingkatOptions  = ['Nasional', 'Regional', 'Internasional', 'Internal kampus'];
    // Jika data lama berisi nilai di luar daftar, tetap tampil di dropdown
    if ($lomba?->kategori) { $kategoriOptions = array_values(array_unique(array_merge($kategoriOptions, [$lomba->kategori]))); }
    if ($lomba?->tingkat)  { $tingkatOptions  = array_values(array_unique(array_merge($tingkatOptions,  [$lomba->tingkat]))); }

    // Admin hanya memilih tayang atau belum. Status lama (diproses/pending) tetap
    // tampil hanya jika data lomba tersebut memang masih memakainya.
    $statusOptions = [
        'dipublikasikan' => 'Dipublikasikan',
        'draf'           => 'Draf',
    ];
    $statusLama = ['diproses' => 'Diproses', 'pending' => 'Menunggu'];
    $statusSekarang = $lomba?->status_publikasi;
    if ($statusSekarang && isset($statusLama[$statusSekarang])) {
        $statusOptions[$statusSekarang] = $statusLama[$statusSekarang];
    }
@endphp

<form method="POST" action="{{ $action }}" class="form-card" novalidate>
    @csrf
    @if ($method !== 'POST') @method($method) @endif

    <h3>Informasi lomba</h3>

    @if ($errors->any())
        <div class="error-summary" role="alert">
            Ada {{ $errors->count() }} isian yang perlu diperbaiki. Periksa kolom yang ditandai merah.
        </div>
    @endif

    <div class="field @error('judul_lomba') has-error @enderror">
        <label for="judul_lomba">Nama lomba *</label>
        <input type="text" id="judul_lomba" name="judul_lomba" value="{{ $val('judul_lomba') }}" required maxlength="255">
        @error('judul_lomba') <div class="error-text">{{ $message }}</div> @enderror
    </div>

    <div class="field @error('penyelenggara') has-error @enderror">
        <label for="penyelenggara">Penyelenggara *</label>
        <input type="text" id="penyelenggara" name="penyelenggara" value="{{ $val('penyelenggara') }}" required maxlength="255">
        @error('penyelenggara') <div class="error-text">{{ $message }}</div> @enderror
    </div>

    <div class="grid-2">
        <div class="field @error('kategori') has-error @enderror">
            <label for="kategori">Kategori *</label>
            <select id="kategori" name="kategori" required>
                <option value="" disabled {{ $val('kategori') ? '' : 'selected' }}>Pilih kategori</option>
                @foreach ($kategoriOptions as $opt)
                    <option value="{{ $opt }}" @selected($val('kategori') === $opt)>{{ $opt }}</option>
                @endforeach
            </select>
            @error('kategori') <div class="error-text">{{ $message }}</div> @enderror
        </div>

        <div class="field @error('tingkat') has-error @enderror">
            <label for="tingkat">Tingkat *</label>
            <select id="tingkat" name="tingkat" required>
                <option value="" disabled {{ $val('tingkat') ? '' : 'selected' }}>Pilih tingkat</option>
                @foreach ($tingkatOptions as $opt)
                    <option value="{{ $opt }}" @selected($val('tingkat') === $opt)>{{ $opt }}</option>
                @endforeach
            </select>
            @error('tingkat') <div class="error-text">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="grid-2">
        <div class="field @error('pendaftaran_dibuka') has-error @enderror">
            <label for="pendaftaran_dibuka">Pendaftaran dibuka *</label>
            <input type="date" id="pendaftaran_dibuka" name="pendaftaran_dibuka" value="{{ $date('pendaftaran_dibuka') }}" required>
            @error('pendaftaran_dibuka') <div class="error-text">{{ $message }}</div> @enderror
        </div>

        <div class="field @error('tenggat_pendaftaran') has-error @enderror">
            <label for="tenggat_pendaftaran">Batas pendaftaran *</label>
            <input type="date" id="tenggat_pendaftaran" name="tenggat_pendaftaran" value="{{ $date('tenggat_pendaftaran') }}" required>
            @error('tenggat_pendaftaran') <div class="error-text">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="field @error('tanggal_final') has-error @enderror">
        <label for="tanggal_final">Tanggal final *</label>
        <input type="date" id="tanggal_final" name="tanggal_final" value="{{ $date('tanggal_final') }}" required>
        <div style="font-size:12px;color:var(--muted);margin-top:6px">Hari terakhir lomba. Bimbingan terkait selesai otomatis setelah tanggal ini.</div>
        @error('tanggal_final') <div class="error-text">{{ $message }}</div> @enderror
    </div>

    <div class="field @error('link_pendaftaran') has-error @enderror">
        <label for="link_pendaftaran">Tautan resmi / pendaftaran *</label>
        <input type="url" id="link_pendaftaran" name="link_pendaftaran" value="{{ $val('link_pendaftaran') }}" placeholder="https://" required>
        @error('link_pendaftaran') <div class="error-text">{{ $message }}</div> @enderror
    </div>

    <div class="field @error('deskripsi') has-error @enderror">
        <label for="deskripsi">Deskripsi &amp; ketentuan peserta *</label>
        <textarea id="deskripsi" name="deskripsi" required rows="6" data-autogrow style="min-height:160px;overflow:hidden;resize:none">{{ $val('deskripsi') }}</textarea>
        @error('deskripsi') <div class="error-text">{{ $message }}</div> @enderror
    </div>

    <div class="field @error('status_publikasi') has-error @enderror">
        <label for="status_publikasi">Status publikasi</label>
        <select id="status_publikasi" name="status_publikasi">
            @foreach ($statusOptions as $value => $label)
                <option value="{{ $value }}" @selected($val('status_publikasi', 'dipublikasikan') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('status_publikasi') <div class="error-text">{{ $message }}</div> @enderror
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary" id="submitBtn">{{ $submitLabel }}</button>
        <a href="{{ route('admin.lomba.index') }}" class="btn btn-ghost">Batal</a>
    </div>
</form>

@push('scripts')
<script>
    // Kotak teks otomatis membesar mengikuti isi, jadi tidak perlu scroll di dalam kotak.
    (function () {
        function grow(el) {
            el.style.height = 'auto';
            el.style.height = el.scrollHeight + 2 + 'px';
        }
        document.querySelectorAll('textarea[data-autogrow]').forEach(function (el) {
            grow(el);
            el.addEventListener('input', function () { grow(el); });
            window.addEventListener('resize', function () { grow(el); });
        });
    })();
</script>
@endpush

@if ($method === 'POST')
    @push('scripts')
    <script>
        // Label tombol menyesuaikan status yang dipilih (khusus halaman tambah).
        (function () {
            var status = document.getElementById('status_publikasi');
            var btn = document.getElementById('submitBtn');
            var labels = {
                dipublikasikan: 'Publikasikan lomba',
                draf: 'Simpan sebagai draf'
            };
            function sync() { btn.textContent = labels[status.value] || 'Simpan lomba'; }
            status.addEventListener('change', sync);
            sync();
        })();
    </script>
    @endpush
@endif