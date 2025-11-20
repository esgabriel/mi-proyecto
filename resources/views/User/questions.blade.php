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
                <form id="filterForm" class="form-horizontal form-label-left" method="GET">
                    <div class="col-md-12 col-xs-12 form-group">
                        <select class="select2_multiple form-control" name="filter_events[]" multiple="multiple">
                            @foreach($data_sources_list as $data_source)
                                <option value="{{ $data_source->id }}"
                                    {{ in_array($data_source->id, request('filter_events', [])) ? 'selected' : '' }}>
                                    {{ $data_source->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 col-xs-12 form-group">
                        <div class="input-prepend input-group pull-left">
                            <span class="add-on input-group-addon">
                                <i class="glyphicon glyphicon-calendar fa fa-calendar"></i>
                            </span>
                            <input type="text" id="reportrange" class="form-control">
                            <input type="hidden" id="start" name="start">
                            <input type="hidden" id="end" name="end">
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-4 col-xs-12 form-group">
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">Buscar</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div id="noDataMessage" class="alert alert-warning" role="alert"
     style="display: {{ $questionsData->isEmpty() ? 'block' : 'none' }};">
    No existen datos para mostrar
</div>

<div class="row-eq-height" id="dashboard-content">
    <?php
    $colors = ['#E52B50','#FFBF00', '#9966CC','#FBCEB1','#7FFFD4','#007FFF','#89CFF0','#F5F5DC','#000000','#0000FF','#0095B6','#8A2BE2','#DE5D83','#CD7F32','#964B00','#800020','#702963','#960018','#DE3163','#007BA7','#F7E7CE','#7FFF00','#7B3F00','#0047AB','#6F4E37','#B87333','#F88379','#DC143C','#00FFFF','#EDC9Af','#7DF9FF','#50C878','#00FF3F','#FFD700','#808080','#00FF00','#3FFF00','#4B0082','#32CD32','#00A86B','#29AB87','#B57EDC','#FFF700','#C8A2C8','#BFFF00','#FF00FF','#FF00AF','#800000','#E0B0FF','#000080','#CC7722','#808000','#FFA500','#FF4500','#DA70D6','#FFE5B4','#D1E231','#CCCCFF','#1C39BB','#FFC0CB','#8E4585','#003153','#CC8899','#800080','#E30B5C','#FF0000','#C71585','#FF007F','#E0115F','#FA8072','#92000A','#0F52BA','#FF2400','#C0C0C0','#708090','#A7FC00','#00FF7F','#D2B48C','#483C32','#008080','#40E0D0','#EE82EE','#40826D','#FFFFFF','#FFFF00','#F0F8FF','#FAEBD7','#F0FFFF','#FFE4C4','#FFEBCD','#A52A2A','#DEB887','#5F9EA0','#D2691E','#FF7F50','#6495ED','#FFF8DC','#00008B','#008B8B','#B8860B','#A9A9A9','#006400','#BDB76B','#8B008B','#556B2F','#FF8C00','#9932CC','#8B0000','#E9967A','#8FBC8F','#483D8B','#2F4F4F','#00CED1','#9400D3','#FF1493','#00BFFF','#696969','#1E90FF','#B22222','#FFFAF0','#228B22','#DCDCDC','#F8F8FF','#DAA520','#008000','#ADFF2F','#F0FFF0','#FF69B4','#CD5C5C','#4B0082','#FFFFF0','#F0E68C','#E6E6FA','#FFF0F5','#7CFC00','#FFFACD','LightBlue','LightCoral','#E0FFFF','#FAFAD2','#D3D3D3','#90EE90','#D3D3D3','#FFB6C1','#FFA07A','#20B2AA','#778899'];
    ?>

    @foreach($questionsData as $index => $question)
        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12" style="margin-bottom: 10px;">
            <div class="x_panel height-100v">
                <div class="x_title">
                    <h4 style="white-space: initial;">{{ $question['label'] }}</h4>
                    <ul class="nav navbar-right panel_toolbox">
                        <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a></li>
                        <li><a class="close-link"><i class="fa fa-close"></i></a></li>
                    </ul>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <div class="chart-container" style="position: relative; margin: auto; height: 100%; width: 100%;">
                        <canvas id="chart{{$index}}"></canvas>
                    </div>
                    <table class="tile_info datatables-table" id="table{{$index}}">
                        <thead>
                            <tr>
                                <th>Respuesta</th>
                                <th style="min-width: 50px; text-align: center;">Total</th>
                                <th>%</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($question['answers'] as $answer)
                                <tr>
                                    <td>
                                        <p title="{{ $answer['value'] }}">
                                            <i class="fa fa-square"
                                               style="color:{{ $colors[$loop->index] ?? 'gray' }}"></i>
                                            @if($answer['value'] === 'Otros')
                                                <a href="#" class="show-others"
                                                   data-index="{{$index}}"
                                                   style="color: blue; font-weight: bold;">
                                                    {{ $answer['value'] }}
                                                </a>
                                            @else
                                                {{ substr($answer['value'], 0, 15) }}
                                            @endif
                                        </p>
                                    </td>
                                    <td style="text-align: center;">{{ $answer['total'] }}</td>
                                    <td>{{ $answer['percentage'] }}%</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td style="border-top: 2px solid #E6E9ED;"><strong>Total de respuestas</strong></td>
                                <td style="text-align: center; border-top: 2px solid #E6E9ED;"><strong>{{ $question['total_general'] }}</strong></td>
                                <td style="border-top: 2px solid #E6E9ED;"><strong></strong></td>
                            </tr>
                        </tfoot>
                    </table>

                    <!-- Modal para mostrar detalles de "Otros" -->
                    <div class="modal fade" id="othersModal{{$index}}" tabindex="-1" role="dialog">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Detalles de Otros</h5>
                                    <button type="button" class="close" data-dismiss="modal">
                                        <span>&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th>Respuesta</th>
                                                <th style="text-align: right;">Total</th>
                                                <th style="text-align: right;">%</th>
                                            </tr>
                                        </thead>
                                        <tbody id="othersDetails{{$index}}">
                                            @foreach($question['answers'] as $answer)
                                                @if($answer['value'] === 'Otros' && isset($answer['details']))
                                                    @foreach($answer['details'] as $detail)
                                                        <tr>
                                                            <td>{{ $detail['value'] }}</td>
                                                            <td style="text-align: right;">{{ $detail['total'] }}</td>
                                                            <td style="text-align: right;">{{ $detail['percentage'] }}%</td>
                                                        </tr>
                                                    @endforeach
                                                @endif
                                            @endforeach
                                        </tbody>
                                        <tfoot id="othersFooter{{$index}}">
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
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
            opens: "right",
            startDate: start,
            endDate: end,
            ranges: ranges,
            alwaysShowCalendars: true,
            locale: locale
        };

        $('.select2_multiple').select2({
            placeholder: "Medios de captación",
            allowClear: true
        });

        $('#reportrange').daterangepicker(config, function(start, end, label) {
            $('#start').val(start.format('YYYY-MM-DD'));
            $('#end').val(end.format('YYYY-MM-DD'));
        });

        var options = {
            legend: false,
            responsive: true,
            maintainAspectRatio: false
        };

        window.questionsData = @json($questionsData);

        // --- Función Handler Modal Otros
        function setupShowOthersHandler() {
            $('.show-others').off('click').on('click', function(e) {
                e.preventDefault();
                var index = $(this).data('index');
                var $modal = $('#othersModal' + index);
                var $detailsBody = $('#othersDetails' + index);
                var $detailsFooter = $('#othersFooter' + index);

                $detailsBody.empty();
                $detailsFooter.empty();

                var currentQuestionsData = window.questionsData || @json($questionsData);
                var questionData = currentQuestionsData[index];

                if (questionData) {
                    var otrosAnswer = questionData.answers.find(a => a.value === 'Otros' || (a.is_others && a.is_others === true));
                    if (otrosAnswer && otrosAnswer.details && otrosAnswer.details.length > 0) {
                        otrosAnswer.details.forEach(function(detail) {
                             const value = detail.value || '';
                             const total = detail.total !== undefined ? detail.total : '';
                             const percentage = detail.percentage !== undefined ? detail.percentage : '';
                            $detailsBody.append(`
                                <tr>
                                    <td>${value}</td>
                                    <td style="text-align: right;">${total}</td>
                                    <td style="text-align: right;">${percentage}%</td>
                                </tr>
                            `);
                        });
                        $detailsFooter.append(`
                            <tr style="border-top: 2px solid #E6E9ED;">
                                <td><strong>Total de encuestas</strong></td>
                                <td style="text-align: right;"><strong>${otrosAnswer.total}</strong></td>
                                <td></td>
                            </tr>
                        `);
                        $modal.modal('show');
                        return;
                    }
                }
                console.warn('No se encontraron detalles válidos de "Otros" para el índice:', index);
                alert('No hay detalles adicionales disponibles para mostrar.');
            });
        }


        function fixEncoding(str) {
            try {
                return decodeURIComponent(escape(str));
            } catch (e) {
                return str;
            }
        }

        // Actualizar Dashboard
        function updateDashboard(data) {
            var colors = @json($colors);
            var dashboardContent = $('#dashboard-content');
            dashboardContent.empty();

            window.questionsData = data.questionsData;

            if (!data.questionsData || data.questionsData.length === 0) {
                $('#noDataMessage').show();
            } else {
                $('#noDataMessage').hide();
                data.questionsData.forEach(function(item, index) {
                    var labels = [], dataPoints = [], bgColor = [], tableRowsHtml = '';

                    item.answers.forEach(function(answer, colorIndex) {
                        labels.push(answer.value);
                        dataPoints.push(answer.total);
                        var colorStyle = colors[colorIndex % colors.length] || 'gray';
                        bgColor.push(colorStyle);
                        tableRowsHtml += `
                            <tr>
                                <td>
                                    <p title="${fixEncoding(answer.value)}">
                                        <i class="fa fa-square" style="color:${colorStyle}"></i>
                                        ${fixEncoding(answer.value) === 'Otros' || (answer.is_others && answer.is_others === true) ?
                                            `<a href="#" class="show-others" data-index="${index}" style="color: blue; font-weight: bold;">
                                                ${fixEncoding(answer.value)}</a>` :
                                            (fixEncoding(answer.value).length > 15 ? fixEncoding(answer.value).substr(0, 15) + '...' : fixEncoding(answer.value))
                                        }
                                    </p>
                                </td>
                                <td style="text-align: center;">${answer.total}</td>
                                <td>${answer.percentage}%</td>
                            </tr>`;
                    });

                    var html = `
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12" style="margin-bottom: 10px">
                            <div class="x_panel height-100v">
                                <div class="x_title">
                                     <h4 style="white-space: initial; overflow: hidden; text-overflow: ellipsis;" title="${item.label}">${item.label}</h4>
                                     <ul class="nav navbar-right panel_toolbox">
                                         <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a></li>
                                         <li><a class="close-link"><i class="fa fa-close"></i></a></li>
                                     </ul> <div class="clearfix"></div>
                                 </div>
                                 <div class="x_content">
                                     <div class="chart-container" style="position: relative; height: 200px; width: 100%;">
                                         <canvas id="chart${index}"></canvas>
                                     </div>
                                     {{-- *** MODIFICACIÓN: Clases originales restauradas *** --}}
                                     <table class="tile_info datatables-table" id="table${index}">
                                         <thead>
                                             <tr><th>Respuesta</th><th style="min-width: 50px; text-align: center;">Total</th><th>%</th></tr>
                                         </thead>
                                         <tbody>${tableRowsHtml}</tbody>
                                         <tfoot>
                                             <tr><td style="border-top: 2px solid #E6E9ED;"><strong>Total de encuestas</strong></td><td style="text-align: center; border-top: 2px solid #E6E9ED;"><strong>${item.total_general}</strong></td><td style="border-top: 2px solid #E6E9ED;"><strong></strong></td></tr>
                                         </tfoot>
                                     </table>
                                     <div class="modal fade" id="othersModal${index}" tabindex="-1" role="dialog">
                                         <div class="modal-dialog" role="document"><div class="modal-content">
                                             <div class="modal-header">
                                                 <h5 class="modal-title">Detalles de Otros</h5>
                                                 <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                             </div>
                                             <div class="modal-body">
                                                 <table class="table table-sm">
                                                     <thead><tr><th>Respuesta</th><th style="text-align: right;">Total</th><th style="text-align: right;">%</th></tr></thead>
                                                     <tbody id="othersDetails${index}"></tbody>
                                                     <tfoot id="othersFooter${index}"></tfoot>
                                                 </table>
                                             </div>
                                         </div></div>
                                     </div>
                                 </div>
                             </div>
                         </div>`;
                    dashboardContent.append(html);

                    // Graficar datos
                    if (dataPoints.length > 0 && $(`#chart${index}`).length) {
                         try {
                            new Chart(document.getElementById(`chart${index}`), { type: 'doughnut', data: { labels: labels, datasets: [{ data: dataPoints, backgroundColor: bgColor }] }, options: options });
                         } catch(e) { console.error(`Error Chart ${index}:`, e); }
                    } else if ($(`#chart${index}`).length) {
                         $(`#chart${index}`).parent().html('<p class="text-center text-muted">No hay datos para graficar.</p>');
                    }
                });

                setupShowOthersHandler();
                initDataTables(data);

            }
        }

        $('#filterForm').on('submit', function(event) {
            event.preventDefault();
            window.questionsData = null;
            const requestData = {
                start_date: $('#start').val(), 
                end_date: $('#end').val(), 
                filter_events: $('select[name="filter_events[]"]').val() || []
            };
            var picker = $('#reportrange').data('daterangepicker');
            var startDate = picker.startDate.format('YYYY-MM-DD');
            var endDate = picker.endDate.format('YYYY-MM-DD');

            updateSidebarLinks(startDate, endDate);

            $('#noDataMessage').hide();
            $.ajax({
                url: '/dashboard/questions-selection/',
                type: 'GET', 
                data: requestData, 
                dataType: 'json',
                success: function(response) { 
                    if (response && response.questionsData) { 
                        updateDashboard(response); 
                    } else { /* ... error ... */ }
                },
                error: function(xhr, status, error) { /* ... error ... */ }
            });
        });

        if (window.questionsData && window.questionsData.length > 0) {
            var initialColors = @json($colors);
            window.questionsData.forEach(function(question, index) {
                var labels = [], dataPoints = [], bgColor = [];
                question.answers.forEach(function(answer, colorIndex) {
                    labels.push(answer.value);
                    dataPoints.push(answer.total);
                    var colorStyle = initialColors[colorIndex % initialColors.length] || 'gray';
                    bgColor.push(colorStyle);
                });
                if (dataPoints.length > 0 && $(`#chart${index}`).length) {
                    try {
                        new Chart(document.getElementById(`chart${index}`), {
                            type: 'doughnut',
                            data: {
                                labels: labels,
                                datasets: [{
                                    data: dataPoints,
                                    backgroundColor: bgColor
                                }]
                            },
                            options: options
                        });
                    } catch(e) {
                        console.error(`Error Chart ${index}:`, e);
                    }
                } else if ($(`#chart${index}`).length) {
                    $(`#chart${index}`).parent().html('<p class="text-center text-muted">No hay datos para graficar.</p>');
                }
            });
        }

        function initDataTables(data) {
             if (!data || !data.questionsData) return;
             data.questionsData.forEach(function(item, index) {
                 var tableId = '#table' + index;
                 if ($(tableId).length) {
                     if ($.fn.DataTable.isDataTable(tableId)) { $(tableId).DataTable().destroy(); }
                     $(tableId).DataTable({
                         "paging": false,
                         "info": false,
                         "searching": false,
                         "order": [ [1, 'desc'] ]
                     });
                 }
            });
         }

        initDataTables({ questionsData: window.questionsData });
        setupShowOthersHandler();

    });
</script>
@endsection
