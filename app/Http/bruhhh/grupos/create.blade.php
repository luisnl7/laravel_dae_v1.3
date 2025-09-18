<h1>Crear Grupo</h1>

<form action="{{ route('torneos.grupos.store', $torneo->id) }}" method="POST">
    @csrf
    <label>Nombre Grupo:</label>
    <input type="text" name="nombre_grupo" required>
    <br>
    <button type="submit">Guardar</button>
</form>

<a href="{{ route('torneos.grupos.index', $torneo->id) }}">Regresar</a>
