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
    <div class="row">
        <div class="col-12">
            <!-- Header del Generador -->
            <div class="card border-primary mb-4">
                <div class="card-header bg-primary text-white">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-magic"></i> Generador Automático de Torneo
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <h4 class="text-primary">{{ $torneo->nombre_torneo }}</h4>
                            <p class="mb-1"><strong>Deporte:</strong> {{ $torneo->deporte_torneo }}</p>
                            <p class="mb-1"><strong>Categoría:</strong> {{ $torneo->categoria_torneo }}</p>
                            <p class="mb-0"><strong>Fecha Inicio:</strong> {{ $torneo->fecha_inicio->format('d/m/Y') }}</p>
                        </div>
                        <div class="col-md-4 text-right">
                            <span class="badge badge-info badge-lg p-3">
                                <i class="fas fa-users"></i> {{ $cantidadEquipos }} Equipos Registrados
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Información del Tipo de Competencia -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="card border-success">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0"><i class="fas fa-info-circle"></i> Tipo de Competencia</h5>
                        </div>
                        <div class="card-body">
                            <div class="alert alert-light">
                                <h6 class="text-success"><strong>{{ $cantidadEquipos }} Equipos = {{ $tipoCompetencia['grupos'] }} Grupo(s)</strong></h6>
                                
                                @if($tipoCompetencia['tipo'] == 'todos_vs_todos_ida_vuelta')
                                    <p class="mb-1">🏆 <strong>Modalidad:</strong> Todos vs Todos (Ida y Vuelta)</p>
                                    <p class="mb-1">⚽ <strong>Partidos por equipo:</strong> {{ ($cantidadEquipos - 1) * 2 }}</p>
                                    <p class="mb-0">📅 <strong>Total de partidos:</strong> {{ ($cantidadEquipos * ($cantidadEquipos - 1)) }}</p>
                                @elseif($tipoCompetencia['tipo'] == 'intragrupo_ida_vuelta')
                                    <p class="mb-1">🏆 <strong>Modalidad:</strong> Intragrupo (Ida y Vuelta)</p>
                                    <p class="mb-1">👥 <strong>Grupos:</strong> {{ $tipoCompetencia['grupos'] }}</p>
                                    <p class="mb-0">⚽ <strong>Cada equipo jugará:</strong> Aprox. {{ floor(($cantidadEquipos / $tipoCompetencia['grupos']) - 1) * 2 }} partidos</p>
                                @elseif($tipoCompetencia['tipo'] == 'todos_vs_todos_una_vuelta')
                                    <p class="mb-1">🏆 <strong>Modalidad:</strong> Todos vs Todos (Una Vuelta)</p>
                                    <p class="mb-1">👥 <strong>Grupos:</strong> {{ $tipoCompetencia['grupos'] }}</p>
                                    <p class="mb-0">⚽ <strong>Cada equipo jugará:</strong> {{ $cantidadEquipos - 1 }} partidos</p>
                                @elseif($tipoCompetencia['tipo'] == 'intragrupo_intergrupo')
                                    <p class="mb-1">🏆 <strong>Modalidad:</strong> Intragrupo + Intergrupo</p>
                                    <p class="mb-1">👥 <strong>Grupos:</strong> 4 (A vs B, C vs D)</p>
                                    <p class="mb-0">⚽ <strong>Cada equipo jugará:</strong> Aprox. {{ floor($cantidadEquipos / 2) - 1 }} partidos</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card border-warning">
                        <div class="card-header bg-warning text-dark">
                            <h5 class="mb-0"><i class="fas fa-exclamation-triangle"></i> Condiciones Importantes</h5>
                        </div>
                        <div class="card-body">
                            <ul class="list-unstyled mb-0">
                                <li class="mb-2">
                                    <i class="fas fa-check text-success"></i> 
                                    <strong>Grupos aleatorios:</strong> Los equipos se distribuirán automáticamente
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-check text-success"></i> 
                                    <strong>Jornadas semanales:</strong> Cada 7 días a partir de la fecha elegida
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-check text-success"></i> 
                                    <strong>Descansos automáticos:</strong> Equipos pueden descansar si son impares
                                </li>
                                <li class="mb-0">
                                    <i class="fas fa-exclamation text-warning"></i> 
                                    <strong>Acción irreversible:</strong> Se eliminarán datos previos del torneo
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Verificaciones Previas -->
            <div class="card border-info mb-4">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="fas fa-clipboard-check"></i> Verificaciones del Sistema</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="d-flex align-items-center mb-3">
                                @if($cantidadEquipos >= 2)
                                    <i class="fas fa-check-circle text-success fa-2x mr-3"></i>
                                    <div>
                                        <h6 class="mb-0 text-success">Equipos Suficientes</h6>
                                        <small class="text-muted">{{ $cantidadEquipos }} equipos registrados</small>
                                    </div>
                                @else
                                    <i class="fas fa-times-circle text-danger fa-2x mr-3"></i>
                                    <div>
                                        <h6 class="mb-0 text-danger">Equipos Insuficientes</h6>
                                        <small class="text-muted">Mínimo 2 equipos requeridos</small>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="d-flex align-items-center mb-3">
                                @if($cantidadEquipos <= 36)
                                    <i class="fas fa-check-circle text-success fa-2x mr-3"></i>
                                    <div>
                                        <h6 class="mb-0 text-success">Límite Respetado</h6>
                                        <small class="text-muted">Máximo 36 equipos permitidos</small>
                                    </div>
                                @else
                                    <i class="fas fa-times-circle text-danger fa-2x mr-3"></i>
                                    <div>
                                        <h6 class="mb-0 text-danger">Exceso de Equipos</h6>
                                        <small class="text-muted">Máximo 36 equipos permitidos</small>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="d-flex align-items-center mb-3">
                                @php
                                    $tieneGruposPrevios = $torneo->grupos()->count() > 0;
                                    $tienePartidosPrevios = $torneo->partidos()->count() > 0;
                                @endphp
                                
                                @if($tieneGruposPrevios || $tienePartidosPrevios)
                                    <i class="fas fa-exclamation-triangle text-warning fa-2x mr-3"></i>
                                    <div>
                                        <h6 class="mb-0 text-warning">Datos Previos Detectados</h6>
                                        <small class="text-muted">Se eliminarán al generar nuevo torneo</small>
                                    </div>
                                @else
                                    <i class="fas fa-check-circle text-success fa-2x mr-3"></i>
                                    <div>
                                        <h6 class="mb-0 text-success">Torneo Limpio</h6>
                                        <small class="text-muted">Listo para generar</small>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Formulario de Generación -->
            <div class="card border-primary">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-cog"></i> Configuración de Generación</h5>
                </div>
                <div class="card-body">
                    @if($cantidadEquipos >= 2 && $cantidadEquipos <= 36)
                        <form action="{{ route('torneos.generar', $torneo) }}" method="POST">
                            @csrf
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="fecha_inicio_jornadas" class="form-label">
                                            <i class="fas fa-calendar"></i> <strong>Fecha de Inicio de Jornadas</strong>
                                        </label>
                                        <input type="date" 
                                               name="fecha_inicio_jornadas" 
                                               id="fecha_inicio_jornadas" 
                                               class="form-control @error('fecha_inicio_jornadas') is-invalid @enderror" 
                                               value="{{ old('fecha_inicio_jornadas', $torneo->fecha_inicio->format('Y-m-d')) }}" 
                                               min="{{ $torneo->fecha_inicio->format('Y-m-d') }}"
                                               required>
                                        @error('fecha_inicio_jornadas')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <small class="form-text text-muted">
                                            Las jornadas se programarán cada 7 días a partir de esta fecha
                                        </small>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">
                                            <i class="fas fa-info"></i> <strong>Resumen de Generación</strong>
                                        </label>
                                        <div class="alert alert-light border">
                                            <p class="mb-1"><strong>Se crearán:</strong></p>
                                            <ul class="mb-0">
                                                <li>{{ $tipoCompetencia['grupos'] }} grupo(s) con distribución aleatoria</li>
                                                <li>Aproximadamente {{ ceil(($cantidadEquipos * ($cantidadEquipos - 1)) / ($cantidadEquipos >= 8 ? 8 : 4)) }} jornadas</li>
                                                <li>Todos los partidos del torneo programados</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Confirmación -->
                            <div class="form-group">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" 
                                           name="confirmar" 
                                           id="confirmar" 
                                           class="custom-control-input @error('confirmar') is-invalid @enderror" 
                                           required>
                                    <label class="custom-control-label text-danger" for="confirmar">
                                        <strong>Confirmo que entiendo que esta acción es irreversible y eliminará todos los datos previos del torneo (grupos, jornadas y partidos existentes)</strong>
                                    </label>
                                    @error('confirmar')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Botones -->
                            <div class="text-center mt-4">
                                <a href="{{ route('torneos.equipos.index', $torneo) }}" class="btn btn-secondary btn-lg mr-3">
                                    <i class="fas fa-arrow-left"></i> Cancelar
                                </a>
                                <button type="submit" class="btn btn-primary btn-lg" id="btnGenerar" disabled>
                                    <i class="fas fa-magic"></i> Generar Torneo Completo
                                </button>
                            </div>
                        </form>
                    @else
                        <!-- Mensaje de error si no cumple condiciones -->
                        <div class="alert alert-danger text-center">
                            <h5><i class="fas fa-exclamation-triangle"></i> No se puede generar el torneo</h5>
                            @if($cantidadEquipos < 2)
                                <p class="mb-0">Necesitas al menos <strong>2 equipos</strong> para generar un torneo. Actualmente tienes {{ $cantidadEquipos }}.</p>
                                <div class="mt-3">
                                    <a href="{{ route('torneos.equipos.index', $torneo) }}" class="btn btn-success">
                                        <i class="fas fa-plus"></i> Agregar Equipos
                                    </a>
                                </div>
                            @elseif($cantidadEquipos > 36)
                                <p class="mb-0">Has excedido el límite máximo de <strong>36 equipos</strong>. Actualmente tienes {{ $cantidadEquipos }}.</p>
                                <div class="mt-3">
                                    <a href="{{ route('torneos.equipos.index', $torneo) }}" class="btn btn-warning">
                                        <i class="fas fa-edit"></i> Gestionar Equipos
                                    </a>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const checkbox = document.getElementById('confirmar');
    const btnGenerar = document.getElementById('btnGenerar');
    
    if(checkbox && btnGenerar) {
        checkbox.addEventListener('change', function() {
            btnGenerar.disabled = !this.checked;
            if(this.checked) {
                btnGenerar.classList.remove('btn-primary');
                btnGenerar.classList.add('btn-danger');
            } else {
                btnGenerar.classList.remove('btn-danger');
                btnGenerar.classList.add('btn-primary');
            }
        });
    }
});


</script>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>