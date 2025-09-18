<!DOCTYPE html>
<html>
<head>
    <title>Lista de Jugadores</title>
</head>
<body>
    <h1>Jugadores en {{ $equipo->nombre_equipo }}</h1>

    <a href="{{ route('equipos.jugadores.create', $equipo) }}">Registrar Jugador</a> |
    <a href="{{ route('jugadores.exportpdf', $equipo) }}">Exportar a PDF</a>

    <table border="1" cellpadding="5" cellspacing="0">
        <thead>
            <tr>
                <th>Nombre Completo</th>
                <th>Posición</th>
                <th>Dorsal</th>
                <th>Email</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($jugadores as $jugador)
            <tr>
                <td>{{ $jugador->nombre_jugador }} {{ $jugador->apellido_paterno }}</td>
                <td>{{ $jugador->posicion_jugador }}</td>
                <td>{{ $jugador->dorsal_jugador }}</td>
                <td>{{ $jugador->email }}</td>
                <td>
                    <a href="{{ route('equipos.jugadores.edit', [$equipo, $jugador]) }}">Editar</a> |
                    <form action="{{ route('equipos.jugadores.destroy', [$equipo, $jugador]) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Eliminar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <a href="{{ route('torneos.equipos.index', $equipo->torneo_id) }}">Volver a Equipos</a>
</body>
</html>
