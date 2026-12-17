
<div class="panel-thin slideInUp">
	<div class="head-panel lflex">
		<h1>Komentar</h1>
		<div class="panel-close cflex" onclick="commentClose()">
			<svg viewBox="0 0 24 24"><path d="M19,6.41L17.59,5L12,10.59L6.41,5L5,6.41L10.59,12L5,17.59L6.41,19L12,13.41L17.59,19L19,17.59L13.41,12L19,6.41Z" /></svg>
		</div>
	</div>
	<div class="data-panel">
	<div class="scrollbar" id="style-3">
	<div class="relhid panel-padding">
		<div class="relhid pt20 pb20">
			@if ($komen)
				@foreach ($komen as $data)
				<div class="comment-small forhover">
					<a href="{{ site_url('artikel/' . buat_slug($data)) }}">
					<div class="gridcolumn">
						<div class="comment-icon">
							<svg viewBox="0 0 16 16"><path d="M16 8c0 3.866-3.582 7-8 7a9.06 9.06 0 0 1-2.347-.306c-.584.296-1.925.864-4.181 1.234-.2.032-.352-.176-.273-.362.354-.836.674-1.95.77-2.966C.744 11.37 0 9.76 0 8c0-3.866 3.582-7 8-7s8 3.134 8 7zM5 8a1 1 0 1 0-2 0 1 1 0 0 0 2 0zm4 0a1 1 0 1 0-2 0 1 1 0 0 0 2 0zm3 1a1 1 0 1 0 0-2 1 1 0 0 0 0 2z"/></svg>
						</div>
						<div class="comment-title">
							<h2>{{ $data['pengguna']['nama'] }}</h2>
							<h3>{{ tgl_indo2($data['tgl_upload']) }}</h3>
							<p>{{ potong_teks($data['komentar'], 100) }}...</p>
						</div>
					</div>
					</a>
				</div>
				@endforeach
			@else
			<div class="emptysmall">
				
			</div>
			@endif
		</div>
	</div>
	</div>
	</div>
</div>