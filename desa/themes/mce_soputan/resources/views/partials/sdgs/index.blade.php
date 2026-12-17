@extends('theme::layouts.full-content')

@section('content')
<div class="pagestyle gallerystyle">
	<div class="header trans-h">
		<div class="headerbg trans-h">
			<div class="headerbg-image trans-h" style="background-image: url('{{ base_url(theme_path() . '/assets/images/head/sdgs.webp') }}');"></div>
		</div>
		@include('theme::partials.header')
	</div>
	<div class="pagehead">
		@include('theme::support.pagegraph')
		<div class="pagehead-title cflex">
			<img class="trans-def" src="{{ base_url(theme_path() . '/assets/images/icon/sdgs.webp') }}" loading="lazy">
			<h1 class="animation-title">SDGS {{ ucwords(setting('sebutan_desa')) }}</h1>
			<div class="lflex head-sdgs">
					<svg viewBox="0 0 24 24"><path d="M8.59,16.58L13.17,12L8.59,7.41L10,6L16,12L10,18L8.59,16.58Z" /></svg>
					<span class="total-bumds" style="text-align: left;" id="average"></span>
				</div>
		</div>
	</div>
	<div class="pagedata mt10">
		<div class="main-container">
			<div class="sdgspage">
				<div id="errorMsg" style="display: none;">
					<div class="alert alert-danger">
						<p class="py-3" id="errorText"></p>
					</div>
				</div>
				<div class="relhid" style="padding-bottom:5px;">
				<div id="sdgsData"></div>
				</div>
			</div>
		</div>	
	</div>
</div>
@endsection

@push('scripts')
    <script type="text/javascript">
        $(function() {
            $.get("{{ route('api.sdgs') }}", function(data) {
                if (data['error_msg']) {
                    $('#errorMsg').show().next('#sdgs_desa').hide();
                    $('#errorText').html(data['error_msg']);
                    return;
                }

                $('#sdgs_desa').show();
                var {
                    data,
                    total_desa,
                    average
                } = data['data'][0]['attributes'];
                var path = BASE_URL + 'assets/images/sdgs/';
                $('#average').prepend(`${average} `);

                data.forEach(item => {
                    const image = path + item.image;
                    $('#sdgsData').append(`
                        <div class="sdgspage-col">
						<div class="relhid p5">
							<div class="flexcol">
								<div class="sdgspage-icon">
									<img src="${image}" alt="${item.image}">
								</div>
								<div class="sdgspage-title cflex">
									<div>
									<p>Nilai</p>
									<h2>${item.score}</h2>
									</div>
								</div>
							</div>
						 </div>
						 </div>
                `);
                });
            });
        });
    </script>
@endpush
