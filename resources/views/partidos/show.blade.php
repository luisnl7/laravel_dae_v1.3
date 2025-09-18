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
                    <i class="fas fa-futbol"></i> 
                    Detalles del Partido
                </h2>
                <div>
                    <a href="{{ route('torneos.partidos.index', $torneo) }}" class="btn btn-secondary mr-2">
                        <i class="fas fa-arrow-left"></i> Volver a Partidos
                    </a>
                    <a href="{{ route('torneos.partidos.editar-resultado', [$torneo, $partido]) }}" class="btn btn-outline-warning">
                        <i class="fas fa-edit"></i> Editar Resultado
                    </a>
                    @if($partido->status != 'Finalizado')
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Información Principal -->
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Información del Partido</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="text-center mb-4">
                                <h4>Local</h4>
                                @if($partido->equipoLocal->logo_equipo)
                                <img src="{{ asset('storage/' . $partido->equipoLocal->logo_equipo) }}" 
                                     alt="{{ $partido->equipoLocal->nombre_equipo }}" 
                                     class="img-fluid mb-2" style="max-height: 100px;">
                                @endif
                                <h3>{{ $partido->equipoLocal->nombre_equipo }}</h3>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="text-center mb-4">
                                <h4>Visitante</h4>
                                @if($partido->equipoVisitante->logo_equipo)
                                <img src="{{ asset('storage/' . $partido->equipoVisitante->logo_equipo) }}" 
                                     alt="{{ $partido->equipoVisitante->nombre_equipo }}" 
                                     class="img-fluid mb-2" style="max-height: 100px;">
                                @endif
                                <h3>{{ $partido->equipoVisitante->nombre_equipo }}</h3>
                            </div>
                        </div>
                    </div>

                <div class="row text-center">
                    <div class="col-12">
                        @if($partido->status == 'Finalizado')
                            <div class="display-4 font-weight-bold">
                                @if(strtolower(trim($torneo->deporte_torneo)) == 'fútbol' || $torneo->deporte_torneo == 'Fútbol')
                                    {{ $partido->goles_local ?? 0 }} - {{ $partido->goles_visitante ?? 0 }}
                                @elseif(strtolower(trim($torneo->deporte_torneo)) == 'básquetbol' || strtolower(trim($torneo->deporte_torneo)) == 'baloncesto')
                                    @if($partido->puntos_local === null || $partido->puntos_visitante === null)
                                        <span class="text-danger">Puntos no registrados</span>
                                    @else
                                        {{ $partido->puntos_local }} - {{ $partido->puntos_visitante }}
                                    @endif
                                @elseif(strtolower(trim($torneo->deporte_torneo)) == 'voleibol' || $torneo->deporte_torneo == 'Voleibol')
                                    @if($partido->sets_local === null || $partido->sets_visitante === null)
                                        <span class="text-danger">Sets no registrados</span>
                                    @elseif($partido->puntos_local === null || $partido->puntos_visitante === null)
                                        <span class="text-danger">Puntos no registrados</span>
                                    @else
                                        ({{ $partido->puntos_local }}) {{ $partido->sets_local }} - {{ $partido->sets_visitante }} ({{ $partido->puntos_visitante }})
                                    @endif
                                @else
                                    {{ $partido->goles_local ?? $partido->puntos_local ?? $partido->sets_local ?? 0 }} 
                                    - 
                                    {{ $partido->goles_visitante ?? $partido->puntos_visitante ?? $partido->sets_visitante ?? 0 }}
                                @endif
                            </div>
                            <p class="text-muted">
                                @if(strtolower(trim($torneo->deporte_torneo)) == 'fútbol' && $partido->ganador_penales !== null)
                                    {{ $partido->ganador_penales ? 'Ganó por penales' : 'Perdió por penales' }}
                                @else
                                    = Marcador Final =
                                @endif
                                @if(strtolower(trim($torneo->deporte_torneo)) == 'fútbol')
                                @elseif(strtolower(trim($torneo->deporte_torneo)) == 'básquetbol' || strtolower(trim($torneo->deporte_torneo)) == 'baloncesto')
                                @elseif(strtolower(trim($torneo->deporte_torneo)) == 'voleibol')
                                @endif
                            </p>
                        @else
                            <div class="display-4 font-weight-bold text-muted">VS</div>
                            <p class="text-muted">Partido {{ $partido->status }}</p>
                        @endif
                    </div>
                </div>
                </div>
            </div>

            <!-- Detalles del Partido -->
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">Detalles</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong><i class="fas fa-calendar"></i> Fecha:</strong> {{ $partido->fecha_partido->format('d/m/Y') }}</p>
                            <p><strong><i class="fas fa-clock"></i> Hora:</strong> {{ $partido->hora_partido }}</p>
                            <p><strong><i class="fas fa-map-marker-alt"></i> Cancha:</strong> {{ $partido->cancha ?? 'Por definir' }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong><i class="fas fa-calendar-day"></i> Jornada:</strong> {{ $partido->jornada->nombre_jornada }}</p>
                            <p><strong><i class="fas fa-layer-group"></i> Grupo:</strong> {{ $partido->grupo->nombre_grupo ?? 'Sin grupo' }}</p>
                            <p><strong><i class="fas fa-info-circle"></i> Estado:</strong> 
                                @php
                                    $badgeClass = 'secondary';
                                    if ($partido->status == 'Finalizado') $badgeClass = 'success';
                                    elseif ($partido->status == 'En Curso') $badgeClass = 'warning';
                                    elseif ($partido->status == 'Programado') $badgeClass = 'info';
                                    elseif ($partido->status == 'Suspendido') $badgeClass = 'danger';
                                    elseif ($partido->status == 'Aplazado') $badgeClass = 'dark';
                                @endphp
                                <span class="badge badge-{{ $badgeClass }}">{{ $partido->status }}</span>
                            </p>
                        </div>
                    </div>

                    @if($partido->observaciones)
                    <div class="mt-3">
                        <strong><i class="fas fa-sticky-note"></i> Observaciones:</strong>
                        <p class="border rounded p-3">{{ $partido->observaciones }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Panel Lateral -->
        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0">Acciones</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('torneos.partidos.export-cedula', [$torneo, $partido]) }}" class="btn btn-outline-primary">
                            <i class="fas fa-file-pdf"></i> Exportar Cédula
                        </a>
                        <a href="{{ route('torneos.partidos.edit', [$torneo, $partido]) }}" class="btn btn-outline-secondary">
                            <i class="fas fa-edit"></i> Editar Partido
                        </a>
                        @if($partido->status != 'Finalizado')
                        <a href="{{ route('torneos.partidos.registrar-resultado', [$torneo, $partido]) }}" class="btn btn-outline-success">
                            <i class="fas fa-clipboard-check"></i> Registrar Resultado
                        </a>
                        @endif
                        <form action="{{ route('torneos.partidos.destroy', [$torneo, $partido]) }}" method="POST" class="d-grid">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger" onclick="return confirm('¿Eliminar este partido?')">
                                <i class="fas fa-trash"></i> Eliminar Partido
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Información del Torneo -->
            <div class="card">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0">Información del Torneo</h5>
                </div>
                <div class="card-body">
                    <p><strong>Torneo:</strong> {{ $torneo->nombre_torneo }}</p>
                    <p><strong>Deporte:</strong> {{ $torneo->deporte_torneo }}</p>
                    <p><strong>Categoría:</strong> {{ $torneo->categoria_torneo }}</p>
                    <p><strong>Fecha Inicio:</strong> {{ $torneo->fecha_inicio->format('d/m/Y') }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

    
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>