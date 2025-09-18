<!DOCTYPE html>
<html>
<head>
    <title>Crear Torneo</title>
</head>
<body>
    <h1>Crear Nuevo Torneo</h1>

    <form action="{{ route('torneos.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label>Nombre del Torneo:</label>
        <input type="text" name="nombre_torneo" required><br>

        <label>Deporte:</label>
        <select name="deporte_torneo" required>
            <option value="Fútbol">Fútbol</option>
            <option value="Básquetbol">Básquetbol</option>
            <option value="Voleibol">Voleibol</option>
        </select><br>

        <label>Categoría:</label>
        <select name="categoria_torneo" required>
            <option value="Varonil">Varonil</option>
            <option value="Femenil">Femenil</option>
            <option value="Mixto">Mixto</option>
        </select><br>

        <label>Status:</label>
        <select name="status_torneo" required>
            <option value="Programado">Programado</option>
            <option value="Jugando">Jugando</option>
            <option value="Finalizado">Finalizado</option>
            <option value="Pospuesto">Pospuesto</option>
            <option value="Suspendido">Suspendido</option>
        </select><br>

        <label>Fecha de Inicio:</label>
        <input type="date" name="fecha_inicio" required><br>

        <label>Logo del Torneo:</label>
        <input type="file" name="logo_torneo"><br>

        <label>Descripción:</label><br>
        <textarea name="descripcion_torneo" rows="4" cols="50"></textarea><br>

        <button type="submit">Guardar</button>
    </form>

    <a href="{{ route('torneos.index') }}">Volver</a>
</body>
</html>
