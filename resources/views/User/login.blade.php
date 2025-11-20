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
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@3.4.1/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- jQuery y Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@3.4.1/dist/js/bootstrap.min.js"></script>
    <!-- Bootstrap -->
    <link href="{{URL::asset('user/resources/css/bootstrap.min.css')}}" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="{{URL::asset('user/resources/css/font-awesome.min.css')}}" rel="stylesheet">
    <!-- NProgress -->
    <link href="{{URL::asset('user/resources/css/nprogress.css')}}" rel="stylesheet">

    <link href="{{URL::asset('user/resources/css/bootstrap-progressbar-3.3.4.min.css')}}" rel="stylesheet">

    <!-- Animate.css -->
    <link href="{{URL::asset('user/resources/css/animate.min.css')}}" rel="stylesheet">

    <!-- Custom Theme Style -->
    <link href="{{URL::asset('user/resources/css/custom.css')}}" rel="stylesheet">
    <style>
        .login{
            background-image: url("{{ URL::asset('user/resources/images/bg_page1.jpg') }}");
            background-size: cover;
            background-position: center top;
            background-repeat: no-repeat;
            background-attachment: fixed;
        }
        .login_content{
            padding:25px;
            background-color: rgba(255, 255, 255, 0.9);
            -moz-box-shadow: -1px -1px 1px #000000;
            -webkit-box-shadow: -1px -1px 1px #000000;
            box-shadow: 1px 1px 5px #000000;
        }
    </style>
</head>

<body class="login">
<div class="modal fade in" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                <h4 class="modal-title" id="myModalLabel">Recuperar contraseña</h4>
            </div>
            <div class="modal-body">
                <form id='resetForm' action="resetpw" method="POST">
                    <p>En caso de haber perdido tu contraseña puedes solicitar una nueva proporcionando tu email</p>
                    <input type="email" name="resEmail" required="true" class="form-control" placeholder="usuario@dominio.com">
                    @csrf
                    <br>
                    <button type="submit" class="btn btn-success">Enviar</button>
                </form>
            </div>
        </div>
    </div>
</div>
<div>
    <a class="hiddenanchor" id="signup"></a>
    <a class="hiddenanchor" id="signin"></a>

    <div class="login_wrapper">
        <div class="animate form login_form">
            <section class="login_content">
                <form class="form-signin" action="{{ route('dashboard.login') }}" method="POST">
                    {!! csrf_field() !!}
                    <h1>Bienvenido</h1>
                    @if(session()->has('error'))
                        <div class="alert alert-danger">
                            <strong>Usuario o contraseña incorrecta</strong>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif
                    @if(session()->has('message'))
                        <div class="alert alert-danger">
                            <strong>No se puede colocar un punto al inicio del correo</strong>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif
                    @if(session()->has('messagetwo'))
                        <div class="alert alert-danger">
                            <strong>No se puede colocar tilde después del arroba</strong>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif
                    @if(session()->has('register'))
                        <div class="alert alert-danger">
                            <strong>Usuario no registrado</strong>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif
                    <label for="inputEmail" class="sr-only">Usuario</label>
                    <input type="email"  name="email" class="form-control" placeholder="Usuario" required autofocus>
                    <label for="inputPassword" class="sr-only">Contraseña</label>
                    <input type="password"  name="password" class="form-control" placeholder="Contraseña" required>

                    <button class="btn btn-lg btn-success btn-block"  type="submit"><i class="fa fa-sign-in"></i> Ingresar</button>
                </form>
                <a href="#"  style="color: #337ab7" id="reset" data-toggle="modal" data-target="#myModal">Olvide mi contraseña</a>

                    <div class="clearfix"></div>
                <br>
                    <img src="{{ URL::asset('admin/theme/images/logo/logo.png') }}" style="width: 50%;">
            </section>
        </div>
    </div>
</div>
<script>
    $(document).ready(function () {
        $("#resetForm").submit(function (event) {
            event.preventDefault();
            var formData = {
                email: $("input[name='resEmail']").val(),
                _token: $('meta[name="csrf-token"]').attr('content')
            };
            $.ajax({
                url: "{{ route('password.email') }}",
                type: "POST",
                data: formData,
                dataType: "json",
                success: function (response) {

                    $("#myModal").modal("hide");

                    $(".login_content").html(`
                    <div class="alert alert-success" style="text-shadow: none;">
                        <p>${response.message}</p><br>
                        <a href="#" class="btn btn-primary" onclick="location.reload(); return false;">Continuar</a>
                    </div>
                `);
                },
                error: function (xhr) {
                    var errorMessage = "Ocurrió un error, intenta nuevamente.";

                    if (xhr.status === 422) {
                        var errors = xhr.responseJSON.errors;

                        if (errors && errors.email) {
                            errorMessage = errors.email[0];
                        }
                    }
                    $("#myModal").modal("hide");
                    // Mostrar mensaje de error
                    $(".login_content").html(`
                    <div class="alert alert-danger" style="text-shadow: none;">
                        <p>${errorMessage}</p><br>
                        <a href="#" class="btn btn-danger" onclick="location.reload(); return false;">Reintentar</a>
                    </div>
                `);
                }
            });
        });
    });

</script>
</body>
</html>

