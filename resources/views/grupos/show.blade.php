<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h2>
                    <i class="fas fa-layer-group"></i> 
                    {{ $grupo->nombre_grupo }}
                </h2>
                <div>
                    <a href="{{ route('torneos.grupos.index', $torneo) }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Volver a Grupos
                    </a>
                    <a href="{{ route('torneos.grupos.edit', [$torneo, $grupo]) }}" class="btn btn-primary">
                        <i class="fas fa-edit"></i> Editar
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Tabla de Posiciones</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="thead-dark">
                                <tr>
                                    <th>Pos</th>
                                    <th>Equipo</th>
                                    <th class="text-center">PJ</th>
                                    <th class="text-center">PG</th>
                                    <th class="text-center">PE</th>
                                    <th class="text-center">PP</th>
                                    <th class="text-center">GF</th>
                                    <th class="text-center">GC</th>
                                    <th class="text-center">DG</th>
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
                                    <td class="text-center">0</td>
                                    <td class="text-center">0</td>
                                    <td class="text-center">0</td>
                                    <td class="text-center">0</td>
                                    <td class="text-center">0</td>
                                    <td class="text-center"><strong>0</strong></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">Información del Grupo</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <strong>Torneo:</strong><br>
                        {{ $torneo->nombre_torneo }}
                    </div>
                    <div class="mb-3">
                        <strong>Deporte:</strong><br>
                        {{ $torneo->deporte_torneo }}
                    </div>
                    <div class="mb-3">
                        <strong>Cantidad de Equipos:</strong><br>
                        {{ $grupo->equipos->count() }} equipos
                    </div>
                    <div>
                        <strong>Fecha de Creación:</strong><br>
                        {{ $grupo->created_at->format('d/m/Y H:i') }}
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0">Acciones</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('torneos.grupos.exportgrupo', [$torneo, $grupo]) }}" class="btn btn-outline-primary">
                            <i class="fas fa-file-pdf"></i> Exportar a PDF
                        </a>
                        <a href="{{ route('torneos.grupos.edit', [$torneo, $grupo]) }}" class="btn btn-outline-secondary">
                            <i class="fas fa-edit"></i> Editar Grupo
                        </a>
                        <form action="{{ route('torneos.grupos.destroy', [$torneo, $grupo]) }}" method="POST" class="d-grid">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger" onclick="return confirm('¿Eliminar este grupo?')">
                                <i class="fas fa-trash"></i> Eliminar Grupo
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>