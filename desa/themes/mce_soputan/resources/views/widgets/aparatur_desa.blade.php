@php $sambutan = theme_config('sambutan', ''); @endphp
<div class="aparatur mt50">
	<div class="main-container">
	<div class="cbp-section">	
	<div class="cbp-so cbp-so-top">
		<div class="headmodule cflex">
			<h1 class="animation-title text-uppercase">Aparatur</h1>
		</div>
		<div class="perangkat-container brd-radius7">
			<div class="perangkat-inner">
			<div class="gridcolumn mlr-min15">
				<div class="leader">
					@foreach ($aparatur_desa['daftar_perangkat'] as $data)
					<div class="leader-single brd-radius7">
					<div class="gridcolumn mlr-min5">
						<div class="leader-image brd-radius7">
							<a href="{{ $data['foto'] }}" data-fancybox="images" data-caption="{{ $data['jabatan'] }}<br/>{{ $data['nama'] }}">
							<div class="image-leader-box brd-radius7">
							<div class="image-leader imagefull brd-radius7"><img src="{{ $data['foto'] }}" alt="{{ $data['nama'] }}" loading="lazy"></div></div>
							</a>
							<div class="mobile-only leader-title-mob to-center">
								<div class="cflex"><h2>{{ $data['nama'] }}</h2></div>
								<h3>{{ $data['jabatan'] }} {{ ucwords($desa['nama_desa']) }}</h3>
							</div>
						</div>
						<div class="leader-title displaygrid">
							<div class="aligntop desktop-only">
								<div class="lflex"><h2>{{ $data['nama'] }}</h2></div>
								<h3>{{ $data['jabatan'] }} {{ ucwords($desa['nama_desa']) }}</h3>
							</div>
							<div class="alignbottom">
								<div class="sambutan">
								<div class="icon-quote">
									<svg viewBox="0 0 16 16">
									<rect width="16" height="16" id="icon-bound" fill="none" />
									<path d="M16,3V1c-4.188,0-7,2.812-7,7v7h7V8h-5C11,4.916,12.916,3,16,3z M0,8v7h7V8H2c0-3.084,1.916-5,5-5V1C2.812,1,0,3.812,0,8z"/></svg>
								</div>
								@if (theme_config('sambutan'))
									<p>{{ $sambutan }}</p>
								@else
									<p>Selamat datang di {{ ucwords(setting('sebutan_desa')) }} {{ ucwords($desa['nama_desa']) }}, {{ ucwords(setting('sebutan_kecamatan')." ".$desa['nama_kecamatan']) }}, {{ ucwords(setting('sebutan_kabupaten')." ".$desa['nama_kabupaten']) }}. {{ ucwords(setting('sebutan_desa')) }} cerdas yang membangun masa depan. Kami berkomitmen meningkatkan kualitas pelayanan dan transparansi kepada masyarakat melalui teknologi dan inovasi.</p>
								@endif
								</div>
							</div>
						</div>
					</div>
					</div>
					@endforeach
				</div>
				<div class="staf">
					<div class="staf-inner">
					<div class="scrollbar" id="style-3">
					<div class="staf-inner-pd to-center">
					<div class="gridcolumn">
					@foreach ($aparatur_desa['daftar_perangkat'] as $data)
						<div class="staf-item">
						<a href="{{ $data['foto'] }}" data-fancybox="images" data-caption="{{ $data['jabatan'] }}<br/>{{ $data['nama'] }}">
							<div class="staf-image">
								<div class="imagefull"><img src="{{ $data['foto'] }}" alt="{{ $data['nama'] }}" loading="lazy"></div>
							</div>
							<div class="staf-title">
								<h2>{{ $data['jabatan'] }}</h2>
							</div>
						</a>	
						</div>
					@endforeach	
					</div>
					</div>
					</div>
					</div>
				</div>
			</div>
			</div>
		</div>
	</div>
	</div>
	</div>
</div>
