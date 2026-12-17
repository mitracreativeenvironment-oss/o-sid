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
			<h1 class="animation-title">Pembangunan</h1>
		</div>
	</div>
	<div class="pagedata mt10">
		<div class="main-container">
			<div id="pembangunan-list"></div>
			<div class="relhid cflex mt20" style="width:100%;">@include('theme::commons.pagination')</div>
		</div>	
	</div>
</div>
@endsection

@push('scripts')
    <script type="text/javascript">
        $(document).ready(function() {
            function loadPembangunan(params = {}) {
                const pageSize = {{ theme_config('jumlah_pembangunan_perhalaman') }};
                var apiPembangunan = `{{ route('api.pembangunan') }}?page[size]=${pageSize}`;

                $('#pagination-container').hide();

                $.get(apiPembangunan, params, function(data) {
                    var pembangunan = data.data;
                    var pembangunanList = $('#pembangunan-list');

                    pembangunanList.empty();

                    if (!pembangunan.length) {
                        pembangunanList.html('<p>Tidak ada pembangunan yang tersedia</p>');
                        return;
                    }

                    pembangunan.forEach(function(item) {
                        var url = SITE_URL + 'pembangunan/' + item.attributes.slug;
                        var fotoHTML = `<img src="${item.attributes.foto}" alt="Foto Pembangunan" />`

                        var buttonMap = '';
                        if (item.attributes.lat && item.attributes.lng) {
                            buttonMap = `<button type="button" class="btn btn-secondary text-xs text-center rounded-0" data-bs-toggle="modal"
                            data-bs-target="#modalLokasi" data-bs-remote="false" title="Lokasi Pembangunan" data-lat="${item.attributes.lat}"
                            data-lng="${item.attributes.lng}" data-title="Lokasi Pembangunan"><i class="fas fa-map-marker-alt mr-2"></i>
                            Lokasi</button>`;
                        }

                        var pembangunanHTML = `
							<div class="cbp-section">	
							<div class="cbp-so cbp-so-top">
							<div class="pemb-row brd-radius7 mt20">
							<div class="pemb-row-inner brd-radius7">
							<div class="gridcolumn">
								<div class="pemb-image">
									<a href="${url}">
									<div class="image-headline imagefull">${fotoHTML}</div>
									</a>
								</div>
								<div class="pemb-title displaygrid">
									@include('theme::support.graph2')
									<div class="aligntop">
									<a href="${url}">
									<div class="headcontent mb15">
										<h1>${item.attributes.judul}</h1>
									</div>
									</a>	
									<table class="table-blank" style="width:auto;">
											<tr>
												<td>Lokasi</td><td style="width:15px;text-align:center;">:</td><td>${item.attributes.lokasi}</td>
											</tr>
											<tr>
												<td>Tahun Anggaran</td><td style="width:15px;text-align:center;">:</td><td>${item.attributes.tahun_anggaran}</td>
											</tr>
											<tr>
												<td>Sumber Anggaran</td><td style="width:15px;text-align:center;">:</td><td>${item.attributes.sumber_dana}</td>
											</tr>
										</table>
									</div>
									<div class="alignbottom rflex">
										<a href="${url}" class="btn custombtn btn-medium bggradient cflex"><p>Selengkapnya</p></a>
									</div>
								</div>
							</div>
						</div>
						</div>
						</div>
						</div>
                    `;

                        pembangunanList.append(pembangunanHTML);
                    });

                    initPagination(data);
                });
            }

            $('.pagination').on('click', '.btn-page', function() {
                var params = {};
                var page = $(this).data('page');

                params['page[number]'] = page;

                loadPembangunan(params);
            });

            loadPembangunan();

            $('#modalLokasi').on('shown.bs.modal', function(event) {
                const link = $(event.relatedTarget);
                const modal = $(this);

                modal.find('.modal-title').text(link.data('title'));
                modal.find('.modal-body').html("<div id='map' style='width: 100%; height:350px'></div>");

                const posisi = [link.data('lat'), link.data('lng')];
                const zoom = link.data('zoom') || 10;
                const popupContent = link.closest('.this-product').find('.detail').html();

                const mapOptions = {
                    maxZoom: setting.max_zoom_peta,
                    minZoom: setting.min_zoom_peta
                };

                $('#lat').val(posisi[0]);
                $('#lng').val(posisi[1]);

                if (window.pelapak) {
                    window.pelapak.remove();
                }

                window.pelapak = L.map('map', mapOptions).setView(posisi, zoom);
                getBaseLayers(window.pelapak, setting.mapbox_key, setting.jenis_peta);

                const markerIcon = L.icon({
                    iconUrl: setting.icon_pembangunan_peta
                });

                L.marker(posisi, {
                    icon: markerIcon
                }).addTo(window.pelapak).bindPopup(`
                <div class="card">
                    <div class="text-xs">
                        <div class="py-1 space-y-1/2 text-sm flex flex-col">
                            ${popupContent}
                        </div>
                    </div>
                </div>
            `);

                L.control.scale().addTo(window.pelapak);

                window.pelapak.invalidateSize();
            });
        });
    </script>
@endpush
