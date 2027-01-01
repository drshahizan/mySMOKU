<x-default-layout>
    @include('kemaskini.sekretariat._paparan')
    <head>
        <link rel="stylesheet" href="/assets/css/saringan.css">
    </head>
<div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
    <!--begin::Title-->
    <h1 class="page-heading d-flex text-dark fw-bold fs-3 flex-column justify-content-center my-0">Kemaskini</h1>
    <!--end::Title-->
    <!--begin::Breadcrumb-->
    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
        <!--begin::Item-->
        <li class="breadcrumb-item text-muted">
            <a href="/" class="text-dark text-hover-primary" style="color:darkblue">Kemaskini</a>
        </li>
        <!--end::Item-->
        <!--begin::Item-->
        <li class="breadcrumb-item">
            <span class="bullet bg-gray-400 w-5px h-2px"></span>
        </li>
        <!--end::Item-->
        <!--begin::Item-->
        <li class="breadcrumb-item text-dark" style="color:darkblue">Senarai Pelajar</li>
        <!--end::Item-->
    </ul>
    <!--end::Breadcrumb-->
</div>  
<br>
<div class="row clearfix">
    <!--begin::Content-->
    <div class="col-lg-12">
        <!--begin::Card-->
        <div class="card sispo-urus">
            <!--begin::Header-->
            <div class="header">
                <h2 class="tajuk-urus"><i class="fas fa-clipboard-check me-3" aria-hidden="true"></i>Pengesahan CGPA</h2>
            </div>
            <!--end::Header-->
            <!--begin::Card body-->
            <div class="body">
                <!--begin::Table-->
                <div class="table-responsive">
                    <table id="sortTable2" class="table jadual-urus table-striped table-hover dataTable js-exportable">
                        <thead>
                            <tr>
                                <th class="text-center"><b>Nama</b></th>
								<th style="width: 20%" class="text-center"><b>No. Kad Pengenalan</b></th>
								<th style="width: 12%" class="text-center"><b>Semester</b></th>
                                <th style="width: 10%" class="text-center"><b>GPA</b></th>
                                <th style="width: 14%" class="text-center"><b>Status</b></th>
                                <th style="width: 13rem" class="text-center"><b>Pengesahan</b></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pengesahan_cgpa as $pelajar)
                                @php
                                // dd ($layak);
                                                
                                    $text = ucwords(strtolower($pelajar->nama)); // Assuming you're sending the text as a POST parameter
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
                                    $pemohon = implode(' ', $result);
                                                                   
                            

                                @endphp
                            <tr>
                                <td>
                                    {{ $pemohon}}
                                </td>
                                <td class="text-center">
                                    {{ $pelajar->no_kp}}
                                </td>
                                <td class="text-center">
                                    {{ $pelajar->semester}}
                                </td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-info btn-sm w-auto h-auto px-3 py-2"
                                            data-bs-toggle="modal" data-bs-target="#examPreview" aria-haspopup="dialog"
                                            aria-label="Papar keputusan {{ $pemohon }}, semester {{ $pelajar->semester }}, GPA {{ $pelajar->cgpa }}"
                                            data-name="{{ $pemohon }}" data-semester="{{ $pelajar->semester }}"
                                            data-file="{{ filled($pelajar->kepPeperiksaan) ? asset('assets/dokumen/peperiksaan/' . $pelajar->kepPeperiksaan) : '' }}">
                                        {{ $pelajar->cgpa }}
                                    </button>
                                </td>
                                
                               
                                    <td class="text-center">
                                        @if($pelajar->pengesahan_rendah == '2')
											<div class="badge badge-light-success fw-bold">Berjaya</div>
										@elseif($pelajar->pengesahan_rendah == '1')
                                            <div class="badge badge-light-warning fw-bold">Pengesahan GPA</div>
                                        @elseif($pelajar->pengesahan_rendah == '0')    
											<div class="badge badge-light-danger fw-bold">Tidak Berjaya</div>
										@endif
                                        
                                    </td>
                                
                                
                                
                                <td class="text-center">
                                    <!--begin::Edit-->
                                    <form action="{{ route('kemaskini.pengesahan.cgpa', $pelajar->id_result) }}" method="post">
                                        @csrf
                                        <select name="status" class="form-select form-select-sm sispo-choice"
                                                data-control="select2" data-hide-search="true" data-dropdown-css-class="sispo-options"
                                                onchange="submitForm(this)">
                                            <option>Pilih</option>
                                            <option value="2" {{ $pelajar->pengesahan_rendah == '2' ? 'selected' : '' }}>Disokong</option>
                                            <option value="0" {{ $pelajar->pengesahan_rendah == '0' ? 'selected' : '' }}>Tidak Disokong</option>
                                            
                                        </select>
                                    </form>
                                    <!--end::Edit-->
                                </td>
                                
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <!--end::Table-->
            </div>
            <!--end::Card body-->
        </div>
        <!--end::Card-->
    </div>
    <!--end::Content-->
