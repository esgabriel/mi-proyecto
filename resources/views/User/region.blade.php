@extends('layouts.client')

@section('content')
<div ng-controller="ctrlHome">
    <div class="page-title">
        <div class="title_left">
            <h3><i class="fa fa-database"></i> {{ $datasource->name }} </h3>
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
                        <div class="pull-right" >
                            <form action="" method="GET">
                                <button
                                    type="button"
                                    id="buscar-btn"
                                    class="btn btn-sm btn-primary"
                                    style="margin-left: 10px; margin-top: 3px;">
                                    Buscar
                                </button>
                                <div class="input-prepend input-group pull-left" style="width: 300px;">
                                    <span class="add-on input-group-addon">
                                        <i class="glyphicon glyphicon-calendar fa fa-calendar"></i>
                                    </span>
                                    <input type="text" id="reportrange" class="form-control">
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <!-- Country Section -->
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <h3>País</h3>
                        <div id="countryContent">
                            @if(count($registers_country) > 0)
                                <table
                                    id="tableCountry"
                                    class="table table-striped table-bordered dt-responsive nowrap dataRegisters"
                                    cellspacing="0"
                                    width="100%">
                                    <thead>
                                        <tr>
                                            <th>País</th>
                                            <th>Total</th>
                                            <th>%</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($registers_country as $data)
                                        <tr>
                                            <td>{{ $data->country }}</td>
                                            <td>{{ $data->countries }}</td>
                                            <td>{{ $data->percentage }}%</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot id="tableCountryFoot">
                                        <tr>
                                            <th>Total</th>
                                            <th id="total_countries">{{ $totalCountries }}</th>
                                            <th id="total_percentage_countries">{{ $totalPercentageCountries }}%</th>
                                        </tr>
                                    </tfoot>
                                </table>
                            @else
                                <div class="alert alert-info" role="alert">
                                    <p>Actualmente, no hay datos disponibles correspondientes al último mes.</p>
                                    <p>Por favor, verifique otros periodos.</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- State Section -->
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <h3>Estado</h3>
                        <div id="stateContent">
                            @if(count($registers_state) > 0)
                                <table
                                    id="tableState"
                                    class="table table-striped table-bordered dt-responsive nowrap dataRegisters"
                                    cellspacing="0"
                                    width="100%">
                                    <thead>
                                        <tr>
                                            <th>Estado</th>
                                            <th>Total</th>
                                            <th>%</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($registers_state as $data)
                                        <tr>
                                            <td>{{ $data->state }}</td>
                                            <td>{{ $data->states }}</td>
                                            <td>{{ $data->percentage }}%</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot id="tableStateFoot">
                                        <tr>
                                            <th>Total</th>
                                            <th id="total_states">{{ $totalStates }}</th>
                                            <th id="total_percentage_states">{{ $totalPercentageStates }}%</th>
                                        </tr>
                                    </tfoot>
                                </table>
                            @else
                                <div class="alert alert-info" role="alert">
                                    <p>Actualmente, no hay datos disponibles correspondientes al último mes.</p>
                                    <p>Por favor, verifique otros periodos.</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- City Section -->
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <h3>Ciudad</h3>
                        <div id="cityContent">
                            @if(count($registers_city) > 0)
                                <table
                                    id="tableCity"
                                    class="table table-striped table-bordered dt-responsive nowrap dataRegisters"
                                    cellspacing="0"
                                    width="100%">
                                    <thead>
                                        <tr>
                                            <th>Ciudad</th>
                                            <th>Total</th>
                                            <th>%</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($registers_city as $data)
                                        <tr>
                                            <td>{{ $data->city }}</td>
                                            <td>{{ $data->cities }}</td>
                                            <td>{{ $data->percentage }}%</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot id="tableCityFoot">
                                        <tr>
                                            <th>Total</th>
                                            <th id="total_cities">{{ $totalCities }}</th>
                                            <th id="total_percentage_cities">{{ $totalPercentageCities }}%</th>
                                        </tr>
                                    </tfoot>
                                </table>
                            @else
                                <div class="alert alert-info" role="alert">
                                    <p>Actualmente, no hay datos disponibles correspondientes al último mes.</p>
                                    <p>Por favor, verifique otros periodos.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Hidden Input -->
