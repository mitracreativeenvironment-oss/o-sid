@extends('theme::layouts.full-content')
@include('theme::commons.asset_peta')

@section('content')
<div class="pagestyle lapakstyle">
	<div class="header trans-h">
		<div class="headerbg trans-h">
			<div class="headerbg-image trans-h" style="background-image: url('{{ base_url(theme_path() . '/assets/images/head/lapak.webp') }}');"></div>
		</div>
		@include('theme::partials.header')
	</div>
	<div class="pagehead">
		@include('theme::support.pagegraph')
		<div class="pagehead-title cflex">
			<img class="trans-def" src="{{ base_url(theme_path() . '/assets/images/icon/lapak.webp') }}" loading="lazy">
			<h1 class="animation-title">Lapak {{ ucwords(setting('sebutan_desa')) }}</h1>
		</div>
	</div>
	<div class="pagedata mt10">
		<div class="main-container">
			<div class="container-sticky">
				<div class="stickyside-left2 no-print">
					<div class="stickyside-top">
						<div class="left-head to-center mt20 brd-radius7">
							<div class="relhid left-head-inner to-center">
							<img class="trans-def" src="{{ base_url(theme_path() . '/assets/images/vec-lapak.webp') }}" loading="lazy">
							<p>Filter Produk berdasarkan kategori yang tersedia atau lakukan pencarian dengan kata kunci</p>
							</div>
						</div>
						<form id="form-cari">
								<div class="form-change mt15">
									<select class="form-control select2" id="id_kategori" name="id_kategori">
										<option selected value="">Semua Kategori</option>
									</select>
								</div>	
								<div class="form-change mt15">
									<input type="text" id="search" name="search" maxlength="50" class="form-control" placeholder="Cari Produk">
								</div>
								<div class="form-change mt15">
									<button type="button" id="btn-cari" class="btn custombtn btn-big bggradient btnblock cflex">Cari</button>
								</div>
								<div class="form-change mt15">
									<button type="button" id="btn-semua" class="btn custombtn btn-big bggradient btnblock cflex" style="display: none;">Tampil Semua</button>
								</div>
						</form>
					</div>
				</div>	
				<div class="stickymain2">
					<div class="relhid lapak-area">
						<div class="gridcolumn mlr-min10" id="produk-list">

						</div>
						@include('theme::commons.pagination')
					</div>
				</div>	
			</div>
		</div>	
	</div>
</div>

<div class="modal center fade" id="modalLokasi" tabindex="-1" aria-modal="true" role="dialog">
			<div class="modal-dialog">
				<div class="modal-content">
					<div class="modal-header-default bggradient lflex">
						<h1>Lokasi Penjual</h1>
						<div class="panel-close cflex" data-dismiss="modal" aria-label="Close">
							<svg viewBox="0 0 24 24"><path d="M19,6.41L17.59,5L12,10.59L6.41,5L5,6.41L10.59,12L5,17.59L6.41,19L12,13.41L17.59,19L19,17.59L13.41,12L19,6.41Z" /></svg>
						</div>
					</div>
					<div class="modal-body">
					</div>
				</div>
			</div>
		</div>
@endsection

