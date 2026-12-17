
<div class="cbp-section">	
<div class="cbp-so cbp-so-top">
<div class="cflex">
	<div class="head-map text-uppercase to-center">
	Kantor {{ ucwords(setting('sebutan_desa')) }}
	</div>
</div>
<div class="map-border">
	<div id="map_canvas" class="maphome"></div>
</div>
</div>
</div>

<script>
    @if (!empty($desa['lat']) && !empty($desa['lng']))
        var posisi = [{{ $desa['lat'] }}, {{ $desa['lng'] }}];
        var zoom = {{ $desa['zoom'] ?: 10 }};
    @else
        var posisi = [-1.0546279422758742, 116.71875000000001];
        var zoom = 10;
    @endif
    var options = {
        maxZoom: {{ setting('max_zoom_peta') }},
        minZoom: {{ setting('min_zoom_peta') }},
    };
    var lokasi_kantor = L.map('map_canvas', options).setView(posisi, zoom);
    var baseLayers = getBaseLayers(lokasi_kantor, "{{ setting('mapbox_key') }}", "{{ setting('jenis_peta') }}");
    L.control.layers(baseLayers, null, {
        position: 'topright',
        collapsed: true
    }).addTo(lokasi_kantor);
    @if (!empty($desa['lat']) && !empty($desa['lng']))
        var kantor_desa = L.marker(posisi).addTo(lokasi_kantor);
    @endif
</script>
