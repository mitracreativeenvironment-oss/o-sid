
@php defined('BASEPATH') || exit('No direct script access allowed'); @endphp

@php $jshalat = theme_config('jshalat', ''); @endphp

@if (theme_config('jshalat') == 'true')
<script>
		$(document).ready(function() {
			if ($("#jadwal-shalat").length) {
				const a = "https://api.myquran.com/v2/",
					s = `sholat/kota/${KODE_KOTA}`,
					l = `sholat/jadwal/${KODE_KOTA}/${TANGGAL}`;
				try {
					$.ajax({
						url: a + s,
						type: "get",
						dataType: "json",
						crossDomain: !0,
						success: function(a) {
							$("[data-name=kota]").html(a.data.lokasi).removeClass("shimmer line-short")
						},
						error: function(a) {
							$(".line-short").html('<span class="small"><i class="fa fa-exclamation-triangle pr-1"></i> Gagal memuat</span>'), $(".line-short").removeClass("shimmer line-short")
						}
					}), $.ajax({
						url: a + l,
						type: "get",
						dataType: "json",
						crossDomain: !0,
						success: function(a) {
							$(".shimmer").removeClass("shimmer"), $("[data-name=tanggal]").html(`<span>${a.data.jadwal.tanggal}</span>`), $("[data-name=imsak]").html(`<span>${a.data.jadwal.imsak}</span>`), $("[data-name=subuh]").html(`<span>${a.data.jadwal.subuh}</span>`), $("[data-name=terbit]").html(`<span>${a.data.jadwal.terbit}</span>`), $("[data-name=dhuha]").html(`<span>${a.data.jadwal.dhuha}</span>`), $("[data-name=dzuhur]").html(`<span>${a.data.jadwal.dzuhur}</span>`), $("[data-name=ashar]").html(`<span>${a.data.jadwal.ashar}</span>`), $("[data-name=maghrib]").html(`<span>${a.data.jadwal.maghrib}</span>`), $("[data-name=isya]").html(`<span>${a.data.jadwal.isya}</span>`)
						},
						error: function(a) {
							$(".box-shalat").html('<span class="small"><i class="fa fa-exclamation-triangle pr-1"></i> Gagal memuat</span>'), $(".box-shalat").removeClass("shimmer")
						}
					})
				} catch (a) {
					console.log(a)
				}
			}
		});
		$(document).ready(function() {
			if ($("#jadwal-shalat2").length) {
				const b = "https://api.myquran.com/v2/",
					t = `sholat/kota/kode/${KODE_KOTA}`,
					m = `sholat/jadwal/${KODE_KOTA}/${TANGGAL}`;
				try {
					$.ajax({
						url: b + m,
						type: "get",
						dataType: "json",
						crossDomain: !0,
						success: function(b) {
							$(".shimmer").removeClass("shimmer"), $("[data-name=tanggal2]").html(`<span>${b.data.jadwal.tanggal}</span>`), $("[data-name=imsak2]").html(`<span>${b.data.jadwal.imsak}</span>`), $("[data-name=subuh2]").html(`<span>${b.data.jadwal.subuh}</span>`), $("[data-name=terbit2]").html(`<span>${b.data.jadwal.terbit}</span>`), $("[data-name=dhuha2]").html(`<span>${b.data.jadwal.dhuha}</span>`), $("[data-name=dzuhur2]").html(`<span>${b.data.jadwal.dzuhur}</span>`), $("[data-name=ashar2]").html(`<span>${b.data.jadwal.ashar}</span>`), $("[data-name=maghrib2]").html(`<span>${b.data.jadwal.maghrib}</span>`), $("[data-name=isya2]").html(`<span>${b.data.jadwal.isya}</span>`)
						},
						error: function(b) {
							$(".box-shalat").html('<span class="small"><i class="fa fa-exclamation-triangle pr-1"></i> Gagal memuat</span>'), $(".box-shalat").removeClass("shimmer")
						}
					})
				} catch (b) {
					console.log(b)
				}
			}
		});
	</script>

	@if (config_item('kode_kota'))
		<script>
			const KODE_KOTA = "{{ config_item('kode_kota') }}";
		</script>
	@elseif (theme_config('kode_kota', true))	
		<script>
			const KODE_KOTA = "{{ theme_config('kode_kota', true) }}";
		</script>
	@endif

	<script>
		const TANGGAL = "{{ date('Y-m-d') }}";
		const BESOK = "{{ date('Y-m-d', mktime(0,0,0,date('n'),date('j')+1,date('Y'))) }}";
	</script>

	<div class="main-container">
	<div id="jadwal-shalat">
	<div class="jadwalshalat mt50">
		<div class="gridcolumn mlr-min5">
			<div class="jadwalshalat-left lflex">
				<div class="jadwalshalat-left-icon1 cflex">
					<svg viewBox="0 0 128.000000 128.000000">
						<g transform="translate(0.000000,128.000000) scale(0.100000,-0.100000)"><path d="M385 1076 c-126 -51 -240 -98 -252 -105 -22 -11 -23 -18 -23 -117 0 -81 3 -105 13 -101 6 3 126 50 265 106 l252 101 253 -101 c138 -56 258 -103 265 -106 9 -4 12 20 12 101 l0 105 -28 15 c-65 34 -484 196 -505 196 -12 -1 -125 -43 -252 -94z"/><path d="M370 745 l-255 -103 -3 -252 c-2 -178 1 -257 9 -266 8 -9 34 -14 80 -14 l69 0 0 148 c0 169 1 171 82 191 70 17 106 14 118 -8 6 -11 10 -87 10 -175 l0 -156 334 0 c271 0 336 3 345 14 8 9 11 88 9 267 l-3 253 -255 103 c-140 56 -262 102 -270 102 -8 -1 -130 -47 -270 -104z"/>
						</g>
					</svg>
					<div class="jadwalshalat-left-icon2 cflex">
					<svg viewBox="0 0 700 700">
						<path d="m128.33 443.33v46.668h-19.832c-3.5 0-15.168 19.832-15.168 19.832 0 2.3359 1.168 3.5 3.5 3.5h8.168c7 0 11.668 4.668 11.668 11.668s-4.668 11.668-11.668 11.668h-23.332c-7 0-11.668-4.668-11.668-11.668v-58.332c1.168-12.832 10.5-22.168 23.332-23.332z"/>
						<path d="m361.67 483c-1.168 51.332-24.5 53.668-24.5 53.668h-185.5v-93.332h93.332c5.832 0 10.5-3.5 11.668-8.168s-1.168-10.5-5.832-12.832c-1.168-1.168-75.836-46.668-75.836-130.67 0-19.832 7-38.5 19.832-52.5 18.668-18.668 53.668-29.168 96.832-29.168 11.668 0 23.332 1.168 35 3.5v102.67c-5.832-4.668-11.668-8.168-17.5-11.668-5.832-3.5-12.832-1.168-16.332 4.668-3.5 5.832-1.168 12.832 4.668 16.332 17.5 10.5 31.5 24.5 42 42l1.168 1.168c-9.332 15.168-15.168 32.668-14 51.332-1.168 16.332 3.5 31.5 15.168 43.168z"/>
						<path d="m421.17 437.5c-3.5-5.832-1.168-12.832 4.668-16.332 1.1641-1.168 3.4961-1.168 5.832-1.168h116.67c-28-74.668-79.332-141.17-137.67-176.17-18.668-10.5-39.668-18.668-60.668-24.5v119 2.332c3.5 4.668 7 9.332 9.332 14l56-25.668c5.832-2.332 12.832 0 15.168 5.832 2.332 5.832 0 11.668-4.668 15.168l-59.5 28c-10.5 3.5039-16.332 21.004-16.332 42.004-1.168 9.332 1.168 19.832 8.168 26.832l22.168 22.168c1.168 1.168 2.332 1.168 2.332 2.332l60.664 65.336 17.5-35z"/>
						<path d="m520.33 443.33-21 35h14c18.668 1.168 35 10.5 46.668 24.5l11.668 10.5c-2.332-23.332-8.168-46.668-15.168-70z"/>
						<path d="m513.33 501.67h-29.168l-17.496 35h91l-14-16.332c-9.3359-9.3359-19.836-18.668-30.336-18.668z"/>
						<path d="m618.33 443.33h-36.168c8.168 30.332 12.832 61.832 12.832 93.332h19.832c8.168 0 15.168-5.832 15.168-14v-65.332c0.003906-4.6641-1.1641-14-11.664-14z"/>
					</svg>
				</div>
				</div>
			<div>
			<h2>Jadwal Imsak & Shalat Wilayah {{ ucwords(setting('sebutan_kabupaten')) }} {{ ucwords($desa['nama_kabupaten']) }}</h2>
			<h3><span id="hariini"></span></h3>
			</div>
			<script>
				var tw = new Date();
				if (tw.getTimezoneOffset() == 0) (a=tw.getTime() + ( 7 *60*60*1000))
				else (a=tw.getTime());
				tw.setTime(a);
				var tahun= tw.getFullYear ();
				var hari= tw.getDay ();
				var bulan= tw.getMonth ();
				var tanggal= tw.getDate ();
				var hariarray=new Array("Minggu,","Senin,","Selasa,","Rabu,","Kamis,","Jum'at,","Sabtu,");
				var bulanarray=new Array("Januari","Februari","Maret","April","Mei","Juni","Juli","Agustus","September","Oktober","November","Desember");
				document.getElementById("hariini").innerHTML = hariarray[hari]+" "+tanggal+" "+bulanarray[bulan]+" "+tahun;
			</script>
			</div>
			<div class="jadwalshalat-right cflex">
				<div class="scroller brd-radius7">
					<p>
					  Imsak <span data-name="imsak"></span><br/>
					  Subuh <span data-name="subuh"></span><br/>
					  Dzuhur <span data-name="dzuhur"></span><br/>
					  Ashar <span data-name="ashar"></span><br/>
					  Magrib <span data-name="maghrib"></span><br/>
					  Isya <span data-name="isya"></span>
					</p>
				</div>
			</div>
			<div class="open-jadwalshalat lflex">
			<div class="jadwalshalat-full-title headpanel lflex brd-radius7">
				<a data-toggle="collapse" data-parent="#accordion" href="#collapseOne">Selengkapnya</a>
			</div>
			</div>
		</div>
		
		<div id="collapseOne" class="panel-collapse collapse">
			<div class="shalatopen">
			<div class="gridcolumn mlr-min5">
				<div class="shalat-col">
					<div class="shalat-icon imsak cflex">
					<svg viewBox="0 0 64 64">
						<path d="M55.9775,28.2549A12.015,12.015,0,0,0,44,17a12.1931,12.1931,0,0,0-1.68.1162,14.9911,14.9911,0,0,0-27.458,1.8848A8.01,8.01,0,0,0,7,27a7.8027,7.8027,0,0,0,.0537.9165A9.0632,9.0632,0,0,0,2,36a8.8759,8.8759,0,0,0,1.2188,4.5083A1,1,0,0,0,4.08,41H59.74a.9993.9993,0,0,0,.8194-.4268A7.942,7.942,0,0,0,62,36,8.03,8.03,0,0,0,55.9775,28.2549Z M9.6016,44.5684c-.3448.37-3.3682,3.6894-3.3682,6.3315a4.1,4.1,0,1,0,8.2,0c0-2.6421-3.0244-5.9619-3.3691-6.332A1.0311,1.0311,0,0,0,9.6016,44.5684Z M24.2686,44.5684C23.9238,44.938,20.9,48.2578,20.9,50.9a4.1,4.1,0,1,0,8.1992,0c0-2.6421-3.0234-5.9619-3.3682-6.3315A1.03,1.03,0,0,0,24.2686,44.5684Z M38.2686,44.5684C37.9238,44.938,34.9,48.2578,34.9,50.9a4.1,4.1,0,1,0,8.1992,0c0-2.6421-3.0234-5.9619-3.3682-6.3315A1.03,1.03,0,0,0,38.2686,44.5684Z M53.667,44.25a1.0012,1.0012,0,0,0-.7315.3179c-.3447.37-3.3691,3.69-3.3691,6.332a4.1,4.1,0,1,0,8.2,0c0-2.6421-3.0234-5.9619-3.3682-6.3315A1,1,0,0,0,53.667,44.25Z"/>
					</svg>
					</div>
					<div class="shalat-box cflex">
						<div><p style="margin-bottom:5px;">Imsak</p><span data-name="imsak"></span></div>
					</div>
				</div>
				<div class="shalat-col">
					<div class="shalat-icon subuh cflex">
					<svg viewBox="0 0 64 64">
						<path d="M55.9775,28.2549A12.015,12.015,0,0,0,44,17a12.1931,12.1931,0,0,0-1.68.1162,14.9911,14.9911,0,0,0-27.458,1.8848A8.01,8.01,0,0,0,7,27a7.8027,7.8027,0,0,0,.0537.9165A9.0632,9.0632,0,0,0,2,36a8.8759,8.8759,0,0,0,1.2188,4.5083A1,1,0,0,0,4.08,41H59.74a.9993.9993,0,0,0,.8194-.4268A7.942,7.942,0,0,0,62,36,8.03,8.03,0,0,0,55.9775,28.2549Z M9.6016,44.5684c-.3448.37-3.3682,3.6894-3.3682,6.3315a4.1,4.1,0,1,0,8.2,0c0-2.6421-3.0244-5.9619-3.3691-6.332A1.0311,1.0311,0,0,0,9.6016,44.5684Z M24.2686,44.5684C23.9238,44.938,20.9,48.2578,20.9,50.9a4.1,4.1,0,1,0,8.1992,0c0-2.6421-3.0234-5.9619-3.3682-6.3315A1.03,1.03,0,0,0,24.2686,44.5684Z M38.2686,44.5684C37.9238,44.938,34.9,48.2578,34.9,50.9a4.1,4.1,0,1,0,8.1992,0c0-2.6421-3.0234-5.9619-3.3682-6.3315A1.03,1.03,0,0,0,38.2686,44.5684Z M53.667,44.25a1.0012,1.0012,0,0,0-.7315.3179c-.3447.37-3.3691,3.69-3.3691,6.332a4.1,4.1,0,1,0,8.2,0c0-2.6421-3.0234-5.9619-3.3682-6.3315A1,1,0,0,0,53.667,44.25Z"/>
					</svg>
					</div>
					<div class="shalat-box cflex">
						<div><p style="margin-bottom:5px;">Subuh</p><span data-name="subuh"></span></div>
					</div>
				</div>
				<div class="shalat-col">
					<div class="shalat-icon dzuhur cflex">
					<svg viewBox="0 0 64 64">
						<circle cx="32" cy="32" r="15"/>
						<path d="M32,13a1,1,0,0,1-1-1V3a1,1,0,0,1,2,0v9A1,1,0,0,1,32,13Z M17.8574,18.8579a.9964.9964,0,0,1-.707-.293l-4.2422-4.2426a1,1,0,1,1,1.4141-1.4141l4.2422,4.2427a1,1,0,0,1-.7071,1.707Z M12,33H3a1,1,0,0,1,0-2h9a1,1,0,0,1,0,2Z M13.6152,51.3848a1,1,0,0,1-.707-1.7071L17.15,45.4351a1,1,0,1,1,1.4141,1.414l-4.2422,4.2427A.9969.9969,0,0,1,13.6152,51.3848Z M32,62a1,1,0,0,1-1-1V52a1,1,0,0,1,2,0v9A1,1,0,0,1,32,62Z M50.3848,51.3848a.9969.9969,0,0,1-.7071-.293l-4.2422-4.2427a1,1,0,1,1,1.4141-1.414l4.2422,4.2426a1,1,0,0,1-.707,1.7071Z M61,33H52a1,1,0,0,1,0-2h9a1,1,0,0,1,0,2Z M46.1426,18.8579a1,1,0,0,1-.7071-1.707l4.2422-4.2427a1,1,0,0,1,1.4141,1.4141L46.85,18.5649A.9964.9964,0,0,1,46.1426,18.8579Z"/>
					</svg>
					</div>
					<div class="shalat-box cflex">
						<div><p style="margin-bottom:5px;">Dzuhur</p><span data-name="dzuhur"></span></div>
					</div>
				</div>
				<div class="shalat-col">
					<div class="shalat-icon ashar cflex">
					<svg viewBox="0 0 64 64">
						<path d="M38.7744,16.75a1,1,0,0,0,1-1V8.542a1,1,0,0,0-2,0V15.75A1,1,0,0,0,38.7744,16.75Z M26.7407,21.1484a1,1,0,0,0,1.4141-1.414l-3.398-3.398a1,1,0,1,0-1.414,1.4141Z M62,30.7676H54.792a1,1,0,0,0,0,2H62a1,1,0,0,0,0-2Z M50.1006,21.4414a.9964.9964,0,0,0,.707-.293l3.398-3.3979a1,1,0,0,0-1.4141-1.4141l-3.3979,3.398a1,1,0,0,0,.707,1.707Z M39.8745,31.9111c.1436-.0044.2871-.0068.43-.0068a13.2989,13.2989,0,0,1,9.8323,4.3465A12.2161,12.2161,0,0,0,28.8527,24.6387,16.1168,16.1168,0,0,1,39.8745,31.9111Z M51.5659,44.4351A11.2818,11.2818,0,0,0,38.7754,34.0073a14.071,14.071,0,0,0-25.7339,1.7656A7.5344,7.5344,0,0,0,5.72,44.1313,8.5348,8.5348,0,0,0,1,51.7227a8.4075,8.4075,0,0,0,1.1431,4.24.9991.9991,0,0,0,.8632.4956H55.0127a1.0008,1.0008,0,0,0,.8169-.4228,7.4345,7.4345,0,0,0,1.3638-4.3125A7.5632,7.5632,0,0,0,51.5659,44.4351Z"/>
					</svg>
					</div>
					<div class="shalat-box cflex">
						<div><p style="margin-bottom:5px;">Ashar</p><span data-name="ashar"></span></div>
					</div>
				</div>
				<div class="shalat-col">
					<div class="shalat-icon magrib cflex">
					<svg viewBox="0 0 64 64">
						<path d="M32,16a1,1,0,0,0,1-1V6a1,1,0,0,0-2,0v9A1,1,0,0,0,32,16Z M17.15,21.5645A1,1,0,0,0,18.5645,20.15l-4.2422-4.2422a1,1,0,1,0-1.4141,1.4141Z M13,35a1,1,0,0,0-1-1H3a1,1,0,0,0,0,2h9A1,1,0,0,0,13,35Z M61,34H52a1,1,0,0,0,0,2h9a1,1,0,0,0,0-2Z M46.1426,21.8574a.9967.9967,0,0,0,.707-.2929l4.2422-4.2422a1,1,0,0,0-1.4141-1.4141L45.4355,20.15a1,1,0,0,0,.7071,1.707Z M19.306,43H44.694a15,15,0,1,0-25.388,0Z M54,45H10a1,1,0,0,0,0,2H54a1,1,0,0,0,0-2Z M46,57H18a1,1,0,0,0,0,2H46a1,1,0,0,0,0-2Z M50,51H14a1,1,0,0,0,0,2H50a1,1,0,0,0,0-2Z"/>
					</svg>
					</div>
					<div class="shalat-box cflex">
						<div><p style="margin-bottom:5px;">Magrib</p><span data-name="maghrib"></span></div>
					</div>
				</div>
				<div class="shalat-col">
					<div class="shalat-icon isya cflex">
					<svg viewBox="0 0 64 64" style="width:auto;height:24px;">
						<path d="M61.4327,33.3949a.9988.9988,0,0,0-1.16.1909,19.497,19.497,0,0,1-13.9512,5.8491H46.298A19.5995,19.5995,0,0,1,35.005,3.8163a1,1,0,0,0-.4824-1.813,1.2507,1.2507,0,0,0-.4141-.0142A28.1254,28.1254,0,0,0,9.8869,44.414c.2384-.1948.4773-.3893.7314-.5655A12.0255,12.0255,0,0,1,28.173,48.1444a11.3285,11.3285,0,0,1,1.2441,3.6963l.0068.0454a10.159,10.159,0,0,1,5.22,6.4114A28.3264,28.3264,0,0,0,61.9728,34.4393.999.999,0,0,0,61.4327,33.3949Z M27.5626,53.2616c-.02-.3423-.06-.7061-.12-1.103a9.4521,9.4521,0,0,0-1.044-3.0913,9.9837,9.9837,0,0,0-8.8906-5.3892h-.0117a9.9555,9.9555,0,0,0-5.7383,1.814,10.1052,10.1052,0,0,0-4.19,6.6953c-.06.3877-.0986.749-.1172,1.0967a8.209,8.209,0,0,0-5.4346,7.7412,1,1,0,0,0,1,.999h.001l29-.0327a1,1,0,0,0,.999-1.0015,8.2116,8.2116,0,0,0-5.4531-7.7285Z"/>
					</svg>
					</div>
					<div class="shalat-box cflex">
						<div><p style="margin-bottom:5px;">Isya</p><span data-name="isya"></span></div>
					</div>
				</div>
			</div>
			</div>
		</div>
	
	</div>
	</div>
	</div>
@endif