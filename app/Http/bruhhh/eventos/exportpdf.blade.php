<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Reporte de Eventos</title>
</head>
<body>
    <h1>Eventos de los Partidos</h1>
    <table border="1" cellpadding="5">
        <thead>
            <tr>
                <th>ID</th>
                <th>Partido</th>
                <th>Jugador</th>
                <th>Evento</th>
                <th>Minuto</th>
            </tr>
        </thead>
        <tbody>
            @foreach($eventos as $evento)
            <tr>
                <td>{{ $evento->id }}</td>
                <td>{{ $evento->partido->equipoLocal->nombre_equipo }} vs {{ $evento->partido->equipoVisitante->nombre_equipo }}</td>
                <td>{{ $evento->jugador->nombre_jugador }}</td>
                <td>{{ $evento->tipo_evento }}</td>
                <td>{{ $evento->minuto }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
