@extends('layouts.app')

@section('title', 'Dashboard de Administrador')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Dashboard de Administrador</h1>
</div>

<div class="row">
    <!-- Tarjetas de resumen -->
    <div class="col-md-4">
        <div class="card text-white bg-primary mb-3">
            <div class="card-header">Administradores</div>
            <div class="card-body">
                <h5 class="card-title">{{ $counts['administradores'] ?? 0 }}</h5>
                <p class="card-text">Administradores registrados</p>
                <a href="{{ route('admin.adminusuarios.index') }}" class="text-white">Ver todos</a>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card text-white bg-success mb-3">
            <div class="card-header">Coordinadores</div>
            <div class="card-body">
                <h5 class="card-title">{{ $counts['coordinadores'] ?? 0 }}</h5>
                <p class="card-text">Coordinadores registrados</p>
                <a href="{{ route('admin.admincoordi.index') }}" class="text-white">Ver todos</a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card text-white bg-info mb-3">
            <div class="card-header">Estudiantes</div>
            <div class="card-body">
                <h5 class="card-title">{{ $counts['estudiantes'] ?? 0 }}</h5>
                <p class="card-text">Estudiantes registrados</p>
                <a href="{{ route('admin.adminestudi.index') }}" class="text-white">Ver todos</a>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                Últimos Administradores Registrados
            </div>
            <div class="card-body">
                <ul class="list-group">
                    @forelse($lastAdmins ?? [] as $admin)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            {{ $admin->nombre }}
                            <span class="badge bg-primary rounded-pill">{{ $admin->created_at->diffForHumans() }}</span>
                        </li>
                    @empty
                        <li class="list-group-item">No hay administradores registrados</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                Últimos Estudiantes Registrados
            </div>
            <div class="card-body">
                <ul class="list-group">
                    @forelse($lastStudents ?? [] as $student)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            {{ $student->nombre }} ({{ $student->matricula }})
                            <span class="badge bg-primary rounded-pill">{{ $student->created_at->diffForHumans() }}</span>
                        </li>
                    @empty
                        <li class="list-group-item">No hay estudiantes registrados</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection