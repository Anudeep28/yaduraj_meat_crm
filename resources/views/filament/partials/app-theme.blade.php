<style>
    /* ============================================================
       English Meat Shop — meat-industry theme
       Burgundy · brass · warm cream
       ============================================================ */

    html {
        scroll-behavior: smooth;
        scroll-padding-top: 5rem;
    }

    body.fi-body {
        background-color: #faf5ee !important;
        background-image:
            radial-gradient(1100px 560px at 110% -10%, rgba(201, 150, 60, .13), transparent 60%),
            radial-gradient(900px 520px at -10% 110%, rgba(122, 30, 43, .10), transparent 60%) !important;
        background-attachment: fixed !important;
    }

    .fi-layout,
    .fi-main,
    .fi-main-ctn {
        background: transparent !important;
    }

    /* Sidebar + topbar */
    .fi-sidebar,
    .fi-main-sidebar,
    .fi-sidebar-header {
        background: #fbf7f2 !important;
    }

    .fi-sidebar,
    .fi-main-sidebar {
        border-right: 1px solid #eadfd2 !important;
    }

    .fi-sidebar-header {
        border-bottom: 1px solid #eadfd2 !important;
    }

    .fi-topbar nav {
        background: rgba(255, 253, 250, .92) !important;
        -webkit-backdrop-filter: blur(10px);
        backdrop-filter: blur(10px);
        border-bottom: 1px solid #eadfd2 !important;
        box-shadow: 0 6px 20px -16px rgba(94, 22, 32, .5) !important;
    }

    /* Sidebar items */
    .fi-sidebar-item-button {
        transition: background-color .18s ease, box-shadow .18s ease;
    }

    .fi-sidebar-item-button:hover {
        background: rgba(122, 30, 43, .07) !important;
    }

    .fi-sidebar-item-active .fi-sidebar-item-button {
        background: linear-gradient(90deg, rgba(122, 30, 43, .15), rgba(122, 30, 43, .02)) !important;
        box-shadow: inset 3px 0 0 #c9963c !important;
        border-radius: .5rem;
    }

    /* Cards, sections, widgets */
    .fi-section,
    .fi-wi-chart,
    .fi-wi-table,
    .fi-wi-stats-overview-stat {
        border: 1px solid #eadfd2 !important;
        box-shadow: 0 14px 30px -26px rgba(94, 22, 32, .5) !important;
    }

    .fi-wi-stats-overview-stat {
        transition: transform .22s ease, box-shadow .22s ease;
    }

    .fi-wi-stats-overview-stat:hover {
        transform: translateY(-2px);
        box-shadow: 0 18px 32px -18px rgba(94, 22, 32, .4) !important;
    }

    .fi-section-header-heading,
    .fi-wi-stats-overview-header-heading {
        color: #3a1a1f !important;
    }

    /* Inputs: warm brass focus */
    .fi-input-wrp:focus-within {
        box-shadow: 0 0 0 2px rgba(201, 150, 60, .4) !important;
    }

    /* Tables */
    .fi-ta-header-cell {
        background: #fbf7f2 !important;
    }

    .fi-ta-row {
        transition: background-color .15s ease;
    }

    .fi-ta-row:hover {
        background-color: #fdf8f3 !important;
    }

    /* Buttons */
    .fi-btn {
        transition: transform .15s ease, box-shadow .18s ease, background-color .15s ease;
    }

    .fi-btn:hover {
        transform: translateY(-1px);
    }

    /* Warm scrollbars */
    ::-webkit-scrollbar {
        width: 10px;
        height: 10px;
    }

    ::-webkit-scrollbar-track {
        background: #f4ede4;
    }

    ::-webkit-scrollbar-thumb {
        background: #c9b49a;
        border-radius: 9999px;
        border: 2px solid #f4ede4;
    }

    ::-webkit-scrollbar-thumb:hover {
        background: #7a1e2b;
    }

    /* Smooth page entrance (works with SPA navigation) */
    @keyframes emspPageIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .fi-page {
        animation: emspPageIn .34s cubic-bezier(.22, .68, .3, 1) both;
    }

    /* Login page */
    .fi-simple-layout {
        background: transparent !important;
    }

    @media (prefers-reduced-motion: reduce) {
        html { scroll-behavior: auto; }
        *, *::before, *::after {
            animation-duration: .001ms !important;
            animation-iteration-count: 1 !important;
            transition-duration: .001ms !important;
        }
    }

    @media print {
        .fi-sidebar,
        .fi-main-sidebar,
        .fi-topbar,
        .fi-header {
            display: none !important;
        }

        .fi-page {
            animation: none !important;
        }

        .fi-main {
            margin: 0 !important;
            padding: 0 !important;
        }

        body.fi-body {
            background: #fff !important;
        }

        .emsp-i,
        .emsp-tip-pop {
            display: none !important;
        }
    }

    /* ============================================================
       Inline help: "i" icon + hover / focus tooltip
       ============================================================ */
    .emsp-i {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 1rem;
        height: 1rem;
        margin-left: .3rem;
        border-radius: 9999px;
        background: #eadfd2;
        color: #7a5a3f;
        font-family: Arial, Helvetica, sans-serif;
        font-size: .66rem;
        font-style: normal;
        font-weight: 800;
        line-height: 1;
        cursor: help;
        vertical-align: text-top;
        flex: 0 0 auto;
        user-select: none;
        transition: background-color .15s ease, color .15s ease, transform .15s ease;
    }

    .emsp-i:hover,
    .emsp-i:focus-visible {
        background: #7a1e2b;
        color: #ffffff;
        outline: none;
        transform: scale(1.12);
    }

    /* Info icons inside buttons and table headers */
    .emsp-btn .emsp-i {
        margin-left: 0;
        width: .95rem;
        height: .95rem;
        font-size: .62rem;
        background: rgba(255, 255, 255, .28);
        color: #fff;
    }

    .emsp-btn:hover .emsp-i {
        background: rgba(255, 255, 255, .42);
    }

    .emsp-btn-light .emsp-i {
        background: #eadfd2;
        color: #7a5a3f;
    }

    .emsp-btn-light:hover .emsp-i {
        background: #7a1e2b;
        color: #fff;
    }

    .emsp-table th .emsp-i {
        width: .9rem;
        height: .9rem;
        margin-left: .22rem;
        font-size: .6rem;
        vertical-align: middle;
        text-transform: none;
        letter-spacing: 0;
    }

    .emsp-tip-pop {
        position: fixed;
        z-index: 10000;
        max-width: 320px;
        padding: .55rem .72rem;
        border-radius: .5rem;
        background: #2a1a1b;
        color: #fff8f0;
        font-size: .76rem;
        line-height: 1.45;
        font-weight: 400;
        letter-spacing: 0;
        text-transform: none;
        text-align: left;
        white-space: pre-line;
        box-shadow: 0 12px 30px -10px rgba(0, 0, 0, .55);
        pointer-events: none;
        opacity: 0;
        transform: translateY(3px);
        transition: opacity .12s ease, transform .12s ease;
    }

    .emsp-tip-pop.is-visible {
        opacity: 1;
        transform: translateY(0);
    }

    .emsp-tip-pop::after {
        content: '';
        position: absolute;
        left: var(--tip-arrow, 50%);
        margin-left: -5px;
        border: 5px solid transparent;
    }

    .emsp-tip-pop[data-placement="top"]::after {
        top: 100%;
        border-top-color: #2a1a1b;
    }

    .emsp-tip-pop[data-placement="bottom"]::after {
        bottom: 100%;
        border-bottom-color: #2a1a1b;
    }

    /* ============================================================
       Readable data-first type system — Inter (one variable sans for the
       whole app, normal + italic). Deep burgundy, warm brass, paper-cream.
       Layered on the base theme. No decorative serif in working screens.
       ============================================================ */

    @font-face {
        font-family: 'Inter';
        font-style: normal;
        font-weight: 400 700;
        font-display: swap;
        src: url('/fonts/inter-latin.woff2') format('woff2');
    }

    @font-face {
        font-family: 'Inter';
        font-style: italic;
        font-weight: 400 700;
        font-display: swap;
        src: url('/fonts/inter-italic-latin.woff2') format('woff2');
    }

    :root {
        --emsp-wine-900: #3c0d16;
        --emsp-wine-800: #52111d;
        --emsp-wine-700: #6d1726;
        --emsp-wine-600: #882335;
        --emsp-brass-600: #b08642;
        --emsp-brass-500: #c99b52;
        --emsp-brass-300: #e7ca92;
        --emsp-paper: #fffdf8;
        --emsp-line: rgba(166, 134, 94, .30);
        --emsp-ink: #2c1b1d;
        --emsp-ink-soft: #8b7566;
        --emsp-font-display: 'Inter', ui-sans-serif, system-ui, sans-serif;
        --emsp-font-sans: 'Inter', ui-sans-serif, system-ui, sans-serif;
    }

    body.fi-body {
        font-family: var(--emsp-font-sans) !important;
        color: var(--emsp-ink);
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
        text-rendering: optimizeLegibility;
        letter-spacing: -.002em;
        font-variant-numeric: tabular-nums lining-nums;
    }

    body.fi-body button,
    body.fi-body input,
    body.fi-body select,
    body.fi-body textarea {
        font-family: inherit !important;
    }

    body.fi-body {
        background-color: #f8f1e5 !important;
        background-image:
            radial-gradient(1200px 640px at 108% -12%, rgba(199, 154, 82, .24), transparent 62%),
            radial-gradient(900px 560px at -12% 108%, rgba(108, 23, 38, .13), transparent 62%),
            repeating-linear-gradient(115deg, rgba(90, 60, 40, .016) 0 1px, transparent 1px 9px) !important;
        background-attachment: fixed !important;
    }

    /* Sidebar */
    .fi-sidebar,
    .fi-main-sidebar {
        background: linear-gradient(180deg, #fcf8f1 0%, #f7efe3 100%) !important;
        border-right: 1px solid rgba(136, 102, 66, .18) !important;
        box-shadow: 12px 0 36px -34px rgba(61, 13, 22, .55);
    }

    .fi-sidebar-header {
        background: transparent !important;
        border-bottom: 1px solid rgba(136, 102, 66, .15) !important;
    }

    .fi-sidebar-header .fi-logo {
        filter: drop-shadow(0 8px 12px rgba(61, 13, 22, .16));
    }

    .fi-sidebar-group-label {
        color: #7a614b !important;
        font-size: .75rem !important;
        font-weight: 600 !important;
        letter-spacing: .01em !important;
        text-transform: none;
        opacity: 1 !important;
    }

    .fi-sidebar-item-button {
        border-radius: .72rem !important;
        transition: background-color .18s ease, box-shadow .18s ease, transform .18s ease;
    }

    .fi-sidebar-item-button:hover {
        background: rgba(108, 23, 38, .06) !important;
        transform: translateX(2px);
    }

    .fi-sidebar-item-label {
        color: #4c382e;
        font-weight: 500 !important;
    }

    .fi-sidebar-item-button svg {
        color: #9c7a63;
        transition: color .18s ease;
    }

    .fi-sidebar-item-button:hover svg {
        color: var(--emsp-wine-700);
    }

    .fi-sidebar-item-active .fi-sidebar-item-button {
        background: linear-gradient(90deg, rgba(108, 23, 38, .15), rgba(199, 154, 82, .07)) !important;
        box-shadow: inset 3px 0 0 var(--emsp-brass-500), 0 6px 16px -14px rgba(61, 13, 22, .6) !important;
    }

    .fi-sidebar-item-active .fi-sidebar-item-label {
        color: var(--emsp-wine-700) !important;
        font-weight: 600 !important;
    }

    .fi-sidebar-item-active .fi-sidebar-item-button svg {
        color: var(--emsp-wine-700) !important;
    }

    /* Topbar + global search */
    .fi-topbar nav {
        background: rgba(254, 250, 243, .84) !important;
        -webkit-backdrop-filter: blur(18px) saturate(1.25);
        backdrop-filter: blur(18px) saturate(1.25);
        border-bottom: 1px solid rgba(136, 102, 66, .16) !important;
        box-shadow: 0 10px 30px -28px rgba(61, 13, 22, .5) !important;
    }

    .fi-global-search-field .fi-input-wrp {
        border-radius: 9999px !important;
        background: rgba(255, 253, 248, .8) !important;
        box-shadow: inset 0 0 0 1px rgba(136, 102, 66, .17) !important;
    }

    .fi-global-search-field .fi-input-wrp:focus-within {
        box-shadow: inset 0 0 0 1px var(--emsp-brass-500), 0 0 0 3px rgba(199, 154, 82, .2) !important;
    }

    .fi-icon-btn {
        border-radius: .65rem;
        transition: background-color .16s ease, color .16s ease;
    }

    .fi-icon-btn:hover {
        background: rgba(108, 23, 38, .07) !important;
    }

    .fi-user-avatar {
        box-shadow: 0 0 0 2px #fffdf8, 0 0 0 3.5px var(--emsp-brass-500);
    }

    /* Page headers & breadcrumbs */
    .fi-header-heading {
        font-family: var(--emsp-font-display) !important;
        font-weight: 600 !important;
        font-size: clamp(1.75rem, 2vw, 2.05rem) !important;
        letter-spacing: -.02em !important;
        line-height: 1.15 !important;
        color: var(--emsp-ink) !important;
    }

    .fi-header-heading::after {
        content: '';
        display: block;
        width: 2.75rem;
        height: 2px;
        margin-top: .55rem;
        border-radius: 9999px;
        background: linear-gradient(90deg, var(--emsp-brass-500), rgba(199, 154, 82, 0));
    }

    .fi-breadcrumbs {
        font-size: .8125rem !important;
        font-weight: 500;
        letter-spacing: .01em;
        text-transform: none;
    }

    .fi-breadcrumbs-item-label {
        font-size: .8125rem !important;
        font-weight: 500 !important;
        color: #6f5a49 !important;
    }

    .fi-breadcrumbs-item-label:hover {
        color: var(--emsp-wine-700) !important;
    }

    /* Cards, widgets, table containers */
    .fi-section,
    .fi-wi-chart,
    .fi-wi-table,
    .fi-wi-stats-overview-stat,
    .fi-ta-ctn {
        border: 1px solid var(--emsp-line) !important;
        border-radius: 1rem !important;
        background-color: rgba(255, 253, 248, .93) !important;
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, .9), 0 20px 48px -36px rgba(61, 13, 22, .5) !important;
    }

    .fi-section .fi-ta-ctn {
        border: 0 !important;
        border-radius: 0 !important;
        background: transparent !important;
        box-shadow: none !important;
    }

    .fi-section-header-heading,
    .fi-modal-heading {
        font-family: var(--emsp-font-sans) !important;
        font-weight: 600 !important;
        letter-spacing: -.01em;
        font-size: 1.05rem !important;
        color: var(--emsp-ink) !important;
    }

    .fi-section-header-description {
        color: #8d7a6b !important;
        font-size: .8rem;
    }

    .fi-modal-window {
        border-radius: 1.25rem !important;
        border: 1px solid var(--emsp-line);
        box-shadow: 0 40px 70px -36px rgba(61, 13, 22, .55) !important;
    }

    .fi-dropdown-panel {
        border-radius: .85rem !important;
        border: 1px solid var(--emsp-line);
        background: #fffdf8 !important;
        box-shadow: 0 24px 48px -28px rgba(61, 13, 22, .45) !important;
    }

    /* Stat cards */
    .fi-wi-stats-overview-stat {
        position: relative;
        overflow: hidden;
        padding: 1.15rem 1.25rem !important;
        background: linear-gradient(180deg, #fffdf8 0%, #fbf6ec 100%) !important;
        transition: transform .22s ease, box-shadow .22s ease !important;
    }

    .fi-wi-stats-overview-stat::before {
        content: '';
        position: absolute;
        left: 0;
        right: 0;
        top: 0;
        height: 3px;
        background: linear-gradient(90deg, var(--emsp-wine-700), var(--emsp-brass-500));
        opacity: .95;
    }

    .fi-wi-stats-overview-stat:hover {
        transform: translateY(-3px);
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, .9), 0 26px 42px -26px rgba(61, 13, 22, .42) !important;
    }

    .fi-wi-stats-overview-stat-label {
        text-transform: none;
        letter-spacing: 0;
        font-size: .8125rem !important;
        font-weight: 500 !important;
        color: #6f5a49 !important;
    }

    .fi-wi-stats-overview-stat-value {
        font-family: var(--emsp-font-sans) !important;
        font-size: 1.9rem !important;
        font-weight: 600 !important;
        letter-spacing: -.02em;
        line-height: 1.12 !important;
        color: var(--emsp-ink) !important;
        font-variant-numeric: tabular-nums;
    }

    .fi-wi-stats-overview-stat-description {
        color: #8b7666 !important;
        font-size: .75rem !important;
    }

    /* Buttons */
    .fi-btn {
        border-radius: .7rem !important;
        font-weight: 600 !important;
        letter-spacing: .01em;
        transition: transform .15s ease, box-shadow .18s ease, filter .15s ease, background-color .15s ease;
    }

    .fi-btn-color-primary {
        background: linear-gradient(180deg, #8c2435 0%, #711a29 55%, #591320 100%) !important;
        color: #fff8ee !important;
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, .18), 0 12px 22px -16px rgba(61, 13, 22, .7) !important;
    }

    .fi-btn-color-primary:hover {
        filter: brightness(1.08);
        transform: translateY(-1px);
    }

    .fi-btn-color-gray {
        background: #fffaf3 !important;
        color: #5d4034 !important;
        box-shadow: inset 0 0 0 1px rgba(136, 102, 66, .24) !important;
    }

    .fi-btn-color-gray:hover {
        background: #fffdf9 !important;
    }

    /* Inputs, selects, labels */
    .fi-input-wrp {
        border-radius: .7rem !important;
        background: #fffdf8 !important;
        box-shadow: inset 0 0 0 1px rgba(136, 102, 66, .19), 0 1px 2px rgba(61, 13, 22, .05) !important;
        transition: box-shadow .18s ease, background-color .18s ease;
    }

    .fi-input-wrp:focus-within {
        background: #fff !important;
        box-shadow: inset 0 0 0 1px var(--emsp-brass-500), 0 0 0 3px rgba(199, 154, 82, .22) !important;
    }

    .fi-input-wrp .fi-input {
        background: transparent !important;
    }

    .fi-fo-field-wrp-label {
        font-weight: 550 !important;
        color: #5b4437;
        letter-spacing: .005em;
    }

    .fi-fo-field-wrp-hint {
        color: #958072 !important;
    }

    /* Tables */
    .fi-ta-header-cell {
        background: #fbf5e9 !important;
        color: #6b5441 !important;
        font-size: .8125rem !important;
        font-weight: 600 !important;
        letter-spacing: 0;
        text-transform: none;
        padding-top: .78rem !important;
        padding-bottom: .78rem !important;
        border-bottom: 1px solid rgba(166, 134, 94, .25) !important;
    }

    .fi-ta-cell {
        padding-top: .8rem !important;
        padding-bottom: .8rem !important;
    }

    .fi-ta-row {
        transition: background-color .16s ease;
    }

    .fi-ta-row:hover {
        background-color: #fdf8f0 !important;
    }

    .fi-badge {
        border-radius: 9999px !important;
        font-weight: 550 !important;
        font-size: .75rem !important;
        letter-spacing: .01em;
    }

    .fi-ta-content {
        scrollbar-width: thin;
        scrollbar-color: #cbb69b transparent;
    }

    @media (min-width: 1024px) {
        /* A touch more room for content; labels still fit comfortably. */
        .fi-layout {
            --sidebar-width: 18rem !important;
        }

        /* Keep the primary row action (Record cutting) and the More menu
           reachable while the wide table scrolls sideways. */
        .fi-ta-actions-cell,
        .fi-ta-actions-header-cell {
            position: sticky !important;
            right: 0;
            z-index: 2;
            background-color: #fffdf8 !important;
            box-shadow: -14px 0 18px -18px rgba(61, 13, 22, .4);
        }

        .fi-ta-actions-header-cell {
            background-color: #fbf5e9 !important;
        }

        .fi-ta-row:hover .fi-ta-actions-cell {
            background-color: #fdf8f0 !important;
        }
    }

    /* ============================================================
       Sign-in — split screen brand panel (desktop)
       ============================================================ */
    .emsp-auth-showcase {
        display: none;
    }

    .emsp-auth-intro {
        margin: -.5rem 0 1.5rem;
        text-align: center;
        font-size: .86rem;
        line-height: 1.65;
        color: #8e7663;
    }

    @media (min-width: 1024px) {
        body:has(.emsp-auth-showcase) {
            background: #f8f1e5 !important;
        }

        body:has(.emsp-auth-showcase) .fi-simple-layout {
            padding-left: 44vw;
            min-height: 100vh;
            justify-content: center;
        }

        body:has(.emsp-auth-showcase) .fi-simple-main-ctn {
            width: 100%;
            padding: 2.5rem;
        }

        body:has(.emsp-auth-showcase) .fi-simple-main {
            max-width: 29rem !important;
            margin: 0 !important;
            padding: 2.6rem 2.75rem !important;
            border: 1px solid var(--emsp-line);
            border-radius: 1.5rem !important;
            background: rgba(255, 252, 246, .96) !important;
            box-shadow: 0 40px 70px -44px rgba(61, 13, 22, .5), inset 0 1px 0 #fff !important;
            -webkit-backdrop-filter: blur(14px);
            backdrop-filter: blur(14px);
        }

        body:has(.emsp-auth-showcase) .fi-simple-header .fi-logo {
            display: none;
        }

        body:has(.emsp-auth-showcase) .fi-simple-header-heading {
            font-family: var(--emsp-font-display);
            font-size: 2rem;
            font-weight: 600;
            letter-spacing: -.03em;
            color: var(--emsp-ink);
        }

        .emsp-auth-showcase {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: fixed;
            inset: 0 auto 0 0;
            width: 44vw;
            z-index: 30;
            padding: 2.6rem 3.2rem;
            overflow: hidden;
            color: #fff7ea;
            background:
                radial-gradient(820px 520px at 100% 0%, rgba(201, 150, 60, .30), transparent 60%),
                radial-gradient(700px 500px at 0% 100%, rgba(201, 150, 60, .15), transparent 55%),
                linear-gradient(145deg, #3d0e18 0%, #5c1321 42%, #2e0a12 100%);
            box-shadow: inset -1px 0 0 rgba(255, 255, 255, .08);
        }

        .emsp-auth-showcase::before {
            content: '';
            position: absolute;
            width: 38rem;
            height: 38rem;
            right: -17rem;
            top: -14rem;
            border-radius: 9999px;
            border: 1px solid rgba(230, 196, 132, .25);
            box-shadow: 0 0 0 2.5rem rgba(230, 196, 132, .03), 0 0 0 6rem rgba(230, 196, 132, .025);
            pointer-events: none;
        }

        .emsp-auth-showcase::after {
            content: '';
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            height: .35rem;
            background: linear-gradient(90deg, var(--emsp-brass-500), rgba(199, 154, 82, 0));
        }

        .emsp-auth-showcase__top {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .emsp-auth-logo {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: .5rem .55rem;
            border-radius: 1rem;
            background: #fbf5e9;
            box-shadow: 0 16px 30px -18px rgba(0, 0, 0, .7);
        }

        .emsp-auth-logo img {
            height: 4.1rem;
            width: auto;
        }

        .emsp-auth-word {
            font-family: var(--emsp-font-display);
            font-size: 1.35rem;
            font-weight: 600;
            letter-spacing: -.02em;
            color: #fff7ea;
        }

        .emsp-auth-smallcaps {
            margin-top: .15rem;
            font-size: .75rem;
            font-weight: 600;
            letter-spacing: .13em;
            text-transform: uppercase;
            color: #d7ac64;
        }

        .emsp-auth-showcase__body {
            position: relative;
            z-index: 1;
            max-width: 31rem;
        }

        .emsp-auth-kicker {
            margin-bottom: 1rem;
            font-size: .8125rem;
            font-weight: 600;
            letter-spacing: .01em;
            text-transform: none;
            color: #d7ac64;
        }

        .emsp-auth-title {
            margin: 0;
            font-family: var(--emsp-font-display);
            font-size: clamp(2.4rem, 3vw, 3rem);
            font-weight: 500;
            line-height: 1.08;
            letter-spacing: -.035em;
            color: #fff6e8;
        }

        .emsp-auth-title em {
            font-style: italic;
            color: #e8c98c;
        }

        .emsp-auth-lede {
            margin-top: 1.25rem;
            max-width: 29rem;
            font-size: .93rem;
            line-height: 1.8;
            color: rgba(255, 243, 226, .76);
        }

        .emsp-auth-points {
            display: grid;
            gap: .7rem;
            margin: 1.8rem 0 0;
            padding: 0;
            list-style: none;
        }

        .emsp-auth-points li {
            display: flex;
            align-items: center;
            gap: .7rem;
            font-size: .875rem;
            letter-spacing: .01em;
            color: #f4e4cf;
        }

        .emsp-auth-points li::before {
            content: '';
            flex: 0 0 auto;
            width: .42rem;
            height: .42rem;
            border-radius: 9999px;
            background: #d9af6b;
            box-shadow: 0 0 0 3px rgba(217, 175, 107, .14);
        }

        .emsp-auth-foot {
            position: relative;
            z-index: 1;
            font-size: .75rem;
            font-weight: 500;
            letter-spacing: .04em;
            text-transform: none;
            color: rgba(255, 244, 226, .7);
        }
    }

    /* ============================================================
       Shop-floor / touch-first responsive layer
       Phones + tablets (≤1199px): 44px touch targets, card-style
       Filament table rows (labels injected by the script below), and
       an always-visible primary form action.
       ============================================================ */
    @media (max-width: 1199px) {
        .fi-btn { min-height: 44px !important; padding-inline: 1rem; font-size: .9375rem; }
        .fi-icon-btn { min-width: 44px !important; min-height: 44px !important; }
        .fi-input-wrp { min-height: 44px; }
        .fi-input, .fi-select-input { font-size: 1rem !important; }
        .fi-fo-field-wrp-label { font-size: .875rem; }
        .fi-sidebar-item-button { min-height: 44px !important; }
        .fi-dropdown-list-item { min-height: 44px !important; }
        .fi-ta-pagination button, .fi-ta-pagination a { min-height: 44px !important; min-width: 44px; }
        .fi-checkbox-input { width: 1.15rem !important; height: 1.15rem !important; }
        .fi-link { display: inline-flex; align-items: center; min-height: 44px; padding-block: .35rem; }
        .fi-topbar .fi-dropdown-trigger > button { min-width: 44px !important; min-height: 44px !important; display: inline-flex; align-items: center; justify-content: center; }

        .emsp-btn { min-height: 44px; height: auto; padding-top: .5rem; padding-bottom: .5rem; }
        .emsp-input { min-height: 44px; height: 44px; font-size: 1rem; }

        /* Card-style Filament tables (all columns stay visible; labels via [data-label]) */
        .fi-ta-ctn { overflow: visible !important; }
        .fi-ta-content { overflow-x: visible !important; padding-bottom: 0 !important; }
        .fi-ta-content table.fi-ta-table { display: block; width: 100% !important; }
        .fi-ta-table thead { display: none; }
        .fi-ta-table tbody { display: flex; flex-direction: column; gap: .75rem; padding: .75rem; }
        .fi-ta-table tbody tr.fi-ta-row {
            display: block !important;
            border: 1px solid var(--emsp-line) !important;
            border-radius: .95rem !important;
            background: #fffdf8 !important;
            box-shadow: 0 12px 26px -24px rgba(61, 13, 22, .55);
            padding: .75rem .9rem .7rem;
        }
        .fi-ta-table tbody tr.fi-ta-row:hover { background: #fffdf8 !important; }
        .fi-ta-table tbody tr.fi-ta-row > td { display: block; width: auto !important; max-width: none !important; padding: 0 !important; border: 0 !important; }
        .fi-ta-table tbody tr.fi-ta-row > td.fi-ta-selection-cell { display: none !important; }
        .fi-ta-table tbody tr.fi-ta-row > td[data-label] {
            display: grid;
            grid-template-columns: minmax(5.5rem, 8rem) minmax(0, 1fr);
            align-items: center;
            gap: .75rem;
            padding: .36rem 0 !important;
            border-bottom: 1px solid rgba(166, 134, 94, .14) !important;
            text-align: left !important;
        }
        .fi-ta-table tbody tr.fi-ta-row > td[data-label]::before {
            content: attr(data-label);
            color: #806a59;
            font-size: .8125rem;
            font-weight: 500;
            line-height: 1.45;
        }
        .fi-ta-table tbody tr.fi-ta-row > td[data-label] > * { width: 100% !important; min-width: 0; }
        .fi-ta-table tbody tr.fi-ta-row > td[data-label] .fi-ta-text { padding: 0 !important; }
        .fi-ta-table tbody tr.fi-ta-row > td[data-label] .fi-ta-col-wrp { width: 100% !important; }

        /* Keep the key product + expiry fields easy to spot in each card. */
        .fi-ta-table tbody tr.fi-ta-row > td[data-label="Product"],
        .fi-ta-table tbody tr.fi-ta-row > td[data-label="Product name"] { font-weight: 600; }
        .fi-ta-table tbody tr.fi-ta-row > td[data-label="Expiry date"],
        .fi-ta-table tbody tr.fi-ta-row > td[data-label="Expiry"] { color: var(--emsp-wine-700); font-weight: 600; }
        .fi-ta-table tbody tr.fi-ta-row > td[data-label="Expiry date"]::before,
        .fi-ta-table tbody tr.fi-ta-row > td[data-label="Expiry"]::before { color: var(--emsp-wine-700); font-weight: 600; }

        .fi-ta-table tbody tr.fi-ta-row > td.fi-ta-actions-cell { padding: .65rem 0 0 !important; margin-top: .45rem; border-top: 1px solid var(--emsp-line) !important; }
        .fi-ta-actions-cell > div { padding: 0 !important; white-space: normal !important; }
        .fi-ta-actions-cell .fi-ta-actions { flex-wrap: wrap !important; gap: .5rem !important; justify-content: flex-start !important; }
        .fi-ta-actions-cell .fi-ta-actions .fi-btn { flex: 1 1 auto; justify-content: center; }
        .fi-ta-actions-cell .fi-ta-actions > .fi-link { flex: 1 1 auto; justify-content: center; border: 1px solid var(--emsp-line); border-radius: .7rem; background: #fffaf3; }
        .fi-ta-actions-cell .fi-ta-actions > .fi-dropdown { flex: 1 1 auto; display: flex; }
        .fi-ta-actions-cell .fi-ta-actions > .fi-dropdown > .fi-dropdown-trigger { width: 100%; }
        .fi-ta-actions-cell .fi-ta-actions > .fi-dropdown button.fi-btn { width: 100% !important; }
        .fi-ta-actions-cell .fi-ta-actions > .fi-dropdown .fi-dropdown-list-item { min-height: 44px; }

        /* Keep the primary form action (Create / Save) visible on long forms. */
        .fi-form-actions {
            position: sticky;
            bottom: .6rem;
            z-index: 20;
            padding: .55rem;
            margin-top: 1rem;
            border: 1px solid var(--emsp-line);
            border-radius: 1rem;
            background: rgba(255, 252, 246, .95);
            box-shadow: 0 18px 36px -24px rgba(61, 13, 22, .5);
            -webkit-backdrop-filter: blur(12px);
            backdrop-filter: blur(12px);
        }
        .fi-form-actions .fi-ac { gap: .5rem; }
        .fi-form-actions .fi-btn { min-height: 46px; }
    }

    @media (max-width: 767px) {
        .fi-header .fi-ac { width: 100%; flex-wrap: wrap; gap: .5rem; }
        .fi-header .fi-ac .fi-btn { flex: 1 1 auto; justify-content: center; }
        .fi-header-heading { font-size: 1.7rem !important; }
    }
</style>
<script>
(function () {
    if (window.__emspTipEngine) {
        return;
    }
    window.__emspTipEngine = true;

    var popup = null;
    var active = null;

    function ensurePopup() {
        // SPA navigation (wire:navigate) swaps <body>, which removes the old
        // tooltip node. Recreate it whenever it is no longer in the document.
        if (!popup || !popup.isConnected) {
            popup = document.createElement('div');
            popup.className = 'emsp-tip-pop';
            popup.setAttribute('role', 'tooltip');
            document.body.appendChild(popup);
        }
        return popup;
    }

    function resetPopup() {
        hide();
        if (popup) {
            popup.remove();
            popup = null;
        }
    }

    function show(target) {
        var text = target.getAttribute('data-emsp-tip');
        if (!text) {
            return;
        }
        active = target;
        var el = ensurePopup();
        el.textContent = text;
        el.style.left = '0px';
        el.style.top = '0px';
        el.classList.add('is-visible');

        var rect = target.getBoundingClientRect();
        var tw = el.offsetWidth;
        var th = el.offsetHeight;
        var margin = 9;

        var top = rect.top - th - margin;
        var placement = 'top';
        if (top < 6) {
            top = rect.bottom + margin;
            placement = 'bottom';
            if (top + th > window.innerHeight - 6) {
                top = Math.max(6, window.innerHeight - th - 6);
            }
        }

        var left = rect.left + rect.width / 2 - tw / 2;
        left = Math.max(8, Math.min(left, window.innerWidth - tw - 8));

        el.style.left = Math.round(left) + 'px';
        el.style.top = Math.round(top) + 'px';
        el.setAttribute('data-placement', placement);

        var arrow = Math.round(rect.left + rect.width / 2 - left);
        arrow = Math.max(14, Math.min(arrow, Math.max(14, tw - 14)));
        el.style.setProperty('--tip-arrow', arrow + 'px');
    }

    function hide() {
        active = null;
        if (popup) {
            popup.classList.remove('is-visible');
        }
    }

    function targetOf(event) {
        var node = event.target;
        if (node && node.closest) {
            return node.closest('[data-emsp-tip]');
        }
        return null;
    }

    document.addEventListener('mouseover', function (event) {
        var target = targetOf(event);
        if (target && target !== active) {
            show(target);
        }
    });

    document.addEventListener('mouseout', function (event) {
        var target = targetOf(event);
        if (!target || target !== active) {
            return;
        }
        if (event.relatedTarget && target.contains(event.relatedTarget)) {
            return;
        }
        hide();
    });

    document.addEventListener('focusin', function (event) {
        var target = targetOf(event);
        if (target) {
            show(target);
        }
    });

    document.addEventListener('focusout', function (event) {
        var target = targetOf(event);
        if (target && target === active) {
            hide();
        }
    });

    document.addEventListener('click', function (event) {
        var target = targetOf(event);
        if (target) {
            // Show the help also on tap; let the underlying button/link do its job.
            show(target);
        } else {
            hide();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            hide();
        }
    });

    window.addEventListener('scroll', hide, true);
    window.addEventListener('resize', hide);

    // Livewire SPA navigation: the page body is replaced, so close the tooltip
    // before the swap and drop the detached popup afterwards. Event listeners
    // stay on document/window, so the help keeps working on every following page.
    ['document', 'window'].forEach(function (scopeName) {
        var scope = scopeName === 'document' ? document : window;

        scope.addEventListener('livewire:navigate', hide);
        scope.addEventListener('livewire:navigated', resetPopup);
    });
})();
</script>
<script>
(function () {
    if (window.__emspMobileCards) {
        return;
    }
    window.__emspMobileCards = true;

    // Give every Filament table body cell the label of its header column.
    // CSS uses [data-label] to render readable label/value cards on phones
    // and tablets (the header row itself is hidden at those widths).
    function labelTables() {
        document.querySelectorAll('.fi-ta-content table.fi-ta-table').forEach(function (table) {
            var headRow = table.querySelector('thead tr');
            if (!headRow) {
                return;
            }

            var headers = Array.prototype.map.call(headRow.children, function (th) {
                return (th.innerText || '').trim().replace(/\s+/g, ' ');
            });

            table.querySelectorAll('tbody > tr.fi-ta-row').forEach(function (tr) {
                Array.prototype.forEach.call(tr.children, function (td, index) {
                    var label = headers[index] || '';

                    if (label && !td.classList.contains('fi-ta-actions-cell') && !td.classList.contains('fi-ta-selection-cell') && td.getAttribute('data-label') !== label) {
                        td.setAttribute('data-label', label);
                    }
                });
            });
        });
    }

    var queued = false;

    function schedule() {
        if (queued) {
            return;
        }
        queued = true;
        window.requestAnimationFrame(function () {
            queued = false;
            labelTables();
        });
    }

    document.addEventListener('DOMContentLoaded', schedule);
    document.addEventListener('livewire:navigated', schedule);
    new MutationObserver(schedule).observe(document.documentElement, { childList: true, subtree: true });
    schedule();
})();
</script>
