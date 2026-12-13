<style>
    .profile-card-heading { display: flex; align-items: flex-start; gap: 11px; margin-bottom: 18px; }
    .profile-card-number { display: grid; flex: 0 0 30px; width: 30px; height: 30px; place-items: center; border-radius: 9px; color: #5144bc; background: #f0efff; font-size: 15px; font-weight: 800; }
    .profile-card-heading .section-title { margin: 1px 0 3px; color: var(--dosen-ink, #1b2559); font-size: 17px; font-weight: 700; }
    .profile-card-heading .section-description { margin: 0; color: #7a879d; font-size: 15px; line-height: 1.55; }

    .tag-editor.form-group { margin-bottom: 0; }
    body.role-mahasiswa .tag-editor .form-label,
    body.role-dosen .tag-editor .form-label { display: block; margin-bottom: 6px; color: #46536c; font-size: 15px; font-weight: 700; }
    body.role-mahasiswa .tag-editor .form-control,
    body.role-dosen .tag-editor .form-control { width: 100%; min-height: 42px; padding: 10px 12px; border: 1px solid #e2e7f0; border-radius: 9px; color: #293653; background: #fff; font-size: 15px; transition: border-color .15s ease, box-shadow .15s ease; }
    body.role-mahasiswa .tag-editor .form-control:focus,
    body.role-dosen .tag-editor .form-control:focus { border-color: #aaa2f1; outline: 0; box-shadow: 0 0 0 3px rgba(81,68,197,.1); }
    body.role-mahasiswa .tag-editor .form-hint,
    body.role-dosen .tag-editor .form-hint { display: block; margin-top: 6px; color: #8792a7; font-size: 14px; line-height: 1.5; }

    .tag-input-wrapper { display: flex; gap: 8px; margin-bottom: 10px; }
    .tag-input-wrapper input { flex: 1; min-width: 0; }
    .btn-add-tag { min-height: 42px; padding: 9px 14px; border: 0; border-radius: 9px; color: #fff; background: #5144c5; font-size: 15px; font-weight: 700; }
    .btn-add-tag:hover { background: #4236ac; }
    .tag-feedback { margin: 7px 0 0; color: #dc2626; font-size: 13px; }
    .tag-feedback[hidden] { display: none; }
    .tag-list { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 12px; }
    .tag-item { display: inline-flex; align-items: center; gap: 8px; padding: 6px 9px; border: 1px solid #e1defb; border-radius: 999px; color: #5144bc; background: #f4f3ff; font-size: 14px; font-weight: 700; }
    .tag-remove { display: inline-grid; width: 20px; height: 20px; place-items: center; padding: 0; border: 0; border-radius: 50%; color: #746bc3; background: transparent; font-size: 15px; line-height: 1; }
    .tag-remove:hover { color: #a13a4b; background: #fdecef; }
    .tag-empty { width: 100%; padding: 12px; border: 1px dashed #d9dfeb; border-radius: 9px; color: #8792a7; background: #fbfcff; font-size: 15px; }

    @media (max-width: 390px) {
        .tag-input-wrapper { align-items: stretch; flex-direction: column; }
        .tag-input-wrapper .btn-add-tag { align-self: flex-start; }
    }
</style>
