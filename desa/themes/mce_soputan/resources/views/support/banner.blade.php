
@php $banner_on = theme_config('banner_on', ''); @endphp
@php $judul_banner = theme_config('judul_banner', ''); @endphp
@php $sub_judul = theme_config('sub_judul', ''); @endphp
@php $pemerintah = theme_config('pemerintah', ''); @endphp
@php $intro_banner = theme_config('intro_banner', ''); @endphp

@if (theme_config('banner_on') == 'true')
<div class="main-container">
<div class="relhid banner mt50">
	<div class="banner-bg">
		<div class="imagefull"><img src="{{ $latar_website }}"></div>
	</div>
	<div class="banner-box">
		@if (theme_config('nasional') == 'true')
			<div class="nasional-container">
				<div class="corner-left"><img src="{{ base_url(theme_path() . '/assets/images/nasional.webp') }}"></div>
				<div class="corner-right"><img src="{{ base_url(theme_path() . '/assets/images/nasional.webp') }}"></div>
			</div>
		@elseif (theme_config('islami') == 'true')	
			<div class="islami-container">
				<div class="corner-left"><img src="{{ base_url(theme_path() . '/assets/images/islami.webp') }}"></div>
				<div class="corner-right"><img src="{{ base_url(theme_path() . '/assets/images/islami.webp') }}"></div>
			</div>		
		@endif
		
		@if (theme_config('pemerintah') == 'true')
			<div class="bannerlogo difle-c">
				<div class="bannerlogo-item"><img src="{{ gambar_desa($desa['logo']) }}"></div>
			</div>
		@endif
			
		<div class="banner-title">
			<div class="banner-padding">
			@if (theme_config('pemerintah') == 'true')
				<p>Pemerintah {{ ucwords(setting('sebutan_desa')) }} {{ ucwords($desa['nama_desa']) }}, mengucapkan,</p>
			@else
				@if ($intro_banner)
				<p>{{ $intro_banner }}</p>
				@endif
			@endif
			@if (theme_config('islami') == 'true')
				@if ($judul_banner)<div class="arabic"><h1>{{ $judul_banner }}</h1></div>@endif
			@else
				@if ($judul_banner)<h1>{{ $judul_banner }}</h1>@endif
			@endif
			
			@if ($sub_judul)<h2>{{ $sub_judul }}</h2>@endif
			</div>
		</div>
	</div>
</div>
</div>
@endif

