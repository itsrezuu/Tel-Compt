<style>
    .kaprodi-dashboard {
        --kp-ink: var(--ink);
        --kp-muted: var(--muted);
        --kp-line: var(--line);
        --kp-purple: var(--primary);
    }

    .dsh-page.kaprodi-dashboard { max-width: 1440px; gap: 18px; }

    .kaprodi-dashboard .kp-hero {
        position: relative;
        isolation: isolate;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 28px;
        min-height: 184px;
        overflow: hidden;
        padding: 28px 30px;
        border: 1px solid rgba(255, 255, 255, .12);
        border-radius: 17px;
        color: #fff;
        background: linear-gradient(120deg, #34278f 0%, #5144c5 58%, #756be0 100%);
        box-shadow: 0 14px 32px rgba(50, 40, 155, .16);
    }

    .kaprodi-dashboard .kp-hero::after {
        position: absolute;
        z-index: -1;
        top: -190px;
        right: 10%;
        width: 270px;
        height: 270px;
        border: 1px solid rgba(255, 255, 255, .14);
        border-radius: 50%;
        box-shadow: 0 0 0 28px rgba(255, 255, 255, .04), 0 0 0 58px rgba(255, 255, 255, .035);
        content: '';
    }

    .kaprodi-dashboard .kp-hero-copy { position: relative; z-index: 1; max-width: 720px; }
    .kaprodi-dashboard .kp-eyebrow,
    .kaprodi-dashboard .kp-section-eyebrow { margin: 0 0 7px; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; }
    .kaprodi-dashboard .kp-eyebrow { color: #d8d4ff; font-size: 15px; }
    .kaprodi-dashboard .kp-section-eyebrow { color: #6659cc; font-size: 14px; }
    .kaprodi-dashboard .kp-hero h2 { margin: 0; color: #fff; font-size: clamp(24px, 3vw, 32px); line-height: 1.2; letter-spacing: -.03em; }
    .kaprodi-dashboard .kp-hero-copy > p:not(.kp-eyebrow) { max-width: 630px; margin: 10px 0 0; color: #eeefff; font-size: 15px; line-height: 1.6; }
    .kaprodi-dashboard .kp-hero-meta { display: flex; align-items: center; flex-wrap: wrap; gap: 10px; margin-top: 18px; color: #d0ccff; font-size: 15px; }
    .kaprodi-dashboard .kp-meta-divider { width: 4px; height: 4px; border-radius: 50%; background: #c7c5ff; }
    .kaprodi-dashboard .kp-hero-action { position: relative; z-index: 1; display: inline-flex; flex: 0 0 auto; align-items: center; justify-content: center; gap: 12px; min-height: 44px; padding: 11px 16px; border: 1px solid rgba(255, 255, 255, .5); border-radius: 10px; color: #342b9c; background: #fff; font-size: 15px; font-weight: 700; box-shadow: 0 8px 20px rgba(23, 22, 91, .13); transition: transform .15s ease, box-shadow .15s ease; }
    .kaprodi-dashboard .kp-hero-action:hover { transform: translateY(-1px); box-shadow: 0 11px 24px rgba(23, 22, 91, .2); }
    .kaprodi-dashboard .kp-hero-action span,
    .kaprodi-dashboard .kp-reading-link span { font-size: 18px; line-height: 1; }

    .kaprodi-dashboard .kp-filter-panel { display: grid; grid-template-columns: minmax(210px, .85fr) minmax(0, 1.15fr); align-items: center; gap: 22px; padding: 20px 22px; border: 1px solid var(--kp-line); border-radius: 14px; background: #fff; box-shadow: 0 4px 16px rgba(31, 47, 89, .025); }
    .kaprodi-dashboard .kp-filter-copy h3,
    .kaprodi-dashboard .kp-section-heading h3 { margin: 0; color: var(--kp-ink); font-size: 17px; font-weight: 700; letter-spacing: -.02em; }
    .kaprodi-dashboard .kp-filter-copy > p:last-child { margin: 5px 0 0; color: var(--kp-muted); font-size: 15px; line-height: 1.5; }
    .kaprodi-dashboard .kp-filter-controls .dsh-filter { justify-content: flex-end; }
    .kaprodi-dashboard .kp-filter-controls .dsh-filter select { width: min(100%, 230px); min-height: 43px; border-radius: 9px; font-size: 15px; }

    .kaprodi-dashboard .kp-stats-section,
    .kaprodi-dashboard .kp-chart-section { display: grid; gap: 14px; }
    .kaprodi-dashboard .kp-section-heading { display: flex; align-items: flex-end; justify-content: space-between; gap: 12px; }
    .kaprodi-dashboard .kp-section-heading .kp-section-eyebrow { margin-bottom: 4px; }
    .kaprodi-dashboard .kp-period-pill { flex: 0 0 auto; padding: 6px 10px; border: 1px solid #e0ddff; border-radius: 999px; color: #5144bc; background: #f5f4ff; font-size: 13px; font-weight: 600; }
    .kaprodi-dashboard .kp-stats-section .dsh-stats { gap: 13px; }
    .kaprodi-dashboard .kp-stats-section .dsh-stat { position: relative; min-width: 0; overflow: hidden; padding: 16px 16px 16px 19px; border-radius: 13px; box-shadow: 0 3px 12px rgba(31, 47, 89, .025); }
    .kaprodi-dashboard .kp-stats-section .dsh-stat::before { position: absolute; inset: 0 auto 0 0; width: 4px; background: #5144c5; content: ''; }
    .kaprodi-dashboard .kp-stats-section .dsh-stat .label { font-size: 15px; font-weight: 600; }
    .kaprodi-dashboard .kp-stats-section .dsh-stat .value { margin: 4px 0 0; color: var(--kp-ink); font-size: 25px; line-height: 1.1; letter-spacing: -.04em; }
    .kaprodi-dashboard .kp-stats-section .dsh-stat .sub { margin-top: 6px; font-size: 14px; line-height: 1.4; }

    .kaprodi-dashboard .kp-chart-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; }
    .kaprodi-dashboard .kp-chart-card { min-width: 0; padding: 20px; border-radius: 14px; box-shadow: 0 4px 16px rgba(31, 47, 89, .025); }
    .kaprodi-dashboard .kp-chart-card-wide { grid-column: 1 / -1; }
    .kaprodi-dashboard .kp-chart-card h3 { font-size: 17px; letter-spacing: -.01em; }
    .kaprodi-dashboard .kp-chart-card .desc { min-height: 38px; margin-bottom: 12px; font-size: 15px; line-height: 1.5; }
    .kaprodi-dashboard .kp-chart-card .dsh-chart { margin-top: auto; }
    .kaprodi-dashboard .kp-chart-card-wide .dsh-hrow { grid-template-columns: minmax(180px, 240px) minmax(0, 1fr) auto; }

    .kaprodi-dashboard .kp-donut-chart { display: flex; align-items: center; justify-content: center; gap: 26px; min-height: 205px; padding: 8px 0; }
    .kaprodi-dashboard .kp-donut-visual { position: relative; display: grid; flex: 0 0 164px; width: 164px; height: 164px; place-items: center; border-radius: 50%; }
    .kaprodi-dashboard .kp-donut-visual::before { position: absolute; inset: 22px; border: 1px solid #eef0f6; border-radius: inherit; background: #fff; content: ''; }
    .kaprodi-dashboard .kp-donut-center { position: relative; z-index: 1; display: grid; gap: 1px; text-align: center; }
    .kaprodi-dashboard .kp-donut-total { color: var(--kp-ink); font-size: 28px; font-weight: 750; line-height: 1.1; letter-spacing: -.04em; }
    .kaprodi-dashboard .kp-donut-caption { color: var(--kp-muted); font-size: 12px; }
    .kaprodi-dashboard .kp-donut-legend { display: grid; flex: 1 1 190px; gap: 10px; max-width: 260px; margin: 0; padding: 0; list-style: none; }
    .kaprodi-dashboard .kp-donut-legend li { display: flex; align-items: center; gap: 8px; color: var(--kp-muted); font-size: 13px; line-height: 1.4; }
    .kaprodi-dashboard .kp-donut-legend i { flex: 0 0 10px; width: 10px; height: 10px; border-radius: 3px; }
    .kaprodi-dashboard .kp-donut-legend strong { margin-left: auto; padding-left: 12px; color: var(--kp-ink); font-size: 13px; }

    .kaprodi-dashboard .kp-grouped-chart { display: grid; gap: 13px; }
    .kaprodi-dashboard .kp-grouped-legend { display: flex; flex-wrap: wrap; gap: 8px 18px; margin: 0; padding: 0; list-style: none; }
    .kaprodi-dashboard .kp-grouped-legend li { display: inline-flex; align-items: center; gap: 7px; color: var(--kp-muted); font-size: 13px; }
    .kaprodi-dashboard .kp-grouped-legend i { width: 10px; height: 10px; border-radius: 3px; }
    .kaprodi-dashboard .kp-grouped-list { display: grid; gap: 9px; }
    .kaprodi-dashboard .kp-grouped-row { display: grid; grid-template-columns: minmax(155px, 230px) minmax(0, 1fr); align-items: center; gap: 16px; padding: 9px 0; border-bottom: 1px solid #eef1f6; }
    .kaprodi-dashboard .kp-grouped-name { overflow-wrap: anywhere; color: var(--kp-ink); font-size: 13px; line-height: 1.35; }
    .kaprodi-dashboard .kp-grouped-values { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; }
    .kaprodi-dashboard .kp-grouped-value { display: grid; grid-template-columns: minmax(0, 1fr) 25px; align-items: center; gap: 7px; }
    .kaprodi-dashboard .kp-grouped-track { display: block; height: 9px; overflow: hidden; border-radius: 999px; background: #edf0f6; }
    .kaprodi-dashboard .kp-grouped-track > span { display: block; height: 100%; border-radius: inherit; }
    .kaprodi-dashboard .kp-grouped-value strong { color: var(--kp-ink); font-size: 12px; text-align: right; }

    .kaprodi-dashboard .kp-response-chart { display: grid; gap: 10px; }
    .kaprodi-dashboard .kp-response-scale { display: grid; grid-template-columns: minmax(150px, 190px) minmax(0, 1fr) 72px; gap: 12px; color: #8a95a8; font-size: 11px; }
    .kaprodi-dashboard .kp-response-scale-values { display: flex; grid-column: 2; justify-content: space-between; gap: 8px; }
    .kaprodi-dashboard .kp-response-list { display: grid; gap: 13px; margin: 0; padding: 0; list-style: none; }
    .kaprodi-dashboard .kp-response-row { display: grid; grid-template-columns: minmax(150px, 190px) minmax(0, 1fr) 72px; align-items: center; gap: 12px; }
    .kaprodi-dashboard .kp-response-name { overflow-wrap: anywhere; color: var(--kp-ink); font-size: 12px; line-height: 1.4; }
    .kaprodi-dashboard .kp-response-meter { display: block; min-width: 0; height: 10px; overflow: hidden; border-radius: 999px; background: repeating-linear-gradient(90deg, #edf0f6 0, #edf0f6 calc(25% - 1px), #fff calc(25% - 1px), #fff 25%); box-shadow: inset 0 0 0 1px #e8ebf3; }
    .kaprodi-dashboard .kp-response-fill { display: block; height: 100%; min-width: 3px; border-radius: inherit; }
    .kaprodi-dashboard .kp-response-value { min-width: 56px; padding: 5px 8px; border-radius: 7px; color: #3e36a8; background: #f1f0ff; font-size: 12px; text-align: right; white-space: nowrap; }
    .kaprodi-dashboard .kp-response-caption { margin: 1px 0 0; color: var(--kp-muted); font-size: 12px; }

    .kaprodi-dashboard .kp-reading-note { display: grid; grid-template-columns: 38px minmax(0, 1fr) auto; align-items: center; gap: 16px; padding: 20px 22px; border: 1px solid #e2e2fb; border-radius: 14px; background: linear-gradient(110deg, #fff 0%, #fafaff 100%); }
    .kaprodi-dashboard .kp-reading-icon { display: grid; width: 38px; height: 38px; place-items: center; border-radius: 12px; color: #5144bc; background: #efedff; font-size: 18px; font-weight: 800; }
    .kaprodi-dashboard .kp-reading-copy .kp-section-eyebrow { margin-bottom: 4px; }
    .kaprodi-dashboard .kp-reading-copy h3 { margin: 0; color: var(--kp-ink); font-size: 17px; }
    .kaprodi-dashboard .kp-reading-copy > p:last-child { margin: 5px 0 0; color: var(--kp-muted); font-size: 15px; line-height: 1.55; }
    .kaprodi-dashboard .kp-reading-link { display: inline-flex; align-items: center; gap: 7px; padding: 9px 11px; border-radius: 8px; color: #5144bc; font-size: 15px; font-weight: 700; white-space: nowrap; }
    .kaprodi-dashboard .kp-reading-link:hover { background: #f1f0ff; }

    @media (max-width: 960px) {
        .kaprodi-dashboard .kp-filter-panel { grid-template-columns: 1fr; gap: 14px; }
        .kaprodi-dashboard .kp-filter-controls .dsh-filter { justify-content: flex-start; }
        .kaprodi-dashboard .kp-chart-grid { grid-template-columns: 1fr; }
        .kaprodi-dashboard .kp-chart-card .desc { min-height: 0; }
    }

    @media (max-width: 640px) {
        .kaprodi-dashboard .kp-hero { align-items: flex-start; flex-direction: column; gap: 18px; min-height: 0; padding: 23px 19px; border-radius: 15px; }
        .kaprodi-dashboard .kp-hero::after { top: -155px; right: -150px; width: 300px; height: 300px; }
        .kaprodi-dashboard .kp-hero h2 { font-size: 26px; }
        .kaprodi-dashboard .kp-hero-action { width: 100%; }
        .kaprodi-dashboard .kp-filter-panel { padding: 17px; }
        .kaprodi-dashboard .kp-filter-controls .dsh-filter { display: grid; grid-template-columns: 1fr; }
        .kaprodi-dashboard .kp-filter-controls .dsh-filter select { width: 100%; max-width: none; }
        .kaprodi-dashboard .kp-section-heading { align-items: flex-start; flex-direction: column; }
        .kaprodi-dashboard .kp-stats-section .dsh-stats { grid-template-columns: 1fr 1fr; }
        .kaprodi-dashboard .kp-stats-section .dsh-stat { padding: 16px 12px 15px 16px; }
        .kaprodi-dashboard .kp-stats-section .dsh-stat .value { font-size: 22px; overflow-wrap: anywhere; }
        .kaprodi-dashboard .kp-chart-card-wide .dsh-hrow { grid-template-columns: minmax(0, 1fr) auto; }
        .kaprodi-dashboard .kp-reading-note { grid-template-columns: 38px minmax(0, 1fr); gap: 12px; padding: 17px; }
        .kaprodi-dashboard .kp-reading-link { grid-column: 2; justify-self: start; padding-left: 0; }
        .kaprodi-dashboard .kp-donut-chart { flex-direction: column; gap: 16px; }
        .kaprodi-dashboard .kp-donut-legend { width: 100%; max-width: 280px; }
        .kaprodi-dashboard .kp-grouped-row { grid-template-columns: 1fr; gap: 8px; }
        .kaprodi-dashboard .kp-response-scale { grid-template-columns: 1fr; gap: 0; }
        .kaprodi-dashboard .kp-response-scale-spacer,
        .kaprodi-dashboard .kp-response-scale-end { display: none; }
        .kaprodi-dashboard .kp-response-scale-values { grid-column: 1; }
        .kaprodi-dashboard .kp-response-row { grid-template-columns: minmax(0, 1fr) auto; gap: 7px 10px; }
        .kaprodi-dashboard .kp-response-name { grid-column: 1; }
        .kaprodi-dashboard .kp-response-value { grid-column: 2; grid-row: 1; }
        .kaprodi-dashboard .kp-response-meter { grid-column: 1 / -1; grid-row: 2; }
    }

    @media (max-width: 390px) {
        .kaprodi-dashboard .kp-stats-section .dsh-stats { grid-template-columns: 1fr; }
    }
</style>
