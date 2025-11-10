-- Crear la base de datos
CREATE DATABASE IF NOT EXISTS studio_quince CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE studio_quince;

-- Tabla de usuarios
CREATE TABLE usuarios(
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    ultimo_acceso DATETIME DEFAULT NULL,
    activo BOOLEAN DEFAULT TRUE,
    INDEX idx_usuario (usuario),
    INDEX idx_email (email)
);

-- Tabla de paquetes
CREATE TABLE paquetes (
    id_paquete INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT NOT NULL,
    precio DECIMAL(10,2) NOT NULL,
    activo BOOLEAN DEFAULT TRUE,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_nombre (nombre),
    INDEX idx_activo (activo)
);

-- Tabla de servicios
CREATE TABLE servicios (
    id_servicio INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT,
    precio DECIMAL(10,2) NOT NULL,
    activo BOOLEAN DEFAULT TRUE,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_nombre (nombre),
    INDEX idx_activo (activo)
);

-- Tabla de citas
CREATE TABLE citas (
    id_cita INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    nombre_quince VARCHAR(100) NOT NULL,
    telefono VARCHAR(15) NOT NULL,
    email VARCHAR(100) NOT NULL,
    fecha_evento DATE NOT NULL,
    hora_evento TIME NOT NULL,
    id_paquete INT,
    id_servicio INT,
    estado ENUM('pendiente', 'confirmada', 'cancelada', 'completada') DEFAULT 'pendiente',
    nota TEXT,
    precio_total DECIMAL(10,2) DEFAULT 0.00,
    fecha_cita TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizada TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_paquete) REFERENCES paquetes(id_paquete) ON DELETE SET NULL,
    FOREIGN KEY (id_servicio) REFERENCES servicios(id_servicio) ON DELETE SET NULL,
    INDEX idx_fecha_evento (fecha_evento),
    INDEX idx_hora_evento (hora_evento),
    INDEX idx_estado (estado),
    INDEX idx_fecha_hora (fecha_evento, hora_evento),
    INDEX idx_email (email),
    UNIQUE KEY unique_fecha_hora (fecha_evento, hora_evento)
);

-- Tabla de contactos
CREATE TABLE contactos (
    id_contacto INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    telefono VARCHAR(15),
    mensaje TEXT NOT NULL,
    leido BOOLEAN DEFAULT FALSE,
    fecha_envio TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_leido (leido),
    INDEX idx_fecha_envio (fecha_envio)
);

