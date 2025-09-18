<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Reporte de Estadísticas</title>
</head>
<body>
    <h1>Estadísticas de Jugadores</h1>
    <table border="1" cellpadding="5">
        <thead>
            <tr>
                <th>Jugador</th>
                <th>Goles</th>
                <th>Puntos</th>
                <th>Asistencias</th>
                <th>Amarillas</th>
                <th>Rojas</th>
            </tr>
        </thead>
        <tbody>
            @foreach($estadisticas as $estadistica)
            <tr>
                <td>{{ $estadistica->jugador->nombre_jugador }}</td>
                <td>{{ $estadistica->goles }}</td>
                <td>{{ $estadistica->puntos }}</td>
                <td>{{ $estadistica->asistencias }}</td>
                <td>{{ $estadistica->amarillas }}</td>
                <td>{{ $estadistica->rojas }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
