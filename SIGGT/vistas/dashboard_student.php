<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Estudiante - SIGGT</title>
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
    <link rel="stylesheet" href="css/notifications.css">
</head>

<body>

    <!-- Top Header -->
    <header class="main-header">
        <div class="header-left">
            <div class="brand-logo">
                <a href="index.php?page=dashboard" style="display: flex; align-items: center;">
                    <img src="img/logo.png" alt="UNAM Logo">
                </a>
                <span style="color: white;">UNAM <span style="font-weight: 300; margin-left: 10px; color: white;">Panel
                        Administrativo</span></span>
            </div>
        </div>
        <div class="header-right">
            <div class="user-nav">
                <i class="ri-notification-3-line" style="cursor: pointer;"></i>
                <span class="user-info"><?php echo htmlspecialchars($_SESSION['full_name'] ?? 'Estudiante'); ?></span>
                <i class="ri-user-3-line"></i>
                <a href="index.php?page=logout" title="Cerrar Sesión" style="color: white; text-decoration: none;"><i
                        class="ri-logout-box-r-line"></i></a>
            </div>
        </div>
    </header>

    <div class="app-body">
        <!-- Sidebar Navigation -->
        <nav class="sidebar">
            <a href="index.php?page=solicitudes" class="nav-item">
                <i class="ri-file-list-3-line"></i>
                <span>Solicitudes</span>
            </a>
            <a href="index.php?page=asesores_estudiante" class="nav-item">
                <i class="ri-user-star-line"></i>
                <span>Asesores</span>
            </a>
            <a href="index.php?page=kanban" class="nav-item">
                <i class="ri-dashboard-line"></i>
                <span>Tablero<br>Kanban</span>
            </a>
            <a href="index.php?page=mensajes" class="nav-item">
                <i class="ri-message-3-line"></i>
                <span>Mensajes</span>
            </a>
        </nav>

        <!-- Main Content -->
        <main class="main-content" style="align-items: center; justify-content: center;">
            <div class="welcome-card"
                style="width: 100%; height: 100%; display: flex; flex-direction: row; justify-content: center; align-items: center; gap: 40px; padding: 40px;">
                <!-- User Icon -->
                <div class="user-icon" style="position: relative; color: var(--accent-color); flex-shrink: 0;">
                    <i class="ri-user-smile-line" style="font-size: 6rem;"></i>
                </div>

                <div class="welcome-text-container" style="text-align: left;">
                    <h1 style="color: #333; font-size: 2rem; margin-bottom: 10px; font-weight: 700;">Bienvenido al Panel
                        de Estudiantes/Egresados</h1>
                    <h2 style="color: #546e7a; font-size: 1.5rem; font-weight: 500; margin-bottom: 10px;">
                        <?php echo htmlspecialchars($_SESSION['full_name'] ?? 'Estudiante'); ?>
                    </h2>
                    <p style="color: #78909c;">Selecciona una opción del menú para comenzar.</p>
                </div>
            </div>
        </main>
    </div>

</body>

</html>