<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Escuelas - SIGGT</title>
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

        .school-name {
            font-weight: 500;
            color: #d35400;
            /* Distinct orange/brown color */
        }

        .badge-user {
            background-color: #e3f2fd;
            color: #1565c0;
            padding: 4px 10px;
            border-radius: 4px;
            font-size: 0.8rem;
            font-weight: 600;
            display: inline-block;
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

        /* Custom Modal overrides to match image */
        .modal-overlay {
            z-index: 9999;
            /* Ensure high z-index */
            background-color: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(2px);
        }

        .modal-custom {
            /* Extends .modal from style.css but adds specific sizing/radius */
            max-width: 550px !important;
            width: 95% !important;
            border-radius: 12px !important;
            padding: 0 !important;
            /* Reset padding to handle inner structure */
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
            gap: 18px;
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
            margin-bottom: 8px;
            color: #444;
            font-weight: 500;
            font-size: 0.9rem;
        }

        .form-input-custom {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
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

        .filter-select {
            padding: 10px 15px;
            border: 1px solid #e0e0e0;
            border-radius: 6px;
            font-size: 0.9rem;
            color: #555;
            background-color: #f9f9f9;
            min-width: 180px;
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
            <a href="index.php?page=escuelas" class="nav-item active">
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
                <h1 class="page-title">Gestión de Escuelas</h1>
                <p class="page-description">Administra las Escuelas Profesionales de la universidad.</p>
            </div>

            <!-- Content Card -->
            <section class="crud-section">
                <div class="crud-header-custom">
                    <div class="crud-title-custom">
                        <i class="ri-building-4-fill"></i> Escuelas Registradas
                    </div>
                    <!-- Trigger Modal -->
                    <button class="btn-primary" onclick="openModal()">
                        <i class="ri-add-line"></i> Nueva Escuela
                    </button>
                </div>

                <div class="filters-bar">
                    <input type="text" id="searchInput" class="search-input-full"
                        placeholder="Buscar por nombre o usuario..." onkeyup="filterTable()">
                    <select id="filterFaculty" class="filter-select" onchange="filterTable()">
                        <option value="">Todas las Facultades</option>
                        <option value="Facultad de Ingeniería">Facultad de Ingeniería</option>
                        <option value="Facultad de Ciencias">Facultad de Ciencias</option>
                        <option value="Facultad de Ciencias Económicas">Facultad de Ciencias Económicas</option>
                        <option value="Facultad de Derecho">Facultad de Derecho</option>
                        <option value="Facultad de Medicina">Facultad de Medicina</option>
                        <option value="Facultad de Educación">Facultad de Educación</option>
                        <option value="Facultad de Arquitectura">Facultad de Arquitectura</option>
                    </select>
                </div>

                <div class="list-container">
                    <table class="custom-table">
                        <thead>
                            <tr>
                                <th>Nombre de la Escuela</th>
                                <th>Facultad</th>
                                <th>Código/Usuario</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($escuelas)): ?>
                                <tr>
                                    <td colspan="4" style="text-align: center; padding: 40px;">No hay escuelas registradas.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($escuelas as $escuela): ?>
                                    <tr>
                                        <td class="school-name">
                                            <?php echo htmlspecialchars($escuela['school_name']); ?>
                                        </td>
                                        <td><?php echo htmlspecialchars($escuela['faculty']); ?></td>
                                        <td>
                                            <span
                                                class="badge-user"><?php echo strtoupper(htmlspecialchars($escuela['username'])); ?></span>
                                            <div style="font-size: 0.75rem; color: #999; margin-top: 2px;">
                                                <?php echo strtolower($escuela['username']); ?>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="action-icons">
                                                <i class="ri-pencil-line action-icon"
                                                    onclick='openEditModal(<?php echo json_encode($escuela); ?>)'
                                                    title="Editar"></i>
                                                <i class="ri-delete-bin-line action-icon delete"
                                                    onclick="deleteItem(<?php echo $escuela['user_id']; ?>)"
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

    <!-- Modal Form Structure Using System Overlay but Custom Content -->
    <div id="schoolModal" class="modal-overlay">
        <!-- "modal" class from style.css + "modal-custom" for our overrides -->
        <div class="modal modal-custom">

            <div class="modal-header-custom">
                <div class="modal-title-custom" id="modalTitle">Nueva Escuela</div>
                <div class="close-modal-custom" onclick="closeModal()">
                    <i class="ri-close-line"></i>
                </div>
            </div>

            <form action="index.php?page=escuelas" method="POST" id="schoolForm">
                <input type="hidden" name="action" id="formAction" value="create">
                <input type="hidden" name="id" id="schoolId">
                <input type="hidden" name="user_id" id="userId">

                <div class="modal-body-custom">

                    <div>
                        <label class="form-label-custom">Nombre de la Escuela</label>
                        <input type="text" name="school_name" id="schoolName" class="form-input-custom"
                            placeholder="Ej. Ingeniería de Sistemas e Informática" required>
                    </div>

                    <div>
                        <label class="form-label-custom">Facultad</label>
                        <select name="faculty" id="faculty" class="form-input-custom" required>
                            <option value="">Seleccione...</option>
                            <option value="Facultad de Ingeniería">Facultad de Ingeniería</option>
                            <option value="Facultad de Ciencias">Facultad de Ciencias</option>
                            <option value="Facultad de Ciencias Económicas">Facultad de Ciencias Económicas</option>
                            <option value="Facultad de Derecho">Facultad de Derecho</option>
                            <option value="Facultad de Medicina">Facultad de Medicina</option>
                            <option value="Facultad de Educación">Facultad de Educación</option>
                            <option value="Facultad de Arquitectura">Facultad de Arquitectura</option>
                        </select>
                    </div>

                    <div>
                        <label class="form-label-custom">Correo Electrónico</label>
                        <input type="email" name="email" id="email" class="form-input-custom"
                            placeholder="Ej. escuela.sistemas@unam.edu.pe" required>
                    </div>

                    <div>
                        <label class="form-label-custom">Teléfono</label>
                        <input type="text" name="telefono" id="telefono" class="form-input-custom"
                            placeholder="Ej. 987654321">
                    </div>

                    <div>
                        <label class="form-label-custom">Usuario / Siglas</label>
                        <input type="text" name="username" id="username" class="form-input-custom"
                            placeholder="Ej. EPISI" required>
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
    <form id="deleteForm" method="POST" action="index.php?page=escuelas" style="display: none;">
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
            // Reset form for Create
            document.getElementById('schoolForm').reset();
            document.getElementById('formAction').value = 'create';
            document.getElementById('modalTitle').innerText = 'Nueva Escuela';
            document.getElementById('schoolId').value = '';
            document.getElementById('userId').value = '';

            document.getElementById('password').value = '';
            document.getElementById('password').type = 'password';
            document.getElementById('password').required = true;
            document.getElementById('password').placeholder = '********';

            var modal = document.getElementById('schoolModal');
            modal.classList.add('show');
            modal.style.visibility = 'visible';
            modal.style.opacity = '1';
        }

        function openEditModal(school) {
            // Populate form for Edit
            document.getElementById('formAction').value = 'update';
            document.getElementById('modalTitle').innerText = 'Editar Escuela';
            document.getElementById('schoolId').value = school.id;
            document.getElementById('userId').value = school.user_id;
            document.getElementById('schoolName').value = school.school_name;
            document.getElementById('faculty').value = school.faculty;
            document.getElementById('email').value = school.email || '';
            document.getElementById('telefono').value = school.telefono || '';

            document.getElementById('username').value = school.username;

            document.getElementById('password').value = school.password;
            document.getElementById('password').type = 'text';
            document.getElementById('password').required = true;
            document.getElementById('password').placeholder = '********';

            var modal = document.getElementById('schoolModal');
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
            var modal = document.getElementById('schoolModal');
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
            var filterFaculty = document.getElementById('filterFaculty').value.toLowerCase();
            var table = document.querySelector('.custom-table tbody');
            var rows = table.getElementsByTagName('tr');

            for (var i = 0; i < rows.length; i++) {
                var row = rows[i];

                if (row.querySelector('td[colspan]')) {
                    continue;
                }

                var schoolName = row.cells[0].textContent.toLowerCase();
                var faculty = row.cells[1].textContent.toLowerCase();
                var username = row.cells[2].textContent.toLowerCase();

                var matchesSearch = schoolName.includes(searchInput) || faculty.includes(searchInput) || username.includes(searchInput);
                var matchesFilter = filterFaculty === '' || faculty.includes(filterFaculty);

                if (matchesSearch && matchesFilter) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            }
        }

        // Close when clicking outside
        window.onclick = function (event) {
            var schoolModal = document.getElementById('schoolModal');
            var deleteModal = document.getElementById('deleteModal');
            if (event.target == schoolModal) {
                closeModal();
            }
            if (event.target == deleteModal) {
                closeDeleteModal();
            }
        }
    </script>
</body>

</html>