
<div class="modal centerblank fade" id="search-modal" tabindex="-1" role="dialog" aria-labelledby="search" aria-hidden="true">
  <div class="modal-dialog" role="document">
	<div class="center-modal-search">
		<div class="to-center"><h3>Masukkan kata kunci untuk melakukan pencarian Berita/Artikel</h3></div>
		<form method="get" action="{{ site_url() }}">
			<input type="text" name="cari" maxlength="50" class="form-control" value="{{ html_escape($cari) }}" placeholder="Cari Artikel">
			<div class="cflex">
			<button type="submit" class="submit cflex"><svg viewBox="0 0 24 24"><path d="M9.5,3A6.5,6.5 0 0,1 16,9.5C16,11.11 15.41,12.59 14.44,13.73L14.71,14H15.5L20.5,19L19,20.5L14,15.5V14.71L13.73,14.44C12.59,15.41 11.11,16 9.5,16A6.5,6.5 0 0,1 3,9.5A6.5,6.5 0 0,1 9.5,3M9.5,5C7,5 5,7 5,9.5C5,12 7,14 9.5,14C12,14 14,12 14,9.5C14,7 12,5 9.5,5Z" /></svg></button>
			</div>
		</form>
		<div class="cflex">
			<div class="close-search cflex" data-dismiss="modal" aria-label="Close">
			<svg viewBox="0 0 24 24"><path d="M19,6.41L17.59,5L12,10.59L6.41,5L5,6.41L10.59,12L5,17.59L6.41,19L12,13.41L17.59,19L19,17.59L13.41,12L19,6.41Z" /></svg>
			</div>
		</div>
	</div>
  </div>
</div>

<div class="modal center fade" id="modal-apb" role="dialog" aria-labelledby="APB" aria-hidden="true">
	<div class="modal-dialog" role="document">
		<div class="inner-modal animate__bounceIn animated">
			<div class="modal-head lflex">
				<h1>APB {{ ucwords(setting('sebutan_desa')) }}</h1>
				<div class="panel-close cflex" data-dismiss="modal" aria-label="Close">
					<svg viewBox="0 0 24 24"><path d="M19,6.41L17.59,5L12,10.59L6.41,5L5,6.41L10.59,12L5,17.59L6.41,19L12,13.41L17.59,19L19,17.59L13.41,12L19,6.41Z" /></svg>
				</div>
			</div>
			<div class="data-panel">
				<div class="scrollbar" id="style-3">
					<div class="relhid panel-padding">
						<div class="relhid">
							@if ($widgetAktif)
							@foreach ($widgetAktif as $widget)
								@php
								$judul_widget = [
								'judul_widget' => str_replace('Desa', ucwords(setting('sebutan_desa')), strip_tags($widget['judul'])),
								];
								@endphp
											
								@if ($widget['isi'] == 'keuangan')	
									@includeIf("theme::widgets.{$widget['isi']}", $judul_widget)
								@endif
							@endforeach
							@endif
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>


<div class="modal centerblank fade" id="modal-visitor" tabindex="-1" role="dialog" aria-labelledby="visitor" aria-hidden="true">
  <div class="modal-dialog" role="document">
	<div class="center-modal-area">
		<div class="modal-head lflex">
			<h1>Pengunjung</h1>
			<div class="panel-close cflex" data-dismiss="modal" aria-label="Close">
				<svg viewBox="0 0 24 24"><path d="M19,6.41L17.59,5L12,10.59L6.41,5L5,6.41L10.59,12L5,17.59L6.41,19L12,13.41L17.59,19L19,17.59L13.41,12L19,6.41Z" /></svg>
			</div>
		</div>
		<div class="center-modal-content">
			<div class="mt15">
			@include('theme::widgets.statistik_pengunjung')
			</div>
		</div>
	</div>
  </div>
</div>


<div id="openarsip" class="panel-pop">
	@include('theme::support.moduledata.arsip')
</div>
<div id="opencategory" class="panel-pop">
	@include('theme::support.moduledata.kategori')
</div>
<div id="openagenda" class="panel-pop">
	@include('theme::support.moduledata.agenda')
</div>
<div id="opensinergi" class="panel-pop">
	@include('theme::support.moduledata.sinergi')
</div>
<div id="opencomment" class="panel-pop">
	@include('theme::support.moduledata.komentar')
</div>
<div id="opensocial" class="panel-pop">
	@include('theme::support.moduledata.medsos')
</div>
<div id="openprofile" class="panel-pop">
	@include('theme::support.moduledata.profile')
</div>

<div id="openiconmob" class="popup-icon">
	<div class="popup-icon-close cflex" onclick="iconmobClose()">
		<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><title>tray-arrow-down</title><path d="M2 12H4V17H20V12H22V17C22 18.11 21.11 19 20 19H4C2.9 19 2 18.11 2 17V12M12 15L17.55 9.54L16.13 8.13L13 11.25V2H11V11.25L7.88 8.13L6.46 9.55L12 15Z" /></svg>
	</div>
	<div class="popup-icon-inner">
		<div class="scrollbar" id="style-3">
			<div class="popup-icon-pd">
			@include('theme::support.iconmob')
			</div>
		</div>
	</div>
</div>

<script>
	function arsipOpen() {
	  document.getElementById("openarsip").style.height = "100%";
	}
	function arsipClose() {
	  document.getElementById("openarsip").style.height = "0";
	}
	function categoryOpen() {
	  document.getElementById("opencategory").style.height = "100%";
	}
	function categoryClose() {
	  document.getElementById("opencategory").style.height = "0";
	}
	function agendaOpen() {
	  document.getElementById("openagenda").style.height = "100%";
	}
	function agendaClose() {
	  document.getElementById("openagenda").style.height = "0";
	}
	function socialOpen() {
	  document.getElementById("opensocial").style.height = "100%";
	}
	function socialClose() {
	  document.getElementById("opensocial").style.height = "0";
	}
	function commentOpen() {
	  document.getElementById("opencomment").style.height = "100%";
	}
	function commentClose() {
	  document.getElementById("opencomment").style.height = "0";
	}
	function sinergiOpen() {
	  document.getElementById("opensinergi").style.height = "100%";
	}
	function sinergiClose() {
	  document.getElementById("opensinergi").style.height = "0";
	}
	function profileOpen() {
	  document.getElementById("openprofile").style.height = "100%";
	}
	function profileClose() {
	  document.getElementById("openprofile").style.height = "0";
	}
	function iconmobOpen() {
	  document.getElementById("openiconmob").style.height = "100%";
	}
	function iconmobClose() {
	  document.getElementById("openiconmob").style.height = "0";
	}
</script>