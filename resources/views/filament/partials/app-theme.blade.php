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
