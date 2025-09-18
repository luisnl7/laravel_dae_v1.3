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
                    Partidos del Torneo: {{ $torneo->nombre_torneo }}
                </h2>
                <div>
                    <a href="{{ route('torneos.index', $torneo) }}" class="btn btn-secondary mr-2">
                        <i class="fas fa-arrow-left"></i> Volver al Torneo
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtros -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="fas fa-filter"></i> Filtros</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="jornada_filter">Filtrar por Jornada</label>
                                <select class="form-control" id="jornada_filter">
                                    <option value="">Todas las jornadas</option>
                                    @foreach($torneo->jornadas as $jornada)
                                    <option value="{{ $jornada->id }}">Jornada {{ $jornada->numero_jornada }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="status_filter">Filtrar por Estado</label>
                                <select class="form-control" id="status_filter">
                                    <option value="">Todos los estados</option>
                                    <option value="Programado">Programado</option>
                                    <option value="En Curso">En Curso</option>
                                    <option value="Finalizado">Finalizado</option>
                                    <option value="Suspendido">Suspendido</option>
                                    <option value="Aplazado">Aplazado</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="grupo_filter">Filtrar por Grupo</label>
                                <select class="form-control" id="grupo_filter">
                                    <option value="">Todos los grupos</option>
                                    @foreach($torneo->grupos as $grupo)
                                    <option value="{{ $grupo->id }}">{{ $grupo->nombre_grupo }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>&nbsp;</label>
                                <button class="btn btn-outline-secondary btn-block" onclick="resetFilters()">
                                    <i class="fas fa-sync"></i> Limpiar Filtros
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if($partidos->isEmpty())
    <div class="row">
        <div class="col-12">
            <div class="alert alert-info">
                <h5><i class="fas fa-info-circle"></i> No hay partidos programados</h5>
                <p class="mb-0">Este torneo no tiene partidos configurados. Puedes crearlos manualmente o usar el generador automático.</p>
            </div>
        </div>
    </div>
    @else
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Lista de Partidos ({{ $partidos->count() }})</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover mb-0">
                            <thead class="thead-dark">
                                <tr>
                                    <th>Fecha/Hora</th>
                                    <th>Jornada</th>
                                    <th>Local</th>
                                    <th>VS</th>
                                    <th>Visitante</th>
                                    <th>Grupo</th>
                                    <th>Resultado</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($partidos as $partido)
                                <tr class="partido-row" 
                                    data-jornada="{{ $partido->jornada_id }}"
                                    data-status="{{ $partido->status }}"
                                    data-grupo="{{ $partido->grupo_id }}">
                                    <td>
                                        <strong>{{ $partido->fecha_partido->format('d/m/Y') }}</strong><br>
                                        <small>{{ $partido->hora_partido }}</small>
                                        @if($partido->cancha)
                                        <br><small class="text-muted">{{ $partido->cancha }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        Jornada {{ $partido->jornada->numero_jornada }}
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if($partido->equipoLocal->logo_equipo)
                                            <img src="{{ asset('storage/' . $partido->equipoLocal->logo_equipo) }}" 
                                                 alt="{{ $partido->equipoLocal->nombre_equipo }}" 
                                                 class="img-thumbnail mr-2" 
                                                 style="width: 30px; height: 30px; object-fit: cover;">
                                            @endif
                                            {{ $partido->equipoLocal->nombre_equipo }}
                                        </div>
                                    </td>
                                    <td class="text-center">VS</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if($partido->equipoVisitante->logo_equipo)
                                            <img src="{{ asset('storage/' . $partido->equipoVisitante->logo_equipo) }}" 
                                                 alt="{{ $partido->equipoVisitante->nombre_equipo }}" 
                                                 class="img-thumbnail mr-2" 
                                                 style="width: 30px; height: 30px; object-fit: cover;">
                                            @endif
                                            {{ $partido->equipoVisitante->nombre_equipo }}
                                        </div>
                                    </td>
                                    <td>
                                        {{ $partido->grupo->nombre_grupo ?? 'Sin grupo' }}
                                    </td>
                                    <td class="text-center">
                                        @if($partido->status == 'Finalizado')
                                            @if($torneo->deporte_torneo == 'Fútbol')
                                                <strong>{{ $partido->goles_local }} - {{ $partido->goles_visitante }}</strong>
                                                @if($partido->ganador_penales !== null)
                                                <br><small class="text-muted">({{ $partido->ganador_penales ? 'Penales' : '' }})</small>
                                                @endif
                                            @elseif($torneo->deporte_torneo == 'Básquetbol')
                                                <strong>{{ $partido->puntos_local }} - {{ $partido->puntos_visitante }}</strong>
                                            @elseif($torneo->deporte_torneo == 'Voleibol')
                                                <strong>{{ $partido->sets_local }} - {{ $partido->sets_visitante }}</strong>
                                                <br><small class="text-muted">({{ $partido->puntos_local }}-{{ $partido->puntos_visitante }} pts)</small>
                                            @endif
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $badgeClass = 'secondary';
                                            if ($partido->status == 'Finalizado') $badgeClass = 'success';
                                            elseif ($partido->status == 'En Curso') $badgeClass = 'warning';
                                            elseif ($partido->status == 'Programado') $badgeClass = 'info';
                                            elseif ($partido->status == 'Suspendido') $badgeClass = 'danger';
                                            elseif ($partido->status == 'Aplazado') $badgeClass = 'dark';
                                        @endphp
                                        <span class="badge badge-{{ $badgeClass }}">{{ $partido->status }}</span>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('torneos.partidos.show', [$torneo, $partido]) }}" 
                                               class="btn btn-info" title="Ver detalles">
                                                <i class="fas fa-eye"> _ Detalles</i>
                                            </a>
                                            <a href="{{ route('torneos.partidos.edit', [$torneo, $partido]) }}" 
                                               class="btn btn-primary" title="Editar">
                                                <i class="fas fa-edit"> _ Editar _ Partido</i>
                                            </a>
                                            @if($partido->status != 'Finalizado')
                                            <a href="{{ route('torneos.partidos.registrar-resultado', [$torneo, $partido]) }}" 
                                               class="btn btn-success" title="Registrar resultado">
                                                <i class="fas fa-clipboard-check"> _ Insertar _ Resultado</i>
                                            </a>
                                            @endif
                                            <form action="{{ route('torneos.partidos.destroy', [$torneo, $partido]) }}" method="POST" class="d-inline">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-danger" 
                                                        onclick="return confirm('¿Eliminar este partido?')" title="Eliminar">
                                                    <i class="fas fa-trash"> _ Borrar _ Partido</i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

<script>
function resetFilters() {
    document.getElementById('jornada_filter').value = '';
    document.getElementById('status_filter').value = '';
    document.getElementById('grupo_filter').value = '';
    filterPartidos();
}

function filterPartidos() {
    const jornadaId = document.getElementById('jornada_filter').value;
    const status = document.getElementById('status_filter').value;
    const grupoId = document.getElementById('grupo_filter').value;
    
    document.querySelectorAll('.partido-row').forEach(row => {
        const showJornada = !jornadaId || row.getAttribute('data-jornada') == jornadaId;
        const showStatus = !status || row.getAttribute('data-status') == status;
        const showGrupo = !grupoId || row.getAttribute('data-grupo') == grupoId;
        
        row.style.display = (showJornada && showStatus && showGrupo) ? '' : 'none';
    });
}

document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('jornada_filter').addEventListener('change', filterPartidos);
    document.getElementById('status_filter').addEventListener('change', filterPartidos);
    document.getElementById('grupo_filter').addEventListener('change', filterPartidos);
});
</script>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>