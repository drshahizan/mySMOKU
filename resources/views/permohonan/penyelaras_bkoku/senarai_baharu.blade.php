<x-default-layout>
<head>
	<!-- MAIN CSS -->
    <link rel="stylesheet" href="/assets/css/saringan.css">
    @include('permohonan.penyelaras_bkoku._paparan')
</head>	 
<div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
	<!--begin::Title-->
	<h1 class="page-heading d-flex text-dark fw-bold fs-3 flex-column justify-content-center my-0">Permohonan</h1>
	<!--end::Title-->
	<!--begin::Breadcrumb-->
	<ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
		<!--begin::Item-->
		<li class="breadcrumb-item text-muted">
			<a href="/" class="text-dark text-hover-primary" style="color:darkblue">Permohonan</a>
		</li>
		<!--end::Item-->
		<!--begin::Item-->
		<li class="breadcrumb-item">
			<span class="bullet bg-gray-400 w-5px h-2px"></span>
		</li>
		<!--end::Item-->
		<!--begin::Item-->
		<li class="breadcrumb-item text-dark" style="color:darkblue">Permohonan Baharu</li>
		<!--end::Item-->
	</ul>
	<!--end::Breadcrumb-->
</div>
<br>
<div class="row clearfix">
	<div class="col-lg-12">
		<div class="card bkoku-list">
			<div class="header">
				<h2><i class="fas fa-clipboard-list" aria-hidden="true"></i>Senarai Permohonan Baharu<small>Klik ID permohonan untuk melihat rekod pelajar.</small></h2>
			</div>
			<div class="body">
				<div class="table-responsive">
					<table id="sortTable2" class="table table-striped table-hover dataTable js-exportable">
						<thead>
							<tr>
								<th style="width: 12%">ID Permohonan</th>
								<th style="width: 20%">Nama</th>
								<th style="width: 19%">Nama Institusi</th>
								<th style="width: 10%">Peringkat Pengajian</th>
								<th style="width: 19%">Nama Kursus</th>
								<th style="width: 10%" class="text-center">Tarikh Permohonan</th>
								<th style="width: 10%" class="text-center">Status Permohonan</th>
							</tr>
						</thead>
						<tbody>
							@foreach ($smoku as $smoku)
							@php
								$text = ucwords(strtolower($smoku->nama)); // Assuming you're sending the text as a POST parameter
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
								$smoku->tarikh_hantar = new DateTime($smoku->tarikh_hantar);
								$formattedDate = $smoku->tarikh_hantar->format('d/m/Y');
							@endphp
							<tr>
								<td><a href="{{ route('penyelaras.permohonan.baharu', $smoku->smoku_id ?? $smoku->id) }}">{{ $smoku->no_rujukan_permohonan}}</a></td>
								<td>{{ $pemohon}}</td>
								<td>{{ $smoku->nama_institusi ?? '-' }}</td>
								<td>{{ $smoku->peringkat ?? '-' }}</td>
								<td>{{ $smoku->nama_kursus}}</td>
								<td class="text-center">{{ $formattedDate}}</td>
								<td class="text-center"><span class="status-pill status-baharu">Baharu</span></td>
							</tr>  
							@endforeach	
						</tbody>
					</table>
				</div>
			</div>
			{{-- End of Body --}}
		</div>
	</div>
</div>
</x-default-layout>
