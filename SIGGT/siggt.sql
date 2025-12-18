-- Base de datos para el Sistema de Gestión de Grados y Títulos (SIGGT)
DROP DATABASE IF EXISTS siggt;
CREATE DATABASE IF NOT EXISTS siggt;
USE siggt;

-- Tabla de Usuarios Principales (Login y Roles)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL, -- Se recomienda hash en producción
    role ENUM('admin', 'student', 'advisor', 'jury', 'school') NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de Estudiantes (Detalles específicos)
CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    student_code VARCHAR(20) NOT NULL UNIQUE, -- Código de matrícula
    apellido_paterno VARCHAR(50) NOT NULL,
    apellido_materno VARCHAR(50) NOT NULL,
    nombres VARCHAR(100) NOT NULL,
    dni VARCHAR(15) NOT NULL UNIQUE,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    telefono VARCHAR(20),
    direccion VARCHAR(255),
    distrito VARCHAR(100),
    provincia VARCHAR(100),
    departamento VARCHAR(100),
    career VARCHAR(100) NOT NULL, -- Escuela Profesional
    current_semester VARCHAR(10),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Tabla de Asesores (Docentes)
CREATE TABLE advisors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    specialty VARCHAR(100),
    department VARCHAR(100), -- Escuela o Departamento
    advisor_type ENUM('nombrado', 'contratado', 'visitante', 'otro') DEFAULT 'contratado', -- Tipo de asesor
    email VARCHAR(100),
    telefono VARCHAR(20),
    status ENUM('active', 'inactive') DEFAULT 'active',
    username VARCHAR(50),
    password VARCHAR(255),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Tabla de Escuelas (Directores de Escuela)
CREATE TABLE schools (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    school_name VARCHAR(100) NOT NULL,
    faculty VARCHAR(100),
    email VARCHAR(100),
    telefono VARCHAR(20),
    username VARCHAR(50),
    password VARCHAR(255),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Tabla de Solicitudes (Trámites FUT)
-- Tabla de Solicitudes (Trámites FUT)
CREATE TABLE requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    request_type VARCHAR(50) NOT NULL, -- Ej: 'Inicio de Trámite', 'Designación de Asesor'
    status ENUM('pending', 'in_review', 'approved', 'rejected', 'observed') DEFAULT 'pending',
    -- Estados:
    -- 'pending': Solicitud enviada, esperando revisión
    -- 'in_review': En proceso de revisión por la escuela
    -- 'approved': Solicitud aprobada
    -- 'rejected': Solicitud rechazada (legacy, ya no se usa)
    -- 'observed': Solicitud con observaciones (requiere corrección del estudiante)
    submission_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    review_date DATETIME NULL,
    details JSON, -- Almacena campos específicos del formulario (tema, línea, asesores propuestos, etc.)
    observation TEXT, -- Observaciones del revisor (Escuela) en caso de observación
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
);

-- Tabla de Documentos Adjuntos (Soporte para revisión de FUT y requisitos)
CREATE TABLE request_documents (
    id INT AUTO_INCREMENT PRIMARY KEY,
    request_id INT NOT NULL,
    document_type VARCHAR(100) NOT NULL, -- Ej: 'FUT', 'Copia DNI', 'Certificado de Estudios', 'Recibo de Pago'
    file_path VARCHAR(255) NOT NULL, -- Ruta relativa al archivo en el servidor
    original_name VARCHAR(255), -- Nombre original del archivo subido
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (request_id) REFERENCES requests(id) ON DELETE CASCADE
);

-- Tabla de Designaciones (Vínculo Tesis)
-- Se crea cuando se aprueba una solicitud de 'Designación de Asesor'
CREATE TABLE designations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    request_id INT, -- Referencia a la solicitud de origen
    student_id INT NOT NULL,
    advisor_id INT NOT NULL,
    thesis_topic VARCHAR(255) NOT NULL,
    status ENUM('pending_acceptance', 'active', 'completed', 'cancelled') DEFAULT 'pending_acceptance',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (request_id) REFERENCES requests(id),
    FOREIGN KEY (student_id) REFERENCES students(id),
    FOREIGN KEY (advisor_id) REFERENCES advisors(id)
);

