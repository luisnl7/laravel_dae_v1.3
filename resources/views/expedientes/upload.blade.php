@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-3">Carga de Bases de Datos de Excel - Módulo Especial Historiales Deportivo/Cultural</h3>

    @if(session('ok')) <div class="alert alert-success">{{ session('ok') }}</div> @endif
    @if($errors->any()) <div class="alert alert-danger">{{ $errors->first() }}</div> @endif

    <form action="{{ route('expedientes.upload.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label class="form-label">Selecciona uno o más archivos (.xlsx, .xls, .csv)</label>
            <input class="form-control" type="file" name="files[]" multiple required>
            <small class="text-muted">El periodo se detecta del nombre del archivo (ej. P2026).</small>
        </div>
        <button class="btn btn-primary">Subir e Importar a la BDD</button>
        <a href="{{ route('expedientes.buscar') }}" class="btn btn-outline-secondary">Ir al Buscador</a>
    </form>
</div>
@endsection