{{-- PELAJAR UA/IPTS/PPK --}}
<style>
	.app-sidebar .menu .menu-item .menu-link.active {
		background-color: #5b2a86 !important;
	}

	.app-sidebar .menu .menu-item .menu-link.active .menu-title,
	.app-sidebar .menu .menu-item .menu-link.active .menu-icon,
	.app-sidebar .menu .menu-item .menu-link.active .menu-icon .svg-icon,
	.app-sidebar .menu .menu-item .menu-link.active .menu-icon i {
		color: #ffffff !important;
	}
</style>

@if(Auth::user()->tahap=='1')
	@php
		$smoku = DB::table('smoku')
			->where('no_kp', Auth::user()->no_kp)
			->first();

		$akademik = DB::table('smoku_akademik')
			->where('smoku_id', $smoku->id)
			->where('status', 1)
			->first();

		$permohonan = null;

		if ($akademik) {
			$permohonan = DB::table('permohonan')
				->where('smoku_id', $smoku->id)
				->whereRaw("
					SUBSTRING_INDEX(
						SUBSTRING_INDEX(no_rujukan_permohonan, '/', 2),
						'/',
						-1
					) = ?
				", [$akademik->peringkat_pengajian])
				->orderBy('id', 'desc')
				->first();
			if (!$permohonan) {
				$permohonan = null;
			}	
		}

		$institusi = null;
		if ($akademik && $akademik->id_institusi) {
			$institusi = DB::table('bk_info_institusi')
				->where('id_institusi', $akademik->id_institusi)
				->first();
		}

		// Latest tuntutan (only if permohonan exists)
		$tuntutan_latest = null;
		if ($permohonan) {
			$tuntutan_latest = DB::table('tuntutan')
				->where('smoku_id', $smoku->id)
				->where('permohonan_id', $permohonan->id)
				->whereNull('data_migrate')
				->orderBy('id', 'desc')
				->first();
		}

		// Get bk_tarikh_iklan
		$bk_tarikh_iklan = DB::table('bk_tarikh_iklan')
			->orderBy('created_at', 'desc')
			->first();

		$isWithinRange = false;
		$hasClaimInRange = false;

		if ($bk_tarikh_iklan) {

			$tarikhMula = \Carbon\Carbon::parse(
				$bk_tarikh_iklan->tarikh_mula . ' ' . $bk_tarikh_iklan->masa_mula
			);

			$tarikhTamat = \Carbon\Carbon::parse(
				$bk_tarikh_iklan->tarikh_tamat . ' ' . $bk_tarikh_iklan->masa_tamat
			);

			$today = now();

			// current time is within iklan
			$isWithinRange = $today->between($tarikhMula, $tarikhTamat);

			// ada tuntutan latest
			if ($tuntutan_latest && $tuntutan_latest->tarikh_hantar) {
				$tarikhHantar = \Carbon\Carbon::parse($tuntutan_latest->tarikh_hantar);

				if ($tarikhHantar->between($tarikhMula, $tarikhTamat) &&
					!in_array($tuntutan_latest->status, [1, 2, 5, 7])) {
					
					$hasClaimInRange = true;
				}
			}
		}
	@endphp


			
	<!--begin::sidebar menu-->
	<div class="app-sidebar-menu overflow-hidden flex-column-fluid">
		<!--begin::Menu wrapper-->
		<div id="kt_app_sidebar_menu_wrapper" class="app-sidebar-wrapper hover-scroll-overlay-y my-5" data-kt-scroll="true" data-kt-scroll-activate="true" data-kt-scroll-height="auto" data-kt-scroll-dependencies="#kt_app_sidebar_logo, #kt_app_sidebar_footer" data-kt-scroll-wrappers="#kt_app_sidebar_menu" data-kt-scroll-offset="5px" data-kt-scroll-save-state="true">
			<!--begin::Menu-->
			<div class="menu menu-column menu-rounded menu-sub-indention px-3 fw-semibold fs-6" id="#kt_app_sidebar_menu" data-kt-menu="true" data-kt-menu-expand="false">
				<!--begin:Menu item-->
				<div class="menu-item">
					<a class="menu-link {{ request()->routeIs('pelajar.dashboard', 'dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
						<span class="menu-icon">{!! getIcon('element-11', 'fs-2') !!}</span>
						<span class="menu-title">Laman Utama</span>
					</a>
				</div>
				@if($permohonan != null && $permohonan->status >= 2 && (!$akademik || $akademik->tarikh_tamat == null || $akademik->tarikh_tamat >= now()))
					<div class="menu-item">
						<a class="menu-link {{ request()->routeIs('profil.pelajar') ? 'active' : '' }}" href="{{ route('profil.pelajar') }}">
							<span class="menu-icon">{!! getIcon('user', 'fs-2') !!}</span>
							<span class="menu-title">Profil Pelajar</span>
						</a>
					</div>
				@endif
				@if($permohonan && in_array($permohonan->status, [6, 8]))
					<div class="menu-item">
						<a class="menu-link {{ request()->routeIs('pelajar.surat.tawaran') ? 'active' : '' }}" href="{{ route('pelajar.surat.tawaran') }}">
							<span class="menu-icon">{!! getIcon('wallet', 'fs-2') !!}</span>
							<span class="menu-title">Surat Tawaran Pelajar</span>
						</a>
					</div>
				@endif	
				@if($permohonan != null && in_array($permohonan->status,[6,8]) && $institusi && in_array($institusi->jenis_institusi, ['IPTS', 'UA', 'KK', 'P']))
					<div class="menu-item pt-5">
						<div class="menu-content">
							<span class="menu-heading fw-bold text-uppercase fs-4">Kemaskini</span>
						</div>
					</div>
					@if($akademik->tarikh_tamat > NOW())
					<div class="menu-item">
						<a class="menu-link {{ request()->routeIs('kemaskini.keputusan') ? 'active' : '' }}" href="{{ route('kemaskini.keputusan') }}">
							<span class="menu-icon">{!! getIcon('update-file', 'fs-2') !!}</span>
							<span class="menu-title">Keputusan Peperiksaan</span>
						</a>
					</div>
					@else
						<div class="menu-item">
							<a class="menu-link {{ request()->routeIs('tamat.pengajian') ? 'active' : '' }}" href="{{ route('tamat.pengajian') }}">
								<span class="menu-icon">{!! getIcon('document', 'fs-2') !!}</span>
								<span class="menu-title">Lapor Tamat Pengajian</span>
							</a>
						</div>
					@endif
				@endif

				@php
					$statusPermohonan = (int) ($permohonan->status ?? 0);
					$lihatPermohonan = in_array($statusPermohonan, [2, 3, 4, 6, 8], true);
				@endphp
				@if($lihatPermohonan || ((!$akademik || !$akademik->tarikh_tamat || $akademik->tarikh_tamat >= today()) && in_array($statusPermohonan, [0, 1, 5, 7, 9], true)))
					@if($institusi && in_array($institusi->jenis_institusi, ['IPTS', 'UA', 'KK', 'P']))
						<div class="menu-item pt-5">
							<div class="menu-content">
								<span class="menu-heading fw-bold text-uppercase fs-4">Permohonan Kali Pertama</span>
							</div>
						</div>

							@if($lihatPermohonan || ($isWithinRange && $bk_tarikh_iklan->permohonan == 1))
								@if($lihatPermohonan || $institusi->jenis_institusi === 'IPTS')
									<div class="menu-item">
										<a class="menu-link {{ request()->routeIs('permohonan') ? 'active' : '' }}" href="{{ route('permohonan') }}">
											<span class="menu-icon">{!! getIcon('book', 'fs-2') !!}</span>
											<span class="menu-title">Baharu</span>
										</a>
									</div>
								@endif	
							@else
								<div class="menu-item">
									<a class="menu-link" href="#" onclick="showAlert()">
										<span class="menu-icon">{!! getIcon('book', 'fs-2') !!}</span>
										<span class="menu-title">Baharu</span>
									</a>
								</div>
							@endif
						
						<div class="menu-item">
							<a class="menu-link {{ request()->routeIs('pelajar.sejarah.permohonan') ? 'active' : '' }}" href="{{ route('pelajar.sejarah.permohonan') }}">
								<span class="menu-icon">{!! getIcon('search-list', 'fs-2') !!}</span>
								<span class="menu-title">Sejarah</span>
							</a>
						</div>
					@endif
				@endif

				@if($permohonan && ($permohonan->status == 8 || $permohonan->status == 6))
					@if($institusi && in_array($institusi->jenis_institusi, ['IPTS', 'UA', 'KK', 'P']))
						<div class="menu-item pt-5">
							<div class="menu-content">
								<span class="menu-heading fw-bold text-uppercase fs-4">Tuntutan</span>
							</div>
						</div>
				
						@if($institusi->jenis_institusi === 'IPTS')
							@if($isWithinRange && ($bk_tarikh_iklan->tuntutan == 1))
								@if($hasClaimInRange)
									{{-- Already has claim in this session --}}
									<div class="menu-item">
										<a class="menu-link" href="#" onclick="showAlertTuntutanOnce()">
											<span class="menu-icon">{!! getIcon('book', 'fs-2') !!}</span>
											<span class="menu-title">Baharu</span>
										</a>
									</div>
								@else
									@if($akademik->tarikh_mula && $akademik->tarikh_mula <= today() && $akademik->tarikh_tamat >= today())
										<div class="menu-item">
											<a class="menu-link {{ request()->routeIs('tuntutan.baharu') ? 'active' : '' }}" href="{{ route('tuntutan.baharu') }}">
												<span class="menu-icon">{!! getIcon('book', 'fs-2') !!}</span>
												<span class="menu-title">Baharu</span>
											</a>
										</div>
									@endif	
								@endif	
							@else
								<div class="menu-item">
									<a class="menu-link" href="#" onclick="showAlertTuntutan()">
										<span class="menu-icon">{!! getIcon('book', 'fs-2') !!}</span>
										<span class="menu-title">Baharu</span>
									</a>
								</div>
							@endif
						@endif
						<div class="menu-item">
							<a class="menu-link {{ request()->routeIs('pelajar.sejarah.tuntutan') ? 'active' : '' }}" href="{{ route('pelajar.sejarah.tuntutan') }}">
								<span class="menu-icon">{!! getIcon('search-list', 'fs-2') !!}</span>
								<span class="menu-title">Sejarah</span>
							</a>
						</div>
					@endif
				@endif
			</div>
			<!--end::Menu-->


{{-- PENYELARAS BKOKU --}}
@elseif(Auth::user()->tahap=='2')
	@php
		$user = DB::table('users')->where('no_kp',Auth::user()->no_kp)->first();
		$institusi = DB::table('bk_info_institusi')->where('id_institusi', $user->id_institusi)->first();
	
		// Retrieve data from bk_tarikh_iklan table
		$bk_tarikh_iklan = DB::table('bk_tarikh_iklan')->orderBy('created_at', 'desc')->first();

		// Get current date and time
		$currentDateTime = now();

		// Check if current date and time fall within the allowed range
		$tarikhMula = \Carbon\Carbon::parse($bk_tarikh_iklan->tarikh_mula . ' ' . $bk_tarikh_iklan->masa_mula);
		$tarikhTamat = \Carbon\Carbon::parse($bk_tarikh_iklan->tarikh_tamat . ' ' . $bk_tarikh_iklan->masa_tamat);

		// Check if current date and time fall within the allowed range
		$isWithinRange = $currentDateTime->between($tarikhMula, $tarikhTamat);

		$idInstitusiList = collect([$user->id_institusi]);
		if ($institusi && $institusi->id_induk != null && $institusi->id_induk == $institusi->id_institusi) {
			$idInstitusiList = DB::table('bk_info_institusi')
				->where('id_induk', $user->id_institusi)
				->pluck('id_institusi');
		}

		$hasPermohonanBypass = DB::table('permohonan')
			->join('smoku_akademik as sa', function ($join) {
				$join->on('sa.smoku_id', '=', 'permohonan.smoku_id')
					->where('sa.status', 1)
					->whereRaw("
						CAST(NULLIF(SUBSTRING_INDEX(SUBSTRING_INDEX(permohonan.no_rujukan_permohonan,'/',2),'/',-1), '') AS UNSIGNED)
						= sa.peringkat_pengajian
					");
			})
			->whereIn('sa.id_institusi', $idInstitusiList)
			->whereIn('permohonan.status', [1, 2, 5, 7])
			->exists();

		$canOpenPermohonanMenu = ($bk_tarikh_iklan->permohonan == 1) || $hasPermohonanBypass;

		$hasTuntutanBypass = DB::table('tuntutan')
			->join('permohonan', 'permohonan.id', '=', 'tuntutan.permohonan_id')
			->join('smoku_akademik as sa', function ($join) {
				$join->on('sa.smoku_id', '=', 'permohonan.smoku_id')
					->where('sa.status', 1)
					->whereRaw("
						CAST(NULLIF(SUBSTRING_INDEX(SUBSTRING_INDEX(permohonan.no_rujukan_permohonan,'/',2),'/',-1), '') AS UNSIGNED)
						= sa.peringkat_pengajian
					");
			})
			->whereIn('sa.id_institusi', $idInstitusiList)
			->whereNull('tuntutan.data_migrate')
			->whereIn('tuntutan.status', [1, 2, 5, 7])
			->whereRaw('tuntutan.id = (
				SELECT MAX(t2.id)
				FROM tuntutan t2
				WHERE t2.permohonan_id = tuntutan.permohonan_id
				AND t2.smoku_id = tuntutan.smoku_id
				AND t2.data_migrate IS NULL
			)')
			->exists();

		$canOpenTuntutanMenu = ($bk_tarikh_iklan->tuntutan == 1) || $hasTuntutanBypass;
	
	@endphp

	<!--begin::sidebar menu-->
	<div class="app-sidebar-menu overflow-hidden flex-column-fluid">
		<!--begin::Menu wrapper-->
		<div id="kt_app_sidebar_menu_wrapper" class="app-sidebar-wrapper hover-scroll-overlay-y my-5" data-kt-scroll="true" data-kt-scroll-activate="true" data-kt-scroll-height="auto" data-kt-scroll-dependencies="#kt_app_sidebar_logo, #kt_app_sidebar_footer" data-kt-scroll-wrappers="#kt_app_sidebar_menu" data-kt-scroll-offset="5px" data-kt-scroll-save-state="true">
			<!--begin::Menu-->
			<div class="menu menu-column menu-rounded menu-sub-indention px-3 fw-semibold fs-6" id="#kt_app_sidebar_menu" data-kt-menu="true" data-kt-menu-expand="false">
					<!--begin:Menu item-->
				<div class="menu-item">
					<a class="menu-link" href="{{ route('dashboard') }}">
						<span class="menu-icon">{!! getIcon('element-11', 'fs-2') !!}</span>
						<span class="menu-title">Laman Utama</span>
					</a>
				</div>

				<div class="menu-item pt-5">
					<div class="menu-content">
						<span class="menu-heading fw-bold text-uppercase fs-4">Permohonan Pelajar Baharu</span>
					</div>
				</div>
				{{-- @if($isWithinRange && ($bk_tarikh_iklan->permohonan == 1)) --}}
				@if($canOpenPermohonanMenu)
					<div class="menu-item">
						<a class="menu-link {{ request()->routeIs('senarai.permohonanBaharu', 'penyelaras.permohonan.baharu') ? 'active' : '' }}" href="{{ route('senarai.permohonanBaharu')}}">
							<span class="menu-icon">{!! getIcon('wallet', 'fs-2') !!}</span>
							<span class="menu-title">Baharu</span>
						</a>
					</div>
				@else
					<div class="menu-item">
						<a class="menu-link" href="#" onclick="showAlert()">
							<span class="menu-icon">{!! getIcon('book', 'fs-2') !!}</span>
							<span class="menu-title">Baharu</span>
						</a>
					</div>
				@endif
					
				<div class="menu-item">
					<a class="menu-link {{ request()->routeIs('bkoku.sejarah.permohonan', 'bkoku.rekod.permohonan') ? 'active' : '' }}" href="{{ route('bkoku.sejarah.permohonan')}}">
						<span class="menu-icon">{!! getIcon('search-list', 'fs-2') !!}</span>
						<span class="menu-title">Sejarah</span>
					</a>
				</div>

				<div class="menu-item pt-5">
						<div class="menu-content">
							<span class="menu-heading fw-bold text-uppercase fs-4">Permohonan Pelajar <br>Sedia Ada</span>
						</div>
				</div>
				{{-- @if($isWithinRange && ($bk_tarikh_iklan->tuntutan == 1)) --}}
				@if($canOpenTuntutanMenu)
					<div class="menu-item">
						<a class="menu-link" href="{{route('senarai.bkoku.tuntutanBaharu')}}">
							<span class="menu-icon">{!! getIcon('wallet', 'fs-2') !!}</span>
							<span class="menu-title">Baharu</span>
						</a>
					</div>
				@else
					<div class="menu-item">
						<a class="menu-link" href="#" onclick="showAlertTuntutan()">
							<span class="menu-icon">{!! getIcon('book', 'fs-2') !!}</span>
							<span class="menu-title">Baharu</span>
						</a>
					</div>
				@endif	
					
				<div class="menu-item">
					<a class="menu-link {{ request()->routeIs('bkoku.sejarah.tuntutan', 'bkoku.rekod.tuntutan') ? 'active' : '' }}" href="{{route('bkoku.sejarah.tuntutan')}}">
						<span class="menu-icon">{!! getIcon('search-list', 'fs-2') !!}</span>
						<span class="menu-title">Sejarah</span>
					</a>
				</div>

				@if($institusi->jenis_institusi === 'UA')
					<div class="menu-item pt-5">
						<div class="menu-content">
							<span class="menu-heading fw-bold text-uppercase fs-4">Salur</span>
						</div>
					</div>
					<div class="menu-item">
						<a class="menu-link" href="{{ route('penyelaras.kemaskini.layak') }}">
							<span class="menu-icon">{!! getIcon('file', 'fs-2') !!}</span>
							<span class="menu-title">Muat Turun SPBB 1, 1a, 2a</span>
						</a>
					</div>
					<div class="menu-item">
						<a class="menu-link" href="{{ route('penyelaras.muat-turun.SPBB')}}">
							<span class="menu-icon">{!! getIcon('file', 'fs-2') !!}</span>
							<span class="menu-title">Muat Turun SPBB 2, 3</span>
						</a>
					</div>
					<div class="menu-item">
						<a class="menu-link" href="{{ route('penyelaras.muat-naik.SPBB')}}">
							<span class="menu-icon">{!! getIcon('file', 'fs-2') !!}</span>
							<span class="menu-title">Muat Naik SPBB</span>
						</a>
					</div>
					<div class="menu-item">
						<a class="menu-link" href="{{ route('penyelaras.maklumat.lejar')}}">
							<span class="menu-icon">{!! getIcon('file', 'fs-2') !!}</span>
							<span class="menu-title">Maklumat Lejar</span>
						</a>
					</div>
					<div class="menu-item">
						<a class="menu-link" href="{{ route('penyelaras.senarai.dibayar') }}">
							<span class="menu-icon">{!! getIcon('file', 'fs-2') !!}</span>
							<span class="menu-title">Keputusan Pembayaran</span>
						</a>
					</div>
				@endif
					<div class="menu-item pt-5">
						<div class="menu-content">
							<span class="menu-heading fw-bold text-uppercase fs-4">Kemaskini</span>
						</div>
					</div>
					<div class="menu-item">
						<a class="menu-link" href="{{ route('senarai.pelajar')}}">
							<span class="menu-icon">{!! getIcon('user', 'fs-2') !!}</span>
							<span class="menu-title">Maklumat Pelajar</span>
						</a>
					</div>
					<div class="menu-item">
						<a class="menu-link" href="{{ route('penyelaras.kemaskini.surat.tawaran')}}">
							<span class="menu-icon">{!! getIcon('note', 'fs-2') !!}</span>
							<span class="menu-title">Surat Tawaran Pelajar</span>
						</a>
					</div>
					<div class="menu-item">
						<a class="menu-link" href="{{ route('senarai.penyelaras')}}">
							<span class="menu-icon">{!! getIcon('user', 'fs-2') !!}</span>
							<span class="menu-title">Senarai Penyelaras</span>
						</a>
					</div>
				@if($institusi->jenis_institusi === 'UA')	
					<div class="menu-item">
						<a class="menu-link" href="{{ route('maklumat.bank')}}">
							<span class="menu-icon">{!! getIcon('file', 'fs-2') !!}</span>
							<span class="menu-title">Maklumat Bank Universiti</span>
						</a>
					</div>
				@endif
				@if(in_array($institusi->jenis_institusi, ['UA', 'P', 'KK'], true))
					<div class="menu-item">
						<a class="menu-link" href="{{ route('senarai.pelajar.ua')}}">
							<span class="menu-icon">{!! getIcon('home', 'fs-2') !!}</span>
							<span class="menu-title">Tukar Institusi</span>
						</a>
					</div>
				@endif	
			</div>
			<!--end::Menu-->


{{-- SEKRETARIAT --}}
@elseif(Auth::user()->tahap=='3')
	@php

		$kiraanMenu = function (string $table) {
			return DB::table($table.' as rekod')
				->join('smoku_akademik as a', 'rekod.smoku_id', '=', 'a.smoku_id')
				->join('bk_info_institusi as i', 'a.id_institusi', '=', 'i.id_institusi')
				->where('a.status', 1)
				->whereIn('i.jenis_institusi', ['IPTS', 'UA', 'KK', 'P'])
				->selectRaw('COUNT(*) as jumlah,
					COUNT(CASE WHEN rekod.status = 2 THEN 1 END) as baharu,
					COUNT(CASE WHEN rekod.status = 4 THEN 1 END) as sokong,
					COUNT(CASE WHEN rekod.status = 6 AND rekod.data_migrate IS NULL THEN 1 END) as layak,
					COUNT(CASE WHEN rekod.status = 8 THEN 1 END) as bayar')
				->first();
		};

		$menuPermohonan = $kiraanMenu('permohonan');
		$menuTuntutan = $kiraanMenu('tuntutan');

		//peringkat
		$peringkat = DB::table('tamat_pengajian')->whereNULL('peringkat_baharu')->where('tawaran', '!=', NULL)->count();
		//tukar institusi
		$tukarInstitusi = DB::table('tukar_institusi')->where('status', '=', '0')->count();
		//pengesahan CGPA
		$pengesahanCGPA = DB::table('permohonan_peperiksaan')->where('pengesahan_rendah', '=', '1')->count();

		$menuActive = function (...$patterns) {
			return request()->is(...$patterns) ? 'active' : '';
		};
	@endphp

	<!--begin::sidebar menu-->
	<div class="app-sidebar-menu overflow-hidden flex-column-fluid">
		<!--begin::Menu wrapper-->
		<div id="kt_app_sidebar_menu_wrapper" class="app-sidebar-wrapper hover-scroll-overlay-y my-5" data-kt-scroll="true" data-kt-scroll-activate="true" data-kt-scroll-height="auto" data-kt-scroll-dependencies="#kt_app_sidebar_logo, #kt_app_sidebar_footer" data-kt-scroll-wrappers="#kt_app_sidebar_menu" data-kt-scroll-offset="5px" data-kt-scroll-save-state="true">
			<!--begin::Menu-->
			<div class="menu menu-column menu-rounded menu-sub-indention px-3 fw-semibold fs-6" id="#kt_app_sidebar_menu" data-kt-menu="true" data-kt-menu-expand="false">
				<!--begin:Menu item-->
				<div class="menu-item">
					<a class="menu-link {{ $menuActive('dashboard/sekretariat') }}" href="{{ url('dashboard/sekretariat') }}">
						<span class="menu-icon">{!! getIcon('element-11', 'fs-2') !!}</span>
						<span class="menu-title">Laman Utama</span>
					</a>
				</div>

				<div class="menu-item pt-5">
					<div class="menu-content">
						<span class="menu-heading fw-bold text-uppercase fs-7">Permohonan</span>
					</div>
				</div>
				<div class="menu-item">
					<a class="menu-link {{ $menuActive('permohonan/sekretariat/saringan/*') }}" href="{{url('permohonan/sekretariat/saringan/senarai-permohonan')}}">
							<span class="menu-icon">{!! getIcon('notepad-edit', 'fs-2') !!}</span>
							<span class="menu-title">Saringan ({{$menuPermohonan->baharu}})</span>
					</a>
				</div>
				<div class="menu-item">
					<a class="menu-link {{ $menuActive('permohonan/sekretariat/kelulusan*') }}" href="{{url('permohonan/sekretariat/kelulusan')}}">
							<span class="menu-icon">{!! getIcon('loading', 'fs-2') !!}</span>
							<span class="menu-title">Kelulusan ({{$menuPermohonan->sokong}})</span>
					</a>
				</div>

				<div class="menu-item">
					<a class="menu-link {{ $menuActive('permohonan/sekretariat/keputusan*') }}" href="{{url('permohonan/sekretariat/keputusan')}}">
							<span class="menu-icon">{!! getIcon('check-square', 'fs-2') !!}</span>
							<span class="menu-title">Keputusan </span>
					</a>
				</div>
				<div class="menu-item">
					<a class="menu-link {{ $menuActive('permohonanESP*') }}" href="{{ route('permohonan.esp')}}">
							<span class="menu-icon">{!! getIcon('square-brackets', 'fs-2') !!}</span>
							<span class="menu-title">Maklumat ESP ({{$menuPermohonan->layak}})</span>
					</a>
				</div>
				<div class="menu-item">
					<a class="menu-link {{ $menuActive('permohonan/sekretariat/pembayaran/*') }}" href="{{url('permohonan/sekretariat/pembayaran/senarai')}}">
						<span class="menu-icon">{!! getIcon('dollar', 'fs-2') !!}</span>
						<span class="menu-title">Pembayaran ({{$menuPermohonan->bayar}})</span>
					</a>
				</div>
				<div class="menu-item">
					<a class="menu-link {{ $menuActive('permohonan/sekretariat/sejarah/*') }}" href="{{url('permohonan/sekretariat/sejarah/sejarah-permohonan')}}">
						<span class="menu-icon">{!! getIcon('watch', 'fs-2') !!}</span>
						<span class="menu-title">Sejarah ({{$menuPermohonan->jumlah}})</span>
					</a>
				</div>

				<div class="menu-item pt-5">
					<div class="menu-content">
						<span class="menu-heading fw-bold text-uppercase fs-7">Tuntutan</span>
					</div>
				</div>
				<div class="menu-item">
					<a class="menu-link {{ $menuActive('tuntutan/sekretariat/saringan/*') }}" href="{{ url('tuntutan/sekretariat/saringan/senarai-tuntutan') }}">
							<span class="menu-icon">{!! getIcon('notepad-edit', 'fs-2') !!}</span>
							<span class="menu-title">Saringan ({{$menuTuntutan->baharu}})</span>
					</a>
				</div>
				<div class="menu-item">
					<a class="menu-link {{ $menuActive('tuntutan/sekretariat/keputusan/*') }}" href="{{ url('tuntutan/sekretariat/keputusan/keputusan-tuntutan') }}">
							<span class="menu-icon">{!! getIcon('check-square', 'fs-2') !!}</span>
							<span class="menu-title">Keputusan </span>
					</a>
				</div>
				<div class="menu-item">
					<a class="menu-link {{ $menuActive('tuntutanESP*') }}" href="{{ route('tuntutan.esp')}}">
							<span class="menu-icon">{!! getIcon('square-brackets', 'fs-2') !!}</span>
							<span class="menu-title">Maklumat ESP ({{$menuTuntutan->layak}})</span>
					</a>
				</div>
				<div class="menu-item">
					<a class="menu-link {{ $menuActive('tuntutan/sekretariat/pembayaran/*') }}" href="{{url('tuntutan/sekretariat/pembayaran/senarai')}}">
						<span class="menu-icon">{!! getIcon('dollar', 'fs-2') !!}</span>
						<span class="menu-title">Pembayaran ({{$menuTuntutan->bayar}})</span>
					</a>
				</div>
				<div class="menu-item">
					<a class="menu-link {{ $menuActive('tuntutan/sekretariat/sejarah/*') }}" href="{{ route('senarai.tuntutan') }}">
						<span class="menu-icon">{!! getIcon('watch', 'fs-2') !!}</span>
						<span class="menu-title">Sejarah ({{$menuTuntutan->jumlah}})</span>
					</a>
				</div>

				<div class="menu-item pt-5">
					<div class="menu-content">
						<span class="menu-heading fw-bold text-uppercase fs-7">Penyaluran</span>
					</div>
				</div>
				<div class="menu-item">
					<a class="menu-link {{ $menuActive('penyaluran/sekretariat/sesi/salur*') }}" href="{{ route('sekretariat.sesi.salur')}}">
						<span class="menu-icon">{!! getIcon('calendar', 'fs-2') !!}</span>
						<span class="menu-title">Sesi Salur</span>
					</a>
				</div>
				<div class="menu-item">
					<a class="menu-link {{ $menuActive('penyaluran/sekretariat/draf/*') }}" href="{{ route('sekretariat.draf.SPBB')}}">
						<span class="menu-icon">{!! getIcon('eye', 'fs-2') !!}</span>
						<span class="menu-title">Draf SPBB</span>
					</a>
				</div>
				<div class="menu-item">
					<a class="menu-link {{ $menuActive('penyaluran/sekretariat/muat-turun/dokumen/SPBB*', 'penyaluran/sekretariat/lihat/salinan-dokumen/SPBB*') }}" href="{{ route('sekretariat.muat-turun.SPBB')}}">
						<span class="menu-icon">{!! getIcon('folder', 'fs-2') !!}</span>
						<span class="menu-title">Muat Turun SPBB & Penyata Bank</span>
					</a>
				</div>
				<div class="menu-item">
					<a class="menu-link {{ $menuActive('penyaluran/sekretariat/muat-turun/lejar*') }}" href="{{ route('sekretariat.muat-turun.lejar')}}">
						<span class="menu-icon">{!! getIcon('eye', 'fs-2') !!}</span>
						<span class="menu-title">Muat Turun Lejar</span>
					</a>
				</div>

				<div class="menu-item pt-5">
					<div class="menu-content">
						<span class="menu-heading fw-bold text-uppercase fs-7">Kemaskini</span>
					</div>
				</div>
				<div class="menu-item">
					<a class="menu-link {{ $menuActive('sekretariat/kemaskini/peringkat/pengajian*') }}" href="{{ route('peringkat.pengajian') }}">
						<span class="menu-icon">{!! getIcon('teacher', 'fs-2') !!}</span>
						<span class="menu-title">Lapor Tamat Pengajian / Tukar Peringkat Pengajian ({{$peringkat}})</span>
					</a>
				</div>				<div class="menu-item">
					<a class="menu-link {{ $menuActive('kemaskini/sekretariat/pelajar/maklumat_pelajar*', 'kemaskini/sekretariat/pelajar/semak_pelajar*') }}" href="{{url('kemaskini/sekretariat/pelajar/maklumat_pelajar')}}">
						<span class="menu-icon">{!! getIcon('file', 'fs-2') !!}</span>
						<span class="menu-title">Maklumat Akaun Pengguna</span>
					</a>
				</div>
				<div class="menu-item">
					<a class="menu-link {{ $menuActive('kemaskini/sekretariat/senarai/pelajar/institusi*', 'kemaskini/sekretariat/profil/pelajar*', 'kemaskini/sekretariat/lapor/tamat/pengajian*') }}" href="{{ route('kemaskini.sekretariat.senarai.profil')}}">
						<span class="menu-icon">{!! getIcon('user', 'fs-2') !!}</span>
						<span class="menu-title">Maklumat Pelajar</span>
					</a>
				</div>
				<div class="menu-item">
					<a class="menu-link {{ $menuActive('kemaskini/sekretariat/pelajar/pendaftaran_pelajar*', 'kemaskini/sekretariat/daftar/pelajar*') }}" href="{{ route('kemaskini.sekretariat.daftar.pelajar')}}">
						<span class="menu-icon">{!! getIcon('bookmark', 'fs-2') !!}</span>
						<span class="menu-title">Pendaftaran Pelajar Sedia Ada</span>
					</a>
				</div>

				<div class="menu-item">
					<a class="menu-link {{ $menuActive('kemaskini/sekretariat/senarai/surat/tawaran*') }}" href="{{ route('kemaskini.sekretariat.surat.tawaran')}}">
						<span class="menu-icon">{!! getIcon('note', 'fs-2') !!}</span>
						<span class="menu-title">Surat Tawaran Pelajar</span>
					</a>
				</div>
				<div class="menu-item">
					<a class="menu-link {{ $menuActive('kemaskini/sekretariat/senarai/penyelaras/*') }}" href="{{ route('sekretariat.senarai.penyelaras')}}">
						<span class="menu-icon">{!! getIcon('user', 'fs-2') !!}</span>
						<span class="menu-title">Senarai Penyelaras</span>
					</a>
				</div>

				{{--
				<div class="menu-item">
					<a class="menu-link {{ $menuActive('sekretariat/kemaskini/pengajian*') }}" href="{{ route('tangguh.lanjut.pengajian') }}">
						<span class="menu-icon">{!! getIcon('time', 'fs-2') !!}</span>
						<span class="menu-title">Permohonan Penangguhan / Perlanjutan</span>
					</a>
				</div>
				--}}
				<div class="menu-item">
					<a class="menu-link {{ $menuActive('sekretariat/kemaskini/senarai/pelajar*') }}" href="{{ route('senarai.tukar.institusi')}}">
						<span class="menu-icon">{!! getIcon('user', 'fs-2') !!}</span>
						<span class="menu-title">Tukar Institusi ({{$tukarInstitusi}}) </span>
					</a>
				</div>
				<div class="menu-item">
					<a class="menu-link {{ $menuActive('sekretariat/kemaskini/senarai/cgpa/pelajar*') }}" href="{{ route('senarai.pengesahan.cgpa')}}">
						<span class="menu-icon">{!! getIcon('key', 'fs-2') !!}</span>
						<span class="menu-title">Pengesahan CGPA ({{$pengesahanCGPA}}) </span>
					</a>
				</div>
				<div class="menu-item">
					<a class="menu-link {{ $menuActive('kemaskini/sekretariat/*jumlah-peruntukan*') }}" href="{{url('kemaskini/sekretariat/jumlah-peruntukan')}}">
						<span class="menu-icon">{!! getIcon('send', 'fs-2') !!}</span>
						<span class="menu-title">Peruntukan Tahunan</span>
					</a>
				</div>
				<div class="menu-item">
					<span class="menu-link {{ $menuActive('kemaskini/sekretariat/surat/tawaran/preview*') }}">
						<span class="menu-icon">{!! getIcon('document', 'fs-2') !!}</span>
						<span class="menu-title">Surat Tawaran</span>
					</span>
					<!-- Start of submenu -->
					<ul> 
						<a class="menu-link {{ $menuActive('kemaskini/sekretariat/surat/tawaran/preview') }}" href="{{ route('preview') }}">
							<span class="menu-bullet">
								<span class="bullet bullet-dot"></span>
							</span>
							<span class="menu-title">BKOKU</span>
						</a>
					</ul> 
					<!-- End of submenu -->
					<!-- Start of submenu -->
					<ul> 
						<a class="menu-link {{ $menuActive('kemaskini/sekretariat/surat/tawaran/previewPPK') }}" href="{{ route('previewPPK') }}">
							<span class="menu-bullet">
								<span class="bullet bullet-dot"></span>
							</span>
							<span class="menu-title">PPK</span>
						</a>
					</ul> 
					<!-- End of submenu -->
				</div>
				<div class="menu-item">
					<a class="menu-link {{ $menuActive('kemaskini/sekretariat/emel/*') }}" href="{{url('kemaskini/sekretariat/emel/senarai-emel')}}">
						<span class="menu-icon">{!! getIcon('send', 'fs-2') !!}</span>
						<span class="menu-title">E-mel</span>
					</a>
				</div>

				<div class="menu-item">
					<a class="menu-link {{ $menuActive('kemaskini/sekretariat/senarai/kursus*') }}" href="{{ route('kemaskini.sekretariat.kursus')}}">
						<span class="menu-icon">{!! getIcon('note', 'fs-2') !!}</span>
						<span class="menu-title">Senarai Kursus</span>
					</a>
				</div>
				<div class="menu-item">
					<a class="menu-link {{ $menuActive('kemaskini/sekretariat/senarai/institusi*', 'kemaskini/sekretariat/institusi*') }}" href="{{ route('kemaskini.sekretariat.institusi')}}">
						<span class="menu-icon">{!! getIcon('note', 'fs-2') !!}</span>
						<span class="menu-title">Senarai Institusi</span>
					</a>
				</div>

				<div class="menu-item pt-5">
					<div class="menu-content">
						<span class="menu-heading fw-bold text-uppercase fs-7">Pelaporan</span>
					</div>
				</div>
				<div class="menu-item">
					<a class="menu-link {{ $menuActive('laporan/keseluruhan*') }}" href="{{ route('laporan.keseluruhan') }}">
						<span class="menu-icon">{!! getIcon('calculator', 'fs-2') !!}</span>
						<span class="menu-title">Keseluruhan</span>
					</a>
				</div>
				<div class="menu-item">
					<a class="menu-link {{ $menuActive('laporan/permohonan*', 'laporan/statistik*') }}" href="{{ route('laporan.permohonan') }}" >
						<span class="menu-icon">{!! getIcon('chart-simple', 'fs-2') !!}</span>
						<span class="menu-title">Permohonan</span>
					</a>
					<!-- Start of submenu -->
					<ul> 
						<a class="menu-link {{ $menuActive('laporan/statistik*') }}" href="{{ route('laporan.statistik') }}">
							<span class="menu-bullet">
								<span class="bullet bullet-dot"></span>
							</span>
							<span class="menu-title">Statistik</span>
						</a>
					</ul> 
					<!-- End of submenu -->
				</div>
				<div class="menu-item">
					<a class="menu-link {{ $menuActive('laporan/excel/*') }}" href="{{ route('laporan.permohonan') }}" >
						<span class="menu-icon">{!! getIcon('chart-simple', 'fs-2') !!}</span>
						<span class="menu-title">Data Excel</span>
					</a>
					<!-- Start of submenu -->
					<ul> 
						<a class="menu-link {{ $menuActive('laporan/excel/bkoku*') }}" href="{{ route('laporan.excel.bkoku') }}">
							<span class="menu-bullet">
								<span class="bullet bullet-dot"></span>
							</span>
							<span class="menu-title">BKOKU</span>
						</a>
					</ul> 
					<!-- End of submenu -->
					<!-- Start of submenu -->
					<ul> 
						<a class="menu-link {{ $menuActive('laporan/excel/ppk*') }}" href="{{ route('laporan.excel.ppk') }}">
							<span class="menu-bullet">
								<span class="bullet bullet-dot"></span>
							</span>
							<span class="menu-title">PPK</span>
						</a>
					</ul> 
					<!-- End of submenu -->
				</div>
				<div class="menu-item">
					<a class="menu-link {{ $menuActive('laporan/tuntutan*') }}" href="{{ route('laporan.tuntutan') }}">
						<span class="menu-icon">{!! getIcon('chart-line', 'fs-2') !!}</span>
						<span class="menu-title">Tuntutan</span>
					</a>
				</div>
			</div>
			<!--end::Menu-->


{{-- PEGAWAI ATASAN --}}
@elseif(Auth::user()->tahap=='4')
	<!--begin::sidebar menu-->
	<div class="app-sidebar-menu overflow-hidden flex-column-fluid">
		<!--begin::Menu wrapper-->
		<div id="kt_app_sidebar_menu_wrapper" class="app-sidebar-wrapper hover-scroll-overlay-y my-5" data-kt-scroll="true" data-kt-scroll-activate="true" data-kt-scroll-height="auto" data-kt-scroll-dependencies="#kt_app_sidebar_logo, #kt_app_sidebar_footer" data-kt-scroll-wrappers="#kt_app_sidebar_menu" data-kt-scroll-offset="5px" data-kt-scroll-save-state="true">
			<!--begin::Menu-->
			<div class="menu menu-column menu-rounded menu-sub-indention px-3 fw-semibold fs-6" id="#kt_app_sidebar_menu" data-kt-menu="true" data-kt-menu-expand="false">
				<!--begin:Menu item-->
				<div class="menu-item">
					<a class="menu-link" href="{{ route('dashboard') }}">
						<span class="menu-icon">{!! getIcon('element-11', 'fs-2') !!}</span>
						<span class="menu-title">Laman Utama</span>
					</a>
				</div>
				<div class="menu-item pt-5">
					<div class="menu-content">
						<span class="menu-heading fw-bold text-uppercase fs-7">Pelaporan</span>
					</div>
				</div>
				<div class="menu-item">
					<a class="menu-link" href="{{ route('laporan.keseluruhan') }}">
						<span class="menu-icon">{!! getIcon('calculator', 'fs-2') !!}</span>
						<span class="menu-title">Keseluruhan</span>
					</a>
				</div>
				<div class="menu-item">
					<a class="menu-link" href="{{ route('laporan.permohonan') }}" >
						<span class="menu-icon">{!! getIcon('chart-simple', 'fs-2') !!}</span>
						<span class="menu-title">Permohonan</span>
					</a>
					<!-- Start of submenu -->
					<ul> 
						<a class="menu-link" href="{{ route('laporan.statistik') }}">
							<span class="menu-bullet">
								<span class="bullet bullet-dot"></span>
							</span>
							<span class="menu-title">Statistik</span>
						</a>
					</ul> 
					<!-- End of submenu -->
				</div>
				<div class="menu-item">
					<a class="menu-link" href="{{ route('laporan.tuntutan') }}">
						<span class="menu-icon">{!! getIcon('chart-line', 'fs-2') !!}</span>
						<span class="menu-title">Tuntutan</span>
					</a>
				</div>

				<div class="menu-item pt-5">
					<div class="menu-content">
						<span class="menu-heading fw-bold text-uppercase fs-7">Kemaskini</span>
					</div>
				</div>

				<div class="menu-item">
					<a class="menu-link" href="{{ route('status.penajaan') }}">
						<span class="menu-icon">{!! getIcon('address-book', 'fs-2') !!}</span>
						<span class="menu-title">Status Penajaan</span>
					</a>
				</div>
			</div>


{{-- PENTADBIR --}}
@elseif(Auth::user()->tahap=='5')
	<!--begin::sidebar menu-->
	<div class="app-sidebar-menu overflow-hidden flex-column-fluid">
		<!--begin::Menu wrapper-->
		<div id="kt_app_sidebar_menu_wrapper" class="app-sidebar-wrapper hover-scroll-overlay-y my-5" data-kt-scroll="true" data-kt-scroll-activate="true" data-kt-scroll-height="auto" data-kt-scroll-dependencies="#kt_app_sidebar_logo, #kt_app_sidebar_footer" data-kt-scroll-wrappers="#kt_app_sidebar_menu" data-kt-scroll-offset="5px" data-kt-scroll-save-state="true">
			<!--begin::Menu-->
			<div class="menu menu-column menu-rounded menu-sub-indention px-3 fw-semibold fs-6" id="#kt_app_sidebar_menu" data-kt-menu="true" data-kt-menu-expand="false">
				<!--begin:Menu item-->
				<div class="menu-item">
					<a class="menu-link" href="{{ route('dashboard') }}">
						<span class="menu-icon">{!! getIcon('element-11', 'fs-2') !!}</span>
						<span class="menu-title">Laman Utama</span>
					</a>
				</div>
				<div class="menu-item pt-5">
					<div class="menu-content">
						<span class="menu-heading fw-bold text-uppercase fs-7">Pentadbir Sistem</span>
					</div>
				</div>

				<div class="menu-item">
					<a class="menu-link" href="{{url('daftarpengguna')}}">
							<span class="menu-icon">{!! getIcon('notepad-edit', 'fs-2') !!}</span>
							<span class="menu-title">Daftar Pengguna</span>
					</a>
				</div>
				<div class="menu-item">
					<a class="menu-link" href="{{url('pentadbir/api-connection')}}">
							<span class="menu-icon">{!! getIcon('notepad-edit', 'fs-2') !!}</span>
							<span class="menu-title">Semakan API</span>
					</a>
				</div>
				<div class="menu-item">
					<a class="menu-link" href="{{url('pentadbir/tarikh')}}">
							<span class="menu-icon">{!! getIcon('notepad-edit', 'fs-2') !!}</span>
							<span class="menu-title">Set Tarikh Iklan</span>
					</a>
				</div>
				<div class="menu-item">
					<a class="menu-link" href="{{url('pentadbir/jumlah-tuntutan')}}">
							<span class="menu-icon">{!! getIcon('notepad-edit', 'fs-2') !!}</span>
							<span class="menu-title">Selenggara Had Maksima Tuntutan</span>
					</a>
				</div>
				<div class="menu-item">
					<a class="menu-link" href="{{url('pentadbir/alamat')}}">
							<span class="menu-icon">{!! getIcon('notepad-edit', 'fs-2') !!}</span>
							<span class="menu-title">Kemaskini Alamat Kementerian</span>
					</a>
				</div>
				<div class="menu-item">
					<a class="menu-link" href="{{url('pentadbir/kod-esp/institusi')}}">
							<span class="menu-icon">{!! getIcon('notepad-edit', 'fs-2') !!}</span>
							<span class="menu-title">Kemaskini Kod Institusi</span>
					</a>
				</div>
				<div class="menu-item pt-5">
					<div class="menu-content">
						<span class="menu-heading fw-bold text-uppercase fs-7">Pelaporan</span>
					</div>
				</div>
				<div class="menu-item">
					<a class="menu-link" href="{{ route('laporan.keseluruhan') }}">
						<span class="menu-icon">{!! getIcon('calculator', 'fs-2') !!}</span>
						<span class="menu-title">Keseluruhan</span>
					</a>
				</div>
				<div class="menu-item">
					<a class="menu-link" href="{{ route('laporan.permohonan') }}" >
						<span class="menu-icon">{!! getIcon('chart-simple', 'fs-2') !!}</span>
						<span class="menu-title">Permohonan</span>
					</a>
					<!-- Start of submenu -->
					<ul> 
						<a class="menu-link" href="{{ route('laporan.statistik') }}">
							<span class="menu-bullet">
								<span class="bullet bullet-dot"></span>
							</span>
							<span class="menu-title">Statistik</span>
						</a>
					</ul> 
					<!-- End of submenu -->
				</div>
				<div class="menu-item">
					<a class="menu-link" href="{{ route('laporan.tuntutan') }}">
						<span class="menu-icon">{!! getIcon('chart-line', 'fs-2') !!}</span>
						<span class="menu-title">Tuntutan</span>
					</a>
				</div>
			</div>
			<!--end::Menu-->

			
{{-- PENYELARAS PPK --}}
@elseif(Auth::user()->tahap=='6')
	@php
		$user = DB::table('users')->where('no_kp',Auth::user()->no_kp)->first();
		$institusi = DB::table('bk_info_institusi')->where('id_institusi', $user->id_institusi)->first();
	
		// Retrieve data from bk_tarikh_iklan table
		$bk_tarikh_iklan = DB::table('bk_tarikh_iklan')->orderBy('created_at', 'desc')->first();

		// Get current date and time
		$currentDateTime = now();

		// Check if current date and time fall within the allowed range
		$tarikhMula = \Carbon\Carbon::parse($bk_tarikh_iklan->tarikh_mula . ' ' . $bk_tarikh_iklan->masa_mula);
		$tarikhTamat = \Carbon\Carbon::parse($bk_tarikh_iklan->tarikh_tamat . ' ' . $bk_tarikh_iklan->masa_tamat);

		// Check if current date and time fall within the allowed range
		$isWithinRange = $currentDateTime->between($tarikhMula, $tarikhTamat);	
	
	@endphp
	<!--begin::sidebar menu-->
	<div class="app-sidebar-menu overflow-hidden flex-column-fluid">
		<!--begin::Menu wrapper-->
		<div id="kt_app_sidebar_menu_wrapper" class="app-sidebar-wrapper hover-scroll-overlay-y my-5" data-kt-scroll="true" data-kt-scroll-activate="true" data-kt-scroll-height="auto" data-kt-scroll-dependencies="#kt_app_sidebar_logo, #kt_app_sidebar_footer" data-kt-scroll-wrappers="#kt_app_sidebar_menu" data-kt-scroll-offset="5px" data-kt-scroll-save-state="true">
			<!--begin::Menu-->
			<div class="menu menu-column menu-rounded menu-sub-indention px-3 fw-semibold fs-6" id="#kt_app_sidebar_menu" data-kt-menu="true" data-kt-menu-expand="false">
				<!--begin:Menu item-->
				<div class="menu-item">
					<a class="menu-link" href="{{ route('dashboard') }}">
						<span class="menu-icon">{!! getIcon('element-11', 'fs-2') !!}</span>
						<span class="menu-title">Laman Utama</span>
					</a>
				</div>
				<div class="menu-item pt-5">
					<div class="menu-content">
						<span class="menu-heading fw-bold text-uppercase fs-4">Permohonan Pelajar Baharu</span>
					</div>
				</div>
				@if($isWithinRange && ($bk_tarikh_iklan->permohonan == 1))
					<div class="menu-item">
						<a class="menu-link" href="{{ route('senarai.ppk.permohonanBaharu')}}">
								<span class="menu-icon">{!! getIcon('wallet', 'fs-2') !!}</span>
								<span class="menu-title">Baharu</span>
						</a>
					</div>
				@else
					<div class="menu-item">
						<a class="menu-link" href="#" onclick="showAlert()">
							<span class="menu-icon">{!! getIcon('book', 'fs-2') !!}</span>
							<span class="menu-title">Baharu</span>
						</a>
					</div>
				@endif	
				<div class="menu-item">
					<a class="menu-link" href="{{ route('senarai.ppk.permohonanDibayar')}}">
							<span class="menu-icon">{!! getIcon('dollar', 'fs-2') !!}</span>
							<span class="menu-title">Pembayaran</span>
					</a>
				</div>
				<div class="menu-item">
					<a class="menu-link" href="{{route('ppk.sejarah.permohonan')}}">
						<span class="menu-icon">{!! getIcon('search-list', 'fs-2') !!}</span>
						<span class="menu-title">Sejarah</span>
					</a>
				</div>
				<div class="menu-item pt-5">
					<div class="menu-content">
						<span class="menu-heading fw-bold text-uppercase fs-4">Permohonan Pelajar <br>Sedia Ada</span>
					</div>
				</div>
				@if($isWithinRange && ($bk_tarikh_iklan->tuntutan == 1))
					<div class="menu-item">
						<a class="menu-link" href="{{route('senarai.ppk.tuntutanBaharu')}}">
							<span class="menu-icon">{!! getIcon('wallet', 'fs-2') !!}</span>
							<span class="menu-title">Baharu</span>
						</a>
					</div>
				@else
					<div class="menu-item">
						<a class="menu-link" href="#" onclick="showAlertTuntutan()">
							<span class="menu-icon">{!! getIcon('book', 'fs-2') !!}</span>
							<span class="menu-title">Baharu</span>
						</a>
					</div>
				@endif	
				<div class="menu-item">
					<a class="menu-link" href="{{ route('senarai.ppk.tuntutanDibayar')}}">
						<span class="menu-icon">{!! getIcon('dollar', 'fs-2') !!}</span>
						<span class="menu-title">Pembayaran</span>
					</a>
				</div>
				<div class="menu-item">
					<a class="menu-link" href="{{route('ppk.sejarah.tuntutan')}}">
						<span class="menu-icon">{!! getIcon('search-list', 'fs-2') !!}</span>
						<span class="menu-title">Sejarah</span>
					</a>
				</div>
				<div class="menu-item pt-5">
					<div class="menu-content">
						<span class="menu-heading fw-bold text-uppercase fs-4">Kemaskini</span>
					</div>
				</div>
				<div class="menu-item">
					<a class="menu-link" href="{{ route('ppk.senarai.pelajar')}}">
						<span class="menu-icon">{!! getIcon('user', 'fs-2') !!}</span>
						<span class="menu-title">Maklumat Pelajar</span>
					</a>
				</div>
				<div class="menu-item">
					<a class="menu-link" href="{{ route('penyelaras.ppk.kemaskini.surat.tawaran')}}">
						<span class="menu-icon">{!! getIcon('note', 'fs-2') !!}</span>
						<span class="menu-title">Surat Tawaran Pelajar</span>
					</a>
				</div>
			</div>
			<!--end::Menu-->
@endif

</div>
<!--end::Menu wrapper-->
</div>
<!--end::sidebar menu-->

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
<script>
	function showAlert() 
	{
		Swal.fire({
		icon: 'error',
		title: 'Tidak Berjaya!',
		text: 'Permohonan telah ditutup.',
		confirmButtonText: 'OK'
		});
	}

	function showAlertTuntutan() 
	{
		Swal.fire({
		icon: 'error',
		title: 'Tidak Berjaya!',
		text: 'Tuntutan ditutup pada masa sekarang.',
		confirmButtonText: 'OK'
		});
	}

	function showAlertTuntutanOnce() 
    {
        Swal.fire({
        icon: 'error',
        title: 'Tidak Berjaya!',
        text: 'Hanya satu kali tuntutan bagi sesi pengajian yang sama.',
        confirmButtonText: 'OK'
        });
    }

	document.addEventListener('DOMContentLoaded', function () {
		const currentPath = window.location.pathname.replace(/\/$/, '');
		const menuLinks = document.querySelectorAll('.app-sidebar .menu-link[href]');
		let activeLink = null;
		let activeLength = 0;

		menuLinks.forEach(function (link) {
			const href = link.getAttribute('href');

			if (!href || href === '#' || href.startsWith('javascript:')) {
				return;
			}

			const linkPath = new URL(href, window.location.origin).pathname.replace(/\/$/, '');

			if (!linkPath || linkPath === '/') {
				return;
			}

			if ((currentPath === linkPath || currentPath.startsWith(linkPath + '/')) && linkPath.length > activeLength) {
				activeLink = link;
				activeLength = linkPath.length;
			}
		});

		if (activeLink) {
			activeLink.classList.add('active');
		}
	});
</script>
