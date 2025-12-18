<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIGGT</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/login.css">
</head>
<body class="login-body">
    
    <div class="login-container">
        <!-- Login Card -->
        <article class="login-card">
            <div class="logo-container">
                <img src="img/logo.png" alt="Logo Universidad" class="logo-img">
            </div>
            
            <div class="university-text">
                Universidad Nacional de Moquegua
            </div>
            
            <h1 class="login-heading">Sistema de Gestión de Grados y Títulos</h1>
            
            <form class="login-form" action="index.php?page=auth" method="POST">
                
                <div class="input-group">
                    <label for="username">Usuario</label>
                    <div class="input-wrapper">
                        <input type="text" id="username" name="username" placeholder="Ingrese su DNI" required autocomplete="username">
                    </div>
                </div>
                
                <div class="input-group">
                    <label for="password">Clave</label>
                    <div class="input-wrapper">
                        <input type="password" id="password" name="password" placeholder="********" required autocomplete="current-password">
                        <div class="toggle-password-wrapper" onclick="togglePassword()" title="Mostrar/Ocultar contraseña">
                            <i class="fas fa-eye" id="toggleIcon"></i>
                        </div>
                    </div>
                </div>

                <?php if(isset($error)): ?>
                    <p class="error-msg"><i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?></p>
                <?php endif; ?>

                <button type="submit" class="btn-login">
                    Ingresar
                </button>

                <div class="forgot-container">
                    <a href="#" class="forgot-pass">Olvidé mi contraseña</a>
                </div>
            </form>
        </article>

        <!-- Directorio Information Card -->
        <aside class="info-card">
            <header class="info-header">
                <h2>Directorio Telefónico</h2>
            </header>
            <div class="directory-table">
                <div class="table-header">
                    <div class="th-1">Tienes duda sobre...</div>
                    <div class="th-2">Comunicate con:</div>
                </div>
                
                <!-- Row 1: Grados y Títulos -->
                <div class="table-row">
                    <div class="col-1">
                        <ul class="duda-list">
                            <li>¿Cómo iniciar el trámite de bachiller?</li>
                            <li>¿Requisitos para obtener el título profesional?</li>
                            <li>¿Consultas sobre estado de expedientes?</li>
                            <li>¿Dudas sobre el registro de proyectos de tesis?</li>
                            <li>¿Cronograma de sustentaciones?</li>
                        </ul>
                    </div>
                    <div class="col-2 contact-info">
                        <strong>Unidad de Grados y Títulos</strong>
                        <p>grados@unam.edu.pe</p>
                        <p>ANEXO 405</p>
                        <p>Celular: 953967519</p>
                    </div>
                </div>

                <!-- Row 2: Biblioteca -->
                <div class="table-row">
                    <div class="col-1">
                        <ul class="duda-list">
                            <li>¿Cómo subir mi tesis al repositorio institucional?</li>
                            <li>¿Trámite de constancia de no adeudo de libros?</li>
                        </ul>
                    </div>
                    <div class="col-2 contact-info">
                        <strong>Biblioteca Central / Repositorio</strong>
                        <p>Sede Moquegua: 964611430</p>
                        <p>Filial Ilo: 989885105</p>
                    </div>
                </div>

                <!-- Row 3: Escuelas -->
                <div class="table-row">
                    <div class="col-1">
                        <ul class="duda-list">
                            <li>¿Designación de Asesores y Jurados?</li>
                            <li>¿Revisión de plan de tesis?</li>
                        </ul>
                    </div>
                    <div class="col-2 contact-info">
                        <strong>Con tu Escuela Profesional:</strong>
                        <ul class="escuela-list">
                            <li>Gestión Pública y Desarrollo Social: 945650478</li>
                            <li>Ingeniería de Minas: 945647065</li>
                            <li>Ingeniería Agroindustrial: 945647154</li>
                            <li>Ingeniería Civil: 923284699</li>
                            <li>Ingeniería de Sistemas e Informática: 945649560</li>
                            <li>Ingeniería Ambiental: 945647792</li>
                        </ul>
                    </div>
                </div>
            </div>
        </aside>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleIcon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }
    </script>
</body>
</html>