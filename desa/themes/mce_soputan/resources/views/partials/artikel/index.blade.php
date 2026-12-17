@extends('theme::layouts.right-sidebar')

@section('content')
@if (!empty($judul_kategori))
	@include('theme::partials.kategori')
@else		
	<div class="homestyle">
		<div class="hero-stage">
			<div class="header trans-h">
				<div class="headerbg trans-h">
					<div class="headerbg-image trans-h" style="background-image: url('{{ $latar_website }}');"></div>
				</div>
				@include('theme::partials.header')
			</div>
			@include('theme::support.hometop')
			<div class="home-runtext bggradient-dark">@include('theme::support.runtext')</div>
		</div>
		<div class="homecontent-area">
			<div class="topsection-home">
			<div class="home-icon">
				<div class="desktop-only">@include('theme::support.icon')</div>
				<div class="mobile-only"><div class="loadiconmob">@include('theme::support.iconmob')</div></div>
			</div>
			</div>
			@include('theme::support.banner')
			@include('theme::support.jadwal_shalat')
			<div class="latest mt50">
				<div class="headmodule cflex">
					<h1 class="animation-title text-uppercase">Berita & Artikel</h1>
				</div>
				@if ($headline)        
					@include('theme::partials.artikel.headline')
				@endif
				@include('theme::partials.artikel.latest')
			</div>
			@include('theme::widgets.aparatur_desa')
			@include('theme::support.gallery')
			@include('theme::widgets.statistik')
			@include('theme::support.bottom_page')
		</div>
		@include('theme::support.countdown')
	</div>
@endif	
@endsection
