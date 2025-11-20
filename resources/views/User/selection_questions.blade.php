@extends('layouts.client')

@section('content')
    <div ng-controller="ctrlHome">
        <div class="page-title">
            <div class="title_left">
                <h3><i class="fa fa-database"></i> {{$datasource->name}} </h3>
            </div>
            <div class="title_right text-right">
                <h2><i class="fa fa-users"></i> <span id="dynamicQuestionTotalHistoricalRecords">{{ $overallTotalRecords }}</span> Registros en total</h2>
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
                                    <span id="selectedRecords" style="color: inherit;">{{ $overallSelectedRecords }} Registros</span>
                                </h2>
                            </div>
                            <div class="col-xl-6 col-md-6 col-sm-6 col-xs-12">
                                <div class="pull-right">
                                    <button type="button" id="buscar-btn" class="btn btn-sm btn-primary" style="margin-left: 10px; margin-top: 3px;">
                                        <span class="btn-text">Buscar</span>
                                        <span class="btn-loader" style="display: none;">
                                            <i class="fa fa-spinner fa-spin"></i>
                                        </span>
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
                </div>
            </div>
        </div>

        @if($selection_questions_data->isEmpty())
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="x_panel">
                        <div class="x_title">
                            <div class="row">
                                <div class="alert alert-warning text-center" role="alert">
                                    Esta fuente no contiene preguntas de opción
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="row">
                <div class="col-md-3 col-sm-3 col-xs-12 profile_left">
                    <div class="x_panel">
                        <div class="x_title"><h3>Preguntas</h3></div>
                        <div id="questionsContainer"></div>
                    </div>
                </div>
                <div class="col-md-9 col-sm-9 col-xs-12">
                    <div class="x_panel">
                        <div class="x_title"><h3>Gráfico</h3></div>
                        <div class="demo-container" id="contenGrafic">
                            <div id="lineChartContainer" style="width:100%; margin: 0 auto;"></div>
                        </div>
                        <div class="clearfix"></div>
                        <hr>
                        <div class="x_content" id="tableArea">
                            <table id="dataRegisters" class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0" width="100%">
                                <thead>
                                <tr>
                                    <th>Respuesta</th>
                                    <th>Total</th>
                                    <th>Opción</th>
                                </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <div>
        <input type="hidden" id="datasource_id" value="{{ $datasource->id }}">
    </div>

    <script>
        var chartData = @json($selection_questions_data);

        $(document).ready(function () {
            var config = {
                showDropdowns: true,
                autoApply: false,
                opens: "left",
                startDate: moment('{{ $startDateSelected }}', 'DD/MM/YYYY'),
                endDate: moment('{{ $endDateSelected }}', 'DD/MM/YYYY'),
                ranges: ranges,
                alwaysShowCalendars: true,
                locale: locale
            };

            $('#reportrange').daterangepicker(config);

            updateQuestionsSection();
            updateChart();
            updateDataTable();
            updateQuestionRecordCounts();
        });

        $('#buscar-btn').on('click', function() {
            var picker = $('#reportrange').data('daterangepicker');
            var startDate = picker.startDate.format('YYYY-MM-DD');
            var endDate = picker.endDate.format('YYYY-MM-DD');
            var datasource_id = document.getElementById("datasource_id").value;

            var $button = $(this);
    
            $button.prop('disabled', true);
            $button.find('.btn-text').hide();
            $button.find('.btn-loader').show();

            $.ajax({
                url: '/dashboard/data-sources/' + datasource_id + '/selection-questions',
                type: 'GET',
                data: {
                    start_date: startDate,
                    end_date: endDate,
                    "_token": "{{ csrf_token() }}"
                },
                success: function (response) {
                    $('#startDate').text(response.startDateSelected);
                    $('#endDate').text(response.endDateSelected);
                    chartData = response.dataRecords;

                    updateQuestionsSection();
                    updateChart();
                    updateDataTable();
                    updateQuestionRecordCounts();
                },
                error: function(xhr, status, error) {
                    console.error('Error en la solicitud AJAX:', error);
                    $('#tableArea').html('<div class="alert alert-danger text-center" role="alert">Error al cargar los datos. Por favor, intente de nuevo.</div>');
                    $('#lineChartContainer').html('<div class="alert alert-danger text-center" role="alert">Error al cargar el gráfico.</div>');
                },
                complete: function() {
                    $button.prop('disabled', false);
                    $button.find('.btn-loader').hide();
                    $button.find('.btn-text').show();
                }
            });
        });

        // Función para convertir índices a letras
        function getLeter(i){
            var letters = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M', 'N', 'O', 'P', 'Q', 'R', 'S', 'T', 'U', 'V', 'W', 'X', 'Y', 'Z',
                'AA', 'AB', 'AC', 'AD', 'AE', 'AF', 'AG', 'AH', 'AI', 'AJ','AK','AL', 'AM', 'AN', 'AO','AP', 'AQ','AR','AS','AT','AU','AV','AW','AX','AY','AZ',
                'BA', 'BB', 'BC', 'BD', 'BE', 'BF', 'BG', 'BH', 'BI', 'BJ','BK','BL', 'BM', 'BN', 'BO','BP', 'BQ','BR','BS','BT','BU','BV','BW','BX','BY','BZ',
                'CA', 'CB', 'CC', 'CD', 'CE', 'CF', 'CG', 'CH', 'CI', 'CJ','CK','CL', 'CM', 'CN', 'CO','CP', 'CQ','CR','CS','CT','CU','CV','CW','CX','CY','CZ'
            ];
            return letters[i];
        }

        function fixEncoding(str) {
            try {
                return decodeURIComponent(escape(str));
            } catch (e) {
                return str;
            }
        }

        function updateQuestionRecordCounts() {
            var selectedQuestionIndex = $("input[name='question']:checked").val();
            if (chartData && selectedQuestionIndex !== undefined && chartData[selectedQuestionIndex]) {
                var questionData = chartData[selectedQuestionIndex];
                $('#dynamicQuestionTotalHistoricalRecords').text(questionData.total_historical_for_question);
                $('#selectedRecords').text(questionData.selected_records_for_question + ' Registros');
            } else if (!chartData || chartData.length === 0 || selectedQuestionIndex === undefined) {
                var overallTotal = "{{ $overallTotalRecords }}";
                var overallSelected = "{{ $overallSelectedRecords }}";
                $('#dynamicQuestionTotalHistoricalRecords').text(overallTotal);
                $('#selectedRecords').text(overallSelected + ' Registros');
                if (chartData && chartData.length === 0){
                    $('#dynamicQuestionTotalHistoricalRecords').text('0');
                    $('#selectedRecords').text('0 Registros');
                }
            }
        }

        function updateDataTable() {
            var selectedQuestionIndex = $("input[name='question']:checked").val();
            var tableArea = $('#tableArea');

            if (!chartData || chartData.length === 0 || selectedQuestionIndex === undefined || !chartData[selectedQuestionIndex] || !chartData[selectedQuestionIndex].value_counts) {
                tableArea.html('<div class="alert alert-warning text-center" role="alert">No existen datos para mostrar en la tabla.</div>');
                if ($.fn.DataTable.isDataTable('#dataRegisters')) {
                    $('#dataRegisters').DataTable().destroy();
                }
                return;
            }

            var valueCounts = chartData[selectedQuestionIndex].value_counts;
            var tableEntries = Object.entries(valueCounts).filter(([key, count]) => {
                // Filtrar entradas con count > 0 y que no sean undefined, null o vacías
                return count > 0 && key !== 'undefined' && key !== 'null' && key !== '' && key !== undefined && key !== null;
            });

            if (tableEntries.length === 0) {
                tableArea.html('<div class="alert alert-warning text-center" role="alert">No hay respuestas con datos para la pregunta seleccionada.</div>');
                if ($.fn.DataTable.isDataTable('#dataRegisters')) {
                    $('#dataRegisters').DataTable().destroy();
                }
                return;
            }

            var tableHtml = `
                <table id="dataRegisters" class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th>Respuesta</th>
                            <th>Total</th>
                            <th>Opción</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>`;
            tableArea.html(tableHtml);

            // Preparación de datos para DataTables con letras
            var dataForTable = tableEntries.map(([value, count], index) => {
                var letter = getLeter(index);
                return [fixEncoding(value), count, letter]; // Respuesta, Total, Letra
            });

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
                    }
                },
                dom: 'Bfrt<"bottom"ilp>',
                buttons: [
                    {
                        extend: 'copy'
                    },
                    {
                        extend: 'csv',
                        title: function () {
                            return 'Preguntas de selección' + ' - Hangar Quaxar';
                        },

                    }
                ],
                data: dataForTable,
                columns: [
                    { title: "Respuesta" },
                    { title: "Total" },
                    { title: "Opción" }
                ],
                destroy: true
            });
        }

        function updateQuestionsSection() {
            var questionsContainer = $('#questionsContainer');
            questionsContainer.empty();

            if (!chartData || chartData.length === 0) {
                questionsContainer.append('<div class="alert alert-warning" role="alert">No hay preguntas disponibles.</div>');
            } else {
                chartData.forEach(function(question, index) {
                    var questionHtml = `
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="question" id="question${index}" value="${index}"
                                   onchange="updateChart(); updateDataTable(); updateQuestionRecordCounts();" ${index === 0 ? 'checked' : ''}>
                            <label style="margin-left: 10px;" for="question${index}">${question.label}</label>
                        </div>`;
                    questionsContainer.append(questionHtml);
                });
            }
        }

        function updateChart() {
            var selectedQuestionIndex = $("input[name='question']:checked").val();
            var chartContainer = $('#lineChartContainer');
            chartContainer.empty();

            if (!chartData || chartData.length === 0 || selectedQuestionIndex === undefined || !chartData[selectedQuestionIndex] || !chartData[selectedQuestionIndex].value_counts) {
                chartContainer.html('<div class="alert alert-warning text-center" role="alert">Sin información para graficar.</div>');
                return;
            }

            var questionValueCounts = chartData[selectedQuestionIndex].value_counts;
            var filteredEntries = Object.entries(questionValueCounts).filter(([key, count]) => count > 0);

            if (filteredEntries.length === 0) {
                chartContainer.html('<div class="alert alert-warning text-center" role="alert">No hay datos para graficar para la pregunta seleccionada.</div>');
                return;
            }

            // Usar letras para las etiquetas del gráfico
            var chartLabels = filteredEntries.map((entry, index) => getLeter(index));
            var chartDataValues = filteredEntries.map(entry => entry[1]);

            createChart(chartLabels, chartDataValues);
        }

        function createChart(labels, data) {
            $('#lineChartContainer').html('<canvas id="lineChart" height="400"></canvas>');
            var ctx = document.getElementById("lineChart").getContext('2d');

            if (window.myLineChart instanceof Chart) {
                window.myLineChart.destroy();
            }

            window.myLineChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: "Total",
                        backgroundColor: "rgba(38, 185, 154, 0.31)",
                        borderColor: "rgba(38, 185, 154, 0.7)",
                        borderWidth: 1,
                        data: data,
                    }]
                },
                options: {
                    scales: {
                        yAxes: [{
                            ticks: {
                                beginAtZero: true,
                                callback: function(value) {if (Number.isInteger(value)) {return value;}}
                            }
                        }],
                        xAxes: [{
                        }]
                    },
                    responsive: true,
                    maintainAspectRatio: false,
                    legend: {
                        display: false
                    },
                    tooltips: {
                        callbacks: {
                            label: function(tooltipItem, data) {
                                return 'Total: ' + tooltipItem.yLabel;
                            }
                        }
                    }
                }
            });
        }
    </script>

    <style>
        .form-check {
            display: flex;
            align-items: center;
            margin-bottom: 5px;
        }
        .form-check-input {
            margin-right: 5px;
        }
        #lineChartContainer, #tableArea {
            min-height: 150px;
        }

        .btn-text, btn-loader {
            color: #fff!important;
        }
    </style>
@stop