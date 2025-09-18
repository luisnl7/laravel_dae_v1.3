<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Torneos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>

    <h1>Lista de Torneos</h1>

    <a href="{{ route('torneos.create') }}">Crear Nuevo Torneo</a> |
    <a href="{{ route('torneos.exportpdf') }}">Exportar a PDF</a>

    <table border="1" cellpadding="5" cellspacing="0">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Deporte</th>
                <th>Categoría</th>
                <th>Status</th>
                <th>Fecha Inicio</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($torneos as $torneo)
                <tr>
                    <td>{{ $torneo->nombre_torneo }}</td>
                    <td>{{ $torneo->deporte_torneo }}</td>
                    <td>{{ $torneo->categoria_torneo }}</td>
                    <td>{{ $torneo->status_torneo }}</td>
                    <td>{{ $torneo->fecha_inicio }}</td>
                    <td>
                        <a href="{{ route('torneos.edit', $torneo->id) }}">Editar</a> |
                        <form action="{{ route('torneos.destroy', $torneo->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Eliminar</button>
                        </form> |
                        <a href="{{ route('torneos.equipos.index', $torneo->id) }}">Ver Equipos</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>