<x-default-layout>
<head>
    <link rel="stylesheet" href="/assets/css/saringan.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.22/js/dataTables.bootstrap4.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@10/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
</head>

<style>
    .claim-form {
        --purple: #501889;
        max-width: 980px;
        margin: 0 auto;
        padding: clamp(18px, 3vw, 36px);
        border: 1px solid #e8e2f0;
        border-radius: 16px;
        background: #fff;
        color: #172039;
        box-shadow: 0 5px 24px #32145709;
        overflow-wrap: anywhere;
    }
    .claim-form .claim-line { display: flex; align-items: center; flex-wrap: wrap; justify-content: space-between; gap: 14px; }
    .claim-form h1, .claim-form h2 { display: flex; align-items: center; gap: 10px; margin: 0; }
    .claim-form h1 { font-size: 1.6rem; }
    .claim-form h2 { font-size: 1.18rem; margin-bottom: 18px; }
    .claim-form i { color: var(--purple); font-size: 1.25rem; }
    .claim-form h1 i { padding: 12px; background: #f3edfb; border-radius: 12px; }
    .claim-form .claim-state { padding: 7px 14px; border-radius: 30px; background: #f3edfb; color: var(--purple); font-weight: 600; }
    .claim-form .claim-state.returned { background: #fff1df; color: #894100; }
    .claim-form .claim-state.sent, .claim-form #submitButton:disabled {
        background: #e6f8ef; color: #106743; opacity: 1; border: 0;
    }
    .claim-form .academic { margin: 22px 0 26px; padding: clamp(16px, 2vw, 24px); border-radius: 12px; background: #f8f6fc; }
    .claim-form dl { display: grid; grid-template-columns: 1fr 1fr; gap: 18px 24px; margin: 0; }
    .claim-form dt { font-weight: 500; color: #64627a; margin-bottom: 4px; }
    .claim-form dd { font-weight: 600; margin: 0; font-size: 1.08rem; }
    .claim-form .select2-container { width: 100% !important; }
    .claim-form .select2-selection.select2-selection--single { border: 1px solid #dcd6e7; background-color: white; height: auto; min-height: 46px; }
    .claim-form .select2-selection .select2-selection__rendered { white-space: normal; line-height: 1.5; }
    .claim-form .allowance { border: 1px solid #e2d5f5; background: #faf8ff; border-radius: 12px; padding: 18px 20px; }
    .claim-form .allowance strong { font-size: 1.6rem; color: var(--purple); font-variant-numeric: tabular-nums; }
    .claim-form #wang_saku { background-color: var(--purple); opacity: 1; }
    .claim-form .claim-actions { display: flex; justify-content: flex-end; margin-top: 24px; }
    .claim-form #submitButton.btn-primary:enabled { background-color: var(--purple); }
    .claim-form #submitButton.btn-primary:enabled:hover { background-color: #38105f; }
    .claim-form #submitButton i { color: inherit; }
    @media (max-width: 620px) {
        .claim-form dl { grid-template-columns: 1fr; gap: 14px; }
        .claim-form #submitButton { width: 100%; }
    }
</style>
<div id="kt_app_content" class="app-content flex-column-fluid">
    <div id="kt_app_content_container" class="app-container container-xxl">
        <form class="claim-form" action="{{ route('hantar.tuntutan') }}" method="post" enctype="multipart/form-data">
            @php
                $claimStatus = (int) $tuntutan?->status;
            @endphp
            <div class="claim-line mb-5">
                <h1><i class="bi bi-file-earmark-text" aria-hidden="true"></i>Borang Tuntutan</h1>
                <span class="claim-state {{ $claimStatus === 2 ? 'sent' : ($claimStatus === 5 ? 'returned' : '') }}">
                    {{ match ($claimStatus) { 1 => 'Draf', 2 => 'Dihantar', 5 => 'Dikembalikan', default => 'Baharu' } }}
                </span>
            </div>
            @csrf
            @if ($tuntutan && in_array((int) $tuntutan->status, [1, 5], true))
                <input type="hidden" name="tuntutan_id" value="{{ $tuntutan->id }}">
                <div class="alert alert-info">
                    Kemas kini tuntutan <strong>{{ $tuntutan->no_rujukan_tuntutan }}</strong>
                    · Tahun asal {{ $tuntutan->sesi }} · Sesi {{ $tuntutan->semester }}
                </div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
            @endif
            <section class="academic">
                <h2><i class="bi bi-mortarboard" aria-hidden="true"></i>Maklumat Akademik</h2>
                <dl>
                    <div>
                        <dt>Nama Institusi</dt>
                        <dd>{{ $akademik->nama_institusi ?? '-' }}</dd>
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
            <h2><i class="bi bi-calendar3" aria-hidden="true"></i>Maklumat Tuntutan</h2>
            <div class="row gx-6">
                <!--begin::Col-->
                <div class="col-xl-5">
                    <label for="sesi" class="form-label fs-6 fw-bold text-gray-700 mb-3">Tahun Pengajian</label>
                    <div class="mb-5">
                        @php
                            $year = (int) $currentSesi;
                            $years = [$year - 1, $year, $year + 1];
                            if ($tuntutan?->sesi) {
                                $years[] = (int) $tuntutan->sesi;
                            }
                            sort($years);
                        @endphp

                        <select id="sesi" name="sesi"
                            class="form-select form-select-solid"
                            data-control="select2"
                            data-hide-search="true"
                            data-placeholder="Pilih"
                            required
                            oninvalid="this.setCustomValidity('Sila pilih tahun pengajian.')"
                            oninput="setCustomValidity('')">

                            <option></option>
                            @foreach (array_unique($years) as $start)
                                @php
                                    $end = $start + 1;
                                    $sesi = $start . '/' . $end;
                                @endphp
                                <option value="{{ $sesi }}" {{ (old('sesi', $tuntutan?->sesi ?? $currentSesi)) == $sesi ? 'selected' : '' }}>
                                    {{ $sesi }}
                                </option>
                            @endforeach
                        </select>

                    </div>

                </div>
                <div class="col-xl-7">
                    <label for="semester" class="form-label fs-6 fw-bold text-gray-700 mb-3">Sesi</label>
                    <!--begin::Input group-->
                    <div class="mb-5">
                        <select id="semester" name="semester"  class="form-select form-select-solid" data-control="select2" data-hide-search="true" data-placeholder="Pilih" required oninvalid="this.setCustomValidity('Sila pilih sesi.')" oninput="setCustomValidity('')">
                            <option></option>
                            <option value="1" {{ old('semester', $tuntutan?->semester ?? $sesiSemasa) == 1 ? 'selected' : '' }}>Sesi 1 (Kemasukan Julai sehingga Disember)</option>
                            <option value="2" {{ old('semester', $tuntutan?->semester ?? $sesiSemasa) == 2 ? 'selected' : '' }}>Sesi 2 (Kemasukan Januari sehingga Jun)</option>
                        </select>
                    </div>
                </div>

            </div>
            <div class="claim-line allowance mt-2">
                <label for="wang_saku" class="d-flex align-items-center gap-3 fw-semibold fs-6">
                    <input class="form-check-input m-0" type="checkbox" value="1" id="wang_saku" name="wang_saku" checked disabled/>
                    Tuntut Elaun Wang Saku
                </label>
                <strong><span class="visually-hidden">Amaun Wang Saku</span> RM {{ number_format($amaun->jumlah, 2) }}</strong>
                <input type="number" hidden name="amaun_wang_saku" class="d-none"
                    value="{{ number_format($amaun->jumlah, 2, '.', '') }}" step="0.01" readonly/>
            </div>
            <div class="claim-actions">
                <button type="submit" id="submitButton"
                    class="btn {{ $claimStatus === 5 ? 'btn-danger' : 'btn-primary' }}"
                    @disabled($claimStatus === 2)>
                    @if ($claimStatus === 2)
                        <i class="bi bi-check-circle-fill me-1" aria-hidden="true"></i>
                        Tuntutan Telah Dihantar
                    @else
                        {{ $claimStatus === 5 ? 'Hantar Semula' : 'Hantar' }}
                    @endif
                </button>
            </div>
        </form>
    </div>
</div>
</x-default-layout>
