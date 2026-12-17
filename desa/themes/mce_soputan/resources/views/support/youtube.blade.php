@php $yt1 = theme_config('yt1', ''); @endphp
@php $yt2 = theme_config('yt2', ''); @endphp
@php $yt3 = theme_config('yt3', ''); @endphp
@php $yt4 = theme_config('yt4', ''); @endphp


<div class="cbp-section">	
<div class="cbp-so cbp-so-top">
	<div class="gallery-col-bg brd-radius7"></div>
	<div class="gallery-head cflex">
		<div class="gallery-head-inner bggradient cflex">
			<svg viewBox="0 0 24 24"><path d="M18,14.5V11A1,1 0 0,0 17,10H16C18.24,8.39 18.76,5.27 17.15,3C15.54,0.78 12.42,0.26 10.17,1.87C9.5,2.35 8.96,3 8.6,3.73C6.25,2.28 3.17,3 1.72,5.37C0.28,7.72 1,10.8 3.36,12.25C3.57,12.37 3.78,12.5 4,12.58V21A1,1 0 0,0 5,22H17A1,1 0 0,0 18,21V17.5L22,21.5V10.5L18,14.5M13,4A2,2 0 0,1 15,6A2,2 0 0,1 13,8A2,2 0 0,1 11,6A2,2 0 0,1 13,4M6,6A2,2 0 0,1 8,8A2,2 0 0,1 6,10A2,2 0 0,1 4,8A2,2 0 0,1 6,6Z" /></svg>
			<h1 class="text-uppercase" style="margin-top:1px;">Galeri Video</h1>
		</div>
	</div>
	<div class="gallery-inner youtube-video">
		<div class="carousel" data-flickity='{"pageDots": false, "autoPlay": false, "cellAlign": "left", "groupCells": true, "contain": true, "wrapAround": false }'>
			@if ($yt1)
			<div class="carousel-cell" data-toggle="modal" data-target="#modyt1">
				<div class="image-gallery imagefull brd-radius7">
					<img src="https://img.youtube.com/vi/{{ $yt1 }}/mqdefault.jpg" alt="Video">
					<div class="video-cover cflex brd-radius7 trans-def">
						<svg viewBox="0 0 24 24"><path d="M10 16.5L16 12L10 7.5M22 12C22 6.46 17.54 2 12 2C10.83 2 9.7 2.19 8.62 2.56L9.32 4.5C10.17 4.16 11.06 3.97 12 3.97C16.41 3.97 20.03 7.59 20.03 12C20.03 16.41 16.41 20.03 12 20.03C7.59 20.03 3.97 16.41 3.97 12C3.97 11.06 4.16 10.12 4.5 9.28L2.56 8.62C2.19 9.7 2 10.83 2 12C2 17.54 6.46 22 12 22C17.54 22 22 17.54 22 12M5.47 3.97C6.32 3.97 7 4.68 7 5.47C7 6.32 6.32 7 5.47 7C4.68 7 3.97 6.32 3.97 5.47C3.97 4.68 4.68 3.97 5.47 3.97Z" /></svg>
					</div>
				</div>
			</div>
			@endif
			@if ($yt2)
			<div class="carousel-cell" data-toggle="modal" data-target="#modyt2">
				<div class="image-gallery imagefull brd-radius7">
					<img src="https://img.youtube.com/vi/{{ $yt2 }}/mqdefault.jpg" alt="Video">
					<div class="video-cover cflex brd-radius7 trans-def">
						<svg viewBox="0 0 24 24"><path d="M10 16.5L16 12L10 7.5M22 12C22 6.46 17.54 2 12 2C10.83 2 9.7 2.19 8.62 2.56L9.32 4.5C10.17 4.16 11.06 3.97 12 3.97C16.41 3.97 20.03 7.59 20.03 12C20.03 16.41 16.41 20.03 12 20.03C7.59 20.03 3.97 16.41 3.97 12C3.97 11.06 4.16 10.12 4.5 9.28L2.56 8.62C2.19 9.7 2 10.83 2 12C2 17.54 6.46 22 12 22C17.54 22 22 17.54 22 12M5.47 3.97C6.32 3.97 7 4.68 7 5.47C7 6.32 6.32 7 5.47 7C4.68 7 3.97 6.32 3.97 5.47C3.97 4.68 4.68 3.97 5.47 3.97Z" /></svg>
					</div>
				</div>
			</div>
			@endif
			@if ($yt3)
			<div class="carousel-cell" data-toggle="modal" data-target="#modyt3">
				<div class="image-gallery imagefull brd-radius7">
					<img src="https://img.youtube.com/vi/{{ $yt3 }}/mqdefault.jpg" alt="Video">
					<div class="video-cover cflex brd-radius7 trans-def">
						<svg viewBox="0 0 24 24"><path d="M10 16.5L16 12L10 7.5M22 12C22 6.46 17.54 2 12 2C10.83 2 9.7 2.19 8.62 2.56L9.32 4.5C10.17 4.16 11.06 3.97 12 3.97C16.41 3.97 20.03 7.59 20.03 12C20.03 16.41 16.41 20.03 12 20.03C7.59 20.03 3.97 16.41 3.97 12C3.97 11.06 4.16 10.12 4.5 9.28L2.56 8.62C2.19 9.7 2 10.83 2 12C2 17.54 6.46 22 12 22C17.54 22 22 17.54 22 12M5.47 3.97C6.32 3.97 7 4.68 7 5.47C7 6.32 6.32 7 5.47 7C4.68 7 3.97 6.32 3.97 5.47C3.97 4.68 4.68 3.97 5.47 3.97Z" /></svg>
					</div>
				</div>
			</div>
			@endif
			@if ($yt4)
			<div class="carousel-cell" data-toggle="modal" data-target="#modyt4">
				<div class="image-gallery imagefull brd-radius7">
					<img src="https://img.youtube.com/vi/{{ $yt4 }}/mqdefault.jpg" alt="Video">
					<div class="video-cover cflex brd-radius7 trans-def">
						<svg viewBox="0 0 24 24"><path d="M10 16.5L16 12L10 7.5M22 12C22 6.46 17.54 2 12 2C10.83 2 9.7 2.19 8.62 2.56L9.32 4.5C10.17 4.16 11.06 3.97 12 3.97C16.41 3.97 20.03 7.59 20.03 12C20.03 16.41 16.41 20.03 12 20.03C7.59 20.03 3.97 16.41 3.97 12C3.97 11.06 4.16 10.12 4.5 9.28L2.56 8.62C2.19 9.7 2 10.83 2 12C2 17.54 6.46 22 12 22C17.54 22 22 17.54 22 12M5.47 3.97C6.32 3.97 7 4.68 7 5.47C7 6.32 6.32 7 5.47 7C4.68 7 3.97 6.32 3.97 5.47C3.97 4.68 4.68 3.97 5.47 3.97Z" /></svg>
					</div>
				</div>
			</div>
			@endif
		</div>
	</div>
