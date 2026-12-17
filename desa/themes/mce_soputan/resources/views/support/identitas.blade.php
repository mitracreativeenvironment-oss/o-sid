
<table class="table-identitas">
	<tr>
		<td>Kode {{ ucwords(setting('sebutan_desa')) }}</td><td style="width:15px;text-align:center;">:</td><td>{{ $desa['kode_desa'] }}</td>
	</tr>
	<tr>
		<td>Kode {{ ucwords(setting('sebutan_kecamatan')) }}</td><td style="width:15px;text-align:center;">:</td><td>{{ $desa['kode_kecamatan'] }}</td>
	</tr>
	<tr>
		<td>Kode {{ ucwords(setting('sebutan_kabupaten')) }}</td><td style="width:15px;text-align:center;">:</td><td>{{ $desa['kode_kabupaten'] }}</td>
	</tr>
	<tr>
		<td>Kode Provinsi</td><td style="width:15px;text-align:center;">:</td><td>{{ $desa['kode_propinsi'] }}</td>
	</tr>
</table>