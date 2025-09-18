<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>DAE - Sistema Web de Procesos</title>
    <link rel="icon" type="image/x-icon" href="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTe_NfN31PwKIHTX3euxfCrs9S6OduGP1w1GQ&s">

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
            background-color: #3a3232;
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
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.3);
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
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
            position: sticky;
            top: 0;
            z-index: 90;
        }

        .search-container {
            display: flex;
            align-items: center;
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 5px 15px;
            transition: all var(--transition-speed);
            flex-grow: 1;
            max-width: 400px;
        }

        .search-container:hover {
            background-color: rgb(22, 14, 14);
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
            color: rgba(12, 10, 10, 0.6);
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
            box-shadow: 0 0 10px rgba(0, 116, 217, 0.5);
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
            background-color: #141313;
        }

        .welcome-card {
            background-color: rgb(33, 8, 124);
            border-radius: 8px;
            padding: 3px;
            box-shadow: 0 2px 5px rgba(26, 20, 20, 0.959);
            animation: fadeIn 1s ease-out;
            max-width: 1500px;
            margin: 5px auto;
            text-align: center;
        }

                /* Content Area */
        .content-area1 {
            flex: 1;
            padding: 20px;
            background-color: #141313;
        }

        .welcome-card1 {
            background-color: rgb(11, 3, 39);
            border-radius: 8px;
            padding: 370px;
            box-shadow: 0 2px 2px rgba(26, 20, 20, 0.959);
            animation: fadeIn 1s ease-out;
            max-width: 1500px;
            margin: 2px auto;
            text-align: center;
        }

        .content-space {
            background-color: white;
            border-radius: 8px;
            padding: 30px;
            margin-top: 20px;
            min-height: 300px;
            box-shadow: 0 2px 10px rgba(252, 252, 252, 0.555);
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
                color: white;
                border: none;
                border-radius: 50%;
                width: 40px;
                height: 40px;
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
        }

        /* Toggle button for mobile */
        .menu-toggle {
            display: none;
            position: fixed;
            top: 15px;
            left: 15px;
            z-index: 1000;
            background-color: var(--accent-blue);
            color: white;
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
            <h5>Menú Principal</h5>
        </div>
        <ul class="sidebar-menu">
            <!-- Gestionar Usuarios -->
            <li class="menu-item">
                <a href="#" class="menu-link">
                    <i class="bi bi-people-fill"></i>
                    <span>Gestionar Usuarios</span>
                    <i class="bi bi-chevron-down dropdown-icon"></i>
                </a>
                <ul class="submenu">
                    <li><a href="#"><i class="bi bi-shield-lock"></i> Gestionar Administradores</a></li>
                    <li><a href="#"><i class="bi bi-person-badge"></i> Gestionar Coordinadores</a></li>
                    <li><a href="#"><i class="bi bi-mortarboard"></i> Gestionar Estudiantes</a></li>
                </ul>
            </li>
            
            <!-- Historial Deportivo/Cultural -->
            <li class="menu-item">
                <a href="#" class="menu-link">
                    <i class="bi bi-journal-text"></i>
                    <span>Historial Deportivo/Cultural</span>
                </a>
            </li>
            
            <!-- Torneos Deportivos -->
            <li class="menu-item">
                <a href="#" class="menu-link">
                    <i class="bi bi-trophy-fill"></i>
                    <span>Torneos Deportivos</span>
                    <i class="bi bi-chevron-down dropdown-icon"></i>
                </a>
                <ul class="submenu">
                    <li><a href="#"><i class="bi bi-people"></i> Gestionar Equipos</a></li>
                    <li><a href="#"><i class="bi bi-person"></i> Gestionar Jugadores</a></li>
                    <li><a href="#"><i class="bi bi-controller"></i> Gestionar Partidos</a></li>
                    <li><a href="#"><i class="bi bi-calendar-event"></i> Gestionar Jornada</a></li>
                    <li><a href="#"><i class="bi bi-collection"></i> Gestionar Grupo</a></li>
                </ul>
            </li>
            
            <!-- Exportar Reportes -->
            <li class="menu-item">
                <a href="#" class="menu-link">
                    <i class="bi bi-file-earmark-arrow-down"></i>
                    <span>Exportar Reportes</span>
                    <i class="bi bi-chevron-down dropdown-icon"></i>
                </a>
                <ul class="submenu">
                    <li><a href="#"><i class="bi bi-file-text"></i> Cédulas de Partidos</a></li>
                    <li><a href="#"><i class="bi bi-calendar-week"></i> Calendario por Equipo</a></li>
                    <li><a href="#"><i class="bi bi-list-task"></i> Jornadas Completas</a></li>
                    <li><a href="#"><i class="bi bi-table"></i> Tabla de Posiciones</a></li>
                    <li><a href="#"><i class="bi bi-bar-chart"></i> Tabla de Estadísticas</a></li>
                </ul>
            </li>
            
            <!-- Respaldar BDD -->
            <li class="menu-item">
                <a href="#" class="menu-link">
                    <i class="bi bi-database"></i>
                    <span>Respaldar Base de Datos</span>
                </a>
            </li>
            
            <!-- Restaurar BDD -->
            <li class="menu-item">
                <a href="#" class="menu-link">
                    <i class="bi bi-arrow-counterclockwise"></i>
                    <span>Restaurar Base de Datos</span>
                </a>
            </li>
        </ul>
        
        <!-- Logo en la parte inferior -->
        <div class="sidebar-footer">
            <img src="{{ asset('https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRUQgD3dVwXGhqRhUYGVeGhUCVMowLyJ0i_Xw&s') }}" alt="Upemor" class="logo">
        </div>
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
                <h4>-  -  Sistema  de  Procesos  Web  de  Dirección  de  Asuntos  Estudiantiles  -  -</h4>
                
            </div>
            
        <main class="content-area1">
            <div class="welcome-card1">
                <h4>CRUD</h4>
                
            </div>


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
                        e.preventDefault();
                        item.classList.toggle('active');
                        
                        // Close other open submenus
                        menuItems.forEach(otherItem => {
                            if (otherItem !== item && otherItem.classList.contains('active')) {
                                otherItem.classList.remove('active');
                            }
                        });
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