@php defined('BASEPATH') || exit('No direct script access allowed'); @endphp
@include('theme::support.version')
@php $desa_title =  ucwords(setting('sebutan_desa')) . ' '. $desa['nama_desa'] . ' '. ucwords(setting('sebutan_kecamatan')) . ' '. $desa['nama_kecamatan'] . ' '. ucwords(setting('sebutan_kabupaten')) . ' '. $desa['nama_kabupaten']; @endphp

<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name='viewport' content='width=device-width, initial-scale=1' />
<meta name='google' content='notranslate' />
<meta name='theme' content='mce_soputan' />
<meta name='designer' content='MCE (mitracreativeenvironment.com)' />
<meta name='theme:designer' content='MCE (mitracreativeenvironment.com)' />
<meta name='theme:version' content='{{ THEME_VERSION }}' />
<meta name="keywords" content="{{ setting('website_title') . ' '.  $desa_title }}"/>
<meta property="og:site_name" content="{{ $desa_title }}"/>
<meta property="og:type" content="article"/>

@if(isset($single_artikel))
	<title>{{ $single_artikel["judul"].' - '.ucwords(setting('sebutan_desa')) . ' ' . $desa['nama_desa'] }}</title>
	<meta property="og:title" content="{{ $single_artikel['judul'] }}" />
    <meta property="og:url" content="{{ site_url('artikel/' . buat_slug($single_artikel)) }}" />
    <meta property="og:image:width" content="1200" />
    <meta property="og:image:height" content="630" />
    <meta property="og:image" content="{{ base_url(LOKASI_FOTO_ARTIKEL . 'kecil_' . $single_artikel['gambar']) }}" />
    <meta property="og:description" content="{{ potong_teks($single_artikel['isi'], 150) }} ..." />
@else
	<title>{{ $desa_title }}</title>
	<meta property="og:title" content="{{ $desa_title }}"/>
	<meta property="og:url" content="{{ site_url() }}"/>
	<meta property="og:description" content="{{ setting('website_title') . ' '.  $desa_title }}"/>
@endif

@php
	$mceVer = function ($rel) {
		$full = FCPATH . theme_path() . '/' . ltrim($rel, '/');
		return is_file($full) ? filemtime($full) : THEME_VERSION;
	};
@endphp
<link rel="shortcut icon" href="{{ favico_desa() }}"/>
<link rel="stylesheet" href="{{ base_url(theme_path() . '/assets/css/animated.css?v=' . $mceVer('assets/css/animated.css')) }}">
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
<link rel="stylesheet" href="{{ base_url(theme_path() . '/assets/css/main.css?v=' . $mceVer('assets/css/main.css')) }}">
<link rel="stylesheet" href="{{ base_url(theme_path() . '/assets/css/style.css?v=' . $mceVer('assets/css/style.css')) }}">
<link rel='stylesheet' href="{{ asset('css/font-awesome.min.css') }}"/>
<link rel="stylesheet" href="{{ asset('css/leaflet.css') }}"/>
<link rel="stylesheet" href="{{ base_url(theme_path() . '/assets/css/fancy.css?v=' . $mceVer('assets/css/fancy.css')) }}">
<link rel="stylesheet" href="{{ asset('css/mapbox-gl.css') }}"/>
<link rel="stylesheet" href="{{ asset('css/peta.css') }}">
<link rel="stylesheet" href="{{ asset('bootstrap/css/dataTables.bootstrap.min.css') }}">
@include('theme::commons.font')
@include('theme::commons.style')
@if (theme_config('customcolor') != 'true')
<link href="{{ base_url(theme_path() . '/assets/css/color/bluesky.css') }}" rel="stylesheet alternate" title="bluesky">
<link href="{{ base_url(theme_path() . '/assets/css/color/navy.css') }}" rel="stylesheet alternate" title="navy">
<link href="{{ base_url(theme_path() . '/assets/css/color/travel.css') }}" rel="stylesheet alternate" title="travel">
<link href="{{ base_url(theme_path() . '/assets/css/color/nature.css') }}" rel="stylesheet alternate" title="nature">
<link href="{{ base_url(theme_path() . '/assets/css/color/viola.css') }}" rel="stylesheet alternate" title="viola">
<link href="{{ base_url(theme_path() . '/assets/css/color/sunset.css') }}" rel="stylesheet alternate" title="sunset">
<link href="{{ base_url(theme_path() . '/assets/css/color/village.css') }}" rel="stylesheet alternate" title="village">
<link href="{{ base_url(theme_path() . '/assets/css/color/sporty.css') }}" rel="stylesheet alternate" title="sporty">
<link href="{{ base_url(theme_path() . '/assets/css/color/vintage.css') }}" rel="stylesheet alternate" title="vintage">
@endif
<link rel="stylesheet" href="{{ base_url(theme_path() . '/assets/css/mobile.css?v=' . $mceVer('assets/css/mobile.css')) }}">
@stack('styles')

<script type="application/x-javascript"> addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false); function hideURLbar(){ if (window.scrollY == 0) window.scrollTo(0,1); } </script>
<script language='javascript' src="{{ asset('front/js/jquery.min.js') }}"></script>
<script src="https://unpkg.com/flickity@2/dist/flickity.pkgd.min.js"></script>
<script language='javascript' src="{{ asset('front/js/jquery.cycle2.min.js') }}"></script>
<script language='javascript' src="{{ asset('front/js/jquery.cycle2.carousel.js') }}"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
<script src="{{ asset('js/leaflet.js') }}"></script>
<script src="{{ asset('front/js/layout.js') }}"></script>
<script src="{{ asset('front/js/jquery.colorbox.js') }}"></script>
<script src="{{ asset('js/leaflet-providers.js') }}"></script>
<script src="{{ asset('js/mapbox-gl.js') }}"></script>
<script src="{{ asset('js/leaflet-mapbox-gl.js') }}"></script>
<script src="{{ asset('js/peta.js') }}"></script>
<script src="{{ asset('bootstrap/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('bootstrap/js/dataTables.bootstrap.min.js') }}"></script>
@include('admin.layouts.components.validasi_form', ['web_ui' => true])
<script>
	var BASE_URL = '{{ base_url() }}';
	var SITE_URL = '{{ site_url() }}';
	var setting  = @json(setting());
	var config   = @json(identitas());
</script>
<script src="https://cdn.jsdelivr.net/gh/fancyapps/fancybox@3.5.7/dist/jquery.fancybox.min.js"></script>
<script src="{{ base_url(theme_path() . '/assets/js/support.js?v=' . $mceVer('assets/js/support.js')) }}"></script>
<div id="fb-root"></div>
<script async defer crossorigin="anonymous" src="https://connect.facebook.net/id_ID/sdk.js#xfbml=1&version=v3.2&appId={{ config_item('fb_id') }}&autoLogAppEvents=1"></script>
@include('theme::support.modernizr')
{!! view('admin.layouts.components.token') !!}