</div>
</div>

<div class="modal video fade" id="modyt1" role="dialog" aria-labelledby="Video" aria-hidden="true">
  <div class="modal-dialog" role="document">
	<div class="relhid">
		<div class="img-wide">
			<iframe class="video-view" src="https://www.youtube.com/embed/{{ $yt1 }}?controls=1&mute=1&loop=1&playlist={{ $yt1 }}" frameborder="0"></iframe>
		</div>
	</div>
	<div class="relhid cflex mt10">
		<div class="btn custombtn btn-medium bggradient brd-radius7 cflex " data-dismiss="modal" aria-label="Close">
			<svg viewBox="0 0 24 24"><path d="M19,6.41L17.59,5L12,10.59L6.41,5L5,6.41L10.59,12L5,17.59L6.41,19L12,13.41L17.59,19L19,17.59L13.41,12L19,6.41Z" /></svg>
		</div>
	</div>
  </div>
</div>
<div class="modal video fade" id="modyt2" role="dialog" aria-labelledby="Video" aria-hidden="true">
  <div class="modal-dialog" role="document">
	<div class="relhid">
		<div class="img-wide">
			<iframe class="video-view" src="https://www.youtube.com/embed/{{ $yt2 }}?controls=1&mute=1&loop=1&playlist={{ $yt2 }}" frameborder="0"></iframe>
		</div>
	</div>
	<div class="relhid cflex mt10">
		<div class="btn custombtn btn-medium bggradient brd-radius7 cflex " data-dismiss="modal" aria-label="Close">
			<svg viewBox="0 0 24 24"><path d="M19,6.41L17.59,5L12,10.59L6.41,5L5,6.41L10.59,12L5,17.59L6.41,19L12,13.41L17.59,19L19,17.59L13.41,12L19,6.41Z" /></svg>
		</div>
	</div>
  </div>
</div>
<div class="modal video fade" id="modyt3" role="dialog" aria-labelledby="Video" aria-hidden="true">
  <div class="modal-dialog" role="document">
	<div class="relhid">
		<div class="img-wide">
			<iframe class="video-view" src="https://www.youtube.com/embed/{{ $yt3 }}?controls=1&mute=1&loop=1&playlist={{ $yt3 }}" frameborder="0"></iframe>
		</div>
	</div>
	<div class="relhid cflex mt10">
		<div class="btn custombtn btn-medium bggradient brd-radius7 cflex " data-dismiss="modal" aria-label="Close">
			<svg viewBox="0 0 24 24"><path d="M19,6.41L17.59,5L12,10.59L6.41,5L5,6.41L10.59,12L5,17.59L6.41,19L12,13.41L17.59,19L19,17.59L13.41,12L19,6.41Z" /></svg>
		</div>
	</div>
  </div>
</div>
<div class="modal video fade" id="modyt4" role="dialog" aria-labelledby="Video" aria-hidden="true">
  <div class="modal-dialog" role="document">
	<div class="relhid">
		<div class="img-wide">
			<iframe class="video-view" src="https://www.youtube.com/embed/{{ $yt4 }}?controls=1&mute=1&loop=1&playlist={{ $yt4 }}" frameborder="0"></iframe>
		</div>
	</div>
	<div class="relhid cflex mt10">
		<div class="btn custombtn btn-medium bggradient brd-radius7 cflex " data-dismiss="modal" aria-label="Close">
			<svg viewBox="0 0 24 24"><path d="M19,6.41L17.59,5L12,10.59L6.41,5L5,6.41L10.59,12L5,17.59L6.41,19L12,13.41L17.59,19L19,17.59L13.41,12L19,6.41Z" /></svg>
		</div>
	</div>
  </div>
</div>