@include('theme::support.version')

<div class="information mt20">
	<h3>Selamat datang di<br/>{{ setting('website_title') . ' '.  $desa_title }} {{ ucwords(setting('sebutan_desa')) }} {{ ucwords($desa['nama_desa']) }}</h3>
	<p>{{ ucwords(setting('sebutan_desa')) }} {{ ucwords($desa['nama_desa']) }} berada di {{ ucwords(setting('sebutan_kecamatan')) }} 
		@if ($desa['nama_kecamatan'])
			{{ ucwords($desa['nama_kecamatan']) }}
		@else
			.........
		@endif, 
		{{ ucwords(setting('sebutan_kabupaten')) }} 
		@if ($desa['nama_kabupaten'])
			{{ ucwords($desa['nama_kabupaten']) }}
		@else
			.........
		@endif,
		Provinsi 
		@if ($desa['nama_propinsi'])
			{{ $desa['nama_propinsi'] }}.
		@else
		.........
		@endif dengan identitas daerah :
	</p>
	@include('theme::support.identitas')
	<div class="mt20">
	<p>Website ini menggunakan OpenSID {{ AmbilVersi() }} dan Tema SIDAK HaPe {{ THEME_VERSION }}</p>
	</div>
	<div class="headpanel lflex mt20">
		<a data-toggle="collapse" data-parent="#accordion2" href="#opensid">Sekilas OpenSID</a>
	</div>
	<div id="opensid" class="panel-collapse collapse">
		<div class="infoopen">
			<p><b>OpenSID</b> merupakan aplikasi bersifat Open Source. Dikembangkan oleh OpenDesa demi mendukung keterbukaan informasi dan digitalisasi Desa diseluruh Indonesia</p>
			<div class="lflex">
				<a class="lflex" href="https://opendesa.id/" target="blank"><svg viewBox="0 0 24 24"><path d="M8,5.14V19.14L19,12.14L8,5.14Z" /></svg><p style="margin:0;padding:0;">Website OpenDesa</p></a>
			</div>
			<div class="lflex">
			<a class="lflex" href="https://github.com/OpenSID/OpenSID" target="blank"><svg viewBox="0 0 24 24"><path d="M8,5.14V19.14L19,12.14L8,5.14Z" /></svg><p style="margin:0;padding:0;">Aplikasi OpenSID</p></a>
			</div>
		</div>
	</div>
</div>