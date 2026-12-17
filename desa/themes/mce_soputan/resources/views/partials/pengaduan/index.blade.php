@extends('theme::layouts.full-content')

@section('content')
<div class="pagestyle pengaduanstyle">
	<div class="header trans-h">
		<div class="headerbg trans-h">
			<div class="headerbg-image trans-h" style="background-image: url('{{ base_url(theme_path() . '/assets/images/head/infopublik.webp') }}');"></div>
		</div>
		@include('theme::partials.header')
	</div>
	<div class="pagehead">
		@include('theme::support.pagegraph')
		<div class="pagehead-title cflex">
			<img class="trans-def" src="{{ base_url(theme_path() . '/assets/images/icon/pengaduan.webp') }}" loading="lazy">
			<h1 class="animation-title">Pengaduan</h1>
		</div>
	</div>
	<div class="pagedata mt10">
		<div class="main-container">
			<div class="container-sticky">
				<div class="stickyside-left2 no-print">
					<div class="stickyside-top">
						<div class="form-change mt20">
							<button type="button" class="btn custombtn btn-big bggradient btnblock cflex" data-toggle="modal" data-target="#newpengaduan"><svg viewBox="0 0 24 24"><path d="M19,13H13V19H11V13H5V11H11V5H13V11H19V13Z" /></</svg><p style="margin:0 0 0 5px;">Buat Pengaduan</p></button>
						</div>
						<div class="left-head to-center mt15 brd-radius7">
							<div class="relhid left-head-inner to-center">
							<img class="trans-def" src="{{ base_url(theme_path() . '/assets/images/vec-report.webp') }}" loading="lazy">
							<p>Filter Pengaduan berdasarkan Status yang tersedia atau lakukan pencarian dengan kata kunci</p>
							</div>
						</div>
						<div class="form-change mt15">
							<select class="form-control select2" id="caristatus" name="caristatus">
								<option value="">Semua Status</option>
								<option value="1">Menunggu Diproses</option>
								<option value="2">Sedang Diproses</option>
								<option value="3">Selesai Diproses</option>
							</select>
						</div>	
						<div class="form-change mt15">
							<input type="text" name="cari-pengaduan" value="" placeholder="Cari pengaduan disini..." class="form-control">
						</div>
						<div class="form-change mt15">
							<button id="btn-search" type="button" class="btn custombtn btn-big bggradient btnblock cflex">Sesuaikan</button>
						</div>
					</div>	
				</div>
				<div class="stickymain2">
					<div class="lapak-area">
						@include('theme::commons.notifikasi')
						<div id="pengaduan-list" style="padding:0;"></div>
						@include('theme::commons.pagination')
					</div>
				</div>
			</div>	
		</div>	
	</div>
</div>

<div class="modal center fade" id="pengaduan-detail" tabindex="-1" role="dialog" aria-labelledby="pengaduan-detail" aria-hidden="true">
				<div class="modal-dialog" role="document">
				<div class="inner-modal animate__bounceIn animated">
					<div class="modal-head lflex">
						<h1>Detail Pengaduan</h1>
						<div class="panel-close cflex" data-dismiss="modal" aria-label="Close">
							<svg viewBox="0 0 24 24"><path d="M19,6.41L17.59,5L12,10.59L6.41,5L5,6.41L10.59,12L5,17.59L6.41,19L12,13.41L17.59,19L19,17.59L13.41,12L19,6.41Z" /></svg>
						</div>
					</div>
					<div class="data-panel">
						<div class="scrollbar" id="style-3">
						<div class="relhid panel-padding">
							<div class="relhid pb20">
								<div class="detail-pengaduan">
								<div class="modal-body">
								</div>
								</div>
							</div>
						</div>
						</div>
					</div>
				</div>
				</div>
			</div>

