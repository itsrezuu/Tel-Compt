<style>
    .admin-hima {
        --admin-purple: #5144c5;
        --admin-purple-dark: #4236ac;
        --admin-purple-soft: #f0efff;
        --sidebar-bg: #34278f;
        --sidebar-active: rgba(255, 255, 255, .16);
        --sidebar-hover: rgba(255, 255, 255, .08);
        --sidebar-text: #dedbff;
        --primary: var(--admin-purple);
        --primary-dark: var(--admin-purple-dark);
        --ink: #1e2b50;
        --muted: #71809f;
        --line: #e3e8f2;
        --surface: #fff;
        --page: #f6f7fb;
        --sidebar-w: 222px;
        --topbar-h: 65px;
        --admin-shadow: 0 6px 20px rgba(31, 47, 89, .04);
    }

    html, body { min-height: 100%; margin: 0; padding: 0; }
    *, *::before, *::after { box-sizing: border-box; }
    body.admin-hima { color: var(--ink); background: var(--page); font: 16px/1.55 'Inter', system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif; -webkit-font-smoothing: antialiased; }
    .admin-hima a { color: inherit; text-decoration: none; }
    .admin-hima button, .admin-hima input, .admin-hima textarea, .admin-hima select { font: inherit; }
    .admin-hima button { cursor: pointer; }
    .admin-hima :focus-visible { outline: 2px solid var(--admin-purple); outline-offset: 2px; }

    /* Shell */
    .admin-hima .sidebar { position: fixed; inset: 0 auto 0 0; z-index: 40; display: flex; width: var(--sidebar-w); flex-direction: column; overflow-y: auto; padding: 26px 14px 20px; color: var(--sidebar-text); background: var(--sidebar-bg); transition: transform .2s ease; }
    .admin-hima .brand { margin: 0 0 22px; padding: 0 12px; }
    .admin-hima .brand-name { color: #fff; font-size: 22px; font-weight: 700; letter-spacing: .2px; line-height: 1.2; }
    .admin-hima .brand-sub { margin-top: 5px; color: var(--sidebar-text); font-size: 15px; }
    .admin-hima .role-badge { margin: 0 0 20px; padding: 10px 12px; border-radius: 9px; color: #fff; background: var(--sidebar-active); font-size: 15px; font-weight: 600; }
    .admin-hima .nav { display: flex; flex-direction: column; gap: 5px; }
    .admin-hima .nav-link { display: flex; align-items: center; gap: 11px; min-height: 46px; padding: 10px 12px; border-radius: 9px; color: var(--sidebar-text); font-size: 16px; transition: background .15s ease, color .15s ease; }
    .admin-hima .nav-link svg { width: 19px; height: 19px; flex: 0 0 19px; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
    .admin-hima .nav-link:hover { color: #fff; background: var(--sidebar-hover); }
    .admin-hima .nav-link.active { color: #fff; background: var(--sidebar-active); font-weight: 700; box-shadow: 0 4px 12px rgba(19, 12, 87, .16); }
    .admin-hima .sidebar-footer { margin-top: auto; padding: 20px 12px 0; border-top: 1px solid rgba(255,255,255,.16); }
    .admin-hima .sidebar-footer .name { color: #fff; font-size: 15px; font-weight: 700; }
    .admin-hima .sidebar-footer .meta { margin-top: 5px; font-size: 15px; }
    .admin-hima .logout-btn { padding: 0; border: 0; color: inherit; background: none; font-size: 15px; }
    .admin-hima .logout-btn:hover { color: #fff; text-decoration: underline; }
    .admin-hima .main { display: flex; min-height: 100vh; flex-direction: column; margin-left: var(--sidebar-w); }
    .admin-hima .topbar { position: sticky; top: 0; z-index: 30; display: flex; height: var(--topbar-h); flex: 0 0 var(--topbar-h); align-items: center; justify-content: space-between; padding: 0 28px; border-bottom: 1px solid var(--line); background: var(--surface); }
    .admin-hima .topbar-left, .admin-hima .topbar-right { display: flex; align-items: center; gap: 12px; }
    .admin-hima .topbar-title { margin: 0; color: #293653; font-size: 16px; font-weight: 700; }
    .admin-hima .menu-toggle { display: none; width: 38px; height: 38px; align-items: center; justify-content: center; border: 1px solid var(--line); border-radius: 9px; color: var(--ink); background: #fff; }
    .admin-hima .menu-toggle svg { width: 20px; height: 20px; fill: none; stroke: currentColor; stroke-width: 2; stroke-linecap: round; }
    .admin-hima .bell { position: relative; display: inline-flex; width: 38px; height: 38px; align-items: center; justify-content: center; border: 0; border-radius: 50%; color: var(--muted); background: none; }
    .admin-hima .bell:hover { color: var(--ink); background: var(--page); }
    .admin-hima .bell svg { width: 20px; height: 20px; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
    .admin-hima .bell .dot { position: absolute; top: -2px; right: -4px; display: grid; min-width: 19px; height: 19px; place-items: center; padding: 0 4px; transform: none; border: 2px solid #fff; border-radius: 999px; color: #fff; background: #dc4c5e; font-size: 13px; font-weight: 700; line-height: 1; }
    .admin-hima .profile { display: flex; align-items: center; gap: 9px; color: var(--muted); font-size: 15px; }
    .admin-hima .avatar { display: grid; width: 36px; height: 36px; flex: 0 0 36px; place-items: center; border-radius: 50%; color: var(--admin-purple); background: #eeedff; font-size: 14px; font-weight: 800; }
    .admin-hima .content { width: 100%; flex: 1; padding: 30px clamp(18px, 2.4vw, 34px) 26px; }
    .admin-hima .flash { margin-bottom: 18px; padding: 12px 15px; border: 1px solid transparent; border-radius: 10px; font-size: 15px; box-shadow: 0 3px 10px rgba(31,47,89,.025); }
    .admin-hima .flash.success { border-color: #ccebd7; color: #17643d; background: #effaf4; }
    .admin-hima .flash.error { border-color: #f2cbd0; color: #a13a4b; background: #fff4f5; }
    .admin-hima .overlay { position: fixed; inset: 0; z-index: 35; display: none; background: rgba(15,18,50,.45); }

    /* Shared page heading, filters, buttons, cards and forms */
    .admin-hima .page-head, .admin-hima .vh-head, .admin-hima .rv-head, .admin-hima .kc-head, .admin-hima .kf-head { margin: 0 0 20px; }
    .admin-hima .page-head h2, .admin-hima .vh-head h2, .admin-hima .rv-head h2, .admin-hima .kc-head h2, .admin-hima .kf-head h2 { margin: 0 0 6px; color: var(--ink); font-size: clamp(24px, 2.4vw, 30px); font-weight: 750; letter-spacing: -.03em; line-height: 1.2; }
    .admin-hima .page-head p, .admin-hima .vh-head p, .admin-hima .rv-head p, .admin-hima .kc-head p, .admin-hima .kf-head p { margin: 0; color: var(--muted); font-size: 16px; line-height: 1.6; }
    .admin-hima .page-head p a, .admin-hima .rv-head > a { color: var(--admin-purple); font-weight: 700; }
    .admin-hima .toolbar { display: flex; align-items: center; justify-content: space-between; gap: 14px; flex-wrap: wrap; margin: 20px 0; }
    .admin-hima .toolbar .count { color: #596783; font-size: 15px; font-weight: 700; }
    .admin-hima .btn, .admin-hima .btn-primary, .admin-hima .btn-ghost, .admin-hima .btn-danger, .admin-hima .dsh-btn, .admin-hima .kc-add, .admin-hima .kf-actions a, .admin-hima .kf-actions button { display: inline-flex; min-height: 44px; align-items: center; justify-content: center; gap: 8px; padding: 10px 15px; border: 1px solid transparent; border-radius: 9px; font-size: 15px; font-weight: 700; transition: background .15s ease, border-color .15s ease, transform .15s ease; }
    .admin-hima .btn-primary, .admin-hima .btn.btn-primary, .admin-hima .dsh-btn.primary, .admin-hima .kc-add, .admin-hima .kf-actions button { border-color: var(--admin-purple); color: #fff; background: var(--admin-purple); }
    .admin-hima .btn-primary:hover, .admin-hima .btn.btn-primary:hover, .admin-hima .dsh-btn.primary:hover, .admin-hima .kc-add:hover, .admin-hima .kf-actions button:hover { border-color: var(--admin-purple-dark); background: var(--admin-purple-dark); }
    .admin-hima .btn-ghost, .admin-hima .dsh-btn, .admin-hima .kf-actions a { border-color: var(--line); color: #45536e; background: #fff; }
    .admin-hima .btn-ghost:hover, .admin-hima .dsh-btn:hover, .admin-hima .kf-actions a:hover { border-color: #cbc7f5; color: var(--admin-purple); background: #faf9ff; }
    .admin-hima .btn-danger { border-color: #c84455; color: #fff; background: #c84455; }
    .admin-hima .btn-danger:hover { background: #a93647; }
    .admin-hima .btn-primary svg { width: 17px; height: 17px; }
    .admin-hima .search-label, .admin-hima .vh-search label, .admin-hima .kc-search label { display: block; margin-bottom: 7px; color: #46536c; font-size: 15px; font-weight: 700; }
    .admin-hima .search-box, .admin-hima .kc-search { position: relative; }
    .admin-hima .search-box { max-width: 720px; margin: 0 0 20px; }
    .admin-hima .search-row { display: flex; max-width: 760px; align-items: flex-start; gap: 10px; margin: 0 0 20px; }
    .admin-hima .search-row .search-box { flex: 1 1 auto; margin: 0; }
    .admin-hima .search-box svg { position: absolute; top: 50%; left: 14px; width: 18px; height: 18px; transform: translateY(-50%); fill: none; stroke: var(--muted); stroke-width: 2; stroke-linecap: round; pointer-events: none; }
    .admin-hima .search-box input, .admin-hima .vh-search input, .admin-hima .kc-search input { width: 100%; min-width: 0; min-height: 46px; padding: 10px 13px; border: 1px solid #dbe2ef; border-radius: 9px; color: var(--ink); background: #fff; font: inherit; }
    .admin-hima .search-row > input { flex: 1 1 auto; }
    .admin-hima .search-box input { padding-left: 42px; }
    .admin-hima .search-box input:focus, .admin-hima .vh-search input:focus, .admin-hima .kc-search input:focus { border-color: #aaa2f1; outline: 3px solid rgba(81,68,197,.12); }
    .admin-hima .search-submit, .admin-hima .search-clear { display: inline-flex; min-height: 46px; align-items: center; justify-content: center; padding: 10px 15px; border: 1px solid #dedbfa; border-radius: 9px; color: var(--admin-purple); background: #f7f6ff; font-size: 15px; font-weight: 700; white-space: nowrap; }
    .admin-hima .search-submit { color: #fff; background: var(--admin-purple); }
    .admin-hima .search-submit:hover { background: var(--admin-purple-dark); }
    .admin-hima .search-clear:hover { background: #efedff; }
    .admin-hima .tabs, .admin-hima .vh-tabs, .admin-hima .kc-tabs { display: flex; gap: 8px; flex-wrap: wrap; margin: 18px 0; }
    .admin-hima .tab, .admin-hima .vh-tabs a, .admin-hima .kc-tabs a { display: inline-flex; min-height: 42px; align-items: center; gap: 7px; padding: 9px 13px; border: 1px solid #e1e6f0; border-radius: 9px; color: #62708a; background: #fff; font-size: 15px; font-weight: 600; transition: background .15s ease, border-color .15s ease, color .15s ease; }
    .admin-hima .tab:hover, .admin-hima .vh-tabs a:hover, .admin-hima .kc-tabs a:hover { border-color: #d3cff9; color: var(--admin-purple); background: #faf9ff; }
    .admin-hima .tab.active, .admin-hima .vh-tabs a.active, .admin-hima .kc-tabs a.active { border-color: #d8d4ff; color: var(--admin-purple); background: #f3f2ff; font-weight: 700; }
    .admin-hima .card, .admin-hima .form-card, .admin-hima .rv-card, .admin-hima .kf-card { min-width: 0; padding: 22px; border: 1px solid var(--line); border-radius: 14px; background: #fff; box-shadow: var(--admin-shadow); }
    .admin-hima .card, .admin-hima .rv-card { margin: 0 0 16px; }
    .admin-hima .card h3, .admin-hima .form-card h3, .admin-hima .rv-card h3 { margin: 0 0 14px; color: var(--ink); font-size: 20px; font-weight: 700; }
    .admin-hima .detail { display: grid; grid-template-columns: minmax(130px, 190px) minmax(0,1fr); gap: 12px 18px; margin: 0; color: #3c4963; font-size: 16px; }
    .admin-hima .detail dt { color: #77839a; font-weight: 600; }
    .admin-hima .detail dd { min-width: 0; margin: 0; overflow-wrap: anywhere; }
    .admin-hima .detail a, .admin-hima .link, .admin-hima .dsh-link { color: var(--admin-purple); font-weight: 700; }
    .admin-hima .detail a:hover, .admin-hima .link:hover, .admin-hima .dsh-link:hover { text-decoration: underline; }
    .admin-hima .hint-text, .admin-hima .hint, .admin-hima .note, .admin-hima .kc-note { color: var(--muted); font-size: 15px; line-height: 1.6; }
    .admin-hima .info-banner, .admin-hima .dsh-alert { display: flex; align-items: flex-start; gap: 12px; padding: 15px 18px; border: 1px solid #dedbfa; border-radius: 12px; color: #5449b6; background: #f7f6ff; }
    .admin-hima .info-banner svg, .admin-hima .dsh-alert svg { width: 20px; height: 20px; flex: 0 0 20px; margin-top: 2px; fill: none; stroke: currentColor; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
    .admin-hima .info-banner .title, .admin-hima .dsh-alert strong { color: #5144bc; font-size: 15px; font-weight: 700; }
    .admin-hima .info-banner .desc, .admin-hima .dsh-alert p { margin: 3px 0 0; color: #707e98; font-size: 15px; line-height: 1.55; }
    .admin-hima .dsh-alert.warn { border-color: #f2dfad; color: #94651b; background: #fff8e8; }
    .admin-hima .dsh-alert.warn strong { color: #94651b; }
    .admin-hima .dsh-alert.warn p { color: #786746; }
    .admin-hima .error-summary { margin-bottom: 18px; padding: 12px 14px; border: 1px solid #f2cbd0; border-radius: 10px; color: #a13a4b; background: #fff4f5; font-size: 15px; }
    .admin-hima .field, .admin-hima .kf-field { margin-bottom: 17px; }
    .admin-hima .field label, .admin-hima .kf-field label, .admin-hima .rv-field label { display: block; margin-bottom: 7px; color: #46536c; font-size: 15px; font-weight: 700; }
    .admin-hima .field input[type="text"], .admin-hima .field input[type="url"], .admin-hima .field input[type="date"], .admin-hima .field select, .admin-hima .field textarea, .admin-hima .kf-field input, .admin-hima .kf-field select, .admin-hima .kf-field textarea, .admin-hima .rv-field textarea { width: 100%; min-height: 45px; padding: 10px 12px; border: 1px solid #dbe2ef; border-radius: 9px; color: var(--ink); background: #fff; font: inherit; }
    .admin-hima .field textarea, .admin-hima .kf-field textarea, .admin-hima .rv-field textarea { min-height: 120px; resize: vertical; line-height: 1.6; }
    .admin-hima .kf-field .large { min-height: 250px; }
    .admin-hima .field input:focus, .admin-hima .field select:focus, .admin-hima .field textarea:focus, .admin-hima .kf-field input:focus, .admin-hima .kf-field select:focus, .admin-hima .kf-field textarea:focus, .admin-hima .rv-field textarea:focus { border-color: #aaa2f1; outline: 3px solid rgba(81,68,197,.12); }
    .admin-hima .field.has-error input, .admin-hima .field.has-error select, .admin-hima .field.has-error textarea { border-color: #c84455; }
    .admin-hima .field .error-text, .admin-hima .kf-error, .admin-hima .rv-error { display: block; margin-top: 6px; color: #a13a4b; font-size: 15px; }
    .admin-hima .field .hint, .admin-hima .form-hint, .admin-hima .kf-field small { display: block; margin-top: 6px; color: var(--muted); font-size: 15px; }
    .admin-hima .grid-2, .admin-hima .kf-grid { display: grid; grid-template-columns: repeat(2,minmax(0,1fr)); gap: 0 16px; }
    .admin-hima .kf-grid { gap: 16px; }
    .admin-hima .kf-field { display: grid; gap: 6px; margin: 0; }
    .admin-hima .kf-field.full { grid-column: 1 / -1; }
    .admin-hima .form-actions, .admin-hima .actions, .admin-hima .rv-actions, .admin-hima .kf-actions { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; margin-top: 6px; }
    .admin-hima .form-actions .btn { min-width: 145px; }
    .admin-hima .rv-actions { margin-top: 18px; }
    .admin-hima .rv-actions button { display: inline-flex; min-width: 170px; width: auto; min-height: 44px; align-items: center; justify-content: center; padding: 10px 14px; border: 1px solid var(--admin-purple); border-radius: 9px; color: #fff; background: var(--admin-purple); font: inherit; font-weight: 700; white-space: normal; }
    .admin-hima .rv-actions button:hover { background: var(--admin-purple-dark); }
    .admin-hima .rv-actions .danger { border-color: #c84455; background: #c84455; }
    .admin-hima .rv-actions .danger:hover { background: #a93647; }
    .admin-hima .rv-check { display: flex; align-items: flex-start; gap: 10px; margin: 13px 0; color: #3f4c65; font-size: 15px; }
    .admin-hima .rv-check input { width: 17px; height: 17px; flex: 0 0 17px; margin-top: 3px; accent-color: var(--admin-purple); }

    /* Dashboard */
    .admin-hima .dsh-page { display: grid; max-width: 1450px; gap: 18px; margin: 0 auto; }
    .admin-hima .dsh-head { display: flex; align-items: flex-end; justify-content: space-between; gap: 16px; flex-wrap: wrap; }
    .admin-hima .dsh-head h2 { margin: 0 0 6px; color: var(--ink); font-size: clamp(25px,2.4vw,31px); font-weight: 750; letter-spacing: -.03em; }
    .admin-hima .dsh-head p { margin: 0; color: var(--muted); font-size: 15px; }
    .admin-hima .dsh-head .dsh-eyebrow { margin: 0 0 5px; color: #7165d5; font-size: 14px; font-weight: 800; letter-spacing: .09em; text-transform: uppercase; }
    .admin-hima .dsh-date { color: #71809f; font-size: 15px; font-weight: 600; }
    .admin-hima .dsh-hero {
        position: relative; display: flex; min-height: 184px; align-items: center; justify-content: space-between; gap: 24px;
        padding: 28px 30px; overflow: hidden; border-radius: 17px; color: #fff;
        background: linear-gradient(120deg, #34278f 0%, #5144c5 58%, #756be0 100%);
        box-shadow: 0 14px 32px rgba(50,40,155,.16);
    }
    .admin-hima .dsh-hero::after {
        position: absolute; top: -190px; right: 10%; width: 270px; height: 270px;
        border: 1px solid rgba(255,255,255,.14); border-radius: 50%;
        box-shadow: 0 0 0 28px rgba(255,255,255,.04), 0 0 0 58px rgba(255,255,255,.035);
        content: ''; pointer-events: none;
    }
    .admin-hima .dsh-hero-copy { position: relative; z-index: 1; min-width: 0; }
    .admin-hima .dsh-hero h2 { margin: 0; color: #fff; line-height: 1.2; letter-spacing: -.03em; }
    .admin-hima .dsh-hero .dsh-eyebrow { color: #d8d4ff; }
    .admin-hima .dsh-hero-copy > p:not(.dsh-eyebrow) { max-width: 620px; margin: 10px 0 0; color: #e6e3ff; font-size: var(--type-body); }
    .admin-hima .dsh-hero-copy > .dsh-hero-date { margin-top: 9px; color: #d0ccff; font-size: var(--type-caption); }
    .admin-hima .dsh-stats { display: grid; grid-template-columns: repeat(4,minmax(0,1fr)); gap: 12px; }
    .admin-hima .dsh-stat { position: relative; display: flex; min-width: 0; align-items: flex-start; gap: 12px; padding: 16px; overflow: hidden; border: 1px solid var(--line); border-radius: 13px; background: #fff; box-shadow: var(--admin-shadow); }
    .admin-hima .dsh-stat-link { transition: transform .16s ease, border-color .16s ease, box-shadow .16s ease; }
    .admin-hima .dsh-stat-link:hover { transform: translateY(-2px); border-color: #cdc9f6; box-shadow: 0 10px 24px rgba(48,37,140,.08); }
    .admin-hima .dsh-stat-icon { display: grid; width: 36px; height: 36px; flex: 0 0 36px; place-items: center; border-radius: 10px; color: var(--admin-purple); background: var(--admin-purple-soft); }
    .admin-hima .dsh-stat-icon svg { width: 19px; height: 19px; fill: none; stroke: currentColor; stroke-width: 1.7; stroke-linecap: round; stroke-linejoin: round; }
    .admin-hima .dsh-stat-icon.icon-teal { color: #187e89; background: #e7f8f7; }
    .admin-hima .dsh-stat-icon.icon-amber { color: #9b6b18; background: #fff5df; }
    .admin-hima .dsh-stat-icon.icon-green { color: #28734b; background: #eaf7ef; }
    .admin-hima .dsh-stat-copy { min-width: 0; }
    .admin-hima .dsh-stat-copy > span { display: block; }
    .admin-hima .dsh-stat .label { color: #65738e; font-size: 15px; font-weight: 600; }
    .admin-hima .dsh-stat .value { margin: 3px 0 2px; color: #1e2b50; font-size: 34px; font-weight: 750; line-height: 1.08; letter-spacing: -.04em; }
    .admin-hima .dsh-stat .sub { color: #78859d; font-size: 15px; }
    .admin-hima .dsh-alert { margin: 0; }
    .admin-hima .dsh-card { min-width: 0; padding: 20px; border: 1px solid var(--line); border-radius: 14px; background: #fff; box-shadow: var(--admin-shadow); }
    .admin-hima .dsh-card h3 { margin: 0 0 5px; color: var(--ink); font-size: 18px; font-weight: 750; letter-spacing: -.01em; }
    .admin-hima .dsh-card .desc { margin: 0 0 14px; color: #78859d; font-size: 15px; line-height: 1.55; }
    .admin-hima .dsh-legend, .admin-hima .dsh-donut-legend { font-size: 15px; }
    .admin-hima .dsh-col-label, .admin-hima .dsh-chart-empty, .admin-hima .dsh-hrow, .admin-hima .dsh-col-val { font-size: 15px; }
    .admin-hima .dsh-card p.text { color: #53617a; font-size: 15px; }
    .admin-hima .dsh-grid-2 { display: grid; grid-template-columns: repeat(2,minmax(0,1fr)); gap: 16px; align-items: stretch; }
    .admin-hima .dsh-card .btn-row { margin-top: 15px; }
    .admin-hima .dsh-table-wrap, .admin-hima .table-wrap, .admin-hima .vh-table, .admin-hima .kc-table { overflow-x: auto; border: 1px solid #e2e8f2; border-radius: 12px; background: #fff; box-shadow: 0 3px 12px rgba(31,47,89,.025); }
    .admin-hima table.dsh-table, .admin-hima table.lomba-table, .admin-hima table.data-table, .admin-hima .vh-table table, .admin-hima .kc-table table { width: 100%; min-width: 720px; border-collapse: collapse; text-align: left; }
    .admin-hima .dsh-table th, .admin-hima .lomba-table th, .admin-hima .data-table th, .admin-hima .vh-table th, .admin-hima .kc-table th { padding: 12px 15px; border: 0; color: #71809a; background: #f8f9fc; font-size: 14px; font-weight: 700; letter-spacing: .03em; text-transform: uppercase; }
    .admin-hima .dsh-table td, .admin-hima .lomba-table td, .admin-hima .data-table td, .admin-hima .vh-table td, .admin-hima .kc-table td { padding: 15px; border-top: 1px solid #edf0f5; color: #46536c; font-size: 15px; vertical-align: middle; }
    .admin-hima .dsh-table tbody tr:first-child td, .admin-hima .lomba-table tbody tr:first-child td, .admin-hima .data-table tbody tr:first-child td { border-top: 0; }
    .admin-hima .dsh-table .strong, .admin-hima .lomba-table .judul, .admin-hima .data-table .judul, .admin-hima .kc-table .title { color: #283451; font-weight: 700; }
    .admin-hima .lomba-table .penyelenggara, .admin-hima .data-table .sub, .admin-hima .kc-table small { display: block; margin-top: 3px; color: #76829a; font-size: 15px; font-weight: 400; }
    .admin-hima .dsh-table .empty, .admin-hima .lomba-table .empty, .admin-hima .data-table .empty { padding: 24px; color: var(--muted); text-align: center; }
    .admin-hima .dsh-badge, .admin-hima .badge, .admin-hima .vh-badge, .admin-hima .rv-status, .admin-hima .kc-badge { display: inline-flex; align-items: center; padding: 5px 9px; border: 0; border-radius: 999px; color: #56627a; background: #eef1f7; font-size: 14px; font-weight: 700; line-height: 1.25; }
    .admin-hima .dsh-badge.menunggu, .admin-hima .badge.waiting, .admin-hima .badge.draft, .admin-hima .vh-badge:not(.done):not(.rejected), .admin-hima .rv-status.waiting { color: #8a5c16; background: #fff4d9; }
    .admin-hima .dsh-badge.diproses, .admin-hima .badge.process { color: #3d59a4; background: #edf2ff; }
    .admin-hima .badge.draft { color: #5a637b; background: #eff1f6; }
    .admin-hima .dsh-badge.disetujui, .admin-hima .dsh-badge.ditanggapi, .admin-hima .dsh-badge.selesai, .admin-hima .dsh-badge.dipublikasikan, .admin-hima .badge.published, .admin-hima .vh-badge.done, .admin-hima .rv-status.success, .admin-hima .kc-badge:not(.draft) { color: #17643d; background: #e8f7ee; }
    .admin-hima .dsh-badge.ditolak, .admin-hima .badge.rejected, .admin-hima .vh-badge.rejected, .admin-hima .rv-status.rejected { color: #a13a4b; background: #fdecef; }
    .admin-hima .aksi, .admin-hima .kc-action { display: flex; align-items: center; gap: 10px; white-space: nowrap; }
    .admin-hima .aksi a, .admin-hima .aksi button.link, .admin-hima .kc-action a, .admin-hima .kc-action button, .admin-hima .vh-table a { border: 0; padding: 0; color: var(--admin-purple); background: none; font: inherit; font-weight: 700; cursor: pointer; }
    .admin-hima .aksi a:hover, .admin-hima .aksi button.link:hover, .admin-hima .kc-action a:hover, .admin-hima .kc-action button:hover, .admin-hima .vh-table a:hover { text-decoration: underline; }
    .admin-hima .aksi form, .admin-hima .kc-action form { display: inline; margin: 0; }
    .admin-hima .table-foot, .admin-hima .vh-foot, .admin-hima .kc-footer { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; margin-top: 16px; color: var(--muted); font-size: 15px; }
    .admin-hima .table-foot .info, .admin-hima .kc-footer { color: var(--muted); font-size: 15px; }
    .admin-hima .note, .admin-hima .kc-note { margin: 18px 0 0; }
    .admin-hima .pager { display: flex; align-items: center; gap: 7px; flex-wrap: wrap; }
    .admin-hima .pager a, .admin-hima .pager span { display: inline-flex; min-width: 38px; height: 40px; align-items: center; justify-content: center; padding: 0 12px; border: 1px solid var(--line); border-radius: 9px; color: #526078; background: #fff; font-size: 15px; font-weight: 700; }
    .admin-hima .pager a:hover { border-color: #c9c5f6; color: var(--admin-purple); }
    .admin-hima .pager .current { border-color: var(--admin-purple); color: #fff; background: var(--admin-purple); }
    .admin-hima .pager .disabled { color: #8792a7; background: #f0f2f7; }
    .admin-hima .pager .gap { border: 0; background: none; }

    /* Review and content screens */
    .admin-hima .rv-head { position: relative; display: flex; align-items: flex-start; justify-content: space-between; gap: 18px; flex-wrap: wrap; }
    .admin-hima .rv-head > a { display: inline-flex; margin-top: 10px; color: var(--admin-purple); font-size: 15px; font-weight: 700; }
    .admin-hima .rv-status { margin: 0 0 16px; }
    .admin-hima .rv-grid { display: grid; grid-template-columns: repeat(2,minmax(0,1fr)); gap: 14px; }
    .admin-hima .rv-card { margin: 0 0 14px; }
    .admin-hima .rv-card h4 { margin: 0 0 10px; color: #303d5b; font-size: 17px; }
    .admin-hima .rv-card p { color: #53617a; font-size: 15px; line-height: 1.65; }
    .admin-hima .rv-document-group { margin-top: 16px; color: #46536c; }
    .admin-hima .rv-file { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin: 9px 0 14px; padding: 13px; border: 1px dashed #cfd7e6; border-radius: 10px; color: #46536c; background: #fbfcff; overflow-wrap: anywhere; }
    .admin-hima .rv-file:hover { border-color: #bdb7f0; background: #faf9ff; }
    .admin-hima .rv-file strong { color: var(--admin-purple); }
    .admin-hima .rv-section-heading { margin-bottom: 16px; }
    .admin-hima .rv-section-heading h3 { margin-bottom: 5px; }
    .admin-hima .rv-section-heading p { margin: 0; color: var(--muted); font-size: 15px; }
    .admin-hima .rv-check small { display: block; margin-top: 3px; color: #77839a; font-size: 15px; font-weight: 400; }
    .admin-hima .rv-muted { color: var(--muted); }
    .admin-hima .rv-field { display: grid; gap: 7px; margin: 17px 0; }
    .admin-hima .rv-field textarea { min-height: 120px; }
    .admin-hima .vh-search { max-width: 760px; }
    .admin-hima .vh-search .search-row { max-width: none; }
    .admin-hima .vh-tabs .filter-count { min-width: 22px; padding: 1px 6px; border-radius: 999px; color: #596783; background: #f0f2f7; font-size: 14px; text-align: center; }
    .admin-hima .vh-tabs a.active .filter-count { color: var(--admin-purple); background: #e7e5ff; }
    .admin-hima .table-subtitle { display: block; margin-top: 3px; color: #76829a; font-size: 15px; }
    .admin-hima .kc-head { display: flex; align-items: flex-end; justify-content: space-between; gap: 14px; flex-wrap: wrap; }
    .admin-hima .kc-label { margin: 18px 0 8px; color: #526078; font-size: 15px; font-weight: 700; }
    .admin-hima .kc-search { display: grid; grid-template-columns: minmax(0,1fr) auto auto; gap: 8px; margin-bottom: 16px; }
    .admin-hima .kc-search label { grid-column: 1 / -1; margin: 0; }
    .admin-hima .kc-search button { min-height: 46px; padding: 9px 16px; border: 1px solid #dedbfa; border-radius: 9px; color: var(--admin-purple); background: #f7f6ff; font-weight: 700; }
    .admin-hima .kc-search button:hover { background: #efedff; }
    .admin-hima .kc-search .search-clear { min-height: 46px; }
    .admin-hima .kf-wrap { max-width: 1020px; margin: 0 auto; }
    .admin-hima .kf-head p { margin-bottom: 18px; }
    .admin-hima .kf-card { display: grid; gap: 14px; }
    .admin-hima .kf-actions { justify-content: flex-end; margin-top: 0; padding-top: 4px; }
    .admin-hima .kf-actions a, .admin-hima .kf-actions button { min-width: 125px; }

    /* Notifications, limited to this role */
    .notification-page-heading { display: flex; max-width: 1100px; align-items: center; justify-content: space-between; gap: 16px; margin: 0 auto 15px; }
    .notification-page-kicker { margin: 0 0 5px; color: #7165d5; font-size: 15px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
    .notification-page-heading h2 { margin: 0; color: var(--ink); font-size: clamp(24px,2.4vw,30px); letter-spacing: -.03em; }
    .notification-page-heading p:last-child { margin: 6px 0 0; color: var(--muted); font-size: 16px; }
    .notification-unread-summary { display: flex; align-items: center; gap: 8px; padding: 10px 14px; border: 1px solid #dedbfa; border-radius: 10px; color: var(--admin-purple); background: #f7f6ff; font-size: 15px; }
    .notification-unread-summary strong { font-size: 20px; }
    .notification-center.notification-center--admin-hima { max-width: 1100px; margin: 0 auto; }
    .notification-center--admin-hima .notification-toolbar { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; margin-bottom: 14px; padding: 14px; border: 1px solid var(--line); border-radius: 13px; background: #fff; box-shadow: var(--admin-shadow); }
    .notification-center--admin-hima .notification-filters { display: flex; gap: 7px; flex-wrap: wrap; }
    .notification-center--admin-hima .notification-filters a { display: inline-flex; min-height: 42px; align-items: center; padding: 9px 13px; border: 1px solid #e1e6f0; border-radius: 9px; color: #62708a; background: #fff; font-size: 15px; font-weight: 700; }
    .notification-center--admin-hima .notification-filters a.active { border-color: #d8d4ff; color: var(--admin-purple); background: #f3f2ff; }
    .notification-center--admin-hima .notification-action { min-height: 42px; padding: 9px 13px; border: 1px solid #dedbfa; border-radius: 9px; color: var(--admin-purple); background: #f7f6ff; font-size: 15px; font-weight: 700; }
    .notification-center--admin-hima .notification-list { display: grid; gap: 10px; }
    .notification-center--admin-hima .notification-card { display: flex; align-items: center; justify-content: space-between; gap: 14px; padding: 16px; border: 1px solid var(--line); border-radius: 13px; background: #fff; box-shadow: 0 3px 12px rgba(31,47,89,.025); }
    .notification-center--admin-hima .notification-card.unread { border-left: 4px solid var(--admin-purple); background: linear-gradient(90deg,#faf9ff,#fff 46%); }
    .notification-center--admin-hima .notification-card h2 { margin: 0 0 6px; color: #283451; font-size: 18px; }
    .notification-center--admin-hima .notification-card p { margin: 0 0 7px; color: #68758e; font-size: 15px; line-height: 1.6; }
    .notification-center--admin-hima .notification-card time { color: #71809a; font-size: 15px; }
    .notification-center--admin-hima .notification-card-actions { display: flex; align-items: center; justify-content: flex-end; gap: 8px; flex-wrap: wrap; }
    .notification-center--admin-hima .notification-card-actions a { color: var(--admin-purple); font-size: 15px; font-weight: 700; }
    .notification-center--admin-hima .notification-state { display: inline-flex; margin: 0 0 6px; padding: 5px 9px; border-radius: 999px; color: var(--admin-purple); background: #f0efff; font-size: 14px; font-weight: 700; }
    .notification-center--admin-hima .notification-empty { padding: 40px 20px; border: 1px dashed #d7deea; border-radius: 13px; color: #74819a; background: #fff; font-size: 15px; }

    @media (max-width: 1100px) {
        .admin-hima .dsh-stats { grid-template-columns: repeat(2,minmax(0,1fr)); }
    }
    @media (max-width: 900px) {
        .admin-hima .sidebar { transform: translateX(-100%); }
        body.admin-hima.sidebar-open .sidebar { transform: translateX(0); }
        body.admin-hima.sidebar-open .overlay { display: block; }
        .admin-hima .main { margin-left: 0; }
        .admin-hima .menu-toggle { display: inline-flex; }
        .admin-hima .topbar { padding: 0 16px; }
        .admin-hima .content { padding: 22px 16px; }
        .admin-hima .dsh-hero { min-height: 0; align-items: flex-start; flex-direction: column; padding: 23px 19px; }
        .admin-hima .profile .profile-name { display: none; }
        .admin-hima .rv-grid { grid-template-columns: 1fr; }
        .admin-hima .rv-file { align-items: flex-start; flex-direction: column; }
    }
    @media (max-width: 700px) {
        .admin-hima .dsh-grid-2 { grid-template-columns: 1fr; }
        .admin-hima .detail { grid-template-columns: 1fr; gap: 4px; }
        .admin-hima .detail dd { margin-bottom: 11px; }
        .admin-hima .card, .admin-hima .form-card, .admin-hima .rv-card, .admin-hima .kf-card, .admin-hima .dsh-card { padding: 16px; }
        .admin-hima .kf-grid, .admin-hima .grid-2 { grid-template-columns: 1fr; }
        .admin-hima .kf-field.full { grid-column: auto; }
        .admin-hima .notification-card { align-items: flex-start; flex-direction: column; }
        .admin-hima .notification-card-actions { justify-content: flex-start; }
        .admin-hima .notification-page-heading { align-items: flex-start; }
        .admin-hima .table-wrap, .admin-hima .dsh-table-wrap, .admin-hima .vh-table, .admin-hima .kc-table { overflow: visible; border: 0; background: transparent; box-shadow: none; }
        .admin-hima table.dsh-table, .admin-hima table.lomba-table, .admin-hima table.data-table, .admin-hima .vh-table table, .admin-hima .kc-table table { display: block; min-width: 0; }
        .admin-hima .dsh-table thead, .admin-hima .lomba-table thead, .admin-hima .data-table thead, .admin-hima .vh-table thead, .admin-hima .kc-table thead { position: absolute; width: 1px; height: 1px; padding: 0; overflow: hidden; clip: rect(0,0,0,0); white-space: nowrap; border: 0; }
        .admin-hima .dsh-table tbody, .admin-hima .lomba-table tbody, .admin-hima .data-table tbody, .admin-hima .vh-table tbody, .admin-hima .kc-table tbody { display: grid; gap: 10px; }
        .admin-hima .dsh-table tbody tr, .admin-hima .lomba-table tbody tr, .admin-hima .data-table tbody tr, .admin-hima .vh-table tbody tr, .admin-hima .kc-table tbody tr { display: grid; padding: 3px 12px; border: 1px solid var(--line); border-radius: 12px; background: #fff; box-shadow: 0 3px 12px rgba(31,47,89,.025); }
        .admin-hima .dsh-table td, .admin-hima .lomba-table td, .admin-hima .data-table td, .admin-hima .vh-table td, .admin-hima .kc-table td { display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; padding: 9px 0; border-top: 1px solid #f0f2f7; text-align: right; }
        .admin-hima .dsh-table td:first-child, .admin-hima .lomba-table td:first-child, .admin-hima .data-table td:first-child, .admin-hima .vh-table td:first-child, .admin-hima .kc-table td:first-child { display: block; padding: 12px 0 9px; border-top: 0; text-align: left; }
        .admin-hima .dsh-table td:not(:first-child)::before, .admin-hima .lomba-table td:not(:first-child)::before, .admin-hima .data-table td:not(:first-child)::before, .admin-hima .vh-table td:not(:first-child)::before, .admin-hima .kc-table td:not(:first-child)::before { flex: 0 0 100px; color: #77839a; content: attr(data-label); font-size: 14px; font-weight: 700; text-align: left; text-transform: uppercase; }
        .admin-hima .dsh-table td.empty, .admin-hima .lomba-table td.empty, .admin-hima .data-table td.empty, .admin-hima .vh-table td[colspan], .admin-hima .kc-table td[colspan] { display: block; padding: 18px; border: 0; text-align: center; }
        .admin-hima .dsh-table td.empty::before, .admin-hima .lomba-table td.empty::before, .admin-hima .data-table td.empty::before, .admin-hima .vh-table td[colspan]::before, .admin-hima .kc-table td[colspan]::before { content: none; }
        .admin-hima .aksi, .admin-hima .kc-action { justify-content: flex-end; }
    }
    @media (max-width: 480px) {
        .admin-hima .content { padding: 18px 12px; }
        .admin-hima .dsh-stats { grid-template-columns: 1fr; }
        .admin-hima .profile-name { display: none; }
        .admin-hima .topbar-right { gap: 7px; }
        .admin-hima .kc-search { grid-template-columns: 1fr; }
        .admin-hima .search-row { flex-wrap: wrap; }
        .admin-hima .search-row .search-box { flex-basis: 100%; }
        .admin-hima .search-row .search-submit, .admin-hima .search-row .search-clear { flex: 1 1 auto; }
        .admin-hima .kc-search label { grid-column: auto; }
        .admin-hima .kc-search button { width: fit-content; }
        .admin-hima .notification-page-heading { align-items: flex-start; flex-direction: column; }
        .admin-hima .tabs, .admin-hima .vh-tabs, .admin-hima .kc-tabs { max-width: 100%; overflow-x: auto; flex-wrap: nowrap; padding-bottom: 3px; }
        .admin-hima .tab, .admin-hima .vh-tabs a, .admin-hima .kc-tabs a { flex: 0 0 auto; }
        .admin-hima .form-actions .btn { width: 100%; }
    }
    @media (prefers-reduced-motion: reduce) { .admin-hima *, .admin-hima *::before, .admin-hima *::after { transition: none !important; } }
</style>
