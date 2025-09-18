<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>HISTORIAL {{ $matricula }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; margin: 0; padding: 0; }
        h3 { margin: 0 0 6px; }
        .block { margin: 20px; }
        .sep { border-top: 1px solid #999; margin: 8px 0; }
        .label { font-weight: bold; }

        /* Banner */
        .banner {
            display: block;
            width: 100%;          /* siempre ocupa todo el ancho */
            height: auto;         /* mantiene proporción */
            object-fit: contain;  /* ajusta sin recorte */
            margin: 0;
            padding: 0;
        }

        /* Footer */
        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            margin: 0;
            padding: 0;
        }
        .footer img {
            width: 100%;          /* ocupa todo el ancho */
            height: auto;         /* mantiene proporción */
            object-fit: contain;
        }
    </style>
</head>
<body>
    {{-- Banner arriba --}}
    <img src="{{ public_path('images/banner_04.png') }}" class="banner">

    <br>
    <div class="date">Generado el: {{ date('d/m/Y') }}</div>
    <div class="block">
        <h3>BUSCADOR DE MATRÍCULA: {{ $matricula }}</h3>
    </div>

    <div class="block">
        <div class="sep"></div>
        <h3>= DATOS COMPLETOS DEL ALUMNO =</h3>
        <div class="sep"></div>
        <p><span class="label">NOMBRE COMPLETO DEL ALUMNO:</span> {{ $alumno->nombre }}</p>
        <p><span class="label">MATRICULA DEL ALUMNO:</span> {{ $alumno->matricula }}</p>
        <p><span class="label">SEXO:</span> {{ $alumno->sexo }}</p>
        <p><span class="label">CARRERA:</span> {{ $alumno->carrera }}</p>
        <p><span class="label">CORREO ELECTRÓNICO:</span> {{ $alumno->correo }}</p>
    </div>
    <br>
    <div class="block">
        <div class="sep"></div>
        <h3>= DESPLIEGUE DE TALLERES DEPORTIVO/CULTURAL =</h3>
        <div class="sep"></div>
        @foreach($talleres as $t)
            <p><span class="label">DISCIPLINA CURSADA:</span> {{ $t->disciplina }}</p>
            <p><span class="label">PROFESOR QUE LIBERA:</span> {{ $t->libera }}</p>
            <p><span class="label">PERIODO CURSADO:</span> {{ $t->periodo ?? $t->fuente_archivo }}</p>
            <div class="sep"></div>
            <br>
        @endforeach
    </div>




    {{-- Pie de página --}}
    <div class="footer">
        <img src="{{ public_path('images/footer.png') }}">
    </div>
</body>
</html>