-- Tabla del Tablero Kanban (Seguimiento de Tesis)
CREATE TABLE kanban_tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    designation_id INT NOT NULL,
    title VARCHAR(100) NOT NULL,
    description TEXT,
    status ENUM('todo', 'in_progress', 'review', 'done') DEFAULT 'todo',
    created_by INT NOT NULL, -- user_id de quien creó la tarea (alumno o asesor)
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (designation_id) REFERENCES designations(id)
);

-- Tabla de Notificaciones
CREATE TABLE notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL, -- A quién se le notifica
    title VARCHAR(100) NOT NULL,
    message TEXT NOT NULL,
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    link VARCHAR(255) DEFAULT NULL, -- Enlace opcional a donde dirige la notif
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Insertar Datos de Prueba (Seeders)

-- 1. Admin
INSERT INTO users (username, password, role, full_name) VALUES 
('admin', 'admin123', 'admin', 'Administrador Principal');

-- 2. Estudiante Demo (Superuser)
INSERT INTO users (username, password, role, full_name, email) VALUES 
('alumno', 'alumno123', 'student', 'Nestor Camina Mamani', 'nestor.camina@unam.edu.pe');

SET @student_user_id = LAST_INSERT_ID();

INSERT INTO students (
    user_id, 
    student_code, 
    apellido_paterno, 
    apellido_materno, 
    nombres, 
    dni, 
    username, 
    password, 
    email,
    telefono,
    direccion,
    distrito,
    provincia,
    departamento,
    career
) VALUES (
    @student_user_id, 
    '2018000001', 
    'Camma', 
    'Mamani', 
    'Nestor', 
    '72345678', 
    'nestor', 
    '123',
    'nestor.camina@unam.edu.pe',
    '987654321',
    'Av. Universitaria 123',
    'Ilo',
    'Ilo',
    'Moquegua',
    'Ingeniería de Sistemas e Informática'
);

-- 3. Asesor Demo (Superac)
INSERT INTO users (username, password, role, full_name) VALUES 
('asesor', 'asesor123', 'advisor', 'Super Asesor Docente');

SET @advisor_user_id = LAST_INSERT_ID();

INSERT INTO advisors (user_id, specialty, department, username, password) VALUES 
(@advisor_user_id, 'Inteligencia Artificial', 'Ingeniería de Sistemas', 'asesor', 'asesor123');

-- 120 (Line reference)

-- 4. Escuelas (Datos Reales según requerimiento)
-- Escuela 1: Ingeniería de Sistemas e Informática (EPISI)
INSERT INTO users (username, password, role, full_name) VALUES 
('episi', '123', 'school', 'Ingeniería de Sistemas e Informática');
SET @user_id_episi = LAST_INSERT_ID();
INSERT INTO schools (user_id, school_name, faculty, username, password) VALUES 
(@user_id_episi, 'Ingeniería de Sistemas e Informática', 'Facultad de Ingeniería', 'EPISI', '123');

-- Escuela 2: Ingeniería Civil (EPIC)
INSERT INTO users (username, password, role, full_name) VALUES 
('epic', '123', 'school', 'Ingeniería Civil');
SET @user_id_epic = LAST_INSERT_ID();
INSERT INTO schools (user_id, school_name, faculty, username, password) VALUES 
(@user_id_epic, 'Ingeniería Civil', 'Facultad de Ingeniería', 'EPIC', '123');

-- Escuela 3: Ingeniería de Minas (EPIM)
INSERT INTO users (username, password, role, full_name) VALUES 
('epim', '123', 'school', 'Ingeniería de Minas');
SET @user_id_epim = LAST_INSERT_ID();
INSERT INTO schools (user_id, school_name, faculty, username, password) VALUES 
(@user_id_epim, 'Ingeniería de Minas', 'Facultad de Ingeniería', 'EPIM', '123');

