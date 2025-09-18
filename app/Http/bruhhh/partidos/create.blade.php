<h1>Crear Partido</h1>

<form action="{{ route('torneos.partidos.store', $torneo->id) }}" method="POST">
    @csrf

    <label>Equipo Local:</label>
    <select name="equipo_local_id">
        @foreach($equipos as $equipo)
            <option value="{{ $equipo->id }}">{{ $equipo->nombre_equipo }}</option>
        @endforeach
    </select>
    <br>

    <label>Equipo Visitante:</label>
    <select name="equipo_visitante_id">
        @foreach($equipos as $equipo)
            <option value="{{ $equipo->id }}">{{ $equipo->nombre_equipo }}</option>
        @endforeach
    </select>
    <br>

    <label>Fecha:</label>
    <input type="date" name="fecha" required>
    <br>

    <label>Hora:</label>
    <input type="time" name="hora" required>
    <br>

    <label>Grupo:</label>
    <select name="grupo_id">
        @foreach($grupos as $grupo)
            <option value="{{ $grupo->id }}">{{ $grupo->nombre_grupo }}</option>
        @endforeach
    </select>
    <br>

    <label>Jornada:</label>
    <select name="jornada_id">
        @foreach($jornadas as $jornada)
            <option value="{{ $jornada->id }}">Jornada {{ $jornada->numero_jornada }}</option>
        @endforeach
    </select>
    <br>

    <button type="submit">Guardar</button>
</form>

<a href="{{ route('torneos.partidos.index', $torneo->id) }}">Regresar</a>
