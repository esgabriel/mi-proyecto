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
                        </div>
                    </div>

                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <!-- Professional Section -->
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <h3>Profesión</h3>
                        <div id="jobContent">
                            @if(count($registers_job) > 0)
                                <table
                                    id="tableJob"
                                    class="table table-striped table-bordered dt-responsive nowrap dataRegisters"
                                    cellspacing="0"
                                    width="100%">
                                    <thead>
                                        <tr>
                                            <th>Profesión</th>
                                            <th>Total</th>
                                            <th>%</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($registers_job as $job)
                                        <tr>
                                            <td>{{ $job->job }}</td>
                                            <td>{{ $job->jobs }}</td>
                                            <td>{{ $job->percentage }}%</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot id="tableJobFoot">
                                        <tr>
                                            <th>Total</th>
                                            <th id="total_jobs">{{ $totalJobs }}</th>
                                            <th id="total_percentage_jobs">{{ $totalPercentageJobs }}%</th>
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

                    <!-- Industry Section -->
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <h3>Giro de Negocio</h3>
                        <div id="industryContent">
                            @if(count($registers_industry) > 0)
                                <table
                                    id="tableIndustry"
                                    class="table table-striped table-bordered dt-responsive nowrap dataRegisters"
                                    cellspacing="0"
                                    width="100%">
                                    <thead>
                                        <tr>
                                            <th>Giro</th>
                                            <th>Total</th>
                                            <th>%</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($registers_industry as $industry)
                                        <tr>
                                            <td>{{ $industry->industry }}</td>
                                            <td>{{ $industry->industries }}</td>
                                            <td>{{ $industry->percentage }}%</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot id="tableIndustryFoot">
                                        <tr>
                                            <th>Total</th>
                                            <th id="total_industries">{{ $totalIndustries }}</th>
                                            <th id="total_percentage_industries">{{ $totalPercentageIndustries }}%</th>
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

                    <!-- Company Section -->
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <h3>Compañía</h3>
                        <div id="companyContent">
                            @if(count($registers_company) > 0)
                                <table
                                    id="tableCompany"
                                    class="table table-striped table-bordered dt-responsive nowrap dataRegisters"
                                    cellspacing="0"
                                    width="100%">
                                    <thead>
                                        <tr>
                                            <th>Compañía</th>
                                            <th>Total</th>
                                            <th>%</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($registers_company as $company)
                                        <tr>
                                            <td>{{ $company->company }}</td>
                                            <td>{{ $company->companies }}</td>
                                            <td>{{ $company->percentage }}%</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot id="tableCompanyFoot">
                                        <tr>
                                            <th>Total</th>
                                            <th id="total_companies">{{ $totalCompanies }}</th>
                                            <th id="total_percentage_companies">{{ $totalPercentageCompanies }}%</th>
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
            url: `/dashboard/data-sources/${id}/profession`,
            type: 'GET',
            data: {
                start_date: startDate,
                end_date: endDate,
                "_token": "{{ csrf_token() }}"
            },
            success: function (response) {

                $('#selectedRecords').text(response.selectedRecords + ' Registros');
                $('#startDate').text(response.startDateSelected);
                $('#endDate').text(response.endDateSelected);
                
                updateSection('jobContent', response.registers_job.length > 0, generateTableHtml(response.registers_job, 'Job'));
                updateSection('industryContent', response.registers_industry.length > 0, generateTableHtml(response.registers_industry, 'Industry'));
                updateSection('companyContent', response.registers_company.length > 0, generateTableHtml(response.registers_company, 'Company'));
            },
            error: function () {
                $('.x_content').prepend('<div class="alert alert-danger" role="alert"><p>Error al cargar los datos.</p><p>Por favor, intente nuevamente.</p></div>');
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
                        return 'Perfil Profesional ('+ startDate + ' - ' + endDate+') - Hangar Quaxar';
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
            const tableId = container.find('table').attr('id');
            initializeDataTable(`#${tableId}`);
        } else {
            container.html(`
                <div class="alert alert-info" role="alert">
                    <p>Actualmente, no hay datos disponibles del periodo seleccionado.</p>
                    <p>Por favor, verifique otros periodos.</p>
                </div>`);
        }
    }

    function generateTableHtml(data, type) {
        const tableId = `table${type}`;
        let rows = '';
        let total = 0;
        let totalPercentage = 0;
        
        const keys = {
            'Job': { singular: 'job', plural: 'jobs' },
            'Industry': { singular: 'industry', plural: 'industries' },
            'Company': { singular: 'company', plural: 'companies' }
        };
        const currentKey = keys[type];

        data.forEach(item => {
            rows += `
                <tr>
                    <td>${item[currentKey.singular]}</td>
                    <td>${item[currentKey.plural]}</td>
                    <td>${item.percentage}%</td>
                </tr>`;
            total += item[currentKey.plural];
            totalPercentage += item.percentage;
        });

        return `
            <table id="${tableId}" class="table table-striped table-bordered dt-responsive nowrap dataRegisters" cellspacing="0" width="100%">
                <thead>
                    <tr>
                        <th>${type === 'Job' ? 'Profesión' : (type === 'Industry' ? 'Giro' : 'Compañía')}</th>
                        <th>Total</th>
                        <th>%</th>
                    </tr>
                </thead>
                <tbody>${rows}</tbody>
                <tfoot>
                    <tr>
                        <th>Total</th>
                        <th>${total}</th>
                        <th>${totalPercentage}%</th>
                    </tr>
                </tfoot>
            </table>`;
    }
});
</script>

@stop
