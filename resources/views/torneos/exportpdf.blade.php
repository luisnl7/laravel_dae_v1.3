<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Reporte de Torneos</title>
    <style>
        @page {
            margin: 100px 25px; /*header y footer */
            size: portrait; /*vertical */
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
        <img src="{{ public_path('images/banner_05.png') }}" class="banner">
    </div>


    <!-- Content -->
    <div class="content">
        <br>
        <br>
        <div class="date">Generado el: {{ date('d/m/Y') }}</div>

    <style>
        tr {
            text-align: center;
        }
        table {
            text-align: center;
            width: 100%;
        }
        table img {
            display: block;
            margin: 0 auto;
        }
    </style>



    <table border="1" cellpadding="5" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th style="text-align: center;">Logo</th>
                <th style="text-align: center;">Nombre</th>
                <th style="text-align: center;">Deporte</th>
                <th style="text-align: center;">Categoría</th>
                <th style="text-align: center;">Status</th>
                <th style="text-align: center;">Fecha Inicio</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($torneos as $t)
                <tr>
                    <td style="text-align: center;">
                        @if($t->logo_torneo)
                            <img src="{{ public_path('storage/'.$t->logo_torneo) }}" width="50" style="display: block; margin: 0 auto;">
                        @endif
                    </td>
                    <td style="text-align: center;">{{ $t->nombre_torneo }}</td>
                    <td style="text-align: center;">{{ $t->deporte_torneo }}</td>
                    <td style="text-align: center;">{{ $t->categoria_torneo }}</td>
                    <td style="text-align: center;">{{ $t->status_torneo }}</td>
                    <td style="text-align: center;">{{ $t->fecha_inicio }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>



    <!-- Footer -->
    <div class="footer">
        <img src="{{ public_path('images/footer.png') }}" class="footer-img">
    </div>
</body>
</html>