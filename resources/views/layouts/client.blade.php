<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('admin/theme/images/logo/favicon.png') }}">

    <title>{{ config('app.name', 'Hangar Quaxar') }} - @yield('title')</title>

    <!-- Bootstrap -->
    <link href="{{URL::asset('user/resources/css/bootstrap.min.css')}}" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="{{URL::asset('user/resources/css/font-awesome.min.css')}}" rel="stylesheet">
    <!-- NProgress -->
    <link href="{{URL::asset('user/resources/css/nprogress.css')}}" rel="stylesheet">

    <link href="{{URL::asset('user/resources/css/bootstrap-progressbar-3.3.4.min.css')}}" rel="stylesheet">

    <!-- Datatables -->
    <link href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/datetime/1.5.1/css/dataTables.dateTime.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/buttons/2.3.6/css/buttons.dataTables.min.css" rel="stylesheet">
    <script type="text/javascript" src="https://unpkg.com/xlsx@0.15.1/dist/xlsx.full.min.js"></script>
    <script type="text/javascript" src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/buttons/2.3.6/js/dataTables.buttons.min.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.html5.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.print.min.js"></script>

    <script type="text/javascript" src="https://cdn.datatables.net/plug-ins/1.13.7/filtering/row-based/range_dates.js"></script>


    <!-- Custom Theme Style -->
    <link href="{{URL::asset('user/resources/css/custom.css')}}" rel="stylesheet">

    <style>
      .no-js #loader { display: none;  }
      .js #loader { display: block; position: absolute; left: 100px; top: 0; }
      .se-pre-con {
        position: fixed;
        left: 0px;
        top: 0px;
        width: 100%;
        height: 100%;
        z-index: 9999;
        background: url(<?php URL::asset('resources/images/preloader.gif') ?>) center no-repeat #fff;
      }
  </style>
</head>
<body class="nav-md">
    <div class="se-pre-con"></div>
    <div class="container body">
        <div class="main_container">
            <div class="col-md-3 left_col">
                <div class="left_col scroll-view">
                    @section('sidebar')
                    <div class="navbar nav_title" style="border: 0; text-align:center;">
                        <div class="company_pic">
                            <!-- Usé una imagen estática en lugar de la variable de sesión -->
                            @foreach($company_data as $company)
                            <img src="{{$company->UrlLogo}}" alt="..." class="img-circle company_img">
                        </div>
                        <a href="#" class="site_title"> <span>{{$company->name}}</span></a>
                    </div>
                        @endforeach
                    <div class="clearfix"></div>

                    <!-- Comenté la sección de perfil rápido -->

                    <!-- sidebar menu -->
                    <div id="sidebar-menu" class="main_menu_side hidden-print main_menu">
                        <div class="menu_section">
                            <ul class="nav side-menu">
                                <li><a href="{{ route('dashboard.home') }}"><i class="fa fa-hand-o-left" aria-hidden="true"></i> Dashboard</a></li>
                                <li>
                                    <a><i class="fa fa-database"></i> Datos de la Encuesta <span class="fa fa-chevron-down"></span></a>
                                    <ul class="nav child_menu">
                                        <li><a href="{{route('dashboard.data-sources.data-collected', $datasource->id)}}"><i class="fa fa-archive "></i> Datos Recolectados</a></li>
                                        <li><a href="{{route('dashboard.data-sources.selection-questions', $datasource->id)}}"><i class="fa fa-check-square "></i> Preguntas de opción</a></li>
                                        <li><a href="{{route('dashboard.data-sources.evaluation-questions', $datasource->id)}}"><i class="fa fa-star "></i> Preguntas de evaluación</a></li>
                                        <li><a href="{{route('dashboard.data-sources.comments', $datasource->id)}}"><i class="fa fa-comments "></i> Comentarios</a></li>
                                    </ul>
                                </li>
                                <li><a><i class="fa fa-table"></i> Reportes <span class="fa fa-chevron-down"></span></a>
                                    <ul class="nav child_menu">
                                        <li><a href="{{route('dashboard.data-sources.frecuency', $datasource->id)}}"><i class="fa fa-calendar "></i> Frecuencia</a></li>
                                        <li><a href="{{route('dashboard.data-sources.yearly', $datasource->id)}}"><i class="fa fa-calendar "></i> Crecimiento Mensual</a></li>
                                        <li><a href="{{route('dashboard.data-sources.perfil', $datasource->id)}}"><i class="fa fa-calendar "></i> Edad y Género</a></li>
                                        <li><a href="{{route('dashboard.data-sources.region', $datasource->id)}}"><i class="fa fa-calendar "></i> Geográfico</a></li>
                                        <li><a href="{{route('dashboard.data-sources.profession', $datasource->id)}}"><i class="fa fa-calendar "></i> Perfil Profesional</a></li>
                                        <li><a href="{{route('dashboard.data-sources.preferences', $datasource->id)}}"><i class="fa fa-calendar "></i> Intereses</a></li>
                                        <!-- <li><a href="{{ url('event/sucursal',['id'=>1]) }}"><i class="fa fa-calendar "></i> Sucursales</a></li> -->
                                    </ul>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <!-- /sidebar menu -->

                    <!-- Comenté la sección de botones de pie de página -->
                    @show()
                </div>
            </div>

            <!-- top navigation -->
            <div class="top_nav">
                <div class="nav_menu">
                    @section('nav_menu')
                    <nav>
                        <div class="nav toggle">
                            <a id="menu_toggle"><i class="fa fa-bars"></i></a>
                        </div>
                        <ul class="nav navbar-nav navbar-right">
                            <li class="">
                                <a href="javascript:;" class="user-profile dropdown-toggle border-aero profile_thumb" data-toggle="dropdown" aria-expanded="false">
                                    {{auth()->user()->name}}
                                    <span class=" fa fa-angle-down"></span>
                                </a>

                                <ul class="dropdown-menu dropdown-usermenu pull-right">
                                    <li><a href="{{route('dashboard.logout')}}"><i class="fa fa-sign-out pull-right"></i> Salir</a></li>
                                </ul>
                            </li>
                        </ul>
                    </nav>
                    @show()
                </div>
            </div>
            <!-- /top navigation -->

            <!-- page content -->
            <div class="right_col" role="main">
                <div class="">
                    @section('content')
                    <!-- Contenido de la página -->
                    @show()
                </div>
            </div>
            <!-- /page content -->

            <!-- footer content -->
            <footer>
                <div class="pull-right">
                    <a href="https://quaxar.com">Quaxar</a>
                </div>
                <div class="clearfix"></div>
            </footer>
            <!-- /footer content -->
        </div>
    </div>
