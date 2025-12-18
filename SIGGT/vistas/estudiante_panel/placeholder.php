<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title ?? 'Panel Estudiante'); ?> - UNAM</title>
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
        .placeholder-container {
            background: white;
            border-radius: 12px;
            padding: 40px;
            height: 100%;
            min-height: 60vh;
        }

        .page-title {
            font-size: 1.8rem;
            font-weight: 700;
            color: #333;
            margin-bottom: 10px;
            font-family: 'Outfit', sans-serif;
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
                        Administrativo</span></span>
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
            <a href="index.php?page=student_requests"
                class="nav-item <?php echo ($page_title == 'Solicitudes') ? 'active' : ''; ?>">
                <i class="ri-file-text-line"></i>
                <span>Solicitudes</span>
            </a>
            <a href="index.php?page=asesores_estudiante" class="nav-item">
                <i class="ri-user-star-line"></i>
                <span>Asesores</span>
            </a>
            <a href="index.php?page=student_kanban"
                class="nav-item <?php echo ($page_title == 'Tablero Kanban') ? 'active' : ''; ?>">
                <i class="ri-layout-masonry-line"></i>
                <span>Tablero<br>Kanban</span>
            </a>
            <a href="index.php?page=student_messages"
                class="nav-item <?php echo ($page_title == 'Mensajes') ? 'active' : ''; ?>">
                <i class="ri-message-3-line"></i>
                <span>Mensajes</span>
            </a>
        </nav>

        <!-- Main Content -->
        <main class="main-content">
            <div class="placeholder-container">
                <h1 class="page-title"><?php echo htmlspecialchars($page_title ?? 'Sección'); ?></h1>
                <p><?php echo htmlspecialchars($page_content ?? 'Contenido próximamente disponible.'); ?></p>
            </div>
        </main>
    </div>

</body>

</html>