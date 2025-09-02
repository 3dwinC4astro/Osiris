<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Osiris - Universidad Mariana</title>
    <!-- Bootstrap 5.3.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Simple Datatables 9.0.0 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@9.0.0/dist/style.min.css" rel="stylesheet">

    <!-- Estilos propios -->
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">

    <!-- Font Awesome 6.5.1 (íconos modernos) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- DataTables Bootstrap 5 y Responsive CSS -->
    <link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css" rel="stylesheet">

    <!-- jQuery 3.7.1 -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- Bootstrap 5.3.3 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- DataTables 1.13.7 JS + Bootstrap 5 Integration + Responsive -->
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>
    <!-- Agregar estos en la sección de <head> -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>



    @livewireStyles
    @livewireScripts
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    
</head>

<body class="sb-nav-fixed">
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
        <!-- Navbar Brand-->
        <a class="navbar-brand ps-3" href="dashboard">Osiris</a>
        <!-- Sidebar Toggle-->
        <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#!"><i
                class="fas fa-bars"></i></button>
        <!-- Navbar Search-->
        <form class="d-none d-md-inline-block form-inline ms-auto me-0 me-md-3 my-2 my-md-0">
        </form>
        <!-- Connection Status Icon -->
        <span class="connection-status">
            <i id="connection-icon" class="fas fa-circle"></i>
        </span>
        <!-- Navbar-->
        <ul class="navbar-nav ms-auto ms-md-0 me-3 me-lg-4 align-items-center user-info">
            <li class="nav-item d-flex align-items-center">
                <span class="user-name me-2">{{ auth()->user()->nombres }}</span>
                <i class="fas fa-user fa-fw user-icon"></i>
                
            </li>
        </ul>
    </nav>

    <div id="layoutSidenav">
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                <div class="sb-sidenav-menu">
                    <div class="nav">
                        <a class="nav-link" href="{{ url('dashboard') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                            Dashboard
                        </a>
                        <a class="nav-link" href="{{ url('aspirantes') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-user"></i></div>
                            Interesados
                        </a>
                        @if(auth()->user()->hasRole('administrador') || auth()->user()->hasRole('mercadeo'))
                            <a class="nav-link" href="{{ url('usuarios') }}">
                                <div class="sb-nav-link-icon"><i class="fas fa-users"></i></div>
                                Usuarios
                            </a>
                        @endif
                        <a class="nav-link" href="{{ url('programas') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-book-open"></i></div>
                            Programas
                        </a>
                        <a class="nav-link" href="{{ url('campañas') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-bullhorn"></i></div>
                            Campañas
                        </a>
                        <a class="nav-link" href="{{ url('informes') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-chart-bar"></i></div>
                            Informes
                        </a>
                        <a class="nav-link" href="{{ url('formulario') }}" target="_blank">
                            <div class="sb-nav-link-icon"><i class="fas fa-file-lines"></i></div>
                            Formulario
                        </a>

                    </div>
                </div>
                <div class="sb-sidenav-footer text-center">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-danger btn-sm logout-btn">
                            <i class="fas fa-sign-out-alt me-2"></i> Cerrar Sesión
                        </button>
                    </form>
                </div>
            </nav>
        </div>

        <div id="modal-sesion-expirada" style="display: none; position: fixed; top: 0; left: 0; 
            width: 100%; height: 100%; background: rgba(0,0,0,0.8); z-index: 9999; 
            align-items: center; justify-content: center; flex-direction: column; color: white;">
            <img src="{{ asset('images/session_expired.png') }}" alt="Sesión expirada" style="max-width: 300px; margin-bottom: 20px;">
            <h2>Tu sesión ha sido cerrada por inactividad</h2>
            <button onclick="location.reload()" style="margin-top: 20px; padding: 10px 20px; font-size: 16px;
                background: #3490dc; color: white; border: none; border-radius: 5px;">
                Volver a Ingresar
            </button>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"
            crossorigin="anonymous"></script>
        <script src="js/scripts.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js"
            crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js"
            crossorigin="anonymous"></script>
        <script src="js/datatables-simple-demo.js"></script>
        <script>
            let lastActivity = Date.now();
            const timeoutMinutes = 90; // tiempo en minutos
            const timeout = timeoutMinutes * 60 * 1000;

            // Escucha eventos de actividad
            ['click', 'mousemove', 'keydown', 'scroll', 'touchstart'].forEach(event => {
                window.addEventListener(event, () => {
                    lastActivity = Date.now();
                });
            });

            // Verifica inactividad cada 5 segundos
            setInterval(() => {
                const now = Date.now();
                if (now - lastActivity > timeout) {
                    mostrarModalSesionExpirada();
                }
            }, 5000);

            function mostrarModalSesionExpirada() {
                fetch("{{ route('logout') }}", {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json',
                    },
                }).then(() => {
                    document.getElementById('modal-sesion-expirada').style.display = 'flex';
                });
            }

            // New script for connection status
            function updateConnectionStatus() {
                const icon = document.getElementById('connection-icon');
                if (navigator.onLine) {
                    icon.classList.remove('offline-icon');
                    icon.classList.add('online-icon');
                } else {
                    icon.classList.remove('online-icon');
                    icon.classList.add('offline-icon');
                }
            }

            // Initial check
            updateConnectionStatus();

            // Listen for online/offline events
            window.addEventListener('online', updateConnectionStatus);
            window.addEventListener('offline', updateConnectionStatus);
        </script>
