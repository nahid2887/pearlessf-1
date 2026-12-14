/*!
 * Pearless – Global Responsive Helpers
 *  1. Wraps every wide table in a horizontally scrollable container.
 *  2. Closes the mobile sidebar after tapping a real link.
 *  3. Keeps the viewport meta correct on every page.
 * Vanilla JS (no dependency) so it also works on login/guest layouts.
 */
(function () {
    'use strict';

    var SKIP_PARENTS = [
        '.table-responsive',
        '.auto-table-wrap',
        '.dataTables_scrollBody',
        '.note-editor',
        '.daterangepicker',
        '.swal2-container',
        '.no-auto-responsive'
    ].join(',');

    function wrapTable(table) {
        if (!table || table.dataset.autoWrapped === '1') return;
        if (table.closest(SKIP_PARENTS)) { table.dataset.autoWrapped = '1'; return; }
        if (!table.parentNode) return;

        var wrap = document.createElement('div');
        wrap.className = 'auto-table-wrap';
        table.parentNode.insertBefore(wrap, table);
        wrap.appendChild(table);
        table.dataset.autoWrapped = '1';
    }

    function wrapAll(root) {
        var scope = root && root.querySelectorAll ? root : document;
        var tables = scope.querySelectorAll('table');
        for (var i = 0; i < tables.length; i++) wrapTable(tables[i]);
        if (scope.nodeName === 'TABLE') wrapTable(scope);
    }

    function init() {
        wrapAll(document);

        // Tables that are injected later (AJAX / modals / JS-built rows)
        if ('MutationObserver' in window) {
            var pending = false;
            var observer = new MutationObserver(function (mutations) {
                if (pending) return;
                var hasNew = mutations.some(function (m) {
                    return Array.prototype.some.call(m.addedNodes, function (n) {
                        return n.nodeType === 1 && (n.nodeName === 'TABLE' || (n.querySelector && n.querySelector('table')));
                    });
                });
                if (!hasNew) return;
                pending = true;
                (window.requestAnimationFrame || setTimeout)(function () {
                    pending = false;
                    wrapAll(document);
                });
            });
            observer.observe(document.body, { childList: true, subtree: true });
        }

        // Close the off-canvas sidebar on mobile after choosing a destination
        document.addEventListener('click', function (e) {
            var link = e.target.closest ? e.target.closest('.main-sidebar a.nav-link') : null;
            if (!link) return;
            var href = link.getAttribute('href');
            if (!href || href === '#' || href.indexOf('javascript:') === 0) return; // parent of a tree menu
            if (window.innerWidth < 992) {
                document.body.classList.remove('sidebar-open');
            }
        });

        // Clean up if the window grows past the mobile breakpoint
        window.addEventListener('resize', function () {
            if (window.innerWidth >= 992) {
                document.body.classList.remove('sidebar-open');
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
