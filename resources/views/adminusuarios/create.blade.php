<!DOCTYPE html>
<html>
<head>
    <title>Crear Administrador</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
</head>
<body>
    <div class="container-fluid mt-4">
        <h2>Crear Administrador</h2>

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

        <form action="{{ route('admin.adminusuarios.store') }}" method="POST" enctype="multipart/form-data" class="row g-3">
            @csrf

            <div class="col-md-4">
                <label class="form-label">Nombre</label>
                <input type="text" name="nombre" value="{{ old('nombre') }}" class="form-control" required>
            </div>

            <div class="col-md-4">
                <label class="form-label">Apellido paterno</label>
                <input type="text" name="apellido_paterno" value="{{ old('apellido_paterno') }}" class="form-control" required>
            </div>

            <div class="col-md-4">
                <label class="form-label">Apellido materno</label>
                <input type="text" name="apellido_materno" value="{{ old('apellido_materno') }}" class="form-control">
            </div>

            <div class="col-md-4">
                <label class="form-label">Matrícula</label>
                <input type="text" name="matricula" value="{{ old('matricula') }}" class="form-control" required>
            </div>

            <div class="col-md-4">
                <label class="form-label">Teléfono</label>
                <input type="text" name="telefono" value="{{ old('telefono') }}" class="form-control" required>
            </div>

            <div class="col-md-4">
                <label class="form-label">Correo electrónico</label>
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
                <label class="form-label">Confirmar contraseña</label>
                <input type="password" name="password_confirmation" class="form-control" required>
            </div>

            <div class="col-md-4">
                <label class="form-label">Rol</label>
                <select name="rol" class="form-control" required>
                <option value="Administrador" selected>Administrador</option>
                <option value="Coordinador">Coordinador</option>
                <option value="Estudiante">Estudiante</option>
            </select>
            </div>

            <div class="col-md-4">
                <label class="form-label">Foto de perfil (opcional)</label>
                <input type="file" name="foto_perfil" accept="image/*" class="form-control">
            </div>

            <div class="col-12 mt-3">
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-save"></i> Guardar
                </button>
                <a href="{{ route('admin.adminusuarios.index') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>