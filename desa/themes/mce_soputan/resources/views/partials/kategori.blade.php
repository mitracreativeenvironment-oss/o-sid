
<div class="pagestyle">
	<div class="header trans-h">
		<div class="headerbg trans-h">
			@if ($single_artikel['gambar'] != '' and is_file(LOKASI_FOTO_ARTIKEL . "sedang_" . $single_artikel['gambar']))
				<div class="headerbg-image trans-h" style="background-image: url('{{ AmbilFotoArtikel($single_artikel['gambar'], 'sedang') }}');"></div>
			@else	
				<div class="headerbg-image trans-h" style="background-image: url('{{ $latar_website }}');"></div>
			@endif	
		</div>
		@include('theme::partials.header')
	</div>
	<div class="pagehead headsmall">
		@include('theme::support.pagegraph')
		<div class="pagehead-title cflex">
			<img class="trans-def" src="{{ base_url(theme_path() . '/assets/images/icon/arsip.webp') }}" loading="lazy">
			<h2 class="animation-title">
			@if ($cari)
				Pencarian
			@else
				Kategori
			@endif
			</h2>
		</div>
	</div>
	<div class="pagedata mt30">
		<div class="main-container">
			<div class="headcontent mb20">
				@if ($cari)
					<h3>Berita/Artikel Terkait Dengan Kata Kunci : {{ $cari }}</h3>
				@else	
					<h1>{{ $title }}</h1>
				@endif
			</div>
		</div>
		<div class="latest">
			@include('theme::partials.artikel.latest')
		</div>
	</div>
</div>	