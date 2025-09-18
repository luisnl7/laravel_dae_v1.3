<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h2>
                    <i class="fas fa-edit"></i> 
                    Editar Grupo: {{ $grupo->nombre_grupo }}
                </h2>
                <a href="{{ route('torneos.grupos.index', $torneo) }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Volver a Grupos
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Información del Grupo</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('torneos.grupos.update', [$torneo, $grupo]) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="form-group">
                            <label for="nombre_grupo" class="form-label">Nombre del Grupo</label>
                            <input type="text" class="form-control @error('nombre_grupo') is-invalid @enderror" 
                                   id="nombre_grupo" name="nombre_grupo" 
                                   value="{{ old('nombre_grupo', $grupo->nombre_grupo) }}" required>
                            @error('nombre_grupo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Actualizar Grupo
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">Gestión de Equipos</h5>
                </div>
                <div class="card-body">
                    <h6>Equipos en este Grupo ({{ $grupo->equipos->count() }})</h6>
                    
                    @if($grupo->equipos->isEmpty())
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle"></i> 
                        No hay equipos asignados a este grupo.
                    </div>
                    @else
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <tbody>
                                @foreach($grupo->equipos as $equipo)
                                <tr>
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
                                    <td class="text-right">
                                        <form action="{{ route('torneos.grupos.remover-equipo', [$torneo, $grupo, $equipo]) }}" method="POST" class="d-inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Remover este equipo del grupo?')">
                                                <i class="fas fa-times"></i> Remover
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @endif

                    <hr>
                    
                    <h6>Agregar Equipos al Grupo</h6>
                    <form action="{{ route('torneos.grupos.agregar-equipo', [$torneo, $grupo]) }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="equipo_id" class="form-label">Seleccionar Equipo</label>
                            <select class="form-control" id="equipo_id" name="equipo_id" required>
                                <option value="">-- Seleccionar Equipo --</option>
                                @foreach($torneo->equipos as $equipo)
                                    @if(!$grupo->equipos->contains($equipo->id))
                                    <option value="{{ $equipo->id }}">{{ $equipo->nombre_equipo }}</option>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="btn btn-success btn-sm">
                            <i class="fas fa-plus"></i> Agregar Equipo
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>