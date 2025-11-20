@php
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);

    error_reporting(E_ALL);
@endphp
@extends('layouts.user')

@section('content')

<nav id="menu_n" ng-controller="ctrlHome">
    <ul class="nav navbar-nav navbar-right">
        
        <li class="" style="padding:13px 0px 0px 0px; margin-left: 10px;">
        <span id="historical-legend" style="display: none; margin-right: 15px; font-style: italic; color: #555;">Totales históricos</span>    
        <div class="pull-right">
                <button class="btn btn-sm btn-primary" id="buscar-btn" style="margin-left: 10px; margin-top: 3px;">
                    
                    <span class="btn-text">Buscar</span>
                    <span class="btn-loader" style="display: none;"><i class="fa fa-spinner fa-spin"></i></span>
                </button>
                <div class="input-prepend input-group pull-left" style="width: 300px;">
                    <span class="add-on input-group-addon"><i class="glyphicon glyphicon-calendar fa fa-calendar"></i></span>
                    <input type="text" id="reportrange" class="form-control">
                    <input type="hidden" id="start" value="{{ $response_array['request_input']['start_date'] ?? '' }}" name="start">
                    <input type="hidden" id="end" value="{{ $response_array['request_input']['end_date'] ?? '' }}" name="end">
                </div>
            </div>
        </li>
        <li style="padding:13px 20px 0px 0px;">
            <button id="bntHistory" class="btn btn-sm btn-success" style="margin-left: 1px; margin-top: 3px;">
                <span class="btn-text">Histórico</span>
                <span class="btn-loader" style="display: none;"><i class="fa fa-spinner fa-spin"></i></span>
            </button>
        </li>
    </ul>
</nav>