<div>
    <input type="hidden" id="datasource_id" value="{{ $datasource->id }}">
</div>
@stop

@section('footer')
@parent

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

    $('.dataRegisters').each(function () {
        initializeDataTable(`#${$(this).attr('id')}`);
    });

    $('#buscar-btn').on('click', function () {
        const picker = $('#reportrange').data('daterangepicker');
        const startDate = picker.startDate.format('YYYY-MM-DD');
        const endDate = picker.endDate.format('YYYY-MM-DD');
        const id = $('#datasource_id').val();

        $.ajax({
            url: `/dashboard/data-sources/${id}/region`,
            type: 'GET',
            data: {
                start_date: startDate,
                end_date: endDate,
                "_token": "{{ csrf_token() }}"
            },
            success: function (response) {

                $('#startDate').text(response.startDateSelected);
                $('#endDate').text(response.endDateSelected);
                $('#selectedRecords').text(response.selectedRecords + ' Registros');

                updateSection('countryContent', response.registers_country.length > 0, 
                generateTableHtml(response.registers_country, 'Country', 
                response.totalCountries, response.totalPercentageCountries));

                updateSection('stateContent', response.registers_state.length > 0, 
                generateTableHtml(response.registers_state, 'State', 
                response.totalStates, response.totalPercentageStates));

                updateSection('cityContent', response.registers_city.length > 0, 
                generateTableHtml(response.registers_city, 'City', 
                response.totalCities, response.totalPercentageCities));
            },
            error: function () {
                $('.x_content').prepend(
                    '<div class="alert alert-danger" role="alert">' +
                        '<p>Error al cargar los datos.</p>' +
                        '<p>Por favor, intente nuevamente.</p>' +
                    '</div>'
                );
            }
        });
    });

    function initializeDataTable(tableId) {
        return $(tableId).DataTable({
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
                        return 'Geográfico (' + startDate + ' - ' + endDate + ') - Hangar Quaxar';
                    }
                }
            ],
            language: tbl_lang,
            destroy: true
        });
    }

    function updateSection(containerId, hasData, content) {
        const container = $(`#${containerId}`);
        container.empty();

        if (hasData) {
            container.html(content);
            initializeDataTable(`#${containerId} table`);
        } else {
            container.html(
                '<div class="alert alert-info" role="alert">' +
                    '<p>Actualmente, no hay datos disponibles del periodo seleccionado.</p>' +
                    '<p>Por favor, verifique otros periodos.</p>' +
                '</div>'
            );
        }
    }

    function generateTableHtml(data, type, totalCount, totalPercentage) {
        const tableId = `table${type}`;
        const typeTranslations = {
            'Country': 'País',
            'State': 'Estado',
            'City': 'Ciudad'
        };
        const translatedType = typeTranslations[type] || type;
        let rows = '';

        data.forEach(item => {
            const lowerType = type.toLowerCase();
            const valueField = lowerType === 'country' ? 'countries' :
                               lowerType === 'state' ? 'states' : 'cities';
            rows += `
                <tr>
                    <td>${item[lowerType]}</td>
                    <td>${item[valueField]}</td>
                    <td>${item.percentage}%</td>
                </tr>`;
        });

        return `
            <table id="${tableId}" class="table table-striped table-bordered dt-responsive nowrap dataRegisters" cellspacing="0" width="100%">
                <thead>
                    <tr>
                        <th>${translatedType}</th>
                        <th>Total</th>
                        <th>%</th>
                    </tr>
                </thead>
                <tbody>
                    ${rows}
                </tbody>
                <tfoot>
                    <tr>
                        <th>Total</th>
                        <th id="total_${type.toLowerCase()}s">${totalCount}</th>
                        <th id="total_percentage_${type.toLowerCase()}s">${totalPercentage}%</th>
                    </tr>
                </tfoot>
            </table>`;
    }
});
</script>

@stop
