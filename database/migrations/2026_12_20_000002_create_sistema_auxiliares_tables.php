<?php

declare(strict_types=1);

return new class {
    public function up(PDO $securityPdo, PDO $systemPdo): void
    {
        $systemPdo->exec(
            "CREATE TABLE IF NOT EXISTS tasa_bcv (
                id_tasa VARCHAR(35) NOT NULL PRIMARY KEY,
                fecha_vigencia DATE NOT NULL UNIQUE,
                tasa_bs_por_usd DECIMAL(12,4) NOT NULL,
                fuente VARCHAR(80) NOT NULL DEFAULT 'BCV Oficial',
                creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                CONSTRAINT chk_tasa_positiva CHECK (tasa_bs_por_usd > 0)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
        );

        $systemPdo->exec(
            "CREATE TABLE IF NOT EXISTS metodo_pago (
                id_metodo_pago VARCHAR(35) NOT NULL PRIMARY KEY,
                nombre VARCHAR(60) NOT NULL UNIQUE,
                moneda_base ENUM('USD','BS') NOT NULL,
                es_credito_cuotas TINYINT(1) NOT NULL DEFAULT 0,
                estado TINYINT(1) NOT NULL DEFAULT 1
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
        );

        $systemPdo->exec(
            "CREATE TABLE IF NOT EXISTS categoria_repuesto (
                id_categoria VARCHAR(35) NOT NULL PRIMARY KEY,
                nombre_categoria VARCHAR(80) NOT NULL UNIQUE,
                tipo ENUM('repuesto','consumible') NOT NULL DEFAULT 'repuesto',
                descripcion VARCHAR(180) NULL,
                estado TINYINT(1) NOT NULL DEFAULT 1,
                creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                actualizado_en TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
        );

        $systemPdo->exec(
            "CREATE TABLE IF NOT EXISTS puesto_taller (
                id_puesto VARCHAR(35) NOT NULL PRIMARY KEY,
                codigo_puesto VARCHAR(15) NOT NULL UNIQUE,
                nombre_puesto VARCHAR(60) NOT NULL,
                zona ENUM('Galpon','Espera_Frente') NOT NULL DEFAULT 'Galpon',
                especialidad_sugerida VARCHAR(80) NULL,
                pos_x INT NOT NULL DEFAULT 0,
                pos_y INT NOT NULL DEFAULT 0,
                estado_fisico ENUM('Disponible','Mantenimiento','Inactivo') NOT NULL DEFAULT 'Disponible'
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
        );

        $systemPdo->exec(
            "CREATE TABLE IF NOT EXISTS catalogo_servicio (
                id_servicio VARCHAR(35) NOT NULL PRIMARY KEY,
                nombre_servicio VARCHAR(100) NOT NULL UNIQUE,
                especialidad_requerida VARCHAR(80) NOT NULL,
                precio_mano_obra_ref_usd DECIMAL(10,2) NOT NULL DEFAULT 0.00,
                km_intervalo_sugerido INT UNSIGNED NULL,
                meses_intervalo_sugerido TINYINT UNSIGNED NULL,
                estado TINYINT(1) NOT NULL DEFAULT 1
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
        );

        $systemPdo->exec(
            "CREATE TABLE IF NOT EXISTS trabajador (
                id_trabajador VARCHAR(35) NOT NULL PRIMARY KEY,
                id_usuario_ref VARCHAR(35) NULL UNIQUE,
                cedula VARCHAR(20) NOT NULL UNIQUE,
                nombre_completo VARCHAR(120) NOT NULL,
                rol_oficial ENUM('Gerente General','Encargado de Administración y Ventas','Jefe de Mecánica','Mecánico General','Ayudante de Mecánica') NOT NULL,
                especialidad_principal VARCHAR(100) NULL,
                tipo_pago ENUM('50_porciento','sueldo_fijo','gerencia') NOT NULL,
                monto_fijo_semanal_usd DECIMAL(10,2) NOT NULL DEFAULT 0.00,
                estado TINYINT(1) NOT NULL DEFAULT 1
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
        );

        $systemPdo->exec(
            "CREATE TABLE IF NOT EXISTS cliente (
                id_cliente VARCHAR(35) NOT NULL PRIMARY KEY,
                cedula_rif VARCHAR(20) NOT NULL UNIQUE,
                nombre_razon_social VARCHAR(120) NOT NULL,
                telefono_whatsapp VARCHAR(25) NOT NULL,
                tipo ENUM('Particular','Flota') NOT NULL DEFAULT 'Particular',
                es_confianza_credito TINYINT(1) NOT NULL DEFAULT 0,
                estado TINYINT(1) NOT NULL DEFAULT 1,
                creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
        );
    }
};
