@extends('layouts.client')

@section('content')
<style>
.hidden-column {
    display: none !important;
} 

.hidden-phone {
    display: none;
}

#dataRegisters td.hidden-phone,
#dataRegisters th.hidden-phone {
    display: none;
}


</style>
<div ng-controller="ctrlHome">
    <div class="page-title">
        <div class="title_left">
            <h3><i class="fa fa-database"></i> {{$datasource->name}}</h3>
        </div>
        <div class="title_right text-right">
            <h2><i class="fa fa-users"></i> {{ $totalRecords }} Registros en total</h2>
        </div>
    </div>

    <div class="clearfix"></div>

    <div class="row">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="x_panel">
                <div class="x_title">
                    <div class="row">
                    <div class="col-xl-6 col-md-6 col-md-12">
                        <h2>
                            Total periodo seleccionado
                            <small style="margin-left: 0px;">
                                (<span id="startDate" style="color: inherit;">{{ $startDateSelected }}</span> -
                                <span id="endDate" style="color: inherit;">{{ $endDateSelected }}</span>)
                            </small>
                            <i class="fa fa-users"></i>
                            <span id="selectedRecords" style="color: inherit;">{{ $selectedRecords }} Registros</span>
                        </h2>
                    </div>
                        <div class="col-xl-6 col-md-6 col-sm-6 col-xs-12">
                            <div class="pull-right">
                                    <button type="button" id="buscar-btn" class="btn btn-sm btn-primary" style="margin-left: 10px; margin-top: 3px;">
                                        Buscar
                                    </button>
                                    <div class="input-prepend input-group pull-left" style="width: 300px;">
                                        <span class="add-on input-group-addon">
                                            <i class="glyphicon glyphicon-calendar fa fa-calendar"></i>
                                        </span>
                                        <input type="text" id="reportrange" class="form-control">
                                        <input type="hidden" id="start" name="start">
                                        <input type="hidden" id="end" name="end">
                                    </div>
                            </div>
                        </div>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <div class="chart-container" style="height:280px;">
                        <canvas id="chart-responses-connections" style="display:none;"></canvas>
                        <div id="noDataMessage" class="alert alert-warning text-center" role="alert">
                            No existen datos para mostrar
                        </div>
                    </div>

                    <div class="clearfix"></div>
                    <hr>

                    @if(!$dataRecords->isEmpty())
                        <div id="contentDataTable">
                            <table id="dataRegisters" class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0" width="100%">
                                <thead>
                                    <tr>
                                        <th>Fecha</th>
                                        <th>Nombre completo</th>
                                        <th>Email</th>
                                        <th class="hidden-phone">Teléfono</th>
                                        <th class="hidden-phone">Cumpleaños</th>
                                        @foreach($uniqueLabels as $label)
                                            <th class="hidden-column">{{ $label }}</th>
                                        @endforeach
                                        <th>Detalle</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($dataRecords as $json)
                                        <tr>
                                            <td>{{$json['data']->created_at}}</td>
                                            <td>{{ isset($json['data']->name) && $json['data']->name !== null ? $json['data']->name : 'Sin información' }}</td>
                                            <td>{{ isset($json['data']->email) ? $json['data']->email : '' }}</td>
                                            <td class="hidden-column">{{ isset($json['data']->phone) ? $json['data']->phone : '' }}</td>
                                            <td class="hidden-column">{{ isset($json['data']->birthday) ? $json['data']->birthday : '' }}</td>
                                            @foreach($uniqueLabels as $label)
                                                <td class="hidden-column">{{ $json['fields'][$label] ?? 'N/A' }}</td>
                                            @endforeach
                                            <td>
                                                <button class="btn btn-primary btn-xs btnDetail"
                                                        data-toggle="modal"
                                                        data-target="#detalleModal"
                                                        data-data='@json($json["data"])'
                                                        data-details='@json($json["details"])'>
                                                    Detalle
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Detalle -->
<div class="modal fade" id="detalleModal" tabindex="-1" role="dialog" aria-labelledby="detalleModalLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title" id="detalleModalLabel">Detalle de Registro</h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <ul class="list-group" id="detallePreguntas"></ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div>
    <input type="hidden" id="datasource_id" value="{{ $datasource->id }}">
