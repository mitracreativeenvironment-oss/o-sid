@php
	$loaderLogo = !empty($desa['logo']) ? gambar_desa($desa['logo']) : base_url('assets/files/logo/opensid_logo.png');
	$loaderNamaDesa = trim((setting('sebutan_desa') ?? '') . ' ' . ($desa['nama_desa'] ?? ''));
	$loaderTitle = !empty($loaderNamaDesa) ? $loaderNamaDesa : (setting('website_title') ?: 'Website Desa');
@endphp
<div class="pre-loader" id="mcePreloader" aria-busy="true" aria-label="Memuat halaman">
	<div class="pre-loader-inner">
		<div class="pre-loader-emblem">
			<span class="pre-loader-glow"></span>
			<span class="pre-loader-ring"></span>
			<img class="trans-h" src="{{ $loaderLogo }}" alt="{{ ucwords($loaderTitle) }}" />
		</div>
		<h1>{{ ucwords($loaderTitle) }}</h1>
		<div class="pre-loader-bar"><span></span></div>
	</div>
</div>
<script type="text/javascript">
(function () {
	var hideLoader = function () {
		var el = document.getElementById('mcePreloader');
		if (el && el.className.indexOf('hidden') === -1) {
			el.className += ' hidden';
			el.setAttribute('aria-busy', 'false');
		}
	};
	window.addEventListener('load', hideLoader);
	document.addEventListener('DOMContentLoaded', function () {
		setTimeout(hideLoader, 1800);
	});
})();
</script>
