@if (!empty($widget_keuangan['tahun']) && null !== $widget_keuangan['tahun'])
    @include('theme::commons.asset_highcharts')

	<div class="apbpop">
    <div class="box">
        <div class="box-body">
            <div id="widget-keuangan-container">
                <div id="grafik-judul" style="width: 100%; position: static;">
                    <div class="dropdown" style="position:absolute; top:0;">
                        <button
                            class="dropdown-toggle btn btn-apb cflex"
                            href="#"
                            role="button"
                            id="dropdownMenuLink"
                            data-toggle="dropdown"
                            aria-haspopup="true"
                            aria-expanded="false"
                            style="margin-top: 0"
                        >
                        <svg viewBox="0 0 24 24"><path d="M16,12A2,2 0 0,1 18,10A2,2 0 0,1 20,12A2,2 0 0,1 18,14A2,2 0 0,1 16,12M10,12A2,2 0 0,1 12,10A2,2 0 0,1 14,12A2,2 0 0,1 12,14A2,2 0 0,1 10,12M4,12A2,2 0 0,1 6,10A2,2 0 0,1 8,12A2,2 0 0,1 6,14A2,2 0 0,1 4,12Z" /></svg>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-left">
                            @foreach ($widget_keuangan['tahun'] as $key)
                                <li><a class="dropdown-item"><b>{{ $key }}</b></a></li>
                                <li><a class="dropdown-item" onclick="gantiTipe('pelaksanaan'); gantiTahun('{{ $key }}')">Pelaksanaan APBDes</a></li>
                                <li><a class="dropdown-item" onclick="gantiTipe('pendapatan'); gantiTahun('{{ $key }}')">Pendapatan APBDes</a></li>
                                <li><a class="dropdown-item" onclick="gantiTipe('belanja'); gantiTahun('{{ $key }}')">Belanja APBDes</a></li>
                            @endforeach
                        </ul>
                    </div>
                    <h3></h3>
                    <p id="grafik-tahun"></p>
                </div>
                <div id="grafik-container">
                </div>
            </div>
        </div>
    </div>
	</div>

    <script type="text/javascript">
        var rawData = {!! $widget_keuangan['data'] !!};
        var year = "{{ $widget_keuangan['tahun_terbaru'] }}";
        let tipe = "pelaksanaan"

        function displayChart(tahun, tipe) {
            resetContainer();
            switch (tipe) {
                case "pelaksanaan":
                    var judulGrafik = 'Pelaksanaan APBDes';
                    var tipeGrafik = 'res_pelaksanaan';
                    break;

                case "belanja":
                    var judulGrafik = 'Belanja APBDes';
                    var tipeGrafik = 'res_belanja';
                    break;

                case "pendapatan":
                    var judulGrafik = 'Pendapatan APBDes';
                    var tipeGrafik = 'res_pendapatan';
                    break;
            }
            var chartData = rawData[tahun][tipeGrafik];
            $("#widget-keuangan-container h3").text(judulGrafik);
            $("#grafik-container").append("<div id='graph-legend' class='graph'></div>");
            Highcharts.chart("graph-legend", {
                chart: {
                    type: 'bar',
                    margin: 0,
                    backgroundColor: "rgba(0,0,0,0)",
                    spacing: [0, 0, 0, 0],
                    height: 20
                },

                title: {
                    text: ''
                },

                subtitle: {
                    y: -2,
                    style: {
                        "color": "#000"
                    },
                    text: '',
                },

                xAxis: {
                    visible: false,
                    categories: [''],
                },

                tooltip: {
                    valueSuffix: ''
                },

                plotOptions: {
                    bar: {
                        dataLabels: {
                            enabled: true
                        },
                    },

                    series: {
                        pointPadding: 0,
                        groupPadding: 0,
                        dataLabels: {
                            align: 'right',
                            inside: true,
                            shadow: false,
                            color: '#000',
                        },
                        grouping: false,
                    },
                },

                credits: {
                    enabled: false
                },

                yAxis: {
                    visible: false
                },

                exporting: {
                    enabled: false
                },

                legend: {
                    padding: 0,
                    margin: 0,
                    verticalAlign: 'middle',
                    maxHeight: 20
                },

                series: [{
                        name: 'Anggaran',
                        color: 'var(--color1)',
                        data: [],
                    },
                    {
                        name: 'Realisasi',
                        color: 'var(--color2)',
                        data: [],
                    }
                ]
            });
            //Eksekusi chart dengan for loop
            if (chartData) {
                chartData.forEach(function(subData, idx) {
                    if (subData['nama']) {
                        if ((!subData['realisasi'] && !subData['anggaran'])) {
                            $("#grafik-container").append(
                                "<div class='graph-sub' id='graph-sub-" + idx + "'>" + subData['nama'] + "</div><div id='graph-" +
                                idx + "' class='graph-not-available'>Data tidak tersedia.</div>");
                        } else {
                            var persentase = parseInt(subData['realisasi']) / (parseInt(subData['realisasi']) + parseInt(subData[
                                'anggaran'])) * 100;
                            if (isNaN(persentase)) {
                                persentase = 0;
                            }
                            persentase = Math.round(persentase);
                            $("#grafik-container").append(
                                "<div class='graph-sub' id='graph-sub-" + idx + "'>" + subData['nama'] + "</div><div id='graph-" +
                                idx + "' class='graph'></div>");
                            Highcharts.chart("graph-" + idx, {
                                chart: {
                                    type: 'bar',
                                    margin: 0,
                                    height: 40,
                                    backgroundColor: "transparent",
                                    spacingBottom: 0,
                                },

                                title: {
                                    text: ''
                                },

                                subtitle: {
                                    y: -2,
                                    style: {
                                        "color": "#000"
                                    },
                                    text: '',
                                },

                                xAxis: {
                                    visible: false,
                                    categories: [''],
                                },

                                tooltip: {
                                    valueSuffix: '',
                                    backgroundColor: "#fff",
                                    hideDelay: 0,
                                    shape: "square",
                                    outside: true,
                                },

                                plotOptions: {
                                    bar: {
                                        dataLabels: {
                                            enabled: true
                                        },
                                    },

                                    series: {
                                        pointPadding: 0,
                                        groupPadding: 0,
                                        dataLabels: {
                                            align: 'right',
                                            inside: true,
                                            shadow: false,
                                            color: '#fff',
                                        },
                                        grouping: true,
                                    },
                                },

                                credits: {
                                    enabled: false
                                },

                                yAxis: {
                                    visible: false
                                },

                                exporting: {
                                    enabled: false
                                },

                                legend: {
                                    enabled: false
                                },

                                series: [{
                                    name: 'Anggaran',
                                    color: 'var(--color1)',
									borderRadius: '15',
                                    data: [parseInt(subData['anggaran'])],
                                    dataLabels: {
                                        formatter: function() {
                                            if (parseInt(subData['realisasi']) <= parseInt(subData['anggaran'])) {
                                                return "Rp. " + Highcharts.numberFormat(subData['anggaran'], '.', ',');
                                            } else {
                                                return "";
                                            }
                                        },
                                        style: {
                                            "textOutline": ""
                                        },
                                    },
                                    tooltip: {
                                        pointFormatter: function() {
                                            return 'Anggaran: <b>Rp. ' + Highcharts.numberFormat(this.y, '.', ',') + '</b>';
                                        }
                                    }
                                }, {
                                    name: 'Realisasi',
                                    color: 'var(--color2)',
									borderRadius: '15',
                                    data: [parseInt(subData['realisasi'])],
                                    dataLabels: {
                                        formatter: function() {
                                            if (parseInt(subData['realisasi']) > parseInt(subData['anggaran'])) {
                                                return "Rp. " + Highcharts.numberFormat(subData['realisasi'], '.', ',');
                                            } else {
                                                return "Rp. " + Highcharts.numberFormat(subData['realisasi'], '.', ',');
                                            }
                                        },
                                        style: {
                                            "textOutline": ""
                                        },
                                    },
                                    tooltip: {
                                        pointFormatter: function() {
                                            return 'Realisasi: <b>Rp. ' + Highcharts.numberFormat(this.y, '.', ',') + '</b>';
                                        }
                                    }
                                }]
                            });
                        }
                    }
                });
            }

            $("p#grafik-tahun").text("Tahun " + year);
        }

        function resetContainer() {
            $("#grafik-container").html("");
        }

        function gantiTahun(newThn) {
            year = newThn;
            displayChart(year, tipe);
        }

        function gantiTipe(newType) {
            tipe = newType;
            displayChart(year, tipe);
        }

        $("#keuangan-selector").change(function() {
            gantiTahun($("#keuangan-selector").val());
        })

        $(document).ready(function() {
            //Realisasi Pelaksanaan APBD
            $("#keuangan-selector").val("{{ $widget_keuangan['tahun_terbaru'] }}")
            displayChart(year, tipe);
        });
    </script>
@endif
