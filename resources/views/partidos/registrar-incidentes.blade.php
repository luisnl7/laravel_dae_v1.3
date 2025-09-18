    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Registrar Incidentes</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
        <meta name="csrf-token" content="{{ csrf_token() }}">
    </head>
    <body>

    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-warning text-dark">
                        <h3><i class="fas fa-exclamation-triangle"></i> Registrar Incidentes del Partido</h3>
                        <p class="mb-0">
                            <strong>{{ $partido->equipoLocal->nombre_equipo }}</strong> vs 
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
                                <div class="card border-warning">
                                    <div class="card-body text-center">
                                        <h6>{{ $partido->incidentes->where('tipo_incidente', 'tarjeta_amarilla')->count() }}</h6>
                                        <small class="text-muted">Tarjetas Amarillas</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card border-danger">
                                    <div class="card-body text-center">
                                        <h6>{{ $partido->incidentes->where('tipo_incidente', 'tarjeta_roja')->count() }}</h6>
                                        <small class="text-muted">Tarjetas Rojas</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card border-info">
                                    <div class="card-body text-center">
                                        <h6>{{ $partido->incidentes->where('tipo_incidente', 'lesion')->count() }}</h6>
                                        <small class="text-muted">Lesiones</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card border-secondary">
                                    <div class="card-body text-center">
                                        <h6>{{ $partido->incidentes->where('tipo_incidente', 'incidente_disciplinario')->count() }}</h6>
                                        <small class="text-muted">Inc. Disciplinarios</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Información de jugadores presentes -->
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <div class="alert alert-info">
                                    <h6><i class="fas fa-info-circle"></i> Información del Partido</h6>
                                    <p class="mb-2"><strong>Registra incidentes, tarjetas y lesiones durante el partido.</strong></p>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <strong>{{ $partido->equipoLocal->nombre_equipo }}:</strong> 
                                            {{ $partido->equipoLocal->jugadores->count() }} jugadores registrados
                                        </div>
                                        <div class="col-md-6">
                                            <strong>{{ $partido->equipoVisitante->nombre_equipo }}:</strong> 
                                            {{ $partido->equipoVisitante->jugadores->count() }} jugadores registrados
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Formulario para registrar incidente -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5><i class="fas fa-plus"></i> Registrar Nuevo Incidente</h5>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('torneos.partidos.guardar-incidente', [$torneo, $partido]) }}" method="POST" onsubmit="return validarFormularioIncidente()">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-2">
                                            <div class="form-group mb-3">
                                                <label class="form-label">Equipo</label>
                                                <select name="equipo_id" id="equipo_incidente_select" class="form-control" required onchange="cargarJugadoresIncidente(this.value)">
                                                    <option value="">Seleccionar</option>
                                                    <option value="{{ $partido->equipoLocal->id }}">{{ $partido->equipoLocal->nombre_equipo }}</option>
                                                    <option value="{{ $partido->equipoVisitante->id }}">{{ $partido->equipoVisitante->nombre_equipo }}</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group mb-3">
                                                <label class="form-label">Jugador</label>
                                                <select name="jugador_id" id="jugador_incidente_select" class="form-control" required onchange="verificarHistorialJugador()">
                                                    <option value="">Seleccionar jugador</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group mb-3">
                                                <label class="form-label">Tipo</label>
                                                <select name="tipo_incidente" id="tipo_incidente_select" class="form-control" required onchange="mostrarOpcionesIncidente(this.value)">
                                                    <option value="">Seleccionar</option>
                                                    <option value="tarjeta_amarilla">Tarjeta Amarilla</option>
                                                    <option value="tarjeta_roja">Tarjeta Roja</option>
                                                    <option value="lesion">Lesión</option>
                                                    <option value="incidente_disciplinario">Incidente Disciplinario</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group mb-3">
                                                <label class="form-label">Especificar</label>
                                                <select name="nombre_incidente" id="nombre_incidente_select" class="form-control" style="display:none;">
                                                    <option value="N/A">N/A</option>
                                                    <option value="Insultos menores">Insultos menores</option>
                                                    <option value="Comportamiento inadecuado">Comportamiento inadecuado</option>
                                                    <option value="Comportamiento disruptivo">Comportamiento disruptivo</option>
                                                    <option value="Comportamiento provocador">Comportamiento provocador</option>
                                                    <option value="Uso de lenguaje inapropiado">Uso de lenguaje inapropiado</option>
                                                    <option value="Agresiones verbales">Agresiones verbales</option>
                                                    <option value="Agresiones físicas">Agresiones físicas</option>
                                                    <option value="Provocación a una pelea">Provocación a una pelea</option>
                                                    <option value="Protagonista de una pelea">Protagonista de una pelea</option>
                                                </select>
                                                <select name="nombre_lesion" id="nombre_lesion_select" class="form-control" style="display:none;">
                                                    <option value="N/A">N/A</option>
                                                    <option value="Muscular">Muscular</option>
                                                    <option value="Desagarre">Desagarre</option>
                                                    <option value="Esguince">Esguince</option>
                                                    <option value="Sobrecarga">Sobrecarga</option>
                                                    <option value="De rodilla">De rodilla</option>
                                                    <option value="De hombro">De hombro</option>
                                                    <option value="De cuello">De cuello</option>
                                                    <option value="De espalda">De espalda</option>
                                                    <option value="De Abdomen">De Abdomen</option>
                                                    <option value="Contusión">Contusión</option>
                                                    <option value="Fractura">Fractura</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-1">
                                            <div class="form-group mb-3">
                                                <label class="form-label">Minuto</label>
                                                <input type="number" name="minuto_incidente" class="form-control" min="1" max="120" required>
                                            </div>
                                        </div>
                                        <div class="col-md-1">
                                            <div class="form-group mb-3">
                                                <label class="form-label">&nbsp;</label>
                                                <button type="submit" class="btn btn-warning w-100">
                                                    <i class="fas fa-plus"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Alerta para historial del jugador -->
                                    <div id="alerta-historial-jugador" style="display:none;" class="alert alert-danger">
                                        <i class="fas fa-exclamation-triangle"></i>
                                        <strong>¡Atención!</strong> <span id="mensaje-historial"></span>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- Lista de incidentes registrados -->
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Minuto</th>
                                        <th>Equipo</th>
                                        <th>Jugador</th>
                                        <th>Tipo</th>
                                        <th>Detalle</th>
                                        <th>Acción</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($partido->incidentes->sortBy('minuto_incidente') as $incidente)
                                        <tr data-jugador="{{ $incidente->jugador_id }}" data-tipo="{{ $incidente->tipo_incidente }}">
                                            <td>{{ $incidente->minuto_incidente }}'</td>
                                            <td>
                                                @if($incidente->jugador->equipo_id == $partido->equipoLocal->id)
                                                    <span class="badge bg-primary">{{ $partido->equipoLocal->nombre_equipo }}</span>
                                                @else
                                                    <span class="badge bg-success">{{ $partido->equipoVisitante->nombre_equipo }}</span>
                                                @endif
                                            </td>
                                            <td>
                                                {{ $incidente->jugador->nombre_jugador }} {{ $incidente->jugador->apellido_paterno }}
                                                @if($incidente->jugador->dorsal_jugador)
                                                    <small class="text-muted">#{{ $incidente->jugador->dorsal_jugador }}</small>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge bg-{{ 
                                                    $incidente->tipo_incidente == 'tarjeta_amarilla' ? 'warning' : (
                                                    $incidente->tipo_incidente == 'tarjeta_roja' ? 'danger' : (
                                                    $incidente->tipo_incidente == 'lesion' ? 'info' : 'secondary')) }}">
                                                    {{ str_replace('_', ' ', ucfirst($incidente->tipo_incidente)) }}
                                                </span>
                                            </td>
                                            <td>
                                                @if($incidente->nombre_incidente != 'N/A')
                                                    {{ $incidente->nombre_incidente }}
                                                @elseif($incidente->nombre_lesion != 'N/A')
                                                    {{ $incidente->nombre_lesion }}
                                                @else
                                                    <span class="text-muted">Sin especificar</span>
                                                @endif
                                            </td>
                                            <td>
                                                <form action="{{ route('torneos.partidos.eliminar-incidente', [$torneo, $partido, $incidente]) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar incidente?')">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center text-muted">No hay incidentes registrados</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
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

    <style>
    .incidente-amarilla {
        background-color: #fff3cd;
        border-left: 4px solid #ffc107;
    }

    .incidente-roja {
        background-color: #f8d7da;
        border-left: 4px solid #dc3545;
    }

    .incidente-lesion {
        background-color: #d1ecf1;
        border-left: 4px solid #17a2b8;
    }

    .incidente-disciplinario {
        background-color: #e2e3e5;
        border-left: 4px solid #6c757d;
    }
    </style>




    <script>

    const equipos = {
        '{{ $partido->equipoLocal->id }}': {
            'nombre': '{{ $partido->equipoLocal->nombre_equipo }}',
            'jugadores': @json($partido->equipoLocal->jugadores->map(function($j) { return ['id' => $j->id, 'nombre' => $j->nombre_jugador . ' ' . $j->apellido_paterno, 'dorsal' => $j->dorsal_jugador]; }))
        },
        '{{ $partido->equipoVisitante->id }}': {
            'nombre': '{{ $partido->equipoVisitante->nombre_equipo }}',
            'jugadores': @json($partido->equipoVisitante->jugadores->map(function($j) { return ['id' => $j->id, 'nombre' => $j->nombre_jugador . ' ' . $j->apellido_paterno, 'dorsal' => $j->dorsal_jugador]; }))
        }
    };

    function cargarJugadoresIncidente(equipoId) {
        const jugadorSelect = document.getElementById('jugador_incidente_select');
        jugadorSelect.innerHTML = '<option value="">Cargando...</option>';
        
        // ELIMINAR la referencia a jugadoresPresentes
        if (equipoId && equipos[equipoId]) {
            jugadorSelect.innerHTML = '<option value="">Seleccionar jugador</option>';
            
            equipos[equipoId].jugadores.forEach(jugador => {
                const dorsal = jugador.dorsal ? ` (#${jugador.dorsal})` : '';
                jugadorSelect.innerHTML += `<option value="${jugador.id}">${jugador.nombre}${dorsal}</option>`;
            });
            
            // Cambiar el mensaje de error
            if (jugadorSelect.children.length === 1) {
                jugadorSelect.innerHTML += '<option value="" disabled>No hay jugadores disponibles</option>';
            }
        } else {
            jugadorSelect.innerHTML = '<option value="">Seleccionar jugador</option>';
        }
        
        // Limpiar alertas
        document.getElementById('alerta-historial-jugador').style.display = 'none';
    }

    function mostrarOpcionesIncidente(tipo) {
        const nombreIncidenteSelect = document.getElementById('nombre_incidente_select');
        const nombreLesionSelect = document.getElementById('nombre_lesion_select');
        
        // Ocultar todos los selects
        nombreIncidenteSelect.style.display = 'none';
        nombreLesionSelect.style.display = 'none';
        
        // Remover required de todos
        nombreIncidenteSelect.removeAttribute('required');
        nombreLesionSelect.removeAttribute('required');
        
        // Mostrar el select correspondiente
        if (tipo === 'incidente_disciplinario') {
            nombreIncidenteSelect.style.display = 'block';
            nombreIncidenteSelect.setAttribute('required', 'required');
        } else if (tipo === 'lesion') {
            nombreLesionSelect.style.display = 'block';
            nombreLesionSelect.setAttribute('required', 'required');
        }
    }

    function verificarHistorialJugador() {
        const jugadorId = document.getElementById('jugador_incidente_select').value;
        const tipoIncidente = document.getElementById('tipo_incidente_select').value;
        const alerta = document.getElementById('alerta-historial-jugador');
        const mensaje = document.getElementById('mensaje-historial');
        
        if (!jugadorId) {
            alerta.style.display = 'none';
            return;
        }
        
        // Contar incidentes del jugador en este partido
        const incidentesJugador = document.querySelectorAll(`tr[data-jugador="${jugadorId}"]`);
        let tarjetasAmarillas = 0;
        let tieneRoja = false;
        
        incidentesJugador.forEach(function(row) {
            const tipo = row.getAttribute('data-tipo');
            if (tipo === 'tarjeta_amarilla') {
                tarjetasAmarillas++;
            } else if (tipo === 'tarjeta_roja') {
                tieneRoja = true;
            }
        });
        
        // Validaciones
        let mostrarAlerta = false;
        let mensajeAlerta = '';
        
        if (tieneRoja && (tipoIncidente === 'tarjeta_amarilla' || tipoIncidente === 'tarjeta_roja')) {
            mostrarAlerta = true;
            mensajeAlerta = 'Este jugador ya tiene tarjeta roja y no puede recibir más tarjetas.';
        } else if (tarjetasAmarillas >= 2 && tipoIncidente === 'tarjeta_amarilla') {
            mostrarAlerta = true;
            mensajeAlerta = 'Este jugador ya tiene 2 tarjetas amarillas. Una más resultará en expulsión.';
        } else if (tarjetasAmarillas === 1 && tipoIncidente === 'tarjeta_amarilla') {
            mostrarAlerta = true;
            mensajeAlerta = 'Este jugador ya tiene 1 tarjeta amarilla. Otra resultará en expulsión.';
            alerta.className = 'alert alert-warning';
        }
        
        if (mostrarAlerta) {
            mensaje.textContent = mensajeAlerta;
            alerta.style.display = 'block';
        } else {
            alerta.style.display = 'none';
        }
    }

    function validarFormularioIncidente() {
        const jugadorId = document.getElementById('jugador_incidente_select').value;
        const tipoIncidente = document.getElementById('tipo_incidente_select').value;
        
        // Validar historial del jugador
        const incidentesJugador = document.querySelectorAll(`tr[data-jugador="${jugadorId}"]`);
        let tarjetasAmarillas = 0;
        let tieneRoja = false;
        
        incidentesJugador.forEach(function(row) {
            const tipo = row.getAttribute('data-tipo');
            if (tipo === 'tarjeta_amarilla') {
                tarjetasAmarillas++;
            } else if (tipo === 'tarjeta_roja') {
                tieneRoja = true;
            }
        });
        
        if (tieneRoja && (tipoIncidente === 'tarjeta_amarilla' || tipoIncidente === 'tarjeta_roja')) {
            alert('Este jugador ya tiene tarjeta roja y no puede recibir más tarjetas.');
            return false;
        }
        
        if (tarjetasAmarillas >= 2 && tipoIncidente === 'tarjeta_amarilla') {
            return confirm('Este jugador ya tiene 2 tarjetas amarillas. ¿Seguro que quieres agregar otra? Esto resultará en expulsión.');
        }
        
        return true;
    }

    // Event listeners
    document.addEventListener('DOMContentLoaded', function() {
        // Agregar event listener al selector de tipo de incidente
        const tipoSelect = document.getElementById('tipo_incidente_select');
        tipoSelect.addEventListener('change', verificarHistorialJugador);
        
        // Agregar event listener al selector de jugador
        const jugadorSelect = document.getElementById('jugador_incidente_select');
        jugadorSelect.addEventListener('change', verificarHistorialJugador);
    });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>
    </html>