<div class="col-md-9 col-sm-12 col-xs-12">
    <div class="row top_tiles">
        <div class="animated flipInY col-lg-4 col-md-4 col-sm-6 col-xs-12">
            <div class="tile-stats" style="padding: 5px;">
                <h3>Base de datos</h3>
                <div class="icon"><i class="fa fa-database green"></i></div>
                <div class="count" style="line-height: 1;">{{ $leads_count_current_period }}</div>
                <h4>Contactos<br><small>únicos</small></h4>
                <div>
                    <ul class="list-inline widget_tally">
                        <li>
                            <p>
                                <span class="month"><b>Mes anterior</b></span>
                                <span class="count_small">{{ $response_array['top_totals']['base_datos']['lm'] }} Contactos</span>
                            </p>
                            <p>
                                <span id="leads_percentage_month" class="count_small {{ ($response_array['changes']['base_datos']['lm'] ?? 0) > 0 ? 'green' : 'red' }}">
                                    <i class="fa {{ ($response_array['changes']['base_datos']['lm'] ?? 0) > 0 ? 'fa-sort-asc' : 'fa-sort-desc' }}"></i>
                                    {{ abs($response_array['changes']['base_datos']['lm'] ?? 0) }}%
                                </span>
                                <span class="month">Contra mes anterior</span>
                            </p>
                        </li>
                        <li>
                            <p>
                                <span class="month"><b>Año anterior</b></span>
                                <span class="count_small">{{ $response_array['top_totals']['base_datos']['ly'] }} Contactos</span>
                            </p>
                            <p>
                                <span id="leads_percentage_year" class="count_small {{ ($response_array['changes']['base_datos']['ly'] ?? 0) > 0 ? 'green' : 'red' }}">
                                    <i class="fa {{ ($response_array['changes']['base_datos']['ly'] ?? 0) > 0 ? 'fa-sort-asc' : 'fa-sort-desc' }}"></i>
                                    {{ abs($response_array['changes']['base_datos']['ly'] ?? 0) }}%
                                </span>
                                <span class="month">Contra año anterior</span>
                            </p>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="animated flipInY col-lg-4 col-md-4 col-sm-6 col-xs-12">
            <div class="tile-stats" style="padding: 5px;">
                <h3>Encuestas</h3>
                <div class="icon"><i class="fa fa-tablet green"></i></div>
                <div class="count" style="line-height: 1;">{{ $survey_responses_count_current_period }}</div>
                <h4>Respuestas <br><small>de {{ $response_array['top_totals']['encuestas']['unicos'] }} Contactos</small></h4>
                <div>
                    <ul class="list-inline widget_tally">
                        <li>
                            <p>
                                <span class="month"><b>Mes anterior</b></span>
                                <span class="count_small">{{ $response_array['top_totals']['encuestas']['lm'] }} Respuestas</span>
                            </p>
                            <p>
                                <span id="survey_percentage_month" class="count_small {{ ($response_array['changes']['encuestas']['lm'] ?? 0) > 0 ? 'green' : 'red' }}">
                                    <i class="fa {{ ($response_array['changes']['encuestas']['lm'] ?? 0) > 0 ? 'fa-sort-asc' : 'fa-sort-desc' }}"></i>
                                    {{ abs($response_array['changes']['encuestas']['lm'] ?? 0) }}%
                                </span>
                                <span class="month">Contra mes anterior</span>
                            </p>
                        </li>
                        <li>
                            <p>
                                <span class="month"><b>Año anterior</b></span>
                                <span class="count_small">{{ $response_array['top_totals']['encuestas']['ly'] }} Respuestas</span>
                            </p>
                            <p>
                                <span id="survey_percentage_year" class="count_small {{ ($response_array['changes']['encuestas']['ly'] ?? 0) > 0 ? 'green' : 'red' }}">
                                    <i class="fa {{ ($response_array['changes']['encuestas']['ly'] ?? 0) > 0 ? 'fa-sort-asc' : 'fa-sort-desc' }}"></i>
                                    {{ abs($response_array['changes']['encuestas']['ly'] ?? 0) }}%
                                </span>
                                <span class="month">Contra año anterior</span>
                            </p>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="animated flipInY col-lg-4 col-md-4 col-sm-6 col-xs-12">
            <div class="tile-stats" style="padding: 5px;">
                <h3>Wi-Fi</h3>
                <div class="icon"><i class="fa fa-wifi green"></i></div>
                <div class="count" style="line-height: 1;">{{ $wifi_responses_count_current_period }}</div>
                <h4>Conexiones <br><small>de {{ $response_array['top_totals']['wifi']['unicos'] }} Contactos</small></h4>
                <div>
                    <ul class="list-inline widget_tally">
                        <li>
                            <p>
                                <span class="month"><b>Mes anterior</b></span>
                                <span class="count_small">{{ $response_array['top_totals']['wifi']['lm'] }} Conexiones</span>
                            </p>
                            <p>
                                <span id="wifi_percentage_month" class="count_small {{ ($response_array['changes']['wifi']['lm'] ?? 0) > 0 ? 'green' : 'red' }}">
                                    <i class="fa {{ ($response_array['changes']['wifi']['lm'] ?? 0) > 0 ? 'fa-sort-asc' : 'fa-sort-desc' }}"></i>
                                    {{ abs($response_array['changes']['wifi']['lm'] ?? 0) }}%
                                </span>
                                <span class="month">Contra mes anterior</span>
                            </p>
                        </li>
                        <li>
                            <p>
                                <span class="month"><b>Año anterior</b></span>
                                <span class="count_small">{{ $response_array['top_totals']['wifi']['ly'] }} Conexiones</span>
                            </p>
                            <p>
                                <span id="wifi_percentage_year" class="count_small {{ ($response_array['changes']['wifi']['ly'] ?? 0) > 0 ? 'green' : 'red' }}">
                                    <i class="fa {{ ($response_array['changes']['wifi']['ly'] ?? 0) > 0 ? 'fa-sort-asc' : 'fa-sort-desc' }}"></i>
                                    {{ abs($response_array['changes']['wifi']['ly'] ?? 0) }}%
                                </span>
                                <span class="month">Contra año anterior</span>
                            </p>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-xs-12">
            <div class="x_panel">
                <div class="x_title">
                    <h2>Respuestas y conexiones:</h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <div id="noDataMessage" class="alert alert-warning text-center" role="alert" style="display: none;">No existen datos para mostrar</div>
                    <div class="">
                        <div class="demo-container" style="height:280px">
                            <canvas id="chart-responses-connections" class="demo-placeholder"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6 col-sm-12 col-xs-12">
            <div class="x_panel">
                <div class="x_title">
                     <h2>Impresiones <small class="pull-right" style="color: black !important; font-weight: normal;"><span id="total-impressions-span">{{ $response_array['total_impressions_count'] ?? 0 }}</span></small></h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <div id="noDataMessageImpressions" class="alert alert-warning text-center" role="alert" style="display: none; margin-top: 20px;">No existen datos de impresiones para mostrar</div>
                    <div id="impressionsChartContainer" style="display: flex; justify-content: space-between; align-items: flex-start; min-height: 180px;">
                        <div style="width: 140px; margin: 0px auto; flex-shrink: 0; text-align: center;">
                            <p class="doughnut-chart-title">Gráfico</p>
                            <canvas id="chart-impressions" width="140" height="140"></canvas>
                        </div>
                        <div style="flex-grow: 1; padding-left:15px; min-width: 120px;">
                            <table class="tile_info" id="impressions-legend-table">
                                <thead>
                                    <tr>
                                        <th style="text-align: left;">Medio</th>
                                        <th style="text-align: left;">%</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-sm-12 col-xs-12">
            <div class="x_panel">
                <div class="x_title">
                    <h2>Interacciones <small class="pull-right" style="font-weight: normal;"><span id="total-interactions-span">{{ $response_array['total_interactions_count'] ?? 0 }}</span></small></h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <div id="noDataMessageInteractions" class="alert alert-warning text-center" role="alert" style="display: none; margin-top: 20px;">No existen datos de interacciones para mostrar</div>
                     <div id="interactionsChartContainer" style="display: flex; justify-content: space-between; align-items: flex-start; min-height: 180px;">
                        <div style="width: 140px; margin: 0px auto; flex-shrink: 0; text-align: center;">
                            <p class="doughnut-chart-title">Gráfico</p>
                            <canvas id="chart-interactions" width="140" height="140"></canvas>
                        </div>
                        <div style="flex-grow: 1; padding-left:15px; min-width: 120px;">
                            <table class="tile_info" id="interactions-legend-table">
                                <thead>
                                    <tr>
                                        <th style="text-align: left;">Medio</th>
                                        <th style="text-align: left;">%</th>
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
    <div class="row">
        <div class="col-md-6 col-sm-6 col-xs-12">
            <div class="x_panel">
                <div class="x_title">
                    <h2>Horarios de captación</h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                       <div id="noDataMessageHorarios" class="alert alert-warning text-center" role="alert" style="display: none; margin-top: 20px;">No existen datos para mostrar en este periodo.</div>
                    <div id="horariosChartContainer" style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <div style="width: 140px; margin: 0px auto; flex-shrink: 0; text-align: center;">
                             <p class="doughnut-chart-title">Gráfico</p>
                            <canvas id="chart-horarios-captacion" width="140" height="140"></canvas>
                        </div>
                        <div style="flex-grow: 1; padding-left:10px; min-width: 100px;">
                            <table class="tile_info" id="horarios-captacion-legend-table">
                                <thead>
                                    <tr>
                                        <th style="text-align: left;">Horario</th>
                                        <th style="text-align: left;">%</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-sm-6 col-xs-12">
            <div class="x_panel">
                <div class="x_title">
                    <h2>Captación por días de la semana</h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <div id="noDataMessageSemana" class="alert alert-warning text-center" role="alert" style="display: none; margin-top: 20px;">No existen datos para mostrar en este periodo.</div>
                    <div class="demo-container" style="height:220px">
                        <canvas id="chart-captacion-semana"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="col-md-3 col-sm-12 col-xs-12">
    <div class="row top_tiles">
        <div class="animated flipInY col-xs-12">
            <div class="tile-stats" style="padding: 5px;">
                <h3>Base inicial</h3>
                <div class="icon"><i class="fa fa-database green"></i></div>
                <div class="count" style="line-height: 1;">{{ $response_array['top_totals']['base_inicial'] }}</div>
                <h4>Contactos <br><small> &nbsp;</small></h4>
            </div>
        </div>
    </div>

    <div class="row top_tiles">
        <div class="animated flipInY col-xs-12">
            <div class="tile-stats" style="padding: 5px;">
                <h3 id="new-contacts-title">Contactos nuevos</h3>
                <div class="icon"><i class="fa fa-database green"></i></div>
                <div class="count" style="line-height: 1;" id="new-contacts-count">{{ $response_array['newContacts']['total'] }}</div>
                <h4 id="new-contacts-subtitle">Todos los contactos<br><small> &nbsp;</small></h4>
                <div id="new-contacts-detail-button-wrapper" style="text-align: right">
                    <button class="btn btn-success btn-sm" data-toggle="modal" data-target="#modal-new-contacts">Detalle</button>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xs-12">
            <div class="x_panel">
                <div class="x_title">
                    <h2>Top de usuarios frecuentes <br> <small>Personas con </small></h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <table class="countries_list">
                        <tbody>
                            @if(isset($response_array['frecuency']) && count($response_array['frecuency']) > 0)
                                @foreach($response_array['frecuency'] as $lead_freq)
                                    <tr>
                                        @if ($lead_freq->visits_in_period <= 10)
                                            <td>{{ $lead_freq->visits_in_period }} visitas</td>
                                        @else
                                            <td>Más de 10 visitas</td>
                                        @endif
                                        <td class="fs15 fw700 text-right">
                                            <button type="button"
                                                class="btn btn-xs btn-success btn_frecuency_detail btnDetail"
                                                data-data="{{ $lead_freq->visits_in_period }}"
                                                data-toggle="modal"
                                                data-target="#modal_detail"
                                                data-details="{{ json_encode($response_array['frecuency_details_for_modal']) }}"
                                                style="margin: auto;">
                                            {{ $lead_freq->contacts }}
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr><td colspan="2">No hay datos de frecuencia.</td></tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
<div class="modal fade" id="modal_detail" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                    <h4 class="modal-title" id="myModalLabel2_freq_detail">Detalle de frecuencia</h4>
                </div>
                <div class="modal-body">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Email</th>
                                <th>Última visita</th>
                            </tr>
                        </thead>
                        <tbody class="" id="detail_td">

                        </tbody>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
