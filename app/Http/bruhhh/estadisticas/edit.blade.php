<h1>Editar Estadística</h1>

<form action="{{ route('torneos.estadisticas.update', [$torneo->id, $estadistica->id]) }}" method="POST">
    @csrf @method('PUT')

    <label>Jugador:</label>
    <select name="jugador_id">
        @foreach($jugadores as $jugador)
            <option value="{{ $jugador->id }}" {{ $jugador->id == $estadistica->jugador_id ? 'selected' : '' }}>
                {{ $jugador->nombre_jugador }}
            </option>
        @endforeach
    </select>
    <br>

    <label>Goles:</label>
    <input type="number" name="goles" value="{{ $estadistica->goles }}">
    <br>

    <label>Puntos:</label>
    <input type="number" name="puntos" value="{{ $estadistica->puntos }}">
    <br>

    <label>Asistencias:</label>
    <input type="number" name="asistencias" value="{{ $estadistica->asistencias }}">
    <br>

    <label>Amarillas:</label>
    <input type="number" name="amarillas" value="{{ $estadistica->amarillas }}">
    <br>

    <label>Rojas:</label>
    <input type="number" name="rojas" value="{{ $estadistica->rojas }}">
    <br>

    <button type="submit">Actualizar</button>
</form>

<a href="{{ route('torneos.estadisticas.index', $torneo->id) }}">Regresar</a>
