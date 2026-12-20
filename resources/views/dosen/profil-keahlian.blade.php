@extends($layout)
@use('App\Support\LecturerProfilePhoto')

@push('styles')
    @include('partials.profile-keahlian-styles')
    @include('partials.tag-editor-styles')
@endpush

@section('title', 'Profil Keahlian')
@section('page_title', 'Profil dan Bidang Keahlian')

@section('content')
<div class="profile-container">
    <header class="profile-page-header">
        <div>
            <p class="profile-page-kicker">Profil publik dosen</p>
            <h2>Profil &amp; Keahlian</h2>
            <p>Pastikan informasi dan bidang keahlian Anda selalu terbaru agar mahasiswa mudah menemukan pendamping yang sesuai.</p>
        </div>
        <a class="profile-jump" href="#expertise-tags">Kelola bidang keahlian <span aria-hidden="true">↓</span></a>
    </header>

    {{-- INFORMASI PROFIL --}}
    <form
        id="profileForm"
        action="{{ route('dosen.profil-keahlian.update') }}"
        method="POST"
        enctype="multipart/form-data"
    >
        @csrf

        <input
            type="hidden"
            name="hapus_foto_profil"
            id="hapus_foto_profil"
            value="0"
        >

        <input
            type="hidden"
            name="deskripsi_keahlian"
            value="{{ old('deskripsi_keahlian', $expertiseDescription) }}"
        >

        <div class="profile-card">
            <div class="profile-card-heading">
                <span class="profile-card-number" aria-hidden="true">01</span>
                <div>
                    <h3 class="section-title">Informasi dasar</h3>
                    <p class="section-description">Nama, program studi, dan foto yang tampil di profil dosen.</p>
                </div>
            </div>

            <div class="form-group">
                <label for="name" class="form-label">
                    Nama Lengkap
                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    class="form-control"
                    value="{{ old('name', $profileName) }}"
                    required
                    maxlength="255"
                >

                @error('name')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="program_studi" class="form-label">
                    Program Studi
                </label>

                <input
                    type="text"
                    id="program_studi"
                    class="form-control"
                    value="{{ $studyProgram ?: 'Belum diatur' }}"
                    readonly
                    aria-readonly="true"
                >
                <small class="form-hint">Diisi otomatis dari data dosen.</small>
            </div>

            <div class="form-group">
                <label for="foto_profil" class="form-label">
                    Foto Profil
                </label>

                <div class="profile-photo-section">
                    <div class="photo-preview">
                        @php
                            $initials = collect(explode(' ', trim($profileName)))
                                ->filter()
                                ->map(fn ($word) => mb_strtoupper(mb_substr($word, 0, 1)))
                                ->take(2)
                                ->implode('') ?: 'D';
                            $profilePhotoUrl = LecturerProfilePhoto::urlFor($dosen);
                        @endphp

                        <span id="photoInitials" @if ($profilePhotoUrl) hidden @endif>
                            {{ $initials }}
                        </span>

                        <img
                            id="photoPreview"
                            src="{{ $profilePhotoUrl ?? '' }}"
                            alt=""
                            @if (!$profilePhotoUrl) hidden @endif
                        >
                    </div>

                    <div class="photo-upload">
                        <input
                            type="file"
                            id="foto_profil"
                            name="foto_profil"
                            class="form-control"
                            accept=".jpg,.jpeg,.png"
                        >

                        <small class="form-hint">
                            Format JPG, JPEG, atau PNG. Maksimal 2 MB.
                            Kosongkan jika tidak ingin mengganti foto.
                        </small>

                        @error('foto_profil')
                            <div class="error-message">{{ $message }}</div>
                        @enderror

                        @if ($profilePhoto)
                            <button
                                type="button"
                                id="deletePhotoButton"
                                class="btn-delete-photo"
                            >
                                Hapus Foto
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- BIDANG KEAHLIAN --}}
        <div class="profile-card" id="expertise-tags">
            <div class="profile-card-heading">
                <span class="profile-card-number" aria-hidden="true">02</span>
                <div>
                    <h3 class="section-title">Bidang keahlian</h3>
                    <p class="section-description">Pilih beberapa topik agar mahasiswa dapat menemukan Anda melalui pencarian bidang keahlian.</p>
                </div>
            </div>

            @include('partials.tag-editor', [
                'editorId' => 'lecturer-expertise',
                'label' => 'Tambah Bidang Keahlian',
                'placeholder' => 'Contoh: Data Mining',
                'hint' => 'Tekan Enter atau pilih Tambah. Setiap bidang maksimal 100 karakter.',
                'emptyMessage' => 'Belum ada bidang keahlian yang dipilih.',
                'requiredMessage' => 'Bidang keahlian tidak boleh kosong.',
                'tooLongMessage' => 'Nama bidang keahlian maksimal 100 karakter.',
                'duplicateMessage' => 'Bidang keahlian tersebut sudah ditambahkan.',
                'removeLabel' => 'Hapus bidang keahlian',
                'availableTags' => $availableTags,
                'selectedTags' => old('tags', $selectedTags),
            ])
        </div>

        {{-- SIMPAN --}}
        <div class="profile-save-row">
            <button type="submit" class="btn-save">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('profileForm');

    if (!form) {
        return;
    }

    // ==========================================
    // PREVIEW FOTO PROFIL
    // ==========================================

    const photoInput = document.getElementById('foto_profil');
    const photoPreview = document.getElementById('photoPreview');
    const photoInitials = document.getElementById('photoInitials');

    if (photoInput && photoPreview) {
        photoInput.addEventListener('change', function () {
            const file = this.files[0];

            if (!file) {
                return;
            }

            const allowedTypes = [
                'image/jpeg',
                'image/png'
            ];

            if (!allowedTypes.includes(file.type)) {
                alert('Format foto harus JPG, JPEG, atau PNG.');
                this.value = '';
                return;
            }

            if (file.size > 2 * 1024 * 1024) {
                alert('Ukuran foto maksimal 2 MB.');
                this.value = '';
                return;
            }

            const reader = new FileReader();

            reader.onload = function (event) {
                photoPreview.src = event.target.result;
                photoPreview.hidden = false;

                if (photoInitials) {
                    photoInitials.hidden = true;
                }
            };

            reader.readAsDataURL(file);

            // Jika memilih foto baru, batalkan permintaan hapus foto.
            const deletePhotoInput = document.getElementById('hapus_foto_profil');

            if (deletePhotoInput) {
                deletePhotoInput.value = '0';
            }
        });
    }

    // ==========================================
    // HAPUS FOTO PROFIL
    // ==========================================

    const deletePhotoButton = document.getElementById('deletePhotoButton');
    const deletePhotoInput = document.getElementById('hapus_foto_profil');

    if (deletePhotoButton && deletePhotoInput) {
        deletePhotoButton.addEventListener('click', function () {
            const confirmed = confirm(
                'Apakah kamu yakin ingin menghapus foto profil? Foto akan diganti dengan inisial nama.'
            );

            if (!confirmed) {
                return;
            }

            deletePhotoInput.value = '1';

            // Gunakan requestSubmit agar validasi form tetap berjalan.
            form.requestSubmit();
        });
    }

});
</script>
@endpush

@push('scripts')
    @include('partials.tag-editor-script')
@endpush
