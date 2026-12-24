<x-default-layout>
    <head>
        <title>Sejarah Tuntutan | SisPO</title>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge, chrome=1">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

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
    .claim-history {
        margin-top: 1.5rem;
        padding: clamp(1rem, 2vw, 2rem);
        background: white;
        border: 1px solid #e7e3ee;
        border-radius: 14px;
        box-shadow: 0 4px 16px rgba(56, 19, 86, .05);
    }
    .claim-history .payment-notice {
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
    .claim-history .notice-copy { flex: 1 1 24rem; }
    .claim-history .statement-link {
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
    .claim-history .statement-link:hover { background: #ede3f9; }
    .claim-history .table-responsive { border-radius: 9px; }
    .claim-history #sortTable2 { width: 100% !important; margin: 0 !important; }
    .claim-history #sortTable2 th,
    .claim-history #sortTable2 td {
        padding: 1rem .8rem;
        vertical-align: middle;
        border-color: #e7e3ee;
    }
    .claim-history #sortTable2 th {
        background-color: #461574;
        color: white;
        padding-right: 1.65rem;
        min-width: 7rem;
    }
    .claim-history .amount { white-space: nowrap; font-variant-numeric: tabular-nums; }
    .claim-history .status-pill {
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
    .claim-history .status-info { background-color: #7239ea; }
    .claim-history .status-baharu { background-color: #1f73e8; }
    .claim-history .status-saringan { background-color: #ea4fb5; }
    .claim-history .status-disokong { background-color: #ffc107; }
    .claim-history .status-dikembalikan { background-color: #e65f4f; }
    .claim-history .status-layak { background-color: #50cd89; }
    .claim-history .status-tidak-layak { background-color: #f1416c; }
    .claim-history .status-dibayar { background-color: #12a8b3; }
    .claim-history .status-batal { background-color: #6c757d; }
    .claim-history .status-pill[role="button"] { cursor: pointer; }
    .claim-history .dataTables_wrapper > .row { align-items: center; row-gap: .75rem; }
    .claim-history .dataTables_wrapper > .row:first-child { margin-bottom: 1rem; }
    .claim-history .dataTables_wrapper > .row:last-child { margin-top: 1rem; }
    .claim-history .page-item.active .page-link { background: #511c80; color: white; }
    @media (max-width: 576px) {
        .claim-history .statement-link { width: 100%; justify-content: center; }
        .claim-history .dataTables_filter input { max-width: 52vw; }
    }
    .claim-history #sortTable2 td > a {
        display: inline-grid;
        place-items: center;
        width: 2.4rem;
        height: 2.4rem;
        border-radius: 8px;
        background: #f6f2fb;
    }
    .claim-history #sortTable2 td > a:hover { background: #ede3f9; }
    .claim-history #sortTable2 td > a i { color: #501780; }
    .claim-history #sortTable2 td > a .fa-trash { color: #b12345; }
</style>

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
<section class="claim-history" aria-labelledby="history-title">
    <h2 id="history-title" class="fs-2 fw-bold mb-0">Sejarah Tuntutan</h2>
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
            <th><b>ID Tuntutan</b></th>
            <th class="text-center"><b>Tarikh Tuntutan</b></th>
            <th class="text-center"><b>Tahun Pengajian</b></th>
            <th class="text-center"><b>Sesi</b></th>
            <th class="text-center"><b>Peringkat Pengajian</b></th>
            <th class="text-center"><b>Amaun Yuran Dibayar</b></th>
            <th class="text-center"><b>Amaun Wang Saku Dibayar</b></th>
            <th class="text-center"><b>Tarikh Dibayar</b></th>
            <th class="text-center"><b>Status Terkini</b></th>
            @if ($institusi->jenis_institusi == 'IPTS')
            <th class="text-center"><b>Tindakan</b></th>
            @endif
        </tr>
        </thead>
        <tbody>
            @foreach ($tuntutan as $item)

                @php
                    $status = DB::table('bk_status')->where('kod_status', $item['status'])->value('status');

                    $no_rujukan_tuntutan = $item['no_rujukan_tuntutan'];

                    // Extract peringkat pengajian value using regular expression
                    preg_match('/\/(\d+)\//', $no_rujukan_tuntutan, $matches);

                    // $matches[1] will contain the extracted peringkat pengajian value
                    $peringkat_pengajian = isset($matches[1]) ? $matches[1] : null;
                    $peringkat = DB::table('bk_peringkat_pengajian')->where('kod_peringkat', $peringkat_pengajian)->value('peringkat');

                    $saringan = DB::table('tuntutan_saringan')
                        ->where('tuntutan_id', $item['id'])
                        ->where('status', $item['status'])
                        ->orderBy('id', 'desc')
                        ->value('catatan');

                @endphp

                <tr>
                    <td>{{$item['no_rujukan_tuntutan']}}</td>
                    <td class="text-center">{{ $item['tarikh_hantar'] ? \Carbon\Carbon::parse($item['tarikh_hantar'])->format('d/m/Y') : '-' }}</td>
                    <td class="text-center">{{ $item['sesi'] ?? '-' }}</td>
                    <td class="text-center">{{ $item['semester'] ?? '-' }}</td>
                    <td class="text-center">{{strtolower((string) $peringkat) === 'phd' ? 'PhD' : ucwords(strtolower((string) $peringkat))}}</td>
                    <td class="text-center amount" data-order="{{ $item['yuran_dibayar'] ?? 0 }}">
                        {{ !empty($item['yuran_dibayar']) ? 'RM '.number_format((float) $item['yuran_dibayar'], 2) : '-' }}
                    </td>
                    <td class="text-center amount" data-order="{{ $item['wang_saku_dibayar'] ?? 0 }}">
                        {{ !empty($item['wang_saku_dibayar']) ? 'RM '.number_format((float) $item['wang_saku_dibayar'], 2) : '-' }}
                    </td>
                    <td class="text-center">{{ $item['tarikh_transaksi'] ? \Carbon\Carbon::parse($item['tarikh_transaksi'])->format('d/m/Y') : '-' }}</td>

                    @if ($item['status']=='1')
                        <td class="text-center"><span class="status-pill status-info">{{ucwords(strtolower($status))}}</span></td>
                    @elseif ($item['status']=='2')
                        <td class="text-center"><span class="status-pill status-baharu">{{ucwords(strtolower($status))}}</span></td>
                    @elseif ($item['status']=='3')
                        <td class="text-center"><span class="status-pill status-saringan">{{ucwords(strtolower($status))}}</span></td>
                    @elseif ($item['status']=='4')
                        <td class="text-center"><span class="status-pill status-disokong">{{ucwords(strtolower($status))}}</span></td>
                    @elseif ($item['status']=='5')
                        <td class="text-center">
                            <span class="status-pill status-dikembalikan" role="button" tabindex="0" onkeydown="if (event.key === 'Enter' || event.key === ' ') { event.preventDefault(); this.click(); }" data-bs-toggle="modal" data-bs-target="#saringanModal{{ $item['id'] }}">{{ ucwords(strtolower($status)) }}</span>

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
                    @endif

                    @if ($institusi->jenis_institusi == 'IPTS')
                        @if ($item['status']=='1')
                        <td class="text-center">
                            <a aria-label="Kemas kini tuntutan" href="{{ route('tuntutan.baharu', ['tuntutan_id' => $item['id']]) }}" onclick="return confirm('Adakah anda pasti ingin kemaskini tuntutan ini?')">
                                <span data-bs-toggle="tooltip" data-bs-trigger="hover" title="Kemaskini Tuntutan">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </span>
                            </a>
                            <a aria-label="Padam tuntutan" href="{{ route('tuntutan.delete', ['id' => $item['smoku_id']]) }}" onclick="return confirm('Adakah anda pasti ingin padam tuntutan ini?')">
                                <span data-bs-toggle="tooltip" data-bs-trigger="hover" title="Padam Tuntutan">
                                    <i class="fa fa-trash fa-sm custom-white-icon"></i>
                                </span>
                            </a>
                        </td>
                        {{-- @elseif ($item['status']=='2')
                        <td class="text-center">
                            <a href="{{ route('tuntutan.batal', ['id' => $item['smoku_id']]) }}" onclick="return confirm('Adakah anda pasti ingin membatalkan tuntutan ini?')">
                                <span data-bs-toggle="tooltip" data-bs-trigger="hover" title="Batal Tuntutan">
                                    <i class="fa fa-times-circle fa-sm custom-white-icon" style="color: red"></i>
                                </span>
                            </a>
                        </td> --}}
                        @elseif ($item['status']=='5')
                        <td class="text-center">
                            <a aria-label="Kemas kini tuntutan" href="{{ route('tuntutan.baharu', ['tuntutan_id' => $item['id']]) }}" onclick="return confirm('Adakah anda pasti ingin kemaskini tuntutan ini?')">
                                <span data-bs-toggle="tooltip" data-bs-trigger="hover" title="Kemaskini Tuntutan">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </span>
                            </a>
                        </td>
                        @else
                        <td class="text-center"></td>
                        @endif
                    @endif
                </tr>
            @endforeach
        </tbody>
    </table>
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