</div>

<script>
$(document).ready(function () {
    var config = {
        showDropdowns: true,
        autoApply: false,
        opens: "left",
        startDate: moment().startOf('month'),
        endDate: moment(),
        ranges: ranges,
        alwaysShowCalendars: true,
        locale: locale
    };

    $('#reportrange').daterangepicker(config);

    @if(!$graphic->isEmpty())
        updateChart(@json($graphic), @json($type_graphic), @json($tickOptions));
    @endif

    $('#dataRegisters').DataTable({
        order: [[0, 'desc']], 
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
                extend: 'excel',
                text: 'Descargar',
                title: function () {
                    var picker = $('#reportrange').data('daterangepicker');
                    var startDate = picker.startDate.format('DD-MM-YYYY');
                    var endDate = picker.endDate.format('DD-MM-YYYY');
                    return startDate + '-' + endDate + '_' + '{{$datasource->name}}';
                },
                exportOptions: {
                    columns: ':not(.no-export)'
                }
            }
        ],
        columnDefs: [
            { targets: -1, className: 'no-export' } 
        ]
    });

    function fixEncoding(str) {
        try {
            return decodeURIComponent(escape(str));
        } catch (e) {
            return str;
        }
    }


    $('#buscar-btn').on('click', function () {
        var picker = $('#reportrange').data('daterangepicker');
        var startDate = picker.startDate.format('YYYY-MM-DD');
        var endDate = picker.endDate.format('YYYY-MM-DD');
        var datasource_id = document.getElementById("datasource_id").value;

        $.ajax({
            url: '/dashboard/data-sources/' + datasource_id + '/data-collected',
            type: 'GET',
            data: {
                start_date: startDate,
                end_date: endDate,
                "_token": "{{ csrf_token() }}"
            },
            success: function (response) {
                    $('#startDate').text(response.startDateSelected);
                    $('#endDate').text(response.endDateSelected);
                    $('#selectedRecords').text(response.selectedRecords + ' Registros');

                    if (response.graphic && response.graphic.length > 0) {
                        updateChart(response.graphic, response.type_graphic, response.tickOptions);
                    } else {
                        updateChart([]); 
                    }

                    if ($.fn.DataTable.isDataTable('#dataRegisters')) {
                        $('#dataRegisters').DataTable().destroy();
                    }
                   
                    $('#dataRegisters thead').empty();
                    $('#dataRegisters tbody').empty();


                    if (!response.dataRecords || response.dataRecords.length === 0) {
                        
                        $('#dataRegisters thead').html(`
                            <tr>
                                <th>Fecha</th>
                                <th>Nombre completo</th>
                                <th>Email</th>
                                <th>Detalle</th>
                            </tr>
                        `);
                        $('#dataRegisters').DataTable({
                            order: [[0, 'desc']],
                            language: {
                                emptyTable: "No hay registros disponibles para el rango de fechas seleccionado."
                            },
                            dom: 't',
                            buttons: []
                        });
                } else {
                    $('.alert.alert-warning').remove();

                    if ($.fn.DataTable.isDataTable('#dataRegisters')) {
                        $('#dataRegisters').DataTable().clear().destroy();
                    }

                    $('#dataRegisters').remove();

                    $('.x_content').html(`
                        <div class="chart-container" style="height:280px;">
                            <canvas id="chart-responses-connections" style="display:none;"></canvas>
                            <div id="noDataMessage" class="alert alert-warning text-center" role="alert">
                                No existen datos para mostrar
                            </div>
                        </div>
                        <div class="clearfix"></div>
                        <hr>
                        <div id="contentDataTable">
                            <table id="dataRegisters" class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0" width="100%">
                                <thead>
                                    <tr>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    `);


                    let uniqueLabels = new Set();
                    response.dataRecords.forEach(function (item) {
                        if (item.fields) {
                            Object.keys(item.fields).forEach(label => uniqueLabels.add(label));
                        }
                    });

                    let theadHtml = `
                        <th>Fecha</th>
                        <th>Nombre completo</th>
                        <th>Email</th>
                        <th class="hidden-phone">Teléfono</th>
                        <th class="hidden-phone">Cumpleaños</th>
                    `;

                    uniqueLabels.forEach(label => {
                        theadHtml += `<th class="hidden-column">${fixEncoding(label)}</th>`;
                    });

                    theadHtml += `<th>Detalle</th>`;
                    $('#dataRegisters thead tr').html(theadHtml);

                    let hiddenColumns = [4, ...Array.from({ length: uniqueLabels.size }, (_, i) => i + 5)];
                    
                    $('#dataRegisters').DataTable({
                        order: [[0, 'desc']],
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
                                extend: 'excel',
                                text: 'Descargar',
                                title: function () {
                                    var picker = $('#reportrange').data('daterangepicker');
                                    var startDate = picker.startDate.format('DD-MM-YYYY');
                                    var endDate = picker.endDate.format('DD-MM-YYYY');
                                    return startDate + '-' + endDate + '_' + '{{$datasource->name}}';
                                },
                                exportOptions: {
                                    columns: ':not(.no-export)' 
                                }
                            }
                        ],
                        columnDefs: [
                            {
                                targets: hiddenColumns,
                                visible: false,
                                searchable: false
                            },
                            {
                                targets: -1,
                                className: 'no-export'
                            }
                        ]
                    });

                    uniqueLabels = Array.from(uniqueLabels);


                    updateDataTable(response.dataRecords, uniqueLabels);
                    if (response.graphic && response.graphic.length > 0) {
                        updateChart(response.graphic, response.type_graphic, response.tickOptions);
                    } else {
                        updateChart([]); 
                    }
                }
            },
            error: function (xhr, status, error) {
                console.error('Error en la solicitud', error);
            }
        });
    });

    function fixEncoding(str) {
        try {
            return decodeURIComponent(escape(str));
        } catch (e) {
            return str;
        }
    }

    function updateDataTable(data, uniqueLabels) {
        const table = $('#dataRegisters').DataTable();
        table.clear();

        data.forEach(function (item) {
            const dataData = JSON.stringify(item.data).replace(/'/g, "&#39;");
            const dataDetails = JSON.stringify(item.details).replace(/'/g, "&#39;");

            const nombre = item.data.name ? fixEncoding(item.data.name) : "Sin información";
            const email = item.data.email || "";
            const phone = item.data.phone || "N/A";
            const birthday = item.data.birthday || "N/A";
            const labelsUnique = uniqueLabels.map(label =>
                item.fields[label] != null ? fixEncoding(item.fields[label]) : 'N/A'
            );


            const rowData = [
                item.data.created_at,
                nombre,
                email,
                `<span class="hidden-phone">${phone}</span>`,
                `<span class="hidden-phone">${birthday}</span>`,
                ...labelsUnique,
                `<button class="btn btn-primary btn-xs btnDetail"
                        data-toggle="modal" data-target="#detalleModal"
                        data-data='${dataData}'
                        data-details='${dataDetails}'>
                        Detalle</button>`
            ];

            table.row.add(rowData);
        });

        table.draw();
    }

    function updateChart(chartData, typeGraphic, tickOptionsFormat) {
        const ctx = document.getElementById('chart-responses-connections').getContext('2d');
        if (window.chartInstance) window.chartInstance.destroy();

        console.log('→ Datos para gráfica:', chartData);


        if (!chartData || chartData.length === 0) {
            $('#chart-responses-connections').hide();
            $('#noDataMessage').show();
            return;
        }
        $('#chart-responses-connections').show();
        $('#noDataMessage').hide();

        const labels = chartData.map(e => moment(e.date).valueOf());
        const data   = chartData.map(e => e.count);

        const config = {
            type: 'line',
            data: { labels, datasets: [{
                label: 'Registros',
                data,
                backgroundColor: 'rgba(150, 202, 89, 0.3)',
                borderColor:     'rgba(150, 202, 89, 0.8)',
                borderWidth: 2,
                fill: true,
                pointRadius: 3,
                pointHoverRadius: 5
            }]},
            options: {
                legend: { display: false },
                tooltip: {
                    mode: 'index', intersect: false,
                    callbacks: {
                        title: (items) => moment(items[0].xLabel).format(tickOptionsFormat),
                        label: (item)  => `Registros: ${item.yLabel}`
                    }
                },
                scales: {
                    xAxes: [{
                        type: 'time',
                        time: {
                            unit: typeGraphic,
                            tooltipFormat: tickOptionsFormat,
                            displayFormats: {
                                day: 'DD/MM', month: 'MM/YY', year: 'YYYY'
                            }
                        },
                        ticks: {
                            autoSkip: true,
                            maxTicksLimit: (typeGraphic==='day' && labels.length>15) ? 10 : 20
                        },
                        gridLines: { display: true, color: '#B4B4B4' }
                    }],
                    yAxes: [{
                        ticks: { beginAtZero: true, precision: 0 },
                        gridLines: { display: true, color: '#B4B4B4' }
                    }]
                },
                responsive: true,
                maintainAspectRatio: false,
                elements: { line: { tension: 0 } },
                hover: { mode: 'nearest', intersect: true }
            }
        };

        // Ajuste si solo hay un punto (day, month o year)
        if (data.length === 1) {
            const m = moment(chartData[0].date);
            let min, max;

            if (typeGraphic === 'day') {
                min = m.clone().subtract(12, 'hours').valueOf();
                max = m.clone().add(12, 'hours').valueOf();
            } 
            else if (typeGraphic === 'month') {
                // mitad de mes para que se vea el punto
                min = m.clone().startOf('month').subtract(15, 'days').valueOf();
                max = m.clone().endOf('month').add(15, 'days').valueOf();
            } 
            else if (typeGraphic === 'year') {
                // medio año para centrar el punto
                min = m.clone().startOf('year').subtract(6, 'months').valueOf();
                max = m.clone().endOf('year').add(6, 'months').valueOf();
            }

            config.options.scales.xAxes[0].time.min = min;
            config.options.scales.xAxes[0].time.max = max;

            // Aumento de radio para que sea más visible
            config.data.datasets[0].pointRadius = 5;
            config.data.datasets[0].pointHoverRadius = 7;
        }

        window.chartInstance = new Chart(ctx, config);
    }

});


