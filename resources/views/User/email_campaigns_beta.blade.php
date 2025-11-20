@extends('layouts.user')

@section('content')

    <div>
        <div class="row">
            <div class="col-12">
                <div class="x_panel">
                    <div class="x_title">
                        <h2>Filtros</h2>
                        <div class="clearfix"></div>
                    </div>
                    <div class="x_content">
                        <form action="" class="form-horizontal form-label-left" method="GET">
                            <div class="col-md-6 col-sm-6 col-xs-12 form-group">
                                <span class="select2 select2-container select2-container--default" dir="ltr" style="width: 700px;"><span class="selection"><span class="select2-selection select2-selection--multiple" role="combobox" aria-haspopup="true" aria-expanded="false" tabindex="-1"><ul class="select2-selection__rendered"><li class="select2-search select2-search--inline"><input class="select2-search__field" type="search" tabindex="0" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" role="textbox" aria-autocomplete="list" placeholder="Rutas" style="width: 777px;"></li></ul></span></span><span class="dropdown-wrapper" aria-hidden="true"></span></span>
                            </div>
                            <div class="col-md-4 col-sm-4 col-xs-12 form-group">
                                <div class="input-prepend input-group pull-left">
                                    <span class="add-on input-group-addon"><i class="glyphicon glyphicon-calendar fa fa-calendar"></i></span>
                                    <input type="text" id="reportrange" class="form-control" value="2023-01-01 - 2023-01-31">
                                    <input type="hidden" id="start" value="2023-01-01" name="start">
                                    <input type="hidden" id="end" value="2023-01-31" name="end">
                                </div>
                            </div>
                            <div class="col-md-2 col-sm-2  form-group">
                                <div class="form-group">
                                    <button class="btn btn-primary">Buscar</button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="row">
                        <div class="col-lg-12">
                            <div class="panel panel-default">
                                <div class="panel-heading">
                                    <h3 class="panel-title">Campañas</h3>
                                </div>
                                <div class="panel-body">
                                    <table class="table table-condensed table-hover table-striped">
                                        <thead>
                                            <tr>
                                                <th>Subject</th>
                                                <th>Enviada</th>
                                                <th>Enviados</th>
                                                <th>Entregados</th>
                                                <th>Abiertos</th>
                                                <th>Clicks</th>
                                                <th>Desuscritos</th>
                                                <th>Acción</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td style="text-align: left;">Medical Concierge: Exclusivo para clientes Mastercard</td>
                                                <td>2023-01-01</td>
                                                <td>0</td>
                                                <td>0</td>
                                                <td>1</td>
                                                <td>0</td>
                                                <td>0</td>
                                                <td><a href="#" class="btn btn-success btn-xs">Detalle</a></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-12">
                            <div class="panel panel-default">
                                <div class="panel-heading">
                                    <h3 class="panel-title">Resumen de aperturas por día</h3>
                                </div>
                                <div class="panel-body">
                                    <div class="demo-container">
                                        <div id="line_open" class="demo-placeholder"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <div class="panel panel-default">
                                <div class="panel-heading">
                                    <h3 class="panel-title">Entregados: <strong>0</strong></h3>
                                </div>
                                <div class="panel-body">
                                    <div class="">
                                        <div class="demo-container">
                                            <div id="chart1" class="demo-placeholder"></div>
                                        </div>
                                    </div>
                                    <table class="table table-striped">
                                        <tr>
                                            <td>
                                                <i class="fa fa-square green"></i> Abiertos
                                            </td>
                                            <td>1</td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <i class="fa fa-square red"></i> No abiertos
                                            </td>
                                            <td>-1</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <div class="panel panel-default">
                                <div class="panel-heading">
                                    <h3 class="panel-title">Plataformas</h3>
                                </div>
                                <div class="panel-body">
                                    <div class="">
                                        <div class="demo-container">
                                            <div id="chart2" class="demo-placeholder"></div>
                                        </div>
                                    </div>
                                    <table class="table table-striped">
                                        <tr>
                                            <td>
                                                <i class="fa fa-square blue"></i> Celular
                                            </td>
                                            <td>0</td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <i class="fa fa-square red"></i> PC
                                            </td>
                                            <td>1</td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <i class="fa fa-square green"></i> Web
                                            </td>
                                            <td>0</td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <i class="fa fa-square purple"></i> Tablet
                                            </td>
                                            <td>0</td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <i class="fa fa-square aero"></i> Otros
                                            </td>
                                            <td>0</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <div class="panel panel-default">
                                <div class="panel-heading">
                                    <h3 class="panel-title">Resumen de la campaña</h3>
                                </div>
                                <div class="panel-body">
                                    <table class="table table-striped">
                                        <tr>
                                            <td><strong>Emails enviados:</strong></td>
                                            <td>0</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Emails entregados:</strong></td>
                                            <td>0</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Emails no entregados:</strong></td>
                                            <td>0</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Total de aperturas:</strong></td>
                                            <td>1</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Última apertura:</strong></td>
                                            <td>2023-01-01 12:00 pm</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Clicks únicos:</strong></td>
                                            <td>0</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Aperturas únicas:</strong></td>
                                            <td>1</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Último click:</strong></td>
                                            <td>N/A</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6 col-md-4 col-sm-6 col-xs-12">
                            <div class="panel panel-default">
                                <div class="panel-heading">
                                    <h3 class="panel-title">Reporte de liks &nbsp; &nbsp; &nbsp; &nbsp;<strong>Clicks torales: 2</strong> &nbsp; &nbsp; &nbsp; <strong>Clicks únicos: 0</strong></h3>
                                </div>
                                <div class="panel-body">
                                    <table class="table table-striped">
                                        <tr>
                                            <td><strong>Links (URL)</strong></td>
                                            <td><center><strong>Unique</strong></center></td>
                                            <td><center><strong>Total</strong></center></td>
                                        </tr>
                                        <tr>
                                            <td>https://example.com/link1</td>
                                            <td><center>100</center></td>
                                            <td><center>150</center></td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-4 col-sm-6 col-xs-12">
                            <div class="panel panel-default">
                                <div class="panel-heading">
                                    <h3 class="panel-title">Últimos abiertos</h3>
                                </div>
                                <div class="panel-body">
                                    <table class="table table-striped">
                                        <tr>
                                            <th>Email</th>
                                            <th>Fecha</th>
                                        </tr>
                                        <tr>
                                            <td>john.doe@example.com</td>
                                            <td>2023-01-01 10:30 am</td>
                                        </tr>
                                        <tr>
                                            <td>jane.smith@example.com</td>
                                            <td>2023-01-02 02:45 pm</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection