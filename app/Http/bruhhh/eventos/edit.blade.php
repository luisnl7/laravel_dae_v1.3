<h1>Editar Evento</h1>

<form action="{{ route('torneos.eventos.update', [$torneo->id, $evento->id]) }}" method="POST">
    @csrf @method('PUT')

    <label>Partido:</label>
    <select name="partido_id">
        @foreach($partidos as $partido)
            <option value="{{ $partido->id }}" {{ $partido->id == $evento->partido_id ? 'selected' : '' }}>
                {{ $partido->equipoLocal->nombre_equipo }} vs {{ $partido->equipoVisitante->nombre_equipo }}
            </option>
        @endforeach
    </select>
    <br>

    <label>Jugador:</label>
    <select name="jugador_id">
        @foreach($jugadores as $jugador)
            <option value="{{ $jugador->id }}" {{ $jugador->id == $evento->jugador_id ? 'selected' : '' }}>
                {{ $jugador->nombre_jugador }}
            </option>
        @endforeach
    </select>
    <br>

    <label>Tipo Evento:</label>
    <select name="tipo_evento">
        <option value="Gol" {{ $evento->tipo_evento == 'Gol' ? 'selected' : '' }}>Gol</option>
        <option value="Asistencia" {{ $evento->tipo_evento == 'Asistencia' ? 'selected' : '' }}>Asistencia</option>
        <option value="Tarjeta Amarilla" {{ $evento->tipo_evento == 'Tarjeta Amarilla' ? 'selected' : '' }}>Tarjeta Amarilla</option>
        <option value="Tarjeta Roja" {{ $evento->tipo_evento == 'Tarjeta Roja' ? 'selected' : '' }}>Tarjeta Roja</option>
        <option value="Punto" {{ $evento->tipo_evento == 'Punto' ? 'selected' : '' }}>Punto</option>
    </select>
    <br>

    <label>Minuto:</label>
    <input type="number" name="minuto" value="{{ $evento->minuto }}">
    <br>

    <button type="submit">Actualizar</button>
</form>

<a href="{{ route('torneos.eventos.index', $torneo->id) }}">Regresar</a>
