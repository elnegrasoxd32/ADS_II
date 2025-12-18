<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($titulo_pagina); ?> - Panel Escuela</title>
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
            background: white;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .page-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #333;
            font-family: 'Outfit', sans-serif;
        }

        .btn-back {
            text-decoration: none;
            color: #555;
            display: flex;
            align-items: center;
            gap: 5px;
            font-weight: 500;
            transition: color 0.2s;
        }

        .btn-back:hover {
            color: #1a237e;
        }

        /* Table Styles */
        .table-container {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .table-responsive {
            overflow-x: auto;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.95rem;
        }

        .table th,
        .table td {
            text-align: left;
            padding: 15px 20px;
            border-bottom: 1px solid #eee;
        }

        .table th {
            color: #777;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 0.5px;
        }

        .table tr:last-child td {
            border-bottom: none;
        }

        .student-name {
            font-weight: 500;
            color: #333;
        }

        .student-code {
            color: #777;
            font-size: 0.85rem;
        }

        .badge-status {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            display: inline-block;
        }

        .badge-pending {
            background-color: #fff3cd;
            color: #856404;
        }

        .badge-approved {
            background-color: #d4edda;
            color: #155724;
        }

        .btn-action-small {
            background: #f0f2f5;
            color: #333;
            width: 32px;
            height: 32px;
            border-radius: 6px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: all 0.2s;
        }

        .btn-action-small:hover {
            background: #1a237e;
            color: white;
        }

        .empty-state {
            text-align: center;
            padding: 40px;
            color: #777;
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
                <span class="user-info"><?php echo htmlspecialchars($_SESSION['full_name'] ?? 'Escuela'); ?></span>
                <i class="ri-building-4-line"></i>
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
                <h1 class="page-title"><?php echo htmlspecialchars($titulo_pagina); ?></h1>
                <a href="index.php?page=school_requests" class="btn-back">
                    <i class="ri-arrow-left-line"></i> Volver a Bandeja
                </a>
            </div>

            <div class="table-container">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Estudiante</th>
                                <th>Fecha de Solicitud</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($solicitudes)): ?>
                                <tr>
                                    <td colspan="4">
                                        <div class="empty-state">
                                            <i class="ri-inbox-line"
                                                style="font-size: 2rem; margin-bottom: 10px; display: block;"></i>
                                            No hay solicitudes pendientes en esta categoría.
                                        </div>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($solicitudes as $solicitud): ?>
                                    <tr>
                                        <td>
                                            <div class="student-name">
                                                <?php echo htmlspecialchars(($solicitud['nombres'] ?? '') . ' ' . ($solicitud['apellido_paterno'] ?? '') . ' ' . ($solicitud['apellido_materno'] ?? '')); ?>
                                            </div>
                                            <div class="student-code">
                                                Cód: <?php echo htmlspecialchars($solicitud['student_code'] ?? 'Sin código'); ?>
                                            </div>
                                        </td>
                                        <td>
                                            <?php
                                            $fecha = strtotime($solicitud['submission_date']);
                                            echo date('d/m/Y', $fecha) . '<br><small style="color: #999;">' . date('H:i A', $fecha) . '</small>';
                                            ?>
                                        </td>
                                        <td>
                                            <?php
                                            $estado = $solicitud['status'] ?? 'pending';
                                            $badgeClass = 'badge-pending';
                                            $estadoTexto = 'Pendiente';

                                            if ($estado == 'approved') {
                                                $badgeClass = 'badge-approved';
                                                $estadoTexto = 'Aprobado';
                                            }
                                            ?>
                                            <span
                                                class="badge-status <?php echo $badgeClass; ?>"><?php echo $estadoTexto; ?></span>
                                        </td>
                                        <td>
                                            <a href="index.php?page=school_request_detail&id=<?php echo $solicitud['id']; ?>"
                                                class="btn-action-small" title="Ver Detalle">
                                                <i class="ri-eye-line"></i>
                                            </a>
                                            <!-- Aquí se podrían agregar más acciones como aprobar/rechazar -->
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </main>
    </div>

</body>

</html>