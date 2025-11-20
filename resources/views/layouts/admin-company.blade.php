<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('admin/theme/images/logo/favicon.png') }}">
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }} - @yield('title')</title>

    <!-- Styles -->
    <link rel="stylesheet" href="{{ asset('admin/css/app.css') }}">
    <link href="{{ asset('admin/theme/css/app.min.css') }}" rel="stylesheet">

    <link href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/buttons/2.3.6/css/buttons.dataTables.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/2.0.2/css/dataTables.dataTables.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/datetime/1.5.2/css/dataTables.dateTime.min.css" rel="stylesheet">

    <script type="text/javascript" src="https://code.jquery.com/jquery-3.7.1.js" defer></script>
    <script type="text/javascript" src="https://cdn.datatables.net/2.0.2/js/dataTables.js" defer></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.2/moment.min.js" defer></script>
    <script type="text/javascript" src="https://cdn.datatables.net/datetime/1.5.2/js/dataTables.dateTime.min.js" defer></script>
    <script type="text/javascript" src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js" defer></script>
    <script type="text/javascript" src="https://cdn.datatables.net/buttons/2.3.6/js/dataTables.buttons.min.js" defer>
    </script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js" defer></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js" defer>
    </script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js" defer>
    </script>
    <script type="text/javascript" src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.html5.min.js" defer>
    </script>
    <script type="text/javascript" src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.print.min.js" defer>
    </script>
    <!-- Styles -->
    @yield('styles')
    <script type="text/javascript">
    function drop(e) {
        console.log('here')
        e.preventDefault();
        const input_id = e.dataTransfer.getData('input_id');

        const input = document.querySelector("#" + input_id);

        input.style.display = "block";
    }
    </script>
</head>

