<?php

declare(strict_types=1);

return new class {
    public function up(PDO $securityPdo, PDO $systemPdo): void
    {
        $systemPdo->exec(
            "CREATE TABLE IF NOT EXISTS aliado_externo (
                id_aliado VARCHAR(35) NOT NULL PRIMARY KEY,
                nombre_comercial VARCHAR(120) NOT NULL UNIQUE,
                especialidad VARCHAR(100) NOT NULL,
                telefono VARCHAR(25) NOT NULL,
                contacto VARCHAR(100) NULL,
                estado TINYINT(1) NOT NULL DEFAULT 1,
                creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
        );

        $systemPdo->exec(
            "CREATE TABLE IF NOT EXISTS proveedor (
                id_proveedor VARCHAR(35) NOT NULL PRIMARY KEY,
                rif VARCHAR(20) NOT NULL UNIQUE,
                razon_social VARCHAR(120) NOT NULL,
                telefono VARCHAR(25) NOT NULL,
                correo VARCHAR(120) NULL,
                direccion VARCHAR(200) NULL,
                estado TINYINT(1) NOT NULL DEFAULT 1,
                creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
        );

        $systemPdo->exec(
            "CREATE TABLE IF NOT EXISTS equipo_herramienta_taller (
                id_equipo VARCHAR(35) NOT NULL PRIMARY KEY,
                codigo_interno VARCHAR(25) NOT NULL UNIQUE,
                nombre VARCHAR(120) NOT NULL,
                categoria_equipo ENUM('Diagnostico','Elevacion','Herramienta_Manual','Neumatica','Otro') NOT NULL DEFAULT 'Otro',
                estado_operativo ENUM('Operativo','Mantenimiento','Dañado') NOT NULL DEFAULT 'Operativo',
                ubicacion VARCHAR(80) NULL,
                fecha_adquisicion DATE NULL,
                observaciones VARCHAR(200) NULL,
                creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
        );

        $systemPdo->exec(
            "CREATE TABLE IF NOT EXISTS vehiculo (
                id_vehiculo VARCHAR(35) NOT NULL PRIMARY KEY,
                id_cliente VARCHAR(35) NOT NULL,
                placa VARCHAR(15) NOT NULL UNIQUE,
                marca VARCHAR(50) NOT NULL,
                modelo VARCHAR(60) NOT NULL,
                anio SMALLINT UNSIGNED NOT NULL,
                color VARCHAR(35) NOT NULL,
                serial_carroceria VARCHAR(40) NULL,
                tipo_combustible ENUM('Gasolina','Gas') NOT NULL DEFAULT 'Gasolina',
                kilometraje_actual INT UNSIGNED NOT NULL DEFAULT 0,
                estado TINYINT(1) NOT NULL DEFAULT 1,
                creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                CONSTRAINT fk_vehiculo_cliente FOREIGN KEY (id_cliente) REFERENCES cliente (id_cliente) ON UPDATE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
        );

        $systemPdo->exec(
            "CREATE TABLE IF NOT EXISTS repuesto (
                id_repuesto VARCHAR(35) NOT NULL PRIMARY KEY,
                id_categoria VARCHAR(35) NOT NULL,
                id_proveedor VARCHAR(35) NULL,
                codigo_sku VARCHAR(40) NOT NULL UNIQUE,
                nombre VARCHAR(120) NOT NULL,
                marca_repuesto VARCHAR(60) NULL,
                es_consumible TINYINT(1) NOT NULL DEFAULT 0,
                stock_actual DECIMAL(10,2) NOT NULL DEFAULT 0.00,
                stock_minimo DECIMAL(10,2) NOT NULL DEFAULT 2.00,
                precio_compra_usd DECIMAL(10,2) NOT NULL DEFAULT 0.00,
                precio_venta_usd DECIMAL(10,2) NOT NULL DEFAULT 0.00,
                ubicacion_estante VARCHAR(40) NULL,
                estado TINYINT(1) NOT NULL DEFAULT 1,
                creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                CONSTRAINT fk_repuesto_categoria FOREIGN KEY (id_categoria) REFERENCES categoria_repuesto (id_categoria) ON UPDATE CASCADE,
                CONSTRAINT fk_repuesto_proveedor FOREIGN KEY (id_proveedor) REFERENCES proveedor (id_proveedor) ON DELETE SET NULL ON UPDATE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
        );
    }
};