<div class="modal fade bs-example-modal-sm" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                    <h4 class="modal-title" id="myModalLabel2_glossary_detail">Glosario</h4>
                </div>
                <div class="modal-body">
                    <p><b>Alcance:</b> Número total de usuarios únicos que ven una publicación relacionada con la marca</p>
                    <p><b>Impresiones:</b> Número total de veces que es vista una publicación relacionada con la marca</p>
                    <p><b>Interacciones:</b> Número total de acciones que las personas realizan en relación con la marca</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
<div class="modal fade" id="modal-new-contacts" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                    <h4 class="modal-title" id="myModalLabel2_newcontacts_detail">Contactos nuevos</h4>
                </div>
                <div class="modal-body">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Email</th>
                                <th>Primera visita</th>
                                <th>Última visita</th>
                            </tr>
                        </thead>
                        <tbody>
                                 @if(isset($response_array['newContacts']['contacts']) && count($response_array['newContacts']['contacts']) > 0)
                                    @foreach ($response_array['newContacts']['contacts'] as $contact_new)
                                    <tr>
                                        <td>{{ $contact_new['name'] }}</td>
                                        <td>{{ $contact_new['_id'] }}</td>
                                        <td>{{ \Carbon\Carbon::parse($contact_new['created'])->format('d/m/Y H:i') }}</td>
                                        <td>{{ \Carbon\Carbon::parse($contact_new['update'])->format('d/m/Y H:i') }}</td>
                                    </tr>
                                    @endforeach
                                @else
                                    <tr><td colspan="4">No hay contactos nuevos en este periodo.</td></tr>
                                @endif
                        </tbody>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    window.chartInstance = undefined;
    window.horariosChartInstance = undefined;
    window.semanaChartInstance = undefined;
    window.interactionsChartInstance = undefined;
    window.impressionsChartInstance = undefined;

    const specificChartColors = {
        'wi-fi': '#8e44ad',
        'emails': '#3498db',
        'encuestas': '#95a5a6'
    };
    const defaultDoughnutColor = '#bdc3c7';

    const dayLabelsGlobal = [
        "Domingo", "Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado"
    ];

    var reportRangeElement = $('#reportrange');
    var originalDateRangePickerConfig = {};

    $(document).ready(function() {
        var initialStartDate = $('#start').val() ? moment($('#start').val()) : moment().startOf('month');
        var initialEndDate = $('#end').val() ? moment($('#end').val()) : moment();

        originalDateRangePickerConfig = {
            showDropdowns: true,
            "autoApply": false,
            "opens": "left",
            startDate: initialStartDate,
            endDate: initialEndDate,
            "ranges": typeof ranges !== 'undefined' ? ranges : {},
            "alwaysShowCalendars": true,
            "locale": typeof locale !== 'undefined' ? locale : {}
        };

        reportRangeElement.daterangepicker(originalDateRangePickerConfig, function(start, end, label) {
            $('#start').val(start.format('YYYY-MM-DD'));
            $('#end').val(end.format('YYYY-MM-DD'));
        });

        if (!$('#start').val()) {
            $('#start').val(initialStartDate.format('YYYY-MM-DD'));
        }
        if (!$('#end').val()) {
            $('#end').val(initialEndDate.format('YYYY-MM-DD'));
        }

        $('#bntHistory').on('click', function() {
            var $button = $(this);
    
            $button.prop('disabled', true);
            $button.find('.btn-text').hide();
            $button.find('.btn-loader').show();
            updateSidebarLinks(null, null);

            $.ajax({
                url: "{{ url('/dashboard/') }}",
                type: 'GET',
                data: { historical: true },
                success: function(response) {
                    var data = response.data || response;
                    updateDashboardUI(data);

                    $('.widget_tally li p:contains("Mes anterior")').closest('li').hide();
                    $('.widget_tally li p:contains("Año anterior")').closest('li').hide();
                    
                    $('#historical-legend').show();
                    $('#menu_n').hide();
                    var menu_header = $('.nav_menu .nav_m');
                    menu_header.append(`
                        <ul class="nav navbar-nav navbar-right">
                            <li style="padding:13px 20px 0px 0px;">
                                <button id="bntHistory" class="btn btn-sm btn-success" style="margin-left: 1px; margin-top: 3px;"  onclick="location.reload()">
                                    Por rango de fechas
                                </button>
                            </li>
                            <li style="padding:18px 15px 12px; font-size: 16px;"> Totales Historicos </li>
                        </ul>`
                    );
                    reportRangeElement.prop('disabled', false);
                    $('#buscar-btn').prop('disabled', false);

                    if (reportRangeElement.data('daterangepicker')) {
                        let currentPicker = reportRangeElement.data('daterangepicker');
                        let displayFormat = 'DD/MM/YYYY';
                        if(currentPicker.locale && currentPicker.locale.format){
                            displayFormat = currentPicker.locale.format.toUpperCase();
                        }
                        reportRangeElement.val(currentPicker.startDate.format(displayFormat) + ' - ' + currentPicker.endDate.format(displayFormat));
                    }

                },
                error: function(xhr, status, error) {
                    console.error('Error en la solicitud AJAX para histórico:', error, xhr.responseText);
                },
                complete: function() {
                    $button.prop('disabled', false);
                    $button.find('.btn-loader').hide();
                    $button.find('.btn-text').show();
                }
            });
        });

        $('#buscar-btn').on('click', function() {
            var $button = $(this);

            $button.prop('disabled', true);
            $button.find('.btn-text').hide();
            $button.find('.btn-loader').show();

            if (!reportRangeElement.data('daterangepicker')) {
                 let currentStartDate = $('#start').val() || moment().startOf('month');
                 let currentEndDate = $('#end').val() || moment();
                 let configToUse = {...originalDateRangePickerConfig};
                 configToUse.startDate = moment(currentStartDate);
                 configToUse.endDate = moment(currentEndDate);
                 reportRangeElement.daterangepicker(configToUse, function(start, end, label) {
                    $('#start').val(start.format('YYYY-MM-DD'));
                    $('#end').val(end.format('YYYY-MM-DD'));
                });
            }

            var picker = reportRangeElement.data('daterangepicker');
            var startDate = picker.startDate.format('YYYY-MM-DD');
            var endDate = picker.endDate.format('YYYY-MM-DD');
            
            $('#start').val(startDate);
            $('#end').val(endDate);
         
            updateSidebarLinks(startDate, endDate);

            $.ajax({
                url: "{{ url('/dashboard/') }}",
                type: 'GET',
                data: { start_date: startDate, end_date: endDate },
                success: function(response) {
                    var data = response.data || response;
                    updateDashboardUI(data);
                    $('.widget_tally li p:contains("Mes anterior")').closest('li').show();
                    $('.widget_tally li p:contains("Año anterior")').closest('li').show();
                    
                    $('#historical-legend').hide();
                    reportRangeElement.prop('disabled', false);
                    $('#buscar-btn').prop('disabled', false);

                    let displayFormat = 'DD/MM/YYYY';
                    if (picker.locale && picker.locale.format) {
                        displayFormat = picker.locale.format.toUpperCase();
                    }
                    reportRangeElement.val(picker.startDate.format(displayFormat) + ' - ' + picker.endDate.format(displayFormat));
                },
                error: function(xhr, status, error) {
                    console.error('Error en la solicitud AJAX:', error, xhr.responseText);
                },
                complete: function() {
                    $button.prop('disabled', false);
                    $button.find('.btn-loader').hide();
                    $button.find('.btn-text').show();
                }
            });
        });

        @if($response_array['is_historical'] ?? false)
            $('.widget_tally li p:contains("Mes anterior")').closest('li').hide();
            $('.widget_tally li p:contains("Año anterior")').closest('li').hide();
            $('#historical-legend').show();
        @else
             $('.widget_tally li p:contains("Mes anterior")').closest('li').show();
             $('.widget_tally li p:contains("Año anterior")').closest('li').show();
             $('#historical-legend').hide();
        @endif
    });

    function updateDashboardUI(data) {
        if (!data.is_historical && reportRangeElement.data('daterangepicker')) {
             reportRangeElement.val(data.title_periodo);
             let picker = reportRangeElement.data('daterangepicker');
             if (picker) {
                let backendStartDate = moment(data.request_input.start_date || picker.startDate);
                let backendEndDate = moment(data.request_input.end_date || picker.endDate);
                picker.setStartDate(backendStartDate);
                picker.setEndDate(backendEndDate);
                $('#start').val(backendStartDate.format('YYYY-MM-DD'));
                $('#end').val(backendEndDate.format('YYYY-MM-DD'));
             }
        }
        
        if (data.top_totals) {
            if (data.top_totals.base_datos) {
                $('.tile-stats:contains("Base de datos") .count').text(data.top_totals.base_datos.now || 0);
                if (!data.is_historical) {
                    $('.tile-stats:contains("Base de datos") .widget_tally li:nth-child(1) .count_small:first').text((data.top_totals.base_datos.lm || 0) + ' Contactos');
                    $('.tile-stats:contains("Base de datos") .widget_tally li:nth-child(2) .count_small:first').text((data.top_totals.base_datos.ly || 0) + ' Contactos');
                }
            }
            if (data.top_totals.encuestas) {
                $('.tile-stats:contains("Encuestas") .count').text(data.top_totals.encuestas.now || 0);
                $('.tile-stats:contains("Encuestas") h4 small').text('de ' + (data.top_totals.encuestas.unicos || 0) + ' Contactos');
                if (!data.is_historical) {
                    $('.tile-stats:contains("Encuestas") .widget_tally li:nth-child(1) .count_small:first').text((data.top_totals.encuestas.lm || 0) + ' Respuestas');
                    $('.tile-stats:contains("Encuestas") .widget_tally li:nth-child(2) .count_small:first').text((data.top_totals.encuestas.ly || 0) + ' Respuestas');
                }
            }
            if (data.top_totals.wifi) {
                $('.tile-stats:contains("Wi-Fi") .count').text(data.top_totals.wifi.now || 0);
                $('.tile-stats:contains("Wi-Fi") h4 small').text('de ' + (data.top_totals.wifi.unicos || 0) + ' Contactos');
                if (!data.is_historical) {
                    $('.tile-stats:contains("Wi-Fi") .widget_tally li:nth-child(1) .count_small:first').text((data.top_totals.wifi.lm || 0) + ' Conexiones');
                    $('.tile-stats:contains("Wi-Fi") .widget_tally li:nth-child(2) .count_small:first').text((data.top_totals.wifi.ly || 0) + ' Conexiones');
                }
            }
        }

        if (data.changes) {
            updatePercentageText($('#leads_percentage_month'), data.changes.base_datos.lm, data.is_historical);
            updatePercentageText($('#leads_percentage_year'), data.changes.base_datos.ly, data.is_historical);
            updatePercentageText($('#survey_percentage_month'), data.changes.encuestas.lm, data.is_historical);
            updatePercentageText($('#survey_percentage_year'), data.changes.encuestas.ly, data.is_historical);
            updatePercentageText($('#wifi_percentage_month'), data.changes.wifi.lm, data.is_historical);
            updatePercentageText($('#wifi_percentage_year'), data.changes.wifi.ly, data.is_historical);
        }

        if (data.graphic && data.type_graphic && data.tickOptions) {
            updateChart(data.graphic, data.type_graphic, data.tickOptions);
        } else {
            updateChart([], 'day', 'DD/MM/YYYY');
        }

        initDoughnutChart(
            'chart-impressions', 'impressionsChartInstance', 'impressionsChartContainer',
            'noDataMessageImpressions', 'impressions-legend-table',
            data.impressions_chart_labels || [], data.impressions_chart_values || [],
            'Impresiones', data.total_impressions_count || 0
        );
        initDoughnutChart(
            'chart-interactions', 'interactionsChartInstance', 'interactionsChartContainer',
            'noDataMessageInteractions', 'interactions-legend-table',
            data.interactions_chart_labels || [], data.interactions_chart_values || [],
            'Interacciones', data.total_interactions_count || 0
        );

        initHorariosCaptacionChart(data.hours_chart_data || { data: [], total: 0 });
        initCaptacionSemanaChart(data.week_chart_data || {});

        // Contactos nuevos / Base de datos
        if (data.is_historical) {
            $('#new-contacts-title').text('Base de datos');
            $('#new-contacts-subtitle').html('Contactos<br><small>&nbsp;</small>');
            $('#new-contacts-detail-button-wrapper').hide();
        } else {
            $('#new-contacts-title').text('Contactos nuevos');
            $('#new-contacts-subtitle').html('Todos los contactos<br><small>&nbsp;</small>');
            $('#new-contacts-detail-button-wrapper').show();
        }
        
        if (data.newContacts) {
            $('#new-contacts-count').text(data.newContacts.total || 0);
            updateNewContactsModal(data.newContacts);
        }
        
        if (data.frecuency && data.frecuency_details_for_modal) updateFrequencyTable(data.frecuency, data.frecuency_details_for_modal);

        if (!data.is_historical && data.request_input && data.request_input.start_date && data.request_input.end_date) {
            $('#start').val(data.request_input.start_date);
            $('#end').val(data.request_input.end_date);
            updateSidebarLinks(data.request_input.start_date, data.request_input.end_date);
        } else if (data.is_historical) {
            updateSidebarLinks(null, null);
        }
    }

    function updatePercentageText(element, value, isHistoricalMode = false) {
        element.find('i').remove();
        element.contents().filter(function() {
            return this.nodeType === 3 && (this.nodeValue.includes('%') || $.trim(this.nodeValue).toUpperCase() === 'N/A' || $.trim(this.nodeValue) === '');
        }).remove();

        if (isHistoricalMode) {
            element.removeClass('green red');
            return;
        }

        value = parseFloat(value) || 0;
        element.removeClass('green red').addClass(value >= 0 ? 'green' : 'red');
        let iconClass = value >= 0 ? 'fa-sort-asc' : 'fa-sort-desc';
        element.prepend(`<i class="fa ${iconClass}"></i>`);
        element.append(` ${Math.abs(value.toFixed(0))}%`);
    }

    function fixEncoding(str) {
        try {
            return decodeURIComponent(escape(str));
        } catch (e) {
            return str;
        }
    }

    $(document).on('click', '.btnDetail', function() {
        const contactVisits = $(this).data('data');
        const allDetails = $(this).data('details');
        const $list = $('#detail_td').empty();

        if (allDetails && Array.isArray(allDetails)) {
            allDetails.forEach(detail => {
                if (detail.visits == contactVisits) {
                    $list.append(`
                        <tr>
                            <td class="">${fixEncoding(detail.name || '')}</td>
                            <td class="">${detail.email}</td>
                            <td class="">${moment(detail.last_visit).format('DD/MM/YYYY HH:mm')}</td>
                        </tr>
                    `);
                }
            });
        }
    });

    document.addEventListener('DOMContentLoaded', function() {
        var initialDataMainChart = {
            chartData: @json($response_array['graphic'] ?? []),
            typeGraphic: @json($response_array['type_graphic'] ?? 'day'),
            tickOptions: @json($response_array['tickOptions'] ?? 'DD/MM/YYYY')
        };
        updateChart(initialDataMainChart.chartData, initialDataMainChart.typeGraphic, initialDataMainChart.tickOptions);

        initDoughnutChart(
            'chart-impressions',
            'impressionsChartInstance',
            'impressionsChartContainer',
            'noDataMessageImpressions',
            'impressions-legend-table',
            @json($response_array['impressions_chart_labels'] ?? []),
            @json($response_array['impressions_chart_values'] ?? []),
            'Impresiones',
            @json($response_array['total_impressions_count'] ?? 0)
        );

        initDoughnutChart(
            'chart-interactions',
            'interactionsChartInstance',
            'interactionsChartContainer',
            'noDataMessageInteractions',
            'interactions-legend-table',
            @json($response_array['interactions_chart_labels'] ?? []),
            @json($response_array['interactions_chart_values'] ?? []),
            'Interacciones',
            @json($response_array['total_interactions_count'] ?? 0)
        );

        var initialHorariosData = @json($response_array['hours_chart_data'] ?? ['data' => [], 'total' => 0]);
        var initialSemanaData = @json($response_array['week_chart_data'] ?? array_fill(1, 7, 0));

        initHorariosCaptacionChart(initialHorariosData);
        initCaptacionSemanaChart(initialSemanaData);
    });

    function updateChart(chartData, typeGraphic, tickOptionsFormat) {
        var ctx = document.getElementById('chart-responses-connections').getContext('2d');
        
        // Destruye la instancia anterior si existe
        if (typeof window.chartInstance !== 'undefined') {
            window.chartInstance.destroy();
        }
        // Sin datos
        if (!chartData || chartData.length === 0) {
            $('#chart-responses-connections').hide();
            $('#noDataMessage').show();
            return;
        }
        $('#chart-responses-connections').show();
        $('#noDataMessage').hide();

        const labelsForChart = chartData.map(e => moment(e.date).valueOf());
        const dataForChart = chartData.map(e => e.count);
        var chartConfig = {
            type: 'line',
            data: {
                labels: labelsForChart,
                datasets: [{
                    label: 'Registros',
                    data: dataForChart,
                    backgroundColor: 'rgba(150, 202, 89, 0.3)',
                    borderColor: 'rgba(150, 202, 89, 0.8)',
                    borderWidth: 2,
                    fill: true,
                    pointBackgroundColor: 'rgba(150, 202, 89, 1)',
                    pointBorderColor: 'rgba(150, 202, 89, 1)',
                    pointRadius: 3,
                    pointHoverRadius: 5,
                }]
            },
            options: {
                legend: { display: false },
                title: { display: false },
                tooltip: {
                    enabled: true,
                    mode: 'index',
                    intersect: false,
                    callbacks: {
                        label: function(tooltipItem, data) {
                            var label = data.datasets[tooltipItem.datasetIndex].label || '';
                            if (label) { label += ': '; }
                            label += tooltipItem.yLabel;
                            return label;
                        },
                        title: function(tooltipItems, data) {
                            if (tooltipItems.length > 0) {
                                const timestamp = data.labels[tooltipItems[0].index];
                                return moment(timestamp).format(tickOptionsFormat || 'DD/MM/YYYY');
                            }
                            return '';
                        }
                    }
                },
                scales: {
                    xAxes: [{
                        type: 'time',
                        time: {
                            unit: typeGraphic,
                            tooltipFormat: tickOptionsFormat,
                            displayFormats: {
                                day: 'DD/MM',
                                month: 'MM/YY',
                                year: 'YYYY'
                            }
                        },
                        gridLines: { display: true, color: '#B4B4B4' },
                        ticks: {
                            autoSkip: true,
                            maxTicksLimit: (typeGraphic === 'day' && chartData.length > 15) ? 10 : 20
                        }
                    }],
                    yAxes: [{
                        ticks: { beginAtZero: true, min: 0, precision: 0 },
                        gridLines: { display: true, color: '#B4B4B4' },
                    }]
                },
                hover: { mode: 'nearest', intersect: true },
                elements: { line: { tension: 0 } },
                responsive: true,
                maintainAspectRatio: false
            }
        };

        // CENTRAR ÚNICO PUNTO
        if (chartData.length === 1) {
            const singleMoment = moment(chartData[0].date);
            let min, max;
            if (typeGraphic === 'day') {
                min = singleMoment.clone().subtract(12, 'hours').valueOf();
                max = singleMoment.clone().add(12, 'hours').valueOf();
            } else if (typeGraphic === 'month') {
                min = singleMoment.clone().startOf('month').subtract(15, 'days').valueOf();
                max = singleMoment.clone().endOf('month').add(15, 'days').valueOf();
            } else if (typeGraphic === 'year') {
                min = singleMoment.clone().startOf('year').subtract(6, 'months').valueOf();
                max = singleMoment.clone().endOf('year').add(6, 'months').valueOf();
            }

            chartConfig.options.scales.xAxes[0].time.min = min;
            chartConfig.options.scales.xAxes[0].time.max = max;
            chartConfig.data.datasets[0].pointRadius = 5;
            chartConfig.data.datasets[0].pointHoverRadius = 7;
        } else {

            // Múltiples puntos, eliminar min y max si existen
            delete chartConfig.options.scales.xAxes[0].time.min;
            delete chartConfig.options.scales.xAxes[0].time.max;
            chartConfig.data.datasets[0].pointRadius = 3;
            chartConfig.data.datasets[0].pointHoverRadius = 5;
        }

        // Crear gráfico
        window.chartInstance = new Chart(ctx, chartConfig);
    }

    function initDoughnutChart(canvasId, instanceVarName, containerId, noDataMsgId, legendTableId, labels, values, chartTitlePrefix, totalCount) {
        const containerEl = document.getElementById(containerId);
        const canvasEl = document.getElementById(canvasId);
        const legendTableTbodyEl = $(`#${legendTableId} tbody`);
        const noDataMsgEl = document.getElementById(noDataMsgId);

        if (chartTitlePrefix === 'Interacciones') {
            $('#total-interactions-span').text(totalCount);
        } else if (chartTitlePrefix === 'Impresiones') {
            $('#total-impressions-span').text(totalCount);
        }

        if (typeof window[instanceVarName] !== 'undefined') {
            window[instanceVarName].destroy();
        }
        legendTableTbodyEl.empty();

        const validData = labels && labels.length > 0 && values && values.length > 0 && values.some(v => v > 0);

        if (!validData) {
            $(containerEl).hide();
            $(noDataMsgEl).show();
            return;
        }
        $(containerEl).show();
        $(noDataMsgEl).hide();

        const chartTotalSum = values.reduce((acc, val) => acc + val, 0);
        const backgroundColors = labels.map(label => specificChartColors[label.toLowerCase()] || defaultDoughnutColor);
        const hoverBackgroundColors = backgroundColors;

        labels.forEach((label, index) => {
            const row = $('<tr>');
            const percentage = chartTotalSum > 0 ? Math.round((values[index] / chartTotalSum) * 100) : 0;
            row.append(`<td><p><i class="fa fa-square" style="color:${backgroundColors[index]}; margin-right: 5px;"></i> ${label.charAt(0).toUpperCase() + label.slice(1)}</p></td>`);
            row.append(`<td class="text-right"><p>${percentage}%</p></td>`);
            legendTableTbodyEl.append(row);
        });

        window[instanceVarName] = new Chart(canvasEl.getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: labels.map(label => label.charAt(0).toUpperCase() + label.slice(1)),
                datasets: [{
                    data: values,
                    backgroundColor: backgroundColors,
                    hoverBackgroundColor: hoverBackgroundColors,
                    borderWidth: 2
                }]
            },
            options: {
                legend: { display: false },
                responsive: true,
                maintainAspectRatio: false,
                cutoutPercentage: 50,
                animation: { animateScale: true, animateRotate: true },
                tooltip: {
                    enabled: true,
                    callbacks: {
                        label: function(tooltipItem, data) {
                            var dataset = data.datasets[tooltipItem.datasetIndex];
                            var currentValue = dataset.data[tooltipItem.index];
                            var chartTotalSumForTooltip = dataset.data.reduce(function(acc, val) { return acc + val; }, 0);
                            var percentage = chartTotalSumForTooltip > 0 ? Math.round((currentValue / chartTotalSumForTooltip) * 100) : 0;
                            return `${data.labels[tooltipItem.index]}: ${currentValue} (${percentage}%)`;
                        }
                    }
                }
            }
        });
    }


    function initHorariosCaptacionChart(chartRawData) {
        const containerEl = document.getElementById('horariosChartContainer');
        const canvasEl = document.getElementById('chart-horarios-captacion');
        const legendTableTbodyEl = $('#horarios-captacion-legend-table tbody');
        const noDataMsgEl = document.getElementById('noDataMessageHorarios');

        if (typeof window.horariosChartInstance !== 'undefined') {
            window.horariosChartInstance.destroy();
        }
        legendTableTbodyEl.empty();

        if (!chartRawData || !chartRawData.data || chartRawData.data.length === 0 || chartRawData.total === 0) {
            $(containerEl).hide();
            $(noDataMsgEl).show();
            return;
        }
        $(containerEl).show();
        $(noDataMsgEl).hide();

        const labels = chartRawData.data.map(d => d.label);
        const dataValues = chartRawData.data.map(d => d.total);
        const backgroundColors = chartRawData.data.map(d => d.color);
        const hoverBackgroundColors = chartRawData.data.map(d => d.hover);

        chartRawData.data.forEach(item => {
            const row = $('<tr>');
            row.append(`<td><p><i class="fa fa-square" style="color:${item.color}; margin-right: 5px;"></i> ${item.label}</p></td>`);
            row.append(`<td class="text-right"><p>${item.percent}%</p></td>`);
            legendTableTbodyEl.append(row);
        });

        window.horariosChartInstance = new Chart(canvasEl.getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: labels,
                datasets: [{
                    data: dataValues,
                    backgroundColor: backgroundColors,
                    hoverBackgroundColor: hoverBackgroundColors,
                    borderWidth: 2
                }]
            },
            options: {
                legend: { display: false },
                responsive: true,
                maintainAspectRatio: false,
                cutoutPercentage: 50,
                animation: { animateScale: true, animateRotate: true },
                tooltip: {
                    enabled: true,
                    callbacks: {
                        label: function(tooltipItem, data) {
                            var dataset = data.datasets[tooltipItem.datasetIndex];
                            var totalInDataset = dataset.data.reduce(function(previousValue, currentValue) { return previousValue + currentValue; });
                            var currentValue = dataset.data[tooltipItem.index];
                            var percentage = totalInDataset > 0 ? Math.round((currentValue/totalInDataset) * 100) : 0;
                            return data.labels[tooltipItem.index] + ': ' + currentValue + ' (' + percentage + '%)';
                        }
                    }
                }
            }
        });
    }

    function initCaptacionSemanaChart(weekData) {
        const canvasEl = document.getElementById('chart-captacion-semana');
        const noDataMsgEl = document.getElementById('noDataMessageSemana');
        const canvasContainerEl = $(canvasEl).parent();

        if (typeof window.semanaChartInstance !== 'undefined') {
            window.semanaChartInstance.destroy();
        }

        let hasData = false;
        const dataPoints = [];
        if (weekData && typeof weekData === 'object' && Object.keys(weekData).length > 0) {
                    for (let i = 1; i <= 7; i++) {
                        const count = weekData[i] || 0;
                        dataPoints.push(count);
                        if (count > 0) hasData = true;
                    }
        }

        if (!hasData) {
            canvasContainerEl.hide();
            $(noDataMsgEl).show();
            return;
        }
        canvasContainerEl.show();
        $(noDataMsgEl).hide();

        window.semanaChartInstance = new Chart(canvasEl.getContext('2d'), {
            type: 'line',
            data: {
                labels: dayLabelsGlobal,
                datasets: [{
                    data: dataPoints,
                    backgroundColor: "rgba(38, 185, 154, 0.31)",
                    borderColor: "rgba(38, 185, 154, 0.7)",
                    pointBorderColor: "rgba(38, 185, 154, 0.7)",
                    pointBackgroundColor: "rgba(38, 185, 154, 0.7)",
                    pointHoverBackgroundColor: "#fff",
                    pointHoverBorderColor: "rgba(220,220,220,1)",
                    pointBorderWidth: 1,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    fill: true,
                    lineTension: 0.4
                }]
            },
            options: {
                legend: { display: false },
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    yAxes: [{ ticks: { beginAtZero: true, min: 0, precision: 0 } }],
                    xAxes: [{ gridLines: { display: true, color: '#efefef' } }]
                },
                tooltip: {
                    enabled: true,
                    mode: 'index',
                    intersect: false,
                    callbacks: {
                        label: function(tooltipItem, data) {
                            let label = data.labels[tooltipItem.index] || '';
                            let value = tooltipItem.yLabel || 0;
                            if (label) {
                                label += ': ';
                            }
                            return label + value;
                        }
                    }
                },
                hover: {
                    mode: 'nearest',
                    intersect: true
                }
            }
        });
    }

    function updateFrequencyTable(newLeadsFrequency, frequencyDetails) {
        let tbody = document.querySelector('.countries_list tbody');
        tbody.innerHTML = '';
        if (newLeadsFrequency && Array.isArray(newLeadsFrequency) && newLeadsFrequency.length > 0) {
            newLeadsFrequency.forEach(lead => {
            tbody.innerHTML += `
                <tr>
                    ${lead.visits_in_period <= 10 ?
                        `<td>${lead.visits_in_period} visitas</td>` :
                        `<td>Más de 10 visitas</td>`}
                    <td class="fs15 fw700 text-right">
                        <button type="button"
                            class="btn btn-xs btn-success btn_frecuency_detail btnDetail"
                            data-data="${lead.visits_in_period}"
                            data-toggle="modal"
                            data-target="#modal_detail"
                            data-details='${JSON.stringify(frequencyDetails)}'
                            style="margin: auto;">
                            ${lead.contacts}
                        </button>
                    </td>
                </tr>
            `;
            });
        } else {
            tbody.innerHTML = '<tr><td colspan="2" class="text-center">No hay datos de frecuencia para este periodo.</td></tr>';
        }
    }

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

    function updateNewContactsModal(newContacts) {
        var tbody = $('#modal-new-contacts tbody');
        tbody.empty();
        if (newContacts && newContacts.contacts && Array.isArray(newContacts.contacts) && newContacts.contacts.length > 0) {
            newContacts.contacts.forEach(function(contact) {
                var createdDateStr = 'N/A';
                if (contact.created) {
                    let parsedCreated = moment(contact.created.date || contact.created);
                    if (parsedCreated.isValid()) createdDateStr = parsedCreated.format('DD/MM/YYYY HH:mm');
                }
                var updatedDateStr = 'N/A';
                if (contact.update) {
                    let parsedUpdate = moment(contact.update.date || contact.update);
                    if (parsedUpdate.isValid()) updatedDateStr = parsedUpdate.format('DD/MM/YYYY HH:mm');
                }
                tbody.append( `<tr><td>${contact.name || 'N/A'}</td><td>${contact._id || 'N/A'}</td><td>${createdDateStr}</td><td>${updatedDateStr}</td></tr>`);
            });
        } else {
            tbody.append('<tr><td colspan="4" class="text-center">No hay contactos nuevos en este periodo.</td></tr>');
        }
    }
