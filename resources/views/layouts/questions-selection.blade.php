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
                                <img src="" alt="..." class="img-circle company_img">
                            </div>
                            <a href="#" class="site_title"> <span>MasterCard</span></a>
                        </div>

                        <div class="clearfix"></div>

                        <!-- menu profile quick info -->
                        <div class="profile">
                            <div class="profile_pic">
                                <img src="" alt="..." class="img-circle profile_img">
                                <a href="http://system.quaxarcustomerhangar.com/logout"
                                    style="color: #fff; cursor: pointer;"><i class="fa fa-sign-out"></i> Salir</a>
                                <br>
                                <a href="http://system.quaxarcustomerhangar.com/lang/en"
                                    style="color: #fff; cursor: pointer;"><i class="fa fa-language"></i> English</a>
                            </div>
                            <div class="profile_info">
                                <span>Bienvenido (a)</span>
                                <a href="http://system.quaxarcustomerhangar.com/user_profile">
                                    <h2>MasterCard</h2>
                                </a>
                            </div>
                        </div>
                        <!-- /menu profile quick info -->


                        <!-- sidebar menu -->
                        <div id="sidebar-menu" class="main_menu_side hidden-print main_menu">

                            <div class="menu_section">
                                <hr>
                                <h3><i class="fa fa-database"></i> Medios de Captaci&oacute;n </h3>
                                <ul class="nav side-menu">
                                    <li><a>Encuestas <span class="fa fa-chevron-down"></span></a>
                                        <ul class="nav child_menu">
                                            <li><a
                                                    href="http://system.quaxarcustomerhangar.com/event/204?start=2023-11-01&amp;end=2023-11-22">Encuesta
                                                    1</a></li>
                                            <li><a
                                                    href="http://system.quaxarcustomerhangar.com/event/237?start=2023-11-01&amp;end=2023-11-22">Encuesta
                                                    2</a></li>
                                            <li><a
                                                    href="http://system.quaxarcustomerhangar.com/event/398?start=2023-11-01&amp;end=2023-11-22">Encuesta
                                                    3</a></li>
                                        </ul>
                                    </li>
                                    <li><a>Wi-fi <span class="fa fa-chevron-down"></span></a>
                                        <ul class="nav child_menu">
                                            <li><a
                                                    href="http://system.quaxarcustomerhangar.com/event/115?start=2023-11-01&amp;end=2023-11-22">Mastercard
                                                    Lounge</a></li>
                                        </ul>
                                    </li>
                                    <li><a>Historico <span class="fa fa-chevron-down"></span></a>
                                        <ul class="nav child_menu">
                                            <li><a
                                                    href="http://system.quaxarcustomerhangar.com/event/216?start=2023-11-01&amp;end=2023-11-22">Seedlist</a>
                                            </li>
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
                                            <li class=''><a
                                                    href="{{route('dashboard.service')}}">Preguntas
                                                    de evaluaci&oacute;n</a></li>
                                            <li class=''><a
                                                    href="{{route('dashboard.questions-selection')}}">Preguntas
                                                    de selecci&oacute;n</a></li>
                                            <li class=''><a>Comparativo de encuestas<span
                                                        class="fa fa-chevron-down"></span></a>
                                                <ul class="nav child_menu" style=''>
                                                    <li class='sub_menu'>
                                                        <a
                                                            href="">
                                                            Preguntas de calidad
                                                        </a>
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
                                                    href="http://system.quaxarcustomerhangar.com/quality/contacts/questions?start=2023-11-01&amp;end=2023-11-22">Contactos</a>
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
                                            <li class=''><a
                                                    href="http://system.quaxarcustomerhangar.com/marketing/email?start=2023-11-01&amp;end=2023-11-22">Campa&ntilde;as
                                                    de Email</a></li>
                                            <li><a
                                                    href="http://system.quaxarcustomerhangar.com/marketing/email/campaigns?start=2023-11-01&amp;end=2023-11-22">Campa&ntilde;as
                                                    de Email <span class="label label-warning">Beta</span></a></li>
                                            <!--<li class=''><a href="http://system.quaxarcustomerhangar.com/marketing/coupons?start=2023-11-01&amp;end=2023-11-22">Cupones</a></li>-->
                                            <li class=''><a
                                                    href="http://system.quaxarcustomerhangar.com/marketing/automatic?start=2023-11-01&amp;end=2023-11-22">Rutas
                                                    autom&aacute;ticas</a></li>
                                            <li class=''><a
                                                    href="http://system.quaxarcustomerhangar.com/marketing/facebookAds?start=2023-11-01&amp;end=2023-11-22">Facebook
                                                    Ads</a></li>
                                            <li class=''><a
                                                    href="http://system.quaxarcustomerhangar.com/marketing/events/survey?start=2023-11-01&amp;end=2023-11-22">Encuestas</a>
                                            </li>
                                            <li class=''><a
                                                    href="http://system.quaxarcustomerhangar.com/marketing/events/wifi?start=2023-11-01&amp;end=2023-11-22">Wi-Fi</a>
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
                        <nav ng-controller="ctrlHome">
                            <div class="nav toggle">
                                <a id="menu_toggle"><i class="fa fa-bars"></i></a>
                            </div>
                            <ul class="nav navbar-nav navbar-right">

                                {{-- <li style="padding:13px 20px 0px 0px;">
                                    <button id="bntHistory" class="btn btn-sm btn-success"
                                        style="margin-left: 1px; margin-top: 3px;">Historico</button>
                                </li>
                                <li class="" style="padding:13px 0px 0px 0px; margin-left: 10px;">
                                    <form action="" method="GET">
                                        <button class="btn btn-sm btn-primary"
                                            style="margin-left: 10px; margin-top: 3px;">Buscar</button>
                                        <div class="input-prepend input-group pull-left" style="width: 300px;">
                                            <span class="add-on input-group-addon"><i
                                                    class="glyphicon glyphicon-calendar fa fa-calendar"></i></span>
                                            <input type="text" id="reportrange" class="form-control">
                                            <input type="hidden" id="start" value="2023-11-01" name="start">
                                            <input type="hidden" id="end" value="2023-11-22" name="end">
                                        </div>
                                    </form>
                                </li> --}}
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


        <!-- jQuery -->
        <script src="{{ URL::asset('user/resources/js/jquery.min.js') }}"></script>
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

        <!-- Impresines Chart -->
        <script>
            $(document).ready(function() {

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
                // labels.push("Pésimo");
                // data.push(10026);
                // backgroundColor.push("#E74C3C");
                // hoverBackgroundColor.push("#E95E4F");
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
                // labels.push("Pésimo");
                // data.push(10026);
                // backgroundColor.push("#E74C3C");
                // hoverBackgroundColor.push("#E95E4F");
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
                    var config = {
                        showDropdowns: true,
                        "autoApply": false,
                        "opens": "left",
                        "startDate": moment('2023-11-01').format('DD/MM/YYYY'),
                        "endDate": moment('2023-11-22').format('DD/MM/YYYY'),
                        "ranges": ranges,
                        "alwaysShowCalendars": true,
                        "locale": locale
                    };

                    $scope.params = {};
                    var cb = function(start, end) {
                        $("#start").val(start.format('YYYY-MM-DD'));
                        $("#end").val(end.format('YYYY-MM-DD'));
                    };

                    $('#reportrange').daterangepicker(config, cb);

                    $("#bntHistory").click(function() {
                        location.href = 'http://system.quaxarcustomerhangar.com/history';
                    });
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

                    $scope.parseDate = function($date_str) {
                        return moment.unix($date_str.sec).format("DD/MM/YYYY h:mm a");
                    }
                })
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
                labels.push("Excelente");
                data.push(4500);
                backgroundColor.push("#e52b50");
                hoverBackgroundColor.push("#36CAAB");
                labels.push("Bueno");
                data.push(4353);
                backgroundColor.push("#ffbf00");
                hoverBackgroundColor.push("#49A9EA");
                // labels.push("Regular");
                // data.push(1000);
                // backgroundColor.push("#BDC3C7");
                // hoverBackgroundColor.push("#CFD4D8");
                // labels.push("Malo");
                // data.push(800);
                // backgroundColor.push("#e7ad47");
                // hoverBackgroundColor.push("#ffc868");
                // labels.push("Pésimo");
                // data.push(220);
                // backgroundColor.push("#e74c3c");
                // hoverBackgroundColor.push("#E95E4F");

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
            // Wait for window load
            $(window).load(function() {
                $(".se-pre-con").fadeOut("slow");;

            });
        </script>
    </body>
</html>
