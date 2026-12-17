
@php $customcolor = theme_config('customcolor', ''); @endphp
@php $color1 = theme_config('color1', ''); @endphp
@php $color2 = theme_config('color2', ''); @endphp
@php $cdark = theme_config('cdark', ''); @endphp

@if (theme_config('customcolor') == 'true')	
	<style type="text/css">
		:root{
			--color1: {{ $color1 }};
			--color2: {{ $color2 }};
			--cdark: {{ $cdark }};
		}
	</style>
@else	
	@if (theme_config('temacolor') == 'bluesky')
		<link rel="stylesheet" href="{{ base_url(theme_path() . '/assets/css/color/bluesky.css') }}">
	@elseif (theme_config('temacolor') == 'navy')
		<link rel="stylesheet" href="{{ base_url(theme_path() . '/assets/css/color/navy.css') }}">
	@elseif (theme_config('temacolor') == 'travel')
		<link rel="stylesheet" href="{{ base_url(theme_path() . '/assets/css/color/travel.css') }}">
	@elseif (theme_config('temacolor') == 'nature')	
		<link rel="stylesheet" href="{{ base_url(theme_path() . '/assets/css/color/nature.css') }}">
	@elseif (theme_config('temacolor') == 'viola')		
		<link rel="stylesheet" href="{{ base_url(theme_path() . '/assets/css/color/viola.css') }}">
	@elseif (theme_config('temacolor') == 'sunset')		
		<link rel="stylesheet" href="{{ base_url(theme_path() . '/assets/css/color/sunset.css') }}">
	@elseif (theme_config('temacolor') == 'village')		
		<link rel="stylesheet" href="{{ base_url(theme_path() . '/assets/css/color/village.css') }}">
	@elseif (theme_config('temacolor') == 'sporty')		
		<link rel="stylesheet" href="{{ base_url(theme_path() . '/assets/css/color/sporty.css') }}">
	@elseif (theme_config('temacolor') == 'vintage')		
		<link rel="stylesheet" href="{{ base_url(theme_path() . '/assets/css/color/vintage.css') }}">	
	@else	
		<link rel="stylesheet" href="{{ base_url(theme_path() . '/assets/css/color/bluesky.css') }}">
	@endif
@endif
<script>
	window.__MCE_DASHBOARD_COLOR = "{{ theme_config('customcolor') == 'true' ? 'custom:' . $color1 . ':' . $color2 . ':' . $cdark : theme_config('temacolor', 'bluesky') }}";
</script>
