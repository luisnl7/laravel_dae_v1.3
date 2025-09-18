<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Equipos - {{ $torneo->nombre_torneo }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>


<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h2>
                    <i class="fas fa-layer-group"></i> 
                    Grupos del Torneo: {{ $torneo->nombre_torneo }}
                </h2>
                <div>
                    <a href="{{ route('torneos.index', $torneo) }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Volver al Torneo
                    </a>
                </div>
            </div>
        </div>
    </div>

    @if($grupos->isEmpty())
    <div class="row">
        <div class="col-12">
            <div class="alert alert-info">
                <h5><i class="fas fa-info-circle"></i> No hay grupos creados</h5>
                <p class="mb-0">Este torneo no tiene grupos configurados. Puedes crearlos manualmente o usar el generador automático.</p>
                <div class="mt-3">
                    <a href="{{ route('torneos.generar', $torneo) }}" class="btn btn-primary">
                        <i class="fas fa-magic"></i> Generar Automáticamente
                    </a>
                </div>
            </div>
        </div>
    </div>
    @else
    <div class="row">
        @foreach($grupos as $grupo)
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card border-primary h-100">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-layer-group"></i> 
                        {{ $grupo->nombre_grupo }}
                    </h5>
                    <div class="btn-group">
                        <a href="{{ route('torneos.grupos.edit', [$torneo, $grupo]) }}" class="btn btn-sm btn-light">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('torneos.grupos.destroy', [$torneo, $grupo]) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-light" onclick="return confirm('¿Eliminar este grupo?')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
                <div class="card-body">
                    <h6 class="text-muted">Equipos ({{ $grupo->equipos->count() }})</h6>
                    
                    <div class="table-responsive">
                        <table class="table table-sm table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Equipo</th>
                                    <th class="text-center">PJ</th>
                                    <th class="text-center">Pts</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($grupo->equipos as $index => $equipo)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if($equipo->logo_equipo)
                                            <img src="{{ asset('storage/' . $equipo->logo_equipo) }}" alt="{{ $equipo->nombre_equipo }}" class="img-thumbnail mr-2" style="width: 30px; height: 30px; object-fit: cover;">
                                            @else
                                            <div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center mr-2" style="width: 30px; height: 30px;">
                                                <i class="fas fa-users text-white"></i>
                                            </div>
                                            @endif
                                            {{ $equipo->nombre_equipo }}
                                        </div>
                                    </td>
                                    <td class="text-center">0</td>
                                    <td class="text-center">0</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-transparent">
                    <a href="{{ route('torneos.grupos.show', [$torneo, $grupo]) }}" class="btn btn-outline-primary btn-block">
                        <i class="fas fa-eye"></i> Ver Detalles
                    </a>
                </div>

                <div class="text-center mt-4">
                    <a href="{{ route('torneos.grupos.exportpdf', $torneo) }}" class="btn btn-danger">
                        <i class="fas fa-file-pdf"></i> Exportar Reporte de Grupos
                    </a>
                </div>



            </div>
        </div>
        @endforeach
    </div>
    @endif
</div>


    
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>