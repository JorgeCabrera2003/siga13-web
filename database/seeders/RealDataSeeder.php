<?php

declare(strict_types=1);

/**
 * Seeder de DATOS REALES operativos de Auto 2013 C.A.
 * Carga catálogo de servicios del taller, herramientas reales y aliados base (idempotente).
 */
return new class {
    public function run(PDO $securityPdo, PDO $systemPdo): int
    {
        $count = 0;

        // 1. Catálogo real de servicios del taller (normalizado hacia id_especialidad)
        $servicios = [
            ['SERV-001', 'Cambio de Aceite y Filtro', 'ESPE-SEED-005', 15.00, 5000, 6],
            ['SERV-002', 'Escaneo Automotriz Computarizado', 'ESPE-SEED-004', 30.00, null, null],
            ['SERV-003', 'Mantenimiento de Frenos (4 ruedas)', 'ESPE-SEED-003', 45.00, 20000, 12],
            ['SERV-004', 'Revisión y Ajuste de Tren Delantero', 'ESPE-SEED-003', 40.00, 15000, 12],
            ['SERV-005', 'Limpieza de Inyectores por Ultrasonido', 'ESPE-SEED-005', 35.00, 20000, 12],
            ['SERV-006', 'Cambio de Kit de Tiempo', 'ESPE-SEED-002', 90.00, 60000, 36],
            ['SERV-007', 'Cambio de Kit de Croche / Embrague', 'ESPE-SEED-002', 85.00, null, null],
            ['SERV-008', 'Diagnóstico de Sistema Eléctrico', 'ESPE-SEED-004', 30.00, null, null],
        ];
        $stmtServ = $systemPdo->prepare(
            "INSERT IGNORE INTO catalogo_servicio
             (id_servicio, nombre_servicio, id_especialidad, precio_mano_obra_ref_usd, km_intervalo_sugerido, meses_intervalo_sugerido, estado)
             VALUES (?, ?, ?, ?, ?, ?, 1)"
        );
        foreach ($servicios as $s) {
            $stmtServ->execute($s);
            $count += $stmtServ->rowCount();
        }

        // 2. Equipos y herramientas reales del galpón
        $equipos = [
            ['EQUI-001', 'EQ-ESC-01', 'Escáner Automotriz Launch X431', 'Diagnostico', 'Operativo', 'Bahía 5'],
            ['EQUI-002', 'EQ-POL-01', 'Polipasto / Señorita 2 Toneladas', 'Elevacion', 'Operativo', 'Bahía 1'],
            ['EQUI-003', 'EQ-INY-01', 'Banco de Prueba y Ultrasonido de Inyectores', 'Diagnostico', 'Operativo', 'Bahía 6'],
            ['EQUI-004', 'EQ-COM-01', 'Compresor de Aire Industrial 200L', 'Neumatica', 'Operativo', 'Galpón Fondo'],
            ['EQUI-005', 'EQ-GAT-01', 'Gato Hidráulico de Patín 3 Toneladas', 'Elevacion', 'Operativo', 'Galpón Central'],
        ];
        $stmtEq = $systemPdo->prepare(
            "INSERT IGNORE INTO equipo_herramienta_taller
             (id_equipo, codigo_interno, nombre, categoria_equipo, estado_operativo, ubicacion)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        foreach ($equipos as $e) {
            $stmtEq->execute($e);
            $count += $stmtEq->rowCount();
        }

        // 3. Aliados externos reales de referencia
        $aliados = [
            ['ALIE-001', 'Rectificadora Lara C.A.', 'Rectificación de motores y cámaras', '0251-2371122', 'Sr. Carlos Méndez'],
            ['ALIE-002', 'Auto Frío Barquisimeto', 'Aire acondicionado automotriz', '0414-5550199', 'Ing. Luis Peña'],
        ];
        $stmtAl = $systemPdo->prepare(
            "INSERT IGNORE INTO aliado_externo (id_aliado, nombre_comercial, especialidad, telefono, contacto, estado)
             VALUES (?, ?, ?, ?, ?, 1)"
        );
        foreach ($aliados as $a) {
            $stmtAl->execute($a);
            $count += $stmtAl->rowCount();
        }

        // 4. Notificaciones iniciales de bienvenida (si el usuario aún no tiene)
        $notifsBase = [
            ['NOTI-ADM-001', 'USUA-ADM-001', 'Bienvenido a SIGA13', 'Tienes el control del taller y repuestos listo para operar.', 'sistema'],
            ['NOTI-ADM-002', 'USUA-ADM-001', 'Tasa BCV configurada', 'Recuerda verificar la tasa BCV del día antes de cobrar en bolívares.', 'sistema'],
            ['NOTI-GER-001', 'USUA-GER-001', 'Bienvenido a SIGA13', 'Panel gerencial activo con 8 bahías y 2 puestos de espera.', 'sistema'],
        ];
        $stmtNotif = $securityPdo->prepare(
            "INSERT IGNORE INTO notificacion (id_notificacion, id_usuario, titulo, mensaje, tipo, leida)
             VALUES (?, ?, ?, ?, ?, 0)"
        );
        foreach ($notifsBase as $n) {
            $stmtNotif->execute($n);
            $count += $stmtNotif->rowCount();
        }

        return $count;
    }
};
