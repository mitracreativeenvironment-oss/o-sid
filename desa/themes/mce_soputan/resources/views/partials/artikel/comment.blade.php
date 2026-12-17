
@if (!empty($komentar))
	<div class="cbp-section">	
	<div class="cbp-so cbp-so-top">
	<div class="relhid mt40">
		<div class="head-module-small"><h1>Komentar</h1></div>
		@foreach ($komentar as $data)
			<div class="comment-small forhover" style="margin:0;">
			<div class="gridcolumn mt15">
				<div class="comment-icon">
					<svg viewBox="0 0 16 16"><path d="M16 8c0 3.866-3.582 7-8 7a9.06 9.06 0 0 1-2.347-.306c-.584.296-1.925.864-4.181 1.234-.2.032-.352-.176-.273-.362.354-.836.674-1.95.77-2.966C.744 11.37 0 9.76 0 8c0-3.866 3.582-7 8-7s8 3.134 8 7zM5 8a1 1 0 1 0-2 0 1 1 0 0 0 2 0zm4 0a1 1 0 1 0-2 0 1 1 0 0 0 2 0zm3 1a1 1 0 1 0 0-2 1 1 0 0 0 0 2z"/></svg>
				</div>
				<div class="comment-title">
					<h2 class="color1">{{ $data['pengguna']['nama'] }}</h2>
					<h3>{{ tgl_indo2($data['tgl_upload']) }}</h3>
					<p>{{ $data['komentar'] }}</p>
					@if (count($data['children']) > 0)
						<div class="comment-reply mt15">
							<table class="table-comment">
							@foreach ($data['children'] as $children)
							<tr>
								<td style="padding-top:2px!important;">
									<img src="{{ base_url(theme_path() . '/assets/images/svgfile/quote.svg') }}" loading="lazy">
								</td>
								<td style="padding-left:5px !important;">
									<p><b class="color2">{{ $children['pengguna']['nama'] }}</b> | ({{ $children['pengguna']['level'] }})</p>
									<p>{{ tgl_indo2($children['tgl_upload']) }}</p>
									<p>{{ $children['komentar'] }}</p>
								</td>
							</tr>
							@endforeach
							</table>
						</div>
					@endif
				</div>
			</div>
			</div>
		@endforeach
	</div>
	</div>
	</div>	
@endif
				
@if ($single_artikel['boleh_komentar'] == 1)
	<div class="cbp-section">	
	<div class="cbp-so cbp-so-top">
	<div class="relhid mt40 no-print">
		<div class="head-module-small"><h1>Kirim Komentar</h1></div>
		@php
			$notif = session('notif');
			$label = ($notif['status'] == -1) ? 'label-danger' : 'label-info';
		@endphp
		@if ($notif)
			<div class="mb20 mt20">
				<div class="notif-comment">{{ $notif['pesan'] }}</div>
			</div>
		@endif
		<div class="mt20">
			<form class="contact_form form-comment" id="validasi" name="form" action="{{ci_route("add_comment.{$single_artikel['id']}") }}" method="POST" onSubmit="return validasi(this);"> 
				<div class="gridcolumn mlr-min10">
					<div class="comment-left">
					<table class="table-comment" width="100%">
						<tr>
							<td>Nama</td>
							<td><input class="form-control" type="text" name="owner" maxlength="50" placeholder="ketik di sini" value="{{ $notif['data']['owner'] }}"></td>
						</tr>
						<tr>
							<td>No. Hp</td>
							<td><input class="form-control" type="text" name="no_hp" maxlength="15" placeholder="ketik di sini" value="{{ $notif['data']['no_hp'] }}"></td>
						</tr>
						<tr>
							<td>E-mail</td>
							<td><input class="form-control" type="text" name="email" maxlength="50" placeholder="email@gmail.com" value="{{ $notif['data']['email'] }}"></td>
						</tr>
						<tr>
							<td style="line-height:1;">Isi Komentar</td>
							<td><textarea class="textarea" class="required" name="komentar">{{ $notif['data']['komentar'] }}</textarea></td>
						</tr>
					</table>
					</div>
					<div class="comment-right displaygrid">
						<div class="captcha aligntop">
							<img id="captcha" src="{{ ci_route('captcha') }}" onclick="document.getElementById('captcha').src = '{{ ci_route('captcha') }}?' + Math.random();" alt="CAPTCHA Image" style="cursor:pointer;">
							<input class="form-control" type="text" name="captcha_code" class="required" maxlength="6" placeholder="Masukkan kode diatas" />
						</div>
						<div class="alignbottom custombtn mt10 mb10">
							<input class="btn custombtn btnblock btn-medium bggradient" type="submit" value="Kirim">
						</div>
					</div>
				</div>
			</form>	
		</div>	
	</div>	
	</div>
	</div>
@endif
				
@if ($single_artikel['boleh_komentar'] == 1)
	<!--div class="relhid mt40 no-print">
		<div class="head-module-small"><h1>Komentar Facebook</h1></div>
		<div class="fb-comments" data-href="{{ $single_artikel['url_slug'] }}" width="100%" data-numposts="5" ></div>
	</div -->	
@endif