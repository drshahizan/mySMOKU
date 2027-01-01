<x-default-layout>
    <link rel="stylesheet" href="/css/senarai-sekretariat.css">
    <style>
        .saringan { --ungu: #4b167b; padding: clamp(1rem, 2vw, 2rem); }
        .saringan h2 i { color: var(--ungu); }
        .saringan tbody a { color: #3699ff; font-weight: 600; text-decoration: underline; text-underline-offset: 3px; }
        .saringan .nav { gap: .4rem; border-top: 1px solid #ebe5f1; padding: 1.25rem 0; }
        .saringan .nav-link { display: flex; gap: .45rem; align-items: center; border: 0; border-radius: .55rem;
            padding: .65rem .8rem; background: transparent; color: #3699ff; font-weight: 600; }
        .saringan .nav-link:hover { background: #edf6ff; }
        .saringan .nav-link.active { background: white; color: #181c32; box-shadow: inset 0 0 0 1px #e4e6ef; }
        .saringan .tapis { background: #3699ff; color: white; }
        .saringan .nav-link .badge { background: #f1416c; color: white; border-radius: 1rem; }
        .saringan .saringan-toolbar { display: flex; flex-wrap: wrap; align-items: center; gap: .75rem; margin-bottom: 1.1rem; }
        .saringan .institusi { flex: 1 1 22rem; max-width: 38rem; min-width: 0; }
        .saringan .tapis:hover { color: white; background: #187de4; }
        .saringan .excel { margin-left: auto; background: #e6f6ee; color: #12613c; }
        .saringan .excel:hover { background: #d2efdf; }
        .saringan .saringan-toolbar i { color: inherit; }
        .saringan table.dataTable { width: 100% !important; border-spacing: 0; }
        .saringan table.dataTable thead th { background-color: var(--ungu); color: white; font-weight: 600; vertical-align: middle; }
        .saringan thead th:first-child { border-radius: .6rem 0 0 0; }
        .saringan thead th:last-child { border-radius: 0 .6rem 0 0; }
        .saringan table.dataTable.table th, .saringan table.dataTable.table td { padding: .95rem .85rem; }
        .saringan table.dataTable td { border-bottom: 1px solid #eeeaf3; vertical-align: middle; }
        .saringan .nama { min-width: 12rem; }
        .saringan .ipt { min-width: 10rem; }
        .saringan tbody tr:hover { background: #f9f6fd; }
        .saringan table td .status-pill {
            display: flex;
            align-items: center;
            justify-content: center;
            box-sizing: border-box;
            width: 100%;
            height: 2.2rem;
            padding: 0 .5rem;
            white-space: nowrap;
            font-weight: 600;
            font-size: .93rem;
            border-radius: 1rem;
        }
        .saringan .page-item.active .page-link { background: var(--ungu); }
        @media (max-width: 576px) {
            .saringan .institusi { flex-basis: 100%; }
            .saringan .saringan-toolbar .btn { flex: 1; white-space: nowrap; }
        }
    </style>
    <div class="page-title mb-5">
        <h1 class="page-heading text-dark fw-bold fs-3">Permohonan</h1>
        <ul class="breadcrumb fw-semibold fs-7">
            <li class="breadcrumb-item text-dark">Permohonan</li>
            <li class="breadcrumb-item text-dark">Saringan</li>
        </ul>
    </div>


    @if(session('status_kod') == 2)
        <div class="alert alert-warning" role="alert" style="margin: 0px 15px 20px 15px; color:black!important;">
            {{ session('status') }}
        </div>
    @elseif(session('status_kod') == 3)
        <div class="alert alert-success" role="alert" style="margin: 0px 15px 20px 15px; color:black!important;">
            {{ session('status') }}
        </div>
    @endif

    @php
        $tabs = [
            'ALL' => ['KESELURUHAN', $countALL, 'ALL', $institusiPengajianALL],
            'BKOKUUA' => ['BKOKU UA', $countUA, 'UA', $institusiPengajianUA],
            'BKOKUPOLI' => ['BKOKU POLI', $countPOLI, 'POLI', $institusiPengajianPOLI],
            'BKOKUKK' => ['BKOKU KK', $countKK, 'KK', $institusiPengajianKK],
            'BKOKUIPTS' => ['BKOKU IPTS', $countIPTS, 'IPTS', $institusiPengajianIPTS],
            'PPK' => ['PPK', $countPPK, 'PPK', $institusiPengajianPPK],
            'RANKING_GAJI' => ['RANKING GAJI', $countALL, 'ALL', $institusiPengajianALL],
        ];
        $senaraiIpt = [];
        foreach ($tabs as [$label, $jumlah, $kod, $senarai]) {
            $senaraiIpt[$kod] = $senarai->pluck('nama_institusi')->values();
        }
    @endphp
    <section class="card saringan" aria-labelledby="tajuk-saringan">
        <h2 id="tajuk-saringan" class="fw-bold mb-2"><i class="fas fa-clipboard-list fs-2 me-2" aria-hidden="true"></i> Senarai Saringan Permohonan</h2>
        <p class="text-gray-700 mb-4">Klik ID permohonan untuk membuat saringan. Angka pada tab menunjukkan bilangan permohonan baharu.</p>
        <div class="nav" role="tablist" aria-label="Kategori permohonan">
            @foreach ($tabs as $key => [$label, $jumlah, $kod])
                <button type="button" class="nav-link {{ $loop->first ? 'active' : '' }}" id="tab-{{ $key }}"
                    data-bs-toggle="tab" data-bs-target="#panel-{{ $key }}" role="tab" aria-controls="panel-{{ $key }}"
                    aria-selected="{{ $loop->first ? 'true' : 'false' }}" data-kod="{{ $kod }}"
                    data-url="{{ route('senarai.permohonan.'.$key) }}"
                    data-excel="{{ route('senarai.permohonan.saringan.excel', ['programCode' => $kod]) }}">
                    {{ $label }} <span class="badge">{{ $jumlah }}</span>
                </button>
            @endforeach
        </div>
        <div class="saringan-toolbar">
            <div class="institusi">
                <label class="visually-hidden" for="institusiDropdown">Institusi pengajian</label>
                <select id="institusiDropdown" class="form-select"></select>
            </div>
            <button type="button" class="btn tapis" id="tapis" aria-label="Tapis" title="Tapis"><i class="fas fa-filter pe-0" aria-hidden="true"></i></button>
            <a id="exportSaringanExcel" target="_blank" rel="noopener" class="btn excel"><i class="fas fa-file-excel"></i> Eksport Excel</a>
        </div>
        <div class="tab-content">
            @foreach ($tabs as $key => [$label])
                <div class="tab-pane {{ $loop->first ? 'show active' : '' }}" role="tabpanel" id="panel-{{ $key }}" aria-labelledby="tab-{{ $key }}">
                    <div class="table-responsive">
                        <table class="table" aria-label="{{ $label }}">
                            <thead><tr>
                                <th>ID Permohonan</th>
                                @if ($key === 'ALL') <th>Program</th> @endif
                                <th class="nama">Nama</th>
                                <th class="ipt">Institusi Pengajian</th>
                                <th>Peringkat Pengajian</th>
                                <th>Tarikh Permohonan</th>
                                @if ($key === 'RANKING_GAJI') <th>Pendapatan Isi Rumah</th> @endif
                                <th>Status Saringan</th>
                                <th>Disaring Oleh</th>
                            </tr></thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const currentUserId = @json(Auth::id());
            const institusi = @json($senaraiIpt);
            const storageKey = 'selectedInstitusi_permohonan';
            const dropdown = $('#institusiDropdown');
            const tabs = $('.saringan [role="tab"]');
            const text = $.fn.dataTable.render.text().display;
            const tables = new Map();
            let active;

            function renderPermohonanLink(data, row) {
                const status = Number(row.status);
                if (status === 3 && row.user_id != currentUserId) return data;
                const action = status === 2 || status === 3 ? 'maklumat-permohonan' : 'papar-permohonan';
                const url = '/permohonan/sekretariat/saringan/' + action + '/' + row.id;
                return '<a href="' + url + '">' + data + '</a>';
            }

            function formatNama(data) {
                if (!data) return '-';

                var conjunctions_lower = ['bin', 'binti'];
                var conjunctions_upper = ['A/L', 'A/P'];
                var words = data.split(' ');

                for (var i = 0; i < words.length; i++) {
                    var word = words[i];

                    if (conjunctions_lower.includes(word.toLowerCase())) {
                        words[i] = word.toLowerCase();
                    } else if (conjunctions_upper.includes(word.toUpperCase())) {
                        words[i] = word.toUpperCase();
                    } else if (word.charAt(0) === "'" && word.length > 1) {
                        words[i] = "'" + word.charAt(1).toUpperCase() + word.slice(2).toLowerCase();
                    } else {
                        words[i] = word.charAt(0).toUpperCase() + word.slice(1).toLowerCase();
                    }
                }

                return words.join(' ');
            }

            function formatTarikh(data, type) {
                if (type !== 'display' && type !== 'filter') return data;
                if (!data) return ' ';

                var date = new Date(data);
                if (isNaN(date.getTime())) return ' ';

                var year = date.getFullYear();
                var month = ('0' + (date.getMonth() + 1)).slice(-2);
                var day = ('0' + date.getDate()).slice(-2);

                return day + '/' + month + '/' + year;
            }

            function renderStatusPill(data) {
                switch (data) {
                    case '1':
                        return '<span class="status-pill status-deraf">Draf</span>';
                    case '2':
                        return '<span class="status-pill status-baharu">Baharu</span>';
                    case '3':
                        return '<span class="status-pill status-sedang-disaring">Sedang Disaring</span>';
                    case '4':
                        return '<span class="status-pill status-disokong">Disokong</span>';
                    case '5':
                        return '<span class="status-pill status-dikembalikan">Dikembalikan</span>';
                    case '6':
                        return '<span class="status-pill status-layak">Layak</span>';
                    case '7':
                        return '<span class="status-pill status-tidak-layak">Tidak Layak</span>';
                    case '8':
                        return '<span class="status-pill status-dibayar">Dibayar</span>';
                    case '9':
                        return '<span class="status-pill status-batal">Batal</span>';
                    case '10':
                        return '<span class="status-pill status-batal">Berhenti</span>';
                    default:
                        return '';
                }
            }

            function columns(tab) {
                const cols = [
                    { data: 'no_rujukan_permohonan', orderable: false,
                      render: (data, type, row) => type === 'display' ? renderPermohonanLink(text(data), row) : data },
                    { data: 'smoku.nama', render: data => text(formatNama(data)) },
                    { data: 'akademik.infoipt.nama_institusi', name: 'institusi', defaultContent: '', render: $.fn.dataTable.render.text() },
                    { data: 'akademik.peringkat.peringkat', defaultContent: '', render: $.fn.dataTable.render.text() },
                    { data: 'tarikh_hantar', render: formatTarikh },
                    { data: 'status', render: data => renderStatusPill(String(data)) },
                    { data: 'dilaksanakan_oleh_nama', render: data => data === 'Tiada Maklumat' ? '-' : text(formatNama(data)) },
                ];
                if (tab.id === 'tab-ALL') {
                    cols.splice(1, 0, { data: 'program', render: data => text((data || '-').toUpperCase()) });
                } else if (tab.id === 'tab-RANKING_GAJI') {
                    cols.splice(5, 0, {
                        data: 'pendapatan_waris',
                        render: function (data, type) {
                            const amount = Number(String(data || 0).replace(/,/g, ''));
                            if (type === 'sort' || type === 'type') return amount;
                            return 'RM ' + amount.toLocaleString('en-MY', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                        }
                    });
                }
                return cols;
            }

            function updateExport() {
                const url = new URL(active.dataset.excel);
                if (dropdown.val()) url.searchParams.set('institusi', dropdown.val());
                if (active.dataset.kod === 'ALL') {
                    url.searchParams.set('jenis', active.id === 'tab-ALL' ? 'keseluruhan' : 'ranking');
                }
                $('#exportSaringanExcel').attr('href', url.href);
            }

            function filter(table) {
                const value = dropdown.val() || '';
                table.column('institusi:name').search(value, false, false).draw();
                updateExport();
            }

            function showTab(tab) {
                active = tab;
                const names = institusi[tab.dataset.kod];
                const saved = localStorage.getItem(storageKey);
                dropdown.empty().append(new Option('Pilih Institusi Pengajian', ''));
                names.forEach(name => dropdown.append(new Option(name, name)));
                dropdown.val(names.includes(saved) ? saved : '').trigger('change.select2');
                updateExport();

                if (tables.has(tab)) {
                    // Refresh screening ownership when returning to a tab.
                    const table = tables.get(tab);
                    table.column('institusi:name').search(dropdown.val() || '', false, false);
                    table.ajax.reload();
                    return;
                }
                const table = $(tab.dataset.bsTarget).find('table').DataTable({
                    order: [],
                    deferRender: true,
                    processing: true,
                    ajax: { url: tab.dataset.url, dataSrc: '' },
                    language: { url: '/assets/lang/Malay.json' },
                    columns: columns(tab),
                    initComplete: function () {
                        if (active === tab && dropdown.val()) filter(this.api());
                    }
                });
                tables.set(tab, table);
            }

            dropdown.select2({ width: '100%', minimumResultsForSearch: 0 });
            dropdown.on('change', function () {
                localStorage.setItem(storageKey, this.value);
                updateExport();
            });
            $('#tapis').on('click', () => filter(tables.get(active)));
            tabs.on('shown.bs.tab', function () { showTab(this); });
            showTab(tabs.filter('.active')[0]);
        });
    </script>
</x-default-layout>
