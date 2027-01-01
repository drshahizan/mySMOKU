<x-default-layout>
  <head>
      <title>Sekretariat BKOKU KPT | Permohonan ESP</title>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge, chrome=1">
      <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">

<meta name="csrf-token" content="{{ csrf_token() }}">


      <link rel="stylesheet" href="/css/senarai-sekretariat.css">
    <script defer src="/js/senarai-sekretariat.js"></script>
</head>

<body>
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
        <li class="breadcrumb-item text-dark" style="color:darkblue">Maklumat ESP</li>
        <!--end::Item-->
    </ul>
    <!--end::Breadcrumb-->
  </div>
  <!--end::Page title-->
  <br>
  <div id="main-content">
    <div class="container-fluid">
      <!--begin::Content-->
      <div class="block-header">
        <!--begin::Content container-->
        <div class="row clearfix">
          <!--begin::Card-->
          <div class="card senarai-sekretariat">
                            <div class="tajuk-senarai">
                                <h2 class="fw-bold mb-2"><i class="fas fa-paper-plane fs-2 me-2" aria-hidden="true"></i> Senarai Permohonan Layak</h2>
                                <p class="text-gray-700 mb-0">Pilih rekod dan klik Hantar untuk menghantar data kepada ESP.</p>
            </div>
            <!--end::Card header-->

            {{-- Javascript Nav Bar --}}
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
            <div class="card-toolbar" style="margin-bottom: 0px!important; margin-top: 10px!important;">
                <!--begin::Toolbar-->
                <div class="d-flex justify-content-between" style="margin-left: 20px;" data-kt-subscription-table-toolbar="base">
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

                            <div class="col-md-2 fv-row none-container"> </div>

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

            {{-- Content Navigation Bar --}}
            <div class="tab-content" id="myTabContent">
                {{-- KESELURUHAN --}}
                <div class="tab-pane fade show active" id="keseluruhan" role="tabpanel" aria-labelledby="keseluruhan-tab">
                    <!--begin::Card body-->
                    <div class="card-body pt-0">
                      <!--begin::Table-->
                      <div class="table-responsive">
                        <table id="sortTable6" class="table">
                          <thead>
                            <tr>
                              <th class="text-center" data-lajur="lain">
                                <input type="checkbox" name="select-all" id="select-all-keseluruhan" onclick="toggleSelectAll('keseluruhan');" />
                              </th>
                              <th data-lajur="id"><b>ID Permohonan</b></th>
                              <th data-lajur="program"><b>Program</b></th>
                              <th data-lajur="nama"><b>Nama</b></th>
                              <th data-lajur="ipt"><b>Institusi Pengajian</b></th>
                              <th data-lajur="peringkat"><b>Peringkat Pengajian</b></th>
                              <th data-lajur="tarikh"><b>Tarikh Permohonan</b></th>
                              <th data-lajur="amaun"><b>Yuran Disokong (RM)</b></th>
                              <th data-lajur="amaun"><b>Wang Saku Disokong (RM)</b></th>
                              <th data-lajur="status"><b>Status ESP</b></th>
                            </tr>
                          </thead>
                        </table>
                      </div>
                      <!--end::Table-->
                    </div>
                    <!--end::Card body-->
                </div>

                {{-- BKOKU UA--}}
                <div class="tab-pane fade" id="bkokuUA" role="tabpanel" aria-labelledby="bkokuUA-tab">
                    <!--begin::Card body-->
                    <div class="card-body pt-0">
                      <!--begin::Table-->
                      <div class="table-responsive">
                        <table id="sortTable4" class="table">
                          <thead>
                            <tr>
                              <th class="text-center" data-lajur="lain">
                                <input type="checkbox" name="select-all" id="select-all-bkokuUA" onclick="toggleSelectAll('bkokuUA');" />
                              </th>
                              <th data-lajur="id"><b>ID Permohonan</b></th>
                              <th data-lajur="nama"><b>Nama</b></th>
                              <th data-lajur="ipt"><b>Institusi Pengajian</b></th>
                              <th data-lajur="peringkat"><b>Peringkat Pengajian</b></th>
                              <th data-lajur="tarikh"><b>Tarikh Permohonan</b></th>
                              <th data-lajur="amaun"><b>Yuran Disokong (RM)</b></th>
                              <th data-lajur="amaun"><b>Wang Saku Disokong (RM)</b></th>
                              <th data-lajur="status"><b>Status ESP</b></th>
                            </tr>
                          </thead>
                        </table>
                      </div>
                      <!--end::Table-->
                    </div>
                    <!--end::Card body-->
                </div>

                {{-- BKOKU POLI --}}
                <div class="tab-pane fade" id="bkokuPOLI" role="tabpanel" aria-labelledby="bkokuPOLI-tab">
                    <!--begin::Card body-->
                    <div class="card-body pt-0">
                      <!--begin::Table-->
                      <div class="table-responsive">
                        <table id="sortTable2" class="table">
                          <thead>
                            <tr>
                              <th class="text-center" data-lajur="lain">
                                <input type="checkbox" name="select-all" id="select-all-bkokuPOLI" onclick="toggleSelectAll('bkokuPOLI');" />
                              </th>
                              <th data-lajur="id"><b>ID Permohonan</b></th>
                              <th data-lajur="nama"><b>Nama</b></th>
                              <th data-lajur="ipt"><b>Institusi Pengajian</b></th>
                              <th data-lajur="peringkat"><b>Peringkat Pengajian</b></th>
                              <th data-lajur="tarikh"><b>Tarikh Permohonan</b></th>
                              <th data-lajur="amaun"><b>Yuran Disokong (RM)</b></th>
                              <th data-lajur="amaun"><b>Wang Saku Disokong (RM)</b></th>
                              <th data-lajur="status"><b>Status ESP</b></th>
                            </tr>
                          </thead>
                        </table>
                      </div>
                      <!--end::Table-->
                    </div>
                    <!--end::Card body-->
                </div>

                {{-- BKOKU KK --}}
                <div class="tab-pane fade" id="bkokuKK" role="tabpanel" aria-labelledby="bkokuKK-tab">
                    <!--begin::Card body-->
                    <div class="card-body pt-0">
                      <!--begin::Table-->
                      <div class="table-responsive">
                        <table id="sortTable3" class="table">
                          <thead>
                            <tr>
                              <th class="text-center" data-lajur="lain">
                                <input type="checkbox" name="select-all" id="select-all-bkokuKK" onclick="toggleSelectAll('bkokuKK');" />
                              </th>
                              <th data-lajur="id"><b>ID Permohonan</b></th>
                              <th data-lajur="nama"><b>Nama</b></th>
                              <th data-lajur="ipt"><b>Institusi Pengajian</b></th>
                              <th data-lajur="peringkat"><b>Peringkat Pengajian</b></th>
                              <th data-lajur="tarikh"><b>Tarikh Permohonan</b></th>
                              <th data-lajur="amaun"><b>Yuran Disokong (RM)</b></th>
                              <th data-lajur="amaun"><b>Wang Saku Disokong (RM)</b></th>
                              <th data-lajur="status"><b>Status ESP</b></th>
                            </tr>
                          </thead>
                        </table>
                      </div>
                      <!--end::Table-->
                    </div>
                    <!--end::Card body-->
                </div>

                {{-- BKOKU IPTS --}}
                <div class="tab-pane fade" id="bkokuIPTS" role="tabpanel" aria-labelledby="bkokuIPTS-tab">
                    <!--begin::Card body-->
                    <div class="card-body pt-0">
                      <!--begin::Table-->
                      <div class="table-responsive">
                        <table id="sortTable1" class="table">
                          <thead>
                            <tr>
                              <th data-lajur="lain">
                                <input type="checkbox" name="select-all" id="select-all-bkokuIPTS" onclick="toggleSelectAll('bkokuIPTS');" />
                              </th>
                              <th data-lajur="id"><b>ID Permohonan</b></th>
                              <th data-lajur="nama"><b>Nama</b></th>
                              <th data-lajur="ipt"><b>Institusi Pengajian</b></th>
                              <th data-lajur="peringkat"><b>Peringkat Pengajian</b></th>
                              <th data-lajur="tarikh"><b>Tarikh Permohonan</b></th>
                              <th data-lajur="amaun"><b>Yuran Disokong (RM)</b></th>
                              <th data-lajur="amaun"><b>Wang Saku Disokong (RM)</b></th>
                              <th data-lajur="status"><b>Status ESP</b></th>
                            </tr>
                          </thead>
                        </table>
                      </div>
                      <!--end::Table-->
                    </div>
                    <!--end::Card body-->
                </div>

                {{-- PKK --}}
                <div class="tab-pane fade" id="ppk" role="tabpanel" aria-labelledby="ppk-tab">
                    <!--begin::Card body-->
                    <div class="card-body pt-0">
                      <!--begin::Table-->
                      <div class="table-responsive">
                        <table id="sortTable5"  class="table table-bordered table-striped">
                          <thead>
                            <tr>
                              <th class="text-center" data-lajur="lain">
                                <input type="checkbox" name="select-all" id="select-all-ppk" onclick="toggleSelectAll('ppk');" />
                              </th>
                              <th data-lajur="id"><b>ID Permohonan</b></th>
                              <th data-lajur="nama"><b>Nama</b></th>
                              <th data-lajur="ipt"><b>Institusi Pengajian</b></th>
                              <th data-lajur="peringkat"><b>Peringkat Pengajian</b></th>
                              <th data-lajur="tarikh"><b>Tarikh Permohonan</b></th>
                              <th data-lajur="amaun"><b>Wang Saku Disokong (RM)</b></th>
                              <th data-lajur="status"><b>Status ESP</b></th>
                            </tr>
                          </thead>
                        </table>
                      </div>
                      <!--end::Table-->
                    </div>
                    <!--end::Card body-->
                </div>

                <!--begin::MODAL-->
                <div class="modal fade" id="dokumenModal" tabindex="-1" aria-hidden="true">
                  <div class="modal-dialog modal-xl">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title">Salinan Dokumen Pemohon</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                      </div>
                      <div class="modal-body" id="modalDokumenContent">
                        <p>Sedang dimuatkan...</p>
                      </div>
                      <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                      </div>
                    </div>
                  </div>
                </div>

            </div>

            <!--begin::Card body-->
            <div class="card-body pt-0">
                <!--begin::Form-->
                <form class="form" id="hantar_maklumat" style="text-align: right;">
                  <textarea name="token" id="token" rows="10" cols="50"></textarea>
                  <textarea name="data" id="data" rows="10" cols="50"></textarea>

                  <!--begin::Button-->
                  <div class="footer">
                    <input type="button" value="Hantar" onclick="sendData()" class="btn btn-primary">
                  </div>
                  <!--end::Button-->
                </form>
                <!--end::Form-->
            </div>
            <!--end::Card body-->
          </div>
          <!--end::Card-->
        </div>
        <!--end::Content container-->
      </div>
      <!--end::Content-->
    </div>
  </div>

  <style>
    #token {
      display: none;
    }
    #data {
      display: none;
    }
  </style>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
			$('.js-example-basic-single').select2({ width: '100%', minimumResultsForSearch: 0 });
		});

    function toggleSelectAll(tab) {
        var selectAllCheckbox = document.getElementById('select-all-' + tab);
        if (!selectAllCheckbox) {
            console.error('Select All checkbox not found for tab:', tab);
            return;
        }

        var isChecked = selectAllCheckbox.checked;

        // Get all checkboxes in the active tab
        var checkboxes = document.querySelectorAll('#' + tab + ' input[name="selected_items[]"]');

        if (checkboxes.length === 0) {
            console.warn('No checkboxes found in tab:', tab);
            return;
        }

        // Set the checked property of all checkboxes to match the "Select All" checkbox
        checkboxes.forEach(function(checkbox) {
            checkbox.checked = isChecked;
        });

        // Prepare an array to hold selected no_kp values
        var selectedNokps = [];

        // Loop through all checkboxes and get selected nokp values
        checkboxes.forEach(function(checkbox) {
            if (checkbox.checked) {
                selectedNokps.push(checkbox.value);
            }
        });

        // If no checkboxes are checked, clear the data in the textarea
        if (selectedNokps.length === 0) {
            $('#data').val('');
            return;
        }

        // Send selectedNokps to the controller via AJAX
        $.ajax({
            type: "POST",
            url: "{{ route('maklumat.esp') }}", // Ensure this URL is correct
            data: {
                selectedNokps: selectedNokps
            },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                // Handle the response from the controller here
                if (response.data) {
                    var jsonData = response.data;
                    var jsonString = JSON.stringify(jsonData, null, 2);
                    $('#data').val(jsonString);
                } else {
                    console.warn('Unexpected response format:', response);
                }
            },
            error: function(xhr, status, error) {
                // Handle AJAX errors here if needed
                console.error('AJAX Error:', xhr.responseText);
            }
        });
    }


    // jQuery script to handle checkbox selection and update textarea
    document.addEventListener('DOMContentLoaded', function() {

        // Event delegation for checkbox change
        $(document).on('change', '.select-checkbox', function() {
            var selectedNokps = [];

            // Loop through all checkboxes and get selected nokp values
            $('.select-checkbox:checked').each(function() {
                selectedNokps.push($(this).val());
            });

            if(selectedNokps.length === 0) {
                // If no checkboxes are selected, clear the data
                $('#data').val('');
                //$('#token').val('');

            } else {
                // Send selectedNokps to the controller via AJAX
                $.ajax({
                    type: "POST",
                    url: "{{ route('maklumat.esp') }}",
                    data: {
                        selectedNokps: selectedNokps
                    },
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        // Handle the response from the controller here
                        var jsonData = response.data;

                        // Convert the jsonData array to a JSON string
                        var jsonString = JSON.stringify(jsonData, null, 2);

                        // Update the textarea with the JSON data
                        $('#data').val(jsonString);
                    },
                    error: function(xhr, status, error) {
                        // Handle AJAX errors here if needed
                        console.error(xhr.responseText);
                    }
                });
            }
        });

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

          function formatTarikhPermohonan(data, type) {
              if (type !== 'display' && type !== 'filter') {
                  return data || '';
              }

              if (!data) {
                  return '';
              }

              var date = new Date(data);
              if (isNaN(date.getTime())) {
                  return '';
              }

              var day = ('0' + date.getDate()).slice(-2);
              var month = ('0' + (date.getMonth() + 1)).slice(-2);
              var year = date.getFullYear();

              return day + '/' + month + '/' + year;
          }

          function renderStatusEsp(data) {
              if (data === 'success') {
                  return '<span class="esp-status-pill esp-status-success">Berjaya</span>';
              }

              if (data === 'error') {
                  return '<span class="esp-status-pill esp-status-error">Tidak Berjaya</span>';
              }

              return '<span class="esp-status-pill esp-status-pending">Belum Hantar</span>';
          }

          function renderEspCheckbox(data, type, row, meta) {
              var disabled = row.esp_sent_status === 'success' ? ' disabled' : '';

              return `<input type="checkbox" class="select-checkbox" name="selected_items[]" value="${data}"${disabled} />`;
          }

          function formatNama(data) {
              if (!data) {
                  return '';
              }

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

          // DataTable initialization functions
          function initializeDataTable6() {
              SenaraiSekretariat.jadual('#sortTable6', {
                  ordering: true,
                  order: [],
                  columnDefs: [
                      { orderable: false, targets: [0] }
                  ],
                  ajax: {
                      url: '{{ route("senarai.esp.ALL") }}',
                      dataSrc: ''
                  },
                  language: {
                      url: "/assets/lang/Malay.json"
                  },
                  columns: [
                  {
                      data: 'smoku.no_kp',
                      className: 'text-center',
                      render: renderEspCheckbox
                  },
                  {
                      data: 'no_rujukan_permohonan',
                      render: function(data, type, row) {
                        return `
                          <a href="#"
                            class="open-modal-link"
                            data-id="${row.id}"
                            data-type="${row.program === 'PPK' ? 'PPK' : 'UA'}"
                            data-bs-toggle="modal"
                            data-bs-target="#dokumenModal">
                            ${data}
                          </a>`;
                      }
                  },
                  {
                      data: 'program',
                      className: 'text-center',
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
                  { data: 'tarikh_hantar', render: formatTarikhPermohonan },
                  { data: 'yuran_disokong' },
                  { data: 'wang_saku_disokong' },
                  { data: 'esp_sent_status', render: renderStatusEsp }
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
                      url: '{{ route("senarai.esp.BKOKUIPTS") }}', // URL to fetch data from
                      dataSrc: '' // Property in the response object containing the data array
                  },
                  language: {
                      url: "/assets/lang/Malay.json"
                  },
                  columns: [
                  {
                      data: 'smoku.no_kp', // Assuming 'no_kp' is a unique identifier in your dataset
                      className: 'text-center',
                      render: renderEspCheckbox
                  },
                  {
                      data: 'no_rujukan_permohonan',
                      render: function(data, type, row) {
                        return `
                          <a href="#"
                            class="open-modal-link"
                            data-id="${row.id}"
                            data-type="IPTS"
                            data-bs-toggle="modal"
                            data-bs-target="#dokumenModal">
                            ${data}
                          </a>`;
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
                  { data: 'tarikh_hantar', render: formatTarikhPermohonan },
                  { data: 'yuran_disokong' },
                  { data: 'wang_saku_disokong' },
                  { data: 'esp_sent_status', render: renderStatusEsp }
                  ]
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
                      url: '{{ route("senarai.esp.BKOKUPOLI") }}', // URL to fetch data from
                      dataSrc: '' // Property in the response object containing the data array
                  },
                  language: {
                      url: "/assets/lang/Malay.json"
                  },
                  columns: [
                  {
                      data: 'smoku.no_kp', // Assuming 'no_kp' is a unique identifier in your dataset
                      className: 'text-center',
                      render: renderEspCheckbox
                  },
                  {
                      data: 'no_rujukan_permohonan',
                      render: function(data, type, row) {
                        return `
                          <a href="#"
                            class="open-modal-link"
                            data-id="${row.id}"
                            data-type="POLI"
                            data-bs-toggle="modal"
                            data-bs-target="#dokumenModal">
                            ${data}
                          </a>`;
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
                  { data: 'tarikh_hantar', render: formatTarikhPermohonan },
                  { data: 'yuran_disokong' },
                  { data: 'wang_saku_disokong' },
                  { data: 'esp_sent_status', render: renderStatusEsp }
                  ]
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
                      url: '{{ route("senarai.esp.BKOKUKK") }}', // URL to fetch data from
                      dataSrc: '' // Property in the response object containing the data array
                  },
                  language: {
                      url: "/assets/lang/Malay.json"
                  },
                  columns: [
                  {
                      data: 'smoku.no_kp', // Assuming 'no_kp' is a unique identifier in your dataset
                      className: 'text-center',
                      render: renderEspCheckbox
                  },
                  {
                      data: 'no_rujukan_permohonan',
                      render: function(data, type, row) {
                        return `
                          <a href="#"
                            class="open-modal-link"
                            data-id="${row.id}"
                            data-type="KK"
                            data-bs-toggle="modal"
                            data-bs-target="#dokumenModal">
                            ${data}
                          </a>`;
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
                  { data: 'tarikh_hantar', render: formatTarikhPermohonan },
                  { data: 'yuran_disokong' },
                  { data: 'wang_saku_disokong' },
                  { data: 'esp_sent_status', render: renderStatusEsp }
                  ]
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
                      url: '{{ route("senarai.esp.BKOKUUA") }}', // URL to fetch data from
                      dataSrc: '' // Property in the response object containing the data array
                  },
                  language: {
                      url: "/assets/lang/Malay.json"
                  },
                  columns: [
                  {
                      data: 'smoku.no_kp', // Assuming 'no_kp' is a unique identifier in your dataset
                      className: 'text-center',
                      render: renderEspCheckbox
                  },
                  {
                      data: 'no_rujukan_permohonan',
                      render: function(data, type, row) {
                        return `
                          <a href="#"
                            class="open-modal-link"
                            data-id="${row.id}"
                            data-type="UA"
                            data-bs-toggle="modal"
                            data-bs-target="#dokumenModal">
                            ${data}
                          </a>`;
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
                  { data: 'tarikh_hantar', render: formatTarikhPermohonan },
                  { data: 'yuran_disokong' },
                  { data: 'wang_saku_disokong' },
                  { data: 'esp_sent_status', render: renderStatusEsp }
                  ]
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
                      url: '{{ route("senarai.esp.PPK") }}', // URL to fetch data from
                      dataSrc: '' // Property in the response object containing the data array
                  },
                  language: {
                      url: "/assets/lang/Malay.json"
                  },
                  columns: [
                  {
                      data: 'smoku.no_kp', // Assuming 'no_kp' is a unique identifier in your dataset
                      className: 'text-center',
                      render: renderEspCheckbox
                  },
                  {
                      data: 'no_rujukan_permohonan',
                      render: function(data, type, row) {
                        return `
                          <a href="#"
                            class="open-modal-link"
                            data-id="${row.id}"
                            data-type="PPK"
                            data-bs-toggle="modal"
                            data-bs-target="#dokumenModal">
                            ${data}
                          </a>`;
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
                  { data: 'tarikh_hantar', render: formatTarikhPermohonan },
                  { data: 'wang_saku_disokong' },
                  { data: 'esp_sent_status', render: renderStatusEsp }
                  ]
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

              $('#myTabContent input[type=checkbox]').prop('checked', false);
              $('#data').val('');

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
            function applyFilter() { SenaraiSekretariat.tapis(); }
        </script>


  <script>
        document.addEventListener('DOMContentLoaded', function () {
$(document).on('click', '.open-modal-link', function(e) {
      e.preventDefault();

      const id = $(this).data('id');

      const type = $(this).data('type');
      // alert (type);

      $('#modalDokumenContent').html('<p>Memuatkan dokumen...</p>');

      $.ajax({
        url: `/getDokumen/${type}/${id}`,
        type: 'GET',
        success: function(response) {
          // response should be raw HTML accordion from controller
          $('#modalDokumenContent').html(response);
        },
        error: function() {
          $('#modalDokumenContent').html('<p class="text-danger">Gagal memuatkan dokumen.</p>');
        }
      });
    });
          });
    </script>


  <script src="https://cdnjs.cloudflare.com/ajax/libs/crypto-js/3.1.9-1/crypto-js.js"></script>

  <script>
    function getEspPayloadRecords() {
      try {
        return JSON.parse(document.getElementById('data').value || '[]');
      } catch (error) {
        console.error('Invalid ESP payload JSON:', error);
        return [];
      }
    }

    function markEspSentStatus(status, response, records) {
      if (!records.length) {
        return Promise.resolve();
      }

      return fetch("{{ route('maklumat.esp.status-hantar') }}", {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        body: JSON.stringify({
          status: status,
          response: response,
          records: records
        })
      }).catch(error => {
        console.error('Gagal kemaskini status hantar ESP:', error);
      });
    }

    function sendData() {
      const secretKey = "{{ $secretKey }}";
      const time = {{ time() }};
      const token = generateToken(secretKey);
      // console.log("Time:", time);

      // Construct the JSON array with the token
      const tokenArray = [{ "token": token }];

      // Set the JSON array in the textarea
      const tokenTextarea = document.getElementById('token');
      tokenTextarea.value = JSON.stringify(tokenArray, null, 2);
      // console.log("Token JSON:", tokenTextarea.value);

      const payloadRecords = getEspPayloadRecords();
      if (!payloadRecords.length) {
        Swal.fire({
          icon: 'warning',
          title: 'Tiada Rekod',
          text: 'Sila pilih sekurang-kurangnya satu rekod untuk dihantar ke ESP.',
        });
        return;
      }

      const form = document.getElementById('hantar_maklumat');
      const formData = new FormData(form);


      fetch('https://espb.mohe.gov.my/api/studentsInfo.php', {
          method: 'POST',
          body: formData
      })
      .then(response => response.json())
      .then(data => {
          console.log(data); // Log the API response to the console

          // Convert the API response to a string for display in the alert
          const responseDataString = JSON.stringify(data, null, 2);
          console.log(responseDataString);
          console.log(data.status);
          if (data.status === 'error'){
            markEspSentStatus('error', data, payloadRecords).then(() => Swal.fire({
              icon: 'error',
              title: 'Tidak Berjaya',
              text: 'Data tidak berjaya hantar ke ESP. Sila hantar sekali lagi.',
            })).then((result) => {
                // Check if the user clicked OK
                if (result.isConfirmed) {
                    // Reload the page
                    location.reload();
                }
            });
            // alert(`Data tidak berjaya hantar ke ESP. Sila hantar sekali lagi.`);
            // alert(`Data tidak berjaya di hantar ke ESP\n\nAPI Response:\n${responseDataString}`);

          }else{
            markEspSentStatus('success', data, payloadRecords).then(() => Swal.fire({
              icon: 'success',
              title: 'Berjaya',
              text: 'Data berjaya di hantar ke ESP. Semak ESP',
            })).then((result) => {
                // Check if the user clicked OK
                if (result.isConfirmed) {
                    // Reload the page
                    location.reload();
                }
            });

            // alert(`Data berjaya di hantar ke ESP. Semak ESP`); // Show success message and API response in alert
            // alert(`Data berjaya di hantar ke ESP\n\nAPI Response:\n${responseDataString}`); // Show success message and API response in alert
          }

          // location.reload(); // Refresh the page
      })

      .catch(error => {
          console.error('API Request failed:', error);
          markEspSentStatus('error', { message: error.message }, payloadRecords).then(() => {
            location.reload(); // Refresh the page
          });
      });
    }

    // function generateToken(secretKey, time) {
    //   const dataToHash = secretKey + time;
    //   const hash = CryptoJS.SHA256(dataToHash).toString(CryptoJS.enc.Hex);
    //   return hash;
    // }

    function generateToken(secretKey) {
      const dataToHash = secretKey;
      const hash = CryptoJS.SHA256(dataToHash).toString(CryptoJS.enc.Hex);
      return hash;
    }
  </script>
</body>
</x-default-layout>
