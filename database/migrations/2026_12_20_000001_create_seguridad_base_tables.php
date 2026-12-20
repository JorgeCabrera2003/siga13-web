<?php

declare(strict_types=1);

return new class {
    public function up(PDO $securityPdo, PDO $systemPdo): void
    {
        $securityPdo->exec(
            "CREATE TABLE IF NOT EXISTS rol (
                id_rol VARCHAR(35) NOT NULL PRIMARY KEY,
                nombre_rol VARCHAR(60) NOT NULL UNIQUE,
                descripcion VARCHAR(255) NULL,
                estado TINYINT(1) NOT NULL DEFAULT 1
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
        );

        $securityPdo->exec(
            "CREATE TABLE IF NOT EXISTS modulo (
                id_modulo VARCHAR(35) NOT NULL PRIMARY KEY,
                codigo_modulo VARCHAR(10) NOT NULL UNIQUE,
                nombre_modulo VARCHAR(80) NOT NULL,
                ruta VARCHAR(120) NOT NULL,
                orden INT NOT NULL DEFAULT 0,
                estado TINYINT(1) NOT NULL DEFAULT 1
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
        );

        $securityPdo->exec(
            "CREATE TABLE IF NOT EXISTS imagen (
                id_imagen VARCHAR(35) NOT NULL PRIMARY KEY,
                proveedor_almacenamiento ENUM('nextcloud','local','s3') NOT NULL DEFAULT 'local',
                ruta_remota VARCHAR(255) NOT NULL,
                url_acceso VARCHAR(255) NULL,
                mime_type VARCHAR(50) NOT NULL DEFAULT 'image/webp',
                peso_bytes INT UNSIGNED NOT NULL DEFAULT 0,
                hash_sha256 CHAR(64) NULL UNIQUE,
                fecha_subida TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
        );

        $securityPdo->exec(
            "CREATE TABLE IF NOT EXISTS permiso (
                id_permiso VARCHAR(35) NOT NULL PRIMARY KEY,
                id_rol VARCHAR(35) NOT NULL,
                id_modulo VARCHAR(35) NOT NULL,
                puede_ver TINYINT(1) NOT NULL DEFAULT 0,
                puede_crear TINYINT(1) NOT NULL DEFAULT 0,
                puede_editar TINYINT(1) NOT NULL DEFAULT 0,
                puede_eliminar TINYINT(1) NOT NULL DEFAULT 0,
                UNIQUE KEY uq_rol_modulo (id_rol, id_modulo),
                CONSTRAINT fk_permiso_rol FOREIGN KEY (id_rol) REFERENCES rol (id_rol) ON DELETE CASCADE ON UPDATE CASCADE,
                CONSTRAINT fk_permiso_modulo FOREIGN KEY (id_modulo) REFERENCES modulo (id_modulo) ON DELETE CASCADE ON UPDATE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
        );

        $securityPdo->exec(
            "CREATE TABLE IF NOT EXISTS usuario (
                id_usuario VARCHAR(35) NOT NULL PRIMARY KEY,
                id_rol VARCHAR(35) NOT NULL,
                id_imagen VARCHAR(35) NULL,
                cedula VARCHAR(20) NOT NULL UNIQUE,
                nombre_completo VARCHAR(120) NOT NULL,
                username VARCHAR(50) NOT NULL UNIQUE,
                correo VARCHAR(120) NOT NULL UNIQUE,
                password_hash VARCHAR(255) NOT NULL,
                estado TINYINT(1) NOT NULL DEFAULT 1,
                ultimo_acceso DATETIME NULL,
                creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                CONSTRAINT fk_usuario_rol FOREIGN KEY (id_rol) REFERENCES rol (id_rol) ON UPDATE CASCADE,
                CONSTRAINT fk_usuario_imagen FOREIGN KEY (id_imagen) REFERENCES imagen (id_imagen) ON DELETE SET NULL ON UPDATE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
        );

        $securityPdo->exec(
            "CREATE TABLE IF NOT EXISTS sesion (
                id_sesion VARCHAR(35) NOT NULL PRIMARY KEY,
                id_usuario VARCHAR(35) NOT NULL,
                token_hash CHAR(64) NOT NULL UNIQUE,
                ip_origen VARCHAR(45) NOT NULL,
                user_agent VARCHAR(255) NULL,
                fecha_inicio DATETIME NOT NULL,
                expira_en DATETIME NOT NULL,
                activa TINYINT(1) NOT NULL DEFAULT 1,
                CONSTRAINT fk_sesion_usuario FOREIGN KEY (id_usuario) REFERENCES usuario (id_usuario) ON DELETE CASCADE ON UPDATE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
        );

        $securityPdo->exec(
            "CREATE TABLE IF NOT EXISTS notificacion (
                id_notificacion VARCHAR(35) NOT NULL PRIMARY KEY,
                id_usuario VARCHAR(35) NOT NULL,
                titulo VARCHAR(120) NOT NULL,
                mensaje TEXT NOT NULL,
                tipo ENUM('stock','orden','deuda','aceite','sistema') NOT NULL DEFAULT 'sistema',
                leida TINYINT(1) NOT NULL DEFAULT 0,
                fecha_creacion TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                CONSTRAINT fk_notif_usuario FOREIGN KEY (id_usuario) REFERENCES usuario (id_usuario) ON DELETE CASCADE ON UPDATE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
        );

        $securityPdo->exec(
            "CREATE TABLE IF NOT EXISTS recuperacion_clave (
                id_recuperacion VARCHAR(35) NOT NULL PRIMARY KEY,
                id_usuario VARCHAR(35) NOT NULL,
                token_hash CHAR(64) NOT NULL UNIQUE,
                expira_en DATETIME NOT NULL,
                usado TINYINT(1) NOT NULL DEFAULT 0,
                creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                CONSTRAINT fk_recup_usuario FOREIGN KEY (id_usuario) REFERENCES usuario (id_usuario) ON DELETE CASCADE ON UPDATE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
        );

        $securityPdo->exec(
            "CREATE TABLE IF NOT EXISTS bitacora (
                id_bitacora VARCHAR(35) NOT NULL PRIMARY KEY,
                id_usuario VARCHAR(35) NOT NULL,
                id_modulo VARCHAR(35) NOT NULL,
                codigo_transaccion VARCHAR(45) NULL,
                tabla_afectada VARCHAR(60) NULL,
                id_registro VARCHAR(35) NULL,
                accion VARCHAR(40) NOT NULL,
                detalle_json JSON NULL,
                ip_origen VARCHAR(45) NOT NULL,
                fecha_evento TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                INDEX idx_bitacora_fecha (fecha_evento),
                CONSTRAINT fk_bitacora_usuario FOREIGN KEY (id_usuario) REFERENCES usuario (id_usuario) ON UPDATE CASCADE,
                CONSTRAINT fk_bitacora_modulo FOREIGN KEY (id_modulo) REFERENCES modulo (id_modulo) ON UPDATE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
        );
    }
};
