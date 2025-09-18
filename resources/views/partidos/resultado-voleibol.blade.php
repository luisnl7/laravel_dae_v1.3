<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h2>
                    <i class="fas fa-volleyball-ball"></i> 
                    Registrar Resultado - Voleibol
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
                    <form action="{{ route('torneos.partidos.guardar-resultado-voleibol', [$torneo, $partido]) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        
                        <!-- Sets -->
                        <div class="row">
                            <div class="col-md-5">
                                <div class="form-group">
                                    <label for="sets_local" class="form-label">Sets ganados por {{ $partido->equipoLocal->nombre_equipo }}</label>
                                    <select class="form-control @error('sets_local') is-invalid @enderror" 
                                           id="sets_local" name="sets_local" required>
                                        <option value="0" {{ old('sets_local', $partido->sets_local ?? 0) == 0 ? 'selected' : '' }}>0</option>
                                        <option value="1" {{ old('sets_local', $partido->sets_local ?? 0) == 1 ? 'selected' : '' }}>1</option>
                                        <option value="2" {{ old('sets_local', $partido->sets_local ?? 0) == 2 ? 'selected' : '' }}>2</option>
                                        <option value="3" {{ old('sets_local', $partido->sets_local ?? 0) == 3 ? 'selected' : '' }}>3</option>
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
                                        <option value="0" {{ old('sets_visitante', $partido->sets_visitante ?? 0) == 0 ? 'selected' : '' }}>0</option>
                                        <option value="1" {{ old('sets_visitante', $partido->sets_visitante ?? 0) == 1 ? 'selected' : '' }}>1</option>
                                        <option value="2" {{ old('sets_visitante', $partido->sets_visitante ?? 0) == 2 ? 'selected' : '' }}>2</option>
                                        <option value="3" {{ old('sets_visitante', $partido->sets_visitante ?? 0) == 3 ? 'selected' : '' }}>3</option>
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
                                           value="{{ old('puntos_local', $partido->puntos_local ?? 0) }}" 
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
                                           value="{{ old('puntos_visitante', $partido->puntos_visitante ?? 0) }}" 
                                           min="0" required>
                                    @error('puntos_visitante')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group mt-3">
                            <label for="observaciones" class="form-label">Observaciones</label>
                            <textarea class="form-control @error('observaciones') is-invalid @enderror" 
                                     id="observaciones" name="observaciones" 
                                     rows="3" placeholder="Observaciones del partido (sets individuales, jugadores destacados, etc.)">{{ old('observaciones', $partido->observaciones) }}</textarea>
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
    const setsLocal = document.getElementById('sets_local');
    const setsVisitante = document.getElementById('sets_visitante');
    
    function validateSets() {
        // Validar que no haya empate en sets (3-3 no es válido en voleibol)
        if (parseInt(setsLocal.value) === 3 && parseInt(setsVisitante.value) === 3) {
            alert('No puede haber empate 3-3 en voleibol. El máximo de sets es 5, pero solo se permiten 3 sets ganados por equipo.');
            setsVisitante.value = '2';
        }
        
        // Validar que un equipo tenga al menos 3 sets si el otro tiene más de 0
        if ((parseInt(setsLocal.value) > 0 || parseInt(setsVisitante.value) > 0) &&
            parseInt(setsLocal.value) < 3 && parseInt(setsVisitante.value) < 3) {
            alert('En voleibol, un equipo debe ganar al menos 3 sets para ganar el partido.');
        }
    }
    
    setsLocal.addEventListener('change', validateSets);
    setsVisitante.addEventListener('change', validateSets);
});
</script>