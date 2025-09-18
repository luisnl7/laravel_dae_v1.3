<h1>Editar Jornada</h1>

<form action="{{ route('torneos.jornadas.update', [$torneo->id, $jornada->id]) }}" method="POST">
    @csrf @method('PUT')
    <label>Número Jornada:</label>
    <input type="number" name="numero_jornada" value="{{ $jornada->numero_jornada }}" required>
    <br>
    <button type="submit">Actualizar</button>
</form>

<a href="{{ route('torneos.jornadas.index', $torneo->id) }}">Regresar</a>
