<x-default-layout>
    <link rel="stylesheet" href="/assets/css/saringan.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <!-- Main body part  -->
    <style>
        .tajuk-saringan { display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:1rem; padding:1rem 0; border-bottom:1px solid #e5ddef; margin-bottom:1.25rem; }
        .tajuk-saringan h2 { margin:0; font-size:1.4rem; }
        .tajuk-saringan h2 i, #saring td a i { color:#531780; margin-right:.6rem; }
        .ringkasan-saringan { display:grid; grid-template-columns:2fr 3fr; gap:1.5rem; padding:1.35rem; border-radius:.75rem; background:#f8f6fb; }
        .ringkasan-saringan section { min-width:0; }
        .ringkasan-saringan section + section { border-left:1px solid #d9cce7; padding-left:1.5rem; }
        .ringkasan-saringan h3 { color:#50197a; font-size:1.12rem; margin:0 0 1rem; }
        .ringkasan-saringan h3 i { color:inherit; }
        .ringkasan-saringan dl { display:grid; grid-template-columns:repeat(auto-fit,minmax(min(100%,11rem),1fr)); gap:1rem; margin:0; }
        .ringkasan-saringan dt { color:#545164; font-size:.95rem; font-weight:500; }
        .ringkasan-saringan dd { color:#17213a; font-size:1.1rem; font-weight:700; margin:.2rem 0 0; overflow-wrap:anywhere; }
        #saring .table-responsive { border-radius:.75rem; overflow-x:auto; }
        #saring .table { min-width:760px; border-color:#e3dfeb; margin:0; }
        #saring .table th { background:#390060; color:white; font-weight:600; }
        #saring .table :is(th,td) { padding:1rem; vertical-align:top; }
        #saring td a { display:inline-flex; align-items:baseline; font-weight:600; color:#1863b6; }
        #saring td a:hover { text-decoration:underline; }
        #saring input[type=text] { border:1px solid #d9d2e5; border-radius:.55rem; padding:.6rem .8rem; }
        #saring :is(select,input):focus-visible { outline:2px solid #7634a4; outline-offset:2px; }
        #saring input[type=checkbox] { accent-color:#531780; width:1.15rem; height:1.15rem; vertical-align:middle; margin-right:.45rem; }
        #saring td:last-child { line-height:2; }
        #saring input[type=text] { width:65%; line-height:1.3; margin-top:.35rem; }
        #saring input:disabled { background-color:#f4f4f7; }
        @media (max-width:900px) {
            .ringkasan-saringan { grid-template-columns:1fr; gap:1rem; }
            .ringkasan-saringan section + section { border:0; border-top:1px solid #d9cce7; padding:1rem 0 0; }
        }
        #saring .pilihan-saringan { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:.4rem; min-width:14rem; }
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
        #saring .pilihan-saringan [value="lengkap"]:checked + span i { color:#10633e !important; }
        #saring .pilihan-saringan [value="tak_lengkap"]:checked + span i { color:#a11e38 !important; }
        #saring .pilihan-saringan input:checked + span i::before { color:inherit !important; }
        #saring [value="lengkap"]:checked + span { color:#10633e; background:#e3f8ed; border-color:#35a26e; }
        #saring [value="tak_lengkap"]:checked + span { color:#a11e38; background:#fff0f2; border-color:#df6379; }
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
            <li class="breadcrumb-item text-dark" style="color:darkblue">Maklumat Permohonan Diperbaharui</li>
            <!--end::Item-->
        </ul>
        <!--end::Breadcrumb-->
    </div>
    <!--end::Page title-->
    <br>

    <div id="main-content">
        <div class="container-fluid">
            <!-- Page header section  -->
            <div class="row clearfix">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="tajuk-saringan">
                                <h2><i class="fas fa-clipboard-list" aria-hidden="true"></i>Maklumat Permohonan Diperbaharui</h2>

                            </div>
                            <div>
                                @php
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
                                <div class="ringkasan-saringan">
                                    <section>
                                        <h3><i class="fas fa-user me-2" aria-hidden="true"></i>Maklumat Pemohon</h3>
                                        <dl>
                                            <div><dt>Nama</dt><dd>{{$pemohon}}</dd></div>
                                            <div><dt>No. Kad Pengenalan</dt><dd>{{$smoku->no_kp}}</dd></div>
                                        </dl>
                                    </section>
                                    <section>
                                        <h3><i class="fas fa-clipboard-list me-2" aria-hidden="true"></i>Maklumat Permohonan</h3>
                                        <dl>
                                            <div><dt>ID Permohonan</dt><dd>{{$permohonan->no_rujukan_permohonan}}</dd></div>
                                            <div><dt>Tarikh Permohonan</dt><dd>{{$permohonan->created_at->format('d/m/Y')}}</dd></div>
                                            <div><dt>Sesi/Semester</dt><dd>{{$akademik->sesi}}-0{{$akademik->sem_semasa}}</dd></div>
                                        </dl>
                                    </section>
                                </div>
                            </div>
                            <br>
                            <form method="POST" action="{{ url('permohonan/sekretariat/saringan/saring-permohonan-diperbaharui/'.$permohonan->id) }}" id="saring">
                                {{csrf_field()}}
                                <div class="row clearfix">
                                    <div class="col-md-12">
                                        <div class="table-responsive">
                                            <table class="table table-hover table-bordered mb-5">
                                                <thead class="table-primary">
                                                <tr>
                                                    <th style="width: 5%; text-align:right;">No.</th>
                                                    <th style="width: 20%;">Item</th>
                                                    <th style="width: 25%;">Keputusan Saringan</th>
                                                    <th style="width: 50%;">Catatan</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td style="text-align:right;">1</td>
                                                        <td>
                                                            <span><a href="{{ url('permohonan/sekretariat/saringan/maklumat-profil-diri/'.$permohonan->id) }}" target="_blank" rel="noopener" aria-controls="pratonton-saringan" aria-expanded="false" data-pratonton="profil" title="Buka pratonton"><i aria-hidden="true" class="fas fa-user"></i>Maklumat Profil Diri</a></span>
                                                        </td>
                                                        <td>
                                                            <div class="form-group c_form_group">
                                                                <div class="pilihan-saringan" role="radiogroup" aria-label="Keputusan saringan Maklumat Profil Diri">
                                                                    <label>
                                                                        <input type="radio" name="maklumat_profil_diri" value="lengkap" required>
                                                                        <span><i class="fas fa-check" aria-hidden="true"></i>Lengkap</span>
                                                                    </label>
                                                                    <label>
                                                                        <input type="radio" name="maklumat_profil_diri" value="tak_lengkap" required>
                                                                        <span><i class="fas fa-times" aria-hidden="true"></i>Tidak Lengkap</span>
                                                                    </label>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="form-group c_form_group">
                                                                <input class="checkbox1a" id="checkbox1a" type="checkbox" name="catatan_maklumat_profil_diri[]" value="Terdapat maklumat yang tidak benar pada Maklumat Profil Diri" disabled="disabled"><span> Terdapat maklumat yang tidak benar pada Maklumat Profil Diri</span><br>
                                                                <input class="checkbox1b" id="checkbox1b" type="checkbox" name="catatan_maklumat_profil_diri[]" value="Terdapat maklumat yang tidak lengkap pada Maklumat Profil Diri" disabled="disabled"><span> Terdapat maklumat yang tidak lengkap pada Maklumat Profil Diri</span><br>
                                                                <input class="checkbox1c" id="checkbox1c" type="checkbox" name="catatan_maklumat_profil_diri[]" value="" disabled="disabled"><span> Lain-lain: <input type="text" name="lain1" id="lain1" disabled="disabled"></span><br>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td style="text-align:right;">2</td>
                                                        <td>
                                                            <span><a href="{{ url('permohonan/sekretariat/saringan/maklumat-akademik/'.$permohonan->id) }}" target="_blank" rel="noopener" aria-controls="pratonton-saringan" aria-expanded="false" data-pratonton="profil" title="Buka pratonton"><i aria-hidden="true" class="fas fa-graduation-cap"></i>Maklumat Akademik</a></span>
                                                        </td>
                                                        <td>
                                                            <div class="form-group c_form_group">
                                                                <div class="pilihan-saringan" role="radiogroup" aria-label="Keputusan saringan Maklumat Akademik">
                                                                    <label>
                                                                        <input type="radio" name="maklumat_akademik" value="lengkap" required>
                                                                        <span><i class="fas fa-check" aria-hidden="true"></i>Lengkap</span>
                                                                    </label>
                                                                    <label>
                                                                        <input type="radio" name="maklumat_akademik" value="tak_lengkap" required>
                                                                        <span><i class="fas fa-times" aria-hidden="true"></i>Tidak Lengkap</span>
                                                                    </label>
                                                                </div>
                                                            </div>
                                                        <td>
                                                            <div class="checkbox-group">
                                                                <input class="checkbox2a" id="checkbox2a" type="checkbox" name="catatan_maklumat_akademik[]" value="Terdapat maklumat yang tidak benar pada Maklumat Akademik" disabled="disabled"><span> Terdapat maklumat yang tidak benar pada Maklumat Akademik</span><br>
                                                                <input class="checkbox2b" id="checkbox2b" type="checkbox" name="catatan_maklumat_akademik[]" value="Terdapat maklumat yang tidak lengkap pada Maklumat Akademik" disabled="disabled"><span> Terdapat maklumat yang tidak lengkap pada Maklumat Akademik</span><br>
                                                                <input class="checkbox2c" id="checkbox2c" type="checkbox" name="catatan_maklumat_akademik[]" value="" disabled="disabled"><span> Lain-lain: <input type="text" name="lain2" id="lain2" disabled="disabled"></span><br>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td style="text-align:right;">3</td>
                                                        <td>
                                                            <span><a href="{{ url('permohonan/sekretariat/saringan/salinan-dokumen/'.$permohonan->id) }}" target="_blank" rel="noopener" aria-controls="pratonton-saringan" aria-expanded="false" data-pratonton="dokumen" title="Buka pratonton"><i aria-hidden="true" class="fas fa-file-alt"></i>Salinan Dokumen</a></span>
                                                        </td>
                                                        <td>
                                                            <div class="form-group c_form_group">
                                                                <div class="pilihan-saringan" role="radiogroup" aria-label="Keputusan saringan Salinan Dokumen">
                                                                    <label>
                                                                        <input type="radio" name="salinan_dokumen" value="lengkap" required>
                                                                        <span><i class="fas fa-check" aria-hidden="true"></i>Lengkap</span>
                                                                    </label>
                                                                    <label>
                                                                        <input type="radio" name="salinan_dokumen" value="tak_lengkap" required>
                                                                        <span><i class="fas fa-times" aria-hidden="true"></i>Tidak Lengkap</span>
                                                                    </label>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="checkbox-group">
                                                                <input class="checkbox3a" id="checkbox3a" type="checkbox" name="catatan_salinan_dokumen[]" value="Ralat pada surat tawaran" disabled="disabled"><span> Ralat pada surat tawaran</span><br>
                                                                <input class="checkbox3b" id="checkbox3b" type="checkbox" name="catatan_salinan_dokumen[]" value="Ralat pada penyata bank" disabled="disabled"><span> Ralat pada penyata bank</span><br>
                                                                <input class="checkbox3c" id="checkbox3c" type="checkbox" name="catatan_salinan_dokumen[]" value="Ralat pada resit" disabled="disabled"><span> Ralat pada resit/invois</span><br>
                                                                <input class="checkbox3d" id="checkbox3d" type="checkbox" name="catatan_salinan_dokumen[]" value="Ralat pada keputusan peperiksaan" disabled="disabled"><span> Ralat pada keputusan peperiksaan</span><br>
                                                                <input class="checkbox3e" id="checkbox3e" type="checkbox" name="catatan_salinan_dokumen[]" value="" disabled="disabled"><span> Lain-lain: <input type="text" name="lain3" id="lain3" disabled="disabled"></span>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                    <div class="col-md-6 text-right">
                                        <button type="submit" name="submit" class="btn btn-primary theme-bg gradient action-btn" value="Simpan" id="check">Teruskan <i class="fas fa-arrow-right ms-2" aria-hidden="true"></i></button>
                                    </div>
                            </form>
                            @include('permohonan.sekretariat.saringan._pratonton_saringan')
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        document.querySelectorAll('#saring .pilihan-saringan').forEach(group => {
            const row = group.closest('tr');
            const incomplete = group.querySelector('[value="tak_lengkap"]');
            const reasons = Array.from(row.querySelectorAll('input[type=checkbox]'));
            const other = reasons[reasons.length - 1];
            const note = row.querySelector('input[type=text]');

            function sync() {
                const active = incomplete.checked;
                reasons.forEach(reason => { reason.disabled = !active; });
                reasons[0].required = active && !reasons.some(reason => reason.checked);
                note.disabled = !active || !other.checked;
                note.required = !note.disabled;
                other.value = note.value;
            }

            row.addEventListener('change', sync);
            note.addEventListener('input', sync);
            sync();
        });
    </script>
</x-default-layout>
