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
        <h1 class="page-heading d-flex text-dark fw-bold fs-3 flex-column justify-content-center my-0">Permohonan</h1>
        <!--end::Title-->
        <!--begin::Breadcrumb-->
        <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
            <!--begin::Item-->
            <li class="breadcrumb-item text-dark" style="color:darkblue">Permohonan</li>
            <!--end::Item-->
            <!--begin::Item-->
            <li class="breadcrumb-item">
                <span class="bullet bg-gray-400 w-5px h-2px"></span>
            </li>
            <!--end::Item-->
            <!--begin::Item-->
            <li class="breadcrumb-item text-dark" style="color:darkblue">Sejarah</li>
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
            <!-- Page header section  -->
            <div class="row clearfix gx-0">
                <div class="col-lg-12">
                    <div class="card senarai-sekretariat">
                            <div class="tajuk-senarai">
                                <h2 class="fw-bold mb-2"><i class="fas fa-history fs-2 me-2" aria-hidden="true"></i> Sejarah Permohonan</h2>
                                <p class="text-gray-700 mb-0">Klik ID Permohonan untuk melihat rekod permohonan pemohon.</p>
                        </div>

                        {{-- top nav bar --}}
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
                            <div class="d-flex justify-content-between" data-kt-subscription-table-toolbar="base">
                                <!--begin::Filter-->
                                <!--begin::Content-->
                                <div data-kt-subscription-table-filter="form">
                                    <!--begin::Input group-->
                                    <div class="bar-tapis">
                                        <div class="col-md-8 fv-row">
                                            <select aria-label="Institusi pengajian" id="institusiDropdown" name="institusi" class="form-select custom-width-select js-example-basic-single">
                                                <option value="">Pilih Institusi Pengajian</option>
                                            </select>
                                        </div>
                                        <div class="col-md-2 fv-row none-container">

                                        </div>
                                        <div class="col-md-2 fv-row">
                                            <!--begin::Actions-->
                                            <button type="button" class="btn btn-primary" title="Tapis" aria-label="Tapis" onclick="applyFilter()"><i class="fas fa-filter pe-0" aria-hidden="true"></i></button>
                                            <!--end::Actions-->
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
                                                    <th data-lajur="id">ID Permohonan</th>
                                                    <th data-lajur="program">Program</th>
                                                    <th data-lajur="nama">Nama</th>
                                                    <th data-lajur="ipt">Institusi Pengajian</th>
                                                    <th data-lajur="peringkat">Peringkat Pengajian</th>
                                                    <th data-lajur="tarikh">Tarikh Permohonan</th>
                                                    <th data-lajur="tarikh">Tarikh Dibayar</th>
                                                    <th data-lajur="status">Status Terkini</th>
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
                                                    <th data-lajur="id">ID Permohonan</th>
                                                    <th data-lajur="nama">Nama</th>
                                                    <th data-lajur="ipt">Institusi Pengajian</th>
                                                    <th data-lajur="peringkat">Peringkat Pengajian</th>
                                                    <th data-lajur="tarikh">Tarikh Permohonan</th>
                                                    <th data-lajur="tarikh">Tarikh Dibayar</th>
                                                    <th data-lajur="status">Status Terkini</th>
                                                    <!-- Add more columns as needed -->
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
                                                    <th data-lajur="id">ID Permohonan</th>
                                                    <th data-lajur="nama">Nama</th>
                                                    <th data-lajur="ipt">Institusi Pengajian</th>
                                                    <th data-lajur="peringkat">Peringkat Pengajian</th>
                                                    <th data-lajur="tarikh">Tarikh Permohonan</th>
                                                    <th data-lajur="tarikh">Tarikh Dibayar</th>
                                                    <th data-lajur="status">Status Terkini</th>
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
                                                    <th data-lajur="id">ID Permohonan</th>
                                                    <th data-lajur="nama">Nama</th>
                                                    <th data-lajur="ipt">Institusi Pengajian</th>
                                                    <th data-lajur="peringkat">Peringkat Pengajian</th>
                                                    <th data-lajur="tarikh">Tarikh Permohonan</th>
                                                    <th data-lajur="tarikh">Tarikh Dibayar</th>
                                                    <th data-lajur="status">Status Terkini</th>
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
                                                    <th data-lajur="id">ID Permohonan</th>
                                                    <th data-lajur="nama">Nama</th>
                                                    <th data-lajur="ipt">Institusi Pengajian</th>
                                                    <th data-lajur="peringkat">Peringkat Pengajian</th>
                                                    <th data-lajur="tarikh">Tarikh Permohonan</th>
                                                    <th data-lajur="tarikh">Tarikh Dibayar</th>
                                                    <th data-lajur="status">Status Terkini</th>
                                                </tr>
                                            </thead>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            {{-- PPK --}}
                            <div class="tab-pane fade" id="ppk" role="tabpanel" aria-labelledby="ppk-tab">
                                <div class="body p-0 mx-0">
                                    <div class="table-responsive px-0">
                                        <table id="sortTable5" class="table">
                                            <thead>
                                                <tr>
                                                    <th data-lajur="id">ID Permohonan</th>
                                                    <th data-lajur="nama">Nama</th>
                                                    <th data-lajur="ipt">Institusi Pengajian</th>
                                                    <th data-lajur="peringkat">Peringkat Pengajian</th>
                                                    <th data-lajur="tarikh">Tarikh Tuntutan</th>
                                                    <th data-lajur="tarikh">Tarikh Dibayar</th>
                                                    <th data-lajur="status">Status Terkini</th>
                                                    <!-- Add more columns as needed -->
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

            function statusBadge(label, className) {
                return '<span class="status-wrap"><span class="status-pill ' + className + '">' + label + '</span></span>';
            }

            function statusBadgeWithDownload(label, className, url) {
                return '<span class="status-wrap">' +
                    '<a href="' + url + '" class="status-pill ' + className + '" title="Muat turun">' +
                        '<i class="fa fa-download fa-sm"></i>' + label +
                    '</a>' +
                '</span>';
            }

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

                    var lowerWord = word.toLowerCase();

                    if (lowerWord.charAt(0) === "'") {
                        return "'" + lowerWord.charAt(1).toUpperCase() + lowerWord.slice(2);
                    }

                    return lowerWord.charAt(0).toUpperCase() + lowerWord.slice(1);
                }).join(' ');
            }


            // DataTable initialization functions
            function initializeDataTable6() {
                SenaraiSekretariat.jadual('#sortTable6', {
                    ordering: true,
                    order: [[5, 'desc']],
                    ajax: {
                        url: '{{ route("sejarah.permohonan.dataALL") }}',
                        dataSrc: ''
                    },
                    language: {
                        url: "/assets/lang/Malay.json"
                    },
                    columns: [
                    {
                        data: 'no_rujukan_permohonan',
                        render: function(data, type, row) {
                            var url = "{{ route('rekod.permohonan.id', ['id' => ':permohonan_id']) }}".replace(':permohonan_id', row.id);
                            return '<a href="' + url + '" title="' + data + '">' + data + '</a>';
                        }
                    },
                    {
                        data: 'program',
                        render: function(data) {
                            return data ? data.toUpperCase() : '';
                        }
                    },
                    {
                        data: 'smoku.nama',
                        render: function(data) {
                            return formatNama(data);
                        }
                    },
                    { data: 'akademik.infoipt.nama_institusi' },
                    { data: 'akademik.peringkat.peringkat', defaultContent: '' },
                    {
                        data: 'tarikh_hantar',
                        render: function(data, type) {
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
                    },
                    {
                        data: 'tarikh_transaksi',
                        render: function(data, type) {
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
                    },
                    {
                        data: 'status',
                        render: function(data, type, row) {
                            switch (String(data)) {
                                case '1':
                                    return statusBadge('Draf', 'status-info');
                                case '2':
                                    return statusBadge('Baharu', 'status-baharu');
                                case '3':
                                    return statusBadge('Sedang Disaring', 'status-saringan');
                                case '4':
                                    return statusBadge('Disokong', 'status-disokong');
                                case '5':
                                    return statusBadge('Dikembalikan', 'status-dikembalikan');
                                case '6':
                                    var routeLayak = row.program === 'PPK'
                                        ? "{{ route('generate-pdfPPK', ['permohonanId' => ':permohonanId']) }}"
                                        : "{{ route('generate-pdf', ['permohonanId' => ':permohonanId']) }}";
                                    return statusBadgeWithDownload('Layak', 'status-layak', routeLayak.replace(':permohonanId', row.id));
                                case '7':
                                    return statusBadge('Tidak Layak', 'status-tidak-layak');
                                case '8':
                                    var routeBayar = row.program === 'PPK'
                                        ? "{{ route('generate-pdfPPK', ['permohonanId' => ':permohonanId']) }}"
                                        : "{{ route('generate-pdf', ['permohonanId' => ':permohonanId']) }}";
                                    return statusBadgeWithDownload('Dibayar', 'status-dibayar', routeBayar.replace(':permohonanId', row.id));
                                case '9':
                                    return statusBadge('Batal', 'status-batal');
                                case '10':
                                    return statusBadge('Berhenti', 'status-batal');
                                default:
                                    return '';
                            }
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
                            { orderable: false, targets: [0] }
                        ],
                    ajax: {
                        url: '{{ route("sejarah.permohonan.dataIPTS") }}', // URL to fetch data from
                        dataSrc: '' // Property in the response object containing the data array

                    },
                    language: {
                        url: "/assets/lang/Malay.json"
                    },
                    columns: [
                    {
                        data: 'no_rujukan_permohonan',
                        render: function(data, type, row) {
                            // Construct the URL using the permohonan id.
                            var url = "{{ route('rekod.permohonan.id', ['id' => ':permohonan_id']) }}".replace(':permohonan_id', row.id);// Create and return the link element
                            return '<a href="' + url + '" title="' + data + '">' + data + '</a>';
                        }
                    },
                    {
                        data: 'smoku.nama',
                        render: function(data, type, row) {
                            return formatNama(data);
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
                        data: 'tarikh_transaksi',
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
                                    status = statusBadge('Draf', 'status-info');
                                    break;
                                case '2':
                                    status = statusBadge('Baharu', 'status-baharu');
                                    break;
                                case '3':
                                    status = statusBadge('Sedang Disaring', 'status-saringan');
                                    break;
                                case '4':
                                    status = statusBadge('Disokong', 'status-disokong');
                                    break;
                                case '5':
                                    status = statusBadge('Dikembalikan', 'status-dikembalikan');
                                    break;
                                case '6':
                                    var route = "{{ route('generate-pdf', ['permohonanId' => ':permohonanId']) }}";
                                    var url = route.replace(':permohonanId', row.id);
                                    status = statusBadgeWithDownload('Layak', 'status-layak', url);
                                    break;
                                case '7':
                                    status = statusBadge('Tidak Layak', 'status-tidak-layak');
                                    break;
                                case '8':
                                    var route = "{{ route('generate-pdf', ['permohonanId' => ':permohonanId']) }}";
                                    var url = route.replace(':permohonanId', row.id);
                                    status = statusBadgeWithDownload('Dibayar', 'status-dibayar', url);
                                    break;
                                case '9':
                                    status = statusBadge('Batal', 'status-batal');
                                    break;
                                case '10':
                                    status = statusBadge('Berhenti', 'status-batal');
                                    break;
                                default:
                                    status = ''; // Set empty string for unknown status values
                                    break;
                            }

                            return status;
                        }
                    }]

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
                        url: '{{ route("sejarah.permohonan.dataPOLI") }}', // URL to fetch data from
                        dataSrc: '' // Property in the response object containing the data array

                    },
                    language: {
                        url: "/assets/lang/Malay.json"
                    },
                    columns: [
                    {
                        data: 'no_rujukan_permohonan',
                        render: function(data, type, row) {
                            // Construct the URL using the permohonan id.
                            var url = "{{ route('rekod.permohonan.id', ['id' => ':permohonan_id']) }}".replace(':permohonan_id', row.id);// Create and return the link element
                            return '<a href="' + url + '" title="' + data + '">' + data + '</a>';
                        }
                    },
                    {
                        data: 'smoku.nama',
                        render: function(data, type, row) {
                            return formatNama(data);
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
                        data: 'tarikh_transaksi',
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
                                    status = statusBadge('Draf', 'status-info');
                                    break;
                                case '2':
                                    status = statusBadge('Baharu', 'status-baharu');
                                    break;
                                case '3':
                                    status = statusBadge('Sedang Disaring', 'status-saringan');
                                    break;
                                case '4':
                                    status = statusBadge('Disokong', 'status-disokong');
                                    break;
                                case '5':
                                    status = statusBadge('Dikembalikan', 'status-dikembalikan');
                                    break;
                                    case '6':
                                    var route = "{{ route('generate-pdf', ['permohonanId' => ':permohonanId']) }}";
                                    var url = route.replace(':permohonanId', row.id);
                                    status = statusBadgeWithDownload('Layak', 'status-layak', url);
                                    break;
                                case '7':
                                    status = statusBadge('Tidak Layak', 'status-tidak-layak');
                                    break;
                                case '8':
                                    var route = "{{ route('generate-pdf', ['permohonanId' => ':permohonanId']) }}";
                                    var url = route.replace(':permohonanId', row.id);
                                    status = statusBadgeWithDownload('Dibayar', 'status-dibayar', url);
                                    break;
                                case '9':
                                    status = statusBadge('Batal', 'status-batal');
                                    break;
                                case '10':
                                    status = statusBadge('Berhenti', 'status-batal');
                                    break;
                                default:
                                    status = ''; // Set empty string for unknown status values
                                    break;
                            }

                            return status;
                        }
                    }]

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
                        url: '{{ route("sejarah.permohonan.dataKK") }}', // URL to fetch data from
                        dataSrc: '' // Property in the response object containing the data array

                    },
                    language: {
                        url: "/assets/lang/Malay.json"
                    },
                    columns: [
                    {
                        data: 'no_rujukan_permohonan',
                        render: function(data, type, row) {
                            // Construct the URL using the permohonan id.
                            var url = "{{ route('rekod.permohonan.id', ['id' => ':permohonan_id']) }}".replace(':permohonan_id', row.id);// Create and return the link element
                            return '<a href="' + url + '" title="' + data + '">' + data + '</a>';
                        }
                    },
                    {
                        data: 'smoku.nama',
                        render: function(data, type, row) {
                            return formatNama(data);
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
                        data: 'tarikh_transaksi',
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
                                    status = statusBadge('Draf', 'status-info');
                                    break;
                                case '2':
                                    status = statusBadge('Baharu', 'status-baharu');
                                    break;
                                case '3':
                                    status = statusBadge('Sedang Disaring', 'status-saringan');
                                    break;
                                case '4':
                                    status = statusBadge('Disokong', 'status-disokong');
                                    break;
                                case '5':
                                    status = statusBadge('Dikembalikan', 'status-dikembalikan');
                                    break;
                                    case '6':
                                    var route = "{{ route('generate-pdf', ['permohonanId' => ':permohonanId']) }}";
                                    var url = route.replace(':permohonanId', row.id);
                                    status = statusBadgeWithDownload('Layak', 'status-layak', url);
                                    break;
                                case '7':
                                    status = statusBadge('Tidak Layak', 'status-tidak-layak');
                                    break;
                                case '8':
                                    var route = "{{ route('generate-pdf', ['permohonanId' => ':permohonanId']) }}";
                                    var url = route.replace(':permohonanId', row.id);
                                    status = statusBadgeWithDownload('Dibayar', 'status-dibayar', url);
                                    break;
                                case '9':
                                    status = statusBadge('Batal', 'status-batal');
                                    break;
                                case '10':
                                    status = statusBadge('Berhenti', 'status-batal');
                                    break;
                                default:
                                    status = ''; // Set empty string for unknown status values
                                    break;
                            }

                            return status;
                        }
                    }]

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
                        url: '{{ route("sejarah.permohonan.dataUA") }}', // URL to fetch data from
                        dataSrc: '' // Property in the response object containing the data array

                    },
                    language: {
                        url: "/assets/lang/Malay.json"
                    },
                    columns: [
                    {
                        data: 'no_rujukan_permohonan',
                        render: function(data, type, row) {
                            // Construct the URL using the permohonan id.
                            var url = "{{ route('rekod.permohonan.id', ['id' => ':permohonan_id']) }}".replace(':permohonan_id', row.id);// Create and return the link element
                            return '<a href="' + url + '" title="' + data + '">' + data + '</a>';
                        }
                    },
                    {
                        data: 'smoku.nama',
                        render: function(data, type, row) {
                            return formatNama(data);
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
                        data: 'tarikh_transaksi',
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
                                    status = statusBadge('Draf', 'status-info');
                                    break;
                                case '2':
                                    status = statusBadge('Baharu', 'status-baharu');
                                    break;
                                case '3':
                                    status = statusBadge('Sedang Disaring', 'status-saringan');
                                    break;
                                case '4':
                                    status = statusBadge('Disokong', 'status-disokong');
                                    break;
                                case '5':
                                    status = statusBadge('Dikembalikan', 'status-dikembalikan');
                                    break;
                                    case '6':
                                    var route = "{{ route('generate-pdf', ['permohonanId' => ':permohonanId']) }}";
                                    var url = route.replace(':permohonanId', row.id);
                                    status = statusBadgeWithDownload('Layak', 'status-layak', url);
                                    break;
                                case '7':
                                    status = statusBadge('Tidak Layak', 'status-tidak-layak');
                                    break;
                                case '8':
                                    var route = "{{ route('generate-pdf', ['permohonanId' => ':permohonanId']) }}";
                                    var url = route.replace(':permohonanId', row.id);
                                    status = statusBadgeWithDownload('Dibayar', 'status-dibayar', url);
                                    break;
                                case '9':
                                    status = statusBadge('Batal', 'status-batal');
                                    break;
                                case '10':
                                    status = statusBadge('Berhenti', 'status-batal');
                                    break;
                                default:
                                    status = ''; // Set empty string for unknown status values
                                    break;
                            }

                            return status;
                        }
                    }]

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
                        url: '{{ route("sejarah.permohonan.dataPPK") }}', // URL to fetch data from
                        dataSrc: '' // Property in the response object containing the data array

                    },
                    language: {
                        url: "/assets/lang/Malay.json"
                    },
                    columns: [
                    {
                        data: 'no_rujukan_permohonan',
                        render: function(data, type, row) {
                            // Construct the URL using the permohonan id.
                            var url = "{{ route('rekod.permohonan.id', ['id' => ':permohonan_id']) }}".replace(':permohonan_id', row.id);// Create and return the link element
                            return '<a href="' + url + '" title="' + data + '">' + data + '</a>';
                        }
                    },
                    {
                        data: 'smoku.nama',
                        render: function(data, type, row) {
                            return formatNama(data);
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
                        data: 'tarikh_transaksi',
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
                                    status = statusBadge('Draf', 'status-info');
                                    break;
                                case '2':
                                    status = statusBadge('Baharu', 'status-baharu');
                                    break;
                                case '3':
                                    status = statusBadge('Sedang Disaring', 'status-saringan');
                                    break;
                                case '4':
                                    status = statusBadge('Disokong', 'status-disokong');
                                    break;
                                case '5':
                                    status = statusBadge('Dikembalikan', 'status-dikembalikan');
                                    break;
                                    case '6':
                                    var route = "{{ route('generate-pdfPPK', ['permohonanId' => ':permohonanId']) }}";
                                    var url = route.replace(':permohonanId', row.id);
                                    status = statusBadgeWithDownload('Layak', 'status-layak', url);
                                    break;
                                case '7':
                                    status = statusBadge('Tidak Layak', 'status-tidak-layak');
                                    break;
                                case '8':
                                    var route = "{{ route('generate-pdfPPK', ['permohonanId' => ':permohonanId']) }}";
                                    var url = route.replace(':permohonanId', row.id);
                                    status = statusBadgeWithDownload('Dibayar', 'status-dibayar', url);
                                    break;
                                case '9':
                                    status = statusBadge('Batal', 'status-batal');
                                    break;
                                case '10':
                                    status = statusBadge('Berhenti', 'status-batal');
                                    break;
                                default:
                                    status = ''; // Set empty string for unknown status values
                                    break;
                            }

                            return status;
                        }
                    }]

                });
            }

            // Function to update the institution dropdown
            function updateInstitusiDropdown(institusiList) {
                SenaraiSekretariat.institusi(institusiList);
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
                    // Add more cases if you have additional tabs
                }
            });

            // Trigger the function for the default active tab
            updateInstitusiDropdown(keseluruhanList);
            initializeDataTable6();
        });
    </script>

    <script>
            function applyFilter() {
                SenaraiSekretariat.tapis();
            }
        </script>

    </body>
</x-default-layout>
