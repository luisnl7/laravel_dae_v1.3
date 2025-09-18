    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Registrar Goles</title>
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
                        <h3><i class="fas fa-futbol"></i> Registrar Goles del Partido</h3>
                        <p class="mb-0">
                            <strong>{{ $partido->equipoLocal->nombre_equipo }}</strong> 
                            {{ $partido->goles_local ?? 0 }} - {{ $partido->goles_visitante ?? 0 }}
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
                                        <h6>{{ $partido->goles->count() }}</h6>
                                        <small class="text-muted">Goles Registrados</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Control de Goles -->
                        @php
                            $golesActualesLocal = $partido->goles->where('equipo_id', $partido->equipo_local_id)->count();
                            $golesActualesVisitante = $partido->goles->where('equipo_id', $partido->equipo_visitante_id)->count();
                            $resultadoLocal = $partido->goles_local ?? 0;
                            $resultadoVisitante = $partido->goles_visitante ?? 0;
                        @endphp

                        <div class="row mb-4">
                            <div class="col-md-12">
                                <div class="alert alert-info">
                                    <h6><i class="fas fa-info-circle"></i> Control de Goles</h6>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <strong>Resultado Original:</strong> {{ $resultadoLocal }} - {{ $resultadoVisitante }}
                                        </div>
                                        <div class="col-md-4">
                                            <strong>Goles Registrados:</strong> {{ $golesActualesLocal }} - {{ $golesActualesVisitante }}
                                        </div>
                                        <div class="col-md-4">
                                            <strong>Faltan por registrar:</strong> 
                                            <span class="badge bg-warning">
                                                {{ $resultadoLocal - $golesActualesLocal }} - {{ $resultadoVisitante - $golesActualesVisitante }}
                                            </span>
                                        </div>
                                    </div>
                                    
                                    @if($golesActualesLocal == $resultadoLocal && $golesActualesVisitante == $resultadoVisitante)
                                        <div class="alert alert-success mt-3 mb-0">
                                            <i class="fas fa-check"></i> ¡Todos los goles han sido registrados correctamente!
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Formulario para registrar gol -->
                        <div class="card mb-4" id="formulario-gol">
                            <div class="card-header">
                                <h5><i class="fas fa-plus"></i> Registrar Nuevo Gol</h5>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('torneos.partidos.guardar-gol', [$torneo, $partido]) }}" method="POST" onsubmit="return validarFormularioGol()">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-3">
                                            <div class="form-group mb-3">
                                                <label class="form-label">Equipo</label>
                                                <select name="equipo_id" id="equipo_select" class="form-control" required onchange="cargarJugadores(this.value)">
                                                    <option value="">Seleccionar equipo</option>
                                                    <option value="{{ $partido->equipoLocal->id }}">{{ $partido->equipoLocal->nombre_equipo }}</option>
                                                    <option value="{{ $partido->equipoVisitante->id }}">{{ $partido->equipoVisitante->nombre_equipo }}</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group mb-3">
                                                <label class="form-label">Jugador</label>
                                                <select name="jugador_id" id="jugador_select" class="form-control" required>
                                                    <option value="">Seleccionar jugador</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group mb-3">
                                                <label class="form-label">Minuto</label>
                                                <input type="number" name="minuto_gol" class="form-control" min="1" max="120" required>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group mb-3">
                                                <label class="form-label">Tipo de Gol</label>
                                                <select name="tipo_gol" id="tipo_gol_select" class="form-control" required onchange="verificarAutogol()">
                                                    <option value="">Seleccionar</option>
                                                    <option value="Normal">Normal</option>
                                                    <option value="Penal">Penal</option>
                                                    <option value="Autogol">Autogol</option>
                                                    <option value="Tiro Libre">Tiro Libre</option>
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
                                    
                                    <!-- Alerta para autogoles -->
                                    <div id="alerta-autogol" style="display:none;" class="alert alert-warning">
                                        <i class="fas fa-exclamation-triangle"></i>
                                        <strong>¡AUTOGOL!</strong> Este gol se registrará para el equipo contrario.
                                        <br><strong>Jugador:</strong> <span id="jugador-autogol"></span>
                                        <br><strong>Beneficia a:</strong> <span id="equipo-beneficiado"></span>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- Lista de goles registrados -->
                        <div class="row">
                            <div class="col-md-6">
                                <h5><i class="fas fa-home"></i> {{ $partido->equipoLocal->nombre_equipo }}</h5>
                                <div class="table-responsive">
                                    <table class="table table-sm table-striped">
                                        <thead class="table-dark">
                                            <tr>
                                                <th>Jugador</th>
                                                <th>Minuto</th>
                                                <th>Tipo</th>
                                                <th>Acción</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($partido->goles->where('equipo_id', $partido->equipoLocal->id) as $gol)
                                                <tr class="{{ $gol->tipo_gol == 'Autogol' ? 'gol-autogol' : '' }}">
                                                    <td>{{ $gol->jugador->nombre_jugador }} {{ $gol->jugador->apellido_paterno }}</td>
                                                    <td>{{ $gol->minuto_gol }}'</td>
                                                    <td>
                                                        <span class="badge bg-{{ $gol->tipo_gol == 'Penal' ? 'warning' : ($gol->tipo_gol == 'Autogol' ? 'danger' : 'primary') }}">
                                                            {{ $gol->tipo_gol }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <form action="{{ route('torneos.partidos.eliminar-gol', [$torneo, $partido, $gol]) }}" method="POST" class="d-inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar gol?')">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @endforeach
                                            @if($partido->goles->where('equipo_id', $partido->equipoLocal->id)->count() == 0)
                                                <tr>
                                                    <td colspan="4" class="text-center text-muted">No hay goles registrados</td>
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
                                                <th>Minuto</th>
                                                <th>Tipo</th>
                                                <th>Acción</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($partido->goles->where('equipo_id', $partido->equipoVisitante->id) as $gol)
                                                <tr class="{{ $gol->tipo_gol == 'Autogol' ? 'gol-autogol' : '' }}">
                                                    <td>{{ $gol->jugador->nombre_jugador }} {{ $gol->jugador->apellido_paterno }}</td>
                                                    <td>{{ $gol->minuto_gol }}'</td>
                                                    <td>
                                                        <span class="badge bg-{{ $gol->tipo_gol == 'Penal' ? 'warning' : ($gol->tipo_gol == 'Autogol' ? 'danger' : 'primary') }}">
                                                            {{ $gol->tipo_gol }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <form action="{{ route('torneos.partidos.eliminar-gol', [$torneo, $partido, $gol]) }}" method="POST" class="d-inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar gol?')">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @endforeach
                                            @if($partido->goles->where('equipo_id', $partido->equipoVisitante->id)->count() == 0)
                                                <tr>
                                                    <td colspan="4" class="text-center text-muted">No hay goles registrados</td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Mensaje cuando todos los goles están registrados -->
                        <div id="mensaje-completo" style="display:none;" class="alert alert-success text-center">
                            <h5><i class="fas fa-check-circle"></i> ¡Registro Completo!</h5>
                            <p>Todos los goles han sido registrados correctamente según el resultado del partido.</p>
                        </div>

                        <div class="text-center mt-4">
                            <a href="{{ route('torneos.partidos.show', [$torneo, $partido]) }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Volver al Partido
                            </a>
                            <button type="button" class="btn btn-primary" onclick="actualizarMarcador()">
                                <i class="fas fa-sync"></i> Actualizar Marcador
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
    .gol-autogol {
        background-color: #fff3cd;
        border-left: 4px solid #ffc107;
    }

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
    let golesActualesLocal = {{ $golesActualesLocal }};
    let golesActualesVisitante = {{ $golesActualesVisitante }};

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

    function cargarJugadores(equipoId) {
        const jugadorSelect = document.getElementById('jugador_select');
        jugadorSelect.innerHTML = '<option value="">Cargando...</option>';
        
        if (equipoId && equipos[equipoId]) {
            jugadorSelect.innerHTML = '<option value="">Seleccionar jugador</option>';
            equipos[equipoId].jugadores.forEach(jugador => {
                jugadorSelect.innerHTML += `<option value="${jugador.id}">${jugador.nombre}</option>`;
            });
        } else {
            jugadorSelect.innerHTML = '<option value="">Seleccionar jugador</option>';
        }
        
        // Limpiar alerta de autogol
        document.getElementById('alerta-autogol').style.display = 'none';
    }

    function verificarAutogol() {
        const tipoGol = document.getElementById('tipo_gol_select').value;
        const equipoId = document.getElementById('equipo_select').value;
        const jugadorId = document.getElementById('jugador_select').value;
        const alerta = document.getElementById('alerta-autogol');
        
        if (tipoGol === 'Autogol' && equipoId && jugadorId) {
            const jugadorNombre = equipos[equipoId].jugadores.find(j => j.id == jugadorId)?.nombre || 'Jugador';
            const equipoContrario = equipoId == '{{ $partido->equipoLocal->id }}' ? '{{ $partido->equipoVisitante->nombre_equipo }}' : '{{ $partido->equipoLocal->nombre_equipo }}';
            
            document.getElementById('jugador-autogol').textContent = jugadorNombre;
            document.getElementById('equipo-beneficiado').textContent = equipoContrario;
            alerta.style.display = 'block';
        } else {
            alerta.style.display = 'none';
        }
    }

    function validarFormularioGol() {
        const tipoGol = document.getElementById('tipo_gol_select').value;
        
        if (tipoGol === 'Autogol') {
            return confirm('¿Estás seguro? Los autogoles se registran para el equipo contrario.');
        }
        
        return true;
    }

    function actualizarMarcador() {
        fetch(`{{ route('torneos.partidos.actualizar-marcador', [$torneo, $partido]) }}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            }
        })
        .catch(error => {
            console.error('Error:', error);
        });
    }

    function validarGoles() {
        if (golesActualesLocal >= resultadoLocal && golesActualesVisitante >= resultadoVisitante) {
            document.getElementById('formulario-gol').style.display = 'none';
            document.getElementById('mensaje-completo').style.display = 'block';
        }
    }

    // Ejecutar validaciones al cargar la página
    document.addEventListener('DOMContentLoaded', function() {
        validarGoles();
    });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>
    </html>