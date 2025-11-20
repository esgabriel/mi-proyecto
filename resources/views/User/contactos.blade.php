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
                        <div class="input-prepend input-group pull-left" >
                            <span class="add-on input-group-addon"><i class="glyphicon glyphicon-calendar fa fa-calendar"></i></span>
                            <input type="text" id="reportrange1" class="form-control" >
                            <input type="hidden" id="start" value=""  name="start">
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

<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-bottom: 10px">
    <div class="x_panel height-100v">
        <div class="x_content">
            <table datatable="" class="table dt-responsive nowrap dataContacts dataRegisters" cellspacing="0" width="100%">
                <thead>
                    <tr>
                        <th>Correo</th>
                        <th>Fecha</th>
                        <th>Sucursal</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($contacts as $contact)
                        <tr>
                            <td>{{ $contact['email'] }}</td>
                            <td>{{ $contact['created_date'] }}</td>
                            <td>{{ $contact['branch'] }}</td>

                            <td>
                                <button type="button" class="btn btn-primary btnDetail"
                                data-data="{{ json_encode($contact) }}">
                                    <i class="fa fa-info"></i>
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Detail-->
<div class="modal fade" id="detalleModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content" >
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title" id="myModalLabel">Detalle de Registro</h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-8 col-sm-8 col-xs-12 profile_details">
                        <div class="well profile_view" style="width: 100%;">
                            <div class="col-sm-12">
                                <div class="left col-xs-4" style="display: flex; justify-content: center; align-items: center;">
                                    <i class="fa fa-user fa-5x" style="color: #555;"></i>
                                </div>
                                <div class="right col-xs-8">
                                    <h2 id="modalFullName"></h2>
                                    <p><strong><i class="fa fa-envelope-o"></i> Email: </strong> <span id="modalEmail"></span></p>
                                    <ul class="list-unstyled">
                                        <li><i class="fa fa-birthday-cake"></i> Cumpleaños: <span id="modalBirthday"></span></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2 col-sm-2 "></div>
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

        $('#reportrange1').daterangepicker(config);

        $('.select2_multiple').select2({
            placeholder: "Medios de captación",
            allowClear: true
        });

        $('.dataRegisters').DataTable({
            dom: 'Bfrt<"bottom"ilp>',
            buttons: [
                {
                    extend: 'copy'
                },
                {
                    extend: 'csv',
                    title: function () {
                        var picker = $('#reportrange1').data('daterangepicker');
                        var startDate = picker.startDate.format('DD-MM-YYYY');
                        var endDate = picker.endDate.format('DD-MM-YYYY');
                        return 'Contactos registrados' + ' ('+ startDate + ' - ' + endDate+') - Hangar Quaxar';
                    },

                }
            ],
            language: tbl_lang,
        });

        $('#buscar-btn').on('click', function() {
            var picker = $('#reportrange1').data('daterangepicker');
            var startDate = picker.startDate.format('YYYY-MM-DD');
            var endDate = picker.endDate.format('YYYY-MM-DD');
            var currentPage = $('.dataContacts').DataTable().page();

            var formData = {
                start_date: picker.startDate.format('YYYY-MM-DD'),
                end_date: picker.endDate.format('YYYY-MM-DD'),
                filter_events: $('select[name="filter_events[]"]').val(),
                page: currentPage + 1,
                _token: "{{ csrf_token() }}"
            };

            updateSidebarLinks(startDate, endDate);

            $.ajax({
                url: '/dashboard/contact/',
                type: 'GET',
                data: formData,
                success: function(response) {
                    var table = $('.dataContacts').DataTable()

                    table.clear().draw();

                    response.contacts.forEach(function(contact) {

                        // Ahora se requiere estructurar cómo mostrar las encuestas y preguntas
                        let surveysHtml = '';
                        contact.encuestas.forEach(function(survey) {
                            // Se recorren las encuestas y se crean elementos para cada pregunta-respuesta
                            let questionsHtml = '';
                            survey.preguntas_respuestas.forEach(function(question) {
                                questionsHtml += `
                                    <strong>${question.label}:</strong> ${question.answer}<br>
                                `;
                            });

                            surveysHtml += `
                                <div>
                                    <strong>Survey ID:</strong> ${survey.survey_id}<br>
                                    <strong>Fecha Encuesta:</strong> ${survey.survey_date}<br>
                                    <strong>Preguntas:</strong><br>
                                    ${questionsHtml}
                                </div><hr>
                            `;
                        });

                        // Agrega la nueva fila con las encuestas incluidas
                        table.row.add([
                            contact.email,
                            contact.created_date,
                            contact.branch,
                            `<button type="button" class="btn btn-primary btnDetail"
                                    data-data='${JSON.stringify(contact)}'>
                                <i class="fa fa-info"></i>
                            </button>`,
                            surveysHtml // Se añade el HTML con las encuestas
                        ]).draw();
                    });

                    // Para mantener la paginación, se actualiza la página actual después de dibujar
                    table.DataTable().page(currentPage).draw(false);
                },
                error: function(xhr, status, error) {
                    console.error('Error en la solicitud AJAX:', error);
                }
            });
        });
    });

    function fixEncoding(str) {
        try {
            return decodeURIComponent(escape(str));
        } catch (e) {
            return str;
        }
    }

    //Modal Detalle
    $(document).on('click', '.btnDetail', function() {
        const contact = $(this).data('data');
        const $item = $('#datos-user').empty();
        $('#modalFullName').text(fixEncoding(contact.nombre));
        $('#modalEmail').text(contact.email);
        $('#modalBirthday').text(contact.birthday);

        var accordionHtml = '';
            contact.encuestas.forEach(function(survey, index) {
                var panelId = 'collapse' + index;
                accordionHtml += `
                    <div class="panel panel-default">
                        <div class="panel-heading" role="tab" id="heading${index}">
                            <h4 class="panel-title">
                                <a role="button" data-toggle="collapse" data-parent="#accordion" href="#${panelId}" aria-expanded="true" aria-controls="${panelId}">
                                    ${survey.survey_name} - ${survey.survey_date}
                                </a>
                            </h4>
                        </div>
                        <div id="${panelId}" class="panel-collapse collapse" role="tabpanel" aria-labelledby="heading${index}">
                            <ul class="list-group">
                                <li class="list-group-item">
                                    <b class="ng-binding">Nombre completo: </b>
                                    ${fixEncoding(contact.nombre)}
                                </li>
                                <li class="list-group-item">
                                    <b class="ng-binding">Correo electrónico: </b>
                                    ${contact.email}
                                </li>
                                <li class="list-group-item">
                                    <b class="ng-binding">Teléfono: </b>
                                    ${contact.phone}
                                </li>
                                `;

                survey.preguntas_respuestas.forEach(function(question) {
                    accordionHtml += `
                        <li class="list-group-item">
                            <b>${fixEncoding(question.label)}:</b> ${fixEncoding(question.answer)}
                        </li>`;
                });

                accordionHtml += `
                    </ul>
                </div>
            </div>`;
            });

            $('#accordion').html(accordionHtml);
            $('#detalleModal').modal('show');

    });
</script>

@endsection
