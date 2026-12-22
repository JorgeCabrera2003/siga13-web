<?php

declare(strict_types=1);

return new class {
    public function up(PDO $securityPdo, PDO $systemPdo): void
    {
        // 1. Tabla normalizada de ficha de inspección al recibir un vehículo (CUN-05)
        $systemPdo->exec(
            "CREATE TABLE IF NOT EXISTS recepcion_vehiculo (
                id_recepcion VARCHAR(35) NOT NULL PRIMARY KEY,
                id_orden VARCHAR(35) NOT NULL UNIQUE,
                kilometraje_ingreso INT UNSIGNED NOT NULL DEFAULT 0,
                nivel_combustible ENUM('Reserva','1/4','1/2','3/4','Lleno') NOT NULL DEFAULT '1/4',
                checklist_json TEXT NULL,
                zonas_danio_json TEXT NULL,
                accesorios_notas VARCHAR(300) NULL,
                observaciones_cliente VARCHAR(300) NULL,
                recibido_por_trabajador VARCHAR(35) NULL,
                creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                CONSTRAINT fk_recv_orden FOREIGN KEY (id_orden) REFERENCES orden_trabajo(id_orden) ON DELETE CASCADE ON UPDATE CASCADE,
                CONSTRAINT fk_recv_trabajador FOREIGN KEY (recibido_por_trabajador) REFERENCES trabajador(id_trabajador) ON DELETE SET NULL ON UPDATE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
        );

        // 2. Evidencia fotográfica de recepción (vínculo con Galería / ImgProxy en siga13_seguridad.imagen)
        $systemPdo->exec(
            "CREATE TABLE IF NOT EXISTS recepcion_evidencia (
                id_evidencia VARCHAR(35) NOT NULL PRIMARY KEY,
                id_recepcion VARCHAR(35) NOT NULL,
                id_imagen VARCHAR(35) NOT NULL,
                zona_vehiculo VARCHAR(60) NOT NULL DEFAULT 'General',
                nota_foto VARCHAR(140) NULL,
                creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                INDEX idx_reve_recepcion (id_recepcion),
                CONSTRAINT fk_reve_recepcion FOREIGN KEY (id_recepcion) REFERENCES recepcion_vehiculo(id_recepcion) ON DELETE CASCADE ON UPDATE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
        );

        // 3. Registrar módulos Clientes, Vehículos, Trabajadores y Recepción de Vehículos (CUN-05)
        $modulos = [
            ['id' => 'MOD-CLIE-015', 'cod' => 'CLIE', 'nom' => 'Clientes',                 'ruta' => 'Cliente',    'ord' => 15],
            ['id' => 'MOD-VEHI-016', 'cod' => 'VEHI', 'nom' => 'Vehículos',                'ruta' => 'Vehiculo',   'ord' => 16],
            ['id' => 'MOD-TRAB-017', 'cod' => 'TRAB', 'nom' => 'Trabajadores',             'ruta' => 'Trabajador', 'ord' => 17],
            ['id' => 'MOD-RECE-018', 'cod' => 'RECE', 'nom' => 'Recepción de Vehículos',   'ruta' => 'Recepcion',  'ord' => 18],
        ];

        $matrizPermisos = [
            'ROL-GER-001' => [
                'CLIE' => [1, 1, 1, 1],
                'VEHI' => [1, 1, 1, 1],
                'TRAB' => [1, 1, 1, 1],
                'RECE' => [1, 1, 1, 1],
            ],
            'ROL-ADM-002' => [
                'CLIE' => [1, 1, 1, 0],
                'VEHI' => [1, 1, 1, 0],
                'TRAB' => [1, 1, 1, 0],
                'RECE' => [1, 1, 1, 0],
            ],
            'ROL-JEF-003' => [
                'CLIE' => [1, 0, 0, 0],
                'VEHI' => [1, 1, 1, 0],
                'TRAB' => [1, 0, 0, 0],
                'RECE' => [1, 1, 1, 0],
            ],
        ];

        foreach ($modulos as $m) {
            $ex = $securityPdo->prepare('SELECT id_modulo FROM modulo WHERE codigo_modulo = :c LIMIT 1');
            $ex->execute([':c' => $m['cod']]);
            $row = $ex->fetch();
            if ($row) {
                $idMod = (string) $row['id_modulo'];
                $securityPdo->prepare('UPDATE modulo SET nombre_modulo = :n, ruta = :r, orden = :o, estado = 1 WHERE id_modulo = :id')
                    ->execute([':n' => $m['nom'], ':r' => $m['ruta'], ':o' => $m['ord'], ':id' => $idMod]);
            } else {
                $idMod = $m['id'];
                $securityPdo->prepare(
                    'INSERT INTO modulo (id_modulo, codigo_modulo, nombre_modulo, ruta, orden, estado)
                     VALUES (:id, :c, :n, :r, :o, 1)'
                )->execute([':id' => $idMod, ':c' => $m['cod'], ':n' => $m['nom'], ':r' => $m['ruta'], ':o' => $m['ord']]);
            }

            foreach ($matrizPermisos as $rol => $permPorCod) {
                $rolExiste = $securityPdo->prepare('SELECT 1 FROM rol WHERE id_rol = :r LIMIT 1');
                $rolExiste->execute([':r' => $rol]);
                if (!$rolExiste->fetch()) {
                    continue;
                }
                [$ver, $crear, $editar, $eliminar] = $permPorCod[$m['cod']];
                $idPerm = 'PER-' . substr($rol, 4, 3) . '-' . $m['cod'];

                $exPerm = $securityPdo->prepare('SELECT id_permiso FROM permiso WHERE id_rol = :r AND id_modulo = :m LIMIT 1');
                $exPerm->execute([':r' => $rol, ':m' => $idMod]);
                if (!$exPerm->fetch()) {
                    $securityPdo->prepare(
                        'INSERT INTO permiso (id_permiso, id_rol, id_modulo, puede_ver, puede_crear, puede_editar, puede_eliminar)
                         VALUES (:id, :r, :m, :v, :c, :e, :d)'
                    )->execute([':id' => $idPerm, ':r' => $rol, ':m' => $idMod, ':v' => $ver, ':c' => $crear, ':e' => $editar, ':d' => $eliminar]);
                }
            }
        }

        // 4. Sembrar fichas de recepción para órdenes activas previas que aún no tengan inspección
        $ordenesSinFicha = $systemPdo->query(
            "SELECT o.id_orden, o.id_trabajador_jefe, o.falla_reportada, v.kilometraje_actual
             FROM orden_trabajo o
             JOIN vehiculo v ON v.id_vehiculo = o.id_vehiculo
             LEFT JOIN recepcion_vehiculo r ON r.id_orden = o.id_orden
             WHERE r.id_recepcion IS NULL"
        )->fetchAll();

        if (!empty($ordenesSinFicha)) {
            $ins = $systemPdo->prepare(
                'INSERT INTO recepcion_vehiculo
                 (id_recepcion, id_orden, kilometraje_ingreso, nivel_combustible, checklist_json, zonas_danio_json, accesorios_notas, observaciones_cliente, recibido_por_trabajador)
                 VALUES (:id, :ord, :km, :comb, :chk, :danios, :acc, :obs, :trab)'
            );
            $idx = 1;
            foreach ($ordenesSinFicha as $ord) {
                $ins->execute([
                    ':id'     => 'RECV-SEED-' . str_pad((string) $idx, 3, '0', STR_PAD_LEFT),
                    ':ord'    => $ord['id_orden'],
                    ':km'     => (int) ($ord['kilometraje_actual'] ?? 0),
                    ':comb'   => '1/2',
                    ':chk'    => json_encode(['gato' => true, 'caucho_repuesto' => true, 'triangulo' => true, 'reproductor' => true, 'documentos' => true, 'luces' => true], JSON_UNESCAPED_UNICODE),
                    ':danios' => json_encode([], JSON_UNESCAPED_UNICODE),
                    ':acc'    => 'Llave original, triángulo y caucho de repuesto verificados.',
                    ':obs'    => (string) ($ord['falla_reportada'] ?? ''),
                    ':trab'   => $ord['id_trabajador_jefe'] ?: null,
                ]);
                $idx++;
            }
        }
    }
};
