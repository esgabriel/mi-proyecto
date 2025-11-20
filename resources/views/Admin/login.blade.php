<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('admin/images/logo/favicon.png') }}">
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }} - @yield('title')</title>

    <!-- Styles -->
    <link href="{{ asset('admin/theme/css/app.min.css') }}" rel="stylesheet">
</head>
<body>

<div class="app">
    <div class="container-fluid">
        <div class="d-flex full-height p-v-15 flex-column justify-content-between">
            <div class="d-none d-md-flex p-h-40">

            </div>
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-5">
                        <div class="card">
                            <div class="card-body">
                                <h2 class="m-t-20">Bienvenido Administrador</h2>
                                <p class="m-b-30">Ingresa tus credenciales para acceder</p>
                                <form action="{{ route('console.login') }}" method="post">
                                    {!! csrf_field() !!}
                                    <div class="form-group">
                                        <label class="font-weight-semibold" for="userName">Correo electrónico:</label>
                                        <div class="input-affix">
                                            <i class="prefix-icon anticon anticon-user"></i>
                                            <input type="email" class="form-control"  value="admin@demo.com" name="email" placeholder="usuario@compania.com">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="font-weight-semibold" for="password">Contraseña:</label>
                                        <a class="float-right font-size-13 text-muted" href="#">Olvidé mi contraseña</a>
                                        <div class="input-affix m-b-10">
                                            <i class="prefix-icon anticon anticon-lock"></i>
                                            <input type="password" class="form-control" value="12345678" name="password" placeholder="Contraseña">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        @if(session()->has('error'))
                                            <span role="alert" style="width: 100%; margin-top: 0.25rem; font-size: 80%; color: #e3342f;">
                                                <strong>Usuario o contraseña incorrecta</strong>
                                            </span>
                                        @endif
                                        @if(session()->has('message'))
                                            <span role="alert" style="width: 100%; margin-top: 0.25rem; font-size: 80%; color: #e3342f;">
                                                <strong>No se puede colocar un punto al inicio del correo</strong>
                                            </span>
                                        @endif
                                        @if(session()->has('messagetwo'))
                                            <span role="alert" style="width: 100%; margin-top: 0.25rem; font-size: 80%; color: #e3342f;">
                                                <strong>No se puede colocar tilde después del arroba</strong>
                                            </span>
                                        @endif

                                        @if(session()->has('register'))
                                            <span role="alert" style="width: 100%; margin-top: 0.25rem; font-size: 80%; color: #e3342f;">
                                                <strong>Usuario no registrado</strong>
                                            </span>
                                        @endif
                                        <div class="d-flex align-items-center justify-content-between">
<!--                                                <span class="font-size-13 text-muted">
                                                    Don't have an account?
                                                    <a class="small" href=""> Signup</a>
                                                </span>-->
                                            <button class="btn btn-primary">Ingresar</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="offset-md-1 col-md-6 d-none d-md-block">
                        <img class="img-fluid" src="{{asset('admin/theme/images/logo/logo.png')}}"  alt="">
                    </div>
                </div>
            </div>
            <div class="d-none d-md-flex  p-h-40 justify-content-between">
                <span class="">© 2022 Hangar Quaxar</span>
<!--                <ul class="list-inline">
                    <li class="list-inline-item">
                        <a class="text-dark text-link" href="">Legal</a>
                    </li>
                    <li class="list-inline-item">
                        <a class="text-dark text-link" href="">Privacy</a>
                    </li>
                </ul>-->
            </div>
        </div>
    </div>
</div>
<!-- Core Vendors JS -->
<script src="{{asset('admin/theme/js/vendors.min.js')}}"></script>
<!-- page js -->
<!-- Core JS -->
<script src="{{asset('admin/theme/js/app.min.js')}}"></script>
</body>
</html>

