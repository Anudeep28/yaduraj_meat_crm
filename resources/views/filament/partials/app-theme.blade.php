{{-- Admin CSS is compiled from resources/css/filament/admin/theme.css; this partial holds page behavior only. --}}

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

    // Keep this in sync with the card-table breakpoint in
    // resources/css/filament/admin/theme.css. Desktop tables do not need labels.
    var cardQuery = window.matchMedia('(max-width: 900px)');

    // Give every Filament table body cell the label of its header column.
    // CSS uses [data-label] to render readable label/value cards on phones and
    // small tablets (the header row itself is hidden at those widths).
    function labelTables() {
        if (!cardQuery.matches) {
            return;
        }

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
        if (queued || !cardQuery.matches) {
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
    cardQuery.addEventListener('change', schedule);
    new MutationObserver(schedule).observe(document.documentElement, { childList: true, subtree: true });
    schedule();
})();
</script>
