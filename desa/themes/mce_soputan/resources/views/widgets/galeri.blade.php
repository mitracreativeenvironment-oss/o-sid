<div class="loadgallery">
<div class="cbp-section">	
<div class="cbp-so cbp-so-top">
	<div class="gallery-col-bg brd-radius7"></div>
	<div class="gallery-head cflex">
		<div class="gallery-head-inner bggradient cflex">
			@if (theme_config('galvideo') == 'true')
				<svg viewBox="0 0 24 24"><path d="M4,4H7L9,2H15L17,4H20A2,2 0 0,1 22,6V18A2,2 0 0,1 20,20H4A2,2 0 0,1 2,18V6A2,2 0 0,1 4,4M12,7A5,5 0 0,0 7,12A5,5 0 0,0 12,17A5,5 0 0,0 17,12A5,5 0 0,0 12,7M12,9A3,3 0 0,1 15,12A3,3 0 0,1 12,15A3,3 0 0,1 9,12A3,3 0 0,1 12,9Z" /></svg>
			@else
				<svg viewBox="0 0 512.000000 512.000000"><g transform="translate(0.000000,512.000000) scale(0.100000,-0.100000)" stroke="none"><path d="m1237 4668c-13-13-63-124-112-250l-90-227-370-3c-359-3-372-4-428-27-81-32-166-113-203-193l-29-63v-1600-1600l27-57c35-76 95-138 170-179l63-34h2295 2295l58 29c71 36 140 108 175 184l27 57v1600 1600l-29 63c-37 80-122 161-203 193-56 23-69 24-419 27l-361 3-92 234c-62 158-99 240-114 250-19 13-176 15-1330 15h-1308l-22-22zm2593-328 58-145-453-5c-441-5-454-6-482-26-36-27-50-73-33-113 26-64-31-60 967-63 1015-3 941 2 1e3 -75l28-36 3-214 3-213h-722-722l-86 59c-164 112-347 190-544 233-147 31-427 31-574 0-195-42-381-122-544-233l-86-59h-722-722l3 213 3 214 28 36c59 77-15 72 1003 75l912 2 25 24c33 31 43 68 27 107-27 65-19 63-506 69l-441 5 48 125c27 69 53 135 59 148l10 22 1201-2 1201-3 58-145zm-1090-785c420-64 763-313 954-692 138-276 165-632 70-935-64-202-158-354-318-514-189-188-383-292-651-350-110-24-360-24-470 0-292 63-529 200-720 418-110 126-185 258-240 421-121 361-73 766 128 1079 134 209 347 391 569 484 219 93 455 124 678 89zm-1345-365c-120-156-215-359-263-564-24-101-26-130-27-316 0-223 9-290 66-462 49-151 142-323 249-460l22-28h-621-621v945 945h621 620l-46-60zm3525-885v-945h-621-621l22 28c158 203 260 431 302 677 28 165 21 409-15 566-47 199-143 405-262 559l-46 60h620 621v-945zm-3217-1183c436-319 1023-368 1512-124 73 36 230 136 240 152 4 6 281 10 736 10h729v-197c0-223-9-259-71-304l-34-24-2249-3-2250-2-39 26c-68 45-77 79-77 307v197h725 726l52-38z"/><path d="m2387 3315c-332-63-598-264-742-560-83-170-100-245-100-450 0-146 4-182 23-255 48-175 141-336 267-463 343-345 881-403 1281-138 223 148 367 351 441 621 13 50 17 104 18 235 0 205-16 280-100 450-131 269-372 466-660 541-127 33-312 41-428 19zm342-205c319-65 572-321 637-643 23-110 15-294-16-392-123-388-496-635-882-586-200 26-343 97-488 241-79 78-104 111-142 185-70 137-89 209-95 356-4 98-2 144 12 205 35 159 112 298 228 413 80 78 129 113 232 161 166 79 331 98 514 60z"/></g></svg>
			@endif
			<div class="foto1"><h1 class="text-uppercase" style="margin-top:1px;">Galeri Foto</h1></div>
			<div class="foto2"><h2 class="text-uppercase">Galeri</h2><h1 class="text-uppercase">Foto</h1></div>
		</div>
	</div>
	<div class="gallery-view">
	<div class="gallery-inner">
		<div class="gridcolumn">
			<div class="galmain imagebg brd-radius7">
				<div class="carousel gmain" data-flickity='{"pageDots": false, "autoPlay": false, "cellAlign": "left", "wrapAround": true }'>
					@foreach ($w_gal as $data)
						<div class="carousel-cell">
							<a href="{{ site_url("galeri/$data[id]") }}">
							<div class="image-gallery brd-radius7">
							<div class="imagefull">
								@if (is_file(LOKASI_GALERI . "sedang_" . $data['gambar']))
									<img src="{{ AmbilGaleri($data['gambar'],'sedang') }}" loading="lazy">
								@endif
							</div>
							<div class="title-bottom to-center">
								<h2>{{ $data['nama'] }}</h2>
							</div>
							</div>
							</a>
						</div>
					@endforeach
				</div>
			</div>
			<div class="galnav">
				<div class="carousel gnav" data-flickity='{ "asNavFor": ".gmain", "cellAlign": "left", "contain": true, "pageDots": false, "autoPlay": false, "wrapAround": true }'>
					@foreach ($w_gal as $data)
						<div class="carousel-cell">
							<div class="image-gallery brd-radius7">
							<div class="imagefull">
								@if (is_file(LOKASI_GALERI . "sedang_" . $data['gambar']))
									<img src="{{ AmbilGaleri($data['gambar'],'sedang') }}" loading="lazy">
								@endif
							</div>
							<div class="title-bottom to-center">
								<svg viewBox="0 0 24 24">
								<path d="M4,4H7L9,2H15L17,4H20A2,2 0 0,1 22,6V18A2,2 0 0,1 20,20H4A2,2 0 0,1 2,18V6A2,2 0 0,1 4,4M12,7A5,5 0 0,0 7,12A5,5 0 0,0 12,17A5,5 0 0,0 17,12A5,5 0 0,0 12,7M12,9A3,3 0 0,1 15,12A3,3 0 0,1 12,15A3,3 0 0,1 9,12A3,3 0 0,1 12,9Z" />
								</svg>
							</div>
							</div>
						</div>
					@endforeach
				</div>
				<div class="galnav-bg"></div>
			</div>
		</div>
	</div>
	</div>
</div>
</div>
</div>