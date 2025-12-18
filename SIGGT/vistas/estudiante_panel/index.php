<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Solicitudes - UNAM</title>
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
        .page-title {
            font-size: 1.8rem;
            font-weight: 700;
            color: #333;
            margin-bottom: 5px;
            font-family: 'Outfit', sans-serif;
        }

        .page-subtitle {
            color: #666;
            margin-bottom: 30px;
            font-size: 0.95rem;
        }

        /* Section Styles */
        .request-section {
            background: white;
            border-radius: 12px;
            margin-bottom: 30px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            border: 1px solid #e0e0e0;
        }

        .section-header {
            padding: 12px 20px;
            color: white;
            font-weight: 600;
            font-family: 'Outfit', sans-serif;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .header-blue {
            background-color: #1a237e;
        }

        .header-orange {
            background-color: #ff9800;
        }

        .section-body {
            padding: 25px;
        }

        /* Card Styles */
        .request-card {
            background: white;
            border: 1px solid #eee;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.02);
            position: relative;
            transition: transform 0.2s, box-shadow 0.2s;
            max-width: 600px;
            /* Adjust according to layout preference */
        }

        .request-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.05);
        }

        .card-header-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 10px;
        }

        .card-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: #333;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .card-description {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 20px;
            line-height: 1.5;
        }

        /* Badges */
        .badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .badge-success {
            background-color: #4caf50;
            color: white;
        }

        .badge-warning {
            background-color: #ff9800;
            color: white;
        }

        /* Buttons */
        .btn-action-primary {
            display: block;
            width: 100%;
            padding: 10px;
            border: none;
            border-radius: 25px;
            /* Rounded pill shape */
            font-weight: 600;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
            transition: background 0.2s;
            font-size: 0.9rem;
        }

        .btn-blue {
            background-color: #1a237e;
            color: white;
        }

        .btn-blue:hover {
            background-color: #121858;
        }

        .btn-orange {
            background-color: #ff9800;
            color: white;
        }

        .btn-orange:hover {
            background-color: #f57c00;
        }
    </style>
</head>

<body>

    <!-- Top Header -->
    <header class="main-header">
        <div class="header-left">
            <div class="brand-logo">
                <a href="index.php?page=student_dashboard" style="display: flex; align-items: center;">
                    <img src="img/logo.png" alt="UNAM Logo">
                </a>
                <span style="color: white;">UNAM <span style="font-weight: 300; margin-left: 10px; color: white;">Panel
                        Estudiante</span></span>
            </div>
        </div>
        <div class="header-right">
            <div class="user-nav">
                <i class="ri-notification-3-line" style="cursor: pointer;"></i>
                <span class="user-info"><?php echo htmlspecialchars($_SESSION['full_name'] ?? 'Estudiante'); ?></span>
                <i class="ri-user-smile-line"></i>
                <a href="index.php?page=logout" title="Cerrar Sesión" style="color: white; text-decoration: none;"><i
                        class="ri-logout-box-r-line"></i></a>
            </div>
        </div>
    </header>

    <div class="app-body">
        <!-- Sidebar Navigation -->
        <nav class="sidebar">
            <a href="index.php?page=student_dashboard" class="nav-item active">
                <i class="ri-file-text-line"></i>
                <span>Solicitudes</span>
            </a>
            <a href="index.php?page=asesores_estudiante" class="nav-item">
                <i class="ri-user-star-line"></i>
                <span>Asesores</span>
            </a>
            <a href="index.php?page=student_kanban" class="nav-item">
                <i class="ri-layout-masonry-line"></i>
                <span>Tablero<br>Kanban</span>
            </a>
            <a href="index.php?page=student_messages" class="nav-item">
                <i class="ri-message-3-line"></i>
                <span>Mensajes</span>
            </a>
        </nav>

        <!-- Main Content -->
        <main class="main-content">

            <h1 class="page-title">Mis Solicitudes</h1>
            <p class="page-subtitle">Gestiona y realiza seguimiento de tus trámites académicos.</p>

            <!-- Trámites de Bachiller -->
            <div class="request-section" style="border-top: 5px solid #1a237e;">
                <div class="section-header header-blue">
                    <i class="ri-graduation-cap-line"></i> Trámites de Bachiller
                </div>
                <div class="section-body">
                    <div class="request-card">
                        <div class="card-header-row">
                            <div class="card-title">
                                <i class="ri-file-list-3-line" style="color: #1a237e;"></i> Solicitud de Inicio de
                                Trámite
                            </div>
                            <span class="badge badge-success"><i class="ri-checkbox-circle-line"></i> Disponible</span>
                        </div>
                        <p class="card-description">
                            Solicitud formal para iniciar el proceso de obtención del grado de Bachiller.
                        </p>
                        <!-- Updated link to open the correct modal/page -->
                        <a href="index.php?page=tramites_bachiller" class="btn-action-primary btn-blue">
                            <i class="ri-play-fill"></i> Iniciar
                        </a>
                    </div>
                </div>
            </div>

            <!-- Trámites de Titulación -->
            <div class="request-section" style="border-top: 5px solid #ff9800;">
                <div class="section-header header-orange">
                    <i class="ri-honor-of-kings-line"></i> Trámites de Titulación
                </div>
                <div class="section-body">
                    <div class="request-card">
                        <div class="card-header-row">
                            <div class="card-title">
                                <i class="ri-user-search-line" style="color: #ff9800;"></i> Propuesta / Designación de
                                Asesor
                            </div>
                            <span class="badge badge-warning"><i class="ri-alert-line"></i> Requiere aprobación</span>
                        </div>
                        <p class="card-description">
                            Solicita la designación de un asesor o propón uno para tu proyecto de tesis.
                        </p>
                        <a href="#" class="btn-action-primary btn-orange">
                            <i class="ri-user-add-line"></i> Solicitar
                        </a>
                    </div>
                </div>
            </div>

        </main>
    </div>

</body>

</html>