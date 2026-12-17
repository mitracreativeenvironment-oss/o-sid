
<div class="main-container">
<div class="runtext">
	<div class="runtext-head lflex">
			<svg viewBox="0 0 64 64"><path d="M36.989 42.439H27.01L23 2h18z"></path><ellipse cx="31.999" cy="54.354" rx="7.663" ry="7.646"></ellipse></svg>
			<span class="desktop-only" style="margin-right:5px;">Sekilas</span>Info
		</div>
	<div class="runtext-content brd-radius7">
		
		@if (!empty($teks_berjalan))
			<marquee onmouseover="this.stop()" onmouseout="this.start()">
					@foreach ($teks_berjalan as $teks)
						<span class="run-isi nowrap">
						{{ $teks['teks'] }}
						@if ($teks['tautan'])
							<a href="{{ $teks['tautan'] }}" rel="noopener noreferrer" title="Baca Selengkapnya">{{ $teks['judul_tautan'] }}</a>
						@endif
						</span>
					@endforeach
				</marquee>
		@else
			<marquee onmouseover="this.stop()" onmouseout="this.start()">
					<span class="run-isi nowrap">Selamat datang di {{ ucwords(setting('website_title')) }} {{ ucwords(setting('sebutan_desa')) }} {{ ucwords($desa['nama_desa']) }}</span><span class="run-isi nowrap">{{ ucwords(setting('sebutan_kecamatan')) }} {{ ucwords($desa['nama_kecamatan']) }}, {{ ucwords(setting('sebutan_kabupaten')) }} {{ ucwords($desa['nama_kabupaten']) }} Provinsi {{ $desa['nama_propinsi'] }}</span>
				</marquee>
		@endif
	</div>	
</div>
</div>
