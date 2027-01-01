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
        .hasil-saringan table { min-width:670px; }
        .hasil-saringan th:nth-child(2) { width:29%; }
        .hasil-saringan th:nth-child(3) { width:24%; }
        .hasil-saringan td:last-child { overflow-wrap:anywhere; }
        .hasil-saringan #saring a { font-weight:600; color:#1863b6; }
        .hasil-saringan #saring a i { color:#531780; }
        .hasil-saringan #saring .petunjuk { width:10rem; }
        .hasil-saringan .lengkap { color:#10633e; background:#e3f8ed; }
        .hasil-saringan .tidak-lengkap { color:#a11e38; background:#fff0f2; }
        .hasil-saringan .petunjuk :is(i,i::before) { color:inherit !important; }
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
		</ul>
	<!--end::Breadcrumb-->
	</div>
	<!--end::Page title-->

    @php
        $diperbaharui = $diperbaharui ?? false;
        if($permohonan->status==4){
            $tarikh_status = DB::table('sejarah_permohonan')->where('permohonan_id', $permohonan->id)->where('status', 4)->value('created_at');
        }
        elseif($permohonan->status==5){
            $tarikh_status = DB::table('sejarah_permohonan')->where('permohonan_id',$permohonan->id)->where('status', 5)->value('created_at');
        }

        if (!$diperbaharui) {
            $user_id = DB::table('sejarah_permohonan')->where('permohonan_id', $permohonan->id)->where('status', $permohonan->status)->latest()->value('dilaksanakan_oleh');

            if($user_id==null){
                $user_name = "Tiada Maklumat";
            }
            else{
                $user_name = DB::table('users')->where('id', $user_id)->value('nama');
                $text = ucwords(strtolower($user_name));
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
                $user_name = implode(' ', $result);
            }
        }
        $status = DB::table('bk_status')->where('kod_status', $permohonan->status)->value('status');
        $text = ucwords(strtolower($smoku->nama));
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
    <div id="main-content" class="card hasil-saringan mt-6">
        <div class="card-body">
            <div class="tajuk">
                <h2 class="fs-3 mb-0"><i class="fas fa-clipboard-list" aria-hidden="true"></i>Keputusan Saringan</h2>
            </div>
            <div class="ringkasan">
                <section>
                    <h3><i class="fas fa-user" aria-hidden="true"></i>Maklumat Pemohon</h3>
                    <dl>
                        <div><dt>Nama</dt><dd>{{ $pemohon }}</dd></div>
                        <div><dt>No. Kad Pengenalan</dt><dd>{{ $smoku->no_kp }}</dd></div>
                        <div><dt>ID Permohonan</dt><dd>{{ $permohonan->no_rujukan_permohonan }}</dd></div>
                    </dl>
                </section>
                <section>
                    <h3><i class="fas fa-file-alt" aria-hidden="true"></i>Maklumat Permohonan</h3>
                    <dl>
                        <div><dt>Tarikh Permohonan</dt><dd>{{ date('d/m/Y', strtotime($permohonan->tarikh_hantar)) }}</dd></div>
                        <div><dt>Sesi/Semester</dt><dd>{{ $akademik->sesi }}-0{{ $akademik->sem_semasa }}</dd></div>
                        <div class="status">
                            <dt>Status</dt>
                            <dd>
                                <span class="petunjuk {{ $permohonan->status == 4 ? 'disokong' : 'dikembalikan' }}">{{ ucwords(strtolower($status)) }}</span>
                                @isset($tarikh_status)
                                    <span>{{ date('d/m/Y', strtotime($tarikh_status)) }}{{ $diperbaharui ? '' : ' oleh '.$user_name }}</span>
                                @endisset
                            </dd>
                        </div>
                    </dl>
                </section>
            </div>
            @if (in_array((int) $permohonan->status, [4, 5], true))
                <div class="jadual mt-6">
                    <table id="saring" aria-label="Keputusan saringan setiap item">
                        <thead>
                            <tr>
                                <th scope="col">No.</th>
                                <th scope="col">Item</th>
                                <th scope="col">Keputusan Saringan</th>
                                <th scope="col">Catatan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ([
                                ['Maklumat Profil Diri', 'user', 'maklumat-profil-diri', 'catatan_profil_diri'],
                                ['Maklumat Akademik', 'graduation-cap', 'maklumat-akademik', 'catatan_akademik'],
                                ['Salinan Dokumen', 'file-alt', 'salinan-dokumen', 'catatan_salinan_dokumen'],
                            ] as [$label, $ikon, $laluan, $medan])
                                @php
                                    $teks = $permohonan->status == 5 ? ($catatan->$medan ?? '') : '';
                                    $sebab = array_filter(array_map('trim', explode(',', $teks)), 'strlen');
                                    $lengkap = $teks == '';
                                @endphp
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <a href="{{ url('permohonan/sekretariat/saringan/'.$laluan.'/'.$permohonan->id) }}"
                                           target="_blank" rel="noopener" title="Buka pratonton" aria-controls="pratonton-saringan"
                                           aria-expanded="false" data-pratonton="{{ $laluan === 'salinan-dokumen' ? 'dokumen' : 'profil' }}">
                                            <i class="fas fa-{{ $ikon }} me-2" aria-hidden="true"></i>{{ $label }}
                                        </a>
                                    </td>
                                    <td>
                                        <span class="petunjuk {{ $lengkap ? 'lengkap' : 'tidak-lengkap' }}">
                                            <i class="fas fa-{{ $lengkap ? 'check' : 'times' }}" aria-hidden="true"></i>
                                            {{ $lengkap ? 'Lengkap' : 'Tidak Lengkap' }}
                                        </span>
                                    </td>
                                    <td>
                                        @if ($sebab)
                                            <ol class="mb-0 ps-5">
                                                @foreach ($sebab as $nota)
                                                    <li>{{ $nota }}</li>
                                                @endforeach
                                            </ol>
                                        @else
                                            &mdash;
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @include('permohonan.sekretariat.saringan._pratonton_saringan')
            @endif
            <div class="d-flex justify-content-end mt-6">
                @if (!$diperbaharui && $permohonan->status == 4)
                    <a class="btn btn-primary" href="{{ url('permohonan/sekretariat/saringan/papar-tuntutan/'.$permohonan->id) }}">
                        Teruskan <i class="fas fa-arrow-right ms-2" aria-hidden="true"></i>
                    </a>
                @elseif (!$diperbaharui && $permohonan->status == 5)
                    <a class="btn btn-primary" href="{{ url('permohonan/sekretariat/saringan/senarai-permohonan') }}"><i class="fas fa-arrow-left me-2" aria-hidden="true"></i>Kembali</a>
                @else
                    <a class="btn btn-primary" href="{{ url('permohonan/sekretariat/saringan/senarai-permohonan') }}">
                        Teruskan <i class="fas fa-arrow-right ms-2" aria-hidden="true"></i>
                    </a>
                @endif
            </div>
        </div>
    </div>
</x-default-layout>
