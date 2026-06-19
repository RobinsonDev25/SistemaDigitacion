<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Digitaliz@ - @yield('title', 'Dashboard')</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f1f5f9;
            color: #334155;
        }

        #wrapper {
            display: flex;
            width: 100%;
            align-items: stretch;
        }

        #sidebar {
            min-width: 280px;
            max-width: 280px;
            background: #0f172a;
            color: #f8fafc;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            min-height: 100vh;
            box-shadow: 4px 0 10px rgba(0, 0, 0, 0.1);
            z-index: 1000;
        }

        #sidebar .sidebar-header {
            padding: 30px 25px;
            background: rgba(255, 255, 255, 0.03);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            margin-bottom: 10px;
        }

        #sidebar .sidebar-header h3 {
            font-weight: 700;
            letter-spacing: -0.5px;
            font-size: 1.5rem;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        #sidebar ul.components {
            padding: 10px 15px;
        }

        #sidebar ul li {
            margin-bottom: 5px;
        }

        #sidebar ul li a {
            padding: 12px 20px;
            font-size: 0.95rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            color: #94a3b8;
            text-decoration: none;
            border-radius: 12px;
            transition: all 0.2s;
        }

        #sidebar ul li a i {
            width: 24px;
            font-size: 1.1rem;
            transition: transform 0.3s;
        }

        #sidebar ul li a:hover {
            color: #fff;
            background: rgba(255, 255, 255, 0.08);
        }
        
        #sidebar ul li a:hover i {
            transform: scale(1.1);
        }

        #sidebar ul li.active > a {
            color: #fff;
            background: #3b82f6;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
        }

        #sidebar ul li.active > a i {
            color: #fff;
        }

        .dropdown-toggle::after {
            margin-left: auto;
        }

        #fileSubmenu {
            background: rgba(0, 0, 0, 0.15);
            border-radius: 12px;
            margin: 5px 0 10px 0;
            padding: 5px 0;
        }

        #fileSubmenu li a {
            padding-left: 50px !important;
            font-size: 0.9rem;
        }

        #content {
            width: 100%;
            padding: 0;
            min-height: 100vh;
            transition: all 0.3s;
            background: #f8fafc;
        }

        .navbar {
            padding: 1rem 2rem;
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid #e2e8f0;
            margin-bottom: 30px;
            position: sticky;
            top: 0;
            z-index: 999;
        }

        #sidebarCollapse {
            background: #f1f5f9;
            border: none;
            color: #475569;
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
        }

        #sidebarCollapse:hover {
            background: #e2e8f0;
            color: #0f172a;
        }

        .card {
            border: 1px solid #f1f5f9;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
            border-radius: 1rem;
            overflow: hidden;
        }

        .card-header {
            background-color: #fff;
            border-bottom: 1px solid #f1f5f9;
            padding: 1.25rem 1.5rem;
        }

        .text-primary {
            color: #3b82f6 !important;
        }

        .bg-primary {
            background-color: #3b82f6 !important;
        }

        /* Sidebar Responsive */
        @media (max-width: 768px) {
            #sidebar {
                margin-left: -280px;
            }
            #sidebar.active {
                margin-left: 0;
            }
        }
    </style>
    @yield('css')
</head>

<body>

    <div id="wrapper">
        <!-- Sidebar -->
        <nav id="sidebar">
            <div class="sidebar-header">
                <h3><i class="fas fa-layer-group text-primary"></i> Digitaliz@</h3>
            </div>

            <ul class="list-unstyled components">
                <li class="{{ Request::is('dashboard') ? 'active' : '' }}">
                    <a href="{{ route('dashboard') }}"><i class="fas fa-chart-line me-2"></i> Dashboard</a>
                </li>
                <li class="{{ Request::is('files*') ? 'active' : '' }}">
                    <a href="#fileSubmenu" data-bs-toggle="collapse" aria-expanded="{{ Request::is('files*') ? 'true' : 'false' }}" class="dropdown-toggle">
                        <i class="fas fa-box-archive me-2"></i> Archivos
                    </a>
                    <ul class="collapse list-unstyled {{ Request::is('files*') ? 'show' : '' }}" id="fileSubmenu">
                        <li>
                            <a href="{{ route('files.index') }}"><i class="fas fa-list-ul me-2"></i> Ver Todos</a>
                        </li>
                        <li>
                            <a href="{{ route('files.upload') }}"><i class="fas fa-cloud-arrow-up me-2"></i> Subir Archivo</a>
                        </li>
                    </ul>
                </li>
                @can('manage_config')
                    <li class="{{ Request::is('config*') ? 'active' : '' }}">
                        <a href="{{ route('config.index') }}"><i class="fas fa-sliders-h me-2"></i> Configuración</a>
                    </li>
                @endcan
            </ul>
        </nav>

        <!-- Page Content -->
        <div id="content">
            <nav class="navbar navbar-expand-lg">
                <div class="container-fluid">
                    <button type="button" id="sidebarCollapse" class="btn">
                        <i class="fas fa-bars-staggered"></i>
                    </button>
                    <div class="ms-auto d-flex align-items-center">
                        <div class="dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <span class="text-gray-600 small me-3 fw-bold">{{ Auth::user()->name }}</span>
                                <div class="position-relative">
                                    <img class="img-profile rounded-circle border border-2 border-white shadow-sm"
                                        src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=3b82f6&color=fff&bold=true"
                                        width="38">
                                    <span class="position-absolute bottom-0 end-0 p-1 bg-success border border-light rounded-circle"></span>
                                </div>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2 p-2 rounded-3">
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item d-flex align-items-center py-2 px-3 rounded-2 text-danger">
                                            <i class="fas fa-sign-out-alt fa-sm fa-fw me-2"></i>
                                            Cerrar Sesión
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </nav>

            <div class="container-fluid p-4">
                @yield('content')
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('sidebarCollapse').addEventListener('click', function () {
            document.getElementById('sidebar').classList.toggle('active');
        });
    </script>
    @yield('js')
</body>

</html>