</body>




@section('footer')
<!-- Include Date Range Picker -->
<script src="{{URL::asset('user/resources/js/moment.min.js')}}"></script>

<!-- ANGULAR-->
<script src="{{URL::asset('user/resources/app/angular.min.js')}}"></script>
<script src="{{URL::asset('user/resources/app/angular-ui-router.min.js')}}"></script>
<script src="{{URL::asset('user/resources/app/app.js')}}" ></script>
<script src="{{URL::asset('user/resources/app/clientService.js')}}" ></script>


<!-- jQuery -->
<script src="{{URL::asset('user/resources/js/jquery.min.js')}}"></script>
<!-- Bootstrap -->
<script src="{{URL::asset('user/resources/js/bootstrap.min.js')}}"></script>
<script src="{{URL::asset('user/resources/js/bootstrap-datepicker.js')}}" ></script>
<script src="{{URL::asset('user/resources/js/bootstrap-datepicker.es.js')}}" ></script>

<script src="{{URL::asset('user/resources/js/bootstrap-progressbar.min.js')}}"></script>
<!-- FastClick -->
<script src="{{URL::asset('user/resources/js/fastclick.js')}}"></script>
<!-- NProgress -->
<script src="{{URL::asset('user/resources/js/nprogress.js')}}"></script>
<!-- Chart.js -->
<script src="{{URL::asset('user/resources/js/Chart.min.js')}}"></script>
<!-- jQuery Sparklines -->
<script src="{{URL::asset('user/resources/js/jquery.sparkline.min.js')}}"></script>
<!-- Flot -->
<script src="{{URL::asset('user/resources/js/jquery.flot.js')}}"></script>
<script src="{{URL::asset('user/resources/js/jquery.flot.pie.js')}}"></script>
<script src="{{URL::asset('user/resources/js/jquery.flot.time.js')}}"></script>
<script src="{{URL::asset('user/resources/js/jquery.flot.stack.js')}}"></script>
<script src="{{URL::asset('user/resources/js/jquery.flot.resize.js')}}"></script>
<!-- Flot plugins -->
<script src="{{URL::asset('user/resources/js/jquery.flot.orderBars.js')}}"></script>
<script src="{{URL::asset('user/resources/js/jquery.flot.spline.min.js')}}"></script>
<script src="{{URL::asset('user/resources/js/curvedLines.js')}}"></script>

