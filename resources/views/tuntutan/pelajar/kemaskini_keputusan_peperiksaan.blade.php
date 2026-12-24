<x-default-layout> 
<head>
	{{-- <link rel="stylesheet" href="/assets/css/saringan.css"> --}}
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
	<script src="https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>
	<script src="https://cdn.datatables.net/1.10.22/js/dataTables.bootstrap4.min.js"></script>
</head>

<style>
    .exam-page {
        --accent: #501889;
        --line: #e7e1ef;
        display: grid;
        grid-template-columns: minmax(0, 1.4fr) minmax(410px, 1fr);
        gap: 24px;
        align-items: start;
        max-width: 1380px;
        margin: auto;
        color: #172039;
        font-size: 1.06rem;
    }
    .exam-page .exam-panel {
        background: white;
        border: 1px solid var(--line);
        box-shadow: 0 5px 24px #32145709;
        border-radius: 16px;
        padding: clamp(18px, 2vw, 30px);
        min-width: 0;
    }
    .exam-page :is(h1,h2,h3) { display: flex; align-items: center; gap: 10px; font-size: 1.45rem; margin: 0 0 20px; }
    .exam-page :is(h1,h2) i { color: var(--accent); background: #f3edfb; padding: 11px; border-radius: 12px; font-size: 1.3rem; }
    .exam-page h3 { font-size: 1.16rem; margin-bottom: 14px; }
    .exam-page h3 i { color: var(--accent); font-size: 1.25rem; }
    .exam-page .exam-academic { background: #f8f6fc; padding: 20px; border-radius: 12px; }
    .exam-page dl { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin: 0; overflow-wrap: anywhere; }
    .exam-page dt { color: #655e77; font-weight: 500; margin-bottom: 4px; }
    .exam-page dd { font-weight: 600; margin: 0; }
    .exam-page .exam-period { grid-template-columns: 1fr 2fr; margin: 20px 0; }
    .exam-page .exam-period dd { background: #f7f8fb; border-radius: 8px; padding: 12px; flex: 1; }
    .exam-page .exam-period div { display: flex; flex-direction: column; }
    .exam-page .exam-period dt, .exam-page label { color: #172039; font-weight: 600; margin-bottom: 7px; }
    .exam-page a { color: var(--accent); font-weight: 600; }
    .exam-page a:hover { text-decoration: underline; }
    .exam-page .exam-upload { padding: 16px; background: #fcfaff; border: 1px dashed #bca3d7; border-radius: 12px; }
    .exam-page .exam-upload:focus-within { border-color: var(--accent); }
    .exam-page input[type=file] { width: 100%; color: #524b62; cursor: pointer; }
    .exam-page input::file-selector-button { border: 0; background: #eee5fa; color: var(--accent); font-weight: 600; padding: 9px 14px; margin-right: 10px; border-radius: 8px; cursor: pointer; }
    .exam-page .exam-help { font-size: .97rem; color: #635d72; margin-top: 10px; }
    .exam-page .exam-save { display: flex; align-items: flex-end; justify-content: space-between; gap: 16px; margin-top: 22px; }
    .exam-page #cgpa { max-width: 230px; border: 1px solid #dcd6e7; background: white; }
    .exam-page #submitButton { background: var(--accent); color: white; min-width: 118px; }
    .exam-page #submitButton:hover { background: #38105f; }
    .exam-page .table-responsive { border: 1px solid var(--line); border-radius: 12px; }
    .exam-page #sortTable { width: 100%; border-collapse: collapse; margin: 0; font-variant-numeric: tabular-nums; }
    .exam-page #sortTable :is(th,td) { padding: 12px 8px; text-align: center; vertical-align: middle; }
    .exam-page #sortTable th { background: #f3edfb; color: #41176c; font-weight: 600; }
    .exam-page #sortTable :is(th,td):first-child { text-align: left; padding-left: 14px; }
    .exam-page #sortTable tr + tr { border-top: 1px solid var(--line); }
    .exam-page #sortTable tbody tr:hover { background: #faf8fd; }
    .exam-page .exam-tools { white-space: nowrap; }
    .exam-page .exam-tools a { display: inline-flex; align-items: center; justify-content: center; gap: 5px; min-width: 34px; min-height: 34px; border-radius: 8px; background: #f3edfb; padding: 0 9px; }
    .exam-page .exam-tools .exam-delete { color: #b32546; background: #fff0f3; }
    .exam-page .exam-tools i { color: inherit; font-size: 1.1rem; }
    @media (max-width: 1280px) { .exam-page { grid-template-columns: minmax(0, 1fr); max-width: 900px; } }
    @media (max-width: 600px) {
        .exam-page dl, .exam-page .exam-period { grid-template-columns: 1fr; gap: 12px; }
        .exam-page .exam-save { flex-direction: column; align-items: stretch; }
        .exam-page #cgpa { max-width: none; }
        .exam-page #sortTable :is(th,td) { padding: 10px 5px; }
    }
</style>
<div id="kt_app_content" class="app-content flex-column-fluid">
    <div id="kt_app_content_container" class="app-container container-xxl">
        <div class="exam-page">
            <form class="exam-panel" action="{{ route('save') }}" method="post" enctype="multipart/form-data" id="keputusan">
                @csrf
                <h1><i class="bi bi-file-earmark-text" aria-hidden="true"></i>Kemas Kini Keputusan Peperiksaan</h1>
                <section class="exam-academic">
                    <h3><i class="bi bi-mortarboard" aria-hidden="true"></i>Maklumat Akademik</h3>
                    <dl>
                        <div>
                            <dt>Nama Institusi</dt>
                            <dd>{{ $akademik?->infoipt?->nama_institusi ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt>Peringkat Pengajian</dt>
                            <dd>{{ $akademik?->peringkat?->peringkat ?? $akademik->peringkat_pengajian ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt>Nama Kursus</dt>
                            <dd>{{ $akademik->nama_kursus ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt>Tempoh Pengajian</dt>
                            <dd>{{ $akademik?->tarikh_mula ? \Carbon\Carbon::parse($akademik->tarikh_mula)->format('d/m/Y') : '-' }}
                                &ndash; {{ $akademik?->tarikh_tamat ? \Carbon\Carbon::parse($akademik->tarikh_tamat)->format('d/m/Y') : '-' }}</dd>
                        </div>
                    </dl>
                </section>
                <input type="hidden" name="sesi" value="{{ $previousSesi }}">
                <input type="hidden" name="semester" value="{{ $sesiLepas }}">
                <dl class="exam-period">
                    <div>
                        <dt>Tahun Pengajian</dt>
                        <dd>{{ $previousSesi ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt>Sesi</dt>
                        <dd>
                            @if ($sesiLepas == '1')
                                Sesi 1 (Kemasukan Julai sehingga Disember)
                            @elseif ($sesiLepas == '2')
                                Sesi 2 (Kemasukan Januari sehingga Jun)
                            @else
                                -
                            @endif
                        </dd>
                    </div>
                </dl>
                <div class="d-flex flex-wrap justify-content-between gap-2 mb-2">
                    <label for="kepPeperiksaan">Salinan Keputusan Peperiksaan</label>
                    <a href="/assets/contoh/cgpa.pdf" target="_blank" rel="noopener">Papar contoh <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i></a>
                </div>
                <div class="exam-upload">
                    <input type="file" id="kepPeperiksaan" name="kepPeperiksaan[]" aria-describedby="exam-help" required accept=".pdf, .jpg, .png, .jpeg" oninvalid="this.setCustomValidity('Sila muat naik salinan keputusan.')" oninput="setCustomValidity('')"/>
                    <div class="exam-help" id="exam-help">
                        PDF, JPG, JPEG atau PNG &middot; Maksimum 2 MB
                        <a class="d-inline-block ms-2" href="https://compressjpeg.com/" target="_blank" rel="noopener">Kecilkan saiz JPEG</a>
                    </div>
                </div>
                <div class="exam-save">
                    <div>
                        <label for="cgpa">Purata Nilai Gred (PNG)</label>
                        <input id="cgpa" type="number" name="cgpa" class="form-control form-control-solid" step="0.01" max="4.00" pattern="^[0-4](\.\d{1,2})?$" placeholder="3.50" required oninvalid="this.setCustomValidity('Sila isi.')" oninput="setCustomValidity('')"/>
                    </div>
                    <button id="submitButton" type="submit" class="btn">Simpan</button>
                </div>
            </form>
            <section class="exam-panel">
                <h2 id="exam-history"><i class="bi bi-clock-history" aria-hidden="true"></i>Sejarah Keputusan Peperiksaan</h2>
                <div class="table-responsive">
                    <table id="sortTable" aria-labelledby="exam-history">
                        <thead>
                            <tr>
                                <th scope="col">Tahun Pengajian</th>
                                <th scope="col">Sesi</th>
                                <th scope="col">PNG</th>
                                <th scope="col">Tindakan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($peperiksaan as $rekod)
                                <tr>
                                    <td>{{ $rekod->sesi }}</td>
                                    <td>{{ $rekod->semester }}</td>
                                    <td class="fw-bold">{{ $rekod->cgpa }}</td>
                                    <td class="exam-tools">
                                        <a href="/assets/dokumen/peperiksaan/{{ $rekod->kepPeperiksaan }}" target="_blank" rel="noopener">
                                            <i class="bi bi-eye" aria-hidden="true"></i>Papar
                                        </a>
                                        <a class="exam-delete" href="{{ route('keputusan.delete', ['id' => $rekod->id]) }}"
                                           title="Padam" aria-label="Padam keputusan {{ $rekod->sesi }} sesi {{ $rekod->semester }} PNG {{ $rekod->cgpa }}"
                                           onclick="return confirm('Adakah anda pasti ingin padam keputusan ini?')">
                                            <i class="bi bi-trash" aria-hidden="true"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center py-8">Belum ada rekod keputusan peperiksaan.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
<script>
	//cgpa
	$(document).ready(function(){
		$('#cgpa').on('change', function() {
			var cgpa = parseFloat($(this).val());
			if (cgpa >= 0.0 && cgpa < 2.0) {
				Swal.fire({
					icon: 'warning',
					title: 'Pengesahan Keputusan Peperiksaan!',
					text: 'PNG anda bawah 2.00. Sila klik butang "Hantar Pengesahan" untuk pengesahan daripada sekretariat KPT.',
					confirmButtonText: 'OK'
				}).then((result) => {
					if (result.isConfirmed) {
						// Change button text to "Hantar Pengesahan"
						$('#submitButton').text('Hantar Pengesahan');
					}
				});
			} 
		});
	});
	</script>
<script>
	@if(session('success'))
		Swal.fire({
			icon: 'success',
			title: 'Berjaya!',
			text: ' {!! session('success') !!}',
			confirmButtonText: 'OK'
		});
	@endif
	@if(session('error'))
		Swal.fire({
			icon: 'warning',
			title: 'Peringatan!',
			text: ' {!! session('error') !!}',
			confirmButtonText: 'OK'
		});
	@endif
</script>
<!--end::Javascript-->


</x-default-layout> 
