<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>No autorizado</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body>
    <div class="login-container">
        <h1>Acceso no autorizado</h1>

        <!-- Logo de Google encima -->
        <div class="google-logo">
            <img src="https://upload.wikimedia.org/wikipedia/commons/4/4a/Logo_2013_Google.png" alt="Google">
        </div>

        <p class="alert-message">
            No estás autorizado por las políticas de la empresa.<br>
            Por favor, ingresa con el correo asignado por la empresa o contáctate con el área de <strong>IT</strong> para obtener uno.
        </p>

        <a href="{{ route('login') }}" class="google-btn">
            Volver al inicio de sesión
        </a>

        <div class="footer">
            © 2025 Tu Aplicación
        </div>
    </div>
</body>
</html>
