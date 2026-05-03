CREATE DATABASE IF NOT EXISTS yii2basic;
USE yii2basic;

CREATE TABLE IF NOT EXISTS usuarios_biometrico (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id VARCHAR(50) UNIQUE NOT NULL COMMENT 'ID del usuario en el reloj biométrico',
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    activo TINYINT(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


CREATE TABLE IF NOT EXISTS asistencia (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id VARCHAR(50) NOT NULL,
    nombre VARCHAR(100),
    fecha_marcacion DATETIME NOT NULL,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES usuarios_biometrico(user_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


INSERT INTO usuarios_biometrico (user_id, nombre, email) VALUES
('1001', 'Juan Pérez', 'juan@example.com'),
('1002', 'María García', 'maria@example.com'),
('1003', 'Carlos López', 'carlos@example.com');

INSERT INTO asistencia (user_id, nombre, fecha_marcacion) VALUES
('1001', 'Juan Pérez', '2026-04-25 08:30:00'),
('1002', 'María García', '2026-04-25 08:45:00'),
('1001', 'Juan Pérez', '2026-04-25 17:00:00');
