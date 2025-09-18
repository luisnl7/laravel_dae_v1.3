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
            background-color: #001122;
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
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .soccer-field-container {
            width: 80%;
            max-width: 2600px;
            height: 670px;
            border: 3px solid #011427;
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
            background-color: #ffffff;
            color: rgb(8, 5, 51);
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
            padding: 24px 50px;
            background-color: #021d38;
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
            background-color: #011a33;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Sistema de Procesos Web de Dirección de Asuntos Estudiantiles</h1>
    </div>
    
    <div class="main-container">
        <div class="soccer-field-container">
            <img src="https://i0.wp.com/centraldenoticias.mx/wp-content/uploads/2023/05/upemor.webp?fit=1170%2C600&ssl=1" alt="Cancha de fútbol de noche" class="soccer-field-image">
        </div>
        

        
        <div class="auth-buttons-container">
            <a href="{{ route('home') }}" class="auth-button">MENÚ INICIAL</a>
            <a href="{{ route('logout') }}" class="auth-button">CERRAR SESIÓN</a>
        </div>
    </div>
    
    <div class="footer">
        Universidad Politécnica del Estado de Morelos - Boulevard Cuauhnáhuac #566, Col. Lomas del Texcal, Jiutepec, Morelos. CP 62550<br>
        © Sistema de Procesos Web de Dirección de Asuntos Estudiantiles 2025 - Todos los derechos reservados
    </div>
</body>
</html>




