<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Escuela - UNAM</title>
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
        .welcome-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100%;
            min-height: 60vh;
            text-align: center;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            padding: 40px;
        }

        .welcome-icon {
            font-size: 6rem;
            color: #1a237e;
            /* Azul oscuro UNAM */
            margin-bottom: 20px;
        }

        .welcome-title {
            font-size: 2rem;
            font-weight: 700;
            color: #333;
            margin-bottom: 10px;
            font-family: 'Outfit', sans-serif;
        }

        .welcome-user {
            font-size: 1.5rem;
            font-weight: 400;
            color: #555;
            margin-bottom: 15px;
        }

        .welcome-subtitle {
            font-size: 1rem;
            color: #888;
            font-weight: 300;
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
                        Administrativo</span></span>
            </div>
        </div>
        <div class="header-right">
            <div class="user-nav">
                <i class="ri-notification-3-line" style="cursor: pointer;"></i>
                <span
                    class="user-info"><?php echo htmlspecialchars($_SESSION['full_name'] ?? 'Escuela Profesional'); ?></span>
                <i class="ri-building-4-line"></i>
                <a href="index.php?page=logout" title="Cerrar Sesión" style="color: white; text-decoration: none;"><i
                        class="ri-logout-box-r-line"></i></a>
            </div>
        </div>
    </header>

    <div class="app-body">
        <!-- Sidebar Navigation -->
        <nav class="sidebar">
            <a href="index.php?page=school_requests" class="nav-item">
                <i class="ri-file-download-line"></i>
                <span>Solicitudes<br>Recibidas</span>
            </a>
            <!-- Espacio para futuras opciones si se requieren -->
        </nav>

        <!-- Main Content -->
        <main class="main-content">
            <div class="welcome-container">
                <div class="welcome-icon">
                    <i class="ri-building-line"></i>
                </div>
                <h1 class="welcome-title">Bienvenido al Panel de Escuela</h1>
                <div class="welcome-user">
                    <?php echo htmlspecialchars($_SESSION['full_name'] ?? 'Ingeniería De Sistemas E Informática'); ?>
                </div>
                <p class="welcome-subtitle">Selecciona una opción del menú para comenzar.</p>
            </div>
        </main>
    </div>

</body>

</html>