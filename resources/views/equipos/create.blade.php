<!DOCTYPE html>
<html>
<head>
    <title>Crear Equipo</title>
</head>
<body>
    <h1>Crear Equipo en: {{ $torneo->nombre_torneo }}</h1>

    <form action="{{ route('torneos.equipos.store', $torneo->id) }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label>Nombre del Equipo:</label>
        <input type="text" name="nombre_equipo" required><br>

        <label>Logo del Equipo:</label>
        <input type="file" name="logo_equipo"><br>

        <label>Fundación (texto simbólico):</label>
        <input type="text" name="fundacion_equipo"><br>

        <label>Uniforme (color / descripción):</label>
        <input type="text" name="uniforme_equipo"><br>

        <button type="submit">Guardar</button>
    </form>

    <a href="{{ route('torneos.equipos.index', $torneo->id) }}">Volver</a>
</body>
</html>
