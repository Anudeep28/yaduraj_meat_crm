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
    }
</style>
