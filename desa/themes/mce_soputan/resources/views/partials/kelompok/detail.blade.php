@extends('theme::layouts.right-sidebar')
@include('theme::commons.asset_sweetalert')

@section('content')
<div class="pagestyle lembagastyle">
	<div class="header trans-h">
		<div class="headerbg trans-h">
			<div class="headerbg-image trans-h" style="background-image: url('{{ base_url(theme_path() . '/assets/images/head/people.webp') }}');"></div>
		</div>
		@include('theme::partials.header')
	</div>
	<div class="pagehead headsmall">
		@include('theme::support.pagegraph')
		<div class="pagehead-title cflex">
			<img class="trans-def" src="{{ base_url(theme_path() . '/assets/images/icon/sotk.webp') }}" loading="lazy">
			<h2 class="animation-title">KELOMPOK</h2>
		</div>
	</div>
	<div class="pagedata mt30">
		<div class="main-container">
			<div id="kelompok-wrapper"></div>
		</div>	
	</div>
</div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            var route = "{{ route('api.' . $tipe . '.detail', ['slug' => $slug]) }}";
            $.ajax({
                url: route,
                method: 'GET',
                beforeSend: function() {
                    $('#kelompok-wrapper').html(`<div class="cflex mt20 mb20"><div class="fa fa-circle-o-notch fa-spin fa-4x" role="status" style="color:#bdbdbd;">
                    <span class="sr-only">Loading...</span>
                </div></div>`);
                },
                success: function(data) {
                    var detail = data.data.attributes;
                    var pengurus = detail.pengurus;
                    var tipe = detail.tipe;
                    var gambar_desa = detail.logo;

                    var detailElemen = `
					<div class="head-organisation cflex">
						<img src="${gambar_desa}" alt="Logo ${tipe}" loading="lazy">
						<h1>${detail.nama}</h1>				
					</div>
					
                <div class="mt20">
					<div class="info-kelompok brd-radius7">
                    <table class="table-blank" style="margin:0 auto;">
                        <tbody>
                                <tr>
                                    <td class="nowrap">Nama ${tipe}</td>
                                    <td style="width:20px;text-align:center;">:</td>
                                    <td>${detail.nama}</td>
                                </tr>
                                <tr>
                                    <td class="nowrap">Kode ${tipe}</td>
                                    <td style="width:20px;text-align:center;">:</td>
                                    <td>${detail.kode}</td>
                                </tr>
                                <tr>
                                    <td class="nowrap">Kategori</td>
                                    <td style="width:20px;text-align:center;">:</td>
                                    <td>${detail.kategori}</td>
                                </tr>
                                <tr>
                                    <td class="nowrap">No. SK Pendirian</td>
                                    <td style="width:20px;text-align:center;">:</td>
                                    <td>${detail.no_sk_pendirian}</td>
                                </tr>
                                <tr>
                                    <td class="nowrap">Keterangan</td>
                                    <td style="width:20px;text-align:center;">:</td>
                                    <td>${detail.keterangan}</td>
                                </tr>
                        </tbody>
                    </table>
					</div>
                </div>
				`;

                    var pengurusElemen = `
					<div class="mt30">
					<div class="head-module-small mb15 cflex"><h1>Daftar Pengurus</h1></div>
                
                    <div class="table-responsive">
                        <table class="table table-bordered table-default" id="table-pengurus" style="width:100%;">
                            <thead>
                                <tr>
                                    <th class="th1 to-center">No</th>
                                    <th class="th2">Jabatan</th>
                                    <th class="th3">Nama</th>
                                    <th class="th2">Alamat</th>
                                </tr>
                            </thead>
                            <tbody>`;

                    pengurus.forEach((data, key) => {
                        pengurusElemen += `
                                    <tr>
                                        <td class="to-center">${key + 1}</td>
                                        <td>${data.nama_jabatan}</td>
                                        <td nowrap>${data.nama_penduduk}</td>
                                        <td>${data.alamat_lengkap}</td>
                                    </tr>`;
                    });

                    pengurusElemen += `</tbody>
                        </table>
                    </div></div>`;

                    var anggotaElemen = `
                    <div class="mt30">
					<div class="head-module-small mb15 cflex"><h1>Daftar Anggota</h1></div>
                    <div class="table-responsive">
                        <table class="table table-bordered table-default" id="table-anggota" style="width:100%;">
                            <thead>
                                <tr>
                                    <th class="th1 to-center">No</th>
                                    <th class="th2">No. Anggota</th>
                                    <th class="th3">Nama</th>
                                    <th class="th4">Alamat</th>
                                    <th class="th5">Jenis Kelamin</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
					</div>
                `;

                    $('#kelompok-wrapper').html(detailElemen + pengurusElemen + anggotaElemen);

                    anggotaTable();
                },
                error: function(xhr) {
                    console.error('AJAX Error:', xhr.responseText);
                    Swal.fire('Error', 'Terjadi kesalahan saat memuat data.', 'error');
                }
            });


            const anggotaTable = () => {
                $('#table-anggota').DataTable({
                    processing: true,
                    serverSide: true,
                    autoWidth: false,
                    ordering: true,
                    ajax: {
                        url: `{{ route('api.kelompok.anggota', ['slug' => $slug]) }}`,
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
                        },
                        {
                            targets: [0, 4],
                            className: 'text-center'
                        },
                        {
                            targets: [0],
                            orderable: false
                        }
                    ],
                    columns: [{
                            data: null,
                            searchable: false,
                            orderable: false
                        },
                        {
                            data: 'no_anggota',
                            name: 'no_anggota',
                            render: (data, type, row) => row.attributes.no_anggota
                        },
                        {
                            data: 'nama',
                            name: 'nama',
                            className: 'text-wrap',
                            render: (data, type, row) => row.attributes.anggota.nama
                        },
                        {
                            data: 'alamat',
                            name: 'alamat',
                            render: (data, type, row) => row.attributes.alamat_lengkap
                        },
                        {
                            data: 'jenis_kelamin',
                            name: 'jenis_kelamin',
                            render: (data, type, row) => row.attributes.sex
                        },
                    ],
                    order: [
                        [2, 'desc']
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