<style>
    #pratonton-saringan {
        position:fixed; inset:0 0 0 auto; z-index:1050; width:60vw; background:white;
        box-shadow:-8px 0 36px #23113726; border-left:1px solid #e4deeb;
        display:flex; flex-direction:column;
    }
    #pratonton-saringan[hidden] { display:none; }
    #pratonton-saringan header { display:flex; align-items:center; gap:1rem; flex-wrap:wrap; padding:1.25rem; border-bottom:1px solid #e4deeb; }
    #pratonton-saringan h2 { flex:1; font-size:1.35rem; margin:0; }
    #pratonton-saringan .isi { padding:1.5rem; overflow:auto; overscroll-behavior:contain; overflow-wrap:anywhere; }
    #pratonton-saringan :is(h3,summary) { background:#f4eefb; color:#531780; padding:1rem; border-radius:.6rem; font-size:1rem; font-weight:600; }
    #pratonton-saringan dl { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:1.25rem; padding:1rem; }
    #pratonton-saringan dt { color:#596279; font-weight:500; }
    #pratonton-saringan dd { margin:.25rem 0 0; font-weight:600; }
    #pratonton-saringan details { margin-bottom:1rem; }
    #pratonton-saringan summary { cursor:pointer; }
    #pratonton-saringan details p { margin:1rem 0; }
    #pratonton-saringan img { display:block; max-width:100%; margin:auto; }
    #pratonton-saringan embed { width:100%; height:65vh; }
    @media(max-width: 900px) { #pratonton-saringan { width:100%; } }
    @media(max-width: 540px) { #pratonton-saringan dl { grid-template-columns:1fr; } }
</style>
<aside id="pratonton-saringan" hidden aria-labelledby="tajuk-pratonton">
    <header>
        <h2 id="tajuk-pratonton"></h2>
        <a target="_blank" rel="noopener" class="btn btn-sm btn-light-primary">
            Buka tab baharu <i class="fas fa-external-link-alt ms-1" aria-hidden="true"></i>
        </a>
        <button type="button" class="btn btn-icon btn-light" aria-label="Tutup pratonton" title="Tutup pratonton (Esc)">
            <i class="fas fa-times" aria-hidden="true"></i>
        </button>
    </header>
    <div class="isi" aria-live="polite" tabindex="0"></div>
</aside>
<script>
(() => {
    const panel = document.getElementById('pratonton-saringan');
    document.body.append(panel);
    const body = panel.querySelector('.isi');
    const close = panel.querySelector('button');
    let trigger, request;

    function add(parent, tag, text) {
        const node = document.createElement(tag);
        if (text) node.textContent = text;
        parent.append(node);
        return node;
    }

    function profile(page, output) {
        let list;
        for (const row of page.querySelectorAll('.profile-form tr')) {
            const cells = row.cells;
            if (!cells.length) continue;
            const label = cells[0].textContent.trim();
            if (cells[0].classList.contains('header-part')) {
                add(output, 'h3', label);
                list = add(output, 'dl');
            } else if (list && cells.length === 3) {
                const field = add(list, 'div');
                add(field, 'dt', label);
                add(field, 'dd', cells[2].textContent.trim() || '-');
            } else if (list && label) {
                add(output, 'p', label);
            }
        }
    }

    function documents(page, output) {
        const accordion = page.querySelector('#accordionPanelsStayOpenExample');
        if (!accordion) return;
        for (const item of accordion.querySelectorAll('.accordion-item')) {
            const name = item.querySelector('.accordion-button').textContent.trim();
            const section = add(output, 'details');
            add(section, 'summary', name);
            add(section, 'p', item.querySelector('.accordion-body p')?.textContent.trim());
            const file = item.querySelector('.accordion-body img, .accordion-body embed');
            if (!file) {
                add(section, 'p', 'Tiada dokumen.');
                continue;
            }
            const url = new URL(file.getAttribute('src'), location.href);
            if (url.origin !== location.origin || !url.pathname.startsWith('/assets/dokumen/permohonan/')) continue;
            const download = add(section, 'a', 'Muat turun dokumen');
            download.href = url.href;
            download.download = '';
            section.addEventListener('toggle', () => {
                if (!section.open || section.querySelector('img,embed')) return;
                const preview = add(section, file.localName);
                if (file.localName === 'img') preview.alt = name;
                else preview.type = 'application/pdf';
                preview.title = name;
                preview.src = url.href;
            });
        }
        if (!output.childElementCount) add(output, 'p', 'Tiada dokumen.');
    }

    function hide() {
        request?.abort();
        panel.hidden = true;
        body.replaceChildren();
        trigger?.setAttribute('aria-expanded', 'false');
        trigger?.focus({preventScroll:true});
    }
    close.addEventListener('click', hide);
    document.addEventListener('keydown', e => {
        if (!panel.hidden && e.key === 'Escape') hide();
    });

    document.querySelectorAll('#saring a[data-pratonton]').forEach(link => {
        link.addEventListener('click', async e => {
            if (e.ctrlKey || e.metaKey || e.shiftKey || e.altKey) return;
            e.preventDefault();
            request?.abort();
            request = new AbortController();
            const {signal} = request;
            trigger?.setAttribute('aria-expanded', 'false');
            trigger = link;
            link.setAttribute('aria-expanded', 'true');
            panel.querySelector('h2').textContent = link.textContent.trim();
            panel.querySelector('a').href = link.href;
            panel.hidden = false;
            body.textContent = 'Memuatkan maklumat...';
            body.scrollTop = 0;
            close.focus({preventScroll:true});
            try {
                const response = await fetch(link.href, {signal, cache:'no-store'});
                if (!response.ok || response.redirected) throw new Error();
                const html = await response.text();
                if (signal.aborted) return;
                const page = document.createElement('template');
                page.innerHTML = html;
                const output = document.createDocumentFragment();
                if (link.dataset.pratonton === 'dokumen') documents(page.content, output);
                else profile(page.content, output);
                if (!output.childElementCount) throw new Error();
                body.replaceChildren(output);
            } catch (error) {
                if (!signal.aborted) body.textContent = 'Pratonton tidak dapat dimuatkan. Cuba buka tab baharu.';
            }
        });
    });
})();
</script>
