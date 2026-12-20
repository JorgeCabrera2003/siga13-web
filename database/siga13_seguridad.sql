-- ============================================================================
-- SIGA13 (Auto 2013 C.A.) - BD 1: SEGURIDAD, RBAC Y AUDITORÍA (v2.0)
-- Motor: MariaDB 10.6+ | InnoDB | utf8mb4_unicode_ci | 3FN sin ciclos · IDs con nomenclatura VARCHAR(35) · IDs con nomenclatura VARCHAR(35)
-- ============================================================================
CREATE DATABASE IF NOT EXISTS siga13_seguridad CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE siga13_seguridad;

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS bitacora;

DROP TABLE IF EXISTS recuperacion_clave;

DROP TABLE IF EXISTS notificacion;

DROP TABLE IF EXISTS sesion;

DROP TABLE IF EXISTS permiso;

DROP TABLE IF EXISTS usuario;

DROP TABLE IF EXISTS imagen;

DROP TABLE IF EXISTS modulo;

DROP TABLE IF EXISTS rol;

SET FOREIGN_KEY_CHECKS = 1;
-- ----------------------------------------------------------------------------
-- NIVEL 0: Catálogos raíz
-- ----------------------------------------------------------------------------
CREATE TABLE rol ( id_rol VARCHAR(35) NOT NULL PRIMARY KEY, nombre_rol VARCHAR(60) NOT NULL UNIQUE, descripcion VARCHAR(255) NULL, estado TINYINT(1) NOT NULL DEFAULT 1, creado_en DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE modulo ( id_modulo VARCHAR(35) NOT NULL PRIMARY KEY, codigo_modulo VARCHAR(10) NOT NULL UNIQUE COMMENT 'Prefijo para codigo_transaccion (ej: ORD, VTA, PAG)', nombre_modulo VARCHAR(80) NOT NULL UNIQUE, ruta VARCHAR(120) NOT NULL, orden TINYINT UNSIGNED NOT NULL DEFAULT 1, estado TINYINT(1) NOT NULL DEFAULT 1 ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE imagen ( id_imagen VARCHAR(35) NOT NULL PRIMARY KEY, proveedor_almacenamiento ENUM('nextcloud','local','s3') NOT NULL DEFAULT 'nextcloud', ruta_remota VARCHAR(255) NOT NULL, url_acceso VARCHAR(255) NULL, mime_type VARCHAR(50) NOT NULL DEFAULT 'image/webp', peso_bytes INT UNSIGNED NOT NULL, hash_sha256 CHAR(64) NULL, fecha_subida DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
-- ----------------------------------------------------------------------------
-- NIVEL 1: Permisos y Usuarios
-- ----------------------------------------------------------------------------
CREATE TABLE permiso ( id_permiso VARCHAR(35) NOT NULL PRIMARY KEY, id_rol VARCHAR(35) NOT NULL, id_modulo VARCHAR(35) NOT NULL, puede_ver TINYINT(1) NOT NULL DEFAULT 0, puede_crear TINYINT(1) NOT NULL DEFAULT 0, puede_editar TINYINT(1) NOT NULL DEFAULT 0, puede_eliminar TINYINT(1) NOT NULL DEFAULT 0, UNIQUE KEY uk_permiso_rol_modulo (id_rol, id_modulo), CONSTRAINT fk_permiso_rol FOREIGN KEY (id_rol) REFERENCES rol(id_rol) ON UPDATE CASCADE ON DELETE CASCADE, CONSTRAINT fk_permiso_modulo FOREIGN KEY (id_modulo) REFERENCES modulo(id_modulo) ON UPDATE CASCADE ON DELETE CASCADE ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE usuario ( id_usuario VARCHAR(35) NOT NULL PRIMARY KEY, id_rol VARCHAR(35) NOT NULL, id_imagen VARCHAR(35) NULL, cedula VARCHAR(20) NOT NULL UNIQUE, nombre_completo VARCHAR(120) NOT NULL, correo VARCHAR(120) NOT NULL UNIQUE, password_hash VARCHAR(255) NOT NULL, estado TINYINT(1) NOT NULL DEFAULT 1, creado_en DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP, CONSTRAINT fk_usuario_rol FOREIGN KEY (id_rol) REFERENCES rol(id_rol) ON UPDATE CASCADE ON DELETE RESTRICT, CONSTRAINT fk_usuario_imagen FOREIGN KEY (id_imagen) REFERENCES imagen(id_imagen) ON UPDATE CASCADE ON DELETE SET NULL ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
-- ----------------------------------------------------------------------------
-- NIVEL 2: Sesiones, Notificaciones, Recuperación y Bitácora
-- ----------------------------------------------------------------------------
CREATE TABLE sesion ( id_sesion VARCHAR(35) NOT NULL PRIMARY KEY, id_usuario VARCHAR(35) NOT NULL, token_hash CHAR(64) NOT NULL UNIQUE, ip_origen VARCHAR(45) NOT NULL, dispositivo VARCHAR(100) NULL COMMENT 'Web Mostrador / App Móvil', fecha_inicio DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP, fecha_expira DATETIME NOT NULL, activa TINYINT(1) NOT NULL DEFAULT 1, CONSTRAINT fk_sesion_usuario FOREIGN KEY (id_usuario) REFERENCES usuario(id_usuario) ON UPDATE CASCADE ON DELETE CASCADE, INDEX idx_sesion_activa (id_usuario, activa, fecha_expira) ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE notificacion ( id_notificacion VARCHAR(35) NOT NULL PRIMARY KEY, id_usuario VARCHAR(35) NOT NULL, titulo VARCHAR(120) NOT NULL, mensaje TEXT NOT NULL, tipo ENUM('stock','orden','deuda','mantenimiento','cashea','proveedor') NOT NULL, leida TINYINT(1) NOT NULL DEFAULT 0, fecha_creacion DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP, CONSTRAINT fk_notificacion_usuario FOREIGN KEY (id_usuario) REFERENCES usuario(id_usuario) ON UPDATE CASCADE ON DELETE CASCADE, INDEX idx_notif_usuario_leida (id_usuario, leida, fecha_creacion DESC) ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE recuperacion_clave ( id_recuperacion VARCHAR(35) NOT NULL PRIMARY KEY, id_usuario VARCHAR(35) NOT NULL, token_hash CHAR(64) NOT NULL UNIQUE, expira_en DATETIME NOT NULL, usado TINYINT(1) NOT NULL DEFAULT 0, creado_en DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP, CONSTRAINT fk_recuperacion_usuario FOREIGN KEY (id_usuario) REFERENCES usuario(id_usuario) ON UPDATE CASCADE ON DELETE CASCADE ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE bitacora ( id_bitacora VARCHAR(35) NOT NULL PRIMARY KEY, codigo_transaccion VARCHAR(45) NULL COMMENT 'Enlace lógico al código de negocio generado', id_usuario VARCHAR(35) NOT NULL, id_modulo VARCHAR(35) NOT NULL, accion ENUM('REG','MOD','ANU','COB','CIE','LIQ','CON','LOG') NOT NULL, detalle_json JSON NOT NULL, ip_origen VARCHAR(45) NOT NULL, fecha_evento DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP, CONSTRAINT fk_bitacora_usuario FOREIGN KEY (id_usuario) REFERENCES usuario(id_usuario) ON UPDATE CASCADE ON DELETE RESTRICT, CONSTRAINT fk_bitacora_modulo FOREIGN KEY (id_modulo) REFERENCES modulo(id_modulo) ON UPDATE CASCADE ON DELETE RESTRICT, INDEX idx_bitacora_fecha (fecha_evento DESC), INDEX idx_bitacora_codigo (codigo_transaccion) ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
-- Datos semilla iniciales (RBAC Auto 2013 C.A.)
INSERT INTO rol (id_rol, nombre_rol, descripcion) VALUES ('ROL-001', 'Gerente General', 'Acceso total Web + App Móvil (Gerencia)'), ('ROL-002', 'Encargado de Administración y Ventas', 'Acceso operativo total Web + App Móvil (Administración y Ventas)'), ('ROL-003', 'Jefe de Mecánica', 'Rol preparado para expansión futura en Fase 2 (sin acceso inicial)');
