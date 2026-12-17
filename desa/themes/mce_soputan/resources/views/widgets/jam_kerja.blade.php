<div class="cbp-section">	
<div class="cbp-so cbp-so-top">
<div class="jamkerja boxshadow-white brd-radius7">
	<div class="relhid head-jamkerja cflex">
		<h1 class="text-uppercase">Jam Kerja</h1>
	</div>
	<div class="relhid">
	@if ($jam_kerja)
		<table class="table table-jamkerja" style="width:100%;border-top:none!important;margin:0;">
			<thead>
				<tr>
					<th style="text-align:center;">Hari</th>
					<th style="text-align:center;">Mulai</th>
					<th style="text-align:center;">Selesai</th>
				</tr>
			</thead>
			<tbody>
			@foreach ($jam_kerja as $value)
			<tr>
				<td style="text-align:center;border-left:none;">{{ $value->nama_hari }}</td>
				@if ($value->status)
					<td style="text-align:center;">{{ $value->jam_masuk }}</td>
					<td style="text-align:center;">{{ $value->jam_keluar }}</td>
				@else
					<td colspan="2" class="csecondary" style="text-align:center;">Libur</td>
				@endif
					</tr>
			@endforeach
			</tbody>
		</table>
	@else
		<table class="table table-jamkerja" style="width:100%;border-top:none!important;margin:0;">
			<thead>
				<tr>
					<th style="text-align:center;">Hari</th>
					<th style="text-align:center;">Mulai</th>
					<th style="text-align:center;">Selesai</th>
				</tr>
			</thead>
			<tbody>
				<tr>
					<td style="text-align:center;border-left:none;">Senin</td><td style="text-align:center;">08.00</td><td style="text-align:center;">16.00</td>
				</tr>
				<tr>
					<td style="text-align:center;border-left:none;">Selasa</td><td style="text-align:center;">08.00</td><td style="text-align:center;">16.00</td>
				</tr>
				<tr>
					<td style="text-align:center;border-left:none;">Rabu</td><td style="text-align:center;">08.00</td><td style="text-align:center;">16.00</td>
				</tr>
				<tr>
					<td style="text-align:center;border-left:none;">Kamis</td><td style="text-align:center;">08.00</td><td style="text-align:center;">16.00</td>
				</tr>
				<tr>
					<td style="text-align:center;border-left:none;">Jum'at</td><td style="text-align:center;">08.00</td><td style="text-align:center;">16.00</td>
				</tr>
				<tr>
					<td style="text-align:center;border-left:none;">Sabtu</td><td class="csecondary to-center" colspan="2">Libur</td>
				</tr>
				<tr>
					<td style="text-align:center;border-left:none;">Minggu</td><td class="csecondary to-center" colspan="2">Libur</td>
				</tr>
			</tbody>
		</table>
	@endif
	</div>
</div>
</div>
</div>