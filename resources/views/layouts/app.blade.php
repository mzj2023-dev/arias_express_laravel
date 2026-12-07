<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', 'Arias Express')</title>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f1f5f9;
            color: #0b1d2d;
        }
        .app-shell {
            display: flex;
            min-height: 100vh;
        }
        .sidebar {
            width: 245px;
            background-color: #0b1d2d;
            color: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 24px 16px;
            flex-shrink: 0;
        }
        .brand-box {
            text-align: center;
            margin-bottom: 18px;
        }
        .brand-box img {
            width: 100%;
            max-width: 195px;
            max-height: 110px;
            object-fit: contain;
            height: auto;
            display: block;
            margin: 0 auto 12px;
        }
        .brand-subtitle {
            font-size: 0.85rem;
            color: #cbd5e1;
            text-align: left;
            padding: 0 8px 16px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.12);
            margin-bottom: 18px;
        }
        .nav-links {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        .nav-links a {
            display: block;
            text-decoration: none;
            color: #f8fafc;
            font-size: 0.98rem;
            font-weight: 600;
            padding: 12px 16px;
            border-radius: 10px;
            transition: background-color 0.2s ease, color 0.2s ease;
        }
        .nav-links a:hover {
            background-color: rgba(59, 171, 211, 0.18);
            color: #ffffff;
        }
        .nav-links a.active {
            background-color: #3babd3;
            color: #ffffff;
        }
        .sidebar-footer {
            border-top: 1px solid rgba(255, 255, 255, 0.12);
            padding-top: 16px;
        }
        .user-name {
            font-size: 0.98rem;
            font-weight: 700;
            color: #ffffff;
            margin: 0 0 4px;
        }
        .user-role {
            font-size: 0.85rem;
            color: #cbd5e1;
            margin: 0 0 14px;
        }
        .btn-logout {
            width: 100%;
            background-color: transparent;
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.35);
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 0.92rem;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.2s ease, border-color 0.2s ease;
        }
        .btn-logout:hover {
            background-color: rgba(255, 255, 255, 0.1);
            border-color: #3babd3;
        }
        .main-content {
            flex: 1;
            padding: 28px 32px;
            overflow-x: auto;
        }
        @media (max-width: 820px) {
            .app-shell {
                flex-direction: column;
            }
            .sidebar {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="app-shell">
        <aside class="sidebar">
            <div>
                <div class="brand-box">
                   <img src="{{ asset('images/logo.png') }}" alt="Arias Express">
                </div>

                <div class="brand-subtitle">
                    Mensajería y entregas
                </div>

                <nav class="nav-links">
                    <a href="{{ url('/') }}" class="{{ request()->is('/') ? 'active' : '' }}">
                        Inicio
                    </a>

                    <a href="{{ url('/entregas') }}" class="{{ request()->is('entregas*') ? 'active' : '' }}">
                        Entregas
                    </a>

                    @if (\App\Support\Permisos::puede('crear_asignar_rutas') || \App\Support\Permisos::puede('consultar_paquetes_ruta') || \App\Support\Permisos::es('asesor'))
                        <a href="{{ url('/rutas') }}" class="{{ request()->is('rutas*') ? 'active' : '' }}">
                            Rutas
                        </a>
                    @endif

                    @if (\App\Support\Permisos::puede('auditoria') || \App\Support\Permisos::es('coordinador'))
                        <a href="{{ url('/historial') }}" class="{{ request()->is('historial*') ? 'active' : '' }}">
                            Historial
                        </a>
                    @endif

                    @if (\App\Support\Permisos::puede('reportes_basicos') || \App\Support\Permisos::puede('reportes_completos'))
                        <a href="{{ url('/reportes') }}" class="{{ request()->is('reportes*') ? 'active' : '' }}">
                            Reportes
                        </a>
                    @endif
                    
                    @if (\App\Support\Permisos::puede('perfil_propio'))
                        <a href="{{ url('/perfil') }}" class="{{ request()->is('perfil*') ? 'active' : '' }}">
                            Perfil
                        </a>
                    @endif

                    @if (\App\Support\Permisos::puede('gestionar_usuarios'))
                        <a href="{{ url('/usuarios') }}" class="{{ request()->is('usuarios*') ? 'active' : '' }}">
                            Usuarios
                        </a>
                    @endif

                </nav>
            </div>

            <div class="sidebar-footer">
                <p class="user-name">{{ session('usuario_nombre', 'Usuario') }}</p>
                <p class="user-role">Rol: {{ session('usuario_rol', 'invitado') }}</p>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn-logout">Cerrar sesión</button>
                </form>
            </div>
        </aside>

        <main class="main-content">
            @yield('contenido')
        </main>
    </div>
</body>
</html>