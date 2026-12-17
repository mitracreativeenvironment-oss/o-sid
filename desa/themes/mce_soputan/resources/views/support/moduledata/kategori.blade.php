
<div class="panel-thin">
	<div class="head-panel lflex">
		<h1>Kategori Berita & Artikel</h1>
		<div class="panel-close cflex" onclick="categoryClose()">
			<svg viewBox="0 0 24 24"><path d="M19,6.41L17.59,5L12,10.59L6.41,5L5,6.41L10.59,12L5,17.59L6.41,19L12,13.41L17.59,19L19,17.59L13.41,12L19,6.41Z" /></svg>
		</div>
	</div>
	<div class="data-panel">
	<div class="scrollbar" id="style-3">
	<div class="relhid panel-padding">
		<div class="relhid pt20 pb20">
			<div class="catlist">
				<ul id="ul-menu" style="text-align:left;">
					@foreach($menu_kiri as $data)
						<li>
							<div class="single-link trans-def">
							<a href="{{ ci_route('artikel/kategori/' . $data['slug']) }}">{{ $data['kategori'] }}</a>
							</div>
						</li>
						@if (count($data['submenu'] ?? []) > 0)
							<ul>
								@foreach($data['submenu'] as $submenu)
									<div class="subsingle-link trans-def"><a href="{{ci_route('artikel/kategori/' . $submenu['slug']) }}">{{ $submenu['kategori'] }}</a></div>
								@endforeach
							</ul>
						@endif
					@endforeach
				</ul>
			</div>
		</div>
	</div>
	</div>
	</div>
</div>