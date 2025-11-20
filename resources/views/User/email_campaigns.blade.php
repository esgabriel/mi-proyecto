@extends('layouts.user')

@section('content')
    <style>
        html, body {
            height: 100% !important;
        }
    </style>
    <div class="row">
        <div class="col-xs-12">
            <div class="x_title">
                <div class="col-xl-6 col-md-6 col-sm-6 col-xs-12"></div>
                <div class="col-xl-6 col-md-6 col-sm-6 col-xs-12">
                    <div class="pull-right">
                        <form id="email-campaigns-form">
                            @csrf
                            <button type="button" id="buscar-btn" class="btn btn-sm btn-primary" style="margin-left: 10px; margin-top: 3px;">
                                Buscar
                            </button>
                            <div class="input-prepend input-group pull-left" style="width: 300px;">
                                <span class="add-on input-group-addon">
                                            <i class="glyphicon glyphicon-calendar fa fa-calendar"></i>
                                        </span>
                                <input type="text" id="reportrange" class="form-control">
                                <input type="hidden" name="start_date" id="start_date">
                                <input type="hidden" name="end_date" id="end_date">
                            </div>
                        </form>
                    </div>
                </div>
                <div class="clearfix"></div>
            </div>
            <!-- Grafica -->
            <div class="row">
                <div class="col-md-8">
                    <div class="x_panel">
                        <div class="x_title">
                            <h2>Correos electrónicos</h2>
                            <ul class="nav navbar-right panel_toolbox">
                                <li>
                                    <a class="collapse-link">
                                        <i class="fa fa-chevron-up"></i>
                                    </a>
                                </li>
                                <li>
                                    <a data-toggle="modal" data-target=".bs-graphic-modal-sm">
                                        <i class="fa fa-info-circle"></i>
                                    </a>
                                </li>
                            </ul>
                            <div class="clearfix"></div>
                        </div>
                        <div class="x_content">

                            <div class="demo-container" style="height: 300px; overflow: hidden;">

                                <canvas id="chartEmail" class="demo-placeholder" style="height: 100%; width: 100%;"></canvas>

                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="x_panel">
                        <div class="x_title">
                            <h2>Emails rechazados </h2>
                            <ul class="nav navbar-right panel_toolbox">
                                <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a></li>
                                <li><a  data-toggle="modal" data-target=".bs-graphic2-modal-sm"><i class="fa fa-info-circle"></i></a></li>
                            </ul>
                            <div class="clearfix"></div>
                        </div>
                        <div class="x_content">
                            <div class="">
                                <div class="demo-container">
                                    <canvas id="pieChart" ></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End grafica -->

            <div class="row">
                <div class="col-xs-12">
                    <div class="x_panel">
                        <div class="x_title">
                            <h2>Resumen</h2>
                            <ul class="nav navbar-right panel_toolbox">
                                <li>
                                    <a class="collapse-link">
                                        <i class="fa fa-chevron-up"></i>
                                    </a>
                                </li>
                                <li>
                                    <a data-toggle="modal" data-target=".bs-example-modal-sm">
                                        <i class="fa fa-info-circle"></i>
                                    </a>
                                </li>
                            </ul>
                            <div class="clearfix"></div>
                        </div>
                        <div class="x_content">
                            <table id="dataRegisters" class="table table-striped table-bordered dt-responsive nowrap " cellspacing="0" width="100%">
                                <thead>
                                <tr>
                                    <th>Fecha</th>
                                    <th>Nombre</th>
                                    <th>Enviados</th>
                                    <th>Entregados</th>
                                    <th>Rechazados</th>
                                    <th>Abiertos</th>
                                    <th>Clics</th>
                                    <th>Desuscritos</th>
                                    <th>OR</th>
                                    <th>CTR</th>
                                    <th>CTO</th>
                                </tr>
                                </thead>
                                <tbody>
                                    @foreach ($email_campaigns_data as $data)
                                        <tr>
                                            <td>{{ \Carbon\Carbon::parse($data->date)->format('d/m/Y') }}</td>
                                            <td>{{ $data->name }}</td>
                                            <td>{{ $data->sends_count }}</td>
                                            <td>{{ $data->delivered_count }}</td>
                                            <td>{{ $data->failed_count }}</td>
                                            <td>{{ $data->opens_count }}</td>
                                            <td>{{ $data->clicks_count }}</td>
                                            <td>{{ $data->unsubscribes_count }}</td>
                                            <td>{{ $data->or_rate }}%</td>
                                            <td>{{ $data->ctr_rate }}%</td>
                                            <td>{{ $data->cto_rate }}%</td>
                                        </tr>
                                    @endforeach
                                    @if (count($email_campaigns_data))
                                        <tr>
                                            <td style="border-right:none"></td>
                                            <td style="text-align: right"><strong>Total:</strong></td>
                                            <td>{{ $total_counts->total_sends_count }}</td>
                                            <td>{{ $total_counts->total_delivered_count }}</td>
                                            <td>{{ $total_counts->total_failed_count }}</td>
                                            <td>{{ $total_counts->total_opens_count }}</td>
                                            <td>{{ $total_counts->total_clicks_count }}</td>
                                            <td>{{ $total_counts->total_unsubscribes_count }}</td>
                                            <td>{{ $total_counts->total_or_rate }}%</td>
                                            <td>{{ $total_counts->total_ctr_rate }}%</td>
                                            <td>{{ $total_counts->total_cto_rate }}%</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>


                <!-- Start Modal -->
                <div class="modal fade bs-example-modal-sm" tabindex="-1" role="dialog" aria-hidden="true">
                    <div class="modal-dialog modal-sm">
                        <div class="modal-content">
                            <div class="modal-header">
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">×</span>
                                </button>
                                <h4 class="modal-title" id="myModalLabel">@lang('Glosario')</h4>
                            </div>
                            <div class="modal-body">
                                <p><b>@lang('Open Rate (OR)'):</b> @lang('Porcentaje de emails abiertos respecto a la cantidad de emails enviados.Se obtiene al dividir: Enviados/Entregados')</p>
                                <p><b>@lang('Click-Through Rate (CTR)'):</b> @lang('Porcentaje de clics en relación con la cantidad de emails enviados. Mide el interés respecto a toda la base de usuarios que es enviado un mensaje
Se obtiene al dividir: Clics/Enviados')</p>
                                <p><b>@lang('Click-Through Open (CTO)'):</b> @lang('Porcentaje de clics en relación con la cantidad de emails abiertos. Mide el interés respecto a los usuarios que nos leen.
Se obtiene al dividir: Clics/Abiertos')</p>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-default" data-dismiss="modal">@lang('Cerrar')</button>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- End Modal -->

                <!-- Start Graphic Modal -->
                <div class="modal fade bs-graphic-modal-sm" tabindex="-1" role="dialog" aria-hidden="true">
                    <div class="modal-dialog modal-sm">
                        <div class="modal-content">
                            <div class="modal-header">
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">×</span>
                                </button>
                                <h4 class="modal-title" id="myModalLabel1">@lang('Glosario')</h4>
                            </div>
                            <div class="modal-body">
                                <p><b>@lang('Correos electrónicos:'):</b> @lang('Visión general de las campañas en el periodo seleccionado')</p>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-default" data-dismiss="modal">@lang('Cerrar')</button>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- End Graphic Modal -->

                <!-- Start Graphic 2 Modal -->
                <div class="modal fade bs-graphic2-modal-sm" tabindex="-1" role="dialog" aria-hidden="true">
                    <div class="modal-dialog modal-sm">
                        <div class="modal-content">
                            <div class="modal-header">
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">×</span>
                                </button>
                                <h4 class="modal-title" id="myModalLabel2">@lang('Glosario')</h4>
                            </div>
                            <div class="modal-body">
                                <p><b>@lang('Emails rechazados'):</b> @lang('Un Rebote se produce cuando un Email no llega a la bandeja de entrada de una determinada dirección de correo por que algún problema se ocasionó de manera momentánea o permanente al momento de entrega.')</p>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-default" data-dismiss="modal">@lang('Cerrar')</button>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- End Graphic 2 Modal -->
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function () {

            let barChartInstance;
            let pieChartInstance;
            let dataTableInstance;

            function getQueryParam(name) {
                const params = new URLSearchParams(window.location.search);
                return params.get(name);
            }

            const urlStart = getQueryParam('start_date')
                || '{{ $dateParams['start_date'] ?? '' }}';
            const urlEnd   = getQueryParam('end_date')
                || '{{ $dateParams['end_date'] ?? '' }}';

            const start = urlStart
                ? moment(urlStart, 'YYYY-MM-DD')
                : moment().startOf('month');
            const end = urlEnd
                ? moment(urlEnd, 'YYYY-MM-DD')
                : moment();

            var config = {
                showDropdowns: true,
                autoApply: false,
                opens: "left",
                startDate: start,
                endDate: end,
                ranges: ranges,
                alwaysShowCalendars: true,
                locale: locale
            };

            $('#reportrange').daterangepicker(config);

            $.fn.dataTable.ext.errMode = 'none';
            if (!$.fn.DataTable.isDataTable('#dataRegisters')) {
                dataTableInstance = $('#dataRegisters').DataTable({
                    ordering: false,
                    language: {
                        search: "Buscar:",
                        lengthMenu: "Mostrar _MENU_ registros",
                        info: "Mostrando _START_ al _END_ de _TOTAL_ registros",
                        infoEmpty: "Mostrando 0 a 0 de 0 registros",
                        infoFiltered: "(filtrado de _MAX_ registros totales)",
                        zeroRecords: "No se encontraron resultados",
                        emptyTable: "No hay datos disponibles en la tabla",
                        paginate: {
                            first: "Primero",
                            previous: "Anterior",
                            next: "Siguiente",
                            last: "Último"
                        },
                    },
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
                                return 'Campañas de Email (' + startDate + ' - ' + endDate + ') - Hangar Quaxar';
                            }
                        }
                    ]
                });
            }

            function initializeCharts() {
                // Gráfica de Barras Inicial
                const initialBarData = @json($graphicBarData);
                const barCanvas = document.getElementById('chartEmail');
                if (barCanvas) {
                    barChartInstance = new Chart(barCanvas.getContext('2d'), {
                        type: 'bar',
                        data: {
                            labels: initialBarData.map(item => item.month),
                            datasets: [
                                { label: 'Enviados',    backgroundColor: '#26B99A', data: initialBarData.map(item => item.sends_count) },
                                { label: 'Entregados',  backgroundColor: '#03586A', data: initialBarData.map(item => item.delivered_count) },
                                { label: 'Abiertos',    backgroundColor: '#455C73', data: initialBarData.map(item => item.opens_count) },
                                { label: 'Clics',       backgroundColor: '#3498DB', data: initialBarData.map(item => item.clicks_count) }
                            ]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            scales: {
                                yAxes: [{ ticks: { beginAtZero: true, callback: function(value) { if (Number.isInteger(value)) { return value; } } } }],
                                xAxes: [{}]
                            },
                            plugins: { legend: { position: 'top' } }
                        }
                    });
                }

                // Gráfica de Pastel Inicial
                const initialTotals = @json($total_counts);
                const pieCanvas = document.getElementById('pieChart');
                if(pieCanvas){
                    const totalForPie = initialTotals.total_delivered_count + initialTotals.total_failed_count;
                    const percDelivered = (totalForPie > 0) ? (initialTotals.total_delivered_count / totalForPie) * 100 : 0;
                    const percFailed = (totalForPie > 0) ? (initialTotals.total_failed_count / totalForPie) * 100 : (totalForPie === 0 ? 0 : 100);

                    pieChartInstance = new Chart(pieCanvas.getContext('2d'), {
                        type: 'doughnut',
                        data: {
                            labels: ['Entregados %', 'Rechazados %'],
                            datasets: [{
                                data: [percDelivered.toFixed(2), percFailed.toFixed(2)],
                                backgroundColor: ['#26B99A', '#03586A']
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: { legend: { position: 'top' } }
                        }
                    });
                }
            }

            function updateCharts(barData, totals) {
                // Gráfica de Barras
                if (barChartInstance) {
                    barChartInstance.data.labels = barData.map(item => item.month);
                    barChartInstance.data.datasets[0].data = barData.map(item => item.sends_count);
                    barChartInstance.data.datasets[1].data = barData.map(item => item.delivered_count);
                    barChartInstance.data.datasets[2].data = barData.map(item => item.opens_count);
                    barChartInstance.data.datasets[3].data = barData.map(item => item.clicks_count);
                    barChartInstance.update();
                }

                // Gráfica de Pastel
                if (pieChartInstance) {
                    const totalForPie = totals.total_delivered_count + totals.total_failed_count;
                    const percDelivered = (totalForPie > 0) ? (totals.total_delivered_count / totalForPie) * 100 : 0;
                    const percFailed = (totalForPie > 0) ? (totals.total_failed_count / totalForPie) * 100 : (totalForPie === 0 ? 0 : 100);
                    
                    pieChartInstance.data.datasets[0].data = [percDelivered.toFixed(2), percFailed.toFixed(2)];
                    pieChartInstance.update();
                }
            }

            function updateTable(campaigns, totals) {
                if (dataTableInstance) {
                    dataTableInstance.clear();
                    
                    campaigns.forEach(data => {
                        dataTableInstance.row.add([
                            moment(data.date).format('DD/MM/YYYY'),
                            data.name,
                            data.sends_count,
                            data.delivered_count,
                            data.failed_count,
                            data.opens_count,
                            data.clicks_count,
                            data.unsubscribes_count,
                            data.or_rate + '%',
                            data.ctr_rate + '%',
                            data.cto_rate + '%'
                        ]);
                    });

                    if (campaigns.length > 0) {
                        dataTableInstance.row.add([
                            '',
                            'Total:',
                            totals.total_sends_count,
                            totals.total_delivered_count,
                            totals.total_failed_count,
                            totals.total_opens_count,
                            totals.total_clicks_count,
                            totals.total_unsubscribes_count,
                            totals.total_or_rate + '%',
                            totals.total_ctr_rate + '%',
                            totals.total_cto_rate + '%'
                        ]);
                    }

                    dataTableInstance.draw();
                }
            }

            initializeCharts(); 

        
            $('#buscar-btn').on('click', function (e) {
                e.preventDefault();

                var picker = $('#reportrange').data('daterangepicker');
                var startDate = picker.startDate.format('YYYY-MM-DD');
                var endDate = picker.endDate.format('YYYY-MM-DD');
                
                var buscarBtn = $(this);
                buscarBtn.text('Buscando...').prop('disabled', true)

                $('#start_date').val(startDate);
                $('#end_date').val(endDate);
                
                $.ajax({
                    url: "{{ route('dashboard.email-campaigns') }}",
                    type: "GET",
                    data: {
                        start_date: startDate,
                        end_date: endDate
                    },
                    headers: {
                        'Accept': 'application/json', 
                    },
                    success: function (response) {
                        updateTable(response.email_campaigns_data, response.total_counts);
                        updateCharts(response.graphicBarData, response.total_counts);
                    },
                    error: function (error) {
                        console.error("Error en la petición AJAX:", error);
                        alert("Ocurrió un error al actualizar los datos.");
                    },
                    complete: function () {
                        buscarBtn.text('Buscar').prop('disabled', false);
                    }
                });
            });

        });
    </script>
@stop()
