
<div class="panel-thin">
	<div class="head-panel lflex">
		<h1>Media Sosial {{ ucwords(setting('sebutan_desa')) }}</h1>
		<div class="panel-close cflex" onclick="socialClose()">
			<svg viewBox="0 0 24 24"><path d="M19,6.41L17.59,5L12,10.59L6.41,5L5,6.41L10.59,12L5,17.59L6.41,19L12,13.41L17.59,19L19,17.59L13.41,12L19,6.41Z" /></svg>
		</div>
	</div>
	<div class="data-panel">
	<div class="scrollbar" id="style-3">
	<div class="relhid panel-padding">
		<div class="relhid pt20 pb20">
			<div class="medsos mt20">
				<h3>Media Sosial<br/>{{ ucwords(setting('sebutan_desa')) }} {{ ucwords($desa['nama_desa']) }} {{ ucwords(setting('sebutan_kecamatan')) }} {{ ucwords($desa['nama_kecamatan']) }}, {{ ucwords(setting('sebutan_kabupaten')) }} {{ ucwords($desa['nama_kabupaten']) }}</h3>
				<div class="cflex">
				<div>
				@foreach ($sosmed as $data)
					@if (!empty($data["link"]))
						<div class="mt15">
						<a href="{{ $data['link'] }}" rel="noopener noreferrer" target="_blank">
						<div class="lflex">
							<img src="{{ $data['icon'] }}" alt="{{ $data['nama'] }}">
							<p>{{ $data['nama'] }}</p>
						</div>	
						</a>
						</div>	
					@endif
				@endforeach
				</div>	
				</div>
			</div>
		</div>
	</div>
	</div>
	</div>
</div>