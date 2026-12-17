@extends('theme::layouts.right-sidebar')
@include('theme::commons.asset_sweetalert')

@section('content')
<div class="pagestyle gallerystyle">
	<div class="header trans-h">
		<div class="headerbg trans-h">
			<div class="headerbg-image trans-h" style="background-image: url('{{ base_url(theme_path() . '/assets/images/head/artikel.webp') }}');"></div>
		</div>
		@include('theme::partials.header')
	</div>
	<div class="pagehead">
		@include('theme::support.pagegraph')
		<div class="pagehead-title cflex">
			<img class="trans-def" src="{{ base_url(theme_path() . '/assets/images/icon/mandiri.webp') }}" loading="lazy">
			<h1 class="animation-title">Data Analisis</h1>
		</div>
	</div>
	<div class="pagedata mt10">
		<div class="main-container">
			<div class="relhid analisis-select">
				<div class="cflex">
					<label class="nowrap" style="line-height:1;margin:0 10px 0 0;padding:0;">Analisis : </label>
					<select class="form-control select2" id="master" name="master">
					</select>
				</div>
			</div>
			<div class="relhid cflex mt10 mb20" style="max-width:100%;">
					<table class="table-mini" style="margin:0 auto;">
						<tbody>
								<tr>
									<td>Pendataan</td>
									<td style="width:20px;text-align:center;">:</td>
									<td id="pendataan-detail"></td>
								</tr>
								<tr>
									<td>Subjek</td>
									<td style="width:20px;text-align:center;">:</td>
									<td id="subjek-detail"></td>
								</tr>
								<tr>
									<td>Tahun</td>
									<td style="width:20px;text-align:center;">:</td>
									<td id="tahun-detail"></td>
								</tr>
						</tbody>
					</table>
			</div>
			<div class="head-module-small cflex mb15"><h1>Indikator</h1></div>
			<div class="table-responsive">
				<table class="table table-bordered table-inventaris" id="table-indikator" style="width:100%;">
					<thead>
						<tr>
							<th style="border-bottom:none;width:6%;">No.</th>
							<th style="border-bottom:none;">Indikator</th>
						</tr>
					</thead>
					<tbody>
					</tbody>
				</table>
			</div>
		</div>	
	</div>
</div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            var routeApiMaster = '{{ route('api.analisis.master') }}';
            $.get(routeApiMaster, function(data) {
                const $masterSelect = $('#master');
                data.data.forEach(item => {
                    $masterSelect.append(`<option value="${item.id}">${item.attributes.master} (${item.attributes.tahun})</option>`);
                });
                $masterSelect.on('change', function() {
                    const selectedId = $(this).val();
                    const selectedItem = data.data.find(item => item.id === selectedId);

                    if (selectedItem) {
                        $('#pendataan-detail').text(selectedItem.attributes.master || 'N/A');
                        $('#subjek-detail').text(selectedItem.attributes.subjek || 'N/A');
                        $('#tahun-detail').text(selectedItem.attributes.tahun || 'N/A');
                    }
                });
                const firstItem = data.data[0];
                if (firstItem) {
                    $('#pendataan-detail').text(firstItem.attributes.master || 'N/A');
                    $('#subjek-detail').text(firstItem.attributes.subjek || 'N/A');
                    $('#tahun-detail').text(firstItem.attributes.tahun || 'N/A');

                    $masterSelect.val(firstItem.id).trigger('change');
                }
            });
            var routeApiIndikator = '{{ route('api.analisis.indikator') }}';
            var tabelData = $('#table-indikator').DataTable({
                processing: true,
                serverSide: true,
                autoWidth: false,
                ordering: false,
                searching: false,
                ajax: {
                    url: routeApiIndikator,
                    method: 'GET',
                    data: row => ({
                        "filter[id_master]": $('#master').val(),
                        "page[size]": row.length,
                        "page[number]": (row.start / row.length) + 1,
                    }),
                    dataSrc: json => {
                        json.recordsTotal = json.meta.pagination.total;
                        json.recordsFiltered = json.meta.pagination.total;
                        return json.data;
                    },
                    error: function(xhr) {
                        console.error('AJAX Error:', xhr.responseText);
                        Swal.fire('Error', 'Terjadi kesalahan saat memuat data.', 'error');
                    }
                },
                columnDefs: [{
                    targets: '_all',
                    className: 'text-nowrap'
                }, ],
                columns: [{
                        data: null,
                        searchable: false,
                        orderable: false
                    },
                    {
                        data: 'attributes.indikator',
                        name: 'attributes.indikator',
                        render: (data, type, row) => {
                            const url = `/jawaban_analisis?filter[id_indikator]=${row.id}&filter[subjek_tipe]=${row.attributes.subjek_tipe}&filter[id_periode]=${row.attributes.id_periode}`;
                            return `<a href="${url}" class="font-semibold">${row.attributes.indikator}</a>`;
                        }
                    }
                ],
                drawCallback: function(settings) {
                    var api = this.api();
                    api.column(0, {
                        search: 'applied',
                        order: 'applied'
                    }).nodes().each(function(cell, i) {
                        cell.innerHTML = api.page.info().start + i + 1;
                    });
                }
            });
            $('#master').on('change', function() {
                tabelData.ajax.reload();
            });
        });
    </script>
@endpush
