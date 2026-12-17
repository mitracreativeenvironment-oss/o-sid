
<div class="aligntop">
	<div class="emandiri-title">
		<h1>Layanan</h1>
		<h2>Mandiri</h2>
	</div>
</div>
<div class="monitor">
	<img src="{{ base_url(theme_path() . '/assets/images/vec-monitor.webp') }}" loading="lazy">
</div>	
<div class="alignbottom emandiri-bottom">
	<div class="emandiri-item lflex mt10">
		<img class="bell" src="{{ base_url(theme_path() . '/assets/images/svgfile/bell.svg') }}" loading="lazy">
		<div class='console-container'><span id='text'></span><div class='console-underscore' id='console'></div></div>
	</div>
	<div class="emandiri-info lflex">
		<div class="emandiri-info-inner lflex">
			<p>Hubungi Perangkat {{ ucwords(setting('sebutan_desa')) }} Untuk mendapatkan PIN</p>
		</div>
		<div class="emandiri-link" style="z-index:10;">
			<a href="{{ site_url('layanan-mandiri/masuk') }}" target="_blank">
				<div class="emandiri-login cflex">Masuk</div>
			</a>
		</div>
	</div>
</div>			
		
<script>
consoleText(['Layanan Administrasi Penduduk Online','Surat Keterangan Domisili','Surat Pengantar SKCK','Surat Keterangan Usaha','Surat Keterangan Kelahiran','Surat Keterangan Kematian','Dan Lainnya...',], 'text',['tomato','rebeccapurple','lightblue']);

function consoleText(words,id,colors){if(colors===undefined)colors=['#fff'];var visible=!0;var con=document.getElementById('console');var letterCount=1;var x=1;var waiting=!1;var target=document.getElementById(id)
target.setAttribute('style','color:#fff'+colors[0])
window.setInterval(function(){if(letterCount===0&&waiting===!1){waiting=!0;target.innerHTML=words[0].substring(0,letterCount)
window.setTimeout(function(){var usedColor=colors.shift();colors.push(usedColor);var usedWord=words.shift();words.push(usedWord);x=1;target.setAttribute('style','color:#fff'+colors[0])
letterCount+=x;waiting=!1},1000)}else if(letterCount===words[0].length+1&&waiting===!1){waiting=!0;window.setTimeout(function(){x=-1;letterCount+=x;waiting=!1},1000)}else if(waiting===!1){target.innerHTML=words[0].substring(0,letterCount)
letterCount+=x}},90)
window.setInterval(function(){if(visible===!0){con.className='console-underscore hidden'
visible=!1}else{con.className='console-underscore'
visible=!0}},400)}
</script>		
		