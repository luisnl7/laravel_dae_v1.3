<h1>Listado de Jornadas</h1>

<a href="{{ route('torneos.jornadas.create', $torneo->id) }}">Crear Jornada</a>

<table border="1" cellpadding="5">
    <thead>
        <tr>
            <th>ID</th>
            <th>Número Jornada</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @foreach($jornadas as $jornada)
        <tr>
            <td>{{ $jornada->id }}</td>
            <td>{{ $jornada->numero_jornada }}</td>
            <td>
                <a href="{{ route('torneos.jornadas.edit', [$torneo->id, $jornada->id]) }}">Editar</a>
                <form action="{{ route('torneos.jornadas.destroy', [$torneo->id, $jornada->id]) }}" method="POST" style="display:inline">
                    @csrf @method('DELETE')
                    <button type="submit">Eliminar</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<a href="{{ route('torneos.jornadas.exportpdf', $torneo->id) }}">Exportar PDF</a>
