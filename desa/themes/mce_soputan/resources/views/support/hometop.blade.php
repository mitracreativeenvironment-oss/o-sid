@php $mainvideo = theme_config('mainvideo', ''); @endphp
@php $idyoutube = theme_config('idyoutube', ''); @endphp

@if (theme_config('mainvideo') == 'true')
	<div class="video-box">
		<iframe class="video-view" src="https://www.youtube.com/embed/{{ $idyoutube }}?autoplay=1&controls=1&mute=1&loop=1&playlist={{ $idyoutube }}" frameborder="0"></iframe>
	</div>	
	<div class="video-box-cover"></div>
@else
	<div class="hometop" style="background-image: url('{{ $latar_website }}');">
		@include('theme::partials.slider')
		<div class="mobile-only">
			<div class="homegraph">
			@include('theme::support.graph')
			</div>
		</div>
	</div>
@endif


