<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Reporte de Jugadores</title>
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
            margin-top: -67px; 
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
    <!-- Header -->
    <div class="header">
        <img src="{{ public_path('images/banner_07.png') }}" class="banner">
    </div>

    <!-- Content -->
    <div class="content">
        <br>
        <br>
        <br>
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


    <h2>= Equipo: {{ $equipo->nombre_equipo }}</h2>
    <table border="1" cellpadding="5" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th style="text-align: center;">Nombre Completo</th>
                <th style="text-align: center;">Posición</th>
                <th style="text-align: center;">Género</th>
                <th style="text-align: center;">Carrera</th>
                <th style="text-align: center;">Teléfono</th>
                <th style="text-align: center;">Email</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($jugadores as $j)
                <tr>
                    <td style="text-align: center;">{{ $j->nombre_jugador }} {{ $j->apellido_paterno }} {{ $j->apellido_materno }}</td>
                    <td style="text-align: center;">{{ $j->posicion_jugador }}</td>
                    <td style="text-align: center;">{{ $j->genero }}</td>
                    <td style="text-align: center;">{{ $j->carrera }}</td>
                    <td style="text-align: center;">{{ $j->telefono }}</td>
                    <td style="text-align: center;">{{ $j->email }}</td>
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