<body>
    <div id="app">
        <div class="layout board" ondragover="event.preventDefault()" ondrop="drop(event)">
            <!-- Header START -->
            <div class="header">
                <div class="logo logo-dark">
                    <a href="{{ url('/console/') }}">
                        <img src="{{asset('admin/theme/images/logo/logo.png')}}" alt="Logo" class="w-100">
                        <img class="logo-fold" src="{{asset('admin/theme/images/logo/logo-fold.png')}}" alt="Logo">
                    </a>
                </div>
                <!--            <div class="logo logo-white">
                <a href="{{ url('/console/') }}">
                    <img src="{{asset('admin/theme/images/logo/logo-white.png')}}" alt="Logo">
                    <img class="logo-fold" src="{{asset('admin/theme/images/logo/logo-fold-white.png')}}" alt="Logo">
                </a>
            </div>-->
                <div class="nav-wrap">
                    <ul class="nav-left">
                        <li class="desktop-toggle">
                            <a href="javascript:void(0);" onclick="menu()">
                                <i class="anticon"></i>
                            </a>
                        </li>
                        <li class="mobile-toggle">
                            <a href="javascript:void(0);">
                                <i class="anticon"></i>
                            </a>
                        </li>
                        <!--                    <li>
                        <a href="javascript:void(0);" data-toggle="modal" data-target="#search-drawer">
                            <i class="anticon anticon-search"></i>
                        </a>
                    </li>-->
                    </ul>
                    <ul class="nav-right">
                        <!--                    <li class="dropdown dropdown-animated scale-left">
                        <a href="javascript:void(0);" data-toggle="dropdown">
                            <i class="anticon anticon-bell notification-badge"></i>
                        </a>
                        <div class="dropdown-menu pop-notification">
                            <div class="p-v-15 p-h-25 border-bottom d-flex justify-content-between align-items-center">
                                <p class="text-dark font-weight-semibold m-b-0">
                                    <i class="anticon anticon-bell"></i>
                                    <span class="m-l-10">Notification</span>
                                </p>
                                <a class="btn-sm btn-default btn" href="javascript:void(0);">
                                    <small>View All</small>
                                </a>
                            </div>
                            <div class="relative">
                                <div class="overflow-y-auto relative scrollable" style="max-height: 300px">
                                    <a href="javascript:void(0);" class="dropdown-item d-block p-15 border-bottom">
                                        <div class="d-flex">
                                            <div class="avatar avatar-blue avatar-icon">
                                                <i class="anticon anticon-mail"></i>
                                            </div>
                                            <div class="m-l-15">
                                                <p class="m-b-0 text-dark">You received a new message</p>
                                                <p class="m-b-0"><small>8 min ago</small></p>
                                            </div>
                                        </div>
                                    </a>
                                    <a href="javascript:void(0);" class="dropdown-item d-block p-15 border-bottom">
                                        <div class="d-flex">
                                            <div class="avatar avatar-cyan avatar-icon">
                                                <i class="anticon anticon-user-add"></i>
                                            </div>
                                            <div class="m-l-15">
                                                <p class="m-b-0 text-dark">New user registered</p>
                                                <p class="m-b-0"><small>7 hours ago</small></p>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </li>-->
                        <li class="dropdown dropdown-animated scale-left">
                            <div class="pointer" data-toggle="dropdown">
                                <div class="avatar avatar-image  m-h-10 m-r-15">
                                    <img src="https://place-hold.it/200x200" alt="">
                                </div>
                            </div>
                            <div class="p-b-15 p-t-20 dropdown-menu pop-profile">
                                <div class="p-h-20 p-b-15 m-b-10 border-bottom">
                                    <div class="d-flex m-r-50">
                                        <div class="avatar avatar-lg avatar-image">
                                            <img src="https://place-hold.it/200x200" alt="">
                                        </div>
                                        <div class="m-l-10">
                                            <p class="m-b-0 text-dark font-weight-semibold"> {{ Auth::user()->name }}
                                            </p>
                                            <!--  <p class="m-b-0 opacity-07">UI/UX Desinger</p>-->
                                        </div>
                                    </div>
                                </div>
                                <!--                            <a href="javascript:void(0);" class="dropdown-item d-block p-h-15 p-v-10">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div>
                                        <i class="anticon opacity-04 font-size-16 anticon-user"></i>
                                        <span class="m-l-10">Edit Profile</span>
                                    </div>
                                    <i class="anticon font-size-10 anticon-right"></i>
                                </div>
                            </a>
                            <a href="javascript:void(0);" class="dropdown-item d-block p-h-15 p-v-10">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div>
                                        <i class="anticon opacity-04 font-size-16 anticon-lock"></i>
                                        <span class="m-l-10">Account Setting</span>
                                    </div>
                                    <i class="anticon font-size-10 anticon-right"></i>
                                </div>
                            </a>
                            <a href="javascript:void(0);" class="dropdown-item d-block p-h-15 p-v-10">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div>
                                        <i class="anticon opacity-04 font-size-16 anticon-project"></i>
                                        <span class="m-l-10">Projects</span>
                                    </div>
                                    <i class="anticon font-size-10 anticon-right"></i>
                                </div>
                            </a>-->
                                <a href="{{route('console.logout')}}" class="dropdown-item d-block p-h-15 p-v-10">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <div>
                                            <i class="anticon opacity-04 font-size-16 anticon-logout"></i>
                                            <span class="m-l-10">Logout</span>
                                        </div>
                                        <i class="anticon font-size-10 anticon-right"></i>
                                    </div>
                                </a>
                            </div>
                        </li>
                        <!--                    <li>
                        <a href="javascript:void(0);" data-toggle="modal" data-target="#quick-view">
                            <i class="anticon anticon-appstore"></i>
                        </a>
                    </li>-->
                    </ul>
                </div>
            </div>
            <!-- Header END -->

            <!-- Side Nav START -->
            <div class="side-nav" id="side-nav">
                <div class="side-nav-inner">
                    <ul class="side-nav-menu scrollable">
                        <li class="nav-item">
                            <a href="{{route('console.home')}}">
                                <span class="icon-holder">
                                    <i class="anticon anticon-left-circle"></i>
                                </span>
                                <span class="title"> Menú principal</span>
                            </a>
                        </li>
                        <li class="nav-item {{ request()->routeIs('console.companies.show') ? 'active' : '' }}">
                            <a href="{{route('console.companies.show', $company->id )}}">
                                <span class="icon-holder">
                                    <i class="anticon anticon-dashboard"></i>
                                </span>
                                <span class="title"> Dashboard Compañia </span>
                            </a>
                        </li>

                        <li class="nav-item {{ request()->routeIs('console.companies.leads.index') ? 'active' : '' }}">
                            <a href="{{ route('console.companies.leads.index', $company->id) }}">
                                <span class="icon-holder">
                                    <i class="anticon anticon-hdd"></i>
                                </span>
                                <span class="title">Base de datos</span>
                            </a>
                        </li>

                        <li class="nav-item dropdown ">
                            <a class="dropdown-toggle" href="javascript:void(0);">
                                <span class="icon-holder">
                                    <i class="anticon anticon-filter"></i>
                                </span>
                                <span class="title">Recolección</span>
                                <span class="arrow">
                                    <i class="arrow-icon"></i>
                                </span>
                            </a>
                            <ul class="dropdown-menu">
                                <li
                                    class="{{ request()->routeIs('console.companies.data-sources.index') ? 'active' : '' }} ">
                                    <a href="{{ route('console.companies.data-sources.index', $company->id) }}">Fuentes
                                        de datos</a>
                                </li>
                                <li
                                    class=" {{ request()->routeIs('console.companies.input-fields.index') ? 'active' : '' }} ">
                                    <a href="{{ route('console.companies.input-fields.index', $company->id) }}">Campos
                                        personalizados</a>
                                </li>
                            </ul>
                        </li>

                        <li class="nav-item dropdown ">
                            <a class="dropdown-toggle" href="javascript:void(0);">
                                <span class="icon-holder">
                                    <i class="far fa-envelope"></i>
                                </span>
                                <span class="title">Campañas de emails</span>
                                <span class="arrow">
                                    <i class="arrow-icon"></i>
                                </span>

                        </a>
                        <ul class="dropdown-menu">
                            <li class="{{ request()->routeIs('console.companies.email-campaigns.manual.index') ? 'active' : '' }}">
                                <a href="{{ route('console.companies.email-campaigns.manual.index', $company->id) }}">
                                    Manual
                                </a>
                            </li>
                            <li class=" {{ request()->routeIs('console.companies.email-campaigns.triggers.index') ? 'active' : '' }} ">
                                <a href="{{ route('console.companies.email-campaigns.triggers.index', $company->id) }}">Triggers</a>
                            </li>
                            <li class=" {{ request()->routeIs('console.companies.email-campaigns.jobs.index') ? 'active' : '' }} ">
                                <a href="{{ route('console.companies.email-campaigns.jobs.index', $company->id) }}">Automáticos</a>
                            </li>
                            </ul>

                        </li>

                        <li class="nav-item dropdown ">
                            <a class="dropdown-toggle" href="javascript:void(0);">
                                <span class="icon-holder">
                                    <i class="anticon anticon-book"></i>
                                </span>
                                <span class="title">Catálogos</span>
                                <span class="arrow">
                                    <i class="arrow-icon"></i>
                                </span>
                            </a>
                            <ul class="dropdown-menu">
                                <li
                                    class=" {{ request()->routeIs('console.companies.brands.index') ? 'active' : '' }} ">
                                    <a href="{{ route('console.companies.brands.index', $company->id) }}">Marcas</a>
                                </li>
                                <li
                                    class=" {{ request()->routeIs('console.companies.branches.index') ? 'active' : '' }} ">
                                    <a
                                        href="{{ route('console.companies.branches.index', $company->id) }}">Sucursales</a>
                                </li>
                                <li class=" {{ request()->routeIs('console.companies.users.index') ? 'active' : '' }} ">
                                    <a href="{{ route('console.companies.users.index', $company->id) }}">Usuarios</a>
                                </li>

                            </ul>

                        </li>

                        <li class="nav-item {{ request()->routeIs('console.companies.edit') ? 'active' : '' }} ">
                            <a href="{{route('console.companies.edit' , $company->id)}}">
                                <span class="icon-holder">
                                    <i class="anticon anticon-setting"></i>
                                </span>
                                <span class="title"> Configuración</span>
                            </a>
                        </li>

                    </ul>
                </div>
            </div>
            <!-- Side Nav END -->

            <!-- Page Container START -->
            <div class="page-container" id="page-container">

                <!-- Content Wrapper START -->
                <div class="main-content">
                    @if( !isset($hide_header) )
                    <div class="page-header">
                        <h1 class="header-title">@yield('title')</h1>
                    </div>
                    @endif
                    @yield('content')

                    <!-- Content goes Here -->
                </div>
                <!-- Content Wrapper END -->

                <!-- Footer START -->
                <footer class="footer">
                    <div class="footer-content">
                        <p class="m-b-0">Copyright © 2022 Quaxar Hangar. Todos los derechos reservados.</p>
                        <!--                    <span>
                            <a href="" class="text-gray m-r-15">Terminos y condiciones</a>
                            <a href="" class="text-gray">Privacy &amp; Policy</a>
                        </span>-->
                    </div>
                </footer>
                <!-- Footer END -->

            </div>
            <!-- Page Container END -->

            <!-- Search Start-->
            <div class="modal modal-left fade search" id="search-drawer">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header justify-content-between align-items-center">
                            <h5 class="modal-title">Search</h5>
                            <button type="button" class="close" data-dismiss="modal">
                                <i class="anticon anticon-close"></i>
                            </button>
                        </div>
                        <div class="modal-body scrollable">
                            <div class="input-affix">
                                <i class="prefix-icon anticon anticon-search"></i>
                                <input type="text" class="form-control" placeholder="Search">
                            </div>
                            <!-- Content goes Here -->
                        </div>
                    </div>
                </div>
            </div>
            <!-- Search End-->

            <!-- Quick View START -->
            <div class="modal modal-right fade quick-view" id="quick-view">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header justify-content-between align-items-center">
                            <h5 class="modal-title">Quick View</h5>
                        </div>
                        <div class="modal-body scrollable">
                            <!-- Content goes Here -->
                        </div>
                    </div>
                </div>
            </div>
            <!-- Quick View END -->
        </div>
    </div>

    <!-- Core Vendors JS -->
    <script src="{{asset('admin/theme/js/vendors.min.js')}}" defer></script>
    <!-- page js -->
    <script>
        function menu() {
            var x = document.getElementById("side-nav");
            var body = document.getElementById("page-container");
            if (x.style.display === "none") {
                x.style.display = "block";
                body.style.removeProperty("padding");
            } else {
                x.style.display = "none";
                body.style.padding = '30px';
            }
        }
    </script>
    <!-- Core JS -->
    <script src="{{ asset('admin/js/app.js') }}" defer></script>
    <script src="{{asset('admin/theme/js/app.min.js')}}" defer></script>
    @yield('scripts')
</body>

</html>
