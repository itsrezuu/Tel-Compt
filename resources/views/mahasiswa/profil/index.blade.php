
@extends('layouts.mahasiswa')

@section('title', 'Profil Mahasiswa')
@section('page_title', 'Profil Mahasiswa')

@push('styles')
@include('partials.tag-editor-styles')
<style>
    .profile-container {
        max-width: 1000px;
        margin: 0 auto;
    }

    .profile-heading {
        margin-bottom: 22px;
    }

    .profile-heading h2 {
        margin: 0 0 6px;
        font-size: 23px;
        font-weight: 700;
        color: #1b2559;
    }

    .profile-heading p {
        margin: 0;
        color: #71809f;
        font-size: 14px;
    }

    .profile-card {
        background: #fff;
        border: 1px solid #dfe6f1;
        border-radius: 12px;
        padding: 26px;
        margin-bottom: 20px;
    }

    .identity {
        display: flex;
        align-items: center;
        gap: 18px;
        padding-bottom: 22px;
        border-bottom: 1px solid #edf0f5;
        margin-bottom: 22px;
    }

    .identity-avatar {
        width: 65px;
        height: 65px;
        border-radius: 50%;
        background: #edf4ff;
        color: #2563eb;
        display: grid;
        place-items: center;
        font-size: 22px;
        font-weight: 700;
        flex-shrink: 0;
    }

    .identity h3 {
        margin: 0 0 5px;
        font-size: 18px;
        color: #1b2559;
    }

    .identity p {
        margin: 0;
        color: #71809f;
        font-size: 14px;
    }

    .section-title {
        font-size: 16px;
        font-weight: 700;
        color: #1b2559;
        margin: 0 0 18px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-label {
        display: block;
        font-size: 14px;
        font-weight: 600;
        color: #34415e;
        margin-bottom: 8px;
    }

    .form-control {
        width: 100%;
        border: 1px solid #dfe6f1;
        border-radius: 8px;
        padding: 11px 13px;
        font-size: 14px;
        color: #1b2559;
        background: #fff;
    }

    .form-control:focus {
        outline: none;
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .1);
    }

    .form-control[readonly] {
        background: #fff;
        color: #1b2559;
        cursor: default;
    }

    textarea.form-control {
        min-height: 115px;
        resize: vertical;
    }

    .field-hint {
        margin-top: 6px;
        font-size: 13px;
        color: #71809f;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 24px;
    }

    .btn-save {
        border: none;
        background: #2563eb;
        color: white;
        border-radius: 8px;
        padding: 11px 20px;
        font-weight: 600;
        font-size: 14px;
    }

    .btn-save:hover {
        background: #1d4ed8;
    }

    .error-message {
        color: #dc2626;
        font-size: 13px;
        margin-top: 6px;
    }

    @media (max-width: 600px) {
        .profile-card {
            padding: 18px;
        }

        .identity {
            align-items: flex-start;
        }
    }
</style>
@endpush

@section('content')
<div class="profile-container">

    <div class="profile-heading">
        <h2>Profil Saya</h2>
        <p>Kelola informasi profil dan bidang minat kompetisi Anda.</p>
    </div>

    <form method="POST" action="{{ route('mahasiswa.profil.update') }}">
        @csrf
        @method('PUT')

        <div class="profile-card">
            <div class="identity">
                <div class="identity-avatar">
                    {{ mb_strtoupper(mb_substr($mahasiswa->name, 0, 1)) }}
                </div>

                <div>
                    <h3>{{ $mahasiswa->name }}</h3>
                    <p>NIM: {{ $mahasiswa->nim_nip ?: 'Belum tersedia' }}</p>
                </div>
            </div>

            <div class="profile-card-heading">
                <span class="profile-card-number" aria-hidden="true">01</span>
                <div>
                    <h3 class="section-title">Informasi Profil</h3>
                    <p class="section-description">Nama dan program studi yang terhubung ke akun mahasiswa.</p>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="student-name">Nama Lengkap</label>
                <input
                    id="student-name"
                    type="text"
                    class="form-control"
                    value="{{ $mahasiswa->name }}"
                    disabled
                >
            </div>

            <div class="form-group">
                <label class="form-label" for="program-studi">Program Studi</label>
                <input
                    id="program-studi"
                    type="text"
                    class="form-control"
                    value="{{ $programStudiLabel ?: 'Belum diatur' }}"
                    readonly
                    aria-readonly="true"
                >
                <p class="field-hint">Diisi otomatis dari data mahasiswa.</p>
            </div>
        </div>

        <div class="profile-card" id="student-interest-tags">
            <div class="profile-card-heading">
                <span class="profile-card-number" aria-hidden="true">02</span>
                <div>
                    <h3 class="section-title">Bidang Minat Kompetisi</h3>
                    <p class="section-description">Pilih beberapa topik yang sesuai dengan minat Anda untuk menemukan kompetisi yang relevan.</p>
                </div>
            </div>

            @include('partials.tag-editor', [
                'editorId' => 'student-interests',
                'label' => 'Tambah Bidang Minat',
                'placeholder' => 'Contoh: UI/UX',
                'hint' => 'Tekan Enter atau pilih Tambah. Setiap bidang maksimal 100 karakter.',
                'emptyMessage' => 'Belum ada minat kompetensi yang dipilih.',
                'requiredMessage' => 'Bidang minat tidak boleh kosong.',
                'tooLongMessage' => 'Nama bidang minat maksimal 100 karakter.',
                'duplicateMessage' => 'Bidang minat tersebut sudah ditambahkan.',
                'removeLabel' => 'Hapus bidang minat',
                'availableTags' => $availableTags,
                'selectedTags' => old('tags', $selectedTags),
            ])

            <div class="form-actions">
                <button type="submit" class="btn-save">
                    Simpan Perubahan
                </button>
            </div>
        </div>
    </form>
</div>

@endsection

@push('scripts')
    @include('partials.tag-editor-script')
@endpush
