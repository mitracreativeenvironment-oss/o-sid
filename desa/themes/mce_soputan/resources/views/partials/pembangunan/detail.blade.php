@extends('theme::layouts.full-content')
@include('theme::commons.asset_peta')

@section('content')
<div class="pagestyle pembstyle">
	<div class="header trans-h">
		<div class="headerbg trans-h">
			<div class="headerbg-image trans-h" style="background-image: url('{{ base_url(theme_path() . '/assets/images/head/pembangunan.webp') }}');"></div>
		</div>
		@include('theme::partials.header')
	</div>
	<div class="pagehead">
		@include('theme::support.pagegraph')
		<div class="pagehead-title cflex">
			<img class="trans-def" src="{{ base_url(theme_path() . '/assets/images/icon/pembangunan.webp') }}" loading="lazy">
			<h1 class="animation-title">Data Pembangunan</h1>
		</div>
	</div>
	<div class="pagedata mt10">
	<div id="printing">
		<div class="printonly">
			@include('theme::support.print_header')
		</div>
		<div class="main-container">
			<div id="detail-pembangunan"></div>
			<div class="share cflex mt20 mobile-flex no-print" style="width:100%;">
				@include('theme::commons.share', [
					'link' => site_url('pembangunan/' . $pembangunan->slug),
					'judul' => $pembangunan->judul
				])
			</div>
		</div>	
	</div>
	</div>
</div>
@include('theme::support.print')
@endsection

