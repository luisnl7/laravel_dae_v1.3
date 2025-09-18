<!DOCTYPE html>
<html>
<head>
    <title>Editar Torneo</title>
</head>
<body>
    <h1>Editar Torneo</h1>

    <form action="{{ route('torneos.update', $torneo->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label>Nombre del Torneo:</label>
        <input type="text" name="nombre_torneo" value="{{ $torneo->nombre_torneo }}" required><br>

        <label>Deporte:</label>
        <select name="deporte_torneo" required>
            @foreach (['Fútbol','Básquetbol','Voleibol'] as $opt)
                <option value="{{ $opt }}" {{ $torneo->deporte_torneo === $opt ? 'selected' : '' }}>{{ $opt }}</option>
            @endforeach
        </select><br>

        <label>Categoría:</label>
        <select name="categoria_torneo" required>
            @foreach (['Varonil','Femenil','Mixto'] as $opt)
                <option value="{{ $opt }}" {{ $torneo->categoria_torneo === $opt ? 'selected' : '' }}>{{ $opt }}</option>
            @endforeach
        </select><br>

        <label>Status:</label>
        <select name="status_torneo" required>
            @foreach (['Programado','Jugando','Finalizado','Pospuesto','Suspendido'] as $opt)
                <option value="{{ $opt }}" {{ $torneo->status_torneo === $opt ? 'selected' : '' }}>{{ $opt }}</option>
            @endforeach
        </select><br>

        <label>Fecha de Inicio:</label>
        <input type="date" name="fecha_inicio" value="{{ $torneo->fecha_inicio }}" required><br>

        <label>Logo del Torneo:</label>
        <input type="file" name="logo_torneo"><br>
        @if($torneo->logo_torneo)
            <img src="{{ asset('storage/'.$torneo->logo_torneo) }}" width="100">
        @endif
        <br>

        <label>Descripción:</label><br>
        <textarea name="descripcion_torneo" rows="4" cols="50">{{ $torneo->descripcion_torneo }}</textarea><br>

        <button type="submit">Actualizar</button>
    </form>

    <a href="{{ route('torneos.index') }}">Volver</a>
</body>
</html>
