<x-default-layout>
    <head>
        <title>Sekretariat BKOKU KPT</title>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge, chrome=1">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">


        <link rel="stylesheet" href="/css/senarai-sekretariat.css">
    <script defer src="/js/senarai-sekretariat.js"></script>
</head>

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
			<li class="breadcrumb-item text-dark" style="color:darkblue">Keputusan</li>
			<!--end::Item-->
		</ul>
	<!--end::Breadcrumb-->
	</div>
	<!--end::Page title-->
    <br>

    <body>
        <!-- Main body part  -->
        <div id="main-content">
            <div class="container-fluid px-0">
                <div class="block-header">
                    <div class="row clearfix gx-0">
                        <div class="card senarai-sekretariat">
                            <div class="tajuk-senarai">
                                <h2 class="fw-bold mb-2"><i class="fas fa-file-alt fs-2 me-2" aria-hidden="true"></i> Senarai Keputusan Tuntutan</h2>
                                <p class="text-gray-700 mb-0">Tapis keputusan mengikut tarikh, status atau institusi pengajian.</p>
                            </div>
                            {{-- Javascript Nav Bar --}}
                            <ul class="nav nav-tabs" id="myTab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="keseluruhan-tab" data-bs-toggle="tab" data-bs-target="#keseluruhan" type="button" role="tab" aria-controls="keseluruhan" aria-selected="true">KESELURUHAN</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="bkokuUA-tab" data-bs-toggle="tab" data-bs-target="#bkokuUA" type="button" role="tab" aria-controls="bkokuUA" aria-selected="false">BKOKU UA</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="bkokuPOLI-tab" data-bs-toggle="tab" data-bs-target="#bkokuPOLI" type="button" role="tab" aria-controls="bkokuPOLI" aria-selected="false">BKOKU POLI</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="bkokuKK-tab" data-bs-toggle="tab" data-bs-target="#bkokuKK" type="button" role="tab" aria-controls="bkokuKK" aria-selected="false">BKOKU KK</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="bkokuIPTS-tab" data-bs-toggle="tab" data-bs-target="#bkokuIPTS" type="button" role="tab" aria-controls="bkokuIPTS" aria-selected="false">BKOKU IPTS</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="ppk-tab" data-bs-toggle="tab" data-bs-target="#ppk" type="button" role="tab" aria-controls="ppk" aria-selected="false">PPK</button>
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
                                <div class="d-flex justify-content-between mt-0 mb-0" data-kt-subscription-table-toolbar="base">
                                    <!--begin::Filter-->
                                    <div class="col-md-12" data-kt-subscription-table-filter="form">
                                        <!--begin::Input group-->
                                        <div class="bar-tapis">
                                            <!-- Row 1: Date range -->
                                            <div class="col-md-8 d-flex align-items-center" style="margin-left:1%;">
                                                <input type="date" name="start_date" aria-label="Tarikh mula" id="start_date" class="form-control me-2" />
                                                <span class="mx-2">-</span>
                                                <input type="date" name="end_date" aria-label="Tarikh tamat" id="end_date" class="form-control" />
                                            </div>

                                            <!-- Row 2: Keputusan + Institusi + Filter button -->
                                            <div class="col-md-4">
                                                <select id="status" aria-label="Status keputusan" name="status" class="form-select js-example-basic-single">
                                                    <option value="">Pilih Keputusan</option>
                                                    <option value="6">Layak</option>
                                                    <option value="7">Tidak Layak</option>
                                                </select>
                                            </div>

                                            <div class="col-md-4">
                                                <select aria-label="Institusi pengajian" id="institusiDropdown" name="institusi" class="form-select js-example-basic-single">
                                                    <option value="">Pilih Institusi Pengajian</option>
                                                </select>
                                            </div>
                                            <div class="col-md-1">

                                            </div>

                                            <div class="col-md-1 d-flex">
                                                <button type="button" class="btn btn-primary" title="Tapis" aria-label="Tapis" onclick="applyFilter()"><i class="fas fa-filter pe-0" aria-hidden="true"></i></button>
                                            </div>
                                        </div>
                                        <!--end::Input group-->
                                    </div>
                                    <!--end::Filter-->
                                </div>
                                <!--end::Toolbar-->
                            </div>
                            <!--end::Card toolbar-->

                            {{-- Content Navigation Bar --}}
                            <div class="tab-content p-0" id="myTabContent">
                                {{-- KESELURUHAN --}}
                                <div class="tab-pane fade show active" id="keseluruhan" role="tabpanel" aria-labelledby="keseluruhan-tab">
                                    <div class="body p-0 mx-0">
                                        <div class="table-responsive px-0" id="table-responsive">
                                            <table id="sortTable6" class="table" style="margin-top: 0 !important;">
                                                <thead>
                                                    <tr>
                                                        <th data-lajur="id"><b>ID Tuntutan</b></th>
                                                        <th data-lajur="program"><b>Program</b></th>
                                                        <th data-lajur="nama"><b>Nama</b></th>
                                                        <th class="text-center" data-lajur="ipt"><b>Institusi Pengajian</b></th>
                                                        <th class="text-center" data-lajur="lain"><b>ID Institusi</b></th>
                                                        <th class="text-center" data-lajur="status"><b>Status</b></th>
                                                        <th class="text-center" data-lajur="peringkat"><b>Peringkat Pengajian</b></th>
                                                        <th class="text-center" data-lajur="amaun"><b>Yuran Disokong (RM)</b></th>
                                                        <th class="text-center" data-lajur="amaun"><b>Wang Saku Disokong (RM)</b></th>
                                                        <th class="text-center" data-lajur="tarikh"><b>Tarikh Kemaskini Keputusan</b></th>
                                                        <th class="text-center" data-lajur="status"><b>Status Tuntutan</b></th>
                                                    </tr>
                                                </thead>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                {{-- BKOKU UA--}}
                                <div class="tab-pane fade" id="bkokuUA" role="tabpanel" aria-labelledby="bkokuUA-tab">
                                    <div class="body p-0 mx-0">
                                        <div class="table-responsive px-0" id="table-responsive">
                                            <table id="sortTable4" class="table" style="margin-top: 0 !important;">
                                                <thead>
                                                    <tr>
                                                        <th data-lajur="id"><b>ID Tuntutan</b></th>
                                                        <th data-lajur="nama"><b>Nama</b></th>
                                                        <th class="text-center" data-lajur="ipt"><b>Institusi Pengajian</b></th>
                                                        <th class="text-center" data-lajur="lain"><b>ID Institusi</b></th>
                                                        <th class="text-center" data-lajur="status"><b>Status</b></th>
                                                        <th class="text-center" data-lajur="peringkat"><b>Peringkat Pengajian</b></th>
                                                        <th class="text-center" data-lajur="amaun"><b>Yuran Disokong (RM)</b></th>
                                                        <th class="text-center" data-lajur="amaun"><b>Wang Saku Disokong (RM)</b></th>
                                                        <th class="text-center" data-lajur="tarikh"><b>Tarikh Kemaskini Keputusan</b></th>
                                                        <th class="text-center" data-lajur="status"><b>Status Tuntutan</b></th>
                                                    </tr>
                                                </thead>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                {{-- BKOKU POLI --}}
                                <div class="tab-pane fade" id="bkokuPOLI" role="tabpanel" aria-labelledby="bkokuPOLI-tab">
                                    <div class="body p-0 mx-0">
                                        <div class="table-responsive px-0" id="table-responsive">
                                            <table id="sortTable2" class="table" style="margin-top: 0 !important;">
                                                <thead>
                                                    <tr>
                                                        <th data-lajur="id"><b>ID Tuntutan</b></th>
                                                        <th data-lajur="nama"><b>Nama</b></th>
                                                        <th class="text-center" data-lajur="ipt"><b>Institusi Pengajian</b></th>
                                                        <th class="text-center" data-lajur="lain"><b>ID Institusi</b></th>
                                                        <th class="text-center" data-lajur="status"><b>Status</b></th>
                                                        <th class="text-center" data-lajur="peringkat"><b>Peringkat Pengajian</b></th>
                                                        <th class="text-center" data-lajur="amaun"><b>Yuran Disokong (RM)</b></th>
                                                        <th class="text-center" data-lajur="amaun"><b>Wang Saku Disokong (RM)</b></th>
                                                        <th class="text-center" data-lajur="tarikh"><b>Tarikh Kemaskini Keputusan</b></th>
                                                        <th class="text-center" data-lajur="status"><b>Status Tuntutan</b></th>
                                                    </tr>
                                                </thead>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                {{-- BKOKU KK --}}
                                <div class="tab-pane fade" id="bkokuKK" role="tabpanel" aria-labelledby="bkokuKK-tab">
                                    <div class="body p-0 mx-0">
                                        <div class="table-responsive px-0" id="table-responsive">
                                            <table id="sortTable3" class="table" style="margin-top: 0 !important;">
                                                <thead>
                                                    <tr>
                                                        <th data-lajur="id"><b>ID Tuntutan</b></th>
                                                        <th data-lajur="nama"><b>Nama</b></th>
                                                        <th class="text-center" data-lajur="ipt"><b>Institusi Pengajian</b></th>
                                                        <th class="text-center" data-lajur="lain"><b>ID Institusi</b></th>
                                                        <th class="text-center" data-lajur="status"><b>Status</b></th>
                                                        <th class="text-center" data-lajur="peringkat"><b>Peringkat Pengajian</b></th>
                                                        <th class="text-center" data-lajur="amaun"><b>Yuran Disokong (RM)</b></th>
                                                        <th class="text-center" data-lajur="amaun"><b>Wang Saku Disokong (RM)</b></th>
                                                        <th class="text-center" data-lajur="tarikh"><b>Tarikh Kemaskini Keputusan</b></th>
                                                        <th class="text-center" data-lajur="status"><b>Status Tuntutan</b></th>
                                                    </tr>
                                                </thead>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                {{-- BKOKU IPTS --}}
                                <div class="tab-pane fade" id="bkokuIPTS" role="tabpanel" aria-labelledby="bkokuIPTS-tab">
                                    <div class="body p-0 mx-0">
                                        <div class="table-responsive px-0" id="table-responsive">
                                            <table id="sortTable1" class="table" style="margin-top: 0 !important;">
                                                <thead>
                                                    <tr>
                                                        <th data-lajur="id"><b>ID Tuntutan</b></th>
                                                        <th data-lajur="nama"><b>Nama</b></th>
                                                        <th class="text-center" data-lajur="ipt"><b>Institusi Pengajian</b></th>
                                                        <th class="text-center" data-lajur="lain"><b>ID Institusi</b></th>
                                                        <th class="text-center" data-lajur="status"><b>Status</b></th>
                                                        <th class="text-center" data-lajur="peringkat"><b>Peringkat Pengajian</b></th>
                                                        <th class="text-center" data-lajur="amaun"><b>Yuran Disokong (RM)</b></th>
                                                        <th class="text-center" data-lajur="amaun"><b>Wang Saku Disokong (RM)</b></th>
                                                        <th class="text-center" data-lajur="tarikh"><b>Tarikh Kemaskini Keputusan</b></th>
                                                        <th class="text-center" data-lajur="status"><b>Status Tuntutan</b></th>
                                                    </tr>
                                                </thead>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                {{-- PKK --}}
                                <div class="tab-pane fade" id="ppk" role="tabpanel" aria-labelledby="ppk-tab">
                                    <div class="body p-0 mx-0">
                                        <div class="table-responsive px-0">
                                            <table id="sortTable5" class="table" style="margin-top: 0 !important;">
                                                <thead>
                                                    <tr>
                                                        <th data-lajur="id"><b>ID Tuntutan</b></th>
                                                        <th data-lajur="nama"><b>Nama</b></th>
                                                        <th class="text-center" data-lajur="ipt"><b>Institusi Pengajian</b></th>
                                                        <th class="text-center" data-lajur="lain"><b>ID Institusi</b></th>
                                                        <th class="text-center" data-lajur="status"><b>Status</b></th>
                                                        <th class="text-center" data-lajur="peringkat"><b>Peringkat Pengajian</b></th>
                                                        <th class="text-center" data-lajur="amaun"><b>Wang Saku Disokong (RM)</b></th>
                                                        <th class="text-center" data-lajur="tarikh"><b>Tarikh Kemaskini Keputusan</b></th>
                                                        <th class="text-center" data-lajur="status"><b>Status Tuntutan</b></th>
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

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                $('.js-example-basic-single').select2({ width: '100%', minimumResultsForSearch: 0 });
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

                function formatAmount(data) {
                    if (data === null || data === '') {
                        return '';
                    }

                    return parseFloat(data).toFixed(2);
                }

                function formatStudentName(data) {
                    if (!data) {
                        return '';
                    }

                    var conjunctionsLower = ['bin', 'binti'];
                    var conjunctionsUpper = ['A/L', 'A/P'];
                    var words = data.trim().split(/\s+/);

                    for (var i = 0; i < words.length; i++) {
                        var word = words[i];

                        if (conjunctionsLower.includes(word.toLowerCase())) {
                            words[i] = word.toLowerCase();
                        } else if (conjunctionsUpper.includes(word.toUpperCase())) {
                            words[i] = word.toUpperCase();
                        } else if (word.charAt(0) === "'" && word.length > 1) {
                            words[i] = "'" + word.charAt(1).toUpperCase() + word.slice(2).toLowerCase();
                        } else {
                            words[i] = word.charAt(0).toUpperCase() + word.slice(1).toLowerCase();
                        }
                    }

                    return words.join(' ');
                }

                function renderKeputusanStatus(data, row) {
                    switch (data) {
                        case '5':
                            return '<span class="keputusan-status-pill status-dikembalikan">Dikembalikan</span>';
                        case '6':
                            var route = "{{ route('generate-pdf', ['permohonanId' => ':permohonanId']) }}";
                            var url = route.replace(':permohonanId', row.permohonan_id);
                            return '<a href="' + url + '" class="keputusan-status-pill status-layak">' +
                                        '<i class="fa fa-download fa-sm" aria-hidden="true"></i> Layak' +
                                    '</a>';
                        case '7':
                            return '<span class="keputusan-status-pill status-tidak-layak">Tidak Layak</span>';
                        default:
                            return '';
                    }
                }

                // DataTable initialization functions
                function initializeDataTable6() {
                    SenaraiSekretariat.jadual('#sortTable6', {
                        ordering: true,
                        order: [],
                        columnDefs: [
                            { orderable: false, targets: [0] },
                            { targets: [4], visible: false },
                            { targets: [5], visible: false }
                        ],
                        ajax: {
                            url: '{{ route("senarai.keputusan.tuntutan.ALL") }}',
                            dataSrc: ''
                        },
                        language: {
                            url: "/assets/lang/Malay.json"
                        },
                        columns: [
                            { data: 'no_rujukan_tuntutan' },
                            {
                                data: 'program',
                                render: function(data) {
                                    return data ? data.toUpperCase() : '';
                                }
                            },
                            {
                                data: 'smoku.nama',
                                render: function(data, type, row) {
                                    return formatStudentName(data);
                                }
                            },
                            { data: 'akademik.infoipt.nama_institusi' },
                            { data: 'akademik.infoipt.id_institusi' },
                            { data: 'status' },
                            { data: 'akademik.peringkat.peringkat', defaultContent: '' },
                            {
                                data: 'yuran_disokong',
                                className: 'text-center',
                                render: function(data, type, row) {
                                    return formatAmount(data);
                                }
                            },
                            {
                                data: 'wang_saku_disokong',
                                className: 'text-center',
                                render: function(data, type, row) {
                                    return formatAmount(data);
                                }
                            },
                            {
                                data: 'updated_at',
                                render: function(data, type, row) {
                                    if (type === 'display' || type === 'filter') {
                                        if (data === null) {
                                            return '';
                                        }

                                        var date = new Date(data);
                                        var year = date.getFullYear();
                                        var month = ('0' + (date.getMonth() + 1)).slice(-2);
                                        var day = ('0' + date.getDate()).slice(-2);
                                        return day + '/' + month + '/' + year;
                                    }

                                    return data;
                                }
                            },
                            {
                                data: 'status',
                                render: function(data, type, row) {
                                    return renderKeputusanStatus(data, row);
                                }
                            }
                        ]
                    });
                }

                function initializeDataTable1() {
                    SenaraiSekretariat.jadual('#sortTable1', {
                        ordering: true, // Enable manual sorting
                            order: [], // Disable initial sorting
                            columnDefs: [
                                { orderable: false, targets: [0] },
                                { targets: [3], visible: false }, // Hide column (index 4)
                                { targets: [4], visible: false } // Hide column (index 5)
                            ],
                        ajax: {
                            url: '{{ route("senarai.keputusan.tuntutan.IPTS") }}', // URL to fetch data from
                            dataSrc: '' // Property in the response object containing the data array

                        },
                        language: {
                            url: "/assets/lang/Malay.json"
                        },
                        columns: [
                            {
                                data: 'no_rujukan_tuntutan',
                            },
                            {
                                data: 'smoku.nama',
                                render: function(data, type, row) {
                                    return formatStudentName(data);
                                }
                            },
                            { data: 'akademik.infoipt.nama_institusi' },
                            { data: 'akademik.infoipt.id_institusi' },
                            { data: 'status' },
                            {
                                data: 'akademik.peringkat.peringkat',
                                render: function(data, type, row) {
                                    // Split the string into an array of words
                                    var words = data.split(' ');

                                    // Capitalize the first letter of each word
                                    for (var i = 0; i < words.length; i++) {
                                        words[i] = words[i].charAt(0).toUpperCase() + words[i].slice(1).toLowerCase();
                                    }

                                    // Join the words back into a single string
                                    var formatted_data = words.join(' ');

                                    return formatted_data;
                                }
                            },
                            {
                                data: 'yuran_disokong',
                                className: 'text-center',
                                render: function(data, type, row) {
                                    return formatAmount(data);
                                }
                            },
                            {
                                data: 'wang_saku_disokong',
                                className: 'text-center',
                                render: function(data, type, row) {
                                    return formatAmount(data);
                                }
                            },
                            {
                                data: 'updated_at',
                                render: function(data, type, row) {
                                    if (type === 'display' || type === 'filter') {
                                        if (data === null) {
                                            return '';
                                        } else {
                                            // Convert the date to a JavaScript Date object
                                            var date = new Date(data);

                                            // Get the year, month, and day components
                                            var year = date.getFullYear();
                                            var month = ('0' + (date.getMonth() + 1)).slice(-2); // Add leading zero if needed
                                            var day = ('0' + date.getDate()).slice(-2); // Add leading zero if needed

                                            // Return the formatted date as DD/MM/YYYY
                                            return day + '/' + month + '/' + year;
                                        }
                                    } else {
                                        // For sorting and other purposes, return the original data
                                        return data;
                                    }
                                }
                            },
                            {
                                data: 'status',
                                render: function(data, type, row) {
                                    return renderKeputusanStatus(data, row);
                                }
                            }
                        ]


                    });
                }

                function initializeDataTable2() {
                    SenaraiSekretariat.jadual('#sortTable2', {
                        ordering: true, // Enable manual sorting
                            order: [], // Disable initial sorting
                            columnDefs: [
                                { orderable: false, targets: [0] },
                                { targets: [3], visible: false }, // Hide column (index 4)
                                { targets: [4], visible: false } // Hide column (index 5)
                            ],
                        ajax: {
                            url: '{{ route("senarai.keputusan.tuntutan.POLI") }}', // URL to fetch data from
                            dataSrc: '' // Property in the response object containing the data array

                        },
                        language: {
                            url: "/assets/lang/Malay.json"
                        },
                        columns: [
                            {
                                data: 'no_rujukan_tuntutan',
                            },
                            {
                                data: 'smoku.nama',
                                render: function(data, type, row) {
                                    return formatStudentName(data);
                                }
                            },
                            { data: 'akademik.infoipt.nama_institusi' },
                            { data: 'akademik.infoipt.id_institusi' },
                            { data: 'status' },
                            {
                                data: 'akademik.peringkat.peringkat',
                                render: function(data, type, row) {
                                    // Split the string into an array of words
                                    var words = data.split(' ');

                                    // Capitalize the first letter of each word
                                    for (var i = 0; i < words.length; i++) {
                                        words[i] = words[i].charAt(0).toUpperCase() + words[i].slice(1).toLowerCase();
                                    }

                                    // Join the words back into a single string
                                    var formatted_data = words.join(' ');

                                    return formatted_data;
                                }
                            },
                            {
                                data: 'yuran_disokong',
                                className: 'text-center',
                                render: function(data, type, row) {
                                    return formatAmount(data);
                                }
                            },
                            {
                                data: 'wang_saku_disokong',
                                className: 'text-center',
                                render: function(data, type, row) {
                                    return formatAmount(data);
                                }
                            },
                            {
                                data: 'updated_at',
                                render: function(data, type, row) {
                                    if (type === 'display' || type === 'filter') {
                                        if (data === null) {
                                            return '';
                                        } else {
                                            // Convert the date to a JavaScript Date object
                                            var date = new Date(data);

                                            // Get the year, month, and day components
                                            var year = date.getFullYear();
                                            var month = ('0' + (date.getMonth() + 1)).slice(-2); // Add leading zero if needed
                                            var day = ('0' + date.getDate()).slice(-2); // Add leading zero if needed

                                            // Return the formatted date as DD/MM/YYYY
                                            return day + '/' + month + '/' + year;
                                        }
                                    } else {
                                        // For sorting and other purposes, return the original data
                                        return data;
                                    }
                                }
                            },
                            {
                                data: 'status',
                                render: function(data, type, row) {
                                    return renderKeputusanStatus(data, row);
                                }
                            }
                        ]
                    });
                }

                function initializeDataTable3() {
                    SenaraiSekretariat.jadual('#sortTable3', {
                        ordering: true, // Enable manual sorting
                            order: [], // Disable initial sorting
                            columnDefs: [
                                { orderable: false, targets: [0] },
                                { targets: [3], visible: false }, // Hide column (index 4)
                                { targets: [4], visible: false } // Hide column (index 5)
                            ],
                        ajax: {
                            url: '{{ route("senarai.keputusan.tuntutan.KK") }}', // URL to fetch data from
                            dataSrc: '' // Property in the response object containing the data array

                        },
                        language: {
                            url: "/assets/lang/Malay.json"
                        },
                        columns: [
                            {
                                data: 'no_rujukan_tuntutan',
                            },
                            {
                                data: 'smoku.nama',
                                render: function(data, type, row) {
                                    return formatStudentName(data);
                                }
                            },
                            { data: 'akademik.infoipt.nama_institusi' },
                            { data: 'akademik.infoipt.id_institusi' },
                            { data: 'status' },
                            {
                                data: 'akademik.peringkat.peringkat',
                                render: function(data, type, row) {
                                    // Split the string into an array of words
                                    var words = data.split(' ');

                                    // Capitalize the first letter of each word
                                    for (var i = 0; i < words.length; i++) {
                                        words[i] = words[i].charAt(0).toUpperCase() + words[i].slice(1).toLowerCase();
                                    }

                                    // Join the words back into a single string
                                    var formatted_data = words.join(' ');

                                    return formatted_data;
                                }
                            },
                            {
                                data: 'yuran_disokong',
                                className: 'text-center',
                                render: function(data, type, row) {
                                    return formatAmount(data);
                                }
                            },
                            {
                                data: 'wang_saku_disokong',
                                className: 'text-center',
                                render: function(data, type, row) {
                                    return formatAmount(data);
                                }
                            },
                            {
                                data: 'updated_at',
                                render: function(data, type, row) {
                                    if (type === 'display' || type === 'filter') {
                                        if (data === null) {
                                            return '';
                                        } else {
                                            // Convert the date to a JavaScript Date object
                                            var date = new Date(data);

                                            // Get the year, month, and day components
                                            var year = date.getFullYear();
                                            var month = ('0' + (date.getMonth() + 1)).slice(-2); // Add leading zero if needed
                                            var day = ('0' + date.getDate()).slice(-2); // Add leading zero if needed

                                            // Return the formatted date as DD/MM/YYYY
                                            return day + '/' + month + '/' + year;
                                        }
                                    } else {
                                        // For sorting and other purposes, return the original data
                                        return data;
                                    }
                                }
                            },
                            {
                                data: 'status',
                                render: function(data, type, row) {
                                    return renderKeputusanStatus(data, row);
                                }
                            }
                        ]
                    });
                }

                function initializeDataTable4() {
                    SenaraiSekretariat.jadual('#sortTable4', {
                        ordering: true, // Enable manual sorting
                            order: [], // Disable initial sorting
                            columnDefs: [
                                { orderable: false, targets: [0] },
                                { targets: [3], visible: false }, // Hide column (index 4)
                                { targets: [4], visible: false } // Hide column (index 5)
                            ],
                        ajax: {
                            url: '{{ route("senarai.keputusan.tuntutan.BKOKUUA") }}', // URL to fetch data from
                            dataSrc: '' // Property in the response object containing the data array

                        },
                        language: {
                            url: "/assets/lang/Malay.json"
                        },
                        columns: [
                            {
                                data: 'no_rujukan_tuntutan',
                            },
                            {
                                data: 'smoku.nama',
                                render: function(data, type, row) {
                                    return formatStudentName(data);
                                }
                            },
                            { data: 'akademik.infoipt.nama_institusi' },
                            { data: 'akademik.infoipt.id_institusi' },
                            { data: 'status' },
                            {
                                data: 'akademik.peringkat.peringkat',
                                render: function(data, type, row) {
                                    // Split the string into an array of words
                                    var words = data.split(' ');

                                    // Capitalize the first letter of each word
                                    for (var i = 0; i < words.length; i++) {
                                        words[i] = words[i].charAt(0).toUpperCase() + words[i].slice(1).toLowerCase();
                                    }

                                    // Join the words back into a single string
                                    var formatted_data = words.join(' ');

                                    return formatted_data;
                                }
                            },
                            {
                                data: 'yuran_disokong',
                                className: 'text-center',
                                render: function(data, type, row) {
                                    return formatAmount(data);
                                }
                            },
                            {
                                data: 'wang_saku_disokong',
                                className: 'text-center',
                                render: function(data, type, row) {
                                    return formatAmount(data);
                                }
                            },
                            {
                                data: 'updated_at',
                                render: function(data, type, row) {
                                    if (type === 'display' || type === 'filter') {
                                        if (data === null) {
                                            return '';
                                        } else {
                                            // Convert the date to a JavaScript Date object
                                            var date = new Date(data);

                                            // Get the year, month, and day components
                                            var year = date.getFullYear();
                                            var month = ('0' + (date.getMonth() + 1)).slice(-2); // Add leading zero if needed
                                            var day = ('0' + date.getDate()).slice(-2); // Add leading zero if needed

                                            // Return the formatted date as DD/MM/YYYY
                                            return day + '/' + month + '/' + year;
                                        }
                                    } else {
                                        // For sorting and other purposes, return the original data
                                        return data;
                                    }
                                }
                            },
                            {
                                data: 'status',
                                render: function(data, type, row) {
                                    return renderKeputusanStatus(data, row);
                                }
                            }
                        ]


                    });
                }

                function initializeDataTable5() {
                    SenaraiSekretariat.jadual('#sortTable5', {
                        ordering: true, // Enable manual sorting
                            order: [], // Disable initial sorting
                            columnDefs: [
                                { orderable: false, targets: [0] },
                                { targets: [3], visible: false }, // Hide column (index 4)
                                { targets: [4], visible: false } // Hide column (index 5)
                            ],
                        ajax: {
                            url: '{{ route("senarai.keputusan.tuntutan.PPK") }}', // URL to fetch data from
                            dataSrc: '' // Property in the response object containing the data array

                        },
                        language: {
                            url: "/assets/lang/Malay.json"
                        },
                        columns: [
                            {
                                data: 'no_rujukan_tuntutan',
                            },
                            {
                                data: 'smoku.nama',
                                render: function(data, type, row) {
                                    return formatStudentName(data);
                                }
                            },
                            { data: 'akademik.infoipt.nama_institusi' },
                            { data: 'akademik.infoipt.id_institusi' },
                            { data: 'status' },
                            {
                                data: 'akademik.peringkat.peringkat',
                                render: function(data, type, row) {
                                    // Split the string into an array of words
                                    var words = data.split(' ');

                                    // Capitalize the first letter of each word
                                    for (var i = 0; i < words.length; i++) {
                                        words[i] = words[i].charAt(0).toUpperCase() + words[i].slice(1).toLowerCase();
                                    }

                                    // Join the words back into a single string
                                    var formatted_data = words.join(' ');

                                    return formatted_data;
                                }
                            },
                            {
                                data: 'wang_saku_disokong',
                                className: 'text-center',
                                render: function(data, type, row) {
                                    return formatAmount(data);
                                }
                            },
                            {
                                data: 'updated_at',
                                render: function(data, type, row) {
                                    if (type === 'display' || type === 'filter') {
                                        if (data === null) {
                                            return '';
                                        } else {
                                            // Convert the date to a JavaScript Date object
                                            var date = new Date(data);

                                            // Get the year, month, and day components
                                            var year = date.getFullYear();
                                            var month = ('0' + (date.getMonth() + 1)).slice(-2); // Add leading zero if needed
                                            var day = ('0' + date.getDate()).slice(-2); // Add leading zero if needed

                                            // Return the formatted date as DD/MM/YYYY
                                            return day + '/' + month + '/' + year;
                                        }
                                    } else {
                                        // For sorting and other purposes, return the original data
                                        return data;
                                    }
                                }
                            },
                            {
                                data: 'status',
                                render: function(data, type, row) {
                                    return renderKeputusanStatus(data, row);
                                }
                            }
                        ]


                    });
                }

                // Function to update the institution dropdown
                function updateInstitusiDropdown(institusiList) {
                        SenaraiSekretariat.institusi(institusiList);
                    }


                function clearDecisionFilters() {
                    $('#start_date').val('');
                    $('#end_date').val('');
                    $('#status').val('').trigger('change');
                    $('#institusiDropdown').val('').trigger('change');
                    $.fn.dataTable.ext.search = [];
                }


                // Add an event listener for tab clicks
                $('#myTab .nav-link').on('shown.bs.tab', function() {
                    // Get the ID of the active tab
                    var activeTabId = $(this).attr('id');

                    clearDecisionFilters();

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
                });

                // Trigger the function for the default active tab
                updateInstitusiDropdown(keseluruhanList);
                initializeDataTable6();
            });
        </script>

        <script>

            function applyFilter()
            {
                var selectedInstitusi = $('[name="institusi"]').val();
                var startDate = $('#start_date').val();
                var endDate = $('#end_date').val();
                var status = $('#status').val();

                var activeTabId = $('#myTab .nav-link.active').attr('id') || 'keseluruhan-tab';
                var tableConfig = {
                    'keseluruhan-tab': { selector: '#sortTable6', institusiColumn: 3, statusColumn: 5, dateColumn: 9 },
                    'bkokuIPTS-tab': { selector: '#sortTable1', institusiColumn: 2, statusColumn: 4, dateColumn: 8 },
                    'bkokuPOLI-tab': { selector: '#sortTable2', institusiColumn: 2, statusColumn: 4, dateColumn: 8 },
                    'bkokuKK-tab': { selector: '#sortTable3', institusiColumn: 2, statusColumn: 4, dateColumn: 8 },
                    'bkokuUA-tab': { selector: '#sortTable4', institusiColumn: 2, statusColumn: 4, dateColumn: 8 },
                    'ppk-tab': { selector: '#sortTable5', institusiColumn: 2, statusColumn: 4, dateColumn: 7 }
                };

                applyTableFilter(tableConfig[activeTabId], selectedInstitusi, startDate, endDate, status);
            }

            function parseDateInput(value) {
                if (!value) {
                    return null;
                }

                var parts = value.split('-');
                return new Date(Number(parts[0]), Number(parts[1]) - 1, Number(parts[2]));
            }

            function parseDateDisplay(value) {
                if (!value) {
                    return null;
                }

                var parts = value.split('/');
                if (parts.length !== 3) {
                    return null;
                }

                return new Date(Number(parts[2]), Number(parts[1]) - 1, Number(parts[0]));
            }

            function applyTableFilter(config, institusi, startDate, endDate, status) {
                if (!config || !$.fn.DataTable.isDataTable(config.selector)) {
                    return;
                }

                var table = $(config.selector).DataTable();

                table.columns().search('');
                $.fn.dataTable.ext.search = [];

                if (startDate || endDate) {
                    var startDateObj = parseDateInput(startDate);
                    var endDateObj = parseDateInput(endDate);
                    var tableId = config.selector.replace('#', '');

                    $.fn.dataTable.ext.search.push(function (settings, data) {
                        if (settings.nTable.id !== tableId) {
                            return true;
                        }

                        var dateAdded = parseDateDisplay(data[config.dateColumn]);
                        if (!dateAdded) {
                            return false;
                        }

                        return (!startDateObj || dateAdded >= startDateObj) &&
                            (!endDateObj || dateAdded <= endDateObj);
                    });
                }

                if (institusi) {
                    table.column(config.institusiColumn).search(institusi);
                }

                if (status) {
                    table.column(config.statusColumn).search(status);
                }

                table.page(0).draw(false);
            }
        </script>
    </body>
</x-default-layout>
