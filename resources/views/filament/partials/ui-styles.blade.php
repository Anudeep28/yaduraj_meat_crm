<style>
    .emsp-hero{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:1rem;padding:1.25rem 1.5rem;border-radius:.9rem;background:linear-gradient(120deg,#5e1620 0%,#7a1e2b 45%,#2a0f14 100%);color:#fff;box-shadow:0 14px 30px -16px rgba(94,22,32,.65)}
    .emsp-hero-eyebrow{font-size:.8125rem;letter-spacing:.01em;text-transform:none;font-weight:600;color:#e9c27a}
    .emsp-hero-title{font-size:1.35rem;font-weight:500;line-height:1.2;margin-top:.15rem}
    .emsp-hero-sub{font-size:.8rem;color:#e7d6c4;margin-top:.2rem}
    .emsp-hero-actions{display:flex;flex-wrap:wrap;gap:.5rem}
    .emsp-hero .emsp-btn{background:#d4a24c;color:#2a0f14}
    .emsp-hero .emsp-btn:hover{background:#e9c27a;color:#2a0f14}
    .emsp-hero .emsp-btn-light{background:rgba(255,255,255,.12);color:#fff;border:1px solid rgba(255,255,255,.38)}
    .emsp-hero .emsp-btn-light:hover{background:rgba(255,255,255,.22);color:#fff}

    .emsp-btn{display:inline-flex;align-items:center;gap:.4rem;height:2.4rem;padding:0 1rem;border-radius:.5rem;background:#7a1e2b;color:#fff;font-size:.85rem;font-weight:600;border:0;cursor:pointer;text-decoration:none;transition:background-color .16s ease,transform .16s ease,box-shadow .18s ease}
    .emsp-btn:hover{background:#9b2c3a;color:#fff;transform:translateY(-1px);box-shadow:0 8px 18px -12px rgba(94,22,32,.7)}
    .emsp-btn-light{background:#fff;color:#7a1e2b;border:1px solid #ddc9b2}
    .emsp-btn-light:hover{background:#fbf7f2;color:#5e1620}

    .emsp-card{background:#fffdfb;border:1px solid #eadfd2;border-radius:.75rem;padding:1.1rem 1.25rem;box-shadow:0 12px 26px -24px rgba(94,22,32,.45)}
    .emsp-filter-bar{display:flex;flex-wrap:wrap;gap:.75rem;align-items:flex-end}
    .emsp-field label{display:block;font-size:.8125rem;font-weight:600;text-transform:none;letter-spacing:.01em;color:#6b5645;margin-bottom:.3rem}
    .emsp-input{height:2.4rem;border:1px solid #ddc9b2;border-radius:.5rem;padding:0 .75rem;font-size:.875rem;background:#fff;color:#2a1a1b}
    .emsp-input:focus{outline:none;border-color:#c9963c;box-shadow:0 0 0 2px rgba(201,150,60,.28)}
    /* Filament adds a chevron background-image to non-Choices selects; the `background`
       shorthand above resets repeat/position, which tiles that chevron across the field.
       Restore a single chevron on the right for custom-page selects. */
    select.emsp-input{-webkit-appearance:none;appearance:none;background-color:#fff;background-image:url("data:image/svg+xml;charset=utf-8,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3E%3Cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='m6 8 4 4 4-4'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right .65rem center;background-size:1.15rem 1.15rem;padding-right:2.2rem}
    .emsp-check{display:flex;align-items:center;gap:.45rem;height:2.4rem;font-size:.85rem;color:#4a3f36}

    .emsp-kpi-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:1rem;margin-bottom:1.25rem}
    .emsp-kpi{background:#fffdfb;border:1px solid #eadfd2;border-radius:.75rem;padding:.9rem 1.1rem;display:flex;gap:.75rem;align-items:center;box-shadow:0 12px 24px -24px rgba(94,22,32,.5);transition:transform .2s ease,box-shadow .2s ease}
    .emsp-kpi:hover{transform:translateY(-2px);box-shadow:0 16px 28px -18px rgba(94,22,32,.38)}
    .emsp-kpi-label{font-size:.8125rem;font-weight:600;text-transform:none;letter-spacing:.01em;color:#6b5645}
    .emsp-kpi-value{font-size:1.35rem;font-weight:500;color:#2a1a1b;line-height:1.25;margin-top:.1rem}
    .emsp-kpi-sub{font-size:.75rem;color:#8a7a6a;margin-top:.1rem}
    .emsp-dot{width:.65rem;height:.65rem;border-radius:9999px;display:inline-block;flex:0 0 auto}

    .emsp-badge{display:inline-flex;align-items:center;gap:.35rem;padding:.2rem .6rem;border-radius:9999px;font-size:.75rem;font-weight:600;line-height:1.4;white-space:nowrap}
    .emsp-badge-success{background:#d9efe4;color:#1f5c42}
    .emsp-badge-warning{background:#f7e8c8;color:#7a5410}
    .emsp-badge-danger{background:#fbe0dd;color:#8f241d}
    .emsp-badge-info{background:#e6eef7;color:#2f5a85}
    .emsp-badge-neutral{background:#f3ede6;color:#4a3f36}
    .emsp-badge-brand{background:#f4e4e7;color:#6d1726}

    .emsp-bar{height:.45rem;border-radius:9999px;background:#efe6da;overflow:hidden;margin-top:.35rem}
    .emsp-bar-fill{height:100%;border-radius:9999px;transition:width .5s cubic-bezier(.22,.68,.3,1)}
    .emsp-bar-success{background:#2f7d5b}
    .emsp-bar-warning{background:#c9963c}
    .emsp-bar-danger{background:#c0392b}
    .emsp-bar-primary{background:#7a1e2b}

    .emsp-table{width:100%;border-collapse:collapse;font-size:.875rem}
    .emsp-table th{text-align:left;font-size:.8125rem;text-transform:none;letter-spacing:.01em;color:#6b5441;font-weight:600;padding:.6rem .75rem;background:#fbf7f2;border-bottom:1px solid #eadfd2;white-space:nowrap}
    .emsp-table td{padding:.7rem .75rem;border-bottom:1px solid #f3ece4;vertical-align:middle;color:#2a1a1b}
    .emsp-table tr:last-child td{border-bottom:0}
    .emsp-table tbody tr{transition:background-color .15s ease}
    .emsp-table tbody tr:hover{background-color:#fdf8f3}
    .emsp-table .num{text-align:right;font-variant-numeric:tabular-nums;white-space:nowrap}
    .emsp-muted{color:#746253}
    .emsp-empty{text-align:center;color:#8a7a6a;padding:2rem 1rem}
    .emsp-section-title{font-size:.95rem;font-weight:500;color:#2a1a1b;margin:0 0 .35rem}
    .emsp-section-sub{font-size:.8rem;color:#8a7a6a;margin:0 0 .75rem}

    /* Daily register (print-friendly) */
    .emsp-register{background:#fff;border:1px solid #eadfd2;border-radius:.75rem;padding:1.25rem;box-shadow:0 12px 26px -24px rgba(94,22,32,.45)}
    .emsp-register-head{display:flex;justify-content:space-between;gap:1rem;flex-wrap:wrap;border-bottom:2px solid #7a1e2b;padding-bottom:.75rem;margin-bottom:1rem}
    .emsp-register-brand{font-size:.8125rem;text-transform:none;letter-spacing:.01em;color:#8a6a4f;font-weight:600}
    .emsp-register-title{font-size:1.3rem;font-weight:600;color:#3a1a1f;margin-top:.1rem}
    .emsp-sign{display:flex;gap:2rem;justify-content:space-between;margin-top:2.25rem;flex-wrap:wrap}
    .emsp-sign > div{flex:1;min-width:160px;font-size:.75rem;color:#6b5a4a}
    .emsp-sign-line{border-bottom:1px solid #9a8a7a;height:2rem;margin-top:.25rem}

    /* Responsive tables -> cards on phones */
    @media (max-width: 1199px) {
        .emsp-table-responsive thead { display: none; }
        .emsp-table-responsive,
        .emsp-table-responsive tbody,
        .emsp-table-responsive tr,
        .emsp-table-responsive td { display: block; width: 100%; }
        .emsp-table-responsive tr { border: 1px solid #eadfd2; border-radius: .65rem; margin-bottom: .7rem; padding: .35rem .7rem; background: #fff; box-shadow: 0 8px 18px -18px rgba(94, 22, 32, .45); }
        .emsp-table-responsive td { display: flex; justify-content: space-between; align-items: center; gap: 1rem; border-bottom: 1px solid #f3ece4; padding: .42rem 0; text-align: right; }
        .emsp-table-responsive tr td:last-child { border-bottom: 0; }
        .emsp-table-responsive td::before { content: attr(data-label); flex: 0 0 auto; font-size: .8125rem; font-weight: 600; text-transform: none; letter-spacing: .01em; color: #8a6a4f; text-align: left; }
        .emsp-table-responsive td > div { flex: 1; min-width: 0; }
        .emsp-table-responsive td.emsp-empty { display: block; text-align: center; }
        .emsp-table-responsive td.emsp-empty::before { display: none; }
    .emsp-kpi-grid { grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); }
    }

    @media print {
        .emsp-no-print { display: none !important; }
        .emsp-register { border: 0 !important; box-shadow: none !important; padding: 0 !important; border-radius: 0 !important; }
        .emsp-table th { background: #fff !important; color: #000 !important; }
        .emsp-table td { color: #000 !important; }
        .emsp-table td, .emsp-table th { padding: .35rem .5rem !important; }
        .emsp-sign { margin-top: 3rem; }
    }

    /* Stock count sheet */
    .emsp-print-only { display: none; }

    @media print {
        .emsp-count-input { border: 1px solid #555 !important; height: 1.7rem !important; width: 8rem !important; }
        .emsp-print-only { display: flex !important; margin-top: 2.5rem; }
    }

    /* ============================================================
       Premium page-surface refinements (Animal Stock, reports, etc.)
       Matches the Filament panel theme: Instrument Serif / Instrument Sans, wine & brass.
       ============================================================ */
    .emsp-hero {
        border-radius: 1.15rem;
        background:
            radial-gradient(700px 420px at 100% 0%, rgba(201, 150, 60, .26), transparent 60%),
            linear-gradient(120deg, #3d0e18 0%, #6c1726 52%, #2b0910 100%);
        border: 1px solid rgba(230, 196, 132, .18);
        box-shadow: 0 26px 46px -28px rgba(61, 13, 22, .65);
    }
    .emsp-hero-title { font-family: var(--emsp-font-display); font-size: 1.5rem; font-weight: 600; letter-spacing: -.02em; }
    .emsp-hero-eyebrow { letter-spacing: .01em; color: #e2bd7d; }
    .emsp-card {
        border-radius: 1rem;
        border: 1px solid rgba(166, 134, 94, .28);
        background: rgba(255, 253, 248, .93);
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, .9), 0 20px 48px -36px rgba(61, 13, 22, .5);
    }
    .emsp-card div[style*="font-weight:700"] { font-family: var(--emsp-font-sans); font-size: 1.05rem; font-weight: 600 !important; letter-spacing: -.01em; }
    .emsp-field label { text-transform: none; letter-spacing: 0; font-weight: 600; font-size: .8125rem; }
    .emsp-kpi {
        border-radius: 1rem;
        padding: 1rem 1.1rem 1rem 1.2rem;
        background: linear-gradient(180deg, #fffdf8 0%, #fbf6ec 100%);
        border: 1px solid rgba(166, 134, 94, .26);
        box-shadow: inset 0 1px 0 #fff, 0 20px 38px -32px rgba(61, 13, 22, .5);
        position: relative;
        overflow: hidden;
        container-type: inline-size;
    }
    .emsp-kpi::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 3px;
        background: linear-gradient(180deg, var(--emsp-wine-700), var(--emsp-brass-500));
        opacity: .85;
    }
    .emsp-kpi-label { font-size: .8125rem; letter-spacing: 0; font-weight: 500; color: #6b5645; text-transform: none; }
    .emsp-kpi-value { font-family: var(--emsp-font-display); font-size: 1.55rem; font-size: clamp(1.05rem, 15cqi, 1.55rem); font-weight: 600; letter-spacing: -.02em; color: var(--emsp-ink); font-variant-numeric: tabular-nums; min-width: 0; overflow-wrap: anywhere; }
    .emsp-kpi-sub { color: #746253; }
    .emsp-dot { box-shadow: 0 0 0 3px rgba(166, 134, 94, .12); }
    .emsp-section-title { font-family: var(--emsp-font-sans); font-size: 1rem; font-weight: 600; letter-spacing: -.01em; }
    .emsp-table th { background: #fbf5e9; color: #6b5441; font-size: .8125rem; letter-spacing: 0; font-weight: 600; text-transform: none; }
    .emsp-table td { padding-top: .8rem; padding-bottom: .8rem; }
    .emsp-table tbody tr:hover { background-color: #fdf8f0; }
    .emsp-btn {
        border-radius: .7rem;
        font-weight: 600;
        letter-spacing: .01em;
        background: linear-gradient(180deg, #8c2435, #6d1726);
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, .18), 0 12px 22px -16px rgba(61, 13, 22, .7);
    }
    .emsp-btn:hover { filter: brightness(1.08); }
    .emsp-btn-light {
        background: #fffaf3;
        color: var(--emsp-wine-700);
        border: 1px solid rgba(136, 102, 66, .28);
        box-shadow: inset 0 0 0 1px rgba(136, 102, 66, .06);
    }
    .emsp-btn-light:hover { background: #fffdf9; color: var(--emsp-wine-800); }
    .emsp-input { border-radius: .7rem; background: #fffdf8; }
</style>
