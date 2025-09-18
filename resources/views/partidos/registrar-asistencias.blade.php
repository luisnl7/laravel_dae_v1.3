    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Registrar Asistencias</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
        <meta name="csrf-token" content="{{ csrf_token() }}">
    </head>
    <body>

    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h3><i class="fas fa-hands-helping"></i> Registrar Asistencias del Partido</h3>
                        <p class="mb-0">
                            <strong>{{ $partido->equipoLocal->nombre_equipo }}</strong> vs 
                            <strong>{{ $partido->equipoVisitante->nombre_equipo }}</strong>
                            @if($torneo->deporte_torneo === 'Fútbol')
                                <span class="badge bg-light text-dark">Pases de gol</span>
                            @else
                                <span class="badge bg-light text-dark">Pases de punto</span>
                            @endif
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
                                <div class="card border-success">
                                    <div class="card-body text-center">
                                        <h6>{{ \Carbon\Carbon::parse($partido->fecha_partido)->format('d/m/Y') }}</h6>
                                        <small class="text-muted">Fecha</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card border-success">
                                    <div class="card-body text-center">
                                        <h6>{{ \Carbon\Carbon::parse($partido->hora_partido)->format('H:i') }}</h6>
                                        <small class="text-muted">Hora</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card border-success">
                                    <div class="card-body text-center">
                                        <h6>{{ $partido->jornada->nombre_jornada }}</h6>
                                        <small class="text-muted">Jornada</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card border-success">
                                    <div class="card-body text-center">
                                        <h6>{{ $partido->asistencias->count() }}</h6>
                                        <small class="text-muted">Asistencias Registradas</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Información de Control -->
                        @php
                            if($torneo->deporte_torneo === 'Fútbol') {
                                $totalAnotaciones = $partido->goles->count();
                                $totalAsistencias = $partido->asistencias->count();
                                $tipoAnotacion = 'goles';
                                $maxAsistencias = $totalAnotaciones;
                            } else {
                                $totalAnotaciones = $partido->puntosAnotados->count();
                                $totalAsistencias = $partido->asistencias->count();
                                $tipoAnotacion = 'anotaciones de puntos';
                                $maxAsistencias = $totalAnotaciones;
                            }
                        @endphp

                        <div class="row mb-4">
                            <div class="col-md-12">
                                <div class="alert alert-info">
                                    <h6><i class="fas fa-info-circle"></i> Control de Asistencias</h6>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <strong>Total {{ $tipoAnotacion }}:</strong> {{ $totalAnotaciones }}
                                        </div>
                                        <div class="col-md-4">
                                            <strong>Asistencias registradas:</strong> {{ $totalAsistencias }}
                                        </div>
                                        <div class="col-md-4">
                                            <strong>Pueden registrarse:</strong> 
                                            <span class="badge bg-warning">
                                                Hasta {{ $maxAsistencias }} asistencias
                                            </span>
                                        </div>
                                    </div>
                                    <small class="text-muted">
                                        <i class="fas fa-lightbulb"></i> 
                                        Las asistencias son los pases directos que resultan en {{ $torneo->deporte_torneo === 'Fútbol' ? 'gol' : 'puntos' }}.
                                        No todos los {{ $tipoAnotacion }} requieren una asistencia.
                                    </small>
                                </div>
                            </div>
                        </div>

                        <!-- Formulario para registrar asistencia -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5><i class="fas fa-plus"></i> Registrar Nueva Asistencia</h5>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('torneos.partidos.guardar-asistencia', [$torneo, $partido]) }}" method="POST">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-3">
                                            <div class="form-group mb-3">
                                                <label class="form-label">Equipo</label>
                                                <select name="equipo_id" id="equipo_asistencia_select" class="form-control" required onchange="cargarJugadoresAsistencia(this.value)">
                                                    <option value="">Seleccionar equipo</option>
                                                    <option value="{{ $partido->equipoLocal->id }}">{{ $partido->equipoLocal->nombre_equipo }}</option>
                                                    <option value="{{ $partido->equipoVisitante->id }}">{{ $partido->equipoVisitante->nombre_equipo }}</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group mb-3">
                                                <label class="form-label">Jugador (quien asiste)</label>
                                                <select name="jugador_id" id="jugador_asistencia_select" class="form-control" required>
                                                    <option value="">Seleccionar jugador</option>
                                                </select>
                                            </div>
                                        </div>
                                        
                                        @if($torneo->deporte_torneo === 'Fútbol')
                                        <div class="col-md-2">
                                            <div class="form-group mb-3">
                                                <label class="form-label">Gol relacionado</label>
                                                <select name="gol_id" id="gol_relacionado_select" class="form-control" required>
                                                    <option value="">Seleccionar gol</option>
                                                    @foreach($partido->goles as $gol)
                                                        @if(!$partido->asistencias->where('gol_id', $gol->id)->first())
                                                            <option value="{{ $gol->id }}">
                                                                Min {{ $gol->minuto_gol }}' - {{ $gol->jugador->nombre_jugador }} ({{ $gol->tipo_gol }})
                                                            </option>
                                                        @endif
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        @else
                                        <div class="col-md-2">
                                            <div class="form-group mb-3">
                                                <label class="form-label">Punto relacionado</label>
                                                <select name="punto_id" id="punto_relacionado_select" class="form-control" required>
                                                    <option value="">Seleccionar punto</option>
                                                    @foreach($partido->puntosAnotados as $punto)
                                                        @if(!$partido->asistencias->where('punto_id', $punto->id)->first())
                                                            <option value="{{ $punto->id }}">
                                                                {{ $punto->puntos }} pts - {{ $punto->jugador->nombre_jugador }}
                                                                @if($punto->set_numero) (Set {{ $punto->set_numero }}) @endif
                                                                @if($punto->cuarto_numero) ({{ $punto->cuarto_numero }}° cuarto) @endif
                                                            </option>
                                                        @endif
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        @endif

                                        <div class="col-md-2">
                                            <div class="form-group mb-3">
                                                <label class="form-label">Tipo de asistencia</label>
                                                <select name="tipo_asistencia" class="form-control" required>
                                                    <option value="">Seleccionar</option>
                                                    @if($torneo->deporte_torneo === 'Fútbol')
                                                        <option value="Pase">Pase</option>
                                                        <option value="Centro">Centro</option>
                                                        <option value="Rebote">Rebote</option>
                                                        <option value="Jugada individual">Jugada individual</option>
                                                    @elseif($torneo->deporte_torneo === 'Básquetbol')
                                                        <option value="Pase">Pase</option>
                                                        <option value="Pantalla">Pantalla</option>
                                                        <option value="Rebote ofensivo">Rebote ofensivo</option>
                                                        <option value="Robo">Robo</option>
                                                    @elseif($torneo->deporte_torneo === 'Voleibol')
                                                        <option value="Levantada">Levantada</option>
                                                        <option value="Recepción">Recepción</option>
                                                        <option value="Dig">Dig</option>
                                                        <option value="Bloqueo">Bloqueo</option>
                                                    @endif
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group mb-3">
                                                <label class="form-label">&nbsp;</label>
                                                <button type="submit" class="btn btn-success w-100">
                                                    <i class="fas fa-plus"></i> Agregar
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- Lista de asistencias registradas -->
                        <div class="row">
                            <div class="col-md-6">
                                <h5><i class="fas fa-home"></i> {{ $partido->equipoLocal->nombre_equipo }}</h5>
                                <div class="table-responsive">
                                    <table class="table table-sm table-striped">
                                        <thead class="table-dark">
                                            <tr>
                                                <th>Jugador</th>
                                                <th>{{ $torneo->deporte_torneo === 'Fútbol' ? 'Gol' : 'Punto' }}</th>
                                                <th>Tipo</th>
                                                <th>Acción</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                                $asistenciasLocal = $partido->asistencias->filter(function($asistencia) use ($partido) {
                                                    return $asistencia->jugador->equipo_id === $partido->equipo_local_id;
                                                });
                                            @endphp
                                            @foreach($asistenciasLocal as $asistencia)
                                                <tr>
                                                    <td>{{ $asistencia->jugador->nombre_jugador }} {{ $asistencia->jugador->apellido_paterno }}</td>
                                                    <td>
                                                        @if($torneo->deporte_torneo === 'Fútbol' && $asistencia->gol)
                                                            Min {{ $asistencia->gol->minuto_gol }}' - {{ $asistencia->gol->jugador->nombre_jugador }}
                                                        @elseif($asistencia->puntoAnotado)
                                                            {{ $asistencia->puntoAnotado->puntos }} pts - {{ $asistencia->puntoAnotado->jugador->nombre_jugador }}
                                                        @else
                                                            <span class="text-muted">Sin relacionar</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-primary">{{ $asistencia->tipo_asistencia }}</span>
                                                    </td>
                                                    <td>
                                                        <form action="{{ route('torneos.partidos.eliminar-asistencia', [$torneo, $partido, $asistencia]) }}" method="POST" class="d-inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar asistencia?')">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @endforeach
                                            @if($asistenciasLocal->count() == 0)
                                                <tr>
                                                    <td colspan="4" class="text-center text-muted">No hay asistencias registradas</td>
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
                                                <th>{{ $torneo->deporte_torneo === 'Fútbol' ? 'Gol' : 'Punto' }}</th>
                                                <th>Tipo</th>
                                                <th>Acción</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                                $asistenciasVisitante = $partido->asistencias->filter(function($asistencia) use ($partido) {
                                                    return $asistencia->jugador->equipo_id === $partido->equipo_visitante_id;
                                                });
                                            @endphp
                                            @foreach($asistenciasVisitante as $asistencia)
                                                <tr>
                                                    <td>{{ $asistencia->jugador->nombre_jugador }} {{ $asistencia->jugador->apellido_paterno }}</td>
                                                    <td>
                                                        @if($torneo->deporte_torneo === 'Fútbol' && $asistencia->gol)
                                                            Min {{ $asistencia->gol->minuto_gol }}' - {{ $asistencia->gol->jugador->nombre_jugador }}
                                                        @elseif($asistencia->puntoAnotado)
                                                            {{ $asistencia->puntoAnotado->puntos }} pts - {{ $asistencia->puntoAnotado->jugador->nombre_jugador }}
                                                        @else
                                                            <span class="text-muted">Sin relacionar</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-primary">{{ $asistencia->tipo_asistencia }}</span>
                                                    </td>
                                                    <td>
                                                        <form action="{{ route('torneos.partidos.eliminar-asistencia', [$torneo, $partido, $asistencia]) }}" method="POST" class="d-inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar asistencia?')">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @endforeach
                                            @if($asistenciasVisitante->count() == 0)
                                                <tr>
                                                    <td colspan="4" class="text-center text-muted">No hay asistencias registradas</td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="text-center mt-4">
                            <a href="{{ route('torneos.partidos.show', [$torneo, $partido]) }}" class="btn btn-secondary btn-lg">
                                <i class="fas fa-arrow-left"></i> Volver al Partido
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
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

    function cargarJugadoresAsistencia(equipoId) {
        const jugadorSelect = document.getElementById('jugador_asistencia_select');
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
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>
    </html>