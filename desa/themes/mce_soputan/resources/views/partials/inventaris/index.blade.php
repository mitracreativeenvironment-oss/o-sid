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
			<img class="trans-def" src="{{ base_url(theme_path() . '/assets/images/icon/inventaris.webp') }}" loading="lazy">
			<h1 class="animation-title">Inventaris</h1>
		</div>
	</div>
	<div class="pagedata mt30">
		<div class="main-container">
			<div class="table-responsive content">
				<table class="table table-bordered table-inventaris" id="inventaris" style="width:100%;">
								<thead>
									<tr>
										<th class="to-center" rowspan="3" style="vertical-align: middle;">No</th>
										<th class="to-center" rowspan="3" style="vertical-align: middle;">Jenis Barang</th>
										<th class="to-center" rowspan="3" style="vertical-align: middle;">Keterangan</th>
										<th class="to-center" colspan="5" style="vertical-align: middle;border-bottom:none;border-right:none;">Asal barang</th>
										<th class="to-center" rowspan="3" style="vertical-align: middle;border-left:1px solid;">Aksi</th>
									</tr>
									<tr>
										<th class="to-center" rowspan="2" style="vertical-align: middle;">Dibeli Sendiri</th>
										<th class="to-center" style="border-bottom:none;" colspan="3">Bantuan</th>
										<th class="to-center" style="vertical-align: middle;" rowspan="2">Sumbangan</th>
									</tr>
									<tr>
										<th class="to-center">Pemerintah</th>
										<th class="to-center">Provinsi</th>
										<th class="to-center" style="border-right:1px solid;">Kabupaten</th>
									</tr>
								</thead>
								<tbody id="inventaris-tbody">
									
								</tbody>
								<tfoot id="inventaris-tfoot">
									<tr>
										<th colspan="3" class="to-center" style="border-bottom:none;">Total</th>
										<th class="pribadi to-center" style="border-bottom:none;"></th>
										<th class="pemerintah to-center" style="border-bottom:none;"></th>
										<th class="provinsi to-center" style="border-bottom:none;"></th>
										<th class="kabupaten to-center" style="border-bottom:none;"></th>
										<th class="sumbangan to-center" style="border-bottom:none;"></th>
										<th class="to-center" style="border-bottom:none;"></th>
									</tr>
								</tfoot>
				</table>
			</div>
		</div>	
	</div>
</div>
@endsection

@push('scripts')
    <script type="text/javascript">
        document.addEventListener("DOMContentLoaded", function(event) {
            const _url = `{{ ci_route('internal_api.inventaris') }}`
            const _tbody = document.getElementById('inventaris-tbody')
            const _tfoot = document.getElementById('inventaris-tfoot')
            $.ajax({
                url: _url,
                type: 'GET',
                beforeSend: () => _tbody.innerHTML = `@include('theme::commons.loading')`,
                success: (response) => {
                    let _trString = []
                    let _total = {
                        'pribadi': 0,
                        'pemerintah': 0,
                        'provinsi': 0,
                        'kabupaten': 0,
                        'sumbangan': 0
                    }

                    response.data[0].attributes.forEach((element, key) => {
                        _trString.push(`<tr>
                        <td class="to-center">${key + 1}</td>
                        <td class="to-left">${element.jenis}</td>
                        <td class="to-left">${element.ket}</td>
                        <td class="to-center">${element.pribadi}</td>
                        <td class="to-center">${element.pemerintah}</td>
                        <td class="to-center">${element.provinsi}</td>
                        <td class="to-center">${element.kabupaten}</td>
                        <td class="to-center">${element.sumbangan}</td>
                        <td class="to-center">
                            <div class="btn-group" role="group" aria-label="...">
                                <a href="${element.url}" title="Lihat Data" type="button" class="btn custombtn btn-small bggradient cflex"><i class="fa fa-eye" style="color:#fff!important;"></i></a>
                            </div>
                        </td>
                    </tr>`)
                        for (let i in _total) {
                            _total[i] += element[i]
                        }
                    });
                    for (let i in _total) {
                        _tfoot.querySelector(`th.${i}`).innerHTML = _total[i]
                    }
                    _tbody.innerHTML = _trString.join('')

                    setTimeout(() => {
                        $('#inventaris').DataTable({
                            columnDefs: [{
                                targets: [0, 8],
                                orderable: false
                            }],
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
                    }, 1000);
                },
                dataType: 'json'
            })
        });
    </script>
@endpush
