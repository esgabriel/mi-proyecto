@extends('layouts.client')

@section('content')
    <style>
        .hidden-column {
            display: none !important;
        }
        .details-container {
            max-width: 100%;
            overflow-x: hidden; /* Evita el desplazamiento horizontal */
            padding: 10px;
            background: #f8f9fa;
            border-left: 4px solid #007bff;
            border-radius: 5px;
            word-wrap: break-word; /* Fuerza el quiebre de palabras */
            white-space: normal; /* Permite el ajuste automático del texto */
        }

        td, th {
            white-space: normal !important;
            word-wrap: break-word;
            max-width: 200px; /* Ajusta según el diseño */
            overflow: hidden;
        }

        ul.list-unstyled {
            padding: 0;
            margin: 0;
            list-style: none;
            font-size: 14px;
            line-height: 1.5;
        }

        /* Ajustes para dispositivos móviles */
        @media (max-width: 768px) {
            .details-container {
                font-size: 12px;
                padding: 8px;
            }
        }
    </style>

<div class="page-title">
    <div class="title_left">
        <h3><i class="fa fa-database"></i> {{$datasource->name}} </h3>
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
                                <button type="button" id="buscar-btn" class="btn btn-sm btn-primary" style="margin-left: 10px; margin-top: 3px;">Buscar</button>
                                <div class="input-prepend input-group pull-left" style="width: 300px;">
                                    <span class="add-on input-group-addon"><i class="glyphicon glyphicon-calendar fa fa-calendar"></i></span>
                                    <input type="text" id="reportrange" class="form-control">
                                    <input type="hidden" id="start" name="start">
                                    <input type="hidden" id="end" name="end">
                                </div>
                        </div>
                    </div>
                </div>
                <div class="clearfix"></div>
            </div>

            <div class="row">
                <div class="col-md-3 col-sm-3 col-xs-12 profile_left">
                    <div class="x_panel">
                        <div class="x_title">
                            <h3>Preguntas</h3>
                        </div>
                        <div id="questions-section">
                            @if($rating_questions->isEmpty())
                                <div class="alert alert-warning" role="alert">No hay preguntas</div>
                            @else
                                @foreach($rating_questions as $question)
                                    <div class="checkbox">
                                        <label>
                                            <input type="checkbox" checked="true" class="slcQuestion" data-label="{{ $question['label'] }}">
                                            {{ $question['label'] }}
                                        </label>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>
                <div class="col-md-9 col-sm-9 col-xs-12">
                    <div class="x_panel">
                        <div class="x_title"><h3>Resultados</h3></div>
                        <div id="results-table">
                            @if($rating_questions->isEmpty())
                                <div class="alert alert-warning" role="alert">Sin información</div>
                            @else
                                <table class="table table-striped table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Parámetro</th>
                                            <th>Periodo seleccionado</th>
                                            <th>Promedio</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($rating_questions as $question)
                                            <tr class="rowRate" data-label="{{ $question['label'] }}">
                                                <td>{{ $question['label'] }}</td>
                                                <td>
                                                    @if($question['average_now'] == 0)
                                                    @else
                                                    <span class="star-container">
                                                        <?php generateStars($question['average_now']); ?>
                                                        <span class="number-stars">
                                                            {{ number_format($question['average_now'], 2) }}
                                                        </span>
                                                    </span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($question['average_gral'] == 0)
                                                        Actualmente, no hay datos...
                                                    @else
                                                        <span class="star-container">
                                                            <?php generateStars($question['average_gral']); ?>
                                                            <span class="number-stars">
                                                                {{ number_format($question['average_gral'], 2) }}
                                                            </span>

                                                        </span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            @endif
                        </div>
                        <div class="x_content" id="x_content">
                            @if($dataRecords->isEmpty())
                                <div class="alert alert-warning text-center" role="alert">
                                    No existen datos para mostrar
                                </div>
                            @else
                                <hr>
                                <div id="contentDataTable">
                                    <table id="dataRegisters" class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0" width="100%">
                                        <thead>
                                        <tr>
                                            <th>Fecha</th>
                                            <th>Nombre</th>
                                            <th>Email</th>
                                            @foreach($uniqueLabels as $label)
                                                <th class="hidden-column">{{ $label }}</th>
                                            @endforeach
                                            <th>Detalles</th>
                                        </tr>
                                        </thead>

                                        <tbody>
                                        @foreach($dataRecords as $index => $lead)
                                            <tr data-index="{{ $index }}">
                                                <td>{{ $lead['created_at'] ?? 'N/A' }}</td>
                                                <td>{{ $lead['name'] }}</td>
                                                <td>{{ $lead['email'] ?? 'No disponible' }}</td>
                                                @foreach($uniqueLabels as $label)
                                                    <td class="hidden-column">{{ $lead['fields'][$label] ?? 'N/A' }}</td>
                                                @endforeach
                                                <td>
                                                    <button class="btn btn-info btn-sm toggle-details">Ver detalles</button>
                                                </td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                    <script>
                                        let leadsData = @json($dataRecords);
                                    </script>
                                </div>
                            @endif
                        </div>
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

        $('.slcQuestion').change(function () {
            var label = $(this).data('label');
            $('.rowRate[data-label="' + label + '"]').toggle($(this).prop('checked'));
        });

        var config = {
            showDropdowns: true,
            "autoApply": true,
            "opens": "left",
            startDate: moment().startOf('month'),
            endDate: moment(),
            "ranges": ranges,
            "alwaysShowCalendars": true,
            "locale": locale
        };

        $('#reportrange').daterangepicker(config);

        let table = $('#dataRegisters').DataTable({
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
                    text: 'Descargar datos',
                    title: function () {
                        var picker = $('#reportrange').data('daterangepicker');
                        var startDate = picker.startDate.format('DD-MM-YYYY');
                        var endDate = picker.endDate.format('DD-MM-YYYY');
                        return startDate + '-' + endDate + '_' + '{{$datasource->name}}';
                    },
                    exportOptions: {
                        columns: ':not(:last-child)'
                    }
                }
            ],
            order: [],
            responsive: true
        });

        $('#dataRegisters tbody').on('click', '.toggle-details', function() {
            let tr = $(this).closest('tr');
            let row = table.row(tr);
            let index = tr.data('index');

            if (index === undefined || !leadsData[index]) {
                console.error("No se encontró el lead para la fila seleccionada.");
                return;
            }

            let lead = leadsData[index];

            if (row.child.isShown()) {
                row.child.hide();
                tr.removeClass('shown');
            } else {
                let detailsHtml = `
                <div class="details-container">
                    <ul class="list-unstyled">`;

                if (lead.fields) {
                    Object.entries(lead.fields).forEach(([label, value]) => {
                        detailsHtml += `<li><strong>${label}:</strong> ${value}</li>`;
                    });
                } else {
                    detailsHtml += "<li>No hay detalles disponibles</li>";
                }

                detailsHtml += `</ul>
                </div>`;

                row.child(detailsHtml).show();
                tr.addClass('shown');
            }
        });

        function ensureDataRegistersTable(dataRecordsArray) {
            let container = $('#x_content');

            if (container.length === 0) {
                console.error("No se encontró #contentDataTable en el DOM.");
                return [];
            }


            let uniqueLabels = new Set();
            dataRecordsArray.forEach(record => {
                if (record.fields) {
                    Object.keys(record.fields).forEach(label => uniqueLabels.add(label));
                }
            });

            uniqueLabels = Array.from(uniqueLabels);


            if (uniqueLabels.length > 0) {
                // Crear tabla si no existe
                if ($('#dataRegisters').length === 0) {
                    console.warn("Tabla #dataRegisters no encontrada, creando dinámicamente...");

                    let tableHtml = `
                        <div id="contentDataTable">
                            <table id="dataRegisters" class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0" width="100%">
                                <thead></thead>
                                <tbody></tbody>
                            </table>
                        </div>`;

                    container.html(tableHtml);
                } else {
                    // Si ya existe, destruir instancia de DataTable para evitar conflictos
                    if ($.fn.DataTable.isDataTable('#dataRegisters')) {
                        $('#dataRegisters').DataTable().destroy();
                        console.log("tabla destruida correctamente");
                    }
                }

                // Construir nuevo thead dinámicamente SIEMPRE
                let theadHtml = `
                    <tr>
                        <th>Fecha</th>
                        <th>Nombre</th>
                        <th>Email</th>`;
                uniqueLabels.forEach(label => {
                    theadHtml += `<th class="hidden-column">${label}</th>`;
                });
                theadHtml += `<th>Detalles</th></tr>`;

                $('#dataRegisters thead').html(theadHtml);
                $('#dataRegisters tbody').html(''); // Limpiar cuerpo también

                // Inicializa DataTable
                initializeDataTable(uniqueLabels);
            }

            return uniqueLabels;
        }


        function initializeDataTable(uniqueLabels) {
            if (!Array.isArray(uniqueLabels) || uniqueLabels.length === 0) {
                console.error("Error: uniqueLabels no está definido o está vacío.");
                return;
            }

            let columnDefs = [];


            uniqueLabels.forEach((label, index) => {
                columnDefs.push({ targets: index + 3, visible: false });
            });

            if (!$.fn.DataTable.isDataTable('#dataRegisters')) {
                $('#dataRegisters').DataTable({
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
                            text: 'Descargar datos',
                            title: function () {
                                var picker = $('#reportrange').data('daterangepicker');
                                var startDate = picker.startDate.format('DD-MM-YYYY');
                                var endDate = picker.endDate.format('DD-MM-YYYY');
                                return startDate + '-' + endDate + '_' + '{{$datasource->name}}';
                            },
                            exportOptions: {
                                columns: ':not(:last-child)'
                            }
                        }
                    ],
                    columnDefs: columnDefs,
                    order: [],
                    responsive: true
                });
            }
        }

        function fixEncoding(str) {
            try {
                return decodeURIComponent(escape(str));
            } catch (e) {
                return str;
            }
        }

        $('#buscar-btn').on('click', function() {
            var picker = $('#reportrange').data('daterangepicker');
            var startDate = picker.startDate.format('YYYY-MM-DD');
            var endDate = picker.endDate.format('YYYY-MM-DD');
            var datasource_id = document.getElementById("datasource_id");
            var id = datasource_id.value;

            $.ajax({
                url: '/dashboard/data-sources/' + id + '/evaluation-questions',
                type: 'GET',
                data: {
                    start_date: startDate,
                    end_date: endDate,
                    "_token": "{{ csrf_token() }}",
                },
                success: function(response) {
                    $('#startDate').text(response.startDateSelected);
                    $('#endDate').text(response.endDateSelected);
                    $('#selectedRecords').text(response.selectedRecords + ' Registros');

                    $('#questions-section').empty();
                    $('#results-table tbody').empty();


                    response.rating_questions.forEach(function(item) {
                        $('#questions-section').append(
                            `<div class="checkbox">
                        <label>
                            <input type="checkbox" checked="true" class="slcQuestion" data-label="${item.label}">
                            ${item.label}
                        </label>
                    </div>`
                        );
                    });


                    response.rating_questions.forEach(function(item) {
                        $('#results-table tbody').append(
                            `<tr class="rowRate" data-label="${item.label}">
                                <td>${item.label}</td>
                                <td>
                                    ${item.average_now == 0 ? '' :
                                        `<span class="star-container">
                                            ${generateStarsHtml(item.average_now)}
                                            <span class="number-stars">${item.average_now.toFixed(2)}</span>
                                        </span>`
                                    }
                                </td>
                                <td>
                                    ${item.average_gral == 0 ? 'No hay datos' :
                                        `<span class="star-container">
                                            ${generateStarsHtml(item.average_gral)}
                                            <span class="number-stars">${item.average_gral.toFixed(2)}</span>
                                        </span>`
                                    }
                                </td>
                            </tr>`
                        );
                    });

                    console.time("DataTable Update");

                    let dataRecordsArray = Object.values(response.dataRecords || {});
                    let uniqueLabels = ensureDataRegistersTable(dataRecordsArray);

                    let table = $('#dataRegisters').DataTable();
                    table.clear();

                    let leadsData = {};
                    let rowData = [];

                    dataRecordsArray.forEach((record, index) => {
                        leadsData[index] = record; // Guardar cada lead en leadsData con su índice

                        let fieldsValues = uniqueLabels.map(label => record.fields[label] ?? 'N/A'); // Solo valores, sin etiquetas <td>

                        let nombre =  record.name ? fixEncoding(record.name) : "Sin información";

                        rowData.push([
                            record.created_at,
                            nombre,
                            record.email,
                            ...fieldsValues,
                            `<button class="btn btn-info btn-sm toggle-details" data-index="${index}">Ver detalles</button>`
                        ]);
                    });

                    table.rows.add(rowData).draw();

                    console.timeEnd("DataTable Update");


                    $('#dataRegisters tbody').off('click', '.toggle-details').on('click', '.toggle-details', function() {
                        let tr = $(this).closest('tr');
                        let row = table.row(tr);
                        let index = $(this).data('index');

                        if (index === undefined || !leadsData[index]) {
                            console.error("No se encontró el lead para la fila seleccionada.");
                            return;
                        }

                        let lead = leadsData[index];

                        if (row.child.isShown()) {
                            row.child.hide();
                            tr.removeClass('shown');
                        } else {
                            let detailsHtml = `
                    <div class="details-container">
                        <ul class="list-unstyled">`;

                            if (lead.fields) {
                                Object.entries(lead.fields).forEach(([label, value]) => {
                                    detailsHtml += `<li><strong>${label}:</strong> ${value}</li>`;
                                });
                            } else {
                                detailsHtml += "<li>No hay detalles disponibles</li>";
                            }

                            detailsHtml += `</ul>
                    </div>`;

                            row.child(detailsHtml).show();
                            tr.addClass('shown');
                        }
                    });


                    $('#dataRegisters').find('tbody tr').each(function () {
                        $(this).find('td').slice(3, -1).addClass('hidden-column');
                    });


                    $('.slcQuestion').change(function() {
                        var label = $(this).data('label');
                        $('.rowRate[data-label="' + label + '"]').toggle($(this).prop('checked'));
                    });
                },
                error: function(xhr, status, error) {
                    console.error('Error en la solicitud', error);
                }
            });
        });


        function generateStarsHtml(rating) {
            const roundedRating = parseFloat(rating).toFixed(2);
            let fullStars = Math.floor(roundedRating);
            let decimalPart = roundedRating - fullStars;

            let html = '';

            for (let i = 0; i < fullStars; i++) {
                html += '<i class="fa fa-star fa-2x new-star" style="color: #337AB7;"></i>';
            }

            if (decimalPart >= 0.5) {
                html += '<i class="fa fa-star-half-o fa-2x new-star" style="color: #337AB7;"></i>';
            }
            return html;
        }
    });
</script>

@php
    function generateStars($rating) {
        $rating = round(floatval($rating), 2);

        if ($rating == 0) {
            echo '<i class="fa fa-star-o fa-2x" style="color: #337AB7;"></i>';
            return;
        }

        $fullStars = floor($rating);
        $decimalPart = $rating - $fullStars;

        $halfStar = $decimalPart >= 0.5;

        for ($i = 0; $i < $fullStars; $i++) {
            echo '<i class="fa fa-star fa-2x" style="color: #337AB7;"></i>';
        }

        if ($halfStar) {
            echo '<i class="fa fa-star-half-o fa-2x" style="color: #337AB7;"></i>';
        }
    }
@endphp

@stop
