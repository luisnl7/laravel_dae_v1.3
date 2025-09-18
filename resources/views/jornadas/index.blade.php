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
                    <i class="fas fa-calendar-alt"></i> 
                    Jornadas del Torneo: {{ $torneo->nombre_torneo }}
                </h2>
                <div>
                    <a href="{{ route('torneos.index', $torneo) }}" class="btn btn-secondary mr-2">
                        <i class="fas fa-arrow-left"></i> Volver al Torneo
                    </a>
                </div>
            </div>
        </div>
    </div>

    @if($jornadas->isEmpty())
    <div class="row">
        <div class="col-12">
            <div class="alert alert-info">
                <h5><i class="fas fa-info-circle"></i> No hay jornadas programadas</h5>
                <p class="mb-0">Este torneo no tiene jornadas configuradas. Usa el generador automático para crear las jornadas.</p>
            </div>
        </div>
    </div>
    @else
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Resumen de Jornadas</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 text-center">
                            <div class="border rounded p-3">
                                <h3 class="text-primary">{{ $jornadas->count() }}</h3>
                                <p class="mb-0">Total de Jornadas</p>
                            </div>
                        </div>
                        <div class="col-md-3 text-center">
                            <div class="border rounded p-3">
                                <h3 class="text-success">{{ $jornadas->where('status', 'Finalizada')->count() }}</h3>
                                <p class="mb-0">Jornadas Finalizadas</p>
                            </div>
                        </div>
                        <div class="col-md-3 text-center">
                            <div class="border rounded p-3">
                                <h3 class="text-warning">{{ $jornadas->where('status', 'En Curso')->count() }}</h3>
                                <p class="mb-0">Jornadas en Curso</p>
                            </div>
                        </div>
                        <div class="col-md-3 text-center">
                            <div class="border rounded p-3">
                                <h3 class="text-info">{{ $jornadas->where('status', 'Programada')->count() }}</h3>
                                <p class="mb-0">Jornadas Programadas</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        @foreach($jornadas as $jornada)
        <div class="col-md-6 col-lg-4 mb-4">
            @php
                $statusColor = 'secondary';
                if ($jornada->status == 'Finalizada') $statusColor = 'success';
                elseif ($jornada->status == 'En Curso') $statusColor = 'warning';
                elseif ($jornada->status == 'Programada') $statusColor = 'info';
            @endphp
            
            <div class="card h-100 border-{{ $statusColor }}">
                <div class="card-header bg-{{ $statusColor }} text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-calendar-day"></i> 
                        {{ $jornada->nombre_jornada }}
                    </h5>
                    <span class="badge badge-light">{{ $jornada->status }}</span>
                </div>
                <div class="card-body">
                    <p class="card-text">
                        <i class="fas fa-hashtag"></i> 
                        <strong>Número:</strong> {{ $jornada->numero_jornada }}
                    </p>
                    <p class="card-text">
                        <i class="fas fa-calendar"></i> 
                        <strong>Fecha Inicio:</strong> {{ $jornada->fecha_inicio->format('d/m/Y') }}
                    </p>
                    <p class="card-text">
                        <i class="fas fa-calendar-check"></i> 
                        <strong>Fecha Fin:</strong> {{ $jornada->fecha_fin->format('d/m/Y') }}
                    </p>
                    <p class="card-text">
                        <i class="fas fa-futbol"></i> 
                        <strong>Partidos:</strong> {{ $jornada->partidos->count() }}
                    </p>
                </div>
                <div class="card-footer bg-transparent">
                    <div class="btn-group w-100">
                        <a href="{{ route('torneos.jornadas.show', [$torneo, $jornada]) }}" class="btn btn-outline-primary">
                            <i class="fas fa-eye"></i> Ver
                        </a>
                        <a href="{{ route('torneos.jornadas.edit', [$torneo, $jornada]) }}" class="btn btn-outline-secondary">
                            <i class="fas fa-edit"></i> Editar
                        </a>
                        <!-- Botón para exportar jornada individual -->
                        <a href="{{ route('torneos.jornadas.exportjornada', [$torneo, $jornada]) }}" class="btn btn-outline-info">
                            <i class="fas fa-file-pdf"></i>
                        </a>
                        <form action="{{ route('torneos.jornadas.destroy', [$torneo, $jornada]) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger" onclick="return confirm('¿Eliminar esta jornada?')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="row mt-4">
        <div class="col-12 text-center">
            <a href="{{ route('torneos.jornadas.exportpdf', $torneo) }}" class="btn btn-danger mr-2">
                <i class="fas fa-file-pdf"></i> Exportar Reporte por Equipos
            </a>
            <br>
            <a href="{{ route('torneos.jornadas.exporttodas', $torneo) }}" class="btn btn-info mr-2">
            <i class="fas fa-file-pdf"></i> Exportar Todas las Jornadas
            </a>
        </div>
    </div>
    @endif
</div>


    
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>