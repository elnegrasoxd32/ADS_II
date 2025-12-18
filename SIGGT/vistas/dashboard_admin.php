<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Administrativo - SIGGT</title>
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
                <span
                    class="user-info"><?php echo htmlspecialchars($_SESSION['full_name'] ?? 'Administrador Principal'); ?></span>
                <i class="ri-user-3-line"></i>
                <a href="index.php?page=logout" title="Cerrar Sesión" style="color: white; text-decoration: none;"><i
                        class="ri-logout-box-r-line"></i></a>
            </div>
        </div>
    </header>

    <div class="app-body">
        <!-- Sidebar Navigation -->
        <nav class="sidebar">
            <a href="index.php?page=escuelas" class="nav-item">
                <i class="ri-government-line"></i>
                <span>Escuelas</span>
            </a>
            <a href="index.php?page=jurados" class="nav-item">
                <i class="ri-scales-3-line"></i>
                <span>Jurados</span>
            </a>
            <a href="index.php?page=asesores" class="nav-item">
                <i class="ri-slideshow-line"></i>
                <span>Gestionar<br>Asesores</span>
            </a>
            <a href="index.php?page=estudiantes" class="nav-item">
                <i class="ri-graduation-cap-line"></i>
                <span>Estudiantes</span>
            </a>
            <!-- Admin is active via class 'active' if needed, logic can be added or hardcoded for now -->
            <a href="index.php?page=admins" class="nav-item">
                <i class="ri-shield-user-line"></i>
                <span>Admin</span>
            </a>
        </nav>

        <!-- Main Content -->
        <main class="main-content" style="align-items: center; justify-content: center;">
            <div class="welcome-card"
                style="width: 100%; height: 100%; display: flex; flex-direction: row; justify-content: center; align-items: center; gap: 40px; padding: 40px;">
                <!-- User Lock Icon Composition matching image -->
                <div class="user-lock-icon" style="position: relative; color: var(--accent-color); flex-shrink: 0;">
                    <i class="ri-user-line" style="font-size: 6rem;"></i>
                    <i class="ri-lock-fill"
                        style="position: absolute; bottom: 10px; right: -10px; font-size: 2.5rem; background: white; border-radius: 50%; padding: 2px;"></i>
                </div>

                <div class="welcome-text-container" style="text-align: left;">
                    <h1 style="color: #333; font-size: 2rem; margin-bottom: 10px; font-weight: 700;">Bienvenido al Panel
                        de Control</h1>
                    <h2 style="color: #546e7a; font-size: 1.5rem; font-weight: 500; margin-bottom: 10px;">
                        <?php echo htmlspecialchars($_SESSION['full_name'] ?? 'Administrador Principal'); ?>
                    </h2>
                    <p style="color: #78909c;">Selecciona una opción del menú para comenzar.</p>
                </div>
            </div>
        </main>
    </div>

</body>

</html>