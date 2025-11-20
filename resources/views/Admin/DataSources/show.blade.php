@extends('layouts.admin-company')
@section('title')
    Compañia: {{ $company->name }}
    </h1> <h1><span class="text-muted">
    {{ $data_source->name }}
    </span>
@endsection
@section('content')
            <div class="card">
                <div class="card-body">
                    <h1 class="text-center">Registros</h1>
                    <hr>
                    <table border="0" cellspacing="5" cellpadding="5">
                        <tbody><tr>
                            <td>Fecha inicio:</td>
                            <td><input type="text" id="min" name="min"></td>
                        </tr>
                        <tr>
                            <td>Fecha final:</td>
                            <td><input type="text" id="max" name="max"></td>
                        </tr>
                        </tbody></table>
                    <table class="table" id="dataRegisters">
                        <thead>
                        <tr>
                            @foreach($columns as $colum)
                                <th>{{$colum}}</th>
                            @endforeach
                        </tr>
                        </thead>
                        <tbody>
                            @foreach($registers as $register)
                                <tr>
                                @foreach($register as $attr => $value)
                                    @if($value !== null)
                                            <td>{{ $value }}</td>
                                        @else
                                        <td></td>
                                        @endif
                                @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <script type="application/javascript">
                $(document).ready(function () {
                    $.noConflict();
                    var minDate, maxDate;
                    // Custom filtering function which will search data in column four between two values
                    DataTable.ext.search.push(function (settings, data, dataIndex) {
                        var min = minDate.val();
                        var max = maxDate.val();
                        var date = new Date(data[4]);

                        if (
                            (min === null && max === null) ||
                            (min === null && date <= max) ||
                            (min <= date && max === null) ||
                            (min <= date && date <= max)
                        ) {
                            return true;
                        }
                        return false;
                    });

            // Create date inputs
                    minDate = new DateTime('#min', {
                        format: 'MMMM Do YYYY'
                    });
                    maxDate = new DateTime('#max', {
                        format: 'MMMM Do YYYY'
                    });

            // DataTables initialisation
                    var table =
                        $('#dataRegisters').DataTable({
                            scrollX: true,
                            dom: 'Blfrtip',
                            buttons: [
                                {
                                    extend: 'excel',
                                    text: 'Descargar datos',
                                    title: 'Reporte {{ $data_source->name }} ' + Date(Date.now()).toString()
                                }
                            ]
                        });

            // Refilter the table
                    $('#min, #max').on('change', function () {
                        table.draw();
                    });
                });
            </script>
@endsection