-- Tabla de configuraciones del sistema
CREATE TABLE configuraciones (
    id_config INT AUTO_INCREMENT PRIMARY KEY,
    clave VARCHAR(100) UNIQUE NOT NULL,
    valor TEXT,
    descripcion TEXT,
    fecha_actualizada TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insertar paquetes iniciales
INSERT INTO paquetes (nombre, descripcion, precio) VALUES 
('Paquete 1', 'Paquete Básico de Quinceaños - Incluye coreografía básica y asesoría', 7800.00),
('Paquete 2', 'Paquete Intermedio de Quinceaños - Incluye coreografía avanzada, vestuario y asesoría', 8500.00),
('Paquete 3', 'Paquete Premium de Quinceaños - Incluye todo lo anterior más show especial', 9500.00);

-- Insertar servicios iniciales
INSERT INTO servicios (nombre, descripcion, precio) VALUES
('Ninguno', 'Sin servicio adicional', 0.00),
('Vals (5 Chambelanes)', 'Coreografía de Vals tradicional con 5 Chambelanes', 3500.00),
('Baile Moderno (5 Chambelanes)', 'Coreografía de Baile Moderno contemporáneo con 5 Chambelanes', 3800.00),
('Show Sorpresa (7 Vaqueros)', 'Show Sorpresa temático con 7 Vaqueros', 2900.00);

-- Insertar usuario administrador (contraseña: admin123)
INSERT INTO usuarios (usuario, email, password) VALUES
('admin', 'admin@studioquince.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Insertar configuraciones iniciales
INSERT INTO configuraciones (clave, valor, descripcion) VALUES
('horario_inicio', '09:00', 'Hora de inicio de atención en formato HH:MM'),
('horario_fin_semana', '19:00', 'Hora de fin de atención entre semana en formato HH:MM'),
('horario_fin_finde', '17:00', 'Hora de fin de atención fines de semana en formato HH:MM'),
('intervalo_citas', '30', 'Intervalo entre citas en minutos'),
('dias_anticipacion', '1', 'Días mínimos de anticipación para agendar cita'),
('max_citas_dia', '16', 'Máximo número de citas por día'),
('telefono_contacto', '899564742', 'Teléfono de contacto principal'),
('email_contacto', 'contacto@studioquince.com', 'Email de contacto principal');

-- Crear vistas útiles
CREATE VIEW vista_citas_completas AS
SELECT 
    c.id_cita,
    c.nombre,
    c.nombre_quince,
    c.telefono,
    c.email,
    c.fecha_evento,
    c.hora_evento,
    c.estado,
    c.fecha_cita,
    c.precio_total,
    p.nombre as paquete_nombre,
    p.precio as paquete_precio,
    s.nombre as servicio_nombre,
    s.precio as servicio_precio,
    (COALESCE(p.precio, 0) + COALESCE(s.precio, 0)) as precio_calculado
FROM citas c
LEFT JOIN paquetes p ON c.id_paquete = p.id_paquete
LEFT JOIN servicios s ON c.id_servicio = s.id_servicio;

-- Trigger para calcular precio total automáticamente
DELIMITER //
CREATE TRIGGER calcular_precio_total 
    BEFORE INSERT ON citas
    FOR EACH ROW
BEGIN
    DECLARE precio_paq DECIMAL(10,2) DEFAULT 0;
    DECLARE precio_serv DECIMAL(10,2) DEFAULT 0;
    
    IF NEW.id_paquete IS NOT NULL THEN
        SELECT precio INTO precio_paq FROM paquetes WHERE id_paquete = NEW.id_paquete;
    END IF;
    
    IF NEW.id_servicio IS NOT NULL THEN
        SELECT precio INTO precio_serv FROM servicios WHERE id_servicio = NEW.id_servicio;
    END IF;
    
    SET NEW.precio_total = COALESCE(precio_paq, 0) + COALESCE(precio_serv, 0);
END//

CREATE TRIGGER actualizar_precio_total 
    BEFORE UPDATE ON citas
    FOR EACH ROW
BEGIN
    DECLARE precio_paq DECIMAL(10,2) DEFAULT 0;
    DECLARE precio_serv DECIMAL(10,2) DEFAULT 0;
    
    IF NEW.id_paquete IS NOT NULL THEN
        SELECT precio INTO precio_paq FROM paquetes WHERE id_paquete = NEW.id_paquete;
    END IF;
    
    IF NEW.id_servicio IS NOT NULL THEN
        SELECT precio INTO precio_serv FROM servicios WHERE id_servicio = NEW.id_servicio;
    END IF;
    
    SET NEW.precio_total = COALESCE(precio_paq, 0) + COALESCE(precio_serv, 0);
END//
DELIMITER ;

-- Procedimiento almacenado para obtener estadísticas
DELIMITER //
CREATE PROCEDURE obtener_estadisticas()
BEGIN
    SELECT 
        COUNT(*) as total_citas,
        COUNT(CASE WHEN estado = 'pendiente' THEN 1 END) as pendientes,
        COUNT(CASE WHEN estado = 'confirmada' THEN 1 END) as confirmadas,
        COUNT(CASE WHEN estado = 'completada' THEN 1 END) as completadas,
        COUNT(CASE WHEN estado = 'cancelada' THEN 1 END) as canceladas,
        SUM(CASE WHEN estado = 'completada' THEN precio_total ELSE 0 END) as ingresos_completadas,
        AVG(precio_total) as precio_promedio
    FROM citas
    WHERE fecha_cita >= DATE_SUB(CURDATE(), INTERVAL 30 DAY);
END//
DELIMITER ;

-- Función para verificar disponibilidad de horario
DELIMITER //
CREATE FUNCTION verificar_disponibilidad(fecha_consulta DATE, hora_consulta TIME)
RETURNS BOOLEAN
READS SQL DATA
DETERMINISTIC
BEGIN
    DECLARE cuenta INT DEFAULT 0;
    
    SELECT COUNT(*) INTO cuenta
    FROM citas 
    WHERE fecha_evento = fecha_consulta 
    AND hora_evento = hora_consulta 
    AND estado != 'cancelada';
    
    RETURN cuenta = 0;
END//
DELIMITER ;