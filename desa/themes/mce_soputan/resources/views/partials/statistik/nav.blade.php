@php defined('BASEPATH') OR exit('No direct script access allowed'); @endphp
@push('styles')
<style type="text/css">
	.iconpenduduk{background:url({{ base_url(theme_path() . '/assets/images/icon/penduduk.webp') }}) center;background-size:100% 100%;}
	.iconbantuan{background:url({{ base_url(theme_path() . '/assets/images/icon/bantuan.webp') }}) center;background-size:100% 100%;}
	.iconlainnya{background:url({{ base_url(theme_path() . '/assets/images/icon/statistik.webp') }}) center;background-size:100% 100%;}
</style>
@endpush

@php 
  $daftar_statistik = daftar_statistik();
  $slug_aktif       = str_replace('_', '-', $slug_aktif);
  $s_links = [
    [
      'target' => 'statistikPenduduk',
      'label' => 'Statistik Penduduk',
      'icon' => 'ti-chart-pie iconpenduduk',
      'submenu' => $daftar_statistik['penduduk']
    ],
    [
      'target' => 'statistikBantuan',
      'label' => 'Statistik Bantuan',
      'icon' => 'ti-chart-line iconbantuan',
      'submenu' => $daftar_statistik['bantuan']
    ],
    [
      'target' => 'statistikLainnya',
      'label' => 'Statistik Lainnya',
      'icon' => 'ti-chart-area iconlainnya',
      'submenu' => $daftar_statistik['lainnya']
    ]
  ];
@endphp

<div class="gridcolumn dropdown mlr-min5 statnav mt15">
	@foreach($s_links as $statistik) 
    @php $is_active = in_array($slug_aktif, array_column($statistik['submenu'], 'slug')) @endphp
	<div class="statnav-item">
		<div id="heading-{{ $statistik['label'] }}" role="tab">
			<a href="#" class="dropdown-toggle tooltipbot" data-toggle="dropdown" data-target="#{{ $statistik['target']}}" role="button" aria-haspopup="true" aria-expanded="{{ $is_active ? 'true' : 'false' }}">
				<div class="statnav-title cflex"><i class="fa {{ $statistik['icon'] }}"></i><h2>{{ $statistik['label'] }}</h2></div>
			</a>
        </div>
		<div id="{{ $statistik['target'] }}">
			<div class="dropdown-menu">
			<div class="p10">
				@foreach($statistik['submenu'] as $submenu) 
				@php
                $stat_slug = in_array($statistik['target'], ['statistikBantuan', 'statistikLainnya']) ? str_replace('first/', '', $submenu['url']) : 'statistik/' . $submenu['key'];
                if($stat_slug == 'data-dpt'){
                  $stat_slug = 'dpt';
                }
              @endphp
					@if (isset($statistik_aktif[$stat_slug])) 
					@php $url = str_replace('first/statistik', 'data-statistik', $submenu['url']) @endphp	
					<h3 class="stat-sub"><a href="{{ site_url($url) }}" class="{{ $submenu['slug'] == $slug_aktif ? 'bggrad-color2 stat-white' : 'hover:cursor-pointer hover:text-primary dark:text-white' }}">{{ $submenu['label'] }}</a></h3>
					@endif
				@endforeach
			</div>
			</div>
		</div>
	</div>
	@endforeach
</div>