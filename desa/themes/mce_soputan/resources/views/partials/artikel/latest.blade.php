
<div class="main-container">
	@if ($artikel->count() > 0)
		<div class="gridcolumn mlr-min10">
			@foreach ($artikel as $post)
				<div class="latest-col displaygrid brd-radius7">
					<div class="cbp-section">	
					<div class="cbp-so cbp-so-top">
					<div class="aligntop">
					<div class="latest-row brd-radius7">
					<div class="latest-image brd-radius7">
						<div class="latest-image-box trans-h">
						<div class="imageblog imagefull brd-radius7">
						@if (is_file(LOKASI_FOTO_ARTIKEL.'kecil_'.$post['gambar']))
							<img src="{{ AmbilFotoArtikel($post['gambar'], 'kecil') }}" loading="lazy">
						@else
							<img src="{{ base_url(theme_path() . '/assets/images/no-image.webp') }}" loading="lazy">
						@endif
						</div>
						</div>
					</div>
					<div class="latest-title">
						<div class="gridcolumn">
							<div class="latest-info to-center">
								<h3>{{ date('d',strtotime($post['tgl_upload'])) }}</h3>
								<p>{{ date('M',strtotime($post['tgl_upload'])) }}</p>
								<p>{{ date('Y',strtotime($post['tgl_upload'])) }}</p>
							</div>
							<div class="latest-text">
								<a href="{{ $post->url_slug }}">
								<h2>{{ $post['judul'] }}</h2>
								<div class="content-info lflex mt5">
									<svg viewBox="0 0 24 24"><path d="M23.5,17L18.5,22L15,18.5L16.5,17L18.5,19L22,15.5L23.5,17M12,9A3,3 0 0,1 15,12A3,3 0 0,1 12,15A3,3 0 0,1 9,12A3,3 0 0,1 12,9M12,17C12.5,17 12.97,16.93 13.42,16.79C13.15,17.5 13,18.22 13,19V19.45L12,19.5C7,19.5 2.73,16.39 1,12C2.73,7.61 7,4.5 12,4.5C17,4.5 21.27,7.61 23,12C22.75,12.64 22.44,13.26 22.08,13.85C21.18,13.31 20.12,13 19,13C18.22,13 17.5,13.15 16.79,13.42C16.93,12.97 17,12.5 17,12A5,5 0 0,0 12,7A5,5 0 0,0 7,12A5,5 0 0,0 12,17Z" /></svg><p style="margin-left:3px;">{{ hit($post['hit']) }} dibaca</p>
								</div>
								</a>
							</div>
						</div>
					</div>
					</div>
					</div>
					</div>
					</div>
					<div class="alignbottom cflex">
					<div class="cbp-section">	
					<div class="cbp-so cbp-so-top">
						<a href="{{ $post->url_slug }}">
						<div class="latest-more cflex trans-h">
							Selengkapnya
						</div>
						</a>
					</div>
					</div>
					</div>
				</div>
			@endforeach	
		</div>
		<div class="relhid cflex">@include('theme::commons.page')</div>
	@else	
		<div class="article-empty mt40">
			<div class="gridcolumn">
				<div class="article-empty-image">
					<img class="trans-def" src="{{ base_url(theme_path() . '/assets/images/cartoon-empty.webp') }}" loading="lazy">
				</div>
				<div class="article-empty-title to-center cflex">
					<p>Berita/Artikel belum tersedia atau tidak ada...</p>
				</div>
			</div>
		</div>
	@endif
</div> 