@push('scripts')
<script type="text/javascript">
    $(document).ready(function () {
        var apiKategori = '{{ route("api.lapak.kategori") }}';
        $.get(apiKategori, function (data) {
            var kategori = data.data;
            var select = $('#id_kategori');
            kategori.forEach(function (item) {
                select.append('<option value="' + item.id + '">' + item.attributes.kategori + '</option>');
            });
        });

        function loadProduk(params = {}) {
            
            var apiProduk = '{{ route("api.lapak.produk") }}';

            $('#pagination-container').hide();

            $.get(apiProduk, params, function (data) {
                var produk = data.data;
                var produkList = $('#produk-list');

                produkList.empty();

                if (!produk.length) {
                    produkList.html('<p class="text-center">Tidak ada produk yang ditemukan.</p>');
                    return;
                }

                produk.forEach(function (item) {
                    var fotoHTML = '';
                    var fotoList = item.attributes.foto;

                    fotoList.forEach(function (fotoItem) {
                        fotoHTML += `
                                <div class="carousel-cell">
								<a href="${fotoItem}" data-fancybox="images">
								<div class="lapak-photo">
								<div class="img-wide imagefull brd-radius7">
                                    <img src="${fotoItem}" alt="Foto Produk" loading="lazy">
                                </div>
								</div>
								</a>
							</div>
                        `;
                    });

                    fotoHTML += '';

                    var hargaDiskon = formatRupiah(item.attributes.harga_diskon, 'Rp ');
                    var hargaAwal = formatRupiah(item.attributes.harga, 'Rp ');
                    var viewDiskon = (hargaAwal === hargaDiskon) ? `` : `<p><font style="color:red; text-decoration: line-through red;">${hargaAwal}</font></p>`;

                    var produkHTML = `
                    <div class="column-lapak displaygrid brd-radius7">
						<div class="aligntop">
							<div class="carousel" data-flickity='{"pageDots": false, "autoPlay": true, "cellAlign": "left", "wrapAround": true }'>${fotoHTML}</div>
							<div class="product-title">${item.attributes.nama}</div>
							<div class="price cflex">
								<h3 class="discount" style="margin-right:10px;">${hargaAwal}</h3>
								<h3>${hargaDiskon}</h3>	
							</div>
							<div class="pelapak cflex"><svg viewBox="0 0 24 24"><path d="M18 16H14V18H18V20L21 17L18 14V16M11 4C8.8 4 7 5.8 7 8S8.8 12 11 12 15 10.2 15 8 13.2 4 11 4M11 14C6.6 14 3 15.8 3 18V20H12.5C12.2 19.2 12 18.4 12 17.5C12 16.3 12.3 15.2 12.9 14.1C12.3 14.1 11.7 14 11 14" /></svg>${item.attributes.pelapak.penduduk.nama ?? 'Admin'}</div>
							<div class="lapak-desk">
							<div class="scrollbar" id="style-3"><p>${item.attributes.deskripsi}</p></div>
							</div>
						</div>
						<div class="alignbottom lapak-foot cflex">
							<a class="btn custombtn btn-small bgcyan cflex" style="margin:0 2px;" href="${item.attributes.pesan_wa}" rel="noopener noreferrer" target="_blank" title="WhatsApp">
								<i class="fa fa-whatsapp" style="margin:0 5px 0 0;"></i> <p>Beli</p>
							</a>
							<button class="btn custombtn btn-small bgpink cflex" style="margin:0 2px;" data-remote="false" data-toggle="modal" data-target="#modalLokasi" title="Lokasi" data-lat="${item.attributes.pelapak.lat}" data-lng="${item.attributes.pelapak.lng}" data-zoom="${item.attributes.pelapak.zoom}" data-title="Lokasi ${item.attributes.pelapak.penduduk.nama}">
                               <i class="fa fa fa-map-marker" style="margin:0 5px 0 0;"></i><p>Lokasi</p>
							</button>
						</div>
                    </div>
                    `;

                    produkList.append(produkHTML);
                });
				
				$('.carousel').flickity({
  // options
  cellAlign: 'left',
  contain: true
});
				
                $('.slick_slider').slick({
                    slidesToShow: 1,
                    slidesToScroll: 1,
                    arrows: true,
                    prevArrow: '<button type="button" class="slick-prev"><i class="fa fa-chevron-left"></i></button>',
                    nextArrow: '<button type="button" class="slick-next"><i class="fa fa-chevron-right"></i></button>',
                    dots: true,
                    infinite: true,
                    autoplay: true,
                    autoplaySpeed: 2000,
                    responsive: [{
                        breakpoint: 768,
                        settings: {
                            slidesToShow: 1,
                            arrows: false
                        }
                    }]
                });
                
                initPagination(data);

                $('.slick_slider').slick({
                    slidesToShow: 1,
                    slidesToScroll: 1,
                    arrows: true,
                    dots: true,
                    prevArrow: '<button type="button" class="slick-prev">Previous</button>',
                    nextArrow: '<button type="button" class="slick-next">Next</button>',
                    responsive: [
                        {
                            breakpoint: 768,
                            settings: {
                                slidesToShow: 1,
                                slidesToScroll: 1
                            }
                        }
                    ]
                });
            });
        }

        $('#btn-cari').on('click', function () {
            var params = {};
            var kategori = $('#id_kategori').val();
            var search = $('#search').val();

            if (kategori) {
                params['filter[id_produk_kategori]'] = kategori;
            }

            if (search) {
                params['filter[search]'] = search;
            }

            console.log(params);
            
            
            loadProduk(params);

            $('#btn-semua').show();
        });

        $('.pagination').on('click', '.btn-page', function() {
            var params = {};
            var page = $(this).data('page');
            var kategori = $('#id_kategori').val();
            var search = $('#search').val();

            if (kategori) {
                params['filter[id_produk_kategori]'] = kategori;
            }

            if (search) {
                params['filter[search]'] = search;
            } 

            params['page[number]'] = page;

            loadProduk(params);
        });

        $('#btn-semua').on('click', function () {
            loadProduk();
            $('#btn-semua').hide();
            $('#search').val('');
            $('#id_kategori').val('');
        });

        $('#search').keypress(function (e) {
            if (e.which == 13) {
                e.preventDefault();
                $('#btn-cari').trigger('click');
            }
        });

        loadProduk();

        $('#modalLokasi').on('shown.bs.modal', function (event) {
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
                iconUrl: setting.icon_lapak_peta
            });

            L.marker(posisi, { icon: markerIcon }).addTo(window.pelapak).bindPopup(`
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