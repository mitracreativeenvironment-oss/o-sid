@extends('theme::layouts.right-sidebar')
@include('core::admin.layouts.components.asset_numeral')

@section('content')
<div class="pagestyle numeralstyle">
	<div class="header trans-h">
		<div class="headerbg trans-h">
			<div class="headerbg-image trans-h" style="background-image: url('{{ base_url(theme_path() . '/assets/images/head/artikel.webp') }}');"></div>
		</div>
		@include('theme::partials.header')
	</div>
	<div class="pagehead headsmall">
		@include('theme::support.pagegraph')
		<div class="pagehead-title cflex">
			<img class="trans-def" src="{{ base_url(theme_path() . '/assets/images/icon/inventaris.webp') }}" loading="lazy">
			<h2 class="animation-title">Inventaris</h2>
		</div>
	</div>
	<div class="pagedata mt30">
		<div class="main-container">
			<div class="headcontent mb20">
				<h1>Data {{ $judul }}</h1>
			</div>
			<div class="table-responsive content">
                    <table id="inventaris" class="table table-bordered dataTable table-inventaris" style="width:100%;">
                        <thead>
                            <tr>
                                <th class="th1 to-center">No</th>
                                <th class="th2 to-left">Nama Barang</th>
                                <th class="th3 to-left">Kode Barang / Nomor Registrasi</th>
                                <th class="th4 to-center">Luas (M<sup>2</sup>)</th>
                                <th class="th5 to-center">Tahun Pengadaan</th>
                                <th class="th1 to-center">Letak/Alamat</th>
                                <th class="th2 to-center">Nomor Sertifikat</th>
                                <th class="th3 to-center">Asal Usul</th>
                                <th class="th4 to-center">Harga (Rp)</th>
                            </tr>
                        </thead>
                        <tbody id="inventaris-tbody">

                        </tbody>
                        <tfoot id="inventaris-tfoot">
                            <tr>
                                <th colspan="8" class="to-right" style="border-bottom:none!important;">Total:</th>
                                <th class="total to-right" style="border-bottom:none!important;"></th>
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
                const _url = `{{ ci_route('internal_api.inventaris-tanah') }}`
                const _tbody = document.getElementById('inventaris-tbody')
                const _tfoot = document.getElementById('inventaris-tfoot')
                $.ajax({
                    url: _url,
                    type: 'GET',
                    beforeSend: () => _tbody.innerHTML = `@include('theme::commons.loading')`,
                    success: (response) => {
                        let _trString = []
                        let _total = 0
                        if (response.data.length) {
                            response.data.forEach((element, key) => {
                                _trString.push(`<tr>
                            <td>${key + 1}</td>
                            <td>${element.attributes.nama_barang}</td>
                            <td>${element.attributes.kode_barang}<br>${element.attributes.register}</td>
                            <td>${element.attributes.luas}</td>
                            <td>${element.attributes.tahun_pengadaan}</td>
                            <td>${element.attributes.letak}</td>
                            <td>${element.attributes.no_sertifikat}</td>
                            <td>${element.attributes.asal}</td>
                            <td>${element.attributes.harga_format}</td>
                        </tr>`)
                                _total += element.attributes.harga
                            });
                            _tfoot.querySelector(`th.total`).innerHTML = numeral(_total).format()
                            _tbody.innerHTML = _trString.join('')
                        } else {
                            _tfoot.remove()
                            _tbody.innerHTML = ''
                        }
                        setTimeout(() => {
                            $('#inventaris').DataTable({
                                columnDefs: [{
                                    targets: [0],
                                    orderable: false
                                }],
                                order: [
                                    [1, 'asc']
                                ]
                            });
                        }, 1000);
                    },
                    dataType: 'json'
                })
            });
        </script>
    @endpush
