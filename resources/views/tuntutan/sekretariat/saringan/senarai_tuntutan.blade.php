<x-default-layout>
    <head>
        <title>Sekretariat BKOKU KPT | Saringan Tuntutan</title>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge, chrome=1">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">


        <link rel="stylesheet" href="/css/senarai-sekretariat.css">
    <script defer src="/js/senarai-sekretariat.js"></script>
    <style>
        .senarai-sekretariat #myTabContent table[id^=sortTable] th[data-lajur] {
            width: auto;
            min-width: 0;
            text-align: left;
        }
        .senarai-sekretariat #myTabContent table td.lajur-nama { min-width: 12rem; }
        .senarai-sekretariat #myTabContent table td.lajur-ipt { min-width: 10rem; }
        .senarai-sekretariat #myTabContent table td .status-pill {
            display: flex;
            justify-content: center;
            width: 100%;
            height: 2.2rem;
            padding: 0 .5rem;
        }
    </style>
</head>

    <body>
        <!--begin::Page title-->
	<div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
		<!--begin::Title-->
		<h1 class="page-heading d-flex text-dark fw-bold fs-3 flex-column justify-content-center my-0">Tuntutan</h1>
		<!--end::Title-->
		<!--begin::Breadcrumb-->
		<ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
			<!--begin::Item-->
			<li class="breadcrumb-item text-dark" style="color:darkblue">Tuntutan</li>
			<!--end::Item-->
			<!--begin::Item-->
			<li class="breadcrumb-item">
				<span class="bullet bg-gray-400 w-5px h-2px"></span>
			</li>
			<!--end::Item-->
			<!--begin::Item-->
			<li class="breadcrumb-item text-dark" style="color:darkblue">Saringan</li>
			<!--end::Item-->
		</ul>
	<!--end::Breadcrumb-->
	</div>
	<!--end::Page title-->
    <br>

    {{-- begin alert --}}
    @if(session('status_kod') == 2)
        <div class="alert alert-warning" role="alert" style="margin: 0px 15px 20px 15px; color:black!important;">
            {{ session('status') }}
        </div>
    @elseif(session('status_kod') == 3)
        <div class="alert alert-success" role="alert" style="margin: 0px 15px 20px 15px; color:black!important;">
            {{ session('status') }}
        </div>
    @endif
    {{-- end alert --}}
    <!-- Main body part  -->
        <div id="main-content">
            <div class="container-fluid px-0">
                <!-- Page header section  -->
                <div class="row clearfix gx-0">
                    <div class="col-lg-12">
                        <div class="card senarai-sekretariat">
                            <div class="tajuk-senarai">
                                <h2 class="fw-bold mb-2"><i class="fas fa-clipboard-list fs-2 me-2" aria-hidden="true"></i> Senarai Saringan Tuntutan</h2>
                                <p class="text-gray-700 mb-0">Klik ID tuntutan untuk membuat saringan.</p>
                            </div>

                            <ul class="nav nav-tabs" id="myTab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="keseluruhan-tab" data-bs-toggle="tab" data-bs-target="#keseluruhan" type="button" role="tab" aria-controls="keseluruhan" aria-selected="true">
                                        KESELURUHAN
                                        @if ($countALL > 0)
                                            <span class="badge badge-danger">{{ $countALL }}</span>
                                        @endif
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="bkokuUA-tab" data-bs-toggle="tab" data-bs-target="#bkokuUA" type="button" role="tab" aria-controls="bkokuUA" aria-selected="false">
                                        BKOKU UA
                                        @if ($countUA > 0)
                                            <span class="badge badge-danger">{{ $countUA }}</span>
                                        @endif
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="bkokuPOLI-tab" data-bs-toggle="tab" data-bs-target="#bkokuPOLI" type="button" role="tab" aria-controls="bkokuPOLI" aria-selected="false">
                                        BKOKU POLI
                                        @if ($countPOLI > 0)
                                            <span class="badge badge-danger">{{ $countPOLI }}</span>
                                        @endif
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="bkokuKK-tab" data-bs-toggle="tab" data-bs-target="#bkokuKK" type="button" role="tab" aria-controls="bkokuKK" aria-selected="false">
                                        BKOKU KK
                                        @if ($countKK > 0)
                                            <span class="badge badge-danger">{{ $countKK }}</span>
                                        @endif
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="bkokuIPTS-tab" data-bs-toggle="tab" data-bs-target="#bkokuIPTS" type="button" role="tab" aria-controls="bkokuIPTS" aria-selected="false">
                                        BKOKU IPTS
                                        @if ($countIPTS > 0)
                                            <span class="badge badge-danger">{{ $countIPTS }}</span>
                                        @endif
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="ppk-tab" data-bs-toggle="tab" data-bs-target="#ppk" type="button" role="tab" aria-controls="ppk" aria-selected="false">
                                        PPK
                                        @if ($countPPK > 0)
                                            <span class="badge badge-danger">{{ $countPPK }}</span>
                                        @endif
                                    </button>
                                </li>
                            </ul>

                            <!--begin::Card title-->
                            <div class="card-title">
                                <!--begin::Search-->
                                <div class="d-flex align-items-center position-relative my-1">
                                    <input type="hidden" data-kt-subscription-table-filter="search" >
                                </div>
                                <!--end::Search-->
                            </div>
                            <!--begin::Card title-->

                            <!--begin::Card toolbar-->
                            <div class="card-toolbar mt-0">
                                <!--begin::Toolbar-->
                                <div class="d-flex justify-content-between" style="margin-left: 20px;" data-kt-subscription-table-toolbar="base">
                                    <!--begin::Filter-->
                                    <!--begin::Content-->
                                    <div data-kt-subscription-table-filter="form">
                                        <!--begin::Input group-->
                                        <div class="bar-tapis">
                                            <div class="fv-row" style="min-width: 450px;">
                                                <select aria-label="Institusi pengajian" id="institusiDropdown" name="institusi" class="form-select custom-width-select js-example-basic-single">
                                                    <option value="">Pilih Institusi Pengajian</option>
                                                </select>
                                            </div>
                                            <div class="fv-row">
                                                <!--begin::Actions-->
                                                <button type="button" class="btn btn-primary" title="Tapis" aria-label="Tapis" onclick="applyFilter()"><i class="fas fa-filter pe-0" aria-hidden="true"></i></button>
                                                <!--end::Actions-->
                                            </div>
                                            <div class="fv-row">
                                                <a id="exportSaringanTuntutanExcel" href="{{ route('senarai.tuntutan.saringan.excel', ['programCode' => 'ALL']) }}" target="_blank" rel="noopener" class="btn excel"><i class="fas fa-file-excel"></i> Eksport Excel</a>
                                            </div>
                                        </div>
                                        <!--end::Input group-->

                                    </div>
                                    <!--end::Content-->
                                    <!--end::Filter-->
                                </div>

                                <!--end::Toolbar-->
                                <!--begin::Group actions-->
                                <div class="d-flex justify-content-end align-items-center d-none" data-kt-subscription-table-toolbar="selected">
                                    <div class="fw-bold me-5">
                                    <span class="me-2" data-kt-subscription-table-select="selected_count"></span>Selected</div>
                                    <button type="button" class="btn btn-danger" data-kt-subscription-table-select="delete_selected">Delete Selected</button>
                                </div>
                                <!--end::Group actions-->
                            </div>
                            <!--end::Card toolbar-->

                            <div class="tab-content p-0" id="myTabContent">
                                {{-- KESELURUHAN --}}
                                <div class="tab-pane fade show active" id="keseluruhan" role="tabpanel" aria-labelledby="keseluruhan-tab">
                                    <div class="body p-0 mx-0">
                                        <div class="table-responsive px-0">
                                            <table id="sortTable6" class="table">
                                                <thead>
                                                <tr>
                                                    <th data-lajur="id"><b>ID Tuntutan</b></th>
                                                    <th data-lajur="program"><b>Program</b></th>
                                                    <th data-lajur="nama"><b>Nama</b></th>
                                                    <th data-lajur="ipt"><b>Institusi Pengajian</b></th>
                                                    <th data-lajur="peringkat"><b>Peringkat Pengajian</b></th>
                                                    <th data-lajur="tarikh"><b>Tarikh Tuntutan</b></th>
                                                    <th data-lajur="status"><b>Status Saringan</b></th>
                                                    <th data-lajur="pegawai"><b>Disaring Oleh</b></th>
                                                </tr>
                                                </thead>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                {{-- BKOKU UA --}}
                                <div class="tab-pane fade" id="bkokuUA" role="tabpanel" aria-labelledby="bkokuUA-tab">
                                    <div class="body p-0 mx-0">
                                        <div class="table-responsive px-0">
                                            <table id="sortTable4" class="table">
                                                <thead>
                                                <tr>
                                                    <th data-lajur="id"><b>ID Tuntutan</b></th>
                                                    <th data-lajur="nama"><b>Nama</b></th>
                                                    <th data-lajur="ipt"><b>Institusi Pengajian</b></th>
                                                    <th data-lajur="peringkat"><b>Peringkat Pengajian</b></th>
                                                    <th data-lajur="tarikh"><b>Tarikh Tuntutan</b></th>
                                                    <th data-lajur="status"><b>Status Saringan</b></th>
                                                    <th data-lajur="pegawai"><b>Disaring Oleh</b></th>
                                                </tr>
                                                </thead>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                {{-- BKOKU POLI --}}
                                <div class="tab-pane fade" id="bkokuPOLI" role="tabpanel" aria-labelledby="bkokuPOLI-tab">
                                    <div class="body p-0 mx-0">
                                    <div class="table-responsive px-0">
                                        <table id="sortTable2" class="table">
                                            <thead>
                                                <tr>
                                                    <th data-lajur="id"><b>ID Tuntutan</b></th>
                                                    <th data-lajur="nama"><b>Nama</b></th>
                                                    <th data-lajur="ipt"><b>Institusi Pengajian</b></th>
                                                    <th data-lajur="peringkat"><b>Peringkat Pengajian</b></th>
                                                    <th data-lajur="tarikh"><b>Tarikh Tuntutan</b></th>
                                                    <th data-lajur="status"><b>Status Saringan</b></th>
                                                    <th data-lajur="pegawai"><b>Disaring Oleh</b></th>
                                                </tr>
                                            </thead>
                                        </table>
                                    </div>
                                    </div>
                                </div>

                                {{-- BKOKU KK --}}
                                <div class="tab-pane fade" id="bkokuKK" role="tabpanel" aria-labelledby="bkokuKK-tab">
                                    <div class="body p-0 mx-0">
                                    <div class="table-responsive px-0">
                                        <table id="sortTable3" class="table">
                                            <thead>
                                                <tr>
                                                    <th data-lajur="id"><b>ID Tuntutan</b></th>
                                                    <th data-lajur="nama"><b>Nama</b></th>
                                                    <th data-lajur="ipt"><b>Institusi Pengajian</b></th>
                                                    <th data-lajur="peringkat"><b>Peringkat Pengajian</b></th>
                                                    <th data-lajur="tarikh"><b>Tarikh Tuntutan</b></th>
                                                    <th data-lajur="status"><b>Status Saringan</b></th>
                                                    <th data-lajur="pegawai"><b>Disaring Oleh</b></th>
                                                </tr>
                                            </thead>
                                        </table>
                                    </div>
                                    </div>
                                </div>

                                {{-- BKOKU IPTS --}}
                                <div class="tab-pane fade" id="bkokuIPTS" role="tabpanel" aria-labelledby="bkokuIPTS-tab">
                                    <div class="body p-0 mx-0">
                                    <div class="table-responsive px-0">
                                        <table id="sortTable1" class="table">
                                            <thead>
                                                <tr>
                                                    <th data-lajur="id"><b>ID Tuntutan</b></th>
                                                    <th data-lajur="nama"><b>Nama</b></th>
                                                    <th data-lajur="ipt"><b>Institusi Pengajian</b></th>
                                                    <th data-lajur="peringkat"><b>Peringkat Pengajian</b></th>
                                                    <th data-lajur="tarikh"><b>Tarikh Tuntutan</b></th>
                                                    <th data-lajur="status"><b>Status Saringan</b></th>
                                                    <th data-lajur="pegawai"><b>Disaring Oleh</b></th>
                                                </tr>
                                            </thead>
                                        </table>
                                    </div>
                                    </div>
                                </div>

                                {{-- PPK--}}
                                <div class="tab-pane fade" id="ppk" role="tabpanel" aria-labelledby="ppk-tab">
                                    <div class="body p-0 mx-0">
                                    <div class="table-responsive px-0">
                                        <table id="sortTable5" class="table">
                                           <thead>
                                                <tr>
                                                    <th data-lajur="id"><b>ID Tuntutan</b></th>
                                                    <th data-lajur="nama"><b>Nama</b></th>
                                                    <th data-lajur="ipt"><b>Institusi Pengajian</b></th>
                                                    <th data-lajur="peringkat"><b>Peringkat Pengajian</b></th>
                                                    <th data-lajur="tarikh"><b>Tarikh Tuntutan</b></th>
                                                    <th data-lajur="status"><b>Status Saringan</b></th>
                                                    <th data-lajur="pegawai"><b>Disaring Oleh</b></th>
                                                </tr>
                                            </thead>
                                        </table>
                                    </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Javascript -->

        <div class="modal fade" id="dikembalikanSaringanModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content p-3" style="border-radius: 12px;">
                    <div class="modal-body text-center">
                        <p id="dikembalikanSaringanCatatan" class="mb-3">-</p>
                    </div>
                </div>
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                $('.js-example-basic-single').select2({ width: '100%', minimumResultsForSearch: 0 });
            });
        </script>
        <script>
            const currentUserId = {{ Auth::id() }};

            function statusPill(label, className) {
                return '<span class="status-pill ' + className + '">' + label + '</span>';
            }

            function escapeHtml(value) {
                return String(value || '')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#039;');
            }

            function statusDikembalikanPill(row) {
                const catatan = row && row.catatan_dikembalikan ? row.catatan_dikembalikan : '-';
                return '<span role="button" tabindex="0" class="status-pill status-dikembalikan status-pill-button" data-bs-toggle="modal" data-bs-target="#dikembalikanSaringanModal" data-catatan="' + escapeHtml(catatan) + '">Dikembalikan</span>';
            }

            document.addEventListener('show.bs.modal', function(event) {
                if (event.target.id !== 'dikembalikanSaringanModal') {
                    return;
                }

                const button = event.relatedTarget;
                const catatan = button ? button.getAttribute('data-catatan') : '-';
                document.getElementById('dikembalikanSaringanCatatan').textContent = catatan || '-';
            });
        </script>

        <script>
           document.addEventListener('DOMContentLoaded', function() {
                // Initialize JavaScript variables with data from Blade
                var bkokuIPTSList = @json($institusiPengajianIPTS->map->only(['nama_institusi'])->values());
                var bkokuPOLIList = @json($institusiPengajianPOLI->map->only(['nama_institusi'])->values());
                var bkokuKKList = @json($institusiPengajianKK->map->only(['nama_institusi'])->values());
                var bkokuUAList = @json($institusiPengajianUA->map->only(['nama_institusi'])->values());
                var ppkList = @json($institusiPengajianPPK->map->only(['nama_institusi'])->values());
                var keseluruhanList = @json($institusiPengajianALL->map->only(['nama_institusi'])->values());

                function formatNama(data) {
                    if (!data) {
                        return '';
                    }

                    var conjunctions_lower = ['bin', 'binti'];
                    var conjunctions_upper = ['A/L', 'A/P'];

                    return data.split(' ').map(function(word) {
                        if (conjunctions_lower.includes(word.toLowerCase())) {
                            return word.toLowerCase();
                        }

                        if (conjunctions_upper.includes(word.toUpperCase())) {
                            return word.toUpperCase();
                        }

                        if (word.charAt(0) === "'" && word.length > 1) {
                            return "'" + word.charAt(1).toUpperCase() + word.slice(2).toLowerCase();
                        }

                        return word.charAt(0).toUpperCase() + word.slice(1).toLowerCase();
                    }).join(' ');
                }

                function renderNoRujukanTuntutan(data, type, row) {
                    let url = '';
                    const status = row.status;
                    const ownerId = row.user_id;
                    const id = row.id;

                    if (status == 2) {
                        url = '/tuntutan/sekretariat/saringan/maklumat-tuntutan-kedua/' + id;
                        return '<a href="' + url + '" title="' + data + '">' + data + '</a>';
                    } else if (status == 3 && ownerId == currentUserId) {
                        url = '/tuntutan/sekretariat/saringan/maklumat-tuntutan-kedua/' + id;
                        return '<a href="' + url + '" title="' + data + '">' + data + '</a>';
                    } else if (status == 3 && ownerId != currentUserId) {
                        return data;
                    } else {
                        url = '/tuntutan/sekretariat/saringan/papar-tuntutan/' + id;
                        return '<a href="' + url + '" title="' + data + '">' + data + '</a>';
                    }
                }

                function renderStatusSaringan(data, type, row) {
                    switch (data) {
                        case '1': return statusPill('Draf', 'status-info');
                        case '2': return statusPill('Baharu', 'status-baharu');
                        case '3': return statusPill('Sedang Disaring', 'status-saringan');
                        case '4': return statusPill('Disokong', 'status-disokong');
                        case '5': return statusDikembalikanPill(row);
                        case '6': return statusPill('Layak', 'status-layak');
                        case '7': return statusPill('Tidak Layak', 'status-tidak-layak');
                        case '8': return statusPill('Dibayar', 'status-dibayar');
                        case '9': return statusPill('Batal', 'status-batal');
                        case '10': return statusPill('Berhenti', 'status-batal');
                        default: return '';
                    }
                }

                function formatTarikh(data, type) {
                    if (type === 'display' || type === 'filter') {
                        if (!data) return ' ';
                        var date = new Date(data);
                        if (isNaN(date.getTime())) return ' ';
                        var year = date.getFullYear();
                        var month = ('0' + (date.getMonth() + 1)).slice(-2);
                        var day = ('0' + date.getDate()).slice(-2);
                        return day + '/' + month + '/' + year;
                    }

                    return data;
                }


                // DataTable initialization functions
                function initializeDataTable6() {
                    SenaraiSekretariat.jadual('#sortTable6', {
                        ordering: true,
                            order: [],
                        ajax: {
                            url: '{{ route("senarai.tuntutan.ALL") }}',
                            dataSrc: ''
                        },
                        language: {
                            url: "/assets/lang/Malay.json"
                        },
                        columns: [
                            { data: 'no_rujukan_tuntutan', render: renderNoRujukanTuntutan },
                            {
                                data: 'permohonan.program',
                                render: function(data) {
                                    return data ? data.toUpperCase() : '';
                                }
                            },
                            { data: 'smoku.nama', render: formatNama },
                            { data: 'akademik.infoipt.nama_institusi' },
                            { data: 'akademik.peringkat.peringkat', defaultContent: '' },
                            { data: 'tarikh_hantar', render: formatTarikh },
                            { data: 'status', render: renderStatusSaringan },
                            { data: 'dilaksanakan_oleh_nama', render: formatNama }
                        ],

                        initComplete: tapisTersimpan
                    });
                }

                function initializeDataTable1() {
                    SenaraiSekretariat.jadual('#sortTable1', {
                        ordering: true, // Enable manual sorting
                            order: [], // Disable initial sorting
                            columnDefs: [
                                { orderable: false, targets: [0] }
                            ],
                        ajax: {
                            url: '{{ route("senarai.tuntutan.BKOKUIPTS") }}', // URL to fetch data from
                            dataSrc: '' // Property in the response object containing the data array
                        },
                        language: {
                            url: "/assets/lang/Malay.json"
                        },
                        columns: [
                            {
                                data: 'no_rujukan_tuntutan',
                                render: function(data, type, row) {
                                    let url = '';
                                    const status = row.status;
                                    const ownerId = row.user_id;
                                    const id = row.id;

                                    if (status == 2) {
                                        url = '/tuntutan/sekretariat/saringan/maklumat-tuntutan-kedua/' + id;
                                        return '<a href="' + url + '" title="' + data + '">' + data + '</a>';
                                    } else if (status == 3 && ownerId == currentUserId) {
                                        url = '/tuntutan/sekretariat/saringan/maklumat-tuntutan-kedua/' + id;
                                        return '<a href="' + url + '" title="' + data + '">' + data + '</a>';
                                    } else if (status == 3 && ownerId != currentUserId) {
                                        return data;
                                    } else {
                                        url = '/tuntutan/sekretariat/saringan/papar-tuntutan/' + id;
                                        return '<a href="' + url + '" title="' + data + '">' + data + '</a>';
                                    }
                                }
                            },
                            {
                                data: 'smoku.nama',
                                render: function(data, type, row) {
                                    // Define conjunctions to be handled differently
                                    var conjunctions_lower = ['bin', 'binti'];
                                    var conjunctions_upper = ['A/L', 'A/P'];

                                    // Split the nama field into words
                                    var words = data.split(' ');

                                    // Process each word
                                    for (var i = 0; i < words.length; i++) {
                                        var word = words[i];

                                        // Check if the word is a conjunction to be displayed in lowercase
                                        if (conjunctions_lower.includes(word.toLowerCase())) {
                                            // Convert the word to lowercase
                                            words[i] = word.toLowerCase();
                                        } else if (conjunctions_upper.includes(word.toUpperCase())) {
                                            // Convert the word to uppercase
                                            words[i] = word.toUpperCase();
                                        } else {
                                            // Capitalize the first letter of other words
                                            if (word.charAt(0) === "'" && word.length > 1) {
                                                words[i] = "'" + word.charAt(1).toUpperCase() + word.slice(2).toLowerCase();
                                            } else {
                                                words[i] = word.charAt(0).toUpperCase() + word.slice(1).toLowerCase();
                                            }
                                        }
                                    }

                                    // Join the words back into a single string
                                    var formatted_nama = words.join(' ');

                                    return formatted_nama;
                                }
                            },
                            { data: 'akademik.infoipt.nama_institusi' },
                            { data: 'akademik.peringkat.peringkat', defaultContent: '' },
                            {
                                data: 'tarikh_hantar',
                                render: function(data, type, row) {
                                    if (type === 'display' || type === 'filter') {
                                        if (!data) return ' '; // handle null, undefined, or empty string

                                        var date = new Date(data);
                                        if (isNaN(date.getTime())) return ' '; // handle invalid dates

                                        // Get the year, month, and day components
                                        var year = date.getFullYear();
                                        var month = ('0' + (date.getMonth() + 1)).slice(-2); // Add leading zero if needed
                                        var day = ('0' + date.getDate()).slice(-2); // Add leading zero if needed

                                        // Return the formatted date as YYYY/MM/DD
                                        return day + '/' + month + '/' + year;
                                    } else {
                                        // For sorting and other purposes, return the original data
                                        return data;
                                    }
                                }
                            },
                            {
                                data: 'status',
                                render: function(data, type, row) {
                                    var status = ''; // Initialize an empty string for the button HTML

                                    // Define the button HTML based on the status value
                                    switch (data) {
                                        case '1':
                                            status = statusPill('Draf', 'status-info');
                                            break;
                                        case '2':
                                            status = statusPill('Baharu', 'status-baharu');
                                            break;
                                        case '3':
                                            status = statusPill('Sedang Disaring', 'status-saringan');
                                            break;
                                        case '4':
                                            status = statusPill('Disokong', 'status-disokong');
                                            break;
                                        case '5':
                                            status = statusDikembalikanPill(row);
                                            break;
                                        case '6':
                                            status = statusPill('Layak', 'status-layak');
                                            break;
                                        case '7':
                                            status = statusPill('Tidak Layak', 'status-tidak-layak');
                                            break;
                                        case '8':
                                            status = statusPill('Dibayar', 'status-dibayar');
                                            break;
                                        case '9':
                                            status = statusPill('Batal', 'status-batal');
                                            break;
                                        case '10':
                                            status = statusPill('Berhenti', 'status-batal');
                                            break;
                                        default:
                                            status = ''; // Set empty string for unknown status values
                                            break;
                                    }

                                    return status;
                                }
                            },
                            {
                                data: 'dilaksanakan_oleh_nama',
                                render: function(data, type, row) {
                                    // Define conjunctions to be handled differently
                                    var conjunctions_lower = ['bin', 'binti'];
                                    var conjunctions_upper = ['A/L', 'A/P'];

                                    // Split the nama field into words
                                    var words = data.split(' ');

                                    // Process each word
                                    for (var i = 0; i < words.length; i++) {
                                        var word = words[i];

                                        // Check if the word is a conjunction to be displayed in lowercase
                                        if (conjunctions_lower.includes(word.toLowerCase())) {
                                            // Convert the word to lowercase
                                            words[i] = word.toLowerCase();
                                        } else if (conjunctions_upper.includes(word.toUpperCase())) {
                                            // Convert the word to uppercase
                                            words[i] = word.toUpperCase();
                                        } else {
                                            // Capitalize the first letter of other words
                                            if (word.charAt(0) === "'" && word.length > 1) {
                                                words[i] = "'" + word.charAt(1).toUpperCase() + word.slice(2).toLowerCase();
                                            } else {
                                                words[i] = word.charAt(0).toUpperCase() + word.slice(1).toLowerCase();
                                            }
                                        }
                                    }

                                    // Join the words back into a single string
                                    var formatted_nama = words.join(' ');

                                    return formatted_nama || '-';
                                }
                            }
                        ],

                        initComplete: tapisTersimpan

                    });
                }

                function initializeDataTable2() {
                    SenaraiSekretariat.jadual('#sortTable2', {
                        ordering: true, // Enable manual sorting
                            order: [], // Disable initial sorting
                            columnDefs: [
                                { orderable: false, targets: [0] }
                            ],
                        ajax: {
                            url: '{{ route("senarai.tuntutan.BKOKUPOLI") }}', // URL to fetch data from
                            dataSrc: '' // Property in the response object containing the data array
                        },
                        language: {
                            url: "/assets/lang/Malay.json"
                        },
                        columns: [
                            {
                                data: 'no_rujukan_tuntutan',
                                render: function(data, type, row) {
                                    let url = '';
                                    const status = row.status;
                                    const ownerId = row.user_id;
                                    const id = row.id;

                                    if (status == 2) {
                                        url = '/tuntutan/sekretariat/saringan/maklumat-tuntutan-kedua/' + id;
                                        return '<a href="' + url + '" title="' + data + '">' + data + '</a>';
                                    } else if (status == 3 && ownerId == currentUserId) {
                                        url = '/tuntutan/sekretariat/saringan/maklumat-tuntutan-kedua/' + id;
                                        return '<a href="' + url + '" title="' + data + '">' + data + '</a>';
                                    } else if (status == 3 && ownerId != currentUserId) {
                                        return data;
                                    } else {
                                        url = '/tuntutan/sekretariat/saringan/papar-tuntutan/' + id;
                                        return '<a href="' + url + '" title="' + data + '">' + data + '</a>';
                                    }
                                }
                            },
                            {
                                data: 'smoku.nama',
                                render: function(data, type, row) {
                                    // Define conjunctions to be handled differently
                                    var conjunctions_lower = ['bin', 'binti'];
                                    var conjunctions_upper = ['A/L', 'A/P'];

                                    // Split the nama field into words
                                    var words = data.split(' ');

                                    // Process each word
                                    for (var i = 0; i < words.length; i++) {
                                        var word = words[i];

                                        // Check if the word is a conjunction to be displayed in lowercase
                                        if (conjunctions_lower.includes(word.toLowerCase())) {
                                            // Convert the word to lowercase
                                            words[i] = word.toLowerCase();
                                        } else if (conjunctions_upper.includes(word.toUpperCase())) {
                                            // Convert the word to uppercase
                                            words[i] = word.toUpperCase();
                                        } else {
                                            // Capitalize the first letter of other words
                                            if (word.charAt(0) === "'" && word.length > 1) {
                                                words[i] = "'" + word.charAt(1).toUpperCase() + word.slice(2).toLowerCase();
                                            } else {
                                                words[i] = word.charAt(0).toUpperCase() + word.slice(1).toLowerCase();
                                            }
                                        }
                                    }

                                    // Join the words back into a single string
                                    var formatted_nama = words.join(' ');

                                    return formatted_nama;
                                }
                            },
                            { data: 'akademik.infoipt.nama_institusi' },
                            { data: 'akademik.peringkat.peringkat', defaultContent: '' },
                            {
                                data: 'tarikh_hantar',
                                render: function(data, type, row) {
                                    if (type === 'display' || type === 'filter') {
                                        if (!data) return ' '; // handle null, undefined, or empty string

                                        var date = new Date(data);
                                        if (isNaN(date.getTime())) return ' '; // handle invalid dates

                                        // Get the year, month, and day components
                                        var year = date.getFullYear();
                                        var month = ('0' + (date.getMonth() + 1)).slice(-2); // Add leading zero if needed
                                        var day = ('0' + date.getDate()).slice(-2); // Add leading zero if needed

                                        // Return the formatted date as YYYY/MM/DD
                                        return day + '/' + month + '/' + year;
                                    } else {
                                        // For sorting and other purposes, return the original data
                                        return data;
                                    }
                                }
                            },
                            {
                                data: 'status',
                                render: function(data, type, row) {
                                    var status = ''; // Initialize an empty string for the button HTML

                                    // Define the button HTML based on the status value
                                    switch (data) {
                                        case '1':
                                            status = statusPill('Draf', 'status-info');
                                            break;
                                        case '2':
                                            status = statusPill('Baharu', 'status-baharu');
                                            break;
                                        case '3':
                                            status = statusPill('Sedang Disaring', 'status-saringan');
                                            break;
                                        case '4':
                                            status = statusPill('Disokong', 'status-disokong');
                                            break;
                                        case '5':
                                            status = statusDikembalikanPill(row);
                                            break;
                                        case '6':
                                            status = statusPill('Layak', 'status-layak');
                                            break;
                                        case '7':
                                            status = statusPill('Tidak Layak', 'status-tidak-layak');
                                            break;
                                        case '8':
                                            status = statusPill('Dibayar', 'status-dibayar');
                                            break;
                                        case '9':
                                            status = statusPill('Batal', 'status-batal');
                                            break;
                                        case '10':
                                            status = statusPill('Berhenti', 'status-batal');
                                            break;
                                        default:
                                            status = ''; // Set empty string for unknown status values
                                            break;
                                    }

                                    return status;
                                }
                            },
                            {
                                data: 'dilaksanakan_oleh_nama',
                                render: function(data, type, row) {
                                    // Define conjunctions to be handled differently
                                    var conjunctions_lower = ['bin', 'binti'];
                                    var conjunctions_upper = ['A/L', 'A/P'];

                                    // Split the nama field into words
                                    var words = data.split(' ');

                                    // Process each word
                                    for (var i = 0; i < words.length; i++) {
                                        var word = words[i];

                                        // Check if the word is a conjunction to be displayed in lowercase
                                        if (conjunctions_lower.includes(word.toLowerCase())) {
                                            // Convert the word to lowercase
                                            words[i] = word.toLowerCase();
                                        } else if (conjunctions_upper.includes(word.toUpperCase())) {
                                            // Convert the word to uppercase
                                            words[i] = word.toUpperCase();
                                        } else {
                                            // Capitalize the first letter of other words
                                            if (word.charAt(0) === "'" && word.length > 1) {
                                                words[i] = "'" + word.charAt(1).toUpperCase() + word.slice(2).toLowerCase();
                                            } else {
                                                words[i] = word.charAt(0).toUpperCase() + word.slice(1).toLowerCase();
                                            }
                                        }
                                    }

                                    // Join the words back into a single string
                                    var formatted_nama = words.join(' ');

                                    return formatted_nama || '-';
                                }
                            }
                        ],

                        initComplete: tapisTersimpan
                    });
                }

                function initializeDataTable3() {
                    SenaraiSekretariat.jadual('#sortTable3', {
                        ordering: true, // Enable manual sorting
                            order: [], // Disable initial sorting
                            columnDefs: [
                                { orderable: false, targets: [0] }
                            ],
                        ajax: {
                            url: '{{ route("senarai.tuntutan.BKOKUKK") }}', // URL to fetch data from
                            dataSrc: '' // Property in the response object containing the data array
                        },
                        language: {
                            url: "/assets/lang/Malay.json"
                        },
                        columns: [
                            {
                                data: 'no_rujukan_tuntutan',
                                render: function(data, type, row) {
                                    let url = '';
                                    const status = row.status;
                                    const ownerId = row.user_id;
                                    const id = row.id;

                                    if (status == 2) {
                                        url = '/tuntutan/sekretariat/saringan/maklumat-tuntutan-kedua/' + id;
                                        return '<a href="' + url + '" title="' + data + '">' + data + '</a>';
                                    } else if (status == 3 && ownerId == currentUserId) {
                                        url = '/tuntutan/sekretariat/saringan/maklumat-tuntutan-kedua/' + id;
                                        return '<a href="' + url + '" title="' + data + '">' + data + '</a>';
                                    } else if (status == 3 && ownerId != currentUserId) {
                                        return data;
                                    } else {
                                        url = '/tuntutan/sekretariat/saringan/papar-tuntutan/' + id;
                                        return '<a href="' + url + '" title="' + data + '">' + data + '</a>';
                                    }
                                }
                            },
                            {
                                data: 'smoku.nama',
                                render: function(data, type, row) {
                                    // Define conjunctions to be handled differently
                                    var conjunctions_lower = ['bin', 'binti'];
                                    var conjunctions_upper = ['A/L', 'A/P'];

                                    // Split the nama field into words
                                    var words = data.split(' ');

                                    // Process each word
                                    for (var i = 0; i < words.length; i++) {
                                        var word = words[i];

                                        // Check if the word is a conjunction to be displayed in lowercase
                                        if (conjunctions_lower.includes(word.toLowerCase())) {
                                            // Convert the word to lowercase
                                            words[i] = word.toLowerCase();
                                        } else if (conjunctions_upper.includes(word.toUpperCase())) {
                                            // Convert the word to uppercase
                                            words[i] = word.toUpperCase();
                                        } else {
                                            // Capitalize the first letter of other words
                                            if (word.charAt(0) === "'" && word.length > 1) {
                                                words[i] = "'" + word.charAt(1).toUpperCase() + word.slice(2).toLowerCase();
                                            } else {
                                                words[i] = word.charAt(0).toUpperCase() + word.slice(1).toLowerCase();
                                            }
                                        }
                                    }

                                    // Join the words back into a single string
                                    var formatted_nama = words.join(' ');

                                    return formatted_nama;
                                }
                            },
                            { data: 'akademik.infoipt.nama_institusi' },
                            { data: 'akademik.peringkat.peringkat', defaultContent: '' },
                            {
                                data: 'tarikh_hantar',
                                render: function(data, type, row) {
                                    if (type === 'display' || type === 'filter') {
                                        if (!data) return ' '; // handle null, undefined, or empty string

                                        var date = new Date(data);
                                        if (isNaN(date.getTime())) return ' '; // handle invalid dates

                                        // Get the year, month, and day components
                                        var year = date.getFullYear();
                                        var month = ('0' + (date.getMonth() + 1)).slice(-2); // Add leading zero if needed
                                        var day = ('0' + date.getDate()).slice(-2); // Add leading zero if needed

                                        // Return the formatted date as YYYY/MM/DD
                                        return day + '/' + month + '/' + year;
                                    } else {
                                        // For sorting and other purposes, return the original data
                                        return data;
                                    }
                                }
                            },
                            {
                                data: 'status',
                                render: function(data, type, row) {
                                    var status = ''; // Initialize an empty string for the button HTML

                                    // Define the button HTML based on the status value
                                    switch (data) {
                                        case '1':
                                            status = statusPill('Draf', 'status-info');
                                            break;
                                        case '2':
                                            status = statusPill('Baharu', 'status-baharu');
                                            break;
                                        case '3':
                                            status = statusPill('Sedang Disaring', 'status-saringan');
                                            break;
                                        case '4':
                                            status = statusPill('Disokong', 'status-disokong');
                                            break;
                                        case '5':
                                            status = statusDikembalikanPill(row);
                                            break;
                                        case '6':
                                            status = statusPill('Layak', 'status-layak');
                                            break;
                                        case '7':
                                            status = statusPill('Tidak Layak', 'status-tidak-layak');
                                            break;
                                        case '8':
                                            status = statusPill('Dibayar', 'status-dibayar');
                                            break;
                                        case '9':
                                            status = statusPill('Batal', 'status-batal');
                                            break;
                                        case '10':
                                            status = statusPill('Berhenti', 'status-batal');
                                            break;
                                        default:
                                            status = ''; // Set empty string for unknown status values
                                            break;
                                    }

                                    return status;
                                }
                            },
                            {
                                data: 'dilaksanakan_oleh_nama',
                                render: function(data, type, row) {
                                    // Define conjunctions to be handled differently
                                    var conjunctions_lower = ['bin', 'binti'];
                                    var conjunctions_upper = ['A/L', 'A/P'];

                                    // Split the nama field into words
                                    var words = data.split(' ');

                                    // Process each word
                                    for (var i = 0; i < words.length; i++) {
                                        var word = words[i];

                                        // Check if the word is a conjunction to be displayed in lowercase
                                        if (conjunctions_lower.includes(word.toLowerCase())) {
                                            // Convert the word to lowercase
                                            words[i] = word.toLowerCase();
                                        } else if (conjunctions_upper.includes(word.toUpperCase())) {
                                            // Convert the word to uppercase
                                            words[i] = word.toUpperCase();
                                        } else {
                                            // Capitalize the first letter of other words
                                            if (word.charAt(0) === "'" && word.length > 1) {
                                                words[i] = "'" + word.charAt(1).toUpperCase() + word.slice(2).toLowerCase();
                                            } else {
                                                words[i] = word.charAt(0).toUpperCase() + word.slice(1).toLowerCase();
                                            }
                                        }
                                    }

                                    // Join the words back into a single string
                                    var formatted_nama = words.join(' ');

                                    return formatted_nama || '-';
                                }
                            }
                        ],

                        initComplete: tapisTersimpan
                    });
                }

                function initializeDataTable4() {
                    SenaraiSekretariat.jadual('#sortTable4', {
                        ordering: true, // Enable manual sorting
                            order: [], // Disable initial sorting
                            columnDefs: [
                                { orderable: false, targets: [0] }
                            ],
                        ajax: {
                            url: '{{ route("senarai.tuntutan.BKOKUUA") }}', // URL to fetch data from
                            dataSrc: '' // Property in the response object containing the data array
                        },
                        language: {
                            url: "/assets/lang/Malay.json"
                        },
                        columns: [
                            {
                                data: 'no_rujukan_tuntutan',
                                render: function(data, type, row) {
                                    let url = '';
                                    const status = row.status;
                                    const ownerId = row.user_id;
                                    const id = row.id;

                                    if (status == 2) {
                                        url = '/tuntutan/sekretariat/saringan/maklumat-tuntutan-kedua/' + id;
                                        return '<a href="' + url + '" title="' + data + '">' + data + '</a>';
                                    } else if (status == 3 && ownerId == currentUserId) {
                                        url = '/tuntutan/sekretariat/saringan/maklumat-tuntutan-kedua/' + id;
                                        return '<a href="' + url + '" title="' + data + '">' + data + '</a>';
                                    } else if (status == 3 && ownerId != currentUserId) {
                                        return data;
                                    } else {
                                        url = '/tuntutan/sekretariat/saringan/papar-tuntutan/' + id;
                                        return '<a href="' + url + '" title="' + data + '">' + data + '</a>';
                                    }
                                }
                            },
                            {
                                data: 'smoku.nama',
                                render: function(data, type, row) {
                                    // Define conjunctions to be handled differently
                                    var conjunctions_lower = ['bin', 'binti'];
                                    var conjunctions_upper = ['A/L', 'A/P'];

                                    // Split the nama field into words
                                    var words = data.split(' ');

                                    // Process each word
                                    for (var i = 0; i < words.length; i++) {
                                        var word = words[i];

                                        // Check if the word is a conjunction to be displayed in lowercase
                                        if (conjunctions_lower.includes(word.toLowerCase())) {
                                            // Convert the word to lowercase
                                            words[i] = word.toLowerCase();
                                        } else if (conjunctions_upper.includes(word.toUpperCase())) {
                                            // Convert the word to uppercase
                                            words[i] = word.toUpperCase();
                                        } else {
                                            // Capitalize the first letter of other words
                                            if (word.charAt(0) === "'" && word.length > 1) {
                                                words[i] = "'" + word.charAt(1).toUpperCase() + word.slice(2).toLowerCase();
                                            } else {
                                                words[i] = word.charAt(0).toUpperCase() + word.slice(1).toLowerCase();
                                            }
                                        }
                                    }

                                    // Join the words back into a single string
                                    var formatted_nama = words.join(' ');

                                    return formatted_nama;
                                }
                            },
                            { data: 'akademik.infoipt.nama_institusi' },
                            { data: 'akademik.peringkat.peringkat', defaultContent: '' },
                            {
                                data: 'tarikh_hantar',
                                render: function(data, type, row) {
                                    if (type === 'display' || type === 'filter') {
                                        if (!data) return ' '; // handle null, undefined, or empty string

                                        var date = new Date(data);
                                        if (isNaN(date.getTime())) return ' '; // handle invalid dates

                                        // Get the year, month, and day components
                                        var year = date.getFullYear();
                                        var month = ('0' + (date.getMonth() + 1)).slice(-2); // Add leading zero if needed
                                        var day = ('0' + date.getDate()).slice(-2); // Add leading zero if needed

                                        // Return the formatted date as YYYY/MM/DD
                                        return day + '/' + month + '/' + year;
                                    } else {
                                        // For sorting and other purposes, return the original data
                                        return data;
                                    }
                                }
                            },
                            {
                                data: 'status',
                                render: function(data, type, row) {
                                    var status = ''; // Initialize an empty string for the button HTML

                                    // Define the button HTML based on the status value
                                    switch (data) {
                                        case '1':
                                            status = statusPill('Draf', 'status-info');
                                            break;
                                        case '2':
                                            status = statusPill('Baharu', 'status-baharu');
                                            break;
                                        case '3':
                                            status = statusPill('Sedang Disaring', 'status-saringan');
                                            break;
                                        case '4':
                                            status = statusPill('Disokong', 'status-disokong');
                                            break;
                                        case '5':
                                            status = statusDikembalikanPill(row);
                                            break;
                                        case '6':
                                            status = statusPill('Layak', 'status-layak');
                                            break;
                                        case '7':
                                            status = statusPill('Tidak Layak', 'status-tidak-layak');
                                            break;
                                        case '8':
                                            status = statusPill('Dibayar', 'status-dibayar');
                                            break;
                                        case '9':
                                            status = statusPill('Batal', 'status-batal');
                                            break;
                                        case '10':
                                            status = statusPill('Berhenti', 'status-batal');
                                            break;
                                        default:
                                            status = ''; // Set empty string for unknown status values
                                            break;
                                    }

                                    return status;
                                }
                            },
                            {
                                data: 'dilaksanakan_oleh_nama',
                                render: function(data, type, row) {
                                    // Define conjunctions to be handled differently
                                    var conjunctions_lower = ['bin', 'binti'];
                                    var conjunctions_upper = ['A/L', 'A/P'];

                                    // Split the nama field into words
                                    var words = data.split(' ');

                                    // Process each word
                                    for (var i = 0; i < words.length; i++) {
                                        var word = words[i];

                                        // Check if the word is a conjunction to be displayed in lowercase
                                        if (conjunctions_lower.includes(word.toLowerCase())) {
                                            // Convert the word to lowercase
                                            words[i] = word.toLowerCase();
                                        } else if (conjunctions_upper.includes(word.toUpperCase())) {
                                            // Convert the word to uppercase
                                            words[i] = word.toUpperCase();
                                        } else {
                                            // Capitalize the first letter of other words
                                            if (word.charAt(0) === "'" && word.length > 1) {
                                                words[i] = "'" + word.charAt(1).toUpperCase() + word.slice(2).toLowerCase();
                                            } else {
                                                words[i] = word.charAt(0).toUpperCase() + word.slice(1).toLowerCase();
                                            }
                                        }
                                    }

                                    // Join the words back into a single string
                                    var formatted_nama = words.join(' ');

                                    return formatted_nama || '-';
                                }
                            }
                        ],

                        initComplete: tapisTersimpan
                    });
                }

                function initializeDataTable5() {
                    SenaraiSekretariat.jadual('#sortTable5', {
                        ordering: true, // Enable manual sorting
                            order: [], // Disable initial sorting
                            columnDefs: [
                                { orderable: false, targets: [0] }
                            ],
                        ajax: {
                            url: '{{ route("senarai.tuntutan.PPK") }}', // URL to fetch data from
                            dataSrc: '' // Property in the response object containing the data array
                        },
                        language: {
                            url: "/assets/lang/Malay.json"
                        },
                        columns: [
                            {
                                data: 'no_rujukan_tuntutan',
                                render: function(data, type, row) {
                                    let url = '';
                                    const status = row.status;
                                    const ownerId = row.user_id;
                                    const id = row.id;

                                    if (status == 2) {
                                        url = '/tuntutan/sekretariat/saringan/maklumat-tuntutan-kedua/' + id;
                                        return '<a href="' + url + '" title="' + data + '">' + data + '</a>';
                                    } else if (status == 3 && ownerId == currentUserId) {
                                        url = '/tuntutan/sekretariat/saringan/maklumat-tuntutan-kedua/' + id;
                                        return '<a href="' + url + '" title="' + data + '">' + data + '</a>';
                                    } else if (status == 3 && ownerId != currentUserId) {
                                        return data;
                                    } else {
                                        url = '/tuntutan/sekretariat/saringan/papar-tuntutan/' + id;
                                        return '<a href="' + url + '" title="' + data + '">' + data + '</a>';
                                    }
                                }
                            },
                            {
                                data: 'smoku.nama',
                                render: function(data, type, row) {
                                    // Define conjunctions to be handled differently
                                    var conjunctions_lower = ['bin', 'binti'];
                                    var conjunctions_upper = ['A/L', 'A/P'];

                                    // Split the nama field into words
                                    var words = data.split(' ');

                                    // Process each word
                                    for (var i = 0; i < words.length; i++) {
                                        var word = words[i];

                                        // Check if the word is a conjunction to be displayed in lowercase
                                        if (conjunctions_lower.includes(word.toLowerCase())) {
                                            // Convert the word to lowercase
                                            words[i] = word.toLowerCase();
                                        } else if (conjunctions_upper.includes(word.toUpperCase())) {
                                            // Convert the word to uppercase
                                            words[i] = word.toUpperCase();
                                        } else {
                                            // Capitalize the first letter of other words
                                            if (word.charAt(0) === "'" && word.length > 1) {
                                                words[i] = "'" + word.charAt(1).toUpperCase() + word.slice(2).toLowerCase();
                                            } else {
                                                words[i] = word.charAt(0).toUpperCase() + word.slice(1).toLowerCase();
                                            }
                                        }
                                    }

                                    // Join the words back into a single string
                                    var formatted_nama = words.join(' ');

                                    return formatted_nama;
                                }
                            },
                            { data: 'akademik.infoipt.nama_institusi' },
                            { data: 'akademik.peringkat.peringkat', defaultContent: '' },
                            {
                                data: 'tarikh_hantar',
                                render: function(data, type, row) {
                                    if (type === 'display' || type === 'filter') {
                                        if (!data) return ' '; // handle null, undefined, or empty string

                                        var date = new Date(data);
                                        if (isNaN(date.getTime())) return ' '; // handle invalid dates

                                        // Get the year, month, and day components
                                        var year = date.getFullYear();
                                        var month = ('0' + (date.getMonth() + 1)).slice(-2); // Add leading zero if needed
                                        var day = ('0' + date.getDate()).slice(-2); // Add leading zero if needed

                                        // Return the formatted date as YYYY/MM/DD
                                        return day + '/' + month + '/' + year;
                                    } else {
                                        // For sorting and other purposes, return the original data
                                        return data;
                                    }
                                }
                            },
                            {
                                data: 'status',
                                render: function(data, type, row) {
                                    var status = ''; // Initialize an empty string for the button HTML

                                    // Define the button HTML based on the status value
                                    switch (data) {
                                        case '1':
                                            status = statusPill('Draf', 'status-info');
                                            break;
                                        case '2':
                                            status = statusPill('Baharu', 'status-baharu');
                                            break;
                                        case '3':
                                            status = statusPill('Sedang Disaring', 'status-saringan');
                                            break;
                                        case '4':
                                            status = statusPill('Disokong', 'status-disokong');
                                            break;
                                        case '5':
                                            status = statusDikembalikanPill(row);
                                            break;
                                        case '6':
                                            status = statusPill('Layak', 'status-layak');
                                            break;
                                        case '7':
                                            status = statusPill('Tidak Layak', 'status-tidak-layak');
                                            break;
                                        case '8':
                                            status = statusPill('Dibayar', 'status-dibayar');
                                            break;
                                        case '9':
                                            status = statusPill('Batal', 'status-batal');
                                            break;
                                        case '10':
                                            status = statusPill('Berhenti', 'status-batal');
                                            break;
                                        default:
                                            status = ''; // Set empty string for unknown status values
                                            break;
                                    }

                                    return status;
                                }
                            },
                            {
                                data: 'dilaksanakan_oleh_nama',
                                render: function(data, type, row) {
                                    // Define conjunctions to be handled differently
                                    var conjunctions_lower = ['bin', 'binti'];
                                    var conjunctions_upper = ['A/L', 'A/P'];

                                    // Split the nama field into words
                                    var words = data.split(' ');

                                    // Process each word
                                    for (var i = 0; i < words.length; i++) {
                                        var word = words[i];

                                        // Check if the word is a conjunction to be displayed in lowercase
                                        if (conjunctions_lower.includes(word.toLowerCase())) {
                                            // Convert the word to lowercase
                                            words[i] = word.toLowerCase();
                                        } else if (conjunctions_upper.includes(word.toUpperCase())) {
                                            // Convert the word to uppercase
                                            words[i] = word.toUpperCase();
                                        } else {
                                            // Capitalize the first letter of other words
                                            if (word.charAt(0) === "'" && word.length > 1) {
                                                words[i] = "'" + word.charAt(1).toUpperCase() + word.slice(2).toLowerCase();
                                            } else {
                                                words[i] = word.charAt(0).toUpperCase() + word.slice(1).toLowerCase();
                                            }
                                        }
                                    }

                                    // Join the words back into a single string
                                    var formatted_nama = words.join(' ');

                                    return formatted_nama || '-';
                                }
                            }
                        ],

                        initComplete: tapisTersimpan
                    });
                }

                $('#institusiDropdown').on('change', function () {
                    localStorage.setItem('selectedInstitusi_tuntutan', $(this).val());
                });

                // Function to update the institution dropdown
                function tapisTersimpan() {
                    if ($(this).closest('.tab-pane').hasClass('active') && $('#institusiDropdown').val()) applyFilter();
                }

                function updateInstitusiDropdown(institusiList) {
                        SenaraiSekretariat.institusi(institusiList);
                        const saved = localStorage.getItem('selectedInstitusi_tuntutan');
                        if (institusiList.some(item => item.nama_institusi === saved)) $('#institusiDropdown').val(saved).trigger('change.select2');
                    }

                // Add an event listener for tab clicks
                $('#myTab .nav-link').on('shown.bs.tab', function() {
                    // Get the ID of the active tab
                    var activeTabId = $(this).attr('id');

                    // Update the institution dropdown based on the active tab
                    switch (activeTabId) {
                        case 'keseluruhan-tab':
                            updateInstitusiDropdown(keseluruhanList);
                            initializeDataTable6();
                            break;
                        case 'bkokuIPTS-tab':
                            updateInstitusiDropdown(bkokuIPTSList);
                            initializeDataTable1();
                            break;
                        case 'bkokuPOLI-tab':
                            updateInstitusiDropdown(bkokuPOLIList);
                            initializeDataTable2();
                            break;
                        case 'bkokuKK-tab':
                            updateInstitusiDropdown(bkokuKKList);
                            initializeDataTable3();
                            break;
                        case 'bkokuUA-tab':
                            updateInstitusiDropdown(bkokuUAList);
                            initializeDataTable4();
                            break;
                        case 'ppk-tab':
                            updateInstitusiDropdown(ppkList);
                            initializeDataTable5();
                            break;
                    }

                    updateSaringanTuntutanExportLink(activeTabId);
                });

                // Trigger the function for the default active tab
                updateInstitusiDropdown(keseluruhanList);
                initializeDataTable6();
                updateSaringanTuntutanExportLink('keseluruhan-tab');
            });
        </script>

        <script>
            function applyFilter() {
                SenaraiSekretariat.tapis();
                updateSaringanTuntutanExportLink();
            }

            function updateSaringanTuntutanExportLink(activeTabId)
            {
                activeTabId = activeTabId || $('#myTab .nav-link.active').attr('id') || 'bkokuUA-tab';
                var programMap = {
                    'keseluruhan-tab': { code: 'ALL', label: 'KESELURUHAN' },
                    'bkokuUA-tab': { code: 'UA', label: 'BKOKU UA' },
                    'bkokuPOLI-tab': { code: 'POLI', label: 'BKOKU POLI' },
                    'bkokuKK-tab': { code: 'KK', label: 'BKOKU KK' },
                    'bkokuIPTS-tab': { code: 'IPTS', label: 'BKOKU IPTS' },
                    'ppk-tab': { code: 'PPK', label: 'PPK' }
                };
                var selectedProgram = programMap[activeTabId] || programMap['bkokuUA-tab'];
                var exportUrl = "{{ route('senarai.tuntutan.saringan.excel', ['programCode' => '__PROGRAM__']) }}".replace('__PROGRAM__', selectedProgram.code);
                var selectedInstitusi = $('#institusiDropdown').val() || '';

                if (selectedInstitusi) {
                    exportUrl += '?institusi=' + encodeURIComponent(selectedInstitusi);
                }

                $('#exportSaringanTuntutanExcel')
                    .attr('href', exportUrl);
            }
        </script>
    </body>
</x-default-layout>
