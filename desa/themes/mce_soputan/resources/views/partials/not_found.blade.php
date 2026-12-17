@php defined('BASEPATH') || exit('No direct script access allowed'); @endphp

<div class="artikel mce-error-wrap" id="artikel-blank">
	<div class="error_page_content mce-error-card">
		<svg class="mce-error-bg" viewBox="0 0 800 320" preserveAspectRatio="xMidYMax slice" aria-hidden="true">
			<defs>
				<linearGradient id="mceErrRidge1" x1="0%" y1="0%" x2="100%" y2="0%">
					<stop offset="0%" stop-color="var(--color2)" stop-opacity="0.22"/>
					<stop offset="50%" stop-color="var(--yellow)" stop-opacity="0.16"/>
					<stop offset="100%" stop-color="var(--color1)" stop-opacity="0.22"/>
				</linearGradient>
			</defs>
			<g stroke="rgba(255,255,255,0.16)" stroke-width="1" fill="none">
				<line x1="90" y1="70" x2="210" y2="45"/>
				<line x1="210" y1="45" x2="310" y2="95"/>
				<line x1="520" y1="55" x2="640" y2="85"/>
				<line x1="640" y1="85" x2="725" y2="42"/>
				<line x1="640" y1="85" x2="680" y2="150"/>
			</g>
			<g fill="rgba(255,255,255,0.48)">
				<circle cx="90" cy="70" r="2.5"/>
				<circle cx="210" cy="45" r="3.2" fill="var(--yellow)"/>
				<circle cx="310" cy="95" r="2"/>
				<circle cx="520" cy="55" r="2.2"/>
				<circle cx="640" cy="85" r="3" fill="var(--yellow)"/>
				<circle cx="725" cy="42" r="2"/>
				<circle cx="680" cy="150" r="2.5"/>
			</g>
			<path d="M0,320 L0,255 L140,190 L245,235 L400,135 L545,230 L670,180 L800,245 L800,320 Z" fill="url(#mceErrRidge1)"/>
			<path d="M0,320 L0,280 L190,225 L320,270 L470,195 L615,260 L800,220 L800,320 Z" fill="rgba(255,255,255,0.06)"/>
		</svg>

		<div class="mce-error-inner">
			<span class="mce-error-badge">
				<span class="mce-error-dot"></span>
				Halaman Tidak Tersedia
			</span>

			<div class="mce-error-code-wrap">
				<span class="mce-error-orbit"></span>
				<h1 class="mce-error-code">404</h1>
			</div>

			<h3 class="mce-error-title">{{ !empty($judulPesan) ? $judulPesan : 'Menu Tidak Terdaftar' }}</h3>

			<p class="mce-error-desc">
				{!! !empty($isiPesan) ? $isiPesan : "Silakan tambahkan menu terlebih dahulu melalui panel administrasi.<br>Anda dapat melihat panduan pembuatan menu di halaman <a href='https://panduan.opendesa.id/opensid/halaman-administrasi/admin-web/menu' target='_blank' rel='noopener noreferrer'>Panduan OpenSID</a>." !!}
			</p>

			<div class="mce-error-actions">
				<a href="{{ site_url() }}" class="mce-error-btn mce-error-btn-primary">
					<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10,20V14H14V20H19V12H22L12,3L2,12H5V20H10Z"/></svg>
					<span>Kembali ke Beranda</span>
				</a>
				<button type="button" onclick="window.history.back()" class="mce-error-btn mce-error-btn-ghost">
					<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20,11V13H8L13.5,18.5L12.08,19.92L4.16,12L12.08,4.08L13.5,5.5L8,11H20Z"/></svg>
					<span>Halaman Sebelumnya</span>
				</button>
			</div>
		</div>
	</div>
</div>