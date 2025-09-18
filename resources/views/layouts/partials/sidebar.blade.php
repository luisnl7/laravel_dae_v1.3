<nav class="sidebar">
    <div class="sidebar-header p-3 border-bottom">
        <h5 class="mb-0">
            @if(auth()->user()->rol === 'Administrador')
                Panel de Administración
            @elseif(auth()->user()->rol === 'Coordinador')
                Panel de Coordinación
            @else
                Panel de Estudiante
            @endif
        </h5>
        <small class="text-muted">{{ auth()->user()->email }}</small>
    </div>
    
    <ul class="sidebar-menu list-unstyled mt-3">
        <!-- Dashboard -->
        <li class="menu-item">
            <a href="@if(auth()->user()->rol === 'Administrador') {{ route('admin.dashboard') }}
                   @elseif(auth()->user()->rol === 'Coordinador') {{ route('coordinator.dashboard') }}
                   @else {{ route('student.dashboard') }} @endif" 
               class="menu-link">
                <i class="bi bi-speedometer2 me-2"></i>
                <span>Dashboard</span>
            </a>
        </li>

        <!-- Menú según rol -->
        @if(auth()->user()->rol === 'Administrador')
            <!-- Menú para Administrador -->
            <li class="menu-item">
                <a href="#" class="menu-link">
                    <i class="bi bi-people-fill me-2"></i>
                    <span>Gestionar Usuarios</span>
                    <i class="bi bi-chevron-down dropdown-icon"></i>
                </a>
                <ul class="submenu">
                    <li><a href="{{ route('admin.adminusuarios.index') }}" class="d-block py-2 px-3 text-decoration-none"><i class="bi bi-shield-lock me-2"></i> Administradores</a></li>
                    <li><a href="{{ route('admin.admincoordi.index') }}" class="d-block py-2 px-3 text-decoration-none"><i class="bi bi-person-badge me-2"></i> Coordinadores</a></li>
                    <li><a href="{{ route('admin.adminestudi.index') }}" class="d-block py-2 px-3 text-decoration-none"><i class="bi bi-mortarboard me-2"></i> Estudiantes</a></li>
                </ul>
            </li>
            
            <li class="menu-item">
                <a href="{{ route('backup.page') }}" class="menu-link">
                    <i class="bi bi-database me-2"></i>
                    <span>Respaldo BD</span>
                </a>
            </li>
            
        @elseif(auth()->user()->rol === 'Coordinador')
            <!-- Menú para Coordinador -->
            <li class="menu-item">
                <a href="{{ route('coordinator.estudiantes.index') }}" class="menu-link">
                    <i class="bi bi-mortarboard me-2"></i>
                    <span>Gestionar Estudiantes</span>
                </a>
            </li>
            
        @else
            <!-- Menú para Estudiante -->
            <li class="menu-item">
                <a href="{{ route('student.profile.edit') }}" class="menu-link">
                    <i class="bi bi-person me-2"></i>
                    <span>Mi Perfil</span>
                </a>
            </li>
        @endif

        <!-- Cerrar Sesión (común a todos) -->
        <li class="menu-item">
            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                @csrf
                <a href="{{ route('logout') }}" class="menu-link" onclick="event.preventDefault(); this.closest('form').submit();">
                    <i class="bi bi-box-arrow-right me-2"></i>
                    <span>Cerrar Sesión</span>
                </a>
            </form>
        </li>
    </ul>
</nav>