</script>

<style>
    .dateRangeLeft { margin-left: 5px; border-left: 1px solid #ddd; padding-left: 5px; }
    .dateRangeRight { margin-right: 5px; border-right: 1px solid #ddd; padding-right: 5px; }
    #horarios-captacion-legend-table, #interactions-legend-table, #impressions-legend-table { width: 100%; font-size: 12px;}
    #horarios-captacion-legend-table td, #interactions-legend-table td, #impressions-legend-table td { padding: 1px 3px; }
    #horarios-captacion-legend-table p, #interactions-legend-table p, #impressions-legend-table p { margin-bottom: 2px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;}
    .demo-container canvas { max-width: 100%; }
    #chart-horarios-captacion, #chart-interactions, #chart-impressions { max-height: 140px; } 
    /* Contenedor del canvas de dona */
    #interactionsChartContainer > div:first-child, 
    #impressionsChartContainer > div:first-child,
    #horariosChartContainer > div:first-child {
        width: 140px;
        height:auto;
        margin: 0px auto; 
        flex-shrink: 0; 
        text-align: center;
        display: flex;
        flex-direction: column;
        align-items: center;
    }
 
    .doughnut-chart-title {
        font-weight: bold;
        font-size: 12px;
        margin-bottom: 5px;
        color: #73879C;
    }

    .tile_info thead th {
        font-weight: bold;
        padding-bottom: 5px;
        color: #73879C;
    }
</style>

@endsection