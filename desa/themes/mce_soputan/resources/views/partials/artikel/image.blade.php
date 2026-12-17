<div class="imglist">
	@if ($single_artikel['gambar'] != '' and is_file(LOKASI_FOTO_ARTIKEL . "sedang_" . $single_artikel['gambar']))
		<div class="mainimage mb20">
			<img src="{{ AmbilFotoArtikel($single_artikel['gambar'], 'sedang') }}" loading="lazy">
		</div>	
	@endif

	<div class="image-grid">
		@if ($single_artikel['gambar1'] != '' and is_file(LOKASI_FOTO_ARTIKEL . "sedang_" . $single_artikel['gambar1']))
		<a href="{{ AmbilFotoArtikel($single_artikel['gambar1'], 'sedang') }}" data-fancybox="images">
		<div class="image-grid-box mb20">
			<div class="image-more imagefull"><img src="{{ AmbilFotoArtikel($single_artikel['gambar1'], 'sedang') }}" loading="lazy"></div>
		</div>
		</a>
		@endif
		@if ($single_artikel['gambar2'] != '' and is_file(LOKASI_FOTO_ARTIKEL . "sedang_" . $single_artikel['gambar2']))
		<a href="{{ AmbilFotoArtikel($single_artikel['gambar2'], 'sedang') }}" data-fancybox="images">
		<div class="image-grid-box mb20">
			<div class="image-more imagefull"><img src="{{ AmbilFotoArtikel($single_artikel['gambar2'], 'sedang') }}" loading="lazy"></div>
		</div>
		</a>
		@endif
		@if ($single_artikel['gambar3'] != '' and is_file(LOKASI_FOTO_ARTIKEL . "sedang_" . $single_artikel['gambar3']))
		<a href="{{ AmbilFotoArtikel($single_artikel['gambar3'], 'sedang') }}" data-fancybox="images">
		<div class="image-grid-box mb20">
			<div class="image-more imagefull"><img src="{{ AmbilFotoArtikel($single_artikel['gambar3'], 'sedang') }}" loading="lazy"></div>
		</div>
		</a>
		@endif
	</div>	
</div>