// Enhance menu fields after page-specific Select2 setup has finished.
(() => {
    function start() {
        const $ = window.jQuery;
        if (!$?.fn?.select2) return;

        let sequence = 0;
        function enhance(field) {
            if (field.classList.contains('select2-hidden-accessible') ||
                field.closest('.modal:not(.show), .tab-pane:not(.active)') ||
                field.matches('[hidden], .d-none, [style*="display: none"], [style*="display:none"]') ||
                field.size > 1 && !field.multiple) return;

            const modal = field.closest('.modal');
            const compact = field.closest('.dataTables_length, .dt-length');
            const options = {
                width: compact ? 'auto' : '100%',
                minimumResultsForSearch: field.dataset.hideSearch === 'true' ? Infinity : 8,
                dropdownCssClass: 'sispo-options'
            };
            if (modal) options.dropdownParent = $(modal);

            // Repeated forms sometimes reuse an id. Select2 uses it for its internal cache.
            const id = field.id;
            const duplicate = id && document.getElementById(id) !== field;
            if (duplicate) field.id = 'sispo-choice-' + (++sequence);
            try {
                $(field).select2(options);
                field.classList.add('sispo-choice');
            } finally {
                if (duplicate) field.id = id;
            }
        }

        function scan(root) {
            if (root.matches('select')) enhance(root);
            else root.querySelectorAll('select').forEach(enhance);
        }

        scan(document.body);
        document.addEventListener('shown.bs.modal', event => scan(event.target));
        document.addEventListener('shown.bs.tab', () => scan(document.body));
        document.addEventListener('reset', event => {
            setTimeout(() => $(event.target).find('select.sispo-choice').trigger('change.select2'), 0);
        });

        // DataTables pagination and dynamically inserted form rows.
        new MutationObserver(records => {
            for (const record of records) {
                for (const node of record.addedNodes) {
                    if (node.nodeType === 1 && !node.matches('option, optgroup') && !node.closest('.select2-container')) {
                        scan(node);
                    }
                }
            }
        }).observe(document.body, { childList: true, subtree: true });
    }

    document.addEventListener('DOMContentLoaded', () => setTimeout(start, 0), { once: true });
})();
