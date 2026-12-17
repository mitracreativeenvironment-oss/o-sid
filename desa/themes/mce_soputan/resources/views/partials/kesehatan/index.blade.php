@extends('theme::layouts.full-content')
@include('theme::commons.asset_highcharts')

@push('styles')
<style type="text/css">
.stunting-box:nth-child(1) .stunting-icon{background:rgba(255,255,255,0.3) url({{ base_url(theme_path() . '/assets/images/svgfile/womanpregnant.svg') }}) no-repeat center;background-size:80% auto;}
.stunting-box:nth-child(2) .stunting-icon{background:rgba(0,0,0,0.15) url({{ base_url(theme_path() . '/assets/images/svgfile/babycheck.svg') }}) no-repeat center;background-size:80% auto;}
.stunting-box:nth-child(3) .stunting-icon{background:rgba(255,255,255,0.3) url({{ base_url(theme_path() . '/assets/images/svgfile/mombaby.svg') }}) no-repeat center;background-size:80% auto;}
.stunting-box:nth-child(4) .stunting-icon{background:rgba(255,255,255,0.3) url({{ base_url(theme_path() . '/assets/images/svgfile/child.svg') }}) no-repeat center;background-size:80% auto;}
.stunting-box:nth-child(5) .stunting-icon{background:rgba(255,255,255,0.3) url({{ base_url(theme_path() . '/assets/images/svgfile/childseat.svg') }}) no-repeat center;background-size:80% auto;}
.stunting-box:nth-child(6) .stunting-icon{background:rgba(255,255,255,0.3) url({{ base_url(theme_path() . '/assets/images/svgfile/baby.svg') }}) no-repeat center;background-size:80% auto;}
</style>
@endpush

@section('content')
<div class="pagestyle">
	<div class="header trans-h">
		<div class="headerbg trans-h">
			<div class="headerbg-image trans-h" style="background-image: url('{{ base_url(theme_path() . '/assets/images/head/kesehatan.webp') }}');"></div>
		</div>
		@include('theme::partials.header')
	</div>
	<div class="pagehead">
		@include('theme::support.pagegraph')
		<div class="pagehead-title cflex">
			<img class="trans-def" src="{{ base_url(theme_path() . '/assets/images/icon/stunting.webp') }}" loading="lazy">
			<h1 class="animation-title">{{ $title; }}</h1>
		</div>
	</div>
	<div class="pagedata mt30">
		<div class="main-container">
			<form class="form form-horizontal" action="" method="get">
				<div class="gridcolumn mlr-min5">
					<div class="form-30">
						<select name="kuartal" id="kuartal" required class="form-control" title="Pilih salah satu">
							@foreach (kuartal2() as $item)
							<option value="{{ $item['ke'] }}" @selected($item['ke'] == $kuartal)>
								Kuartal ke {{ $item['ke'] }}
								({{ $item['bulan'] }})
							</option>
							@endforeach
						</select>
					</div>
					<div class="form-30">
						<select name="tahun" id="tahun" class="form-control" title="Pilih salah satu">
							@foreach ($dataTahun as $item)
							<option value="{{ $item->tahun }}" @selected($item->tahun == $tahun)>{{ $item->tahun }}</option>
							@endforeach
						</select>
					</div>
					<div class="form-30">
						<select name="id_posyandu" id="id_posyandu" class="form-control" title="Pilih salah satu">
							<option value="">Semua</option>
							@foreach ($posyandu as $item)
								<option value="{{ $item->id }}" @selected($item->id == $idPosyandu)>
								{{ $item->nama }}</option>
							@endforeach
						</select>
					</div>
					<div class="form-1">
						<button type="submit" class="btn custombtn btn-medium bggradient difle-c" id="cari">
                            <p>Sesuaikan</p>
                        </button>
					</div>
				</div>
            </form>
			<div id="stunting-list"></div>
		</div>	
	</div>
</div>
@endsection

