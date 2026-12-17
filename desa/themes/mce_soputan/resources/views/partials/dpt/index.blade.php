@extends('theme::layouts.right-sidebar')
@include('core::admin.layouts.components.asset_numeral')

@section('content')
<div class="pagestyle numeralstyle">
	<div class="header trans-h">
		<div class="headerbg trans-h">
			<div class="headerbg-image trans-h" style="background-image: url('{{ base_url(theme_path() . '/assets/images/head/dpt.webp') }}');"></div>
		</div>
		@include('theme::partials.header')
	</div>
	<div class="pagehead headsmall">
		@include('theme::support.pagegraph')
		<div class="pagehead-title cflex">
			<img class="trans-def" src="{{ base_url(theme_path() . '/assets/images/icon/dpt.webp') }}" loading="lazy">
			<h2 class="animation-title">Data DPT</h2>
		</div>
	</div>
	<div class="pagedata mt30">
	<div id="printing">
		<div class="printonly">
			@include('theme::support.print_header')
		</div>
		<div class="main-container">
			<div class="headcontent mb20">
				<h1>Daftar Pemilih Tetap</h1>
				<h3>Per Tanggal {{ $tanggal_pemilihan }}</h3>
			</div>
			<div class="cflex no-print mt15 mb20">
				<a href="javascript:printDiv('printing');" title='Cetak'>
				<div class="btn custombtn btn-medium bggradient cflex">
				<svg viewBox="0 0 24 24"><path d="M18,3H6V7H18M19,12A1,1 0 0,1 18,11A1,1 0 0,1 19,10A1,1 0 0,1 20,11A1,1 0 0,1 19,12M16,19H8V14H16M19,8H5A3,3 0 0,0 2,11V17H6V21H18V17H22V11A3,3 0 0,0 19,8Z" /></svg><p style="margin-left:3px;">Cetak Data</p>
				</div>
				</a>
			</div>
			<div class="table-responsive">
				<table class="table table-bordered table-default" id="tabelData" style="width:100%;">
					<thead>
						<tr>
							<th class="td-no th1 to-center">No</th>
							<th class="th2 to-center">{{ ucwords(setting('sebutan_dusun')) }}</th>
							<th class="th3 to-center">RW</th>
							<th class="th4 to-center">Jiwa</th>
							<th class="th5 to-center">L</th>
							<th class="th1 to-center">P</th>
						</tr>
					</thead>
					<tbody id="dpt-tbody">
					</tbody>
					<tfoot id="dpt-tfoot">
						<tr class="tr-total">
							<td colspan="3" class="to-center">TOTAL</td>
							<td class="total to-center"></td>
							<td class="total_lk to-center"></td>
							<td class="total_pr to-center"></td>
						</tr>
					</tfoot>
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
        document.addEventListener("DOMContentLoaded", function(event) {
            const _url = `{{ ci_route('internal_api.dpt') }}?tgl_pemilihan={{ $tanggal_pemilihan }}`
            const _tbody = document.getElementById('dpt-tbody')
            const _tfoot = document.getElementById('dpt-tfoot')
            $.ajax({
                url: _url,
                type: 'GET',
                beforeSend: () => _tbody.innerHTML = `@include('theme::commons.loading')`,
                success: (response) => {
                    let _trString = []
                    let _total = {
                        'laki': 0,
                        'perempuan': 0
                    }
                    if (response.data.length) {
                        const groupedData = groupingData(response.data)
                        groupedData.forEach((element, key) => {
                            _trString.push(`<tr>
                            <td class="to-center">${key + 1}</td>
                            <td>${element.dusun}</td>
                            <td class="to-center">${element.rw}</td>
                            <td class="to-center">${element.totalLaki + element.totalPerempuan}</td>
                            <td class="to-center">${element.totalLaki}</td>
                            <td class="to-center">${element.totalPerempuan}</td>
                        </tr>`)
                            _total['laki'] += element.totalLaki
                            _total['perempuan'] += element.totalPerempuan
                        });
                        _tfoot.querySelector(`td.total`).innerHTML = numeral(_total['laki'] + _total['perempuan']).format('0,0')
                        _tfoot.querySelector(`td.total_lk`).innerHTML = numeral(_total['laki']).format('0,0')
                        _tfoot.querySelector(`td.total_pr`).innerHTML = numeral(_total['perempuan']).format('0,0')
                        _tbody.innerHTML = _trString.join('')
                    } else {
                        _tfoot.remove()
                        _tbody.innerHTML = '<tr><td colspan="6">Daftar masih kosong</td></tr>'
                    }
                },
                dataType: 'json'
            })

            // Mengelompokkan data
            const groupingData = function(inputData) {
                let groupedData = []
                inputData.forEach(item => {
                    const dusun = item.attributes.dusun;
                    const rw = item.attributes.rw;
                    const sex = item.attributes.sex;
                    const total = item.attributes.total;

                    // Membuat key unik berdasarkan dusun dan rw
                    const key = `${dusun}-${rw}`;

                    // Jika key belum ada, inisialisasi
                    if (!groupedData[key]) {
                        groupedData[key] = {
                            dusun: dusun,
                            rw: rw,
                            totalLaki: 0,
                            totalPerempuan: 0
                        };
                    }

                    // Menjumlahkan total berdasarkan sex
                    if (sex === 1) {
                        groupedData[key].totalLaki += total;
                    } else if (sex === 2) {
                        groupedData[key].totalPerempuan += total;
                    }
                });

                // Mengubah objek menjadi array untuk hasil akhir
                return Object.values(groupedData);
            }


        });
    </script>
@endpush