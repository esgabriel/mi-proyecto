@extends('layouts.client')

@section('content')
<div ng-controller="ctrlHome">
    <div class="page-title">
        <div class="title_left">
            <h3><i class="fa fa-database"></i> {{$datasource->name}}</h3>
        </div>

        <div class="title_right text-right">
            <h2><i class="fa fa-users"></i> {{$data['leads']['leads_total']}} Registros en total  </h2>
        </div>
    </div>
    <?php
    $sum1 = $data['leads']['leads_third'] + $data['leads']['leads_fourth'];
    $sum2 = $data['leads']['leads_second'] + $data['leads']['leads_firts'];

    $rest1 = $data['leads']['leads_second'] - $data['leads']['leads_fourth'];
    $rest2 = $data['leads']['leads_third'] - $data['leads']['leads_third'];

    $sum3 = $rest1 + $rest2;
    ?>
    <div class="clearfix"></div>

    <div class="row">
        <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="x_panel">
            <div class="x_title"  style="margin: 0px; border: none;">
                <div class="row">
                    <div class="col-xl-6 col-md-6 col-sm-6 col-xs-12">
                        <div style="display: flex; flex-direction: column;">
                            <h2>
                                Total periodo seleccionado
                                <small style="margin-left: 0px;">
                                    (<span id="startDate" style="color: inherit;">{{ $startDateSelected }}</span> -
                                    <span id="endDate" style="color: inherit;">{{ $endDateSelected }}</span>)
                                </small>
                            </h2>
                            <div style="display: flex; flex-direction: unset; align-items: center;">
                                <i class="fa fa-users" style="font-size: 20px;"></i>
                                <h2 style="margin-left: 5px;" id="total-periodo-selected">{{$sum3}}</h2>
                                <h2 style="margin-left: 5px;"> Registros</h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="pull-right">

                                <button type="button" id="buscar-btn" class="btn btn-sm btn-primary" style="margin-left: 10px; margin-top: 3px;">Buscar</button>
                                <div class="input-daterange input-group pull-left" id="datepicker" style="width: auto; margin-right: 10px;">
                                    <input style="padding: 3px;" type="text" name="start" value="{{$data['dates']['monthLastNumber']}}" class="input-sm form-control">
                                    <span class="input-group-addon">a</span>
                                    <input style="padding: 3px;" type="text" name="end" value="{{$data['dates']['monthCurrentNumber']}}" class="input-sm form-control">
                                </div>
                                <div class="input-group  pull-left">
                                    <input type="text" name="year" value="{{$data['dates']['currentYear']}}" placeholder="Año" id="input-year" class="input-sm form-control input-year">
                                </div>

                        </div>
                    </div>
                </div>

            <div class="clearfix"></div>
            </div>
        </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 col-sm-6 col-xs-12">
            <div class="x_panel">
                <div class="x_title"><h3>Registros</h3></div>
                    <div id="contentDataTable">
                        <table id="dataRegisters" class="table table-striped table-bordered dt-responsive nowrap"
                        cellspacing="0" width="100%">
                        <thead>
                            <tr class="head-collspan">
                                <th></th>
                                <th></th>
                                <th></th>
                                <th colspan="2">Número de registros</th>
                                <th colspan="2">Crecimiento</th>
                            </tr>
                            <tr>
                                <th>-</th>
                                <th>-</th>
                                <th>Periodo</th>
                                <th id="año-actual" class="sum">{{$data['dates']['currentYear']}}</th>
                                <th class="sum">{{$data['dates']['lastYear']}}</th>
                                <th class="sum">{{$data['dates']['currentYear']}}</th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <th>-</th>
                                <th>-</th>
                                <th>Total</th>
                                <th>{{$sum2}}</th>
                                <th>{{$sum1}}</th>
                                <th>{{$sum3}}</th>
                            </tr>
                        </tfoot>
                        <tbody>
                            <?php $existsData = 0; ?>
                            <tr>
                                <td>{{$data['dates']['monthLastNumber']}}</td> 
                                <td></td>
                                <td id="month-last">{{$data['dates']['monthLast']}}</td>
                                <td>{{$data['leads']['leads_second']}}</td>
                                <td>{{$data['leads']['leads_fourth']}}</td>
                                <td id="rest_1">{{$rest1}}</td>
                            </tr>
                            <tr>
                                <td>{{$data['dates']['monthCurrentNumber']}}</td>
                                <td></td>
                                <td id="month-current">{{$data['dates']['monthCurrent']}}</td>
                                <td>{{$data['leads']['leads_firts']}}</td>
                                <td>{{$data['leads']['leads_third']}}</td>

                                <td id="rest_2">{{$rest2}}</td>
                            </tr>
                            <?php $existsData++; ?>

                            @if ($existsData == 0)
                                <tr>
                                    <div class="alert alert-warning" role="alert">@lang('event_results.noInfo_label')</div>
                                </tr>
                            @endIf
                        </tbody>
                    </table>
                    </div>
            </div>
        </div>
        <div class="col-md-6 col-sm-6 col-xs-12">
            <div class="x_panel">
                <div class="x_title"><h3>Gráfica</h3></div>
                    <div class="demo-container" id="contenGrafic" >
                    <canvas id="lineChart"></canvas>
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
    $('#input-year').datepicker({
        format: "yyyy",
        startView: 1,
        minViewMode: 2,
        endDate: "now",
        language: "es",
        autoclose: true,
        todayHighlight: true,
    });

    $('.input-daterange').datepicker({
        language: 'es',
        autoclose: true,
        todayHighlight: true,
        format: "mm",
        minViewMode: 1,
        maxViewMode: 1
    });
    $('#dataRegisters').DataTable({
        columnDefs: [
        {
            "targets": [ 0, 1 ],
            "visible": false,
            "searchable": false
        },
        {
            "targets": [ 2 ],
            "orderData": [ 0 ]
        }
        ],
        paginate:false,
        responsive:true,
        dom: 'Brt',
        buttons: [
            {
                extend: 'copy'
            },
            {
                extend: 'csv',
                title: function () {
                    var start = $('input[name="start"]').val();
                    var end = $('input[name="end"]').val();
                    var year = $('input[name="year"]').val();
                    return 'Crecimiento ' + start + '-' + end + '-' + year + ' - Hangar Quaxar';
                }
            }
        ],
        "language": tbl_lang,
        "order": [[ 0, "asc" ]]
    });

    $('.progress-bar').progressbar();
    Chart.defaults.global.legend = {
        enabled: false
    };

    createChart();

    var config = {
        showDropdowns: true,
        autoApply: true,
        opens: "right",
        startDate: moment().format('DD/MM/YYYY'),
        endDate: moment().format('DD/MM/YYYY'),
        ranges: ranges,
        alwaysShowCalendars: true,
        locale: locale
    };

    $('#reportrange').daterangepicker(config);

    $('#buscar-btn').on('click', function () {
        var monthStart = $('input[name="start"]').val();
        var monthEnd = $('input[name="end"]').val();
        var year = $('#input-year').val();
        var datasource_id = document.getElementById("datasource_id").value;

        $.ajax({
            url: '/dashboard/data-sources/' + datasource_id + '/yearly-get-date',
            type: 'GET',
            data: {
                month_start: monthStart,
                month_end: monthEnd,
                year: year,
                datasource: datasource_id,
                "_token": "{{ csrf_token() }}",
            },
            success: function (response) {
                let newTable = `
                <table id="dataRegisters" class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0" width="100%">
                    <thead>
                        <tr class="head-collspan">
                            <th></th>
                            <th></th>
                            <th></th>
                            <th colspan="2">Número de registros</th>
                            <th colspan="2">Crecimiento</th>
                        </tr>
                        <tr>
                            <th>-</th>
                            <th>-</th>
                            <th>Periodo</th>
                            <th class="sum">${response.Selected_year}</th>
                            <th class="sum">${response.Previous_year}</th>
                            <th class="sum">${response.Selected_year}</th>
                        </tr>
                    </thead>
                    <tbody>
                `;

                let totalSelected = 0;
                let totalPrevious = 0;
                let totalGrowth = 0;

                response.monthlyData.forEach(function (item) {
                    totalSelected += item.leadsSelectedYear;
                    totalPrevious += item.leadsPreviousYear;
                    totalGrowth += item.growth;

                    newTable += `
                    <tr>
                        <td>${item.nMonth}</td> 
                        <td></td>
                        <td>${item.monthName}</td>
                        <td>${item.leadsSelectedYear}</td>
                        <td>${item.leadsPreviousYear}</td>
                        <td>${item.growth}</td>
                    </tr>`;
                });

                newTable += `
                    </tbody>
                    <tfoot>
                        <tr>
                            <th>-</th>
                            <th>-</th>
                            <th>Total</th>
                            <th>${totalSelected}</th>
                            <th>${totalPrevious}</th>
                            <th>${totalGrowth}</th>
                        </tr>
                    </tfoot>
                </table>
                `;

                if ( $.fn.DataTable.isDataTable('#dataRegisters') ) {
                    $('#dataRegisters').DataTable().destroy();
                }

                $('#contentDataTable').html(newTable);

                $('#dataRegisters').DataTable({
                    columnDefs: [
                    {
                        "targets": [ 0, 1 ],
                        "visible": false,
                        "searchable": false
                    },
                    {
                        "targets": [ 2 ],
                        "orderData": [ 0 ]
                    }    
                ],
                    paginate:false,
                    responsive:true,
                    dom: 'Brt',
                    buttons: [
                        {
                            extend: 'copy'
                        },
                        {
                            extend: 'csv',
                            title: function () {
                                var start = $('input[name="start"]').val();
                                var end = $('input[name="end"]').val();
                                var year = $('input[name="year"]').val();
                                return 'Crecimiento ' + start + '-' + end + '-' + year + ' - Hangar Quaxar';
                            }
                        }
                    ],
                    "language": tbl_lang,
                    "order": [[ 0, "asc" ]]
                });

                $('#startDate').text(`01/${monthStart}/${year}`);
                $('#endDate').text(`01/${monthEnd}/${year}`);
                $('#total-periodo-selected').html(totalSelected);

                createChart(response);
            },
            error: function (xhr, status, error) {
                console.error('Error en la solicitud AJAX:', error);
            }
        });
    });

    var mesActualGuardado = null;
    var mesAnteriorGuardado = null;
    var result1Guardado = null;
    var result2Guardado = null;

    function createChart(response) {
        $('#lineChart').remove();
        $('#contenGrafic').append('<canvas id="lineChart"></canvas>');
        
        var ctx = document.getElementById("lineChart");
        if (!ctx) return;

        let labels = [];
        let s1 = [];
        let s2 = [];
        let s3 = [];

        if (response && response.monthlyData && response.monthlyData.length > 0) {
            labels = response.monthlyData.map(item => item.monthName);
            s3 = response.monthlyData.map(item => item.growth);
            s1 = new Array(labels.length).fill(null);
            s2 = new Array(labels.length).fill(null);
        } else {

            if (!mesActualGuardado || !mesAnteriorGuardado) {
                var mes_actual_elem = document.getElementById('month-current');
                var mes_anterior_elem = document.getElementById('month-last');
                var result_1_elem = document.getElementById('rest_1');
                var result_2_elem = document.getElementById('rest_2');

                mesActualGuardado = mes_actual_elem ? mes_actual_elem.innerText : "Sin datos";
                mesAnteriorGuardado = mes_anterior_elem ? mes_anterior_elem.innerText : "Sin datos";
                result1Guardado = result_1_elem ? parseFloat(result_1_elem.innerText) || 0 : 0;
                result2Guardado = result_2_elem ? parseFloat(result_2_elem.innerText) || 0 : 0;
            }
            labels = [mesAnteriorGuardado, mesActualGuardado];
            s1 = [result1Guardado, null];
            s2 = [null, result2Guardado];
            s3 = [null, null];
        }

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [
                    { label: mesAnteriorGuardado, backgroundColor: "#26B99A", data: s1 },
                    { label: mesActualGuardado, backgroundColor: "#FF5733", data: s2 },
                    { label: "Crecimiento mensual", backgroundColor: "#337BFF", data: s3 }
                ]
            },
            options: {
                responsive: true,
                scales: {
                    yAxes: [{ ticks: { beginAtZero: true } }]
                }
            }
        });
    }
});
</script>
@endsection
