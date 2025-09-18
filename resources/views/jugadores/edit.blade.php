<!DOCTYPE html>
<html>
<head>
    <title>Editar Jugador</title>
</head>
<body>
    <h1>Editar Jugador en {{ $equipo->nombre_equipo }}</h1>

    {{-- Errores --}}
    @if ($errors->any())
        <div style="color:red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('equipos.jugadores.update', [$equipo, $jugador]) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label>Nombre:</label>
        <input type="text" name="nombre_jugador" value="{{ old('nombre_jugador', $jugador->nombre_jugador) }}" required><br>

        <label>Apellido Paterno:</label>
        <input type="text" name="apellido_paterno" value="{{ old('apellido_paterno', $jugador->apellido_paterno) }}" required><br>

        <label>Apellido Materno:</label>
        <input type="text" name="apellido_materno" value="{{ old('apellido_materno', $jugador->apellido_materno) }}" required><br>

        <label>Ciudad:</label>
        <input type="text" name="ciudad_jugador" value="{{ old('ciudad_jugador', $jugador->ciudad_jugador) }}"><br>

        <label>Posición:</label>
        <input type="text" name="posicion_jugador" value="{{ old('posicion_jugador', $jugador->posicion_jugador) }}"><br>

        <label>Teléfono:</label>
        <input type="text" name="telefono" value="{{ old('telefono', $jugador->telefono) }}"><br>

        <label>Email:</label>
        <input type="email" name="email" value="{{ old('email', $jugador->email) }}"><br>

        <label>Matrícula:</label>
        <input type="text" name="matricula" value="{{ old('matricula', $jugador->matricula) }}"><br>

        <label>Fecha de Nacimiento:</label>
        <input type="date" name="fecha_nacimiento" value="{{ old('fecha_nacimiento', $jugador->fecha_nacimiento) }}"><br>

        <label>Peso (kg):</label>
        <input type="number" step="0.01" name="peso_jugador" value="{{ old('peso_jugador', $jugador->peso_jugador) }}"><br>

        <label>Altura (m):</label>
        <input type="number" step="0.01" name="altura_jugador" value="{{ old('altura_jugador', $jugador->altura_jugador) }}"><br>

        <label>Lateralidad:</label>
        <select name="lateralidad_jugador">
            @foreach (['Diestro','Zurdo','Ambas'] as $opt)
                <option value="{{ $opt }}" {{ old('lateralidad_jugador', $jugador->lateralidad_jugador) === $opt ? 'selected' : '' }}>{{ $opt }}</option>
            @endforeach
        </select><br>

        <label>Dorsal:</label>
        <input type="number" name="dorsal_jugador" value="{{ old('dorsal_jugador', $jugador->dorsal_jugador) }}"><br>

        <label>Género:</label>
        <select name="genero">
            @foreach (['Masculino','Femenino'] as $opt)
                <option value="{{ $opt }}" {{ old('genero', $jugador->genero) === $opt ? 'selected' : '' }}>{{ $opt }}</option>
            @endforeach
        </select><br>

        <label>Carrera:</label>
        <select name="carrera">
            @php
            $carreras = [
                'Licenciatura en Administración ( LAD )',
                'Ingeniería Ambiental y Sustentabilidad ( IAS )',
                'Ingeniería en Tecnologías de la Información ( IID )',
                'Ingeniería Financiera ( IFI )',
                'Ingeniería Industrial ( IIN )',
                'Ingeniería en Biotecnología ( IBT )',
                'Ingeniería en Sistemas Electrónicos ( ISE )',
            ];
            @endphp
            @foreach ($carreras as $c)
                <option value="{{ $c }}" {{ old('carrera', $jugador->carrera) === $c ? 'selected' : '' }}>{{ $c }}</option>
            @endforeach
        </select><br>

        <label>Turno:</label>
        <select name="turno">
            @foreach (['Matutino','Vespertino'] as $opt)
                <option value="{{ $opt }}" {{ old('turno', $jugador->turno) === $opt ? 'selected' : '' }}>{{ $opt }}</option>
            @endforeach
        </select><br>

        <label>Foto de Perfil:</label>
        <input type="file" name="foto_perfil"><br>
        @if($jugador->foto_perfil)
            <img src="{{ asset('storage/'.$jugador->foto_perfil) }}" width="100"><br>
        @endif

        <button type="submit">Actualizar</button>
    </form>

    <a href="{{ route('equipos.jugadores.index', $equipo) }}">Volver</a>
</body>
</html>
