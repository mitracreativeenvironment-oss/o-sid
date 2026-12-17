
<div class="panel-thin slideInUp">
	<div class="head-panel lflex">
		<h1>Agenda</h1>
		<div class="panel-close cflex" onclick="agendaClose()">
			<svg viewBox="0 0 24 24"><path d="M19,6.41L17.59,5L12,10.59L6.41,5L5,6.41L10.59,12L5,17.59L6.41,19L12,13.41L17.59,19L19,17.59L13.41,12L19,6.41Z" /></svg>
		</div>
	</div>
	<div class="data-panel">
	<div class="scrollbar" id="style-3">
		<div class="relhid panel-padding">
			<div class="relhid pt20 pb20">
				@php $merge = array_merge($hari_ini, $yad, $lama); @endphp
				@if (count($merge ?? []) > 0)
					
					@php $merge = array_merge($hari_ini, $yad); @endphp
					@if (count($merge ?? []) > 0)
					<div class="agenda-area mb15">
						<h2>Terjadwal</h2>
						@if (count($hari_ini ?? []) > 0)
						@foreach ($hari_ini as $agenda)
							<div class="agenda-small forhover">
								<a href="{{ site_url('artikel/'.buat_slug($agenda)) }}">
								<h3>{{ $agenda['judul'] }}</h3>
								<div class="agenda-title">
									<table class="table-agenda">
										<tr>
											<td>Tanggal</td><td style="text-align:center;width:15px;">:</td><td>{{ date('d M Y',strtotime($agenda['tgl_agenda'])) }}</td>
										</tr>
										<tr>
											<td>Jam</td><td style="text-align:center;width:15px;">:</td><td>{{ date('H:i:s',strtotime($agenda['tgl_agenda'])) }}</td>
										</tr>
										<tr>
											<td>Tempat</td><td style="text-align:center;width:15px;">:</td><td>{{ $agenda['lokasi_kegiatan'] }}</td>
										</tr>
									</table>
								</div>
								</a>
							</div>
						@endforeach
						@endif
						@if (count($yad ?? []) > 0)
						@foreach ($yad as $agenda)
							<div class="agenda-small forhover">
								<a href="{{ site_url('artikel/'.buat_slug($agenda)) }}">
								<h3>{{ $agenda['judul'] }}</h3>
								<div class="agenda-title">
									<table class="table-agenda">
										<tr>
											<td>Tanggal</td><td style="text-align:center;width:15px;">:</td><td>{{ date('d M Y',strtotime($agenda['tgl_agenda'])) }}</td>
										</tr>
										<tr>
											<td>Jam</td><td style="text-align:center;width:15px;">:</td><td>{{ date('H:i:s',strtotime($agenda['tgl_agenda'])) }}</td>
										</tr>
										<tr>
											<td>Tempat</td><td style="text-align:center;width:15px;">:</td><td>{{ $agenda['lokasi_kegiatan'] }}</td>
										</tr>
									</table>
								</div>
								</a>
							</div>
						@endforeach
						@endif
					</div>
					@endif
					
					@if (count($lama ?? []) > 0)
					<div class="agenda-area">
						<h2>Sebelumnya</h2>
						@foreach ($lama as $agenda)
							<div class="agenda-small forhover">
								<a href="{{ site_url('artikel/'.buat_slug($agenda)) }}">
								<h3>{{ $agenda['judul'] }}</h3>
								<div class="agenda-title">
									<table class="table-agenda">
										<tr>
											<td>Tanggal</td><td style="text-align:center;width:15px;">:</td><td>{{ date('d M Y',strtotime($agenda['tgl_agenda'])) }}</td>
										</tr>
										<tr>
											<td>Jam</td><td style="text-align:center;width:15px;">:</td><td>{{ date('H:i:s',strtotime($agenda['tgl_agenda'])) }}</td>
										</tr>
										<tr>
											<td>Tempat</td><td style="text-align:center;width:15px;">:</td><td>{{ $agenda['lokasi_kegiatan'] }}</td>
										</tr>
									</table>
								</div>
								</a>
							</div>
						@endforeach
					</div>				
					@endif
				@else
					<div class="mt20">	
					@include('theme::commons.not_found')
					</div>
				@endif
			</div>
		</div>
	</div>
	</div>
</div>