<!DOCTYPE html>
<html>
<head>
    <title>Gestión de Coordinadores</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
</head>
<body>
    <div class="container-fluid mt-4">
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="h2">Gestión de Coordinadores</h1>
            <div class="btn-toolbar mb-2 mb-md-0">
                <a href="{{ route('admin.admincoordi.create') }}" class="btn btn-sm btn-outline-primary me-2">
                    <i class="bi bi-plus-circle"></i> Nuevo Coordinador
                </a>
                <a href="{{ route('admin.admincoordi.exportpdf') }}" class="btn btn-sm btn-outline-danger">
                    <i class="bi bi-file-earmark-pdf"></i> Exportar PDF
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Teléfono</th>
                        <th>Matrícula</th>
                        <th>Género</th>
                        <th>Fecha Registro</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @isset($items)
                        @forelse($items as $coordinador)
                        <tr>
                            <td>{{ $coordinador->id }}</td>
                            <td>{{ $coordinador->nombre }} {{ $coordinador->apellido_paterno }} {{ $coordinador->apellido_materno }}</td>
                            <td>{{ $coordinador->email }}</td>
                            <td>{{ $coordinador->telefono }}</td>
                            <td>{{ $coordinador->matricula }}</td>
                            <td>{{ $coordinador->genero ?? 'N/A' }}</td>
                            <td>{{ $coordinador->created_at->format('d/m/Y') }}</td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('admin.admincoordi.edit', $coordinador->id) }}" class="btn btn-warning" title="Editar">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('admin.admincoordi.destroy', $coordinador->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger" title="Eliminar" onclick="return confirm('¿Estás seguro de eliminar este coordinador?')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center">No hay coordinadores registrados</td>
                        </tr>
                        @endforelse
                    @else
                        <tr>
                            <td colspan="8" class="text-center text-danger">Error: No se pudieron cargar los datos</td>
                        </tr>
                    @endisset
                </tbody>
            </table>
            
            @isset($items)
                @if($items->hasPages())
                    <div class="d-flex justify-content-center mt-3">
                        {{ $items->links() }}
                    </div>
                @endif
            @endisset
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>