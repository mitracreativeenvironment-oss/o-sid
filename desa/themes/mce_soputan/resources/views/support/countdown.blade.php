
@php $iscountdown = theme_config('iscountdown', ''); @endphp
@php $tanggal = theme_config('tanggal', ''); @endphp
@php $bulan = theme_config('bulan', ''); @endphp
@php $tahun = theme_config('tahun', ''); @endphp
@php $judul = theme_config('judul', ''); @endphp
@php $deskripsi = theme_config('deskripsi', ''); @endphp

@if (theme_config('iscountdown') == 'true')
	<div class="open-countdown bggradient popin cflex fadeIn1" onclick="popupOpen()">
		<svg class="bell" viewBox="0 0 24 24"><path d="M21,19V20H3V19L5,17V11C5,7.9 7.03,5.17 10,4.29C10,4.19 10,4.1 10,4A2,2 0 0,1 12,2A2,2 0 0,1 14,4C14,4.1 14,4.19 14,4.29C16.97,5.17 19,7.9 19,11V17L21,19M14,21A2,2 0 0,1 12,23A2,2 0 0,1 10,21M19.75,3.19L18.33,4.61C20.04,6.3 21,8.6 21,11H23C23,8.07 21.84,5.25 19.75,3.19M1,11H3C3,8.6 3.96,6.3 5.67,4.61L4.25,3.19C2.16,5.25 1,8.07 1,11Z" /></svg>
	</div>
	<div id="openpopup" class="popup-section trans-h displaygrid">
		<div class="popup-section-inner alignbottom flipInY">
			<div class="cflex">
				<div class="countdown-item">
					<div class="countdown-span bgcyan cflex">
						<h3 id="days"></h3>
					</div>
					<p>Hari</p>
				</div>
				<div class="countdown-item">
					<div class="countdown-span bgpink cflex">
						<h3 id="hours"></h3>
					</div>
					<p>Jam</p>	
				</div>
				<div class="countdown-item">
					<div class="countdown-span bggreen cflex">
						<h3 id="minutes"></h3>
					</div>
					<p>Mnt</p>			
				</div>
				<div class="countdown-item">
					<div class="countdown-span bgviola cflex">
						<h3 id="seconds"></h3>		
					</div>
					<p>Dtk</p>			
				</div>
			</div>
			<div class="countdown-info">
				@if ($judul)
					<h2>{{ $judul }}</h2>
				@endif
				@if ($deskripsi)
					<p>{{ $deskripsi }}</p>
				@endif
			</div>
			<div class="cflex mt10">
			<div class="popup-close bggradient cflex" onclick="popupClose()">
				<svg viewBox="0 0 24 24"><path d="M20,11V13H8L13.5,18.5L12.08,19.92L4.16,12L12.08,4.08L13.5,5.5L8,11H20Z" /></svg>Tutup
			</div>
			</div>
		</div>
	</div>

	<script>
		(function () {
		const second = 1000,
			minute = second * 60,
			hour = minute * 60,
			day = hour * 24;
		let today = new Date(),
			dd = String(today.getDate()).padStart(2, "0"),
			mm = String(today.getMonth() + 1).padStart(2, "0"),
			yyyy = today.getFullYear(),
			nextYear = yyyy + 1,
			dayMonth = "{{ $bulan }}/{{ $tanggal }}/",
			birthday = dayMonth + yyyy;
			today = mm + "/" + dd + "/" + yyyy;
		if (today > birthday) {
		birthday = dayMonth + nextYear;
		}
		const countDown = new Date(birthday).getTime(),
			x = setInterval(function() {    
		const now = new Date().getTime(),
			distance = countDown - now;
			document.getElementById("days").innerText = Math.floor(distance / (day)),
			document.getElementById("hours").innerText = Math.floor((distance % (day)) / (hour)),
			document.getElementById("minutes").innerText = Math.floor((distance % (hour)) / (minute)),
			document.getElementById("seconds").innerText = Math.floor((distance % (minute)) / second);
		if (distance < 0) {
			document.getElementById("countdown").style.display = "none";
			document.getElementById("content").style.display = "none";
			clearInterval(x);
		}
		}, 0)
		}());
	</script>
	<script>
	function popupOpen() {
	  document.getElementById("openpopup").style.height = "auto";
	}
	function popupClose() {
	  document.getElementById("openpopup").style.height = "0";
	}
	</script>
	
@endif