<div class="modal center fade" id="newpengaduan" tabindex="-1" role="dialog" aria-labelledby="newpengaduan" aria-hidden="true">
				<div class="modal-dialog">
				<div class="inner-modal animate__bounceIn animated">
					<div class="modal-head lflex">
						<h1>Buat Pengaduan</h1>
						<div class="panel-close cflex" data-dismiss="modal" aria-label="Close">
							<svg viewBox="0 0 24 24"><path d="M19,6.41L17.59,5L12,10.59L6.41,5L5,6.41L10.59,12L5,17.59L6.41,19L12,13.41L17.59,19L19,17.59L13.41,12L19,6.41Z" /></svg>
						</div>
					</div>
					<div class="data-panel">
						<div class="scrollbar" id="style-3">
						<div class="relhid panel-padding">
							<div class="relhid pt10 pb20">
							<form action="{{ $form_action }}" method="POST" enctype="multipart/form-data">
								<div class="modal-body">
									<!-- Notifikasi -->
									@include('theme::commons.notifikasi')
									@php $data = 	session('data', []) @endphp
									<div class="form-group">
										<input name="nik" type="text" maxlength="16" class="form-control" placeholder="NIK" value="{{ $data['nik'] }}">
									</div>
									<div class="form-group">
										<input name="nama" type="text" class="form-control" placeholder="Nama*" value="{{ $data['nama'] }}" required>
									</div>
									<div class="form-group">
										<input name="email" type="email" class="form-control" placeholder="Email" value="{{ $data['email'] }}">
									</div>
									<div class="form-group">
										<input name="telepon" type="text" class="form-control" placeholder="Telepon" value="{{ $data['telepon'] }}">
									</div>
									<div class="form-group">
										<input name="judul" type="text" class="form-control" placeholder="Judul*" value="{{ $data['judul'] }}" required>
									</div>
									<div class="form-group">
										<textarea style="line-height:1;min-height:10vh;" name="isi" class="form-control" placeholder="Isi Pengaduan*" rows="5" required>{{ $data['isi'] }}</textarea>
									</div>
									<div class="form-group">
										<div class="input-group">
											<input type="text" accept="image/*" onchange="readURL(this);" class="form-control" id="file_path" placeholder="Unggah Foto"name="foto" >
											<input type="file" accept="image/*" onchange="readURL(this);" class="hidden" id="file" name="foto">
											<span class="input-group-btn">
												<button type="button" class="btn custombtn btn-medium bg1 cflex" style="margin-left:5px;border-radius:4px;" id="file_browser"><svg style="width:22px;fill:#fff;" viewBox="0 0 24 24"><path d="M4,4H7L9,2H15L17,4H20A2,2 0 0,1 22,6V18A2,2 0 0,1 20,20H4A2,2 0 0,1 2,18V6A2,2 0 0,1 4,4M12,7A5,5 0 0,0 7,12A5,5 0 0,0 12,17A5,5 0 0,0 17,12A5,5 0 0,0 12,7M12,9A3,3 0 0,1 15,12A3,3 0 0,1 12,15A3,3 0 0,1 9,12A3,3 0 0,1 12,9Z" /></svg></button>
											</span>
										</div>
										<small>Gambar: png,jpg,jpeg</small><br>
										<br><img id="blah" src="#" alt="gambar" class="img-responsive hidden" loading="lazy">
									</div>
									<div class="form-group" style="margin:0 auto !important;">
										<div class="formbot cflex">
											<div class="cflex">
											<img id="captcha" src="{{ ci_route('captcha') }}" alt="CAPTCHA Image">
											<button type="button" class="btn custombtn btn-medium bg2 cflex" style="margin:0 5px;" onclick="document.getElementById('captcha').src = '{{ ci_route('captcha') }}?' + Math.random();"><svg viewBox="0 0 24 24"><path d="M17.65,6.35C16.2,4.9 14.21,4 12,4A8,8 0 0,0 4,12A8,8 0 0,0 12,20C15.73,20 18.84,17.45 19.73,14H17.65C16.83,16.33 14.61,18 12,18A6,6 0 0,1 6,12A6,6 0 0,1 12,6C13.66,6 15.14,6.69 16.22,7.78L13,11H20V4L17.65,6.35Z" /></svg></button>
											</div>
											<input type="text" class="form-control" name="captcha_code" maxlength="6" value="{{ $notif['data']['captcha_code'] }}" placeholder="Isikan jawaban" required>
										</div>
									</div>
								</div>
								<div class="cflex mt15">

									<button type="submit" class="btn custombtn btn-big bgpink cflex" style="margin-bottom:50px;"><svg viewBox="0 0 24 24"><path d="M2,21L23,12L2,3V10L17,12L2,14V21Z" /></svg><p class="cwhite" style="margin:0 0 0 5px;">Kirim</p></button>
								</div>
								
							</form>
							</div>
						</div>
						</div>
					</div>
				</div>
				</div>
			</div>
@endsection

