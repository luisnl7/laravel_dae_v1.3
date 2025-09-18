<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h2>
                    <i class="fas fa-futbol"></i> 
                    Registrar Resultado - Fútbol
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
                    <h5 class="mb-0">Resultado del Partido</h5>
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
                        </div>
                    </div>

                    <!-- Formulario de Resultado -->
                    <form action="{{ route('torneos.partidos.guardar-resultado-futbol', [$torneo, $partido]) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        
                        <div class="row">
                            <div class="col-md-5">
                                <div class="form-group">
                                    <label for="goles_local" class="form-label">Goles de {{ $partido->equipoLocal->nombre_equipo }}</label>
                                    <input type="number" class="form-control @error('goles_local') is-invalid @enderror" 
                                           id="goles_local" name="goles_local" 
                                           value="{{ old('goles_local', $partido->goles_local ?? 0) }}" 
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
                                           value="{{ old('goles_visitante', $partido->goles_visitante ?? 0) }}" 
                                           min="0" required>
                                    @error('goles_visitante')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Penales (solo si hay empate) -->
                        <div class="row mt-3" id="penales-section" style="display: none;">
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

                        <div class="form-group mt-3">
                            <label for="observaciones" class="form-label">Observaciones</label>
                            <textarea class="form-control @error('observaciones') is-invalid @enderror" 
                                     id="observaciones" name="observaciones" 
                                     rows="3" placeholder="Observaciones del partido (goleadores, incidentes, etc.)">{{ old('observaciones', $partido->observaciones) }}</textarea>
                            @error('observaciones')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="alert alert-info mt-3">
                            <i class="fas fa-info-circle"></i> 
                            <strong>Importante:</strong> Al guardar el resultado, el partido se marcará como "Finalizado" automáticamente.
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('torneos.partidos.show', [$torneo, $partido]) }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Cancelar
                            </a>
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save"></i> Guardar Resultado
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
    
    // Ejecutar al cargar la página por si ya hay valores
    togglePenalesSection();
});
</script>