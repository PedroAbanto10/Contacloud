-- =========================================================
-- database/schema_fase2.sql
-- ContaCloudPerú — Fase 2
-- Agrega: Clientes, Declaraciones, Agenda Tributaria, Tareas
-- Ejecutar DESPUÉS de schema.sql (Fase 1), sobre la misma BD.
-- =========================================================

USE contacloudperu;

-- ---------------------------------------------------------
-- Tabla: clientes
-- Base para todo lo demás: cada declaración, evento de agenda
-- o tarea puede estar ligada a un cliente.
-- ---------------------------------------------------------
CREATE TABLE clientes (
    id                 INT AUTO_INCREMENT PRIMARY KEY,
    ruc                VARCHAR(11) NOT NULL UNIQUE,
    razon_social       VARCHAR(200) NOT NULL,
    nombre_comercial   VARCHAR(150) NULL,
    regimen            ENUM('Nuevo RUS','Régimen Especial','Régimen MYPE Tributario','Régimen General') NOT NULL,
    representante_legal VARCHAR(150) NULL,
    telefono           VARCHAR(30) NULL,
    correo             VARCHAR(150) NULL,
    direccion          VARCHAR(255) NULL,
    honorarios         DECIMAL(10,2) NULL,
    estado             TINYINT(1) NOT NULL DEFAULT 1,  -- 1 = activo, 0 = inactivo
    observaciones      TEXT NULL,
    created_at         TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- Tabla: declaraciones
-- Una fila por declaración/obligación tributaria de un cliente
-- en un periodo determinado.
-- ---------------------------------------------------------
CREATE TABLE declaraciones (
    id                 INT AUTO_INCREMENT PRIMARY KEY,
    cliente_id         INT NOT NULL,
    tipo               ENUM('PDT 621','PLAME','PLE','Renta Anual','DAOT','ITAN','ISC','Percepciones','Retenciones','Detracciones') NOT NULL,
    periodo            VARCHAR(20) NOT NULL,       -- ej. "2026-07" o "2026" para anuales
    fecha_vencimiento  DATE NOT NULL,
    estado             ENUM('Pendiente','En proceso','Presentado','Observado','Vencido') NOT NULL DEFAULT 'Pendiente',
    responsable_id     INT NULL,                   -- usuario (asistente) a cargo
    observaciones      TEXT NULL,
    created_at         TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (cliente_id) REFERENCES clientes(id) ON DELETE CASCADE,
    FOREIGN KEY (responsable_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- Tabla: agenda
-- Eventos de la Agenda Tributaria: vencimientos, reuniones,
-- fiscalizaciones, capacitaciones, recordatorios.
-- ---------------------------------------------------------
CREATE TABLE agenda (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    titulo       VARCHAR(200) NOT NULL,
    tipo         ENUM('Vencimiento','Reunión','Fiscalización','Capacitación','Recordatorio','Otro') NOT NULL DEFAULT 'Otro',
    fecha        DATE NOT NULL,
    cliente_id   INT NULL,
    descripcion  TEXT NULL,
    estado       ENUM('Pendiente','Realizado','Cancelado') NOT NULL DEFAULT 'Pendiente',
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (cliente_id) REFERENCES clientes(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- Tabla: tareas
-- Control de tareas internas del equipo (Gestión de Tareas).
-- ---------------------------------------------------------
CREATE TABLE tareas (
    id                INT AUTO_INCREMENT PRIMARY KEY,
    titulo            VARCHAR(200) NOT NULL,
    descripcion       TEXT NULL,
    asignado_a        INT NULL,
    cliente_id        INT NULL,
    fecha_limite      DATE NULL,
    prioridad         ENUM('Baja','Media','Alta') NOT NULL DEFAULT 'Media',
    estado            ENUM('Pendiente','En proceso','Completada') NOT NULL DEFAULT 'Pendiente',
    tiempo_invertido  DECIMAL(6,2) NULL,   -- horas, se llenará al completar (fases futuras)
    comentarios       TEXT NULL,
    created_at        TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (asignado_a) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (cliente_id) REFERENCES clientes(id) ON DELETE SET NULL
) ENGINE=InnoDB;
