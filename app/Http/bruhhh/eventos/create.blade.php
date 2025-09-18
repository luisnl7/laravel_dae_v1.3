<h1>Registrar Evento</h1>

<form action="{{ route('torneos.eventos.store', $torneo->id) }}" method="POST">
    @csrf

    <label>Partido:</label>
    <select name="partido_id">
        @foreach($partidos as $partido)
            <option value="{{ $partido->id }}">
                {{ $partido->equipoLocal->nombre_equipo }} vs {{ $partido->equipoVisitante->nombre_equipo }}
            </option>
        @endforeach
    </select>
    <br>

    <label>Jugador:</label>
    <select name="jugador_id">
        @foreach($jugadores as $jugador)
            <option value="{{ $jugador->id }}">{{ $jugador->nombre_jugador }}</option>
        @endforeach
    </select>
    <br>

    <label>Tipo Evento:</label>
    <select name="tipo_evento">
        <option value="Gol">Gol</option>
        <option value="Asistencia">Asistencia</option>
        <option value="Tarjeta Amarilla">Tarjeta Amarilla</option>
        <option value="Tarjeta Roja">Tarjeta Roja</option>
        <option value="Punto">Punto</option>
    </select>
    <br>

    <label>Minuto:</label>
    <input type="number" name="minuto" value="0">
    <br>

    <button type="submit">Guardar</button>
</form>

<a href="{{ route('torneos.eventos.index', $torneo->id) }}">Regresar</a>
