@extends('theme::layouts.right-sidebar')

@section('content')
<div class="pagestyle">
	<div class="header trans-h">
		<div class="headerbg trans-h">
			<div class="headerbg-image trans-h" style="background-image: url('{{ base_url(theme_path() . '/assets/images/head/artikel.webp') }}');"></div>
		</div>
		@include('theme::partials.header')
	</div>
	<div class="pagehead">
		@include('theme::support.pagegraph')
		<div class="pagehead-title cflex">
			<img class="trans-def" src="{{ base_url(theme_path() . '/assets/images/icon/arsip.webp') }}" loading="lazy">
			<h1 class="animation-title">Arsip Berita & Artikel</h1>
		</div>
	</div>
	<div class="pagedata mt30">
		<div class="main-container">
			<div class="table-responsive">
				<table id="arsip-artikel" class="table table-bordered table-arsip">
					<thead>
					<tr>
						<th class="td-no to-center">No.</th>
						<th class="to-center">Tanggal</th>
						<th class="td-content to-left text-nowrap">Berita & Artikel</th>
						<th class="td-admin to-center">Admin</th>
						<th class="td-view to-center">Dibaca</th>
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
        document.addEventListener("DOMContentLoaded", function(event) {
            var arsip = $('#arsip-artikel').DataTable({
                processing: true,
                serverSide: true,
                autoWidth: false,
                ordering: true,
                ajax: {
                    url: `{{ ci_route('internal_api.arsip') }}`,
                    method: 'get',
                    data: function(row) {
                        return {
                            "page[size]": row.length,
                            "page[number]": (row.start / row.length) + 1,
                            "filter[search]": row.search.value,
                            "sort": (row.order[0]?.dir === "asc" ? "" : "-") + row.columns[row.order[0]?.column]
                                ?.name,
                        };
                    },
                    dataSrc: function(json) {
                        json.recordsTotal = json.meta.pagination.total
                        json.recordsFiltered = json.meta.pagination.total

                        return json.data
                    },
                },
                columnDefs: [{
                    targets: '_all',
                    className: 'text-nowrap',
                }, ],
                columns: [{
                        data: null,
                        orderable: false
                    },
                    {
                        data: "attributes.tgl_upload_local",
                        name: "tgl_upload"
                    },
                    {
                        data: function(data) {
                            return `<a class="to-left usewrap" href="${data.attributes.url_slug}">
                                    <div class="to-left" style="text-align:left!important;font-weight:bold;">${data.attributes.judul}</div>
                                </a>`
                        },
                        name: "judul",
                        orderable: false
                    },
                    {
                        data: "attributes.author.nama",
                        name: "id_user",
                        defaultContent: '',
                        searchable: false,
                        orderable: false
                    },
                    {
                        data: "attributes.hit",
                        name: "hit",
                        searchable: false,
                    },
                ],
                order: [
                    [1, 'desc']
                ]
            })

            arsip.on('draw.dt', function() {
                var PageInfo = $('#arsip-artikel').DataTable().page.info();
                arsip.column(0, {
                    page: 'current'
                }).nodes().each(function(cell, i) {
                    cell.innerHTML = i + 1 + PageInfo.start;
                });
            });
        });
    </script>
@endpush