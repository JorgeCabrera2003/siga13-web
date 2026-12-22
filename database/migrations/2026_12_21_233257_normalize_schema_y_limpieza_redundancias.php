<?php

declare(strict_types=1);

/**
 * Migración: Normalización de esquema (3FN), eliminación de ciclo bidireccional
 * usuario<->trabajador, consolidación de histórico de tasas BCV/USDT y limpieza de datos.
 */
return new class {
    public function up(PDO $securityPdo, PDO $systemPdo): void
    {
        $hasColumn = static function (PDO $pdo, string $table, string $column): bool {
            $stmt = $pdo->prepare(
                'SELECT 1 FROM INFORMATION_SCHEMA.COLUMNS
                 WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = :t AND COLUMN_NAME = :c LIMIT 1'
            );
            $stmt->execute([':t' => $table, ':c' => $column]);
            return (bool) $stmt->fetchColumn();
        };

        $hasTable = static function (PDO $pdo, string $table): bool {
            $stmt = $pdo->prepare(
                'SELECT 1 FROM INFORMATION_SCHEMA.TABLES
                 WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = :t LIMIT 1'
            );
            $stmt->execute([':t' => $table]);
            return (bool) $stmt->fetchColumn();
        };

        $hasFk = static function (PDO $pdo, string $table, string $fkName): bool {
            $stmt = $pdo->prepare(
                'SELECT 1 FROM INFORMATION_SCHEMA.TABLE_CONSTRAINTS
                 WHERE CONSTRAINT_SCHEMA = DATABASE() AND TABLE_NAME = :t
                   AND CONSTRAINT_NAME = :fk AND CONSTRAINT_TYPE = "FOREIGN KEY" LIMIT 1'
            );
            $stmt->execute([':t' => $table, ':fk' => $fkName]);
            return (bool) $stmt->fetchColumn();
        };

        $dropIndexesOnColumns = static function (PDO $pdo, string $table, array $columns): void {
            if (empty($columns)) {
                return;
            }
            $placeholders = implode(',', array_fill(0, count($columns), '?'));
            $stmt = $pdo->prepare(
                "SELECT DISTINCT INDEX_NAME
                 FROM INFORMATION_SCHEMA.STATISTICS
                 WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ?
                   AND INDEX_NAME <> 'PRIMARY' AND COLUMN_NAME IN ({$placeholders})"
            );
            $stmt->execute(array_merge([$table], $columns));
            foreach ($stmt->fetchAll(PDO::FETCH_COLUMN) as $idx) {
                $pdo->exec("ALTER TABLE `{$table}` DROP INDEX `{$idx}`");
            }
        };

        $hasIndex = static function (PDO $pdo, string $table, string $indexName): bool {
            $stmt = $pdo->prepare(
                'SELECT 1 FROM INFORMATION_SCHEMA.STATISTICS
                 WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = :t AND INDEX_NAME = :idx LIMIT 1'
            );
            $stmt->execute([':t' => $table, ':idx' => $indexName]);
            return (bool) $stmt->fetchColumn();
        };

        // =========================================================================
        // 1. BASE DE DATOS DE SISTEMA (siga13_sistema)
        // =========================================================================

        // 1a. Normalizar mayúsculas en cédulas/RIF y placas (diferencia explícita V-/E-/J-/G-/P-)
        $systemPdo->exec("UPDATE cliente SET cedula_rif = UPPER(TRIM(cedula_rif))");
        $systemPdo->exec("UPDATE trabajador SET cedula = UPPER(TRIM(cedula))");
        $systemPdo->exec("UPDATE vehiculo SET placa = UPPER(TRIM(placa))");

        // 1b. Limpiar órdenes cerradas con puesto aún ocupado o fecha_entrega nula
        $systemPdo->exec(
            "UPDATE orden_trabajo
             SET id_puesto = NULL,
                 fecha_entrega = COALESCE(fecha_entrega, creado_en)
             WHERE estado_orden IN ('Entregada', 'Rechazada_Pagada')
               AND (id_puesto IS NOT NULL OR fecha_entrega IS NULL)"
        );

        // 1c. Depurar categoría de prueba residual en papelera si no tiene repuestos asociados
        $systemPdo->exec(
            "DELETE c FROM categoria_repuesto c
             LEFT JOIN repuesto r ON r.id_categoria = c.id_categoria
             WHERE c.id_categoria = 'CATR-ADMI-20261221005940-0597AA65'
               AND c.eliminado_en IS NOT NULL
               AND r.id_repuesto IS NULL"
        );

        // 1d. Romper ciclo bidireccional usuario <-> trabajador (usuario.id_trabajador es la única FK)
        if ($hasColumn($systemPdo, 'trabajador', 'id_usuario_ref')) {
            $dropIndexesOnColumns($systemPdo, 'trabajador', ['id_usuario_ref']);
            $systemPdo->exec("ALTER TABLE trabajador DROP COLUMN id_usuario_ref");
        }

        // 1e. Normalizar `vehiculo` a 3FN (id_modelo NOT NULL -> modelo_vehiculo -> marca_vehiculo)
        if ($hasColumn($systemPdo, 'vehiculo', 'modelo') && $hasTable($systemPdo, 'modelo_vehiculo')) {
            $systemPdo->exec(
                "UPDATE vehiculo v
                 JOIN modelo_vehiculo m ON LOWER(TRIM(v.modelo)) = LOWER(TRIM(m.nombre_modelo))
                 SET v.id_modelo = m.id_modelo
                 WHERE v.id_modelo IS NULL"
            );
            $fallbackModelo = $systemPdo->query("SELECT id_modelo FROM modelo_vehiculo ORDER BY id_modelo ASC LIMIT 1")->fetchColumn();
            if ($fallbackModelo) {
                $stmtFill = $systemPdo->prepare("UPDATE vehiculo SET id_modelo = :m WHERE id_modelo IS NULL");
                $stmtFill->execute([':m' => $fallbackModelo]);
            }
        }
        if ($hasFk($systemPdo, 'vehiculo', 'fk_vehiculo_marca')) {
            $systemPdo->exec("ALTER TABLE vehiculo DROP FOREIGN KEY fk_vehiculo_marca");
        }
        if ($hasFk($systemPdo, 'vehiculo', 'fk_vehiculo_modelo')) {
            $systemPdo->exec("ALTER TABLE vehiculo DROP FOREIGN KEY fk_vehiculo_modelo");
        }
        $dropIndexesOnColumns($systemPdo, 'vehiculo', ['id_marca', 'id_modelo']);

        foreach (['id_marca', 'marca', 'modelo'] as $colVeh) {
            if ($hasColumn($systemPdo, 'vehiculo', $colVeh)) {
                $systemPdo->exec("ALTER TABLE vehiculo DROP COLUMN `{$colVeh}`");
            }
        }
        $systemPdo->exec("ALTER TABLE vehiculo MODIFY COLUMN id_modelo VARCHAR(35) NOT NULL");
        $systemPdo->exec(
            "ALTER TABLE vehiculo
             ADD CONSTRAINT fk_vehiculo_modelo
             FOREIGN KEY (id_modelo) REFERENCES modelo_vehiculo(id_modelo)
             ON DELETE RESTRICT ON UPDATE CASCADE"
        );

        // 1f. Normalizar `orden_trabajo` a 3FN (el cliente se resuelve vía orden_trabajo.id_vehiculo -> vehiculo.id_cliente)
        if ($hasFk($systemPdo, 'orden_trabajo', 'fk_orden_cliente')) {
            $systemPdo->exec("ALTER TABLE orden_trabajo DROP FOREIGN KEY fk_orden_cliente");
        }
        if ($hasColumn($systemPdo, 'orden_trabajo', 'id_cliente')) {
            $dropIndexesOnColumns($systemPdo, 'orden_trabajo', ['id_cliente']);
            $systemPdo->exec("ALTER TABLE orden_trabajo DROP COLUMN id_cliente");
        }

        // 1g. Consolidar `tasa_cambio_historico` dentro de `tasa_bcv` (libro mayor inmutable único)
        if (!$hasColumn($systemPdo, 'tasa_bcv', 'hora_registro')) {
            $systemPdo->exec("ALTER TABLE tasa_bcv ADD COLUMN hora_registro DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP AFTER fecha_vigencia");
        }
        if (!$hasColumn($systemPdo, 'tasa_bcv', 'brecha_pct')) {
            $systemPdo->exec("ALTER TABLE tasa_bcv ADD COLUMN brecha_pct DECIMAL(6, 2) NULL AFTER tasa_paralelo");
        }

        if ($hasColumn($systemPdo, 'tasa_bcv', 'actualizado_en')) {
            $systemPdo->exec(
                "UPDATE tasa_bcv
                 SET hora_registro = COALESCE(actualizado_en, creado_en, CONCAT(fecha_vigencia, ' 09:05:00')),
                     brecha_pct = CASE
                         WHEN tasa_bs_por_usd > 0 AND tasa_usdt IS NOT NULL AND tasa_usdt > 0
                             THEN ROUND(((tasa_usdt - tasa_bs_por_usd) / tasa_bs_por_usd) * 100, 2)
                         ELSE NULL
                     END"
            );
        }

        // Quitar índice único de fecha_vigencia para permitir múltiples snapshots inmutables por día
        $dropIndexesOnColumns($systemPdo, 'tasa_bcv', ['fecha_vigencia']);

        if ($hasTable($systemPdo, 'tasa_cambio_historico')) {
            $systemPdo->exec(
                "INSERT INTO tasa_bcv (id_tasa, fecha_vigencia, hora_registro, tasa_bs_por_usd, tasa_usdt, tasa_paralelo, brecha_pct, fuente, ventana_actualizacion, creado_en)
                 SELECT h.id_historico,
                        h.fecha_vigencia,
                        h.hora_registro,
                        h.tasa_bcv,
                        h.tasa_usdt,
                        h.tasa_paralelo,
                        h.brecha_pct,
                        h.fuente,
                        h.ventana_actualizacion,
                        h.creado_en
                 FROM tasa_cambio_historico h
                 WHERE NOT EXISTS (
                     SELECT 1 FROM tasa_bcv t
                     WHERE t.id_tasa = h.id_historico
                        OR (t.fecha_vigencia = h.fecha_vigencia AND t.hora_registro = h.hora_registro AND t.tasa_bs_por_usd = h.tasa_bcv)
                 )"
            );
            $systemPdo->exec("DROP TABLE tasa_cambio_historico");
        }

        if ($hasColumn($systemPdo, 'tasa_bcv', 'actualizado_en')) {
            $systemPdo->exec("ALTER TABLE tasa_bcv DROP COLUMN actualizado_en");
        }
        if (!$hasIndex($systemPdo, 'tasa_bcv', 'idx_tasa_fecha_hora')) {
            $systemPdo->exec("ALTER TABLE tasa_bcv ADD INDEX idx_tasa_fecha_hora (fecha_vigencia, hora_registro)");
        }

        // =========================================================================
        // 2. BASE DE DATOS DE SEGURIDAD (siga13_seguridad)
        // =========================================================================

        // 2a. Corregir colisión de orden = 13 en catálogo de módulos (MOD-BACK-013 pasa a 14)
        $securityPdo->exec("UPDATE modulo SET orden = 14 WHERE id_modulo = 'MOD-BACK-013' AND orden = 13");

        // 2b. Expirar sesiones vencidas que permanecían activas = 1
        $securityPdo->exec("UPDATE sesion SET activa = 0 WHERE activa = 1 AND expira_en < NOW()");

        // 2c. Eliminar columnas identitarias duplicadas en `usuario` (fuente única: siga13_sistema.trabajador)
        foreach (['cedula', 'nombre_completo'] as $colUsu) {
            if ($hasColumn($securityPdo, 'usuario', $colUsu)) {
                $dropIndexesOnColumns($securityPdo, 'usuario', [$colUsu]);
                $securityPdo->exec("ALTER TABLE usuario DROP COLUMN `{$colUsu}`");
            }
        }
        if (!$hasIndex($securityPdo, 'usuario', 'uq_usuario_trabajador')) {
            $dropIndexesOnColumns($securityPdo, 'usuario', ['id_trabajador']);
            $securityPdo->exec("ALTER TABLE usuario ADD UNIQUE INDEX uq_usuario_trabajador (id_trabajador)");
        }

        // 2d. Limpiar `imagen`: conservar únicamente `url_acceso NOT NULL` y hash SHA-256 único para evitar duplicados físicos
        if ($hasColumn($securityPdo, 'imagen', 'ruta_remota')) {
            $securityPdo->exec(
                "UPDATE imagen
                 SET url_acceso = COALESCE(NULLIF(url_acceso, ''), ruta_remota, '')
                 WHERE url_acceso IS NULL OR url_acceso = ''"
            );
            $securityPdo->exec("ALTER TABLE imagen DROP COLUMN ruta_remota");
        }
        $securityPdo->exec("ALTER TABLE imagen MODIFY COLUMN url_acceso VARCHAR(255) NOT NULL");
    }
};