@push('scripts')
    <script type="text/javascript">
        $(document).ready(function() {
            var slug = '{{ $slug }}';
            var notFound = '{{ asset('images/404-image-not-found.jpg') }}';

            function loadPembangunan() {
                const apiPembangunan = '{{ route('api.pembangunan') }}';
                const params = {
                    'filter[slug]': slug
                };

                $.get(apiPembangunan, params, function(response) {
                    var detailPembangunan = $('#detail-pembangunan');

                    detailPembangunan.empty();

                    if (response.data.length !== 1) {
                        detailPembangunan.html('<p class="text-center">Tidak ada produk yang ditemukan.</p>');
                        return;
                    }

                    const pembangunan = response.data[0].attributes;
                    const dokumentasi = pembangunan.pembangunan_dokumentasi;

                    $('.judul-pembangunan').text('Detail Pembangunan ' + pembangunan.judul);

                    var pembangunanHTML = '';
                    var anggaran = formatRupiah(pembangunan.anggaran, 'Rp ');

                    // Detail Pembangunan
                    pembangunanHTML += `
					<div class="head-pemb">
						<div class="gridcolumn">
							<div class="pembdetail-title cflex">
								<div class="pembyear to-center cflex no-print">
									${pembangunan.tahun_anggaran}
								</div>
								<div class="headcontent">
								<h1>${pembangunan.judul}</h1>	
								</div>
							</div>
							<div class="pembdetail-image">
								<div class="image-gallery imagefull"><img src="${pembangunan.foto ?? notFound}" alt="${pembangunan.slug}"/></div>
								<div class="no-print">@include('theme::support.graph2')</div>
								<a href="${pembangunan.foto ?? notFound}" data-fancybox="images">
								<div class="imagepemb-zoom cflex no-print">
								<svg viewBox="0 0 24 24"><path d="M5,5H10V7H7V10H5V5M14,5H19V10H17V7H14V5M17,14H19V19H14V17H17V14M10,17V19H5V14H7V17H10Z" /></svg>
								</div>
								</a>
							</div>
						</div>
					</div>

					<div class="gridcolumn mlr-min10">
						<div class="col-pemb brd-radius7">
						<div class="col-pemb-pd">
						<div class="head-module-small mb10"><h1>Detail Pembangunan</h1></div>
                        <table class="table-pembangunan" style="width:100%;">
							<tr>
                                <td>Nama Kegiatan</td>
								<td style="width:15px;text-align:center;">:</td>
                                <td>${pembangunan.judul}</td>
							</tr>
							<tr>
                                <td>Alamat</td>
								<td style="width:15px;text-align:center;">:</td>
                                <td>${pembangunan.alamat}</td>
							</tr>
							<tr>
                                <td>Sumber Dana</td>
								<td style="width:15px;text-align:center;">:</td>
                                <td>${pembangunan.sumber_dana}</td>
							</tr>
                            <tr>
                                <td>Anggaran</td>
								<td style="width:15px;text-align:center;">:</td>
                                <td>${anggaran}</td>
							</tr>
                            <tr>
                                <td>Volume</td>
								<td style="width:15px;text-align:center;">:</td>
                                <td>${pembangunan.volume}</td>
							</tr>
                            <tr>
                                <td>Pelaksana</td>
								<td style="width:15px;text-align:center;">:</td>
                                <td>${pembangunan.pelaksana_kegiatan}</td>
							</tr>
                            <tr>
                                <td>Tahun</td>
								<td style="width:15px;text-align:center;">:</td>
                                <td>${pembangunan.tahun_anggaran}</td>
							</tr>
							<tr>
                                <td>Keterangan</td>
								<td style="width:15px;text-align:center;">:</td>
                                <td>${pembangunan.keterangan}</td>
							</tr>
						</table>
						</div>
						</div>
					
                `;

                    // Dokumentasi Pembangunan
                    var gambarDokumentasi = '';

                    if (dokumentasi && dokumentasi.length > 0) {
                        dokumentasi.forEach((dok) => {
                            gambarDokumentasi += `
                            <div class="coldoc to-center">
								<a href="${dok.gambar ?? notFound}" data-fancybox="images">
                                <div class="img-wide image-cover brd-radius7">
									<img src="${dok.gambar ?? notFound}" alt="Foto Pembangunan ${dok.persentase}" />
								</div>
								</a>	
                                <p>Foto Pembangunan ${dok.persentase}</p>
                            </div>`;
                        });
                    } else {
                        gambarDokumentasi += `
                        <div class="no-doc to-center">
                            Belum ada dokumentasi pembangunan yang tersedia.
                        </div>`;
                    }

                    pembangunanHTML += `
					
					<div class="col-pemb brd-radius7">
					<div class="col-pemb-pd">
						<div class="documentation">
						<div class="head-module-small"><h1>Progres Pembangunan</h1></div>
						<div class="gridcolumn mlr-min5">
							${gambarDokumentasi}
						</div>
						</div>
					</div>
					</div>
					</div>
					`;

                    pembangunanHTML += `
					<div class="pemb-location mt20 brd-radius7 bgcgrey1 no-print">
						<div class="cflex">
						<div class="head-module-small mb10"><h1>Lokasi</h1></div>
						</div>
						<div class="map-pemb brd-radius7" id="map-pembangunan"></div>
					</div>
					`;

                    detailPembangunan.append(pembangunanHTML);

                    loadMap(pembangunan);
                });
            }

            function loadMap(pembangunan) {
                if (pembangunan.lat && pembangunan.lng) {

                    // Tentukan posisi dan zoom default
                    let lat = pembangunan.lat || config.lat;
                    let lng = pembangunan.lng || config.lng;
                    let posisi = [lat, lng];
                    let zoom = setting.default_zoom || 15;

                    // Tambahkan ikon ke peta
                    let logo = L.icon({
                        iconUrl: setting.icon_pembangunan_peta,
                        iconSize: [30, 40], // Ukuran ikon
                        iconAnchor: [15, 40] // Posisi anchor
                    });

                    // Konfigurasi opsi peta
                    let options = {
                        maxZoom: setting.max_zoom_peta || 18,
                        minZoom: setting.min_zoom_peta || 5,
                        attributionControl: true
                    };

                    // Inisialisasi peta
                    let map = L.map('map-pembangunan', options).setView(posisi, zoom);

                    // Tambahkan layer dasar ke peta
                    getBaseLayers(map, setting.mapbox_key, setting.jenis_peta);

                    // Tambahkan marker ke peta
                    L.marker(posisi, {
                        icon: logo
                    }).addTo(map);
                }
            }

            loadPembangunan();
        });
    </script>
@endpush
