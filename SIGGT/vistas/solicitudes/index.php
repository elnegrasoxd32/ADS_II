<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Solicitudes - SIGGT</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&family=Outfit:wght@300;400;500;700&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .page-header-card {
            background-color: #f8f9fa;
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
            padding: 25px;
            max-width: 100%; /* Adapting to fit better */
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
            font-family: 'Outfit', sans-serif;
            margin: 0;
        }

        .title-orange {
            color: #e65100;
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
        
        .btn-disabled {
            background-color: #e0e0e0;
            color: #9e9e9e;
            cursor: not-allowed;
        }

        .btn-action:hover:not(.btn-disabled) {
            opacity: 0.9;
        }

        .btn-icon {
            margin-right: 5px;
            vertical-align: middle;
        }
        
        .warning-box {
             background: #fff3e0;
             border-left: 4px solid #ff9800;
             padding: 12px;
             margin-bottom: 16px;
             border-radius: 4px;
             padding-right: 15px;
        }
    </style>
</head>

<body>
    <!-- Top Header -->
    <header class="main-header">
        <div class="header-left">
            <div class="brand-logo">
                <a href="index.php?page=solicitudes" style="display: flex; align-items: center;">
                    <img src="img/logo.png" alt="UNAM Logo">
                </a>
                <span style="color: white;">UNAM <span style="font-weight: 300; margin-left: 10px; color: white;">Panel
                        del Estudiante</span></span>
            </div>
        </div>
        <div class="header-right">
            <div class="user-nav">
                <i class="ri-notification-3-line" style="cursor: pointer;"></i>
                <span class="user-info"><?php echo htmlspecialchars($_SESSION['full_name'] ?? 'Estudiante'); ?></span>
                <i class="ri-user-3-line"></i>
                <a href="index.php?page=logout" title="Cerrar Sesión" style="color: white; text-decoration: none;">
                    <i class="ri-logout-box-r-line"></i>
                </a>
            </div>
        </div>
    </header>

    <div class="app-body">
        <!-- Sidebar Navigation -->
        <nav class="sidebar">
            <a href="index.php?page=solicitudes" class="nav-item active">
                <i class="ri-file-list-3-line"></i>
                <span>Solicitudes</span>
            </a>
            <a href="index.php?page=asesores_estudiante" class="nav-item">
                <i class="ri-user-star-line"></i>
                <span>Asesores</span>
            </a>
            <a href="index.php?page=student_kanban" class="nav-item">
                <i class="ri-dashboard-line"></i>
                <span>Tablero<br>Kanban</span>
            </a>
            <a href="index.php?page=student_messages" class="nav-item">
                <i class="ri-message-3-line"></i>
                <span>Mensajes</span>
            </a>
        </nav>

        <!-- Main Content -->
        <main class="main-content">
            <div class="page-header-card">
                <h1 class="page-title">Mis Solicitudes</h1>
                <p class="page-subtitle">Gestiona y realiza seguimiento de tus trámites académicos.</p>
            </div>

            <!-- Sección Bachiller (Azul) -->
            <div class="tramite-section section-bachiller">
                <div class="header-bachiller">
                    <i class="ri-graduation-cap-line"></i>
                    <span>Trámites de Bachiller</span>
                </div>
                <div class="section-body">
                    <?php
                    $currentSemester = $studentData['current_semester'] ?? '';
                    $canStartBachiller = ($currentSemester === 'X');
                    $hasBachillerRequest = !empty($bachillerRequest);
                    ?>
                    
                    <div class="tramite-card">
                        <div class="card-header-row">
                            <i class="ri-file-text-line card-icon-blue"></i>
                            <h3 class="card-title">Solicitud de Inicio de Trámite</h3>
                        </div>
                        <p class="card-description">
                            Solicitud formal para iniciar el proceso de obtención del grado de Bachiller.
                        </p>
                        
                        <?php if (!$canStartBachiller && !$hasBachillerRequest): ?>
                            <div class="warning-box">
                                <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 6px;">
                                    <i class="ri-information-line" style="color: #ff9800; font-size: 1.2rem;"></i>
                                    <strong style="color: #e65100; font-size: 0.9rem;">Requisito de Semestre</strong>
                                </div>
                                <p style="color: #5d4037; font-size: 0.85rem; margin: 0; line-height: 1.4;">
                                    Solo puedes iniciar este trámite si estás en el <strong>DÉCIMO SEMESTRE (X)</strong>.<br>
                                    Tu semestre actual: <strong><?php echo $currentSemester ?: 'No registrado'; ?></strong>
                                </p>
                            </div>
                        <?php endif; ?>

                        <div style="max-width: 250px;">
                            <?php if ($hasBachillerRequest): ?>
                                <!-- Ya tiene solicitud, mostrar botón para ver estado -->
                                <button
                                    onclick="location.href='index.php?page=ver_estado_tramite&id=<?php echo $bachillerRequest['id']; ?>'"
                                    class="btn-action btn-blue">
                                    <i class="ri-eye-line btn-icon"></i> 
                                    Ver Estado del Trámite
                                </button>
                            <?php else: ?>
                                <!-- No tiene solicitud, mostrar botón para iniciar -->
                                <button
                                    onclick="<?php echo $canStartBachiller ? "location.href='index.php?page=tramite_bachiller'" : 'return false'; ?>"
                                    class="btn-action <?php echo $canStartBachiller ? 'btn-blue' : 'btn-disabled'; ?>"
                                    <?php if (!$canStartBachiller): ?> disabled <?php endif; ?>>
                                    <i class="<?php echo $canStartBachiller ? 'ri-play-fill' : 'ri-lock-fill'; ?> btn-icon"></i> 
                                    <?php echo $canStartBachiller ? 'Iniciar Trámite' : 'No Disponible'; ?>
                                </button>
                            <?php endif; ?>
                        </div>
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
                        <div style="max-width: 250px;">
                            <?php if ($asesorRequest): ?>
                                <!-- Ya tiene solicitud, mostrar botón para ver estado -->
                                <button
                                    onclick="location.href='index.php?page=ver_estado_tramite&id=<?php echo $asesorRequest['id']; ?>'"
                                    class="btn-action btn-orange">
                                    <i class="ri-eye-line btn-icon"></i> 
                                    Ver Estado del Trámite
                                </button>
                            <?php else: ?>
                                <!-- No tiene solicitud, mostrar botón para iniciar -->
                                <a href="index.php?page=designacion_asesor"
                                    class="btn-action btn-orange">
                                    <i class="ri-play-fill btn-icon"></i> Iniciar Trámite
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

        </main>
    </div>

</body>
</html>