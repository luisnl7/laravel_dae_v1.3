<h1>Editar Grupo</h1>

<form action="{{ route('torneos.grupos.update', [$torneo->id, $grupo->id]) }}" method="POST">
    @csrf @method('PUT')
    <label>Nombre Grupo:</label>
    <input type="text" name="nombre_grupo" value="{{ $grupo->nombre_grupo }}" required>
    <br>
    <button type="submit">Actualizar</button>
</form>

<a href="{{ route('torneos.grupos.index', $torneo->id) }}">Regresar</a>