-- Escuela 4: Ingeniería Agroindustrial (EPIAG)
INSERT INTO users (username, password, role, full_name) VALUES 
('epiag', '123', 'school', 'Ingeniería Agroindustrial');
SET @user_id_epiag = LAST_INSERT_ID();
INSERT INTO schools (user_id, school_name, faculty, username, password) VALUES 
(@user_id_epiag, 'Ingeniería Agroindustrial', 'Facultad de Ingeniería', 'EPIAG', '123');

-- Escuela 5: Ingeniería Ambiental (EPIAM)
INSERT INTO users (username, password, role, full_name) VALUES 
('epiam', '123', 'school', 'Ingeniería Ambiental');
SET @user_id_epiam = LAST_INSERT_ID();
INSERT INTO schools (user_id, school_name, faculty, username, password) VALUES 
(@user_id_epiam, 'Ingeniería Ambiental', 'Facultad de Ingeniería', 'EPIAM', '123');

-- Escuela 6: Gestión Pública y Desarrollo Social (EPGP)
INSERT INTO users (username, password, role, full_name) VALUES 
('epgp', '123', 'school', 'Gestión Pública y Desarrollo Social');
SET @user_id_epgp = LAST_INSERT_ID();
INSERT INTO schools (user_id, school_name, faculty, username, password) VALUES 
(@user_id_epgp, 'Gestión Pública y Desarrollo Social', 'Facultad de Ciencias Jurídicas', 'EPGP', '123');

-- ============================================
-- DATOS DE EJEMPLO: SOLICITUDES (Opcional - Para testing)
-- ============================================

-- Ejemplo 1: Solicitud de Inicio de Trámite (Bachiller) - Pendiente
-- INSERT INTO requests (student_id, request_type, status, details) VALUES 
-- (1, 'Inicio de Trámite', 'pending', JSON_OBJECT(
--     'comprobante_numero', 'COMP-001',
--     'fecha_pago', '2025-12-15',
--     'doc_identity', '72345678',
--     'razon_social', 'Nestor Camma Mamani',
--     'tema_investigacion', 'Sistema de Gestión de Tesis',
--     'linea_investigacion', 'Ingeniería de Software'
-- ));

-- Ejemplo 2: Solicitud de Designación de Asesor - Observado
-- INSERT INTO requests (student_id, request_type, status, details) VALUES 
-- (1, 'Designación de Asesor', 'observed', JSON_OBJECT(
--     'comprobante_numero', 'COMP-002',
--     'fecha_pago', '2025-12-16',
--     'modalidad_designacion', 'propuesta',
--     'asesores_propuestos', JSON_ARRAY(1),
--     'tema_tesis', 'Sistema Web para Gestión de Proyectos de Tesis',
--     'fundamentacion', 'Solicito la designación del asesor propuesto por su experiencia en desarrollo web.',
--     'observation', 'Por favor, amplíe la fundamentación explicando la relación del tema con su carrera.',
--     'observation_date', NOW()
-- ));

-- Ejemplo 3: Solicitud de Designación de Asesor - Aprobada
-- INSERT INTO requests (student_id, request_type, status, details, review_date) VALUES 
-- (1, 'Designación de Asesor', 'approved', JSON_OBJECT(
--     'comprobante_numero', 'COMP-003',
--     'fecha_pago', '2025-12-17',
--     'modalidad_designacion', 'escuela',
--     'tema_tesis', 'Implementación de Inteligencia Artificial en Sistemas de Seguridad',
--     'fundamentacion', 'Propongo este tema porque está alineado con mi línea de investigación.',
--     'asesores_designados', JSON_ARRAY(1),
--     'fecha_designacion', NOW()
-- ), NOW());

-- ============================================
-- TABLAS ADICIONALES
-- ============================================