@push('scripts')
    <script type="text/javascript">
        $(document).ready(function() {
            const tahun = document.getElementById('tahun').value
            const kuartal = document.getElementById('kuartal').value
            const idPosyandu = document.getElementById('id_posyandu').value
            const widgetTemplate = `@include('theme::partials.kesehatan.widget_item')`
            const templateStunting = document.createElement('template')
            templateStunting.innerHTML = `@include('theme::partials.kesehatan.chart_stunting_umur')`
            const stuntingUmurNode = templateStunting.content.firstElementChild
            const templatePosyandu = document.createElement('template')
            templatePosyandu.innerHTML = `@include('theme::partials.kesehatan.chart_stunting_posyandu')`
            const posyanduNode = templatePosyandu.content.firstElementChild
            const scorecardNode = document.createElement('div')
            const loadStunting = function(tahun, kuartal, idPosyandu) {
                const stuntingList = document.getElementById('stunting-list');
                $.ajax({
                    url: `{{ ci_route('internal_api.stunting') }}`,
                    data: {
                        'tahun': tahun,
                        'kuartal': kuartal,
                        'idPosyandu': idPosyandu
                    },
                    type: "GET",
                    beforeSend: function() {
                        stuntingList.innerHTML = `@include('theme::commons.loading')`
                    },

                    success: function(data) {
                        stuntingList.innerHTML = ''
                        const widgets = data.data[0]['attributes']['widgets']
                        const chartStuntingUmurData = data.data[0]['attributes']['chartStuntingUmurData']
                        const chartStuntingPosyanduData = data.data[0]['attributes']['chartStuntingPosyanduData']
                        const scorecard = data.data[0]['attributes']['scorecard']
                        const widgetList = document.createElement('div')
                        widgetList.className = `gridcolumn mlr-min5`
                        stuntingList.appendChild(widgetList)
                        stuntingList.appendChild(stuntingUmurNode)
                        stuntingList.appendChild(posyanduNode)
                        stuntingList.appendChild(scorecardNode)
                        widgets.forEach(element => {
                            widgetList.innerHTML +=
                                widgetTemplate.replace('@@bg-color', (element['bg-color'] == 'bg-gray' ? 'bg-danger' : element['bg-color']))
                                .replace('@@icon', element.icon)
                                .replace('@@title', element.title)
                                .replace('@@total', element.total)

                        });

                        generateChart(chartStuntingUmurData)
                        generatePosyandu(chartStuntingPosyanduData)
                        generateScorecard(scorecard)
                    }
                });
            }

            const generateChart = function(chartStuntingUmurData) {
                chartStuntingUmurData.forEach(function(item) {
                    Highcharts.chart(item['id'], {
                        chart: {
                            type: 'pie'
                        },
                        title: {
                            text: item['title']
                        },
                        tooltip: {
                            valueSuffix: '%'
                        },
                        plotOptions: {
                            series: {
                                allowPointSelect: true,
                                cursor: 'pointer',
                                colors: ['blue', 'red'],
                                showInLegend: true,
                            },
                            pie: {
                                dataLabels: {
                                    enabled: true,
                                    distance: -50,
                                    format: '{point.y:,.1f} %'
                                }
                            }
                        },
                        series: [{
                            type: 'pie',
                            name: 'percentage',
                            colorByPoint: true,
                            data: item['data']
                        }]

                    })
                })
            }

            const generatePosyandu = function(chartStuntingPosyanduData) {
                Highcharts.chart('chart_posyandu', {
                    chart: {
                        type: 'column'
                    },
                    title: {
                        text: 'Grafik Kasus Stunting per-Posyandu'
                    },
                    xAxis: {
                        categories: chartStuntingPosyanduData['categories']
                    },
                    yAxis: {
                        min: 0,
                        title: {
                            text: 'Angka Kasus Stunting'
                        }
                    },
                    colors: ['#028EFA', '#5EE497', '#FDB13B'],
                    series: chartStuntingPosyanduData['data']

                })
            }
            const generateScorecard = function(scorecard) {
                const _url = `{{ ci_route('data-kesehatan.scorecard') }}`
                $.post(_url, {
                    scorecard: scorecard
                }, (html) => scorecardNode.innerHTML = html)
            }
            loadStunting(tahun, kuartal, idPosyandu)
        });
    </script>
@endpush