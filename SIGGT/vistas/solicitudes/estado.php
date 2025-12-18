<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estado del Trámite - SIGGT</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&family=Outfit:wght@300;400;500;700&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .status-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            padding: 30px;
            margin-bottom: 20px;
        }

        .status-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
            padding-bottom: 20px;
            border-bottom: 2px solid #f0f0f0;
        }

        .status-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
        }

        .status-pending {
            background-color: #fff3e0;
            color: #ff9800;
        }

        .status-approved {
            background-color: #e8f5e9;
            color: #4caf50;
        }

        .status-rejected {
            background-color: #ffebee;
            color: #f44336;
        }

        .status-info h2 {
            font-size: 1.5rem;
            font-weight: 700;
            color: #333;
            margin: 0 0 5px 0;
        }

        .status-date {
            color: #777;
            font-size: 0.9rem;
        }

        .status-badge {
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.85rem;
            text-transform: uppercase;
        }

        .badge-pending {
            background-color: #fff3e0;
            color: #ff9800;
        }

        .badge-approved {
            background-color: #e8f5e9;
            color: #4caf50;
        }

        .badge-observed {
            background-color: #fff3e0;
            color: #ff9800;
        }

        .badge-rejected {
            background-color: #ffebee;
            color: #f44336;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin: 20px 0;
        }

        .info-item {
            padding: 15px;
            background: #fafafa;
            border-radius: 8px;
        }

        .info-label {
            font-size: 0.75rem;
            color: #777;
            text-transform: uppercase;
            margin-bottom: 5px;
            font-weight: 600;
        }

        .info-value {
            font-size: 1rem;
            color: #333;
            font-weight: 500;
        }

        .documents-section {
            margin-top: 30px;
        }

        .section-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: #333;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .document-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 15px;
            background: #f9f9f9;
            border-radius: 8px;
            margin-bottom: 10px;
        }

        .document-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .document-icon {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            background: #1a237e;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }

        .back-button {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            background: #1a237e;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
            text-decoration: none;
            transition: background 0.2s;
        }

        .back-button:hover {
            background: #151b60;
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
            <div style="margin-bottom: 20px;">
                <a href="index.php?page=solicitudes" class="back-button">
                    <i class="ri-arrow-left-line"></i>
                    Volver a Mis Solicitudes
                </a>
            </div>

            <div class="status-card">
                <?php
                $statusClass = 'status-pending';
                $statusText = 'Pendiente';
                $statusIcon = 'ri-time-line';
                $badgeClass = 'badge-pending';

                if ($request['status'] === 'approved') {
                    $statusClass = 'status-approved';
                    $statusText = 'Aprobada';
                    $statusIcon = 'ri-checkbox-circle-line';
                    $badgeClass = 'badge-approved';
                } elseif ($request['status'] === 'observed' || $request['status'] === 'rejected') {
                    $statusClass = 'status-rejected';
                    $statusText = 'Observado';
                    $statusIcon = 'ri-error-warning-line';
                    $badgeClass = 'badge-observed';
                }
                ?>

                <div class="status-header">
                    <div class="status-icon <?php echo $statusClass; ?>">
                        <i class="<?php echo $statusIcon; ?>"></i>
                    </div>
                    <div class="status-info" style="flex: 1;">
                        <h2><?php echo htmlspecialchars($request['request_type']); ?></h2>
                        <div class="status-date">
                            Enviado el: <?php echo date('d/m/Y H:i', strtotime($request['submission_date'])); ?>
                        </div>
                    </div>
                    <div>
                        <span class="status-badge <?php echo $badgeClass; ?>"><?php echo $statusText; ?></span>
                    </div>
                </div>

                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-label">Estudiante</div>
                        <div class="info-value">
                            <?php echo htmlspecialchars($request['nombres'] . ' ' . $request['apellido_paterno'] . ' ' . $request['apellido_materno']); ?>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Código</div>
                        <div class="info-value"><?php echo htmlspecialchars($request['student_code']); ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Carrera</div>
                        <div class="info-value"><?php echo htmlspecialchars($request['career']); ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Estado</div>
                        <div class="info-value"><?php echo $statusText; ?></div>
                    </div>
                </div>

                <?php if (!empty($documents)): ?>
                    <div class="documents-section">
                        <div class="section-title">
                            <i class="ri-file-list-3-line"></i>
                            Documentos Adjuntos
                        </div>
                        <?php foreach ($documents as $doc): ?>
                            <div class="document-item">
                                <div class="document-info">
                                    <div class="document-icon">
                                        <i class="ri-file-text-line"></i>
                                    </div>
                                    <div>
                                        <div style="font-weight: 600; color: #333;">
                                            <?php echo htmlspecialchars($doc['document_type']); ?>
                                        </div>
                                        <div style="font-size: 0.85rem; color: #777;">
                                            <?php echo htmlspecialchars($doc['original_name']); ?>
                                        </div>
                                    </div>
                                </div>
                                <a href="<?php echo htmlspecialchars($doc['file_path']); ?>" target="_blank"
                                    style="color: #1a237e; text-decoration: none; font-weight: 500;">
                                    <i class="ri-download-line"></i> Ver
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <?php
                // Decodificar detalles para obtener observaciones
                $details = json_decode($request['details'], true);
                $observation = $details['observation'] ?? null;
                $observationDate = $details['observation_date'] ?? null;
                ?>

                <?php if (($request['status'] === 'observed' || $request['status'] === 'rejected') && $observation): ?>
                    <!-- Sección de Observaciones -->
                    <div
                        style="margin-top: 30px; padding: 20px; background: #fff3e0; border-left: 4px solid #ff9800; border-radius: 8px;">
                        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 15px;">
                            <i class="ri-error-warning-line" style="font-size: 1.5rem; color: #ff9800;"></i>
                            <h3 style="margin: 0; color: #e65100; font-size: 1.1rem;">Observaciones de la Escuela</h3>
                        </div>

                        <?php if ($observationDate): ?>
                            <div style="font-size: 0.85rem; color: #777; margin-bottom: 10px;">
                                Fecha: <?php echo date('d/m/Y H:i', strtotime($observationDate)); ?>
                            </div>
                        <?php endif; ?>

                        <div style="background: white; padding: 15px; border-radius: 6px; margin-bottom: 20px;">
                            <p style="margin: 0; color: #333; line-height: 1.6; white-space: pre-wrap;">
                                <?php echo htmlspecialchars($observation); ?>
                            </p>
                        </div>

                        <div style="text-align: center;">
                            <?php
                            // Determinar la página del formulario según el tipo de solicitud
                            $formPage = 'tramite_bachiller'; // Por defecto
                            if ($request['request_type'] === 'Designación de Asesor') {
                                $formPage = 'designacion_asesor';
                            }
                            ?>
                            <a href="index.php?page=<?php echo $formPage; ?>&corregir=<?php echo $request['id']; ?>"
                                style="display: inline-flex; align-items: center; gap: 8px; padding: 12px 25px; background: #ff9800; color: white; text-decoration: none; border-radius: 8px; font-weight: 600; transition: background 0.2s;">
                                <i class="ri-edit-line"></i>
                                Corregir y Reenviar Formulario
                            </a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

        </main>
    </div>

</body>

</html>