<div class="modal fade" id="kt_modal_tuntutan{{ $layak->smoku_id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable mw-650px">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="fs-3"><i class="fas fa-wallet me-2" style="color:#531b80"></i>Tuntutan Elaun Wang Saku</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('bkoku.hantar.tuntutan',$layak->smoku_id) }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="rounded p-5 mb-6" style="background:#f8f6fb">
                        <div class="fw-bold mb-2">{{ $smoku?->nama }}</div>
                        No. Kad Pengenalan &nbsp; {{ $smoku?->no_kp }}
                        <input type="hidden" name="nama" value="{{ $smoku?->nama }}">
                        <input type="hidden" name="no_kp" value="{{ $smoku?->no_kp }}">
                    </div>
                    <div class="row gx-10 mb-5">

                    <div class="col-lg-6">
                    <label class="form-label fs-6 fw-bold text-gray-700 mb-3">Tahun Pengajian</label>
                    <div class="mb-5">
                    @php
                    $year = date('Y');
                    $nextYear = $year + 1;
                    $sesiSemasa = $year . '/' . $nextYear;
                    $isDikembalikan = (int) ($tuntutan?->status ?? 0) === 5;
                    $isDihantar = (int) ($tuntutan?->status ?? 0) === 2;
                    @endphp

                    @if($isDikembalikan)
                    <input type="hidden" name="sesi" value="{{ $tuntutan?->sesi }}">
                    @endif

                    <select name="sesi"
                    class="form-select form-select-solid"
                    data-control="select2" data-dropdown-parent="#kt_modal_tuntutan{{ $layak->smoku_id }}"

                    data-placeholder="Pilih"
                    required
                    oninvalid="this.setCustomValidity('Sila pilih tahun pengajian.')"
                    oninput="setCustomValidity('')"
                    {{ $isDikembalikan ? 'disabled' : '' }}>

                    <option></option>
                    @for ($i = -1; $i <= 1; $i++)
                    @php
                    $start = $year + $i;
                    $end = $start + 1;
                    $sesi = $start . '/' . $end;
                    @endphp
                    <option value="{{ $sesi }}" {{ $tuntutan?->sesi == $sesi ? 'selected' : '' }}>
                    {{ $sesi }}
                    </option>
                    @endfor
                    </select>

                    </div>

                    </div>
                    <div class="col-lg-6">
                    <label class="form-label fs-6 fw-bold text-gray-700 mb-3">Sesi</label>

                    <div class="mb-5">
                    @if($isDikembalikan)
                    <input type="hidden" name="semester" value="{{ $tuntutan?->semester }}">
                    @endif
                    <select name="semester"  class="form-select form-select-solid" data-control="select2" data-dropdown-parent="#kt_modal_tuntutan{{ $layak->smoku_id }}"  data-placeholder="Pilih" required oninvalid="this.setCustomValidity('Sila pilih sesi.')" oninput="setCustomValidity('')" {{ $isDikembalikan ? 'disabled' : '' }}>
                    <option></option>
                    <option value="1" {{ $tuntutan?->semester == 1 ? 'selected' : '' }}>Sesi 1 (Kemasukan Julai sehingga Disember)</option>
                    <option value="2" {{ $tuntutan?->semester == 2 ? 'selected' : '' }}>Sesi 2 (Kemasukan Januari sehingga Jun)</option>
                    </select>
                    </div>
                    </div>

                    </div>
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 rounded p-5 mb-6" style="background:#f8f6fb;color:#531b80">
                        <label class="fw-semibold"><input class="form-check-input me-2" type="checkbox" name="wang_saku" value="1" checked disabled> Tuntut Elaun Wang Saku</label>
                        <strong class="fs-3">RM {{ number_format($amaun->jumlah, 2) }}</strong>
                        <input type="hidden" name="amaun_wang_saku" value="{{ number_format($amaun->jumlah, 2, '.', '') }}">
                    </div>
                    <div class="d-flex justify-content-end gap-3">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary" @disabled($isDihantar)>{{ $isDihantar ? 'Tuntutan Telah Dihantar' : 'Hantar' }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@once
    @push('bkokuModals')
    <script>
        document.addEventListener('shown.bs.modal', event => {
            const modal = event.target;
            if (!modal.matches('[id^="kt_modal_tuntutan"]')) return;
            $(modal).find('select:not(.select2-hidden-accessible)').select2({
                dropdownParent: $(modal), width: '100%', minimumResultsForSearch: 0
            });
        });
    </script>
    @endpush
@endonce
