
<div class="relhid populer">
	<div class="head-module-small"><h1>POPULER</h1></div>
	@foreach (['populer' => 'arsip_populer'] as $jenis => $jenis_arsip)
		@foreach ($$jenis_arsip as $arsip)
		<div class="cbp-section">	
		<div class="cbp-so cbp-so-top">
			<a href="{{ site_url('artikel/' . buat_slug($arsip)) }}">
						<div class="small-row">
						<div class="gridcolumn">
							<div class="small-content-image">
								<div class="small-image image-cover brd-radius7">
									@if (is_file(LOKASI_FOTO_ARTIKEL . 'kecil_' . $arsip['gambar']))
										<img src="{{ base_url(LOKASI_FOTO_ARTIKEL . 'kecil_' . $arsip['gambar']) }}" loading="lazy">
									 @else
										<img src="{{ base_url(theme_path() . '/assets/images/no-image.webp') }}" loading="lazy">
									@endif
								</div>
							</div>
							<div class="small-content-title">
								<div class="difle-l">
									<div class="content-info difle-l"><p><i class="fa fa-calendar"></i>{{ tgl_indo($arsip['tgl_upload']) }}</p></div>
									<div class="content-info difle-l"><p><i class="fa fa-eye"></i>{{ hit($arsip['hit']) }}</p></div>
								</div>
								<h2>{{ $arsip['judul'] }}</h2>
							</div>
						</div>
						</div>
						</a>
				</div>
			</div>		
		@endforeach
	@endforeach
</div>