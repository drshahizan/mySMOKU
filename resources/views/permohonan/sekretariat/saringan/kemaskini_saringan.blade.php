<x-default-layout>
    <style>
        .hasil-saringan .tajuk { display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:1rem; padding-bottom:1rem; border-bottom:1px solid #e5ddef; margin-bottom:1.4rem; }
        .hasil-saringan :is(h2,h3) i { color:#531780; margin-right:.65rem; }
        .hasil-saringan .ringkasan { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:1.5rem; }
        .hasil-saringan :is(.ringkasan,.jumlah) { padding:1.4rem; background:#f8f6fb; border-radius:.8rem; }
        .hasil-saringan section + section { border-left:1px solid #d9cce7; padding-left:1.5rem; }
        .hasil-saringan section h3 { font-size:1.12rem; color:#50197a; margin-bottom:1.2rem; }
        .hasil-saringan dl { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:1rem; margin:0; }
        .hasil-saringan dt { font-size:.95rem; font-weight:500; color:#545164; }
        .hasil-saringan dd { margin:.2rem 0 0; font-size:1.08rem; font-weight:700; overflow-wrap:anywhere; }
        .hasil-saringan .status { grid-column:1/-1; }
        .hasil-saringan .status dd { display:flex; flex-wrap:wrap; gap:.6rem; align-items:center; font-size:1rem; font-weight:500; }
        .hasil-saringan .petunjuk { display:inline-flex; align-items:center; justify-content:center; gap:.45rem; padding:.4rem .8rem; border-radius:2rem; font-weight:600; }
        .hasil-saringan .disokong { background:#ffda54; color:#563800; }
        .hasil-saringan .dikembalikan { background:#ffe4d7; color:#a23520; }
        .hasil-saringan .jadual { border:1px solid #e3dfeb; border-radius:.75rem; overflow-x:auto; }
        .hasil-saringan table { width:100%; }
        .hasil-saringan :is(th,td) { padding:1rem; vertical-align:middle; }
        .hasil-saringan thead th { background:#390060; color:white; font-weight:600; }
        .hasil-saringan tbody td { background:white; color:#17213a; }
        .hasil-saringan tbody tr + tr { border-top:1px solid #e3dfeb; }
        @media (max-width:1000px) {
            .hasil-saringan .ringkasan { grid-template-columns:1fr; }
            .hasil-saringan section + section { border:0; border-top:1px solid #d9cce7; padding:1.5rem 0 0; }
        }
        @media (max-width:540px) { .hasil-saringan dl { grid-template-columns:1fr; } }
        .hasil-saringan table { min-width:32rem; font-variant-numeric:tabular-nums; }
        .hasil-saringan tr > :not(:first-child) { text-align:right; }
        .hasil-saringan .jumlah { color:#50197a; }
        .hasil-saringan .amaun { display:flex; align-items:center; gap:.75rem; }
        .hasil-saringan input.form-control { width:100%; max-width:14rem; margin-left:auto; text-align:right; font-variant-numeric:tabular-nums; }
        .hasil-saringan .jumlah input { font-size:1.35rem; font-weight:700; color:#50197a; border-color:#cdbce3; }
        .hasil-saringan .jadual table { min-width:38rem; }
        .hasil-saringan .jadual input { min-width:8rem; }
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
        <li class="breadcrumb-item text-dark" style="color:darkblue">Saringan</li>
        <!--end::Item-->
        <!--begin::Item-->
        <li class="breadcrumb-item">
            <span class="bullet bg-gray-400 w-5px h-2px"></span>
        </li>
        <!--end::Item-->
        <!--begin::Item-->
        <li class="breadcrumb-item text-dark" style="color:darkblue">Maklumat Tuntutan</li>
        <!--end::Item-->
    </ul>
    <!--end::Breadcrumb-->
</div>
<!--end::Page title-->

    @php
            if($permohonan->status==4){
                $tarikh_status = DB::table('sejarah_permohonan')->where('permohonan_id', $permohonan->id)->where('status', 4)->value('created_at');
            }
            elseif($permohonan->status==5){
                $tarikh_status = DB::table('sejarah_permohonan')->where('permohonan_id',$permohonan->id)->where('status', 5)->value('created_at');
            }
            $status = DB::table('bk_status')->where('kod_status', $permohonan->status)->value('status');
            $peringkat = DB::table('bk_peringkat_pengajian')->where('kod_peringkat', $akademik->peringkat_pengajian)->value('peringkat');
            $nama_institusi = DB::table('bk_info_institusi')->where('id_institusi', $akademik->id_institusi)->value('nama_institusi');
            $nama_penaja = DB::table('bk_penaja')->where('id', $akademik->nama_penaja)->value('penaja');
            // nama pemohon
            $text = ucwords(strtolower($smoku->nama)); // Assuming you're sending the text as a POST parameter
            $conjunctions = ['bin', 'binti', 'of', 'in', 'and'];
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

            //nama kursus
            $text2 = ucwords(strtolower($akademik->nama_kursus)); // Assuming you're sending the text as a POST parameter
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

            //institusi pengajian
            $text3 = ucwords(strtolower($nama_institusi)); // Assuming you're sending the text as a POST parameter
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
    @endphp
    <div id="main-content" class="card hasil-saringan mt-6">
        <div class="card-body">
            <div class="tajuk">
                <h2 class="fs-3 mb-0"><i class="fas fa-file-invoice-dollar" aria-hidden="true"></i>Maklumat Tuntutan</h2>

            </div>
            <div class="ringkasan">
                <section>
                    <h3><i class="fas fa-user" aria-hidden="true"></i>Maklumat Pemohon</h3>
                    <dl>
                        <div><dt>ID Tuntutan</dt><dd>{{ $permohonan->no_rujukan_permohonan }}</dd></div>
                        <div><dt>Nama</dt><dd>{{ $pemohon }}</dd></div>
                        <div><dt>No. Kad Pengenalan</dt><dd>{{ $smoku->no_kp }}</dd></div>
                        <div><dt>Tarikh Tuntutan</dt><dd>{{ date('d/m/Y', strtotime($permohonan->tarikh_hantar)) }}</dd></div>
                        <div><dt>Status Penajaan</dt><dd>{{ $akademik->nama_penaja != null ? "Ditaja ($nama_penaja)" : 'Tidak Ditaja' }}</dd></div>
                    </dl>
                </section>
                <section>
                    <h3><i class="fas fa-graduation-cap" aria-hidden="true"></i>Maklumat Pengajian</h3>
                    <dl>
                        <div><dt>Kursus</dt><dd>{{ $kursus }}</dd></div>
                        <div><dt>Institusi</dt><dd>{{ $institusi }}</dd></div>
                        <div><dt>Peringkat</dt><dd>{{ ucwords(strtolower($peringkat)) }}</dd></div>
                        <div><dt>Sesi/Semester</dt><dd>{{ $akademik->sesi }}-0{{ $akademik->sem_semasa }}</dd></div>
                        <div class="status">
                            <dt>Status</dt>
                            <dd>
                                <span class="petunjuk {{ $permohonan->status == 4 ? 'disokong' : 'dikembalikan' }}">{{ ucwords(strtolower($status)) }}</span>
                                @isset($tarikh_status)
                                    <span>{{ date('d/m/Y', strtotime($tarikh_status)) }}</span>
                                @endisset
                            </dd>
                        </div>
                    </dl>
                </section>
            </div>
            <form method="POST" action="{{ url('permohonan/sekretariat/saringan/hantar-saringan/'.$permohonan->id) }}" id="saring">
                @csrf
                @php
                    $bkoku = $permohonan->program === 'BKOKU';
                    $kedua = $bkoku && $permohonan->yuran == '1' && $permohonan->wang_saku == '1';
                    $saku = $permohonan->program === 'PPK' || $kedua || ($bkoku && $permohonan->yuran == null);
                    $yuran = $kedua || ($bkoku && !$saku && $permohonan->wang_saku == null);
                    $jumlahDisokong = ($yuran ? $permohonan->yuran_disokong : 0) + ($saku ? $permohonan->wang_saku_disokong : 0);
                    $akhiran = $kedua ? '' : ($yuran ? '_3' : ($bkoku ? '_2' : '_ppk'));
                    $baki = $yuran ? 5000 - ($permohonan->amaun_yuran + ($kedua ? $permohonan->amaun_wang_saku : 0)) : 'NULL';
                @endphp
                @if ($yuran || $saku)
                    <input type="hidden" name="baki" id="baki" value="{{ $baki }}">
                    <input type="hidden" name="baki_disokong" id="baki_disokong{{ $akhiran }}" value="{{ $yuran ? '' : 'NULL' }}">
                    <h3 class="fs-4 mt-8 mb-4" id="tajuk-kiraan"><i class="fas fa-calculator" aria-hidden="true"></i>Pengiraan Tuntutan</h3>
                    <div class="jadual">
                        <table aria-labelledby="tajuk-kiraan">
                            <thead>
                                <tr>
                                    <th scope="col">Jenis Tuntutan</th>
                                    <th scope="col">Dituntut (RM)</th>
                                    @if ($yuran)
                                        <th scope="col">Baki (RM)</th>
                                    @endif
                                    <th scope="col">Disokong (RM)</th>
                                    @if ($yuran)
                                        <th scope="col">Baki (RM)</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @if ($yuran)
                                    <tr>
                                        <td>Yuran Pengajian</td>
                                        <td>{{ number_format($permohonan->amaun_yuran ?? 0, 2) }}</td>
                                        <td>{{ number_format($baki, 2) }}</td>
                                        <td>
                                            <input class="form-control" type="number" step="0.01" id="yuran_disokong{{ $akhiran }}" name="yuran_disokong"
                                                   aria-label="Yuran disokong (RM)" value="{{ number_format($permohonan->yuran_disokong ?? 0, 2, '.', '') }}">
                                        </td>
                                        <td id="y_baki_disokong{{ $akhiran }}">{{ number_format(5000 - $jumlahDisokong, 2) }}</td>
                                    </tr>
                                @endif
                                @if ($saku)
                                    <tr>
                                        <td>Wang Saku</td>
                                        <td>{{ number_format($permohonan->amaun_wang_saku ?? 0, 2) }}</td>
                                        @if ($yuran)
                                            <td>0.00</td>
                                        @endif
                                        <td>
                                            <input class="form-control" type="number" step="0.01" id="w_saku_disokong{{ $akhiran }}" name="w_saku_disokong"
                                                   aria-label="Wang saku disokong (RM)" value="{{ number_format($permohonan->wang_saku_disokong ?? 0, 2, '.', '') }}">
                                        </td>
                                        @if ($yuran)
                                            <td id="w_baki_disokong">0.00</td>
                                        @endif
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                    <div class="jumlah d-flex justify-content-between align-items-center gap-3 flex-wrap mt-4">
                        <label class="fw-bold" for="jumlah_disokong{{ $akhiran }}">Jumlah Tuntutan Disokong</label>
                        <div class="amaun">
                            <span class="fw-bold fs-5">RM</span>
                            <input class="form-control" type="number" step="0.01" id="jumlah_disokong{{ $akhiran }}" name="jumlah_disokong"
                                   value="{{ number_format($jumlahDisokong, 2, '.', '') }}" required
                                   oninvalid="this.setCustomValidity(this.validity.valueMissing ? 'Sila isi ruang ini' : 'Sila masukkan amaun yang sah.')"
                                   oninput="setCustomValidity('')">
                        </div>
                    </div>
                    <h3 class="fs-5 mt-6">Catatan</h3>
                    <p class="text-break">{{ filled($permohonan->catatan_disokong) ? $permohonan->catatan_disokong : "\u{2014}" }}</p>
                @endif
                <div class="d-flex justify-content-end mt-6">
                    <button type="submit" name="submit" value="Simpan" class="btn btn-primary">
                        Teruskan <i class="fas fa-arrow-right ms-2" aria-hidden="true"></i>
                    </button>
                </div>
            </form>
            @if ($yuran || $saku)
                <script>
                    (() => {
                        const form = document.getElementById('saring');
                        const total = form.elements.jumlah_disokong;
                        const amounts = [form.elements.yuran_disokong, form.elements.w_saku_disokong].filter(Boolean);
                        const fields = [...amounts, total];
                        const balance = form.querySelector('[id^="y_baki_disokong"]');
                        const money = new Intl.NumberFormat('en-MY', {
                            minimumFractionDigits: 2, maximumFractionDigits: 2
                        });
                        const raw = field => field.value.trim().replaceAll(',', '');

                        function format(field) {
                            if (raw(field) && field.validity.valid) {
                                field.value = money.format(Number(raw(field)));
                            }
                        }

                        for (const field of fields) {
                            field.type = 'text';
                            field.inputMode = 'decimal';
                            field.pattern = String.raw`-?(?:(?:[0-9]+|[0-9]{1,3}(?:,[0-9]{3})+)(?:\.[0-9]{0,2})?|\.[0-9]{1,2})`;
                            field.title = 'Masukkan amaun dengan maksimum dua tempat perpuluhan.';
                            field.addEventListener('focus', () => {
                                if (field.validity.valid) field.value = raw(field);
                            });
                            field.addEventListener('blur', () => format(field));
                            format(field);
                        }

                        function calculate() {
                            total.setCustomValidity('');
                            const valid = amounts.every(field => raw(field) && field.validity.valid);
                            const values = amounts.map(field => Number(raw(field)));
                            total.value = valid ? money.format(values.reduce((sum, value) => sum + value, 0)) : '';
                            if (balance) {
                                const remaining = values.reduce((sum, value) => sum - value, 5000);
                                balance.textContent = valid ? money.format(remaining) : '-';
                                form.elements.baki_disokong.value = valid ? remaining : '';
                            }
                        }
                        amounts.forEach(field => field.addEventListener('input', calculate));

                        form.addEventListener('formdata', event => {
                            for (const field of fields) {
                                event.formData.set(field.name, raw(field));
                            }
                        });
                    })();
                </script>
            @endif
        </div>
    </div>
</x-default-layout>
