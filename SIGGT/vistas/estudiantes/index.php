<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Estudiantes - SIGGT</title>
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
    <style>
        .page-header-block {
            background: white;
            border-radius: var(--radius-lg);
            padding: 25px 30px;
            box-shadow: var(--shadow-sm);
            margin-bottom: 25px;
            border-left: 5px solid var(--accent-color);
        }

        .page-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #333;
            margin-bottom: 5px;
        }

        .page-description {
            color: var(--text-secondary);
            font-size: 0.95rem;
        }

        .crud-section {
            background: white;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-sm);
            padding: 0;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .crud-header-custom {
            padding: 20px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #eee;
        }

        .crud-title-custom {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--accent-color);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .filters-bar {
            padding: 20px 30px;
            border-bottom: 1px solid #f9f9f9;
            display: flex;
            gap: 20px;
            align-items: center;
        }

        .search-input-full {
            flex: 1;
            padding: 12px 15px 12px 40px;
            border: 1px solid #e0e0e0;
            border-radius: 6px;
            font-size: 0.95rem;
            background-color: #fff;
            background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="%239e9e9e" width="18px" height="18px"><path d="M18.031 16.6168L22.3137 20.8995L20.8995 22.3137L16.6168 18.031C15.0769 19.263 13.124 20 11 20C6.032 20 2 15.968 2 11C2 6.032 6.032 2 11 2C15.968 2 20 6.032 20 11C20 13.124 19.263 15.0769 18.031 16.6168ZM11 18C14.866 18 18 14.866 18 11C18 7.13401 14.866 4 11 4C7.13401 4 4 7.13401 4 11C4 14.866 7.13401 18 11 18Z"></path></svg>');
            background-repeat: no-repeat;
            background-position: 12px center;
        }

        .filter-select {
            padding: 10px 15px;
            border: 1px solid #e0e0e0;
            border-radius: 6px;
            font-size: 0.9rem;
            color: #555;
            background-color: #f9f9f9;
            min-width: 200px;
        }

        .list-container {
            flex: 1;
            min-height: 200px;
        }

        .custom-table {
            width: 100%;
            border-collapse: collapse;
        }

        .custom-table th {
            text-align: left;
            padding: 15px 30px;
            background-color: #fafafa;
            color: #555;
            font-weight: 600;
            font-size: 0.85rem;
            border-bottom: 1px solid #eee;
        }

        .custom-table td {
            padding: 18px 30px;
            border-bottom: 1px solid #eee;
            color: #333;
            font-size: 0.9rem;
        }

        .custom-table tr:hover {
            background-color: #fcfcfc;
        }

        .text-strong {
            font-weight: 500;
            color: #333;
        }

        .badge-career {
            background-color: #e3f2fd;
            color: #1565c0;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 600;
            display: inline-block;
            text-transform: uppercase;
        }

        .action-icons {
            display: flex;
            gap: 15px;
        }

        .action-icon {
            color: #757575;
            font-size: 1.1rem;
            cursor: pointer;
            transition: color 0.2s;
        }

        .action-icon:hover {
            color: var(--accent-color);
        }

        .action-icon.delete:hover {
            color: #d32f2f;
        }

        /* Modal Styles */
        .modal-overlay {
            z-index: 9999;
            background-color: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(2px);
        }

        .modal-custom {
            max-width: 800px !important;
            width: 95% !important;
            border-radius: 12px !important;
            padding: 0 !important;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3) !important;
        }

        .modal-header-custom {
            padding: 20px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #f5f5f5;
            /* Subtle separation as seen in img */
        }

        .modal-title-custom {
            font-size: 1.25rem;
            font-weight: 700;
            color: #333;
        }

        .close-modal-custom {
            color: #888;
            font-size: 20px;
            cursor: pointer;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            transition: all 0.2s;
        }

        .close-modal-custom:hover {
            background-color: #f5f5f5;
            color: #333;
        }

        .modal-body-custom {
            padding: 20px 30px;
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .modal-footer-custom {
            padding: 20px 30px;
            display: flex;
            justify-content: flex-end;
            gap: 12px;
        }

        .form-label-custom {
            display: block;
            margin-bottom: 6px;
            color: #444;
            font-weight: 500;
            font-size: 0.9rem;
        }

        .form-input-custom {
            width: 100%;
            padding: 10px 16px;
            border: 1px solid #e0e0e0;
            border-radius: 6px;
            font-size: 0.95rem;
            color: #333;
            background-color: #fff;
            transition: all 0.2s;
            font-family: 'Roboto', sans-serif;
        }

        .form-input-custom:focus {
            outline: none;
            border-color: #1a237e;
            box-shadow: 0 0 0 3px rgba(26, 35, 126, 0.1);
        }

        .form-input-custom::placeholder {
            color: #aaa;
            font-weight: 400;
        }

        .form-select-custom {
            width: 100%;
            padding: 10px 16px;
            border: 1px solid #e0e0e0;
            border-radius: 6px;
            font-size: 0.95rem;
            color: #333;
            background-color: #fff;
            appearance: none;
            background-image: url('data:image/svg+xml;utf8,<svg fill="%23333333" height="24" viewBox="0 0 24 24" width="24" xmlns="http://www.w3.org/2000/svg"><path d="M7 10l5 5 5-5z"/><path d="M0 0h24v24H0z" fill="none"/></svg>');
            background-repeat: no-repeat;
            background-position-x: 98%;
            background-position-y: 50%;
        }

        .btn-cancel {
            background-color: #ffffff;
            color: #333333;
            border: 1px solid #cccccc;
            padding: 10px 24px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 500;
            font-size: 0.95rem;
            transition: background-color 0.2s;
        }

        .btn-cancel:hover {
            background-color: #f5f5f5;
        }

        .btn-save {
            background-color: #1a237e;
            color: white;
            border: none;
            padding: 10px 24px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 500;
            font-size: 0.95rem;
            transition: background-color 0.2s;
        }

        .btn-save:hover {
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
            <a href="index.php?page=estudiantes" class="nav-item active">
                <i class="ri-graduation-cap-line"></i>
                <span>Estudiantes</span>
            </a>
            <a href="index.php?page=admins" class="nav-item">
                <i class="ri-shield-user-line"></i>
                <span>Admin</span>
            </a>
        </nav>

        <!-- Main Content -->
        <main class="main-content">

            <!-- Page Header -->
            <div class="page-header-block">
                <h1 class="page-title">Gestión de Estudiantes</h1>
                <p class="page-description">Gestiona la información y matrícula de los estudiantes.</p>
            </div>

            <!-- Content Card -->
            <section class="crud-section">
                <div class="crud-header-custom">
                    <div class="crud-title-custom">
                        <i class="ri-user-follow-fill"></i> Estudiantes Matriculados
                    </div>
                    <button class="btn-primary" onclick="openModal()">
                        <i class="ri-user-add-line"></i> Nuevo Estudiante
                    </button>
                </div>

                <div class="filters-bar">
                    <input type="text" id="searchInput" class="search-input-full"
                        placeholder="Buscar por nombre o código..." onkeyup="filterTable()">
                    <select id="filterCareer" class="filter-select" onchange="filterTable()">
                        <option value="">Todas las Carreras</option>
                        <?php foreach ($escuelas as $escuela): ?>
                            <option value="<?php echo htmlspecialchars($escuela['school_name']); ?>">
                                <?php echo htmlspecialchars($escuela['school_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="list-container">
                    <table class="custom-table">
                        <thead>
                            <tr>
                                <th>Apellido Paterno</th>
                                <th>Apellido Materno</th>
                                <th>Nombres</th>
                                <th>Escuela</th>
                                <th>Semestre</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($estudiantes)): ?>
                                <tr>
                                    <td colspan="6" style="text-align: center; padding: 40px; color: #999;">
                                        <i class="ri-user-search-line"
                                            style="font-size: 2rem; display: block; margin-bottom: 10px;"></i>
                                        No hay estudiantes registrados.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($estudiantes as $estudiante): ?>
                                    <tr>
                                        <td class="text-strong">
                                            <?php echo htmlspecialchars($estudiante['apellido_paterno'] ?? ''); ?></td>
                                        <td class="text-strong">
                                            <?php echo htmlspecialchars($estudiante['apellido_materno'] ?? ''); ?></td>
                                        <td><?php echo htmlspecialchars($estudiante['nombres'] ?? ''); ?></td>
                                        <td>
                                            <span
                                                class="badge-career"><?php echo htmlspecialchars($estudiante['career']); ?></span>
                                        </td>
                                        <td style="text-align: center;">
                                            <span
                                                style="background: #e3f2fd; color: #1565c0; padding: 4px 10px; border-radius: 8px; font-size: 0.85rem; font-weight: 600;">
                                                <?php echo htmlspecialchars($estudiante['current_semester'] ?: 'N/A'); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="action-icons">
                                                <i class="ri-pencil-line action-icon"
                                                    onclick='openEditModal(<?php echo json_encode($estudiante); ?>)'
                                                    title="Editar"></i>
                                                <i class="ri-delete-bin-line action-icon delete"
                                                    onclick="deleteItem(<?php echo $estudiante['user_id']; ?>)"
                                                    title="Eliminar"></i>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>

        </main>
    </div>

    <!-- Modal Form Structure Matching Image -->
    <div id="estudianteModal" class="modal-overlay">
        <div class="modal modal-custom">

            <div class="modal-header-custom">
                <div class="modal-title-custom" id="modalTitle">Nuevo Estudiante</div>
                <div class="close-modal-custom" onclick="closeModal()">
                    <i class="ri-close-line"></i>
                </div>
            </div>

            <form action="index.php?page=estudiantes" method="POST" id="estudianteForm">
                <input type="hidden" name="action" id="formAction" value="create">
                <input type="hidden" name="id" id="estudianteId">
                <input type="hidden" name="user_id" id="userId">

                <div class="modal-body-custom" style="max-height: 65vh; overflow-y: auto;">

                    <!-- Datos Personales -->
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                        <div>
                            <label class="form-label-custom">Apellido Paterno *</label>
                            <input type="text" name="apellido_paterno" id="apellidoPaterno" class="form-input-custom"
                                placeholder="Ej. García" required>
                        </div>

                        <div>
                            <label class="form-label-custom">Apellido Materno *</label>
                            <input type="text" name="apellido_materno" id="apellidoMaterno" class="form-input-custom"
                                placeholder="Ej. López" required>
                        </div>
                    </div>

                    <div>
                        <label class="form-label-custom">Nombres *</label>
                        <input type="text" name="nombres" id="nombres" class="form-input-custom"
                            placeholder="Ej. María Elena" required>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                        <div>
                            <label class="form-label-custom">DNI *</label>
                            <input type="text" name="dni" id="dni" class="form-input-custom" placeholder="Ej. 72345678"
                                required maxlength="15">
                        </div>

                        <div>
                            <label class="form-label-custom">Código de Matrícula</label>
                            <input type="text" name="student_code" id="studentCode" class="form-input-custom"
                                placeholder="Ej. 2018000001">
                        </div>
                    </div>

                    <!-- Datos de Acceso -->
                    <div style="border-top: 1px solid #e0e0e0; padding-top: 15px; margin-top: 5px;">
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                            <div>
                                <label class="form-label-custom">Usuario *</label>
                                <input type="text" name="username" id="username" class="form-input-custom"
                                    placeholder="Ej. alumno" required>
                            </div>

                            <div>
                                <label class="form-label-custom">Contraseña</label>
                                <div style="position: relative;">
                                    <input type="password" name="password" id="password" class="form-input-custom"
                                        placeholder="********">
                                    <i class="ri-eye-line" id="togglePasswordIcon" onclick="togglePassword()"
                                        style="position: absolute; right: 14px; top: 50%; transform: translateY(-50%); color: #aaa; cursor: pointer;"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Datos de Contacto -->
                    <div style="border-top: 1px solid #e0e0e0; padding-top: 15px; margin-top: 5px;">
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                            <div>
                                <label class="form-label-custom">Email</label>
                                <input type="email" name="email" id="email" class="form-input-custom"
                                    placeholder="Ej. estudiante@unam.edu.pe">
                            </div>

                            <div>
                                <label class="form-label-custom">Teléfono</label>
                                <input type="text" name="telefono" id="telefono" class="form-input-custom"
                                    placeholder="Ej. 987654321" maxlength="20">
                            </div>
                        </div>

                        <div>
                            <label class="form-label-custom">Dirección</label>
                            <input type="text" name="direccion" id="direccion" class="form-input-custom"
                                placeholder="Ej. Av. Universitaria 123">
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 15px;">
                            <div>
                                <label class="form-label-custom">Distrito</label>
                                <input type="text" name="distrito" id="distrito" class="form-input-custom"
                                    placeholder="Ej. Juliaca">
                            </div>

                            <div>
                                <label class="form-label-custom">Provincia</label>
                                <input type="text" name="provincia" id="provincia" class="form-input-custom"
                                    placeholder="Ej. San Román">
                            </div>

                            <div>
                                <label class="form-label-custom">Departamento</label>
                                <input type="text" name="departamento" id="departamento" class="form-input-custom"
                                    placeholder="Ej. Puno">
                            </div>
                        </div>
                    </div>

                    <!-- Datos Académicos -->
                    <div style="border-top: 1px solid #e0e0e0; padding-top: 15px; margin-top: 5px;">
                        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 15px;">
                            <div>
                                <label class="form-label-custom">Carrera / Escuela *</label>
                                <select name="career" id="career" class="form-select-custom" required>
                                    <option value="">Seleccione...</option>
                                    <?php foreach ($escuelas as $escuela): ?>
                                        <option value="<?php echo htmlspecialchars($escuela['school_name']); ?>">
                                            <?php echo htmlspecialchars($escuela['school_name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div>
                                <label class="form-label-custom">Semestre Actual</label>
                                <select name="current_semester" id="currentSemester" class="form-select-custom">
                                    <option value="">Seleccione...</option>
                                    <option value="I">I</option>
                                    <option value="II">II</option>
                                    <option value="III">III</option>
                                    <option value="IV">IV</option>
                                    <option value="V">V</option>
                                    <option value="VI">VI</option>
                                    <option value="VII">VII</option>
                                    <option value="VIII">VIII</option>
                                    <option value="IX">IX</option>
                                    <option value="X">X (Último Semestre)</option>
                                    <option value="Egresado">Egresado</option>
                                </select>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="modal-footer-custom">
                    <button type="button" class="btn-cancel" onclick="closeModal()">Cancelar</button>
                    <button type="submit" class="btn-save">Guardar</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Delete Form -->
    <form id="deleteForm" method="POST" action="index.php?page=estudiantes" style="display: none;">
        <input type="hidden" name="action" value="delete">
        <input type="hidden" name="user_id" id="deleteUserId">
    </form>

    <!-- Confirm Delete Modal -->
    <div id="deleteModal" class="modal-overlay">
        <div class="modal">
            <div class="modal-confirm-content">
                <div class="modal-confirm-icon">
                    <i class="ri-error-warning-line" style="font-size: 3.5rem; color: #ff9800;"></i>
                </div>
                <h3 class="modal-confirm-title">¿Está seguro que desea eliminar este registro?</h3>
                <div class="modal-confirm-actions">
                    <button type="button" class="btn-cancel" onclick="closeDeleteModal()">Cancelar</button>
                    <button type="button" class="btn-save" onclick="confirmDelete()">Eliminar</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        let userIdToDelete = null;

        function deleteItem(userId) {
            userIdToDelete = userId;
            var modal = document.getElementById('deleteModal');
            modal.classList.add('show');
            modal.style.visibility = 'visible';
            modal.style.opacity = '1';
        }

        function closeDeleteModal() {
            var modal = document.getElementById('deleteModal');
            modal.classList.remove('show');
            setTimeout(() => {
                if (!modal.classList.contains('show')) {
                    modal.style.visibility = 'hidden';
                    modal.style.opacity = '0';
                }
            }, 300);
            userIdToDelete = null;
        }

        function confirmDelete() {
            if (userIdToDelete) {
                document.getElementById('deleteUserId').value = userIdToDelete;
                document.getElementById('deleteForm').submit();
            }
        }

        function openModal() {
            document.getElementById('estudianteForm').reset();
            document.getElementById('formAction').value = 'create';
            document.getElementById('modalTitle').innerText = 'Nuevo Estudiante';
            document.getElementById('estudianteId').value = '';
            document.getElementById('userId').value = '';

            document.getElementById('password').value = '';
            document.getElementById('password').type = 'password';
            document.getElementById('password').required = true;
            document.getElementById('password').placeholder = '********';

            var modal = document.getElementById('estudianteModal');
            modal.classList.add('show');
            modal.style.visibility = 'visible';
            modal.style.opacity = '1';
        }

        function openEditModal(estudiante) {
            document.getElementById('formAction').value = 'update';
            document.getElementById('modalTitle').innerText = 'Editar Estudiante';
            document.getElementById('estudianteId').value = estudiante.id;
            document.getElementById('userId').value = estudiante.user_id;

            // Datos personales
            document.getElementById('apellidoPaterno').value = estudiante.apellido_paterno || '';
            document.getElementById('apellidoMaterno').value = estudiante.apellido_materno || '';
            document.getElementById('nombres').value = estudiante.nombres || '';
            document.getElementById('dni').value = estudiante.dni || '';
            document.getElementById('studentCode').value = estudiante.student_code || '';

            // Datos de acceso
            document.getElementById('username').value = estudiante.username || '';
            document.getElementById('password').value = estudiante.password || '';
            document.getElementById('password').type = 'text';
            document.getElementById('password').required = false;
            document.getElementById('password').placeholder = 'Dejar en blanco para no cambiar';

            // Datos de contacto
            document.getElementById('email').value = estudiante.email || '';
            document.getElementById('telefono').value = estudiante.telefono || '';
            document.getElementById('direccion').value = estudiante.direccion || '';
            document.getElementById('distrito').value = estudiante.distrito || '';
            document.getElementById('provincia').value = estudiante.provincia || '';
            document.getElementById('departamento').value = estudiante.departamento || '';

            // Datos académicos
            document.getElementById('career').value = estudiante.career || '';
            document.getElementById('currentSemester').value = estudiante.current_semester || '';

            var modal = document.getElementById('estudianteModal');
            modal.classList.add('show');
            modal.style.visibility = 'visible';
            modal.style.opacity = '1';
        }

        function togglePassword() {
            var passwordInput = document.getElementById('password');
            if (passwordInput.type === "password") {
                passwordInput.type = "text";
            } else {
                passwordInput.type = "password";
            }
        }

        function closeModal() {
            var modal = document.getElementById('estudianteModal');
            modal.classList.remove('show');
            setTimeout(() => {
                if (!modal.classList.contains('show')) {
                    modal.style.visibility = 'hidden';
                    modal.style.opacity = '0';
                }
            }, 300);
        }


        function filterTable() {
            var searchInput = document.getElementById('searchInput').value.toLowerCase();
            var filterCareer = document.getElementById('filterCareer').value.toLowerCase();
            var table = document.querySelector('.custom-table tbody');
            var rows = table.getElementsByTagName('tr');

            for (var i = 0; i < rows.length; i++) {
                var row = rows[i];

                // Skip empty state row
                if (row.querySelector('td[colspan]')) {
                    continue;
                }

                var apellidoPaterno = row.cells[0].textContent.toLowerCase();
                var apellidoMaterno = row.cells[1].textContent.toLowerCase();
                var nombres = row.cells[2].textContent.toLowerCase();
                var career = row.cells[3].textContent.toLowerCase();

                var matchesSearch = apellidoPaterno.includes(searchInput) ||
                    apellidoMaterno.includes(searchInput) ||
                    nombres.includes(searchInput);
                var matchesFilter = filterCareer === '' || career.includes(filterCareer);

                if (matchesSearch && matchesFilter) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            }
        }

        window.onclick = function (event) {
            var estudianteModal = document.getElementById('estudianteModal');
            var deleteModal = document.getElementById('deleteModal');
            if (event.target == estudianteModal) {
                closeModal();
            }
            if (event.target == deleteModal) {
                closeDeleteModal();
            }
        }
    </script>
</body>

</html>