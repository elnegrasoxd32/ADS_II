<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Disponibilidad - Panel Asesor</title>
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
        .page-header-block {
            background: white;
            border-radius: 12px;
            padding: 25px 30px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
            border-left: 5px solid #009688;
            /* Teal color for Availability */
        }

        .page-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #009688;
            margin-bottom: 5px;
            font-family: 'Outfit', sans-serif;
        }

        .page-description {
            color: #666;
            font-size: 0.95rem;
        }

        .availability-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            padding: 50px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            max-width: 600px;
            margin: 0 auto;
        }

        .status-icon-circle {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background-color: #e0f2f1;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            transition: background-color 0.3s;
        }

        .status-icon-circle i {
            font-size: 2.5rem;
            color: #009688;
            transition: color 0.3s;
        }

        .status-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #333;
            margin-bottom: 10px;
        }

        .status-description {
            color: #666;
            font-size: 0.95rem;
            max-width: 400px;
            margin-bottom: 30px;
            line-height: 1.5;
        }

        /* IOS Switch Style */
        .switch-container {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .switch-label {
            font-size: 0.9rem;
            font-weight: 500;
            color: #888;
        }

        .switch-label.active {
            color: #009688;
        }

        .switch {
            position: relative;
            display: inline-block;
            width: 60px;
            height: 34px;
        }

        .switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            -webkit-transition: .4s;
            transition: .4s;
            border-radius: 34px;
        }

        .slider:before {
            position: absolute;
            content: "";
            height: 26px;
            width: 26px;
            left: 4px;
            bottom: 4px;
            background-color: white;
            -webkit-transition: .4s;
            transition: .4s;
            border-radius: 50%;
        }

        input:checked+.slider {
            background-color: #009688;
        }

        input:focus+.slider {
            box-shadow: 0 0 1px #009688;
        }

        input:checked+.slider:before {
            -webkit-transform: translateX(26px);
            -ms-transform: translateX(26px);
            transform: translateX(26px);
        }

        /* Inactive State Styles */
        .availability-card.inactive .status-icon-circle {
            background-color: #f5f5f5;
        }

        .availability-card.inactive .status-icon-circle i {
            color: #bdbdbd;
        }
    </style>
</head>

<body>

    <!-- Top Header -->
    <header class="main-header">
        <div class="header-left">
            <div class="brand-logo">
                <a href="index.php?page=advisor_dashboard" style="display: flex; align-items: center;">
                    <img src="img/logo.png" alt="UNAM Logo">
                </a>
                <span style="color: white;">UNAM <span style="font-weight: 300; margin-left: 10px; color: white;">Panel
                        de Asesor</span></span>
            </div>
        </div>
        <div class="header-right">
            <div class="user-nav">
                <i class="ri-notification-3-line" style="cursor: pointer;"></i>
                <span
                    class="user-info"><?php echo htmlspecialchars($_SESSION['full_name'] ?? 'Asesor Docente'); ?></span>
                <i class="ri-user-star-line"></i>
                <a href="index.php?page=logout" title="Cerrar Sesión" style="color: white; text-decoration: none;"><i
                        class="ri-logout-box-r-line"></i></a>
            </div>
        </div>
    </header>

    <div class="app-body">
        <!-- Sidebar Navigation -->
        <nav class="sidebar">
            <a href="index.php?page=advisor_availability" class="nav-item active">
                <i class="ri-calendar-check-line"></i>
                <span>Disponibilidad</span>
            </a>
            <a href="#" class="nav-item">
                <i class="ri-file-list-3-line"></i>
                <span>Solicitudes /<br>Cartas</span>
            </a>
            <a href="#" class="nav-item">
                <i class="ri-dashboard-line"></i>
                <span>Tablero /<br>Avance</span>
            </a>
            <a href="#" class="nav-item">
                <i class="ri-message-3-line"></i>
                <span>Mensajes</span>
            </a>
        </nav>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Page Header -->
            <div class="page-header-block">
                <h1 class="page-title">Gestión de Disponibilidad</h1>
                <p class="page-description">Configura tu estado para recibir nuevas solicitudes de asesoría.</p>
            </div>

            <!-- Content Card -->
            <div class="availability-card <?php echo ($status === 'inactive') ? 'inactive' : ''; ?>"
                id="availabilityCard">

                <div class="status-icon-circle" id="statusIconBg">
                    <i class="<?php echo ($status === 'active') ? 'ri-user-follow-line' : 'ri-user-unfollow-line'; ?>"
                        id="statusIcon"></i>
                </div>

                <h2 class="status-title" id="statusTitle">
                    <?php echo ($status === 'active') ? 'Disponible' : 'No Disponible'; ?>
                </h2>

                <p class="status-description" id="statusDesc">
                    <?php echo ($status === 'active')
                        ? 'Actualmente estás aceptando nuevas solicitudes de asesoría. Los estudiantes pueden enviarte propuestas.'
                        : 'Tu perfil no aparece en las búsquedas nuevas de estudiantes. Las asesorías actuales no se verán afectadas.'; ?>
                </p>

                <div class="switch-container">
                    <span class="switch-label <?php echo ($status === 'inactive') ? 'active' : ''; ?>"
                        id="labelInactive">No Disponible</span>
                    <label class="switch">
                        <input type="checkbox" id="availabilityToggle" <?php echo ($status === 'active') ? 'checked' : ''; ?>>
                        <span class="slider round"></span>
                    </label>
                    <span class="switch-label <?php echo ($status === 'active') ? 'active' : ''; ?>"
                        id="labelActive">Disponible</span>
                </div>

            </div>
        </main>
    </div>

    <script>
        const toggle = document.getElementById('availabilityToggle');
        const card = document.getElementById('availabilityCard');
        const statusIcon = document.getElementById('statusIcon');
        const statusTitle = document.getElementById('statusTitle');
        const statusDesc = document.getElementById('statusDesc');
        const labelActive = document.getElementById('labelActive');
        const labelInactive = document.getElementById('labelInactive');

        toggle.addEventListener('change', function () {
            const isChecked = this.checked;
            const newStatus = isChecked ? 'active' : 'inactive';

            // UI Optimistic Update
            updateUI(newStatus);

            // API Call
            fetch('index.php?page=advisor_update_status', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ status: newStatus })
            })
                .then(response => response.json())
                .then(data => {
                    if (!data.success) {
                        // Revert if failed
                        toggle.checked = !isChecked;
                        updateUI(isChecked ? 'inactive' : 'active');
                        alert('Error al actualizar el estado: ' + (data.message || 'Error desconocido'));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    toggle.checked = !isChecked;
                    updateUI(isChecked ? 'inactive' : 'active');
                    alert('Error de conexión al actualizar el estado.');
                });
        });

        function updateUI(status) {
            if (status === 'active') {
                card.classList.remove('inactive');
                statusIcon.className = 'ri-user-follow-line';
                statusTitle.innerText = 'Disponible';
                statusDesc.innerText = 'Actualmente estás aceptando nuevas solicitudes de asesoría. Los estudiantes pueden enviarte propuestas.';
                labelActive.classList.add('active');
                labelInactive.classList.remove('active');
            } else {
                card.classList.add('inactive');
                statusIcon.className = 'ri-user-unfollow-line';
                statusTitle.innerText = 'No Disponible';
                statusDesc.innerText = 'Tu perfil no aparece en las búsquedas nuevas de estudiantes. Las asesorías actuales no se verán afectadas.';
                labelActive.classList.remove('active');
                labelInactive.classList.add('active');
            }
        }
    </script>
</body>

</html>