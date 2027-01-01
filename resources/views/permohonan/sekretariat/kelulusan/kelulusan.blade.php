<x-default-layout>
    <head>
        <title>Sekretariat BKOKU KPT</title>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge, chrome=1">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">


<!-- Bootstrap CSS -->

        <!-- JAVASCRIPT -->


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
            <li class="breadcrumb-item text-dark" style="color:darkblue">Kelulusan</li>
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
                @if (session('kelulusan_message'))
                    @php
                        $isWarning = session('kelulusan_type') === 'warning';
                    @endphp
                    <div class="d-flex align-items-center gap-3 rounded p-4 mb-5 fw-semibold" role="alert"
                         style="{{ $isWarning ? 'color: #854D0E; background: #FEF9C3; border: 1px solid #EAB308;' : 'color: #065F46; background: #ECFDF5; border: 1px solid #34D399;' }}">
                        <i class="fas {{ $isWarning ? 'fa-exclamation-triangle' : 'fa-check-circle' }} fs-4" style="color: inherit;" aria-hidden="true"></i>
                        {{ session('kelulusan_message') }}
                    </div>
                @endif
                <div class="block-header">
                    <div class="row clearfix gx-0">
                        <div class="card senarai-sekretariat">
                            <div class="tajuk-senarai">
                                <h2 class="fw-bold mb-2"><i class="fas fa-clipboard-check fs-2 me-2" aria-hidden="true"></i> Senarai Permohonan untuk Kelulusan Jawatankuasa Kerja BKOKU (JKBKOKU)</h2>
                                <p class="text-gray-700 mb-0">Klik ID Permohonan untuk meluluskan permohonan pelajar tersebut.</p>
                            </div>

                            {{-- top nav bar --}}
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
                                            <div class="col-md-1">

                                            </div>

                                            <!-- FILTER BUTTON -->
                                            <div class="col-md-2 d-flex">
                                                <button type="button" class="btn btn-primary" title="Tapis" aria-label="Tapis" onclick="applyFilter()"><i class="fas fa-filter pe-0" aria-hidden="true"></i></button>
                                            </div>

                                            <div class="col-md-3 fv-row export-container" data-program-code="UA" style="margin-left:65px;">
                                                <a id="exportUA" href="{{ route('senarai.disokong.pdf', ['programCode' => 'UA']) }}" target="_blank" class="btn btn-secondary btn-round">
                                                    <i class="fa fa-file-pdf" style="color: black;"></i> PDF
                                                </a>
                                                <a id="exportUAExcel" href="{{ route('senarai.disokong.excel', ['programCode' => 'UA']) }}" target="_blank" rel="noopener" class="btn excel"><i class="fas fa-file-excel"></i> Excel</a>
                                            </div>

                                            <div class="col-md-3 fv-row export-container" data-program-code="POLI" style="margin-left:65px;">
                                                <a id="exportPOLI" href="{{ route('senarai.disokong.pdf', ['programCode' => 'POLI']) }}" target="_blank" class="btn btn-secondary btn-round">
                                                    <i class="fa fa-file-pdf" style="color: black;"></i> PDF
                                                </a>
                                                <a id="exportPOLIExcel" href="{{ route('senarai.disokong.excel', ['programCode' => 'POLI']) }}" target="_blank" rel="noopener" class="btn excel"><i class="fas fa-file-excel"></i> Excel</a>
                                            </div>

                                            <div class="col-md-3 fv-row export-container" data-program-code="KK" style="margin-left:65px;">
                                                <a id="exportKK" href="{{ route('senarai.disokong.pdf', ['programCode' => 'KK']) }}" target="_blank" class="btn btn-secondary btn-round">
                                                    <i class="fa fa-file-pdf" style="color: black;"></i> PDF
                                                </a>
                                                <a id="exportKKExcel" href="{{ route('senarai.disokong.excel', ['programCode' => 'KK']) }}" target="_blank" rel="noopener" class="btn excel"><i class="fas fa-file-excel"></i> Excel</a>
                                            </div>

                                            <div class="col-md-3 fv-row export-container" data-program-code="IPTS" style="margin-left:65px;">
                                                <a id="exportIPTS" href="{{ route('senarai.disokong.pdf', ['programCode' => 'IPTS']) }}" target="_blank" class="btn btn-secondary btn-round">
                                                    <i class="fa fa-file-pdf" style="color: black;"></i> PDF
                                                </a>
                                                <a id="exportIPTSExcel" href="{{ route('senarai.disokong.excel', ['programCode' => 'IPTS']) }}" target="_blank" rel="noopener" class="btn excel"><i class="fas fa-file-excel"></i> Excel</a>
                                            </div>

                                            <div class="col-md-3 fv-row export-container" data-program-code="PPK" style="margin-left:65px;">
                                                <a id="exportPPK" href="{{ route('senarai.disokong.pdf', ['programCode' => 'PPK']) }}" target="_blank" class="btn btn-secondary btn-round">
                                                    <i class="fa fa-file-pdf" style="color: black;"></i> PDF
                                                </a>
                                                <a id="exportPPKExcel" href="{{ route('senarai.disokong.excel', ['programCode' => 'PPK']) }}" target="_blank" rel="noopener" class="btn excel"><i class="fas fa-file-excel"></i> Excel</a>
                                            </div>

                                            <div class="col-md-3 fv-row export-container" data-program-code="ALL" style="margin-left:65px;">
                                                <a id="exportALL" href="{{ route('senarai.disokong.pdf', ['programCode' => 'ALL']) }}" target="_blank" class="btn btn-secondary btn-round">
                                                    <i class="fa fa-file-pdf" style="color: black;"></i> PDF
                                                </a>
                                                <a id="exportALLExcel" href="{{ route('senarai.disokong.excel', ['programCode' => 'ALL']) }}" target="_blank" rel="noopener" class="btn excel"><i class="fas fa-file-excel"></i> Excel</a>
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
                                        <form action="{{ route('bulk.approval') }}" method="POST">
                                            {{csrf_field()}}
                                            <div class="table-responsive px-0"><table id="sortTable6" class="table" style="margin-top: 0 !important;">
                                                <thead>
                                                    <tr>
                                                        <th class="text-center" data-lajur="lain"><input type="checkbox" name="select-all" id="select-all-keseluruhan" onclick="toggle(this);" /></th>
                                                        <th class="text-center" data-lajur="id"><b>ID Permohonan</b></th>
                                                        <th class="text-center" data-lajur="program"><b>Program</b></th>
                                                        <th class="text-center" data-lajur="nama"><b>Nama</b></th>
                                                        <th class="text-center" data-lajur="ipt"><b>Institusi Pengajian</b></th>
                                                        <th class="text-center" data-lajur="peringkat"><b>Peringkat Pengajian</b></th>
                                                        <th class="text-center" data-lajur="kursus"><b>Nama Kursus</b></th>
                                                        <th class="text-center" data-lajur="lain"><b>ID Institusi</b></th>
                                                        <th class="text-center" data-lajur="tarikh"><b>Tarikh Mula Pengajian</b></th>
                                                        <th class="text-center" data-lajur="tarikh"><b>Tarikh Tamat Pengajian</b></th>
                                                    </tr>
                                                </thead>

                                                <tbody>
                                                    @php
                                                        require_once app_path('helpers.php');
                                                    @endphp

                                                    @foreach ($kelulusan as $item)
                                                        @php
                                                            $nama_pemohon = $item->nama_pemohon;
                                                            $nama_kursus = $item->pengajian?->nama_kursus;
                                                            $institusi_pengajian = $item->pengajian?->nama_institusi;
                                                            $id_institusi = $item->pengajian?->id_institusi;
                                                            $peringkat_pengajian = $item->pengajian?->peringkat;
                                                            $tarikh_mula = $item->pengajian?->tarikh_mula;
                                                            $tarikh_tamat = $item->pengajian?->tarikh_tamat;

                                                            $pemohon = formatNamaPemohon($nama_pemohon);

                                                            $text2 = ucwords(strtolower($nama_kursus));
                                                            $conjunctions = ['of', 'in', 'and'];
                                                            $words = explode(' ', $text2);
                                                            $result = [];
                                                            foreach ($words as $word) {
                                                                if (in_array(Str::lower($word), $conjunctions)) {
                                                                    $result[] = Str::lower($word);
                                                                } else {
                                                                    $result[] = $word;
                                                                }
                                                            }
                                                            $kursus = implode(' ', $result);
                                                            $namakursus = transformBracketsToCapital($kursus);

                                                            $text3 = ucwords(strtolower($institusi_pengajian));
                                                            $words = explode(' ', $text3);
                                                            $result = [];
                                                            foreach ($words as $word) {
                                                                if (in_array(Str::lower($word), $conjunctions)) {
                                                                    $result[] = Str::lower($word);
                                                                } else {
                                                                    $result[] = $word;
                                                                }
                                                            }
                                                            $institusi = implode(' ', $result);
                                                            $institusipengajian = transformBracketsToUppercase($institusi);
                                                        @endphp

                                                        <tr>
                                                            <td class="text-center"><input type="checkbox" name="selected_items[]" value="{{ $item->id }}" /></td>
                                                            <td>
                                                                <a href="{{ url('permohonan/sekretariat/kelulusan/'. $item['id']) }}"
                                                                   data-bs-toggle="modal" data-bs-target="#individualApproval"
                                                                   data-applicant="{{ $pemohon }}"
                                                                   data-submit-url="{{ url('permohonan/sekretariat/hantar/keputusan/'. $item['id']) }}">{{$item['no_rujukan_permohonan']}}</a>
                                                            </td>
                                                            <td class="text-center">{{ strtoupper($item['program']) }}</td>
                                                            <td>{{$pemohon}}</td>
                                                            <td>{{$institusipengajian}}</td>
                                                            <td>{{$peringkat_pengajian}}</td>
                                                            <td>{{$namakursus}}</td>
                                                            <td>{{$id_institusi}}</td>
                                                            <td class="text-center">{{ $tarikh_mula ? date('d/m/Y', strtotime($tarikh_mula)) : '-' }}</td>
                                                            <td class="text-center">{{ $tarikh_tamat ? date('d/m/Y', strtotime($tarikh_tamat)) : '-' }}</td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table></div>

                                            <button type="button" class="btn btn-primary btn-round float-end mb-10" data-bs-toggle="modal" data-bs-target="#pengesahanModalKeseluruhan">
                                                Sahkan
                                            </button>

                                            <div class="modal fade" id="pengesahanModalKeseluruhan" tabindex="-1" aria-labelledby="pengesahanModalLabelKeseluruhan" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h1 class="modal-title fs-5" id="pengesahanModalLabelKeseluruhan">Rekod Keputusan Permohonan</h1>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="approval-count fw-semibold mb-3" style="color: #511780"></div>
                                                            <div class="mb-3">
                                                                <label for="noMesyuaratKeseluruhan" class="col-form-label">No. Mesyuarat:</label>
                                                                <input type="text" class="form-control" id="noMesyuaratKeseluruhan" name="noMesyuarat">
                                                            </div>
                                                            <div class="mb-3">
                                                                <label for="tarikhMesyuaratKeseluruhan" class="col-form-label">Tarikh Mesyuarat:</label>
                                                                <input type="date" class="form-control" id="tarikhMesyuaratKeseluruhan" name="tarikhMesyuarat">
                                                            </div>
                                                            <div class="mb-3">
                                                                <label for="keputusanKeseluruhan" class="col-form-label">Keputusan:</label>
                                                                <select class="form-select" name="keputusan" id="keputusanKeseluruhan" data-control="select2" data-hide-search="true" data-placeholder="Pilih Keputusan">
                                                                    <option value="">Pilih Keputusan</option>
                                                                    <option value="Lulus">Lulus</option>
                                                                    <option value="Tidak Lulus">Tidak Lulus</option>
                                                                </select>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label for="catatanKeseluruhan" class="col-form-label">Catatan:</label>
                                                                <textarea class="form-control" id="catatanKeseluruhan" name="catatan"></textarea>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                                <button type="submit" class="btn btn-primary btn-round float-end">Hantar</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <br><br>
                                        </form>
                                    </div>
                                </div>

                                {{-- BKOKU UA --}}
                                <div class="tab-pane fade" id="bkokuUA" role="tabpanel" aria-labelledby="bkokuUA-tab">
                                    <div class="body p-0 mx-0">
                                        <form action="{{ route('bulk.approval') }}" method="POST">
                                            {{csrf_field()}}
                                            <div class="table-responsive px-0"><table id="sortTable4" class="table" style="margin-top: 0 !important;">
                                                <thead>
                                                    <tr>
                                                        <th class="text-center" data-lajur="lain"><input type="checkbox" name="select-all" id="select-all" onclick="toggle(this);" /></th>
                                                        <th class="text-center" data-lajur="id"><b>ID Permohonan</b></th>
                                                        <th class="text-center" data-lajur="nama"><b>Nama</b></th>
                                                        <th class="text-center" data-lajur="ipt"><b>Institusi Pengajian</b></th>
                                                        <th class="text-center" data-lajur="peringkat"><b>Peringkat Pengajian</b></th>
                                                        <th class="text-center" data-lajur="kursus"><b>Nama Kursus</b></th>
                                                        <th class="text-center" data-lajur="lain"><b>ID Institusi</b></th>
                                                        <th class="text-center" data-lajur="tarikh"><b>Tarikh Mula Pengajian</b></th>
                                                        <th class="text-center" data-lajur="tarikh"><b>Tarikh Tamat Pengajian</b></th>
                                                    </tr>
                                                </thead>

                                                <tbody>
                                                    @php
                                                        $i=0;
                                                    @endphp
                                                    @php
                                                        require_once app_path('helpers.php'); // Replace with the actual path to your helper file
                                                    @endphp

                                                    @foreach ($kelulusan as $item)
                                                        @if ($item['program']=="BKOKU")
                                                            @php
                                                                $i++;
                                                                $nama_pemohon = $item->nama_pemohon;
                                                                $nama_kursus = $item->kursus_pertama;

                                                                $institusi_pengajian = $item->pengajian?->nama_institusi;
                                                                $id_institusi = $item->pengajian?->id_institusi;
                                                                $peringkat_pengajian = $item->pengajian?->peringkat;
                                                                $jenis_institusi = $item->pengajian?->jenis_institusi;
                                                                $tarikh_mula = $item->pengajian?->tarikh_mula;
                                                                $tarikh_tamat = $item->pengajian?->tarikh_tamat;

                                                                // nama pemohon
                                                                $pemohon = formatNamaPemohon($nama_pemohon);

                                                                //nama kursus
                                                                $text2 = ucwords(strtolower($nama_kursus));
                                                                $conjunctions = ['of', 'in', 'and'];
                                                                $words = explode(' ', $text2);
                                                                $result = [];
                                                                foreach ($words as $word) {
                                                                    if (in_array(Str::lower($word), $conjunctions)) {
                                                                        $result[] = Str::lower($word);
                                                                    } else {
                                                                        $result[] = $word;
                                                                    }
                                                                }
                                                                $kursus = implode(' ', $result);
                                                                $namakursus = transformBracketsToCapital($kursus);

                                                                //institusi pengajian
                                                                $text3 = ucwords(strtolower($institusi_pengajian));
                                                                $conjunctions = ['of', 'in', 'and'];
                                                                $words = explode(' ', $text3);
                                                                $result = [];
                                                                foreach ($words as $word) {
                                                                    if (in_array(Str::lower($word), $conjunctions)) {
                                                                        $result[] = Str::lower($word);
                                                                    } else {
                                                                        $result[] = $word;
                                                                    }
                                                                }
                                                                $institusi = implode(' ', $result);
                                                                $institusipengajian = transformBracketsToUppercase($institusi);
                                                            @endphp

                                                            @if ($jenis_institusi == "UA")
                                                                <tr>
                                                                    <td class="text-center"><input type="checkbox" name="selected_items[]" value="{{ $item->id }}" /></td>
                                                                    <td>
                                                                        <a href="{{ url('permohonan/sekretariat/kelulusan/'. $item['id']) }}"
                                                                           data-bs-toggle="modal" data-bs-target="#individualApproval"
                                                                           data-applicant="{{ $pemohon }}"
                                                                           data-submit-url="{{ url('permohonan/sekretariat/hantar/keputusan/'. $item['id']) }}">{{$item['no_rujukan_permohonan']}}</a>
                                                                    </td>
                                                                    <td>{{$pemohon}}</td>
                                                                    <td>{{$institusipengajian}}</td>
                                                                    <td>{{$peringkat_pengajian}}</td>
                                                                    <td>{{$namakursus}}</td>
                                                                    <td>{{$id_institusi}}</td>
                                                                    <td class="text-center">{{date('d/m/Y', strtotime($tarikh_mula))}}</td>
                                                                    <td class="text-center">{{date('d/m/Y', strtotime($tarikh_tamat))}}</td>
                                                                </tr>
                                                            @endif
                                                        @endif
                                                    @endforeach
                                                </tbody>
                                            </table></div>

                                            <!-- Button trigger modal -->
                                            <button type="button" class="btn btn-primary btn-round float-end mb-10" data-bs-toggle="modal" data-bs-target="#pengesahanModalBKOKUUA">
                                                Sahkan
                                            </button>

                                            <!-- Modal -->
                                            <div class="modal fade" id="pengesahanModalBKOKUUA" tabindex="-1" aria-labelledby="pengesahanModalLabelBKOKUUA" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h1 class="modal-title fs-5" id="pengesahanModalLabelBKOKU2">Rekod Keputusan Permohonan</h1>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="approval-count fw-semibold mb-3" style="color: #511780"></div>
                                                            <div class="mb-3">
                                                                <label for="noMesyuarat" class="col-form-label">No. Mesyuarat:</label>
                                                                <input type="text" class="form-control" id="noMesyuarat" name="noMesyuarat">
                                                            </div>
                                                            <div class="mb-3">
                                                                <label for="tarikhMesyuarat" class="col-form-label">Tarikh Mesyuarat:</label>
                                                                <input type="date" class="form-control" id="tarikhMesyuarat" name="tarikhMesyuarat">
                                                            </div>
                                                            <div class="mb-3">
                                                                <label for="keputusan" class="col-form-label">Keputusan Permohonan:</label>
                                                                <select onchange="select1()" class="form-control" id="keputusan" name="keputusan">
                                                                    <option value="">Pilih Keputusan</option>
                                                                    <option value="Lulus" {{ Request::get('status') == 'Lulus' ? 'selected' : '' }}>Lulus</option>
                                                                    <option value="Tidak Lulus" {{ Request::get('status') == 'Tidak Lulus' ? 'selected' : '' }}>Tidak Lulus</option>
                                                                </select>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label for="catatan" class="col-form-label">Catatan:</label>
                                                                <textarea class="form-control" id="catatan" name="catatan"></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                            <button type="submit" class="btn btn-primary btn-round float-end">Hantar</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <br><br>
                                        </form>
                                    </div>
                                </div>

                                {{-- BKOKU POLI --}}
                                <div class="tab-pane fade" id="bkokuPOLI" role="tabpanel" aria-labelledby="bkokuPOLI-tab">
                                    <div class="body p-0 mx-0">
                                        <form action="{{ route('bulk.approval') }}" method="POST">
                                            {{csrf_field()}}
                                            <div class="table-responsive px-0"><table id="sortTable2" class="table" style="margin-top: 0 !important;">
                                                <thead>
                                                    <tr>
                                                        <th class="text-center" data-lajur="lain"><input type="checkbox" name="select-all" id="select-all" onclick="toggle(this);" /></th>
                                                        <th class="text-center" data-lajur="id"><b>ID Permohonan</b></th>
                                                        <th class="text-center" data-lajur="nama"><b>Nama</b></th>
                                                        <th class="text-center" data-lajur="ipt"><b>Institusi Pengajian</b></th>
                                                        <th class="text-center" data-lajur="peringkat"><b>Peringkat Pengajian</b></th>
                                                        <th class="text-center" data-lajur="kursus"><b>Nama Kursus</b></th>
                                                        <th class="text-center" data-lajur="lain"><b>ID Institusi</b></th>
                                                        <th class="text-center" data-lajur="tarikh"><b>Tarikh Mula Pengajian</b></th>
                                                        <th class="text-center" data-lajur="tarikh"><b>Tarikh Tamat Pengajian</b></th>
                                                    </tr>
                                                </thead>

                                                <tbody>
                                                    @php
                                                        $i=0;
                                                    @endphp
                                                    @php
                                                        require_once app_path('helpers.php'); // Replace with the actual path to your helper file
                                                    @endphp

                                                    @foreach ($kelulusan as $item)
                                                        @if ($item['program']=="BKOKU")
                                                            @php
                                                                $i++;
                                                                $nama_pemohon = $item->nama_pemohon;
                                                                $nama_kursus = $item->kursus_pertama;

                                                                $institusi_pengajian = $item->pengajian?->nama_institusi;
                                                                $id_institusi = $item->pengajian?->id_institusi;
                                                                $peringkat_pengajian = $item->pengajian?->peringkat;
                                                                $jenis_institusi = $item->pengajian?->jenis_institusi;
                                                                $tarikh_mula = $item->pengajian?->tarikh_mula;
                                                                $tarikh_tamat = $item->pengajian?->tarikh_tamat;

                                                                // nama pemohon
                                                                $pemohon = formatNamaPemohon($nama_pemohon);

                                                                //nama kursus
                                                                $text2 = ucwords(strtolower($nama_kursus));
                                                                $conjunctions = ['of', 'in', 'and'];
                                                                $words = explode(' ', $text2);
                                                                $result = [];
                                                                foreach ($words as $word) {
                                                                    if (in_array(Str::lower($word), $conjunctions)) {
                                                                        $result[] = Str::lower($word);
                                                                    } else {
                                                                        $result[] = $word;
                                                                    }
                                                                }
                                                                $kursus = implode(' ', $result);
                                                                $namakursus = transformBracketsToCapital($kursus);

                                                                //institusi pengajian
                                                                $text3 = ucwords(strtolower($institusi_pengajian));
                                                                $conjunctions = ['of', 'in', 'and'];
                                                                $words = explode(' ', $text3);
                                                                $result = [];
                                                                foreach ($words as $word) {
                                                                    if (in_array(Str::lower($word), $conjunctions)) {
                                                                        $result[] = Str::lower($word);
                                                                    } else {
                                                                        $result[] = $word;
                                                                    }
                                                                }
                                                                $institusi = implode(' ', $result);
                                                                $institusipengajian = transformBracketsToUppercase($institusi);
                                                            @endphp

                                                            @if ($jenis_institusi == "P")
                                                                <tr>
                                                                    <td class="text-center"><input type="checkbox" name="selected_items[]" value="{{ $item->id }}" /></td>
                                                                    <td>
                                                                        <a href="{{ url('permohonan/sekretariat/kelulusan/'. $item['id']) }}"
                                                                           data-bs-toggle="modal" data-bs-target="#individualApproval"
                                                                           data-applicant="{{ $pemohon }}"
                                                                           data-submit-url="{{ url('permohonan/sekretariat/hantar/keputusan/'. $item['id']) }}">{{$item['no_rujukan_permohonan']}}</a>
                                                                    </td>
                                                                    <td>{{$pemohon}}</td>
                                                                    <td>{{$institusipengajian}}</td>
                                                                    <td>{{$peringkat_pengajian}}</td>
                                                                    <td>{{$namakursus}}</td>
                                                                    <td>{{$id_institusi}}</td>
                                                                    <td class="text-center">{{date('d/m/Y', strtotime($tarikh_mula))}}</td>
                                                                    <td class="text-center">{{date('d/m/Y', strtotime($tarikh_tamat))}}</td>
                                                                </tr>
                                                            @endif
                                                        @endif
                                                    @endforeach
                                                </tbody>
                                            </table></div>

                                            <!-- Button trigger modal -->
                                            <button type="button" class="btn btn-primary btn-round float-end mb-10" data-bs-toggle="modal" data-bs-target="#pengesahanModalBKOKUPOLI">
                                                Sahkan
                                            </button>

                                            {{-- Modal --}}
                                            <div class="modal fade" id="pengesahanModalBKOKUPOLI" tabindex="-1" aria-labelledby="pengesahanModalLabelBKOKUPOLI" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h1 class="modal-title fs-5" id="pengesahanModalLabelBKOKU1">Rekod Keputusan Permohonan</h1>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>

                                                        <div class="modal-body">
                                                            <div class="approval-count fw-semibold mb-3" style="color: #511780"></div>
                                                            <div class="mb-3">
                                                                <label for="recipient-name" class="col-form-label">No. Mesyuarat:</label>
                                                                <input type="text" class="form-control" id="noMesyuarat" name="noMesyuarat">
                                                            </div>
                                                            <div class="mb-3">
                                                                <label for="message-text" class="col-form-label">Tarikh Mesyuarat:</label>
                                                                <input type="date" class="form-control" id="tarikhMesyuarat" name="tarikhMesyuarat">
                                                            </div>
                                                            <div class="mb-3">
                                                                <label for="message-text" class="col-form-label">Keputusan Permohonan:</label>
                                                                <select onchange="select1()" class="form-control" id="keputusan" name="keputusan">
                                                                    <option value="">Pilih Keputusan</option>
                                                                    <option value="Lulus" {{Request::get('status') == 'Lulus' ? 'selected':'' }} >Lulus</option>
                                                                    <option value="Tidak Lulus" {{Request::get('status') == 'Tidak Lulus' ? 'selected':'' }} >Tidak Lulus</option>
                                                                </select>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label for="message-text" class="col-form-label">Catatan:</label>
                                                                <textarea class="form-control" id="catatan" name="catatan"></textarea>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                                <button type="submit" class="btn btn-primary btn-round float-end">Hantar</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <br><br>
                                        </form>
                                    </div>
                                </div>

                                {{-- BKOKU KK --}}
                                <div class="tab-pane fade" id="bkokuKK" role="tabpanel" aria-labelledby="bkokuKK-tab">
                                    <div class="body p-0 mx-0">
                                        <form action="{{ route('bulk.approval') }}" method="POST">
                                            {{csrf_field()}}
                                            <div class="table-responsive px-0"><table id="sortTable3" class="table" style="margin-top: 0 !important;">
                                                <thead>
                                                    <tr>
                                                        <th class="text-center" data-lajur="lain"><input type="checkbox" name="select-all" id="select-all" onclick="toggle(this);" /></th>
                                                        <th class="text-center" data-lajur="id"><b>ID Permohonan</b></th>
                                                        <th class="text-center" data-lajur="nama"><b>Nama</b></th>
                                                        <th class="text-center" data-lajur="ipt"><b>Institusi Pengajian</b></th>
                                                        <th class="text-center" data-lajur="peringkat"><b>Peringkat Pengajian</b></th>
                                                        <th class="text-center" data-lajur="kursus"><b>Nama Kursus</b></th>
                                                        <th class="text-center" data-lajur="lain"><b>ID Institusi</b></th>
                                                        <th class="text-center" data-lajur="tarikh"><b>Tarikh Mula Pengajian</b></th>
                                                        <th class="text-center" data-lajur="tarikh"><b>Tarikh Tamat Pengajian</b></th>
                                                    </tr>
                                                </thead>

                                                <tbody>
                                                    @php
                                                        $i=0;
                                                    @endphp
                                                    @php
                                                        require_once app_path('helpers.php'); // Replace with the actual path to your helper file
                                                    @endphp

                                                    @foreach ($kelulusan as $item)
                                                        @if ($item['program']=="BKOKU")
                                                            @php
                                                                $i++;
                                                                $nama_pemohon = $item->nama_pemohon;
                                                                $nama_kursus = $item->kursus_pertama;

                                                                $institusi_pengajian = $item->pengajian?->nama_institusi;
                                                                $id_institusi = $item->pengajian?->id_institusi;
                                                                $peringkat_pengajian = $item->pengajian?->peringkat;
                                                                $jenis_institusi = $item->pengajian?->jenis_institusi;
                                                                $tarikh_mula = $item->pengajian?->tarikh_mula;
                                                                $tarikh_tamat = $item->pengajian?->tarikh_tamat;

                                                                // nama pemohon
                                                                $pemohon = formatNamaPemohon($nama_pemohon);

                                                                //nama kursus
                                                                $text2 = ucwords(strtolower($nama_kursus));
                                                                $conjunctions = ['of', 'in', 'and'];
                                                                $words = explode(' ', $text2);
                                                                $result = [];
                                                                foreach ($words as $word) {
                                                                    if (in_array(Str::lower($word), $conjunctions)) {
                                                                        $result[] = Str::lower($word);
                                                                    } else {
                                                                        $result[] = $word;
                                                                    }
                                                                }
                                                                $kursus = implode(' ', $result);
                                                                $namakursus = transformBracketsToCapital($kursus);

                                                                //institusi pengajian
                                                                $text3 = ucwords(strtolower($institusi_pengajian));
                                                                $conjunctions = ['of', 'in', 'and'];
                                                                $words = explode(' ', $text3);
                                                                $result = [];
                                                                foreach ($words as $word) {
                                                                    if (in_array(Str::lower($word), $conjunctions)) {
                                                                        $result[] = Str::lower($word);
                                                                    } else {
                                                                        $result[] = $word;
                                                                    }
                                                                }
                                                                $institusi = implode(' ', $result);
                                                                $institusipengajian = transformBracketsToUppercase($institusi);
                                                            @endphp

                                                            @if ($jenis_institusi == "KK")
                                                                <tr>
                                                                    <td class="text-center"><input type="checkbox" name="selected_items[]" value="{{ $item->id }}" /></td>
                                                                    <td>
                                                                        <a href="{{ url('permohonan/sekretariat/kelulusan/'. $item['id']) }}"
                                                                           data-bs-toggle="modal" data-bs-target="#individualApproval"
                                                                           data-applicant="{{ $pemohon }}"
                                                                           data-submit-url="{{ url('permohonan/sekretariat/hantar/keputusan/'. $item['id']) }}">{{$item['no_rujukan_permohonan']}}</a>
                                                                    </td>
                                                                    <td>{{$pemohon}}</td>
                                                                    <td>{{$institusipengajian}}</td>
                                                                    <td>{{$peringkat_pengajian}}</td>
                                                                    <td>{{$namakursus}}</td>
                                                                    <td>{{$id_institusi}}</td>
                                                                    <td class="text-center">{{date('d/m/Y', strtotime($tarikh_mula))}}</td>
                                                                    <td class="text-center">{{date('d/m/Y', strtotime($tarikh_tamat))}}</td>
                                                                </tr>
                                                            @endif
                                                        @endif
                                                    @endforeach
                                                </tbody>
                                            </table></div>

                                            <!-- Button trigger modal -->
                                            <button type="button" class="btn btn-primary btn-round float-end mb-10" data-bs-toggle="modal" data-bs-target="#pengesahanModalBKOKUKK">
                                                Sahkan
                                            </button>

                                            {{-- Modal --}}
                                            <div class="modal fade" id="pengesahanModalBKOKUKK" tabindex="-1" aria-labelledby="pengesahanModalLabelBKOKUKK" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h1 class="modal-title fs-5" id="pengesahanModalLabelBKOKU1">Rekod Keputusan Permohonan</h1>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>

                                                        <div class="modal-body">
                                                            <div class="approval-count fw-semibold mb-3" style="color: #511780"></div>
                                                            <div class="mb-3">
                                                                <label for="recipient-name" class="col-form-label">No. Mesyuarat:</label>
                                                                <input type="text" class="form-control" id="noMesyuarat" name="noMesyuarat">
                                                            </div>
                                                            <div class="mb-3">
                                                                <label for="message-text" class="col-form-label">Tarikh Mesyuarat:</label>
                                                                <input type="date" class="form-control" id="tarikhMesyuarat" name="tarikhMesyuarat">
                                                            </div>
                                                            <div class="mb-3">
                                                                <label for="message-text" class="col-form-label">Keputusan Permohonan:</label>
                                                                <select onchange="select1()" class="form-control" id="keputusan" name="keputusan">
                                                                    <option value="">Pilih Keputusan</option>
                                                                    <option value="Lulus" {{Request::get('status') == 'Lulus' ? 'selected':'' }} >Lulus</option>
                                                                    <option value="Tidak Lulus" {{Request::get('status') == 'Tidak Lulus' ? 'selected':'' }} >Tidak Lulus</option>
                                                                </select>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label for="message-text" class="col-form-label">Catatan:</label>
                                                                <textarea class="form-control" id="catatan" name="catatan"></textarea>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                                <button type="submit" class="btn btn-primary btn-round float-end">Hantar</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <br><br>
                                        </form>
                                    </div>
                                </div>

                                {{-- BKOKU IPTS --}}
                                <div class="tab-pane fade" id="bkokuIPTS" role="tabpanel" aria-labelledby="bkokuIPTS-tab">
                                    <div class="body p-0 mx-0">
                                        <form action="{{ route('bulk.approval') }}" method="POST">
                                            {{csrf_field()}}
                                            <div class="table-responsive px-0"><table id="sortTable1" class="table" style="margin-top: 0 !important;">
                                                <thead>
                                                    <tr>
                                                        <th class="text-center" data-lajur="lain"><input type="checkbox" name="select-all" id="select-all" onclick="toggle(this);" /></th>
                                                        <th class="text-center" data-lajur="id"><b>ID Permohonan</b></th>
                                                        <th class="text-center" data-lajur="nama"><b>Nama</b></th>
                                                        <th class="text-center" data-lajur="ipt"><b>Institusi Pengajian</b></th>
                                                        <th class="text-center" data-lajur="peringkat"><b>Peringkat Pengajian</b></th>
                                                        <th class="text-center" data-lajur="kursus"><b>Nama Kursus</b></th>
                                                        <th class="text-center" data-lajur="lain"><b>ID Institusi</b></th>
                                                        <th class="text-center" data-lajur="tarikh"><b>Tarikh Mula Pengajian</b></th>
                                                        <th class="text-center" data-lajur="tarikh"><b>Tarikh Tamat Pengajian</b></th>
                                                    </tr>
                                                </thead>

                                                <tbody>
                                                    @php
                                                        $i=0;
                                                    @endphp
                                                    @php
                                                        require_once app_path('helpers.php'); // Replace with the actual path to your helper file
                                                    @endphp

                                                    @foreach ($kelulusan as $item)
                                                        @if ($item['program']=="BKOKU")
                                                            @php
                                                                $i++;
                                                                $nama_pemohon = $item->nama_pemohon;
                                                                $nama_kursus = $item->kursus_pertama;

                                                                $institusi_pengajian = $item->pengajian?->nama_institusi;
                                                                $id_institusi = $item->pengajian?->id_institusi;
                                                                $peringkat_pengajian = $item->pengajian?->peringkat;
                                                                $jenis_institusi = $item->pengajian?->jenis_institusi;
                                                                $tarikh_mula = $item->pengajian?->tarikh_mula;
                                                                $tarikh_tamat = $item->pengajian?->tarikh_tamat;

                                                                // nama pemohon
                                                                $pemohon = formatNamaPemohon($nama_pemohon);

                                                                //nama kursus
                                                                $text2 = ucwords(strtolower($nama_kursus));
                                                                $conjunctions = ['of', 'in', 'and'];
                                                                $words = explode(' ', $text2);
                                                                $result = [];
                                                                foreach ($words as $word) {
                                                                    if (in_array(Str::lower($word), $conjunctions)) {
                                                                        $result[] = Str::lower($word);
                                                                    } else {
                                                                        $result[] = $word;
                                                                    }
                                                                }
                                                                $kursus = implode(' ', $result);
                                                                $namakursus = transformBracketsToCapital($kursus);

                                                                //institusi pengajian
                                                                $text3 = ucwords(strtolower($institusi_pengajian));
                                                                $conjunctions = ['of', 'in', 'and'];
                                                                $words = explode(' ', $text3);
                                                                $result = [];
                                                                foreach ($words as $word) {
                                                                    if (in_array(Str::lower($word), $conjunctions)) {
                                                                        $result[] = Str::lower($word);
                                                                    } else {
                                                                        $result[] = $word;
                                                                    }
                                                                }
                                                                $institusi = implode(' ', $result);
                                                                $institusipengajian = transformBracketsToUppercase($institusi);
                                                            @endphp

                                                            @if ($jenis_institusi == "IPTS")
                                                                <tr>
                                                                    <td class="text-center"><input type="checkbox" name="selected_items[]" value="{{ $item->id }}" /></td>
                                                                    <td>
                                                                        <a href="{{ url('permohonan/sekretariat/kelulusan/'. $item['id']) }}"
                                                                           data-bs-toggle="modal" data-bs-target="#individualApproval"
                                                                           data-applicant="{{ $pemohon }}"
                                                                           data-submit-url="{{ url('permohonan/sekretariat/hantar/keputusan/'. $item['id']) }}">{{$item['no_rujukan_permohonan']}}</a>
                                                                    </td>
                                                                    <td>{{$pemohon}}</td>
                                                                    <td>{{$institusipengajian}}</td>
                                                                    <td>{{$peringkat_pengajian}}</td>
                                                                    <td>{{$namakursus}}</td>
                                                                    <td>{{$id_institusi}}</td>
                                                                    <td class="text-center">{{date('d/m/Y', strtotime($tarikh_mula))}}</td>
                                                                    <td class="text-center">{{date('d/m/Y', strtotime($tarikh_tamat))}}</td>
                                                                </tr>
                                                            @endif
                                                        @endif
                                                    @endforeach
                                                </tbody>
                                            </table></div>

                                            <!-- Button trigger modal -->
                                            <button type="button" class="btn btn-primary btn-round float-end mb-10" data-bs-toggle="modal" data-bs-target="#pengesahanModalBKOKUIPTS">
                                                Sahkan
                                            </button>

                                            {{-- Modal --}}
                                            <div class="modal fade" id="pengesahanModalBKOKUIPTS" tabindex="-1" aria-labelledby="pengesahanModalLabelBKOKUIPTS" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h1 class="modal-title fs-5" id="pengesahanModalLabelBKOKU1">Rekod Keputusan Permohonan</h1>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>

                                                        <div class="modal-body">
                                                            <div class="approval-count fw-semibold mb-3" style="color: #511780"></div>
                                                            <div class="mb-3">
                                                                <label for="recipient-name" class="col-form-label">Bil. Mesyuarat:</label>
                                                                <input type="text" class="form-control" id="noMesyuarat" name="noMesyuarat">
                                                            </div>
                                                            <div class="mb-3">
                                                                <label for="message-text" class="col-form-label">Tarikh Mesyuarat:</label>
                                                                <input type="date" class="form-control" id="tarikhMesyuarat" name="tarikhMesyuarat">
                                                            </div>
                                                            <div class="mb-3">
                                                                <label for="message-text" class="col-form-label">Keputusan Permohonan:</label>
                                                                <select onchange="select1()" class="form-control" id="keputusan" name="keputusan">
                                                                    <option value="">Pilih Keputusan</option>
                                                                    <option value="Lulus" {{Request::get('status') == 'Lulus' ? 'selected':'' }} >Lulus</option>
                                                                    <option value="Tidak Lulus" {{Request::get('status') == 'Tidak Lulus' ? 'selected':'' }} >Tidak Lulus</option>
                                                                </select>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label for="message-text" class="col-form-label">Catatan:</label>
                                                                <textarea class="form-control" id="catatan" name="catatan"></textarea>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                                <button type="submit" class="btn btn-primary btn-round float-end">Hantar</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <br><br>
                                        </form>
                                    </div>
                                </div>

                                {{-- PPK --}}
                                <div class="tab-pane fade " id="ppk" role="tabpanel" aria-labelledby="ppk-tab">
                                    <div class="body p-0 mx-0">
                                        <form action="{{ route('bulk.approval') }}" method="POST">
                                            {{csrf_field()}}
                                            <div class="table-responsive px-0"><table id="sortTable5" class="table" style="margin-top: 0 !important;">
                                                <thead>
                                                    <tr>
                                                        <th class="text-center" data-lajur="lain"><input type="checkbox" name="select-all" id="select-all" onclick="toggle(this);" /></th>
                                                        <th class="text-center" data-lajur="id"><b>ID Permohonan</b></th>
                                                        <th class="text-center" data-lajur="nama"><b>Nama</b></th>
                                                        <th class="text-center" data-lajur="ipt"><b>Institusi Pengajian</b></th>
                                                        <th class="text-center" data-lajur="peringkat"><b>Peringkat Pengajian</b></th>
                                                        <th class="text-center" data-lajur="kursus"><b>Nama Kursus</b></th>
                                                        <th class="text-center" data-lajur="lain"><b>ID Institusi</b></th>
                                                        <th class="text-center" data-lajur="tarikh"><b>Tarikh Mula Pengajian</b></th>
                                                        <th class="text-center" data-lajur="tarikh"><b>Tarikh Tamat Pengajian</b></th>
                                                    </tr>
                                                </thead>

                                                <tbody>
                                                    @php
                                                        $i=0;
                                                    @endphp
                                                    @php
                                                        require_once app_path('helpers.php');
                                                    @endphp

                                                    @foreach ($kelulusan as $item)
                                                        @if ($item['program']=="PPK")
                                                            @php
                                                                $i++;
                                                                $nama_pemohon = $item->nama_pemohon;
                                                                $nama_kursus = $item->kursus_pertama;

                                                                $institusi_pengajian = $item->pengajian?->nama_institusi;
                                                                $id_institusi = $item->pengajian?->id_institusi;
                                                                $peringkat_pengajian = $item->pengajian?->peringkat;
                                                                $tarikh_mula = $item->pengajian?->tarikh_mula;
                                                                $tarikh_tamat = $item->pengajian?->tarikh_tamat;

                                                                // nama pemohon
                                                                $pemohon = formatNamaPemohon($nama_pemohon);

                                                                //nama kursus
                                                                $text2 = ucwords(strtolower($nama_kursus));
                                                                $conjunctions = ['of', 'in', 'and'];
                                                                $words = explode(' ', $text2);
                                                                $result = [];
                                                                foreach ($words as $word) {
                                                                    if (in_array(Str::lower($word), $conjunctions)) {
                                                                        $result[] = Str::lower($word);
                                                                    } else {
                                                                        $result[] = $word;
                                                                    }
                                                                }
                                                                $kursus = implode(' ', $result);
                                                                $namakursus = transformBracketsToCapital($kursus);

                                                                //institusi pengajian
                                                                $text3 = ucwords(strtolower($institusi_pengajian));
                                                                $conjunctions = ['of', 'in', 'and'];
                                                                $words = explode(' ', $text3);
                                                                $result = [];
                                                                foreach ($words as $word) {
                                                                    if (in_array(Str::lower($word), $conjunctions)) {
                                                                        $result[] = Str::lower($word);
                                                                    } else {
                                                                        $result[] = $word;
                                                                    }
                                                                }
                                                                $institusi = implode(' ', $result);
                                                                $institusipengajian = transformBracketsToUppercase($institusi);
                                                            @endphp

                                                            <tr>
                                                                <td class="text-center"><input type="checkbox" name="selected_items[]" value="{{ $item->id }}" /></td>
                                                                <td>
                                                                    <a href="{{ url('permohonan/sekretariat/kelulusan/'. $item['id']) }}"
                                                                       data-bs-toggle="modal" data-bs-target="#individualApproval"
                                                                       data-applicant="{{ $pemohon }}"
                                                                       data-submit-url="{{ url('permohonan/sekretariat/hantar/keputusan/'. $item['id']) }}">{{$item['no_rujukan_permohonan']}}</a>
                                                                </td>
                                                                <td>{{$pemohon}}</td>
                                                                <td>{{$institusipengajian}}</td>
                                                                <td>{{$peringkat_pengajian}}</td>
                                                                    <td>{{$namakursus}}</td>
                                                                <td>{{$id_institusi}}</td>
                                                                <td class="text-center" >{{date('d/m/Y', strtotime($tarikh_mula))}}</td>
                                                                <td class="text-center" >{{date('d/m/Y', strtotime($tarikh_tamat))}}</td>
                                                            </tr>
                                                        @endif
                                                    @endforeach
                                                </tbody>
                                            </table></div>

                                            <!-- Button trigger modal -->
                                            <button type="button" class="btn btn-primary btn-round float-end mb-10" data-bs-toggle="modal" data-bs-target="#pengesahanModalPPK">
                                                Sahkan
                                            </button>

                                            {{-- Modal --}}
                                            <div class="modal fade" id="pengesahanModalPPK" tabindex="-1" aria-labelledby="pengesahanModalLabelPPK" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h1 class="modal-title fs-5" id="pengesahanModalLabelPPK">Rekod Keputusan Permohonan</h1>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>

                                                        <div class="modal-body">
                                                            <div class="approval-count fw-semibold mb-3" style="color: #511780"></div>
                                                            <div class="mb-3">
                                                                <label for="recipient-name" class="col-form-label">No. Mesyuarat:</label>
                                                                <input type="text" class="form-control" id="noMesyuarat" name="noMesyuarat">
                                                            </div>
                                                            <div class="mb-3">
                                                                <label for="message-text" class="col-form-label">Tarikh Mesyuarat:</label>
                                                                <input type="date" class="form-control" id="tarikhMesyuarat" name="tarikhMesyuarat">
                                                            </div>
                                                            <div class="mb-3">
                                                                <label for="message-text" class="col-form-label">Keputusan Permohonan:</label>
                                                                <select onchange="select1()" class="form-control" id="keputusan" name="keputusan">
                                                                    <option value="">Pilih Keputusan</option>
                                                                    <option value="Lulus" {{Request::get('status') == 'Lulus' ? 'selected':'' }} >Lulus</option>
                                                                    <option value="Tidak Lulus" {{Request::get('status') == 'Tidak Lulus' ? 'selected':'' }} >Tidak Lulus</option>
                                                                </select>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label for="message-text" class="col-form-label">Catatan:</label>
                                                                <textarea class="form-control" id="catatan" name="catatan"></textarea>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                                <button type="submit" class="btn btn-primary btn-round float-end">Hantar</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <br><br>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <div class="modal fade" id="individualApproval" tabindex="-1" aria-labelledby="individualTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-scrollable">
                <form class="modal-content" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h2 class="modal-title fs-5" id="individualTitle">Rekod Keputusan Permohonan</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="rounded p-4 mb-5 text-break" style="background: #f6f2fb">
                            <div class="fw-bold mb-1" id="individualName"></div>
                            ID Permohonan <strong id="individualReference" style="color: #511780"></strong>
                        </div>
                        <label class="form-label required" for="individualMeeting">Bil. Mesyuarat</label>
                        <input class="form-control mb-5" id="individualMeeting" name="noMesyuarat" required>
                        <label class="form-label required" for="individualDate">Tarikh Mesyuarat</label>
                        <input type="date" class="form-control mb-5" id="individualDate" name="tarikhMesyuarat" required>
                        <label class="form-label required" for="individualDecision">Keputusan Permohonan</label>
                        <select class="form-select mb-5" id="individualDecision" name="keputusan" required>
                            <option value="">Pilih Keputusan</option>
                            <option value="Lulus">Lulus</option>
                            <option value="Tidak Lulus">Tidak Lulus</option>
                        </select>
                        <label class="form-label" for="individualNote">Catatan</label>
                        <textarea class="form-control" id="individualNote" name="catatan[]" rows="2"></textarea>
                        <div id="extraNotes"></div>
                        <button type="button" class="btn btn-link btn-sm" id="addNote">+ Tambah catatan</button>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Hantar</button>
                    </div>
                </form>
            </div>
        </div>

        <template id="extraNote">
            <div class="d-flex gap-2 mt-3 align-items-center">
                <textarea class="form-control" name="catatan[]" rows="2" aria-label="Catatan tambahan" required></textarea>
                <button type="button" class="btn btn-light-danger btn-sm">Buang</button>
            </div>
        </template>

        <script>
            (() => {
                const modal = document.getElementById('individualApproval');
                const form = modal.querySelector('form');
                const notes = document.getElementById('extraNotes');

                function includeTab(event) {
                    event.formData.set('tab_kelulusan', document.querySelector('#myTab .active').getAttribute('aria-controls'));
                }
                form.addEventListener('formdata', includeTab);

                modal.addEventListener('show.bs.modal', event => {
                    const link = event.relatedTarget;
                    if (!link?.dataset.submitUrl) {
                        event.preventDefault();
                        return;
                    }
                    notes.replaceChildren();
                    form.reset();
                    form.action = link.dataset.submitUrl;
                    document.getElementById('individualName').textContent = link.dataset.applicant;
                    document.getElementById('individualReference').textContent = link.textContent.trim();
                });

                document.getElementById('addNote').addEventListener('click', () => {
                    const row = document.getElementById('extraNote').content.firstElementChild.cloneNode(true);
                    row.querySelector('button').addEventListener('click', () => row.remove());
                    notes.append(row);
                    row.querySelector('textarea').focus();
                });

                document.querySelectorAll('.modal[id^="pengesahanModal"]').forEach(dialog => {
                    const group = dialog.closest('form');
                    group.addEventListener('formdata', includeTab);
                    dialog.addEventListener('show.bs.modal', () => {
                        const count = group.querySelectorAll('input[name="selected_items[]"]:checked').length;
                        dialog.querySelector('.approval-count').textContent = count + ' permohonan dipilih';
                        dialog.querySelector('button[type="submit"]').disabled = count === 0;
                    });
                });
            })();
        </script>

        {{-- check all checkboxes at once for bulk approval "kelulusan" --}}
        <script>
            function toggle(source) {
                var checkboxes = source.closest('table').querySelectorAll('input[name="selected_items[]"]');
                for (var i = 0; i < checkboxes.length; i++) {
                    checkboxes[i].checked = source.checked;
                }
            }

            document.addEventListener('DOMContentLoaded', function() {
			    $('.js-example-basic-single').select2({ width: '100%', minimumResultsForSearch: 0 });
			});
        </script>


        <script>
            // Initialize JavaScript variables with data from Blade
                var bkokuIPTSList = @json($institusiPengajianIPTS->values());
                var bkokuPOLIList = @json($institusiPengajianPOLI->values());
                var bkokuKKList = @json($institusiPengajianKK->values());
                var bkokuUAList = @json($institusiPengajianUA->values());
                var ppkList = @json($institusiPengajianPPK->values());
                var keseluruhanList = @json($institusiPengajianALL->values());

            document.addEventListener('DOMContentLoaded', function() {
                $('.export-container[data-program-code="UA"]').hide();
                $('.export-container[data-program-code="POLI"]').hide();
                $('.export-container[data-program-code="KK"]').hide();
                $('.export-container[data-program-code="IPTS"]').hide();
                $('.export-container[data-program-code="PPK"]').hide();
                $('.export-container[data-program-code="ALL"]').show();
                $('.none-container').show(); // Hide export elements

                // Add an event listener for tab clicks
                $('#myTab .nav-link').on('shown.bs.tab', function() {
                    // Get the ID of the active tab
                    var activeTabId = $(this).attr('id');


                    updateExportContainers(activeTabId);
                    initKelulusan();

                    // Update the institution dropdown based on the active tab
                    switch (activeTabId) {
                        case 'keseluruhan-tab':
                            updateInstitusiDropdown(keseluruhanList);
                            break;
                        case 'bkokuIPTS-tab':
                            updateInstitusiDropdown(bkokuIPTSList);
                            break;
                        case 'bkokuPOLI-tab':
                            updateInstitusiDropdown(bkokuPOLIList);
                            break;
                        case 'bkokuKK-tab':
                            updateInstitusiDropdown(bkokuKKList);
                            break;
                        case 'bkokuUA-tab':
                            updateInstitusiDropdown(bkokuUAList);
                            break;
                        case 'ppk-tab':
                            updateInstitusiDropdown(ppkList);
                            break;
                    }
                });

                const previousTab = document.getElementById(@json(session('kelulusan_tab') ?? 'keseluruhan') + '-tab');
                if (previousTab && !previousTab.classList.contains('active')) {
                    bootstrap.Tab.getOrCreateInstance(previousTab).show();
                } else {
                    updateInstitusiDropdown(keseluruhanList);
                    initKelulusan();
                }

                function updateExportContainers(activeTabId) {
                    // Hide all export containers initially
                    $('.export-container').hide();

                    // Show the export container based on the active tab
                    var programCode = getProgramCode(activeTabId);
                    $('.export-container[data-program-code="' + programCode + '"]').show();
                }

                function getProgramCode(activeTabId) {
                    switch (activeTabId) {
                        case 'keseluruhan-tab':
                            return 'ALL';
                        case 'bkokuIPTS-tab':
                            return 'IPTS';
                        case 'bkokuPOLI-tab':
                            return 'POLI';
                        case 'bkokuKK-tab':
                            return 'KK';
                        case 'bkokuUA-tab':
                            return 'UA';
                        case 'ppk-tab':
                            return 'PPK';
                        default:
                            return '';
                    }
                }


                // Function to update the institution dropdown
                function updateInstitusiDropdown(institusiList) {
                    SenaraiSekretariat.institusi(institusiList, true);
                }
            });
        </script>

        <script>
            function initKelulusan() {
                const selector = $('#myTab .active').attr('data-bs-target');
                const el = document.querySelector(selector + ' table[id^="sortTable"]');
                if (!el) return;
                const column = el.id === 'sortTable6' ? 7 : 6;
                if ($.fn.dataTable.isDataTable(el)) {
                    $(el).DataTable().search('').columns().search('').draw();
                    return;
                }
                SenaraiSekretariat.jadual(el, {
                    order: [],
                    language: { url: '/assets/lang/Malay.json' },
                    columnDefs: [
                        { orderable: false, targets: [0] },
                        { targets: [column], visible: false }
                    ]
                });
            }


            function applyFilter() {
                const el = document.querySelector('#myTabContent .tab-pane.active table[id^="sortTable"]');
                if (!el || !$.fn.dataTable.isDataTable(el)) return;
                const code = $('#institusiDropdown').val() || '';
                $(el).DataTable().column(el.id === 'sortTable6' ? 7 : 6).search(code).draw();
                document.querySelectorAll('.export-container a[id^="export"]').forEach(link => {
                    const url = new URL(link.href);
                    url.searchParams.set('institusi', code);
                    link.href = url.href;
                });
            }
        </script>
    </body>
</x-default-layout>
