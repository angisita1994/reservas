<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>No autorizado</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body>
    <div class="login-container">
        <img src="https://ssl.gstatic.com/images/branding/googlelogo/1x/googlelogo_color_272x92dp.png" alt="Google Logo" style="width: 150px; margin-bottom: 20px;">
        <h1>No estás autorizado</h1>
        <p style="color: #666; font-size: 14px; margin-top: 10px;">
            Por políticas de la empresa, solo puedes iniciar sesión con el correo asignado.
        </p>
        <p style="color: #666; font-size: 14px; margin-bottom: 20px;">
            Si no tienes uno, por favor contacta con el área de IT para que te asignen uno.
        </p>
        <a href="{{ url('/login') }}" class="google-btn">
            Volver al login
        </a>
    </div>
</body>
</html>
