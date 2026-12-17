
@php $galvideo = theme_config('galvideo', ''); @endphp

<div class="gallery mt50">
	<div class="main-container pt10">
		@if (theme_config('galvideo') == 'true')
			<div class="gridcolumn mlr-min10">
				<div class="gallery-col2 brd-radius7">
					@include('theme::widgets.galeri')
				</div>
				<div class="gallery-col2 youtube brd-radius7">
					@include('theme::support.youtube')
				</div>
			</div>
		@else
			<div class="foto-only">
			@include('theme::widgets.galeri')
			</div>
		@endif
	</div>
</div>