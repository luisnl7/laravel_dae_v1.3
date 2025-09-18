    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Registrar Puntos</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
        <meta name="csrf-token" content="{{ csrf_token() }}">
    </head>
    <body>

    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h3><i class="fas fa-basketball-ball"></i> Registrar Puntos del Partido</h3>
                        <p class="mb-0">
                            <strong>{{ $partido->equipoLocal->nombre_equipo }}</strong> 
                            {{ $partido->puntos_local ?? 0 }} - {{ $partido->puntos_visitante ?? 0 }}
                            <strong>{{ $partido->equipoVisitante->nombre_equipo }}</strong>
                        </p>
                    </div>
                    
                    <div class="card-body">
                        <!-- Mostrar mensajes de éxito y error -->
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="fas fa-check-circle"></i> {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        @if(session('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-triangle"></i> {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        @if($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-triangle"></i> 
                                <strong>Error en la validación:</strong>
                                <ul class="mb-0">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <!-- Resumen del partido -->
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <div class="card border-primary">
                                    <div class="card-body text-center">
                                        <h6>{{ \Carbon\Carbon::parse($partido->fecha_partido)->format('d/m/Y') }}</h6>
                                        <small class="text-muted">Fecha</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card border-primary">
                                    <div class="card-body text-center">
                                        <h6>{{ \Carbon\Carbon::parse($partido->hora_partido)->format('H:i') }}</h6>
                                        <small class="text-muted">Hora</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card border-primary">
                                    <div class="card-body text-center">
                                        <h6>{{ $partido->jornada->nombre_jornada }}</h6>
                                        <small class="text-muted">Jornada</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card border-primary">
                                    <div class="card-body text-center">
                                        <h6>{{ $torneo->deporte_torneo }}</h6>
                                        <small class="text-muted">Deporte</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Control de Puntos -->
                        @php
                            $puntosActualesLocal = $partido->puntosAnotados->where('equipo_id', $partido->equipo_local_id)->sum('puntos');
                            $puntosActualesVisitante = $partido->puntosAnotados->where('equipo_id', $partido->equipo_visitante_id)->sum('puntos');
                            $resultadoLocal = $partido->puntos_local ?? 0;
                            $resultadoVisitante = $partido->puntos_visitante ?? 0;
                        @endphp

                        <div class="row mb-4">
                            <div class="col-md-12">
                                <div class="alert alert-info">
                                    <h6><i class="fas fa-info-circle"></i> Control de Puntos</h6>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <strong>Resultado Original:</strong> {{ $resultadoLocal }} - {{ $resultadoVisitante }}
                                        </div>
                                        <div class="col-md-4">
                                            <strong>Puntos Registrados:</strong> {{ $puntosActualesLocal }} - {{ $puntosActualesVisitante }}
                                        </div>
                                        <div class="col-md-4">
                                            <strong>Faltan por registrar:</strong> 
                                            <span class="badge bg-warning">
                                                {{ $resultadoLocal - $puntosActualesLocal }} - {{ $resultadoVisitante - $puntosActualesVisitante }}
                                            </span>
                                        </div>
                                    </div>
                                    
                                    @if($puntosActualesLocal == $resultadoLocal && $puntosActualesVisitante == $resultadoVisitante)
                                        <div class="alert alert-success mt-3 mb-0">
                                            <i class="fas fa-check"></i> ¡Todos los puntos han sido registrados correctamente!
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Formulario para registrar punto -->
                        <div class="card mb-4" id="formulario-punto">
                            <div class="card-header">
                                <h5><i class="fas fa-plus"></i> Registrar Nuevos Puntos</h5>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('torneos.partidos.guardar-punto', [$torneo, $partido]) }}" method="POST">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-2">
                                            <div class="form-group mb-3">
                                                <label class="form-label">Equipo</label>
                                                <select name="equipo_id" id="equipo_select" class="form-control" required onchange="cargarJugadoresPuntos(this.value)">
                                                    <option value="">Seleccionar</option>
                                                    <option value="{{ $partido->equipoLocal->id }}">{{ $partido->equipoLocal->nombre_equipo }}</option>
                                                    <option value="{{ $partido->equipoVisitante->id }}">{{ $partido->equipoVisitante->nombre_equipo }}</option>
                                                </select>
                                            </div>
                                        </div>
        
                                        <div class="col-md-3">
                                            <div class="form-group mb-3">
                                                <label class="form-label">Jugador</label>
                                                <select name="jugador_id" id="jugador_puntos_select" class="form-control" required>
                                                    <option value="">Seleccionar jugador</option>
                                                </select>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-2">
                                            <div class="form-group mb-3">
                                                <label class="form-label">Puntos</label>
                                                <input type="number" name="puntos" class="form-control" min="1" max="50" required>
                                            </div>
                                        </div>
                                        
                                        @if($torneo->deporte_torneo === 'Voleibol')
                                        <div class="col-md-2">
                                            <div class="form-group mb-3">
                                                <label class="form-label">Set</label>
                                                <select name="set_numero" class="form-control">
                                                    <option value="">Set</option>
                                                    <option value="1">Set 1</option>
                                                    <option value="2">Set 2</option>
                                                    <option value="3">Set 3</option>
                                                    <option value="4">Set 4</option>
                                                    <option value="5">Set 5</option>
                                                </select>
                                            </div>
                                        </div>
                                        @endif

                                        @if($torneo->deporte_torneo === 'Básquetbol')
                                        <div class="col-md-2">
                                            <div class="form-group mb-3">
                                                <label class="form-label">Cuarto</label>
                                                <select name="cuarto_numero" class="form-control">
                                                    <option value="">Cuarto</option>
                                                    <option value="1">1er Cuarto</option>
                                                    <option value="2">2do Cuarto</option>
                                                    <option value="3">3er Cuarto</option>
                                                    <option value="4">4to Cuarto</option>
                                                </select>
                                            </div>
                                        </div>
                                        @endif

                                        <div class="col-md-1">
                                            <div class="form-group mb-3">
                                                <label class="form-label">&nbsp;</label>
                                                <button type="submit" class="btn btn-primary w-100">
                                                    <i class="fas fa-plus"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- Lista de puntos registrados -->
                        <div class="row">
                            <div class="col-md-6">
                                <h5><i class="fas fa-home"></i> {{ $partido->equipoLocal->nombre_equipo }}</h5>
                                <div class="table-responsive">
                                    <table class="table table-sm table-striped">
                                        <thead class="table-dark">
                                            <tr>
                                                <th>Jugador</th>
                                                <th>Puntos</th>
                                                @if($torneo->deporte_torneo === 'Voleibol')
                                                    <th>Set</th>
                                                @elseif($torneo->deporte_torneo === 'Básquetbol')
                                                    <th>Cuarto</th>
                                                @endif
                                                <th>Acción</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($partido->puntosAnotados->where('equipo_id', $partido->equipoLocal->id) as $punto)
                                                <tr>
                                                    <td>{{ $punto->jugador->nombre_jugador }} {{ $punto->jugador->apellido_paterno }}</td>
                                                    <td><span class="badge bg-success">{{ $punto->puntos }}</span></td>
                                                    @if($torneo->deporte_torneo === 'Voleibol')
                                                        <td>{{ $punto->set_numero ? 'Set ' . $punto->set_numero : 'N/A' }}</td>
                                                    @elseif($torneo->deporte_torneo === 'Básquetbol')
                                                        <td>{{ $punto->cuarto_numero ? $punto->cuarto_numero . '°' : 'N/A' }}</td>
                                                    @endif
                                                    <td>
                                                        <form action="{{ route('torneos.partidos.eliminar-punto', [$torneo, $partido, $punto]) }}" method="POST" class="d-inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar puntos?')">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @endforeach
                                            @if($partido->puntosAnotados->where('equipo_id', $partido->equipoLocal->id)->count() == 0)
                                                <tr>
                                                    <td colspan="4" class="text-center text-muted">No hay puntos registrados</td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h5><i class="fas fa-plane"></i> {{ $partido->equipoVisitante->nombre_equipo }}</h5>
                                <div class="table-responsive">
                                    <table class="table table-sm table-striped">
                                        <thead class="table-dark">
                                            <tr>
                                                <th>Jugador</th>
                                                <th>Puntos</th>
                                                @if($torneo->deporte_torneo === 'Voleibol')
                                                    <th>Set</th>
                                                @elseif($torneo->deporte_torneo === 'Básquetbol')
                                                    <th>Cuarto</th>
                                                @endif
                                                <th>Acción</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($partido->puntosAnotados->where('equipo_id', $partido->equipoVisitante->id) as $punto)
                                                <tr>
                                                    <td>{{ $punto->jugador->nombre_jugador }} {{ $punto->jugador->apellido_paterno }}</td>
                                                    <td><span class="badge bg-success">{{ $punto->puntos }}</span></td>
                                                    @if($torneo->deporte_torneo === 'Voleibol')
                                                        <td>{{ $punto->set_numero ? 'Set ' . $punto->set_numero : 'N/A' }}</td>
                                                    @elseif($torneo->deporte_torneo === 'Básquetbol')
                                                        <td>{{ $punto->cuarto_numero ? $punto->cuarto_numero . '°' : 'N/A' }}</td>
                                                    @endif
                                                    <td>
                                                        <form action="{{ route('torneos.partidos.eliminar-punto', [$torneo, $partido, $punto]) }}" method="POST" class="d-inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar puntos?')">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @endforeach
                                            @if($partido->puntosAnotados->where('equipo_id', $partido->equipoVisitante->id)->count() == 0)
                                                <tr>
                                                    <td colspan="4" class="text-center text-muted">No hay puntos registrados</td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Mensaje cuando todos los puntos están registrados -->
                        <div id="mensaje-completo" style="display:none;" class="alert alert-success text-center">
                            <h5><i class="fas fa-check-circle"></i> ¡Registro Completo!</h5>
                            <p>Todos los puntos han sido registrados correctamente según el resultado del partido.</p>
                        </div>

                        <div class="text-center mt-4">
                            <a href="{{ route('torneos.partidos.show', [$torneo, $partido]) }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Volver al Partido
                            </a>
                            <button type="button" class="btn btn-primary" onclick="actualizarMarcadorPuntos()">
                                <i class="fas fa-sync"></i> Actualizar Marcador
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
    .contador-valido {
        background-color: #d4edda !important;
        border-color: #c3e6cb !important;
    }

    .contador-invalido {
        background-color: #f8d7da !important;
        border-color: #f5c6cb !important;
    }
    </style>

    <script>
    // Variables globales del partido
    const resultadoLocal = {{ $resultadoLocal }};
    const resultadoVisitante = {{ $resultadoVisitante }};
    let puntosActualesLocal = {{ $puntosActualesLocal }};
    let puntosActualesVisitante = {{ $puntosActualesVisitante }};

    // Equipos del partido
    const equipos = {
        '{{ $partido->equipoLocal->id }}': {
            'nombre': '{{ $partido->equipoLocal->nombre_equipo }}',
            'jugadores': @json($partido->equipoLocal->jugadores->map(function($j) { return ['id' => $j->id, 'nombre' => $j->nombre_jugador . ' ' . $j->apellido_paterno]; }))
        },
        '{{ $partido->equipoVisitante->id }}': {
            'nombre': '{{ $partido->equipoVisitante->nombre_equipo }}',
            'jugadores': @json($partido->equipoVisitante->jugadores->map(function($j) { return ['id' => $j->id, 'nombre' => $j->nombre_jugador . ' ' . $j->apellido_paterno]; }))
        }
    };

    function cargarJugadoresPuntos(equipoId) {
        const jugadorSelect = document.getElementById('jugador_puntos_select');
        jugadorSelect.innerHTML = '<option value="">Cargando...</option>';
        
        if (equipoId && equipos[equipoId]) {
            jugadorSelect.innerHTML = '<option value="">Seleccionar jugador</option>';
            equipos[equipoId].jugadores.forEach(jugador => {
                jugadorSelect.innerHTML += `<option value="${jugador.id}">${jugador.nombre}</option>`;
            });
        } else {
            jugadorSelect.innerHTML = '<option value="">Seleccionar jugador</option>';
        }
    }

    function actualizarMarcadorPuntos() {
        location.reload();
    }

    function validarPuntos() {
        if (puntosActualesLocal >= resultadoLocal && puntosActualesVisitante >= resultadoVisitante) {
            document.getElementById('formulario-punto').style.display = 'none';
            document.getElementById('mensaje-completo').style.display = 'block';
        }
    }

    // Ejecutar validaciones al cargar la página
    document.addEventListener('DOMContentLoaded', function() {
        validarPuntos();
    });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>
    </html>