@push('scripts')
    <script type="text/javascript">
        $(document).ready(function() {
            const pageSize = {{ theme_config('jumlah_pengaduan_perhalaman') }}

            let pageNumber = 1
            let status = ''
            let cari = $('input[name=cari-pengaduan]').val()
            window.setTimeout(function() {
                $("#notifikasi").fadeTo(500, 0).slideUp(500, function() {
                    $(this).remove();
                });
            }, 2000);

            var data = {{ count(session('data') ?? []) }};
            if (data) {
                $('#newpengaduan').modal('show');
            }

            $('#btn-search').click(function() {
                pageNumber = 1
                cari = $('input[name=cari-pengaduan]').val()
                status = $('#caristatus').val()
                loadPengaduan(pageNumber)
            })

            const loadPengaduan = function(pageNumber) {
                let _filter = []
                if (status) {
                    _filter.push('filter[status]=' + status)
                }
                if (cari) {
                    _filter.push('filter[search]=' + cari)
                }
                let _filterString = _filter.length ? _filter.join('&') : ''
                $.ajax({
                    url: `{{ ci_route('internal_api.pengaduan') }}?sort=-created_at&page[number]=${pageNumber}&page[size]=${pageSize}&${_filterString}`,
                    type: "GET",
                    beforeSend: function() {
                        const pengaduanList = document.getElementById('pengaduan-list');
                        pengaduanList.innerHTML = `<div class="dataload cflex"><div class="fa fa-circle-o-notch fa-spin fa-2x" role="status"><span class="sr-only">Loading...</span></div></div>`;
                    },
                    dataType: 'json',
                    data: {

                    },
                    success: function(data) {
                        displayPengaduan(data);
                        initPagination(data);
                    }
                });
            }

            const displayPengaduan = function(dataPengaduan) {
                const pengaduanList = document.getElementById('pengaduan-list');
                pengaduanList.innerHTML = '';
                if (!dataPengaduan.data.length) {
                    pengaduanList.innerHTML = `<div class="alert alert-info" role="alert">Data tidak tersedia</div>`
                    return
                }
                const ulBlock = document.createElement('ul');
                ulBlock.className = 'list-group fa-padding';
                dataPengaduan.data.forEach(item => {
                    const card = document.createElement('li');
                    const labelComment = `<div class="status lflex"><div class="status-icon bgcyan cflex"><svg viewBox="0 0 24 24"><path d="M9,22A1,1 0 0,1 8,21V18H4A2,2 0 0,1 2,16V4C2,2.89 2.9,2 4,2H20A2,2 0 0,1 22,4V16A2,2 0 0,1 20,18H13.9L10.2,21.71C10,21.9 9.75,22 9.5,22V22H9M16,14V13C16,11.67 13.33,11 12,11C10.67,11 8,11.67 8,13V14H16M12,6A2,2 0 0,0 10,8A2,2 0 0,0 12,10A2,2 0 0,0 14,8A2,2 0 0,0 12,6Z" /></svg></div><p class="nowrap label-`+ (item.attributes.child_count ? '' : '')+ ` ">${item.attributes.child_count} Tanggapan</p></div>`
                    const isi = `<span>${item.attributes.isi.substring(0,50)}` + (item.attributes.isi.length > 50 ? `<label class="text-info">selengkapnya...</label>` : '') + `</span>`
                    const image = item.attributes.foto ? `<img class="img-thumbnail" src="${item.attributes.foto}" alt="Foto Pengaduan">` : ``
                    let labelStatus;
                    switch (item.attributes.status) {
                        case 1:
						labelStatus = `<div class="status lflex"><div class="status-icon bgorange cflex"><svg viewBox="0 0 24 24"><path d="M11,18H13V16H11V18M12,6A4,4 0 0,0 8,10H10A2,2 0 0,1 12,8A2,2 0 0,1 14,10C14,12 11,11.75 11,15H13C13,12.75 16,12.5 16,10A4,4 0 0,0 12,6M5,3H19A2,2 0 0,1 21,5V19A2,2 0 0,1 19,21H5A2,2 0 0,1 3,19V5A2,2 0 0,1 5,3Z" /></svg></div><p class="nowrap">Belum Diproses</p></div>`
						break;
					case 2:
						labelStatus = `<div class="status lflex"><div class="status-icon bgviola cflex"><svg viewBox="0 0 24 24"><path d="M13,13H11V7H13M13,17H11V15H13M12,2A10,10 0 0,0 2,12A10,10 0 0,0 12,22A10,10 0 0,0 22,12A10,10 0 0,0 12,2Z" /></svg></div><p class="nowrap">Sedang Diproses</p></div>`
						break;
					case 3:
						labelStatus = `<div class="status lflex"><div class="status-icon bggreen cflex"><svg viewBox="0 0 24 24"><path d="M12 2C6.5 2 2 6.5 2 12S6.5 22 12 22 22 17.5 22 12 17.5 2 12 2M10 17L5 12L6.41 10.59L10 14.17L17.59 6.58L19 8L10 17Z" /></svg><p class="nowrap">Selesai Diproses</p></div>`
						break;
                    }
                    card.className = `list-group-item status${item.attributes.status} allstatus`;
                    card.innerHTML = `
					<div class="itempengaduan mt20 brd-radius7">
						<div class="relhid pengaduan-row">
						<div class="gridcolumn mlr-min20">
							<div class="pengaduan-left">
								<div class="speak lflex">
									<svg viewBox="0 0 24 24"><path d="M20 2V4L4 8V6H2V18H4V16L6 16.5V18.5C6 20.4 7.6 22 9.5 22S13 20.4 13 18.5V18.3L20 20V22H22V2H20M11 18.5C11 19.3 10.3 20 9.5 20S8 19.3 8 18.5V17L11 17.8V18.5Z" /></svg>
									<div>
										<h3>Pelapor : <b>${item.attributes.nama}</b></h3>
										<h3>Tanggal : ${item.attributes.created_at}</h3>
									</div>
								</div>
								<div class="pengaduan-title">
									<h1>${item.attributes.judul}</h1>
									<p class="mt5">${isi}</p>
								</div>
							</div>
							<div class="pengaduan-right">
								<div class="pengaduan-right-inner">
									<div class="lflex">
									<div>
									<div class="pengaduan-info-item">${labelStatus}</div>
									<div class="pengaduan-info-item mt5">${labelComment}</div>
									</div>
									</div>
								</div>
							</div>
						</div>
						</div>
					</div>									
				`;
                    card.onclick = function() {
                        let _comments = []
                        const image = item.attributes.foto ? `<img src="${item.attributes.foto}" alt="Foto Pengaduan" loading="lazy">` : ``
                        if (item.attributes.child_count) {
                            item.attributes.child.forEach(comment => {
                                _comments.push(`
								<div class="head-module-small mt20"><h1>Tanggapan</h1></div>
							<table class="table-pengaduan mt15">
								<tr>
									<td style="width:35% !important;">Ditanggapi oleh</td><td style="width:15px;text-align:center;">:</td><td>${comment.nama}</td>
								</tr>
								<tr>
									<td style="width:35% !important;">Tanggal</td><td style="width:15px;text-align:center;">:</td><td>${comment.created_at}</td>
								</tr>
								<tr>
									<td style="width:35% !important;">Tanggapan</td><td style="width:15px;text-align:center;">:</td><td>${comment.isi}</td>
								</tr>
							</table>
							`)
                            });
                        }
                        const htmlBody = `
					<div class="row">
						<div class="col-md-12">
							<div class="head-pengaduan mt10 mb10">${item.attributes.judul}</div>
							<div class="cflex image-pengaduan">
							${image}
							</div>
							<div class="pengaduan-isi">
									<p>${item.attributes.isi}</p>
									</div>	
							
							<table class="table-pengaduan mt15">
								<tr>
									<td style="width:35% !important;">Pelapor</td><td style="width:15px;text-align:center;">:</td><td>${item.attributes.nama}</td>
								</tr>
								<tr>
									<td style="width:35% !important;">Tanggal</td><td style="width:15px;text-align:center;">:</td><td>${item.attributes.created_at}</td>
								</tr>
							</table>							
						</div>
					</div> ${_comments.join('')}`;

                        $('#pengaduan-detail').modal('show')
                        $('#pengaduan-judul').text(item.attributes.judul)

                        $('#pengaduan-detail .modal-body').html(htmlBody)
                    }
                    pengaduanList.appendChild(card);
                });
            }

            $('.pagination').on('click', '.btn-page', function() {
                var page = $(this).data('page');
                loadPengaduan(page);
            });

            loadPengaduan(pageNumber);
        });

        function readURL(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();

                reader.onload = function(e) {
                    $('#blah').removeClass('hidden');
                    $('#blah').attr('src', e.target.result).width(150).height(auto);
                };

                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
@endpush
