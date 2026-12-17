@extends('theme::layouts.right-sidebar')
@include('core::admin.layouts.components.asset_numeral')

@section('content')
<div class="pagestyle numeralstyle">
	<div class="header trans-h">
		<div class="headerbg trans-h">
			<div class="headerbg-image trans-h" style="background-image: url('{{ base_url(theme_path() . '/assets/images/head/kesehatan.webp') }}');"></div>
		</div>
		@include('theme::partials.header')
	</div>
	<div class="pagehead headsmall">
		@include('theme::support.pagegraph')
		<div class="pagehead-title cflex">
			<img class="trans-def" src="{{ base_url(theme_path() . '/assets/images/icon/stunting.webp') }}" loading="lazy">
			<h2 class="animation-title">Data Vaksinasi</h2>
		</div>
	</div>
	<div class="pagedata mt30">
		<div id="printing">
			<div class="printonly">
				@include('theme::support.print_header')
			</div>
			<div class="main-container">
				<div class="headcontent mb20">
					<h1>{{ $heading }}</h1>
				</div>
				<div class="cflex no-print mt15 mb20">
					<a href="javascript:printDiv('printing');" title="Cetak">
						<div class="btn custombtn btn-medium bggradient cflex">
							<svg viewBox="0 0 24 24"><path d="M18,3H6V7H18M19,12A1,1 0 0,1 18,11A1,1 0 0,1 19,10A1,1 0 0,1 20,11A1,1 0 0,1 19,12M16,19H8V14H16M19,8H5A3,3 0 0,0 2,11V17H6V21H18V17H22V11A3,3 0 0,0 19,8Z" /></svg>
							<p style="margin-left:3px;">Cetak Data</p>
						</div>
					</a>
				</div>
				<div class="table-responsive">
					<table class="table table-bordered table-default" id="tabel-data" style="width:100%;">
						<thead>
							<tr>
								<th rowspan="2" class="th1 to-center">No</th>
								<th rowspan="2" class="th2">Nama</th>
								<th rowspan="2" class="th3">Alamat Dusun</th>
								<th rowspan="2" class="th4 to-center">Tanggal</th>
								<th colspan="3" class="th5 to-center">Vaksin</th>
							</tr>
							<tr>
								<th class="to-center">I</th>
								<th class="to-center">II</th>
								<th class="to-center">III</th>
							</tr>
						</thead>
						<tbody>
							@php $nomor = 1; @endphp
							@foreach ($main as $data)
								@if ($data->vaksin_1 == 1 || $data->vaksin_2 == 1 || $data->vaksin_3 == 1)
									<tr>
										<td class="to-center">{{ $nomor++ }}</td>
										<td>{{ $data->nama }}</td>
										<td>{{ $data->dusun }}</td>
										<td class="to-center">
											@if ($data->vaksin_1 == 1 && $data->vaksin_2 == 0 && $data->vaksin_3 == 0)
												{{ $data->tgl_vaksin_1 }}
											@elseif ($data->vaksin_1 == 1 && $data->vaksin_2 == 1 && $data->vaksin_3 == 0)
												{{ $data->tgl_vaksin_2 }}
											@elseif ($data->vaksin_1 == 1 && $data->vaksin_2 == 1 && $data->vaksin_3 == 1)
												{{ $data->tgl_vaksin_3 }}
											@endif
										</td>
										<td class="to-center">
											@if ($data->vaksin_1 == 1 && $data->tunda == 0)
												<i class="fa fa-check" aria-hidden="true"></i>
											@endif
										</td>
										<td class="to-center">
											@if ($data->vaksin_2 == 1 && $data->tunda == 0)
												<i class="fa fa-check" aria-hidden="true"></i>
											@endif
										</td>
										<td class="to-center">
											@if ($data->vaksin_3 == 1 && $data->tunda == 0)
												<i class="fa fa-check" aria-hidden="true"></i>
											@endif
										</td>
									</tr>
								@endif
							@endforeach
						</tbody>
					</table>
				</div>
				<div class="no-print">@include('theme::partials.statistik.nav')</div>
			</div>
		</div>
	</div>
</div>
@include('theme::support.print')
@endsection

@push('scripts')
	<script type="text/javascript">
		$(document).ready(function() {
			var tabelData = $('#tabel-data').DataTable({
				'processing': false,
				'order': [[1, 'desc']],
				'pageLength': 10,
				'lengthMenu': [
					[10, 25, 50, 100, -1],
					[10, 25, 50, 100, "Semua"]
				],
				'columnDefs': [
					{
						'searchable': false,
						'targets': [0, 4, 5, 6]
					},
					{
						'orderable': false,
						'targets': [0, 4, 5, 6]
					}
				]
			});

			tabelData.on('order.dt search.dt', function() {
				tabelData.column(0, {search: 'applied', order: 'applied'}).nodes().each(function(cell, i) {
					cell.innerHTML = i + 1;
				});
			}).draw();
		});
	</script>
@endpush

