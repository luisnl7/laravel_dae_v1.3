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
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .header-content {
            display: flex;
            align-items: center;
            max-width: 1200px;
            width: 100%;
            padding: 0 20px;
        }
        
        .logo {
            height: 60px;
            margin-right: 20px;
        }
        
        .header h1 {
            margin: 0;
            font-size: 1.5em;
            flex-grow: 1;
            text-align: center;
        }
        
        .main-container {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .login-container {
            width: 80%;
            max-width: 500px;
            background-color: rgba(255, 255, 255, 0.9);
            border: 3px solid #003366;
            border-radius: 8px;
            padding: 30px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
            margin-bottom: 20px;
        }
        
        .login-title {
            color: #003366;
            text-align: center;
            margin-bottom: 25px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #003366;
            font-weight: bold;
        }
        
        .form-control, .form-select {
            width: 100%;
            padding: 6px;
            border: 1px solid #003366;
            border-radius: 4px;
            font-size: 1em;
        }
        
        .btn-login {
            width: 100%;
            padding: 12px;
            background-color: #003366;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            font-size: 1em;
            margin-top: 10px;
        }
        
        .btn-login:hover {
            background-color: #004080;
        }
        
        .footer {
            background-color: #ffffff;
            color: rgb(8, 5, 51);
            text-align: center;
            padding: 15px 0;
            font-size: 0.8em;
        }
        
        .auth-links {
            text-align: center;
            margin-top: 20px;
        }
        
        .auth-link {
            color: #003366;
            text-decoration: none;
            font-weight: bold;
            display: block;
            margin-bottom: 10px;
        }
        
        .auth-link:hover {
            text-decoration: underline;
        }
        
        .alert-danger {
            color: #721c24;
            background-color: #f8d7da;
            border-color: #f5c6cb;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        
        .text-danger {
            color: #dc3545;
            font-size: 0.875em;
        }
        
        .remember-me {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }
        
        .remember-me input {
            margin-right: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-content">
            <h1>Sistema de Procesos Web de Dirección de Asuntos Estudiantiles</h1>
        </div>
    </div>
    
    <div class="main-container">
        <div class="login-container">
            <h2 class="login-title">- INICIAR  SESIÓN -</h2>
                    <BR>
                        <BR>    

            
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                
                <div class="form-group">
                    <label for="email">Correo Electrónico</label>
                    <input id="email" type="text" class="form-control" name="email" value="{{ old('email') }}" required autofocus>
                    @error('email')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label for="password">Contraseña</label>
                    <input id="password" type="password" class="form-control" name="password" required>
                    @error('password')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <BR>

                <div class="form-group">
                    <label for="rol_id">Tipo de Usuario</label>
                    <select class="form-select @error('rol_id') is-invalid @enderror" id="rol_id" name="rol_id" required>
                        <option value="">Selecciona tu rol de Usuario</option>
                        @foreach(App\Models\Rol::all() as $rol)
                            <option value="{{ $rol->id }}" {{ old('rol_id') == $rol->id ? 'selected' : '' }}>
                                {{ $rol->nombre_rol }}
                            </option>
                        @endforeach
                    </select>
                    @error('rol_id')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                
                <BR>

                <!-- Campo Recordarme -->
                <div class="remember-me">
                    <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                    <label for="remember">Mantener la sesión abierta</label>
                </div>
                
                <button type="submit" class="btn-login">- INGRESAR -</button>
            </form>
            <BR>
            <div class="auth-links">
                <a href="{{ route('register') }}" class="auth-link">¿Sin cuenta? ¡Regístrate aquí!</a>
                <a href="{{ route('password.request') }}" class="auth-link">¿No recuerdas tu contraseña?</a>
            </div>
        </div>
    </div>
    
    <div class="footer">
        Universidad Politécnica del Estado de Morelos - Boulevard Cuauhnáhuac #566, Col. Lomas del Texcal, Jiutepec, Morelos. CP 62550<br>
        © Sistema de Procesos Web de Dirección de Asuntos Estudiantiles 2025 - Todos los derechos reservados
    </div>
</body>
</html>