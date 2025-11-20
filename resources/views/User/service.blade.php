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
                    <form id="filter-form" class="form-horizontal form-label-left" method="GET">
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
                                <input type="hidden" id="start" value="" name="start">
                                <input type="hidden" id="end" value="" name="end">
                            </div>
                        </div>

                        <div class="col-md-3 col-sm-4 col-xs-12 form-group">
                            <div class="form-group">
                                <button type="button" id="buscar-btn" class="btn btn-primary">Buscar</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div id="info-container" class="row row-eq-height" style="min-height: 350px;">
    @forelse($questionsData as $index => $item)
        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12" style="margin-bottom: 10px">
            <div class="x_panel height-100v">
                <div class="x_title content_title">
                    <h4 style="white-space: initial;">{{ $item['label'] }}</h4>
                    <ul class="nav navbar-right panel_toolbox content_toolbox">
                        <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a></li>
                        <li><a class="close-link"><i class="fa fa-close"></i></a></li>
                    </ul>
                </div>
                <div class="x_content">
                <p class="ratings">Calificación:
                    <a>{{ $item['promedio_gral'] }}</a>
                        @php
                            // Promedio 1-10 a una escala 1-5 para las estrellas
                            $displayScore = round($item['promedio_gral'] / 2); 
                        @endphp
                        @for ($i = 0; $i < 5; $i++)
                            {!! $i < $displayScore
                                ? '<span class="fa fa-star"></span>'
                                : '<span class="fa fa-star-o"></span>' !!}
                        @endfor
                    <div class="chart-container" style="position: relative; margin: auto; height: 100%; width: 100%;">
                        <canvas id="chart{{ $index }}"></canvas>
                    </div>
                    <table class="tile_info">
                        <thead>
                            <tr>
                                <th style="max-width: 120px;">Respuesta</th>
                                <th style="min-width: 50px; text-align: right;">Total</th>
                                <th style="min-width: 70px; text-align: right;">%</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $categories = [
                                    'excelente' => ['label' => 'Excelente', 'color' => '#1ABB9C', 'range' => '10'],
                                    'bueno' => ['label' => 'Bueno', 'color' => '#3498DB', 'range' => '8-9'],
                                    'regular' => ['label' => 'Regular', 'color' => '#9CC2CB', 'range' => '6-7'],
                                    'malo' => ['label' => 'Malo', 'color' => '#e7ad47', 'range' => '3-5'],
                                    'pesimo' => ['label' => 'Pésimo', 'color' => '#E74C3C', 'range' => '1-2']
                                ];
                            @endphp
                            @foreach($categories as $key => $category)
                                <tr>
                                    <td>
                                        <p title="{{ $category['range'] }}">
                                            <i class="fa fa-square" style="color: {{ $category['color'] }};"></i>
                                            {{ $category['label'] }}
                                        </p>
                                    </td>
                                    <td style="text-align: right;">{{ $item['totals'][$key] }}</td>
                                    <td style="text-align: right;">{{ $item['percentages'][$key] }}%</td>
                                </tr>
                            @endforeach
                            <tr style="border-top: 2px solid #E6E9ED;">
                                <td><p><strong>Total de encuestas</strong></p></td>
                                <td style="text-align: right;"><strong>{{ $item['total_general'] }}</strong></td>
                                <td style="text-align: right;"></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @empty
        <div id="noDataMessage" class="alert alert-warning" role="alert">No existen datos para mostrar</div>
    @endforelse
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

            $('#reportrange').daterangepicker(config);

            $('.select2_multiple').select2({
                placeholder: "Medios de captación",
                allowClear: true
            });

            $('#buscar-btn').on('click', function() {
                var picker = $('#reportrange').data('daterangepicker');
                var startDate = picker.startDate.format('YYYY-MM-DD');
                var endDate = picker.endDate.format('YYYY-MM-DD');

                var formData = {
                    start_date: picker.startDate.format('YYYY-MM-DD'),
                    end_date: picker.endDate.format('YYYY-MM-DD'),
                    filter_events: $('select[name="filter_events[]"]').val(),
                    _token: "{{ csrf_token() }}"
                };

                updateSidebarLinks(startDate, endDate);

                $.ajax({
                    url: '/dashboard/service',
                    type: 'GET',
                    data: formData,
                    success: function(response) {
                        var questionsData = response.questionsData;
                        var html = '';

                        if (questionsData.length === 0) {
                            html = '<div id="noDataMessage" class="alert alert-warning" role="alert">No existen datos para mostrar</div>';
                        } else {
                            questionsData.forEach(function(item, index) {
                                html += `
                                    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12" style="margin-bottom: 10px">
                                        <div class="x_panel height-100v">
                                            <div class="x_title content_title">
                                                <h4 style="white-space: initial;">${item.label}</h4>
                                                <ul class="nav navbar-right panel_toolbox content_toolbox">
                                                    <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a></li>
                                                    <li><a class="close-link"><i class="fa fa-close"></i></a></li>
                                                </ul>
                                            </div>
                                            <div class="x_content">
                                                <p class="ratings">Calificación:
                                                    <a>${item.promedio_gral}</a>
                                                    ${generateStars(item.promedio_gral)}
                                                </p>
                                                <div class="chart-container" style="position: relative; margin: auto; height: 100%; width: 100%;">
                                                    <canvas id="chart${index}"></canvas>
                                                </div>
                                                <table class="tile_info">
                                                    <thead>
                                                        <tr>
                                                            <th style="max-width: 120px;">Respuesta</th>
                                                            <th style="min-width: 50px; text-align: right;">Total</th>
                                                            <th style="min-width: 70px; text-align: right;">%</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        ${generateRatingRows(item)}
                                                        <tr style="border-top: 2px solid #E6E9ED;">
                                                            <td><p><strong>Total de encuestas</strong></p></td>
                                                            <td style="text-align: right;"><strong>${item.total_general}</strong></td>
                                                            <td style="text-align: right;"></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                `;
                            });
                        }

                        $('#info-container').html(html);
                        if (questionsData.length > 0) {
                            generateCharts(questionsData);
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error en la solicitud AJAX:', error);
                    }
                });
            });

            var options = {
                legend: false,
                responsive: true
            };

            function generateStars(averageScore) {
                let stars = '';
                const maxStars = 5;
                const displayScore = Math.round(averageScore / 2); 

                for (let i = 0; i < maxStars; i++) {
                    stars += i < displayScore
                        ? '<span class="fa fa-star"></span>'
                        : '<span class="fa fa-star-o"></span>';
                }
                return stars;
            }

            function generateRatingRows(item) {
                const categories = [
                    { key: 'excelente', label: 'Excelente', color: '#1ABB9C', range: '10' },
                    { key: 'bueno', label: 'Bueno', color: '#3498DB', range: '8-9' },
                    { key: 'regular', label: 'Regular', color: '#9CC2CB', range: '6-7' },
                    { key: 'malo', label: 'Malo', color: '#e7ad47', range: '3-5' },
                    { key: 'pesimo', label: 'Pésimo', color: '#E74C3C', range: '1-2' }
                ];

                let rows = '';
                categories.forEach(category => {
                    rows += `
                        <tr>
                            <td>
                                <p title="${category.range}">
                                    <i class="fa fa-square" style="color: ${category.color};"></i>
                                    ${category.label}
                                </p>
                            </td>
                            <td style="text-align: right;">${item.totals[category.key]}</td>
                            <td style="text-align: right;">${item.percentages[category.key]}%</td>
                        </tr>
                    `;
                });
                return rows;
            }

            function generateCharts(questionsData) {
                questionsData.forEach(function(item, index) {
                    const data = [
                        item.totals.excelente,
                        item.totals.bueno,
                        item.totals.regular,
                        item.totals.malo,
                        item.totals.pesimo
                    ];

                    const backgroundColor = [
                        "#1ABB9C",
                        "#3498DB",
                        "#9CC2CB",
                        "#e7ad47",
                        "#E74C3C"
                    ];

                    const hoverBackgroundColor = [
                        "#18af8f",
                        "#5eb6db",
                        "#afd7e0",
                        "#e79000",
                        "#E95E4F"
                    ];

                    new Chart(document.getElementById(`chart${index}`), {
                        type: 'doughnut',
                        data: {
                            labels: ["Excelente", "Bueno", "Regular", "Malo", "Pésimo"],
                            datasets: [{
                                data: data,
                                backgroundColor: backgroundColor,
                                hoverBackgroundColor: hoverBackgroundColor
                            }]
                        },
                        options: options
                    });
                });
            }

            // Generar gráficos iniciales
            @foreach($questionsData as $index => $item)
                new Chart(document.getElementById("chart{{ $index }}"), {
                    type: 'doughnut',
                    data: {
                        labels: ["Excelente", "Bueno", "Regular", "Malo", "Pésimo"],
                        datasets: [{
                            data: [
                                {{ $item['totals']['excelente'] }},
                                {{ $item['totals']['bueno'] }},
                                {{ $item['totals']['regular'] }},
                                {{ $item['totals']['malo'] }},
                                {{ $item['totals']['pesimo'] }}
                            ],
                            backgroundColor: [
                                "#1ABB9C",
                                "#3498DB",
                                "#9CC2CB",
                                "#e7ad47",
                                "#E74C3C"
                            ],
                            hoverBackgroundColor: [
                                "#18af8f",
                                "#5eb6db",
                                "#afd7e0",
                                "#e79000",
                                "#E95E4F"
                            ]
                        }]
                    },
                    options: options
                });
            @endforeach
        });
    </script>

    <style>
        #info-container {
            position: relative;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            min-height: 350px;
        }

        #noDataMessage {
            width: 97%;
        }
    </style>

@stop