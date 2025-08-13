<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <table>
    <tr>
        <th>Título</th>
        <th>Fecha</th>
    </tr>
    @foreach ($events as $event)
        <tr>
            <td>{{ $event->getSummary() }}</td>
            <td>{{ $event->getStart()->getDateTime() ?? $event->getStart()->getDate() }}</td>
        </tr>
    @endforeach
</table>

</body>
</html>