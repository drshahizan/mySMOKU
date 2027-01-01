<x-default-layout>
    <!--begin::Page title-->
    <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
        <!--begin::Title-->
        <h1 class="page-heading d-flex text-dark fw-bold fs-3 flex-column justify-content-center my-0">Pelajar</h1>
        <!--end::Title-->
        <!--begin::Breadcrumb-->
        <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
            <!--begin::Item-->
            <li class="breadcrumb-item text-dark" style="color:darkblue">Pelajar</li>
            <!--end::Item-->
            <!--begin::Item-->
            <li class="breadcrumb-item">
                <span class="bullet bg-gray-400 w-5px h-2px"></span>
            </li>
            <!--end::Item-->
            <!--begin::Item-->
            <li class="breadcrumb-item text-dark" style="color:darkblue">Surat Tawaran Pelajar</li>
            <!--end::Item-->
        </ul>
        <!--end::Breadcrumb-->
    </div>
    <!--end::Page title-->

    <style>
        .offer-list { border: 1px solid #e7e3ee; border-radius: 14px; }
        .offer-list header { border-bottom: 1px solid #e7e3ee; }
        .offer-list h2 i { color: #511780; }
        .offer-list .table-responsive { overflow-x: auto; }
        .offer-list #sortTable2 { width: 100%; min-width: 680px; border-collapse: separate; border-spacing: 0; }
        .offer-list #sortTable2 :is(th, td) { padding: 1rem; vertical-align: middle; border: 1px solid #e6e4ec; }
        .offer-list #sortTable2 th { background-color: #390064; font-weight: 600; color: white; padding-right: 2rem; }
        .offer-list th:first-child { border-top-left-radius: 10px; }
        .offer-list th:last-child { border-top-right-radius: 10px; }
        .offer-list .offer-download {
            display: inline-flex; align-items: center; justify-content: center; gap: .6rem;
            width: 10rem; padding: .65rem; border-radius: .6rem; font-weight: 600;
            background: #128151; color: white;
        }
        .offer-list .offer-paid { background: #087c84; }
        .offer-list .offer-download i { color: inherit; }
        .offer-list .offer-download:hover { filter: brightness(.9); }
        .offer-list .offer-download:focus-visible { outline: 3px solid #531984; outline-offset: 2px; }
        .offer-list .page-item.active .page-link { background: #511780; color: white; }
    </style>

    @php
        $levels = $permohonan->isEmpty() ? [] : DB::table('bk_peringkat_pengajian')->pluck('peringkat', 'kod_peringkat');
        $offers = [6 => 'Layak', 8 => 'Dibayar'];
    @endphp

    <section class="card offer-list mt-6" aria-labelledby="offer-title">
        <div class="card-body">
            <header class="pb-5 mb-5">
                <h2 id="offer-title" class="d-flex align-items-center gap-3 fs-3">
                    <i class="fas fa-file-alt fs-3" aria-hidden="true"></i> Surat Tawaran Pelajar
                </h2>
                <p class="text-gray-700 mb-0">Klik butang Layak atau Dibayar untuk memuat turun surat tawaran.</p>
            </header>
            <div class="table-responsive">
                <table id="sortTable2" class="table table-hover" aria-labelledby="offer-title">
                    <thead>
                        <tr>
                            <th scope="col">ID Permohonan</th>
                            <th scope="col" class="text-center">Tarikh Permohonan</th>
                            <th scope="col" class="text-center">Peringkat Pengajian</th>
                            <th scope="col" class="text-center">Surat Tawaran</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($permohonan as $item)
                            @php
                                $reference = $item['no_rujukan_permohonan'];
                                preg_match('/\/(\d+)\//', (string) $reference, $matches);
                                $level = $levels[$matches[1] ?? ''] ?? null;
                                $date = $item['tarikh_hantar'] ? new DateTime($item['tarikh_hantar']) : null;
                                $offer = $offers[$item['status']] ?? null;
                            @endphp
                            <tr>
                                <td class="fw-semibold">{{ $reference }}</td>
                                <td class="text-center" data-order="{{ $date?->getTimestamp() }}">{{ $date?->format('d/m/Y') ?? '?' }}</td>
                                <td class="text-center">{{ $level ? ucwords(strtolower($level)) : '?' }}</td>
                                <td class="text-center">
                                    @if ($offer)
                                        <a href="{{ route('surat.tawaran', ['permohonanId' => $item['id']]) }}"
                                           class="offer-download {{ $item['status'] == 8 ? 'offer-paid' : '' }}"
                                           aria-label="{{ $offer }} ? Muat turun surat tawaran {{ $reference }}">
                                            <i class="fas fa-download" aria-hidden="true"></i> {{ $offer }}
                                        </a>
                                    @else
                                        ?
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            $('#sortTable2').DataTable({
                order: [],
                autoWidth: false,
                columns: [{ width: '26%' }, { width: '23%' }, { width: '29%' }, { width: '22%' }],
                language: { url: '/assets/lang/Malay.json' }
            });
        });
    </script>
</x-default-layout>
