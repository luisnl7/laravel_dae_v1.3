<!DOCTYPE html>
<html>
<head>
    <title>Crear Estudiante</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
</head>
<body>
    <div class="container-fluid mt-4">
        <h2>Crear Estudiante</h2>

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Errores:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.adminestudi.store') }}" method="POST" enctype="multipart/form-data" class="row g-3">
            @csrf

            <!-- Información Personal -->
            <div class="col-md-4">
                <label class="form-label">Nombre</label>
                <input type="text" name="nombre" value="{{ old('nombre') }}" class="form-control" required>
            </div>

            <div class="col-md-4">
                <label class="form-label">Apellido Paterno</label>
                <input type="text" name="apellido_paterno" value="{{ old('apellido_paterno') }}" class="form-control" required>
            </div>

            <div class="col-md-4">
                <label class="form-label">Apellido Materno</label>
                <input type="text" name="apellido_materno" value="{{ old('apellido_materno') }}" class="form-control">
            </div>

            <div class="col-md-4">
                <label class="form-label">Teléfono</label>
                <input type="text" name="telefono" value="{{ old('telefono') }}" class="form-control" required>
            </div>

            <div class="col-md-4">
                <label class="form-label">Género</label>
                <select name="genero" class="form-control">
                    <option value="">Seleccionar...</option>
                    <option value="Masculino" {{ old('genero') == 'Masculino' ? 'selected' : '' }}>Masculino</option>
                    <option value="Femenino" {{ old('genero') == 'Femenino' ? 'selected' : '' }}>Femenino</option>
                    <option value="Otro" {{ old('genero') == 'Otro' ? 'selected' : '' }}>Otro</option>
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label">Nacionalidad</label>
                <input type="text" name="nacionalidad" value="{{ old('nacionalidad') }}" class="form-control">
            </div>

            <!-- Información Académica -->
            <div class="col-md-4">
                <label class="form-label">Matrícula</label>
                <input type="text" name="matricula" value="{{ old('matricula') }}" class="form-control" required>
            </div>

            <div class="col-md-4">
                <label class="form-label">Cuatrimestre</label>
                <select name="cuatrimestre" class="form-control" required>
                    <option value="">Seleccionar...</option>
                    @for($i = 1; $i <= 12; $i++)
                        <option value="{{ $i }}" {{ old('cuatrimestre') == $i ? 'selected' : '' }}>{{ $i }}</option>
                    @endfor
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label">Turno</label>
                <select name="turno" class="form-control" required>
                    <option value="">Seleccionar...</option>
                    <option value="Matutino" {{ old('turno') == 'Matutino' ? 'selected' : '' }}>Matutino</option>
                    <option value="Vespertino" {{ old('turno') == 'Vespertino' ? 'selected' : '' }}>Vespertino</option>
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label">Grupo</label>
                <select name="grupo" class="form-control" required>
                    <option value="">Seleccionar...</option>
                    @foreach(range('A', 'Z') as $letra)
                        <option value="{{ $letra }}" {{ old('grupo') == $letra ? 'selected' : '' }}>Grupo {{ $letra }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Credenciales -->
            <div class="col-md-4">
                <label class="form-label">Correo Electrónico</label>
                <input type="email" name="email" value="{{ old('email') }}" class="form-control" required>
            </div>

            <div class="col-md-4">
                <label class="form-label">Usuario</label>
                <input type="text" name="usuario" value="{{ old('usuario') }}" class="form-control" required>
            </div>

            <div class="col-md-4">
                <label class="form-label">Contraseña</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <div class="col-md-4">
                <label class="form-label">Confirmar Contraseña</label>
                <input type="password" name="password_confirmation" class="form-control" required>
            </div>

            <div class="col-md-4">
                <label class="form-label">Foto de Perfil (opcional)</label>
                <input type="file" name="foto_perfil" accept="image/*" class="form-control">
            </div>

            <input type="hidden" name="rol" value="Estudiante">

            <div class="col-12 mt-3">
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-save"></i> Guardar Estudiante
                </button>
                <a href="{{ route('admin.adminestudi.index') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>