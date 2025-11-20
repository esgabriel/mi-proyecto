@extends('layouts.client')

@section('content')
<div ng-controller="ctrlHome">
    <div class="page-title">
        <div class="title_left">
            <h3><i class="fa fa-database"></i> {{ $datasource->name }}</h3>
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
                        <div class="col-xl-6 col-md-6 col-sm-6 col-xs-12">
                            <h2>
                                Total periodo seleccionado
                                <small style="margin-left: 0px;">
                                    (<span id="startDate" style="color: inherit;">{{ $startDateSelected }}</span> -
                                    <span id="endDate" style="color: inherit;">{{ $endDateSelected }}</span>)
                                </small><br>
                                <i class="fa fa-users"></i>
                                <span id="selectedRecords" style="color: inherit;">{{ $selectedRecords }} Registros</span>
                            </h2>
                        </div>
                        <div class="col-xl-6 col-md-6 col-sm-6 col-xs-12">
                            <div class="pull-right">
                                <form action="" method="GET">
                                    <button type="button" id="buscar-btn" class="btn btn-sm btn-primary" style="margin-left: 10px; margin-top: 3px;">Buscar</button>
                                    <div class="input-prepend input-group pull-left" style="width: 300px;">
                                        <span class="add-on input-group-addon"><i class="glyphicon glyphicon-calendar fa fa-calendar"></i></span>
                                        <input type="text" id="reportrange" class="form-control">
                                        <input type="hidden" id="start" name="start">
                                        <input type="hidden" id="end" name="end">
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <h3>Registros</h3>
                        <div id="contentDataTable">
                            <table datatable="" class="display nowrap cell-border table-bordered" cellspacing="0" width="100%" id="dataRegisters">
                                <thead>
                                    <tr class="head-collspan">
                                        <th colspan="2"></th>
                                        <th colspan="6" style="border:solid 1px #000;">Género</th>
                                        <th colspan="7" style="border:solid 1px #000;">Edad</th>
                                    </tr>
                                    <tr>
                                        <th>Periodo</th>
                                        <th>Año</th>
                                        <th>N/A</th>
                                        <th>%</th>
                                        <th>M</th>
                                        <th>%</th>
                                        <th>F</th>
                                        <th>%</th>
                                        <th>N/A</th>
                                        <th>15-25</th>
                                        <th>26-35</th>
                                        <th>36-45</th>
                                        <th>46-60</th>
                                        <th>61-80</th>
                                        <th>>80</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($registers_data as $data)
                                    <tr>
                                        <td>{{ $data->month }}</td>
                                        <td>{{ $data->year }}</td>
                                        <td>{{ $data->gender_na }}</td>
                                        <td>{{ $data->gender_na_percentage }}%</td>
                                        <td>{{ $data->M }}</td>
                                        <td>{{ $data->M_percentage }}%</td>
                                        <td>{{ $data->F }}</td>
                                        <td>{{ $data->F_percentage }}%</td>
                                        <td>{{ $data->birthday_na }}</td>
                                        <td>{{ $data->age_15_25 }}</td>
                                        <td>{{ $data->age_26_35 }}</td>
                                        <td>{{ $data->age_36_45 }}</td>
                                        <td>{{ $data->age_46_60 }}</td>
                                        <td>{{ $data->age_61_80 }}</td>
                                        <td>{{ $data->age_above_80 }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                    <th colspan="2">{{ $total_row->year }}</th>
                                        <th>{{ $total_row->gender_na }}</th>
                                        <th>{{ $total_row->total_gender_na_percentage }}%</th>
                                        <th>{{ $total_row->M }}</th>
                                        <th>{{ $total_row->total_M_percentage }}%</th>
                                        <th>{{ $total_row->F }}</th>
                                        <th>{{ $total_row->total_F_percentage }}%</th>
                                        <th>{{ $total_row->birthday_na }}</th>
                                        <th>{{ $total_row->age_15_25 }}</th>
                                        <th>{{ $total_row->age_26_35 }}</th>
                                        <th>{{ $total_row->age_36_45 }}</th>
                                        <th>{{ $total_row->age_46_60 }}</th>
                                        <th>{{ $total_row->age_61_80 }}</th>
                                        <th>{{ $total_row->age_above_80 }}</th>
                                    </tr>
                                </tfoot>
                            </table>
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

@stop()

@section('footer')
@parent

<script>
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

    var dataTable = $('#dataRegisters').DataTable({
        responsive: true,
        paging: false,
        ordering: false,
        dom: 'Brt',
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
                    return 'Edad y Género' + ' ('+ startDate + ' - ' + endDate+') - Hangar Quaxar';
                },

            }
        ],
        "language": tbl_lang,
    });

    $('#buscar-btn').on('click', function () {
        var picker = $('#reportrange').data('daterangepicker');
        var startDate = picker.startDate.format('YYYY-MM-DD');
        var endDate = picker.endDate.format('YYYY-MM-DD');
        var datasource_id = document.getElementById("datasource_id");
        var id = datasource_id.value;

        $.ajax({
            url: '/dashboard/data-sources/' + id + '/perfil',
            type: 'GET',
            data: {
                start_date: startDate,
                end_date: endDate,
                "_token": "{{ csrf_token() }}",
            },
            success: function (response) {

                $('#selectedRecords').text(response.selectedRecords + ' Registros');
                $('#startDate').text(response.startDateSelected);
                $('#endDate').text(response.endDateSelected);

                dataTable.clear();

                $.each(response.registers_data, function(index, data) {
                    dataTable.row.add([
                        data.month,
                        data.year,
                        data.gender_na,
                        data.gender_na_percentage + '%',
                        data.M,
                        data.M_percentage + '%',
                        data.F,
                        data.F_percentage + '%',
                        data.birthday_na,
                        data.age_15_25,
                        data.age_26_35,
                        data.age_36_45,
                        data.age_46_60,
                        data.age_61_80,
                        data.age_above_80
                    ]);
                });
                dataTable.draw()

                $('#dataRegisters tfoot tr').html(
                    "<th colspan='2'>" + response.total_row.year + "</th>" +
                    "<th>" + response.total_row.gender_na + "</th>" +
                    "<th>" + response.total_row.total_gender_na_percentage + "%</th>" +
                    "<th>" + response.total_row.M + "</th>" +
                    "<th>" + response.total_row.total_M_percentage + "%</th>" +
                    "<th>" + response.total_row.F + "</th>" +
                    "<th>" + response.total_row.total_F_percentage + "%</th>" +
                    "<th>" + response.total_row.birthday_na + "</th>" +
                    "<th>" + response.total_row.age_15_25 + "</th>" +
                    "<th>" + response.total_row.age_26_35 + "</th>" +
                    "<th>" + response.total_row.age_36_45 + "</th>" +
                    "<th>" + response.total_row.age_46_60 + "</th>" +
                    "<th>" + response.total_row.age_61_80 + "</th>" +
                    "<th>" + response.total_row.age_above_80 + "</th>"
                );
            },
            error: function (xhr, status, error) {
                console.error('Error en la solicitud AJAX:', error);
            }
        });
    });
</script>

<script>
    $(document).ready(function() {
        $('.progress-bar').progressbar();
        Chart.defaults.global.legend = {
            enabled: false
        };
    });
</script>

<script>
    function createChart(labels, data) {
        $('#lineChart').remove();
        $('#contenGrafic').append('<canvas id="lineChart"></canvas>');

        var s1 = [];
        var s2 = [];
        var labels = [];
    }
</script>
@stop()
