<!DOCTYPE html>
<html lang="en" ng-app="appReportes">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <!-- Meta, title, CSS, favicons, etc. -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('admin/theme/images/logo/favicon.png') }}">

    <title>{{ config('app.name', 'Hangar Quaxar') }} - @yield('title')</title>

    <!-- Styles -->

    <!-- Bootstrap -->
    <link href="{{ URL::asset('user/resources/css/bootstrap.min.css') }}" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="{{ URL::asset('user/resources/css/font-awesome.min.css') }}" rel="stylesheet">
    <!-- NProgress -->
    <link href="{{ URL::asset('user/resources/css/nprogress.css') }}" rel="stylesheet">
    <link href="{{ URL::asset('user/resources/css/bootstrap-progressbar-3.3.4.min.css') }}" rel="stylesheet">

    <!-- select 2-->
    <link href="{{ URL::asset('user/resources/css/select2.css') }}" rel="stylesheet">
    <!-- Custom Theme Style -->
    <link href="{{ URL::asset('user/resources/css/custom.css') }}" rel="stylesheet">

    <!-- jQuery -->
    <script src="{{ URL::asset('user/resources/js/jquery.min.js') }}"></script>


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

    <style>
        /* Paste this css to your style sheet file or under head tag */
        /* This only works with JavaScript,
        if it's not present, don't show loader */
        .no-js #loader {
            display: none;
        }

        .js #loader {
            display: block;
            position: absolute;
            left: 100px;
            top: 0;
        }

        .se-pre-con {
            position: fixed;
            left: 0px;
            top: 0px;
            width: 100%;
            height: 100%;
            z-index: 9999;
            background: url() center no-repeat #fff;
        }
    </style>

