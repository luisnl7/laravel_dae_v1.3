<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Reporte de Grupos</title>
</head>
<body>
    <h1>Grupos del Torneo: {{ $torneo->nombre_torneo }}</h1>
    <table border="1" cellpadding="5">
        <thead>
            <tr>
                <th>ID</th>
                <th>Grupo</th>
            </tr>
        </thead>
        <tbody>
            @foreach($grupos as $grupo)
            <tr>
                <td>{{ $grupo->id }}</td>
                <td>{{ $grupo->grupo_letra }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
