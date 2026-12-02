
CREATE DATABASE IF NOT EXISTS kidscheckqr
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE kidscheckqr;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(150) NOT NULL,
    correo VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    rol ENUM('admin','tutor') NOT NULL DEFAULT 'tutor',
    activo TINYINT(1) DEFAULT 1,
    creado TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE alumnos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    apellidos VARCHAR(150) NOT NULL,
    fecha_nacimiento DATE NULL,
    grupo VARCHAR(50),
    qr_token VARCHAR(100) UNIQUE,
    tutor_id INT,
    activo TINYINT(1) DEFAULT 1,
    creado TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (tutor_id) REFERENCES usuarios(id)
);

CREATE TABLE autorizados (
    id INT AUTO_INCREMENT PRIMARY KEY,
    alumno_id INT NOT NULL,
    nombre VARCHAR(150) NOT NULL,
    parentesco VARCHAR(100),
    telefono VARCHAR(30),
    activo TINYINT(1) DEFAULT 1,
    FOREIGN KEY (alumno_id) REFERENCES alumnos(id)
);

CREATE TABLE movimientos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    alumno_id INT NOT NULL,
    tipo ENUM('entrada','salida') NOT NULL,
    fecha_hora DATETIME DEFAULT CURRENT_TIMESTAMP,
    responsable VARCHAR(150) NOT NULL,
    autorizado_por INT NULL,
    codigo_comprobante VARCHAR(100),
    observaciones TEXT,
    FOREIGN KEY (alumno_id) REFERENCES alumnos(id),
    FOREIGN KEY (autorizado_por) REFERENCES usuarios(id)
);

CREATE TABLE comprobantes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    movimiento_id INT NOT NULL,
    codigo VARCHAR(100) UNIQUE NOT NULL,
    creado TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (movimiento_id) REFERENCES movimientos(id)
);
