
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h2>
                    <i class="fas fa-clipboard-check"></i> 
                    Registrar Resultado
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
                    <h5 class="mb-0">Seleccionar Tipo de Registro</h5>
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
                            <p class="text-info">
                                <i class="fas fa-info-circle"></i> 
                                Deporte: <strong>{{ $torneo->deporte_torneo }}</strong>
                            </p>
                        </div>
                    </div>

                    <!-- Opciones de Registro -->
                    <div class="row">
                        <div class="col-12">
                            <div class="alert alert-info">
                                <h6><i class="fas fa-info-circle"></i> Seleccione el tipo de registro que desea realizar:</h6>
                                <p class="mb-0">El sistema detecta automáticamente el deporte del torneo, pero puede elegir otro método si es necesario.</p>
                            </div>
                        </div>
                    </div>

                    <div class="row text-center">
                        <!-- Registro Automático (según deporte) -->
                        <div class="col-md-6 mb-3">
                            <div class="card h-100">
                                <div class="card-header bg-success text-white">
                                    <h6 class="mb-0">Registro Automático</h6>
                                </div>
                                <div class="card-body">
                                    <i class="fas fa-magic fa-3x text-success mb-3"></i>
                                    <h5>{{ $torneo->deporte_torneo }}</h5>
                                    <p class="text-muted">Sistema recomendado para {{ $torneo->deporte_torneo }}</p>
                                    <a href="{{ route('torneos.partidos.' . ($torneo->deporte_torneo == 'Fútbol' ? 'guardar-resultado-futbol' : 
                                                                           ($torneo->deporte_torneo == 'Básquetbol' ? 'guardar-resultado-basquetbol' : 
                                                                           'guardar-resultado-voleibol')), 
                                                                           [$torneo, $partido]) }}" 
                                       class="btn btn-success btn-block">
                                        <i class="fas fa-play"></i> Usar este método
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Registro Manual -->
                        <div class="col-md-6 mb-3">
                            <div class="card h-100">
                                <div class="card-header bg-warning text-dark">
                                    <h6 class="mb-0">Registro Manual</h6>
                                </div>
                                <div class="card-body">
                                    <i class="fas fa-cogs fa-3x text-warning mb-3"></i>
                                    <h5>Elegir Manualmente</h5>
                                    <p class="text-muted">Seleccione manualmente el tipo de registro</p>
                                    
                                    <div class="btn-group-vertical w-100">
                                        <a href="{{ route('torneos.partidos.guardar-resultado-futbol', [$torneo, $partido]) }}" 
                                           class="btn btn-outline-primary text-left mb-2">
                                            <i class="fas fa-futbol"></i> Registro de Fútbol
                                        </a>
                                        <a href="{{ route('torneos.partidos.guardar-resultado-basquetbol', [$torneo, $partido]) }}" 
                                           class="btn btn-outline-danger text-left mb-2">
                                            <i class="fas fa-basketball-ball"></i> Registro de Básquetbol
                                        </a>
                                        <a href="{{ route('torneos.partidos.guardar-resultado-voleibol', [$torneo, $partido]) }}" 
                                           class="btn btn-outline-info text-left">
                                            <i class="fas fa-volleyball-ball"></i> Registro de Voleibol
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-warning mt-3">
                        <i class="fas fa-exclamation-triangle"></i> 
                        <strong>Nota:</strong> Una vez guardado el resultado, el partido se marcará como "Finalizado" y no podrá ser modificado fácilmente.
                    </div>

                    <div class="text-center mt-3">
                        <a href="{{ route('torneos.partidos.show', [$torneo, $partido]) }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Cancelar
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

