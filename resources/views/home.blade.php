<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>DAE - Sistema Web de Procesos</title>
    <link rel="icon" type="image/x-icon" href="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTe_NfN31PwKIHTX3euxfCrs9S6OduGP1w1GQ&s">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        :root {
            --bg-dark: #0a0a0a;
            --bg-darker: #050505;
            --bg-navy: #001f3f;
            --bg-navy-light: #003366;
            --text-light: #f0f0f0;
            --text-lighter: #ffffff;
            --accent-blue: #0074d9;
            --hover-blue: #0056b3;
            --transition-speed: 0.3s;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #2e2e2e; /* Fondo gris oscuro claro, varonil */
            color: #ffffff;
            display: flex;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Sidebar Styles */
        .sidebar {
            width: 250px;
            background-color: var(--bg-dark);
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            transition: all var(--transition-speed);
            z-index: 100;
            box-shadow: 2px 0 10px rgba(2, 3, 87, 0.644);
            display: flex;
            flex-direction: column;
        }

        .sidebar-header {
            padding: 20px;
            background-color: var(--bg-navy);
            text-align: center;
            color: var(--text-lighter);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar-menu {
            list-style: none;
            flex-grow: 1;
            overflow-y: auto;
            padding: 10px 0;
        }

        .menu-item {
            position: relative;
        }

        .menu-link {
            display: flex;
            align-items: center;
            padding: 15px 20px;
            color: var(--text-light);
            text-decoration: none;
            transition: all var(--transition-speed);
            border-left: 3px solid transparent;
        }

        .menu-link:hover {
            background-color: var(--bg-navy-light);
            border-left: 3px solid var(--accent-blue);
            color: var(--text-lighter);
        }

        .menu-item.active .menu-link {
            background-color: var(--bg-navy-light);
            border-left: 3px solid var(--accent-blue);
            color: var(--text-lighter);
        }

        .menu-link i:first-child {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }

        .dropdown-icon {
            margin-left: auto;
            transition: transform var(--transition-speed);
        }

        .submenu {
            list-style: none;
            max-height: 0;
            overflow: hidden;
            transition: max-height var(--transition-speed) ease-out;
            background-color: var(--bg-darker);
        }

        .submenu li a {
            display: flex;
            align-items: center;
            padding: 12px 20px 12px 50px;
            color: var(--text-light);
            text-decoration: none;
            transition: all var(--transition-speed);
        }

        .submenu li a:hover {
            background-color: var(--bg-navy);
            color: var(--text-lighter);
        }

        .submenu li a.active {
            background-color: var(--bg-navy);
            color: var(--text-lighter);
            border-left: 3px solid var(--accent-blue);
        }

        .submenu li a i {
            margin-right: 10px;
            font-size: 0.9em;
        }

        .menu-item.active .submenu {
            max-height: 500px;
        }

        .menu-item.active .dropdown-icon {
            transform: rotate(180deg);
        }

        .sidebar-footer {
            padding: 15px;
            text-align: center;
            border-top: 1px solid rgb(255, 255, 255);
        }

        .logo {
            width: 80px;
            height: auto;
            opacity: 0.8;
            transition: opacity var(--transition-speed);
        }

        .logo:hover {
            opacity: 1;
        }

        /* Main Content Styles */
        .main-content {
            margin-left: 250px;
            flex: 1;
            transition: margin-left var(--transition-speed);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Top Navigation */
        .top-nav {
            background-color: var(--bg-navy);
            padding: 25px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(255, 255, 255, 0.87);
            position: sticky;
            top: 0;
            z-index: 99;
        }

        .search-container {
            display: flex;
            align-items: center;
            background-color: rgba(2, 5, 43, 0.89);
            border-radius: 20px;
            padding: 5px 15px;
            transition: all var(--transition-speed);
            flex-grow: 1;
            max-width: 400px;
        }

        .search-container:hover {
            background-color: rgb(0, 0, 0);
        }

        .search-container input {
            background: transparent;
            border: none;
            color: var(--text-light);
            padding: 5px;
            width: 100%;
            outline: none;
        }

        .search-container input::placeholder {
            color: rgb(255, 255, 255);
        }

        .search-container button {
            background: transparent;
            border: none;
            color: var(--text-light);
            cursor: pointer;
        }

        .user-profile {
            display: flex;
            align-items: center;
            position: relative;
            cursor: pointer;
            margin-left: auto;
        }

        .user-info {
            display: flex;
            align-items: center;
            margin-right: 15px;
            gap: 10px;
        }

        .user-name {
            font-weight: bold;
            color: var(--text-lighter);
        }

        .user-role {
            font-size: 0.9em;
            color: rgba(255, 255, 255, 0.7);
            background-color: var(--bg-navy-light);
            padding: 3px 8px;
            border-radius: 12px;
        }

        .profile-pic-container {
            position: relative;
        }

        .profile-pic {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--accent-blue);
            transition: all var(--transition-speed);
        }

        .profile-pic:hover {
            transform: scale(1.1);
            box-shadow: 0 0 10px rgba(1, 4, 7, 0.5);
        }

        .profile-menu {
            position: absolute;
            top: 60px;
            right: 0;
            background-color: var(--bg-dark);
            min-width: 200px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
            border-radius: 5px;
            overflow: hidden;
            transform-origin: top right;
            transform: scale(0);
            opacity: 0;
            transition: all var(--transition-speed);
            z-index: 100;
        }

        .profile-menu.show {
            transform: scale(1);
            opacity: 1;
        }

        .profile-menu a {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: var(--text-light);
            text-decoration: none;
            transition: all var(--transition-speed);
        }

        .profile-menu a:hover {
            background-color: var(--bg-navy-light);
            color: var(--text-lighter);
        }

        .profile-menu a i {
            margin-right: 10px;
        }

        /* Content Area */
        .content-area {
            flex: 1;
            padding: 20px;
            background-color: #2e2e2e; /* MODIFICADO: Fondo gris oscuro claro */
        }

        .welcome-card {
            background-color: #3a3a3a; /* MODIFICADO: Gris más claro */
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
            animation: fadeIn 1s ease-out;
            max-width: 1500px;
            margin: 20px auto;
            text-align: center;
            color: #ffffff; /* Letras blancas */
        }

        /* Aside Styles for CRUD */
        .crud-aside {
            background-color: #3a3a3a; /* MODIFICADO: Gris más claro */
            width: 100%;
            max-width: 1140px;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            margin: 20px auto;
            display: flex;
            flex-direction: column;
            align-items: center;
            color: #ffffff; /* Letras blancas */
        }

        .crud-content {
            width: 100%;
            max-width: 1000px;
            color: #ffffff;
        }

        /* Estilo para el encabezado del CRUD */
        .crud-content h1 {
            color: #ffffff;
        }

        /* Estilo para los botones de la barra de herramientas */
        .btn-toolbar .btn {
            background-color: #4a4a4a; /* MODIFICADO: Gris más claro */
            border-color: #5e5e5e; /* MODIFICADO: Borde gris más claro */
            color: #ffffff;
        }

        .btn-toolbar .btn:hover {
            background-color: #6b6b6b; /* MODIFICADO: Gris más claro para hover */
            border-color: #7c7c7c; /* MODIFICADO: Borde más claro para hover */
        }

        /* Estilo para la alerta */
        .alert-success {
            background-color: #3d8b40; /* MODIFICADO: Verde más claro */
            color: #ffffff;
            border-color: #2e6d31; /* MODIFICADO: Borde verde más claro */
        }

        /* Estilo para la tabla */
        .table {
            background-color: #5a5a5a; /* MODIFICADO: Gris más claro */
            color: #ffffff;
        }

        .table-dark {
            background-color: #2e2e2e; /* MODIFICADO: Gris oscuro más claro */
            color: #ffffff;
        }

        .table-striped tbody tr:nth-of-type(odd) {
            background-color: #4a4a4a; /* MODIFICADO: Gris más claro */
        }

        .table-hover tbody tr:hover {
            background-color: #6b6b6b; /* MODIFICADO: Gris más claro para hover */
        }

        /* Estilo para los botones de acción en la tabla */
        .btn-group .btn-warning {
            background-color: #1a237e; /* MODIFICADO: Azul oscuro más claro */
            border-color: #283593; /* MODIFICADO: Borde azul más claro */
            color: #ffffff;
            font-size: 1rem;
            padding: 0.4rem 0.8rem;
        }

        .btn-group .btn-danger {
            background-color: #8b1c1c; /* MODIFICADO: Rojo más claro */
            border-color: #6b1515; /* MODIFICADO: Borde rojo más claro */
            color: #ffffff;
            font-size: 1rem;
            padding: 0.4rem 0.8rem;
        }

        /* Estilo para la paginación */
        .pagination {
            --bs-pagination-bg: #000000;
            --bs-pagination-color: #ffffff;
            --bs-pagination-border-color: #4a4a4a; /* MODIFICADO: Borde gris más claro */
            --bs-pagination-hover-bg: #2e2e2e; /* MODIFICADO: Gris oscuro para hover */
            --bs-pagination-hover-color: #ffffff;
            --bs-pagination-active-bg: #3f51b5; /* MODIFICADO: Azul más claro */
            --bs-pagination-active-border-color: #303f9f; /* MODIFICADO: Borde azul */
            --bs-pagination-active-color: #ffffff;
            --bs-pagination-disabled-bg: #4a4a4a; /* MODIFICADO: Gris más claro */
            --bs-pagination-disabled-color: #888888;
        }

        .pagination .page-link {
            font-size: 0.85rem;
            padding: 0.3rem 0.6rem;
            color: #ffffff;
            font-weight: bold;
            background-color: #000000;
            border-color: #4a4a4a;
        }

        .pagination .page-item.active .page-link {
            background-color: #3f51b5;
            border-color: #303f9f;
            color: #ffffff;
            font-weight: bold;
        }

        .pagination .page-item.disabled .page-link {
            background-color: #4a4a4a;
            color: #888888;
            font-weight: bold;
        }

        .pagination .page-link:hover {
            background-color: #2e2e2e;
            color: #ffffff;
            font-weight: bold;
        }

        /* Desplazar paginación a la derecha */
        .pagination-container {
            display: flex;
            justify-content: flex-end;
            margin-right: 5px;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            
            .sidebar.show {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .menu-toggle {
                display: block;
                position: fixed;
                top: 15px;
                left: 15px;
                z-index: 1000;
                background-color: var(--accent-blue);
                color: rgb(2, 0, 0);
                border: none;
                border-radius: 50%;
                width: 45px;
                height: 49px;
                font-size: 1.2rem;
                cursor: pointer;
            }
            
            .search-container {
                width: 100%;
                margin: 0 10px;
            }
            
            .search-container input {
                width: 100%;
            }

            .user-info {
                flex-direction: column;
                align-items: flex-end;
                gap: 2px;
            }

            .crud-aside {
                width: 95%;
                padding: 15px;
            }

            .crud-content {
                max-width: 100%;
            }

            .pagination .page-link {
                font-size: 0.75rem;
                padding: 0.25rem 0.5rem;
            }

            .btn-group .btn-warning,
            .btn-group .btn-danger {
                font-size: 0.9rem;
                padding: 0.3rem 0.6rem;
            }

            .pagination-container {
                margin-right: 4px;
            }
        }

        /* Toggle button for mobile */
        .menu-toggle {
            display: none;
            position: fixed;
            top: 15px;
            left: 15px;
            z-index: 1000;
            background-color: var(--accent-blue);
            color: rgb(5, 1, 1);
            border: none;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            font-size: 1.2rem;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <!-- Sidebar Navigation -->
    <nav class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <h5> = Menú Principal = </h5>
        </div>
        <ul class="sidebar-menu">
            <!-- Gestionar Usuarios -->
            <li class="menu-item {{ request()->routeIs('admin.adminusuarios.*') || request()->routeIs('admin.admincoordi.*') || request()->routeIs('admin.adminestudi.*') ? 'active' : '' }}">
                <a href="#" class="menu-link">
                    <i class="bi bi-people-fill"></i>
                    <span> = Gestionar Usuarios</span>
                    <i class="bi bi-chevron-down dropdown-icon"></i>
                </a>
                <ul class="submenu">
                    <li><a href="{{ route('admin.adminusuarios.index') }}" class="{{ request()->routeIs('admin.adminusuarios.*') ? 'active' : '' }}"><i class="bi bi-shield-lock"></i> Gestionar Administradores</a></li>
                    <li><a href="{{ route('admin.admincoordi.index') }}" class="{{ request()->routeIs('admin.admincoordi.*') ? 'active' : '' }}"><i class="bi bi-person-badge"></i> Gestionar Coordinadores</a></li>
                    <li><a href="{{ route('admin.adminestudi.index') }}" class="{{ request()->routeIs('admin.adminestudi.*') ? 'active' : '' }}"><i class="bi bi-mortarboard"></i> Gestionar Estudiantes</a></li>
                </ul>
            </li>
            
            <!-- Historial Deportivo/Cultural -->
            <li class="menu-item {{ request()->routeIs('expedientes.*') ? 'active' : '' }}">
                <a href="#" class="menu-link">
                    <i class="bi bi-journal-text"></i>
                    <span> = Historiales Deportivo/Cultural</span>
                    <i class="bi bi-chevron-down dropdown-icon"></i>
                </a>
                <ul class="submenu">
                    <li><a href="{{ route('expedientes.buscar') }}" class="{{ request()->routeIs('expedientes.buscar') ? 'active' : '' }}"><i class="bi bi-file-text"></i> Generar Historiales</a></li>
                    <li><a href="{{ route('expedientes.upload') }}" class="{{ request()->routeIs('expedientes.upload') ? 'active' : '' }}"><i class="bi bi-bar-chart"></i> Importar Bases de Datos</a></li>
                </ul>
            </li>
            
            <!-- Torneos Deportivos -->
            <li class="menu-item {{ request()->routeIs('torneos.*') ? 'active' : '' }}">
                <a href="#" class="menu-link">
                    <i class="bi bi-trophy-fill"></i>
                    <span> = Torneos Deportivos</span>
                    <i class="bi bi-chevron-down dropdown-icon"></i>
                </a>
                <ul class="submenu">
                    <li><a href="{{ route('torneos.index') }}" class="{{ request()->routeIs('torneos.index') ? 'active' : '' }}"><i class="bi bi-list-ul"></i> Ver Mis Torneos Creados</a></li>
                    <li><a href="{{ route('torneos.create') }}" class="{{ request()->routeIs('torneos.create') ? 'active' : '' }}"><i class="bi bi-plus-circle"></i> Crear Nuevo Torneo</a></li>
                </ul>
            </li>
            
            <li class="menu-item {{ request()->routeIs('backup.page') ? 'active' : '' }}">
                <a href="{{ route('backup.page') }}" class="menu-link">
                    <i class="bi bi-database"></i>
                    <span> = Respaldar BaseDD</span>
                </a>
            </li>

            <li class="menu-item {{ request()->routeIs('restore.page') ? 'active' : '' }}">
                <a href="{{ route('restore.page') }}" class="menu-link">
                    <i class="bi bi-arrow-counterclockwise"></i>
                    <span> = Restaurar BaseDD</span>
                </a>
            </li> 
        </ul>
    </nav>

    <!-- Main Content -->
    <div class="main-content" id="mainContent">
        <!-- Top Navigation Bar -->
        <header class="top-nav">
            <button class="menu-toggle" id="menuToggle">
                <i class="bi bi-list"></i>
            </button>
            
            <div class="search-container">
                <input type="text" placeholder="Buscar...">
                <button><i class="bi bi-search"></i></button>
            </div>
            
            <div class="user-profile" id="userProfile">
                <div class="user-info">
                    <span class="user-name">{{ Auth::user()->nombre }}</span>
                    <span class="user-role">{{ Auth::user()->rol }}</span>
                </div>
                <div class="profile-pic-container">
                    <img src="{{ Auth::user()->foto_perfil ? asset('storage/' . Auth::user()->foto_perfil) : 'https://randomuser.me/api/portraits/men/32.jpg' }}" alt="Foto de perfil" class="profile-pic">
                    <div class="profile-menu" id="profileMenu">
                        <a href="#"><i class="bi bi-person-circle"></i> Info de perfil</a>
                        <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="bi bi-box-arrow-right"></i> Cerrar sesión
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                            @csrf
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <main class="content-area">
            <div class="welcome-card">
                <h4>== Sistema de Procesos Web de Dirección de Asuntos Estudiantiles ==</h4>
            </div>
            
            <!-- ASIDE CON CRUD DE ESTUDIANTES -->
            <aside class="crud-aside">
                <div class="crud-content">
                    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                        <h1 class="h2">Gestión de Estudiantes</h1>
                        <div class="btn-toolbar mb-2 mb-md-0">
                            <a href="{{ route('admin.adminestudi.create') }}" class="btn btn-sm btn-outline-primary me-2">
                                <i class="bi bi-plus-circle"></i> Nuevo Estudiante
                            </a>
                            <a href="{{ route('admin.adminestudi.exportpdf') }}" class="btn btn-sm btn-outline-danger">
                                <i class="bi bi-file-earmark-pdf"></i> Exportar PDF
                            </a>
                        </div>
                    </div>

                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Nombre</th>
                                    <th>Email</th>
                                    <th>Matrícula</th>
                                    <th>Cuatrimestre</th>
                                    <th>Turno</th>
                                    <th>Grupo</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @isset($items)
                                    @forelse($items as $estudiante)
                                        <tr>
                                            <td>{{ $estudiante->id }}</td>
                                            <td>{{ $estudiante->nombre }} {{ $estudiante->apellido_paterno }} {{ $estudiante->apellido_materno }}</td>
                                            <td>{{ $estudiante->email }}</td>
                                            <td>{{ $estudiante->matricula }}</td>
                                            <td>{{ $estudiante->cuatrimestre }}</td>
                                            <td>{{ $estudiante->turno }}</td>
                                            <td>{{ $estudiante->grupo }}</td>
                                            <td>
                                                <div class="btn-group btn-group-sm">
                                                    <a href="{{ route('admin.adminestudi.edit', $estudiante->id) }}" class="btn btn-warning" title="Editar">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                    <form action="{{ route('admin.adminestudi.destroy', $estudiante->id) }}" method="POST">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger" title="Eliminar" onclick="return confirm('¿Estás seguro de eliminar este estudiante?')">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="text-center">No hay estudiantes registrados</td>
                                        </tr>
                                    @endforelse
                                @else
                                    <tr>
                                        <td colspan="8" class="text-center">Error: No se pudieron cargar los datos</td>
                                    </tr>
                                @endisset
                            </tbody>
                        </table>

                        @isset($items)
                            @if($items->hasPages())
                                <div class="pagination-container mt-3">
                                    {{ $items->links('pagination::custom') }}
                                </div>
                            @endif
                        @endisset
                    </div>
                </div>
            </aside>
        </main>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const menuToggle = document.getElementById('menuToggle');
            const sidebar = document.getElementById('sidebar');
            
            menuToggle.addEventListener('click', function() {
                sidebar.classList.toggle('show');
            });
            
            // Toggle submenus
            const menuItems = document.querySelectorAll('.menu-item');
            
            menuItems.forEach(item => {
                const link = item.querySelector('.menu-link');
                const submenu = item.querySelector('.submenu');
                
                if (submenu) {
                    link.addEventListener('click', function(e) {
                        // Prevent default only for parent menu links
                        if (!link.getAttribute('href').startsWith('{{')) {
                            e.preventDefault();
                            item.classList.toggle('active');
                            
                            // Close other open submenus
                            menuItems.forEach(otherItem => {
                                if (otherItem !== item && otherItem.classList.contains('active')) {
                                    otherItem.classList.remove('active');
                                }
                            });
                        }
                    });
                }
            });
            
            // Toggle profile menu
            const userProfile = document.getElementById('userProfile');
            const profileMenu = document.getElementById('profileMenu');
            
            userProfile.addEventListener('click', function(e) {
                e.stopPropagation();
                profileMenu.classList.toggle('show');
            });
            
            // Close profile menu when clicking outside
            document.addEventListener('click', function() {
                profileMenu.classList.remove('show');
            });
            
            // Prevent profile menu from closing when clicking inside
            profileMenu.addEventListener('click', function(e) {
                e.stopPropagation();
            });
            
            // Responsive adjustments
            function handleResize() {
                if (window.innerWidth > 768) {
                    sidebar.classList.remove('show');
                    menuToggle.style.display = 'none';
                } else {
                    menuToggle.style.display = 'block';
                }
            }
            
            window.addEventListener('resize', handleResize);
            handleResize(); // Initialize
        });
    </script>
</body>
</html>