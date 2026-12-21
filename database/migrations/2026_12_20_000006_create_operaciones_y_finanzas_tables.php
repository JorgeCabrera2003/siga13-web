<?php

declare(strict_types=1);

return new class {
    public function up(PDO $securityPdo, PDO $systemPdo): void
    {
        $systemPdo->exec(
            "CREATE TABLE IF NOT EXISTS orden_trabajo (
                id_orden VARCHAR(35) NOT NULL PRIMARY KEY,
                codigo_orden VARCHAR(30) NOT NULL UNIQUE,
                id_vehiculo VARCHAR(35) NOT NULL,
                id_cliente VARCHAR(35) NOT NULL,
                id_puesto VARCHAR(35) NULL,
                id_trabajador_jefe VARCHAR(35) NULL,
                falla_reportada TEXT NOT NULL,
                diagnostico_tecnico TEXT NULL,
                estado_orden ENUM('Recepcionada','En_Diagnostico','Presupuestada','En_Reparacion','Listo_Entrega','Entregada','Rechazada_Pagada') NOT NULL DEFAULT 'Recepcionada',
                cobra_diagnostico_usd DECIMAL(10,2) NOT NULL DEFAULT 0.00,
                total_mano_obra_usd DECIMAL(10,2) NOT NULL DEFAULT 0.00,
                total_repuestos_usd DECIMAL(10,2) NOT NULL DEFAULT 0.00,
                total_general_usd DECIMAL(10,2) NOT NULL DEFAULT 0.00,
                fecha_ingreso DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                fecha_salida_estimada DATETIME NULL,
                fecha_entrega DATETIME NULL,
                creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                CONSTRAINT fk_orden_vehiculo FOREIGN KEY (id_vehiculo) REFERENCES vehiculo (id_vehiculo) ON UPDATE CASCADE,
                CONSTRAINT fk_orden_cliente FOREIGN KEY (id_cliente) REFERENCES cliente (id_cliente) ON UPDATE CASCADE,
                CONSTRAINT fk_orden_puesto FOREIGN KEY (id_puesto) REFERENCES puesto_taller (id_puesto) ON DELETE SET NULL ON UPDATE CASCADE,
                CONSTRAINT fk_orden_jefe FOREIGN KEY (id_trabajador_jefe) REFERENCES trabajador (id_trabajador) ON DELETE SET NULL ON UPDATE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
        );

        $systemPdo->exec(
            "CREATE TABLE IF NOT EXISTS orden_detalle_servicio (
                id_detalle_servicio VARCHAR(35) NOT NULL PRIMARY KEY,
                id_orden VARCHAR(35) NOT NULL,
                id_servicio VARCHAR(35) NULL,
                id_trabajador VARCHAR(35) NULL,
                id_aliado VARCHAR(35) NULL,
                descripcion_trabajo VARCHAR(180) NOT NULL,
                precio_mano_obra_usd DECIMAL(10,2) NOT NULL DEFAULT 0.00,
                porcentaje_mecanico DECIMAL(5,2) NOT NULL DEFAULT 50.00,
                estado ENUM('Pendiente','En_Proceso','Completado') NOT NULL DEFAULT 'Pendiente',
                CONSTRAINT fk_odet_orden FOREIGN KEY (id_orden) REFERENCES orden_trabajo (id_orden) ON DELETE CASCADE ON UPDATE CASCADE,
                CONSTRAINT fk_odet_servicio FOREIGN KEY (id_servicio) REFERENCES catalogo_servicio (id_servicio) ON DELETE SET NULL ON UPDATE CASCADE,
                CONSTRAINT fk_odet_trabajador FOREIGN KEY (id_trabajador) REFERENCES trabajador (id_trabajador) ON DELETE SET NULL ON UPDATE CASCADE,
                CONSTRAINT fk_odet_aliado FOREIGN KEY (id_aliado) REFERENCES aliado_externo (id_aliado) ON DELETE SET NULL ON UPDATE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
        );

        $systemPdo->exec(
            "CREATE TABLE IF NOT EXISTS orden_detalle_repuesto (
                id_detalle_repuesto VARCHAR(35) NOT NULL PRIMARY KEY,
                id_orden VARCHAR(35) NOT NULL,
                id_repuesto VARCHAR(35) NOT NULL,
                cantidad DECIMAL(10,2) NOT NULL DEFAULT 1.00,
                precio_unitario_usd DECIMAL(10,2) NOT NULL DEFAULT 0.00,
                subtotal_usd DECIMAL(10,2) NOT NULL DEFAULT 0.00,
                CONSTRAINT fk_orep_orden FOREIGN KEY (id_orden) REFERENCES orden_trabajo (id_orden) ON DELETE CASCADE ON UPDATE CASCADE,
                CONSTRAINT fk_orep_repuesto FOREIGN KEY (id_repuesto) REFERENCES repuesto (id_repuesto) ON UPDATE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
        );

        $systemPdo->exec(
            "CREATE TABLE IF NOT EXISTS venta_mostrador (
                id_venta VARCHAR(35) NOT NULL PRIMARY KEY,
                codigo_venta VARCHAR(30) NOT NULL UNIQUE,
                id_cliente VARCHAR(35) NOT NULL,
                id_usuario_vendedor VARCHAR(35) NOT NULL,
                total_usd DECIMAL(10,2) NOT NULL DEFAULT 0.00,
                estado_venta ENUM('Completada','Anulada','Pendiente_Pago') NOT NULL DEFAULT 'Completada',
                fecha_venta DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                CONSTRAINT fk_venta_cliente FOREIGN KEY (id_cliente) REFERENCES cliente (id_cliente) ON UPDATE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
        );

        $systemPdo->exec(
            "CREATE TABLE IF NOT EXISTS venta_detalle (
                id_venta_detalle VARCHAR(35) NOT NULL PRIMARY KEY,
                id_venta VARCHAR(35) NOT NULL,
                id_repuesto VARCHAR(35) NOT NULL,
                cantidad DECIMAL(10,2) NOT NULL DEFAULT 1.00,
                precio_unitario_usd DECIMAL(10,2) NOT NULL DEFAULT 0.00,
                subtotal_usd DECIMAL(10,2) NOT NULL DEFAULT 0.00,
                CONSTRAINT fk_vdet_venta FOREIGN KEY (id_venta) REFERENCES venta_mostrador (id_venta) ON DELETE CASCADE ON UPDATE CASCADE,
                CONSTRAINT fk_vdet_repuesto FOREIGN KEY (id_repuesto) REFERENCES repuesto (id_repuesto) ON UPDATE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
        );

        $systemPdo->exec(
            "CREATE TABLE IF NOT EXISTS compra_repuesto (
                id_compra VARCHAR(35) NOT NULL PRIMARY KEY,
                codigo_compra VARCHAR(30) NOT NULL UNIQUE,
                id_proveedor VARCHAR(35) NOT NULL,
                id_usuario VARCHAR(35) NOT NULL,
                total_usd DECIMAL(10,2) NOT NULL DEFAULT 0.00,
                estado_compra ENUM('Recibida','Anulada') NOT NULL DEFAULT 'Recibida',
                fecha_compra DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                CONSTRAINT fk_compra_proveedor FOREIGN KEY (id_proveedor) REFERENCES proveedor (id_proveedor) ON UPDATE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
        );

        $systemPdo->exec(
            "CREATE TABLE IF NOT EXISTS compra_detalle (
                id_compra_detalle VARCHAR(35) NOT NULL PRIMARY KEY,
                id_compra VARCHAR(35) NOT NULL,
                id_repuesto VARCHAR(35) NOT NULL,
                cantidad DECIMAL(10,2) NOT NULL DEFAULT 1.00,
                costo_unitario_usd DECIMAL(10,2) NOT NULL DEFAULT 0.00,
                subtotal_usd DECIMAL(10,2) NOT NULL DEFAULT 0.00,
                CONSTRAINT fk_cdet_compra FOREIGN KEY (id_compra) REFERENCES compra_repuesto (id_compra) ON DELETE CASCADE ON UPDATE CASCADE,
                CONSTRAINT fk_cdet_repuesto FOREIGN KEY (id_repuesto) REFERENCES repuesto (id_repuesto) ON UPDATE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
        );

        $systemPdo->exec(
            "CREATE TABLE IF NOT EXISTS pago_transaccion (
                id_pago VARCHAR(35) NOT NULL PRIMARY KEY,
                origen_tipo ENUM('orden','venta') NOT NULL,
                id_origen VARCHAR(35) NOT NULL,
                id_metodo_pago VARCHAR(35) NOT NULL,
                id_tasa VARCHAR(35) NOT NULL,
                moneda_pagada ENUM('USD','BS') NOT NULL,
                monto_usd DECIMAL(12,2) NOT NULL DEFAULT 0.00,
                monto_bs DECIMAL(14,2) NOT NULL DEFAULT 0.00,
                referencia_pago VARCHAR(60) NULL,
                fecha_pago DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                INDEX idx_pago_origen (origen_tipo, id_origen),
                CONSTRAINT fk_pago_metodo FOREIGN KEY (id_metodo_pago) REFERENCES metodo_pago (id_metodo_pago) ON UPDATE CASCADE,
                CONSTRAINT fk_pago_tasa FOREIGN KEY (id_tasa) REFERENCES tasa_bcv (id_tasa) ON UPDATE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
        );

        $systemPdo->exec(
            "CREATE TABLE IF NOT EXISTS cambio_aceite_recordatorio (
                id_recordatorio VARCHAR(35) NOT NULL PRIMARY KEY,
                id_vehiculo VARCHAR(35) NOT NULL,
                id_orden VARCHAR(35) NULL,
                fecha_ultimo_cambio DATE NOT NULL,
                km_ultimo_cambio INT UNSIGNED NOT NULL,
                km_proximo_cambio INT UNSIGNED NOT NULL,
                fecha_proximo_cambio DATE NOT NULL,
                notificado TINYINT(1) NOT NULL DEFAULT 0,
                CONSTRAINT fk_acei_vehiculo FOREIGN KEY (id_vehiculo) REFERENCES vehiculo (id_vehiculo) ON DELETE CASCADE ON UPDATE CASCADE,
                CONSTRAINT fk_acei_orden FOREIGN KEY (id_orden) REFERENCES orden_trabajo (id_orden) ON DELETE SET NULL ON UPDATE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
        );
    }
};
