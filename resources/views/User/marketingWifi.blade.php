@extends('layouts.user')

@section('content')
    <div class="x_title">
        <div class="col-xl-6 col-md-6 col-sm-6 col-xs-12"></div>
        <div class="col-xl-6 col-md-6 col-sm-6 col-xs-12">
        <div class="pull-right">
            <button type="button" id="buscar-btn" class="btn btn-sm btn-primary" style="margin-left: 10px; margin-top: 3px;">Buscar</button>
            <div class="input-prepend input-group pull-left" style="width: 300px;">
                <span class="add-on input-group-addon"><i class="glyphicon glyphicon-calendar fa fa-calendar"></i></span>
                <input type="text" name="reportrange" id="reportrange" class="form-control">
                <input type="hidden" id="start" name="start">
                <input type="hidden" id="end" name="end">
            </div>
        </div>
    </div>
    </div>
        <div class="clearfix"></div>
    </div>
    <div class="col-xs-12">
        <div class="row">
            <div class="col-md-6">
                <div class="x_panel">
                    <div class="x_title">
                        <h2>Impresiones</h2>
                        <ul class="nav navbar-right panel_toolbox">
                            <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a></li>
                            <li><a data-toggle="modal" data-target=".bs-graphic-modal-sm"><i class="fa fa-info-circle"></i></a></li>
                        </ul>
                        <div class="clearfix"></div>
                    </div>
                    <div class="x_content">
                        <div id="noDataMessageImpresiones" class="alert alert-warning text-center" role="alert">No existen datos para mostrar</div>
                        <div class="demo-container" style="height:280px">
                            <canvas id="impresiones-responses" class="demo-placeholder"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="x_panel">
                    <div class="x_title">
                        <h2>Interacciones</h2>
                        <ul class="nav navbar-right panel_toolbox">
                            <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a></li>
                            <li><a data-toggle="modal" data-target=".bs-graphic2-modal-sm"><i class="fa fa-info-circle"></i></a></li>
                        </ul>
                        <div class="clearfix"></div>
                    </div>
                    <div class="x_content">
                        <div id="noDataMessageInteracciones" class="alert alert-warning text-center" role="alert">No existen datos para mostrar</div>
                        <div class="demo-container" style="height:280px">
                            <canvas id="wifi-responses" class="demo-placeholder"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--end grafica-->

        <div class="row">
            <div class="col-xs-12">
                <div class="x_panel">
                    <div class="x_title">
                        <h2>Resumen</h2>
                        <ul class="nav navbar-right panel_toolbox">
                            <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a></li>
                            <li><a data-toggle="modal" data-target=".bs-example-modal-sm"><i class="fa fa-info-circle"></i></a></li>
                        </ul>
                        <div class="clearfix"></div>
                    </div>
                    <div class="x_content">
                        <table class="table table-striped table-bordered dt-responsive nowrap dataRegisters" cellspacing="0" width="100%">
                            <thead>
                                <tr>
                                    <th>Encuesta</th>
                                    <th>Conexiones</th>
                                    <th>Impresiones</th>
                                    <th>Interacciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($wifi_data_table as $wifi)
                                    <tr>
                                        <td>{{ $wifi->name }}</td>
                                        <td>{{ $wifi->register_count }}</td>
                                        <td>{{ $wifi->register_count * 2}}</td>
                                        <td>{{ $wifi->register_count }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- start Graphic Modal -->
    <div class="modal fade bs-graphic-modal-sm" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                    <h4 class="modal-title" id="myModalLabel">Glosario</h4>
                </div>
                <div class="modal-body">
                    <p><b>Impresiones:</b> Número total de veces que es vista una publicación
                        relacionada con la marca a través de la plataforma WIFI. Se obtiene al sumar
                        pantalla de captura de datos + página o imagen de re-dirección + email que
                        se muestran al momento de conectarse a la red del establecimiento
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
    <!-- end Graphic Modal-->

    <!-- start Graphic 2 Modal -->
    <div class="modal fade bs-graphic2-modal-sm" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                    <h4 class="modal-title" id="myModalLabel1">Glosario</h4>
                </div>
                <div class="modal-body">
                    <p><b>Interacciones:</b> Número total de acciones que las personas realizan en
                        relación con la marca. Se obtiene de la conexión exitosa a la plataforma
                        WIFI
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
    <!-- end Graphic 2 Modal-->

    <!-- start Modal -->
    <div class="modal fade bs-example-modal-sm" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                    <h4 class="modal-title" id="myModalLabel2">Glosario</h4>
                </div>
                <div class="modal-body">
                    <p><b>Impresiones:</b> Número total de veces que es vista una publicación
                        relacionada con la marca a través de la plataforma WIFI. Se obtiene al sumar
                        pantalla de captura de datos + página o imagen de re-dirección + email que
                        se muestran al momento de conectarse a la red del establecimiento
                    </p>
                    <p><b>Interacciones:</b> Número total de acciones que las personas realizan en
                        relación con la marca. Se obtiene de la conexión exitosa a la plataforma
                        WIFI
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {

            function updateSidebarLinks(start, end) {
                $('.date-link').each(function(){
                    const base = $(this).data('base');
                    if (start && end) {
                        $(this).attr('href', `${base}?start_date=${start}&end_date=${end}`);
                    } else {
                        $(this).attr('href', base);
                    }
                });
            }

            function getQueryParam(name) {
                const params = new URLSearchParams(window.location.search);
                return params.get(name);
            }

            const urlStart = getQueryParam('start_date');
            const urlEnd   = getQueryParam('end_date');

            const start = urlStart
                ? moment(urlStart, 'YYYY-MM-DD')
                : moment().startOf('month');
            const end   = urlEnd
                ? moment(urlEnd, 'YYYY-MM-DD')
                : moment();

            var config = {
                showDropdowns: true,
                autoApply: false,
                opens: 'left',
                startDate: start,
                endDate: end,
                ranges: ranges,
                alwaysShowCalendars: true,
                locale: locale
            };

            $('#reportrange').daterangepicker(config);

            $('.dataRegisters').DataTable({
                dom: 'Bfrt<"bottom"ilp>',
                buttons: [
                    {
                        extend: 'copy'
                    },
                    {
                        extend: 'csv',
                        title: function () {
                            var picker = $('#reportrange').data('daterangepicker');
                            var startDate = picker.startDate.format('DD-MM-YYYY');
                            var endDate = picker.endDate.format('DD-MM-YYYY');
                            return 'Impresiones e interacciones de wifi' + ' ('+ startDate + ' - ' + endDate+') - Hangar Quaxar';
                        },

                    }
                ],
                language: tbl_lang,
            });


            function createOrUpdateChart(canvasId, noDataId, chartLabel, chartData, typeGraphic, tickOptionsFormat) {
                const ctx = document.getElementById(canvasId).getContext('2d');
                const chartInstanceKey = canvasId + 'Instance';

                if (window[chartInstanceKey]) {
                    window[chartInstanceKey].destroy();
                }

                const hasData = chartData && chartData.length > 0;
                $('#' + canvasId).toggle(hasData);
                $('#' + noDataId).toggle(!hasData);
                if (!hasData) return;

                const labels = chartData.map(e => moment(e.date).valueOf());
                const data   = chartData.map(e => e.count);

                const config = {
                    type: 'line',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: chartLabel,
                            data: data,
                            backgroundColor: 'rgba(150, 202, 89, 0.3)',
                            borderColor: 'rgba(150, 202, 89, 0.8)',
                            borderWidth: 2,
                            fill: true,
                            pointRadius: 3,
                            pointHoverRadius: 5
                        }]
                    },
                    options: {
                        legend: { display: false },
                        responsive: true,
                        maintainAspectRatio: false,
                        elements: { line: { tension: 0 } },
                        hover: { mode: 'nearest', intersect: true },
                        tooltip: {
                            mode: 'index',
                            intersect: false,
                            callbacks: {
                                title: (items) => moment(items[0].xLabel).format(tickOptionsFormat),
                                label: (item)  => `${chartLabel}: ${item.yLabel}`
                            }
                        },
                        scales: {
                            xAxes: [{
                                type: 'time',
                                time: {
                                    unit: typeGraphic,
                                    tooltipFormat: tickOptionsFormat,
                                    displayFormats: { day: 'DD/MM', month: 'MM/YY', year: 'YYYY' }
                                },
                                ticks: {
                                    autoSkip: true,
                                    maxTicksLimit: (typeGraphic === 'day' && labels.length > 15) ? 10 : 20
                                },
                                gridLines: { display: true, color: '#B4B4B4' }
                            }],
                            yAxes: [{
                                ticks: { beginAtZero: true, precision: 0 },
                                gridLines: { display: true, color: '#B4B4B4' }
                            }]
                        }
                    }
                };

                if (data.length === 1) {
                    const m = moment(chartData[0].date);
                    let min, max;
                    if (typeGraphic === 'day') {
                        min = m.clone().subtract(12, 'hours').valueOf();
                        max = m.clone().add(12, 'hours').valueOf();
                    } else if (typeGraphic === 'month') {
                        min = m.clone().startOf('month').subtract(15, 'days').valueOf();
                        max = m.clone().endOf('month').add(15, 'days').valueOf();
                    } else if (typeGraphic === 'year') {
                        min = m.clone().startOf('year').subtract(6, 'months').valueOf();
                        max = m.clone().endOf('year').add(6, 'months').valueOf();
                    }
                    config.options.scales.xAxes[0].time.min = min;
                    config.options.scales.xAxes[0].time.max = max;
                    config.data.datasets[0].pointRadius = 5;
                    config.data.datasets[0].pointHoverRadius = 7;
                }

                window[chartInstanceKey] = new Chart(ctx, config);
            }

            const initialGraphData = @json($wifi_data_graph);
            const initialTypeGraphic = @json($type_graphic);
            const initialTickOptions = @json($tickOptions);

            const impresionesInitialData = initialGraphData.map(e => ({ date: e.date, count: e.register_count * 2 }));
            const interaccionesInitialData = initialGraphData.map(e => ({ date: e.date, count: e.register_count }));

            createOrUpdateChart('impresiones-responses', 'noDataMessageImpresiones', 'Impresiones', impresionesInitialData, initialTypeGraphic, initialTickOptions);
            createOrUpdateChart('wifi-responses', 'noDataMessageInteracciones', 'Interacciones', interaccionesInitialData, initialTypeGraphic, initialTickOptions);


            $('#buscar-btn').on('click', function() {
                var picker = $('#reportrange').data('daterangepicker');
                var startDate = picker.startDate.format('YYYY-MM-DD');
                var endDate = picker.endDate.format('YYYY-MM-DD');

                updateSidebarLinks(startDate, endDate);

                $.ajax({
                    url: '/dashboard/wifi',
                    type: 'GET',
                    data: {
                        start_date: startDate,
                        end_date: endDate,
                        "_token": "{{ csrf_token() }}",
                    },
                    success: function(response) {
                        const newGraphData = response.wifi_data_graph;
                        const newTypeGraphic = response.type_graphic;
                        const newTickOptions = response.tickOptions;

                        const newImpresionesData = newGraphData.map(e => ({ date: e.date, count: e.register_count * 2 }));
                        const newInteraccionesData = newGraphData.map(e => ({ date: e.date, count: e.register_count }));
                        
                        createOrUpdateChart('impresiones-responses', 'noDataMessageImpresiones', 'Impresiones', newImpresionesData, newTypeGraphic, newTickOptions);
                        createOrUpdateChart('wifi-responses', 'noDataMessageInteracciones', 'Interacciones', newInteraccionesData, newTypeGraphic, newTickOptions);

                        var table = $('.dataRegisters').DataTable();
                        table.clear().rows.add(response.wifi_data_table.map(s => [
                            s.name,
                            s.register_count,
                            s.register_count * 2,
                            s.register_count
                        ])).draw();
                    },
                    error: function(xhr, status, error) {
                        console.error('Error en la solicitud AJAX:', error);
                    }
                });
            });
        });

    </script>
@endsection
