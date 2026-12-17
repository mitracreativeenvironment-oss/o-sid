
<div class="panel-thin">
	<div class="head-panel lflex">
		<h1>Profil {{ ucwords(setting('sebutan_desa')) }}</h1>
		<div class="panel-close cflex" onclick="profileClose()">
			<svg viewBox="0 0 24 24"><path d="M19,6.41L17.59,5L12,10.59L6.41,5L5,6.41L10.59,12L5,17.59L6.41,19L12,13.41L17.59,19L19,17.59L13.41,12L19,6.41Z" /></svg>
		</div>
	</div>
	<div class="data-panel">
	<div class="scrollbar" id="style-3">
	<div class="relhid panel-padding">
		<div class="pt20 pb20">
			<ul role="tablist" class="nav nav-tabs custom-tabs difle-c" id="tab-arsip">
					<li class="active" role="presentation"><a data-toggle="tab" role="tab" aria-controls="ekologi" href="#ekologi" style="background:transparent!important;">Ekologi</a></li>
					<li role="presentation"><a data-toggle="tab" role="tab" aria-controls="internet" href="#internet" style="background:transparent!important;">Internet</a></li>
					<li role="presentation"><a data-toggle="tab" role="tab" aria-controls="status_adat" href="#status_adat" style="background:transparent!important;">Status {{ ucwords(setting('sebutan_desa')) }}</a></li>
				</ul>
				
				<div class="tab-content">
				
					@foreach (['ekologi' => 'profil_ekologi', 'internet' => 'profil_internet', 'status_adat' => 'profil_status'] as $jenis => $jenis_profil)
						
						<div id="{{ $jenis }}" class="tab-pane fade in @if ($jenis == 'ekologi') active @endif" role="tabpanel">
							
									<table class="table table-profil mt10">
										
											@foreach ($$jenis_profil as $profil)
											<tr>
												<td style="max-width:70px!important;">{{ $profil->judul }}</td>
												<td style="width:20px;text-align:center;">:</td>
												<td class="color1">
													@php
													$isImageOrFile = in_array($profil->key, ['struktur_adat', 'dokumen_regulasi_penetapan_kampung_adat']);
													$fileExists = !empty($profil['value']) && file_exists(LOKASI_DOKUMEN . $profil['value']);
													@endphp
													
													@if ($fileExists && $isImageOrFile)
													<a href="{{ base_url(LOKASI_DOKUMEN . $profil['value']) }}" target="_blank" class="btn btn-small btn-primary" style="color:#fff !important;">
														<i class="fa fa-eye"></i> Lihat
													</a>
													@else
													{{ $isImageOrFile ? '-' : $profil['value'] }}
													@endif
												</td>
											</tr>
											@endforeach

									</table>
							
						</div>
						
					@endforeach

				</div>
		</div>
	</div>
	</div>
	</div>
</div>