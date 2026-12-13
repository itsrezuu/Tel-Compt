<style>
    body.admin-hima,
    body.role-dosen,
    body.role-mahasiswa,
    body.role-kaprodi {
        font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
        font-size: 14px;
        line-height: 1.55;
        --type-display: 28px;
        --type-page-title: 24px;
        --type-section-title: 17px;
        --type-card-title: 15px;
        --type-stat: 22px;
        --type-body: 14px;
        --type-label: 13px;
        --type-caption: 12px;
        --type-status: 12px;
    }

    body.admin-hima .brand-name,
    body.role-dosen .brand-name,
    body.role-mahasiswa .brand-name,
    body.role-kaprodi .brand-name { font-size: 18px; }

    body.admin-hima .brand-sub,
    body.role-dosen .brand-sub,
    body.role-mahasiswa .brand-sub,
    body.role-kaprodi .brand-sub { font-size: 12px; }

    body.admin-hima .role-badge,
    body.role-dosen .role-badge,
    body.role-mahasiswa .role-badge,
    body.role-kaprodi .role-badge { font-size: 13px; }

    body.admin-hima .nav-link,
    body.role-dosen .nav-link,
    body.role-mahasiswa .nav-link,
    body.role-kaprodi .nav-link { font-size: 13px; }

    body.admin-hima .sidebar-footer .name,
    body.role-dosen .sidebar-footer .name,
    body.role-mahasiswa .sidebar-footer .name,
    body.role-kaprodi .sidebar-footer .name { font-size: 13px; }

    body.admin-hima .sidebar-footer .meta,
    body.role-dosen .sidebar-footer .meta,
    body.role-mahasiswa .sidebar-footer .meta,
    body.role-kaprodi .sidebar-footer .meta,
    body.admin-hima .logout-btn,
    body.role-dosen .logout-btn,
    body.role-mahasiswa .logout-btn,
    body.role-kaprodi .logout-btn { font-size: 12px; }

    body.admin-hima .topbar-title,
    body.role-dosen .topbar-title,
    body.role-mahasiswa .topbar-title,
    body.role-kaprodi .topbar-title { font-size: 14px; }

    body.admin-hima .profile,
    body.role-dosen .profile,
    body.role-mahasiswa .profile,
    body.role-kaprodi .profile { font-size: 13px; }

    body.admin-hima .avatar,
    body.role-dosen .avatar,
    body.role-mahasiswa .avatar,
    body.role-kaprodi .avatar,
    body.role-dosen .sidebar-avatar { font-size: 12px; }

    body.admin-hima .flash,
    body.role-dosen .flash,
    body.role-mahasiswa .flash,
    body.role-kaprodi .flash { font-size: 13px; }

    body.admin-hima .notification-dot,
    body.role-dosen .notification-dot,
    body.role-mahasiswa .notification-dot,
    body.role-kaprodi .notification-dot { font-size: 12px; }

    body.admin-hima .notification-filters a,
    body.role-dosen .notification-filters a,
    body.role-mahasiswa .notification-filters a,
    body.role-kaprodi .notification-filters a,
    body.admin-hima .notification-action,
    body.role-dosen .notification-action,
    body.role-mahasiswa .notification-action,
    body.role-kaprodi .notification-action { font-size: 13px; }

    body.admin-hima .notification-card h2,
    body.role-dosen .notification-card h2,
    body.role-mahasiswa .notification-card h2,
    body.role-kaprodi .notification-card h2 { font-size: 15px; }

    body.admin-hima .notification-card p,
    body.role-dosen .notification-card p,
    body.role-mahasiswa .notification-card p,
    body.role-kaprodi .notification-card p { font-size: 14px; }

    body.admin-hima .notification-card time,
    body.role-dosen .notification-card time,
    body.role-mahasiswa .notification-card time,
    body.role-kaprodi .notification-card time { font-size: 12px; }

    body.admin-hima .notification-card-actions a,
    body.role-dosen .notification-card-actions a,
    body.role-mahasiswa .notification-card-actions a,
    body.role-kaprodi .notification-card-actions a { font-size: 13px; }

    body.admin-hima .notification-state,
    body.role-dosen .notification-state,
    body.role-mahasiswa .notification-state,
    body.role-kaprodi .notification-state { font-size: 12px; }

    body.admin-hima .pager a,
    body.admin-hima .pager span,
    body.role-dosen .pager a,
    body.role-dosen .pager span,
    body.role-mahasiswa .pager a,
    body.role-mahasiswa .pager span,
    body.role-kaprodi .pager a,
    body.role-kaprodi .pager span { font-size: 12px; }

    body.role-mahasiswa .notification-center .notification-toolbar,
    body.role-mahasiswa .notification-center .notification-card,
    body.role-kaprodi .notification-center .notification-toolbar,
    body.role-kaprodi .notification-center .notification-card { font-size: 14px; }

    /* Shared type scale: display, page, section, body, label, and supporting text. */
    body.role-mahasiswa .hero-title,
    body.role-dosen .dosen-hero h2,
    body.admin-hima .dsh-head h2,
    body.role-kaprodi .dsh-head h2 { font-size: var(--type-display); }

    body.role-mahasiswa .summary-value,
    body.role-mahasiswa .history-summary-card strong,
    body.role-mahasiswa .pp-entry .rank,
    body.role-dosen .dosen-stat-value,
    body.role-dosen .dosen-activity-metric,
    body.admin-hima .dsh-stat .value,
    body.role-kaprodi .dsh-stat .value,
    body.role-kaprodi .dsh-donut-total { font-size: var(--type-stat); }

    body.role-mahasiswa .profile-heading h2,
    body.role-mahasiswa .history-heading h2,
    body.role-mahasiswa .page-head h2,
    body.role-mahasiswa .prestasi-page-head h2,
    body.role-mahasiswa .pp-head h2,
    body.role-mahasiswa .pd-card h2,
    body.role-mahasiswa .pa-card h2,
    body.role-dosen .bm-head h2,
    body.role-dosen .profile-page-header h2,
    body.role-dosen .notification-page-heading h2,
    body.admin-hima .page-head h2,
    body.admin-hima .vh-head h2,
    body.admin-hima .rv-head h2,
    body.admin-hima .kc-head h2,
    body.admin-hima .kf-head h2,
    body.admin-hima .notification-page-heading h2 { font-size: var(--type-page-title); }

    body.role-dosen .notification-unread-summary strong,
    body.admin-hima .notification-unread-summary strong { font-size: var(--type-card-title); }

    body.role-mahasiswa .panel-title,
    body.role-mahasiswa .section-title,
    body.role-mahasiswa .prestasi-card h3,
    body.role-mahasiswa .prestasi-record h3,
    body.role-mahasiswa .pp-card h3,
    body.role-mahasiswa .pa-card h3,
    body.role-mahasiswa .history-empty h3,
    body.role-dosen .dosen-panel-title,
    body.role-dosen .bm-card h3,
    body.role-dosen .section-title,
    body.admin-hima .dsh-card h3,
    body.role-kaprodi .dsh-card h3,
    body.admin-hima .card h3,
    body.admin-hima .form-card h3,
    body.admin-hima .rv-card h3 { font-size: var(--type-section-title); }

    body.role-mahasiswa .identity h3,
    body.role-mahasiswa .competition-title,
    body.role-mahasiswa .submission-title,
    body.role-mahasiswa .history-title,
    body.role-mahasiswa .notification-copy h3,
    body.role-mahasiswa .pp-entry h4:not(.rank),
    body.role-mahasiswa .pp-entry .competition,
    body.role-dosen .dosen-competition-card h4,
    body.role-dosen .bm-title,
    body.role-dosen .notification-card h2,
    body.admin-hima .rv-card h4,
    body.admin-hima .notification-card h2,
    body.role-kaprodi .dsh-profile h3 { font-size: var(--type-card-title); }

    body.role-mahasiswa .hero-description,
    body.role-mahasiswa .profile-heading p,
    body.role-mahasiswa .history-heading p,
    body.role-mahasiswa .profile-card,
    body.role-mahasiswa .interest-option,
    body.role-mahasiswa .form-control,
    body.role-mahasiswa .detail,
    body.role-dosen .dosen-hero-copy > p:not(.dosen-hero-kicker),
    body.role-dosen .bm-head p,
    body.role-dosen .profile-page-header p:last-child,
    body.role-dosen .notification-page-heading p:last-child,
    body.role-dosen .notification-card p,
    body.role-dosen .bm-table tbody td,
    body.role-dosen .bm-table .strong,
    body.role-dosen .bm-table .empty,
    body.role-dosen .dosen-table td,
    body.role-dosen .dosen-empty,
    body.role-dosen .bm-text,
    body.role-dosen .bm-box,
    body.role-dosen .bm-banner p,
    body.admin-hima .dsh-head p,
    body.admin-hima .detail,
    body.admin-hima .rv-card p,
    body.admin-hima .dsh-card p.text,
    body.admin-hima .notification-page-heading p:last-child,
    body.admin-hima .dsh-table td,
    body.admin-hima .lomba-table td,
    body.admin-hima .data-table td,
    body.admin-hima .vh-table td,
    body.admin-hima .kc-table td,
    body.admin-hima .notification-card p,
    body.role-kaprodi .dsh-head p,
    body.role-kaprodi .dsh-card p.text,
    body.role-kaprodi .dsh-table td,
    body.role-mahasiswa .data-table tbody td,
    body.role-mahasiswa .bm-table tbody td { font-size: var(--type-body); }

    body.role-mahasiswa .form-label,
    body.role-mahasiswa .prestasi-field label,
    body.role-mahasiswa .field label,
    body.role-mahasiswa .search-label,
    body.role-mahasiswa .summary-label,
    body.role-mahasiswa .panel-link,
    body.role-mahasiswa .competition-detail,
    body.role-mahasiswa .panel-footer-link,
    body.role-mahasiswa .shortcut-link span:last-child,
    body.role-mahasiswa .notification-copy a,
    body.role-mahasiswa .btn-save,
    body.role-mahasiswa .prestasi-btn,
    body.role-mahasiswa .btn,
    body.role-mahasiswa .data-table thead th,
    body.role-mahasiswa .bm-table thead th,
    body.role-dosen .form-label,
    body.role-dosen .bm-label,
    body.role-dosen .bm-sub,
    body.role-dosen .dosen-stat-label,
    body.role-dosen .dosen-panel-link,
    body.role-dosen .bm-table thead th,
    body.role-dosen .dosen-table th,
    body.role-dosen .dosen-hero-button,
    body.role-dosen .bm-btn,
    body.role-dosen .bm-link,
    body.admin-hima .kc-label,
    body.admin-hima .form-label,
    body.admin-hima .field label,
    body.admin-hima .kf-label,
    body.admin-hima .dsh-stat .label,
    body.role-kaprodi .dsh-stat .label,
    body.role-kaprodi .dsh-btn,
    body.role-kaprodi .dsh-link,
    body.role-kaprodi .dsh-table th,
    body.role-kaprodi .dsh-legend,
    body.role-kaprodi .dsh-donut-legend,
    body.role-kaprodi .dsh-hrow,
    body.admin-hima .toolbar .count,
    body.admin-hima .search-label,
    body.admin-hima .vh-search label,
    body.admin-hima .kc-search label,
    body.admin-hima .tab,
    body.admin-hima .vh-tabs a,
    body.admin-hima .kc-tabs a,
    body.admin-hima .dsh-btn,
    body.admin-hima .kc-add,
    body.admin-hima .kf-actions a,
    body.admin-hima .kf-actions button,
    body.admin-hima .btn-primary,
    body.admin-hima .btn-ghost,
    body.admin-hima .btn-danger,
    body.admin-hima .search-submit,
    body.admin-hima .search-clear,
    body.admin-hima .info-banner .title,
    body.admin-hima .dsh-alert strong,
    body.admin-hima .dsh-table th,
    body.admin-hima .lomba-table th,
    body.admin-hima .data-table th,
    body.admin-hima .vh-table th,
    body.admin-hima .kc-table th,
    body.admin-hima .btn { font-size: var(--type-label); }

    body.role-mahasiswa .hero-kicker,
    body.role-mahasiswa .summary-note,
    body.role-mahasiswa .panel-eyebrow,
    body.role-mahasiswa .panel-description,
    body.role-mahasiswa .competition-organizer,
    body.role-mahasiswa .competition-deadline,
    body.role-mahasiswa .competition-deadline strong,
    body.role-mahasiswa .empty-state p,
    body.role-mahasiswa .notification-copy p,
    body.role-mahasiswa .submission-kind,
    body.role-mahasiswa .submission-date,
    body.role-mahasiswa .field-hint,
    body.role-mahasiswa .history-description,
    body.role-mahasiswa .history-type,
    body.role-mahasiswa .history-date,
    body.role-mahasiswa .pp-entry .meta,
    body.role-mahasiswa .pp-foot,
    body.role-mahasiswa .pp-footer,
    body.role-mahasiswa .pd-meta,
    body.role-mahasiswa .pa-meta,
    body.role-mahasiswa .prestasi-field .hint,
    body.role-mahasiswa .field .hint,
    body.role-mahasiswa .data-table .sub,
    body.role-mahasiswa .bm-hint,
    body.role-mahasiswa .bm-meta,
    body.role-dosen .dosen-hero-kicker,
    body.role-dosen .dosen-stat-note,
    body.role-dosen .dosen-activity-copy,
    body.role-dosen .dosen-panel-eyebrow,
    body.role-dosen .dosen-panel-description,
    body.role-dosen .dosen-table .sub,
    body.role-dosen .dosen-competition-card p,
    body.role-dosen .bm-hint,
    body.role-dosen .bm-meta,
    body.role-dosen .bm-table .sub,
    body.role-dosen .history-pagination p,
    body.role-dosen .section-description,
    body.role-dosen .form-hint,
    body.role-dosen .notification-page-kicker,
    body.role-dosen .notification-card time,
    body.admin-hima .dsh-head .dsh-eyebrow,
    body.admin-hima .dsh-stat .sub,
    body.admin-hima .dsh-date,
    body.admin-hima .dsh-card .desc,
    body.admin-hima .info-banner .desc,
    body.admin-hima .dsh-alert p,
    body.admin-hima .hint-text,
    body.admin-hima .hint,
    body.admin-hima .note,
    body.admin-hima .kc-note,
    body.admin-hima .field .hint,
    body.admin-hima .form-hint,
    body.admin-hima .kf-field small,
    body.admin-hima .table-subtitle,
    body.admin-hima .rv-section-heading p,
    body.admin-hima .field .error-text,
    body.admin-hima .kf-error,
    body.admin-hima .rv-error,
    body.admin-hima .notification-page-kicker,
    body.admin-hima .notification-card time,
    body.admin-hima .notification-empty,
    body.role-kaprodi .dsh-crumb,
    body.role-kaprodi .dsh-stat .sub,
    body.role-kaprodi .dsh-card .desc,
    body.role-kaprodi .dsh-card p.hint,
    body.role-kaprodi .dsh-table .empty,
    body.role-kaprodi .dsh-profile .meta,
    body.role-kaprodi .dsh-col-val,
    body.role-kaprodi .dsh-col-label,
    body.role-kaprodi .dsh-chart-empty,
    body.role-kaprodi .dsh-donut-cap,
    body.role-kaprodi .dsh-tag { font-size: var(--type-caption); }

    body.role-mahasiswa .status-badge,
    body.role-mahasiswa .history-status,
    body.role-mahasiswa .competition-tag,
    body.role-mahasiswa .pp-tag,
    body.role-mahasiswa .pd-tag,
    body.role-mahasiswa .pa-tag,
    body.role-mahasiswa .prestasi-badge,
    body.role-dosen .dosen-status,
    body.role-dosen .dosen-competition-category,
    body.role-dosen .bm-badge,
    body.role-dosen .bm-tab-count,
    body.admin-hima .status,
    body.admin-hima .badge,
    body.admin-hima .dsh-badge,
    body.admin-hima .vh-badge,
    body.admin-hima .rv-status,
    body.admin-hima .kc-badge,
    body.admin-hima .vh-tabs .filter-count,
    body.role-kaprodi .dsh-badge { font-size: var(--type-status); }

    body.role-dosen .bm-tab,
    body.role-dosen .bm-search-label,
    body.role-dosen .history-period label { font-size: var(--type-label); }

    body.admin-hima form label,
    body.role-dosen form label,
    body.role-mahasiswa form label,
    body.role-kaprodi form label { font-size: var(--type-label); }

    body.admin-hima :is(input:not([type="checkbox"]):not([type="radio"]), select, textarea),
    body.role-dosen :is(input:not([type="checkbox"]):not([type="radio"]), select, textarea),
    body.role-mahasiswa :is(input:not([type="checkbox"]):not([type="radio"]), select, textarea),
    body.role-kaprodi :is(input:not([type="checkbox"]):not([type="radio"]), select, textarea) { font-size: var(--type-body); }

    body.admin-hima table th,
    body.role-dosen table th,
    body.role-mahasiswa table th,
    body.role-kaprodi table th { font-size: var(--type-label); }

    body.admin-hima table td,
    body.role-dosen table td,
    body.role-mahasiswa table td,
    body.role-kaprodi table td { font-size: var(--type-body); }

    body.admin-hima table td::before,
    body.role-dosen table td::before,
    body.role-mahasiswa table td::before,
    body.role-kaprodi table td::before { font-size: var(--type-label); }

    body.admin-hima .dsh-table td:not(:first-child)::before,
    body.admin-hima .lomba-table td:not(:first-child)::before,
    body.admin-hima .data-table td:not(:first-child)::before,
    body.admin-hima .vh-table td:not(:first-child)::before,
    body.admin-hima .kc-table td:not(:first-child)::before,
    body.role-dosen .dosen-table tbody td:not(:first-child)::before,
    body.role-dosen .bm-table tbody td:not(:first-child)::before { font-size: var(--type-label); }

    body.role-dosen .dosen-hero-date { font-size: var(--type-caption) !important; }

    @media (max-width: 700px) {
        body.admin-hima,
        body.role-dosen,
        body.role-mahasiswa {
            --type-display: 22px;
            --type-page-title: 20px;
            --type-stat: 19px;
        }

        body.role-kaprodi {
            --type-display: 22px;
            --type-page-title: 20px;
            --type-stat: 19px;
        }
    }
</style>
