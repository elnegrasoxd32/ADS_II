<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Asesores - SIGGT</title>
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
            min-width: 150px;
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

        .badge-dept {
            background-color: #f3e5f5;
            color: #7b1fa2;
            padding: 4px 10px;
            border-radius: 4px;
            font-size: 0.8rem;
            font-weight: 600;
            display: inline-block;
        }

        .badge-type {
            padding: 4px 10px;
            border-radius: 4px;
            font-size: 0.75rem;
            font-weight: 600;
            display: inline-block;
            text-transform: uppercase;
        }

        .type-nombrado {
            background-color: #e3f2fd;
            color: #1565c0;
        }

        .type-contratado {
            background-color: #fff3e0;
            color: #ef6c00;
        }

        .type-visitante {
            background-color: #e8f5e9;
            color: #2e7d32;
        }

        .type-otro {
            background-color: #f5f5f5;
            color: #757575;
        }

        .badge-status {
            display: inline-block;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            margin-right: 8px;
        }

        .status-active {
            background-color: #4caf50;
        }

        .status-busy {
            background-color: #ff9800;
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
            max-width: 500px !important;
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
            padding: 0 30px 20px 30px;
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

        /* Form Controls customized */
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

        .form-textarea-custom {
            width: 100%;
            padding: 10px 16px;
            border: 1px solid #e0e0e0;
            border-radius: 6px;
            font-size: 0.95rem;
            color: #333;
            background-color: #fff;
            font-family: 'Roboto', sans-serif;
            resize: vertical;
            min-height: 80px;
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
            <a href="index.php?page=asesores" class="nav-item active">
                <i class="ri-slideshow-line"></i>
                <span>Gestionar<br>Asesores</span>
            </a>
            <a href="index.php?page=estudiantes" class="nav-item">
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
                <h1 class="page-title">Gestión de Asesores</h1>
                <p class="page-description">Supervisa y asigna asesores para proyectos de tesis.</p>
            </div>

            <!-- Content Card -->
            <section class="crud-section">
                <div class="crud-header-custom">
                    <div class="crud-title-custom">
                        <i class="ri-team-line"></i> Asesores Académicos
                    </div>
                    <!-- Trigger Modal -->
                    <button class="btn-primary" onclick="openModal()">
                        <i class="ri-user-add-line"></i> Nuevo Asesor
                    </button>
                </div>

                <div class="filters-bar">
                    <input type="text" id="searchInput" class="search-input-full"
                        placeholder="Buscar por nombre o DNI..." onkeyup="filterTable()">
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
                                <th>Nombre Completo</th>
                                <th>Especialidad</th>
                                <th>Escuela/Dpto.</th>
                                <th>Tipo</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($asesores)): ?>
                                <tr>
                                    <td colspan="6" style="text-align: center; padding: 40px; color: #999;">No hay asesores
                                        registrados.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($asesores as $asesor): ?>
                                    <tr>
                                        <td class="text-strong"><?php echo htmlspecialchars($asesor['full_name']); ?></td>
                                        <td><?php echo htmlspecialchars($asesor['specialty']); ?></td>
                                        <td>
                                            <span
                                                class="badge-dept"><?php echo htmlspecialchars($asesor['department']); ?></span>
                                        </td>
                                        <td>
                                            <?php
                                            $advisorType = $asesor['advisor_type'] ?? 'contratado';
                                            $typeClass = 'type-contratado';
                                            $typeLabel = strtoupper($advisorType);
                                            
                                            if ($advisorType === 'nombrado') {
                                                $typeClass = 'type-nombrado';
                                            } elseif ($advisorType === 'contratado') {
                                                $typeClass = 'type-contratado';
                                            } elseif ($advisorType === 'visitante') {
                                                $typeClass = 'type-visitante';
                                            } elseif ($advisorType === 'otro') {
                                                $typeClass = 'type-otro';
                                            }
                                            ?>
                                            <span class="badge-type <?php echo $typeClass; ?>"><?php echo $typeLabel; ?></span>
                                        </td>
                                        <td>
                                            <span
                                                class="badge-status <?php echo ($asesor['status'] == 'active' ? 'status-active' : 'status-busy'); ?>"></span>
                                            <?php echo ($asesor['status'] == 'active' ? 'Disponible' : 'Ocupado'); ?>
                                        </td>
                                        <td>
                                            <div class="action-icons">
                                                <i class="ri-pencil-line action-icon"
                                                    onclick='openEditModal(<?php echo json_encode($asesor); ?>)'
                                                    title="Editar"></i>
                                                <i class="ri-delete-bin-line action-icon delete"
                                                    onclick="deleteItem(<?php echo $asesor['user_id']; ?>)"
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
    <div id="asesorModal" class="modal-overlay">
        <div class="modal modal-custom">

            <div class="modal-header-custom">
                <div class="modal-title-custom" id="modalTitle">Nuevo Asesor</div>
                <div class="close-modal-custom" onclick="closeModal()">
                    <i class="ri-close-line"></i>
                </div>
            </div>

            <form action="index.php?page=asesores" method="POST" id="asesorForm">
                <input type="hidden" name="action" id="formAction" value="create">
                <input type="hidden" name="id" id="asesorId">
                <input type="hidden" name="user_id" id="userId">

                <div class="modal-body-custom">

                    <div>
                        <label class="form-label-custom">Nombre Completo</label>
                        <input type="text" name="full_name" id="fullName" class="form-input-custom"
                            placeholder="Ej. Dr. Carlos Ruiz" required>
                    </div>

                    <div>
                        <label class="form-label-custom">Correo Electrónico</label>
                        <input type="email" name="email" id="email" class="form-input-custom"
                            placeholder="Ej. carlos.ruiz@unam.edu.pe" required>
                    </div>

                    <div>
                        <label class="form-label-custom">Usuario / DNI</label>
                        <input type="text" name="username" id="username" class="form-input-custom"
                            placeholder="Ej. 102030" required>
                    </div>

                    <div>
                        <label class="form-label-custom">Carrera Profesional</label>
                        <select name="department" id="department" class="form-select-custom" required>
                            <option value="">Seleccione...</option>
                            <?php foreach ($escuelas as $escuela): ?>
                                <option value="<?php echo htmlspecialchars($escuela['school_name']); ?>">
                                    <?php echo htmlspecialchars($escuela['school_name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div>
                        <label class="form-label-custom">Tipo de Asesor</label>
                        <select name="advisor_type" id="advisorType" class="form-select-custom" required>
                            <option value="">Seleccione...</option>
                            <option value="nombrado">Nombrado</option>
                            <option value="contratado">Contratado</option>
                            <option value="visitante">Visitante</option>
                            <option value="otro">Otro</option>
                        </select>
                    </div>

                    <div>
                        <label class="form-label-custom">Especialidad</label>
                        <textarea name="specialty" id="specialty" class="form-textarea-custom"
                            placeholder="Ej. Inteligencia Artificial, Bases de Datos..."></textarea>
                    </div>

                    <div>
                        <label class="form-label-custom">Contraseña</label>
                        <div style="position: relative;">
                            <input type="password" name="password" id="password" class="form-input-custom"
                                placeholder="********">
                            <i class="ri-eye-line" onclick="togglePassword()"
                                style="position: absolute; right: 14px; top: 50%; transform: translateY(-50%); color: #aaa; cursor: pointer;"></i>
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
    <form id="deleteForm" method="POST" action="index.php?page=asesores" style="display: none;">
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
            document.getElementById('asesorForm').reset();
            document.getElementById('formAction').value = 'create';
            document.getElementById('modalTitle').innerText = 'Nuevo Asesor';
            document.getElementById('asesorId').value = '';
            document.getElementById('userId').value = '';

            document.getElementById('password').value = '';
            document.getElementById('password').type = 'password';
            document.getElementById('password').required = true;
            document.getElementById('password').placeholder = '********';

            var modal = document.getElementById('asesorModal');
            modal.classList.add('show');
            modal.style.visibility = 'visible';
            modal.style.opacity = '1';
        }

        function openEditModal(asesor) {
            document.getElementById('formAction').value = 'update';
            document.getElementById('modalTitle').innerText = 'Editar Asesor';
            document.getElementById('asesorId').value = asesor.id;
            document.getElementById('userId').value = asesor.user_id;
            document.getElementById('fullName').value = asesor.full_name;
            document.getElementById('email').value = asesor.email || '';
            document.getElementById('username').value = asesor.username;
            document.getElementById('department').value = asesor.department;
            document.getElementById('advisorType').value = asesor.advisor_type || 'contratado';
            document.getElementById('specialty').value = asesor.specialty;

            document.getElementById('password').value = asesor.password;
            document.getElementById('password').type = 'text';
            document.getElementById('password').required = true;
            document.getElementById('password').placeholder = '********';

            var modal = document.getElementById('asesorModal');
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
            var modal = document.getElementById('asesorModal');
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

                if (row.querySelector('td[colspan]')) {
                    continue;
                }

                var fullName = row.cells[0].textContent.toLowerCase();
                var username = row.cells[1].textContent.toLowerCase();
                var department = row.cells[2].textContent.toLowerCase();

                var matchesSearch = fullName.includes(searchInput) || username.includes(searchInput) || department.includes(searchInput);
                var matchesFilter = filterCareer === '' || department.includes(filterCareer);

                if (matchesSearch && matchesFilter) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            }
        }

        window.onclick = function (event) {
            var asesorModal = document.getElementById('asesorModal');
            var deleteModal = document.getElementById('deleteModal');
            if (event.target == asesorModal) {
                closeModal();
            }
            if (event.target == deleteModal) {
                closeDeleteModal();
            }
        }
    </script>
</body>

</html>