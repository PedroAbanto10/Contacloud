-- =========================================================
-- database/schema_fase3.sql
-- ContaCloudPerú — Fase 3
-- Agrega: Cobranza (facturas) y Documentos
-- Ejecutar DESPUÉS de schema.sql y schema_fase2.sql.
-- Reportes NO necesita tabla propia: se calcula a partir de
-- clientes, declaraciones, tareas y facturas ya existentes.
-- =========================================================

USE contacloudperu;

-- ---------------------------------------------------------
-- Tabla: facturas
-- Honorarios facturados a cada cliente (módulo Cobranza).
-- ---------------------------------------------------------
CREATE TABLE facturas (
    id                 INT AUTO_INCREMENT PRIMARY KEY,
    cliente_id         INT NOT NULL,
    concepto           VARCHAR(200) NOT NULL,
    monto              DECIMAL(10,2) NOT NULL,
    fecha_emision      DATE NOT NULL,
    fecha_vencimiento  DATE NOT NULL,
    estado             ENUM('Pendiente','Pagada','Vencida') NOT NULL DEFAULT 'Pendiente',
    fecha_pago         DATE NULL,
    metodo_pago        VARCHAR(50) NULL,
    observaciones      TEXT NULL,
    created_at         TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (cliente_id) REFERENCES clientes(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- Tabla: documentos
-- Metadatos de cada archivo subido para un cliente. El archivo
-- físico se guarda en storage/uploads/ (FUERA de public/, para
-- que nadie pueda descargarlo con una URL directa) — solo se
-- entrega a través de DocumentoController::download(), que
-- exige sesión iniciada.
-- ---------------------------------------------------------
CREATE TABLE documentos (
    id               INT AUTO_INCREMENT PRIMARY KEY,
    cliente_id       INT NOT NULL,
    categoria        ENUM('Compras','Ventas','Bancos','Planillas','Contratos','SUNAT','SUNAFIL','Estados Financieros','Otros') NOT NULL DEFAULT 'Otros',
    nombre_original  VARCHAR(255) NOT NULL,   -- nombre real del archivo, solo para mostrarlo
    nombre_archivo   VARCHAR(255) NOT NULL,   -- nombre único con el que se guarda en disco
    extension        VARCHAR(10) NOT NULL,
    tamano_kb        INT NOT NULL,
    subido_por       INT NULL,
    created_at       TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (cliente_id) REFERENCES clientes(id) ON DELETE CASCADE,
    FOREIGN KEY (subido_por) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;
