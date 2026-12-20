<style>
    .kaprodi-activity-page {
        --ka-ink: #1e2b50;
        --ka-muted: #71809f;
        --ka-line: #e3e8f2;
        display: grid;
        width: 100%;
        max-width: 1440px;
        gap: 18px;
        margin: 0 auto;
    }

    .ka-hero {
        position: relative;
        isolation: isolate;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        min-height: 176px;
        overflow: hidden;
        padding: 26px 30px;
        border-radius: 16px;
        color: #fff;
        background: linear-gradient(120deg, #34278f 0%, #5144c5 58%, #756be0 100%);
        box-shadow: 0 12px 30px rgba(50, 40, 155, .14);
    }

    .ka-hero::after {
        position: absolute;
        z-index: -1;
        top: -175px;
        right: 9%;
        width: 260px;
        height: 260px;
        border: 1px solid rgba(255, 255, 255, .14);
        border-radius: 50%;
        box-shadow: 0 0 0 28px rgba(255, 255, 255, .04), 0 0 0 58px rgba(255, 255, 255, .035);
        content: '';
        pointer-events: none;
    }

    .ka-hero-copy { position: relative; z-index: 1; min-width: 0; max-width: 760px; }
    .ka-hero-eyebrow { margin: 0 0 7px; color: #d8d4ff; font-size: 14px; font-weight: 700; letter-spacing: .11em; text-transform: uppercase; }
    .ka-hero h2 { margin: 0; color: #fff; font-size: clamp(25px, 3vw, 32px); line-height: 1.2; letter-spacing: -.03em; }
    .ka-hero-description { max-width: 680px; margin: 9px 0 0; color: #e6e3ff; font-size: 15px; line-height: 1.55; }
    .ka-hero-meta { display: flex; flex-wrap: wrap; gap: 8px 18px; margin-top: 14px; color: #d0ccff; font-size: 14px; }
    .ka-hero-meta span { display: inline-flex; align-items: center; gap: 7px; }
    .ka-hero-meta span::before { width: 5px; height: 5px; border-radius: 50%; background: currentColor; content: ''; }
    .ka-hero-aside { position: relative; z-index: 1; flex: 0 0 auto; min-width: 190px; padding: 16px 18px; border: 1px solid rgba(255, 255, 255, .25); border-radius: 12px; background: rgba(255, 255, 255, .1); }
    .ka-hero-aside-label, .ka-hero-aside-note { display: block; color: #e6e3ff; font-size: 13px; }
    .ka-hero-aside-value { display: block; margin: 4px 0; color: #fff; font-size: 20px; font-weight: 700; }

    .ka-filter-panel { display: grid; grid-template-columns: minmax(0, 1fr) auto; align-items: center; gap: 20px; padding: 18px 20px; border: 1px solid var(--ka-line); border-radius: 14px; background: #fff; box-shadow: 0 4px 16px rgba(31, 47, 89, .025); }
    .ka-filter-heading { margin: 0 0 4px; color: var(--ka-ink); font-size: 17px; font-weight: 700; }
    .ka-filter-description { margin: 0; color: var(--ka-muted); font-size: 14px; }
    .ka-filter-panel .dsh-filter { justify-content: flex-end; gap: 10px; }
    .ka-filter-panel .dsh-filter select { min-width: 180px; min-height: 43px; border-radius: 9px; font-size: 14px; }

    .kaprodi-activity-page .dsh-stat { min-width: 0; padding: 18px 19px; border-radius: 13px; box-shadow: 0 3px 12px rgba(31, 47, 89, .025); }
    .kaprodi-activity-page .dsh-stat .label { font-size: 14px; font-weight: 600; }
    .kaprodi-activity-page .dsh-stat .value { margin: 7px 0 4px; font-size: clamp(25px, 2.4vw, 30px); }
    .kaprodi-activity-page .dsh-stat .sub { font-size: 13px; line-height: 1.4; }
    .kaprodi-activity-page .dsh-card { min-width: 0; padding: 20px; border-radius: 14px; box-shadow: 0 4px 16px rgba(31, 47, 89, .025); }

    .ka-panel-heading { display: flex; align-items: center; justify-content: space-between; gap: 14px; }
    .ka-panel-heading h3 { margin: 0; color: var(--ka-ink); font-size: 17px; }
    .ka-panel-heading p { margin: 4px 0 0; color: var(--ka-muted); font-size: 14px; }
    .ka-count-pill { flex: 0 0 auto; padding: 6px 10px; border: 1px solid #e0ddff; border-radius: 999px; color: #5144bc; background: #f5f4ff; font-size: 13px; font-weight: 600; }
    .ka-table-wrap { margin-top: 16px; overflow-x: auto; border: 1px solid #e6eaf3; border-radius: 11px; }
    .ka-table { width: 100%; min-width: 820px; border-collapse: collapse; text-align: left; }
    .ka-table th { padding: 12px 14px; color: #76839b; background: #f8f9fc; font-size: 12px; font-weight: 700; letter-spacing: .045em; text-transform: uppercase; white-space: nowrap; }
    .ka-table td { padding: 14px; border-top: 1px solid #edf0f5; color: #46536c; font-size: 14px; vertical-align: middle; }
    .ka-table tbody tr:hover { background: #fbfcff; }
    .ka-table .ka-dosen-name { display: block; color: #283451; font-size: 15px; font-weight: 700; }
    .ka-table .ka-dosen-program, .ka-table .ka-cell-note { display: block; margin-top: 4px; color: #8792a7; font-size: 12px; line-height: 1.45; }
    .ka-metric { display: inline-flex; align-items: baseline; gap: 5px; color: #596780; white-space: nowrap; }
    .ka-metric strong { color: var(--ka-ink); font-size: 17px; }
    .ka-tag-status { display: inline-flex; padding: 5px 9px; border-radius: 999px; font-size: 12px; font-weight: 700; white-space: nowrap; }
    .ka-tag-status.is-complete { color: #167648; background: #e8f7ee; }
    .ka-tag-status.is-missing { color: #94651b; background: #fff5de; }
    .ka-action-link { display: inline-flex; align-items: center; gap: 6px; color: #5144c5; font-size: 14px; font-weight: 700; white-space: nowrap; }
    .ka-action-link:hover { text-decoration: underline; }
    .ka-empty-state { padding: 30px 16px !important; color: #74819a !important; text-align: center; }

    .ka-alert { border: 1px solid #f1dfb7; box-shadow: 0 3px 12px rgba(31, 47, 89, .02); }
    .ka-alert.info { border-color: #dedbfa; color: #5144bc; background: #f7f6ff; }
    .ka-guide-card { display: grid; grid-template-columns: 38px minmax(0, 1fr); align-items: start; gap: 14px; }
    .ka-guide-icon { display: grid; width: 38px; height: 38px; place-items: center; border-radius: 11px; color: #5144bc; background: #f0efff; font-size: 18px; font-weight: 800; }
    .ka-guide-card h3 { margin: 0 0 5px; color: var(--ka-ink); font-size: 16px; }
    .ka-guide-card p { margin: 0; color: var(--ka-muted); font-size: 14px; line-height: 1.55; }
    .ka-guide-card p + p { margin-top: 6px; }

    .ka-detail-hero { min-height: 154px; }
    .ka-backlink { display: inline-flex; margin-bottom: 11px; color: #e6e3ff; font-size: 14px; font-weight: 600; }
    .ka-backlink:hover { color: #fff; text-decoration: underline; }
    .ka-detail-profile { display: flex; align-items: flex-start; gap: 18px; }
    .ka-detail-profile .dsh-avatar { flex: 0 0 76px; }
    .ka-detail-profile-copy { min-width: 0; }
    .ka-detail-profile-copy h3 { margin: 0 0 6px; color: var(--ka-ink); font-size: 21px; }
    .ka-detail-profile-copy .meta { margin: 0 0 4px; color: var(--ka-muted); font-size: 14px; line-height: 1.55; }
    .ka-detail-profile-copy .meta:last-child { margin-top: 8px; }
    .ka-week-list { display: grid; gap: 12px; margin: 16px 0; }
    .ka-week-list .dsh-week { gap: 7px; margin: 0; color: #46536c; font-size: 14px; }
    .ka-week-list .bar { height: 12px; background: #eef0f7; }
    .ka-week-list .bar span { background: linear-gradient(90deg, #5144c5, #756be0); }
    .ka-detail-footer { display: flex; justify-content: flex-start; }

    @media (max-width: 900px) {
        .ka-filter-panel { grid-template-columns: 1fr; gap: 13px; }
        .ka-filter-panel .dsh-filter { justify-content: flex-start; }
        .kaprodi-activity-page .dsh-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }

    @media (max-width: 900px) {
        .ka-hero { align-items: flex-start; flex-direction: column; gap: 16px; min-height: 0; padding: 23px 20px; }
        .ka-hero-aside { width: 100%; }
        .ka-table-wrap { overflow: visible; border: 0; }
        .ka-table { display: block; min-width: 0; }
        .ka-table thead { display: none; }
        .ka-table tbody { display: grid; gap: 10px; }
        .ka-table tbody tr { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 5px 14px; padding: 12px 14px; border: 1px solid #e6eaf3; border-radius: 11px; background: #fff; }
        .ka-table td { display: grid; gap: 3px; padding: 7px 0; border: 0; font-size: 13px; }
        .ka-table td::before { color: #8792a7; content: attr(data-label); font-size: 11px; font-weight: 700; letter-spacing: .035em; text-transform: uppercase; }
        .ka-table td:first-child, .ka-table .ka-action-cell { grid-column: 1 / -1; }
        .ka-table .ka-action-cell { justify-items: start; margin-top: 3px; padding-top: 10px; border-top: 1px solid #edf0f5; }
        .ka-table .ka-empty-state { display: block; grid-column: 1 / -1; text-align: center; }
    }

    @media (max-width: 560px) {
        .ka-filter-panel { padding: 16px; }
        .ka-filter-panel .dsh-filter { display: grid; grid-template-columns: 1fr; }
        .ka-filter-panel .dsh-filter select { width: 100%; min-width: 0; }
        .kaprodi-activity-page .dsh-stats { grid-template-columns: 1fr; }
        .ka-panel-heading { align-items: flex-start; flex-direction: column; }
        .ka-detail-profile { flex-direction: column; }
        .ka-guide-card { grid-template-columns: 32px minmax(0, 1fr); gap: 11px; }
        .ka-guide-icon { width: 32px; height: 32px; }
    }
</style>