<script type="text/javascript" src="{{URL::asset('user/resources/js/jquery.jqplot.js')}}"></script>
<script type="text/javascript" src="{{URL::asset('user/resources/js/jqplot.highlighter.js')}}"></script>
<script type="text/javascript" src="{{URL::asset('user/resources/js/jqplot.cursor.js')}}"></script>
<script type="text/javascript" src="{{URL::asset('user/resources/js/jqplot.dateAxisRenderer.js')}}"></script>
<link rel="stylesheet" type="text/css" href="{{URL::asset('user/resources/css/jplot.css')}}" />

<!-- DateJS -->
<script src="{{URL::asset('user/resources/js/date.js')}}"></script>


<script type="text/javascript" src="{{URL::asset('user/resources/js/daterangepicker.js')}}"></script>
<link rel="stylesheet" type="text/css" href="{{URL::asset('user/resources/css/daterangepicker.css')}}" />

<script src="http://cdnjs.cloudflare.com/ajax/libs/modernizr/2.8.2/modernizr.js"></script>

<script src="{{URL::asset('user/resources/js/custom.js')}}"></script>

<!-- Datatables -->
<link href="{{URL::asset('user/resources/datatables/css/dataTables.bootstrap.min.css')}}" rel="stylesheet">
<link href="{{URL::asset('user/resources/datatables/css/buttons.bootstrap.min.css')}}" rel="stylesheet">
<link href="{{URL::asset('user/resources/datatables/css/fixedHeader.bootstrap.min.css')}}" rel="stylesheet">
<link href="{{URL::asset('user/resources/datatables/css/responsive.bootstrap.min.css')}}" rel="stylesheet">
<link href="{{URL::asset('user/resources/datatables/css/scroller.bootstrap.min.css')}}" rel="stylesheet">


<link href="{{URL::asset('user/resources/css/datepicker3.css')}}" rel="stylesheet">

<!-- Datatables -->
<script src="{{URL::asset('user/resources/datatables/js/jquery.dataTables.min.js')}}"></script>
<script src="{{URL::asset('user/resources/datatables/js/dataTables.bootstrap.min.js')}}"></script>
<script src="{{URL::asset('user/resources/datatables/js/dataTables.buttons.min.js')}}"></script>
<script src="{{URL::asset('user/resources/datatables/js/buttons.bootstrap.min.js')}}"></script>
<script src="{{URL::asset('user/resources/datatables/js/buttons.flash.min.js')}}"></script>
<script src="{{URL::asset('user/resources/datatables/js/buttons.html5.min.js')}}"></script>
<script src="{{URL::asset('user/resources/datatables/js/buttons.print.min.js')}}"></script>
<script src="{{URL::asset('user/resources/datatables/js/dataTables.keyTable.min.js')}}"></script>
<script src="{{URL::asset('user/resources/datatables/js/dataTables.responsive.min.js')}}"></script>
<script src="{{URL::asset('user/resources/datatables/js/dataTables.scroller.min.js')}}"></script>
<script src="{{URL::asset('user/resources/datatables/js/jszip.min.js')}}"></script>
<script src="{{URL::asset('user/resources/datatables/js/pdfmake.min.js')}}"></script>
<script src="{{URL::asset('user/resources/datatables/js/vfs_fonts.js')}}"></script>
<!-- Custom Theme Scripts
<script src="http://system.quaxarcustomerhangar.com/resources/js/custom.min.js"></script>-->

<script src="{{URL::asset('user/resources/js/calendar_es.js')}}"></script>

<!-- Fin de traduccion calendario-->


@show()

<script>
    $(document).ready(function() {
        $('.progress-bar').progressbar();

    });
</script>

<script>
   // Wait for window load
$(window).load(function() {
        $(".se-pre-con").fadeOut("slow");;
});
</script>



</body>

</html>
