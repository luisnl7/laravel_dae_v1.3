<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Estudiantes</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background-color: #1a1a1a;
            color: #ffffff; /* Todas las letras del body en blanco */
            font-family: 'Arial', sans-serif;
        }

        aside {
            float: right;
            width: 60%; /* Ancho del aside: 80% del contenedor padre */
            max-width: 1000px; /* Máximo ancho: 1000px */
            margin: 40px; /* Margen exterior: 20px en todos los lados */
            padding: 40px; /* Relleno interior: 20px en todos los lados */
            background: linear-gradient(135deg, #2c2c2c 0%, #1f1f1f 100%);
            border-radius: 22px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.5);
            border: 1px solid #444;
        }

        .crud-content {
            padding: 55px;
        }

        .table {
            background-color: #2a2a2a;
            border-radius: 28px;
            overflow: hidden;
            color: #ffffff; /* Letras de la tabla en blanco */
        }

        .table-dark th {
            background-color: #1c2526;
            color: #ffffff; /* Letras del encabezado en blanco */
            font-weight: 600;
        }

        .table-striped tbody tr:nth-of-type(odd) {
            background-color: #333;
            color: #ffffff; /* Letras en filas impares en blanco */
        }

        .table-hover tbody tr:hover {
            background-color: #444;
            color: #ffffff; /* Letras en hover en blanco */
            transition: background-color 0.3s ease;
        }

        .btn-outline-primary {
            border-color: #007bff;
            color: #ffffff; /* Letras de botón primario en blanco */
            transition: all 0.3s ease;
        }

        .btn-outline-primary:hover {
            background-color: #007bff;
            color: #ffffff; /* Letras en hover en blanco */
            box-shadow: 0 4px 8px rgba(0, 123, 255, 0.3);
        }

        .btn-outline-danger {
            border-color: #dc3545;
            color: #ffffff; /* Letras de botón peligro en blanco */
        }

        .btn-outline-danger:hover {
            background-color: #dc3545;
            color: #ffffff; /* Letras en hover en blanco */
            box-shadow: 0 4px 8px rgba(220, 53, 69, 0.3);
        }

        .btn-warning {
            background-color: #ffc107;
            border-color: #ffc107;
            color: #ffffff; /* Letras de botón warning en blanco */
        }

        .btn-warning:hover {
            background-color: #e0a800;
            color: #ffffff; /* Letras en hover en blanco */
            box-shadow: 0 4px 8px rgba(230, 228, 225, 0.3);
        }

        .btn-danger {
            background-color: #dc3545;
            border-color: #dc3545;
            color: #ffffff; /* Letras de botón danger en blanco */
        }

        .btn-danger:hover {
            background-color: #c82333;
            color: #ffffff; /* Letras en hover en blanco */
            box-shadow: 0 4px 8px rgba(220, 53, 69, 0.3);
        }

        .alert-success {
            background-color: #155724;
            color: #ffffff; /* Letras de la alerta en blanco */
            border-color: #c3e6cb;
        }

        .pagination-container .pagination .page-link {
            background-color: #2a2a2a;
            color: #ffffff; /* Letras de paginación en blanco */
            border: 1px solid #444;
            transition: all 0.3s ease;
        }

        .pagination-container .pagination .page-link:hover {
            background-color: #007bff;
            color: #ffffff; /* Letras en hover en blanco */
            border-color: #007bff;
        }

        .pagination-container .pagination .page-item.active .page-link {
            background-color: #007bff;
            border-color: #007bff;
            color: #ffffff; /* Letras en página activa en blanco */
        }

        h1.h2 {
            color: #ffffff; /* Letras del título en blanco */
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.3);
        }

        /* Ajuste para pantallas pequeñas */
        @media (max-width: 568px) {
            aside {
                width: 100%; /* Ancho en pantallas pequeñas: 100% */
                margin: 10px; /* Margen en pantallas pequeñas: 10px */
            }
        }
    </style>
</head>
<body>
    <aside>
        <div class="crud-content">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Gestión de Estudiantes</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <a href="{{ route('admin.adminestudi.create') }}" class="btn btn-sm btn-outline-primary me-2">
                        <i class="bi bi-plus-circle"></i> Nuevo Estudiante
                    </a>
                    <a href="{{ route('admin.adminestudi.exportpdf') }}" class="btn btn-sm btn-outline-danger">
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
                            <th>Matrícula</th>
                            <th>Cuatrimestre</th>
                            <th>Turno</th>
                            <th>Grupo</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @isset($items)
                            @forelse($items as $estudiante)
                                <tr>
                                    <td>{{ $estudiante->id }}</td>
                                    <td>{{ $estudiante->nombre }} {{ $estudiante->apellido_paterno }} {{ $estudiante->apellido_materno }}</td>
                                    <td>{{ $estudiante->email }}</td>
                                    <td>{{ $estudiante->matricula }}</td>
                                    <td>{{ $estudiante->cuatrimestre }}</td>
                                    <td>{{ $estudiante->turno }}</td>
                                    <td>{{ $estudiante->grupo }}</td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('admin.adminestudi.edit', $estudiante->id) }}" class="btn btn-warning" title="Editar">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form action="{{ route('admin.adminestudi.destroy', $estudiante->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger" title="Eliminar" onclick="return confirm('¿Estás seguro de eliminar este estudiante?')">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center">No hay estudiantes registrados</td>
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
                        <div class="pagination-container mt-3">
                            {{ $items->links('pagination::bootstrap-5') }}
                        </div>
                    @endif
                @endisset
            </div>
        </div>
    </aside>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>