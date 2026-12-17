
<div class="panel-thin">
	<div class="head-panel lflex">
		<h1>Arsip Berita & Artikel</h1>
		<div class="panel-close cflex" onclick="arsipClose()">
			<svg viewBox="0 0 24 24"><path d="M19,6.41L17.59,5L12,10.59L6.41,5L5,6.41L10.59,12L5,17.59L6.41,19L12,13.41L17.59,19L19,17.59L13.41,12L19,6.41Z" /></svg>
		</div>
	</div>
	<div class="data-panel">
	<div class="scrollbar" id="style-3">
	<div class="relhid panel-padding">
		<div class="relhid mb20">
		<ul role="tablist" class="nav nav-tabs custom-tabs cflex">
			<li class="active" role="presentation"><a data-toggle="tab" role="tab" aria-controls="home" href="#terkini" style="background:transparent!important;margin-top:20px!important;">Terbaru</a></li>
			<li role="presentation"><a data-toggle="tab" role="tab" aria-controls="messages" href="#populer" style="background:transparent!important;margin-top:20px!important;">Populer</a></li>
			<li role="presentation"><a data-toggle="tab" role="tab" aria-controls="messages" href="#acak" style="background:transparent!important;margin-top:20px!important;">Acak</a></li>
		</ul>
		<div class="tab-content">
		@foreach (['terkini' => 'arsip_terkini', 'populer' => 'arsip_populer', 'acak' => 'arsip_acak'] as $jenis => $jenis_arsip)
			<div id="{{ $jenis }}" class="tab-pane fade in @if ($jenis == 'terkini') active @endif" role="tabpanel">
				@foreach ($$jenis_arsip as $arsip)
					<a href="{{ site_url('artikel/' . buat_slug($arsip)) }}">
					<div class="small-row">
					<div class="gridcolumn">
						<div class="small-content-image">
							<div class="small-image imagefull">
								@if (is_file(LOKASI_FOTO_ARTIKEL . 'kecil_' . $arsip['gambar']))
									<img src="{{ base_url(LOKASI_FOTO_ARTIKEL . 'kecil_' . $arsip['gambar']) }}" loading="lazy">
								 @else
									<img src="{{ base_url(theme_path() . '/assets/images/no-image.webp') }}" loading="lazy">
								@endif
							</div>
						</div>
						<div class="small-content-title">
							<div class="arsip-meta lflex">
								<div class="content-info lflex"><p><i class="fa fa-calendar"></i>{{ tgl_indo($arsip['tgl_upload']) }}</p></div>
								<div class="content-info lflex"><p><i class="fa fa-eye"></i>{{ hit($arsip['hit']) }}</p></div>
							</div>
							<h2>{{ $arsip['judul'] }}</h2>
						</div>
					</div>
					</div>
					</a>
				@endforeach
			</div>
		@endforeach	
		</div>
		</div>
	</div>
	</div>
	</div>
</div>