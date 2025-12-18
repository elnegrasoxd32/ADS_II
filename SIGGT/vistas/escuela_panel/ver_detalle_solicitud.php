<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle de Solicitud (FUT) - Panel Escuela</title>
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

        /* FUT Styles Copied */
        .fut-form {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        .fut-container {
            border: 2px solid #333;
            padding: 20px;
            font-size: 0.85rem;
        }

        .fut-header {
            display: flex;
            gap: 20px;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #1a237e;
        }

        .fut-header h2 {
            flex: 1;
            text-align: center;
            color: #1a237e;
            font-weight: 700;
            margin: 0;
            font-size: 1.3rem;
        }

        .form-section {
            margin-bottom: 10px;
        }

        .section-title {
            background: #e0e0e0;
            padding: 6px 8px;
            border: 1px solid #333;
            font-weight: bold;
            border-bottom: none;
            font-size: 0.85rem;
        }

        .section-content {
            border: 1px solid #333;
            padding: 0;
        }

        .subsection-title {
            background: #f5f5f5;
            padding: 4px 8px;
            font-weight: bold;
            border-bottom: 1px solid #333;
            font-size: 0.8rem;
        }

        .form-row {
            display: flex;
            border-bottom: 1px solid #333;
        }

        .form-row:last-child {
            border-bottom: none;
        }

        .form-field {
            flex: 1;
            border-right: 1px solid #333;
            padding: 0;
        }

        .form-field:last-child {
            border-right: none;
        }

        .field-label {
            font-size: 0.7rem;
            text-align: center;
            padding: 3px;
            background: #fafafa;
            border-bottom: 1px solid #ccc;
        }

        .form-field input,
        .form-field select,
        .form-field textarea {
            width: 100%;
            border: none;
            padding: 6px;
            font-size: 0.85rem;
            font-family: inherit;
            background: white;
            /* Changed for readonly view */
            color: #333;
        }

        .form-field input[disabled],
        .form-field input[readonly],
        textarea[readonly] {
            color: #000;
            /* Darker for readability */
            font-weight: 500;
        }

        textarea.full {
            width: 100%;
            border: 1px solid #333;
            border-top: none;
            padding: 8px;
            resize: none;
            font-family: inherit;
        }

        .document-list {
            padding: 15px;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 15px;
        }

        .document-item {
            border: 1px solid #eee;
            border-radius: 8px;
            padding: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
            background: #f8f9fa;
        }

        .document-item a {
            text-decoration: none;
            color: #333;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .document-item a:hover {
            color: #1a237e;
        }

        /* Modal Simple - Consistente con Bachiller */
        .simple-modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 9999;
            align-items: center;
            justify-content: center;
        }

        .simple-modal-overlay.show {
            display: flex;
        }

        .simple-modal {
            background: white;
            border-radius: 8px;
            max-width: 400px;
            width: 90%;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
        }

        .simple-modal-content {
            padding: 30px;
            text-align: center;
        }

        .simple-modal-icon {
            font-size: 3rem;
            color: #ff9800;
            margin-bottom: 15px;
        }

        .simple-modal-title {
            font-size: 1.1rem;
            color: #333;
            margin-bottom: 25px;
            font-weight: 500;
            line-height: 1.5;
        }

        .simple-modal-actions {
            display: flex;
            gap: 10px;
            justify-content: center;
        }

        .simple-btn {
            padding: 10px 24px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 500;
            font-size: 0.95rem;
            border: none;
            transition: all 0.2s;
        }

        .simple-btn-cancel {
            background-color: #ffffff;
            color: #333333;
            border: 1px solid #cccccc;
        }

        .simple-btn-cancel:hover {
            background-color: #f5f5f5;
        }

        .simple-btn-confirm {
            background-color: #1a237e;
            color: white;
        }

        .simple-btn-confirm:hover {
            background-color: #151b60;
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

            <?php if (isset($_GET['success'])): ?>
                <div style="padding: 15px; margin-bottom: 20px; border-radius: 8px; 
                    <?php if ($_GET['success'] === 'approved'): ?>
                        background: #e8f5e9; border-left: 4px solid #4caf50; color: #2e7d32;
                    <?php else: ?>
                        background: #fff3e0; border-left: 4px solid #ff9800; color: #e65100;
                    <?php endif; ?>
                    display: flex; align-items: center; gap: 10px;">
                    <i class="<?php echo $_GET['success'] === 'approved' ? 'ri-checkbox-circle-fill' : 'ri-send-plane-fill'; ?>"
                        style="font-size: 1.5rem;"></i>
                    <div>
                        <strong>
                            <?php echo $_GET['success'] === 'approved' ? '¡Solicitud Aprobada Exitosamente!' : '¡Observaciones Enviadas Exitosamente!'; ?>
                        </strong>
                        <p style="margin: 5px 0 0 0; font-size: 0.9rem;">
                            <?php echo $_GET['success'] === 'approved'
                                ? 'La solicitud ha sido aprobada y el estudiante será notificado.'
                                : 'Las observaciones han sido enviadas al estudiante para su corrección.'; ?>
                        </p>
                    </div>
                </div>
            <?php endif; ?>

            <div class="page-header-card">
                <h1 class="page-title">Revisión de Solicitud (FUT)</h1>
                <a href="javascript:history.back()" class="btn-back">
                    <i class="ri-arrow-left-line"></i> Volver lista
                </a>
            </div>

            <!-- FUT CONTAINER -->
            <div class="fut-form">
                <div class="fut-container">
                    <!-- Header -->
                    <div class="fut-header">
                        <img src="img/logo.png" alt="UNAM" style="height: 50px;">
                        <h2>FORMULARIO ÚNICO DE TRÁMITE (FUT)</h2>
                    </div>

                    <!-- I. SOLICITO -->
                    <div class="form-section">
                        <div class="section-title">I. SOLICITO:</div>
                        <textarea class="full" rows="2"
                            readonly><?php echo htmlspecialchars($solicitud['request_type'] ?? 'SOLICITUD DE INICIO DE TRÁMITE DE GRADOS Y TÍTULOS'); ?></textarea>
                    </div>

                    <!-- II. DEPENDENCIA -->
                    <div class="form-section">
                        <div class="section-title">II. DEPENDENCIA O AUTORIDAD A QUIEN SE DIRIGE LA SOLICITUD:</div>
                        <input type="text"
                            value="DIRECTOR DE LA ESCUELA PROFESIONAL DE <?php echo strtoupper(htmlspecialchars($solicitud['career'] ?? '')); ?>"
                            readonly
                            style="width: 100%; border: 1px solid #333; border-top: none; padding: 8px; background: #f9f9f9;">
                    </div>

                    <!-- III. DERECHO DE TRÁMITE -->
                    <div class="form-section">
                        <div class="section-content">
                            <div class="subsection-title">III. DERECHO DE TRÁMITE</div>
                            <div class="form-row">
                                <div class="form-field">
                                    <div class="field-label">N° COMPROBANTE DE PAGO</div>
                                    <input type="text"
                                        value="<?php echo htmlspecialchars($detalles['comprobante_numero'] ?? '-'); ?>"
                                        readonly>
                                </div>
                                <div class="form-field">
                                    <div class="field-label">FECHA DE PAGO</div>
                                    <input type="text"
                                        value="<?php echo htmlspecialchars($detalles['fecha_pago'] ?? '-'); ?>"
                                        readonly>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- IV. DATOS DEL SOLICITANTE -->
                    <div class="form-section">
                        <div class="section-content">
                            <div class="subsection-title">IV. DATOS DEL SOLICITANTE:</div>

                            <!-- PERSONA NATURAL -->
                            <div
                                style="background: #f5f5f5; padding: 4px 8px; font-weight: 600; border-bottom: 1px solid #333; font-size: 0.75rem;">
                                PERSONA NATURAL
                            </div>
                            <div class="form-row">
                                <div class="form-field">
                                    <div class="field-label">Apellido Paterno</div>
                                    <input type="text"
                                        value="<?php echo htmlspecialchars($solicitud['apellido_paterno'] ?? ''); ?>"
                                        readonly>
                                </div>
                                <div class="form-field">
                                    <div class="field-label">Apellido Materno</div>
                                    <input type="text"
                                        value="<?php echo htmlspecialchars($solicitud['apellido_materno'] ?? ''); ?>"
                                        readonly>
                                </div>
                                <div class="form-field">
                                    <div class="field-label">Nombres</div>
                                    <input type="text"
                                        value="<?php echo htmlspecialchars($solicitud['nombres'] ?? ''); ?>" readonly>
                                </div>
                                <div class="form-field" style="flex: 1.2;">
                                    <div style="display: flex; flex-direction: column; height: 100%;">
                                        <div class="field-label">DOCUMENTO DE IDENTIDAD</div>
                                        <div
                                            style="display: flex; justify-content: space-around; align-items: center; padding: 8px 10px; border-bottom: 1px solid #ccc;">
                                            <!-- Readonly Checkboxes simulation -->
                                            <?php $docType = $detalles['doc_identity'] ?? 'DNI'; ?>
                                            <span
                                                style="font-size: 0.7rem; font-weight: <?php echo ($docType == 'DNI') ? 'bold' : 'normal'; ?>">DNI
                                                <?php echo ($docType == 'DNI') ? '☑' : '☐'; ?></span>
                                            <span
                                                style="font-size: 0.7rem; font-weight: <?php echo ($docType == 'LE') ? 'bold' : 'normal'; ?>">L.E.
                                                <?php echo ($docType == 'LE') ? '☑' : '☐'; ?></span>
                                            <span
                                                style="font-size: 0.7rem; font-weight: <?php echo ($docType == 'CE') ? 'bold' : 'normal'; ?>">C.E.
                                                <?php echo ($docType == 'CE') ? '☑' : '☐'; ?></span>
                                            <span
                                                style="font-size: 0.7rem; font-weight: <?php echo ($docType == 'OTRO') ? 'bold' : 'normal'; ?>">OTRO
                                                <?php echo ($docType == 'OTRO') ? '☑' : '☐'; ?></span>
                                        </div>
                                        <div
                                            style="padding: 2px 4px; font-size: 0.65rem; color: #666; text-align: center; border-bottom: 1px solid #ccc;">
                                            N°
                                        </div>
                                        <input type="text"
                                            value="<?php echo htmlspecialchars($solicitud['dni'] ?? ''); ?>" readonly
                                            style="border: none; padding: 6px; flex: 1;">
                                    </div>
                                </div>
                            </div>

                            <!-- PERSONA JURIDICA -->
                            <div
                                style="background: #f5f5f5; padding: 4px 8px; font-weight: 600; border-bottom: 1px solid #333; border-top: 1px solid #333; font-size: 0.75rem;">
                                PERSONA JURÍDICA (opcional)
                            </div>
                            <div class="form-row">
                                <div class="form-field" style="flex: 3;">
                                    <div class="field-label">Razón Social</div>
                                    <input type="text"
                                        value="<?php echo htmlspecialchars($detalles['razon_social'] ?? ''); ?>"
                                        readonly>
                                </div>
                                <div class="form-field" style="flex: 1;">
                                    <div class="field-label">RUC</div>
                                    <input type="text" value="<?php echo htmlspecialchars($detalles['ruc'] ?? ''); ?>"
                                        readonly>
                                </div>
                            </div>

                            <!-- REPRESENTANTE LEGAL -->
                            <div
                                style="padding: 4px 8px; font-size: 0.75rem; font-weight: 600; border-bottom: 1px solid #333; border-top: 1px solid #333;">
                                REPRESENTANTE LEGAL (ADJUNTAR DOCUMENTO QUE LO ACREDITE) (opcional)
                            </div>
                            <div class="form-row">
                                <div class="form-field" style="flex: 2;">
                                    <div class="field-label">Apellidos y Nombres</div>
                                    <input type="text"
                                        value="<?php echo htmlspecialchars($detalles['representante_nombre'] ?? ''); ?>"
                                        readonly>
                                </div>
                                <div class="form-field" style="flex: 1;">
                                    <div class="field-label">DNI</div>
                                    <input type="text"
                                        value="<?php echo htmlspecialchars($detalles['representante_dni'] ?? ''); ?>"
                                        readonly>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- V. DIRECCIÓN -->
                    <div class="form-section">
                        <div class="section-content">
                            <div class="subsection-title">V. DIRECCIÓN:</div>

                            <div style="border-bottom: 1px solid #333;">
                                <div class="field-label" style="text-align: center;">DOMICILIO: AV./CALLE/JIRÓN / DPTO.
                                    / MZ. / LOTE / URB.</div>
                                <input type="text" value="<?php echo htmlspecialchars($detalles['domicilio'] ?? ''); ?>"
                                    readonly style="width: 100%; border: none; padding: 8px;">
                            </div>

                            <div class="form-row">
                                <div class="form-field">
                                    <div class="field-label">DISTRITO</div>
                                    <input type="text"
                                        value="<?php echo htmlspecialchars($detalles['distrito'] ?? ''); ?>" readonly>
                                </div>
                                <div class="form-field">
                                    <div class="field-label">PROVINCIA</div>
                                    <input type="text"
                                        value="<?php echo htmlspecialchars($detalles['provincia'] ?? ''); ?>" readonly>
                                </div>
                                <div class="form-field">
                                    <div class="field-label">DEPARTAMENTO</div>
                                    <input type="text"
                                        value="<?php echo htmlspecialchars($detalles['departamento'] ?? ''); ?>"
                                        readonly>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-field" style="flex: 2;">
                                    <div class="field-label">Autorizo se me notifique al siguiente correo electrónico:
                                    </div>
                                    <input type="email"
                                        value="<?php echo htmlspecialchars($solicitud['email'] ?? ''); ?>" readonly>
                                </div>
                                <div class="form-field">
                                    <div class="field-label">TELÉFONO</div>
                                    <input type="text"
                                        value="<?php echo htmlspecialchars($solicitud['telefono'] ?? ''); ?>" readonly>
                                </div>
                                <div class="form-field">
                                    <div class="field-label">CELULAR</div>
                                    <input type="text"
                                        value="<?php echo htmlspecialchars($detalles['celular'] ?? ''); ?>" readonly>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- VI. FUNDAMENTACIÓN -->
                    <div class="form-section">
                        <div class="section-title">VI. FUNDAMENTACIÓN DE LA SOLICITUD (PETITORIO - Indicar en forma
                            clara lo que se solicita):</div>
                        <textarea class="full" rows="6"
                            readonly><?php echo htmlspecialchars($detalles['fundamentacion'] ?? ''); ?></textarea>
                    </div>

                    <!-- VII. DOCUMENTOS ADJUNTOS -->
                    <div class="form-section">
                        <div class="section-title">VII. DOCUMENTOS ADJUNTOS:</div>
                        <div class="section-content" style="background: white;">
                            <div class="document-list">
                                <?php if (!empty($documentos)): ?>
                                    <?php foreach ($documentos as $doc): ?>
                                        <div class="document-item">
                                            <a href="<?php echo htmlspecialchars($doc['file_path']); ?>" target="_blank">
                                                <i class="ri-attachment-line"></i>
                                                <?php echo htmlspecialchars($doc['document_type']); ?>
                                                (<?php echo htmlspecialchars($doc['original_name']); ?>)
                                            </a>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <div style="padding: 10px; color: #777;">Sin documentos adjuntos.</div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- VIII. FIRMA -->
                    <div class="form-section">
                        <div class="section-title">VIII. FIRMA DEL SOLICITANTE:</div>
                        <div class="section-content" style="padding: 10px; text-align: center;">
                            <!-- Try to find signature doc -->
                            <?php
                            $firmaPath = null;
                            $firmaExt = '';
                            foreach ($documentos as $d) {
                                if (stripos($d['document_type'], 'firma') !== false) {
                                    $firmaPath = $d['file_path'];
                                    $firmaExt = strtolower(pathinfo($firmaPath, PATHINFO_EXTENSION));
                                    break;
                                }
                            }
                            ?>
                            <?php if ($firmaPath): ?>
                                <?php if (in_array($firmaExt, ['jpg', 'jpeg', 'png', 'gif', 'webp'])): ?>
                                    <img src="<?php echo htmlspecialchars($firmaPath); ?>" alt="Firma"
                                        style="max-height: 100px; border: 1px dashed #ccc;">
                                <?php else: ?>
                                    <div
                                        style="padding: 10px; text-align: center; border: 1px dashed #ccc; display: inline-block;">
                                        <a href="<?php echo htmlspecialchars($firmaPath); ?>" target="_blank"
                                            style="text-decoration: none; color: #1a237e; font-weight: bold;">
                                            <i class="ri-file-pdf-line" style="font-size: 2rem;"></i><br>
                                            Ver Firma (<?php echo strtoupper($firmaExt); ?>)
                                        </a>
                                    </div>
                                <?php endif; ?>
                                <p style="font-size: 0.8rem; margin-top: 5px;">Firma Digital Adjunta</p>
                            <?php else: ?>
                                <p style="color: #999;">No se encontró archivo de firma.</p>
                            <?php endif; ?>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Panel de Revisión -->
            <div class="fut-form" style="margin-top: 30px;">
                <div
                    style="background: white; border-radius: 12px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05); overflow: hidden;">
                    <div
                        style="background: #1a237e; color: white; padding: 15px 25px; font-weight: 600; font-size: 1.1rem;">
                        <i class="ri-file-check-line"></i> Panel de Revisión
                    </div>

                    <div style="padding: 25px;">
                        <?php if ($solicitud['status'] === 'pending'): ?>

                            <!-- Campo de Designación de Asesor (solo para solicitudes de asesor) -->
                            <?php if ($solicitud['request_type'] === 'Designación de Asesor'): ?>
                                <div
                                    style="margin-bottom: 25px; padding: 20px; background: #e3f2fd; border-left: 4px solid #1a237e; border-radius: 8px;">
                                    <label
                                        style="display: block; margin-bottom: 12px; font-weight: 600; color: #1a237e; font-size: 1rem;">
                                        <i class="ri-user-star-line"></i> Designar Asesor(es):
                                    </label>
                                    <p style="font-size: 0.85rem; color: #555; margin-bottom: 12px;">
                                        Seleccione uno o más asesores para asignar a este estudiante. Mantenga presionado Ctrl
                                        (Windows) o Cmd (Mac) para seleccionar múltiples opciones.
                                    </p>
                                    <select name="asesores_designados[]" id="asesoresDesignados" multiple
                                        style="width: 100%; min-height: 120px; padding: 10px; border: 2px solid #1a237e; border-radius: 6px; font-size: 0.9rem; font-family: 'Roboto', sans-serif;">
                                        <?php if (!empty($asesores)): ?>
                                            <?php foreach ($asesores as $asesor): ?>
                                                <option value="<?php echo htmlspecialchars($asesor['id']); ?>">
                                                    <?php echo htmlspecialchars($asesor['full_name']); ?>
                                                    <?php if (!empty($asesor['specialty'])): ?>
                                                        - <?php echo htmlspecialchars($asesor['specialty']); ?>
                                                    <?php endif; ?>
                                                </option>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <option disabled>No hay asesores disponibles</option>
                                        <?php endif; ?>
                                    </select>
                                    <p style="font-size: 0.75rem; color: #666; margin-top: 8px; font-style: italic;">
                                        * La designación se guardará al aprobar la solicitud.
                                    </p>
                                </div>
                            <?php endif; ?>

                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                                <!-- Botón Aprobar -->
                                <button onclick="aprobarSolicitud()"
                                    style="padding: 15px 25px; background: #4caf50; color: white; border: none; border-radius: 8px; font-weight: 600; font-size: 1rem; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 10px; transition: background 0.2s;">
                                    <i class="ri-checkbox-circle-line" style="font-size: 1.3rem;"></i>
                                    Aprobar Solicitud
                                </button>

                                <!-- Botón Observar -->
                                <button onclick="mostrarObservaciones()"
                                    style="padding: 15px 25px; background: #ff9800; color: white; border: none; border-radius: 8px; font-weight: 600; font-size: 1rem; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 10px; transition: background 0.2s;">
                                    <i class="ri-error-warning-line" style="font-size: 1.3rem;"></i>
                                    Enviar Observaciones
                                </button>
                            </div>

                            <!-- Formulario de Observaciones (oculto por defecto) -->
                            <div id="observacionesForm"
                                style="display: none; margin-top: 20px; padding: 20px; background: #fff3e0; border-radius: 8px; border-left: 4px solid #ff9800;">
                                <label style="display: block; margin-bottom: 10px; font-weight: 600; color: #333;">
                                    <i class="ri-message-3-line"></i> Detalles de la Observación:
                                </label>
                                <textarea id="observationText" rows="4"
                                    placeholder="Describa las observaciones o correcciones que el estudiante debe realizar..."
                                    style="width: 100%; padding: 12px; border: 1px solid #ff9800; border-radius: 6px; font-family: 'Roboto', sans-serif; font-size: 0.95rem; resize: vertical;"></textarea>

                                <div style="margin-top: 15px; display: flex; gap: 10px; justify-content: flex-end;">
                                    <button onclick="cancelarObservaciones()"
                                        style="padding: 10px 20px; background: #fff; color: #333; border: 1px solid #ccc; border-radius: 6px; font-weight: 500; cursor: pointer;">
                                        Cancelar
                                    </button>
                                    <button onclick="enviarObservaciones()"
                                        style="padding: 10px 20px; background: #ff9800; color: white; border: none; border-radius: 6px; font-weight: 600; cursor: pointer;">
                                        <i class="ri-send-plane-fill"></i> Enviar Observaciones
                                    </button>
                                </div>
                            </div>

                        <?php else: ?>
                            <!-- Estado ya procesado -->
                            <div
                                style="padding: 20px; text-align: center; background: <?php echo $solicitud['status'] === 'approved' ? '#e8f5e9' : '#ffebee'; ?>; border-radius: 8px;">
                                <i class="<?php echo $solicitud['status'] === 'approved' ? 'ri-checkbox-circle-fill' : 'ri-close-circle-fill'; ?>"
                                    style="font-size: 3rem; color: <?php echo $solicitud['status'] === 'approved' ? '#4caf50' : '#f44336'; ?>;"></i>
                                <h3 style="margin: 10px 0; color: #333;">
                                    <?php echo $solicitud['status'] === 'approved' ? 'Solicitud Aprobada' : 'Solicitud Rechazada'; ?>
                                </h3>
                                <p style="color: #666; font-size: 0.95rem;">
                                    Esta solicitud ya fue procesada anteriormente.
                                </p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Modal Simple -->
            <div class="simple-modal-overlay" id="simpleModal">
                <div class="simple-modal">
                    <div class="simple-modal-content">
                        <div class="simple-modal-icon" id="modalIcon">
                            <i class="ri-information-line"></i>
                        </div>
                        <div class="simple-modal-title" id="modalMessage"></div>
                        <div class="simple-modal-actions" id="modalActions"></div>
                    </div>
                </div>
            </div>

            <script>
                // Funciones de Modal Simple
                function showSimpleAlert(message) {
                    const modal = document.getElementById('simpleModal');
                    const modalIcon = document.getElementById('modalIcon');
                    const modalMessage = document.getElementById('modalMessage');
                    const modalActions = document.getElementById('modalActions');

                    modalIcon.innerHTML = '<i class="ri-error-warning-line"></i>';
                    modalMessage.textContent = message;
                    modalActions.innerHTML = `
                        <button class="simple-btn simple-btn-confirm" onclick="closeSimpleModal()">Aceptar</button>
                    `;

                    modal.classList.add('show');
                }

                function showSimpleConfirm(message, onConfirm) {
                    const modal = document.getElementById('simpleModal');
                    const modalIcon = document.getElementById('modalIcon');
                    const modalMessage = document.getElementById('modalMessage');
                    const modalActions = document.getElementById('modalActions');

                    modalIcon.innerHTML = '<i class="ri-error-warning-line"></i>';
                    modalMessage.textContent = message;
                    modalActions.innerHTML = `
                        <button class="simple-btn simple-btn-cancel" onclick="closeSimpleModal()">Cancelar</button>
                        <button class="simple-btn simple-btn-confirm" onclick="confirmSimpleAction()">Aceptar</button>
                    `;

                    modal.classList.add('show');
                    window.simpleConfirmCallback = onConfirm;
                }

                function closeSimpleModal() {
                    const modal = document.getElementById('simpleModal');
                    modal.classList.remove('show');
                    window.simpleConfirmCallback = null;
                }

                function confirmSimpleAction() {
                    if (window.simpleConfirmCallback) {
                        window.simpleConfirmCallback();
                    }
                    closeSimpleModal();
                }

                function mostrarObservaciones() {
                    document.getElementById('observacionesForm').style.display = 'block';
                }

                function cancelarObservaciones() {
                    document.getElementById('observacionesForm').style.display = 'none';
                    document.getElementById('observationText').value = '';
                }

                function aprobarSolicitud() {
                    showSimpleConfirm('¿Está seguro de que desea APROBAR esta solicitud?', function () {
                        // Enviar formulario de aprobación
                        const form = document.createElement('form');
                        form.method = 'POST';
                        form.action = 'index.php?page=school_request_detail&id=<?php echo $solicitud['id']; ?>';

                        const actionInput = document.createElement('input');
                        actionInput.type = 'hidden';
                        actionInput.name = 'action';
                        actionInput.value = 'approve';
                        form.appendChild(actionInput);

                        // Incluir asesores seleccionados si es una solicitud de designación
                        const asesoresSelect = document.getElementById('asesoresDesignados');
                        if (asesoresSelect) {
                            const selectedOptions = Array.from(asesoresSelect.selectedOptions);
                            selectedOptions.forEach(option => {
                                const asesorInput = document.createElement('input');
                                asesorInput.type = 'hidden';
                                asesorInput.name = 'asesores_designados[]';
                                asesorInput.value = option.value;
                                form.appendChild(asesorInput);
                            });
                        }

                        document.body.appendChild(form);
                        form.submit();
                    });
                }

                function enviarObservaciones() {
                    const observationText = document.getElementById('observationText').value.trim();

                    if (!observationText) {
                        showSimpleAlert('Por favor, ingrese las observaciones antes de enviar.');
                        return;
                    }

                    showSimpleConfirm('¿Está seguro de enviar estas observaciones al estudiante?', function () {
                        // Enviar formulario de observaciones
                        const form = document.createElement('form');
                        form.method = 'POST';
                        form.action = 'index.php?page=school_request_detail&id=<?php echo $solicitud['id']; ?>';

                        const actionInput = document.createElement('input');
                        actionInput.type = 'hidden';
                        actionInput.name = 'action';
                        actionInput.value = 'observe';
                        form.appendChild(actionInput);

                        const observationInput = document.createElement('input');
                        observationInput.type = 'hidden';
                        observationInput.name = 'observation';
                        observationInput.value = observationText;
                        form.appendChild(observationInput);

                        document.body.appendChild(form);
                        form.submit();
                    });
                }
            </script>

        </main>
    </div>

</body>

</html>