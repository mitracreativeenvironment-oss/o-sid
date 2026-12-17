@extends('theme::layouts.right-sidebar')
@include('theme::commons.asset_sweetalert')

@section('content')
<div class="pagestyle gallerystyle">
	<div class="header trans-h">
		<div class="headerbg trans-h">
			<div class="headerbg-image trans-h" style="background-image: url('{{ base_url(theme_path() . '/assets/images/head/people.webp') }}');"></div>
		</div>
		@include('theme::partials.header')
	</div>
	<div class="pagehead">
		@include('theme::support.pagegraph')
		<div class="pagehead-title cflex">
			<img class="trans-def" src="{{ base_url(theme_path() . '/assets/images/icon/pemerintah.webp') }}" loading="lazy">
			<h1 class="animation-title">Suplemen</h1>
		</div>
	</div>
	<div class="pagedata mt10">
		<div class="main-container">
			<div class="head-organisation mt20 mb20 cflex">
				<h1 id="judul"></h1>				
			</div>
		
		<div class="table-responsive">
				<div class="info-kelompok brd-radius7 mb20">
                    <table class="table-blank" style="margin:0 auto;">
					<tbody>
						<tr>
							<td>Nama Data</td><td width="20px" style="text-align:center">:</td><td id="nama"></td>
						</tr>
						<tr>
							<td>Sasaran Terdata</td><td width="20px" style="text-align:center">:</td> <td id="sasaran"></td>
                        {{-- <td>{{ App\Enums\SasaranEnum::valueOf($suplemen->sasaran) }}</td> --}}
						</tr>
						<tr>
							<td>Keterangan</td><td width="20px" style="text-align:center">:</td><td id="keterangan"></td>
						</tr>
					</tbody>
				</table>
			</div>	
			
			<table class="table table-bordered dataTable table-inventaris" id="tabelData" style="width:100%;">
				<thead>
					<tr>
						<th class="th1 to-center">No</th>
						<th class="th2">Nama</th>
						<th class="th3">Tempat Lahir</th>
						<th class="th4">Jenis-kelamin</th>
						<th class="th5">Alamat</th>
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
    <script type="text/javascript">
        $(document).ready(function() {
            var apiSuplemen = `{{ route('api.suplemen') }}`;
            var params = {
                "filter[slug]": `{{ $slug }}`
            }

            $.get(apiSuplemen, params, function(response) {
                suplemen = response.data[0];

                if (!suplemen) {
                    Swal.fire('Error', 'Data tidak ditemukan.', 'error');
                    return;
                }

                $('#judul').text(suplemen.attributes.nama);
                $('#nama').text(suplemen.attributes.nama);
                $('#sasaran').text(suplemen.attributes.nama_sasaran);
                $('#keterangan').text(suplemen.attributes.keterangan);

                loadAnggota(suplemen.id);
            });

            function loadAnggota(id) {
                var routeSuplemenAnggota = `{{ route('api.suplemen') }}` + '/' + id;

                var tabelData = $('#tabelData').DataTable({
                    processing: true,
                    serverSide: true,
                    autoWidth: false,
                    ordering: true,
                    ajax: {
                        url: routeSuplemenAnggota,
                        method: 'GET',
                        data: row => ({
                            "page[size]": row.length,
                            "page[number]": (row.start / row.length) + 1,
                            "filter[search]": row.search.value,
                            "sort": `${row.order[0]?.dir === "asc" ? "" : "-"}${row.columns[row.order[0]?.column]?.name}`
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
                            orderable: false,
                            className: 'text-center'
                        },
                        {
                            data: "attributes.terdata_nama",
                            name: 'tweb_penduduk.nama',
                        },
                        {
                            data: "attributes.tempatlahir",
                            name: 'tweb_penduduk.tempatlahir',
                        },
                        {
                            data: "attributes.sex",
                            name: 'tweb_penduduk.sex',
                        },
                        {
                            data: "attributes.alamat",
                            name: 'tweb_penduduk.alamat',
                            orderable: false
                        },
                    ],
                    order: [
                        [1, 'asc']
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
            }
        });
    </script>
@endpush