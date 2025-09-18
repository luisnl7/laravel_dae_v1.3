<h1>Crear Jornada</h1>

<form action="{{ route('torneos.jornadas.store', $torneo->id) }}" method="POST">
    @csrf
    <label>Número Jornada:</label>
    <input type="number" name="numero_jornada" required>
    <br>
    <button type="submit">Guardar</button>
</form>

<a href="{{ route('torneos.jornadas.index', $torneo->id) }}">Regresar</a>
