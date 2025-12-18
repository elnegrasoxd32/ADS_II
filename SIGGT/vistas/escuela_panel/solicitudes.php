<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bandeja de Solicitudes - Panel Escuela</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&family=Outfit:wght@300;400;500;700&display=swap"
        rel="stylesheet">
    <!-- Remix Icons -->
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
    <!-- Main Styles -->
    <link rel="stylesheet" href="css/style.css">

    <style>
        .page-header-card {
            background-color: #f8f9fa;
            /* Light gray background for header area like in image */
            padding: 20px 0;
            margin-bottom: 20px;
        }

        .page-title {
            font-size: 1.8rem;
            font-weight: 700;
            color: #333;
            margin-bottom: 5px;
            font-family: 'Outfit', sans-serif;
        }

        .page-subtitle {
            font-size: 1rem;
            color: #777;
            font-weight: 400;
        }

        /* Section Styles */
        .tramite-section {
            background: white;
            border-radius: 12px;
            margin-bottom: 30px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        /* Bachiller Section (Blue) */
        .section-bachiller {
            border: 1px solid #1a237e;
        }

        .header-bachiller {
            background-color: #1a237e;
            color: white;
            padding: 10px 20px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1rem;
        }

        /* Titulacion Section (Orange) */
        .section-titulacion {
            border: 1px solid #ff9800;
        }

        .header-titulacion {
            background-color: #ff9800;
            color: white;
            padding: 10px 20px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1rem;
        }

        .section-body {
            padding: 30px;
        }

        /* Card Styles */
        .tramite-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            /* More distinct shadow */
            padding: 25px;
            max-width: 500px;
            position: relative;
        }

        .card-header-row {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 12px;
            flex-wrap: wrap;
        }

        .card-icon-blue {
            color: #1a237e;
            font-size: 1.2rem;
        }

        .card-icon-orange {
            color: #ff9800;
            font-size: 1.2rem;
        }

        .card-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: #1a237e;
            /* Blue title default */
            font-family: 'Outfit', sans-serif;
            margin: 0;
        }

        .title-orange {
            color: #e65100;
        }

        .badge-status {
            font-size: 0.75rem;
            padding: 4px 10px;
            border-radius: 12px;
            font-weight: 600;
            color: white;
            display: inline-block;
        }

        .badge-green {
            background-color: #4caf50;
        }

        .badge-orange {
            background-color: #ff9800;
        }

        .card-description {
            font-size: 0.9rem;
            color: #666;
            margin-bottom: 20px;
            line-height: 1.5;
        }

        .btn-action {
            display: block;
            width: 100%;
            padding: 10px;
            border-radius: 20px;
            /* Fully rounded pill button */
            text-align: center;
            font-weight: 600;
            text-decoration: none;
            transition: opacity 0.2s;
            border: none;
            cursor: pointer;
            font-size: 0.9rem;
        }

        .btn-blue {
            background-color: #1a237e;
            color: white;
        }

        .btn-orange {
            background-color: #ff9800;
            color: white;
        }

        .btn-action:hover {
            opacity: 0.9;
        }

        .btn-icon {
            margin-right: 5px;
            vertical-align: middle;
        }
    </style>
</head>

<body>

    <!-- Top Header -->
    <header class="main-header">
        <div class="header-left">
            <div class="brand-logo">
                <a href="index.php?page=school_dashboard" style="display: flex; align-items: center;">
                    <img src="img/logo.png" alt="UNAM Logo">
                </a>
                <span style="color: white;">UNAM <span style="font-weight: 300; margin-left: 10px; color: white;">Panel
                        de Escuela</span></span>
            </div>
        </div>
        <div class="header-right">
            <div class="user-nav">
                <i class="ri-notification-3-line" style="cursor: pointer;"></i>
                <span
                    class="user-info"><?php echo htmlspecialchars($_SESSION['full_name'] ?? 'Ingeniería De Sistemas E Informática'); ?></span>
                <i class="ri-building-4-line"></i>
                <a href="index.php?page=logout" title="Cerrar Sesión" style="color: white; text-decoration: none;"><i
                        class="ri-logout-box-r-line"></i></a>
            </div>
        </div>
    </header>

    <div class="app-body">
        <!-- Sidebar Navigation -->
        <nav class="sidebar">
            <a href="index.php?page=school_requests" class="nav-item active">
                <i class="ri-file-download-line"></i>
                <span>Solicitudes<br>Recibidas</span>
            </a>
        </nav>

        <!-- Main Content -->
        <main class="main-content">

            <div class="page-header-card">
                <h1 class="page-title">Bandeja de Solicitudes</h1>
                <p class="page-subtitle">Gestiona y realiza seguimiento de los trámites recibidos.</p>
            </div>

            <!-- Sección Bachiller (Azul) -->
            <div class="tramite-section section-bachiller">
                <div class="header-bachiller">
                    <i class="ri-graduation-cap-line"></i>
                    <span>Trámites de Bachiller</span>
                </div>
                <div class="section-body">
                    <div class="tramite-card">
                        <div class="card-header-row">
                            <i class="ri-file-text-line card-icon-blue"></i>
                            <h3 class="card-title">Solicitud de Inicio de Trámite</h3>
                        </div>
                        <p class="card-description">
                            Solicitud formal para iniciar el proceso de obtención del grado de Bachiller.
                        </p>
                        <a href="index.php?page=school_requests_list&type=inicio_tramite_bachiller"
                            class="btn-action btn-blue">
                            <i class="ri-eye-line btn-icon"></i> Ver Solicitantes
                        </a>
                    </div>
                </div>
            </div>

            <!-- Sección Titulación (Naranja) -->
            <div class="tramite-section section-titulacion">
                <div class="header-titulacion">
                    <i class="ri-medal-line"></i>
                    <span>Trámites de Titulación</span>
                </div>
                <div class="section-body">
                    <div class="tramite-card">
                        <div class="card-header-row">
                            <i class="ri-user-search-line card-icon-orange"></i>
                            <h3 class="card-title title-orange">Propuesta / Designación de Asesor</h3>
                        </div>
                        <p class="card-description">
                            Solicita la designación de un asesor o propón uno para tu proyecto de tesis.
                        </p>
                        <a href="index.php?page=school_requests_list&type=designacion_asesor"
                            class="btn-action btn-orange">
                            <i class="ri-eye-line btn-icon"></i> Ver Solicitantes
                        </a>
                    </div>
                </div>
            </div>

        </main>
    </div>

</body>

</html>