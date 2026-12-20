<style>
    .profile-container { display: grid; gap: 16px; width: 100%; max-width: 1440px; margin: 0 auto; }
    .profile-page-header { position: relative; isolation: isolate; display: flex; align-items: center; justify-content: space-between; gap: 20px; overflow: hidden; padding: 24px 26px; border: 1px solid rgba(255,255,255,.12); border-radius: 16px; color: #fff; background: linear-gradient(120deg, #34278f 0%, #5144c5 58%, #756be0 100%); box-shadow: 0 12px 28px rgba(50,40,155,.14); }
    .profile-page-header::after { position: absolute; z-index: -1; top: -165px; right: 12%; width: 255px; height: 255px; border: 1px solid rgba(255,255,255,.14); border-radius: 50%; box-shadow: 0 0 0 25px rgba(255,255,255,.04), 0 0 0 52px rgba(255,255,255,.035); content: ''; pointer-events: none; }
    .profile-page-header > div { position: relative; z-index: 1; min-width: 0; }
    .profile-page-kicker { margin: 0 0 5px; color: #d8d4ff; font-size: 13px; font-weight: 750; letter-spacing: .1em; text-transform: uppercase; }
    .profile-page-header h2 { margin: 0; color: #fff; font-size: clamp(24px, 2.4vw, 29px); letter-spacing: -.03em; }
    .profile-page-header p:last-child { max-width: 720px; margin: 7px 0 0; color: #eeefff; font-size: 15px; line-height: 1.55; }
    .profile-page-header .profile-jump { position: relative; z-index: 1; display: inline-flex; flex: 0 0 auto; align-items: center; justify-content: center; gap: 8px; min-height: 42px; padding: 9px 13px; border: 1px solid rgba(255,255,255,.55); border-radius: 9px; color: #342b9c; background: #fff; font-size: 14px; font-weight: 750; box-shadow: 0 7px 18px rgba(27,22,104,.12); transition: transform .15s ease, box-shadow .15s ease; }
    .profile-page-header .profile-jump:hover { transform: translateY(-1px); box-shadow: 0 10px 22px rgba(27,22,104,.18); }
    .profile-container form { display: grid; gap: 16px; }
    .profile-card { min-width: 0; margin: 0; padding: 23px; border: 1px solid #e2e8f2; border-radius: 15px; background: #fff; box-shadow: 0 5px 18px rgba(31,47,89,.035); }
    .profile-container .profile-card-heading { align-items: center; margin-bottom: 21px; }
    .profile-container .profile-card-number { flex-basis: 34px; width: 34px; height: 34px; border-radius: 10px; color: #5144bc; background: #f0efff; }
    .profile-container .profile-card-heading .section-description { max-width: 760px; }
    .form-group { margin-bottom: 16px; }
    .form-group:last-child { margin-bottom: 0; }
    .form-label { display: block; margin-bottom: 6px; color: #46536c; font-size: 15px; font-weight: 700; }
    .form-control { width: 100%; min-height: 43px; padding: 10px 12px; border: 1px solid #e2e7f0; border-radius: 9px; color: #293653; background: #fff; font-size: 15px; transition: border-color .15s ease, box-shadow .15s ease; }
    .form-control[readonly] { border-color: #e6eaf3; color: #64718a; background: #f8f9fc; cursor: default; }
    .form-control:focus { border-color: #aaa2f1; outline: 0; box-shadow: 0 0 0 3px rgba(81,68,197,.1); }
    textarea.form-control { min-height: 140px; resize: vertical; line-height: 1.6; }
    .form-hint { display: block; margin-top: 6px; color: #8792a7; font-size: 14px; line-height: 1.5; }
    .error-message { margin-top: 6px; color: #ab3447; font-size: 15px; }
    .profile-photo-section { display: flex; align-items: center; gap: 17px; flex-wrap: wrap; }
    .photo-preview { display: grid; flex: 0 0 82px; width: 82px; height: 82px; place-items: center; overflow: hidden; border: 3px solid #f0efff; border-radius: 50%; color: #5144bc; background: #f0efff; font-size: 22px; font-weight: 700; }
    .photo-preview img { width: 100%; height: 100%; object-fit: cover; }
    .photo-preview img[hidden] { display: none; }
    .photo-upload { flex: 1; min-width: 220px; }
    .photo-upload input[type="file"] { width: 100%; padding: 7px; border: 1px solid #e2e7f0; border-radius: 9px; color: #64718a; background: #fbfcff; font-size: 14px; }
    .photo-upload input[type="file"]::file-selector-button { margin-right: 10px; padding: 7px 10px; border: 0; border-radius: 7px; color: #fff; background: #5144c5; font: inherit; font-weight: 700; cursor: pointer; }
    .btn-delete-photo { width: fit-content; min-height: 34px; margin-top: 9px; padding: 7px 10px; border: 1px solid #f2cbd0; border-radius: 8px; color: #ab3447; background: #fff; font-size: 14px; font-weight: 700; transition: background .15s ease; }
    .btn-delete-photo:hover { background: #fff5f6; }
    .profile-save-row { display: flex; justify-content: flex-end; margin-top: 16px; }
    .btn-save { min-height: 42px; padding: 10px 18px; border: 0; border-radius: 9px; color: #fff; background: #5144c5; box-shadow: 0 8px 20px rgba(50,40,155,.18); font-size: 15px; font-weight: 700; }
    .btn-save:hover { background: #4236ac; }

    @media (max-width: 680px) {
        .profile-page-header { align-items: flex-start; flex-direction: column; gap: 16px; padding: 20px; border-radius: 14px; }
        .profile-page-header::after { top: -170px; right: -125px; }
        .profile-page-header .profile-jump { align-self: flex-start; }
        .profile-card { padding: 17px; }
        .profile-container .profile-card-heading { margin-bottom: 17px; }
        .profile-photo-section { align-items: flex-start; }
        .photo-upload { min-width: 0; }
        .profile-save-row { margin-top: 6px; }
        .btn-save { width: 100%; }
    }
</style>
