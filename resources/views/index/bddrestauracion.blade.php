<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>DAE - Sistema Web de Procesos</title>
    <link rel="icon" type="image/x-icon" href="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTe_NfN31PwKIHTX3euxfCrs9S6OduGP1w1GQ&s">

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #09012b;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        
        .header {
            background-color: #003366;
            color: white;
            padding: 15px 0;
            text-align: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }
        
        .header h1 {
            margin: 0;
            font-size: 1.5em;
        }
        
        .main-container {
            flex: 1;
            display: flex;
            margin-top: 20px;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .soccer-field-container {
            width: 80%;
            max-width: 2600px;
            height: 670px;
            border: 3px solid #09012b;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
            position: relative;
            margin-bottom: 20px;
        }
        
        .soccer-field-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            background-color: #01042b;
        }
        
        .footer {
            background-color: #070606;
            color: rgb(255, 255, 255);
            text-align: center;
            padding: 15px 0;
            font-size: 0.8em;
        }
        
        .auth-buttons-container {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 20px;
            width: 80%;
            max-width: 5600px;
        }
        
        .auth-button {
            padding: 14px 50px;
            background-color: #003366;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            font-size: 1em;
            text-decoration: none;
            text-align: center;
            min-width: 150px;
        }
        
        .auth-button:hover {
            background-color: #004080;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>Sistema de Procesos Web de Dirección de Asuntos Estudiantiles</h1>
    </div>
    
    <div class="main-container">
        <div class="soccer-field-container">
            <img src="https://www.diariodemorelos.com/noticias/sites/default/files/field/image/upemor%20260817.jpg" alt="Cancha de fútbol de noche" class="soccer-field-image">
        </div>
        
    <div class="auth-buttons-container">
        <form method="POST" action="{{ route('restore.database') }}" enctype="multipart/form-data">
            @csrf
            <input type="file" name="sql_file" accept=".sql" required style="padding: 10px; width: 40%;">
            <button type="submit" class="auth-button">RESTAURAR BDD</button>
        </form>
        <a href="{{ route('backup.page') }}" class="auth-button">IR A RESPALDAR BDD</a>
        <a href="{{ route('home') }}" class="auth-button">VOLVER A MENÚ INICIAL</a>
    </div>

    <!-- Mensajes de sesión -->
    @if(session('success'))
        <div style="color: green; text-align: center; margin: 10px;">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div style="color: red; text-align: center; margin: 10px;">
            {{ session('error') }}
        </div>
    @endif

    <br>
    <br>
    <div class="footer">
        Universidad Politécnica del Estado de Morelos - Boulevard Cuauhnáhuac #566, Col. Lomas del Texcal, Jiutepec, Morelos. CP 62550<br>
        © Sistema de Procesos Web de Dirección de Asuntos Estudiantiles 2025 - Todos los derechos reservados
    </div>
</body>

</html>