<x-default-layout>
    <style>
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
        .saring-tuntutan table:not(.dokumen) tr > :not(:first-child) { text-align:right; }
        .saring-tuntutan .jadual tbody :is(th,td) { background:#fff !important; color:#17213a !important; }
        .saring-tuntutan .amaun { display:flex; align-items:center; gap:.75rem; margin-left:auto; color:#50197a; font-weight:700; font-size:1.2rem; }
        .saring-tuntutan :is(.jadual,.jumlah) input { max-width:14rem; margin-left:auto; text-align:right; font-variant-numeric:tabular-nums; }
        .saring-tuntutan .jumlah { display:flex; align-items:center; gap:1rem; padding:1rem; margin:1rem 0 1.5rem; }
        .saring-tuntutan .jumlah :is(label,input) { color:#50197a; font-weight:700; }
        .saring-tuntutan .jumlah input { font-size:1.35rem; border-color:#cdbce3; }
        .saring-tuntutan table.dokumen { min-width: 52rem; table-layout: auto; }
        .saring-tuntutan .dokumen :is(th,td) { text-align:left; overflow-wrap:anywhere; }
        #saring .pilihan-saringan { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:.4rem; min-width:18rem; }
        #saring .pilihan-saringan label { display:flex; position:relative; cursor:pointer; margin:0; }
        #saring .pilihan-saringan input { position:absolute; opacity:0; width:1px; height:1px; }
        #saring .pilihan-saringan span {
            display:flex; align-items:center; justify-content:center; gap:.35rem; width:100%;
            padding:.65rem .35rem; min-height:3rem; font-weight:600; line-height:1.3;
            text-align:center; color:#475269; background:white; border:1px solid #cdd2de; border-radius:.55rem;
        }
        #saring .pilihan-saringan label:hover span { border-color:#7945a0; }
        #saring .pilihan-saringan input:focus-visible + span { outline:2px solid #531780; outline-offset:2px; }
        #saring .pilihan-saringan i { display:none; color:inherit; padding:0; }
        #saring .pilihan-saringan input:checked + span i { display:inline-block; font-size:1.15em; }
        #saring .pilihan-saringan [value="Lengkap"]:checked + span i { color:#10633e !important; }
        #saring .pilihan-saringan [value="Tidak Lengkap" i]:checked + span i { color:#a11e38 !important; }
        #saring .pilihan-saringan input:checked + span i::before { color:inherit !important; }
        #saring [value="Lengkap"]:checked + span { color:#10633e; background:#e3f8ed; border-color:#35a26e; }
        #saring [value="Tidak Lengkap" i]:checked + span { color:#a11e38; background:#fff0f2; border-color:#df6379; }
        .saring-tuntutan .dokumen tr + tr { border-top:1px solid #e3dfeb; }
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

    <div id="main-content" class="card saring-tuntutan">
        <div class="card-body">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 border-bottom pb-5 mb-5">
                <h2 class="fs-3 m-0 p-0 border-0"><i class="fas fa-clipboard-check" aria-hidden="true"></i>Saring Tuntutan</h2>
                <a href="{{ url('tuntutan/sekretariat/saringan/set-semula-status/'.$tuntutan->id) }}" class="btn btn-light-danger btn-sm">
                    <i class="fas fa-undo" aria-hidden="true"></i> Set Semula Saringan
                </a>
            </div>
            @php
                $peringkat = DB::table('bk_peringkat_pengajian')->where('kod_peringkat', $akademik->peringkat_pengajian)->value('peringkat');
                $nama_institusi = DB::table('bk_info_institusi')->where('id_institusi', $akademik->id_institusi)->value('nama_institusi');
                $nama_penaja = $akademik->nama_penaja == '99' ? $akademik->penaja_lain : DB::table('bk_penaja')->where('id', $akademik->nama_penaja)->value('penaja');

                $pemohon = preg_replace_callback('/\b(bin|binti|of|in|and)\b/i', fn ($m) => strtolower($m[0]), ucwords(strtolower($smoku->nama)));
                $examUrl = url('tuntutan/sekretariat/saringan/keputusan-peperiksaan/'.$permohonan->id);
                $salinan = DB::table('permohonan_peperiksaan')->where('permohonan_id', $permohonan->id)
                    ->latest('id')->first();
            @endphp
            <div class="ringkasan">
                <section>
                    <h3><i class="fas fa-user" aria-hidden="true"></i>Maklumat Pemohon</h3>
                    <dl>
                        <div><dt>ID Tuntutan</dt><dd>{{ $tuntutan->no_rujukan_tuntutan }}</dd></div>
                        <div><dt>Nama</dt><dd>{{ $pemohon }}</dd></div>
                        <div><dt>No. Kad Pengenalan</dt><dd>{{ $smoku->no_kp }}</dd></div>
                        <div><dt>Tarikh Tuntutan</dt><dd>{{ date('d/m/Y', strtotime($tuntutan->tarikh_hantar)) }}</dd></div>
                        <div><dt>Status Penajaan</dt><dd>{{ $akademik->nama_penaja != null ? "Ditaja ($nama_penaja)" : 'Tidak Ditaja' }}</dd></div>
                        <div>
                            <dt>No. Akaun Bank</dt>
                            <dd>{{ $no_akaun }}
                                @if ($penyata_bank)
                                    <a class="d-block fs-7 mt-1" href="{{ url('assets/dokumen/permohonan/'.$penyata_bank->dokumen) }}" target="_blank" rel="noopener">Papar Penyata Bank</a>
                                @else
                                    <span class="d-block text-danger fs-7">Tiada Penyata Bank</span>
                                @endif
                            </dd>
                        </div>
                    </dl>
                </section>
                <section>
                    <h3><i class="fas fa-graduation-cap" aria-hidden="true"></i>Maklumat Pengajian</h3>
                    <dl>
                        <div><dt>Kursus</dt><dd>{{ $akademik->nama_kursus }}</dd></div>
                        <div><dt>Institusi</dt><dd>{{ $nama_institusi }}</dd></div>
                        <div><dt>Peringkat</dt><dd>{{ ucwords(strtolower($peringkat ?? '')) }}</dd></div>
                        <div><dt>Sesi/Semester</dt><dd>{{ $tuntutan->sesi }}-0{{ $tuntutan->semester }}</dd></div>
                    </dl>
                </section>
            </div>

            <form method="POST" action="{{ url('tuntutan/sekretariat/saringan/saring-tuntutan-kedua/'.$tuntutan->id) }}" id="saring">
                @csrf
                @if ($salinan || $tuntutan_item->isNotEmpty())
                    <h3 class="fs-4 mt-8 mb-4" id="tajuk-dokumen"><i class="fas fa-file-alt" aria-hidden="true"></i>Dokumen Saringan</h3>
                    <div class="jadual">
                        <table class="dokumen" aria-labelledby="tajuk-dokumen">
                            <thead>
                                <tr>
                                    <th scope="col">No.</th>
                                    <th scope="col">Dokumen</th>
                                    <th scope="col">Keputusan Saringan</th>
                                    <th scope="col">No. Resit / CGPA</th>
                                    <th scope="col">Perihal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if ($salinan)
                                    <tr>
                                        <td>1</td>
                                        <td>
                                            @if ($salinan->kepPeperiksaan)
                                                <a href="{{ $examUrl }}" data-bs-toggle="modal" data-bs-target="#examPreview" aria-haspopup="dialog">Keputusan Peperiksaan</a>
                                            @else
                                                Keputusan Peperiksaan
                                            @endif
                                        </td>
                                        <td>
                                            <div class="pilihan-saringan" role="radiogroup" aria-label="Saringan keputusan peperiksaan">
                                                <label>
                                                    <input type="radio" name="peperiksaan" value="Lengkap" required>
                                                    <span><i class="fas fa-check" aria-hidden="true"></i>Lengkap</span>
                                                </label>
                                                <label>
                                                    <input type="radio" name="peperiksaan" value="Tidak Lengkap" required>
                                                    <span><i class="fas fa-times" aria-hidden="true"></i>Tidak Lengkap</span>
                                                </label>
                                            </div>
                                        </td>
                                        <td>CGPA {{ $salinan->cgpa ?? '-' }}</td>
                                        <td>Keseluruhan keputusan peperiksaan</td>
                                    </tr>
                                @endif
                                @foreach ($tuntutan_item as $item)
                                    <tr>
                                        <td>{{ $loop->iteration + ($salinan ? 1 : 0) }}</td>
                                        <td>
                                            @if ($item->resit)
                                                <a href="{{ url('assets/dokumen/tuntutan/'.$item->resit) }}" target="_blank" rel="noopener">{{ $item->jenis_yuran }}</a>
                                            @else
                                                {{ $item->jenis_yuran }}
                                            @endif
                                        </td>
                                        <td>
                                            <div class="pilihan-saringan" role="radiogroup" aria-label="Saringan invois {{ $loop->iteration }}">
                                                <label>
                                                    <input type="radio" name="invois[{{ $loop->index }}]" value="Lengkap" required>
                                                    <span><i class="fas fa-check" aria-hidden="true"></i>Lengkap</span>
                                                </label>
                                                <label>
                                                    <input type="radio" name="invois[{{ $loop->index }}]" value="Tidak lengkap" required>
                                                    <span><i class="fas fa-times" aria-hidden="true"></i>Tidak Lengkap</span>
                                                </label>
                                            </div>
                                        </td>
                                        <td>{{ $item->no_resit }}</td>
                                        <td>{{ $item->nota_resit }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
                @if (in_array($permohonan->program, ['BKOKU', 'PPK'], true))
                    @php
                        $akhiran = $permohonan->program === 'BKOKU' ? '2' : 'ppk';
                        $jumlah = $tuntutan->amaun_wang_saku ?? 0;
                    @endphp
                    <input type="hidden" name="baki" id="baki" value="">
                    <input type="hidden" name="baki_disokong" id="baki_disokong_{{ $akhiran }}" value="">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mt-8 mb-4">
                        <h3 class="fs-4 mb-0" id="tajuk-kiraan"><i class="fas fa-calculator" aria-hidden="true"></i>Pengiraan Tuntutan</h3>
                        <div class="bg-light rounded px-4 py-3">Baki Terdahulu <strong class="ms-2">RM {{ number_format($baki_terdahulu ?? 0, 2) }}</strong></div>
                    </div>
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
                    <label for="keputusan" class="form-label fw-semibold required mt-5">Keputusan Akhir</label>
                    <select id="keputusan" name="submit" class="form-select" required>
                        <option value="">Pilih keputusan</option>
                        <option value="Kembalikan">Kembalikan</option>
                        <option value="Layak">Layak</option>
                        <option value="TidakLayak">Tidak Layak</option>
                    </select>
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
                    <button type="submit" id="check" class="btn btn-primary" value="Hantar">
                        <i class="fas fa-paper-plane me-1" aria-hidden="true"></i> Hantar
                    </button>
                </div>
            </form>
        </div>
    </div>
    @if ($salinan && $salinan->kepPeperiksaan)
        <div class="modal fade" id="examPreview" tabindex="-1" aria-labelledby="examPreviewTitle" aria-hidden="true">
            <div class="modal-dialog modal-xl modal-dialog-centered modal-fullscreen-md-down">
                <div class="modal-content">
                    <div class="modal-header py-4">
                        <h2 class="modal-title fs-4" id="examPreviewTitle">Keputusan Peperiksaan</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body p-0">
                        <iframe class="w-100 border-0 d-block" style="height: 72vh" title="Keputusan peperiksaan mengikut sesi dan semester"></iframe>
                    </div>
                    <div class="modal-footer py-3">
                        <a href="{{ $examUrl }}" class="btn btn-light-primary" target="_blank" rel="noopener">
                            <i class="fas fa-external-link-alt" aria-hidden="true"></i> Buka tab baharu
                        </a>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
        <script>
            (() => {
                const modal = document.getElementById('examPreview');
                const frame = modal.querySelector('iframe');
                modal.addEventListener('show.bs.modal', () => {
                    if (!frame.hasAttribute('src')) frame.src = modal.querySelector('a').href;
                });
            })();
        </script>
    @endif
</x-default-layout>
