<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Reporte de Estudiantes</title>
    <style>
        @page {
            margin: 100px 25px; /* header y footer */
            size: portrait; /* Vertical */
        }
        
        body { 
            font-family: DejaVu Sans, sans-serif; 
            font-size: 12px; 
            margin: 0; 
            padding: 0; 
        }
        
        .footer {
            position: fixed;
            bottom: -68px;
            left: 0;
            width: 100%;
            margin: 0;
            padding: 0;
        }

        .footer-img {
            width: 100%;
            max-height: 90px;
            object-fit: contain;
            margin-top: 115px;
        }

        .content {
            margin-top: -77px;    
            margin-bottom: 40px;
        }
        
        /* Hide banner on pages after the first */
        .banner {
            display: block;
            width: 100%;          
            height: auto;         
            object-fit: contain;  
            margin: 0;
            padding: 0;
        }
        @page :first {
            @top-center {
                content: normal; /* No header on first page */
            }
        }
        @page :not(:first) {
            @top-center {
                content: normal; /* No header on other pages */
            }
            .banner {
                display: none; /* Hide banner on all pages except first */
            }
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
            font-size: 11px;
        }
        
        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        
        .title {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .date {
            font-size: 10px;
            color: #666;
        }
    </style>
</head>
<body>

    <!-- Content -->
    <div class="content">
        
        <img src="{{ public_path('images/banner_03.png') }}" class="banner">
        <br>
        <br>
        <div class="date">Generado el: {{ date('d/m/Y') }}</div>
        
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre Completo</th>
                    <th>Email</th>
                    <th>Matrícula</th>
                    <th>Cuatrimestre</th>
                    <th>Turno</th>
                    <th>Grupo</th>
                    <th>Teléfono</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $estudiante)
                <tr>
                    <td>{{ $estudiante->id }}</td>
                    <td>{{ $estudiante->nombre }} {{ $estudiante->apellido_paterno }} {{ $estudiante->apellido_materno }}</td>
                    <td>{{ $estudiante->email }}</td>
                    <td>{{ $estudiante->matricula }}</td>
                    <td>{{ $estudiante->cuatrimestre }}</td>
                    <td>{{ $estudiante->turno }}</td>
                    <td>{{ $estudiante->grupo }}</td>
                    <td>{{ $estudiante->telefono }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div>Total de Usuarios: {{ $items->count() }} de Tipo Estudiantes</div>
    <div>= Módulo gestor de Usuarios del Sistema =</div>


    <div class="footer">
        <img src="{{ public_path('images/footer.png') }}" class="footer-img">
    </div>
</body>
</html>