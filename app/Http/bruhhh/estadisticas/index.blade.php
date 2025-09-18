<h1>Estadísticas de Jugadores</h1>

<a href="{{ route('torneos.estadisticas.create', $torneo->id) }}">Registrar Estadística</a>

<table border="1" cellpadding="5">
    <thead>
        <tr>
            <th>Jugador</th>
            <th>Goles</th>
            <th>Puntos</th>
            <th>Asistencias</th>
            <th>Tarjetas Amarillas</th>
            <th>Tarjetas Rojas</th>
            <th>Acciones</th>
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
            <td>
                <a href="{{ route('torneos.estadisticas.edit', [$torneo->id, $estadistica->id]) }}">Editar</a>
                <form action="{{ route('torneos.estadisticas.destroy', [$torneo->id, $estadistica->id]) }}" method="POST" style="display:inline">
                    @csrf @method('DELETE')
                    <button type="submit">Eliminar</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<a href="{{ route('torneos.estadisticas.exportpdf', $torneo->id) }}">Exportar PDF</a>
