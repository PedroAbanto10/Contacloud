-- =========================================================
-- database/schema.sql
-- ContaCloudPerú — Fase 1
-- Base de datos inicial: Roles y Usuarios
-- =========================================================

CREATE DATABASE IF NOT EXISTS contacloudperu
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE contacloudperu;

-- ---------------------------------------------------------
-- Tabla: roles
-- Catálogo de roles de acceso del sistema.
-- ---------------------------------------------------------
CREATE TABLE roles (
    id   INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB;

INSERT INTO roles (name) VALUES
    ('Administrador'),
    ('Supervisor'),
    ('Asistente'),
    ('Practicante');
    -- 'Cliente' se agregará en una fase futura (Portal del Cliente)

-- ---------------------------------------------------------
-- Tabla: users
-- Usuarios del sistema, cada uno ligado a un rol.
-- La contraseña se guarda SIEMPRE cifrada (bcrypt, vía
-- password_hash de PHP) — nunca en texto plano.
-- ---------------------------------------------------------
CREATE TABLE users (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(150) NOT NULL,
    username   VARCHAR(60)  NOT NULL UNIQUE,
    email      VARCHAR(150) NOT NULL UNIQUE,
    password   VARCHAR(255) NOT NULL,
    role_id    INT NOT NULL,
    status     TINYINT(1) NOT NULL DEFAULT 1,  -- 1 = activo, 0 = inactivo
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (role_id) REFERENCES roles(id)
) ENGINE=InnoDB;

-- Nota: el usuario Administrador inicial NO se crea aquí con una
-- contraseña "quemada" en el script — eso sería inseguro y frágil.
-- Se crea ejecutando una sola vez: php database/seed.php
-- (ese script sí usa password_hash() para cifrarla correctamente).
