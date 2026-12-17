
<div class="panel-thin">
	<div class="head-panel lflex">
		<h1>Sinergi Program</h1>
		<div class="panel-close cflex" onclick="sinergiClose()">
			<svg viewBox="0 0 24 24"><path d="M19,6.41L17.59,5L12,10.59L6.41,5L5,6.41L10.59,12L5,17.59L6.41,19L12,13.41L17.59,19L19,17.59L13.41,12L19,6.41Z" /></svg>
		</div>
	</div>
	<div class="data-panel">
	<div class="scrollbar" id="style-3">
	<div class="relhid panel-padding">
		<div class="relhid pt20 pb20">
			<div class="gridcolumn mlr-min5">
				@php
					$sinergi_program = sinergi_program();
					$perbaris = (int) (setting('gambar_sinergi_program_perbaris') ?: 3);

					// Calculate the total number of iterations needed
					$totalIterations = count($sinergi_program) + ($perbaris - count($sinergi_program) % $perbaris) % $perbaris;
				@endphp

				@for ($key = 0; $key < $totalIterations; $key++)
					@if ($key % $perbaris === 0)
						<tr>
					@endif

					@if ($key < count($sinergi_program))
							<div class="sinergi-col">
								<a href="{{ $sinergi_program[$key]['tautan'] }}" target="_blank">
									<img src="{{ $sinergi_program[$key]['gambar_url'] }}" alt="Gambar {{ $sinergi_program[$key]['judul'] }}" loading="lazy">
									<p>{{ $sinergi_program[$key]['judul'] }}</p>
								</a>
							</div>
							@endif

					@if ($key % $perbaris === $perbaris - 1 || $key === $totalIterations - 1)
						</tr>
					@endif
				@endfor
			</div>
		</div>
	</div>
	</div>
	</div>
</div>