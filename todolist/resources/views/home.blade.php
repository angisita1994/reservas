<!-- resources/views/home.blade.php -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservas Belt</title>

    <!-- FullCalendar CSS -->
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet">

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background-color: #ffffff;
        }
        header {
            background-color: rgba(250, 194, 73, 0.678);
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 50px;
            box-shadow: 0px 5px 5px rgba(0,0,0,0.1);
        }
        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .logo img {
            height: 40px;
        }
        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .user-info img {
            height: 30px;
            width: 30px;
            border-radius: 50%;
            object-fit: cover;
        }
        #calendar {
            max-width: 1100px;
            margin: 40px auto;
            padding: 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0px 2px 5px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>

<header>
    <div class="logo">
        <img src="{{ asset('images/belt_logo.png') }}" alt="Logo">
        <h2>Belt</h2>
    </div>
    <div class="user-info">
        <span>{{ Auth::user()->name }}</span>
        <img src="{{ $usuario['avatar'] }}" alt="Foto de perfil">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" style="background:none;border:none;cursor:pointer;">
                <img src="{{ asset('images/salir.png') }}" alt="salida">
            </button>
        </form>
    </div>
</header>

<!-- Calendario -->
<div id="calendar"></div>

<!-- FullCalendar JS -->
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');

    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        locale: 'es',
        events: [
            {
                title: 'Reserva Jardín',
                start: '2025-08-14'
            },
            {
                title: 'Reserva Casino',
                start: '2025-08-16'
            }
        ]
    });

    calendar.render();
});
</script>

</body>
</html>
