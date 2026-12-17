@extends('theme::layouts.' . $layout)

@section('content')
<div class="pagestyle">
	<div class="header trans-h">
		<div class="headerbg trans-h">
			@if ($single_artikel['gambar'] != '' and is_file(LOKASI_FOTO_ARTIKEL . "sedang_" . $single_artikel['gambar']))
				<div class="headerbg-image trans-h" style="background-image: url('{{ AmbilFotoArtikel($single_artikel['gambar'], 'sedang') }}');"></div>
			@else	
				<div class="headerbg-image trans-h" style="background-image: url('{{ base_url(theme_path() . '/assets/images/head/artikel.webp') }}');"></div>
			@endif	
		</div>
		@include('theme::partials.header')
	</div>
	<div class="pagehead headsmall">
		@include('theme::support.pagegraph')
		<div class="pagehead-title cflex">
			<img class="trans-def" src="{{ base_url(theme_path() . '/assets/images/icon/arsip.webp') }}" loading="lazy">
			<h2 class="animation-title">Berita & Artikel</h2>
		</div>
	</div>
	<div class="pagedata mt30">
	<div id="printing">
		<div class="printonly">
			@include('theme::support.print_header')
		</div>
		<div class="main-container">
			<div class="headcontent mb20">
				<h1>{{ $single_artikel["judul"] }}</h1>
			</div>
			<div class="container-sticky">
				<div class="stickyside-left no-print">
					<div class="stickyside-top">
						<div class="date-left">
							<div class="date-number cflex">{{ date('d',strtotime($single_artikel['tgl_upload_local'])) }}</div>
							<p>{{ date('M',strtotime($single_artikel['tgl_upload_local'])) }}</br>{{ date('Y',strtotime($single_artikel['tgl_upload_local'])) }}</p>
						</div>
						<div class="view-left">
							<svg viewBox="0 0 24 24"><path d="M20,18.69L12.7,22.74C12.2,23 11.7,23 11.2,22.74L4,18.69L17.05,5.54L17.4,5.44C17.7,5.44 17.87,5.57 17.9,5.84L20,18.69M9.35,5.74L4.8,13.29L6.7,1.34C6.73,1.07 6.9,0.94 7.2,0.94C7.4,0.94 7.53,1 7.6,1.19L9.75,5.14L9.35,5.74M13.85,7L4.3,16.59L11.55,4.29C11.65,4.09 11.8,4 12,4C12.2,4 12.33,4.09 12.4,4.29L13.85,7Z" /></svg>
							<p>Dibuka<br/>{{ hit($single_artikel['hit']) }}</p>
						</div>
						<div class="share-left">
							@php
							$share = [
							'link' => $single_artikel['url_slug'],
							'judul' => htmlspecialchars($single_artikel["judul"]),
							];
							@endphp
							@include('theme::commons.share', $share)
						</div>
					</div>
				</div>	
				<div class="stickymain">
					<div class="stickymain-margin">
						<div class="meta-container mb20">
							<div class="mobile-only">
							<div class="content-info lflex mobile-flex">
								<svg viewBox="0 0 24 24"><path d="M19 3H18V1H16V3H8V1H6V3H5C3.9 3 3 3.9 3 5V19C3 20.1 3.9 21 5 21H9V19H5V9H19V19H15V21H19C20.1 21 21 20.1 21 19V5C21 3.9 20.1 3 19 3M5 7V5H19V7H5M12 12L8 16H11V22H13V16H16L12 12Z" /></svg><p>{{ $single_artikel['tgl_upload_local'] }}</p>
							</div>
							<div class="content-info lflex mobile-flex">
								<svg viewBox="0 0 24 24"><path d="M12,4.5C7,4.5 2.73,7.61 1,12C2.73,16.39 7,19.5 12,19.5C12.36,19.5 12.72,19.5 13.08,19.45C13.03,19.13 13,18.82 13,18.5C13,17.94 13.08,17.38 13.24,16.84C12.83,16.94 12.42,17 12,17A5,5 0 0,1 7,12A5,5 0 0,1 12,7A5,5 0 0,1 17,12C17,12.29 16.97,12.59 16.92,12.88C17.58,12.63 18.29,12.5 19,12.5C20.17,12.5 21.31,12.84 22.29,13.5C22.56,13 22.8,12.5 23,12C21.27,7.61 17,4.5 12,4.5M12,9A3,3 0 0,0 9,12A3,3 0 0,0 12,15A3,3 0 0,0 15,12A3,3 0 0,0 12,9M18,14.5V17.5H15V19.5H18V22.5H20V19.5H23V17.5H20V14.5H18Z" /></svg><p>{{ hit($single_artikel['hit']) }} dibuka</p>
							</div>
							</div>
							<div class="content-info lflex">
								<svg viewBox="0 0 24 24"><path d="M21.5 9H16.5L18.36 7.14C16.9 5.23 14.59 4 12 4C7.58 4 4 7.58 4 12C4 13.83 4.61 15.5 5.64 16.85C6.86 15.45 9.15 14.5 12 14.5C14.85 14.5 17.15 15.45 18.36 16.85C19.39 15.5 20 13.83 20 12H22C22 17.5 17.5 22 12 22C6.5 22 2 17.5 2 12C2 6.5 6.5 2 12 2C15.14 2 17.95 3.45 19.78 5.72L21.5 4V9M12 20C13.9 20 15.64 19.34 17 18.24C16.36 17.23 14.45 16.5 12 16.5C9.55 16.5 7.64 17.23 7 18.24C8.36 19.34 10.1 20 12 20M12 6C13.93 6 15.5 7.57 15.5 9.5C15.5 11.43 13.93 13 12 13C10.07 13 8.5 11.43 8.5 9.5C8.5 7.57 10.07 6 12 6M12 8C11.17 8 10.5 8.67 10.5 9.5C10.5 10.33 11.17 11 12 11C12.83 11 13.5 10.33 13.5 9.5C13.5 8.67 12.83 8 12 8Z" /></svg><p>Admin : {{ $single_artikel['owner'] }}</p>
							</div>
						</div>
						@include('theme::partials.artikel.image')
						
						@if ($single_artikel['dokumen'] != '' and is_file(LOKASI_DOKUMEN . $single_artikel['dokumen']))
							<div class="lampiran mb20">
								<div class="cflex">
									<h2>Lampiran</h2>
									<h3>{{ $single_artikel['link_dokumen'] }}</h3>
								</div>
								<div class="relhid cflex mt10">
								<a href="{{ ci_route('first.unduh_dokumen_artikel', $single_artikel['id']) }}"><div class="btn custombtn btnblock btn-medium bggradient cflex"><svg viewBox="0 0 24 24"><path d="M5,20H19V18H5M19,9H15V3H9V9H5L12,16L19,9Z" /></svg><p style="margin-left:5px;">Download File</p></div></a>
								</div>
							</div>
						@endif
						
						@if ($single_artikel['tipe'] == 'agenda')
							<div class="gridcolumn mlr-min5 mb20">
								<div class="agenda-box">
									<svg viewBox="0 0 24 24"><path d="M21.7 13.35L20.7 14.35L18.65 12.35L19.65 11.35C19.85 11.14 20.19 11.13 20.42 11.35L21.7 12.63C21.89 12.83 21.89 13.15 21.7 13.35M12 18.94V21H14.06L20.12 14.88L18.07 12.88L12 18.94M5 19H10V21H5C3.9 21 3 20.11 3 19V5C3 3.9 3.9 3 5 3H6V1H8V3H16V1H18V3H19C20.11 3 21 3.9 21 5V9H5V19M5 5V7H19V5H5Z" /></svg>
									<p>Tanggal</p>
									<h3 class="mt5">{{ date('d M Y',strtotime($detail_agenda['tgl_agenda'])) }}</h3>
								</div>
								<div class="agenda-box">
									<svg viewBox="0 0 24 24"><path d="M12,20A7,7 0 0,1 5,13A7,7 0 0,1 12,6A7,7 0 0,1 19,13A7,7 0 0,1 12,20M12,4A9,9 0 0,0 3,13A9,9 0 0,0 12,22A9,9 0 0,0 21,13A9,9 0 0,0 12,4M12.5,8H11V14L15.75,16.85L16.5,15.62L12.5,13.25V8M7.88,3.39L6.6,1.86L2,5.71L3.29,7.24L7.88,3.39M22,5.72L17.4,1.86L16.11,3.39L20.71,7.25L22,5.72Z" /></svg>
									<p>Jam</p>
									<h3 class="mt5">{{ date('H:i:s',strtotime($detail_agenda['tgl_agenda'])) }}</h3>
								</div>
								<div class="agenda-box">
									<svg viewBox="0 0 24 24"><path d="M12 4C14.2 4 16 5.8 16 8C16 10.1 13.9 13.5 12 15.9C10.1 13.4 8 10.1 8 8C8 5.8 9.8 4 12 4M12 2C8.7 2 6 4.7 6 8C6 12.5 12 19 12 19S18 12.4 18 8C18 4.7 15.3 2 12 2M12 6C10.9 6 10 6.9 10 8S10.9 10 12 10 14 9.1 14 8 13.1 6 12 6M20 19C20 21.2 16.4 23 12 23S4 21.2 4 19C4 17.7 5.2 16.6 7.1 15.8L7.7 16.7C6.7 17.2 6 17.8 6 18.5C6 19.9 8.7 21 12 21S18 19.9 18 18.5C18 17.8 17.3 17.2 16.2 16.7L16.8 15.8C18.8 16.6 20 17.7 20 19Z" /></svg>
									<p>Tempat</p>
									<h3 class="mt5">{{ $detail_agenda['lokasi_kegiatan'] }}</h3>
								</div>
								<div class="agenda-box cflex mt10">
									<p>Koordinator :</p>
									<h3 style="margin-left:5px;">{{ $detail_agenda['koordinator_kegiatan'] }}</h3>
								</div>
							</div>
						@endif
						@if ($single_artikel["isi"])<div class="content-isi">{!! $single_artikel["isi"] !!}</div>@endif
						<div class="mobile-only">
						<div class="share cflex mt40 mobile-flex no-print" style="width:100%;">
							@php
							$share = [
							'link' => $single_artikel['url_slug'],
							'judul' => htmlspecialchars($single_artikel["judul"]),
							];
							@endphp
							@include('theme::commons.share', $share)
						</div>
						</div>
						<div class="no-print">@include('theme::partials.artikel.comment')</div>
					</div>
				</div>
				<div class="stickyside-right no-print">
					<div class="stickyside-top">
					@include('theme::partials.artikel.sidebar')
					</div>
				</div>				
			</div>
		</div>
	</div>
	</div>
</div>
@include('theme::support.print')
@endsection

    