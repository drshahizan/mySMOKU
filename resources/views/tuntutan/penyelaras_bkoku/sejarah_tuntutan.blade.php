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
                                <h2><i class="fas fa-history" aria-hidden="true"></i>Sejarah Tuntutan<small>Klik ID tuntutan untuk melihat rekod pelajar.</small></h2>
                            </div>

                            <div class="tab-content" id="myTabContent">
                                <div class="body">
                                    <div class="table-responsive">
                                        <table id="sortTable2" class="table details table-striped table-hover dataTable js-exportable">
                                            <thead>
                                                <tr>
                                                    <th style="width: 12%">ID Tuntutan</th>
                                                    <th style="width: 20%">Nama</th>
                                                    <th style="width: 17%">Nama Institusi</th>
                                                    <th style="width: 8%">Peringkat Pengajian</th>
                                                    <th style="width: 17%">Nama Kursus</th>
                                                    <th style="width: 9%" class="text-center">Tarikh Tuntutan</th>
                                                    <th style="width: 10%" class="text-center">Status Terkini</th>
                                                    <th style="width: 7%" class="text-center">Tindakan</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php
                                                    $i=0;
                                                @endphp
                                                @foreach ($tuntutan as $item)
                                                    @php
                                                        $i++;
                                                        $nama_pemohon = $item->nama_pemohon;
                                                        $status = $statusList->get($item->status);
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

                                                        $saringan = $catatanTuntutan->get($item->id);
                                                        $smokuModal = $pelajarModal->get($item->smoku_id);
                                                        $amaunModal = $akademikAktif->get($item->smoku_id)?->sumber_biaya == 1 ? $kadarB : $kadarBiasa;

                                                    @endphp
                                                        <tr>
                                                            <td>
                                                                <a href="{{ route('bkoku.rekod.tuntutan', $item['id']) }}" title="">{{$item['no_rujukan_tuntutan']}}</a>
                                                            </td>
                                                            <td>{{$pemohon}}</td>
                                                            <td>{{ $item->akademik_nama_institusi ?? '-' }}</td>
                                                            <td>{{ $item->akademik_peringkat ?? '-' }}</td>
                                                            <td>{{ $item->akademik_nama_kursus ?? '-' }}</td>
                                                            <td class="text-center">{{$item['created_at']->format('d/m/Y')}}</td>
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
                                                                    <!-- Button -->
                                                                    <button class="status-pill status-dikembalikan status-pill-button" data-bs-toggle="modal" data-bs-target="#saringanModal{{ $item['id'] }}">{{ ucwords(strtolower($status)) }}</button>

                                                                    <!-- Modal -->
                                                                    <div class="modal fade" id="saringanModal{{ $item['id'] }}" tabindex="-1" aria-hidden="true">
                                                                        <div class="modal-dialog modal-dialog-centered">
                                                                            <div class="modal-content p-3" style="border-radius: 12px;">
                                                                                <div class="modal-body text-center">
                                                                                    <p class="mb-3">
                                                                                        {{ $saringan ? ucwords(strtolower($saringan)) : '-' }}
                                                                                    </p>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                            @elseif ($item['status']=='6')
                                                                <td class="text-center"><span class="status-pill status-layak">{{ucwords(strtolower($status))}}</span></td>
                                                            @elseif ($item['status']=='7')
                                                                <td class="text-center"><span class="status-pill status-tidak-layak">{{ucwords(strtolower($status))}}</span></td>
                                                            @elseif ($item['status']=='8')
                                                                <td class="text-center"><span class="status-pill status-dibayar">{{ucwords(strtolower($status))}}</span></td>
                                                            @elseif ($item['status']=='9')
                                                                <td class="text-center"><span class="status-pill status-batal">{{ucwords(strtolower($status))}}</span></td>
                                                            @elseif ($item['status']=='10')
                                                                <td class="text-center"><span class="status-pill status-berhenti">{{ucwords(strtolower($status))}}</span></td>
                                                            @else
                                                                <td class="text-center">-</td>
                                                            @endif

                                                            @if ($item['status']=='1')
                                                                <td class="text-center">
                                                                    <a href="#"
                                                                        class="btn btn-icon btn-active-light-primary w-10px h-10px me-1"
                                                                        data-claim-template="claim-{{ $loop->index }}"
                                                                        title="Kemaskini Tuntutan">
                                                                        <span data-bs-toggle="tooltip" data-bs-trigger="hover" title="Kemaskini Tuntutan">
                                                                            <i class="fa-solid fa-money-check-dollar fs-2" style="color: #000000;"></i>
                                                                        </span>
                                                                    </a>
                                                                    <a href="{{ route('bkoku.tuntutan.delete', ['id' => $item['smoku_id']]) }}" onclick="return confirm('Adakah anda pasti ingin padam permohonan ini?')">
                                                                        <span data-bs-toggle="tooltip" data-bs-trigger="hover" title="Padam Permohonan">
                                                                            <i class="fa fa-trash fa-sm custom-white-icon"></i>
                                                                        </span>
                                                                    </a>
                                                                </td>
                                                                {{-- @elseif ($item['status']=='2')
                                                                <td class="text-center">
                                                                    <a href="{{ route('bkoku.tuntutan.batal', ['id' => $item['smoku_id']]) }}" onclick="return confirm('Adakah anda pasti ingin membatalkan permohonan ini?')">
                                                                        <span data-bs-toggle="tooltip" data-bs-trigger="hover" title="Batal Permohonan">
                                                                            <i class="fa fa-times-circle fa-sm custom-white-icon" style="color: red"></i>
                                                                        </span>
                                                                    </a>
                                                                </td> --}}
                                                                @elseif ($item['status']=='5')
                                                                <td class="text-center">
                                                                    <a href="#"
                                                                        class="btn btn-icon btn-active-light-primary w-10px h-10px me-1"
                                                                        data-claim-template="claim-{{ $loop->index }}"
                                                                        title="Kemaskini Tuntutan">
                                                                        <span data-bs-toggle="tooltip" data-bs-trigger="hover" title="Kemaskini Tuntutan">
                                                                            <i class="fa-solid fa-money-check-dollar fs-2" style="color: #000000;"></i>
                                                                        </span>
                                                                    </a>
                                                                </td>
                                                                @else
                                                                <td class="text-center"></td> 
                                                            @endif
                                                        </tr>
                                                        @if (in_array((int) $item['status'], [1, 5], true) && $smokuModal && $amaunModal)
                                @push('bkokuModals')
                                <template id="claim-{{ $loop->index }}">
                                                            @include('tuntutan.penyelaras_bkoku.modal_tuntutan', [
                                                                'layak' => $item,
                                                                'smoku' => $smokuModal,
                                                                'tuntutan' => $item,
                                                                'amaun' => $amaunModal,
                                                            ])
                                                            </template>
                                                            @endpush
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
    </body>
@stack('bkokuModals')
</x-default-layout>
