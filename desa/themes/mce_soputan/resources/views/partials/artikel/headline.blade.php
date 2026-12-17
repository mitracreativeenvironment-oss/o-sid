
@php $abstrak_headline = potong_teks($headline['isi'], 150) @endphp

<div class="cbp-section">	
<div class="cbp-so cbp-so-top">
<div class="relhid main-container">
<div class="headline mt20">
	<a href="{{ $headline->url_slug }}">
	<div class="headline-head lflex">
		<div class="headline-svg1">
			<svg viewBox="0 0 896.000000 457.000000"><g transform="translate(0.000000,457.000000) scale(0.100000,-0.100000)"><path d="M10 2285 l0 -2285 360 0 360 0 0 1025 0 1025 385 0 385 0 0 -1025 0 -1025 360 0 360 0 0 2285 0 2285 -360 0 -360 0 0 -935 0 -935 -385 0 -385 0 -2 933 -3 932 -357 3 -358 2 0 -2285z"/><path d="M2430 2285 l0 -2285 1265 0 1265 0 5 22 c2 13 32 209 65 437 33 227 63 417 66 422 3 5 187 9 409 9 l403 0 6 -28 c3 -15 30 -205 61 -422 31 -217 58 -405 60 -418 l5 -22 360 0 360 0 -5 22 c-2 13 -32 194 -66 403 -33 209 -121 747 -194 1195 -73 448 -174 1067 -224 1375 -50 308 -129 787 -174 1065 l-83 505 -486 3 -486 2 -5 -22 c-3 -13 -60 -356 -126 -763 -67 -407 -171 -1044 -231 -1415 -115 -700 -280 -1719 -280 -1726 0 -2 -281 -4 -625 -4 l-625 0 0 705 0 705 495 0 495 0 0 325 0 325 -495 0 -495 0 0 605 0 605 620 0 620 0 0 330 0 330 -980 0 -980 0 0 -2285z m3232 367 c86 -609 157 -1115 158 -1124 0 -17 -22 -18 -320 -18 -264 0 -320 2 -320 14 0 7 38 285 85 617 46 332 114 820 150 1084 74 539 75 548 83 540 4 -3 77 -504 164 -1113z"/><path d="M6780 2286 l0 -2286 656 0 c618 0 662 1 755 20 296 61 506 213 627 456 50 99 75 174 104 305 l23 104 0 1390 c0 1303 -1 1396 -18 1480 -93 462 -330 703 -777 791 -72 14 -180 17 -727 21 l-643 5 0 -2286z m1210 1608 c124 -35 208 -140 230 -289 7 -46 10 -509 8 -1370 l-3 -1300 -23 -68 c-31 -91 -101 -164 -187 -197 -54 -21 -82 -23 -287 -28 l-228 -5 0 1637 0 1636 217 0 c168 0 230 -4 273 -16z"/></g></svg>
		</div>
		<div class="headline-svg2">
			<svg viewBox="0 0 896.000000 457.000000"><g transform="translate(0.000000,457.000000) scale(0.100000,-0.100000)"><path d="M10 2285 l0 -2285 1185 0 1185 0 0 325 0 325 -827 2 -828 3 -3 1958 -2 1957 -355 0 -355 0 0 -2285z"/><path d="M2560 2285 l0 -2285 360 0 360 0 0 2285 0 2285 -360 0 -360 0 0 -2285z"/><path d="M3540 2285 l0 -2285 360 0 360 0 2 1532 3 1532 730 -1532 730 -1531 363 -1 362 0 0 2285 0 2285 -360 0 -360 0 0 -1527 c0 -891 -4 -1523 -9 -1517 -5 5 -334 692 -732 1527 l-723 1517 -363 0 -363 0 0 -2285z"/><path d="M6720 2285 l0 -2285 1120 0 1120 0 0 325 0 325 -760 0 -760 0 0 705 0 705 760 -2 760 -3 0 328 0 327 -760 0 -760 0 0 605 0 605 760 0 760 0 0 325 0 325 -1120 0 -1120 0 0 -2285z"/></g></svg>
		</div>
	</div>
	<div class="gridcolumn">
		<div class="headline-image brd-radius7">
			<div class="image-headline imagefull trans-h">
				@if ($headline['gambar'] != '')
					@if (is_file(LOKASI_FOTO_ARTIKEL . 'sedang_' . $headline['gambar']))	
						<img src="{{ AmbilFotoArtikel($headline['gambar'], 'sedang') }}" loading="lazy">
					@else
						<img src="{{ base_url(theme_path() . '/assets/images/no-image.webp') }}" loading="lazy">
					@endif
				@else
					<img src="{{ base_url(theme_path() . '/assets/images/no-image.webp') }}" loading="lazy">
				@endif
			</div>
		</div>
		<div class="headline-title displaygrid">
			<div class="aligntop">
				<h2>{{ $headline['judul'] }}</h2>
				<div class="content-info lflex">
					<svg viewBox="0 0 24 24"><path d="M19,3H18V1H16V3H8V1H6V3H5A2,2 0 0,0 3,5V19A2,2 0 0,0 5,21H10V19H5V8H19V9H21V5A2,2 0 0,0 19,3M21.7,13.35L20.7,14.35L18.65,12.35L19.65,11.35C19.85,11.14 20.19,11.13 20.42,11.35L21.7,12.63C21.89,12.83 21.89,13.15 21.7,13.35M12,18.94L18.07,12.88L20.12,14.88L14.06,21H12V18.94Z" /></svg>
					<p>{{ tgl_indo($headline['tgl_upload']) }}</p>
				</div>
				<p class="mt10">{!! $abstrak_headline !!} ...</p>
			</div>
			<div class="alignbottom">
				<div class="rflex">
					<div class="btn custombtn btn-small bggradient lflex"><p>Selengkapnya</p></div>
				</div>
			</div>
		</div>
	</div>
	</a>
</div>
</div>
</div>
</div>