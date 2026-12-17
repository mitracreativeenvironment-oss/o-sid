
<div class="all-widgets">
	<div class="carousel" data-flickity='{"pageDots": false, "autoPlay": false, "cellAlign": "left", "wrapAround": true }'>
	@if ($widgetAktif)
		@foreach ($widgetAktif as $widget)
			@php
			$judul_widget = [
			'judul_widget' => str_replace('Desa', ucwords(setting('sebutan_desa')), strip_tags($widget['judul'])),
			];
			@endphp
						
			@if ($widget['isi'] == 'profil_desa')	
				<div class="carousel-cell">
				<div class="cbp-section">	
				<div class="cbp-so cbp-so-top">
					@includeIf("theme::widgets.{$widget['isi']}", $judul_widget)
				</div>
				</div>
				</div>
			@endif
		@endforeach
		@foreach ($widgetAktif as $widget)
			@php
			$judul_widget = [
			'judul_widget' => str_replace('Desa', ucwords(setting('sebutan_desa')), strip_tags($widget['judul'])),
			];
			@endphp
						
			@if ($widget['isi'] == 'arsip_artikel' || $widget['isi'] == 'menu_kategori' || $widget['isi'] == 'agenda' || $widget['isi'] == 'komentar' || $widget['isi'] == 'media_sosial' || $widget['isi'] == 'sinergi_program')	
				<div class="carousel-cell">
				<div class="cbp-section">	
				<div class="cbp-so cbp-so-top">
					@includeIf("theme::widgets.{$widget['isi']}", $judul_widget)
				</div>
				</div>
				</div>
			@endif
		@endforeach
	@endif
	</div>
</div>