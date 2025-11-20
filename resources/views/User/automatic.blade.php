@extends('layouts.user')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="x_panel">
            <div class="x_title">
                <h2>Filtros</h2>
                <div class="clearfix"></div>
            </div> 
            <div class="x_content">
                <form id="automatic-report-form" class="form-horizontal form-label-left">
                    <div class="col-md-6 col-sm-6 col-xs-12 form-group">
                        <select id="filter_events" class="select2_multiple form-control" name="filter_events[]" multiple="multiple" style="width: 100%;">
                            @foreach($triggers as $trigger)
                                <option value="{{ $trigger->id }}" {{ in_array($trigger->id, $request['filter_events'] ?? []) ? 'selected' : '' }}>
                                    {{ $trigger->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4 col-sm-4 col-xs-12 form-group">
                        <div class="input-prepend input-group pull-left">
                            <span class="add-on input-group-addon"><i class="glyphicon glyphicon-calendar fa fa-calendar"></i></span>
                            <input type="text" id="reportrange" class="form-control">
                        </div>
                    </div>

                    <div class="col-md-2 col-sm-2  form-group">
                        <div class="form-group">
                            <button id="buscar-btn" type="button" class="btn btn-primary">Buscar</button>
                        </div>
                    </div>

                </form>
            </div>
        
            <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default">
                        <div class="panel-heading"><h3 class="panel-title">Campañas</h3></div>
                        <div class="panel-body">
                            <div class="table-responsive">
                                <table id="campaigns-summary-table" class="table table-condensed table-hover table-striped" style="width:100%;">
                                    <thead>
                                        <tr>
                                            <th>Nombre de la campaña</th>
                                            <th>Subject</th>
                                            <th>Enviados</th>
                                            <th>Entregados</th>
                                            <th>Abiertos</th>
                                            <th>Clics</th>
                                            <th>Desuscritos</th>
                                            <th>Acción</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default">
                        <div class="panel-heading"><h3 class="panel-title">Resumen de aperturas por día</h3></div>
                        <div class="panel-body">
                            <div style="height: 300px;"><canvas id="line_open_chart"></canvas></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="panel panel-default">
                        <div class="panel-heading"><h3 class="panel-title">Entregados: <strong id="widget-delivered-total"></strong></h3></div>
                        <div class="panel-body">
                            <div style="height: 150px; margin: auto; max-width: 200px;"><canvas id="delivered_opens_chart"></canvas></div>
                            <table class="table table-striped">
                                <tbody>
                                    <tr>
                                        <td><i class="fa fa-square" style="color: #1ABB9C;"></i> Abiertos</td>
                                        <td id="widget-opens-total"></td>
                                    </tr>
                                    <tr>
                                        <td><i class="fa fa-square" style="color: #E74C3C;"></i> No abiertos</td>
                                        <td id="widget-not-opened-total"></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="panel panel-default">
                        <div class="panel-heading"><h3 class="panel-title">Plataformas</h3></div>
                        <div class="panel-body">
                            <div style="height: 150px; margin: auto; max-width: 200px;"><canvas id="devices_chart"></canvas></div>
                            <table class="table table-striped">
                                <tbody>
                                    <tr>
                                        <td><i class="fa fa-square" style="color: #3498DB;"></i> Celular</td>
                                        <td id="widget-device-mobile"></td>
                                    </tr>
                                    <tr>
                                        <td><i class="fa fa-square" style="color: #E74C3C;"></i> PC</td>
                                        <td id="widget-device-desktop"></td>
                                    </tr>
                                    <tr>
                                        <td><i class="fa fa-square" style="color: #1ABB9C;"></i> Web</td>
                                        <td id="widget-device-browser"></td>
                                    </tr>
                                    <tr>
                                        <td><i class="fa fa-square" style="color: #9B59B6;"></i> Tablet</td>
                                        <td id="widget-device-tablet"></td>
                                    </tr>
                                    <tr>
                                        <td><i class="fa fa-square" style="color: #9CC2CB;"></i> Otros</td>
                                        <td id="widget-device-other"></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-12 col-sm-12">
                    <div class="panel panel-default">
                        <div class="panel-heading"><h3 class="panel-title">Resumen de la campaña</h3></div>
                        <div class="panel-body">
                            <table class="table table-striped mb-0">
                                <tbody>
                                    <tr>
                                        <td><strong>Emails enviados:</strong></td>
                                        <td id="summary-sends"></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Emails entregados:</strong></td>
                                        <td id="summary-delivered"></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Emails no entregados:</strong></td>
                                        <td id="summary-bounced"></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Total de aperturas:</strong></td>
                                        <td id="summary-opens-total"></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Aperturas (Únicas):</strong></td>
                                        <td id="summary-opens-uniq"></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Última apertura:</strong></td>
                                        <td id="summary-last-open"></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Clicks (Únicos):</strong></td>
                                        <td id="summary-clicks-uniq"></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Último click:</strong></td>
                                        <td id="summary-last-click"></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-6 col-md-12">
                    <div class="panel panel-default">
                        <div class="panel-heading"><h3 class="panel-title">Reporte de links &nbsp; (Clics totales: <span id="widget-clicks-total"></span> / Clics únicos: <span id="widget-clicks-uniq"></span>)</h3></div>
                        <div class="panel-body">
                            <div class="table-responsive">
                                <table id="clicks-report-table" class="table table-striped">
                                    <thead>
                                        <td><strong>Links (URL)</strong></td>
                                        <td><center><strong>Únicos</strong></center></td>
                                        <td><center><strong>Total</strong></center></td>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-12">
                    <div class="panel panel-default">
                        <div class="panel-heading"><h3 class="panel-title">Últimos abiertos</h3></div>
                        <div class="panel-body">
                            <div class="table-responsive">
                                <table id="recent-opens-table" class="table table-striped" style="width:100%;">
                                    <thead>
                                        <tr>
                                            <th>Email</th>
                                            <th class="text-center">Fecha</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>    
$(document).ready(function() {
    let lineChart, deliveredPieChart, devicesPieChart;
    let campaignsTable, recentOpensTable;

    const start = moment('{{ $startDate->format('Y-m-d') }}');
    const end = moment('{{ $endDate->format('Y-m-d') }}');

    const datePickerConfig = {
        showDropdowns: true,
        autoApply: false, 
        opens: "right",
        startDate: start, 
        endDate: end,
        ranges: ranges, 
        locale: locale
    };

    $('#reportrange').daterangepicker(datePickerConfig);

    $('#filter_events').select2({
        placeholder: "Rutas",
        allowClear: true
    });

    function initializeOrUpdateDashboard(data) {
        updateMainTable(data.data_tables);
        updateLineChart(data.line_day_graphic);
        updatePieCharts(data.summary, data.devices_opened);
        updateSummaryWidgets(data.summary, data.clicks_table, data.devices_opened);
        updateClicksTable(data.clicks_table);
        updateRecentOpensTable(data.recent_opens);
    }

    function updateMainTable(tableData) {
        if (!campaignsTable) {
                campaignsTable = $('#campaigns-summary-table').DataTable({ 
                    responsive: true, 
                    ordering: false, 
                    paging: false, 
                    info: false, 
                    searching: false,
                    language: {
                        search: "Buscar:",
                        lengthMenu: "Mostrar _MENU_ registros",
                        info: "Mostrando _START_ al _END_ de _TOTAL_ registros",
                        infoEmpty: "Mostrando 0 a 0 de 0 registros",
                        infoFiltered: "(filtrado de _MAX_ registros totales)",
                        zeroRecords: "No se encontraron resultados",
                        emptyTable: "No hay datos disponibles en el periodo seleccionado",
                        paginate: {
                            first: "Primero",
                            previous: "Anterior",
                            next: "Siguiente",
                            last: "Último"
                        },
                    }
                });
            }
        campaignsTable.clear();
        if (tableData && tableData.length > 0) {
            const picker = $('#reportrange').data('daterangepicker');
            const startDateParam = picker.startDate.format('YYYY-MM-DD');
            const endDateParam = picker.endDate.format('YYYY-MM-DD');

            tableData.forEach(row => {
                const detailUrl = new URL("{{ route('dashboard.automatic_details', ['id' => 'PLACEHOLDER']) }}".replace('PLACEHOLDER', row._id));
                detailUrl.searchParams.append('start_date', startDateParam);
                detailUrl.searchParams.append('end_date', endDateParam);

                campaignsTable.row.add([
                    row.name, row.subject || 'N/A', row.results.send || 0,
                    row.results.delivered || 0, row.results.opened || 0,
                    row.results.clicked || 0, row.results.unsubscribed || 0,
                    `<a href="${detailUrl.href}" class="btn btn-success btn-xs">Detalle</a>`
                ]);
            });
        }
        campaignsTable.draw();
    }

    
    function updateLineChart(lineData) {
        // La preparación de los datos se mantiene igual
        const labels = lineData.sends.map(item => moment(item.g_label).format('DD/MM/YY'));

        // Obtenemos los datos para 'Abiertos' y 'Enviados'
        const opensData = lineData.opens.map(item => item.total);
        const sendsData = lineData.sends.map(item => item.total);
        
        const datasets = [
            {
                label: 'Abiertos',
                // "rgba(38, 185, 154, 0.8)" - #26B99A
                borderColor: 'rgba(38, 185, 154, 1)',
                // "rgba(38, 185, 154, 0.3)"
                backgroundColor: 'rgba(38, 185, 154, 0.3)',
                data: opensData,
                fill: true,
                pointBackgroundColor: 'rgba(38, 185, 154, 1)',
                pointRadius: 4,
                pointHoverRadius: 6,
                borderWidth: 2,
            },
            {
                label: 'Enviados',
                //  "rgba(150, 202, 89, 0.8)" - #96CA59
                borderColor: 'rgba(52, 152, 219, 1)',
                // hangar antiguo: 'rgba(150, 202, 89, 1)'
                backgroundColor: 'rgba(52, 152, 219, 0.3)',
                // hangar antiguo: 'rgba(150, 202, 89, 0.3)'
                data: sendsData,
                fill: true,
                pointBackgroundColor: 'rgba(52, 152, 219, 1)',
                // hangar antiguo: 'rgba(150, 202, 89, 1)'
                pointRadius: 4,
                pointHoverRadius: 6,
                borderWidth: 2,
            }
        ];

        if (!lineChart) {
            lineChart = new Chart(document.getElementById('line_open_chart').getContext('2d'), {
                type: 'line',
                data: { labels, datasets },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    legend: {
                        display: true,
                        position: 'top',
                        labels: {
                            fontFamily: "'Helvetica Neue', 'Helvetica', 'Arial', sans-serif"
                        }
                    },
                    scales: {
                        yAxes: [{
                            ticks: {
                                beginAtZero: true,
                                callback: function(value) {if (value % 1 === 0) {return value;}}
                            }
                        }],
                        xAxes: [{
                            ticks: {
                            fontFamily: "'Helvetica Neue', 'Helvetica', 'Arial', sans-serif"
                            }
                        }]
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                    },
                    hover: {
                        mode: 'nearest',
                        intersect: true
                    },
                }
            });
        } else {
            lineChart.data.labels = labels;
            lineChart.data.datasets = datasets;
            lineChart.update();
        }
    }
    
    function updatePieCharts(summary, devices) {
        const delivered = summary.totals.delivered || 0;
        const opens = summary.totals.opens || 0;
        const deliveredData = [opens, delivered - opens];
        
        if (!deliveredPieChart) {
            deliveredPieChart = new Chart(document.getElementById('delivered_opens_chart').getContext('2d'), {
                type: 'doughnut', data: { labels: ['Abiertos', 'No Abiertos'], datasets: [{ data: deliveredData, backgroundColor: ['#1ABB9C', '#E74C3C'] }] },
                options: { responsive: true, maintainAspectRatio: false, legend: { display: false } }
            });
        } else {
            deliveredPieChart.data.datasets[0].data = deliveredData;
            deliveredPieChart.update();
        }

        const deviceLabels = ['Móvil', 'PC', 'Web', 'Tablet', 'Otros'];
        const deviceData = [
            devices.totals.mobile || 0,
            devices.totals.desktop || 0,
            devices.totals.browser || 0,
            devices.totals.tablet || 0,
            devices.totals.other || 0
        ];
        const deviceColors = ['#3498DB', '#E74C3C', '#1ABB9C', '#9B59B6', '#9CC2CB'];

        if (!devicesPieChart) {
            devicesPieChart = new Chart(document.getElementById('devices_chart').getContext('2d'), {
                type: 'pie', data: { labels: deviceLabels, datasets: [{ data: deviceData, backgroundColor: deviceColors }] },
                options: { responsive: true, maintainAspectRatio: false, legend: { display: false } }
            });
        } else {
            devicesPieChart.data.datasets[0].data = deviceData;
            devicesPieChart.update();
        }
    }
    
    function updateSummaryWidgets(summary, clicks, devices) {
        const opensTotal = summary.totals.opens || 0;
        const notOpenedTotal = summary.totals.not_opened || 0;
        const opensPerc = summary.percentages.opens || 0;
        const notOpenedPerc = summary.percentages.not_opened || 0;

        $('#widget-delivered-total').text(summary.totals.delivered || 0);
        $('#widget-opens-total').text(`${opensTotal} (${opensPerc}%)`);
        $('#widget-not-opened-total').text(`${notOpenedTotal} (${notOpenedPerc}%)`);

        // Dispositivos
        $('#widget-device-mobile').text(`${devices.totals.mobile || 0} (${devices.percentages.mobile || 0}%)`);
        $('#widget-device-desktop').text(`${devices.totals.desktop || 0} (${devices.percentages.desktop || 0}%)`);
        $('#widget-device-browser').text(`${devices.totals.browser || 0} (${devices.percentages.browser || 0}%)`);
        $('#widget-device-tablet').text(`${devices.totals.tablet || 0} (${devices.percentages.tablet || 0}%)`);
        $('#widget-device-other').text(`${devices.totals.other || 0} (${devices.percentages.other || 0}%)`);

        // Resumen de la campaña
        $('#summary-sends').text(summary.totals.sends || 0);
        $('#summary-delivered').text(summary.totals.delivered || 0);
        $('#summary-bounced').text(summary.totals.bounced || 0);
        $('#summary-opens-total').text(summary.totals.opens_total || 0);
        $('#summary-opens-uniq').text(summary.uniq.opened || 0);
        $('#summary-clicks-uniq').text(summary.uniq.clicks || 0);

        const lastOpen = summary.last_action.open !== 'N/A' ? moment.unix(summary.last_action.open).format('YYYY-MM-DD h:mm a') : 'N/A';
        const lastClick = summary.last_action.click !== 'N/A' ? moment.unix(summary.last_action.click).format('YYYY-MM-DD h:mm a') : 'N/A';
        $('#summary-last-open').text(lastOpen);
        $('#summary-last-click').text(lastClick);

        // Clicks
        $('#widget-clicks-total').text(clicks.total || 0);
        $('#widget-clicks-uniq').text(clicks.uniqs || 0);
    }
    
    function updateClicksTable(clicksData) {
        const tableBody = $('#clicks-report-table tbody');
        tableBody.empty();
        if (clicksData && clicksData.links && clicksData.links.length > 0) {
            clicksData.links.forEach(link => {
                tableBody.append(`<tr><td style="word-break: break-all;">${link.url}</td><td class="text-center">${link.uniqs}</td><td class="text-center">${link.total}</td></tr>`);
            });
        } else {
            tableBody.append('<tr><td colspan="3" class="text-center">No hay datos de clics.</td></tr>');
        }
    }
    
    function updateRecentOpensTable(opensData) {
        if (!recentOpensTable) {
             recentOpensTable = $('#recent-opens-table').DataTable({
                responsive: true, 
                order: [[1, "desc"]], 
                pageLength: 5, 
                language: {
                    search: "Buscar:",
                    lengthMenu: "Mostrar _MENU_ registros por páginas",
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
                dom: 'lfBrtip',
                order: [[1, "desc"]],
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
                            return 'Campañas de emails' + ' ('+ startDate + ' - ' + endDate+') - Hangar Quaxar';
                        },
                    }
                ],
            });
        }
        recentOpensTable.clear();
        if (opensData && opensData.length > 0) {
            opensData.forEach(open => {
                recentOpensTable.row.add([
                    open.email,
                    moment.unix(open.created.sec).format('YYYY-MM-DD h:mm a')
                ]);
            });
        }
        recentOpensTable.draw();
    }

    initializeOrUpdateDashboard({
        data_tables: @json($data_tables), line_day_graphic: @json($line_day_graphic),
        summary: @json($summary), devices_opened: @json($devices_opened),
        clicks_table: @json($clicks_table), recent_opens: @json($recent_opens)
    });

    $('#buscar-btn').on('click', function(e) {
        e.preventDefault();
        const buscarBtn = $(this);
        const picker = $('#reportrange').data('daterangepicker');
        
        buscarBtn.text('Buscando...').prop('disabled', true);

        $.ajax({
            url: "{{ route('dashboard.automatic') }}",
            type: "GET",
            data: {
                start_date: picker.startDate.format('YYYY-MM-DD'),
                end_date: picker.endDate.format('YYYY-MM-DD'),
                filter_events: $('#filter_events').val()
            },
            headers: { 'Accept': 'application/json' },
            success: function(response) {
                initializeOrUpdateDashboard(response);
            },
            error: function(error) {
                console.error("Error en la petición AJAX:", error);
                alert("Ocurrió un error al actualizar los datos.");
            },
            complete: function() {
                buscarBtn.text('Buscar').prop('disabled', false);
            }
        });
    });
});
</script>
@stop