-- Tabla de Mensajes (Chat)
CREATE TABLE messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sender_id INT NOT NULL,
    receiver_id INT NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    is_read BOOLEAN DEFAULT FALSE,
    FOREIGN KEY (sender_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (receiver_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Tabla de Jurados (Para información específica si se requiere, además de users)
CREATE TABLE juries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    specialty VARCHAR(100),
    email VARCHAR(100),
    telefono VARCHAR(20),
    username VARCHAR(50),
    password VARCHAR(255),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ============================================
-- SCRIPTS DE MIGRACIÓN (Para bases de datos existentes)
-- ============================================

-- 1. Agregar columna advisor_type a advisors:
-- ALTER TABLE advisors ADD COLUMN advisor_type ENUM('nombrado', 'contratado', 'visitante', 'otro') DEFAULT 'contratado' AFTER department;

-- 2. Agregar campos email y telefono a advisors:
-- ALTER TABLE advisors ADD COLUMN email VARCHAR(100) AFTER advisor_type;
-- ALTER TABLE advisors ADD COLUMN telefono VARCHAR(20) AFTER email;

-- 3. Agregar campos email y telefono a schools:
-- ALTER TABLE schools ADD COLUMN email VARCHAR(100) AFTER faculty;
-- ALTER TABLE schools ADD COLUMN telefono VARCHAR(20) AFTER email;

-- 4. Agregar campos email y telefono a juries:
-- ALTER TABLE juries ADD COLUMN email VARCHAR(100) AFTER specialty;
-- ALTER TABLE juries ADD COLUMN telefono VARCHAR(20) AFTER email;

-- ============================================
-- DOCUMENTACIÓN DEL SISTEMA
-- ============================================

-- FLUJO DE ESTADOS DE LAS SOLICITUDES:
-- 
-- 1. PENDING (Pendiente):
--    - Estado inicial cuando el estudiante envía una solicitud
--    - La escuela puede revisar y aprobar/observar
--
-- 2. IN_REVIEW (En Revisión):
--    - Estado opcional para indicar que la escuela está revisando activamente
--    - Actualmente no se usa en el flujo principal
--
-- 3. OBSERVED (Observado):
--    - La escuela ha enviado observaciones
--    - El estudiante debe corregir y reenviar el formulario
--    - Al reenviar, el estado vuelve a PENDING
--    - Se muestra con badge naranja en la interfaz
--
-- 4. APPROVED (Aprobado):
--    - La solicitud ha sido aprobada por la escue la
--    - Para "Designación de Asesor", se guardan los asesores designados en details['asesores_designados']
--    - Se muestra con badge verde en la interfaz
--
-- 5. REJECTED (Rechazado):
--    - Estado legacy, ya no se usa
--    - Se mantiene para retrocompatibilidad con datos antiguos
--    - El sistema ahora usa OBSERVED en su lugar
--
-- ESTRUCTURA DEL CAMPO details (JSON):
-- 
-- Para "Inicio de Trámite" (Bachiller):
-- {
--   "comprobante_numero": "COMP-001",
--   "fecha_pago": "2025-12-15",
--   "doc_identity": "72345678",
--   "razon_social": "Nombre del Estudiante",
--   "ruc": "opcional",
--   "tema_investigacion": "Título del proyecto",
--   "linea_investigacion": "Línea de investigación",
--   "observation": "texto de observación (si hay)",
--   "observation_date": "2025-12-15 10:30:00"
-- }
--
-- Para "Designación de Asesor":
-- {
--   "comprobante_numero": "COMP-002",
--   "fecha_pago": "2025-12-16",
--   "modalidad_designacion": "escuela|propuesta",
--   "asesores_propuestos": [1, 2], -- IDs de asesores propuestos por el estudiante
--   "tema_tesis": "Título del proyecto de tesis",
--   "fundamentacion": "Justificación",
--   "declaracion_jurada": "si",
--   "observation": "texto de observación (si hay)",
--   "observation_date": "2025-12-16 14:00:00",
--   "asesores_designados": [1], -- IDs de asesores designados por la escuela
--   "fecha_designacion": "2025-12-17 09:00:00"
-- }
