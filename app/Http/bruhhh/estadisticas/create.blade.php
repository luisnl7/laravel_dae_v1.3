<h1>Registrar Estadística</h1>

<form action="{{ route('torneos.estadisticas.store', $torneo->id) }}" method="POST">
    @csrf

    <label>Jugador:</label>
    <select name="jugador_id">
        @foreach($jugadores as $jugador)
            <option value="{{ $jugador->id }}">{{ $jugador->nombre_jugador }}</option>
        @endforeach
    </select>
    <br>

    <label>Goles:</label>
    <input type="number" name="goles" value="0">
    <br>

    <label>Puntos:</label>
    <input type="number" name="puntos" value="0">
    <br>

    <label>Asistencias:</label>
    <input type="number" name="asistencias" value="0">
    <br>

    <label>Amarillas:</label>
    <input type="number" name="amarillas" value="0">
    <br>

    <label>Rojas:</label>
    <input type="number" name="rojas" value="0">
    <br>

    <button type="submit">Guardar</button>
</form>

<a href="{{ route('torneos.estadisticas.index', $torneo->id) }}">Regresar</a>
