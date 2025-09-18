<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Reporte de Jornadas</title>
</head>
<body>
    <h1>Jornadas del Torneo</h1>
    <table border="1" cellpadding="5">
        <thead>
            <tr>
                <th>ID</th>
                <th>Número Jornada</th>
            </tr>
        </thead>
        <tbody>
            @foreach($jornadas as $jornada)
            <tr>
                <td>{{ $jornada->id }}</td>
                <td>{{ $jornada->numero_jornada }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
