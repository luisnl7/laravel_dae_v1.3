<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Reporte de Partidos</title>
</head>
<body>
    <h1>Calendario de Partidos</h1>
    <table border="1" cellpadding="5">
        <thead>
            <tr>
                <th>ID</th>
                <th>Local</th>
                <th>Visitante</th>
                <th>Fecha</th>
                <th>Hora</th>
                <th>Grupo</th>
                <th>Jornada</th>
            </tr>
        </thead>
        <tbody>
            @foreach($partidos as $partido)
            <tr>
                <td>{{ $partido->id }}</td>
                <td>{{ $partido->equipoLocal->nombre_equipo }}</td>
                <td>{{ $partido->equipoVisitante->nombre_equipo }}</td>
                <td>{{ $partido->fecha }}</td>
                <td>{{ $partido->hora }}</td>
                <td>{{ $partido->grupo->nombre_grupo ?? '-' }}</td>
                <td>{{ $partido->jornada->numero_jornada ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