</div>
<div class="modal fade" id="examPreview" tabindex="-1" aria-labelledby="examPreviewTitle" aria-describedby="examStudent" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable modal-fullscreen-md-down">
        <div class="modal-content">
            <div class="modal-header py-4">
                <div>
                    <h2 class="modal-title fs-4" id="examPreviewTitle">Keputusan Peperiksaan</h2>
                    <p class="mb-0 mt-1 text-gray-700" id="examStudent"></p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body p-0 text-center">
                <p class="py-10 mb-0" role="status"></p>
                <iframe class="w-100 border-0 align-top" style="height: 70vh" title="Pratonton keputusan peperiksaan" hidden></iframe>
                <img class="mw-100" style="max-height: 70vh" alt="Keputusan peperiksaan" hidden>
            </div>
            <div class="modal-footer py-3">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
                <a class="btn btn-primary" download hidden>
                    <i class="fas fa-download" aria-hidden="true"></i> Muat Turun
                </a>
            </div>
        </div>
    </div>
</div>

<script>
    (() => {
        const modal = document.getElementById('examPreview');
        const message = modal.querySelector('[role="status"]');
        const download = modal.querySelector('a[download]');
        const frame = modal.querySelector('iframe');
        const image = modal.querySelector('img');
        let request;
        let previewUrl;

        modal.addEventListener('show.bs.modal', async ({ relatedTarget: button }) => {
            const { name, semester, file } = button.dataset;
            modal.querySelector('#examStudent').textContent =
                name + '  |  Semester ' + semester + '  |  GPA ' + button.textContent.trim();
            message.hidden = false;
            if (!file) {
                message.textContent = 'Tiada dokumen keputusan peperiksaan untuk rekod ini.';
                return;
            }

            message.textContent = 'Memuatkan dokumen...';
            request = new AbortController();
            const { signal } = request;
            try {
                const response = await fetch(file, { signal });
                if (!response.ok) throw new Error('Document unavailable');
                const documentFile = await response.blob();
                if (signal.aborted) return;
                if (!['application/pdf', 'image/jpeg', 'image/png'].includes(documentFile.type)) {
                    message.textContent = 'Pratonton dokumen tidak tersedia.';
                    return;
                }

                previewUrl = URL.createObjectURL(documentFile);
                const viewer = documentFile.type === 'application/pdf' ? frame : image;
                viewer.src = previewUrl;
                viewer.hidden = false;
                message.hidden = true;
                download.href = file;
                download.hidden = false;
            } catch (error) {
                if (!signal.aborted) message.textContent = 'Dokumen tidak dapat dimuatkan. Sila cuba lagi.';
            }
        });

        modal.addEventListener('hidden.bs.modal', () => {
            request?.abort();
            for (const viewer of [frame, image]) {
                viewer.hidden = true;
                viewer.removeAttribute('src');
            }
            if (previewUrl) URL.revokeObjectURL(previewUrl);
            previewUrl = null;
            download.hidden = true;
            download.removeAttribute('href');
        });
    })();
</script>

<!--begin::Javascript-->
<script>
    function submitForm(selectElement) {
        // Show confirmation dialog
        const confirmation = confirm("Teruskan untuk kemaskini pengesahan GPA pelajar?");
        
        // If user confirms, proceed to submit the form
        if (confirmation) {
            // Get the selected value
            const selectedValue = selectElement.value;

            // Find the associated form
            const form = selectElement.closest('form');

            // Set the selected value as a hidden input
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'status'; // Change to your desired input name
            input.value = selectedValue;
            form.appendChild(input);

            // Submit the form
            form.submit();
        }
    }

</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        $('#sortTable2').DataTable({
            autoWidth: false,
            ordering: true, // Enable manual sorting
            order: [], // Disable initial sorting
            language: {
                "url": "/assets/lang/Malay.json"
            }
        });
    });
</script>


<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
<script>
	@if(session('success'))
		Swal.fire({
			icon: 'success',
			title: 'Disokong!',
			text: ' {!! session('success') !!}',
			confirmButtonText: 'OK'
		});
	@endif
	@if(session('failed'))
		Swal.fire({
			icon: 'error',
			title: 'Tidak Disokong!',
			text: ' {!! session('failed') !!}',
			confirmButtonText: 'OK'
		});
	@endif
</script>

<!--end::Javascript-->     
</x-default-layout>