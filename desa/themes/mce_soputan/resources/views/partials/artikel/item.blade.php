
@if ($single_artikel['id'])
@include('theme::commons.asset_highcharts')
<div class="blog-area">
<div id="printing">
	<div class="printonly">
		@include('theme::support/print_header')
	</div>
	<div class="headcontent mb15">
		<h1>{{ $single_artikel["judul"] }}</h1>
	</div>
	<div class="contentmeta lflex mb10">
		<div class="meta lflex">
			<svg viewBox="0 0 24 24"><path d="M19 3H18V1H16V3H8V1H6V3H5C3.9 3 3 3.9 3 5V19C3 20.1 3.9 21 5 21H9V19H5V9H19V19H15V21H19C20.1 21 21 20.1 21 19V5C21 3.9 20.1 3 19 3M5 7V5H19V7H5M12 12L8 16H11V22H13V16H16L12 12Z" /></svg><span>{{ $single_artikel['tgl_upload_local'] }}</span>
		</div>
		<div class="meta lflex">
			<svg viewBox="0 0 24 24"><path d="M12,4.5C7,4.5 2.73,7.61 1,12C2.73,16.39 7,19.5 12,19.5C12.36,19.5 12.72,19.5 13.08,19.45C13.03,19.13 13,18.82 13,18.5C13,17.94 13.08,17.38 13.24,16.84C12.83,16.94 12.42,17 12,17A5,5 0 0,1 7,12A5,5 0 0,1 12,7A5,5 0 0,1 17,12C17,12.29 16.97,12.59 16.92,12.88C17.58,12.63 18.29,12.5 19,12.5C20.17,12.5 21.31,12.84 22.29,13.5C22.56,13 22.8,12.5 23,12C21.27,7.61 17,4.5 12,4.5M12,9A3,3 0 0,0 9,12A3,3 0 0,0 12,15A3,3 0 0,0 15,12A3,3 0 0,0 12,9M18,14.5V17.5H15V19.5H18V22.5H20V19.5H23V17.5H20V14.5H18Z" /></svg><span>{{ hit($single_artikel['hit']) }} dibuka</span>
		</div>
		<div class="meta lflex">
			<svg viewBox="0 0 24 24"><path d="M21.5 9H16.5L18.36 7.14C16.9 5.23 14.59 4 12 4C7.58 4 4 7.58 4 12C4 13.83 4.61 15.5 5.64 16.85C6.86 15.45 9.15 14.5 12 14.5C14.85 14.5 17.15 15.45 18.36 16.85C19.39 15.5 20 13.83 20 12H22C22 17.5 17.5 22 12 22C6.5 22 2 17.5 2 12C2 6.5 6.5 2 12 2C15.14 2 17.95 3.45 19.78 5.72L21.5 4V9M12 20C13.9 20 15.64 19.34 17 18.24C16.36 17.23 14.45 16.5 12 16.5C9.55 16.5 7.64 17.23 7 18.24C8.36 19.34 10.1 20 12 20M12 6C13.93 6 15.5 7.57 15.5 9.5C15.5 11.43 13.93 13 12 13C10.07 13 8.5 11.43 8.5 9.5C8.5 7.57 10.07 6 12 6M12 8C11.17 8 10.5 8.67 10.5 9.5C10.5 10.33 11.17 11 12 11C12.83 11 13.5 10.33 13.5 9.5C13.5 8.67 12.83 8 12 8Z" /></svg><span>Admin : {{ $single_artikel['owner'] }}</span>
		</div>
	</div>
	@include('theme::partials.artikel.image')
	<div class="maintitle-content">
		@if ($single_artikel['dokumen'] != '' and is_file(LOKASI_DOKUMEN . $single_artikel['dokumen']))
		<div class="lampiran brd-radius7 mt15 plr-15 to-center">
			<div class="cflex mb10">
				<h2 class="backg-dark">Lampiran</h2>
			</div>	
			<h3>Nama dokumen lampiran yang disertai pada artikel</h3>
			<div class="cflex mt10">
				<a href="{{ ci_route('first.unduh_dokumen_artikel', $single_artikel['id']) }}"><div class="btn custombtn btnblock btn-medium bggradient cflex"><svg viewBox="0 0 24 24"><path d="M5,20H19V18H5M19,9H15V3H9V9H5L12,16L19,9Z" /></svg><p style="margin-left:5px;">Download</p></div></a>
			</div>
		</div>
		@endif
		@if ($single_artikel['tipe'] == 'agenda')
		<div class="flexcol mlr-min5 mt15">
			<div class="pageagenda column2-mlr5">
				<div class="flexcol mlr-min5">
					<div class="column2-mlr5 brdgrey-1 brd-radius7 mb10">
						<div class="agenda-box to-center p15">
							<svg viewBox="0 0 24 24"><path d="M21.7 13.35L20.7 14.35L18.65 12.35L19.65 11.35C19.85 11.14 20.19 11.13 20.42 11.35L21.7 12.63C21.89 12.83 21.89 13.15 21.7 13.35M12 18.94V21H14.06L20.12 14.88L18.07 12.88L12 18.94M5 19H10V21H5C3.9 21 3 20.11 3 19V5C3 3.9 3.9 3 5 3H6V1H8V3H16V1H18V3H19C20.11 3 21 3.9 21 5V9H5V19M5 5V7H19V5H5Z" /></svg>
							<p>Tanggal</p>
							<h3 class="mt5">{{ date('d M Y',strtotime($detail_agenda['tgl_agenda'])) }}</h3>
						</div>
					</div>
					<div class="column2-mlr5 brdgrey-1 brd-radius7 mb10">
						<div class="agenda-box to-center p15">
							<svg viewBox="0 0 24 24"><path d="M12,20A7,7 0 0,1 5,13A7,7 0 0,1 12,6A7,7 0 0,1 19,13A7,7 0 0,1 12,20M12,4A9,9 0 0,0 3,13A9,9 0 0,0 12,22A9,9 0 0,0 21,13A9,9 0 0,0 12,4M12.5,8H11V14L15.75,16.85L16.5,15.62L12.5,13.25V8M7.88,3.39L6.6,1.86L2,5.71L3.29,7.24L7.88,3.39M22,5.72L17.4,1.86L16.11,3.39L20.71,7.25L22,5.72Z" /></svg>
							<p>Jam</p>
							<h3 class="mt5">{{ date('H:i:s',strtotime($detail_agenda['tgl_agenda'])) }}</h3>
						</div>
					</div>
				</div>
			</div>
			<div class="pageagenda column2-mlr5 brdgrey-1 brd-radius7 mb10">
				<div class="relhid p15">
					<table class="table-agendapage">
						<tr>
							<td>
								<div class="lflex">
									<svg viewBox="0 0 24 24"><path d="M21.7,13.35L20.7,14.35L18.65,12.3L19.65,11.3C19.86,11.09 20.21,11.09 20.42,11.3L21.7,12.58C21.91,12.79 21.91,13.14 21.7,13.35M12,18.94L18.06,12.88L20.11,14.93L14.06,21H12V18.94M12,14C7.58,14 4,15.79 4,18V20H10V18.11L14,14.11C13.34,14.03 12.67,14 12,14M12,4A4,4 0 0,0 8,8A4,4 0 0,0 12,12A4,4 0 0,0 16,8A4,4 0 0,0 12,4Z" /></svg>Koordinator
								</div>
							</td>
							<td style="width:15px;text-align:center;padding-top:5px!important;">:</td><td style="padding-top:5px!important;">{{ $detail_agenda['koordinator_kegiatan'] }}</td>
						</tr>
						<tr>
							<td>
								<div class="lflex">
									<svg viewBox="0 0 24 24"><path d="M9 11.5C7.62 11.5 6.5 10.38 6.5 9S7.62 6.5 9 6.5 11.5 7.62 11.5 9 10.38 11.5 9 11.5M9 2C5.13 2 2 5.13 2 9C2 14.25 9 22 9 22S16 14.25 16 9C16 5.13 12.87 2 9 2M18 17L23 12L18 7V17Z" /></svg>Tempat/Lokasi
								</div>
							</td>
							<td style="width:15px;text-align:center;padding-top:5px!important;">:</td><td style="padding-top:5px!important;">{{ $detail_agenda['lokasi_kegiatan'] }}</td>
						</tr>
					</table>
				</div>
			</div>
		</div>
		@endif
		@if ($single_artikel["isi"])<div class="content-isi mt15">{!! $single_artikel["isi"] !!}</div>@endif
	</div>
	<div class="share cflex mt30">
		@php
		$share = [
		'link' => $single_artikel['url_slug'],
		'judul' => htmlspecialchars($single_artikel["judul"]),
		];
		@endphp
		@include('theme::commons.share', $share)
	</div>
	<div class="no-print">@include('theme::partials.artikel.comment')</div>
</div>
</div>
@endif
@include('theme::support.print')

