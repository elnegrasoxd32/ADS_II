<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Asesores Disponibles - SIGGT</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&family=Outfit:wght@300;400;500;700&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .asesores-container {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .page-header {
            margin-bottom: 25px;
        }

        .page-header h1 {
            font-size: 1.8rem;
            color: #1a237e;
            margin: 0 0 8px 0;
            font-weight: 600;
        }

        .page-header p {
            color: #666;
            margin: 0;
            font-size: 0.95rem;
        }

        .directory-header {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 15px 20px;
            background: #f5f7fa;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid #1a237e;
        }

        .directory-header i {
            font-size: 1.5rem;
            color: #1a237e;
        }

        .directory-header h2 {
            margin: 0;
            font-size: 1.1rem;
            color: #1a237e;
            font-weight: 600;
        }

        .search-filter-section {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
            align-items: center;
        }

        .search-box {
            flex: 1;
            position: relative;
        }

        .search-box input {
            width: 100%;
            padding: 12px 45px 12px 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 0.95rem;
            transition: all 0.3s;
        }

        .search-box input:focus {
            outline: none;
            border-color: #1a237e;
            box-shadow: 0 0 0 3px rgba(26, 35, 126, 0.1);
        }

        .search-box i {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #999;
        }

        .filter-select {
            padding: 12px 40px 12px 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 0.95rem;
            background: white;
            cursor: pointer;
            min-width: 200px;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23666' d='M6 9L1 4h10z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 15px center;
        }

        .asesores-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 8px;
            overflow: hidden;
        }

        .asesores-table thead {
            background: #f8f9fa;
        }

        .asesores-table th {
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: #333;
            font-size: 0.9rem;
            border-bottom: 2px solid #e0e0e0;
        }

        .asesores-table tbody tr {
            border-bottom: 1px solid #f0f0f0;
            transition: background 0.2s;
        }

        .asesores-table tbody tr:hover {
            background: #f8f9fa;
        }

        .asesores-table td {
            padding: 18px 15px;
            color: #555;
            font-size: 0.9rem;
        }

        .asesor-nombre {
            font-weight: 600;
            color: #1a237e;
            display: block;
            margin-bottom: 3px;
        }

        .asesor-disponible {
            font-size: 0.8rem;
            color: #666;
        }

        .especialidad-badge {
            display: inline-block;
            padding: 5px 12px;
            background: #e3f2fd;
            color: #1565c0;
            border-radius: 6px;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .tipo-badge {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 6px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
        }

        .tipo-asesor {
            background: #e8f5e9;
            color: #2e7d32;
        }

        .tipo-contratado {
            background: #fff3e0;
            color: #ef6c00;
        }

        .tipo-nombrado {
            background: #e3f2fd;
            color: #1565c0;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #999;
        }

        .empty-state i {
            font-size: 3.5rem;
            color: #ddd;
            margin-bottom: 15px;
            display: block;
        }

        .empty-state p {
            font-size: 1.1rem;
            margin: 0;
        }
    </style>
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
            <a href="index.php?page=solicitudes" class="nav-item">
                <i class="ri-file-list-3-line"></i>
                <span>Solicitudes</span>
            </a>
            <a href="index.php?page=asesores_estudiante" class="nav-item active">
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
        <main class="main-content">
            <div class="asesores-container">
                <div class="page-header">
                    <h1>Asesores Disponibles</h1>
                    <p>Encuentra asesores y consejeros para tu proyecto de tesis.</p>
                </div>

                <div class="directory-header">
                    <i class="ri-book-open-line"></i>
                    <h2>Directorio de Asesores</h2>
                </div>

                <div class="search-filter-section">
                    <div class="search-box">
                        <input type="text" id="searchInput" placeholder="Buscar por nombre o especialidad..."
                            onkeyup="filterAsesores()">
                        <i class="ri-search-line"></i>
                    </div>
                    <select class="filter-select" id="filterCarrera" onchange="filterAsesores()">
                        <option value="">Todas las carreras</option>
                        <option value="Ingeniería de Sistemas">Ingeniería de Sistemas e Informática</option>
                        <option value="Ingeniería Civil">Ingeniería Civil</option>
                        <option value="Ingeniería Ambiental">Ingeniería Ambiental</option>
                        <option value="Ingeniería de Minas">Ingeniería de Minas</option>
                    </select>
                </div>

                <table class="asesores-table" id="asesoresTable">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Carrera</th>
                            <th>Especialidad</th>
                            <th>Tipo</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($asesores)): ?>
                            <tr>
                                <td colspan="4">
                                    <div class="empty-state">
                                        <i class="ri-user-search-line"></i>
                                        <p>No hay asesores registrados en este momento.</p>
                                    </div>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($asesores as $asesor): ?>
                                <tr>
                                    <td>
                                        <span class="asesor-nombre"><?php echo htmlspecialchars($asesor['full_name']); ?></span>
                                        <span class="asesor-disponible">DISPONIBLE</span>
                                    </td>
                                    <td><?php echo htmlspecialchars($asesor['department'] ?? 'Sin departamento'); ?></td>
                                    <td>
                                        <span class="especialidad-badge">
                                            <?php echo htmlspecialchars($asesor['specialty'] ?? 'Especializado'); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php
                                        // Obtener tipo de asesor desde la base de datos
                                        $advisorType = $asesor['advisor_type'] ?? 'contratado';
                                        $tipo = strtoupper($advisorType);

                                        // Asignar clase según el tipo
                                        $tipoClass = 'tipo-contratado'; // Default
                                        if ($advisorType === 'nombrado') {
                                            $tipoClass = 'tipo-nombrado';
                                        } elseif ($advisorType === 'contratado') {
                                            $tipoClass = 'tipo-contratado';
                                        } elseif ($advisorType === 'visitante') {
                                            $tipoClass = 'tipo-asesor';
                                        }
                                        ?>
                                        <span class="tipo-badge <?php echo $tipoClass; ?>">
                                            <?php echo $tipo; ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <script>
        function filterAsesores() {
            const searchInput = document.getElementById('searchInput').value.toLowerCase();
            const filterCarrera = document.getElementById('filterCarrera').value.toLowerCase();
            const table = document.getElementById('asesoresTable');
            const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');

            for (let i = 0; i < rows.length; i++) {
                const row = rows[i];

                // Skip empty state row
                if (row.querySelector('td[colspan]')) {
                    continue;
                }

                const nombre = row.cells[0].textContent.toLowerCase();
                const carrera = row.cells[1].textContent.toLowerCase();
                const especialidad = row.cells[2].textContent.toLowerCase();

                const matchesSearch = nombre.includes(searchInput) || especialidad.includes(searchInput);
                const matchesFilter = filterCarrera === '' || carrera.includes(filterCarrera);

                if (matchesSearch && matchesFilter) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            }
    }
    </script>
</body>

</html>