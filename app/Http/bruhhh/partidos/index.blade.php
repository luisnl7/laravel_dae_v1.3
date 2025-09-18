<h1>Listado de Partidos</h1>

<a href="{{ route('torneos.partidos.create', $torneo->id) }}">Crear Partido</a>

<table border="1" cellpadding="5">
    <thead>
        <tr>
            <th>ID</th>
            <th>Equipo Local</th>
            <th>Equipo Visitante</th>
            <th>Fecha</th>
            <th>Hora</th>
            <th>Grupo</th>
            <th>Jornada</th>
            <th>Acciones</th>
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
            <td>
                <a href="{{ route('torneos.partidos.edit', [$torneo->id, $partido->id]) }}">Editar</a>
                <form action="{{ route('torneos.partidos.destroy', [$torneo->id, $partido->id]) }}" method="POST" style="display:inline">
                    @csrf @method('DELETE')
                    <button type="submit">Eliminar</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<a href="{{ route('torneos.partidos.exportpdf', $torneo->id) }}">Exportar PDF</a>
