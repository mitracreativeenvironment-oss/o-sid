<div class="print-header cflex">
	<img class="trans-h" src="{{ gambar_desa($desa['logo']) }}"/>
	<div>
	<h1>{{ ucwords(setting('sebutan_desa')) }} {{ ucwords($desa['nama_desa']) }}</h1>
	<p>{{ ucwords(setting('sebutan_kecamatan')." ".$desa['nama_kecamatan']) }}, {{ ucwords(setting('sebutan_kabupaten')." ".$desa['nama_kabupaten']) }}</p>
	</div>
</div>