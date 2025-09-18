@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Gestión de Importaciones</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Archivo</th>
                <th>Periodo</th>
                <th>Total registros</th>
                <th>Última actualización</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        @forelse($importaciones as $imp)
            <tr>
                <td>{{ $imp->archivo }}</td>
                <td>{{ $imp->periodo }}</td>
                <td>{{ $imp->total_registros }}</td>
                <td>{{ $imp->updated_at->format('d-m-Y H:i') }}</td>
                <td>
                    <form action="{{ route('importaciones.reimportar', $imp->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-warning btn-sm">Re-importar</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5">No hay importaciones registradas</td></tr>
        @endforelse
        </tbody>
    </table>

        <hr>
    <h3>Estadísticas</h3>
    <div class="row">
        <div class="col-md-6">
            <canvas id="registrosPorPeriodo"></canvas>
        </div>
        <div class="col-md-6">
            <canvas id="sexoPorDisciplina"></canvas>
        </div>
    </div>
    <div class="row mt-4">
        <div class="col-md-12">
            <canvas id="disciplinasTop"></canvas>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Datos enviados desde el controlador
        const registrosPorPeriodo = @json($registrosPorPeriodo);
        const sexoPorDisciplina = @json($sexoPorDisciplina);
        const disciplinasTop = @json($disciplinasTop);

        // Chart: registros por periodo
        new Chart(document.getElementById('registrosPorPeriodo'), {
            type: 'bar',
            data: {
                labels: Object.keys(registrosPorPeriodo),
                datasets: [{
                    label: 'Registros',
                    data: Object.values(registrosPorPeriodo),
                    backgroundColor: 'rgba(54, 162, 235, 0.7)'
                }]
            }
        });

        // Chart: sexo por disciplina
        new Chart(document.getElementById('sexoPorDisciplina'), {
            type: 'bar',
            data: {
                labels: Object.keys(sexoPorDisciplina),
                datasets: [
                    {
                        label: 'Masculino',
                        data: Object.values(sexoPorDisciplina).map(d => d.MASCULINO || 0),
                        backgroundColor: 'rgba(75, 192, 192, 0.7)'
                    },
                    {
                        label: 'Femenino',
                        data: Object.values(sexoPorDisciplina).map(d => d.FEMENINO || 0),
                        backgroundColor: 'rgba(255, 99, 132, 0.7)'
                    }
                ]
            },
            options: { responsive: true, scales: { x: { stacked: true }, y: { stacked: true } } }
        });

        // Chart: top disciplinas
        new Chart(document.getElementById('disciplinasTop'), {
            type: 'pie',
            data: {
                labels: Object.keys(disciplinasTop),
                datasets: [{
                    data: Object.values(disciplinasTop),
                    backgroundColor: [
                        'rgba(255, 99, 132, 0.7)',
                        'rgba(54, 162, 235, 0.7)',
                        'rgba(255, 206, 86, 0.7)',
                        'rgba(75, 192, 192, 0.7)',
                        'rgba(153, 102, 255, 0.7)'
                    ]
                }]
            }
        });
    </script>


</div>
@endsection
