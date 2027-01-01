<x-default-layout>
    @include('kemaskini.sekretariat._paparan')
    <style>
        .spbb-summary {
            background: #f8f6fb;
            border-radius: .8rem;
            padding: 1.25rem;
            overflow-wrap: anywhere;
        }
        .spbb-summary .form-label { color: #515d74; font-size: .95rem; margin-bottom: .35rem; }
        .spbb-tabs .nav-link {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            padding: .7rem 1rem;
            border: 1px solid #ded9e9;
            border-radius: .65rem;
            background: white;
            color: #34405b;
            font-weight: 600;
        }
        .spbb-tabs .nav-link:hover,
        .spbb-tabs .nav-link.active {
            color: #531780;
            background: #f4edfb;
            border-color: #8650af;
        }
        .spbb-tabs .nav-link:focus-visible { outline: 2px solid #531780; outline-offset: 2px; }
        .spbb-tabs .nav-link:disabled { color: #646c7c; background: #f6f7f9; border-color: #e8e9ee; }
        .spbb-tabs .fa-check-circle { color: #138052; }
        .spbb-tabs .fa-minus { color: #747d8d; }
        .spbb-document-viewer { display: block; width: 100%; height: 80vh; border: 0; }
    </style>

    <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
        <h1 class="page-heading d-flex text-dark fw-bold fs-3 flex-column justify-content-center my-0">Penyaluran</h1>
        <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
            <li class="breadcrumb-item text-dark" style="color:darkblue">Muat Turun</li>
            <li class="breadcrumb-item">
                <span class="bullet bg-gray-400 w-5px h-2px"></span>
            </li>
            <li class="breadcrumb-item text-dark" style="color:darkblue">Borang SPBB</li>
        </ul>
    </div>

    <div class="card sispo-urus p-5 p-md-7 mt-6">
        <h2 class="tajuk-urus">
            <i class="fas fa-folder-open me-3" aria-hidden="true"></i>Borang SPBB &amp; Penyata Bank
        </h2>

        <div class="spbb-summary">
            <div class="row g-4 align-items-center">
                @if ($institusi)
                    <div class="col-lg-5">
                        <div class="form-label">Nama Institusi Pengajian</div>
                        <div class="fw-semibold fs-5">{{ $institusi->nama_institusi }}</div>
                    </div>
                @endif
                @if ($dokumenSenarai->isNotEmpty())
                    <form method="GET" class="col-md-7 col-lg-4">
                        <label for="selected_ref" class="form-label">Sesi Salur</label>
                        <select name="selected_ref" id="selected_ref" class="form-select sispo-choice"
                                data-control="select2" data-dropdown-css-class="sispo-options" onchange="this.form.submit()">
                            @foreach ($dokumenSenarai as $item)
                                <option value="{{ $item->key }}" @selected($selectedOption?->key == $item->key)>
                                    {{ $item->label }}{{ !$item->has_dokumen ? ' - Tiada Dokumen' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </form>
                @endif
                @if ($selectedOption?->no_rujukan)
                    <div class="col-md-5 col-lg-3">
                        <div class="form-label">No. Rujukan</div>
                        <div class="fw-semibold fs-5">{{ $selectedOption->no_rujukan }}</div>
                    </div>
                @endif
            </div>
        </div>

        @php
            $documents = [
                'dokumen1'  => ['SPBB 1', 'Permohonan Salur Pelajar Sedia Ada', 'sppb_1', $dokumen?->dokumen1],
                'dokumen1a' => ['SPBB 1a', 'Salur Pelajar Baharu', 'sppb_1a', $dokumen?->dokumen1a],
                'dokumen2'  => ['SPBB 2', 'Laporan Bayaran', 'sppb_2', $dokumen?->dokumen2],
                'dokumen2a' => ['SPBB 2a', 'Laporan Tuntutan', 'sppb_2a', $dokumen?->dokumen2a],
                'dokumen3'  => ['SPBB 3', 'Penyata Terimaan', 'sppb_3', $dokumen?->dokumen3],
                'dokumen4'  => ['Surat Iringan Universiti', 'Surat Iringan Universiti', 'sppb_4', $dokumen?->dokumen4],
                'penyata'   => ['Penyata Bank', 'Penyata Bank', 'penyata_bank_islam', $dokumen ? $penyata?->penyata_bank : null],
            ];
            $available = array_filter($documents, fn ($document) => filled($document[3]));
            $activeId = array_key_first($available);
        @endphp

        @if (!$available)
            <div class="text-center py-10">
                <i class="fas fa-folder-open fs-2 text-muted mb-3" aria-hidden="true"></i>
                <p class="mb-0">{{ $selectedOption ? 'Tiada dokumen SPBB dimuat naik untuk sesi ini.' : 'Tiada dokumen SPBB dimuat naik untuk institusi ini.' }}</p>
            </div>
        @else
            <div class="nav spbb-tabs gap-2 my-5" role="tablist" aria-label="Dokumen institusi">
                @foreach ($documents as $id => [$label, $title, $folder, $file])
                    <button type="button" id="{{ $id }}-tab" role="tab"
                            class="nav-link {{ $id === $activeId ? 'active' : '' }}"
                            aria-selected="{{ $id === $activeId ? 'true' : 'false' }}"
                            @if (isset($available[$id]))
                                data-bs-toggle="tab" data-bs-target="#{{ $id }}" aria-controls="{{ $id }}"
                            @else
                                disabled title="Belum dimuat naik"
                            @endif>
                        {{ $label }}
                        <i class="fas {{ isset($available[$id]) ? 'fa-check-circle' : 'fa-minus' }}" aria-hidden="true"></i>
                        <span class="visually-hidden">{{ isset($available[$id]) ? 'Tersedia' : 'Belum dimuat naik' }}</span>
                    </button>
                @endforeach
            </div>

            <div class="tab-content border rounded-3 overflow-hidden">
                @foreach ($available as $id => [$label, $title, $folder, $file])
                    @php
                        $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                        $fileUrl = asset('assets/dokumen/' . $folder . '/' . $file);
                    @endphp
                    <div id="{{ $id }}" class="tab-pane {{ $id === $activeId ? 'active show' : '' }}"
                         role="tabpanel" aria-labelledby="{{ $id }}-tab">
                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 p-4">
                            <h3 class="fs-5 mb-0">{{ $title }}</h3>
                            @if (in_array($extension, ['pdf', 'xlsx'], true))
                                <a href="{{ $fileUrl }}" download class="btn btn-sm btn-light-primary">
                                    <i class="fas fa-download" aria-hidden="true"></i> Muat Turun {{ strtoupper($extension) }}
                                </a>
                            @else
                                <span>Format fail ini tidak disokong.</span>
                            @endif
                        </div>
                        @if ($extension === 'pdf')
                            <iframe src="{{ $fileUrl }}#zoom=90" title="{{ $title }}" loading="lazy" class="spbb-document-viewer"></iframe>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</x-default-layout>
