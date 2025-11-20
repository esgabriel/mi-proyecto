@extends('layouts.client')

@section('content')
    <div ng-controller="ctrlHome">
        <div class="page-title">
            <div class="title_left">
                <h3><i class="fa fa-database"></i> {{$datasource->name}} </h3>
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
                        <div class="col-xl-6 col-md-6 col-sm-6 col-xs-12">
                            <h2>
                                Periodo seleccionado
                                <small style="margin-left: 0px;">
                                    (<span id="startDate" style="color: inherit;">{{ $startDateSelected }}</span> -
                                    <span id="endDate" style="color: inherit;">{{ $endDateSelected }}</span>)
                                </small>
                                <i class="fa fa-users"></i>
                                <span id="selectedRecords" style="color: inherit;">{{ $comments->count() }} Registros </span>
                            </h2>
                        </div>
                        <div class="col-xl-6 col-md-6 col-sm-6 col-xs-12">
                            <div class="pull-right">
                                <form action="" method="GET">
                                    <button type="button" id="buscar-btn" class="btn btn-sm btn-primary" style="margin-left: 10px; margin-top: 3px;">Buscar</button>
                                    <div class="input-prepend input-group pull-left" style="width: 300px;">
                                        <span class="add-on input-group-addon">
                                            <i class="glyphicon glyphicon-calendar fa fa-calendar"></i>
                                        </span>
                                        <input type="text" id="reportrange" name="reportrange" class="form-control">
                                        <input type="hidden" id="start" value="" name="start">
                                        <input type="hidden" id="end" value="" name="end">
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="clearfix"></div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-8 col-sm-8 col-xs-12">
                <div class="x_panel" id="comments-container">
                    <div class="x_title"><h3>Comentarios</h3></div>
                    <div class="x_content" id="comments-content">
                        @if(count($comments) > 0)
                            @foreach($comments as $comment)
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <div class="panel panel-success">
                                        <div class="panel-heading">
                                            <i class="fa fa-calendar"></i> {{ date('d/m/Y', strtotime($comment->created_at)) }}
                                        </div>
                                        <div class="panel-body">
                                            <ul class="list-unstyled">
                                                <li><i class="fa fa-users"></i> {{ $comment->name ?? 'Anónimo' }}</li>
                                                <li><i class="fa fa-envelope-o"></i> {{ $comment->email ?? 'Sin email' }}</li>
                                            </ul>
                                            <b>Comentario:</b>
                                            <p class="text-justify">
                                                {{$comment->comment}}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div id="noDataMessage" class="alert alert-info text-center">
                                <p><i class="fa fa-info-circle fa-2x"></i></p>
                                <p>Actualmente no hay datos disponibles correspondientes al último mes</p>
                                <p><strong>Por favor, intente consultar otros períodos de fechas</strong></p>
                            </div>
                        @endif
                    </div>

                    <div id="loading" style="display: none; text-align: center;">
                        <p>Cargando más comentarios...</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4 col-sm-4 col-xs-12">
                <div class="x_panel">
                    <div class="x_title"><h3>Top palabras</h3></div>
                    <div class="x_content">
                        @if(count($cloud_words) > 0)
                        <table class="countries_list">
                            <tbody>
                                @foreach ($cloud_words as $word)
                                <?php
                                    $percentage = $total_words > 0
                                                ? round(($word['total'] / $total_words) * 100)
                                                : 0;
                                ?>
                                <tr>
                                    <td style="text-transform: uppercase;">
                                        {{ strtoupper($word['palabra']) }}: <b>{{ $word['total'] }}</b>
                                    </td>
                                    <td class="fs15 fw700 text-right">
                                        <span class="badge" style="float: right; background-color: #1ABB9C;">
                                            {{ $percentage }}%
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        @else
                        <div class="alert alert-info text-center">
                            <p><i class="fa fa-info-circle fa-2x"></i></p>
                            <p>No hay suficientes palabras para mostrar</p>
                            <p><strong>Intente con un rango de fechas diferente</strong></p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>


        <input type="hidden" id="datasource_id" value="{{ $datasource->id }}">
    </div>

    <script>
        $(document).ready(function() {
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

            $('#buscar-btn').on('click', function() {
                var picker = $('#reportrange').data('daterangepicker');
                var startDate = picker.startDate.format('YYYY-MM-DD');
                var endDate = picker.endDate.format('YYYY-MM-DD');
                var datasource_id = $('#datasource_id').val();

                $.ajax({
                    url: '/dashboard/data-sources/' + datasource_id + '/comments',
                    type: 'GET',
                    data: {
                        start_date: startDate,
                        end_date: endDate,
                        "_token": "{{ csrf_token() }}",
                    },
                    success: function(response) {

                        $('#startDate').text(response.startDateSelected);
                        $('#endDate').text(response.endDateSelected);
                        $('#selectedRecords').text(response.comments.length + ' Registros');

                        updateComments(response.comments);
                        updateTopWords(response.cloud_words, response.total_words);
                    },
                    error: function(xhr, status, error) {
                        console.error('Error en la solicitud', error);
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

            function updateComments(comments) {
                var $commentsContainer = $('#comments-container');
                var $commentsContent = $commentsContainer.find('.x_content');

                $commentsContent.empty();

                if (comments.length === 0) {
                    $commentsContent.append(`
                        <div id="noDataMessage" class="alert alert-info text-center">
                            <p><i class="fa fa-info-circle fa-2x"></i></p>
                            <p>No existe información para el periodo seleccionado.</p>
                            <p><strong>Por favor, intente consultar otros períodos de fechas</strong></p>
                        </div>
                    `);
                } else {
                    comments.forEach(function(comment) {
                        var formattedDate = moment(comment.created_at).format('DD/MM/YYYY');

                        var commentHtml = `
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <div class="panel panel-success">
                                    <div class="panel-heading">
                                        <i class="fa fa-calendar"></i> ${formattedDate}
                                    </div>
                                    <div class="panel-body">
                                        <ul class="list-unstyled">
                                            <li><i class="fa fa-users"></i> ${fixEncoding(comment.name) || 'Anónimo'}</li>
                                            <li><i class="fa fa-envelope-o"></i> ${comment.email || 'Sin email'}</li>
                                        </ul>
                                        <b>Comentario:</b>
                                        <p class="text-justify">
                                            ${fixEncoding(comment.comment)}
                                        </p>
                                    </div>
                                </div>
                            </div>`;
                        $commentsContent.append(commentHtml);
                    });
                }

                $commentsContainer.css('height', 'auto');
            }

            function updateTopWords(cloudWords, totalWords) {
                var $topWordsContainer = $('.x_panel:has(h3:contains("Top palabras"))');
                var $topWordsContent = $topWordsContainer.find('.x_content');

                $topWordsContent.empty();

                if (cloudWords.length === 0) {
                    $topWordsContent.append(`
                        <div class="alert alert-info text-center">
                            <p><i class="fa fa-info-circle fa-2x"></i></p>
                            <p>No hay suficientes palabras para mostrar</p>
                            <p><strong>Intente con un rango de fechas diferente</strong></p>
                        </div>
                    `);
                } else {
                    var tableHtml = `
                        <table class="countries_list">
                            <tbody>`;

                    cloudWords.forEach(function(word) {
                        var percentage = totalWords > 0
                            ? Math.round((word.total / totalWords) * 100)
                            : 0;

                        tableHtml += `
                            <tr>
                                <td style="text-transform: uppercase;">
                                    ${word.palabra.toUpperCase()}: <b>${word.total}</b>
                                </td>
                                <td class="fs15 fw700 text-right">
                                    <span class="badge" style="float: right; background-color: #1ABB9C;">
                                        ${percentage}%
                                    </span>
                                </td>
                            </tr>`;
                    });

                    tableHtml += `</tbody></table>`;
                    $topWordsContent.append(tableHtml);
                }
            }
        });
    </script>
@stop
