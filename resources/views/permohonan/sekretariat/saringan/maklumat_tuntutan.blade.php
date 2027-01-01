<x-default-layout>
    <style>
        .saring-tuntutan h2 { padding-bottom:1.2rem; margin-bottom:1.4rem; border-bottom:1px solid #e5ddef; }
        .saring-tuntutan :is(h2,h3) i { color:#531780; margin-right:.65rem; }
        .saring-tuntutan .ringkasan { display:grid; grid-template-columns:1fr 1fr; gap:1.5rem; }
        .saring-tuntutan :is(.ringkasan,.jumlah) { padding:1.4rem; background:#f8f6fb; border-radius:.8rem; }
        .saring-tuntutan section { min-width:0; }
        .saring-tuntutan section + section { border-left:1px solid #d9cce7; padding-left:1.5rem; }
        .saring-tuntutan section h3 { font-size:1.12rem; color:#50197a; margin-bottom:1.2rem; }
        .saring-tuntutan dl { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:1rem; margin:0; }
        .saring-tuntutan dt { font-size:.95rem; font-weight:500; color:#545164; }
        .saring-tuntutan dd { margin:.2rem 0 0; font-size:1.08rem; font-weight:700; overflow-wrap:anywhere; }
        .saring-tuntutan .jadual { border:1px solid #e3dfeb; border-radius:.75rem; overflow-x:auto; }
        .saring-tuntutan table { width:100%; min-width:32rem; table-layout:fixed; font-variant-numeric:tabular-nums; }
        .saring-tuntutan :is(th,td) { padding:1rem; vertical-align:middle; }
        .saring-tuntutan thead th { background:#390060; color:white; font-weight:600; }
        .saring-tuntutan tr > :not(:first-child) { text-align:right; }
        .saring-tuntutan .jadual tbody :is(th,td) { background:#fff !important; color:#17213a !important; }
        .saring-tuntutan .amaun { display:flex; align-items:center; gap:.75rem; margin-left:auto; color:#50197a; font-weight:700; font-size:1.2rem; }
        .saring-tuntutan :is(.jadual,.jumlah) input { max-width:14rem; margin-left:auto; text-align:right; font-variant-numeric:tabular-nums; }
        .saring-tuntutan .jumlah { display:flex; align-items:center; gap:1rem; padding:1rem; margin:1rem 0 1.5rem; }
        .saring-tuntutan .jumlah :is(label,input) { color:#50197a; font-weight:700; }
        .saring-tuntutan .jumlah input { font-size:1.35rem; border-color:#cdbce3; }
        @media (max-width:1000px) {
            .saring-tuntutan .ringkasan { grid-template-columns:1fr; }
            .saring-tuntutan section + section { border:0; border-top:1px solid #d9cce7; padding:1.5rem 0 0; }
        }
        @media (max-width:540px) {
            .saring-tuntutan dl { grid-template-columns:1fr; }
            .saring-tuntutan .jumlah { flex-direction:column; align-items:stretch; }
            .saring-tuntutan .amaun { margin-left:0; }
            .saring-tuntutan .jumlah input { max-width:none; }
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
			<li class="breadcrumb-item text-dark" style="color:darkblue">Saringan</li>
			<!--end::Item-->
            <!--begin::Item-->
			<li class="breadcrumb-item">
				<span class="bullet bg-gray-400 w-5px h-2px"></span>
			</li>
			<!--end::Item-->
			<!--begin::Item-->
			<li class="breadcrumb-item text-dark" style="color:darkblue">Maklumat Permohonan</li>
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
    <br>

    <div id="main-content" class="card saring-tuntutan">
        <div class="card-body">
            <h2 class="fs-3"><i class="fas fa-file-invoice-dollar" aria-hidden="true"></i>Maklumat Tuntutan</h2>
            @php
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

                @endphp
            <div class="ringkasan">
                <section>
                    <h3><i class="fas fa-user" aria-hidden="true"></i>Maklumat Pemohon</h3>
                    <dl>
                        <div><dt>ID Permohonan</dt><dd>{{ $permohonan->no_rujukan_permohonan }}</dd></div>
                        <div><dt>Nama</dt><dd>{{ $pemohon }}</dd></div>
                        <div><dt>No. Kad Pengenalan</dt><dd>{{ $smoku->no_kp }}</dd></div>
                        <div><dt>Tarikh Tuntutan</dt><dd>{{ date('d/m/Y', strtotime($permohonan->tarikh_hantar)) }}</dd></div>
                        <div><dt>Status Penajaan</dt><dd>{{ $akademik->nama_penaja != null ? "Ditaja ($nama_penaja)" : 'Tidak Ditaja' }}</dd></div>
                    </dl>
                </section>
                <section>
                    <h3><i class="fas fa-graduation-cap" aria-hidden="true"></i>Maklumat Pengajian</h3>
                    <dl>
                        <div><dt>Kursus</dt><dd>{{ $akademik->nama_kursus }}</dd></div>
                        <div><dt>Institusi</dt><dd>{{ $nama_institusi }}</dd></div>
                        <div><dt>Peringkat</dt><dd>{{ ucwords(strtolower($peringkat)) }}</dd></div>
                        <div><dt>Sesi/Semester</dt><dd>{{ $akademik->sesi }}-0{{ $akademik->sem_semasa }}</dd></div>
                    </dl>
                </section>
            </div>

            <form method="POST" action="{{ url('permohonan/sekretariat/saringan/saring-tuntutan/'.$permohonan->id) }}" id="saring">
                @csrf
                @if (in_array($permohonan->program, ['BKOKU', 'PPK'], true))
                    @php
                        $akhiran = $permohonan->program === 'BKOKU' ? '2' : 'ppk';
                        $jumlah = $permohonan->amaun_wang_saku ?? 0;
                    @endphp
                    <input type="hidden" name="baki" id="baki" value="NULL">
                    <input type="hidden" name="baki_disokong" id="baki_disokong_{{ $akhiran }}" value="NULL">
                    <h3 class="fs-4 mt-8 mb-4" id="tajuk-kiraan"><i class="fas fa-calculator" aria-hidden="true"></i>Pengiraan Tuntutan</h3>
                    <div class="jadual">
                        <table aria-labelledby="tajuk-kiraan">
                            <thead>
                                <tr>
                                    <th scope="col">Jenis Tuntutan</th>
                                    <th scope="col">Dituntut (RM)</th>
                                    <th scope="col">Disokong (RM)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <th scope="row" class="fw-semibold">Wang Saku</th>
                                    <td>{{ number_format($jumlah, 2) }}</td>
                                    <td>
                                        <input type="number" step="0.01" name="w_saku_disokong" id="w_saku_disokong_{{ $akhiran }}"
                                               class="form-control" aria-label="Wang saku disokong (RM)" value="{{ number_format($jumlah, 2, '.', '') }}">
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="jumlah">
                        <label for="jumlah_disokong_{{ $akhiran }}">Jumlah Tuntutan Disokong<span class="visually-hidden"> (RM)</span></label>
                        <div class="amaun">
                            <span aria-hidden="true">RM</span>
                            <input type="number" step="0.01" id="jumlah_disokong_{{ $akhiran }}" name="jumlah_disokong"
                                   class="form-control" value="{{ number_format($jumlah, 2, '.', '') }}" required
                                   oninvalid="this.setCustomValidity(this.validity.valueMissing ? 'Sila isi ruang ini' : 'Sila masukkan amaun yang sah.')" oninput="setCustomValidity('')">
                        </div>
                    </div>
                    <label for="catatan" class="form-label fw-semibold">Catatan</label>
                    <textarea class="form-control" name="catatan" id="catatan" rows="3"></textarea>
                    <script>
                        (() => {
                            const amount = document.getElementById('w_saku_disokong_{{ $akhiran }}');
                            const total = document.getElementById('jumlah_disokong_{{ $akhiran }}');
                            const fields = [amount, total];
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

                            amount.addEventListener('input', () => {
                                total.setCustomValidity('');
                                total.value = raw(amount) && amount.validity.valid
                                    ? money.format(Number(raw(amount))) : '';
                            });

                            amount.form.addEventListener('formdata', event => {
                                for (const field of fields) {
                                    event.formData.set(field.name, raw(field));
                                }
                            });
                        })();
                    </script>
                @endif
                <div class="d-flex justify-content-end mt-6">
                    <button type="submit" name="submit" class="btn btn-primary" value="Simpan">
                        <i class="fas fa-save me-1" aria-hidden="true"></i>Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-default-layout>
