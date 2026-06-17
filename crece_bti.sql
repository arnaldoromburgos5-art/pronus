-- SCHEMA DE BASE DE DATOS: crece_bti
-- Proyecto Integrador - 3° BTI CRECE
-- Guarda este archivo e impórtalo en phpMyAdmin o MySQL Workbench.

CREATE DATABASE IF NOT EXISTS crece_bti CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE crece_bti;

-- 1. CREACIÓN DE TABLAS

-- Tabla de Grados
CREATE TABLE IF NOT EXISTS grados (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL
) ENGINE=InnoDB;

-- Tabla de Estudiantes
CREATE TABLE IF NOT EXISTS estudiantes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    grado_id INT,
    FOREIGN KEY (grado_id) REFERENCES grados(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Tabla de Profesores / Docentes
CREATE TABLE IF NOT EXISTS profesores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    materia VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

-- Tabla de Asistencias (Integrada para Alumnos y Docentes)
CREATE TABLE IF NOT EXISTS asistencias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tipo ENUM('alumno', 'profesor') NOT NULL,
    estudiante_id INT NULL,
    profesor_id INT NULL,
    fecha DATE NOT NULL,
    estado ENUM('Presente', 'Ausente', 'Llegada Tardía', 'Ausencia Justificada') NOT NULL,
    FOREIGN KEY (estudiante_id) REFERENCES estudiantes(id) ON DELETE CASCADE,
    FOREIGN KEY (profesor_id) REFERENCES profesores(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Tabla de Mensajes de Contacto
CREATE TABLE IF NOT EXISTS mensajes_contacto (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    asunto VARCHAR(100) NOT NULL,
    mensaje TEXT NOT NULL,
    fecha_envio TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. INSERCIÓN DE DATOS DE PRUEBA INICIALES

INSERT INTO grados (id, nombre) VALUES 
(1, '5to Grado'), 
(2, '6to Grado')
ON DUPLICATE KEY UPDATE nombre=VALUES(nombre);

INSERT INTO estudiantes (id, nombre, grado_id) VALUES 
(1, 'Carlos Mendoza', 1), 
(2, 'Ana Gómez', 1), 
(3, 'Luis Peralta', 1),
(4, 'Sofía Rodriguez', 2), 
(5, 'Diego Martínez', 2), 
(6, 'Elena Rostova', 2)
ON DUPLICATE KEY UPDATE nombre=VALUES(nombre), grado_id=VALUES(grado_id);

INSERT INTO profesores (id, nombre, materia) VALUES 
(1, 'Prof. Lic. Carlos Ferreira', 'Programación Web'), 
(2, 'Prof. Ing. Andrea Espínola', 'Bases de Datos'), 
(3, 'Prof. Lic. Mabel Rojas', 'Análisis y Diseño'), 
(4, 'Prof. Ing. Gustavo Galeano', 'Redes de Computadoras')
ON DUPLICATE KEY UPDATE nombre=VALUES(nombre), materia=VALUES(materia);

INSERT INTO asistencias (id, tipo, estudiante_id, profesor_id, fecha, estado) VALUES 
(1, 'alumno', 1, NULL, '2026-06-17', 'Presente'),
(2, 'alumno', 2, NULL, '2026-06-17', 'Llegada Tardía'),
(3, 'alumno', 4, NULL, '2026-06-17', 'Presente'),
(4, 'profesor', NULL, 1, '2026-06-17', 'Presente')
ON DUPLICATE KEY UPDATE estado=VALUES(estado);
