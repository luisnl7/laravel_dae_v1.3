<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte de Grupos - {{ $torneo->nombre_torneo }}</title>
    <style>
        @page {
            margin: 100px 25px; /* header y footer */
            size: portrait; /* vertical */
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

        .logo { max-width: 150px; }
        .table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .table th, .table td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        .table th { background-color: #f2f2f2; }
        .text-center { text-align: center; }
        .page-break { page-break-after: always; }
        .bg-success { background-color: #d4edda; }
        .bg-warning { background-color: #fff3cd; }
        .bg-danger { background-color: #f8d7da; }
    </style>
</head>
<body>
    <div class="content">
        <div class="header">
            <img src="{{ public_path('images/banner_11.png') }}" class="banner">
        </div>
        <br>
        <br>
        <div class="date">Generado el: {{ date('d/m/Y') }}</div>

        <h1>Torneo: {{ $torneo->nombre_torneo }}</h1>
        <p>Deporte: {{ $torneo->deporte_torneo }} 

    @foreach($grupos as $grupo)
    <h3>{{ $grupo->nombre_grupo }}</h3>
    <table class="table">
        <thead>
            <tr>
                <th>Pos</th>
                <th>Equipo</th>
                <th class="text-center">PJ</th>
                <th class="text-center">PG</th>
                <th class="text-center">PE</th>
                <th class="text-center">PP</th>
                <th class="text-center">GF</th>
                <th class="text-center">GC</th>
                <th class="text-center">DG</th>
                <th class="text-center">Pts</th>
            </tr>
        </thead>
        <tbody>
            @foreach($grupo->equipos as $index => $equipo)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $equipo->nombre_equipo }}</td>
                <td class="text-center">0</td>
                <td class="text-center">0</td>
                <td class="text-center">0</td>
                <td class="text-center">0</td>
                <td class="text-center">0</td>
                <td class="text-center">0</td>
                <td class="text-center">0</td>
                <td class="text-center"><strong>0</strong></td>
            </tr>
            @endforeach
        </tbody>
    </table>

    @if(!$loop->last)
    <div class="page-break"></div>
    @endif
    @endforeach

    <!-- Footer -->
    <div class="footer">
        <img src="{{ public_path('images/footer.png') }}" class="footer-img">
    </div>
</body>
</html>