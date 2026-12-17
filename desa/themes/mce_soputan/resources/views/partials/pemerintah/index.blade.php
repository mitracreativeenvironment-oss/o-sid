@extends('theme::layouts.full-content')

@section('content')
<div class="pagestyle pemstyle">
	<div class="header trans-h">
		<div class="headerbg trans-h">
			<div class="headerbg-image trans-h" style="background-image: url('{{ base_url(theme_path() . '/assets/images/head/pemerintah.webp') }}');"></div>
		</div>
		@include('theme::partials.header')
	</div>
	<div class="pagehead">
		@include('theme::support.pagegraph')
		<div class="pagehead-title cflex">
			<img class="trans-def" src="{{ base_url(theme_path() . '/assets/images/icon/pemerintah.webp') }}" loading="lazy">
			<h1 class="animation-title">Pemerintah</h1>
		</div>
	</div>
	<div class="pagedata mt10">
		<div class="main-container">
			<div class="area-pemerintah">
			<div class="gridcolumn mlr-min10" id="pemerintah-list"></div>
			</div>
			<div class="cflex" style="width:100%;">@include('theme::commons.page')</div>
		</div>	
	</div>
</div>
@endsection

@push('scripts')
    <script type="text/javascript">
        $(document).ready(function() {
            function loadPemerintah(params = {}) {
                var apiPemerintah = '{{ route('api.pemerintah') }}';

                $('#pagination-container').hide();
                $('#pemerintah-list').html('<div class="cflex" style="margin:15px auto;text-align:center;"><p style="margin:0 auto;text-align:center;">Mohon Tunggu, Sedang Memuat Data...</p></div>');

                $.get(apiPemerintah, params, function(data) {
                    var pemerintah = data.data;
                    var pemerintahList = $('#pemerintah-list');
                    pemerintahList.empty();

                    if (!pemerintah.length) {
                        pemerintahList.html(`<p class="py-2"> ${setting.sebutan_pemerintah_desa} tidak tersedia.</p>`);
                        return;
                    }

                    var mediaSosialPlatforms = JSON.parse(setting.media_sosial_pemerintah_desa);

                    pemerintah.forEach(function(item) {
                        var mediaSosial = '';
                        var mediaSosialPengurus = item.attributes.media_sosial || {};

                        mediaSosialPlatforms.forEach((platform) => {
                            var link = mediaSosialPengurus[platform];
                            mediaSosial += `
                            <a href="${link}" target="_blank">
                                <div class="social-circle mt5 cflex"><i class="fa fa-${platform}"></i></div>
                            </a>
                        `;
                        });

                        var pemerintahHTML = `
                            <div class="box-pemerintah displaygrid">
								<div class="aligntop to-center">
									<a href="${item.attributes.foto || ''}" data-fancybox="images">
									<div class="framefoto trans-h">
										<div class="inner-foto">
											<div class="mat">
												<div class="image-aparatur imagefull">
												<img loading="lazy" src="${item.attributes.foto || ''}" alt="Foto ${item.attributes.nama}"/>
												</div>
												<div class="title-bottom to-center trans-h" style="padding-bottom:10px;">
													<h2>${item.attributes.nama}</h2>
													<p>${item.attributes.nama_jabatan}</p>
												</div>
											</div>
										</div>
									</div>
									</a>
								</div>
                                <div class="to-center alignbottom">
									<div class="cflex mt10">
									${
										item.attributes.kehadiran == 1
										? `<div class="pemhadir cflex label label-${item.attributes.status_kehadiran === 'hadir' ? 'success' : 'warning'}">${item.attributes.status_kehadiran === 'hadir' ? 'Hadir' : item.attributes.status_kehadiran}</div>`
                                                : ''
									}
									</div>
									<div class="relhid aparatur-medsos cflex">
										${mediaSosial}
									</div>
                                </div>
                            </div>
                        `;

                        pemerintahList.append(pemerintahHTML);
                    });

                    initPagination(data);
                });
            }

            $('.pagination').on('click', '.btn-page', function() {
                var params = {};
                var page = $(this).data('page');

                params['page[number]'] = page;

                loadPemerintah(params);
            });

            loadPemerintah();
        });
    </script>
@endpush
