<h1>Eventos en los Partidos</h1>

<a href="{{ route('torneos.eventos.create', $torneo->id) }}">Registrar Evento</a>

<table border="1" cellpadding="5">
    <thead>
        <tr>
            <th>ID</th>
            <th>Partido</th>
            <th>Jugador</th>
            <th>Tipo Evento</th>
            <th>Minuto</th>
            <th>Acciones</th>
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
            <td>
                <a href="{{ route('torneos.eventos.edit', [$torneo->id, $evento->id]) }}">Editar</a>
                <form action="{{ route('torneos.eventos.destroy', [$torneo->id, $evento->id]) }}" method="POST" style="display:inline">
                    @csrf @method('DELETE')
                    <button type="submit">Eliminar</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<a href="{{ route('torneos.eventos.exportpdf', $torneo->id) }}">Exportar PDF</a>
