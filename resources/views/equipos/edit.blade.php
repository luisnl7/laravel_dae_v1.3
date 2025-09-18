<!DOCTYPE html>
<html>
<head>
    <title>Editar Equipo</title>
</head>
<body>
    <h1>Editar Equipo en: {{ $torneo->nombre_torneo }}</h1>

    <form action="{{ route('torneos.equipos.update', [$torneo->id, $equipo->id]) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label>Nombre del Equipo:</label>
        <input type="text" name="nombre_equipo" value="{{ $equipo->nombre_equipo }}" required><br>

        <label>Logo del Equipo:</label>
        <input type="file" name="logo_equipo"><br>
        @if($equipo->logo_equipo)
            <img src="{{ asset('storage/'.$equipo->logo_equipo) }}" width="100">
        @endif
        <br>

        <label>Fundación (texto simbólico):</label>
        <input type="text" name="fundacion_equipo" value="{{ $equipo->fundacion_equipo }}"><br>

        <label>Uniforme (color / descripción):</label>
        <input type="text" name="uniforme_equipo" value="{{ $equipo->uniforme_equipo }}"><br>

        <button type="submit">Actualizar</button>
    </form>

    <a href="{{ route('torneos.equipos.index', $torneo->id) }}">Volver</a>
</body>
</html>
