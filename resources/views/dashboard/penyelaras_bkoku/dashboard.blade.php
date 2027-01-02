<x-default-layout>
    <style>
        .bk-register { display:grid; gap:1.5rem; align-items:start; margin-top:1.5rem; }
        @media (min-width:1200px) {
            .bk-register { grid-template-columns:minmax(0,1fr) minmax(0,3fr); }
        }
        .bk-register .card { min-width:0; padding:clamp(1rem,1.6vw,2rem); border:1px solid #e8e2f1; border-radius:1rem; }
        .bk-register h2 { padding-bottom:1rem; margin-bottom:1.4rem; border-bottom:1px solid #e8e2f1; line-height:1.45; }
        .bk-register h2 i { color:#531b80; font-size:1.3rem; }
        .bk-register img { display:block; width:195px; max-width:90%; margin:1.7rem auto; }
        .bk-register form { max-width:30rem; margin:auto; width:100%; }
        #sortTable1 { width:100% !important; min-width:890px; table-layout:fixed; border-collapse:separate; border-spacing:0; }
        #sortTable1 :is(th,td) { padding:.85rem .65rem; vertical-align:middle; overflow-wrap:anywhere; }
        #sortTable1 th { background:#390064; color:white; font-weight:600; }
        #sortTable1 th:first-child { border-radius:.65rem 0 0 0; width:4%; }
        #sortTable1 th:nth-child(2) { width:14%; }
        #sortTable1 th:nth-child(3) { width:15%; }
        #sortTable1 th:nth-child(5) { width:18%; }
        #sortTable1 th:nth-child(6) { width:11rem; }
        #sortTable1 th:last-child { border-radius:0 .65rem 0 0; width:4rem; }
        #sortTable1 td { border-bottom:1px solid #e8e2f1; }
        #sortTable1 tbody tr:hover { background:#f8f6fc; }
        #sortTable1 .bk-status { display:block; width:100%; padding:.45rem .2rem; border:0; border-radius:2rem; color:white; font-weight:600; }
        #sortTable1 .bk-status:hover { filter:brightness(.92); }
        .bk-register .bk-delete { display:inline-grid; place-items:center; width:2.4rem; height:2.4rem; background:#fff0f2; border-radius:.6rem; }
        .bk-register .bk-delete i { color:#bc2546; }
        .bk-register .bk-delete:hover { background:#ffdce3; }
    </style>
    <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
        <!--begin::Title-->
        <h1 class="page-heading d-flex text-dark fw-bold fs-3 flex-column justify-content-center my-0">Utama</h1>
        <!--end::Title-->
        <!--begin::Breadcrumb-->
        <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
            <!--begin::Item-->
            <li class="breadcrumb-item text-muted">
                <a href="/" class="text-dark text-hover-primary" style="color:darkblue">Laman Utama</a>
            </li>
            <!--end::Item-->
            <!--begin::Item-->
            <li class="breadcrumb-item">
                <span class="bullet bg-gray-400 w-5px h-2px"></span>
            </li>
            <!--end::Item-->
            <!--begin::Item-->
            <li class="breadcrumb-item text-dark" style="color:darkblue">Paparan Pemuka</li>
            <!--end::Item-->
        </ul>
        <!--end::Breadcrumb-->
    </div>
    @php
        $formatNama = static fn ($nama) => $nama
            ? str_replace([' Bin ', ' Binti '], [' bin ', ' binti '], ucwords(strtolower($nama)))
            : '-';
        $ralat = str_replace('&lt;br&gt;', '<br>', e(session('failed')));
    @endphp
    <div class="bk-register">
        <section class="card">
            <h2 class="fs-4 text-center">Sistem Maklumat Orang Kurang Upaya (SMOKU)</h2>
            <form action="{{ route('penyelaras.dashboard') }}" method="post">
                @csrf
                <img alt="Jabatan Kebajikan Masyarakat" src="{{ image('logos/logo.png') }}">
                <label for="bk-kp" class="form-label">No. Kad Pengenalan</label>
                <input id="bk-kp" type="text" placeholder="12 digit tanpa sengkang" name="no_kp" maxlength="12"
                       autocomplete="off" inputmode="numeric" pattern="[0-9]*" oninput="this.value = this.value.replace(/[^0-9]/g, '')" class="form-control">
                <button type="submit" class="btn btn-primary w-100 mt-5"><i class="fas fa-user-plus me-1" aria-hidden="true"></i> Daftar</button>
            </form>
        </section>
        <section class="card">
            <h2 class="fs-3"><i class="fas fa-clipboard-list me-2" aria-hidden="true"></i> Pendaftaran Pelajar Baharu BKOKU</h2>
            <div class="table-responsive">
                <table id="sortTable1" class="table align-middle">
                    <thead>
                        <tr class="text-center">
                            <th>Bil.</th>
                            <th>No. Kad Pengenalan</th>
                            <th>No. Kad JKM</th>
                            <th class="text-start">Nama</th>
                            <th class="text-start">Penyelaras</th>
                            <th>Status</th>
                            <th><span class="visually-hidden">Tindakan</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($smoku as $pelajar)
                            @php
                                $status = (int) $pelajar->status;
                                [$label, $warna] = match ($status) {
                                    1 => ['Draf', '#7339ea'],
                                    5 => ['Dikembalikan', '#bd463c'],
                                    7 => ['Mohon Semula', '#ad5000'],
                                    9 => ['Batal', '#606874'],
                                    default => ['Belum Mohon', '#1769cf'],
                                };
                            @endphp
                            <tr class="text-center">
                                <td>{{ $loop->iteration }}.</td>
                                <td>{{ $pelajar->no_kp }}</td>
                                <td>{{ $pelajar->no_daftar_oku }}</td>
                                <td class="text-start">{{ $formatNama($pelajar->nama) }}</td>
                                <td class="text-start">{{ $formatNama($pelajar->penyelaras_nama) }}</td>
                                <td>
                                    @if ($permohonanDibuka || in_array($status, [1, 5], true))
                                        <a class="bk-status" style="background:{{ $warna }}" href="{{ route('penyelaras.permohonan.baharu', $pelajar->smoku_id) }}">{{ $label }}</a>
                                    @else
                                        <button type="button" class="bk-status" style="background:{{ $warna }}" @disabled($status === 9) onclick="showAlert()">{{ $label }}</button>
                                    @endif
                                </td>
                                <td>
                                    @if ($status < 2)
                                        @php($jenis = $status === 1 ? 'permohonan' : 'pendaftaran')
                                        <a class="bk-delete" title="Padam {{ $jenis }}" aria-label="Padam {{ $jenis }} {{ $pelajar->nama }}"
                                           href="{{ route($status === 1 ? 'bkoku.permohonan.delete' : 'pendaftaran.delete', ['id' => $pelajar->smoku_id]) }}"
                                           onclick="return confirm('Adakah anda pasti ingin padam {{ $jenis }} ini?')">
                                            <i class="fas fa-trash" aria-hidden="true"></i>
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    @push('scripts')
    <script>
        function showAlert() {
            Swal.fire({ icon: 'error', title: 'Permohonan telah ditutup.', confirmButtonText: 'OK' });
        }
        $(function () {
            $('#sortTable1').DataTable({
                autoWidth: false,
                columnDefs: [{ targets: -1, orderable: false, searchable: false }],
                language: { url: '/assets/lang/Malay.json' }
            });
            @if(session('success'))
                Swal.fire({ icon: 'success', title: 'Berjaya!', text: @json(session('success')), confirmButtonText: 'OK' });
            @elseif(session('failed'))
                Swal.fire({ icon: 'error', title: 'Tidak Berjaya!', html: @json($ralat), confirmButtonText: 'OK' });
            @endif
        });
    </script>
    @endpush
</x-default-layout>