</head>

    <body class="nav-md">
        <div class="se-pre-con"></div>
        <div class="container body">
            <div class="main_container">
                <div class="col-md-3 left_col">
                    <div class="left_col scroll-view">
                        <div class="navbar nav_title" style="border: 0; text-align:center;">
                            <div class="company_pic">
                                @foreach($company_data as $company)
                                <img src="{{$company->UrlLogo}}" alt="..." class="img-circle company_img">
                            </div>
                            <a href="#" class="site_title">
                                <span>
                                    {{$company->name}}
                                    @endforeach
                                </span>
                            </a>
                        </div>

                        <div class="clearfix"></div>

                        <!-- menu profile quick info -->
                        <div class="profile">
                            <div class="profile_pic">
                                <!--<img src="" alt="..." class="img-circle profile_img">-->
                                <br>
                            </div>

                            <div class="profile_info">
                                <span>Bienvenido (a)</span>
                                <a href="#">
                                    <h2>{{auth()->user()->name}}</h2>
                                </a>
                                <a href="{{route('dashboard.logout')}}"
                                   style="color: #fff; cursor: pointer;"><i class="fa fa-sign-out"></i> Salir</a>
                            </div>
                        </div>
                        <!-- /menu profile quick info -->


                        <!-- sidebar menu -->
                        <div id="sidebar-menu" class="main_menu_side hidden-print main_menu">

                            <div class="menu_section">
                                <hr>
                                @if(isset($btnBack))
                                    <ul class="nav side-menu">
                                        <li><a href="{{ route('dashboard.home') }}"><i class="fa fa-hand-o-left" aria-hidden="true"></i> Dashboard</a></li>

                                    </ul>
                                @endif
                                <h3><i class="fa fa-database"></i> Medios de Captaci&oacute;n </h3>
                                <ul class="nav side-menu">
                                    <li><a>Encuestas <span class="fa fa-chevron-down"></span></a>
                                        <ul class="nav child_menu">
                                            @foreach($surveys_list as $survey)
                                                <li><a
                                                        href="/dashboard/data-sources/{{$survey->id}}/data-collected">{{$survey->name}}</a></li>
                                            @endforeach
                                        </ul>
                                    </li>
                                    <li><a>Wi-fi <span class="fa fa-chevron-down"></span></a>
                                        <ul class="nav child_menu">
                                            @foreach($wifi_list as $wifi)
                                                <li><a
                                                        href="/dashboard/data-sources/{{$wifi->id}}/data-collected">{{$wifi->name}}</a></li>
                                            @endforeach
                                        </ul>
                                    </li>
                                    <li><a>API <span class="fa fa-chevron-down"></span></a>
                                        <ul class="nav child_menu">
                                            @foreach($api_list as $api)
                                                <li><a
                                                        href="/dashboard/data-sources/{{$api->id}}/data-collected">{{$api->name}}</a></li>
                                            @endforeach
                                        </ul>
                                    </li>
                                    <li><a>Historico <span class="fa fa-chevron-down"></span></a>
                                        <ul class="nav child_menu">
                                            @foreach($legacy_list as $legacy)
                                                <li><a
                                                        href="/dashboard/data-sources/{{$legacy->id}}/data-collected">{{$legacy->name}}</a></li>
                                            @endforeach
                                        </ul>
                                    </li>
                                </ul>
                            </div>

                            <!-- Menu Servicios de calidad -->

                            <div class="menu_section">
                                <hr>
                                <ul class="nav side-menu">
                                    <li class=''><a><i class="fa fa-star"></i> Calidad del servicio <span
                                                class="fa fa-chevron-down"></span></a>
                                        <ul class='nav child_menu' style=''>
                                            <!--<li class=''><a href="http://system.quaxarcustomerhangar.com/quality?start=2023-11-01&amp;end=2023-11-22">Inicio</a></li>
                                            <li class=''><a href="http://system.quaxarcustomerhangar.com/quality/personal?start=2023-11-01&amp;end=2023-11-22">Personal</a></li>-->
                                            <li class=''><a href="{{route('dashboard.service', $dateParams)}}"
                                                            class="date-link"
                                                            data-base="{{ route('dashboard.service') }}">Preguntas
                                                    de evaluaci&oacute;n</a></li>
                                            <li class=''><a
                                                    href="{{route('dashboard.questions-selection', $dateParams)}}"
                                                    class="date-link"
                                                data-base="{{route('dashboard.questions-selection')}}">Preguntas
                                                    de selecci&oacute;n</a></li>
                                            <li class=''><a>Comparativo de encuestas<span
                                                        class="fa fa-chevron-down"></span></a>
                                                <ul class="nav child_menu" style=''>
                                                    <li class='sub_menu'>
                                                        <a
                                                            href="{{route('dashboard.compare-questions', $dateParams)}}"
                                                            class="date-link"
                                                            data-base="{{route('dashboard.compare-questions')}}"
                                                        >Preguntas
                                                            de calidad</a>
                                                    </li>
                                                    <!--<li>
                                                    <a href="http://system.quaxarcustomerhangar.com/quality/historic/questions?start=2023-11-01&amp;end=2023-11-22">Hist&oacute;rico calidad</a>
                                                    </li>
                                                    <li>
                                                    <a href="http://system.quaxarcustomerhangar.com/quality/historic/compare?start=2023-11-01&amp;end=2023-11-22">Hist&oacute;rico comparativo</a>
                                                    </li>-->
                                                </ul>
                                            </li>
                                            <!--<li class=''><a href="http://system.quaxarcustomerhangar.com/quality/comments/questions?start=2023-11-01&amp;end=2023-11-22">Comentarios</a></li>-->
                                            <li class=''><a
                                                    href="{{route('dashboard.contact', $dateParams)}}"
                                                    class="date-link"
                                                    data-base="{{route('dashboard.contact')}}">Contactos</a>
                                            </li>
                                        </ul>
                                    </li>
                                </ul>
                            </div>

                            <div class="menu_section">
                                <hr>
                                <ul class="nav side-menu">

                                    <li class=''><a><i class="fa fa-line-chart"></i> Marketing <span
                                                class="fa fa-chevron-down"></span></a>
                                        <ul class="nav child_menu" style=''>
                                            <li class=''>
                                                <a href="{{ route('dashboard.email-campaigns', $dateParams) }}"
                                                   class="date-link"
                                                   data-base="{{ route('dashboard.email-campaigns') }}"> Campañas de Email </a>
                                            </li>
                                            <li class=''>
                                                <a href="{{ route('dashboard.automatic', $dateParams) }}"
                                                   class="date-link"
                                                   data-base="{{ route('dashboard.automatic') }}"> Rutas automáticas </a>
                                            </li>
                                            <li class=''><a
                                                    href="{{ route('dashboard.surveys', $dateParams) }}"
                                                    class="date-link"
                                                    data-base="{{ route('dashboard.surveys') }}">Encuestas</a>
                                            </li>
                                            <li class=''><a
                                                    href="{{ route('dashboard.wifi', $dateParams) }}"
                                                    class="date-link"
                                                    data-base="{{ route('dashboard.wifi') }}">Wi-Fi</a>
                                            </li>
                                        </ul>
                                    </li>
                                </ul>
                            </div>

                            <!-- Menu Retorno de Inversión

                                <div class="menu_section">
                                <hr>
                                <ul class="nav side-menu">
                                <li class=''><a><i class="fa fa-refresh"></i> Retorno de inversi&oacute;n<span class="fa fa-chevron-down"></span></a>
                                <ul class="nav child_menu" style=''>
                                <li class=''><a href="http://system.quaxarcustomerhangar.com/frequency/database">Base de datos <span class="label label-success">new</span></a></li>
                                <li class=''><a href="http://system.quaxarcustomerhangar.com/frequency/surveys">Encuestas <span class="label label-success">new</span></a></li>
                                <li class=''><a href="http://system.quaxarcustomerhangar.com/frequency/facebook">Facebook <span class="label label-danger">beta</span></a></li>
                                <li class=''><a href="http://system.quaxarcustomerhangar.com/frequency/email_marketing">Email Marketing <span class="label label-warning">Beta</span></a></li>
                                <li class=''><a href="http://system.quaxarcustomerhangar.com/frequency/usual_costumers">Clientes frecuentes <span class="label label-success">new</span></a></li>
                                <li class=''><a href="http://system.quaxarcustomerhangar.com/frequency_breakdown" >Desglose de frecuencia <span class="label label-success">new</span></a></li>
                                </ul>
                                </li>
                                </ul>
                                </div>-->

                                                    <!-- <div class="menu_section">
                                <hr>
                                <ul class="nav side-menu">
                                <li>
                                <a href="http://system.quaxarcustomerhangar.com/frecuency"> <i class="fa fa-refresh"></i> Retorno de inversion </a>
                                </li>
                                </ul>
                                </div>

                                Se oculto temporalmente el enlace para las politicas de privacidad
                                <div class="menu_section">
                                <ul class="nav side-menu">
                                <li>
                                <a href="http://system.quaxarcustomerhangar.com/privacy">
                                <i class="fa fa-shield"></i>
                                Politica de Privacidad
                                </a>
                                </li>
                                </ul>
                                </div>
                                termina policitas de privacidad -->

                        </div>
                        <!-- /sidebar menu -->

                    </div>
                </div>

                <!-- top navigation -->
                <div class="top_nav">
                    <div class="nav_menu">
                        <nav ng-controller="ctrlHome" class="nav_m">
                            <div class="nav toggle">
                                <a id="menu_toggle"><i class="fa fa-bars"></i></a>
                            </div>
                            <ul class="nav navbar-nav navbar-right">

                                <!-- li style="padding:18px 15px 12px; font-size: 16px;" ><label for="">2023-11-01 - 2023-11-22</label> </li>-->
                            </ul>

                        </nav>
                    </div>
                </div>
                <!-- /top navigation -->

                <!-- page content -->
                <div class="right_col" role="main">
                    <div class="row" ng-controller="dashboardCtrl">

                        @yield('content')

                    </div><!-- end row pral-->
                    <!-- marca el fin del controlallor> -->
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



        <!-- Bootstrap -->
        <script src="{{ URL::asset('user/resources/js/bootstrap.min.js') }}"></script>
        <script src="{{ URL::asset('user/resources/js/bootstrap-progressbar.min.js') }}"></script>
        <!-- FastClick -->
        <script src="{{ URL::asset('user/resources/js/fastclick.js') }}"></script>
        <!-- NProgress -->
        <script src="{{ URL::asset('user/resources/js/nprogress.js') }}"></script>
        <!-- Include Date Range Picker -->
        <script src="{{ URL::asset('user/resources/js/moment.min.js') }}"></script>
        <!-- Chart.js -->
        <script src="{{ URL::asset('user/resources/js/Chart.min.js') }}"></script>
        <!-- Chart.js adapter for Moment.js -->
        <script src="https://cdn.jsdelivr.net/npm/chartjs-adapter-moment@^1.0.0"></script>
        <!-- jQuery Sparklines -->
        <script src="{{ URL::asset('user/resources/js/jquery.sparkline.min.js') }}"></script>
        <!-- Flot -->
        <script src="{{ URL::asset('user/resources/js/jquery.flot.js') }}"></script>
        <script src="{{ URL::asset('user/resources/js/jquery.flot.pie.js') }}"></script>
        <script src="{{ URL::asset('user/resources/js/jquery.flot.time.js') }}"></script>
        <script src="{{ URL::asset('user/resources/js/jquery.flot.stack.js') }}"></script>
        <script src="{{ URL::asset('user/resources/js/jquery.flot.resize.js') }}"></script>
        <!-- Flot plugins -->
        <script src="{{ URL::asset('user/resources/js/jquery.flot.orderBars.js') }}"></script>
        <script src="{{ URL::asset('user/resources/js/jquery.flot.spline.min.js') }}"></script>
        <script src="{{ URL::asset('user/resources/js/curvedLines.js') }}"></script>

        <!-- select 2 -->
        <script src="{{ URL::asset('user/resources/js/select2.full.min.js') }}"></script>

        <script type="text/javascript" src="{{ URL::asset('user/resources/js/jquery.jqplot.js') }}"></script>
        <script type="text/javascript" src="{{ URL::asset('user/resources/js/jqplot.barRenderer.js') }}"></script>
        <script type="text/javascript" src="{{ URL::asset('user/resources/js/jqplot.pieRender.js') }}"></script>
        <script type="text/javascript" src="{{ URL::asset('user/resources/js/jqplot.donutRenderer.js') }}"></script>
        <script type="text/javascript" src="{{ URL::asset('user/resources/js/jqplot.highlighter.js') }}"></script>
        <script type="text/javascript" src="{{ URL::asset('user/resources/js/jqplot.cursor.js') }}"></script>
        <script type="text/javascript" src="{{ URL::asset('user/resources/js/jqplot.dateAxisRenderer.js') }}"></script>
        <script type="text/javascript" src="{{ URL::asset('user/resources/js/jqplot.categoryAxisRenderer.js') }}"></script>
        <script type="text/javascript" src="{{ URL::asset('user/resources/js/jqplot.pointLabels.js') }}"></script>
        <link rel="stylesheet" type="text/css" href="{{ URL::asset('user/resources/css/jplot.css') }}" />
        <!-- DateJS -->
        <script src="{{ URL::asset('user/resources/js/date.js') }}"></script>
        <script type="text/javascript" src="{{ URL::asset('user/resources/js/daterangepicker.js') }}"></script>
        <link rel="stylesheet" type="text/css" href="{{ URL::asset('user/resources/css/daterangepicker.css') }}" />

        <script src="https://cdnjs.cloudflare.com/ajax/libs/modernizr/2.8.2/modernizr.js"></script>
        <script src="{{ URL::asset('user/resources/js/custom.js') }}"></script>
        <!-- ANGULAR-->
        <script src="{{ URL::asset('user/resources/app/angular.min.js') }}"></script>
        <script src="{{ URL::asset('user/resources/app/angular-ui-router.min.js') }}"></script>
        <script src="{{ URL::asset('user/resources/app/app.js') }}"></script>
        <script src="{{ URL::asset('user/resources/app/clientService.js') }}"></script>

        <!-- Datatables -->
        <link href="{{URL::asset('user/resources/datatables/css/dataTables.bootstrap.min.css')}}" rel="stylesheet">
        <link href="{{URL::asset('user/resources/datatables/css/buttons.bootstrap.min.css')}}" rel="stylesheet">
        <link href="{{URL::asset('user/resources/datatables/css/fixedHeader.bootstrap.min.css')}}" rel="stylesheet">
        <link href="{{URL::asset('user/resources/datatables/css/responsive.bootstrap.min.css')}}" rel="stylesheet">
        <link href="{{URL::asset('user/resources/datatables/css/scroller.bootstrap.min.css')}}" rel="stylesheet">

        <!-- Custom Theme Scripts
        <script src="http://system.quaxarcustomerhangar.com/resources/js/custom.min.js"></script>-->
        <!-- inicio traduccion calendario-->
        <script src="{{ URL::asset('user/resources/js/calendar_es.js') }}"></script>
        <!-- Fin de traduccion calendario-->
        <script>
            $(document).ready(function() {
                $('.progress-bar').progressbar();

            });
        </script>


        <script>
            $(document).ready(function() {
                $('.progress-bar').progressbar();
                var table = $('#dataContacts').DataTable({
                    responsive: false,
                    dom: 'Bfrtip',
                    buttons: [
                        'copy', 'csv', 'excel', 'pdf'
                    ],
                    language: tbl_lang,
                });


            });
        </script>

        <!-- Impresines Chart -->
        <script>
            $(document).ready(function() {

                var labels = [];
                var data = [];
                var backgroundColor = [];
                var hoverBackgroundColor = []
                labels.push("Wi-Fi");
                data.push(11550);
                backgroundColor.push("#9B59B6");
                hoverBackgroundColor.push("#B370CF");
                labels.push("Emails");
                data.push(3054);
                backgroundColor.push("#3498DB");
                hoverBackgroundColor.push("#49A9EA");
                labels.push("Encuestas");
                data.push(426);
                backgroundColor.push("#BDC3C7");
                hoverBackgroundColor.push("#CFD4D8");
                labels.push("F. Ads");
                data.push(0);
                backgroundColor.push("#26B99A");
                hoverBackgroundColor.push("#36CAAB");
                new Chart(document.getElementById("impresiones_chart"), {
                    type: 'doughnut',
                    tooltipFillColor: "rgba(51, 51, 51, 0.55)",
                    data: {
                        labels: labels,
                        datasets: [{
                            data: data,
                            backgroundColor: backgroundColor,
                            hoverBackgroundColor: hoverBackgroundColor
                        }]
                    },
                    options: {
                        legend: false,
                        responsive: false
                    }
                });



                /*Interacciones*/
                labels = [];
                data = [];
                backgroundColor = [];
                hoverBackgroundColor = []
                labels.push("Wi-Fi");
                data.push(5775);
                backgroundColor.push("#9B59B6");
                hoverBackgroundColor.push("#B370CF");
                labels.push("Emails");
                data.push(358);
                backgroundColor.push("#3498DB");
                hoverBackgroundColor.push("#49A9EA");
                labels.push("Encuestas");
                data.push(142);
                backgroundColor.push("#BDC3C7");
                hoverBackgroundColor.push("#CFD4D8");
                labels.push("F. Ads");
                data.push(0);
                backgroundColor.push("#26B99A");
                hoverBackgroundColor.push("#36CAAB");
                new Chart(document.getElementById("interacciones_chart"), {
                    type: 'doughnut',
                    tooltipFillColor: "rgba(51, 51, 51, 0.55)",
                    data: {
                        labels: labels,
                        datasets: [{
                            data: data,
                            backgroundColor: backgroundColor,
                            hoverBackgroundColor: hoverBackgroundColor
                        }]
                    },
                    options: {
                        legend: false,
                        responsive: false
                    }
                });

            });
        </script>
        <!-- /Impresiones Chart -->

        <script>
            angular.module('appReportes.controllers', [])
                .controller('ctrlHome', function($scope) {
                    $('#dataRegisters').DataTable({
                        //columns:columns,
                        //data:dataSet,
                        "bSort": false,
                        responsive: true,
                        dom: 'Bfrtip',
                        buttons: [
                            'copy', 'csv', 'excel', 'pdf'
                        ],
                        "language": tbl_lang,
                    });
                    $('#dataRegistersFace').DataTable({
                        //columns:columns,
                        //data:dataSet,
                        //"bSort": false,
                        order: [[0, "desc"], [3, "desc"]],
                        responsive: true,
                        dom: 'Bfrtip',
                        buttons: [
                            'copy', 'csv', 'excel', 'pdf'
                        ],
                        "language": tbl_lang,
                    });


                    lineGraphics();
                    /*Init*/
                    chartHours();
                    chartWeek();
                    chartLine();

                })
                .controller('dashboardCtrl', function($scope) {
                    $scope.frecuency_detail = [];
                    $(".btn_frecuency_detail").click(function() {
                        var $data = $(this).attr('data-rel');
                        $scope.setFrecuencyDetail(JSON.parse($data.replace(/&quot;/g, '"')));
                    });

                    $scope.setFrecuencyDetail = function($data) {
                        $scope.frecuency_detail = $data;
                        $scope.$apply()
                        $("#modal_detail").modal("show");
                    };

                    $scope.params = {};
                    var cb = function(start, end) {
                        $("#start").val(start.format('YYYY-MM-DD'));
                        $("#end").val(end.format('YYYY-MM-DD'));
                    };

                    $scope.parseDate = function($date_str) {
                        return moment.unix($date_str.sec).format("DD/MM/YYYY h:mm a");
                    }
                })
                .controller('FacebookHome', function ($scope) {
                    $scope.detail = {};
                    $('#dataRegistersFace').on('click', ".btn_detail", function () {
                        var $btn = $(this);
                        var data = $btn.attr('data-rel');
                        $scope.setDetail(JSON.parse(data.replace(/&quot;/g, '"')));

                    });
                    $scope.setDetail = function (detail) {
                        $scope.detail = detail;
                        console.log($scope.detail);
                        $(".detailModal").modal("show");
                        $scope.$apply()
                    };
                });
        </script>

        <script>

                // Bar chart
                var ctx = document.getElementById("impresiones-face");
                var mybarChart = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: [],
                        datasets: [
                            {
                                label: "Impresiones",
                                backgroundColor: "#26B99A",
                                data: []
                            },
                            {
                                label: "Alcance",
                                backgroundColor: "#03586A",
                                data: []
                            }]
                    },

                    options: {
                        scales: {
                            yAxes: [{
                                ticks: {
                                    beginAtZero: true
                                }
                            }]
                        }
                    }
                });


                // Bar chart
                var ctx = document.getElementById("desglose");
                var mybarChart = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: [],
                        datasets: [
                            {
                                label: 'Reacciones',
                                backgroundColor: "#26B99A",
                                data: []
                            },
                            {
                                label: 'Interacciones',
                                backgroundColor: "#03586A",
                                data: []
                            },
                            /*{
                            label: 'Compartidos',
                            backgroundColor: "#3498DB",
                            data: 0
                            }*/]
                    },

                    options: {
                        scales: {
                            yAxes: [{
                                ticks: {
                                    beginAtZero: true
                                }
                            }]
                        }
                    }
                });
        </script>




        <!-- Flot -->
        <script>
            function chartLine() {
                var line1 = [];
                var grid = {
                    background: '#fff',
                    gridLineColor: '#B4B4B4',
                    borderWidth: 0,
                    labelMargin: 10,
                    shadow: false,
                };
                line1.push(['2023-11-01', 378]);
                line1.push(['2023-11-02', 303]);
                line1.push(['2023-11-03', 268]);
                line1.push(['2023-11-04', 185]);
                line1.push(['2023-11-05', 253]);
                line1.push(['2023-11-06', 284]);
                line1.push(['2023-11-07', 262]);
                line1.push(['2023-11-08', 279]);
                line1.push(['2023-11-09', 324]);
                line1.push(['2023-11-10', 300]);
                line1.push(['2023-11-11', 177]);
                line1.push(['2023-11-12', 258]);
                line1.push(['2023-11-13', 269]);
                line1.push(['2023-11-14', 240]);
                line1.push(['2023-11-15', 303]);
                line1.push(['2023-11-16', 342]);
                line1.push(['2023-11-17', 335]);
                line1.push(['2023-11-18', 225]);
                line1.push(['2023-11-19', 274]);
                line1.push(['2023-11-20', 300]);
                line1.push(['2023-11-21', 286]);
                line1.push(['2023-11-22', 72]);
                var plot2 = $.jqplot('placeholder33x', [line1], {
                    title: '',
                    axes: {
                        xaxis: {
                            renderer: $.jqplot.DateAxisRenderer,
                            tickOptions: {
                                formatString: '%d/%m/%Y'
                            },
                            tickInterval: '1 week',
                            max: "2023-11-22",
                            min: "2023-11-01",
                        },
                        yaxis: {
                            min: 0
                        }
                    },
                    highlighter: {
                        show: true,
                        sizeAdjust: 7.5
                    },
                    cursor: {
                        show: false
                    },
                    grid: grid,
                    seriesDefaults: {
                        lineWidth: 2,
                        color: "rgba(150, 202, 89, 0.8)",
                        fill: true,
                        fillColor: "rgba(150, 202, 89, 0.3)",
                        shadow: false,
                        showMarker: true,
                        fillAndStroke: true,
                        markerOptions: {
                            show: true,
                            style: 'filledCircle',
                            color: "rgba(150, 202, 89, 1)"
                        }
                    }
                });
            }


            function chartWeek() {
                /*Semanal*/
                var ctx = document.getElementById("week");
                var lineChart = new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: ["Domingo", "Lunes", "Martes", "Miercoles",
                            "Jueves", "Viernes", "Sabado"
                        ],
                        datasets: [{
                            label: " ",
                            backgroundColor: "rgba(38, 185, 154, 0.31)",
                            borderColor: "rgba(38, 185, 154, 0.7)",
                            pointBorderColor: "rgba(38, 185, 154, 0.7)",
                            pointBackgroundColor: "rgba(38, 185, 154, 0.7)",
                            pointHoverBackgroundColor: "#fff",
                            pointHoverBorderColor: "rgba(220,220,220,1)",
                            pointBorderWidth: 1,
                            data: [726, 882, 799, 962, 971, 905, 672]

                        }]
                    },
                    options: {
                        legend: false,
                        responsive: true
                    }
                });
            }


            function chartHours() {
                /*Horarios*/
                var labels = [];
                var data = [];
                var backgroundColor = [];
                var hoverBackgroundColor = []
                labels.push("Mañana");
                data.push(1846);
                backgroundColor.push("#26B99A");
                hoverBackgroundColor.push("#36CAAB");
                labels.push("Medio día");
                data.push(1561);
                backgroundColor.push("#9B59B6");
                hoverBackgroundColor.push("#B370CF");
                labels.push("Noche");
                data.push(1153);
                backgroundColor.push("#E74C3C");
                hoverBackgroundColor.push("#E95E4F");
                labels.push("Tarde");
                data.push(837);
                backgroundColor.push("#BDC3C7");
                hoverBackgroundColor.push("#CFD4D8");
                labels.push("Madrugada");
                data.push(520);
                backgroundColor.push("#3498DB");
                hoverBackgroundColor.push("#49A9EA");

                new Chart(document.getElementById("horarios_chart"), {
                    type: 'doughnut',
                    tooltipFillColor: "rgba(51, 51, 51, 0.55)",
                    data: {
                        labels: labels,
                        datasets: [{
                            data: data,
                            backgroundColor: backgroundColor,
                            hoverBackgroundColor: hoverBackgroundColor
                        }]
                    },
                    options: {
                        legend: false,
                        responsive: false
                    }
                });
                /*end Horarios*/
            }
        </script>

        <script>

                var labels = [];
                var data = [];
                var backgroundColor = [];
                var hoverBackgroundColor = []
                labels.push("Bueno");
                data.push(3054);
                backgroundColor.push("#3498DB");
                hoverBackgroundColor.push("#49A9EA");
                labels.push("Regular");
                data.push(3054);
                backgroundColor.push("#BDC3C7");
                hoverBackgroundColor.push("#CFD4D8");
                labels.push("Malo");
                data.push(3026);
                backgroundColor.push("#e7ad47");
                hoverBackgroundColor.push("#ffc868");
                labels.push("Pésimo");
                data.push(10026);
                backgroundColor.push("#E74C3C");
                hoverBackgroundColor.push("#E95E4F");
                labels.push("F. Ads");
                data.push(0);
                backgroundColor.push("#26B99A");
                hoverBackgroundColor.push("#36CAAB");
                new Chart(document.getElementById("impresiones_chart-service"), {
                    type: 'doughnut',
                    tooltipFillColor: "rgba(51, 51, 51, 0.55)",
                    data: {
                        labels: labels,
                        datasets: [{
                            data: data,
                            backgroundColor: backgroundColor,
                            hoverBackgroundColor: hoverBackgroundColor
                        }]
                    },
                    options: {
                        legend: false,
                        responsive: false
                    }
                });



                /*Interacciones*/
                var labels = [];
                var data = [];
                var backgroundColor = [];
                var hoverBackgroundColor = []
                labels.push("Excelente");
                data.push(4054);
                backgroundColor.push("#1abb9c");
                hoverBackgroundColor.push("#36CAAB");
                labels.push("Bueno");
                data.push(3054);
                backgroundColor.push("#3498DB");
                hoverBackgroundColor.push("#49A9EA");
                labels.push("Malo");
                data.push(5026);
                backgroundColor.push("#e7ad47");
                hoverBackgroundColor.push("#ffc868");
                labels.push("Pésimo");
                data.push(10026);
                backgroundColor.push("#E74C3C");
                hoverBackgroundColor.push("#E95E4F");
                labels.push("F. Ads");
                data.push(0);
                backgroundColor.push("#26B99A");
                hoverBackgroundColor.push("#36CAAB");
                new Chart(document.getElementById("interacciones_chart-service"), {
                    type: 'doughnut',
                    tooltipFillColor: "rgba(51, 51, 51, 0.55)",
                    data: {
                        labels: labels,
                        datasets: [{
                            data: data,
                            backgroundColor: backgroundColor,
                            hoverBackgroundColor: hoverBackgroundColor
                        }]
                    },
                    options: {
                        legend: false,
                        responsive: false
                    }
                });

                var labels = [];
                var data = [];
                var backgroundColor = [];
                var hoverBackgroundColor = []
                labels.push("Excelente");
                data.push(5846);
                backgroundColor.push("#26B99A");
                hoverBackgroundColor.push("#36CAAB");
                labels.push("Bueno");
                data.push(4153);
                backgroundColor.push("#3498DB");
                hoverBackgroundColor.push("#49A9EA");
                labels.push("Regular");
                data.push(1000);
                backgroundColor.push("#BDC3C7");
                hoverBackgroundColor.push("#CFD4D8");
                labels.push("Malo");
                data.push(800);
                backgroundColor.push("#e7ad47");
                hoverBackgroundColor.push("#ffc868");
                labels.push("Pésimo");
                data.push(220);
                backgroundColor.push("#e74c3c");
                hoverBackgroundColor.push("#E95E4F");

                new Chart(document.getElementById("horarios_chart-service"), {
                    type: 'doughnut',
                    tooltipFillColor: "rgba(51, 51, 51, 0.55)",
                    data: {
                        labels: labels,
                        datasets: [{
                            data: data,
                            backgroundColor: backgroundColor,
                            hoverBackgroundColor: hoverBackgroundColor
                        }]
                    },
                    options: {
                        legend: false,
                        responsive: false
                    }
                });

        </script>

        <!-- Impresines Chart questions -->
        <script>
            var labels = [];
            var data = [];
            var backgroundColor = [];
            var hoverBackgroundColor = []
            labels.push("522174");
            data.push(3054);
            backgroundColor.push("#e52b50");
            hoverBackgroundColor.push("#ff3d64");
            labels.push("000000");
            data.push(2054);
            backgroundColor.push("#e7ad47");
            hoverBackgroundColor.push("#ffc868");
            labels.push("000000");
            data.push(2026);
            backgroundColor.push("#9966cc");
            hoverBackgroundColor.push("#B370CF");
            labels.push("000000");
            data.push(2026);
            backgroundColor.push("#fbceb1");
            hoverBackgroundColor.push("#f0d2be");
            labels.push("549138");
            data.push(2026);
            backgroundColor.push("#7fffd4");
            hoverBackgroundColor.push("#b1f7e0");
            labels.push("549138");
            data.push(1500);
            backgroundColor.push("#007fff");
            hoverBackgroundColor.push("#43a1ff");
            labels.push("552263");
            data.push(1500);
            backgroundColor.push("#89cff0");
            hoverBackgroundColor.push("#b9e7fc");
            labels.push("558851");
            data.push(1500);
            backgroundColor.push("#f5f5dc");
            hoverBackgroundColor.push("#f5f5e9");
            labels.push("546759");
            data.push(1200);
            backgroundColor.push("#000000");
            hoverBackgroundColor.push("#f5f5e9");
            labels.push("518899");
            data.push(1200);
            backgroundColor.push("#0000ff");
            hoverBackgroundColor.push("#f5f5e9");
            labels.push("518899");
            data.push(1200);
            backgroundColor.push("#0095b6");
            hoverBackgroundColor.push("#03a9ce");
            labels.push("518899");
            data.push(1100);
            backgroundColor.push("#8a2be2");
            hoverBackgroundColor.push("#B370CF");
            labels.push("518899");
            data.push(1100);
            backgroundColor.push("#de5d83");
            hoverBackgroundColor.push("#f57da1");
            labels.push("518899");
            data.push(1100);
            backgroundColor.push("#cd7f32");
            hoverBackgroundColor.push("#f57da1");
            labels.push("518899");
            data.push(1100);
            backgroundColor.push("#800020");
            hoverBackgroundColor.push("#f57da1");
            labels.push("518899");
            data.push(500);
            backgroundColor.push("#702963");
            hoverBackgroundColor.push("#f57da1");
            labels.push("518899");
            data.push(400);
            backgroundColor.push("#a6263b");
            hoverBackgroundColor.push("#f57da1");
            labels.push("518899");
            data.push(300);
            backgroundColor.push("#f9d7e0");
            hoverBackgroundColor.push("#f57da1");
            labels.push("F. Ads");
            data.push(0);
            backgroundColor.push("#26B99A");
            hoverBackgroundColor.push("#36CAAB");
            new Chart(document.getElementById("impresiones_chart-questions"), {
                type: 'doughnut',
                tooltipFillColor: "rgba(51, 51, 51, 0.55)",
                data: {
                    labels: labels,
                    datasets: [{
                        data: data,
                        backgroundColor: backgroundColor,
                        hoverBackgroundColor: hoverBackgroundColor
                    }]
                },
                options: {
                    legend: false,
                    responsive: false
                }
            });



            /*Interacciones*/
            var labels = [];
            var data = [];
            var backgroundColor = [];
            var hoverBackgroundColor = []
            labels.push("522174");
            data.push(3054);
            backgroundColor.push("#e52b50");
            hoverBackgroundColor.push("#ff3d64");
            labels.push("000000");
            data.push(2054);
            backgroundColor.push("#e7ad47");
            hoverBackgroundColor.push("#ffc868");
            labels.push("000000");
            data.push(2026);
            backgroundColor.push("#9966cc");
            hoverBackgroundColor.push("#B370CF");
            labels.push("000000");
            data.push(2026);
            backgroundColor.push("#fbceb1");
            hoverBackgroundColor.push("#f0d2be");
            labels.push("549138");
            data.push(2026);
            backgroundColor.push("#7fffd4");
            hoverBackgroundColor.push("#b1f7e0");
            labels.push("549138");
            data.push(1500);
            backgroundColor.push("#007fff");
            hoverBackgroundColor.push("#43a1ff");
            labels.push("552263");
            data.push(1500);
            backgroundColor.push("#89cff0");
            hoverBackgroundColor.push("#b9e7fc");
            labels.push("558851");
            data.push(1500);
            backgroundColor.push("#f5f5dc");
            hoverBackgroundColor.push("#f5f5e9");
            labels.push("546759");
            data.push(1200);
            backgroundColor.push("#000000");
            hoverBackgroundColor.push("#f5f5e9");
            labels.push("518899");
            data.push(1200);
            backgroundColor.push("#0000ff");
            hoverBackgroundColor.push("#f5f5e9");
            labels.push("518899");
            data.push(1200);
            backgroundColor.push("#0095b6");
            hoverBackgroundColor.push("#03a9ce");
            labels.push("518899");
            data.push(1100);
            backgroundColor.push("#8a2be2");
            hoverBackgroundColor.push("#B370CF");
            labels.push("518899");
            data.push(1100);
            backgroundColor.push("#de5d83");
            hoverBackgroundColor.push("#f57da1");
            labels.push("518899");
            data.push(1100);
            backgroundColor.push("#cd7f32");
            hoverBackgroundColor.push("#f57da1");
            labels.push("518899");
            data.push(1100);
            backgroundColor.push("#800020");
            hoverBackgroundColor.push("#f57da1");
            labels.push("518899");
            data.push(500);
            backgroundColor.push("#702963");
            hoverBackgroundColor.push("#f57da1");
            labels.push("518899");
            data.push(400);
            backgroundColor.push("#a6263b");
            hoverBackgroundColor.push("#f57da1");
            labels.push("518899");
            data.push(300);
            backgroundColor.push("#f9d7e0");
            hoverBackgroundColor.push("#f57da1");
            labels.push("F. Ads");
            data.push(0);
            backgroundColor.push("#26B99A");
            hoverBackgroundColor.push("#36CAAB");
            new Chart(document.getElementById("interacciones_chart-questions"), {
                type: 'doughnut',
                tooltipFillColor: "rgba(51, 51, 51, 0.55)",
                data: {
                    labels: labels,
                    datasets: [{
                        data: data,
                        backgroundColor: backgroundColor,
                        hoverBackgroundColor: hoverBackgroundColor
                    }]
                },
                options: {
                    legend: false,
                    responsive: false
                }
            });

            /*Horarios*/
            var labels = [];
                var data = [];
                var backgroundColor = [];
                var hoverBackgroundColor = []
                labels.push("Excelente");
                data.push(4500);
                backgroundColor.push("#e52b50");
                hoverBackgroundColor.push("#36CAAB");
                labels.push("Bueno");
                data.push(4353);
                backgroundColor.push("#ffbf00");
                hoverBackgroundColor.push("#49A9EA");

                new Chart(document.getElementById("horarios_chart-questions"), {
                    type: 'doughnut',
                    tooltipFillColor: "rgba(51, 51, 51, 0.55)",
                    data: {
                        labels: labels,
                        datasets: [{
                            data: data,
                            backgroundColor: backgroundColor,
                            hoverBackgroundColor: hoverBackgroundColor
                        }]
                    },
                    options: {
                        legend: false,
                        responsive: false
                    }
                });
                /*end Horarios*/


        </script>
        <!-- /Impresiones Chart -->

        <script>
            // Bar chart
            var itemsNames = ['Item 10', 'Item 2'];
            var itemsData = [10,9,3,4,5,6,7,8,9,10];
            var itemsBgColor = ['#e52b50', '#ffbf00'];

            var options = {
                legend: false,
                responsive: true,
                scales: {
                    xAxes: [{
                        stacked: true
                    }],
                    yAxes: [{
                        stacked: true
                    }]
                }
            };
            new Chart(document.getElementById("barra-1"), {
                type: 'bar',
                tooltipFillColor: "rgba(51, 51, 51, 0.55)",
                data: {
                    labels: itemsNames,
                    datasets: [
                        {
                            data: itemsData,
                            backgroundColor: itemsBgColor,
                        },
                    ],

                },
                options: options
            });



            var itemsNames = ['Item 10', 'Item 2'];
            var itemsData = [10,9,3,4,5,6,7,8,9,10];
            var itemsBgColor = ['#e52b50', '#ffbf00'];
            var options = {
                legend: false,
                responsive: true,
                scales: {
                    xAxes: [{
                        stacked: true
                    }],
                    yAxes: [{
                        stacked: true
                    }]
                }
            };
            new Chart(document.getElementById("barra-2"), {
                type: 'bar',
                tooltipFillColor: "rgba(51, 51, 51, 0.55)",
                data: {
                    labels: itemsNames,
                    datasets: [
                        {
                            data: itemsData,
                            backgroundColor: itemsBgColor,
                        },
                    ],

                },
                options: options
            });


            var itemsNames = ['Item 10', 'Item 2'];
            var itemsData = [10,9,3,4,5,6,7,8,9,10];
            var itemsBgColor = ['#e52b50', '#ffbf00'];
            var options = {
                legend: false,
                responsive: true,
                scales: {
                    xAxes: [{
                        stacked: true
                    }],
                    yAxes: [{
                        stacked: true
                    }]
                }
            };
            new Chart(document.getElementById("barra-3"), {
                type: 'bar',
                tooltipFillColor: "rgba(51, 51, 51, 0.55)",
                data: {
                    labels: itemsNames,
                    datasets: [
                        {
                            data: itemsData,
                            backgroundColor: itemsBgColor,
                        },
                    ],

                },
                options: options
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
