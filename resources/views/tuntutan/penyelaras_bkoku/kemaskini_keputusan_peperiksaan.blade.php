<x-default-layout>
    <style>
        .exam-page { display:grid; grid-template-columns: minmax(0, 3fr) minmax(25rem, 2fr); align-items:start; gap:1.5rem; }
        .exam-page .card { padding:clamp(1rem,2vw,2rem); border:1px solid #e7e3ee; border-radius:1rem; min-width:0; }
        .exam-page h2 { font-size:1.4rem; border-bottom:1px solid #e7e3ee; padding-bottom:1rem; margin-bottom:1.5rem; }
        .exam-page h2 i { color:#531b80; margin-right:.6rem; }
        .exam-page dl { display:grid; grid-template-columns:repeat(auto-fit,minmax(min(100%,17rem),1fr)); gap:1.2rem; }
        .exam-page dt { font-weight:500; color:#58637a; }
        .exam-page dd { margin:.3rem 0 0; font-weight:600; overflow-wrap:anywhere; }
        .exam-page table :is(th,td) { padding:.85rem !important; vertical-align:middle; }
        .exam-page th { background:#390060; color:white; }
        .exam-page input[type=radio] { accent-color:#531b80; }
        @media(max-width:1050px){ .exam-page { grid-template-columns:1fr; } }
    </style>
    <div class="exam-page">
        <section class="card">
            <h2><i class="fas fa-graduation-cap"></i>Keputusan Peperiksaan</h2>
            <div class="rounded p-5 mb-6" style="background:#f8f6fb">
                <h3 class="fs-5 mb-4">Maklumat Akademik</h3>
                <dl class="mb-0">
                    <div><dt>Nama</dt><dd>{{ $smoku?->nama }}</dd></div>
                    <div><dt>No. Kad Pengenalan</dt><dd>{{ $smoku?->no_kp }}</dd></div>
                    <div><dt>Nama Institusi</dt><dd>{{ $akademik?->akademik_nama_institusi ?? '-' }}</dd></div>
                    <div><dt>Peringkat Pengajian</dt><dd>{{ $akademik?->akademik_peringkat ?? $akademik?->peringkat_pengajian }}</dd></div>
                    <div><dt>Nama Kursus</dt><dd>{{ $akademik?->nama_kursus }}</dd></div>
                    <div><dt>Tempoh Pengajian</dt><dd>{{ $akademik?->tarikh_mula ? \Carbon\Carbon::parse($akademik->tarikh_mula)->format('d/m/Y') : '-' }} – {{ $akademik?->tarikh_tamat ? \Carbon\Carbon::parse($akademik->tarikh_tamat)->format('d/m/Y') : '-' }}</dd></div>
                </dl>
            </div>
            <form action="{{ route('bkoku.keputusan.hantar',$smoku_id) }}" method="post" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="nama" value="{{ $smoku?->nama }}">
                <input type="hidden" name="no_kp" value="{{ $smoku?->no_kp }}">
                @php
                    $sesiPaparan = (blank($sesiLepas) || $sesiLepas === 'Tiada') ? $sesiSemasa : $sesiLepas;
                @endphp
                <input type="hidden" name="sesi" value="{{ $previousSesi }}">
                <input type="hidden" name="semester" value="{{ $sesiPaparan }}">
                <dl>
                    <div><dt>Tahun Pengajian</dt><dd>{{ $previousSesi ?? '-' }}</dd></div>
                    <div><dt>Sesi</dt><dd>{{ [1=>'Sesi 1 (Kemasukan Julai hingga Disember)',2=>'Sesi 2 (Kemasukan Januari hingga Jun)'][$sesiPaparan] ?? '-' }}</dd></div>
                </dl>
                <label class="form-label mt-4" for="kepPeperiksaan">Salinan Keputusan Peperiksaan</label>
                <input type="file" class="form-control" id="kepPeperiksaan" name="kepPeperiksaan" accept=".pdf,.jpg,.jpeg,.png">
                <p class="mt-2 text-gray-700">PDF, JPG, JPEG atau PNG sehingga 2 MB.
                    <a href="https://compressjpeg.com/" target="_blank" rel="noopener">Kecilkan saiz gambar JPEG</a>
                </p>
                <fieldset class="my-6">
                    <legend class="fs-6 fw-bold">Jenis Keputusan</legend>
                    <div class="d-flex flex-wrap gap-4 mb-4">
                        <label class="border rounded p-3"><input type="radio" name="choice" value="pointer" required> CGPA</label>
                        <label class="border rounded p-3"><input type="radio" name="choice" value="penyelidikan" required> Penyelidikan</label>
                    </div>
                    <div id="cgpa-input" style="display:none">
                        <label class="form-label" for="exam-score">CGPA</label>
                        <input id="exam-score" type="number" class="form-control" step="0.01" max="4.00" disabled>
                    </div>
                    <div id="penyelidikan-input" style="display:none">
                        <label class="form-label" for="exam-result">Keputusan Penyelidikan</label>
                        <select id="exam-result" class="form-select" data-control="select2" data-placeholder="Pilih" disabled>
                            <option value=""></option>
                            <option value="LULUS">Lulus</option>
                            <option value="TIDAK LULUS">Tidak Lulus</option>
                        </select>
                    </div>
                </fieldset>
                <div class="d-flex justify-content-end"><button id="submitButton" class="btn btn-primary" type="submit">Simpan</button></div>
            </form>
        </section>
        <section class="card">
            <h2><i class="fas fa-history"></i>Sejarah Keputusan Peperiksaan</h2>
            <div class="table-responsive">
                <table class="table table-bordered text-center mb-0">
                    <thead><tr><th>Tahun</th><th>Sesi</th><th>Keputusan</th><th>Salinan</th><th>Padam</th></tr></thead>
                    <tbody>
                        @forelse ($peperiksaan as $exam)
                            <tr>
                                <td>{{ $exam->sesi }}</td><td>{{ $exam->semester }}</td><td>{{ $exam->cgpa }}</td>
                                <td>
                                    @if ($exam->kepPeperiksaan)
                                        <button class="btn btn-sm btn-light-primary" type="button" data-copy="{{ asset('assets/dokumen/peperiksaan/'.$exam->kepPeperiksaan) }}">Papar</button>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td><a href="{{ route('bkoku.keputusan.delete', ['id'=>$exam->id]) }}" aria-label="Padam keputusan sesi {{ $exam->semester }}" onclick="return confirm('Adakah anda pasti ingin memadam keputusan ini?')"><i class="fas fa-trash text-danger"></i></a></td>
                            </tr>
                        @empty
                            <tr><td colspan="5">Tiada rekod keputusan peperiksaan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
    @include('tuntutan.penyelaras_bkoku.keputusan_peperiksaan', ['previewOnly'=>true])
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const cgpaInput = $('#cgpa-input');
            const penyelidikanInput = $('#penyelidikan-input');
            const submitButton = $('#submitButton');
            const cgpaField = cgpaInput.find('input');
            const penyelidikanField = penyelidikanInput.find('select');

            $('input[name="choice"]').on('change', function () {
                if (this.value === 'pointer') {
                    // Show CGPA, hide Penyelidikan
                    cgpaInput.show();
                    penyelidikanInput.hide();
                    penyelidikanField.val('').trigger('change.select2');

                    // Enable + name cgpa (so it will submit)
                    cgpaField.prop('disabled', false).prop('required', true).attr('name', 'cgpa');

                    // Disable + remove name (so it won't submit)
                    penyelidikanField.prop('disabled', true).prop('required', false).removeAttr('name').val('');

                } else if (this.value === 'penyelidikan') {
                    // Show Penyelidikan, hide CGPA
                    penyelidikanInput.show();
                        submitButton.text('Simpan');
                    cgpaInput.hide();
                    cgpaField.val('');

                    // Enable + name cgpa (so it will submit)
                    penyelidikanField.prop('disabled', false).prop('required', true).attr('name', 'cgpa');

                    // Disable + remove name (so it won't submit)
                    cgpaField.prop('disabled', true).prop('required', false).removeAttr('name').val('');
                }

                // Clear radio validity
                $('input[name="choice"]').each(function () {
                    this.setCustomValidity('');
                });
            });

            cgpaField.on('change', function() {
                const cgpa = parseFloat($(this).val());
                if (cgpa >= 0.0 && cgpa < 2.0) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Pengesahan Keputusan Peperiksaan!',
                        text: 'PNG pelajar bawah 2.00. Sila klik butang "Hantar Pengesahan" untuk pengesahan daripada sekretariat KPT.',
                        confirmButtonText: 'OK'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $('#submitButton').text('Hantar Pengesahan');
                        }
                    });
                } else {
                    submitButton.text('Hantar');
                }
            });
            @if ($errors->any())
                Swal.fire({
                    icon: 'error',
                    title: 'Dokumen gagal dimuat naik',
                    text: @json($errors->all()).join('\n'),
                    confirmButtonText: 'OK'
                });
            @endif
            @if(session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Berjaya!',
                    text: @json(session('success')),
                    confirmButtonText: 'OK'
                });
            @endif
            @if(session('error'))
                Swal.fire({
                    icon: 'warning',
                    title: 'Peringatan!',
                    text: @json(session('error')),
                    confirmButtonText: 'OK'
                });
            @endif
        });
    </script>
</x-default-layout>
