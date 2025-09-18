<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Reporte de Coordinadores</title>
    <style>
        @page {
            margin: 100px 25px; /* Margen para header y footer */
            size: portrait; /* Cambiado a vertical */
        }
        
        body { 
            font-family: DejaVu Sans, sans-serif; 
            font-size: 12px; 
            margin: 0; 
            padding: 0; 
        }
        
        .header {
            position: fixed;
            top: -80px;
            left: 0;
            right: 0;
            height: 80px;
            text-align: center;
        }
        
        .footer {
            position: fixed;
            bottom: -68;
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
            margin-top: 130px;    
            margin-bottom: 40px;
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
        
        .banner {
            display: block;
            width: 100%;          
            height: auto;         
            object-fit: contain;  
            margin: 0;
            padding: 0;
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
    <!-- Header -->
    <div class="header">
        <img src="{{ public_path('images/banner_02.png') }}" class="banner">
    </div>

    <!-- Content -->
        <div class="content">
            <br>
            <div class="date">Generado el: {{ date('d/m/Y') }}</div>
            
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre Completo</th>
                        <th>Email</th>
                        <th>Teléfono</th>
                        <th>Matrícula</th>
                        <th>Género</th>
                        <th>Fecha Registro</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($items as $coordinador)
                    <tr>
                        <td>{{ $coordinador->id }}</td>
                        <td>{{ $coordinador->nombre }} {{ $coordinador->apellido_paterno }} {{ $coordinador->apellido_materno }}</td>
                        <td>{{ $coordinador->email }}</td>
                        <td>{{ $coordinador->telefono }}</td>
                        <td>{{ $coordinador->matricula }}</td>
                        <td>{{ $coordinador->genero ?? 'No especificado' }}</td>
                        <td>{{ $coordinador->created_at->format('d/m/Y') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div>Total de Usuarios: {{ $items->count() }} de Tipo Coordinador</div>
        <div>= Módulo gestor de Usuarios del Sistema =</div>

            

        <!-- Footer -->
        <div class="footer">
            <img src="{{ public_path('images/footer.png') }}" class="footer-img">
        </div>
    </body>
    </html>