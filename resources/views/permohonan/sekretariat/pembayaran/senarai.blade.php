<x-default-layout>
    <head>
        <title>Sekretariat BKOKU KPT | Saringan Permohonan</title>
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
            <li class="breadcrumb-item text-dark" style="color:darkblue">Pembayaran</li>
            <!--end::Item-->
        </ul>
        <!--end::Breadcrumb-->
    </div>
    <!--end::Page title-->
    <br>

    {{-- begin alert --}}
    @if($status_kod == 0)
        {{-- none --}}
    @endif
    @if($status_kod == 2)
        <div class="alert alert-warning" role="alert" style="margin: 0px 15px 20px 15px; color:black!important;">
            {{ $status }}
        </div>
    @endif
    @if($status_kod == 3)
        <div class="alert alert-success" role="alert" style="margin: 0px 15px 20px 15px; color:black!important;">
            {{ $status }}
        </div>
    @endif
    {{-- end alert --}}

    <body>
        <div id="main-content">
            <div class="container-fluid px-0">
                <!-- Page header section  -->
                <div class="block-header">
                    <div class="row clearfix gx-0">
                        <div class="card senarai-sekretariat">
                            <div class="tajuk-senarai">
                                <h2 class="fw-bold mb-2"><i class="fas fa-wallet fs-2 me-2" aria-hidden="true"></i> Senarai Pembayaran</h2>
                                <p class="text-gray-700 mb-0">Klik ID Permohonan untuk melihat maklumat pembayaran.</p>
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
                                <div class="d-flex justify-content-between mt-0 mb-0" data-kt-subscription-table-toolbar="base">
                                    <!--begin::Filter-->
                                    <div class="col-md-12" data-kt-subscription-table-filter="form">
                                        <!--begin::Input group-->
                                        <div class="bar-tapis">
                                            <div class="col-md-5">
                                                <select aria-label="Institusi pengajian" id="institusiDropdown" name="institusi" class="form-select custom-width-select js-example-basic-single">
                                                    <option value="">Pilih Institusi Pengajian</option>
                                                </select>
                                            </div>

                                            <!-- FILTER BUTTON -->
                                            <div class="col-md-2 d-flex">
                                                <button type="button" class="btn btn-primary" title="Tapis" aria-label="Tapis" onclick="applyFilter()"><i class="fas fa-filter pe-0" aria-hidden="true"></i></button>
                                            </div>

                                            <div class="col-md-3 fv-row export-container">
                                                <a id="exportLink" href="{{ route('senarai.penyaluran.excel', ['programCode' => 'BKOKU']) }}" target="_blank" rel="noopener" class="btn excel"><i class="fas fa-file-excel"></i> Eksport Excel</a>
                                            </div>
                                        </div>
                                        <!--end::Input group-->
                                    </div>
                                    <!--end::Filter-->
                                </div>
                                <!--end::Toolbar-->
                            </div>
                            <!--end::Card toolbar-->

                            <div class="tab-content p-0" id="myTabContent">
                                {{-- KESELURUHAN --}}
                                <div class="tab-pane fade show active" id="keseluruhan" role="tabpanel" aria-labelledby="keseluruhan-tab">
                                    <div class="body p-0 mx-0">
                                        <div class="table-responsive px-0">
                                            <table id="sortTable6" class="table" style="margin-top: 0 !important;">
                                                <thead>
                                                    <tr>
                                                        <th data-lajur="id">ID Permohonan</th>
                                                        <th data-lajur="program">Program</th>
                                                        <th data-lajur="nama">Nama</th>
                                                        <th data-lajur="ipt">Institusi Pengajian</th>
                                                        <th data-lajur="peringkat">Peringkat Pengajian</th>
                                                        <th data-lajur="tarikh">Tarikh Permohonan</th>
                                                        <th data-lajur="tarikh">Tarikh Dibayar</th>
                                                        <th data-lajur="status">Status</th>
                                                    </tr>
                                                </thead>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                {{-- BKOKU UA--}}
                                <div class="tab-pane fade" id="bkokuUA" role="tabpanel" aria-labelledby="bkokuUA-tab">
                                    <div class="body p-0 mx-0">
                                        <div class="table-responsive px-0">
                                            <form action="{{ route('sekretariat.infocek.submit') }}" method="POST">
                                            {{csrf_field()}}
                                                <!--begin::Table-->
                                                <table id="sortTable4" class="table" style="margin-top: 0 !important;">
                                                    <thead>
                                                        <tr>
                                                            <th class="text-center" data-lajur="lain"><input type="checkbox" name="select-all" id="select-all-bkokuUA" onclick="toggle('bkokuUA');" /></th>
                                                            <th data-lajur="id">ID Permohonan</th>
                                                            <th data-lajur="nama">Nama</th>
                                                            <th data-lajur="ipt">Institusi Pengajian</th>
                                                            <th data-lajur="peringkat">Peringkat Pengajian</th>
                                                            <th data-lajur="lain">No Baucar</th>
                                                            <th data-lajur="tarikh">Tarikh Baucar</th>
                                                            <th data-lajur="lain">No Cek</th>
                                                            <th data-lajur="tarikh">Tarikh Dibayar</th>
                                                            <th data-lajur="status">Status</th>
                                                            <th data-lajur="lain"></th>
                                                        </tr>
                                                    </thead>
                                                </table>
                                                <!--end::Table-->

                                                <!-- Button trigger modal -->
                                                <button type="button" class="btn btn-primary btn-round float-end mb-10" data-bs-toggle="modal" data-bs-target="#baucer">
                                                    Kemaskini
                                                </button>
                                                <!-- Modal -->
                                                <div class="modal fade" id="baucer" tabindex="-1" aria-labelledby="baucer" aria-hidden="true">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h1 class="modal-title fs-5" id="pengesahanModalLabelBKOKU2">Kemaskini Maklumat Penyaluran</h1>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                            </div>

                                                            <div class="modal-body">
                                                                <div class="mb-3">
                                                                    <label for="recipient-name" class="col-form-label">No Cek / No EFT:</label>
                                                                    <input type="text" class="form-control" id="noCek" name="noCek" required oninvalid="this.setCustomValidity('Sila isi no cek.')" oninput="setCustomValidity('')">
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label for="message-text" class="col-form-label">Tarikh Transaksi:</label>
                                                                    <input type="date" class="form-control" id="tarikhTransaksi" name="tarikhTransaksi" required oninvalid="this.setCustomValidity('Sila isi tarikh transaksi.')" oninput="setCustomValidity('')">
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                                    <button type="submit" class="btn btn-primary btn-round float-end">Hantar</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                {{-- BKOKU POLI --}}
                                <div class="tab-pane fade" id="bkokuPOLI" role="tabpanel" aria-labelledby="bkokuPOLI-tab">
                                    <div class="body p-0 mx-0">
                                        <div class="table-responsive px-0">
                                            <table id="sortTable2" class="table" style="margin-top: 0 !important;">
                                                <thead>
                                                    <tr>
                                                        <th data-lajur="id">ID Permohonan</th>
                                                        <th data-lajur="nama">Nama</th>
                                                        <th data-lajur="ipt">Institusi Pengajian</th>
                                                        <th data-lajur="peringkat">Peringkat Pengajian</th>
                                                        <th data-lajur="tarikh">Tarikh Permohonan</th>
                                                        <th data-lajur="tarikh">Tarikh Dibayar</th>
                                                        <th data-lajur="status">Status</th>
                                                    </tr>
                                                </thead>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                {{-- BKOKU POLI --}}
                                <div class="tab-pane fade" id="bkokuKK" role="tabpanel" aria-labelledby="bkokuKK-tab">
                                    <div class="body p-0 mx-0">
                                        <div class="table-responsive px-0">
                                            <table id="sortTable3" class="table" style="margin-top: 0 !important;">
                                                <thead>
                                                    <tr>
                                                        <th data-lajur="id">ID Permohonan</th>
                                                        <th data-lajur="nama">Nama</th>
                                                        <th data-lajur="ipt">Institusi Pengajian</th>
                                                        <th data-lajur="peringkat">Peringkat Pengajian</th>
                                                        <th data-lajur="tarikh">Tarikh Permohonan</th>
                                                        <th data-lajur="tarikh">Tarikh Dibayar</th>
                                                        <th data-lajur="status">Status</th>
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
                                            <table id="sortTable1" class="table" style="margin-top: 0 !important;">
                                                <thead>
                                                    <tr>
                                                        <th data-lajur="id">ID Permohonan</th>
                                                        <th data-lajur="nama">Nama</th>
                                                        <th data-lajur="ipt">Institusi Pengajian</th>
                                                        <th data-lajur="peringkat">Peringkat Pengajian</th>
                                                        <th data-lajur="tarikh">Tarikh Permohonan</th>
                                                        <th data-lajur="tarikh">Tarikh Dibayar</th>
                                                        <th data-lajur="status">Status</th>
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
                                            <table id="sortTable5" class="table" style="margin-top: 0 !important;">
                                                <thead>
                                                    <tr>
                                                        <th data-lajur="id">ID Permohonan</th>
                                                        <th data-lajur="nama">Nama</th>
                                                        <th data-lajur="ipt">Institusi Pengajian</th>
                                                        <th data-lajur="peringkat">Peringkat Pengajian</th>
                                                        <th data-lajur="tarikh">Tarikh Permohonan</th>
                                                        <th data-lajur="tarikh">Tarikh Dibayar</th>
                                                        <th data-lajur="status">Status</th>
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

        <!--begin::Global Javascript Bundle(mandatory for all pages)-->
        <!--begin::Custom Javascript(used for this page only)-->
        <!--end::Custom Javascript-->

        <script>

            document.addEventListener('DOMContentLoaded', function() {
                $('.js-example-basic-single').select2({ width: '100%', minimumResultsForSearch: 0 });
            });

            document.addEventListener('DOMContentLoaded', function() {
                $('td[data-action="return"]').click(function() {
                    var itemId = $(this).data('id');

                    if (confirm('Adakah anda pasti ingin kembalikan permohonan ini?')) {
                        $.ajax({
                            type: 'POST',
                            url: '/permohonan/sekretariat/kembali/' + itemId,
                            data: { item_id: itemId },
                            headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                            dataType: 'json',
                            success: function(response) {
                                alert(response.message);
                                location.reload(); // Refresh the page
                            },
                            error: function(error) {
                                console.error(error);
                                alert('Something went wrong. Please try again.');
                            }
                        });
                    }
                });
            });

        </script>

        <script>

            // Define toggle function in the global scope
            function toggle(tab) {
                var selectAllCheckbox = document.getElementById('select-all-' + tab);
                var isChecked = selectAllCheckbox.checked;

                // Get all checkboxes in the active tab
                var checkboxes = document.querySelectorAll('#' + tab + ' input[name="selected_items[]"]');

                // Set the checked property of all checkboxes to match the "Select All" checkbox
                checkboxes.forEach(function(checkbox) {
                    checkbox.checked = isChecked;
                });

                // Prepare an array to hold selected values
                var selectedid = [];

                // Loop through all checkboxes and get selected values
                checkboxes.forEach(function(checkbox) {
                    if (checkbox.checked) {
                        selectedid.push(checkbox.value);
                    }
                });

                // Log the selected values to the console
                console.log(selectedid);
            }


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
                            url: '{{ route("senarai.pembayaran.dataALL") }}',
                            dataSrc: ''
                        },
                        language: {
                            url: "/assets/lang/Malay.json"
                        },
                        columns: [
                        {
                            data: 'no_rujukan_permohonan',
                            render: function(data, type, row) {
                                var url = "{{ url('permohonan/sekretariat/pembayaran/papar/') }}" + '/' + row.id;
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
                        {
                            data: 'akademik.peringkat.peringkat',
                            render: function(data) {
                                return data || '';
                            }
                        },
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
                                switch (data) {
                                    case '6':
                                        var routeLayak = row.program === 'PPK'
                                            ? "{{ route('generate-pdfPPK', ['permohonanId' => ':permohonanId']) }}"
                                            : "{{ route('generate-pdf', ['permohonanId' => ':permohonanId']) }}";
                                        return statusBadgeWithDownload('Layak', 'status-layak', routeLayak.replace(':permohonanId', row.id));
                                    case '8':
                                        var routeBayar = row.program === 'PPK'
                                            ? "{{ route('generate-pdfPPK', ['permohonanId' => ':permohonanId']) }}"
                                            : "{{ route('generate-pdf', ['permohonanId' => ':permohonanId']) }}";
                                        return statusBadgeWithDownload('Dibayar', 'status-dibayar', routeBayar.replace(':permohonanId', row.id));
                                    case '7':
                                        return statusBadge('Tidak Layak', 'status-tidak-layak');
                                    default:
                                        return statusBadge('Dibayar', 'status-dibayar');
                                }
                            }
                        }
                        ]
                    });
                }

                function initializeDataTable1() {
                    SenaraiSekretariat.jadual('#sortTable1', {
                        ordering: true, // Enable manual sorting
                            order: [[4, 'desc']],
                            columnDefs: [
                                { orderable: false, targets: [0] }
                            ],
                        ajax: {
                            url: '{{ route("senarai.pembayaran.dataIPTS") }}', // URL to fetch data from
                            dataSrc: '' // Property in the response object containing the data array

                        },
                        language: {
                            url: "/assets/lang/Malay.json"
                        },
                        columns: [
                        {
                            data: 'no_rujukan_permohonan',
                            render: function(data, type, row) {
                                // Construct the URL using the no_rujukan_permohonan value
                                // var url = "{{ url('tuntutan/sekretariat/sejarah/sejarah-tuntutan/') }}" + '/' + row.smoku_id;
                                var url = "{{ url('permohonan/sekretariat/pembayaran/papar/') }}" + '/' + row.id;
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
                        {
                            data: 'akademik.peringkat.peringkat',
                            render: function(data, type, row) {
                                return data || '';
                            }
                        },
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
                            order: [[4, 'desc']],
                            columnDefs: [
                                { orderable: false, targets: [0] }
                            ],
                        ajax: {
                            url: '{{ route("senarai.pembayaran.dataPOLI") }}', // URL to fetch data from
                            dataSrc: '' // Property in the response object containing the data array

                        },
                        language: {
                            url: "/assets/lang/Malay.json"
                        },
                        columns: [
                        {
                            data: 'no_rujukan_permohonan',
                            render: function(data, type, row) {
                                // Construct the URL using the no_rujukan_permohonan value
                                // var url = "{{ url('tuntutan/sekretariat/sejarah/sejarah-tuntutan/') }}" + '/' + row.smoku_id;
                                var url = "{{ url('permohonan/sekretariat/pembayaran/papar/') }}" + '/' + row.id;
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
                        {
                            data: 'akademik.peringkat.peringkat',
                            render: function(data, type, row) {
                                return data || '';
                            }
                        },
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
                            order: [[4, 'desc']],
                            columnDefs: [
                                { orderable: false, targets: [0] }
                            ],
                        ajax: {
                            url: '{{ route("senarai.pembayaran.dataKK") }}', // URL to fetch data from
                            dataSrc: '' // Property in the response object containing the data array

                        },
                        language: {
                            url: "/assets/lang/Malay.json"
                        },
                        columns: [
                        {
                            data: 'no_rujukan_permohonan',
                            render: function(data, type, row) {
                                // Construct the URL using the no_rujukan_permohonan value
                                // var url = "{{ url('tuntutan/sekretariat/sejarah/sejarah-tuntutan/') }}" + '/' + row.smoku_id;
                                var url = "{{ url('permohonan/sekretariat/pembayaran/papar/') }}" + '/' + row.id;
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
                        {
                            data: 'akademik.peringkat.peringkat',
                            render: function(data, type, row) {
                                return data || '';
                            }
                        },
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
                            order: [[6, 'desc']],
                            columnDefs: [
                                { orderable: false, targets: [0] }
                            ],
                        ajax: {
                            url: '{{ route("senarai.pembayaran.dataUA") }}', // URL to fetch data from
                            dataSrc: '' // Property in the response object containing the data array

                        },
                        language: {
                            url: "/assets/lang/Malay.json"
                        },
                        columns: [
                        {
                            // Checkbox column
                            data: null,
                            render: function(data, type, row) {
                                return '<input type="checkbox" name="selected_items[]" value="' + row.id + '" />';
                            }
                        },
                        {
                            data: 'no_rujukan_permohonan',
                            render: function(data, type, row) {
                                // Construct the URL using the no_rujukan_permohonan value
                                // var url = "{{ url('tuntutan/sekretariat/sejarah/sejarah-tuntutan/') }}" + '/' + row.smoku_id;
                                // var url = "{{ route('rekod.permohonan.id', ['id' => ':smoku_id']) }}".replace(':smoku_id', row.smoku_id);// Create and return the link element

                                var url = "{{ url('permohonan/sekretariat/pembayaran/papar/') }}" + '/' + row.id;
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
                        {
                            data: 'akademik.peringkat.peringkat',
                            render: function(data, type, row) {
                                return data || '';
                            }
                        },
                        { data: 'no_baucer' },
                        {
                            data: 'tarikh_baucer',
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
                        { data: 'no_cek' },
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
                        },
                        {
                            // Checkbox column
                            data: null,
                            render: function(data, type, row) {
                                return '<td class="text-center" data-id="' + row.id + '" data-action="return">' +
                                    '<span data-bs-toggle="tooltip" data-bs-trigger="hover" title="Kembali Kepada Penyelaras" style="cursor: pointer;">' +
                                    '<i class="fa fa-undo fa-sm custom-white-icon" style="color: #000000;"></i>' +
                                    '</span>' +
                                    '</td>';
                            }
                        }]

                    });
                }

                function initializeDataTable5() {
                    SenaraiSekretariat.jadual('#sortTable5', {
                        ordering: true, // Enable manual sorting
                            order: [[4, 'desc']],
                            columnDefs: [
                                { orderable: false, targets: [0] }
                            ],
                        ajax: {
                            url: '{{ route("senarai.pembayaran.dataPPK") }}', // URL to fetch data from
                            dataSrc: '' // Property in the response object containing the data array

                        },
                        language: {
                            url: "/assets/lang/Malay.json"
                        },
                        columns: [
                        {
                            data: 'no_rujukan_permohonan',
                            render: function(data, type, row) {
                                // Construct the URL using the no_rujukan_permohonan value
                                // var url = "{{ url('tuntutan/sekretariat/sejarah/sejarah-tuntutan/') }}" + '/' + row.smoku_id;
                                var url = "{{ url('permohonan/sekretariat/pembayaran/papar/') }}" + '/' + row.id;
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
                        {
                            data: 'akademik.peringkat.peringkat',
                            render: function(data, type, row) {
                                return data || '';
                            }
                        },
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

                $('.export-container').show(); // Hide export elements

                // Add an event listener for tab clicks
                $('#myTab .nav-link').on('shown.bs.tab', function() {
                    // Get the ID of the active tab
                    var activeTabId = $(this).attr('id');

                    // Check if the active tab is bkokuUA-tab
                    if (activeTabId === 'bkokuUA-tab') {
                        $('.export-container').show(); // Show export elements
                    } else {
                        $('.export-container').hide(); // Hide export elements
                    }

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
                $('.export-container').hide();
                updateInstitusiDropdown(keseluruhanList);
                initializeDataTable6();
            });
        </script>

        <script>
            function applyFilter() {
                SenaraiSekretariat.tapis();
                const link = document.getElementById('exportLink');
                const url = new URL(link.href);
                url.searchParams.set('institusi', $('#institusiDropdown').val() || '');
                link.href = url.href;
            }
        </script>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
@if(session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Berjaya!',
                    text: @json(session('success')),
                    confirmButtonText: 'OK'
                });
            @endif
            @if(session('failed'))
                Swal.fire({
                    icon: 'error',
                    title: 'Tiada Berjaya!',
                    text: @json(session('failed')),
                    confirmButtonText: 'OK'
                });
            @endif
                    });
        </script>
    </body>
</x-default-layout>
