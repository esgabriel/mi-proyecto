<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Restablecer Contraseña</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .card {
            border-radius: 10px;
        }
    </style>
</head>
<body>

<div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="card shadow-lg p-4" style="max-width: 400px; width: 100%;">
        <div class="card-body text-center">
            <img src="http://localhost:8088/admin/theme/images/logo/logo.png" style="width: 80%;">
            <h4 class="card-title mb-3">Restablecer Contraseña</h4>
            <p class="text-muted">Ingresa tu nueva contraseña para continuar.</p>

            <form method="POST" action="{{ route('password.update') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                <div class="mb-3 text-start">
                    <label for="email" class="form-label">Correo Electrónico</label>
                    <input type="email" id="email" class="form-control" name="email" value="{{ request()->query('email') }}" readonly>
                </div>
                <div class="mb-3 text-start">
                    <label for="password" class="form-label">Nueva Contraseña</label>
                    <input type="password" id="password" class="form-control" name="password" required>
                </div>
                <div class="mb-3 text-start">
                    <label for="password-confirm" class="form-label">Confirmar Contraseña</label>
                    <input type="password" id="password-confirm" class="form-control" name="password_confirmation" required>
                </div>
                <button type="submit" style="background: #26B99A; border: 1px solid #169F85;" class="btn btn-primary w-100">Restablecer Contraseña</button>
            </form>

            <div class="mt-3">
                <a href="{{ route('login') }}" style="color: #337ab7" class="text-decoration-none">Volver al inicio de sesión</a>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
