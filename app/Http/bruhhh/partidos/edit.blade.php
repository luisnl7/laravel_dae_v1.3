<h1>Editar Partido</h1>

<form action="{{ route('torneos.partidos.update', [$torneo->id, $partido->id]) }}" method="POST">
    @csrf @method('PUT')

    <label>Equipo Local:</label>
    <select name="equipo_local_id">
        @foreach($equipos as $equipo)
            <option value="{{ $equipo->id }}" {{ $equipo->id == $partido->equipo_local_id ? 'selected' : '' }}>
                {{ $equipo->nombre_equipo }}
            </option>
        @endforeach
    </select>
    <br>

    <label>Equipo Visitante:</label>
    <select name="equipo_visitante_id">
        @foreach($equipos as $equipo)
            <option value="{{ $equipo->id }}" {{ $equipo->id == $partido->equipo_visitante_id ? 'selected' : '' }}>
                {{ $equipo->nombre_equipo }}
            </option>
        @endforeach
    </select>
    <br>

    <label>Fecha:</label>
    <input type="date" name="fecha" value="{{ $partido->fecha }}">
    <br>

    <label>Hora:</label>
    <input type="time" name="hora" value="{{ $partido->hora }}">
    <br>

    <label>Grupo:</label>
    <select name="grupo_id">
        @foreach($grupos as $grupo)
            <option value="{{ $grupo->id }}" {{ $grupo->id == $partido->grupo_id ? 'selected' : '' }}>
                {{ $grupo->nombre_grupo }}
            </option>
        @endforeach
    </select>
    <br>

    <label>Jornada:</label>
    <select name="jornada_id">
        @foreach($jornadas as $jornada)
            <option value="{{ $jornada->id }}" {{ $jornada->id == $partido->jornada_id ? 'selected' : '' }}>
                Jornada {{ $jornada->numero_jornada }}
            </option>
        @endforeach
    </select>
    <br>

    <button type="submit">Actualizar</button>
</form>

<a href="{{ route('torneos.partidos.index', $torneo->id) }}">Regresar</a>
