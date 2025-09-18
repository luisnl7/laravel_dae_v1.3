<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h2>
                    <i class="fas fa-calendar-day"></i> 
                    {{ $jornada->nombre_jornada }}
                </h2>
                <div>
                    <a href="{{ route('torneos.jornadas.index', $torneo) }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Volver a Jornadas
                    </a>
                    <a href="{{ route('torneos.jornadas.edit', [$torneo, $jornada]) }}" class="btn btn-primary">
                        <i class="fas fa-edit"></i> Editar
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Información de la Jornada</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <strong><i class="fas fa-hashtag"></i> Número:</strong><br>
                        {{ $jornada->numero_jornada }}
                    </div>
                    <div class="mb-3">
                        <strong><i class="fas fa-calendar"></i> Fecha Inicio:</strong><br>
                        {{ $jornada->fecha_inicio->format('d/m/Y') }}
                    </div>
                    <div class="mb-3">
                        <strong><i class="fas fa-calendar-check"></i> Fecha Fin:</strong><br>
                        {{ $jornada->fecha_fin->format('d/m/Y') }}
                    </div>
                    <div class="mb-3">
                        <strong><i class="fas fa-info-circle"></i> Estado:</strong><br>
                        <span class="badge badge-{{ $jornada->status == 'Finalizada' ? 'success' : ($jornada->status == 'En Curso' ? 'warning' : 'info') }}">{{ $jornada->status }}</span>
                    </div>
                    <div>
                        <strong><i class="fas fa-futbol"></i> Partidos:</strong><br>
                        {{ $jornada->partidos->count() }} partidos programados
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0">Acciones</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <!-- Botón para exportar esta jornada específica -->
                        <a href="{{ route('torneos.jornadas.exportjornada', [$torneo, $jornada]) }}" class="btn btn-outline-primary">
                            <i class="fas fa-file-pdf"></i> Exportar esta Jornada
                        </a>
                        <a href="{{ route('torneos.jornadas.edit', [$torneo, $jornada]) }}" class="btn btn-outline-secondary">
                            <i class="fas fa-edit"></i> Editar Jornada
                        </a>
                        <form action="{{ route('torneos.jornadas.destroy', [$torneo, $jornada]) }}" method="POST" class="d-grid">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger" onclick="return confirm('¿Eliminar esta jornada?')">
                                <i class="fas fa-trash"></i> Eliminar Jornada
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">Partidos de la Jornada</h5>
                </div>
                <div class="card-body">
                    @if($jornada->partidos->isEmpty())
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i> 
                        No hay partidos programados para esta jornada.
                    </div>
                    @else
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="thead-dark">
                                <tr>
                                    <th>#</th>
                                    <th>Local</th>
                                    <th>VS</th>
                                    <th>Visitante</th>
                                    <th>Grupo</th>
                                    <th>Fecha</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($jornada->partidos as $partido)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        @if($partido->equipoLocal)
                                            {{ $partido->equipoLocal->nombre_equipo }}
                                        @else
                                            Equipo no disponible
                                        @endif
                                    </td>
                                    <td class="text-center">VS</td>
                                    <td>
                                        @if($partido->equipoVisitante)
                                            {{ $partido->equipoVisitante->nombre_equipo }}
                                        @else
                                            Equipo no disponible
                                        @endif
                                    </td>
                                    <td>{{ $partido->grupo->nombre_grupo ?? 'Sin grupo' }}</td>
                                    <td>
                                        @if($partido->fecha_partido)
                                            {{ $partido->fecha_partido->format('d/m/Y') }}
                                            @if($partido->hora_partido)
                                                {{ $partido->hora_partido }}
                                            @endif
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $estadoColor = 'secondary';
                                            if ($partido->estado_partido == 'Finalizado') $estadoColor = 'success';
                                            elseif ($partido->estado_partido == 'En Juego') $estadoColor = 'warning';
                                            elseif ($partido->estado_partido == 'Programado') $estadoColor = 'info';
                                        @endphp
                                        <span class="badge badge-{{ $estadoColor }}">
                                            {{ $partido->estado_partido }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('torneos.partidos.show', [$torneo, $partido]) }}" class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>