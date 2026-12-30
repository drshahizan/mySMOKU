<x-default-layout>
<head>

	<style>
		/* Some custom styles to beautify this example */
		.bs-example{
			margin: 60px 0;
		}
		button{
			margin-right: 30px;
		}
		i{
			font-size: 22px;
		}

		#kt_create_account_stepper .stepper-icon { background-color: #f4edfb; }
		#kt_create_account_stepper .stepper-number,
		#kt_create_account_stepper .stepper-check,
		#kt_create_account_stepper .current .stepper-title,
		#kt_create_account_form .section-heading h2 i { color: #531b80; }
		#kt_create_account_stepper .stepper-item.current > .stepper-wrapper {
			background-color: #f4edfb;
			border-radius: .35rem;
			box-shadow: 0 0 0 .7rem #f4edfb;
		}
		#kt_create_account_stepper .current .stepper-icon { background-color: #531b80; }
		#kt_create_account_stepper .current .stepper-number { color: white; }

		#kt_create_account_form .section-heading::after {
			content: "";
			display: block;
			position: relative;
			top: 1rem;
			border-bottom: 1px solid #e3daeb;
		}
		#kt_create_account_form :is(.form-control, .form-select, .select2-selection) {
			background-color: white;
			border-color: #dad5e2;
		}
		#kt_create_account_form :is(.form-control, .form-select):is([readonly], :disabled),
		#kt_create_account_form .select2-container--disabled .select2-selection {
			background-color: #f5f4f8;
		}
		#kt_create_account_form :is(.form-control, .form-select, .select2-selection):focus,
		#kt_create_account_form .select2-container--open .select2-selection {
			outline: 2px solid #531b80;
			outline-offset: 1px;
		}
		#kt_create_account_form[data-review-only="true"] :is(.form-control, .form-select, .select2-selection, .form-check-input) {
			background-color: #f0f0f0;
			border-color: #dedede;
			color: #6c757d;
			opacity: 1;
			cursor: not-allowed;
		}
		#kt_create_account_form[data-review-only="true"] :is(.select2-selection__rendered, .select2-selection__placeholder) {
			color: #6c757d;
			cursor: not-allowed;
		}
		#kt_create_account_form[data-review-only="true"] .form-check-input:checked {
			background-color: #6c757d;
		}
		.sispo-docs { --purple: #531b80; container-type: inline-size; }
		.sispo-docs .doc-note {
			display: flex; gap: .8rem; align-items: baseline;
			padding: 1rem 1.2rem; border-radius: .7rem;
			background: #f6f1fb; color: #44285e; line-height: 1.6;
		}
		.sispo-docs .doc-note i, .sispo-docs .doc-link i { color: inherit; font-size: 1rem; }
		.sispo-docs .doc-link { color: var(--purple); font-weight: 600; text-decoration: underline; text-underline-offset: .18em; }
		.sispo-docs .doc-grid { overflow-x: auto; border: 1px solid #e5ddec; border-radius: .8rem; }
		.sispo-docs .doc-grid table { width: 100%; margin: 0; border: 0; }
		.sispo-docs .doc-grid :is(td, th) { padding: .75rem 1rem !important; vertical-align: middle; border: 0; overflow-wrap: anywhere; }
		.sispo-docs .doc-grid th { background: #430c69; color: white; font-weight: 600; }
		.sispo-docs .doc-grid tbody tr + tr { border-top: 1px solid #ebe5f1; }
		.sispo-docs .doc-grid textarea { min-width: 8rem; resize: vertical; }
		.sispo-docs .doc-type { font-size: 1.15rem; color: var(--purple); margin-right: .45rem; }
		.sispo-docs .doc-draft { table-layout: fixed; }
		.sispo-docs .doc-draft th:first-child { width: 32%; }
		.sispo-docs .doc-draft th:last-child { width: 26%; }
		.sispo-docs .doc-state:not(:empty) {
			display: inline-flex; align-items: center; gap: .4rem; padding: .3rem .65rem;
			border-radius: 2rem; font-size: .92rem; font-weight: 600; background: #f0e6fb; color: var(--purple);
		}
		.sispo-docs .doc-state:not(:empty)::before { content: ""; background: currentColor; border-radius: 50%; width: .48rem; height: .48rem; }
		.sispo-docs .doc-actions { display: flex; flex-wrap: wrap; gap: .65rem 1rem; align-items: center; font-size: .95rem; }
		.sispo-docs .doc-picker {
			position: relative; display: inline-flex; align-items: center; gap: .45rem;
			background: var(--purple); color: white; padding: .55rem .8rem; border-radius: .5rem;
			overflow: hidden; font-weight: 600; margin: 0;
		}
		.sispo-docs .doc-picker:hover { background: #390e60; }
		.sispo-docs .doc-picker:focus-within { outline: 2px solid var(--purple); outline-offset: 2px; }
		.sispo-docs .doc-picker i { font-size: .95rem; color: inherit; }
		.sispo-docs .doc-picker input { position: absolute; inset: 0; width: 100%; height: 100%; opacity: 0; cursor: pointer; }
		.sispo-docs .doc-picker input::file-selector-button { cursor: pointer; }
		.sispo-docs .doc-filename:not(:empty) { display: block; margin: .5rem 0; color: #40384d; }
		@container (max-width: 580px) {
			.sispo-docs .doc-draft thead { position: absolute; clip-path: inset(50%); width: 1px; height: 1px; overflow: hidden; }
			.sispo-docs .doc-draft :is(tbody, tr, td) { display: block; width: 100%; }
			.sispo-docs .doc-draft td { padding: .5rem 1rem !important; }
			.sispo-docs .doc-draft tr { padding: .65rem 0; }
			.sispo-docs .doc-draft td:last-child::before { content: "Catatan"; display: block; margin-bottom: .3rem; }
		}
	</style>
</head>

<!--begin::Page title-->
<div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
	<!--begin::Title-->
	<h1 class="page-heading d-flex text-dark fw-bold fs-3 flex-column justify-content-center my-0">Permohonan</h1>
	<!--end::Title-->
	<!--begin::Breadcrumb-->
	<ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
		<!--begin::Item-->
		<li class="breadcrumb-item text-dark">
			<span class="text-dark text-hover-primary" style="color:darkblue">Permohonan</span>
		</li>
		<!--end::Item-->
		<!--begin::Item-->
		<li class="breadcrumb-item">
			<span class="bullet bg-gray-400 w-5px h-2px"></span>
		</li>
		<!--end::Item-->
		<!--begin::Item-->
		<li class="breadcrumb-item text-dark" style="color:darkblue">Borang Permohonan Baru</li>
		<!--end::Item-->
	</ul>
	<!--end::Breadcrumb-->
</div>
<!--end::Page title-->
<br>
<!--begin::Stepper-->
<div class="stepper stepper-pills stepper-column d-flex flex-column flex-xl-row flex-row-fluid gap-10" id="kt_create_account_stepper">
	<!--begin::Aside-->
	<div class="card d-flex justify-content-center justify-content-xl-start flex-row-auto w-100 w-xl-300px w-xxl-400px">
		<!--begin::Wrapper-->
		<div class="card-body px-6 px-lg-10 px-xxl-15 py-20">
			<!--begin::Nav-->
			@php
				$langkah = [
					['Maklumat Peribadi', 'Profil Pemohon'],
					['Maklumat Ibu Bapa / Penjaga', 'Butiran Waris'],
					['Maklumat Akademik', 'Butiran Pengajian'],
					['Maklumat Tuntutan', 'Elaun Wang Saku'],
					['Dokumen', 'Dokumen Sokongan'],
					['Perakuan', 'Semakan dan Pengesahan'],
					['Hantar', 'Permohonan Selesai'],
				];
			@endphp
			<div class="stepper-nav{{ $baharu ? '' : ' flex-center flex-wrap mb-10' }}">
				@foreach ($langkah as [$tajuk, $penerangan])
					<div @class(['stepper-item', 'mx-8 my-4' => !$baharu, 'current' => $loop->first, 'mark-completed' => $baharu && $loop->last])
						 data-kt-stepper-element="nav" @unless($baharu) data-kt-stepper-action="step" @endunless>
						<div class="stepper-wrapper{{ $baharu ? '' : ' d-flex align-items-center' }}">
							<div class="stepper-icon w-40px h-40px">
								<i class="stepper-check {{ $baharu ? 'ki-duotone ki-check fs-2' : 'fas fa-check' }}"></i>
								<span class="stepper-number">{{ $loop->iteration }}</span>
							</div>
							<div class="stepper-label">
								<h3 class="stepper-title">{{ $tajuk }}</h3>
								<div class="stepper-desc{{ $baharu ? ' fw-semibold' : '' }}">{{ $penerangan }}</div>
							</div>
						</div>
						@unless ($loop->last)
							<div class="stepper-line h-40px"></div>
						@endunless
					</div>
				@endforeach
			</div>
            <!--end::Nav-->
		</div>
		<!--end::Wrapper-->
	</div>
	<!--end::Aside-->
		<!--begin::Content-->
		<div class="card d-flex flex-row-fluid flex-center">
			<!--begin::Form-->
			<form id="kt_create_account_form" @if ($dikunci) data-review-only="true" @endif action="{{ route('permohonan.hantar') }}" method="post" class="card-body py-20 w-100 mw-xl-700px px-9" enctype="multipart/form-data">


				<!--begin::Step 1-->
				<div class="current" data-kt-stepper-element="content">
				@csrf
					<!--begin::Wrapper-->
					<div class="w-100">
						<!--begin::Heading-->
						<div class="pb-10 pb-lg-15 section-heading">
							<!--begin::Title-->
							<h2 class="fw-bold text-dark"><i class="fas fa-user me-3" aria-hidden="true"></i>Maklumat Peribadi</h2>
							<!--end::Title-->
							<!--begin::Notice-->
							<div class="text-muted fw-semibold fs-6">Profil Diri</div>
							<!--end::Notice-->
						</div>
						<!--end::Heading-->
						<!--begin::Input group-->
						<div class="mb-10 fv-row">
							<!--begin::Label-->
							<label class="form-label mb-3">Nama</label>
							<!--end::Label-->
							<!--begin::Input-->
							<input type="text" class="form-control form-control-lg form-control-solid"  id="nama_pelajar" name="nama_pelajar" placeholder="" value="{{$butiranPelajar->nama}}" readonly/>
							<!--end::Input-->
						</div>
						<!--end::Input group-->
						<!--begin::Input group-->
						<div class="row mb-10">
							<!--begin::Col-->
							<div class="col-md-4 fv-row">
								<!--begin::Label-->
								<label class=" fs-6 fw-semibold form-label mb-2">No. Kad Pengenalan</label>
								<!--end::Label-->
								<!--begin::Row-->
								<div class="row fv-row">
									<!--begin::Col-->
									<div class="col-12">
										<input type="text" class="form-control form-control-lg form-control-solid" maxlength="12" id="no_kp" name="no_kp" placeholder="" value="{{$butiranPelajar->no_kp}}" readonly/>
									</div>
									<!--end::Col-->
								</div>
								<!--end::Row-->
							</div>
							<div class="col-md-3 fv-row">
								<!--begin::Label-->
								<label class=" fs-6 fw-semibold form-label mb-2">Tarikh Lahir</label>
								<!--end::Label-->
								<!--begin::Row-->
								<div class="row fv-row">
									<!--begin::Col-->
									<div class="col-12">
										<!--begin::Input-->
										<input type="date" data-date-autoclose="true" class="form-control form-control-solid" placeholder="" id="tkh_lahir" name="tkh_lahir" value="{{$butiranPelajar->tarikh_lahir}}" readonly/>
										<!--end::Input-->
									</div>
								</div>
							</div>
							<div class="col-md-3 fv-row">
								<!--begin::Label-->
								<label class=" fs-6 fw-semibold form-label mb-2">Jantina</label>
								<!--end::Label-->
								<!--begin::Input wrapper-->
								<div class="col-12">
									<!--begin::Input-->
									<select id="jantina" name="jantina" class="form-select form-select-lg form-select-solid" data-control="select2" data-placeholder="Pilih" data-hide-search="true" data-placeholder="Pilih" {{ $dikunci ? 'disabled' : '' }}>
										<option value="{{ $butiranPelajar->kod_jantina }}">{{ $butiranPelajar->jantina }}</option>
									</select>
									<!--end::Input-->
								</div>
								<!--end::Input wrapper-->
							</div>
							<div class="col-md-2 fv-row">
								<label class=" fs-6 fw-semibold form-label mb-2">Umur</label>
								<!--end::Label-->
								<div class="row fv-row">
									<!--begin::Input wrapper-->
									<div class="col-12">
										<!--begin::Input-->
										<input type="text" class="form-control form-control-solid" id="umur" name="umur" placeholder="" value="{{$butiranPelajar->umur}}" readonly/>
										<!--end::Input-->
									</div>
									<!--end::Input wrapper-->
								</div>
							</div>
							<!--end::Col-->
						</div>
						<!--end::Input group-->
						<!--begin::Input group-->
						<div class="row mb-10">
							<div class="col-md-4 fv-row">
								<!--begin::Label-->
								<label class=" fs-6 fw-semibold form-label mb-2">Negeri Lahir</label>
								<!--end::Label-->
								<!--begin::Row-->
								<div class="row fv-row">
									<!--begin::Col-->
									<div class="col-12">
										<!--begin::Input-->
										<select id="negeri_lahir" name="negeri_lahir" class="form-select form-select-lg form-select-solid js-example-basic-single"  data-control="select2" data-hide-search="true" data-placeholder="Pilih" {{ $dikunci ? 'disabled' : '' }}>
										@if ($baharu) <option></option> @endif
											@foreach ($negeri as $negerilahir)
											<option value="{{$negerilahir->id}}" {{$butiranPelajar->negeri_lahir == $negerilahir->id ? 'selected' : ''}}>{{ $negerilahir->negeri}}</option>
											@endforeach
										</select>

										<!--end::Input-->
									</div>
								</div>
							</div>
							<div class="col-md-4 fv-row">
								<!--begin::Label-->
								<label class="fs-6 fw-semibold form-label mb-2">Keturunan</label>
								<!--end::Label-->
								<!--begin::Input wrapper-->
								<div class="col-12">
									<!--begin::Input-->
									<select id='keturunan' name='keturunan' class="form-select form-select-lg form-select-solid js-example-basic-single"  data-control="select2" data-hide-search="true" data-placeholder="Pilih" {{ $dikunci ? 'disabled' : '' }}>
										<option value="">Pilih</option>
										@foreach ($keturunan as $keturunan)
										<option value="{{ $baharu ? $keturunan->kod_keturunan : $keturunan->id }}" {{$butiranPelajar->kod_keturunan == $keturunan->id ? 'selected' : ''}}>{{ strtoupper($keturunan->keturunan)}}</option>
										@endforeach
									</select>
									<!--end::Input-->
								</div>
								<!--end::Input wrapper-->
							</div>
							<div class="col-md-4 fv-row">
								<!--begin::Label-->
								<label class=" fs-6 fw-semibold form-label mb-2">Agama</label>
								<!--end::Label-->
								<!--begin::Input wrapper-->
								<div class="col-12">
									<!--begin::Input-->
									<select id="agama" name="agama" class="form-select form-select-lg form-select-solid js-example-basic-single" data-control="select2" data-hide-search="true" data-placeholder="Pilih" {{ $dikunci ? 'disabled' : '' }} >
										<option value="">Pilih</option>
										@foreach ($agama as $agama)
											<option value="{{$agama->id}}" {{$butiranPelajar->agama == $agama->id ? 'selected' : ''}}>{{ $agama->agama}}</option>
										@endforeach

									</select>

									<!--end::Input-->
								</div>
								<!--end::Input wrapper-->
							</div>
						</div>
						<!--end::Input group-->
						<!--begin::Input group-->
						<div class="fv-row mb-10">
							<!--end::Label-->
							<label class="form-label">Alamat Tetap</label>
							<!--end::Label-->
							<!--begin::Input-->
							<textarea id="alamat_tetap" name="alamat_tetap" class="form-control form-control-lg form-control-solid" rows="2" style="text-transform: uppercase;" {{ $dikunci ? 'readonly' : '' }} style="text-transform: uppercase;">{{$butiranPelajar->alamat_tetap_baru}}</textarea>
							<!--end::Input-->
						</div>
						<div class="row mb-10">
							<div class="col-md-5 fv-row">
								<!--begin::Label-->
								<label class=" fs-6 fw-semibold form-label mb-2">Negeri</label>
								<!--end::Label-->
								<!--begin::Input wrapper-->
								<div class="col-12">
									<!--begin::Input-->
									<input type="hidden" class="form-control form-control-solid" placeholder="" id="alamat_negeri" @unless($baharu) name="alamat_negeri" @endunless value="{{$butiranPelajar->alamat_tetap_negeri}}" />
									<select id="alamat_tetap_negeri" name="alamat_tetap_negeri" class="form-select form-select-lg form-select-solid js-example-basic-single"  data-control="select2" data-hide-search="true" {{ $dikunci ? 'disabled' : '' }}>
										<option value="">Pilih</option>
										@foreach ($negeri as $negeritetap)
										<option value="{{$negeritetap->id}}" {{$butiranPelajar->alamat_tetap_negeri == $negeritetap->id ? 'selected' : ''}}>{{ $negeritetap->negeri}}</option>
										@endforeach
									</select>
									<!--end::Input-->
								</div>
								<!--end::Input wrapper-->
							</div>
							<div class="col-md-4 fv-row">
								<!--begin::Label-->
								<label class=" fs-6 fw-semibold form-label mb-2">Bandar
								</label>
								<!--end::Label-->
								<!--begin::Input wrapper-->
								<div class="col-12">
									<!--begin::Input-->
									<input type="hidden" class="form-control form-control-solid" placeholder="" id="alamat_bandar" @unless($baharu) name="alamat_bandar" @endunless value="{{$butiranPelajar->alamat_tetap_bandar}}" />
									<select id='alamat_tetap_bandar' name='alamat_tetap_bandar' class="form-select form-select-lg form-select-solid js-example-basic-single" data-placeholder="Pilih"  data-control="select2" data-hide-search="true" {{ $dikunci ? 'disabled' : '' }}>
										@if ($baharu && $butiranPelajar->alamat_tetap_bandar)
											<option value="{{ $butiranPelajar->alamat_tetap_bandar }}">{{ $butiranPelajar->bandar_asal }}</option>
										@else
											<option></option>
										@endif
									</select>
									<!--end::Input-->
								</div>
								<!--end::Input wrapper-->
							</div>
							<div class="col-md-3 fv-row">
								<!--begin::Label-->
								<label class=" fs-6 fw-semibold form-label mb-2">Poskod
								</label>
								<!--end::Label-->
								<!--begin::Input wrapper-->
								<div class="col-12">
									<!--begin::Input-->
									<input type="text" maxlength="5" class="form-control form-control-solid" id="alamat_tetap_poskod" name="alamat_tetap_poskod" placeholder="" value="{{$butiranPelajar->alamat_tetap_poskod}}" {{ $dikunci ? 'readonly' : '' }}/>
									<!--end::Input-->
								</div>
								<!--end::Input wrapper-->
							</div>
						</div>
						<!--end::Input group-->
						{{-- <div class="row mb-10">
							<div class="col-md-7 fv-row">
								<!--begin::Label-->
								<label class=" fs-6 fw-semibold form-label mb-2">Parlimen (Jika ada)</label>
								<!--end::Label-->
								<!--begin::Input wrapper-->
								<div class="col-12">
									<!--begin::Input-->
									<input type="hidden" class="form-control form-control-solid" placeholder="" id="parlimen_asal" name="parlimen_asal" value="{{$butiranPelajar->id_parlimen}}" />
									<select id='parlimen' name='parlimen' class="form-select form-select-lg form-select-solid js-example-basic-single" data-placeholder="Pilih" data-control="select2" data-hide-search="true" {{ $dikunci ? 'disabled' : '' }}>
										<option></option>
									</select>
									<!--end::Input-->
								</div>
								<!--end::Input wrapper-->
							</div>
							<div class="col-md-5 fv-row" id="divdun">
								<!--begin::Label-->
								<label class=" fs-6 fw-semibold form-label mb-2">DUN (Jika ada)</label>
								<!--end::Label-->
								<!--begin::Input wrapper-->
								<div class="col-12">
									<!--begin::Input-->
									<input type="hidden" class="form-control form-control-solid" placeholder="" id="dunn" name="dunn" value="{{$butiranPelajar->dun}}" />
									<select id="dun" name="dun" class="form-select form-select-lg form-select-solid js-example-basic-single" data-placeholder="Pilih" data-control="select2" data-hide-search="true" {{ $dikunci ? 'disabled' : '' }}>
										<option></option>
									</select>
									<!--end::Input-->
								</div>
								<!--end::Input wrapper-->
							</div>
						</div> --}}
							<!--begin::Alamat Surat-->
							<div class="fv-row mb-10">
								<!--end::Label-->
								<label class="form-label">Alamat Surat Menyurat</label>
								<!--end::Label-->
								<!--begin::Input group-->
								<div class="fv-row mb-7">
									<!--begin::Wrapper-->
									<div class="d-flex flex-stack">
										<!--begin::Label-->
										<div class="me-5">
											<!--begin::Input-->
											<input class="form-check-input" id="sama" name="sama" onclick="myFunction()" type="checkbox" @disabled($dikunci) value="1" @if(!$baharu && filled($butiranPelajar->alamat_surat_baru) && filled($butiranPelajar->alamat_tetap_baru) && $butiranPelajar->alamat_surat_baru === $butiranPelajar->alamat_tetap_baru) checked @endif />
											<!--end::Input-->
											<!--begin::Label-->
											<label class="form-label">Sama seperti Alamat Tetap</label>
											<!--end::Label-->
										</div>
										<!--end::Label-->
									</div>
									<!--begin::Wrapper-->
								</div>
								<!--end::Input group-->
								<!--begin::Input-->
								<textarea id="alamat_surat_menyurat" name="alamat_surat_menyurat" class="form-control form-control-lg form-control-solid" rows="2" style="text-transform: uppercase;" {{ $dikunci ? 'readonly' : '' }}>{{$butiranPelajar->alamat_surat_baru}}</textarea>
								<!--end::Input-->
							</div>
							<div class="row mb-10">
								<div class="col-md-5 fv-row">
									<!--begin::Label-->
									<label class=" fs-6 fw-semibold form-label mb-2">Negeri</label>
									<!--end::Label-->
									<!--begin::Input wrapper-->
									<div class="col-12">
										<!--begin::Input-->
										<select id="alamat_surat_negeri" name="alamat_surat_negeri" class="form-select form-select-lg form-select-solid js-example-basic-single"  data-control="select2" data-hide-search="true" {{ $dikunci ? 'disabled' : '' }}>
											<option value="">Pilih</option>
											@foreach ($negeri as $negerisurat)
											<option value="{{$negerisurat->id}}" {{$butiranPelajar->alamat_surat_negeri == $negerisurat->id ? 'selected' : ''}}>{{ $negerisurat->negeri}}</option>
											@endforeach
										</select>
										<!--end::Input-->
									</div>
									<!--end::Input wrapper-->
								</div>
								<div class="col-md-4 fv-row">
									<!--begin::Label-->
									<label class=" fs-6 fw-semibold form-label mb-2">Bandar</label>
									<!--end::Label-->
									<!--begin::Input wrapper-->
									<div class="col-12">
										<!--begin::Input-->
										<select id='alamat_surat_bandar' name='alamat_surat_bandar' class="form-select form-select-lg form-select-solid js-example-basic-single"  data-control="select2" data-hide-search="true" {{ $dikunci ? 'disabled' : '' }}>
											<option value="">Pilih</option>
											@foreach ($bandar as $bandarsurat)
											<option value="{{$bandarsurat->id}}" {{$butiranPelajar->alamat_surat_bandar == $bandarsurat->id ? 'selected' : ''}}>{{ $bandarsurat->bandar}}</option>
											@endforeach
										</select>
										<!--end::Input-->
									</div>
									<!--end::Input wrapper-->
								</div>
								<div class="col-md-3 fv-row">
									<!--begin::Label-->
									<label class=" fs-6 fw-semibold form-label mb-2">Poskod</label>
									<!--end::Label-->
									<!--begin::Input wrapper-->
									<div class="col-12">
										<!--begin::Input-->
										<input type="text" maxlength="5" class="form-control form-control-solid" id="alamat_surat_poskod" name="alamat_surat_poskod" placeholder="" value="{{$butiranPelajar->alamat_surat_poskod}}" {{ $dikunci ? 'readonly' : '' }}/>
										<!--end::Input-->
									</div>
									<!--end::Input wrapper-->
								</div>
							</div>
						<!--end::Input group-->
						<div class="row mb-10">
							<div class="col-md-5 fv-row">
								<!--begin::Label-->
								<label class=" fs-6 fw-semibold form-label mb-2">Alamat E-mel</label>
								<!--end::Label-->
								<!--begin::Input wrapper-->
								<div class="col-12">
									<!--begin::Input-->
									<input type="text" class="form-control form-control-solid" id="emel" name="emel" placeholder="" value="{{$butiranPelajar->emel}}" {{ $dikunci ? 'readonly' : '' }}/>
									<!--end::Input-->
								</div>
								<!--end::Input wrapper-->
							</div>
							<div class="col-md-4 fv-row">
								<!--begin::Label-->
								<label class=" fs-6 fw-semibold form-label mb-2">No. Tel Bimbit</label>
								<!--end::Label-->
								<!--begin::Input wrapper-->
								<div class="col-12">
									<!--begin::Input-->
									<input type="text" maxlength="12" class="form-control form-control-solid" id="tel_bimbit" name="tel_bimbit" placeholder="" value="{{str_replace('-', '', $butiranPelajar->tel_bimbit_baru)}}" {{ $dikunci ? 'readonly' : '' }}/>
									<!--end::Input-->
								</div>
								<!--end::Input wrapper-->
							</div>
							<div class="col-md-3 fv-row">
								<!--begin::Label-->
								<label class=" fs-6 fw-semibold form-label mb-2">No. Tel Rumah
								</label>
								<!--end::Label-->
								<!--begin::Input wrapper-->
								<div class="col-12">
									<!--begin::Input-->
									<input type="text" maxlength="12" class="form-control form-control-solid" id="tel_rumah" name="tel_rumah" placeholder="" value="{{str_replace('-', '', $butiranPelajar->tel_rumah_baru)}}" {{ $dikunci ? 'readonly' : '' }}/>
									<!--end::Input-->
								</div>
								<!--end::Input wrapper-->
							</div>
						</div>
						<!--end::Input group-->
						<!--end::Input group-->
						<div class="row mb-10">
							<div class="col-md-4 fv-row">
								<!--begin::Label-->
								<label class=" fs-6 fw-semibold form-label mb-2">Status Pekerjaan</label>
								<!--end::Label-->
								<!--begin::Input wrapper-->
								<div class="col-12">
									<!--begin::Input-->
									<select id="status_pekerjaan" name="status_pekerjaan" @if($baharu) required @endif class="form-select form-select-solid" data-control="select2" data-hide-search="true" data-placeholder="Pilih" {{ $dikunci ? 'disabled' : '' }}>
										<option></option>
										<option value="TIDAK BEKERJA" {{$butiranPelajar->status_pekerjaan_baru == "TIDAK BEKERJA" ? 'selected' : ''}}>TIDAK BEKERJA</option>
										<option value="BEKERJA" {{$butiranPelajar->status_pekerjaan_baru == "BEKERJA" ? 'selected' : ''}}>BEKERJA</option>
									</select>
									<!--end::Input-->
								</div>
								<!--end::Input wrapper-->
							</div>
							<div class="col-md-4 fv-row" id="div_pekerjaan">
								<!--begin::Label-->
								<label class=" fs-6 fw-semibold form-label mb-2">Pekerjaan
								</label>
								<!--end::Label-->
								<!--begin::Input wrapper-->
								<div class="col-12">
									<!--begin::Input-->
									<input type="text" class="form-control form-control-solid" id="pekerjaan" name="pekerjaan" placeholder="" value="{{$butiranPelajar->pekerjaan_baru}}" {{ $dikunci ? 'readonly' : '' }}/>
									<!--end::Input-->
								</div>
								<!--end::Input wrapper-->
							</div>
							<div class="col-md-4 fv-row" id="div_pendapatan">
								<!--begin::Label-->
								<label class=" fs-6 fw-semibold form-label mb-2">Pendapatan
								</label>
								<!--end::Label-->
								<!--begin::Input wrapper-->
								<div class="col-12">
									<!--begin::Input-->
									<input type="number" class="form-control form-control-solid" id="pendapatan" name="pendapatan" placeholder="" value="{{$butiranPelajar->pendapatan_baru}}" {{ $dikunci ? 'readonly' : '' }}/>
									<!--end::Input-->
								</div>
								<!--end::Input wrapper-->
							</div>
						</div>
						<!--end::Input group-->
						<!--end::Input group-->
						<div class="row mb-10">

							<div class="separator my-14"></div>
							<div class="pb-10 pb-lg-15 section-heading">
								<!--begin::Title-->
								<h2 class="fw-bold text-dark"><i class="fas fa-wheelchair me-3" aria-hidden="true"></i>Maklumat Sistem Maklumat Orang Kurang Upaya (SMOKU)</h2>
								<!--end::Title-->
								<!--begin::Notice-->
								<div class="text-muted fw-semibold fs-6">Jabatan Kebajikan Malaysia</div>
								<!--end::Notice-->
							</div>
							<div class="row mb-10">
								<div class="col-md-6 fv-row">
									<!--begin::Label-->
									<label class=" fs-6 fw-semibold form-label mb-2">No. JKM
									</label>
									<!--end::Label-->
									<!--begin::Input wrapper-->
									<div class="col-12">
										<!--begin::Input-->
										<input type="text" class="form-control form-control-solid" id="no_daftar_oku" name="no_daftar_oku" placeholder="" value="{{$butiranPelajar->no_daftar_oku}}"  readonly/>
										<!--end::Input-->
									</div>
									<!--end::Input wrapper-->
								</div>
								<div class="col-md-6 fv-row">
									<!--begin::Label-->
									<label class="fs-6 fw-semibold form-label mb-2">Kategori Kecacatan
									</label>
									<!--end::Label-->
									<!--begin::Input wrapper-->
									<div class="col-12">
										<!--begin::Input-->
										<input type="text" class="form-control form-control-solid" placeholder="" value="{{$butiranPelajar->kecacatan}}" readonly/>
										<input type="hidden" class="form-control form-control-solid" id="kecacatan" name="kecacatan" placeholder="" value="{{$butiranPelajar->kod_oku}}" readonly/>
										<!--end::Input-->
									</div>
									<!--end::Input wrapper-->
								</div>
							</div>
							<!--end::Input group-->
							<!--begin::Input group-->
							<div class="separator my-14"></div>
							<div class="pb-10 pb-lg-15 section-heading">
								<!--begin::Title-->
								<h2 class="fw-bold text-dark"><i class="fas fa-university me-3" aria-hidden="true"></i>Maklumat Perbankan</h2>
								<!--end::Title-->
								<!--begin::Notice-->
								<div class="text-muted fw-semibold fs-6">Bank Islam</div>
								<div class="fw-semibold fs-4" style="color: red">*Pemberian bantuan hanya akan dilaksanakan melalui akaun <strong>Bank Islam SAHAJA.</strong></div>
								<div class="fw-semibold fs-4" style="color: red">*Mohon pastikan akaun yang dikemukakan adalah akaun <strong>Bank Islam</strong> yang aktif.</div>
								<div class="fw-semibold fs-4" style="color: red">*Selain akaun <strong>Bank Islam</strong> tidak akan diproses.</div>
								<!--end::Notice-->
							</div>
							<div class="col-md-6 fv-row">
								<!--begin::Label-->
								<label class=" fs-6 fw-semibold form-label mb-2">No. Akaun Bank</label>&nbsp;
								<td>
									<span data-bs-toggle="tooltip" data-bs-trigger="hover" title="16113020138680">
										<i class="fa-solid fa-circle-info" style="color: rgb(18, 178, 231);"></i>
									</span>
								</td>
								<!--end::Label-->
								<!--begin::Input wrapper-->
								<div class="col-12">
									<!--begin::Input-->
									<input type="text" class="form-control form-control-solid" maxlength="14" id="no_akaun_bank" name="no_akaun_bank" placeholder="" value="{{ $butiranPelajar->no_akaun_bank }}" {{ $dikunci ? 'readonly' : '' }}/>
									<!--end::Input-->
								</div>
								<!--end::Input wrapper-->
							</div>
						</div>
						<!--end::Input group-->
					</div>
					<!--end::Wrapper-->
				</div>
				<!--e.nd::Step 1-->

				<!--begin::Step 2-->
				<div data-kt-stepper-element="content">
				@csrf
					<!--begin::Wrapper-->
					<div class="w-100">
						<!--begin::Heading-->
						<div class="pb-10 pb-lg-15 section-heading">
							<!--begin::Title-->
							<h2 class="fw-bold text-dark"><i class="fas fa-users me-3" aria-hidden="true"></i>Maklumat Ibu Bapa / Penjaga</h2>
							<!--end::Title-->
							<!--begin::Notice-->
							<div class="text-muted fw-semibold fs-6">Profil Ibu Bapa / Penjaga</div>
							<!--end::Notice-->
						</div>
						<!--end::Heading-->
						<!--begin::Input group-->
						<div class="mb-10 fv-row">
							<!--begin::Label-->
							<label class="form-label mb-3">Nama</label>
							<!--end::Label-->
							<!--begin::Input-->
							<input type="text" class="form-control form-control-lg form-control-solid" id="nama_waris" name="nama_waris" style="text-transform: uppercase;" placeholder="" value="{{strtoupper($butiranPelajar->nama_waris)}}" {{ $dikunci ? 'readonly' : '' }}/>
							<!--end::Input-->
						</div>
						<div class="row mb-10">
							<!--begin::Col-->
							<div class="col-md-6 fv-row">
								<!--begin::Label-->
								<label class=" fs-6 fw-semibold form-label mb-2">No. Kad Pengenalan</label>
								<!--end::Label-->
								<!--begin::Row-->
								<div class="row fv-row">
									<!--begin::Col-->
									<div class="col-12">
										<input type="text" class="form-control form-control-lg form-control-solid" maxlength="12" id="no_kp_waris" name="no_kp_waris" placeholder="" value="{{$butiranPelajar->no_kp_waris}}" {{ $dikunci ? 'readonly' : '' }}/>
									</div>
									<!--end::Col-->
								</div>
								<!--end::Row-->
							</div>
							<div class="col-md-6 fv-row">
								<!--begin::Label-->
								<label class=" fs-6 fw-semibold form-label mb-2">No. Pasport (Jika ada)</label>
								<!--end::Label-->
								<!--begin::Row-->
								<div class="row fv-row">
									<!--begin::Col-->
									<div class="col-12">
										<input type="text" maxlength="9" class="form-control form-control-lg form-control-solid" id="no_pasport_waris" name="no_pasport_waris" placeholder="" value="{{$butiranPelajar->no_pasport_waris}}" {{ $dikunci ? 'readonly' : '' }}/>
									</div>
									<!--end::Col-->
								</div>
								<!--end::Row-->
							</div>
						</div>
						<div class="row mb-10">
							<!--begin::Label-->
							<div class="col-md-6 fv-row">
								<label class="form-label mb-6">Hubungan</label>
								<select id="hubungan_waris" name="hubungan_waris" class="form-select form-select-lg form-select-solid hubungan_waris" data-control="select2" data-placeholder="Pilih" {{ $dikunci ? 'disabled' : '' }}>
								@if ($baharu) <option></option> @endif
									@foreach ($hubungan as $hubungan)
										<option value="{{$hubungan->kod_hubungan}}" {{$butiranPelajar->hubungan_waris == $hubungan->kod_hubungan ? 'selected' : ''}}>{{ $hubungan->hubungan}}</option>
									@endforeach
								</select>
							</div>
							<div class="col-md-6 fv-row">
								<!--begin::Label-->
								<label class="form-label mb-6">No. Tel Bimbit</label>
								<!--end::Label-->
								<!--begin::Input-->
								<input type="text" maxlength="12" class="form-control form-control-solid" id="tel_bimbit_waris" name="tel_bimbit_waris" placeholder="" value="{{str_replace('-', '', $butiranPelajar->tel_bimbit_waris)}}"  {{ $dikunci ? 'readonly' : '' }}/>
								<!--end::Input-->
							</div>

						</div>
						<!--end::Input group-->
						<div class="row mb-10" id="div_waris_lain">
							<div class="col-md-6 fv-row">
								<!--begin::Label-->
								<label class="form-label mb-6">(Jika Lain-lain) Sila Nyatakan:</label>
								<!--end::Label-->
								<!--begin::Input-->
								<input type="text" class="form-control form-control-lg form-control-solid" id="hubungan_lain_waris" name="hubungan_lain_waris" placeholder="" value="{{$butiranPelajar->hubungan_lain_waris}}" {{ $dikunci ? 'readonly' : '' }}/>
								<!--end::Input-->
							</div>

						</div>
						<!--begin::Input group-->
						<div class="fv-row mb-10">
							<!--end::Label-->
							<label class="form-label">Alamat Tetap</label>
							<!--end::Label-->
							<!--begin::Input group-->
							<div class="fv-row mb-7">
								<!--begin::Wrapper-->
								<div class="d-flex flex-stack">
									<!--begin::Label-->
									<div class="me-5">
										<!--begin::Input-->
										<input class="form-check-input" id="sama_waris" name="sama_waris" onclick="alamatWaris()" type="checkbox" @disabled($dikunci) value="1" @if(!$baharu && $butiranPelajar->alamat_waris == $butiranPelajar->alamat_tetap_baru) checked @endif/>
										<!--end::Input-->
										<!--begin::Label-->
										<label class="form-label">Sama seperti Alamat Tetap Pelajar</label>
										<!--end::Label-->
									</div>
									<!--end::Label-->
								</div>
								<!--begin::Wrapper-->
							</div>
							<!--end::Input group-->
							<!--begin::Input-->
							<textarea id="alamat_waris" name="alamat_waris" class="form-control form-control-lg form-control-solid" rows="2" style="text-transform: uppercase;" {{ $dikunci ? 'readonly' : '' }}>{{$butiranPelajar->alamat_waris}}</textarea>
							<!--end::Input-->
						</div>
						<div class="row mb-10">
							<div class="col-md-4 fv-row">
								<!--begin::Label-->
								<label class="fs-6 fw-semibold form-label mb-2">Negeri
								</label>
								<!--end::Label-->
								<!--begin::Input wrapper-->
								<div class="col-12">
									<!--begin::Input-->
									<select id="alamat_negeri_waris" name="alamat_negeri_waris" class="form-select form-select-lg form-select-solid js-example-basic-single"  data-control="select2" data-hide-search="true" {{ $dikunci ? 'disabled' : '' }}>
										<option value="">Pilih</option>
										@foreach ($negeri as $negeri)
										<option value="{{$negeri->id}}" {{$butiranPelajar->alamat_negeri_waris == $negeri->id ? 'selected' : ''}}>{{ $negeri->negeri}}</option>
										@endforeach
									</select>
									<!--end::Input-->
								</div>
								<!--end::Input wrapper-->
							</div>
							<div class="col-md-4 fv-row">
								<!--begin::Label-->
								<label class="fs-6 fw-semibold form-label mb-2">Bandar</label>
								<!--end::Label-->
								<!--begin::Input wrapper-->
								<div class="col-12">
									<!--begin::Input-->
									<select id='alamat_bandar_waris' name='alamat_bandar_waris' class="form-select form-select-lg form-select-solid js-example-basic-single"  data-control="select2" data-hide-search="true" {{ $dikunci ? 'disabled' : '' }}>
										<option value="">Pilih</option>
										@foreach ($bandar as $bandar)
										<option value="{{$bandar->id}}" {{$butiranPelajar->alamat_bandar_waris == $bandar->id ? 'selected' : ''}}>{{ $bandar->bandar}}</option>
										@endforeach
									</select>
									<!--end::Input-->
								</div>
								<!--end::Input wrapper-->
							</div>
							<div class="col-md-4 fv-row">
								<!--begin::Label-->
								<label class="fs-6 fw-semibold form-label mb-2">Poskod</label>
								<!--end::Label-->
								<!--begin::Input wrapper-->
								<div class="col-12">
									<!--begin::Input-->
									<input type="text" maxlength="5" class="form-control form-control-solid" id="alamat_poskod_waris" name="alamat_poskod_waris" placeholder="" value="{{$butiranPelajar->alamat_poskod_waris}}" {{ $dikunci ? 'readonly' : '' }}/>
									<!--end::Input-->
								</div>
								<!--end::Input wrapper-->
							</div>
						</div>
						<!--end::Input group-->

						<div class="row mb-10">
							<div class="col-md-6 fv-row">
								<!--begin::Label-->
								<label class="fs-6 fw-semibold form-label mb-2">Pekerjaan</label>
								<!--end::Label-->
								<!--begin::Input wrapper-->
								<div class="col-12">
									<!--begin::Input-->
									<input type="text" class="form-control form-control-solid" id="pekerjaan_waris" name="pekerjaan_waris" placeholder="" value="{{$butiranPelajar->pekerjaan_waris}}" {{ $dikunci ? 'readonly' : '' }}/>
									<!--end::Input-->
								</div>
								<!--end::Input wrapper-->
							</div>
							<div class="col-md-6 fv-row">
								<!--begin::Label-->
								<label class="fs-6 fw-semibold form-label mb-2">
									Pendapatan Bulanan&nbsp;
									<span data-bs-toggle="tooltip" data-bs-trigger="hover" title="Nilai tanpa .00">
										<i class="fa-solid fa-circle-info" style="color: rgb(18, 178, 231);"></i>
									</span>
								</label>
								<!--end::Label-->
								<!--begin::Input wrapper-->
								<div class="col-12">
									<!--begin::Input-->
									<input type="number" class="form-control form-control-solid" id="pendapatan_waris" name="pendapatan_waris" placeholder="RM" value="{{$butiranPelajar->pendapatan_waris}}" {{ $dikunci ? 'readonly' : '' }}/>
									<!--end::Input-->
								</div>
								<!--end::Input wrapper-->
							</div>
						</div>
						<!--end::Input group-->
					</div>
					<!--end::Wrapper-->
				</div>
				<!--end::Step 2-->

				<!--begin::Step 3-->
				<div data-kt-stepper-element="content">
				@csrf
					<!--begin::Wrapper-->
					<div class="w-100">
						<!--begin::Heading-->
						<div class="pb-10 pb-lg-15 section-heading">
							<!--begin::Title-->
							<h2 class="fw-bold text-dark"><i class="fas fa-graduation-cap me-3" aria-hidden="true"></i>Maklumat Akademik</h2>
							<!--end::Title-->
							<!--begin::Notice-->
							<div class="text-muted fw-semibold fs-6">Profil Akademik</div>
							<!--end::Notice-->
						</div>
						<!--end::Heading-->
						<!--begin::Input group-->
						<div class="d-flex flex-column mb-7 fv-row">
							<!--begin::Label-->
							<label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
								<span class="">Nama Pusat Pengajian</span>
							</label>
							<!--end::Label-->
							<select id="id_institusi" name="id_institusi" class="form-select form-select-solid js-example-basic-single" @if($baharu) required @endif data-control="select2" data-hide-search="true" data-placeholder="Pilih"  {{ $dikunci ? 'disabled' : '' }}>
								@foreach ($infoipt as $institusi)
								<option value="{{$institusi->id_institusi}}" {{$butiranPelajar->id_institusi == $institusi->id_institusi ? 'selected' : ''}}>{{ strtoupper($institusi->nama_institusi)}}</option>
								@endforeach
							</select>
						</div>
						<!--begin::Input group-->
						<div class="row mb-10">
							<div class="col-md-6 fv-row">
								<!--begin::Label-->
								<label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
									<span class="">No Pendaftaran Pelajar</span>

								</label>
								<!--end::Label-->
								<input type="text" class="form-control form-control-solid" placeholder="" id="no_pendaftaran_pelajar" name="no_pendaftaran_pelajar" value="{{$butiranPelajar->no_pendaftaran_pelajar}}" {{ $dikunci ? 'readonly' : '' }}/>
							</div>
							<!--begin::Col-->
							<div class="col-md-6 fv-row">
								<!--begin::Label-->
								<label class=" fs-6 fw-semibold form-label mb-2">Peringkat Pengajian</label>
								<!--end::Label-->
								<!--begin::Row-->
								<div class="row fv-row">
									<!--begin::Input wrapper-->
									<input type="hidden" class="form-control form-control-solid" placeholder="" id="peringkat" name="peringkat" value="{{$butiranPelajar->peringkat_pengajian}}"  {{ $dikunci ? 'disabled' : '' }}/>
									<select id="peringkat_pengajian" name="peringkat_pengajian" class="form-select form-select-solid js-example-basic-single" data-control="select2" data-hide-search="true" data-placeholder="Pilih" {{ $dikunci ? 'disabled' : '' }}>
										<option value="">Pilih</option>
									</select>
									<!--end::Input wrapper-->
								</div>
								<!--end::Row-->
							</div>
							<!--end::Col-->
						</div>
						<!--end::Input group-->

						<div class="d-flex flex-column mb-7 fv-row">
							<!--begin::Label-->
							<label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
								<span class="">Nama Kursus</span>
							</label>
							<!--end::Label-->
							<input type="hidden" class="form-control form-control-solid" placeholder="" id="nama_kursus_asal" name="nama_kursus_asal" value="{{$butiranPelajar->nama_kursus}}"  {{ $dikunci ? 'disabled' : '' }}/>
							<select id="nama_kursus" name="nama_kursus" class="form-select form-select-solid js-example-basic-single" data-control="select2" data-hide-search="true" data-placeholder="Pilih" {{ $dikunci ? 'disabled' : '' }}>
								<option value="">Pilih</option>
							</select>
						</div>
						<!--end::Input group-->

						<div class="row mb-10">
							<div class="col-md-6 fv-row">
								<!--begin::Label-->
								<label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">Tempoh Pengajian (Tahun)</label>
								<!--end::Label-->
									<!--begin::Input wrapper-->
									<select id="tempoh_pengajian" name="tempoh_pengajian" onchange=dateCheck() class="form-select form-select-solid" data-placeholder="Pilih" data-control="select2" data-hide-search="true" required {{ $dikunci ? 'disabled' : '' }}>
										<option></option>
										@if(empty($butiranPelajar->tempoh_pengajian))
											@for($i = 1; $i <= 4; $i += 0.5)
												<option value="{{ ($i == (int)$i) ? (int)$i : $i }}">{{ ($i == (int)$i) ? (int)$i : number_format($i, 1) }}</option>
											@endfor
										@else
											@for($i = 1; $i <= 4; $i += 0.5)
												@if($butiranPelajar->tempoh_pengajian == ($i == (int)$i ? (int)$i : number_format($i, 1)))
													<option value="{{ ($i == (int)$i) ? (int)$i : $i }}" selected>{{ ($i == (int)$i) ? (int)$i : number_format($i, 1) }}</option>
												@else
													<option value="{{ ($i == (int)$i) ? (int)$i : $i }}">{{ ($i == (int)$i) ? (int)$i : number_format($i, 1) }}</option>
												@endif
											@endfor
										@endif
									</select>
									<!--end::Input wrapper-->
							</div>
							<!--end::Col-->
							<div class="col-md-6 fv-row">
								<!--begin::Label-->
								<label class=" fs-6 fw-semibold form-label mb-2">Bilangan Bulan Persemester</label>
								<!--end::Label-->
								<!--begin::Row-->
								<div class="row fv-row">
									<!--begin::Input wrapper-->
										<select id="bil_bulan_per_sem" name="bil_bulan_per_sem" class="form-select form-select-solid" data-placeholder="Pilih" data-control="select2" data-hide-search="true" {{ $dikunci ? 'disabled' : '' }}>
										@if ($baharu) <option></option> @endif
											<option value="4" {{$butiranPelajar->bil_bulan_per_sem == "4" ? 'selected' : ''}}>4</option>
											<option value="6" {{$butiranPelajar->bil_bulan_per_sem == "6" ? 'selected' : ''}}>6</option>
										</select>
									<!--end::Input wrapper-->
								</div>
								<!--end::Row-->
							</div>
						</div>

						<!--begin::Input group-->
						<div class="row mb-10">
							<div class="col-md-6 fv-row">
								<!--begin::Label-->
								<label class="fs-6 fw-semibold form-label mb-2">
									Sesi Pengajian Semasa&nbsp;
									<span data-bs-toggle="tooltip" data-bs-trigger="hover" title="2023/2024">
										<i class="fa-solid fa-circle-info" style="color: rgb(18, 178, 231);"></i>
									</span>
								</label>
								<!--end::Label-->
									<!--begin::Input wrapper-->
									<select id="sesi" name="sesi" class="form-select form-select-solid" data-placeholder="Pilih" data-control="select2" data-hide-search="true" {{ $dikunci ? 'disabled' : '' }}>
										<option></option>
										@if(empty($butiranPelajar->sesi))
											@php
												$currentYear = date('Y');
											@endphp
											@for($year = $currentYear - 1; $year <= ($currentYear + 1); $year++)
												@php
													$sesi = $year . '/' . ($year + 1);
												@endphp
												<option value="{{ $sesi }}">{{ $sesi }}</option>
											@endfor
										@else

											<option value="{{ $butiranPelajar->sesi }}" selected>{{ $butiranPelajar->sesi }}</option>

										@endif
									</select>
									<!--end::Input wrapper-->
							</div>
							<!--end::Col-->
							<!--begin::Col-->
							<div class="col-md-6 fv-row">
								<!--begin::Label-->
								<label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">Mod Pengajian</label>
								<!--end::Label-->
								<!--begin::Input wrapper-->
								<select name="mod" id="mod" class="form-select form-select-solid" data-control="select2" data-placeholder="Pilih" data-hide-search="true" {{ $dikunci ? 'disabled' : '' }}>
									<option></option>
									@foreach ($mod as $mod)
										<option value="{{$mod->kod_mod}}" {{$butiranPelajar->mod == $mod->kod_mod ? 'selected' : ''}}>{{ $mod->mod}}</option>
									@endforeach
								</select>
								<!--end::Input wrapper-->
							</div>
							<!--end::Col-->
						</div>
						<!--end::Input group-->

						<!--begin::Input group-->
						<div class="row mb-10">
							<!--begin::Col-->
							<div class="col-md-6 fv-row">
								<!--begin::Label-->
								<label class="fs-6 fw-semibold form-label mb-2">
									Tarikh Mula Pengajian&nbsp;
									<span data-bs-toggle="tooltip" data-bs-trigger="hover" title="Sama seperti dalam surat tawaran">
										<i class="fa-solid fa-circle-info" style="color: rgb(18, 178, 231);"></i>
									</span>
								</label>
								<!--end::Label-->
								<!--begin::Input wrapper-->
								<input type="date" class="form-control form-control-solid" placeholder="" id="tarikh_mula" name="tarikh_mula" onchange=dateCheck() value="{{$butiranPelajar->tarikh_mula}}" {{ $dikunci ? 'readonly' : '' }}/>
								<!--end::Input wrapper-->
							</div>
							<!--end::Col-->
							<!--begin::Col-->
							<div class="col-md-6 fv-row">
								<!--begin::Label-->
								<label class="fs-6 fw-semibold form-label mb-2">
									Tarikh Tamat Pengajian&nbsp;
									<span data-bs-toggle="tooltip" data-bs-trigger="hover" title="Sama seperti dalam surat tawaran">
										<i class="fa-solid fa-circle-info" style="color: rgb(18, 178, 231);"></i>
									</span>
								</label>
								<!--end::Label-->
								<!--begin::Input wrapper-->
									<input type="date" class="form-control form-control-solid" placeholder="" id="tarikh_tamat" name="tarikh_tamat" value="{{$butiranPelajar->tarikh_tamat}}" {{ $dikunci ? 'readonly' : '' }}/>
								<!--end::Input wrapper-->
							</div>
							<!--end::Col-->
						</div>
						<!--end::Input group-->
						<!--begin::Input group-->
						<div class="row mb-10">
							<!--begin::Col-->
							<div class="col-md-6 fv-row">
								<!--begin::Label-->
								<label class=" fs-6 fw-semibold form-label mb-2">Semester Semasa</label>
								<!--end::Label-->
								<!--begin::Row-->
								<div class="row fv-row">
									<!--begin::Input wrapper-->
										<select id="sem_semasa" name="sem_semasa" class="form-select form-select-solid" data-placeholder="Pilih" data-control="select2" data-hide-search="true" {{ $dikunci ? 'disabled' : '' }}>
											<option></option>
											@if(empty($butiranPelajar->sem_semasa))
												@for($i = 1; $i <= 12; $i++)
													<option value="{{ $i }}">{{ $i }}</option>
												@endfor
											@else
												@for($i = 1; $i <= 12; $i++)
													@if($butiranPelajar->sem_semasa == $i)
														<option value="{{ $i }}" selected>{{ $i }}</option>
													@else
														<option value="{{ $i }}">{{ $i }}</option>
													@endif
												@endfor
											@endif
										</select>
									<!--end::Input wrapper-->
								</div>
								<!--end::Row-->
							</div>
							<!--end::Col-->
						</div>
						<!--end::Input group-->
						<!--begin::Input group-->
						<div class="row mb-10">
							<!--begin::Col-->
							<div class="col-md-6 fv-row">
								<!--begin::Label-->
								<label class="fs-6 fw-semibold form-label mb-2">
									Sumber Pembiayaan&nbsp;
									<span data-bs-toggle="tooltip" data-bs-trigger="hover" title="SENDIRI/TIADA PENAJA
									BIASISWA (CONTOH:SIME DARBY)
									PINJAMAN (CONTOH:PTPTN)
									LAIN-LAIN (CONTOH:DERMASISWA)">
										<i class="fa-solid fa-circle-info" style="color: rgb(18, 178, 231);"></i>
									</span>
								</label>
								<!--end::Label-->
								<!--begin::Row-->
								<div class="row fv-row">
									<!--begin::Input wrapper-->
										<select id="sumber_biaya" name="sumber_biaya" class="form-select form-select-solid" data-placeholder="Pilih" data-control="select2" data-hide-search="true" {{ $dikunci ? 'disabled' : '' }}>
											<option></option>
											@foreach ($biaya as $biaya)
											<option value="{{$biaya->id}}" {{$butiranPelajar->sumber_biaya == $biaya->id ? 'selected' : ''}}>{{ $biaya->biaya}}</option>
											@endforeach
										</select>
									<!--end::Input wrapper-->
								</div>
								<!--end::Row-->
							</div>
							<!--end::Col-->
							<!--begin::Col-->
							<div class="col-md-6 fv-row" id="div_biaya_lain">
								<!--begin::Label-->
								<label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">(Jika Lain-lain) Sila Nyatakan:</label>
								<!--end::Label-->
								<!--begin::Input wrapper-->
								<input type="text" class="form-control form-control-solid" placeholder="" id="sumber_lain" name="sumber_lain" value="{{$butiranPelajar->sumber_lain}}" {{ $dikunci ? 'readonly' : '' }}/>
								<!--end::Input wrapper-->
							</div>
							<!--end::Col-->
						</div>
						<!--end::Input group-->
						<!--begin::Input group-->
						<div class="row mb-10">
							<div class="col-md-6 fv-row" id="div_nama_penaja">
								<!--begin::Label-->
								<label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
									<span class="">Nama Penaja</span>
								</label>
								<!--end::Label-->
								<select id="nama_penaja" name="nama_penaja" class="form-select form-select-solid js-example-basic-single" data-placeholder="Pilih" data-control="select2" data-hide-search="true" {{ $dikunci ? 'disabled' : '' }}>
									<option value="">Pilih</option>
									@foreach ($penaja as $penaja)
									<option value="{{$penaja->id}}" {{$butiranPelajar->nama_penaja == $penaja->id ? 'selected' : ''}}>{{ $penaja->penaja}}</option>
									@endforeach
								</select>
							</div>
							<!--begin::Col-->
							<div class="col-md-6 fv-row" id="div_penaja_lain">
								<!--begin::Label-->
								<label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">(Jika Lain-lain) Sila Nyatakan:</label>
								<!--end::Label-->
								<!--begin::Input wrapper-->
								<input type="text" class="form-control form-control-solid" placeholder="" id="penaja_lain" name="penaja_lain" value="{{$butiranPelajar->penaja_lain}}" {{ $dikunci ? 'readonly' : '' }}/>
								<!--end::Input wrapper-->
							</div>
							<!--end::Col-->
						</div>
						<!--end::Input group-->

					</div>
					<!--end::Wrapper-->
				</div>
				<!--end::Step 3-->

				<!--begin::Step 4-->
				<div data-kt-stepper-element="content">
				@csrf
					<!--begin::Wrapper-->
					<div class="w-100">
						<!--begin::Heading-->
						<div class="pb-10 pb-lg-15 section-heading">
							<!--begin::Title-->
							<h2 class="fw-bold text-dark"><i class="fas fa-wallet me-3" aria-hidden="true"></i>Maklumat Tuntutan</h2>
							<!--end::Title-->
							<!--begin::Notice-->
							<div class="text-muted fw-semibold fs-6">Tuntutan</div>
							<div class="fw-semibold fs-4" style="color: red">* Tuntutan perlu dikemukakan pada semester semasa</div>
							<!--end::Notice-->
						</div>
						<!--end::Heading-->
						<!--begin::Input group-->
						<div class="d-flex flex-column mb-7 fv-row">
							<!--begin::Label-->
							<label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
								<span>Jenis Tuntutan</span>
							</label>
							<!--end::Label-->
							<br>
							<br>
							<input type="hidden" class="form-control form-control-solid" name="max_yuran" id="max_yuran" placeholder="" step="0.01" inputmode="decimal" value="" readonly/>
							<input type="hidden" class="form-control form-control-solid" name="max_wang_saku" id="max_wang_saku" placeholder="" step="0.01" inputmode="decimal" value="" readonly/>
							{{-- <div class="row mb-10" id="divyuran">
								<br>
								<br>
								<div class="col-6">
									<input class="form-check-input" type="checkbox" @disabled($dikunci) value="1" id="yuran"  name="yuran" onclick="return false" checked/>
									<label class="fs-6 fw-semibold form-label">
										Yuran
									</label>
								</div>
								<div class="col-6">
									<label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">Amaun Yuran</label>
									<!--begin::Input-->
									<div class="d-flex">
										<span class="input-group-text">RM</span>
										<input type="number" class="form-control form-control-solid" id="amaun_yuran" name="amaun_yuran" step="0.01" inputmode="decimal" onchange="select1()" placeholder="" value="{{$butiranPelajar->amaun_yuran}}" {{ $dikunci ? 'readonly' : '' }}/>
									</div>
									<!--end::Input-->
								</div>
							</div> --}}
							<br>
							<div class="row mb-10" id="divelaun">
								<br>
								<br>
								<div class="col-6">
									<input class="form-check-input" type="checkbox" @disabled($dikunci) value="1" id="wang_saku"  name="wang_saku" onclick="return false" checked/>
									<label class="fs-6 fw-semibold form-label">
										Elaun Wang Saku
									</label>
								</div>
								<div class="col-6">
									<label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">Amaun Wang Saku</label>
									<!--begin::Input-->
									<div class="d-flex">
										<span class="input-group-text">RM</span>
										<input type="number" class="form-control form-control-solid" name="amaun_wang_saku" id="amaun_wang_saku" step="0.01" inputmode="decimal" placeholder="" value="{{$butiranPelajar->amaun_wang_saku}}" readonly/>
									</div>
									<!--end::Input-->
								</div>
							</div>

							<div class="row mb-10" id="tidaklayak">
								<br>
								<br>
								<div class="col-12">
									{{-- <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-6">Tidak memenuhi syarat untuk memohon. Sila rujuk syarat-syarat kelayakan di pautan: #letak link web</label> --}}
									{{-- <img src="/assets/contoh/pembiayaan.jpeg" alt="pembiayaan" width="500" height="350"> --}}
									<div class="alert alert-danger" style="color:black; text-align: center;">
										Tidak memenuhi syarat untuk memohon.
										Sila rujuk syarat-syarat kelayakan di pautan:
										<a href="https://bkoku.mohe.gov.my/#syarat_bkoku" target="_blank">Maklumat Pembiayaan</a>
									</div>

								</div>
							</div>
						</div>
					</div>
					<!--end::Wrapper-->
				</div>
				<!--end::Step 4-->

				<!--begin::Step 5-->
				<div data-kt-stepper-element="content">
				@csrf
					<!--begin::Wrapper-->
					<div class="w-100 sispo-docs">
						<!--begin::Heading-->
						<div class="section-heading mb-8">
							<!--begin::Title-->
							<h2 class="fw-bold text-dark"><i class="fas fa-file-alt me-3" aria-hidden="true"></i>Dokumen</h2>
							<!--end::Title-->
							<!--begin::Notice-->

							@php
								$dokumenDeraf = $baharu || ((int) $permohonan->status === 1 && !$permohonan->data_migrate);
							@endphp
							@if ($dokumenDeraf)
								<div class="doc-note mt-4">
									<i class="fas fa-info-circle" aria-hidden="true"></i>
									<span>Tekan <strong>Teruskan</strong> untuk menyimpan dokumen dalam draf. Untuk menggantikan dokumen, pilih <strong>Tukar fail</strong> dan tekan <strong>Teruskan</strong> semula.</span>
								</div>
								<div id="status-dokumen" role="status" class="fw-semibold mt-2"></div>
							@endif
							<!--end::Notice-->
						</div>
						<!--end::Heading-->
						@php

							$saring_bank = Str::contains($saringan ?? '', 'Ralat pada penyata bank');
							$saring_surat = Str::contains($saringan ?? '', 'Ralat pada surat tawaran');


						@endphp
						<!--begin::Table-->
						<div class="doc-grid">
						<table class="table fs-6{{ $dokumenDeraf ? ' doc-draft' : '' }}" aria-label="Senarai dokumen">
							<thead>
								<tr class="text-start text-gray-400 fw-bold fs-7 text-uppercase gs-0">
									<th scope="col">Nama dokumen</th>
									<th scope="col">{{ $butiranPelajar->status == 5 && $saringan != null ? 'Tukar fail' : 'Fail' }}</th>
									@if($butiranPelajar->status == 5 && $saringan !=null)
									<th scope="col">Fail tersimpan</th>
									@endif
									<th scope="col">Catatan</th>
								</tr>
							</thead>
							<tbody class="fw-semibold text-gray-600">
								@if (!$dokumenDeraf && $dokumen->count() >= 2)
									@foreach($dokumen as $dok)
										@if(in_array($dok->id_dokumen, ['3', '4']))
											@continue
										@endif
										<tr>
											<td class="text-gray-800"><i class="fas fa-file-alt doc-type" aria-hidden="true"></i>
												@if($dok->id_dokumen == '1')
													Salinan Penyata Bank
												@elseif($dok->id_dokumen == '2')
													Salinan Surat Tawaran Pengajian
												@elseif($dok->id_dokumen == '5')
													Akuan Pendapatan
												@else
													Dokumen Tambahan
												@endif
											</td>
											@if($dok->id_dokumen == '1' || $dok->id_dokumen == '2' || $dok->id_dokumen == '5')
												@if($butiranPelajar->status == 5 && $saringan !=null)
													@php
													$id = ''; // Initialize $id variable
													@endphp

													@if($dok->id_dokumen == '1')
														@php
															$id='akaunBank';
														@endphp
													@elseif($dok->id_dokumen == '2')
														@php
															$id='suratTawaran';
														@endphp
													@elseif($dok->id_dokumen == '5')
														@php
															$id='akuanPendapatan';
														@endphp
													@endif
													@if($id == 'akaunBank' && $saring_bank)
														<td class="fv-row"><input type="file" class="form-control form-control-sm" id="{{$id}}" name="{{$id}}"/></td>
													@elseif($id == 'suratTawaran' && $saring_surat)
														<td class="fv-row"><input type="file" class="form-control form-control-sm" id="{{$id}}" name="{{$id}}"/></td>
													@elseif($id == 'akuanPendapatan')
														<td class="fv-row"><input type="file" class="form-control form-control-sm" id="{{$id}}" name="{{$id}}"/></td>
													@else
														<td class="fv-row"></td>
													@endif
												@endif
											@endif
											<td>
												<a class="doc-link" href="/assets/dokumen/permohonan/{{ $dok->dokumen }}" target="_blank" rel="noopener">
													<i class="fas fa-eye" aria-hidden="true"></i> Lihat Dokumen
												</a>
											</td>
											<td><textarea type="text" class="form-control form-control-sm" id="catatan" rows="1" name="catatan" readonly>{{ $dok->catatan }}</textarea></td>
										</tr>
									@endforeach
								@elseif (!$baharu && $dokumen->isEmpty() && $permohonan->data_migrate == 1)
									<tr>
										<td class="text-gray-800"><i class="fas fa-file-alt doc-type" aria-hidden="true"></i>Salinan Penyata Bank&nbsp;<a href="/assets/contoh/penyata_bank.pdf" target="_blank" data-bs-toggle="tooltip" title="Papar contoh" aria-label="Papar contoh"><i class="fa-solid fa-circle-info" style="color: rgb(18, 178, 231);"></i></a></td>
										<td class="fv-row">N/A</td>
										<td><textarea @readonly($dikunci) type="text" class="form-control form-control-sm" id="nota_akaunBank" rows="1" name="nota_akaunBank"></textarea></td>
									</tr>
									<tr>
										<td class="text-gray-800"><i class="fas fa-file-alt doc-type" aria-hidden="true"></i>Salinan Surat Tawaran Pengajian&nbsp;<a href="/assets/contoh/tawaran.pdf" target="_blank" data-bs-toggle="tooltip" title="Papar contoh" aria-label="Papar contoh"><i class="fa-solid fa-circle-info" style="color: rgb(18, 178, 231);"></i></a></td>
										<td class="fv-row">N/A</td>
										<td><textarea @readonly($dikunci) type="text" class="form-control form-control-sm" id="nota_suratTawaran" rows="1" name="nota_suratTawaran"></textarea></td>
									</tr>
									<tr>
										<td class="text-gray-800"><i class="fas fa-file-alt doc-type" aria-hidden="true"></i>Akuan Pendapatan</td>
										<td class="fv-row">N/A</td>
										<td><textarea @readonly($dikunci) type="text" class="form-control form-control-sm" id="nota_akuanPendapatan" rows="1" name="nota_akuanPendapatan"></textarea></td>
									</tr>
									<tr style="display: none;">
										<td class="text-gray-800"><i class="fas fa-file-alt doc-type" aria-hidden="true"></i>Salinan Resit/Invois&nbsp;<a href="/assets/contoh/invois.pdf" target="_blank" data-bs-toggle="tooltip" title="Papar contoh" aria-label="Papar contoh"><i class="fa-solid fa-circle-info" style="color: rgb(18, 178, 231);"></i></a></td>
										<td class="fv-row">N/A</td>
										<td><textarea @readonly($dikunci) type="text" class="form-control form-control-sm" id="nota_invoisResit" rows="1" name="nota_invoisResit"></textarea></td>
									</tr>
								@else
									@foreach ([
										'akaunBank' => [1, 'Salinan Penyata Bank', 'penyata_bank.pdf'],
										'suratTawaran' => [2, 'Salinan Surat Tawaran Pengajian', 'tawaran.pdf'],
										'akuanPendapatan' => [5, 'Akuan Pendapatan', null],
										'invoisResit' => [3, 'Salinan Resit / Invois', 'invois.pdf'],
									] as $namaFail => [$jenis, $label, $contoh])
										@php
											$disimpan = $dokumenDeraf ? $dokumen->firstWhere('id_dokumen', $jenis) : null;
										@endphp
										<tr @if ($jenis === 3) style="display: none;" @endif>
											<td class="text-gray-800"><i class="fas fa-file-alt doc-type" aria-hidden="true"></i>
												{{ $label }}
												@if ($contoh)
													<a href="/assets/contoh/{{ $contoh }}" target="_blank" data-bs-toggle="tooltip" title="Papar contoh" aria-label="Papar contoh"><i class="fa-solid fa-circle-info" style="color: rgb(18, 178, 231);"></i></a>
												@endif
											</td>
											<td class="fv-row">
												@if ($dokumenDeraf)
													<span class="doc-state" role="status"></span>
													<span class="doc-filename"></span>
													<div class="doc-actions">
														<label class="doc-picker">
															<i class="fas fa-upload" aria-hidden="true"></i>
															<span>{{ $disimpan ? 'Tukar fail' : 'Pilih fail' }}</span>
															<input type="file" @disabled($dikunci) id="{{ $namaFail }}" name="{{ $namaFail }}" accept=".pdf,.jpg,.jpeg,.png"
																aria-label="Pilih fail untuk {{ $label }}" data-dokumen-deraf data-tersimpan="{{ $disimpan ? 1 : 0 }}">
														</label>
														<a class="doc-link" id="fail-{{ $namaFail }}" aria-label="Muat turun {{ $label }} yang tersimpan"
															@if ($disimpan) href="{{ route('permohonan.dokumen.deraf', $jenis) }}" @else hidden @endif>
															<i class="fas fa-download" aria-hidden="true"></i> <span>Muat turun</span>
														</a>
													</div>
												@else
													<input type="file" @disabled($dikunci) class="form-control form-control-sm" id="{{ $namaFail }}" name="{{ $namaFail }}">
												@endif
											</td>
											<td><textarea @readonly($dikunci) class="form-control form-control-sm" id="nota_{{ $namaFail }}" rows="2" name="nota_{{ $namaFail }}" aria-label="Catatan {{ $label }}" placeholder="Masukkan catatan">{{ $disimpan?->catatan }}</textarea></td>
										</tr>
									@endforeach
								@endif

							</tbody>

						</table>
						</div>
						<!--end::Table-->
						<!--begin::Table-->
						<table class="table table-row-dashed fs-6 gy-5" style="display: none;">
							<thead>
								<tr class="text-start text-gray-400 fw-bold fs-7 text-uppercase gs-0">
									<th></th>
									<th></th>
								</tr>
							</thead>

							<tbody class="fw-semibold text-gray-600">
								<tr>
									<td>
										<!-- Add More Button -->
										<button class="btn btn-success btn-sm btn-add-more" type="button" @disabled($dikunci)>Tambah Dokumen +</button>
										<!-- End -->
									</td>
									<td class="input-group control-group img_div form-group col-md-{{ $baharu ? 10 : 5 }} mt-2">
										Salinan Resit / Invois Tambahan (Jika ada)
									</td>
								</tr>
								<tr>
									<!-- Add More Image upload field  -->
									<td class="clone" style="display:none">
										<div class="control-group input-group">
											<input type="file" @disabled($dikunci) id="dokumen[]" name="dokumen[]" class="form-control form-control-sm">
											&nbsp;
											&nbsp;
											<textarea @readonly($dikunci) type="text" class="form-control form-control-sm" id="catatan[]" rows="1" name="catatan[]"></textarea>
											&nbsp;
											<button class="btn btn-danger btn-sm btn-remove" type="button" @disabled($dikunci)>x</button>
										</div>
									</td>
									<!-- End -->
								</tr>
							</tbody>
						</table>
						<!--end::Table-->

						<div class="doc-note mt-5">
							<i class="fas fa-file-upload" aria-hidden="true"></i>
							<div>
								<strong>Panduan muat naik dokumen</strong>
								<div>Format PDF, JPG, JPEG atau PNG. Saiz maksimum <strong>2 MB</strong> bagi setiap fail.</div>
								<a class="doc-link" href="https://compressjpeg.com/" target="_blank" rel="noopener noreferrer">Kecilkan saiz gambar JPEG</a>
							</div>
						</div>
					</div>
					<!--end::Wrapper-->
				</div>
				<!--end::Step 5-->

				<!--begin::Step 6-->
				<div data-kt-stepper-element="content">
				@csrf
					<!--begin::Wrapper-->
					<div class="w-100">
						<!--begin::Heading-->
						<div class="pb-10 pb-lg-15 section-heading">
							<!--begin::Title-->
							<h2 class="fw-bold text-dark"><i class="fas fa-check-circle me-3" aria-hidden="true"></i>Perakuan dan Pengesahan</h2>
							<!--end::Title-->
						</div>
						<!--end::Heading-->
						<div class="d-flex flex-column mb-7 fv-row">
							<div class="form-check">
								<input class="form-check-input" type="checkbox" value="1" id="perakuan" name="perakuan" @if($butiranPelajar->perakuan !== null) checked readonly @endif  {{ $dikunci ? 'disabled' : '' }}/>
								<label style="color:black;font-size:18px; text-align: justify;" class="form-check-label" >
								Saya mengaku bahawa segala maklumat yang diberikan adalah betul dan benar belaka. Saya juga faham
								sekiranya maklumat yang diberikan didapati palsu atau tidak benar, pihak kementerian berhak menolak
								permohonan saya dan menghentikan bantuan kewangan ini kepada saya.
								</label>
							</div>
						</div>
					</div>
					<!--end::Wrapper-->
				</div>
				<!--end::Step 6-->


				<!--begin::Step 7-->
				<div data-kt-stepper-element="content">
					<!--begin::Wrapper-->
					<div class="w-100">
						<!--begin::Heading-->
						<div class="pb-8 pb-lg-10">
							<!--begin::Title-->
							@if ($dikunci)
								<h2 class="fw-bold text-dark">Permohonan Telah Dihantar</h2>
								<p class="mt-3 fs-6">Permohonan anda telah berjaya dihantar. Sila semak status permohonan melalui menu <strong>Sejarah</strong>.</p>
							@else
								<h2 class="fw-bold text-dark">Permohonan anda telah dihantar.</h2>
							@endif
							<!--end::Title-->
						</div>
						<!--end::Heading-->
					</div>
					<!--end::Wrapper-->
				</div>
				<!--end::Step 7-->
				<!--begin::Actions-->
				<div class="d-flex flex-stack pt-10">
					<!--begin::Wrapper-->
					<div class="mr-2">
						<button type="button" class="btn btn-lg btn-light-primary me-3" data-kt-stepper-action="previous">
						<i class="ki-duotone ki-arrow-left fs-4 me-1">
							<span class="path1"></span>
							<span class="path2"></span>
						</i>Kembali</button>
					</div>
					<!--end::Wrapper-->
					<!--begin::Wrapper-->
					<div>
						@if ($bolehHantar)
						<button type="submit" class="btn btn-lg btn-primary me-3" data-kt-stepper-action="submit" onclick="if(!this.form.perakuan.checked){alert('Sila tandakan kotak untuk perakuan dan pengesahan.');return false}">
							<span class="indicator-label">Hantar
							<i class="ki-duotone ki-arrow-right fs-3 ms-2 me-0">
								<span class="path1"></span>
								<span class="path2"></span>
							</i></span>
							<span class="indicator-progress">Sila tunggu...
							<span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
						</button>

						@endif

						<button type="button" class="btn btn-lg btn-primary{{ $baharu ? ' save-form' : ($bolehHantar ? ' save-next-button' : '') }}" data-kt-stepper-action="next" @unless($baharu) id="test" @endunless>
							Teruskan
							<i class="ki-duotone ki-arrow-right fs-4 ms-1 me-0">
								<span class="path1"></span>
								<span class="path2"></span>
							</i>
						</button>
					</div>
					<!--end::Wrapper-->
				</div>
				<!--end::Actions-->
			</form>
			<!--end::Form-->
		</div>
		<!--end::Content-->


</div>
<!--end::Stepper-->


@push('scripts')
		<script src="{{ asset('assets/js/custom/utilities/modals/' . ($baharu ? 'create-account.js' : 'view-account.js')) }}"></script>
		<script type="text/javascript">

			const borang = document.getElementById('kt_create_account_form');
			let simpanan = Promise.resolve();
			$(".save-form, .save-next-button").click(function(e){
				e.preventDefault();
				if (borang.simpanDokumen && borang.querySelector('.current #status-dokumen')) return;
				const data = $(borang).serialize();
				simpanan = simpanan.then(() => $.ajax({
					type: 'post',
					url: "{{ route($baharu ? 'permohonan.simpan' : 'kemaskini.post') }}",
					data
				})).catch(() => {
					toastr.error('Deraf gagal disimpan. Sila cuba lagi.');
					return false;
				});
			});

			@if ($dokumenDeraf)
			borang.querySelectorAll('[data-dokumen-deraf]').forEach(input => {
				input.addEventListener('change', () => {
					const cell = input.closest('td');
					const badge = cell.querySelector('.doc-state');
					const saved = input.dataset.tersimpan === '1';
					const file = input.files[0];
					badge.textContent = file ? 'Belum disimpan' : '';
					cell.querySelector('.doc-filename').textContent = file ? file.name : '';
					cell.querySelector('.doc-picker span').textContent = saved || file ? 'Tukar fail' : 'Pilih fail';
					cell.querySelector('.doc-link span').textContent = file && saved ? 'Muat turun fail lama' : 'Muat turun';
					document.getElementById('status-dokumen').textContent = '';
				});
			});

			borang.simpanDokumen = async function () {
				const butang = borang.querySelector('[data-kt-stepper-action="next"]');
				if (butang.disabled) return false;
				butang.disabled = true;
				const mesej = document.getElementById('status-dokumen');
				mesej.textContent = 'Sedang menyimpan dokumen?';
				try {
					// Tunggu rekod permohonan dicipta sebelum menyimpan fail.
					if (await simpanan === false) {
						throw new Error('Deraf belum disimpan. Kembali ke langkah sebelumnya dan tekan Teruskan semula.');
					}
					const data = new FormData();
					data.append('_token', borang.querySelector('[name="_token"]').value);
					for (const input of borang.querySelectorAll('[data-dokumen-deraf]')) {
						if (input.files.length) data.append(input.name, input.files[0]);
						input.disabled = true;
						const nota = borang.elements['nota_' + input.name];
						data.append(nota.name, nota.value);
					}
					const response = await fetch("{{ route('permohonan.dokumen.simpan') }}", {
						method: 'POST', body: data, headers: { Accept: 'application/json' }
					});
					const result = await response.json();
					if (!response.ok || !result.dokumen) {
						throw new Error(Object.values(result.errors || {}).flat()[0] || 'Dokumen gagal disimpan. Sila cuba lagi.');
					}
					for (const [nama, url] of Object.entries(result.dokumen)) {
						const input = borang.elements[nama];
						input.disabled = false;
						input.dataset.tersimpan = '1';
						input.value = '';
						input.dispatchEvent(new Event('change', { bubbles: true }));
						const pautan = document.getElementById('fail-' + nama);
						pautan.href = url;
						pautan.hidden = false;
					}
					mesej.textContent = Object.keys(result.dokumen).length ? 'Dokumen deraf telah disimpan.' : 'Sila pilih dokumen yang diperlukan.';
					return true;
				} catch (error) {
					mesej.textContent = error instanceof SyntaxError ? 'Sesi tamat atau fail terlalu besar. Sila semak semula.' : error.message;
					Swal.fire({icon: 'error', text: mesej.textContent});
					return false;
				} finally {
					borang.querySelectorAll('[data-dokumen-deraf]').forEach(input => input.disabled = false);
					butang.disabled = false;
				}
			};
			@endif
		</script>
		<script>
			$(document).ready(function(){
				$('[data-bs-toggle="tooltip"]').tooltip();
			});
		</script>
		<script>
			function myFunction() {
				var checkBox = document.getElementById("sama");
				var alamat_tetap = document.getElementById("alamat_tetap");
				var alamat_tetap_negeri = document.getElementById("alamat_tetap_negeri");
				var alamat_tetap_bandar = document.getElementById("alamat_tetap_bandar");
				var alamat_tetap_poskod = document.getElementById("alamat_tetap_poskod");

				var alamat_surat_menyurat = document.getElementById("alamat_surat_menyurat");
				var alamat_surat_negeri = document.getElementById("alamat_surat_negeri");
				var alamat_surat_bandar = document.getElementById("alamat_surat_bandar");
				var alamat_surat_poskod = document.getElementById("alamat_surat_poskod");
				if (checkBox.checked == true){
					alamat_surat_menyurat.value=alamat_tetap.value;
					alamat_surat_negeri.value=alamat_tetap_negeri.value;
					alamat_surat_bandar.value=alamat_tetap_bandar.value;
					alamat_surat_poskod.value=alamat_tetap_poskod.value;
					// Trigger select2 update
					$(alamat_surat_negeri).trigger('change.select2');
					$(alamat_surat_bandar).trigger('change.select2');
				} else {
					alamat_surat_menyurat.value = @json($butiranPelajar->alamat_surat_baru);
					alamat_surat_negeri.value="{{$butiranPelajar->alamat_surat_negeri}}";
					alamat_surat_bandar.value="{{$butiranPelajar->alamat_surat_bandar}}";
					alamat_surat_poskod.value="{{$butiranPelajar->alamat_surat_poskod}}";
					// Trigger select2 update
					$(alamat_surat_negeri).trigger('change.select2');
					$(alamat_surat_bandar).trigger('change.select2');
				}
			}

			function alamatWaris() {
				var checkBox = document.getElementById("sama_waris");
				var alamat_tetap = document.getElementById("alamat_tetap");
				var alamat_tetap_negeri = document.getElementById("alamat_tetap_negeri");
				var alamat_tetap_bandar = document.getElementById("alamat_tetap_bandar");
				var alamat_tetap_poskod = document.getElementById("alamat_tetap_poskod");
				console.log('negeri_p:', alamat_tetap_negeri);
				console.log('bandar_p:', alamat_tetap_bandar);

				var alamat_waris = document.getElementById("alamat_waris");
				var alamat_negeri_waris = document.getElementById("alamat_negeri_waris");
				var alamat_bandar_waris = document.getElementById("alamat_bandar_waris");
				var alamat_poskod_waris = document.getElementById("alamat_poskod_waris");
				console.log('negeri_w:', alamat_negeri_waris);
				console.log('bandar_w:', alamat_bandar_waris);

				if (checkBox.checked == true){
					alamat_waris.value=alamat_tetap.value;
					alamat_negeri_waris.value=alamat_tetap_negeri.value;
					alamat_bandar_waris.value=alamat_tetap_bandar.value;
					console.log('negeri:', alamat_negeri_waris.value);
					console.log('bandar:', alamat_bandar_waris.value);
					alamat_poskod_waris.value=alamat_tetap_poskod.value;

					// Trigger select2 update
					$(alamat_negeri_waris).trigger('change.select2');
					$(alamat_bandar_waris).trigger('change.select2');
				} else {
					alamat_waris.value = '';
					alamat_negeri_waris.value = '';
					alamat_bandar_waris.value = '';
					alamat_poskod_waris.value = '';

					// Trigger select2 update.
					$(alamat_negeri_waris).trigger('change.select2');
					$(alamat_bandar_waris).trigger('change.select2');
				}
			}

			$(document).ready(function () {
				// alert('sinii');
				var previousIdNegeri = $('#alamat_negeri').val();

				// alert(previousIdNegeri);


				function getBandarData(idnegeri) {
					$("#parlimen").empty();

					$.ajax({
						url: 'getBandar/' + idnegeri,
						type: 'get',
						dataType: 'json',
						success: function (response) {
							if (response['data']) {
								var selectedValue = $("#alamat_bandar").val();
								$("#alamat_tetap_bandar").empty();
								// alert(selectedValue);

								for (var i = 0; i < response['data'].length; i++) {
									var id = response['data'][i].id;
									var bandar = response['data'][i].bandar;
									var isSelected = (id == selectedValue);

									var option = "<option value='" + id + "'" + (isSelected ? " selected" : "") + ">" + bandar + "</option>";

									$("#alamat_tetap_bandar").append(option);
								}
							}
						},
						error: function () {
							// alert('AJAX load did not work');
						}
					});
				}

				function getParlimenData(idnegeri) {
					$('#parlimen').empty().append('<option value="" selected></option>');
					$("#dun").empty();

					$.ajax({
						url: 'getParlimen/' + idnegeri,
						type: 'get',
						dataType: 'json',
						success: function (response) {
							if (response['data']) {
								var selectedValue = $("#parlimen_asal").val();

								for (var i = 0; i < response['data'].length; i++) {
									var id = response['data'][i].id;
									var kod = response['data'][i].kod_parlimen;
									var parlimen = response['data'][i].parlimen.toUpperCase();
									var isSelected = (id == selectedValue);

									var option = "<option value='" + id + "'" + (isSelected ? " selected" : "") + ">" + kod + "-" + parlimen + "</option>";

									$("#parlimen").append(option);
								}
							}
						},
						error: function () {
							// alert('AJAX load did not work');
						}
					});
				}

				// Initial AJAX requests
				if (previousIdNegeri) getBandarData(previousIdNegeri);
				if ($('#parlimen').length && previousIdNegeri) getParlimenData(previousIdNegeri);

				$('#alamat_tetap_negeri').on('change', function () {
					var idnegeri = $(this).val();
					// alert(previousIdNegeri);
					// alert(idnegeri);

					previousIdNegeri = idnegeri;
					$("#parlimen").empty();
					$('#alamat_tetap_poskod').val('');
					$('#alamat_tetap_bandar').empty();


					getBandarData(idnegeri);
					if ($('#parlimen').length) getParlimenData(idnegeri);
				});

				// Negeri takde dun
				$('#alamat_tetap_negeri').on('change', function () {
					var hideDun = ['14', '15', '16', '17'].includes(this.value);
					$("#divdun").toggle(!hideDun);
				});

				// Dun
				var previousParlimen = $('#parlimen_asal').val();

				function getDunData(idparlimen) {
					$("#dun").empty();

					$.ajax({
						url: '/getDun/' + idparlimen,
						type: 'get',
						dataType: 'json',
						success: function (response) {
							if (response['data']) {
								var selectedValue = $("#dunn").val();

								for (var i = 0; i < response['data'].length; i++) {
									var id = response['data'][i].id;
									var kod_dun = response['data'][i].kod_dun;
									var dun = response['data'][i].dun.toUpperCase();
									var isSelected = (id == selectedValue);

									var option = "<option value='" + id + "'" + (isSelected ? " selected" : "") + ">" + kod_dun + "-" + dun + "</option>";

									$("#dun").append(option);
								}
							}
						},
						error: function () {
							// alert('AJAX load did not work');
						}
					});
				}

				// Initial AJAX request
				if (previousParlimen) getDunData(previousParlimen);

				$('#parlimen').on('change', function () {
					var idparlimen = $(this).val();
					previousParlimen = idparlimen;

					getDunData(idparlimen);
				});
			});

			//negeri surat
			$(document).ready(function(){
				$('#alamat_surat_negeri').on('change', function() {
					var idnegeri = $(this).val();
					//alert(id);
					// Empty the dropdown
					$('#alamat_surat_bandar').find('option').not(':first').remove();
					$('#alamat_surat_poskod').val('');
					// AJAX request
					$.ajax({

						url: 'getBandar/'+idnegeri,
						type: 'get',
						dataType: 'json',
						success: function(response){
							//alert('AJAX loaded something');
							var len = 0;
									if(response['data'] != null){
										len = response['data'].length;
									}

									if(len > 0){
										// Read data and create <option >
										for(var i=0; i<len; i++){

											var id = response['data'][i].id;
											var bandar = response['data'][i].bandar;

											var option = "<option value='"+id+"'>"+bandar+"</option>";

											$("#alamat_surat_bandar").append(option);
										}
									}
							},
							error: function(){
							// alert('AJAX load did not work');
							}

					});
				});

			});

    		$(document).ready(function(){
				$('#alamat_negeri_waris').on('change', function() {
					var idnegeri = $(this).val();
					//alert(id);
					// Empty the dropdown
					$('#alamat_bandar_waris').find('option').not(':first').remove();

					// AJAX request
					$.ajax({

						url: 'getBandar/'+idnegeri,
						type: 'get',
						dataType: 'json',
						success: function(response){
							//alert('AJAX loaded something');
							var len = 0;
									if(response['data'] != null){
										len = response['data'].length;
									}

									if(len > 0){
										// Read data and create <option >
										for(var i=0; i<len; i++){

											var id = response['data'][i].id;
											var bandar = response['data'][i].bandar;

											var option = "<option value='"+id+"'>"+bandar+"</option>";

											$("#alamat_bandar_waris").append(option);
										}
									}
							},
							error: function(){
							// alert('AJAX load did not work');
							}

					});
				});

			});

			$(document).ready(function() {
			$('.js-example-basic-single').select2();
			});
		</script>

		<script>
			$(document).ready(function() {
				var id_institusi = $('#id_institusi').val();
				var kod_peringkat = $('#peringkat').val();

				// Function to fetch peringkat options
				function fetchPeringkat(id) {
					$.ajax({
						url: '/getPeringkatPermohonan/' + id,
						type: 'get',
						dataType: 'json',
						success: function(response) {
							$("#peringkat_pengajian").empty();

							if (response['data']) {
								var selectedValue = $('#peringkat').val();

								response['data'].forEach(function(item) {
									var option = `<option value="${item.kod_peringkat}" ${item.kod_peringkat === selectedValue ? "selected" : ""}>${item.peringkat.toUpperCase()}</option>`;
									$("#peringkat_pengajian").append(option);
								});

								// Update kod_peringkat to the newly selected value
								kod_peringkat = $('#peringkat_pengajian').val();

								// Fetch courses based on the new id_institusi and kod_peringkat
								fetchKursus(id_institusi, kod_peringkat);
							}
						},
						error: function() {
							alert('Failed to load peringkat options');
						}
					});
				}

				// Function to fetch kursus options based on id_institusi and kod_peringkat
				function fetchKursus(id_institusi, kod_peringkat) {
					$.ajax({
						url: 'kursusPermohonan/' + kod_peringkat + '/' + id_institusi,
						type: 'get',
						dataType: 'json',
						success: function(response) {
							$("#nama_kursus").empty();

							if (response['data']) {
								var selectedValue = $('#nama_kursus_asal').val();
								var found = false;

								// If selectedValue is not in the list, add it manually
								if (!found && selectedValue) {
									var fallbackOption = `<option value="${selectedValue}" selected>${selectedValue} (-)</option>`;
									$("#nama_kursus").append(fallbackOption);
								}

								response['data'].forEach(function(item) {
									var uppercaseValue = (item.nama_kursus || '').toUpperCase();
									var bidang = (item.bidang || '').toUpperCase();
									var isSelected = item.nama_kursus === selectedValue;

									if (isSelected) found = true;

									var option = `<option value="${item.nama_kursus}" ${isSelected ? "selected" : ""}>
										${uppercaseValue} - ${item.kod_nec} (${bidang || '-'}) - ${item.no_rujukan}
									</option>`;
									$("#nama_kursus").append(option);

								});


							}
						},
						error: function() {
							alert('Failed to load kursus options');
						}
					});
				}

				// Initial load
				fetchPeringkat(id_institusi);

				// When id_institusi changes
				$('#id_institusi').change(function() {
					id_institusi = $(this).val();
					fetchPeringkat(id_institusi);  // Reload peringkat options
				});

				// When peringkat changes
				$('#peringkat_pengajian').change(function() {
					kod_peringkat = $(this).val();
					fetchKursus(id_institusi, kod_peringkat);  // Reload kursus options based on new kod_peringkat
				});
			});

		</script>


		<script>
			//BEKERJA
			$(document).ready(function(){
				var status_pekerjaan = document.getElementById('status_pekerjaan').value;
				if ( this.value == "BEKERJA"){
					$("#div_pekerjaan").show();
					$("#div_pendapatan").show();
				}
				else {
					$("#div_pekerjaan").hide();
					$("#div_pendapatan").hide();
				}

				$('#status_pekerjaan').on('change', function() {
				if ( this.value == "BEKERJA"){
					$("#div_pekerjaan").show();
					$("#div_pendapatan").show();
				}
				else {
					$("#div_pekerjaan").hide();
					$("#div_pendapatan").hide();
				}
				});

			});

			//WARIS LAIN-LAIN
			$(document).ready(function(){
				$("#div_waris_lain").hide();
				$('#hubungan_waris').on('change', function() {
				if ( this.value == '6'){
					$("#div_waris_lain").show();
				}
				else {
					$("#div_waris_lain").hide();
				}
				});
			});

			//SUMBER BIAYA DAN PENAJA
			$(document).ready(function () {
				var sumber = document.getElementById("sumber_biaya").value;
				if (sumber == '4') {
					$("#div_nama_penaja").hide();
				}

				// Initialize hidden divs
				$("#div_biaya_lain").hide();
				$("#div_penaja_lain").hide();

				var penajaOptions = {!! json_encode($penajaArray) !!};

				// Ensure penajaOptions is an array before attempting to iterate
				if (Array.isArray(penajaOptions)) {
					// Event handler for sumber_biaya change
					$('#sumber_biaya').on('change', function () {
						$("#div_penaja_lain").hide();
						var selectedValue = this.value;

						// Update options based on the selected value
						$('#nama_penaja').empty().append('<option value="">Pilih</option>');

						// Display "LAIN-LAIN" option for each sumber
						$('#nama_penaja').append('<option value="99">LAIN-LAIN</option>');

						// Show or hide div elements based on the selected value
						if (selectedValue == '2' || selectedValue == '4') {
							$("#div_nama_penaja").hide();
							$("#div_biaya_lain").hide();
						} else {
							if (selectedValue == '5') {
								$("#div_biaya_lain").show();
								$("#div_nama_penaja").show();
							} else {
								$("#div_biaya_lain").hide();
								$("#div_nama_penaja").show();
							}

							// Fetch penaja options based on sumber_biaya
							$.ajax({
								url: 'getPenaja/' + selectedValue,
								type: 'get',
								dataType: 'json',
								success: function (response) {
									// Empty the dropdown
									$('#nama_penaja').find('option').not(':first').remove();

									var len = response['data'] ? response['data'].length : 0;

									if (len > 0) {
										// Read data and create <option>
										for (var i = 0; i < len; i++) {
											var id = response['data'][i].id;
											var penaja = response['data'][i].penaja;
											var option = "<option value='" + id + "'>" + penaja + "</option>";
											$("#nama_penaja").append(option);
										}
									}
								},
								error: function () {
									// alert('AJAX load did not work');
								}
							});
						}
					});

					// Event handler for nama_penaja change
					$('#nama_penaja').on('change', function () {
						if (this.value == '99') {
							$("#div_penaja_lain").show();
						} else {
							$("#div_penaja_lain").hide();
						}
					});
				} else {
					console.error("Error: penajaOptions is not an array");
				}
			});

			function dateCheck(){
				let startDate = new Date($("#tarikh_mula").val());
				let endDate = new Date($("#tarikh_tamat").val());
				var studyPeriod = parseFloat(document.getElementById("tempoh_pengajian").value);
				// Get the current date
				var currentDate = new Date();

				if (!isNaN(studyPeriod)) {

					if (startDate >= currentDate) {
						alert("Tarikh mula pengajian tidak boleh lebih daripada tarikh hari ini.");
						document.getElementById("tarikh_mula").value = "";
						return;
					}
				 	endDate.setFullYear(startDate.getFullYear() + Math.floor(studyPeriod));

				 	var remainingMonths = (studyPeriod - Math.floor(studyPeriod)) * 12;
				 	endDate.setMonth(startDate.getMonth() + Math.floor(remainingMonths));

				 	document.getElementById("tarikh_tamat").valueAsDate = endDate;
				}

			}


			//TAMBAH UPLOAD FILE
			$(document).ready(function() {

				$(".btn-add-more").click(function(){
					var html = $(".clone").html();
					$(".img_div").after(html);
				});

				$("body").on("click",".btn-remove",function(){
					$(this).parents(".control-group").remove();
				});

			});


		</script>


		<script>
			$(document).ready(function(){
				var max_wang_saku;

				$.ajax({
					type: 'GET',
					url: '/fetch-amaun/bkoku',
					success: function(response) {
						var max_wang_saku = response.amaun_wang_saku;

						$('#max_wang_saku').val(max_wang_saku);
						console.log("max_wang_saku: ", max_wang_saku);

						updateDisplay();

					},
					error: function(error) {
						console.error('Error fetching da.ta:', error);
					}
				});

				console.clear();
				$('#sumber_biaya').on('change', function () {
					sumber = this.value;
					updateDisplay(); // Call the function when sumber changes
				});

				function updateDisplay() {
					var sumber = document.getElementById('sumber_biaya').value;
					console.log('Raw max_wang_saku value:', $('#max_wang_saku').val());

					// Convert and round values to two decimal places
					var parsed_max_wang_saku = parseFloat($('#max_wang_saku').val().trim()) || 0;

					console.log('amaunwang: ', parsed_max_wang_saku.toFixed(2));
					var wang_saku= parsed_max_wang_saku;
					document.getElementById("tidaklayak").style.display = "none";

					//biasiswa
					if (sumber === '1') {
						document.getElementById("divelaun").style.display = "none";
						document.getElementById("tidaklayak").style.display = "";
					}
					else {
						document.getElementById("divelaun").style.display = "";
						document.getElementById("amaun_wang_saku").value = wang_saku.toFixed(2);
					}

					console.clear();

				}

			});

		</script>


@endpush
</x-default-layout>
