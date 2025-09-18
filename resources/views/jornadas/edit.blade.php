<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h2>
                    <i class="fas fa-edit"></i> 
                    Editar Jornada: {{ $jornada->nombre_jornada }}
                </h2>
                <a href="{{ route('torneos.jornadas.index', $torneo) }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Volver a Jornadas
                </a>
            </div>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Información de la Jornada</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('torneos.jornadas.update', [$torneo, $jornada]) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="form-group">
                            <label for="numero_jornada" class="form-label">Número de Jornada</label>
                            <input type="number" class="form-control @error('numero_jornada') is-invalid @enderror" 
                                   id="numero_jornada" name="numero_jornada" 
                                   value="{{ old('numero_jornada', $jornada->numero_jornada) }}" 
                                   min="1" required>
                            @error('numero_jornada')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="nombre_jornada" class="form-label">Nombre de la Jornada</label>
                            <input type="text" class="form-control @error('nombre_jornada') is-invalid @enderror" 
                                   id="nombre_jornada" name="nombre_jornada" 
                                   value="{{ old('nombre_jornada', $jornada->nombre_jornada) }}" 
                                   placeholder="Ej: Jornada 1, Fecha Inicial, etc.">
                            @error('nombre_jornada')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">Si se deja vacío, se generará automáticamente como "Jornada X"</small>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="fecha_inicio" class="form-label">Fecha de Inicio</label>
                                    <input type="date" class="form-control @error('fecha_inicio') is-invalid @enderror" 
                                           id="fecha_inicio" name="fecha_inicio" 
                                           value="{{ old('fecha_inicio', $jornada->fecha_inicio->format('Y-m-d')) }}" 
                                           required>
                                    @error('fecha_inicio')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="fecha_fin" class="form-label">Fecha de Fin</label>
                                    <input type="date" class="form-control @error('fecha_fin') is-invalid @enderror" 
                                           id="fecha_fin" name="fecha_fin" 
                                           value="{{ old('fecha_fin', $jornada->fecha_fin->format('Y-m-d')) }}" 
                                           required>
                                    @error('fecha_fin')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="status" class="form-label">Estado</label>
                            <select class="form-control @error('status') is-invalid @enderror" 
                                    id="status" name="status" required>
                                <option value="Programada" {{ old('status', $jornada->status) == 'Programada' ? 'selected' : '' }}>Programada</option>
                                <option value="En Curso" {{ old('status', $jornada->status) == 'En Curso' ? 'selected' : '' }}>En Curso</option>
                                <option value="Finalizada" {{ old('status', $jornada->status) == 'Finalizada' ? 'selected' : '' }}>Finalizada</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('torneos.jornadas.index', $torneo) }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Cancelar
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Actualizar Jornada
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>