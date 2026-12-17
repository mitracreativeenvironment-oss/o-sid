@php
	$activeMenuLinks = \App\Models\Menu::active()
		->pluck('link')
		->map(static fn ($link) => trim((string) $link, '/'))
		->filter()
		->values()
		->all();

	$findActivePrefix = static function (string $prefix) use ($activeMenuLinks) {
		foreach ($activeMenuLinks as $lnk) {
			if (strpos($lnk, $prefix) === 0) {
				return $lnk;
			}
		}
		return null;
	};

	$isMenuActive = static function (array $candidates, ?string $prefix = null) use ($activeMenuLinks, $findActivePrefix) {
		foreach ($candidates as $cand) {
			if (in_array(trim($cand, '/'), $activeMenuLinks, true)) {
				return true;
			}
		}
		return $prefix !== null && $findActivePrefix($prefix) !== null;
	};

	$idmActiveLink = $findActivePrefix('status-idm/') ?: 'status-idm/2024';

	$desktopIcons = [
		['label' => 'Pemerintah', 'url' => 'pemerintah', 'icon' => 'pemerintah.webp', 'match' => ['pemerintah']],
		['label' => 'Produk Hukum', 'url' => 'peraturan-desa', 'icon' => 'produkhukum.webp', 'match' => ['peraturan-desa']],
		['label' => 'Data SDGs', 'url' => 'status-sdgs', 'icon' => 'sdgs.webp', 'match' => ['status-sdgs']],
		['label' => 'Pengaduan', 'url' => 'pengaduan', 'icon' => 'pengaduan.webp', 'match' => ['pengaduan']],
		['label' => 'Status IDM', 'url' => $idmActiveLink, 'icon' => 'idm.webp', 'match' => [$idmActiveLink], 'prefix' => 'status-idm/'],
		['label' => 'Informasi Publik', 'url' => 'informasi-publik', 'icon' => 'infopublik.webp', 'match' => ['informasi_publik', 'informasi-publik']],
		['label' => 'Data Wilayah', 'url' => 'data-wilayah', 'icon' => 'wilayah.webp', 'match' => ['data-wilayah']],
		['label' => 'Data DPT', 'url' => 'data-dpt', 'icon' => 'dpt.webp', 'match' => ['dpt', 'data-dpt']],
		['label' => 'Pembangunan', 'url' => 'pembangunan', 'icon' => 'pembangunan.webp', 'match' => ['pembangunan']],
		['label' => 'Lapak', 'url' => 'lapak', 'icon' => 'lapak.webp', 'match' => ['lapak']],
		['label' => 'Inventaris', 'url' => 'inventaris', 'icon' => 'inventaris.webp', 'match' => ['inventaris']],
		['label' => 'Stunting', 'url' => 'data-kesehatan/stunting', 'icon' => 'stunting.webp', 'match' => ['data-kesehatan/stunting']],
	];
@endphp
<div class="home-icon-bg bggradient-dark"></div>
<div class="main-container home-icon-inner brd-radius7">
	<div class="loadicon">
	<div class="iconfitur-grid js-mce-icon-slider">
		@foreach ($desktopIcons as $item)
			@php $active = $isMenuActive($item['match'], $item['prefix'] ?? null); @endphp
			<div class="carousel-cell to-center brd-radius7 {{ $active ? 'icon-active' : 'icon-disabled' }}">
				<div class="icon-item-bg brd-radius7"></div>
				<a href="{{ site_url($item['url']) }}" @if (!$active) title="Tautan/menu {{ $item['label'] }} belum diatur atau belum diaktifkan" @endif>
					<div class="icon-item to-center">
						<img src="{{ base_url(theme_path() . '/assets/images/icon/' . $item['icon']) }}" alt="{{ $item['label'] }}" loading="lazy">
						<p>{{ $item['label'] }}</p>
					</div>
				</a>
			</div>
		@endforeach
	</div>
	</div>
</div>
<script>
	(function () {
		function initIconRowSlider() {
			var container = document.querySelector('.js-mce-icon-slider');
			if (!container || typeof Flickity === 'undefined') return;
			var cells = container.querySelectorAll('.carousel-cell');
			if (!cells.length) return;

			var containerW = container.clientWidth || container.parentElement.clientWidth || 0;
			var cellW = cells[0].offsetWidth || 180;
			var visiblePerRow = Math.max(1, Math.floor((containerW + 16) / (cellW + 16)));
			var existing = Flickity.data(container);

			if (cells.length > visiblePerRow && window.innerWidth > 992) {
				container.classList.add('is-slider');
				if (!existing) {
					var reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
					new Flickity(container, {
						cellAlign: 'left',
						contain: true,
						wrapAround: true,
						autoPlay: reducedMotion ? false : 3200,
						pauseAutoPlayOnHover: true,
						draggable: true,
						pageDots: false,
						prevNextButtons: true,
						groupCells: false
					});
				} else {
					existing.resize();
				}
			} else {
				if (existing) existing.destroy();
				container.classList.remove('is-slider');
			}
		}
		if (document.readyState === 'loading') {
			document.addEventListener('DOMContentLoaded', initIconRowSlider);
		} else {
			initIconRowSlider();
		}
		window.addEventListener('load', initIconRowSlider);
		window.addEventListener('resize', initIconRowSlider);
	})();
</script>