-- ============================================================
-- Script SQL: Base de datos MotoTaller
-- Evidencia: GA7-220501096-AA2-EV01
-- Autor: Estudiante ADSO - SENA
-- Fecha: 2025
-- ============================================================

-- Crear la base de datos si no existe
CREATE DATABASE IF NOT EXISTS mototaller
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

-- Seleccionar la base de datos
USE mototaller;

-- ============================================================
-- Tabla: clientes
-- Descripción: Almacena la información de los clientes del taller
-- ============================================================
CREATE TABLE IF NOT EXISTS clientes (
    id              INT             NOT NULL AUTO_INCREMENT,
    nombre          VARCHAR(100)    NOT NULL,
    telefono        VARCHAR(20)     NOT NULL,
    direccion       VARCHAR(200)    NOT NULL,
    email           VARCHAR(100)    NOT NULL UNIQUE,
    fecha_registro  TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

-- ============================================================
-- Datos de ejemplo para pruebas iniciales
-- ============================================================
INSERT INTO clientes (nombre, telefono, direccion, email) VALUES
('Carlos Ramírez',   '3101234567', 'Calle 10 # 5-20, Bogotá',    'carlos@email.com'),
('Laura Gómez',      '3209876543', 'Carrera 15 # 8-30, Medellín', 'laura@email.com'),
('Andrés Martínez',  '3154567890', 'Av. 30 # 12-45, Cali',        'andres@email.com');
