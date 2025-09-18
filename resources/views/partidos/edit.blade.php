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
                    <i class="fas fa-edit"></i> 
                    Editar Partido
                </h2>
                <a href="{{ route('torneos.partidos.show', [$torneo, $partido]) }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Volver al Partido
                </a>
            </div>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Información del Partido</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('torneos.partidos.update', [$torneo, $partido]) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="jornada_id" class="form-label">Jornada *</label>
                                    <select class="form-control @error('jornada_id') is-invalid @enderror" 
                                           id="jornada_id" name="jornada_id" required>
                                        <option value="">Seleccionar Jornada</option>
                                        @foreach($jornadas as $jornada)
                                        <option value="{{ $jornada->id }}" 
                                                {{ old('jornada_id', $partido->jornada_id) == $jornada->id ? 'selected' : '' }}>
                                            Jornada {{ $jornada->numero_jornada }} - {{ $jornada->nombre_jornada }}
                                        </option>
                                        @endforeach
                                    </select>
                                    @error('jornada_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="grupo_id" class="form-label">Grupo</label>
                                    <select class="form-control @error('grupo_id') is-invalid @enderror" 
                                           id="grupo_id" name="grupo_id">
                                        <option value="">Sin grupo</option>
                                        @foreach($grupos as $grupo)
                                        <option value="{{ $grupo->id }}" 
                                                {{ old('grupo_id', $partido->grupo_id) == $grupo->id ? 'selected' : '' }}>
                                            {{ $grupo->nombre_grupo }}
                                        </option>
                                        @endforeach
                                    </select>
                                    @error('grupo_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="equipo_local_id" class="form-label">Equipo Local *</label>
                                    <select class="form-control @error('equipo_local_id') is-invalid @enderror" 
                                           id="equipo_local_id" name="equipo_local_id" required>
                                        <option value="">Seleccionar Equipo Local</option>
                                        @foreach($equipos as $equipo)
                                        <option value="{{ $equipo->id }}" 
                                                {{ old('equipo_local_id', $partido->equipo_local_id) == $equipo->id ? 'selected' : '' }}>
                                            {{ $equipo->nombre_equipo }}
                                        </option>
                                        @endforeach
                                    </select>
                                    @error('equipo_local_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="equipo_visitante_id" class="form-label">Equipo Visitante *</label>
                                    <select class="form-control @error('equipo_visitante_id') is-invalid @enderror" 
                                           id="equipo_visitante_id" name="equipo_visitante_id" required>
                                        <option value="">Seleccionar Equipo Visitante</option>
                                        @foreach($equipos as $equipo)
                                        <option value="{{ $equipo->id }}" 
                                                {{ old('equipo_visitante_id', $partido->equipo_visitante_id) == $equipo->id ? 'selected' : '' }}>
                                            {{ $equipo->nombre_equipo }}
                                        </option>
                                        @endforeach
                                    </select>
                                    @error('equipo_visitante_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="fecha_partido" class="form-label">Fecha *</label>
                                    <input type="date" class="form-control @error('fecha_partido') is-invalid @enderror" 
                                           id="fecha_partido" name="fecha_partido" 
                                           value="{{ old('fecha_partido', $partido->fecha_partido->format('Y-m-d')) }}" required>
                                    @error('fecha_partido')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="hora_partido" class="form-label">Hora *</label>
                                    <input type="time" class="form-control @error('hora_partido') is-invalid @enderror" 
                                           id="hora_partido" name="hora_partido" 
                                           value="{{ old('hora_partido', $partido->hora_partido) }}" required>
                                    @error('hora_partido')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="status" class="form-label">Estado *</label>
                                    <select class="form-control @error('status') is-invalid @enderror" 
                                           id="status" name="status" required>
                                        <option value="Programado" {{ old('status', $partido->status) == 'Programado' ? 'selected' : '' }}>Programado</option>
                                        <option value="En Curso" {{ old('status', $partido->status) == 'En Curso' ? 'selected' : '' }}>En Curso</option>
                                        <option value="Finalizado" {{ old('status', $partido->status) == 'Finalizado' ? 'selected' : '' }}>Finalizado</option>
                                        <option value="Suspendido" {{ old('status', $partido->status) == 'Suspendido' ? 'selected' : '' }}>Suspendido</option>
                                        <option value="Aplazado" {{ old('status', $partido->status) == 'Aplazado' ? 'selected' : '' }}>Aplazado</option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="cancha" class="form-label">Cancha</label>
                            <input type="text" class="form-control @error('cancha') is-invalid @enderror" 
                                   id="cancha" name="cancha" 
                                   value="{{ old('cancha', $partido->cancha) }}" 
                                   placeholder="Nombre de la cancha o instalación">
                            @error('cancha')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="observaciones" class="form-label">Observaciones</label>
                            <textarea class="form-control @error('observaciones') is-invalid @enderror" 
                                     id="observaciones" name="observaciones" 
                                     rows="3" placeholder="Observaciones adicionales del partido">{{ old('observaciones', $partido->observaciones) }}</textarea>
                            @error('observaciones')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('torneos.partidos.show', [$torneo, $partido]) }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Cancelar
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Actualizar Partido
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Validación para evitar que se seleccione el mismo equipo como local y visitante
    const equipoLocalSelect = document.getElementById('equipo_local_id');
    const equipoVisitanteSelect = document.getElementById('equipo_visitante_id');
    
    function validateTeams() {
        if (equipoLocalSelect.value && equipoVisitanteSelect.value && 
            equipoLocalSelect.value === equipoVisitanteSelect.value) {
            alert('No puede seleccionar el mismo equipo como local y visitante.');
            equipoVisitanteSelect.value = '';
        }
    }
    
    equipoLocalSelect.addEventListener('change', validateTeams);
    equipoVisitanteSelect.addEventListener('change', validateTeams);
});
</script>

    
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>