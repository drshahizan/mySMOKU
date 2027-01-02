<x-default-layout>
<style>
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

    #kt_create_account_stepper .card { min-width: 0; }
    #kt_create_account_form .section-heading h2 i { margin-right: .6rem; }
    #kt_create_account_form table thead th { background: #390060; color: white; }
    #kt_create_account_form table td { overflow-wrap: anywhere; }
    #kt_create_account_form[data-review-only="true"] .form-check-input:checked { background-color: #531b80; }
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
    #kt_create_account_stepper .completed .stepper-check { color: #531b80 !important; }
    #kt_create_account_stepper .completed .stepper-title { color: #46516a; }
    #kt_create_account_form[data-review-only="true"] .doc-link i { color: inherit; }
</style>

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
		<li class="breadcrumb-item text-dark" style="color:darkblue">{{ $dikunci ? 'Maklumat Permohonan' : 'Borang Permohonan Baharu' }}</li>
		<!--end::Item-->
	</ul>
	<!--end::Breadcrumb-->
</div>
<!--end::Page title-->
<br>
@if ($errors->any())
	<div class="alert alert-danger" role="alert">
		<ul class="mb-0">
			@foreach ($errors->all() as $error)
				<li>{{ $error }}</li>
			@endforeach
		</ul>
	</div>
@endif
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
			<form id="kt_create_account_form" @if ($dikunci) data-review-only="true" @endif action="{{ route('hantar') }}" method="post" class="card-body py-20 w-100 mw-xl-700px px-9" enctype="multipart/form-data">



                @if ($dikunci)
                    <fieldset disabled class="m-0 p-0 border-0">
                @endif
                							@php
								$dokumenDeraf = $baharu || ((int) $permohonan->status === 1 && !$permohonan->data_migrate);
							@endphp
							@if ($dokumenDeraf || $dikunci)
                @section('dokumenPenyelaras')
				<div data-kt-stepper-element="content">
					<div class="w-100 sispo-docs">
						<div class="section-heading mb-8">
							<!--begin::Title-->
							<h2 class="fw-bold text-dark"><i class="fas fa-file-alt me-3" aria-hidden="true"></i>Dokumen</h2>
								@if ($dokumenDeraf)
                        <div class="doc-note mt-4">
									<i class="fas fa-info-circle" aria-hidden="true"></i>
									<span>Tekan <strong>Teruskan</strong> untuk menyimpan dokumen dalam draf. Untuk menggantikan dokumen, pilih <strong>Tukar fail</strong> dan tekan <strong>Teruskan</strong> semula.</span>
								</div>
								<div id="status-dokumen" role="status" class="fw-semibold mt-2"></div>
                        @endif
						</div>
<div class="doc-grid"><table class="table fs-6 doc-draft">
<thead><tr><th>Nama Dokumen</th><th>Fail</th><th>Catatan</th></tr></thead>
<tbody>
                        @if ($dikunci)
                            @forelse ($dokumen->whereNotIn('id_dokumen', [3, 4]) as $dok)
                                @php
                                    $label = match ((int) $dok->id_dokumen) {
                                        1 => 'Salinan Penyata Bank',
                                        2 => 'Salinan Surat Tawaran Pengajian',
                                        5 => 'Akuan Pendapatan',
                                        default => 'Dokumen Tambahan',
                                    };
                                @endphp
                                <tr>
                                    <td><i class="fas fa-file-alt doc-type" aria-hidden="true"></i> {{ $label }}</td>
                                    <td>
                                        @if ($dok->dokumen)
                                            <a class="doc-link" href="{{ asset('assets/dokumen/permohonan/' . $dok->dokumen) }}"
                                               target="_blank" rel="noopener" aria-label="Lihat {{ $label }}">
                                                <i class="fas fa-eye" aria-hidden="true"></i> Lihat Dokumen
                                            </a>
                                        @else
                                            Tiada fail
                                        @endif
                                    </td>
                                    <td><textarea class="form-control form-control-sm" rows="2" readonly aria-label="Catatan {{ $label }}">{{ $dok->catatan }}</textarea></td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center">Tiada dokumen dimuat naik.</td></tr>
                            @endforelse
                        @else
                            @foreach ([
										'akaunBank' => [1, 'Salinan Penyata Bank', 'penyata_bank.pdf'],
										'suratTawaran' => [2, 'Salinan Surat Tawaran Pengajian', 'tawaran.pdf'],
										'akuanPendapatan' => [5, 'Akuan Pendapatan', null],
									] as $namaFail => [$jenis, $label, $contoh])
