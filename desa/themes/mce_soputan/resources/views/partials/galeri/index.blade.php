@extends('theme::layouts.full-content')

@section('content')
<div class="pagestyle gallerystyle">
	<div class="header trans-h">
		<div class="headerbg trans-h">
			<div class="headerbg-image trans-h" style="background-image: url('{{ base_url(theme_path() . '/assets/images/head/galeri.webp') }}');"></div>
		</div>
		@include('theme::partials.header')
	</div>
	<div class="pagehead">
		@include('theme::support.pagegraph')
		<div class="pagehead-title cflex">
			<img class="trans-def" src="{{ base_url(theme_path() . '/assets/images/icon/foto.webp') }}" loading="lazy">
			@if (isset($parent))
				<div>
				<h3>Galeri Foto</h3>
				<h1 class="animation-title">{{ $title }}</h1>
				</div>
			@else
				<h1 class="animation-title">Galeri Album Foto</h1>
			@endif
		</div>
	</div>
	<div class="pagedata mt10">
		<div class="main-container">
			<div class="relhid gallerypage mlr-min15">
			<div id="galeri-list"></div>
			</div>
			<div class="cflex" style="width:100%;">@include('theme::commons.pagination')</div>
		</div>	
	</div>
</div>
@endsection

@push('scripts')
    <script type="text/javascript">
        $(document).ready(function() {
            var parent = `{{ $parent }}`;
            var routeGaleri = `{{ ci_route('internal_api.galeri') }}`;
            let pageSizes = 6;
            let status = '';

            if (parent) {
                routeGaleri = `{{ ci_route('internal_api.galeri') }}/${parent}`;
                pageSizes = 10;
            }

            const loadGaleri = function(pageNumber) {
                $.ajax({
                    url: routeGaleri + `?sort=-tgl_upload&page[number]=${pageNumber}&page[size]=${pageSizes}`,
                    type: "GET",
                    beforeSend: function() {
                        const galeriList = document.getElementById('galeri-list');
                    },
                    dataType: 'json',
                    data: {

                    },
                    success: function(data) {
                        displayGaleri(data);
                        initPagination(data);
                    }
                });
            }

            const displayGaleri = function(dataGaleri) {
                const galeriList = document.getElementById('galeri-list');
                galeriList.innerHTML = '';
                if (!dataGaleri.data.length) {
                    galeriList.innerHTML = `<div class="main-container"><div class="" role="alert">
					<div class="article-empty mt40">
						<div class="gridcolumn">
							<div class="article-empty-image">
								<img class="trans-def" src="{{ base_url(theme_path() . '/assets/images/cartoon-empty.webp') }}" loading="lazy">
							</div>
							<div class="article-empty-title to-center cflex">
								<p>Galeri Foto Album ini belum tersedia atau tidak ada...</p>
							</div>
						</div>
					</div>
					</div></div>`
                    return
                }
                const ulBlock = document.createElement('div');
                ulBlock.className = '';
                dataGaleri.data.forEach(item => {
                    const card = document.createElement('div');
                    const image = item.attributes.src_gambar ? `<img src="${item.attributes.src_gambar}" alt="${item.attributes.nama}"/>` : ``
                    card.innerHTML = `
					<a href="${item.attributes.parrent ? item.attributes.src_gambar : item.attributes.url_detail}" ${item.attributes.parrent ? `data-fancybox="images" data-caption="${item.attributes.nama}"`: ''}>
					@if (isset($parent))
						<div class="galpage-col">
						<div class="cbp-section">	
						<div class="cbp-so cbp-so-top">	
							<div class="framefoto trans-h">
								<div class="inner-foto">
								<a href="${item.attributes.parrent ? item.attributes.src_gambar : item.attributes.url_detail}" ${item.attributes.parrent ? `data-fancybox="images" data-caption="${item.attributes.nama}"`: ''}>
									<div class="mat">
										<div class="image-gallery imagefull">
										${image}
										</div>
										<div class="title-bottom to-center difle-c trans-h" style="padding-bottom:10px;">
											<h2><b>${item.attributes.nama}</b></h2>
										</div>
									</div>
								</a>
								</div>
							</div>
						</div>
						</div>
						</div>	
					@else
						<div class="galpage-col brd-radius7">
						<div class="cbp-section">	
						<div class="cbp-so cbp-so-top">	
							<div class="galpage-col-inner brd-radius7">
								<div class="gallery-bg">
									<div class="imagefull">${image}</div>
								</div>
								<div class="gallery-album">
									<div class="gallery-scale trans-h">
									<div class="book">
										<div class="imagefull">${image}</div>
									</div>
									</div>
								</div>
								<div class="gallerypage-title cflex to-center">
									<h2>${item.attributes.nama}</h2>
								</div>
							</div>
						</div>
						</div>
						</div>	
					@endif
					</a>
				`;
                    card.onclick = function() {}
                    galeriList.appendChild(card);
                });
            }

            $('.pagination').on('click', '.btn-page', function() {
                var params = {};
                var page = $(this).data('page');
                loadGaleri(page);
            });
            loadGaleri(1);
        });
    </script>
@endpush
