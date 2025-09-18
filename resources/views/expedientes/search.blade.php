@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-3">Historial Deportivo/Cultural</h3>

    <form method="GET" action="{{ route('expedientes.buscar') }}" class="row g-3 mb-4">
        <div class="col-md-4">
            <label class="form-label">Digite una Matrícula</label>
            <input type="text" name="matricula" value="{{ $matricula }}" class="form-control" placeholder="TJMO241165" required>
        </div>

        <div class="col-md-4">
    <label class="form-label">Incluir Periodos</label>
    <div class="accordion" id="accordionIncluir">
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingIncluir">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseIncluir" aria-expanded="false" aria-controls="collapseIncluir">
                    Seleccionar
                </button>
            </h2>
            <div id="collapseIncluir" class="accordion-collapse collapse" aria-labelledby="headingIncluir" data-bs-parent="#accordionIncluir">
                <div class="accordion-body">
                    @foreach($periodos as $p)
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="periodos[]" value="{{ $p }}"
                                @checked(collect(request('periodos'))->contains($p))>
                            <label class="form-check-label">{{ $p }}</label>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    <small class="text-muted">Desplegar lista.</small>
    </div>

    <div class="col-md-4">
    <label class="form-label">Excluir Periodos</label>
    <div class="accordion" id="accordionExcluir">
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingExcluir">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseExcluir" aria-expanded="false" aria-controls="collapseExcluir">
                    Seleccionar
                </button>
            </h2>
            <div id="collapseExcluir" class="accordion-collapse collapse" aria-labelledby="headingExcluir" data-bs-parent="#accordionExcluir">
                <div class="accordion-body">
                    @foreach($periodos as $p)
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="excluir[]" value="{{ $p }}"
                                @checked(collect(request('excluir'))->contains($p))>
                            <label class="form-check-label">{{ $p }}</label>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    <small class="text-muted">Desplegar lista.</small>
</div>

        <div class="col-12">
            <button class="btn btn-primary">Buscar</button>
            @if($alumno)
                <a class="btn btn-success"
                   href="{{ route('expedientes.pdf', request()->all()) }}">
                    Exportar PDF
                </a>
            @endif
        </div>
    </form>

    @if($alumno)
        <div class="card mb-3">
            <div class="card-header">DATOS DEL ALUMNO</div>
            <div class="card-body">
                <p><b>NOMBRE:</b> {{ $alumno->nombre }}</p>
                <p><b>MATRICULA:</b> {{ $alumno->matricula }}</p>
                <p><b>SEXO:</b> {{ $alumno->sexo }}</p>
                <p><b>CARRERA:</b> {{ $alumno->carrera }}</p>
                <p><b>CORREO:</b> {{ $alumno->correo }}</p>
            </div>
        </div>

        <div class="card">
            <div class="card-header">TALLERES DEPORTIVO/CULTURAL</div>
            <div class="card-body">
                @forelse($talleres as $t)
                    <hr>
                    <p><b>DISCIPLINA:</b> {{ $t->disciplina }}</p>
                    <p><b>LIBERA:</b> {{ $t->libera }}</p>
                    <p><b>PERIODO:</b> {{ $t->periodo ?? $t->fuente_archivo }}</p>
                @empty
                    <p class="text-muted">Sin registros para los filtros seleccionados.</p>
                @endforelse
            </div>
        </div>
    @elseif($matricula)
        <div class="alert alert-warning">No se encontraron registros para la matrícula ingresada con esos filtros.</div>
    @endif
</div>
@endsection