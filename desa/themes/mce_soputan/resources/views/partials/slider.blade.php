@php
	$validSlides = [];
	if (!empty($slider_gambar['gambar']) && !empty($slider_gambar['lokasi'])) {
		foreach ($slider_gambar['gambar'] as $data) {
			$imgPath = $slider_gambar['lokasi'] . 'sedang_' . ($data['gambar'] ?? '');
			if (!empty($data['gambar']) && is_file($imgPath)) {
				$validSlides[] = [
					'img' => base_url($imgPath),
					'judul' => $data['judul'] ?? '',
					'link' => (($slider_gambar['sumber'] ?? null) != 3) ? site_url('artikel/' . buat_slug($data)) : null,
				];
			}
		}
	}
@endphp
<div class="loadslide">
@php
	$sliderStateClass = count($validSlides) === 0 ? 'is-empty-slider' : (count($validSlides) === 1 ? 'is-single-slide' : 'has-multi-slides');
@endphp
<div class="fade-gallery-slider {{ $sliderStateClass }}">
	@if (count($validSlides) > 0)
		@foreach ($validSlides as $index => $slide)
			<div class="fade-gallery-img {{ $index === 0 ? 'active' : '' }}">
				<div class="image-cover"><img src="{{ $slide['img'] }}" alt="{{ $slide['judul'] }}" {{ $index === 0 ? '' : 'loading="lazy"' }}></div>
				@if (!empty($slide['judul']))
					<div class="titleslide">
						@if ($slide['link'])
							<a href="{{ $slide['link'] }}"><h2>{{ $slide['judul'] }}</h2></a>
						@else
							<h2>{{ $slide['judul'] }}</h2>
						@endif
					</div>
				@endif
			</div>
		@endforeach
	@else
		<div class="fade-gallery-img active is-empty-fallback">
			<div class="image-cover"><img src="{{ $latar_website }}" alt="{{ ucwords(setting('sebutan_desa') . ' ' . $desa['nama_desa']) }}"></div>
			<div class="slider-ambient-motion" aria-hidden="true"></div>
		</div>
	@endif
</div>
</div>

<script>
(function(){
	const fadeGalleryContainer = document.querySelector(".fade-gallery-slider");
	if(!fadeGalleryContainer) return;
	const fadeGalleryImages = fadeGalleryContainer.querySelectorAll(".fade-gallery-img");
	if(!fadeGalleryImages || fadeGalleryImages.length === 0) return;
	let fadeGalleryIndex = 0;
	fadeGalleryImages.forEach((img, idx) => {
		img.classList.remove("is-leaving");
		if (idx === 0) img.classList.add("active");
		else img.classList.remove("active");
	});
	if(fadeGalleryImages.length < 2) return;
	setInterval(() => {
		const prevSlide = fadeGalleryImages[fadeGalleryIndex];
		const nextIndex = (fadeGalleryIndex + 1) % fadeGalleryImages.length;
		const nextSlide = fadeGalleryImages[nextIndex];
		if(!prevSlide || !nextSlide) return;

		fadeGalleryImages.forEach((el) => el.classList.remove("is-leaving"));
		prevSlide.classList.remove("active");
		prevSlide.classList.add("is-leaving");

		// Restart Ken Burns animation cleanly on incoming slide
		const nextImg = nextSlide.querySelector(".image-cover img");
		if (nextImg) {
			nextImg.style.animation = "none";
			void nextImg.offsetWidth;
			nextImg.style.animation = "";
		}
		nextSlide.classList.add("active");
		fadeGalleryIndex = nextIndex;

		setTimeout(() => {
			prevSlide.classList.remove("is-leaving");
		}, 1300);
	}, 5200);
})();
</script>
