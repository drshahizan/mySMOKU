<x-default-layout>
    <head>
        <title>Sekretariat BKOKU KPT</title>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge, chrome=1">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">

        <!-- MAIN CSS -->
        <link rel="stylesheet" href="/assets/css/saringan.css">
        @include('permohonan.penyelaras_bkoku._paparan')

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
            <div class="row clearfix">
                <div class="col-lg-12">
                    <div class="card bkoku-list">
                        <div class="header">
                            <h2><i class="fas fa-history" aria-hidden="true"></i>Sejarah Permohonan<small>Klik ID permohonan untuk melihat sejarah. Klik Layak atau Dibayar untuk memuat turun surat tawaran.</small></h2>
                        </div>
                        <div class="tab-content" id="myTabContent">
                            <div class="body">
                                <div class="table-responsive">
                                    <table id="sortTable2" class="table details table-striped table-hover dataTable js-exportable">
                                        <thead>
                                        <tr>
                                            <th style="width: 12%">ID Permohonan</th>
                                            <th style="width: 20%">Nama</th>
                                            <th style="width: 17%">Nama Institusi</th>
                                            <th style="width: 8%">Peringkat Pengajian</th>
                                            <th style="width: 17%">Nama Kursus</th>
                                            <th style="width: 9%" class="text-center">Tarikh Permohonan</th>
                                            <th style="width: 10%" class="text-center">Status Terkini</th>
                                            <th style="width: 7%" class="text-center">Tindakan</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        
                                        @foreach ($permohonan as $item)
                                            @if ($item['program']=="BKOKU")
                                                @php
                                                    
                                                    $nama_pemohon = $item->nama_pemohon;
                                                    $status = $statusList->get($item->status);
                                                    if ($item['status']==3){
                                                        $status='Sedang Disaring';
                                                    }
                                                    $text = ucwords(strtolower($nama_pemohon)); // Assuming you're sending the text as a POST parameter
                                                    $conjunctions = ['bin', 'binti'];
                                                    $words = explode(' ', $text);
                                                    $result = [];
                                                    foreach ($words as $word) {
                                                        if (in_array(Str::lower($word), $conjunctions)) {
                                                            $result[] = Str::lower($word);
                                                        } else {
                                                            $result[] = $word;
                                                        }
                                                    }
                                                    $pemohon = implode(' ', $result);


                                                    $item['tarikh_hantar'] = new DateTime($item['tarikh_hantar']);
                                                    $formattedDate = $item['tarikh_hantar']->format('d/m/Y');
                                                @endphp
                                                <tr>
                                                    <td>
                                                        <a href="{{ route('bkoku.rekod.permohonan', $item['id']) }}" title="">{{$item['no_rujukan_permohonan']}}</a>
                                                    </td>
                                                    <td>{{$pemohon}}</td>
                                                    <td>{{ $item->akademik_nama_institusi ?? '-' }}</td>
                                                    <td>{{ $item->akademik_peringkat ?? '-' }}</td>
                                                    <td>{{ $item->akademik_nama_kursus ?? '-' }}</td>
                                                    <td class="text-center">{{$formattedDate}}</td>
                                                    @if ($item['status']=='1')
                                                        <td class="text-center"><span class="status-pill status-deraf">{{ucwords(strtolower($status))}}</span></td>
                                                    @elseif ($item['status']=='2')
                                                        <td class="text-center"><span class="status-pill status-baharu">{{ucwords(strtolower($status))}}</span></td>
                                                    @elseif ($item['status']=='3')
                                                        <td class="text-center"><span class="status-pill status-sedang-disaring">{{ucwords(strtolower($status))}}</span></td>
                                                    @elseif ($item['status']=='4')
                                                        <td class="text-center"><span class="status-pill status-disokong">{{ucwords(strtolower($status))}}</span></td>
                                                    @elseif ($item['status']=='5')
                                                    <td class="text-center">
                                                        <button class="status-pill status-dikembalikan status-pill-button" data-bs-toggle="modal" data-bs-target="#dikembalikan{{$item['id']}}">
                                                            <span data-bs-toggle="tooltip" data-bs-trigger="hover" title="Papar sebab dikembalikan">{{ucwords(strtolower($status))}}</span>
                                                        </button>
                                                    </td>

                                                    @push('bkokuModals')
                                                    <div class="modal fade" id="dikembalikan{{$item['id']}}" tabindex="-1" aria-hidden="true">
                                                        <div class="modal-dialog">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h1 class="modal-title fs-5" id="pengesahanModalLabelBKOKU2">Permohonan anda tidak lengkap disebabkan oleh perkara berikut:</h1>
                                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                </div>

                                                                <div class="modal-body">
                                                                    @php($catatan = $catatanPermohonan->get($item->id))
                                                                    <ol>
                                                                        @foreach ([$catatan?->catatan_profil_diri, $catatan?->catatan_akademik, $catatan?->catatan_salinan_dokumen] as $notes)
                                                                            @foreach (array_filter(array_map('trim', explode(',', $notes ?? ''))) as $note)
                                                                                <li>{{ $note }}</li>
                                                                            @endforeach
                                                                        @endforeach
                                                                    </ol>

                                                                    <div class="modal-footer">
                                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Ok</button>
                                                                    </div>
                                                                </div>
                                                            </div> 
                                                        </div>
                                                    </div> 
                                                    @endpush

                                                    @elseif ($item['status']=='6')
                                                        <td class="text-center">
                                                            <a href="{{ route('generate-pdf', ['permohonanId' => $item['id']]) }}" class="status-pill status-layak status-pill-link">
                                                                <i class="fa fa-download fa-sm custom-white-icon" style="color: white !important;"></i> Layak
                                                            </a>
                                                        </td>
                                                    @elseif ($item['status']=='7')
                                                        <td class="text-center"><span class="status-pill status-tidak-layak">{{ucwords(strtolower($status))}}</span></td>
                                                    @elseif ($item['status']=='8')
                                                        <td class="text-center">
                                                            <a href="{{ route('generate-pdf', ['permohonanId' => $item['id']]) }}" class="status-pill status-dibayar status-pill-link">
                                                                <i class="fa fa-download fa-sm custom-white-icon" style="color: white !important;"></i> Dibayar
                                                            </a>
                                                        </td>
                                                    @elseif ($item['status']=='9')
                                                        <td class="text-center"><span class="status-pill status-batal">{{ucwords(strtolower($status))}}</span></td>
                                                    @elseif ($item['status']=='10')
                                                        <td class="text-center"><span class="status-pill status-berhenti">{{ucwords(strtolower($status))}}</span></td>
                                                    @else
                                                        <td class="text-center">-</td>
                                                    @endif

                                                        
                                                    @if ($item['status']=='1')
                                                        <td class="text-center">
                                                            <a href="{{ route('penyelaras.permohonan.baharu', $item['smoku_id']) }}" onclick="return confirm('Adakah anda pasti ingin kemaskini permohonan ini?')">
                                                                <span data-bs-toggle="tooltip" data-bs-trigger="hover" title="Kemaskini Permohonan">
                                                                    <i class="fa-solid fa-pen-to-square" style="color: #000000;"></i>
                                                                </span>
                                                            </a>
                                                            <a href="{{ route('bkoku.permohonan.delete', ['id' => $item['smoku_id']]) }}" onclick="return confirm('Adakah anda pasti ingin padam permohonan ini?')">
                                                                <span data-bs-toggle="tooltip" data-bs-trigger="hover" title="Padam Permohonan">
                                                                    <i class="fa fa-trash fa-sm custom-white-icon"></i>
                                                                </span>
                                                            </a>
                                                        </td>
                                                    {{-- @elseif ($item['status']=='2')
                                                        <td class="text-center">
                                                            <a href="{{ route('bkoku.permohonan.batal', ['id' => $item['smoku_id']]) }}" onclick="return confirm('Adakah anda pasti ingin membatalkan permohonan ini?')">
                                                                <span data-bs-toggle="tooltip" data-bs-trigger="hover" title="Batal Permohonan">
                                                                    <i class="fa fa-times-circle fa-sm custom-white-icon" style="color: red"></i>
                                                                </span>
                                                            </a>
                                                        </td> --}}
                                                    @elseif ($item['status']=='5')
                                                        <td class="text-center">
                                                            <a href="{{ route('penyelaras.permohonan.baharu', $item['smoku_id']) }}" onclick="return confirm('Adakah anda pasti ingin kemaskini permohonan ini?')">
                                                                <span data-bs-toggle="tooltip" data-bs-trigger="hover" title="Kemaskini Permohonan">
                                                                    <i class="fa-solid fa-pen-to-square" style="color: #000000;"></i>
                                                                </span>
                                                            </a>
                                                        </td>         
                                                    @elseif ($permohonan_latest->status=='9')
                                                        <td class="text-center">
                                                            <a href="{{ route('penyelaras.permohonan.baharu', ['id' => $item['smoku_id']]) }}" onclick="return confirm('Adakah anda pasti ingin hantar permohonan ini?')">
                                                                <span data-bs-toggle="tooltip" data-bs-trigger="hover" title="Hantar Semula Permohonan">
                                                                    <i class="fa-solid fa-pen-to-square" style="color: #000000;"></i>
                                                                </span>
                                                            </a>
                                                        </td>
                                                    @else
                                                        <td class="text-center"></td> 
                                                    @endif
                                                </tr>  
                                            @endif
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>

    <script>
        // Check if there is a flash message
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berjaya!',
                text: ' {!! session('success') !!}',
                confirmButtonText: 'OK'
            });
        @endif

        @if(session('failed'))
            Swal.fire({
                icon: 'error',
                title: 'Tidak Berjaya!',
                text: ' {!! session('failed') !!}',
                confirmButtonText: 'OK'
            });
        @endif
    </script>


    </body>
@stack('bkokuModals')
</x-default-layout>
