<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Designación de Asesor - SIGGT</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&family=Outfit:wght@300;400;500;700&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .fut-form {
            max-width: 900px;
            margin: 20px auto;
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
        }

        .form-field input:disabled,
        .form-field select:disabled {
            background: #f9f9f9;
            color: #333;
        }

        textarea.full {
            width: 100%;
            border: 1px solid #333;
            border-top: none;
            padding: 8px;
            resize: none;
            font-family: inherit;
        }

        .info-note {
            background: #e3f2fd;
            border-left: 4px solid #1a237e;
            padding: 12px;
            margin: 15px 0;
            border-radius: 4px;
            font-size: 0.9rem;
        }

        .submit-section {
            text-align: right;
            margin-top: 25px;
            padding-top: 20px;
            border-top: 2px solid #ddd;
        }

        .btn-cancel {
            background: #666;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            margin-right: 10px;
            cursor: pointer;
            font-weight: 500;
        }

        .btn-submit {
            background: #ff9800;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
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
            <a href="index.php?page=solicitudes" class="nav-item active">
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
        <main class="main-content">
            <div class="info-note">
                <i class="ri-information-line"></i>
                <strong>Información:</strong> Complete el siguiente formulario para solicitar la designación de un
                asesor para su proyecto de tesis.
                Los campos con (*) son obligatorios.
            </div>

            <?php if ($requestToCorrect): ?>
                <!-- Banner de Modo de Corrección -->
                <div
                    style="margin: 20px auto; max-width: 900px; padding: 20px; background: linear-gradient(135deg, #fff3e0 0%, #ffe0b2 100%); border-left: 6px solid #ff9800; border-radius: 12px; box-shadow: 0 4px 12px rgba(255, 152, 0, 0.15);">
                    <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 12px;">
                        <div
                            style="background: #ff9800; width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            <i class="ri-edit-box-line" style="font-size: 1.8rem; color: white;"></i>
                        </div>
                        <div>
                            <h3 style="margin: 0; color: #e65100; font-size: 1.3rem; font-weight: 700;">
                                <i class="ri-alert-line"></i> Modo de Corrección
                            </h3>
                            <p style="margin: 5px 0 0 0; color: #5d4037; font-size: 0.95rem;">
                                Está editando una solicitud previamente rechazada
                            </p>
                        </div>
                    </div>

                    <?php
                    $observation = $existingDetails['observation'] ?? null;
                    $observationDate = $existingDetails['observation_date'] ?? null;
                    if ($observation):
                        ?>
                        <div
                            style="margin-top: 15px; padding: 15px; background: white; border-radius: 8px; border-left: 3px solid #f44336;">
                            <div style="font-weight: 600; color: #c62828; margin-bottom: 8px;">
                                <i class="ri-error-warning-line"></i> Observaciones de la Escuela:
                            </div>
                            <?php if ($observationDate): ?>
                                <div style="font-size: 0.8rem; color: #666; margin-bottom: 8px;">
                                    <?php echo date('d/m/Y H:i', strtotime($observationDate)); ?>
                                </div>
                            <?php endif; ?>
                            <div style="color: #333; line-height: 1.6; white-space: pre-wrap;">
                                <?php echo htmlspecialchars($observation); ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div style="margin-top: 15px; padding: 12px; background: rgba(255, 152, 0, 0.1); border-radius: 6px;">
                        <p style="margin: 0; color: #e65100; font-size: 0.9rem; font-weight: 500;">
                            <i class="ri-information-line"></i>
                            Por favor, realice las correcciones necesarias según las observaciones y vuelva a enviar el
                            formulario.
                        </p>
                    </div>
                </div>
            <?php endif; ?>

            <div class="fut-form">
                <div class="fut-container">
                    <!-- Header -->
                    <div class="fut-header">
                        <img src="img/logo.png" alt="UNAM" style="height: 50px;">
                        <h2>FORMULARIO ÚNICO DE TRÁMITE (FUT)</h2>
                    </div>

                    <form id="designacionAsesorForm" action="index.php?page=designacion_asesor&action=submit"
                        method="POST" enctype="multipart/form-data">

                        <?php if ($requestToCorrect): ?>
                            <!-- Campo oculto para indicar que se está corrigiendo -->
                            <input type="hidden" name="correcting_id"
                                value="<?php echo htmlspecialchars($requestToCorrect['id']); ?>">
                        <?php endif; ?>

                        <!-- I. SOLICITO -->
                        <div class="form-section">
                            <div class="section-title">I. SOLICITO:</div>
                            <textarea class="full" rows="2"
                                readonly>SOLICITUD DE DESIGNACIÓN DE ASESOR PARA PROYECTO DE TESIS</textarea>
                        </div>

                        <!-- II. DEPENDENCIA -->
                        <div class="form-section">
                            <div class="section-title">II. DEPENDENCIA O AUTORIDAD A QUIEN SE DIRIGE LA SOLICITUD:</div>
                            <input type="text"
                                value="DIRECTOR DE LA ESCUELA PROFESIONAL DE <?php echo strtoupper(htmlspecialchars($studentData['career'] ?? 'INGENIERÍA DE SISTEMAS')); ?>"
                                readonly
                                style="width: 100%; border: 1px solid #333; border-top: none; padding: 8px; background: #f9f9f9;">
                        </div>

                        <!-- III. DERECHO DE TRÁMITE -->
                        <div class="form-section">
                            <div class="section-content">
                                <div class="subsection-title">III. DERECHO DE TRÁMITE (opcional)</div>
                                <div class="form-row">
                                    <div class="form-field">
                                        <div class="field-label">N° COMPROBANTE DE PAGO</div>
                                        <input type="text" name="comprobante_numero"
                                            value="<?php echo htmlspecialchars($existingDetails['comprobante_numero'] ?? ''); ?>"
                                            placeholder="Ingrese número">
                                    </div>
                                    <div class="form-field">
                                        <div class="field-label">FECHA DE PAGO</div>
                                        <input type="date" name="fecha_pago"
                                            value="<?php echo htmlspecialchars($existingDetails['fecha_pago'] ?? ''); ?>">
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
                                            value="<?php echo htmlspecialchars($studentData['apellido_paterno'] ?? ''); ?>"
                                            disabled>
                                    </div>
                                    <div class="form-field">
                                        <div class="field-label">Apellido Materno</div>
                                        <input type="text"
                                            value="<?php echo htmlspecialchars($studentData['apellido_materno'] ?? ''); ?>"
                                            disabled>
                                    </div>
                                    <div class="form-field">
                                        <div class="field-label">Nombres</div>
                                        <input type="text"
                                            value="<?php echo htmlspecialchars($studentData['nombres'] ?? ''); ?>"
                                            disabled>
                                    </div>
                                    <div class="form-field" style="flex: 1.2;">
                                        <div style="display: flex; flex-direction: column; height: 100%;">
                                            <div class="field-label">DOCUMENTO DE IDENTIDAD</div>
                                            <div
                                                style="display: flex; justify-content: space-around; align-items: center; padding: 8px 10px; border-bottom: 1px solid #ccc;">
                                                <label
                                                    style="display: flex; align-items: center; gap: 3px; font-size: 0.7rem; cursor: pointer;">
                                                    DNI
                                                    <input type="radio" name="doc_identity" value="DNI" checked
                                                        style="margin: 0 0 0 2px; transform: scale(0.9);">
                                                </label>
                                                <label
                                                    style="display: flex; align-items: center; gap: 3px; font-size: 0.7rem; cursor: pointer;">
                                                    L.E.
                                                    <input type="radio" name="doc_identity" value="LE"
                                                        style="margin: 0 0 0 2px; transform: scale(0.9);">
                                                </label>
                                                <label
                                                    style="display: flex; align-items: center; gap: 3px; font-size: 0.7rem; cursor: pointer;">
                                                    C.E.
                                                    <input type="radio" name="doc_identity" value="CE"
                                                        style="margin: 0 0 0 2px; transform: scale(0.9);">
                                                </label>
                                                <label
                                                    style="display: flex; align-items: center; gap: 3px; font-size: 0.7rem; cursor: pointer;">
                                                    OTRO
                                                    <input type="radio" name="doc_identity" value="OTRO"
                                                        style="margin: 0 0 0 2px; transform: scale(0.9);">
                                                </label>
                                            </div>
                                            <div
                                                style="padding: 2px 4px; font-size: 0.65rem; color: #666; text-align: center; border-bottom: 1px solid #ccc;">
                                                N°
                                            </div>
                                            <input type="text"
                                                value="<?php echo htmlspecialchars($studentData['dni'] ?? ''); ?>"
                                                disabled style="border: none; padding: 6px; flex: 1;">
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
                                        <input type="text" name="razon_social">
                                    </div>
                                    <div class="form-field" style="flex: 1;">
                                        <div class="field-label">RUC</div>
                                        <input type="text" name="ruc">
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
                                        <input type="text" name="representante_nombre">
                                    </div>
                                    <div class="form-field" style="flex: 1;">
                                        <div class="field-label">DNI</div>
                                        <input type="text" name="representante_dni">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- V. DIRECCIÓN -->
                        <div style="margin-bottom: 15px;">
                            <label
                                style="display: flex; align-items: center; gap: 8px; margin-bottom: 10px; cursor: pointer; padding: 10px; background: #f9f9f9; border-radius: 6px;">
                                <input type="radio" name="modalidad_designacion" value="escuela"
                                    onchange="toggleAsesorSelection()" checked style="width: 18px; height: 18px;">
                                <span style="font-weight: 500;">Solicito designación por la Escuela (Asignación
                                    aleatoria/disponible)</span>
                            </label>

                            <label
                                style="display: flex; align-items: center; gap: 8px; cursor: pointer; padding: 10px; background: #f9f9f9; border-radius: 6px;">
                                <input type="radio" name="modalidad_designacion" value="propuesta"
                                    onchange="toggleAsesorSelection()" style="width: 18px; height: 18px;">
                                <span style="font-weight: 500;">Propongo Asesor (Seleccionar de la lista)</span>
                            </label>
                        </div>

                        <!-- Multi-select de Asesores (oculto por defecto) -->
                        <div id="asesorSelectionContainer"
                            style="display: none; margin-top: 15px; padding: 15px; background: #fff3e0; border-left: 4px solid #ff9800; border-radius: 6px;">
                            <div style="margin-bottom: 10px;">
                                <label style="font-weight: 600; color: #e65100; display: block; margin-bottom: 8px;">
                                    <i class="ri-user-star-line"></i> Seleccione uno o más asesores propuestos:
                                </label>
                                <p style="font-size: 0.85rem; color: #5d4037; margin-bottom: 12px;">
                                    Puede seleccionar hasta 3 asesores de su preferencia. Mantenga presionado
                                    Ctrl (Windows) o Cmd (Mac) para seleccionar múltiples opciones.
                                </p>
                                <select name="asesores_propuestos[]" id="asesoresSelect" multiple
                                    style="width: 100%; min-height: 150px; padding: 8px; border: 2px solid #ff9800; border-radius: 6px; font-size: 0.9rem;">
                                    <?php if (isset($asesores) && !empty($asesores)): ?>
                                        <?php foreach ($asesores as $asesor): ?>
                                            <option value="<?php echo htmlspecialchars($asesor['id']); ?>">
                                                <?php echo htmlspecialchars($asesor['nombres'] . ' ' . $asesor['apellido_paterno'] . ' ' . $asesor['apellido_materno']); ?>
                                                -
                                                <?php echo htmlspecialchars($asesor['especialidad'] ?? 'Sin especialidad'); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <option disabled>No hay asesores disponibles</option>
                                    <?php endif; ?>
                                </select>
                            </div>
                        </div>
                </div>
            </div>
    </div>

    <!-- VII. FUNDAMENTACIÓN -->
    <div class="form-section">
        <div class="section-title">VII. FUNDAMENTACIÓN DE LA SOLICITUD (PETITORIO - Indicar en forma
            clara lo que se solicita):</div>

        <!-- Campo para Tema de Tesis -->
        <div style="padding: 15px; background: #e3f2fd; border-bottom: 2px solid #1a237e;">
            <label style="font-weight: 600; color: #1a237e; display: block; margin-bottom: 8px; font-size: 0.85rem;">
                <i class="ri-file-text-line"></i> Tema o Título Tentativo del Proyecto de Tesis *
            </label>
            <p style="font-size: 0.75rem; color: #555; margin-bottom: 10px;">
                Ingrese el tema o título tentativo de su proyecto de investigación.
            </p>
            <input type="text" name="tema_tesis"
                placeholder="Ejemplo: Sistema de Gestión de Inventarios con Base de Datos Distribuida..." required
                style="width: 100%; padding: 10px; border: 2px solid #1a237e; border-radius: 6px; font-size: 0.9rem; font-family: inherit;">
        </div>

        <textarea class="full" rows="6" name="fundamentacion"
            placeholder="Detalle los motivos de su solicitud y la justificación para la designación del asesor propuesto..."
            required></textarea>
    </div>

    <!-- VIII. DOCUMENTOS ADJUNTOS -->
    <div class="form-section">
        <div class="section-title">VIII. DOCUMENTOS ADJUNTOS:</div>
        <div class="section-content">
            <div style="padding: 10px; font-size: 0.85rem; border-bottom: 1px solid #ddd;">
                <div style="font-weight: 600; margin-bottom: 5px;">1. Comprobante de Pago *</div>
                <div style="font-size: 0.75rem; color: #666; margin-bottom: 8px;">
                    Adjunte el comprobante de pago del derecho de trámite (Imagen/PDF).
                </div>
                <input type="file" name="comprobante_pago" accept="image/*,.pdf" id="file-comprobante" required>
                <span id="file-comprobante-name" style="font-size: 0.75rem; color: #666;"></span>
            </div>
            <div style="padding: 10px; font-size: 0.85rem;">
                <div style="font-weight: 600; margin-bottom: 5px;">2. Firma del Solicitante *</div>
                <div style="font-size: 0.75rem; color: #666; margin-bottom: 8px;">
                    Adjunte su firma digital o escaneada (Imagen/PDF).
                </div>
                <input type="file" name="firma" accept="image/*,.pdf" id="file-firma" required>
                <span id="file-firma-name" style="font-size: 0.75rem; color: #666;"></span>

                <!-- Declaración Jurada -->
                <div
                    style="margin-top: 15px; padding: 15px; background: #fff3e0; border: 2px dashed #ff9800; border-radius: 6px;">
                    <label style="display: flex; align-items: flex-start; gap: 10px; cursor: pointer;">
                        <input type="checkbox" id="signature-declaration" name="declaracion_jurada" required
                            style="width: 20px; height: 20px; margin-top: 2px; flex-shrink: 0; cursor: pointer;">
                        <div>
                            <strong style="color: #e65100; font-size: 0.9rem;">DECLARACIÓN JURADA:</strong>
                            <p style="margin: 5px 0 0 0; color: #5d4037; font-size: 0.85rem; line-height: 1.5;">
                                Declaro bajo juramento que la firma adjunta es auténtica y corresponde a mi
                                persona.
                                Soy consciente de que, en caso contrario o de detectarse irregularidades,
                                el trámite será <strong style="color: #d84315;">OBSERVADO</strong> y sujeto
                                a las sanciones correspondientes.
                            </p>
                        </div>
                    </label>
                </div>
            </div>
        </div>
    </div>

    <!-- IX. FIRMA -->
    <div class="form-section" style="display: none;">
        <!-- Esta sección ya no es necesaria, se movió a documentos adjuntos -->
    </div>

    <!-- Submit Buttons -->
    <div class="submit-section">
        <button type="button" class="btn-cancel" onclick="location.href='index.php?page=solicitudes'">
            Cancelar
        </button>
        <button type="submit" class="btn-submit">
            <i class="ri-send-plane-fill"></i> Enviar Solicitud
        </button>
    </div>
    </form>
    </div>
    </div>
    </main>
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

        // Toggle de selección de asesores
        function toggleAsesorSelection() {
            const modalidad = document.querySelector('input[name="modalidad_designacion"]:checked').value;
            const container = document.getElementById('asesorSelectionContainer');
            const select = document.getElementById('asesoresSelect');

            if (modalidad === 'propuesta') {
                container.style.display = 'block';
                select.required = true;
            } else {
                container.style.display = 'none';
                select.required = false;
                // Limpiar selección
                select.querySelectorAll('option').forEach(opt => opt.selected = false);
            }
        }

        // Mostrar nombre de archivo seleccionado
        document.getElementById('file-comprobante')?.addEventListener('change', function () {
            const fileName = this.files[0]?.name || '';
            document.getElementById('file-comprobante-name').textContent = fileName ? `Archivo: ${fileName}` : '';
        });

        document.getElementById('file-firma')?.addEventListener('change', function () {
            const fileName = this.files[0]?.name || '';
            document.getElementById('file-firma-name').textContent = fileName ? `Archivo: ${fileName}` : '';
        });

        // Manejar submit del formulario
        document.getElementById('designacionAsesorForm').addEventListener('submit', function (e) {
            e.preventDefault();

            // Validar declaración jurada
            if (!document.getElementById('signature-declaration').checked) {
                showSimpleAlert('Debe aceptar la declaración jurada para continuar.');
                return;
            }

            // Validar campos requeridos
            const requiredInputs = this.querySelectorAll('[required]');
            let valid = true;
            requiredInputs.forEach(input => {
                if (!input.value && input.type !== 'checkbox') {
                    valid = false;
                    input.style.borderColor = 'red';
                } else {
                    input.style.borderColor = '';
                }
            });

            if (!valid) {
                showSimpleAlert('Por favor, complete todos los campos obligatorios (*)');
                return;
            }

            // Confirmar envío
            const form = this;
            showSimpleConfirm('¿Está seguro de enviar esta solicitud?', function () {
                // Enviar el formulario real
                form.submit();
            });
        });
    </script>
</body>

</html>
```