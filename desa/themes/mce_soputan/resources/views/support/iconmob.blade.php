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

	$isMobItemActive = static function (array $item) use ($activeMenuLinks, $findActivePrefix) {
		$type = $item['type'] ?? 'menu';
		if ($type === 'always') {
			return true;
		}
		if ($type === 'setting') {
			return setting($item['setting']) == '1';
		}
		foreach (($item['match'] ?? []) as $cand) {
			if (in_array(trim($cand, '/'), $activeMenuLinks, true)) {
				return true;
			}
		}
		return !empty($item['prefix']) && $findActivePrefix($item['prefix']) !== null;
	};

	$idmActiveLink = $findActivePrefix('status-idm/') ?: 'status-idm/2024';

	$mobPrimaryIcons = [
		['label' => 'Pemerintah', 'url' => 'pemerintah', 'icon' => 'pemerintah.webp', 'match' => ['pemerintah']],
		['label' => 'Produk Hukum', 'url' => 'peraturan-desa', 'icon' => 'produkhukum.webp', 'match' => ['peraturan-desa']],
		['label' => 'Data SDGs', 'url' => 'status-sdgs', 'icon' => 'sdgs.webp', 'match' => ['status-sdgs']],
		['label' => 'Pengaduan', 'url' => 'pengaduan', 'icon' => 'pengaduan.webp', 'match' => ['pengaduan']],
		['label' => 'Status IDM', 'url' => $idmActiveLink, 'icon' => 'idm.webp', 'match' => [$idmActiveLink], 'prefix' => 'status-idm/'],
		['label' => 'Informasi Publik', 'url' => 'informasi-publik', 'icon' => 'infopublik.webp', 'match' => ['informasi_publik', 'informasi-publik']],
		['label' => 'Data Wilayah', 'url' => 'data-wilayah', 'icon' => 'wilayah.webp', 'match' => ['data-wilayah']],
	];

	$mobExtraIcons = [
		['label' => 'Data DPT', 'url' => 'data-dpt', 'icon' => 'dpt.webp', 'match' => ['dpt', 'data-dpt']],
		['label' => 'Pembangunan', 'url' => 'pembangunan', 'icon' => 'pembangunan.webp', 'match' => ['pembangunan']],
		['label' => 'SOTK', 'url' => 'struktur-organisasi-dan-tata-kerja', 'icon' => 'sotk.webp', 'match' => ['struktur-organisasi-dan-tata-kerja']],
		['label' => 'Lapak', 'url' => 'lapak', 'icon' => 'lapak.webp', 'match' => ['lapak']],
		['label' => 'Inventaris', 'url' => 'inventaris', 'icon' => 'inventaris.webp', 'match' => ['inventaris']],
		['label' => 'Stunting', 'url' => 'data-kesehatan/stunting', 'icon' => 'stunting.webp', 'match' => ['data-kesehatan/stunting']],
		['label' => 'Peta', 'url' => 'peta', 'icon' => 'peta.webp', 'match' => ['peta']],
		['label' => 'Kehadiran', 'url' => 'kehadiran/masuk', 'icon' => 'kehadiran.webp', 'type' => 'setting', 'setting' => 'tampilkan_kehadiran'],
		['label' => 'Layanan Mandiri', 'url' => 'layanan-mandiri/masuk', 'icon' => 'mandiri.webp', 'type' => 'setting', 'setting' => 'layanan_mandiri'],
		['label' => 'Statistik Penduduk', 'url' => 'data-statistik/rentang-umur', 'icon' => 'statistik.webp', 'match' => ['statistik/13', 'data-statistik/rentang-umur'], 'prefix' => 'statistik/'],
		['label' => 'Galeri Foto', 'url' => 'galeri', 'icon' => 'foto.webp', 'match' => ['galeri']],
		['label' => 'Arsip Artikel', 'url' => 'arsip', 'icon' => 'arsip.webp', 'type' => 'always'],
	];
@endphp
<div class="home-icon-bg bggradient-dark"></div>
<div class="main-container home-iconmob-inner brd-radius7">
	<div class="gridcolumn mlr-min5">
		@foreach ($mobPrimaryIcons as $item)
			@php $active = $isMobItemActive($item); @endphp
			<div class="iconmob-col to-center brd-radius7 {{ $active ? 'icon-active' : 'icon-disabled' }}">
				<div class="icon-item-bg brd-radius7"></div>
				<a href="{{ site_url($item['url']) }}" @if (!$active) title="Tautan/menu {{ $item['label'] }} belum diatur atau belum diaktifkan" @endif>
					<div class="icon-item to-center">
						<img src="{{ base_url(theme_path() . '/assets/images/icon/' . $item['icon']) }}" alt="{{ $item['label'] }}" loading="lazy">
						<p>{{ $item['label'] }}</p>
					</div>
				</a>
			</div>
		@endforeach
		<div class="iconmob-col-open to-center brd-radius7">
			<div class="icon-item-bg brd-radius7"></div>
			<div class="icon-item to-center" onclick="iconmobOpen()">
				<img src="{{ base_url(theme_path() . '/assets/images/icon/menu3d.webp') }}" alt="Lihat Semua" loading="lazy">
				<p>Lihat Semua</p>
			</div>
		</div>
		@foreach ($mobExtraIcons as $item)
			@php $active = $isMobItemActive($item); @endphp
			<div class="iconmob-col-other to-center brd-radius7 {{ $active ? 'icon-active' : 'icon-disabled' }}">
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