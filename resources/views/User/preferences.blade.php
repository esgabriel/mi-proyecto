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
                        <div class="col-xl-6 col-md-6 col-md-12">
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
                                <button type="button" id="buscar-btn" class="btn btn-sm btn-primary" style="margin-left: 10px; margin-top: 3px;">Buscar</button>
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
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12" id="preferences-section">
                        <h3>Intereses y Preferencias</h3>
                        <div id="preferences-tables">
                            @if (count($selectResults) > 0)
                                <div class="row">
                                    @foreach ($selectResults as $question => $data)
                                        <div class="col-12 col-md-6 mb-4">
                                            <h4>{{ $question }}</h4>
                                            <div class="table-responsive">
                                                <table datatable
                                                       class="table table-striped table-bordered dt-responsive nowrap dataRegisters"
                                                       cellspacing="0" {{-- quita el width="100%" --}}
                                                       style="width:auto;">
                                                    <thead>
                                                    <tr>
                                                        <th>Respuesta</th>
                                                        <th>Total</th>
                                                        <th>%</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    @foreach ($data['answers'] as $answer)
                                                        <tr>
                                                            <td>{{ $answer['value'] }}</td>
                                                            <td>{{ $answer['count'] }}</td>
                                                            <td>{{ $answer['percentage'] }}%</td>
                                                        </tr>
                                                    @endforeach
                                                    </tbody>
                                                    <tfoot>
                                                    <tr>
                                                        <th>Total</th>
                                                        <th>{{ $data['total_responses'] }}</th>
                                                        <th>{{ $data['total_percentage'] }}%</th>
                                                    </tr>
                                                    </tfoot>
                                                </table>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                            @else
                                <div id="noDataMessage" class="alert alert-info text-center">
                                    <p><i class="fa fa-info-circle fa-2x"></i></p>
                                    <p>Actualmente no hay datos disponibles correspondientes al último mes</p>
                                    <p><strong>Por favor, intente consultar otros períodos de fechas</strong></p>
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
    $(document).ready(function() {
        var config = {
            showDropdowns: true,
            autoApply: true,
            opens: "left",
            startDate: moment().startOf('month'),
            endDate: moment(),
            ranges: ranges,
            alwaysShowCalendars: true,
            locale: locale
        };

        $('#reportrange').daterangepicker(config);

        initializeDataTables('.dataRegisters');

        $('#buscar-btn').on('click', function() {
            var picker = $('#reportrange').data('daterangepicker');
            var startDate = picker.startDate.format('YYYY-MM-DD');
            var endDate = picker.endDate.format('YYYY-MM-DD');
            var datasource_id = document.getElementById("datasource_id").value;

            $.ajax({
                url: '/dashboard/data-sources/' + datasource_id + '/preferences',
                type: 'GET',
                data: {
                    start_date: startDate,
                    end_date: endDate,
                    "_token": "{{ csrf_token() }}"
                },
                success: function(response) {

                    $('#selectedRecords').text(response.selectedRecords + ' Registros');
                    $('#startDate').text(response.startDateSelected);
                    $('#endDate').text(response.endDateSelected);

                    updateTables(response.selectResults, '#preferences-tables', 'Preferencias');
                    updateTables(response.textResults, '#interests-tables', 'Intereses');
                },
                error: function(xhr, status, error) {
                    console.error('Error en la solicitud AJAX:', error);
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

        function updateTables(data, sectionId, sectionTitle) {
            var section = $(sectionId);

            section.find('table.dataRegisters').each(function() {
                if ($.fn.DataTable.isDataTable(this)) {
                    $(this).DataTable().destroy();
                }
            });

            section.empty();

            if (Object.keys(data).length > 0) {
                $.each(data, function(question, data) {
                    var table = $('<table>').addClass('table table-striped table-bordered dt-responsive nowrap dataRegisters').attr('cellspacing', '0').attr('width', '100%');
                    var thead = $('<thead>').append('<tr><th>Respuesta</th><th>Total</th><th>%</th></tr>');
                    var tbody = $('<tbody>');
                    var tfoot = $('<tfoot>').append('<tr><th>Total</th><th>' + data.total_responses + '</th><th>' + data.total_percentage + '%</th></tr>');

                    $.each(data.answers, function(index, answer) {
                        var row = $('<tr>').append('<td>' + fixEncoding(answer.value) + '</td><td>' + answer.count + '</td><td>' + answer.percentage + '%</td>');
                        tbody.append(row);
                    });

                    table.append(thead).append(tbody).append(tfoot);
                    section.append('<h4>' + question + '</h4>').append(table);
                });

                initializeDataTables(sectionId + ' .dataRegisters');
            } else {
                section.append('<div id="noDataMessage" class="alert alert-info text-center"><p><i class="fa fa-info-circle fa-2x"></i></p><p>Actualmente no hay datos disponibles correspondientes al último mes</p><p><strong>Por favor, intente consultar otros períodos de fechas</strong></p></div>');
            }
        }

        function initializeDataTables(selector) {
            $(selector).DataTable({
                autoWidth: false,
                responsive: true,
                paging: false,
                dom: 'Brt',
                buttons: [
                    { extend: 'copy' },
                    {
                        extend: 'csv',
                        title: function () {
                            var picker = $('#reportrange').data('daterangepicker');
                            var startDate = picker.startDate.format('DD-MM-YYYY');
                            var endDate = picker.endDate.format('DD-MM-YYYY');
                            return 'Intereses (' + startDate + ' - ' + endDate + ') - Hangar Quaxar';
                        }
                    }
                ],
                "language": tbl_lang,
            });
        }
    });
</script>

@endsection
