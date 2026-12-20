<style>
    .role-dosen {
        --dosen-purple: #5144c5;
        --dosen-purple-dark: #34278f;
        --dosen-purple-soft: #f0efff;
        --dosen-ink: #1e2b50;
        --dosen-muted: #76839b;
        --dosen-line: #e3e8f2;
        --dosen-shadow: 0 8px 24px rgba(31, 47, 89, .045);
    }

    .role-dosen .content { padding-top: 28px; }
    .role-dosen .flash { border-radius: 10px; box-shadow: 0 3px 10px rgba(31, 47, 89, .03); }
    .role-dosen .nav-link { min-height: 42px; border-radius: 9px; }
    .role-dosen .nav-link > span { white-space: nowrap; }
    .role-dosen .role-badge { border-radius: 9px; }
    .role-dosen .sidebar-footer { margin-top: auto; }

    /* Dasbor */
    .dosen-dashboard { display: grid; gap: 18px; max-width: 1440px; margin: 0 auto; }
    .dosen-hero {
        position: relative; display: flex; align-items: center; justify-content: space-between; gap: 24px;
        min-height: 184px; padding: 28px 30px; overflow: hidden; border-radius: 17px;
        color: #fff; background: linear-gradient(120deg, #34278f 0%, #5144c5 58%, #756be0 100%);
        box-shadow: 0 14px 32px rgba(50, 40, 155, .16);
    }
    .dosen-hero::after {
        position: absolute; top: -190px; right: 10%; width: 270px; height: 270px; border: 1px solid rgba(255,255,255,.14);
        border-radius: 50%; box-shadow: 0 0 0 28px rgba(255,255,255,.04), 0 0 0 58px rgba(255,255,255,.035);
        content: ''; pointer-events: none;
    }
    .dosen-hero-copy { position: relative; z-index: 1; min-width: 0; }
    .dosen-hero-kicker { margin: 0 0 7px; color: #d8d4ff; font-size: 15px; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
    .dosen-hero h2 { margin: 0; color: #fff; font-size: clamp(24px, 3vw, 32px); line-height: 1.2; letter-spacing: -.03em; }
    .dosen-hero-copy > p:not(.dosen-hero-kicker) { max-width: 620px; margin: 10px 0 0; color: #e6e3ff; font-size: 15px; }
    .dosen-hero-date { margin-top: 9px !important; color: #d0ccff !important; font-size: 15px !important; }
    .dosen-stats { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 12px; }
    .dosen-stat {
        display: flex; align-items: flex-start; gap: 12px; min-width: 0; padding: 16px;
        border: 1px solid var(--dosen-line); border-radius: 13px; background: #fff; box-shadow: 0 3px 12px rgba(31,47,89,.025);
    }
    a.dosen-stat { transition: transform .16s ease, border-color .16s ease, box-shadow .16s ease; }
    a.dosen-stat:hover { transform: translateY(-2px); border-color: #c9c5f6; box-shadow: 0 8px 20px rgba(48,37,140,.07); }
    .dosen-stat-icon { display: grid; flex: 0 0 36px; width: 36px; height: 36px; place-items: center; border-radius: 10px; color: var(--dosen-purple); background: var(--dosen-purple-soft); }
    .dosen-stat-icon svg { width: 19px; height: 19px; fill: none; stroke: currentColor; stroke-width: 1.7; stroke-linecap: round; stroke-linejoin: round; }
    .dosen-stat-copy { display: block; min-width: 0; }
    .dosen-stat-copy > span { display: block; }
    .dosen-stat-label { margin: 1px 0 0; color: #65738e; font-size: 15px; font-weight: 600; }
    .dosen-stat-value { margin: 4px 0 0; color: var(--dosen-ink); font-size: 25px; font-weight: 700; line-height: 1.1; letter-spacing: -.04em; }
    .dosen-stat-note { margin: 6px 0 0; color: #8490a7; font-size: 14px; line-height: 1.4; }
    .dosen-dashboard-grid { display: grid; grid-template-columns: minmax(0, 1.5fr) minmax(285px, .86fr); gap: 16px; align-items: start; }
    .dosen-dashboard-main, .dosen-dashboard-aside { display: grid; gap: 16px; min-width: 0; }
    .dosen-panel { min-width: 0; padding: 20px; border: 1px solid #e2e8f2; border-radius: 14px; background: #fff; box-shadow: 0 4px 16px rgba(31,47,89,.025); }
    .dosen-panel-heading { display: flex; align-items: flex-start; justify-content: space-between; gap: 14px; }
    .dosen-panel-eyebrow { margin: 0 0 3px; color: #7165d5; font-size: 14px; font-weight: 700; letter-spacing: .09em; text-transform: uppercase; }
    .dosen-panel-title { margin: 0; color: var(--dosen-ink); font-size: 17px; line-height: 1.35; letter-spacing: -.015em; }
    .dosen-panel-description { margin: 7px 0 0; color: #7a879d; font-size: 15px; }
    .dosen-panel-link { display: inline-flex; flex: 0 0 auto; align-items: center; gap: 5px; color: #4a40b5; font-size: 15px; font-weight: 700; }
    .dosen-panel-link:hover { text-decoration: underline; }
    .dosen-table-wrap { width: 100%; margin-top: 15px; overflow-x: auto; border: 1px solid #e6eaf3; border-radius: 11px; }
    .dosen-table { width: 100%; min-width: 650px; border-collapse: collapse; text-align: left; }
    .dosen-table th { padding: 12px 14px; color: #76839b; background: #f8f9fc; font-size: 14px; font-weight: 700; letter-spacing: .04em; text-transform: uppercase; }
    .dosen-table td { padding: 13px 14px; border-top: 1px solid #edf0f5; color: #46536c; font-size: 15px; vertical-align: middle; }
    .dosen-table td:first-child { color: #283451; font-weight: 700; }
    .dosen-table .sub { display: block; margin-top: 3px; color: #8792a7; font-size: 14px; font-weight: 400; }
    .dosen-table .empty-state { padding: 24px 14px; color: #74819a; text-align: center; }
    .dosen-status { display: inline-flex; align-items: center; padding: 4px 8px; border-radius: 999px; font-size: 13px; font-weight: 700; white-space: nowrap; }
    .dosen-status.status-menunggu { color: #94651b; background: #fff5de; }
    .dosen-status.status-ditanggapi, .dosen-status.status-disetujui { color: #167648; background: #e8f7ee; }
    .dosen-status.status-ditolak { color: #a13a4b; background: #fdecef; }
    .dosen-action-link { color: var(--dosen-purple); font-weight: 700; }
    .dosen-action-link:hover { text-decoration: underline; }
    .dosen-competition-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; margin-top: 14px; }
    .dosen-competition-card { min-width: 0; padding: 14px; border: 1px solid #e6eaf3; border-radius: 11px; background: linear-gradient(180deg,#fff,#fcfdff); }
    .dosen-competition-category { display: inline-flex; padding: 4px 8px; border-radius: 999px; color: #5144bc; background: #f0efff; font-size: 13px; font-weight: 700; }
    .dosen-competition-card h4 { margin: 10px 0 4px; color: #222e4f; font-size: 15px; line-height: 1.45; }
    .dosen-competition-card p { margin: 0; color: #7c899f; font-size: 14px; }
    .dosen-saved-count { margin-top: 12px; padding-top: 10px; border-top: 1px solid #edf0f6; color: #5144bc; font-size: 14px; font-weight: 700; }
    .dosen-empty { margin-top: 14px; padding: 20px; border: 1px dashed #d9dfeb; border-radius: 11px; color: #74819a; background: #fbfcff; font-size: 15px; text-align: center; }
    .dosen-activity-metric { margin: 14px 0 2px; color: var(--dosen-ink); font-size: 32px; font-weight: 700; line-height: 1.1; letter-spacing: -.04em; }
    .dosen-activity-copy { margin: 0; color: #75819a; font-size: 15px; }
    .dosen-activity-list { display: grid; gap: 10px; margin: 16px 0 0; padding: 13px 0 0; border-top: 1px solid #edf0f5; list-style: none; }
    .dosen-activity-list li { display: flex; align-items: center; justify-content: space-between; gap: 12px; color: #6e7a92; font-size: 15px; }
    .dosen-activity-list strong { color: #303d5b; font-size: 15px; }

    /* Halaman permintaan dan riwayat */
    .role-dosen .bm-page { max-width: 1440px; gap: 17px; }
    .role-dosen .dosen-request-page { gap: 16px; }
    .role-dosen .dosen-request-heading { position: relative; isolation: isolate; display: grid; grid-template-columns: minmax(0, 1fr) auto; align-items: center; gap: 22px; overflow: hidden; padding: 23px 25px; border: 1px solid rgba(255,255,255,.12); border-radius: 16px; color: #fff; background: linear-gradient(120deg, #34278f 0%, #5144c5 58%, #756be0 100%); box-shadow: 0 12px 28px rgba(50,40,155,.14); }
    .role-dosen .dosen-request-heading::after { position: absolute; z-index: -1; top: -155px; right: 10%; width: 245px; height: 245px; border: 1px solid rgba(255,255,255,.14); border-radius: 50%; box-shadow: 0 0 0 24px rgba(255,255,255,.04), 0 0 0 50px rgba(255,255,255,.035); content: ''; pointer-events: none; }
    .role-dosen .dosen-request-heading-copy { position: relative; z-index: 1; min-width: 0; }
    .role-dosen .dosen-request-eyebrow { margin: 0 0 5px; color: #d8d4ff; font-size: 13px; font-weight: 750; letter-spacing: .1em; text-transform: uppercase; }
    .role-dosen .dosen-request-heading h2 { margin: 0 0 5px; color: #fff; font-size: clamp(24px, 2.4vw, 29px); letter-spacing: -.03em; }
    .role-dosen .dosen-request-heading-copy > p:last-child { max-width: 720px; margin: 0; color: #eeefff; font-size: 15px; line-height: 1.55; }
    .role-dosen .dosen-request-summary { position: relative; z-index: 1; display: grid; grid-template-columns: repeat(2, minmax(116px, 1fr)); min-width: 280px; border: 1px solid rgba(255,255,255,.24); border-radius: 12px; background: rgba(255,255,255,.1); box-shadow: 0 7px 18px rgba(27,22,104,.1); backdrop-filter: blur(8px); }
    .role-dosen .dosen-request-summary > div { display: grid; gap: 2px; padding: 12px 15px; }
    .role-dosen .dosen-request-summary > div + div { border-left: 1px solid rgba(255,255,255,.2); }
    .role-dosen .dosen-request-summary span { color: #e1deff; font-size: 12px; line-height: 1.35; }
    .role-dosen .dosen-request-summary strong { color: #fff; font-size: 21px; line-height: 1.2; }
    .role-dosen .dosen-request-controls { display: grid; grid-template-columns: minmax(0, 1fr) minmax(270px, 400px); align-items: end; gap: 18px 24px; padding: 17px 18px; border: 1px solid #e2e8f2; border-radius: 13px; background: #fff; box-shadow: 0 3px 12px rgba(31,47,89,.025); }
    .role-dosen .dosen-request-filter { display: grid; gap: 10px; min-width: 0; }
    .role-dosen .dosen-request-controls-heading h3 { margin: 0; color: var(--dosen-ink); font-size: 15px; font-weight: 700; }
    .role-dosen .dosen-request-controls-heading p { margin: 2px 0 0; color: #8490a7; font-size: 13px; }
    .role-dosen .dosen-request-search { display: grid; gap: 6px; width: 100%; min-width: 0; }
    .role-dosen .dosen-request-search-label { color: #46536c; font-size: 13px; font-weight: 700; }
    .role-dosen .dosen-request-search-row { display: flex; align-items: center; gap: 7px; min-width: 0; }
    .role-dosen .dosen-request-search-row .bm-search { flex: 1 1 auto; min-width: 0; }
    .role-dosen .dosen-request-search .bm-search input { min-height: 42px; padding-top: 9px; padding-bottom: 9px; }
    .role-dosen .dosen-request-search .bm-btn { flex: 0 0 auto; min-height: 42px; padding: 9px 13px; }
    .role-dosen .dosen-request-search .dosen-request-clear { flex: 0 0 auto; }
    .role-dosen .dosen-request-list-heading { display: flex; align-items: flex-end; justify-content: space-between; gap: 12px; }
    .role-dosen .dosen-request-list-heading .dosen-request-eyebrow { margin-bottom: 2px; }
    .role-dosen .dosen-request-list-heading .dosen-result-count { margin: 0; }
    .role-dosen .dosen-request-list-total { flex: 0 0 auto; padding: 5px 9px; border: 1px solid #e2e0fa; border-radius: 999px; color: #5c50bd; background: #f7f6ff; font-size: 12px; font-weight: 700; }
    .role-dosen .dosen-request-record { display: grid; justify-items: start; gap: 5px; }
    .role-dosen .dosen-request-code { display: inline-flex; padding: 3px 7px; border-radius: 6px; color: #5144bc; background: #f0efff; font-size: 12px; font-weight: 750; letter-spacing: .02em; }
    .role-dosen .dosen-request-person { display: grid; gap: 3px; min-width: 0; }
    .role-dosen .dosen-request-person-name { color: #283451; font-size: 14px; font-weight: 650; line-height: 1.4; }
    .role-dosen .dosen-request-person-detail { color: #8490a7; font-size: 13px; line-height: 1.4; }
    .role-dosen .dosen-request-excerpt { max-width: 390px; }
    .role-dosen .dosen-request-action { justify-content: center; gap: 7px; min-height: 34px; padding: 6px 10px; border: 1px solid #e2e0fa; border-radius: 8px; background: #faf9ff; white-space: nowrap; }
    .role-dosen .dosen-request-action:hover { border-color: #c9c5f6; background: #f2f0ff; text-decoration: none; }
    .role-dosen .dosen-request-action span { font-size: 17px; line-height: 1; }
    .role-dosen .dosen-request-empty-state { display: grid; justify-items: center; gap: 5px; }
    .role-dosen .dosen-request-empty-icon { display: grid; width: 34px; height: 34px; margin-bottom: 3px; place-items: center; border-radius: 10px; color: #6256c3; background: #f0efff; font-size: 17px; font-weight: 800; }
    .role-dosen .dosen-request-empty-state strong { color: #35415e; font-size: 15px; }
    .role-dosen .dosen-request-empty-state > span:not(.dosen-request-empty-icon) { color: #8490a7; font-size: 14px; }
    .role-dosen .dosen-request-empty-state .bm-link { margin-top: 5px; }
    .role-dosen .dosen-request-selected { display: grid; gap: 8px; }
    .role-dosen .dosen-request-selected h3 { margin-bottom: 2px; }
    .role-dosen .dosen-history-controls { display: grid; grid-template-columns: minmax(0, 1fr) minmax(350px, 470px); align-items: end; gap: 18px 24px; padding: 17px 18px; border: 1px solid #e2e8f2; border-radius: 13px; background: #fff; box-shadow: 0 3px 12px rgba(31,47,89,.025); }
    .role-dosen .dosen-history-period { display: grid; grid-template-columns: minmax(0, 1fr) auto auto; align-items: end; gap: 8px; width: 100%; margin: 0; }
    .role-dosen .history-period-field { display: grid; gap: 6px; min-width: 0; }
    .role-dosen .history-period-field label { color: #46536c; font-size: 13px; font-weight: 700; }
    .role-dosen .history-period-field .bm-input { width: 100%; min-height: 42px; padding: 8px 10px; border-radius: 9px; font-size: 14px; }
    .role-dosen .dosen-history-period .bm-btn { min-height: 42px; padding: 9px 13px; }
    .role-dosen .history-clear-filter { padding: 0 3px; font-size: 13px; white-space: nowrap; }
    .role-dosen .history-summary-kind { font-size: 14px !important; }
    .role-dosen .history-table-wrap { border-radius: 12px; box-shadow: 0 4px 16px rgba(31,47,89,.025); }
    .role-dosen table.history-table { min-width: 780px; }
    .role-dosen .history-record-type { display: flex; align-items: center; flex-wrap: wrap; gap: 6px; margin-bottom: 7px; }
    .role-dosen .history-kind-pill { display: inline-flex; align-items: center; min-height: 22px; padding: 3px 7px; border-radius: 6px; color: #51617b; background: #eef2f7; font-size: 11px; font-weight: 750; }
    .role-dosen .history-kind-pill.konsultasi { color: #2761b7; background: #edf4ff; }
    .role-dosen .history-kind-pill.bimbingan { color: #5144bc; background: #f0efff; }
    .role-dosen .history-record-title { display: block; line-height: 1.45; }
    .role-dosen .history-table time { color: #526078; font-size: 14px; white-space: nowrap; }
    .role-dosen .history-pagination { padding: 11px 13px; border: 1px solid #e6eaf3; border-radius: 10px; background: #fff; }
    .role-dosen .history-pagination p { color: #71809a; }
    .role-dosen .history-selection { display: grid; gap: 12px; border-left: 4px solid #5144c5; }
    .role-dosen .history-selection-heading { display: flex; align-items: flex-start; justify-content: space-between; gap: 14px; }
    .role-dosen .history-selection-heading .dosen-request-eyebrow { margin-bottom: 3px; }
    .role-dosen .history-selection-heading h3 { display: flex; align-items: center; flex-wrap: wrap; gap: 8px; margin: 0; }
    .role-dosen .history-selection-status { display: grid; justify-items: end; gap: 6px; }
    .role-dosen .history-selection-status time { color: #8490a7; font-size: 13px; white-space: nowrap; }
    .role-dosen .history-selection-request { margin: 0; padding-bottom: 11px; border-bottom: 1px solid #edf0f5; color: #283451; font-weight: 650; }
    .role-dosen .history-selection-note { padding: 13px 14px; border: 1px solid #e7e9f2; border-left: 3px solid #8b83df; border-radius: 9px; background: #f8f9fc; }
    .role-dosen .history-selection-note > strong { display: block; margin-bottom: 5px; color: #46536c; font-size: 13px; }
    .role-dosen .history-selection-note .history-note { margin: 0; }
    .role-dosen .bm-head { align-items: center; }
    .role-dosen .bm-head h2 { margin: 0 0 5px; color: var(--dosen-ink); font-size: clamp(24px, 2.4vw, 29px); letter-spacing: -.03em; }
    .role-dosen .bm-head p { color: #78859c; font-size: 15px; }
    .role-dosen .bm-crumb { margin: 0 0 10px; color: #8290a7; font-size: 15px; }
    .role-dosen .bm-crumb a { color: var(--dosen-purple); font-weight: 700; }
    .role-dosen .bm-card { padding: 21px; border-color: #e2e8f2; border-radius: 14px; box-shadow: 0 4px 16px rgba(31,47,89,.025); }
    .role-dosen .bm-card h3 { margin-bottom: 13px; color: var(--dosen-ink); font-size: 18px; letter-spacing: -.01em; }
    .role-dosen .bm-tabs { gap: 7px; }
    .role-dosen .bm-tab { display: inline-flex; align-items: center; gap: 7px; padding: 8px 12px; border-color: #e6eaf3; border-radius: 9px; color: #697790; background: #fff; font-size: 15px; font-weight: 600; transition: background .15s ease, border-color .15s ease, color .15s ease; }
    .role-dosen .bm-tab:hover { border-color: #d4d0f8; color: #5144bc; background: #faf9ff; }
    .role-dosen .bm-tab.active { border-color: #d8d4ff; color: #5144bc; background: #f3f2ff; font-weight: 700; }
    .role-dosen .bm-tab-count { min-width: 20px; padding: 2px 6px; border-radius: 999px; color: #7066cb; background: #e9e7ff; font-size: 13px; line-height: 1.2; text-align: center; }
    .role-dosen .bm-search-label { margin-bottom: 6px; color: #46536c; font-size: 15px; }
    .role-dosen .bm-search input { min-height: 42px; padding-top: 10px; padding-bottom: 10px; border-color: #e2e7f0; border-radius: 9px; font-size: 15px; }
    .role-dosen .bm-search input:focus { border-color: #aaa2f1; outline-color: #c9c5f6; }
    .role-dosen .bm-table-wrap { border-color: #e6eaf3; border-radius: 12px; box-shadow: 0 3px 12px rgba(31,47,89,.025); }
    .role-dosen table.bm-table { min-width: 720px; }
    .role-dosen .bm-table thead th { padding: 12px 15px; color: #76839b; background: #f8f9fc; font-size: 14px; font-weight: 700; letter-spacing: .04em; text-transform: uppercase; }
    .role-dosen .bm-table tbody td { padding: 14px 15px; border-color: #edf0f5; color: #46536c; font-size: 15px; }
    .role-dosen .bm-table .strong { color: #283451; font-size: 15px; font-weight: 700; }
    .role-dosen .bm-table .sub { color: #8792a7; font-size: 14px; }
    .role-dosen .bm-table .empty { padding: 28px 16px; color: #74819a; font-size: 15px; }
    .role-dosen .bm-table tbody tr.selected td { background: #f8f7ff; }
    .role-dosen .bm-badge { padding: 4px 8px; border-radius: 999px; font-size: 13px; font-weight: 700; }
    .role-dosen .bm-badge.menunggu { color: #94651b; background: #fff5de; }
    .role-dosen .bm-badge.disetujui, .role-dosen .bm-badge.ditanggapi, .role-dosen .bm-badge.selesai { color: #167648; background: #e8f7ee; }
    .role-dosen .bm-badge.ditolak { color: #a13a4b; background: #fdecef; }
    .role-dosen .bm-badge.arsip { color: #526174; background: #eef2f7; }
    .role-dosen .bm-link { display: inline-flex; align-items: center; min-height: 30px; color: #5144bc; font-size: 15px; font-weight: 700; }
    .role-dosen .bm-link:hover { text-decoration: underline; }
    .role-dosen .bm-btn { min-height: 40px; padding: 9px 14px; border-radius: 9px; font-size: 15px; font-weight: 700; }
    .role-dosen .bm-btn-primary { color: #fff; background: #5144c5; }
    .role-dosen .bm-btn-primary:hover { background: #4236ac; }
    .role-dosen .bm-btn-danger { color: #fff; background: #c84558; }
    .role-dosen .bm-btn-danger:hover { background: #ab3447; }
    .role-dosen .bm-btn-ghost { border-color: #e2e7f0; color: #46536c; background: #fff; }
    .role-dosen .bm-input, .role-dosen .bm-select, .role-dosen .bm-textarea { border-color: #e2e7f0; border-radius: 9px; font-size: 15px; }
    .role-dosen .bm-input:focus, .role-dosen .bm-select:focus, .role-dosen .bm-textarea:focus { outline-color: #c9c5f6; border-color: #aaa2f1; }
    .role-dosen .bm-label { color: #46536c; font-size: 15px; }
    .role-dosen .bm-hint, .role-dosen .bm-meta { color: #7d899f; font-size: 14px; line-height: 1.55; }
    .role-dosen .bm-text { color: #46536c; font-size: 15px; line-height: 1.65; }
    .role-dosen .bm-sub { color: #53617a; font-size: 15px; }
    .role-dosen .bm-title { color: var(--dosen-ink); font-size: 18px; }
    .role-dosen .bm-box { padding: 13px 14px; border-color: #e6eaf3; border-radius: 10px; color: #46536c; background: #fafbfe; font-size: 15px; line-height: 1.6; }
    .role-dosen .bm-box.ok { border-color: #ccebd7; color: #276444; background: #f0faf4; }
    .role-dosen .bm-box.bad { border-color: #f5d1d4; color: #9b3544; background: #fff5f6; }
    .role-dosen .bm-banner { padding: 14px 16px; border-radius: 12px; }
    .role-dosen .bm-banner strong { font-size: 15px; }
    .role-dosen .bm-banner p { font-size: 15px; }
    .role-dosen .history-filter-row { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; }
    .role-dosen .history-period { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
    .role-dosen .history-period label { color: #697790; font-size: 15px; font-weight: 600; }
    .role-dosen .history-period .bm-input { width: 160px; padding: 9px 10px; }
    .role-dosen .history-period .bm-btn { min-height: 38px; padding: 8px 12px; }
    .role-dosen .history-pagination { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; }
    .role-dosen .history-pagination p { margin: 0; color: #7d899f; font-size: 14px; }
    .role-dosen .history-note { white-space: pre-line; }

    /* Pager dan notifikasi Dosen */
    .role-dosen .pager { gap: 7px; }
    .role-dosen .pager a, .role-dosen .pager span { min-width: 34px; height: 36px; padding: 0 10px; border-radius: 8px; border-color: #e3e8f2; color: #526078; font-size: 14px; }
    .role-dosen .pager a:hover { border-color: #c9c5f6; color: #5144bc; }
    .role-dosen .pager .current { border-color: #5144c5; color: #fff; background: #5144c5; }
    .notification-center.notification-center--dosen { max-width: 1100px; margin: 0 auto; }
    .notification-page-heading { display: flex; align-items: center; justify-content: space-between; gap: 16px; max-width: 1100px; margin: 0 auto 15px; }
    .notification-page-kicker { margin: 0 0 5px; color: #7165d5; font-size: 14px; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; }
    .notification-page-heading h2 { margin: 0; color: var(--dosen-ink); font-size: clamp(24px, 2.4vw, 29px); letter-spacing: -.03em; }
    .notification-page-heading p:last-child { margin: 6px 0 0; color: #78859c; font-size: 15px; }
    .notification-unread-summary { display: flex; align-items: center; gap: 8px; padding: 9px 12px; border: 1px solid #dedbfa; border-radius: 10px; color: #5144bc; background: #f7f6ff; font-size: 14px; }
    .notification-unread-summary strong { font-size: 17px; }
    .notification-unread-summary span { color: #716aab; }
    .notification-center--dosen .notification-toolbar { margin-bottom: 16px; padding: 15px; border: 1px solid #e3e8f2; border-radius: 13px; background: #fff; box-shadow: 0 3px 12px rgba(31,47,89,.025); }
    .notification-center--dosen .notification-filters { gap: 7px; }
    .notification-center--dosen .notification-filters a { display: inline-flex; align-items: center; min-height: 36px; padding: 8px 11px; border-color: #e6eaf3; border-radius: 9px; color: #697790; background: #fff; font-size: 14px; font-weight: 700; }
    .notification-center--dosen .notification-filters a.active { border-color: #d8d4ff; color: #5144bc; background: #f3f2ff; }
    .notification-center--dosen .notification-state { display: inline-flex; margin: 0 0 6px; padding: 3px 7px; border-radius: 999px; color: #5144bc; background: #f0efff; font-size: 13px; font-weight: 700; }

    @media (max-width: 1100px) {
        .dosen-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .dosen-dashboard-grid { grid-template-columns: minmax(0, 1.2fr) minmax(265px, .8fr); }
    }
    @media (max-width: 900px) {
        .role-dosen .content { padding-top: 24px; }
        .dosen-dashboard-grid { grid-template-columns: 1fr; }
        .dosen-dashboard-aside { grid-template-columns: repeat(2, minmax(0, 1fr)); align-items: start; }
        .role-dosen .bm-grid, .role-dosen .bm-row { grid-template-columns: minmax(0, 1fr); }
        .role-dosen .bm-head h2 { font-size: 24px; }
    }
    @media (max-width: 680px) {
        .role-dosen .content { padding-top: 20px; }
        .dosen-hero { align-items: flex-start; flex-direction: column; padding: 23px 19px; }
        .dosen-hero h2 { font-size: 25px; }
        .dosen-hero-copy > p:not(.dosen-hero-kicker) { font-size: 15px; }
        .dosen-stats { gap: 9px; }
        .dosen-stat { gap: 9px; padding: 12px 10px; }
        .dosen-stat-icon { flex-basis: 31px; width: 31px; height: 31px; }
        .dosen-stat-value { font-size: 22px; }
        .dosen-stat-label { font-size: 14px; }
        .dosen-stat-note { font-size: 13px; }
        .dosen-dashboard-aside { display: flex; }
        .dosen-panel, .role-dosen .bm-card, .profile-card { padding: 16px; }
        .dosen-competition-grid { grid-template-columns: 1fr; }
        .role-dosen .dosen-request-heading { grid-template-columns: 1fr; align-items: stretch; gap: 14px; padding: 19px; border-radius: 14px; }
        .role-dosen .dosen-request-heading::after { top: -160px; right: -120px; }
        .role-dosen .dosen-request-summary { width: 100%; min-width: 0; }
        .role-dosen .dosen-request-controls { grid-template-columns: 1fr; gap: 16px; padding: 15px; }
        .role-dosen .dosen-history-controls { grid-template-columns: 1fr; gap: 16px; padding: 15px; }
        .role-dosen .dosen-history-period { grid-template-columns: minmax(0, 1fr) auto; }
        .role-dosen .history-period-field { grid-column: 1 / -1; }
        .role-dosen .history-clear-filter { grid-column: 1 / -1; justify-self: end; }
        .role-dosen .dosen-request-search-row { display: grid; grid-template-columns: minmax(0, 1fr) auto; }
        .role-dosen .dosen-request-search-row .dosen-request-clear { grid-column: 1 / -1; justify-self: end; }
        .role-dosen .dosen-request-list-heading { align-items: flex-start; }
        .dosen-table-wrap { overflow: visible; border: 0; box-shadow: none; }
        .dosen-table { display: block; min-width: 0; }
        .dosen-table thead { position: absolute; width: 1px; height: 1px; padding: 0; overflow: hidden; clip: rect(0, 0, 0, 0); white-space: nowrap; border: 0; }
        .dosen-table tbody { display: grid; gap: 10px; }
        .dosen-table tbody tr { display: grid; padding: 3px 12px; border: 1px solid #e3e8f2; border-radius: 12px; background: #fff; box-shadow: 0 3px 12px rgba(31,47,89,.025); }
        .dosen-table tbody td { display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; padding: 9px 0; border-top: 1px solid #f0f2f7; text-align: right; }
        .dosen-table tbody td:first-child { display: block; padding: 12px 0 9px; border-top: 0; text-align: left; }
        .dosen-table tbody td:not(:first-child)::before { flex: 0 0 90px; color: #8792a7; content: attr(data-label); font-size: 13px; font-weight: 700; text-align: left; text-transform: uppercase; }
        .dosen-table tbody td.empty-state { display: block; padding: 18px; border: 0; text-align: center; }
        .dosen-table tbody td.empty-state::before { content: none; }
        .dosen-table .sub { text-align: right; }
        .role-dosen .bm-table-wrap { overflow: visible; border: 0; box-shadow: none; background: transparent; }
        .role-dosen table.bm-table { display: block; min-width: 0; }
        .role-dosen .bm-table thead { position: absolute; width: 1px; height: 1px; padding: 0; overflow: hidden; clip: rect(0, 0, 0, 0); white-space: nowrap; border: 0; }
        .role-dosen .bm-table tbody { display: grid; gap: 10px; }
        .role-dosen .bm-table tbody tr { display: grid; padding: 3px 12px; border: 1px solid #e3e8f2; border-radius: 12px; background: #fff; box-shadow: 0 3px 12px rgba(31,47,89,.025); }
        .role-dosen .bm-table tbody tr.selected { border-color: #d8d4ff; }
        .role-dosen .bm-table tbody td { display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; padding: 9px 0; border-top: 1px solid #f0f2f7; text-align: right; }
        .role-dosen .bm-table tbody td:first-child { display: block; padding: 12px 0 9px; border-top: 0; text-align: left; }
        .role-dosen .bm-table tbody td:last-child { align-items: center; }
        .role-dosen .bm-table tbody td:not(:first-child)::before { flex: 0 0 90px; color: #8792a7; content: attr(data-label); font-size: 13px; font-weight: 700; text-align: left; text-transform: uppercase; }
        .role-dosen .bm-table tbody td.empty { display: block; padding: 18px; border: 0; text-align: center; }
        .role-dosen .bm-table tbody td.empty::before { content: none; }
        .role-dosen .bm-table .sub { text-align: right; }
        .role-dosen .dosen-request-person { justify-items: end; text-align: right; }
        .role-dosen .dosen-request-excerpt { max-width: none; text-align: right; }
        .role-dosen .dosen-request-action { min-height: 32px; }
        .role-dosen .history-selection-heading { flex-direction: column; }
        .role-dosen .history-selection-status { justify-items: start; }
        .role-dosen .history-filter-row { align-items: stretch; }
        .role-dosen .history-period { width: 100%; }
        .role-dosen .history-period .bm-input { flex: 1; min-width: 130px; }
        .notification-page-heading { align-items: flex-start; }
    }
    @media (max-width: 390px) {
        .dosen-stats { grid-template-columns: 1fr; }
        .dosen-panel-heading { flex-direction: column; }
        .role-dosen .bm-tabs { max-width: 100%; overflow-x: auto; flex-wrap: nowrap; padding-bottom: 3px; }
        .role-dosen .bm-tab { flex: 0 0 auto; }
        .role-dosen .dosen-request-list-heading { align-items: flex-start; flex-direction: column; gap: 6px; }
        .role-dosen .history-period label { flex: 0 0 100%; }
        .notification-page-heading { flex-direction: column; }
    }
    @media (prefers-reduced-motion: reduce) {
        .role-dosen .dosen-stat, .role-dosen .bm-tab { transition: none; }
    }
</style>
