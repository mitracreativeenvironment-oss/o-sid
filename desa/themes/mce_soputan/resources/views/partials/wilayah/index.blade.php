@extends('theme::layouts.right-sidebar')

@section('content')
<div class="pagestyle gallerystyle">
	<div class="header trans-h">
		<div class="headerbg trans-h">
			<div class="headerbg-image trans-h" style="background-image: url('{{ base_url(theme_path() . '/assets/images/head/wilayah.webp') }}');"></div>
		</div>
		@include('theme::partials.header')
	</div>
	<div class="pagehead">
		@include('theme::support.pagegraph')
		<div class="pagehead-title cflex">
			<img class="trans-def" src="{{ base_url(theme_path() . '/assets/images/icon/peta.webp') }}" loading="lazy">
			<h1 class="animation-title">Data Wilayah</h1>
		</div>
	</div>
	<div class="pagedata mt30">
	<div id="printing">
		<div class="printonly">
			@include('theme::support.print_header')
		</div>
		<div class="main-container">
			<div class="cflex no-print mb20">
				<a href="javascript:printDiv('printing');" title='Cetak'>
				<div class="btn custombtn btn-medium bggradient cflex">
				<svg viewBox="0 0 24 24"><path d="M18,3H6V7H18M19,12A1,1 0 0,1 18,11A1,1 0 0,1 19,10A1,1 0 0,1 20,11A1,1 0 0,1 19,12M16,19H8V14H16M19,8H5A3,3 0 0,0 2,11V17H6V21H18V17H22V11A3,3 0 0,0 19,8Z" /></svg><p style="margin-left:3px;">Cetak Data</p>
				</div>
				</a>
			</div>
			<div class="table-responsive">
				<table class="table table-bordered table-inventaris" id="tabelData" style="width:100%;">
					<thead>
						<tr>
							<th class="td-no th1 to-center">No</th>
							<th colspan="8" class="th2">Wilayah / Ketua</th>
							<th class="th3 to-center">KK</th>
							<th class="th4 to-center">L+P</th>
							<th class="th5 to-center">L</th>
							<th class="th1 to-center">P</th>
						</tr>
					</thead>
					<tbody></tbody>
				</table>
			</div>
			<div class="mt30"><div class="no-print">@include('theme::partials.statistik.nav')</div></div>
		</div>	
	</div>
	</div>
</div>
@include('theme::support.print')
@endsection

@push('scripts')
    <script type="text/javascript">
        $(document).ready(function() {
            var tabelData = $('#tabelData');
            var wilayahHTML = '';

            function loadWilayah() {

                var routeWilayah = '{{ route('api.wilayah.administratif') }}';

                $.get(routeWilayah, function(response) {

                    var wilayah = response.data;

                    tabelData.find('tbody').empty();
                    tabelData.find('tfoot').empty();

                    if (!wilayah.length) {
                        tabelData.find('tbody').append('<tr><td colspan="13" class="text-center">Tidak ada data wilayah yang tersedia</td></tr>');
                        return;
                    }

                    loadDusun(wilayah);
                });
            }

            // Tingkat 1 : Dusun
            function loadDusun(data) {
                let no = 1;
                let totalKK = 0;
                let totalPriaWanita = 0;
                let totalPria = 0;
                let totalWanita = 0;

                data.forEach(function(item, index) {
                    var row = `<tr class="tr-color">
                    <td class="to-center">${no}</td>
                    <td colspan="8">${item.attributes.sebutan_dusun + ' ' + item.attributes.dusun + item.attributes.kepala_nama}</td>
                    <td class="to-center">${item.attributes.keluarga_aktif_count}</td>
                    <td class="to-center">${item.attributes.penduduk_pria_wanita_count}</td>
                    <td class="to-center">${item.attributes.penduduk_pria_count}</td>
                    <td class="to-center">${item.attributes.penduduk_wanita_count}</td>
                </tr>`;

                    wilayahHTML += row;
                    totalKK += item.attributes.keluarga_aktif_count;
                    totalPriaWanita += item.attributes.penduduk_pria_wanita_count;
                    totalPria += item.attributes.penduduk_pria_count;
                    totalWanita += item.attributes.penduduk_wanita_count;
                    no++;

                    loadRW(item.attributes.rws);
                });

                tabelData.find('tbody').append(wilayahHTML);

                let totalPW = totalPria + totalWanita;
                var tfoot = `<tr class="tr-total">
                <td class="to-center" colspan="9">TOTAL</td>
                <td class="to-center">${totalKK}</td>
                <td class="to-center">${totalPW}</td>
                <td class="to-center">${totalPria}</td>
                <td class="to-center">${totalWanita}</td>
            </tr>`;

                tabelData.find('tbody').after(tfoot);
            }

            // Tingkat 2 : RW
            function loadRW(data) {
                let no = 1;

                data.forEach(function(item) {
                    if (item.rw !== '-') {
                        let row = `
                        <tr>
                            <td></td>
                            <td class="to-center">${no}</td>
                            <td colspan="7">${item.sebutan_rw + ' ' + item.rw + item.kepala_nama}</td>
                            <td class="to-center">${item.keluarga_aktif_count}</td>
                            <td class="to-center">${item.penduduk_pria_wanita_count}</td>
                            <td class="to-center">${item.penduduk_pria_count}</td>
                            <td class="to-center">${item.penduduk_wanita_count}</td>
                        </tr>`;

                        wilayahHTML += row;
                        no++;
                    }

                    loadRT(item.rw, item.rts);
                });
            }

            // Tingkat 3 : RT
            function loadRT(rw, data) {
                let no = 1;

                data.forEach(function(item) {
                    if (rw == item.rw && item.rt !== '-') {
                        let row = `
                        <tr>
                            <td></td>
                            <td></td>
                            <td class="to-center">${no}</td>
                            <td colspan="6">${item.sebutan_rt + ' ' + item.rt + item.kepala_nama}</td>
                            <td class="to-center">${item.keluarga_aktif_count}</td>
                            <td class="to-center">${item.penduduk_pria_wanita_count}</td>
                            <td class="to-center">${item.penduduk_pria_count}</td>
                            <td class="to-center">${item.penduduk_wanita_count}</td>
                        </tr>`;

                        wilayahHTML += row;
                        no++;
                    }
                });
            }

            loadWilayah();
        });
    </script>
@endpush