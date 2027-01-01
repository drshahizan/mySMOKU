<x-default-layout>
    @include('kemaskini.sekretariat._paparan')

<head>
<!-- MAIN CSS -->
	<link rel="stylesheet" href="/assets/css/sekretariat.css">
	<script src="https://cdn.tiny.cloud/1/v736541al0ntzh14edk63z19dzyqs1xn2bkc5em78rv1yeis/tinymce/5/tinymce.min.js" referrerpolicy="origin"></script>
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
	<script src="https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>
	<script src="https://cdn.datatables.net/1.10.22/js/dataTables.bootstrap4.min.js"></script>
	<link href="assets/css/style.bundle.css" rel="stylesheet" type="text/css" />
</head>

<body>
	<!--begin::Page title-->
	<div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
		<!--begin::Title-->
		<h1 class="page-heading d-flex text-dark fw-bold fs-3 flex-column justify-content-center my-0">Penyaluran</h1>
		<!--end::Title-->
		<!--begin::Breadcrumb-->
		<ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
			<!--begin::Item-->
			<li class="breadcrumb-item text-dark" style="color:darkblue">Muat Turun</li>
			<!--end::Item-->
			<!--begin::Item-->
			<li class="breadcrumb-item">
				<span class="bullet bg-gray-400 w-5px h-2px"></span>
			</li>
			<!--end::Item-->
			<!--begin::Item-->
			<li class="breadcrumb-item text-dark" style="color:darkblue">Salur Peruntukan Bantuan BKOKU</li>
			<!--end::Item-->
		</ul>
	<!--end::Breadcrumb-->
	</div>

	<br>

	<!-- Main body part  -->
	<div id="main-content">
		<div class="container-fluid">
			<div class="block-header">
				<div class="row clearfix">
					<div class="card sispo-urus p-5">
						<div class="header">
							<h2 class="tajuk-urus"><i class="fas fa-folder-open me-3" aria-hidden="true"></i>Borang Salur Peruntukan Bantuan BKOKU<br><small>Klik "Papar" untuk menyemak dokumen institusi dalam tab baharu.</small></h2>
						</div>

						<div class="body">
							<div class="table-responsive" id="table-responsive">
								<table id="sortTable1" class="table jadual-urus table-bordered table-striped">
									<thead>
										<tr>
											<th style="width: 6%" class="text-center">No.</th>
											<th style="width: 40%" class="text-center">Nama Institusi Pengajian</th>
											<th style="width: 18%" class="text-center">Tarikh Kemaskini Dokumen</th>
											<th style="width: 36%" class="text-center">Borang SPBB & Penyata Bank</th>
										</tr>
									</thead>
									<tbody>
										@php
											$i = 0;
										@endphp
							
										@foreach ($dokumen as $doc)
											@php
												$id = $doc->id_institusi;
												$nama_institusi = $doc->nama_institusi;
											@endphp
							
											{{-- @if (str_ends_with($doc->no_rujukan, '/2')) --}}
												<tr>
													<td class="text-center" data-no="{{ $i++ }}">{{ $i }}.</td>
													<td>{{ $nama_institusi }}</td>
													<td class="text-center">{{ $doc->updated_at ? date('d/m/Y', strtotime($doc->updated_at)) : '-' }}</td>
													<td class="text-center">
														<a href="{{ route('dokumen.SPBB.id', $id) }}" target="_blank" rel="noopener"
														   class="btn btn-info btn-sm d-inline-flex align-items-center justify-content-center gap-2 w-100px mw-100"
														   aria-label="Papar dokumen {{ $nama_institusi }} dalam tab baharu">
															<i class="fas fa-eye text-white p-0" aria-hidden="true"></i> Papar
														</a>
													</td>
												</tr>
											{{-- @endif --}}
										@endforeach
									</tbody>
								</table>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	
	<script>
		$(document).ready(function() {
			var table = $('#sortTable1').DataTable({
				autoWidth: false,
				ordering: true, // Enable manual sorting
            	order: [], // Disable initial sorting
				columnDefs: [
					{
						"targets": 'no-sort',
						"orderable": false
					}
				],
				language: {
					url: "/assets/lang/Malay.json"
				}
			});

			// Disable sorting for the "No" column
			table.on('order.dt', function() {
				table.column(0, { order: 'applied' }).nodes().each(function(cell, i) {
					cell.innerHTML = i + 1;
				});
			}).draw();
		});
	</script>
</body>
	
</x-default-layout>
