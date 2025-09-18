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
                    Editar Resultado - {{ $torneo->deporte_torneo }}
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
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0">Editar Resultado del Partido</h5>
                </div>
                <div class="card-body">
                    <!-- Información del Partido -->
                    <div class="row mb-4">
                        <div class="col-md-5 text-center">
                            <h4>{{ $partido->equipoLocal->nombre_equipo }}</h4>
                            @if($partido->equipoLocal->logo_equipo)
                            <img src="{{ asset('storage/' . $partido->equipoLocal->logo_equipo) }}" 
                                 alt="{{ $partido->equipoLocal->nombre_equipo }}" 
                                 class="img-fluid mb-2" style="max-height: 80px;">
                            @endif
                        </div>
                        <div class="col-md-2 text-center">
                            <h2>VS</h2>
                        </div>
                        <div class="col-md-5 text-center">
                            <h4>{{ $partido->equipoVisitante->nombre_equipo }}</h4>
                            @if($partido->equipoVisitante->logo_equipo)
                            <img src="{{ asset('storage/' . $partido->equipoVisitante->logo_equipo) }}" 
                                 alt="{{ $partido->equipoVisitante->nombre_equipo }}" 
                                 class="img-fluid mb-2" style="max-height: 80px;">
                            @endif
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-12 text-center">
                            <p class="text-muted">
                                <i class="fas fa-calendar"></i> {{ $partido->fecha_partido->format('d/m/Y') }}
                                <i class="fas fa-clock ml-2"></i> {{ $partido->hora_partido }}
                                @if($partido->cancha)
                                <i class="fas fa-map-marker-alt ml-2"></i> {{ $partido->cancha }}
                                @endif
                            </p>
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle"></i> 
                                Editando resultado de <strong>{{ $torneo->deporte_torneo }}</strong>
                            </div>
                        </div>
                    </div>

                    <!-- Formulario de Edición de Resultado -->
                    <form action="{{ route('torneos.partidos.actualizar-resultado', [$torneo, $partido]) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        
                        @if($torneo->deporte_torneo == 'Fútbol')
                        <!-- Formulario para Fútbol -->
                        <div class="row">
                            <div class="col-md-5">
                                <div class="form-group">
                                    <label for="goles_local" class="form-label">Goles de {{ $partido->equipoLocal->nombre_equipo }}</label>
                                    <input type="number" class="form-control @error('goles_local') is-invalid @enderror" 
                                           id="goles_local" name="goles_local" 
                                           value="{{ old('goles_local', $partido->goles_local) }}" 
                                           min="0" required>
                                    @error('goles_local')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-2 text-center align-self-center">
                                <h3 class="mt-3">-</h3>
                            </div>
                            
                            <div class="col-md-5">
                                <div class="form-group">
                                    <label for="goles_visitante" class="form-label">Goles de {{ $partido->equipoVisitante->nombre_equipo }}</label>
                                    <input type="number" class="form-control @error('goles_visitante') is-invalid @enderror" 
                                           id="goles_visitante" name="goles_visitante" 
                                           value="{{ old('goles_visitante', $partido->goles_visitante) }}" 
                                           min="0" required>
                                    @error('goles_visitante')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Penales (solo si hay empate) -->
                        <div class="row mt-3" id="penales-section" style="display: {{ $partido->goles_local == $partido->goles_visitante ? 'block' : 'none' }};">
                            <div class="col-12">
                                <div class="card border-warning">
                                    <div class="card-header bg-warning text-dark">
                                        <h6 class="mb-0"><i class="fas fa-exclamation-triangle"></i> Desempate por Penales</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="form-group">
                                            <label for="ganador_penales" class="form-label">Ganador por Penales</label>
                                            <select class="form-control @error('ganador_penales') is-invalid @enderror" 
                                                   id="ganador_penales" name="ganador_penales">
                                                <option value="">-- Seleccionar ganador --</option>
                                                <option value="1" {{ old('ganador_penales', $partido->ganador_penales) == '1' ? 'selected' : '' }}>
                                                    {{ $partido->equipoLocal->nombre_equipo }}
                                                </option>
                                                <option value="0" {{ old('ganador_penales', $partido->ganador_penales) == '0' ? 'selected' : '' }}>
                                                    {{ $partido->equipoVisitante->nombre_equipo }}
                                                </option>
                                            </select>
                                            @error('ganador_penales')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <small class="form-text text-muted">
                                                Solo complete este campo si el partido terminó en empate y se definió por penales.
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @elseif($torneo->deporte_torneo == 'Básquetbol')
                        <!-- Formulario para Básquetbol -->
                        <div class="row">
                            <div class="col-md-5">
                                <div class="form-group">
                                    <label for="puntos_local" class="form-label">Puntos de {{ $partido->equipoLocal->nombre_equipo }}</label>
                                    <input type="number" class="form-control @error('puntos_local') is-invalid @enderror" 
                                           id="puntos_local" name="puntos_local" 
                                           value="{{ old('puntos_local', $partido->puntos_local) }}" 
                                           min="0" required>
                                    @error('puntos_local')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-2 text-center align-self-center">
                                <h3 class="mt-3">-</h3>
                            </div>
                            
                            <div class="col-md-5">
                                <div class="form-group">
                                    <label for="puntos_visitante" class="form-label">Puntos de {{ $partido->equipoVisitante->nombre_equipo }}</label>
                                    <input type="number" class="form-control @error('puntos_visitante') is-invalid @enderror" 
                                           id="puntos_visitante" name="puntos_visitante" 
                                           value="{{ old('puntos_visitante', $partido->puntos_visitante) }}" 
                                           min="0" required>
                                    @error('puntos_visitante')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        @elseif($torneo->deporte_torneo == 'Voleibol')
                        <!-- Formulario para Voleibol -->
                        <!-- Sets -->
                        <div class="row">
                            <div class="col-md-5">
                                <div class="form-group">
                                    <label for="sets_local" class="form-label">Sets ganados por {{ $partido->equipoLocal->nombre_equipo }}</label>
                                    <select class="form-control @error('sets_local') is-invalid @enderror" 
                                           id="sets_local" name="sets_local" required>
                                        <option value="0" {{ old('sets_local', $partido->sets_local) == 0 ? 'selected' : '' }}>0</option>
                                        <option value="1" {{ old('sets_local', $partido->sets_local) == 1 ? 'selected' : '' }}>1</option>
                                        <option value="2" {{ old('sets_local', $partido->sets_local) == 2 ? 'selected' : '' }}>2</option>
                                        <option value="3" {{ old('sets_local', $partido->sets_local) == 3 ? 'selected' : '' }}>3</option>
                                    </select>
                                    @error('sets_local')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-2 text-center align-self-center">
                                <h3 class="mt-3">-</h3>
                            </div>
                            
                            <div class="col-md-5">
                                <div class="form-group">
                                    <label for="sets_visitante" class="form-label">Sets ganados por {{ $partido->equipoVisitante->nombre_equipo }}</label>
                                    <select class="form-control @error('sets_visitante') is-invalid @enderror" 
                                           id="sets_visitante" name="sets_visitante" required>
                                        <option value="0" {{ old('sets_visitante', $partido->sets_visitante) == 0 ? 'selected' : '' }}>0</option>
                                        <option value="1" {{ old('sets_visitante', $partido->sets_visitante) == 1 ? 'selected' : '' }}>1</option>
                                        <option value="2" {{ old('sets_visitante', $partido->sets_visitante) == 2 ? 'selected' : '' }}>2</option>
                                        <option value="3" {{ old('sets_visitante', $partido->sets_visitante) == 3 ? 'selected' : '' }}>3</option>
                                    </select>
                                    @error('sets_visitante')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Puntos Totales -->
                        <div class="row mt-3">
                            <div class="col-md-5">
                                <div class="form-group">
                                    <label for="puntos_local" class="form-label">Puntos totales de {{ $partido->equipoLocal->nombre_equipo }}</label>
                                    <input type="number" class="form-control @error('puntos_local') is-invalid @enderror" 
                                           id="puntos_local" name="puntos_local" 
                                           value="{{ old('puntos_local', $partido->puntos_local) }}" 
                                           min="0" required>
                                    @error('puntos_local')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-2 text-center align-self-center">
                                <h3 class="mt-3">-</h3>
                            </div>
                            
                            <div class="col-md-5">
                                <div class="form-group">
                                    <label for="puntos_visitante" class="form-label">Puntos totales de {{ $partido->equipoVisitante->nombre_equipo }}</label>
                                    <input type="number" class="form-control @error('puntos_visitante') is-invalid @enderror" 
                                           id="puntos_visitante" name="puntos_visitante" 
                                           value="{{ old('puntos_visitante', $partido->puntos_visitante) }}" 
                                           min="0" required>
                                    @error('puntos_visitante')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        @endif

                        <div class="form-group mt-3">
                            <label for="observaciones" class="form-label">Observaciones</label>
                            <textarea class="form-control @error('observaciones') is-invalid @enderror" 
                                     id="observaciones" name="observaciones" 
                                     rows="3" placeholder="Observaciones del partido">{{ old('observaciones', $partido->observaciones) }}</textarea>
                            @error('observaciones')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="alert alert-warning mt-3">
                            <i class="fas fa-exclamation-triangle"></i> 
                            <strong>Advertencia:</strong> Está editando un resultado existente. Asegúrese de que la información sea correcta.
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('torneos.partidos.show', [$torneo, $partido]) }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Cancelar
                            </a>
                            <button type="submit" class="btn btn-warning">
                                <i class="fas fa-save"></i> Actualizar Resultado
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@if($torneo->deporte_torneo == 'Fútbol')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const golesLocal = document.getElementById('goles_local');
    const golesVisitante = document.getElementById('goles_visitante');
    const penalesSection = document.getElementById('penales-section');
    
    function togglePenalesSection() {
        if (golesLocal.value && golesVisitante.value && 
            parseInt(golesLocal.value) === parseInt(golesVisitante.value)) {
            penalesSection.style.display = 'block';
        } else {
            penalesSection.style.display = 'none';
            document.getElementById('ganador_penales').value = '';
        }
    }
    
    golesLocal.addEventListener('input', togglePenalesSection);
    golesVisitante.addEventListener('input', togglePenalesSection);
});
</script>
@endif

@if($torneo->deporte_torneo == 'Voleibol')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const setsLocal = document.getElementById('sets_local');
    const setsVisitante = document.getElementById('sets_visitante');
    
    function validateSets() {
        // Validar que no haya empate en sets (3-3 no es válido en voleibol)
        if (parseInt(setsLocal.value) === 3 && parseInt(setsVisitante.value) === 3) {
            alert('No puede haber empate 3-3 en voleibol. El máximo de sets es 5, pero solo se permiten 3 sets ganados por equipo.');
            setsVisitante.value = '2';
        }
    }
    
    setsLocal.addEventListener('change', validateSets);
    setsVisitante.addEventListener('change', validateSets);
});
</script>
@endif

    
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>