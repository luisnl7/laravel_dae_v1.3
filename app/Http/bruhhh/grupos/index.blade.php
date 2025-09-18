<h1>Listado de Grupos</h1>

<a href="{{ route('torneos.grupos.create', $torneo->id) }}">Crear Grupo</a>

<table border="1" cellpadding="5">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre Grupo</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @foreach($grupos as $grupo)
        <tr>
            <td>{{ $grupo->id }}</td>
            <td>{{ $grupo->nombre_grupo }}</td>
            <td>
                <a href="{{ route('torneos.grupos.edit', [$torneo->id, $grupo->id]) }}">Editar</a>
                <form action="{{ route('torneos.grupos.destroy', [$torneo->id, $grupo->id]) }}" method="POST" style="display:inline">
                    @csrf @method('DELETE')
                    <button type="submit">Eliminar</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<a href="{{ route('torneos.grupos.export', $torneo->id) }}">Exportar PDF</a>