function fixEncoding(str) {
    try {
        return decodeURIComponent(escape(str));
    } catch (e) {
        return str;
    }
}

//Modal Detalle
$(document).on('click', '.btnDetail', function() {
    const data = $(this).data('data');
    const details = $(this).data('details');
    const $list = $('#detallePreguntas').empty();
    
    // Comprobar si name existe antes de añadirlo
    if (data.name !== undefined && data.name !== null) {
        $list.append(`<li class="list-group-item"><strong>Nombre:</strong> ${fixEncoding(data.name)}</li>`);
    }
    
    // Comprobar si email existe antes de añadirlo
    if (data.email !== undefined && data.email !== null) {
        $list.append(`<li class="list-group-item"><strong>Correo electrónico:</strong> ${data.email}</li>`);
    }
    
    // Comprobar si phone existe antes de añadirlo
    if (data.phone !== undefined && data.phone !== null) {
        $list.append(`<li class="list-group-item"><strong>Número de teléfono:</strong> ${data.phone}</li>`);
    }

    // Comprobar si phone existe antes de añadirlo
    if (data.birthday !== undefined && data.birthday !== null) {
        $list.append(`<li class="list-group-item"><strong>Cumpleaños:</strong> ${data.birthday}</li>`);
    }

    // Agregar los detalles
    details.forEach(detail => {
        $list.append(`
            <li class="list-group-item">
                <strong>${fixEncoding(detail.question)}:</strong> ${fixEncoding(detail.answer)}
            </li>
        `);
    });
});

</script>

@stop()
