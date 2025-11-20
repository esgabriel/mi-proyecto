@extends('layouts.user')

@section('content')
<div>
    <div class="row">
        <div class="col-12">
            <div class="x_panel">
                <div class="x_title">
                    <h2>Ruta - {{ $campaign->name }}</h2>
                    <div class="clearfix"></div>
                </div>

                <div class="row">
                    @foreach($tables as $table)
                        @if(!empty($table['recipients']))
                            <div class="col-md-6">
                                <div class="panel panel-default">
                                    <div class="panel-heading">
                                        <h3 class="panel-title">{{ $table['title'] }} 
                                            <span class="badge success">{{ $table['total'] }}</span></h3>
                                    </div>
                                    <div class="panel-body">
                                        <table class="table table-condensed table-hover table-striped datatable" style="width:100%;">
                                            <thead>
                                                <tr>
                                                    <th>Email</th>
                                                    <th>Fecha</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse($table['recipients'] as $recipient)
                                                    <tr>
                                                        <td class="left">{{ $recipient['email'] }}</td>
                                                        <td class="right">{{ \Carbon\Carbon::createFromTimestamp($recipient['created']->sec)->format('Y-m-d H:i') }}</td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="2" class="text-center">No hay registros para mostrar.</td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            @endif
                    @endforeach

                </div>
            </div>
        </div>
    </div>
</div>

    <script>
        $(document).ready(function() {
            $('.datatable').DataTable({
                dom: 'lfrtip',
                responsive: true,
                order: [[ 1, "desc" ]],
                language: {
                    search: "Buscar:",
                    lengthMenu: "Mostrar _MENU_ registros",
                    info: "Mostrando _START_ al _END_ de _TOTAL_ registros",
                    infoEmpty: "Mostrando 0 a 0 de 0 registros",
                    infoFiltered: "(filtrado de _MAX_ registros totales)",
                    zeroRecords: "No se encontraron resultados",
                    emptyTable: "No hay datos disponibles en la tabla",
                    paginate: {
                        first: "Primero",
                        previous: "Anterior",
                        next: "Siguiente",
                        last: "Último"
                    },
                },
            });
        });
    </script>
@stop