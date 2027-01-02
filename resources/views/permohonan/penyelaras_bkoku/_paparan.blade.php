<style>
    .card.bkoku-list { border: 1px solid #e7e3ee; border-radius: 1rem; padding: clamp(1rem, 2vw, 2rem); }
    .bkoku-list .header, .bkoku-list .body { padding: 0; margin: 0; }
    .bkoku-list .header h2 { font-size: 1.45rem; font-weight: 600; color: #141d38; line-height: 1.4; border-bottom: 1px solid #e8e1ef; padding-bottom: 1rem; margin-bottom: 1rem; }
    .bkoku-list .header h2 i { color: #541b80; margin-right: .7rem; font-size: 1.25rem; }
    .bkoku-list .header h2 small { display: block; color: #515d74; font-weight: 400; font-size: 1rem; margin-top: .4rem; }
    .bkoku-list #sortTable2 { table-layout: fixed; width: 100% !important; min-width: 96rem; }
    .bkoku-list #sortTable2.details { min-width: 110rem; }
    .bkoku-list #sortTable2 :is(th,td) { vertical-align: middle; white-space: normal; overflow-wrap: anywhere; padding: .85rem .7rem !important; }
    .bkoku-list #sortTable2 tbody td:first-child:not([colspan]) {
        white-space: nowrap; overflow-wrap: normal; font-variant-numeric: tabular-nums;
    }
    .bkoku-list #sortTable2 th { background: #390060; color: white; }
    .bkoku-list th:first-child { border-top-left-radius: .6rem; }
    .bkoku-list th:last-child { border-top-right-radius: .6rem; }
    .bkoku-list td:first-child a { color: #176bd4; text-decoration: underline; text-underline-offset: .2rem; }
    .bkoku-list #sortTable2 .status-pill {
        display: inline-flex; align-items: center; justify-content: center; gap: .35rem;
        width: 100% !important; max-width: 11rem; height: auto !important; min-height: 2.3rem;
        padding: .4rem !important; border: 0; border-radius: 2rem; font-weight: 600;
        font-size: .95rem; line-height: 1.3; color: white; text-decoration: none;
    }
    .bkoku-list .status-deraf { background-color: #7239ea; }
    .bkoku-list .status-baharu, .bkoku-list .status-belum-tuntut { background-color: #1f73e8; }
    .bkoku-list .status-sedang-disaring { background-color: #ea4fb5; }
    .bkoku-list #sortTable2 .status-disokong { background-color: #ffbf00; color: #382900; }
    .bkoku-list .status-dikembalikan { background-color: #e65f4f; }
    .bkoku-list .status-layak { background-color: #50cd89; }
    .bkoku-list .status-tidak-layak { background-color: #f1416c; }
    .bkoku-list .status-dibayar { background-color: #10a4ad; }
    .bkoku-list .status-batal { background-color: #6c757d; }
    .bkoku-list .status-berhenti { background-color: #488bcd; }
    .bkoku-list #sortTable2 :is(button,a).status-pill:hover { filter: brightness(.9); }
    .bkoku-list #sortTable2 .btn-icon { padding: 0; border: 0; margin: 0 .1rem !important; }
</style>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        $('#sortTable2').DataTable({
            autoWidth: false,
            order: [],
            language: { url: '/assets/lang/Malay.json' }
        });

        // Only mount the selected student's form, including after a DataTables redraw.
        document.getElementById('sortTable2').addEventListener('click', event => {
            const trigger = event.target.closest('[data-claim-template]');
            if (!trigger) return;
            event.preventDefault();
            const template = document.getElementById(trigger.dataset.claimTemplate);
            if (!template) return;

            const modal = template.content.querySelector('.modal').cloneNode(true);
            document.body.appendChild(modal);
            const dialog = new bootstrap.Modal(modal);
            modal.addEventListener('hidden.bs.modal', () => {
                $(modal).find('.select2-hidden-accessible').select2('destroy');
                dialog.dispose();
                modal.remove();
                trigger.focus();
            }, { once: true });
            dialog.show(trigger);
        });
    });
</script>
