<!DOCTYPE html>
<html>
<head>
    <title>Recuperación de Contraseña</title>
</head>
<body>
<h2>Hola,</h2>
<p>Hemos recibido una solicitud para restablecer tu contraseña. Puedes hacerlo haciendo clic en el siguiente enlace:</p>

<p>
    <a href="{{ $resetLink }}" style="padding: 10px 15px; background-color: #28a745; color: #ffffff; text-decoration: none; border-radius: 5px;">
        Restablecer Contraseña
    </a>
</p>

<p>Si no solicitaste este restablecimiento, ignora este correo.</p>
<p>Saludos,<br>El equipo de soporte</p>
</body>
</html>
