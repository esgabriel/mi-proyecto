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
                <div class="x_title" style="margin: 0px; border: none;">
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
                    <div class="clearfix"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
            <div class="x_panel">
                <div class="x_title">
                    <h3>Usuarios</h3>
                </div>
                <table datatable="" class="table table-striped table-bordered dt-responsive nowrap dataRegisters" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th>Email</th>
                            <th>Total</th>
                            <th>Detalle</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($grouped_user_data as $user)
                            <tr>
                                <td>{{ $user['email'] }}</td>
                                <td>{{ $user['total_visits'] }}</td>
                                <td>
                                    <button
                                        class="btn btn-primary btn-xs btnDetail"
                                        data-toggle="modal"
                                        data-target="#myModal"
                                        data-user="{{ json_encode($user) }}">
                                        Detalle
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
            <div class="x_panel">
                <div class="x_title">
                    <h2>Frecuencia de visita</h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <table class="countries_list">
                        <tbody>
                            @php $total_frecuencia = 0; @endphp

                            @if(count($leads_frequency) > 0)
                                @foreach($leads_frequency as $frequency)
                                    @if($frequency->visits <= 9)
                                        <tr>
                                            <td>Personas con {{ $frequency->visits }} visita{{ $frequency->visits > 1 ? 's' : '' }}</td>
                                            <td class="fs15 fw700 text-right">
                                                <span class="badge" style="float: right; background-color: #1ABB9C;">{{ $frequency->contacts }}</span>
                                            </td>
                                        </tr>
                                    @elseif($frequency->visits >= 10)
                                        <tr>
                                            <td>Personas con más de 10 visitas</td>
                                            <td class="fs15 fw700 text-right">
                                                <span class="badge" style="float: right; background-color: #1ABB9C;">{{ $frequency->contacts }}</span>
                                            </td>
                                        </tr>
                                    @endif
                                    @php $total_frecuencia += $frequency->contacts; @endphp
                                @endforeach

                                <tr>
                                    <td><b>Total de registros</b></td>
                                    <td class="fs15 fw700 text-right">
                                        <span class="badge" style="float: right; background-color: #3498DB;">{{ $total_frecuencia }}</span>
                                    </td>
                                </tr>
                            @else
                                <tr>
                                    <td colspan="2" class="text-center">No hay datos disponibles para mostrar</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Detail-->
    <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <h4 class="modal-title" id="myModalLabel">Detalles del usuario</h4>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-10 col-sm-8 col-xs-12 profile_details">
                            <div class="well profile_view" style="width: 100%;">
                                <div class="col-sm-12">
                                    <div class="left col-xs-4" style="display: flex; justify-content: center; align-items: center;">
                                        <i class="fa fa-user fa-5x" style="color: #555;"></i>
                                    </div>
                                    <div class="right col-xs-8">
                                        <h2 id="modalFullName"></h2>
                                        <p><strong><i class="fa fa-envelope-o"></i> Correo: </strong> <span id="modalEmail"></span></p>
                                        <ul class="list-unstyled">
                                            <li><i class="fa fa-birthday-cake"></i> Cumpleaños: <span id="modalBirthday"></span></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2 col-sm-2"></div>
                    </div>

                    <!-- Paneles colapsables adicionales (para detalles extra) -->
                    <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal Detail-->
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

        $('.dataRegisters').DataTable({
            responsive: true,
            dom: 'lfBrtip',
            order: [[1, "desc"]],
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
                        return 'Frecuencia' + ' ('+ startDate + ' - ' + endDate+') - Hangar Quaxar';
                    },
                }
            ],
            language: tbl_lang,
        });

        $('#buscar-btn').on('click', function () {
            var picker = $('#reportrange').data('daterangepicker');
            var startDate = picker.startDate.format('YYYY-MM-DD');
            var endDate = picker.endDate.format('YYYY-MM-DD');
            var datasource_id = document.getElementById("datasource_id").value;

            $.ajax({
                url: '/dashboard/data-sources/' + datasource_id + '/frecuency',
                type: 'GET',
                data: {
                    start_date: startDate,
                    end_date: endDate,
                    "_token": "{{ csrf_token() }}",
                },
                success: function (response) {
                    $('#startDate').text(response.startDateSelected);
                    $('#endDate').text(response.endDateSelected);
                    $('#selectedRecords').text(response.selectedRecords + ' Registros');

                    updateUserTable(response.user_data);
                    updateFrequencyTable(response.leads_frequency);
                },
                error: function (xhr, status, error) {
                    console.error('Error en la solicitud', error);
                }
            });
        });

        function updateUserTable(userData) {
            var table = $('.dataRegisters').DataTable();
            table.clear();

            userData.forEach(function (user) {
                table.row.add([
                    user.email,
                    user.total_visits,
                    '<button class="btn btn-primary btn-xs btnDetail" data-toggle="modal" data-target="#myModal" ' +
                    'data-user=\'' + JSON.stringify(user) + '\'>Detalle</button>'
                ]);
            });

            table.draw();
        }

        function updateFrequencyTable(frequencyData) {
            var frequencyHtml = '';
            var totalFrecuencia = 0;

            if (frequencyData.length > 0) {
                frequencyData.forEach(function (frequency) {
                    if (frequency.visits <= 9) {
                        frequencyHtml += '<tr>' +
                            '<td>Personas con ' + frequency.visits + ' visita' + (frequency.visits > 1 ? 's' : '') + '</td>' +
                            '<td class="fs15 fw700 text-right">' +
                            '<span class="badge" style="float: right; background-color: #1ABB9C;">' + frequency.contacts + '</span>' +
                            '</td></tr>';
                    } else if (frequency.visits >= 10) {
                        frequencyHtml += '<tr>' +
                            '<td>Personas con más de 10 visitas</td>' +
                            '<td class="fs15 fw700 text-right">' +
                            '<span class="badge" style="float: right; background-color: #1ABB9C;">' + frequency.contacts + '</span>' +
                            '</td></tr>';
                    }
                    totalFrecuencia += frequency.contacts;
                });

                frequencyHtml += '<tr>' +
                    '<td><b>Total de registros</b></td>' +
                    '<td class="fs15 fw700 text-right">' +
                    '<span class="badge" style="float: right; background-color: #3498DB;">' + totalFrecuencia + '</span>' +
                    '</td></tr>';
            } else {
                frequencyHtml = '<tr><td colspan="2" class="text-center">No hay datos disponibles para mostrar. Por favor, seleccione un rango de fechas distinto en el calendario y haga clic en "Buscar" para ver la información.</td></tr>';
            }

            $('.countries_list tbody').html(frequencyHtml);
        }

        function fixEncoding(str) {
            try {
                return decodeURIComponent(escape(str));
            } catch (e) {
                return str;
            }
        }

        $(document).on('click', '.btnDetail', function () {
            var userData = $(this).data('user');

            $('#modalFullName').text(fixEncoding(userData.name));
            $('#modalEmail').text(userData.email);
            $('#modalBirthday').text(userData.birthday);

            var accordionHtml = '';
            userData.surveys.forEach(function(survey, index) {
                var panelId = 'collapse' + index;
                accordionHtml += `
                    <div class="panel panel-default">
                        <div class="panel-heading" role="tab" id="heading${index}">
                            <h4 class="panel-title">
                                <a role="button" data-toggle="collapse" data-parent="#accordion" href="#${panelId}" aria-expanded="true" aria-controls="${panelId}">
                                    ${survey.survey_name} - ${survey.date}
                                </a>
                            </h4>
                        </div>
                        <div id="${panelId}" class="panel-collapse collapse" role="tabpanel" aria-labelledby="heading${index}">
                            <ul class="list-group">`;

                survey.questions.forEach(function(question) {
                    accordionHtml += `
                        <li class="list-group-item">
                            <b>${question.label}:</b> ${fixEncoding(question.answer)}
                        </li>`;
                });
                accordionHtml += `
                            </ul>
                        </div>
                    </div>`;
            });

            $('#accordion').html(accordionHtml);

            $('#myModal').modal('show');
        });

    });
</script>
@stop()
