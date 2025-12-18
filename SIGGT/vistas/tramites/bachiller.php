<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trámite de Bachiller - SIGGT</title>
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

        .form-field input:disabled {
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

        .file-upload-item {
            padding: 10px;
            border-bottom: 1px solid #eee;
        }

        .file-upload-item:last-child {
            border-bottom: none;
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
            background: #1a237e;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
        }

        .declaration-box {
            background: #fff3e0;
            padding: 10px;
            border: 1px dashed #ff9800;
            margin-top: 10px;
        }

        .declaration-box label {
            display: flex;
            gap: 10px;
            align-items: flex-start;
            cursor: pointer;
            font-size: 0.85rem;
        }

        /* Simple Modal Styles - Consistente con Admin */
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
            <?php if ($requestToCorrect): ?>
                <div
                    style="padding: 15px; margin-bottom: 20px; background: #fff3e0; border-left: 4px solid #ff9800; border-radius: 8px; display: flex; align-items: flex-start; gap: 12px;">
                    <i class="ri-edit-box-line" style="font-size: 1.5rem; color: #ff9800;"></i>
                    <div>
                        <strong style="color: #e65100; font-size: 1rem;">Modo de Corrección</strong>
                        <p style="margin: 5px 0 0 0; color: #5d4037; font-size: 0.9rem; line-height: 1.5;">
                            Está corrigiendo su solicitud de acuerdo a las observaciones enviadas por la escuela.
                            Por favor revise los cambios necesarios y vuelva a enviar el formulario.
                        </p>
                    </div>
                </div>
            <?php endif; ?>

            <div class="info-note">
                <i class="ri-information-line"></i>
                <strong>Información:</strong> Tienes que llenar el siguiente formulario para continuar con tu trámite.
                Los campos con (*) son obligatorios.
            </div>

            <div class="fut-form">
                <div class="fut-container">
                    <!-- Header -->
                    <div class="fut-header">
                        <img src="img/logo.png" alt="UNAM" style="height: 50px;">
                        <h2>FORMULARIO ÚNICO DE TRÁMITE (FUT)</h2>
                    </div>

                    <form id="tramiteBachillerForm" action="index.php?page=tramite_bachiller&action=submit"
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
                                readonly>SOLICITUD DE INICIO DE TRÁMITE DE GRADOS Y TÍTULOS</textarea>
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
                                        <input type="text" name="comprobante_numero" placeholder="Ingrese número">
                                    </div>
                                    <div class="form-field">
                                        <div class="field-label">FECHA DE PAGO</div>
                                        <input type="date" name="fecha_pago">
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
                        <div class="form-section">
                            <div class="section-content">
                                <div class="subsection-title">V. DIRECCIÓN:</div>

                                <div style="border-bottom: 1px solid #333;">
                                    <div class="field-label" style="text-align: center;">DOMICILIO: AV./CALLE/JIRÓN /
                                        DPTO. / MZ. / LOTE / URB.</div>
                                    <input type="text" name="domicilio"
                                        value="<?php echo htmlspecialchars($studentData['direccion'] ?? ''); ?>"
                                        placeholder="Ingrese su dirección completa" required
                                        style="width: 100%; border: none; padding: 8px;">
                                </div>

                                <div class="form-row">
                                    <div class="form-field">
                                        <div class="field-label">DISTRITO</div>
                                        <input type="text" name="distrito"
                                            value="<?php echo htmlspecialchars($studentData['distrito'] ?? ''); ?>"
                                            placeholder="Distrito" required>
                                    </div>
                                    <div class="form-field">
                                        <div class="field-label">PROVINCIA</div>
                                        <input type="text" name="provincia"
                                            value="<?php echo htmlspecialchars($studentData['provincia'] ?? ''); ?>"
                                            placeholder="Provincia" required>
                                    </div>
                                    <div class="form-field">
                                        <div class="field-label">DEPARTAMENTO</div>
                                        <input type="text" name="departamento"
                                            value="<?php echo htmlspecialchars($studentData['departamento'] ?? ''); ?>"
                                            placeholder="Departamento" required>
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-field" style="flex: 2;">
                                        <div class="field-label">Autorizo se me notifique al siguiente correo
                                            electrónico:</div>
                                        <input type="email"
                                            value="<?php echo htmlspecialchars($studentData['email'] ?? ''); ?>"
                                            disabled>
                                    </div>
                                    <div class="form-field">
                                        <div class="field-label">TELÉFONO</div>
                                        <input type="tel" name="telefono"
                                            value="<?php echo htmlspecialchars($studentData['telefono'] ?? ''); ?>">
                                    </div>
                                    <div class="form-field">
                                        <div class="field-label">CELULAR *</div>
                                        <input type="tel" name="celular"
                                            value="<?php echo htmlspecialchars($studentData['telefono'] ?? ''); ?>"
                                            required>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- VI. FUNDAMENTACIÓN -->
                        <div class="form-section">
                            <div class="section-title">VI. FUNDAMENTACIÓN DE LA SOLICITUD (PETITORIO - Indicar en forma
                                clara lo que se solicita):</div>
                            <textarea class="full" rows="6" name="fundamentacion"
                                placeholder="Detalle los motivos de su solicitud..." required></textarea>
                        </div>

                        <!-- VII. DOCUMENTOS ADJUNTOS -->
                        <div class="form-section">
                            <div class="section-title">VII. DOCUMENTOS ADJUNTOS:</div>
                            <div class="section-content">
                                <div class="file-upload-item">
                                    <div style="font-weight: 600; margin-bottom: 5px;">1. Fotografías *</div>
                                    <div style="font-size: 0.75rem; color: #666; margin-bottom: 8px;">
                                        De frente, tamaño pasaporte, a color, con traje formal y fondo blanco.
                                    </div>
                                    <input type="file" name="fotografia" accept="image/*" required id="file-foto">
                                    <span id="file-foto-name" style="font-size: 0.75rem; color: #666;"></span>
                                </div>

                                <div class="file-upload-item">
                                    <div style="font-weight: 600; margin-bottom: 5px;">2. Constancias de Prácticas
                                        Preprofesionales</div>
                                    <div style="font-size: 0.75rem; color: #666; margin-bottom: 8px;">(Formato PDF)
                                    </div>
                                    <input type="file" name="practicas" accept=".pdf" id="file-practicas">
                                    <span id="file-practicas-name" style="font-size: 0.75rem; color: #666;"></span>
                                </div>

                                <div class="file-upload-item">
                                    <div style="font-weight: 600; margin-bottom: 5px;">3. Certificado de Estudios del
                                        Idioma Inglés *</div>
                                    <div style="font-size: 0.75rem; color: #666; margin-bottom: 8px;">(Formato PDF)
                                    </div>
                                    <input type="file" name="certificado_ingles" accept=".pdf" required
                                        id="file-ingles">
                                    <span id="file-ingles-name" style="font-size: 0.75rem; color: #666;"></span>
                                </div>

                                <div class="file-upload-item">
                                    <div style="font-weight: 600; margin-bottom: 5px;">4. Comprobante de Pago *</div>
                                    <div style="font-size: 0.75rem; color: #666; margin-bottom: 8px;">Voucher o recibo
                                        de pago del trámite (Formato PDF o imagen)
                                    </div>
                                    <input type="file" name="comprobante_pago" accept=".pdf,image/*" required
                                        id="file-comprobante">
                                    <span id="file-comprobante-name" style="font-size: 0.75rem; color: #666;"></span>
                                </div>
                            </div>
                        </div>

                        <!-- VIII. FIRMA -->
                        <div class="form-section">
                            <div class="section-title">VIII. FIRMA DEL SOLICITANTE:</div>
                            <div class="section-content" style="padding: 10px;">
                                <div style="margin-bottom: 10px;">
                                    <label style="font-size: 0.85rem; font-weight: 500;">Adjunte su firma digital o
                                        escaneada (Imagen/PDF):</label>
                                    <input type="file" name="firma" accept="image/*,.pdf" id="file-firma">
                                    <span id="file-firma-name" style="font-size: 0.75rem; color: #666;"></span>
                                </div>

                                <div class="declaration-box">
                                    <label>
                                        <input type="checkbox" id="signature-declaration" required>
                                        <span style="line-height: 1.5; color: #e65100;">
                                            <strong>DECLARACIÓN JURADA:</strong><br>
                                            Declaro bajo juramento que la firma adjunta es auténtica y corresponde a mi
                                            persona.
                                            Soy consciente de que, en caso contrario o de detectarse irregularidades, el
                                            trámite será
                                            <strong>OBSERVADO</strong> y sujeto a las sanciones correspondientes.
                                        </span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="submit-section">
                            <button type="button" class="btn-cancel"
                                onclick="location.href='index.php?page=solicitudes'">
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

    <!-- Simple Modal -->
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

        // Mostrar nombres de archivos seleccionados
        const fileInputs = ['foto', 'practicas', 'ingles', 'comprobante', 'firma'];
        fileInputs.forEach(id => {
            const input = document.getElementById(`file-${id}`);
            const nameSpan = document.getElementById(`file-${id}-name`);
            if (input && nameSpan) {
                input.addEventListener('change', function (e) {
                    nameSpan.textContent = e.target.files[0]?.name ? `Archivo: ${e.target.files[0].name}` : '';
                });
            }
        });

        // Manejar submit del formulario
        document.getElementById('tramiteBachillerForm').addEventListener('submit', function (e) {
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
                if (!input.value && input.type !== 'file') {
                    valid = false;
                    input.style.borderColor = 'red';
                } else if (input.type === 'file' && !input.files[0]) {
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

            // Envío real del formulario
            const form = this;
            showSimpleConfirm('¿Está seguro de enviar esta solicitud?', function () {
                form.submit();
            });
        });
    </script>
</body>

</html>