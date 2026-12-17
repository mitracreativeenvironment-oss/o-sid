
<canvas id="mceHeaderConstellation" class="header-constellation" aria-hidden="true"></canvas>
	<div class="main-container">
		<div class="header-inner lflex trans-def">
			<a href="{{ site_url() }}">
			<div class="header-home trans-h">
			<div class="header-title lflex trans-h">
				<img class="trans-h" src="{{ gambar_desa($desa['logo']) }}">
				<div>
				<h1 class="trans-h">{{ ucwords(setting('sebutan_desa')) }} {{ ucwords($desa['nama_desa']) }}</h1>
				<h3 class="trans-h">{{ ucwords($desa['nama_kecamatan']) }} - {{ ucwords($desa['nama_kabupaten']) }}</h3>
				</div>
			</div>
			</div>
			</a>
			<div class="header-right trans-h">
				<div class="header-right-top rflex trans-h">
					@include('theme::support.weather')
				</div>
				<div class="header-right-bot rflex trans-h">
					<div class="relhid searchtop">
						<form class="lflex" method="get" action="{{ site_url() }}">
							<input type="text" name="cari" maxlength="50" class="form-control" value="{{ html_escape($cari ?? '') }}" placeholder="Cari Artikel">
							<button type="submit" class="searching cflex"><svg viewBox="0 0 56.966 56.966"><path d="M55.146,51.887L41.588,37.786c3.486-4.144,5.396-9.358,5.396-14.786c0-12.682-10.318-23-23-23s-23,10.318-23,23 s10.318,23,23,23c4.761,0,9.298-1.436,13.177-4.162l13.661,14.208c0.571,0.593,1.339,0.92,2.162,0.92 c0.779,0,1.518-0.297,2.079-0.837C56.255,54.982,56.293,53.08,55.146,51.887z M23.984,6c9.374,0,17,7.626,17,17s-7.626,17-17,17 s-17-7.626-17-17S14.61,6,23.984,6z"/></svg></button>
						</form>
					</div>
					<div class="header-right-item toolbot tooltip2 cflex" data-toggle="modal" data-target="#modal-visitor">
						<img src="{{ base_url(theme_path() . '/assets/images/icon/pengunjung.webp') }}"/>
						<span class="tooltip2text cflex">Statistik Pengunjung</span>
					</div>
					<div class="dropdown header-color-switch">
						<a href="#" class="dropdown-toggle" data-toggle="dropdown" data-target="#changecolor" role="button" aria-haspopup="true" aria-expanded="true">
							<div class="header-right-item toolbot tooltip2 cflex">
								<img src="{{ base_url(theme_path() . '/assets/images/icon/warna.webp') }}"/>
								<span class="tooltip2text cflex">Warna Tema</span>
							</div>
						</a>
						<div id="changecolor">
							@include('theme::support.color')
						</div>
					</div>
					<a href="{{ site_url('siteman') }}">
					<div class="header-right-item toolbot tooltip2 cflex">
						<img src="{{ base_url(theme_path() . '/assets/images/icon/user.webp') }}"/>
						<span class="tooltip2text cflex">Login</span>
					</div>
					</a>
					<div class="menuhid header-right-item toolbot tooltip2 cflex trans-def" onclick="menuOpen()">
						<img class="trans-h" src="{{ base_url(theme_path() . '/assets/images/icon/menugrid.webp') }}"/>
						<span class="tooltip2text cflex">Menu</span>
					</div>
				</div>
			</div>
			<button type="button" class="mobile-header-menu-btn cflex" onclick="menuOpen()" aria-label="Buka Menu">
				<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3,6H21V8H3V6M3,11H21V13H3V11M3,16H21V18H3V16Z"/></svg>
			</button>
		</div>
	</div>	
	<div class="menurow trans-h">
	<div class="main-container">
		<div class="row menuweb trans-h" style="margin:0 auto!important;padding:0 auto!important;">
			@include('theme::partials/menu_head')
		</div>
		</div>
	</div>

<div class="footer-corner">
	<div class="backtopage trans-def" onclick="goBack()">
		<img src="{{ base_url(theme_path() . '/assets/images/icon/backto.webp') }}" loading="lazy">
	</div>
	<div id="ScrollToTop">
		<div class="cflex"><img src="{{ base_url(theme_path() . '/assets/images/icon/totop.webp') }}" loading="lazy"></div>
	</div>
</div>

<script type="text/javascript">
	function goBack() {
	window.history.back();
	}
</script>