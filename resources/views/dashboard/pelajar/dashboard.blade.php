<x-default-layout>
<style>
    .student-history { min-width: 0; flex: 1; --accent: #542084; }
    .student-history .nav-link { font-weight: 600; font-size: 1.1rem; color: #61596d; padding: .9rem 1.2rem; }
    .student-history .nav-link.active { color: var(--accent); border-bottom: 3px solid var(--accent); }
    .student-history .history-card {
        border: 1px solid #e8e4ee; border-radius: 14px; padding: clamp(1rem, 2vw, 2rem);
        box-shadow: 0 4px 16px #37145108; background: #fff;
    }
    .student-history details { border: 1px solid #e5e1ed; border-radius: 12px; }
    .student-history details + details { margin-top: 1rem; }
    .student-history details[open] { border-color: #d7c6eb; }
    .student-history summary {
        cursor: pointer; list-style: none; display: flex; align-items: center;
        gap: .8rem; flex-wrap: wrap; padding: 1.2rem; border-radius: 12px;
    }
    .student-history summary::-webkit-details-marker { display: none; }
    .student-history summary:hover, .student-history details[open] summary { background: #f8f5fc; }
    .student-history details[open] summary { border-radius: 12px 12px 0 0; }
    .student-history summary:focus-visible, .student-history .nav-link:focus-visible {
        outline: 3px solid #9061bd; outline-offset: 2px;
    }
    .student-history .record-name { font-weight: 700; font-size: 1.1rem; color: #28193b; }
    .student-history .record-id { color: #605970; overflow-wrap: anywhere; margin-top: .25rem; }
    .student-history .latest { color: var(--accent); font-size: .9rem; margin-left: .5rem; }
    .student-history .chevron { color: var(--accent); font-size: 1.1rem; }
    .student-history details[open] .chevron { transform: rotate(180deg); }
    .student-history .state { --ink: #495467; --tint: #edf0f5; }
    .student-history .state-purple { --ink: #602193; --tint: #efe3fc; }
    .student-history .state-blue { --ink: #155493; --tint: #e5f1ff; }
    .student-history .state-amber { --ink: #8a4b08; --tint: #fff1d4; }
    .student-history .state-green { --ink: #096448; --tint: #dcf6ea; }
    .student-history .state-red { --ink: #a5263f; --tint: #ffe6ec; }
    .student-history .status-pill {
        padding: .4rem .85rem; font-size: .95rem; border-radius: 2rem; font-weight: 600;
        color: var(--ink); background: var(--tint);
    }
    .student-history .events { list-style: none; padding: 1.5rem; margin: 0; }
    .student-history .events li { position: relative; padding-left: 3.4rem; min-height: 2.5rem; }
    .student-history .events li:not(:last-child) { padding-bottom: 1.6rem; }
    .student-history .events li:not(:last-child)::before {
        content: ""; position: absolute; left: 1.2rem; top: 2.4rem; bottom: 0; width: 2px; background: #e7e1ef;
    }
    .student-history .node {
        position: absolute; left: 0; top: 0; width: 2.5rem; height: 2.5rem; border-radius: 50%;
        display: grid; place-items: center; background: var(--tint); color: var(--ink); font-size: 1.15rem;
    }
    .student-history .events li:first-child .node { background: var(--ink); color: white; }
    .student-history .events time { display: block; color: #625c70; font-size: .95rem; }
    .student-history .resume { color: var(--accent); font-weight: 600; display: inline-block; margin-top: .4rem; }
    @media (max-width: 575px) {
        .student-history .record-info { width: 100%; }
        .student-history .events { padding: 1rem; }
        .student-history .chevron { margin-left: auto; }
    }
</style>
	<!--begin::Page title-->
	<div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
		<!--begin::Title-->
		<h1 class="page-heading d-flex text-dark fw-bold fs-3 flex-column justify-content-center my-0">Utama</h1>
		<!--end::Title-->
		<!--begin::Breadcrumb-->
		<ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
			<!--begin::Item-->
			<li class="breadcrumb-item text-muted">
				<a href="/" class="text-dark text-hover-primary" style="color:darkblue">Laman Utama</a>
			</li>
			<!--end::Item-->
			<!--begin::Item-->
			<li class="breadcrumb-item">
				<span class="bullet bg-gray-400 w-5px h-2px"></span>
			</li>
			<!--end::Item-->
			<!--begin::Item-->
			<li class="breadcrumb-item text-dark" style="color:darkblue">Paparan Pemuka</li>
			<!--end::Item-->
		</ul>
		<!--end::Breadcrumb-->
	</div>
	<!--end::Page title-->
	<br>
   <br>
<div class="app-content flex-column-fluid">
	<div class="app-container container-xxl">
		<!--begin::Layout-->
		<div class="d-flex flex-column flex-xl-row gap-8">
			<!--begin::Sidebar-->
			<div class="flex-column flex-lg-row-auto w-100 w-xl-350px mb-10">
				<!--begin::Card-->
				<div class="card mb-5 mb-xl-8">
					<!--begin::Card body-->
					<div class="card-body pt-15">
						<!--begin::Profile Summary-->
						<div class="d-flex flex-center flex-column mb-5">
								<!--begin::Avatar-->
								<div class="symbol symbol-150px symbol-circle mb-4">
									<img
										class="image rounded-circle"
										src="{{ $user->profile_photo_path
											? asset('assets/profile_photo_path/' . $user->profile_photo_path)
											: asset('assets/media/auth/default.png') }}"
										alt="Gambar profil"
										style="width: 100px; height: 100px; object-fit: cover;"
									>
								</div>
								<!--end::Avatar-->

								<!--begin::User Info-->
								<div class="text-center">
									<div class="fs-5 text-dark fw-bold mb-1">{{ $user->nama }}</div>
									<div class="fs-6 fw-semibold text-muted">{{ $user->email }}</div>
								</div>
								<!--end::User Info-->
						</div>
						<!--end::Profile Summary-->

						<!--begin::Section Title-->
						<div class="d-flex flex-stack fs-4 py-3">
							<div class="fw-bold">Maklumat Pelajar</div>
						</div>
						<div class="separator separator-dashed my-3"></div>
						<!--end::Section Title-->

						<!--begin::Details Content-->
						<div class="pb-5 fs-6">
							<!-- Email -->
							<div class="mb-4">
								<div class="fw-bold">Alamat Emel</div>
									<div>
										<a href="mailto:{{ $user->email }}" class="text-gray-600 text-hover-primary">
											{{ $user->email }}
										</a>
									</div>
							</div>

							<!-- Course -->
							<div class="mb-4">
								<div class="fw-bold">Nama Kursus</div>
								<div class="text-gray-600">
									{{ !empty($akademik) ? $akademik->nama_kursus : 'Tiada' }}
								</div>
							</div>

							<!-- Institution -->
							<div>
								<div class="fw-bold">Nama Institusi</div>
								<div class="text-gray-600">
									{{ !empty($akademik) ? $akademik->nama_institusi : 'Tiada' }}
								</div>
							</div>
						</div>
						<!--end::Details Content-->
					</div>

					<!--end::Card body-->
				</div>
				<!--end::Card-->
			</div>
			<!--end::Sidebar-->
        <div class="student-history">
            <ul class="nav gap-2 mb-5 border-bottom" role="tablist" aria-label="Jenis sejarah">
                @foreach (['permohonan' => 'Permohonan', 'tuntutan' => 'Tuntutan'] as $key => $label)
                    <li class="nav-item" role="presentation">
                        <button type="button" id="tab-{{ $key }}" role="tab" class="nav-link {{ $loop->first ? 'active' : '' }}"
                                data-bs-toggle="tab" data-bs-target="#history-{{ $key }}" aria-controls="history-{{ $key }}"
                                aria-selected="{{ $loop->first ? 'true' : 'false' }}">{{ $label }}</button>
                    </li>
                @endforeach
            </ul>
            @php
                $states = [
                    1 => ['gray', 'pencil', 'Draf'],
                    2 => ['blue', 'check2', 'Berjaya Dihantar'],
                    3 => ['purple', 'search', 'Saringan'],
                    5 => ['amber', 'arrow-return-left', 'Dikembalikan'],
                    6 => ['green', 'check-lg', 'Berjaya'],
                    7 => ['red', 'x-lg', 'Tidak Layak'],
                    8 => ['green', 'wallet2', 'Dibayar'],
                    9 => ['gray', 'slash-circle', 'Batal'],
                ];
            @endphp
            <div class="tab-content">
                @foreach (['permohonan' => $permohonan, 'tuntutan' => $tuntutan] as $key => $groups)
                    <section id="history-{{ $key }}" class="tab-pane fade history-card {{ $loop->first ? 'show active' : '' }}"
                             role="tabpanel" aria-labelledby="tab-{{ $key }}">
                        <h2 class="fs-3 mb-5">Sejarah {{ ucfirst($key) }}</h2>
                        @forelse ($groups as $id => $events)
                            @php
                                $isClaim = $key === 'tuntutan';
                                // Susunan terkini dahulu. Kekalkan masa pertama setiap siri saringan.
                                if (!$isClaim) {
                                    $events = $events->values();
                                    $events = $events->reject(fn ($event, $i) =>
                                        (int) $event->kod_status === 3 &&
                                        (int) $events->get($i + 1)?->kod_status === 3
                                    );
                                }
                                $states[3][2] = $isClaim ? 'Saringan' : 'Sedang Disaring';
                                $latest = $events->first();
                                $application = $rekod->get($latest->permohonan_id);
                                $reference = $isClaim ? $latest->no_rujukan_tuntutan : $application->no_rujukan_permohonan;
                                $currentCode = (int) ($isClaim ? $latest->status_semasa : $application->status);
                                $showReturn = !$isClaim && $loop->first && $currentCode === 5
                                    && $application->id === $rekod->first()->id && isset($sebabDikembalikan);
                                $resume = $loop->first && $application->id === $rekod->first()->id && $currentCode === 1;
                                $fallback = ['gray', 'circle', ucwords(strtolower($latest->status))];
                                [$tone, , $title] = $states[(int) $latest->kod_status] ?? $fallback;
                            @endphp
                            <details @if($loop->first) open @endif>
                                <summary>
                                    <div class="record-info flex-grow-1">
                                        <div class="record-name">
                                            {{ ucfirst($key) }} #{{ $loop->remaining + 1 }}
                                            @if ($loop->first)<span class="latest">Terkini</span>@endif
                                        </div>
                                        <div class="record-id">
                                            {{ $reference }}
                                            @if ($isClaim && $latest->sesi)
                                                · {{ $latest->sesi }} · Sesi {{ $latest->semester }}
                                            @endif
                                        </div>
                                    </div>
                                    <span class="status-pill state state-{{ $tone }}">{{ $title }}</span>
                                    <i class="bi bi-chevron-down chevron" aria-hidden="true"></i>
                                </summary>
                                <ol class="events">
                                    @foreach ($events as $event)
                                        @php
                                            [$color, $icon, $text] = $states[(int) $event->kod_status]
                                                ?? ['gray', 'circle', ucwords(strtolower($event->status))];
                                        @endphp
                                        <li class="state state-{{ $color }}">
                                            <i class="node bi bi-{{ $icon }}" aria-hidden="true"></i>
                                            <strong>{{ $text }}</strong>
                                            @if ($event->created_at)
                                                <time datetime="{{ $event->created_at->toIso8601String() }}">
                                                    {{ $event->created_at->locale('ms')->translatedFormat('d F Y') }} · {{ $event->created_at->format('H:i') }}
                                                </time>
                                            @endif
                                            @if ($loop->first && $showReturn)
                                                <div class="d-flex flex-wrap gap-2 mt-3">
                                                    <button type="button" class="btn btn-sm btn-light-primary"
                                                            data-bs-toggle="modal" data-bs-target="#sebabDikembalikan">
                                                        <i class="fas fa-eye" aria-hidden="true"></i> Lihat Sebab
                                                    </button>
                                                    <a class="btn btn-sm btn-primary" href="{{ route('permohonan') }}">
                                                        <i class="fas fa-pencil-alt" aria-hidden="true"></i> Kemaskini Permohonan
                                                    </a>
                                                </div>
                                            @endif
                                            @if ($loop->first && $resume)
                                                <a class="resume" href="{{ route($isClaim ? 'tuntutan.baharu' : 'permohonan') }}">Sambung draf →</a>
                                            @endif
                                        </li>
                                    @endforeach
                                </ol>
                            </details>
                        @empty
                            <p class="text-center py-8 mb-0">Belum ada rekod {{ $key }} bagi peringkat pengajian ini.</p>
                        @endforelse
                    </section>
                @endforeach
            </div>
        </div>
    </div>
</div>
</div>
@isset($sebabDikembalikan)
    <div class="modal fade" id="sebabDikembalikan" tabindex="-1" aria-labelledby="tajukSebab" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title fs-4" id="tajukSebab">Sebab Permohonan Dikembalikan</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body text-break">
                    @if ($sebabDikembalikan->isNotEmpty())
                        <p>Sila kemas kini maklumat berikut sebelum menghantar semula permohonan anda.</p>
                        <ol class="mb-0">
                            @foreach ($sebabDikembalikan as $sebab)
                                <li class="py-1">{{ $sebab }}</li>
                            @endforeach
                        </ol>
                    @else
                        <p class="mb-0">Tiada catatan saringan. Sila hubungi sekretariat untuk maklumat lanjut.</p>
                    @endif
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
                    <a class="btn btn-primary" href="{{ route('permohonan') }}">
                        <i class="fas fa-pencil-alt" aria-hidden="true"></i> Kemaskini Permohonan
                    </a>
                </div>
            </div>
        </div>
    </div>
@endisset
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
<script>

	@if(session('message'))
		Swal.fire({
			icon: 'success',
			title: 'Berjaya!',
			text: @json(session('message')),
			confirmButtonText: 'OK'
		});
	@endif
	@if(session('permohonan'))
		Swal.fire({
			icon: 'error',
			title: 'Tiada Permohonan!',
			text: @json(session('permohonan')),
			confirmButtonText: 'OK'
		});
	@endif
	@if(session('sem'))
		Swal.fire({
			icon: 'error',
			title: 'Tidak Berjaya!',
			text: @json(session('sem')),
			confirmButtonText: 'OK'
		});
	@endif
</script>


</x-default-layout>
