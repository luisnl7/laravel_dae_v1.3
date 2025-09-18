<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('DAE-SWDP', 'Sistema de Procesos Web de Dirección de Asuntos Estudiantiles')</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">

    <!-- Estilos personalizados -->
    <style>
        .sidebar {
            min-height: 100vh;
            background-color: #ebdfdf;
            border-right: 1px solid #dee2e6;
        }
        
        .content-area1 {
            padding: 20px;
            background-color: #d1caca;
        }
        
        .welcome-card1 {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        
        .menu-item {
            margin-bottom: 5px;
        }
        
        .menu-link {
            display: flex;
            align-items: center;
            padding: 10px 15px;
            color: #333;
            text-decoration: none;
            transition: background-color 0.3s;
        }
        
        .menu-link:hover {
            background-color: #e9ecef;
            color: #007bff;
        }
        
        .submenu {
            list-style: none;
            padding-left: 30px;
            margin: 0;
        }
        
        .dropdown-icon {
            margin-left: auto;
            transition: transform 0.3s;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 sidebar">
                @include('layouts.partials.sidebar')
            </div>
            
            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 content-area1">
                <!-- Mostrar mensajes de sesión -->
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show mt-3">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show mt-3">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                
                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show mt-3">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                
                <!-- Contenido principal -->
                @yield('content')
            </main>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Scripts personalizados -->
    <script>
        // Funcionalidad para el dropdown del sidebar
        document.addEventListener('DOMContentLoaded', function() {
            const dropdownItems = document.querySelectorAll('.menu-item:has(.submenu)');
            
            dropdownItems.forEach(item => {
                const link = item.querySelector('.menu-link');
                const dropdownIcon = item.querySelector('.dropdown-icon');
                const submenu = item.querySelector('.submenu');
                
                // Ocultar submenús inicialmente
                if (submenu) {
                    submenu.style.display = 'none';
                }
                
                link.addEventListener('click', function(e) {
                    if (submenu) {
                        e.preventDefault();
                        
                        // Toggle del submenu
                        if (submenu.style.display === 'none') {
                            submenu.style.display = 'block';
                            if (dropdownIcon) {
                                dropdownIcon.style.transform = 'rotate(180deg)';
                            }
                        } else {
                            submenu.style.display = 'none';
                            if (dropdownIcon) {
                                dropdownIcon.style.transform = 'rotate(0deg)';
                            }
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>