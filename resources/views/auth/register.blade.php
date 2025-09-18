<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>DAE - Sistema Web de Procesos</title>
    <link rel="icon" type="image/x-icon" href="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTe_NfN31PwKIHTX3euxfCrs9S6OduGP1w1GQ&s">

    <style>
        /* Estilos base (se mantienen igual) */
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
        
        .register-container {
            width: 90%;
            max-width: 1000px;
            background-color: rgba(255, 255, 255, 0.9);
            border: 3px solid #003366;
            border-radius: 8px;
            padding: 30px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
            margin-bottom: 20px;
        }
        
        .register-title {
            color: #003366;
            text-align: center;
            margin-bottom: 30px;
        }
        
        /* Nuevos estilos para secciones uniformes */
        .form-section {
            border: 1px solid #003366;
            border-radius: 6px;
            padding: 20px;
            margin-bottom: 25px;
            background-color: rgba(255, 255, 255, 0.7);
        }
        
        .section-title {
            color: #003366;
            margin-top: 0;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid #003366;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #003366;
            font-weight: bold;
        }
        
        .form-control {
            width: 100%;
            padding: 10px;
            border: 1px solid #003366;
            border-radius: 4px;
            font-size: 1em;
        }
        
        .form-select {
            width: 100%;
            padding: 10px;
            border: 1px solid #003366;
            border-radius: 4px;
            font-size: 1em;
            background-color: white;
        }
        
        .btn-register {
            width: 100%;
            padding: 12px;
            background-color: #003366;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            font-size: 1em;
            margin-top: 20px;
        }
        
        .btn-register:hover {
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
        }
        
        .auth-link:hover {
            text-decoration: underline;
        }
        
        .row {
            display: flex;
            flex-wrap: wrap;
            margin-right: -10px;
            margin-left: -10px;
        }
        
        .col-md-4, .col-md-6 {
            position: relative;
            width: 100%;
            padding-right: 10px;
            padding-left: 10px;
            margin-bottom: 15px;
        }
        
        @media (min-width: 768px) {
            .col-md-4 {
                flex: 0 0 33.333333%;
                max-width: 33.333333%;
                margin-bottom: 0;
            }
            .col-md-6 {
                flex: 0 0 50%;
                max-width: 50%;
                margin-bottom: 0;
            }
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
            display: block;
            margin-top: 5px;
        }
        
        .d-grid {
            display: grid;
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
        <div class="register-container">
            <h2 class="register-title">- Formulario de Registro de un nuevo Usuario -</h2>
            
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data">
                @csrf
                
                <!-- Sección 1: Información Personal -->
                <div class="form-section">
                    <h3 class="section-title">Información Personal</h3>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="nombre">Nombre</label>
                                <input type="text" class="form-control" id="nombre" name="nombre" value="{{ old('nombre') }}" required>
                                @error('nombre')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <BR>
                        <div class="col-md-4">
                            <div class="form-group">
                             <label for="apellido_paterno">Apellido Paterno</label>
                                <input type="text" class="form-control" id="apellido_paterno" name="apellido_paterno" value="{{ old('apellido_paterno') }}" required>
                                @error('apellido_paterno')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <BR>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="apellido_materno">Apellido Materno</label>
                                <input type="text" class="form-control" id="apellido_materno" name="apellido_materno" value="{{ old('apellido_materno') }}" required>
                                @error('apellido_materno')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="genero">Género</label>
                                <select class="form-select" id="genero" name="genero">
                                    <option value="Masculino" {{ old('genero') == 'Masculino' ? 'selected' : '' }}>Masculino</option>
                                    <option value="Femenino" {{ old('genero') == 'Femenino' ? 'selected' : '' }}>Femenino</option>
                                    <option value="Otro" {{ old('genero') == 'Otro' ? 'selected' : '' }}>Otro</option>
                                </select>
                                @error('genero')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="nacionalidad">Nacionalidad</label>
                                <input type="text" class="form-control" id="nacionalidad" name="nacionalidad" value="{{ old('nacionalidad') }}">
                                @error('nacionalidad')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Sección 2: Información de Contacto -->
                <div class="form-section">
                    <h3 class="section-title">Información de Contacto</h3>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="telefono">Teléfono</label>
                                <input type="text" class="form-control" id="telefono" name="telefono" value="{{ old('telefono') }}" required>
                                @error('telefono')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="email">Correo Electrónico</label>
                                <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required>
                                @error('email')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Sección 3: Información Académica -->
                <div class="form-section">
                    <h3 class="section-title">Información Académica</h3>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="matricula">Matrícula</label>
                                <input type="text" class="form-control" id="matricula" name="matricula" value="{{ old('matricula') }}" required>
                                @error('matricula')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="rol_id">Rol</label>
                                <select class="form-select" id="rol_id" name="rol_id" required>
                                    <option value="">Selecciona tu rol</option>
                                    @foreach(App\Models\Rol::all() as $rol)
                                        <option value="{{ $rol->id }}" {{ old('rol_id') == $rol->id ? 'selected' : '' }}>{{ $rol->nombre_rol }}</option>
                                    @endforeach
                                </select>
                                @error('rol_id')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="cuatrimestre">Cuatrimestre</label>
                                <input type="text" class="form-control" id="cuatrimestre" name="cuatrimestre" value="{{ old('cuatrimestre') }}">
                                @error('cuatrimestre')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="turno">Turno</label>
                                <select class="form-select" id="turno" name="turno">
                                    <option value="Matutino" {{ old('turno') == 'Matutino' ? 'selected' : '' }}>Matutino</option>
                                    <option value="Vespertino" {{ old('turno') == 'Vespertino' ? 'selected' : '' }}>Vespertino</option>
                                </select>
                                @error('turno')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="grupo">Grupo</label>
                                <input type="text" class="form-control" id="grupo" name="grupo" value="{{ old('grupo') }}">
                                @error('grupo')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Sección 4: Credenciales de Acceso -->
                <div class="form-section">
                    <h3 class="section-title">Credenciales de Acceso</h3>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="usuario">Nombre de Usuario</label>
                                <input type="text" class="form-control" id="usuario" name="usuario" value="{{ old('usuario') }}" required>
                                @error('usuario')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="password">Contraseña</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                                @error('password')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="password_confirmation">Confirmar Contraseña</label>
                                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Sección 5: Foto de Perfil -->
                <div class="form-section">
                    <h3 class="section-title">Foto de Perfil</h3>
                    <div class="form-group">
                        <label for="foto_perfil">Seleccionar imagen</label>
                        <input type="file" class="form-control" id="foto_perfil" name="foto_perfil">
                        @error('foto_perfil')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                
                <button type="submit" class="btn-register">Registrarse</button>
            </form>
            
            <div class="auth-links">
                <a href="{{ route('login') }}" class="auth-link">¿Ya tienes cuenta? Inicia sesión aquí</a>
            </div>
        </div>
    </div>
    
    <div class="footer">
        Universidad Politécnica del Estado de Morelos - Boulevard Cuauhnáhuac #566, Col. Lomas del Texcal, Jiutepec, Morelos. CP 62550<br>
        © Sistema de Procesos Web de Dirección de Asuntos Estudiantiles 2025 - Todos los derechos reservados
    </div>
</body>
</html>