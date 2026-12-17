@extends('theme::layouts.right-sidebar')
@include('theme::commons.asset_highcharts')

@section('content')
<div class="pagestyle gallerystyle">
	<div class="header trans-h">
		<div class="headerbg trans-h">
			<div class="headerbg-image trans-h" style="background-image: url('{{ base_url(theme_path() . '/assets/images/head/statistik.webp') }}');"></div>
		</div>
		@include('theme::partials.header')
	</div>
	<div class="pagehead">
		@include('theme::support.pagegraph')
		<div class="pagehead-title cflex">
			<img class="trans-def" src="{{ base_url(theme_path() . '/assets/images/icon/statistik.webp') }}" loading="lazy">
			<h1 class="animation-title">Statistik</h1>
		</div>
	</div>
	<div class="pagedata mt10">
	<div id="printing">
		<div class="printonly">
			@include('theme::support.print_header')
		</div>
		<div class="main-container">
			<div class="headcontent mb20">
				<h1>{{ $judul }}</h1>
			</div>
			@if(isset($list_tahun))
			<div class="relhid cflex no-print" style="width:100%;text-align:center;margin:0 auto;">
				<div class="cflex">
					<label style="margin:0 10px 0 0;" class="control-label">Tahun: </label>
					<select class="form-control input-sm" id="tahun" name="tahun">
						<option selected="" value="">Semua</option>
						@foreach ($list_tahun as $item_tahun)
							<option @selected($item_tahun == $selected_tahun) value="{{ $item_tahun }}">{{ $item_tahun }}</option>
						@endforeach
					</select>
				</div>
			</div>	
			@endif
			<div class="cflex mt15 no-print">
				<a class="btn custombtn btn-small bgviola cflex {{ (($default_chart_type ?? 'pie')=='column') ? 'btn-primary' : 'btn-primary' }}" onclick="switchType(this);" style="margin:0 2px;"><svg viewBox="0 0 24 24"><path d="M11,2V22C5.9,21.5 2,17.2 2,12C2,6.8 5.9,2.5 11,2M13,2V11H22C21.5,6.2 17.8,2.5 13,2M13,13V22C17.7,21.5 21.5,17.8 22,13H13Z" /></svg><p style="margin:0 0 0 5px;" >Style</p></a>
				<a class="btn custombtn btn-small bgpink cflex" title="Cetak Laporan" style="margin:0 2px;" href="javascript:printDiv('printing');" title='Cetak'><svg viewBox="0 0 24 24"><path d="M18,3H6V7H18M19,12A1,1 0 0,1 18,11A1,1 0 0,1 19,10A1,1 0 0,1 20,11A1,1 0 0,1 19,12M16,19H8V14H16M19,8H5A3,3 0 0,0 2,11V17H6V21H18V17H22V11A3,3 0 0,0 19,8Z" /></svg><p style="margin:0 0 0 5px;">Cetak</p></a>	
				<a class="btn custombtn btn-small bgcyan cflex" style="margin:0 2px;" href="{{ ci_route("data-statistik.{$slug_aktif}.cetak.unduh") }}?tahun={{ $selected_tahun }}" title="Unduh Laporan" target="_blank"><svg viewBox="0 0 24 24"><path d="M5,20H19V18H5M19,9H15V3H9V9H5L12,16L19,9Z" /></svg><p style="margin:0 0 0 5px;">Unduh</p></a>
			</div>
			<div class="mt15" id="container"></div>
			<div class="mt15">
			<div class="table-responsive" style="padding:0;margin:0;">
				<table class="table table-bordered table-inventaris" id="table-statistik" style="width:100%;">
					<thead>
						<tr class="th-middle">
							<th class="th1 to-center" rowspan="2" style="vertical-align:middle!important;">Kode</th>
							<th class="th2 to-center" rowspan="2" style='vertical-align:middle!important;'>Kelompok</th>
							<th class="to-center" colspan="2" style="border-bottom:none!important;">Jumlah</th>
							<th class="to-center" colspan="2" style="border-bottom:none!important;">Laki-laki</th>
							<th class="to-center" colspan="2" style="border-bottom:none!important;">Perempuan</th>
						</tr>
						<tr>
							<th class="th3 to-center">Jiwa</th>
							<th class="th3 to-center">%</th>
							<th class="th4 to-center">Jiwa</th>
							<th class="th4 to-center">%</th>
							<th class="th5 to-center">Jiwa</th>
							<th class="th5 to-center">%</th>
						</tr>
					</thead>
					<tbody>
					</tbody>
				</table>
			</div>
			</div>
			<div class="cflex mt15">
				<p style="font-size:95%;">Diperbarui pada : {{ tgl_indo($last_update); }}</p>
			</div>
			<div class="no-print">
				<div class="cflex mt15">
					<button id='tampilkan' onclick="toggle_tampilkan();" class="btn custombtn btn-small bggradient cflex" style='margin:0 2px;'><p>Tampilkan Nol</p></button>
				</div>
			</div>
			@if (setting('daftar_penerima_bantuan') && $bantuan)
								<section class="content mt20">
									<div class="row">
										<div class="col-md-12">
											<input id="stat" type="hidden" value="{{ $key }}">
											<div class="box box-info mt20">
												<div class="head-module cflex"><h1>Daftar {{ $heading }}</h1></div>
												<div class="table-responsive">
													<table class="table table-bordered table-inventaris" id="peserta_program" style="width:100%;">
														<thead>
															<tr>
																<th class="th1">No</th>
																<th class="th2">Program</th>
																<th class="th3">Nama Peserta</th>
																<th class="th4">Alamat</th>
															</tr>
														</thead>
														<tfoot style="font-weight:bold;">
														</tfoot>
													</table>
												</div>
											</div>
										</div>
									</div>
								</section>
								@push('scripts')
								<script type="text/javascript">
									$(document).ready(function() {
										$('#tahun').change(function() {
											const current_url = window.location.href.split('?')[0]
											window.location.href = `${current_url}?tahun=${$(this).val()}`;
										})
										const bantuanUrl = '{{ ci_route('internal_api.peserta_bantuan', $key) }}?filter[tahun]={{ $selected_tahun ?? '' }}'
										let pesertaDatatable = $('#peserta_program').DataTable({
											processing: true,
											serverSide: true,
											order: [],
											ajax: {
												url: bantuanUrl,
												type: 'GET',
												data: function(row) {
													return {
														"page[size]": row.length,
														"page[number]": (row.start / row.length) + 1,
														"filter[search]": row.search.value,
														"sort": (row.order[0]?.dir === "asc" ? "" : "-") + row.columns[row.order[0]?.column]?.name,
													};
												},
												dataSrc: function(json) {
													json.recordsTotal = json.meta.pagination.total
													json.recordsFiltered = json.meta.pagination.total

													return json.data
												},
											},
											columns: [{
													data: null,
												},
												{
													data: 'attributes.nama',
													name: 'nama'
												},
												{
													data: 'attributes.kartu_nama',
													name: 'kartu_nama'
												},
												{
													data: 'attributes.kartu_alamat',
													name: 'kartu_alamat',
													orderable: false,
													searchable: false
												},
											],
											order: [1, 'asc'],
											language: {
												url: "".concat(BASE_URL, "/assets/bootstrap/js/dataTables.indonesian.lang")
											},
											drawCallback: function drawCallback() {
												$('.dataTables_paginate > .pagination').addClass('pagination-sm no-margin');
											}
										});

										pesertaDatatable.on('draw.dt', function() {
											var PageInfo = $('#peserta_program').DataTable().page.info();
											pesertaDatatable.column(0, {
												page: 'current'
											}).nodes().each(function(cell, i) {
												cell.innerHTML = i + 1 + PageInfo.start;
											});
										});

									});
								</script>
								@endpush
							@endif
				@push('scripts')
					<script type="text/javascript">
						let chart;
						const type = '{{ $default_chart_type ?? 'pie' }}';
						const legend = Boolean({{ (bool) $tipe }});
						let i = 1;
						let status_tampilkan = true;

						function tampilkan_nol(tampilkan = false) {
							if (tampilkan) {
								$(".nol").parent().show();
							} else {
								$(".nol").parent().hide();
							}
						}

						function toggle_tampilkan() {
							$('#showData').click();
							tampilkan_nol(status_tampilkan);
							status_tampilkan = !status_tampilkan;
							if (status_tampilkan) $('#tampilkan').text('Tampilkan Nol');
							else $('#tampilkan').text('Sembunyikan Nol');
						}

						function switchType(obj) {
							var chartType = chart_penduduk.series[0].type;
							chart_penduduk.series[0].update({
								type: (chartType === 'pie') ? 'column' : 'pie'
							});
							$(obj).toggleClass('btn-primary btn-default')
							$(obj).siblings().toggleClass('btn-primary btn-default')
						}

						$(document).ready(function() {
							if ({{ setting('statistik_chart_3d') }}) {
								chart_penduduk = new Highcharts.Chart({
									chart: {
										renderTo: 'container',
										options3d: {
											enabled: true,
											alpha: 45
										}
									},
									title: 0,
									yAxis: {
										showEmpty: false,
									},
									xAxis: {
										categories: [],
									},
									plotOptions: {
										series: {
											colorByPoint: true
										},
										column: {
											pointPadding: -0.1,
											borderWidth: 0,
											showInLegend: false,
											depth: 45
										},
										pie: {
											allowPointSelect: true,
											cursor: 'pointer',
											showInLegend: true,
											depth: 45,
											innerSize: 70
										}
									},
									legend: {
										enabled: legend
									},
									series: [{
										type: type,
										name: 'Jumlah Populasi',
										shadow: 1,
										border: 1,
										data: []
									}]
								});
							} else {
								chart_penduduk = new Highcharts.Chart({
									chart: {
										renderTo: 'container'
									},
									title: 0,
									yAxis: {
										showEmpty: false,
									},
									xAxis: {
										categories: [],
									},
									plotOptions: {
										series: {
											colorByPoint: true
										},
										column: {
											pointPadding: -0.1,
											borderWidth: 0,
											showInLegend: false,
										},
										pie: {
											allowPointSelect: true,
											cursor: 'pointer',
											showInLegend: true,
										}
									},
									legend: {
										enabled: legend
									},
									series: [{
										type: type,
										name: 'Jumlah Populasi',
										shadow: 1,
										border: 1,
										data: []
									}]
								});
							}

							$('#showData').click(function() {
								$('tr.lebih').show();
								$('#showData').hide();
								tampilkan_nol(false);
							});

							let dataStats = [];

							$.ajax({
								url: `{{ ci_route('internal_api.statistik', $key) }}?tahun={{ $selected_tahun ?? '' }}`,
								method: 'get',
								data: {},
								beforeSend: function() {
									$('#showData').hide()
								},
								success: function(json) {
									dataStats = json.data.map(item => {
										const {
											id
										} = item;
										const {
											nama,
											jumlah,
											laki,
											perempuan,
											persen,
											persen1,
											persen2
										} = item.attributes;
										return {
											id,
											nama,
											jumlah,
											persen,
											laki,
											persen1,
											perempuan,
											persen2
										};
									});

									const table = document.getElementById('table-statistik')
									const tbody = table.querySelector('tbody')
									let _showBtnSelengkapnya = false
									let categories = [],
										data = []
									// Populate table rows
									dataStats.forEach((item, index) => {
										const row = document.createElement('tr');
										if (index > 11 && !['666', '777', '888'].includes(item['id'])) {
											row.className = 'lebih';
											_showBtnSelengkapnya = true
										}
										for (let key in item) {
											const cell = document.createElement('td');
											let text = item[key]
											let className = 'angka'
											if (key == 'id') {
												className = 'angka'
												text = index + 1
												if (['666', '777', '888'].includes(item[key])) {
													text = ''
												}
											}
											if (key == 'nama') {
												className = 'datapoint'
											}
											if (key == 'jumlah' && item[key] <= 0) {
												if (!['666', '777', '888'].includes(item['id'])) {
													className += ' nol'
												}

											}
											cell.className = className
											cell.textContent = text;
											row.appendChild(cell);
										}

										tbody.appendChild(row);
									});

									tampilkan_nol(false);

									if (_showBtnSelengkapnya) {
										$('#showData').show()
									}

									for (const stat of dataStats) {
										if (stat.nama !== 'TOTAL' && stat.nama !== 'JUMLAH' && stat.nama != 'PENERIMA') {
											let filteredData = [stat.nama, parseInt(stat.jumlah)];
											categories.push(i);
											data.push(filteredData);
											i++;
										}
									}

									chart_penduduk.xAxis[0].update({
										categories: categories
									});

									chart_penduduk.series[0].setData(data);
								},
							})
						});
					</script>
				@endpush			
				
				<div class="mt30"><div class="no-print">@include('theme::partials.statistik.nav')</div></div>
		</div>	
		</div>
	</div>
</div>
@include('theme::support.print')
@endsection
