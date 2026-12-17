
<div class="menu-bottom">
	<div class="menu-bottom-bg">
		<svg viewBox="0 0 6306.000000 301.000000"><g transform="translate(0.000000,301.000000) scale(0.100000,-0.100000)" stroke="none"><path d="M0 1505 l0 -1505 31530 0 31530 0 0 1505 0 1505 -13942 -3 c-10865 -2 -13962 -6 -14028 -15 -452 -65 -752 -199 -1059 -475 -174 -156 -326 -344 -611 -757 -301 -437 -388 -547 -566 -722 -127 -123 -167 -157 -286 -235 -297 -196 -618 -283 -1038 -283 -420 0 -741 87 -1038 283 -119 78 -159 112 -286 235 -178 175 -265 285 -566 722 -285 413 -437 601 -611 757 -307 276 -607 410 -1059 475 -66 9 -3163 13 -14027 15 l-13943 3 0 -1505z"/></g></svg>
	</div>
	<div class="menu-bottom-open cflex" onclick="menuOpen()">
		<svg viewBox="0 0 24 24"><path d="M16,12A2,2 0 0,1 18,10A2,2 0 0,1 20,12A2,2 0 0,1 18,14A2,2 0 0,1 16,12M10,12A2,2 0 0,1 12,10A2,2 0 0,1 14,12A2,2 0 0,1 12,14A2,2 0 0,1 10,12M4,12A2,2 0 0,1 6,10A2,2 0 0,1 8,12A2,2 0 0,1 6,14A2,2 0 0,1 4,12Z" /></svg>
	</div>
	<a href="{{ site_url() }}">
	<div class="menu-bottom-home cflex">
		<svg viewBox="0 0 24 24"><path d="M10,20V14H14V20H19V12H22L12,3L2,12H5V20H10Z" /></svg>
	</div>
	</a>
	<div class="menu-bottom-login cflex" data-toggle="modal" data-target="#search-modal">
		<svg viewBox="0 0 24 24"><path d="M16.5,12C19,12 21,14 21,16.5C21,17.38 20.75,18.21 20.31,18.9L23.39,22L22,23.39L18.88,20.32C18.19,20.75 17.37,21 16.5,21C14,21 12,19 12,16.5C12,14 14,12 16.5,12M16.5,14A2.5,2.5 0 0,0 14,16.5A2.5,2.5 0 0,0 16.5,19A2.5,2.5 0 0,0 19,16.5A2.5,2.5 0 0,0 16.5,14M9,4L11,6H19A2,2 0 0,1 21,8V11.81C19.83,10.69 18.25,10 16.5,10A6.5,6.5 0 0,0 10,16.5C10,17.79 10.37,19 11,20H3C1.89,20 1,19.1 1,18V6C1,4.89 1.89,4 3,4H9Z" /></svg>
	</div>
</div>

<div id="openmenu" class="menumobile-open">
	<div class="menumobile-container">
		<div class="closemenu cflex" onclick="menuClose()">
			<div class="closemenu-inner bggradient cflex">
				<svg viewBox="0 0 24 24"><path d="M19,6.41L17.59,5L12,10.59L6.41,5L5,6.41L10.59,12L5,17.59L6.41,19L12,13.41L17.59,19L19,17.59L13.41,12L19,6.41Z" /></svg>
			</div>
		</div>
		<div class="scrollbar" id="style-2">
			<div class="menumobile-inner">
			<div class="gridcolumn" style="margin-left:-3px;margin-right:-3px;">
				<div class="menumobile-icon">
					<a href="{{ site_url('siteman') }}" target="_blank">
					<div class="menumobile-box">
					<img src="{{ base_url(theme_path() . '/assets/images/icon/bantuan.webp') }}" loading="lazy">
					<p>Login</br>Admin</p>
					</div>
					</a>
				</div>
				<div class="menumobile-icon">
					<a href="{{ site_url('layanan-mandiri/masuk') }}" target="_blank">
					<div class="menumobile-box">
					<img src="{{ base_url(theme_path() . '/assets/images/icon/mandiri.webp') }}" loading="lazy">
					<p>Layanan</br>Mandiri</p>
					</div>
					</a>
				</div>
				<div class="menumobile-icon">
					<a href="{{ site_url('kehadiran/masuk') }}" target="_blank">
					<div class="menumobile-box">
					<img src="{{ base_url(theme_path() . '/assets/images/icon/kehadiran.webp') }}" loading="lazy">
					<p>Absensi</br>Aparatur</p>
					</div>
					</a>
				</div>
			</div>
			<div class="mobile-menu mt20">
				@include('theme::partials.menu_head')
			</div>
			
			</div>
		</div>
	</div>
</div>

<script>
	function menuOpen() {
	  document.getElementById("openmenu").style.height = "100%";
	}
	function menuClose() {
	  document.getElementById("openmenu").style.height = "0";
	}
</script>	