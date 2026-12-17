<div class="relhid">
	<table class="table-inventaris" style="width:100%;overflow:hidden;">
		<tr>
			<td style="width:45% !important;">Hari ini</td><td style="width:20px;text-align:center;">:</td><td>{{ number_format($statistik_pengunjung['hari_ini']) }}</td>
		</tr>
		<tr>
			<td style="width:45% !important;">Kemarin</td><td style="width:20px;text-align:center;">:</td><td>{{ number_format($statistik_pengunjung['kemarin']) }}</td>
		</tr>
		<tr>
			<td style="width:45% !important;">Total</td><td style="width:20px;text-align:center;">:</td><td>{{ number_format($statistik_pengunjung['total']) }}</td>
		</tr>
		<tr>
			<td style="width:45% !important;">OS Anda</td><td style="width:20px;text-align:center;">:</td><td>{{ $statistik_pengunjung['os'] }}</td>
		</tr>
		<tr>
			<td style="width:45% !important;">Browser Anda</td><td style="width:20px;text-align:center;">:</td><td>{{ $statistik_pengunjung['browser'] }}</td>
		</tr>
	</table>
</div>	