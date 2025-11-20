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
                                    {{ in_array($data_source->id, $selectedDataSourceIds) ? 'selected' : '' }}>
                                    {{ $data_source->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 col-xs-12 form-group">
                        <div class="input-prepend input-group pull-left">
                            <span class="add-on input-group-addon"><i class="glyphicon glyphicon-calendar fa fa-calendar"></i></span>
                            <input type="text" id="reportrange1" class="form-control">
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

<div class="row row-eq-height">
    <?php
        $colors = [
            '#E52B50', '#FFBF00', '#9966CC', '#FBCEB1', '#7FFFD4', '#007FFF', '#89CFF0', '#F5F5DC', '#000000',
            '#0000FF', '#0095B6', '#8A2BE2', '#DE5D83', '#CD7F32', '#964B00', '#800020', '#702963', '#960018',
            '#DE3163', '#007BA7', '#F7E7CE', '#7FFF00', '#7B3F00', '#0047AB', '#6F4E37', '#B87333', '#F88379',
            '#DC143C', '#00FFFF', '#EDC9Af', '#7DF9FF', '#50C878', '#00FF3F', '#FFD700', '#808080', '#00FF00',
            '#3FFF00', '#4B0082', '#FFFFF0', '#00A86B', '#29AB87', '#B57EDC', '#FFF700', '#C8A2C8', '#BFFF00',
            '#FF00FF', '#FF00AF', '#800000', '#E0B0FF', '#000080', '#CC7722', '#808000', '#FFA500', '#FF4500',
            '#DA70D6', '#FFE5B4', '#D1E231', '#CCCCFF', '#1C39BB', '#FFC0CB', '#8E4585', '#003153', '#CC8899',
            '#800080', '#E30B5C', '#FF0000', '#C71585', '#FF007F', '#E0115F', '#FA8072', '#92000A', '#0F52BA',
            '#FF2400', '#C0C0C0', '#708090', '#A7FC00', '#00FF7F', '#D2B48C', '#483C32', '#008080', '#40E0D0',
            '#EE82EE', '#40826D', '#FFFFFF', '#FFFF00'
        ];
    ?>

    @if(empty($comparisonData))
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-bottom: 10px">
            <div id="noDataMessage" class="alert alert-warning" role="alert">No existen datos para mostrar</div>
        </div>
    @else
        @foreach($comparisonData as $questionLabel => $item)
        <div class="col-lg-6 col-md-12 col-sm-6 col-xs-12" style="margin-bottom: 10px">
            <div class="x_panel height-100v dynamic-panel">
                <div class="x_title">
                    <h2 style="white-space: initial;">{{ $questionLabel }}</h2>
                    <ul class="nav navbar-right panel_toolbox">
                        <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a></li>
                        <li><a class="close-link"><i class="fa fa-close"></i></a></li>
                    </ul>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <div class="chart-container" style="position: relative; margin: auto; height: 100%; width: 100%;">
                        <canvas id="chart{{ $loop->index }}"></canvas>
                    </div>
                    <table id="table_info_{{ $loop->index }}" class="tile_info">
                        <thead>
                            <tr>
                                <th>Encuesta</th>
                                <th style="min-width: 50px;">Total</th>
                                <th>Promedio</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($item['surveys'] as $i => $survey)
                            <tr>
                                <td>
                                    <p><i class="fa fa-square" style="color: {{ $colors[$i % count($colors)] }};"></i>{{ $survey['name'] }}</p>
                                </td>
                                <td>
                                    <p>{{ $survey['total_responses'] }}</p>
                                </td>
                                <td>{{ round($survey['average'], 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endforeach
    @endif
</div>

<script>
    function initializeCharts(data, colors) {
        data.forEach(function(item, index) {
            var labels = item.ratings.map(r => r.datasource);
            var data = item.ratings.map(r => r.average_rating);
            var backgroundColor = item.ratings.map((r, i) => colors[i % colors.length]);

            new Chart(document.getElementById("chart" + index), {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Promedio',
                        data: data,
                        backgroundColor: backgroundColor,
                    }]
                },
                options: {
                    legend: {
                        display: false
                    },
                    scales: {
                        xAxes: [{
                            ticks: {
                                display: false
                            }
                        }],
                        yAxes: [{
                            ticks: {
                                beginAtZero: true
                            }
                        }]
                    }
                }
            });
        });
    }

    $(document).ready(function() {
        $('.select2_multiple').select2({
            placeholder: "Medios de captación",
            allowClear: true
        });

        @php
            $chartData = [];
            foreach ($comparisonData as $questionLabel => $item) {
                $ratings = [];
                foreach ($item['surveys'] as $survey) {
                    $ratings[] = [
                        'datasource' => $survey['name'],
                        'total_votes' => $survey['total_responses'],
                        'average_rating' => $survey['average'],
                    ];
                }
                $chartData[] = [
                    'label' => $questionLabel,
                    'ratings' => $ratings
                ];
            }
        @endphp
        var chartData = @json($chartData);
        var colors = @json($colors);

        initializeCharts(chartData, colors);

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

        $('#reportrange1').daterangepicker(config);
        $('#buscar-btn').on('click', function() {
            var picker = $('#reportrange1').data('daterangepicker');
            var startDate = picker.startDate.format('YYYY-MM-DD');
            var endDate = picker.endDate.format('YYYY-MM-DD');

            var formData = {
                start_date: picker.startDate.format('YYYY-MM-DD'),
                end_date: picker.endDate.format('YYYY-MM-DD'),
                filter_events: $('select[name="filter_events[]"]').val(),
                _token: "{{ csrf_token() }}"
            };

            updateSidebarLinks(startDate, endDate);

            $('.dynamic-panel').remove();
            $.ajax({
                url: '/dashboard/compare-questions/',
                type: 'GET',
                data: formData,
                success: function(response) {
                    var transformedData = [];
                    $.each(response.comparisonData, function(questionLabel, item) {
                        var ratings = $.map(item.surveys, function(survey) {
                            return {
                                datasource: survey.name,
                                total_votes: survey.total_responses,
                                average_rating: survey.average
                            };
                        });
                        transformedData.push({
                            label: questionLabel,
                            ratings: ratings
                        });
                    });
                    updateContent(transformedData, colors);
                },
                error: function(xhr, status, error) {
                    console.error('Error en la solicitud AJAX:', error);
                }
            });
        });
    });

    function updateContent(data, colors) {
        var container = $('.row-eq-height');
        container.empty();

        if (data.length === 0) {
            var noDataMessage = `
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-bottom: 10px">
                    <div id="noDataMessage" class="alert alert-warning" role="alert">No existen datos para mostrar</div>
                </div>
            `;
            container.append(noDataMessage);
        } else {
            data.forEach(function(item, index) {
                var panel = `
                    <div class="col-lg-6 col-md-12 col-sm-6 col-xs-12" style="margin-bottom: 10px">
                        <div class="x_panel height-100v dynamic-panel">
                            <div class="x_title">
                                <h2 style="white-space: initial;">${item.label}</h2>
                                <ul class="nav navbar-right panel_toolbox">
                                    <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a></li>
                                    <li><a class="close-link"><i class="fa fa-close"></i></a></li>
                                </ul>
                                <div class="clearfix"></div>
                            </div>
                            <div class="x_content">
                                <div class="chart-container" style="position: relative; margin: auto; height: 100%; width: 100%;">
                                    <canvas id="chart${index}"></canvas>
                                </div>
                                <table id="table_info_${index}" class="tile_info">
                                    <thead>
                                        <tr>
                                            <th>Encuesta</th>
                                            <th style="min-width: 50px;">Total</th>
                                            <th>Promedio</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        ${item.ratings.map((rating, i) => `
                                            <tr>
                                                <td>
                                                    <p><i class="fa fa-square" style="color: ${colors[i % colors.length]}"></i>${rating.datasource}</p>
                                                </td>
                                                <td>${rating.total_votes}</td>
                                                <td>${rating.average_rating}</td>
                                            </tr>
                                        `).join('')}
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                `;
                container.append(panel);
            });

            initializeCharts(data, colors);
        }
    }
</script>
@endsection