@continue($jenis === 1 && $institusi->jenis_institusi === 'UA')
@php($disimpan = $dokumen->firstWhere('id_dokumen', $jenis))
<tr>
											<td class="text-gray-800"><i class="fas fa-file-alt doc-type" aria-hidden="true"></i>
												{{ $label }}
												@if ($contoh)
													<a href="/assets/contoh/{{ $contoh }}" target="_blank" data-bs-toggle="tooltip" title="Papar contoh" aria-label="Papar contoh"><i class="fa-solid fa-circle-info" style="color: rgb(18, 178, 231);"></i></a>
												@endif
											</td>
											<td class="fv-row">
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
															@if ($disimpan) href="{{ route('penyelaras.dokumen.muat', [$permohonan->id, $jenis]) }}" @else hidden @endif>
															<i class="fas fa-download" aria-hidden="true"></i> <span>Muat turun</span>
														</a>
													</div>
											</td>
											<td><textarea @readonly($dikunci) class="form-control form-control-sm" id="nota_{{ $namaFail }}" rows="2" name="nota_{{ $namaFail }}" aria-label="Catatan {{ $label }}" placeholder="Masukkan catatan">{{ $disimpan?->catatan }}</textarea></td>
										</tr>
									@endforeach
@endif
                    </tbody></table></div>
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
                @endsection
                @endif
                @include($baharu ? 'permohonan.penyelaras_bkoku.permohonan_baharu' : 'permohonan.penyelaras_bkoku.permohonan_view')
<!--begin::Step 7-->
				<div data-kt-stepper-element="content">
					<!--begin::Wrapper-->
					<div class="w-100">
						<!--begin::Heading-->
						<div class="pb-8 pb-lg-10">
							<!--begin::Title-->
							<h2 class="fw-bold text-dark">Permohonan pelajar telah berjaya dihantar kepada pihak sekretariat untuk semakan selanjutnya.</h2>
							<!--end::Title-->
						</div>
						<!--end::Heading-->
					</div>
					<!--end::Wrapper-->
				</div>
				<!--end::Step 7-->
				@if ($dikunci)
                    </fieldset>
                @endif
                @csrf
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
					@if (!$dikunci)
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

					<button type="button" class="btn btn-lg btn-primary{{ $baharu ? ' save-form' : ($dikunci ? '' : ' save-next-button') }}" data-kt-stepper-action="next">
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

@push('scripts')
    <script src="{{ asset('assets/js/custom/utilities/modals/' . ($baharu ? 'create-account.js' : 'view-account.js')) }}"></script>
    @stack('penyelarasFields')
		<script type="text/javascript">

			const borang = document.getElementById('kt_create_account_form');
			let simpanan = Promise.resolve();
			$(".save-form, .save-next-button").click(function(e){
				e.preventDefault();
				if (borang.simpanDokumen && borang.querySelector('.current #status-dokumen')) return;
				const data = $(borang).serialize();
				simpanan = simpanan.then(() => $.ajax({
					type: 'post',
					url: "{{ route('simpan') }}",
					data
				})).catch(() => {
					toastr.error('Draf gagal disimpan. Sila cuba lagi.');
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
				mesej.textContent = 'Sedang menyimpan dokumen...';
				try {
					// Tunggu rekod permohonan dicipta sebelum menyimpan fail.
					if (await simpanan === false) {
						throw new Error('Draf belum disimpan. Kembali ke langkah sebelumnya dan tekan Teruskan semula.');
					}
					const data = new FormData();
                    data.append('no_kp', borang.elements.no_kp.value);
					data.append('_token', borang.querySelector('[name="_token"]').value);
					for (const input of borang.querySelectorAll('[data-dokumen-deraf]')) {
						if (input.files.length) data.append(input.name, input.files[0]);
						input.disabled = true;
						const nota = borang.elements['nota_' + input.name];
						data.append(nota.name, nota.value);
					}
					const response = await fetch("{{ route('penyelaras.dokumen.simpan') }}", {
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
					mesej.textContent = Object.keys(result.dokumen).length ? 'Dokumen draf telah disimpan.' : 'Sila pilih dokumen yang diperlukan.';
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

@endpush
</x-default-layout>
