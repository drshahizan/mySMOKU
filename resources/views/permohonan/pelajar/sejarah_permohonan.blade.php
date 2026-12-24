<x-default-layout>
    <head>
        <title>Sekretariat BKOKU KPT</title>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge, chrome=1">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">

        <!-- MAIN CSS -->
        {{-- <link rel="stylesheet" href="/assets/css/saringan.css"> --}}
        <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.4/dist/jquery.slim.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
        <script src="https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.datatables.net/1.10.22/js/dataTables.bootstrap4.min.js"></script>
    </head>

<style>
    .application-history {
        margin-top: 1.5rem;
        padding: clamp(1rem, 2vw, 2rem);
        background: white;
        border: 1px solid #e7e3ee;
        border-radius: 14px;
        box-shadow: 0 4px 16px rgba(56, 19, 86, .05);
    }
    .application-history .payment-notice {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
        margin: 1.25rem 0;
        padding: 1.2rem;
        border-radius: 10px;
        background: #f6f2fb;
        color: #514361;
    }
    .application-history .notice-copy { flex: 1 1 24rem; }
    .application-history .statement-link {
        display: inline-flex;
        align-items: center;
        gap: .65rem;
        padding: .7rem 1rem;
        border: 1px solid #d6c5e8;
        border-radius: 8px;
        background: white;
        color: #501780;
        font-weight: 600;
    }
    .application-history .statement-link:hover { background: #ede3f9; }
    .application-history .table-responsive { border-radius: 9px; }
    .application-history #sortTable2 { width: 100% !important; margin: 0 !important; }
    .application-history #sortTable2 th,
    .application-history #sortTable2 td {
        padding: 1rem .8rem;
        vertical-align: middle;
        border-color: #e7e3ee;
    }
    .application-history #sortTable2 th {
        background-color: #461574;
        color: white;
        padding-right: 1.65rem;
        min-width: 7rem;
    }
    .application-history .amount { white-space: nowrap; font-variant-numeric: tabular-nums; }
    .application-history .status-pill {
        align-items: center;
        border-radius: 8px;
        color: #fff;
        display: inline-flex;
        font-weight: 700;
        justify-content: center;
        min-height: 34px;
        padding: 6px 12px;
        text-decoration: none;
        width: 156px;
    }
    .application-history .status-info { background-color: #7239ea; }
    .application-history .status-baharu { background-color: #1f73e8; }
    .application-history .status-saringan { background-color: #ea4fb5; }
    .application-history .status-disokong { background-color: #ffc107; }
    .application-history .status-dikembalikan { background-color: #e65f4f; }
    .application-history .status-layak { background-color: #50cd89; }
    .application-history .status-tidak-layak { background-color: #f1416c; }
    .application-history .status-dibayar { background-color: #12a8b3; }
    .application-history .status-batal { background-color: #6c757d; }
    .application-history .status-pill[role="button"] { cursor: pointer; }
    .application-history a.status-pill { gap: .5rem; }
    .application-history .dataTables_wrapper > .row { align-items: center; row-gap: .75rem; }
    .application-history .dataTables_wrapper > .row:first-child { margin-bottom: 1rem; }
    .application-history .dataTables_wrapper > .row:last-child { margin-top: 1rem; }
    .application-history .page-item.active .page-link { background: #511c80; color: white; }
    @media (max-width: 576px) {
        .application-history .statement-link { width: 100%; justify-content: center; }
        .application-history .dataTables_filter input { max-width: 52vw; }
    }
</style>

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
<section class="application-history" aria-labelledby="history-title">
    <h2 id="history-title" class="fs-2 fw-bold mb-0">Sejarah Permohonan</h2>
    <aside class="payment-notice" aria-labelledby="payment-heading">
        <div class="notice-copy">
            <h3 id="payment-heading" class="fs-6 fw-bold mb-1" style="color: #461574">
                <i class="fa fa-info-circle me-1" aria-hidden="true" style="color: inherit"></i>
                Makluman Sejarah Pembayaran
            </h3>
            <p class="mb-0">Untuk menyemak sejarah pembayaran bagi peringkat pengajian terdahulu, sila layari Sistem Semakan Penyata.</p>
        </div>
        <a class="statement-link" href="https://biasiswa.mohe.gov.my/ledger/home.php" target="_blank" rel="noopener noreferrer">
            Semak Penyata
            <i class="fa fa-external-link-alt" aria-hidden="true" style="color: inherit"></i>
            <span class="visually-hidden">(dibuka dalam tab baharu)</span>
        </a>
    </aside>
    <table id="sortTable2" aria-labelledby="history-title" class="table table-striped table-hover dataTable js-exportable">
                                            <thead>
                                            <tr>
                                                <th><b>ID Permohonan</b></th>
                                                <th class="text-center"><b>Tarikh Permohonan</b></th>
                                                <th class="text-center"><b>Peringkat Pengajian</b></th>
                                                @if (!$program || $program->program == 'BKOKU')
                                                <th class="text-center"><b>Amaun Yuran Dibayar</b></th>
                                                @endif
                                                <th class="text-center"><b>Amaun Wang Saku Dibayar</b></th>
                                                <th class="text-center"><b>Tarikh Dibayar</b></th>
                                                <th class="text-center"><b>Status Terkini</b></th>
                                                @if ($institusi->jenis_institusi == 'IPTS')
                                                <th class="text-center"><b>Tindakan</b></th>
                                                @endif
                                            </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($permohonan as $item)
                                                    @php
                                                        $status = DB::table('bk_status')->where('kod_status', $item['status'])->value('status');
                                                        $no_rujukan_permohonan = $item['no_rujukan_permohonan'];

                                                        // Extract peringkat pengajian value using regular expression
                                                        preg_match('/\/(\d+)\//', $no_rujukan_permohonan, $matches);

                                                        // $matches[1] will contain the extracted peringkat pengajian value
                                                        $peringkat_pengajian = isset($matches[1]) ? $matches[1] : null;
                                                        $peringkat = DB::table('bk_peringkat_pengajian')->where('kod_peringkat', $peringkat_pengajian)->value('peringkat');

                                                        $permohonan_latest = DB::table('permohonan')->orderBy('id', 'DESC')->first();

                                                        $item['tarikh_hantar'] = new DateTime($item['tarikh_hantar']);
								                        $formattedDate = $item['tarikh_hantar']->format('d/m/Y');

                                                        if ($item['tarikh_transaksi'] !== null) {
                                                            $item['tarikh_transaksi'] = new DateTime($item['tarikh_transaksi']);
                                                            $tarikh_transaksi = $item['tarikh_transaksi']->format('d/m/Y');
                                                        } else {
                                                            $tarikh_transaksi = 'Dalam Proses';
                                                        }
                                                    @endphp
                                                    
                                                    <tr>
                                                        <td>{{$item['no_rujukan_permohonan']}}</td>
                                                        <td class="text-center">{{$formattedDate}}</td>
                                                        <td class="text-center">{{ucwords(strtolower($peringkat))}}</td>
                                                        @if ($program->program == 'BKOKU')
                                                        <td class="text-center amount" data-order="{{ $item['yuran_dibayar'] ?? 0 }}">
                                                            {{ !empty($item['yuran_dibayar']) ? 'RM '.number_format((float) $item['yuran_dibayar'], 2) : '-' }}
                                                        </td>
                                                        @endif
                                                        <td class="text-center amount" data-order="{{ $item['wang_saku_dibayar'] ?? 0 }}">
                                                            {{ !empty($item['wang_saku_dibayar']) ? 'RM '.number_format((float) $item['wang_saku_dibayar'], 2) : '-' }}
                                                        </td>
                                                        <td class="text-center">{{$tarikh_transaksi}}</td>

                                                        @if ($item['status']=='1')
                                                            <td class="text-center"><span class="status-pill status-info">{{ucwords(strtolower($status))}}</span></td>
                                                        @elseif ($item['status']=='2')
                                                            <td class="text-center"><span class="status-pill status-baharu">{{ucwords(strtolower($status))}}</span></td>
                                                        @elseif ($item['status']=='3')
                                                            <td class="text-center"><span class="status-pill status-saringan">{{ucwords(strtolower($status))}}</span></td>
                                                        @elseif ($item['status']=='4')
                                                            <td class="text-center"><span class="status-pill status-disokong">{{ucwords(strtolower($status))}}</span></td>
                                                        @elseif ($item['status']=='5')
                                                            <td class="text-center"><span class="status-pill status-dikembalikan" role="button" tabindex="0" onkeydown="if (event.key === 'Enter' || event.key === ' ') { event.preventDefault(); this.click(); }" data-bs-toggle="modal" data-bs-target="#dikembalikan">
                                                                <span data-bs-toggle="tooltip" data-bs-trigger="hover" title="Papar sebab dikembalikan">
                                                                {{ucwords(strtolower($status))}}</span>
                                                            </span></td>
                                                        @elseif ($item['status']=='6')
                                                            <td class="text-center">
                                                                <a href="{{ route('generate-pdf', ['permohonanId' => $item['id']]) }}" class="status-pill status-layak">
                                                                    <i class="fa fa-download fa-sm custom-white-icon" style="color: white !important;"></i> Layak
                                                                </a>
                                                            </td>
                                                        @elseif ($item['status']=='7')
                                                            <td class="text-center"><span class="status-pill status-tidak-layak">{{ucwords(strtolower($status))}}</span></td>
                                                        @elseif ($item['status']=='8')
                                                        <td class="text-center">
                                                            <a href="{{ route('generate-pdf', ['permohonanId' => $item['id']]) }}" class="status-pill status-dibayar">
                                                                <i class="fa fa-download fa-sm custom-white-icon" style="color: white !important;"></i> Dibayar
                                                            </a>
                                                        </td>
                                                        @elseif ($item['status']=='9')
                                                            <td class="text-center"><span class="status-pill status-batal">{{ucwords(strtolower($status))}}</span></td>
                                                        @endif
                                                        
                                                        @if ($institusi->jenis_institusi == 'IPTS')
                                                            @if ($item['status']=='1')
                                                                <td class="text-center">
                                                                    <div>
                                                                        <a href="{{ route('permohonan') }}" class="btn btn-icon btn-active-light-primary w-10px h-30px me-3">
                                                                            <span data-bs-toggle="tooltip" data-bs-trigger="hover" title="Kemaskini Permohonan">
                                                                                <i class="ki-solid ki-pencil text-dark fs-2"></i>
                                                                            </span>
                                                                        </a>
                                                                        <a href="{{ route('permohonan.delete', ['id' => $item['smoku_id']]) }}" class="btn btn-icon btn-active-light-primary w-10px h-30px me-3" onclick="return confirm('Adakah anda pasti ingin padam permohonan ini?')">
                                                                            <span data-bs-toggle="tooltip" data-bs-trigger="hover" title="Padam Permohonan">
                                                                                <i class="fa fa-trash fa-sm custom-white-icon"></i>
                                                                            </span>
                                                                        </a>
                                                                    
                                                                    </div>
                                                                </td>
                                                            {{-- @elseif ($item['status']=='2')
                                                                <td class="text-center">
                                                                    <a href="{{ route('permohonan.batal', ['id' => $item['smoku_id']]) }}" onclick="return confirm('Adakah anda pasti ingin membatalkan permohonan ini?')">
                                                                        <span data-bs-toggle="tooltip" data-bs-trigger="hover" title="Batal Permohonan">
                                                                            <i class="fa fa-times-circle fa-sm custom-white-icon" style="color: red"></i>
                                                                        </span>
                                                                    </a>
                                                                </td> --}}
                                                            @elseif ($item['status']=='5')
                                                                <td class="text-center">
                                                                    <a href="{{ route('permohonan') }}" onclick="return confirm('Adakah anda pasti ingin kemaskini permohonan ini?')">
                                                                        <span data-bs-toggle="tooltip" data-bs-trigger="hover" title="Kemaskini Permohonan">
                                                                            <i class="fa-solid fa-pen-to-square" style="color: #000000;"></i>
                                                                        </span>
                                                                    </a>
                                                                </td>     
                                                            @elseif ($permohonan_latest->status=='9')
                                                                <td class="text-center">
                                                                    <a href="{{ route('permohonan') }}" onclick="return confirm('Adakah anda pasti ingin hantar permohonan ini?')">
                                                                        <span data-bs-toggle="tooltip" data-bs-trigger="hover" title="Hantar Semula Permohonan">
                                                                            <i class="fa-solid fa-pen-to-square" style="color: #000000;"></i>
                                                                        </span>
                                                                    </a>
                                                                </td>
                                                            @else
                                                            <td class="text-center"></td>                                                          
                                                            @endif
                                                        @endif    
                                                        {{--<td><a href="{{ route('delete',  $permohonan->nokp_pelajar) }}" class="btn btn-primary">Batal</a> </td>--}}
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>

                                        {{-- Modal --}}
                                        <div class="modal fade" id="dikembalikan" tabindex="-1" aria-labelledby="dikembalikan" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h1 class="modal-title fs-5" id="pengesahanModalLabelBKOKU2">Permohonan anda tidak lengkap disebabkan oleh perkara berikut:</h1>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>

                                                    <div class="modal-body">
                                                        @php
                                                            function generateOrderedList($str) {
                                                                $strArr = explode(",", $str);
                                                                for ($i = 0; $i < count($strArr) - 1; $i++) {
                                                                    echo "<li>" . $strArr[$i] . "</li>";
                                                                }
                                                            }
                                                        @endphp

                                                        <ol type="1">
                                                            @php generateOrderedList($catatan->catatan_profil_diri ?? ''); @endphp
                                                            @php generateOrderedList($catatan->catatan_akademik  ?? ''); @endphp
                                                            @php generateOrderedList($catatan->catatan_salinan_dokumen  ?? ''); @endphp
                                                        </ol>


                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Ok</button>
                                                        </div>
                                                    </div>
                                                </div> 
                                            </div>
                                        </div> 
</section>

<script>
    $('#sortTable2').DataTable({
        dom: '<"row"<"col-sm-6"l><"col-sm-6"f>><"table-responsive"t><"row"<"col-sm-5"i><"col-sm-7"p>>',
        ordering: true,
        order: [],
        language: {
            url: "/assets/lang/Malay.json"
        }
    });
</script>
</x-default-layout>
