<?php

declare(strict_types=1);

namespace App\Models\System;

use App\Core\Database;
use App\Traits\IdGeneratorTrait;
use App\Traits\ValidationTrait;
use InvalidArgumentException;
use PDO;

/**
 * Módulo Transaccional: Control de Bahías del Galpón y Espera Frontal (OCUP).
 * Gestiona ingresos, traslados entre bahías/frente, avance técnico y salidas con concurrencia InnoDB (FOR UPDATE).
 */
final class ControlBahias extends Database
{
    use IdGeneratorTrait;
    use ValidationTrait;

    private const ESTADOS_ACTIVOS = "('Recepcionada','En_Diagnostico','Presupuestada','En_Reparacion','Listo_Entrega')";

    private string $idPuesto = '';
    private string $idPuestoDestino = '';
    private string $idOrden = '';
    private string $idVehiculo = '';
    private string $idTrabajadorJefe = '';
    private string $estadoOrden = 'Recepcionada';
    private string $estadoSalida = 'Entregada';
    private string $estadoFisico = 'Disponible';
    private string $fallaReportada = '';
    private string $diagnosticoTecnico = '';
    private string $motivo = '';

    // Datos opcionales para ingreso rápido de cliente + vehículo nuevo
    private string $cedulaCliente = '';
    private string $nombreCliente = '';
    private string $telefonoCliente = '';
    private string $placa = '';
    private string $marca = '';
    private string $modelo = '';
    private int $anio = 2020;
    private string $color = 'Blanco';
    private int $kilometraje = 0;

    public function setIdPuesto(string $val): void { $this->idPuesto = $this->validarPatron($val, 'id', 'Puesto de taller'); }
    public function setIdPuestoDestino(string $val): void { $this->idPuestoDestino = $this->validarPatron($val, 'id', 'Puesto destino'); }
    public function setIdOrden(string $val): void { $this->idOrden = $this->validarPatron($val, 'id', 'Orden de trabajo'); }
    public function setIdVehiculo(string $val): void { $this->idVehiculo = $this->validarPatron($val, 'id', 'Vehículo'); }

    public function setIdTrabajadorJefe(string $val): void
    {
        $val = trim($val);
        $this->idTrabajadorJefe = $val !== '' ? $this->validarPatron($val, 'id', 'Mecánico asignado') : '';
    }

    public function setEstadoOrden(string $val): void
    {
        $permitidos = ['Recepcionada', 'En_Diagnostico', 'Presupuestada', 'En_Reparacion', 'Listo_Entrega'];
        if (!in_array($val, $permitidos, true)) {
            throw new InvalidArgumentException('Estado de orden no válido.');
        }
        $this->estadoOrden = $val;
    }

    public function setEstadoSalida(string $val): void
    {
        $this->estadoSalida = in_array($val, ['Entregada', 'Rechazada_Pagada'], true) ? $val : 'Entregada';
    }

    public function setEstadoFisico(string $val): void
    {
        $this->estadoFisico = in_array($val, ['Disponible', 'Mantenimiento'], true) ? $val : 'Disponible';
    }

    public function setFallaReportada(string $val): void
    {
        $clean = trim(strip_tags($val));
        if (mb_strlen($clean) < 3) {
            throw new InvalidArgumentException('Describe brevemente el motivo o falla de ingreso (mínimo 3 caracteres).');
        }
        $this->fallaReportada = mb_substr($clean, 0, 500);
    }

    public function setDiagnosticoTecnico(string $val): void
    {
        $this->diagnosticoTecnico = mb_substr(trim(strip_tags($val)), 0, 800);
    }

    public function setMotivo(string $val): void
    {
        $this->motivo = mb_substr(trim(strip_tags($val)), 0, 180);
    }

    public function setDatosRapidos(array $post): void
    {
        $ced = strtoupper(trim((string) ($post['cedula_rif'] ?? '')));
        $nom = trim((string) ($post['nombre_cliente'] ?? ''));
        $tel = trim((string) ($post['telefono_whatsapp'] ?? ''));
        $placa = strtoupper(preg_replace('/\s+/', '', (string) ($post['placa'] ?? '')) ?? '');
        $marca = trim((string) ($post['marca'] ?? ''));
        $modelo = trim((string) ($post['modelo'] ?? ''));

        if ($ced === '' || $nom === '') {
            throw new InvalidArgumentException('Ingresa la cédula/RIF y el nombre del cliente.');
        }
        if ($placa === '' || strlen($placa) < 5 || strlen($placa) > 12) {
            throw new InvalidArgumentException('Ingresa una placa válida (5 a 12 caracteres).');
        }
        if ($marca === '' || $modelo === '') {
            throw new InvalidArgumentException('Indica la marca y modelo del vehículo.');
        }

        $this->cedulaCliente = mb_substr($ced, 0, 20);
        $this->nombreCliente = mb_substr($nom, 0, 120);
        $this->telefonoCliente = $tel !== '' ? mb_substr($tel, 0, 25) : '0412-0000000';
        $this->placa = $placa;
        $this->marca = mb_substr($marca, 0, 50);
        $this->modelo = mb_substr($modelo, 0, 60);
        $this->anio = max(1970, min((int) date('Y') + 1, (int) ($post['anio'] ?? date('Y'))));
        $colorRaw = trim((string) ($post['color'] ?? 'Blanco')) ?: 'Blanco';
        if (!preg_match('/^[A-Za-zÁÉÍÓÚáéíóúñÑ\s]{3,35}$/u', $colorRaw)) {
            throw new InvalidArgumentException('El color seleccionado no es válido.');
        }
        $this->color = $colorRaw;
        $this->kilometraje = max(0, (int) ($post['kilometraje_actual'] ?? 0));
    }

    public function Transaccion(array $peticion): array
    {
        return match ($peticion['peticion'] ?? '') {
            'mapa'                  => $this->obtenerMapa(),
            'ingresar'              => $this->ingresarVehiculo(false),
            'ingresar_rapido'       => $this->ingresarVehiculo(true),
            'trasladar'             => $this->trasladarVehiculo(),
            'actualizar_orden'      => $this->actualizarOrdenEnBahia(),
            'liberar'               => $this->liberarBahia(),
            'cambiar_estado_puesto' => $this->cambiarEstadoPuestoRapido(),
            default                 => ['ok' => false, 'resultado' => 400, 'mensaje' => 'Petición no válida.'],
        };
    }

    private function obtenerMapa(): array
    {
        $pdo = $this->LlamarConexion('system');

        $puestos = $pdo->query(
            "SELECT p.id_puesto, p.codigo_puesto, p.nombre_puesto, p.zona, p.especialidad_sugerida, p.pos_x, p.pos_y, p.estado_fisico,
                    o.id_orden, o.codigo_orden, o.estado_orden, o.falla_reportada, o.diagnostico_tecnico, o.fecha_ingreso, o.id_trabajador_jefe,
                    v.id_vehiculo, v.placa, v.marca, v.modelo, v.anio, v.color, v.kilometraje_actual,
                    c.id_cliente, c.nombre_razon_social AS cliente_nombre, c.telefono_whatsapp AS cliente_telefono,
                    t.nombre_completo AS mecanico_nombre
             FROM puesto_taller p
             LEFT JOIN orden_trabajo o ON o.id_puesto = p.id_puesto AND o.estado_orden IN " . self::ESTADOS_ACTIVOS . "
             LEFT JOIN vehiculo v ON v.id_vehiculo = o.id_vehiculo
             LEFT JOIN cliente c ON c.id_cliente = o.id_cliente
             LEFT JOIN trabajador t ON t.id_trabajador = o.id_trabajador_jefe
             WHERE p.eliminado_en IS NULL AND p.estado_fisico <> 'Inactivo'
             ORDER BY p.zona ASC, p.pos_y ASC, p.pos_x ASC, p.codigo_puesto ASC"
        )->fetchAll();

        $vehiculosDisp = $pdo->query(
            "SELECT v.id_vehiculo, v.placa, v.marca, v.modelo, v.anio, v.color, v.kilometraje_actual,
                    c.id_cliente, c.nombre_razon_social AS cliente_nombre, c.telefono_whatsapp AS cliente_telefono
             FROM vehiculo v
             INNER JOIN cliente c ON c.id_cliente = v.id_cliente
             WHERE v.estado = 1 AND v.eliminado_en IS NULL
               AND NOT EXISTS (
                   SELECT 1 FROM orden_trabajo o
                   WHERE o.id_vehiculo = v.id_vehiculo AND o.estado_orden IN " . self::ESTADOS_ACTIVOS . "
               )
             ORDER BY v.placa ASC"
        )->fetchAll();

        $mecanicos = $pdo->query(
            "SELECT id_trabajador, nombre_completo, rol_oficial, especialidad_principal
             FROM trabajador
             WHERE estado = 1 AND eliminado_en IS NULL
             ORDER BY FIELD(rol_oficial, 'Jefe de Mecánica','Mecánico General','Ayudante de Mecánica','Gerente General','Encargado de Administración y Ventas'), nombre_completo ASC"
        )->fetchAll();

        $movimientos = $pdo->query(
            "SELECT m.id_movimiento, m.tipo_movimiento, m.motivo, m.fecha_movimiento,
                    v.placa, v.marca, v.modelo, v.color,
                    po.codigo_puesto AS puesto_origen, pd.codigo_puesto AS puesto_destino,
                    o.codigo_orden
             FROM movimiento_puesto m
             INNER JOIN vehiculo v ON v.id_vehiculo = m.id_vehiculo
             LEFT JOIN puesto_taller po ON po.id_puesto = m.id_puesto_origen
             LEFT JOIN puesto_taller pd ON pd.id_puesto = m.id_puesto_destino
             LEFT JOIN orden_trabajo o ON o.id_orden = m.id_orden
             ORDER BY m.fecha_movimiento DESC
             LIMIT 25"
        )->fetchAll();

        $this->DestruirConexion();

        $resumen = [
            'libres_galpon'  => 0,
            'ocupados_galpon' => 0,
            'total_galpon'   => 0,
            'libres_frente'  => 0,
            'ocupados_frente' => 0,
            'total_frente'   => 0,
            'mantenimiento'  => 0,
        ];

        foreach ($puestos as $p) {
            $ocupado = !empty($p['id_orden']);
            $mant = $p['estado_fisico'] === 'Mantenimiento';
            if ($mant) {
                $resumen['mantenimiento']++;
            }
            if ($p['zona'] === 'Espera_Frente') {
                $resumen['total_frente']++;
                if (!$mant) {
                    $ocupado ? $resumen['ocupados_frente']++ : $resumen['libres_frente']++;
                }
            } else {
                $resumen['total_galpon']++;
                if (!$mant) {
                    $ocupado ? $resumen['ocupados_galpon']++ : $resumen['libres_galpon']++;
                }
            }
        }

        return [
            'ok'        => true,
            'resultado' => 200,
            'data'      => [
                'puestos'               => $puestos,
                'vehiculos_disponibles' => $vehiculosDisp,
                'mecanicos'             => $mecanicos,
                'movimientos'           => $movimientos,
                'resumen'               => $resumen,
            ],
        ];
    }

    private function ingresarVehiculo(bool $esRapido): array
    {
        $pdo = $this->LlamarConexion('system');
        $pdo->beginTransaction();

        try {
            $puesto = $this->bloquearPuestoDisponible($pdo, $this->idPuesto);

            if ($esRapido) {
                [$idCliente, $idVehiculo] = $this->crearORecuperarVehiculoRapido($pdo);
            } else {
                $stmtV = $pdo->prepare('SELECT id_vehiculo, id_cliente FROM vehiculo WHERE id_vehiculo = :id AND estado = 1 AND eliminado_en IS NULL LIMIT 1');
                $stmtV->execute([':id' => $this->idVehiculo]);
                $v = $stmtV->fetch();
                if (!$v) {
                    throw new InvalidArgumentException('Vehículo no encontrado o inactivo.');
                }
                $idVehiculo = (string) $v['id_vehiculo'];
                $idCliente = (string) $v['id_cliente'];
            }

            // Verificar que el vehículo no esté ya en otro puesto activo
            $stmtAct = $pdo->prepare(
                "SELECT o.id_orden, p.codigo_puesto
                 FROM orden_trabajo o
                 LEFT JOIN puesto_taller p ON p.id_puesto = o.id_puesto
                 WHERE o.id_vehiculo = :v AND o.estado_orden IN " . self::ESTADOS_ACTIVOS . " LIMIT 1"
            );
            $stmtAct->execute([':v' => $idVehiculo]);
            if ($ordAct = $stmtAct->fetch()) {
                $codP = $ordAct['codigo_puesto'] ?: 'otra orden activa';
                throw new InvalidArgumentException("Este vehículo ya se encuentra dentro del taller ({$codP}).");
            }

            $this->validarMecanicoSiAplica($pdo);

            $idOrden = self::generarId('ORDE');
            $codOrden = 'OT-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));
            $estadoIni = $puesto['zona'] === 'Espera_Frente' ? 'Recepcionada' : $this->estadoOrden;

            $pdo->prepare(
                'INSERT INTO orden_trabajo (id_orden, codigo_orden, id_vehiculo, id_cliente, id_puesto, id_trabajador_jefe, falla_reportada, estado_orden, fecha_ingreso)
                 VALUES (:id, :cod, :veh, :cli, :puesto, :mec, :falla, :est, NOW())'
            )->execute([
                ':id'     => $idOrden,
                ':cod'    => $codOrden,
                ':veh'    => $idVehiculo,
                ':cli'    => $idCliente,
                ':puesto' => $this->idPuesto,
                ':mec'    => $this->idTrabajadorJefe !== '' ? $this->idTrabajadorJefe : null,
                ':falla'  => $this->fallaReportada,
                ':est'    => $estadoIni,
            ]);

            $this->registrarMovimiento($pdo, $idOrden, $idVehiculo, null, $this->idPuesto, 'INGRESO', "Ingreso directo a {$puesto['codigo_puesto']}");

            $pdo->commit();
            $this->DestruirConexion();

            return [
                'ok'        => true,
                'resultado' => 201,
                'mensaje'   => "Vehículo estacionado en {$puesto['codigo_puesto']} ({$codOrden}).",
                'data'      => ['id_orden' => $idOrden, 'id_puesto' => $this->idPuesto],
            ];
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $this->DestruirConexion();
            throw $e;
        }
    }

    private function trasladarVehiculo(): array
    {
        if ($this->idPuesto === $this->idPuestoDestino) {
            throw new InvalidArgumentException('Selecciona un puesto destino diferente al actual.');
        }

        $pdo = $this->LlamarConexion('system');
        $pdo->beginTransaction();

        try {
            $stmtOrd = $pdo->prepare(
                "SELECT o.id_orden, o.id_vehiculo, o.id_puesto, o.estado_orden, p.codigo_puesto AS origen_cod
                 FROM orden_trabajo o
                 LEFT JOIN puesto_taller p ON p.id_puesto = o.id_puesto
                 WHERE o.id_orden = :id AND o.estado_orden IN " . self::ESTADOS_ACTIVOS . " LIMIT 1 FOR UPDATE"
            );
            $stmtOrd->execute([':id' => $this->idOrden]);
            $ord = $stmtOrd->fetch();
            if (!$ord) {
                throw new InvalidArgumentException('La orden seleccionada ya fue cerrada o no existe.');
            }

            $destino = $this->bloquearPuestoDisponible($pdo, $this->idPuestoDestino);
            $origenId = (string) ($ord['id_puesto'] ?: $this->idPuesto);
            $origenCod = (string) ($ord['origen_cod'] ?: 'previo');

            // Si pasa de espera frontal al galpón y seguía en Recepcionada, avanza a En_Diagnostico automáticamente
            $nuevoEstado = ($ord['estado_orden'] === 'Recepcionada' && $destino['zona'] === 'Galpon')
                ? 'En_Diagnostico'
                : (string) $ord['estado_orden'];

            $pdo->prepare('UPDATE orden_trabajo SET id_puesto = :dest, estado_orden = :est WHERE id_orden = :id')
                ->execute([':dest' => $this->idPuestoDestino, ':est' => $nuevoEstado, ':id' => $this->idOrden]);

            $motivo = $this->motivo !== '' ? $this->motivo : "Traslado de {$origenCod} a {$destino['codigo_puesto']}";
            $this->registrarMovimiento($pdo, $this->idOrden, (string) $ord['id_vehiculo'], $origenId, $this->idPuestoDestino, 'TRASLADO', $motivo);

            $pdo->commit();
            $this->DestruirConexion();

            return [
                'ok'        => true,
                'resultado' => 200,
                'mensaje'   => "Vehículo trasladado de {$origenCod} a {$destino['codigo_puesto']}.",
                'data'      => ['id_orden' => $this->idOrden, 'id_puesto_origen' => $origenId, 'id_puesto_destino' => $this->idPuestoDestino],
            ];
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $this->DestruirConexion();
            throw $e;
        }
    }

    private function actualizarOrdenEnBahia(): array
    {
        $pdo = $this->LlamarConexion('system');
        $stmt = $pdo->prepare("SELECT id_orden FROM orden_trabajo WHERE id_orden = :id AND estado_orden IN " . self::ESTADOS_ACTIVOS . ' LIMIT 1');
        $stmt->execute([':id' => $this->idOrden]);
        if (!$stmt->fetch()) {
            $this->DestruirConexion();
            throw new InvalidArgumentException('La orden ya fue cerrada o no existe.');
        }

        $this->validarMecanicoSiAplica($pdo);

        $pdo->prepare(
            'UPDATE orden_trabajo
             SET estado_orden = :est,
                 id_trabajador_jefe = :mec,
                 diagnostico_tecnico = :diag
             WHERE id_orden = :id'
        )->execute([
            ':est'  => $this->estadoOrden,
            ':mec'  => $this->idTrabajadorJefe !== '' ? $this->idTrabajadorJefe : null,
            ':diag' => $this->diagnosticoTecnico !== '' ? $this->diagnosticoTecnico : null,
            ':id'   => $this->idOrden,
        ]);
        $this->DestruirConexion();

        return ['ok' => true, 'resultado' => 200, 'mensaje' => 'Avance del vehículo actualizado.', 'data' => ['id_orden' => $this->idOrden]];
    }

    private function liberarBahia(): array
    {
        $pdo = $this->LlamarConexion('system');
        $pdo->beginTransaction();

        try {
            $stmtOrd = $pdo->prepare(
                "SELECT o.id_orden, o.id_vehiculo, o.id_puesto, p.codigo_puesto
                 FROM orden_trabajo o
                 LEFT JOIN puesto_taller p ON p.id_puesto = o.id_puesto
                 WHERE o.id_orden = :id AND o.estado_orden IN " . self::ESTADOS_ACTIVOS . " LIMIT 1 FOR UPDATE"
            );
            $stmtOrd->execute([':id' => $this->idOrden]);
            $ord = $stmtOrd->fetch();
            if (!$ord) {
                throw new InvalidArgumentException('Esta bahía ya fue liberada.');
            }

            $pdo->prepare('UPDATE orden_trabajo SET estado_orden = :est, fecha_entrega = NOW(), id_puesto = NULL WHERE id_orden = :id')
                ->execute([':est' => $this->estadoSalida, ':id' => $this->idOrden]);

            $puestoCod = $ord['codigo_puesto'] ?: 'taller';
            $motivo = $this->motivo !== ''
                ? $this->motivo
                : ($this->estadoSalida === 'Entregada' ? "Salida por entrega desde {$puestoCod}" : "Retiro del taller desde {$puestoCod}");

            $this->registrarMovimiento($pdo, $this->idOrden, (string) $ord['id_vehiculo'], (string) $ord['id_puesto'], null, 'SALIDA', $motivo);

            $pdo->commit();
            $this->DestruirConexion();

            return [
                'ok'        => true,
                'resultado' => 200,
                'mensaje'   => "Vehículo retirado de {$puestoCod}. El puesto quedó disponible.",
                'data'      => ['id_orden' => $this->idOrden, 'id_puesto' => $ord['id_puesto']],
            ];
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $this->DestruirConexion();
            throw $e;
        }
    }

    private function cambiarEstadoPuestoRapido(): array
    {
        $pdo = $this->LlamarConexion('system');
        if ($this->estadoFisico === 'Mantenimiento') {
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM orden_trabajo WHERE id_puesto = :id AND estado_orden IN " . self::ESTADOS_ACTIVOS);
            $stmt->execute([':id' => $this->idPuesto]);
            if ((int) $stmt->fetchColumn() > 0) {
                $this->DestruirConexion();
                throw new InvalidArgumentException('Saca primero el vehículo de esta bahía antes de ponerla en mantenimiento.');
            }
        }

        $pdo->prepare('UPDATE puesto_taller SET estado_fisico = :est WHERE id_puesto = :id AND eliminado_en IS NULL')
            ->execute([':est' => $this->estadoFisico, ':id' => $this->idPuesto]);
        $this->DestruirConexion();

        return ['ok' => true, 'resultado' => 200, 'mensaje' => "Bahía marcada como {$this->estadoFisico}."];
    }

    private function validarMecanicoSiAplica(PDO $pdo): void
    {
        if ($this->idTrabajadorJefe === '') {
            return;
        }
        $stmt = $pdo->prepare('SELECT id_trabajador FROM trabajador WHERE id_trabajador = :id AND estado = 1 AND eliminado_en IS NULL LIMIT 1');
        $stmt->execute([':id' => $this->idTrabajadorJefe]);
        if (!$stmt->fetch()) {
            throw new InvalidArgumentException('El mecánico seleccionado no existe o ya no está activo en el taller.');
        }
    }

    private function bloquearPuestoDisponible(PDO $pdo, string $idPuesto): array
    {
        $stmt = $pdo->prepare('SELECT * FROM puesto_taller WHERE id_puesto = :id AND eliminado_en IS NULL LIMIT 1 FOR UPDATE');
        $stmt->execute([':id' => $idPuesto]);
        $puesto = $stmt->fetch();
        if (!$puesto) {
            throw new InvalidArgumentException('El puesto seleccionado no existe.');
        }
        if ($puesto['estado_fisico'] !== 'Disponible') {
            throw new InvalidArgumentException("El puesto {$puesto['codigo_puesto']} está en {$puesto['estado_fisico']} y no puede recibir vehículos.");
        }

        $stmtOcc = $pdo->prepare("SELECT id_orden FROM orden_trabajo WHERE id_puesto = :id AND estado_orden IN " . self::ESTADOS_ACTIVOS . ' LIMIT 1 FOR UPDATE');
        $stmtOcc->execute([':id' => $idPuesto]);
        if ($stmtOcc->fetch()) {
            throw new InvalidArgumentException("El puesto {$puesto['codigo_puesto']} ya está ocupado por otro vehículo.");
        }
        return $puesto;
    }

    /**
     * @return array{0: string, 1: string}
     */
    private function crearORecuperarVehiculoRapido(PDO $pdo): array
    {
        $stmtV = $pdo->prepare('SELECT id_vehiculo, id_cliente FROM vehiculo WHERE placa = :pl LIMIT 1');
        $stmtV->execute([':pl' => $this->placa]);
        if ($v = $stmtV->fetch()) {
            return [(string) $v['id_cliente'], (string) $v['id_vehiculo']];
        }

        $stmtC = $pdo->prepare('SELECT id_cliente FROM cliente WHERE cedula_rif = :ced LIMIT 1');
        $stmtC->execute([':ced' => $this->cedulaCliente]);
        if ($c = $stmtC->fetch()) {
            $idCliente = (string) $c['id_cliente'];
        } else {
            $idCliente = self::generarId('CLIE');
            $pdo->prepare(
                'INSERT INTO cliente (id_cliente, cedula_rif, nombre_razon_social, telefono_whatsapp, tipo, estado)
                 VALUES (:id, :ced, :nom, :tel, :tipo, 1)'
            )->execute([
                ':id'   => $idCliente,
                ':ced'  => $this->cedulaCliente,
                ':nom'  => $this->nombreCliente,
                ':tel'  => $this->telefonoCliente,
                ':tipo' => 'Particular',
            ]);
        }

        $idVehiculo = self::generarId('VEHI');
        $pdo->prepare(
            'INSERT INTO vehiculo (id_vehiculo, id_cliente, placa, marca, modelo, anio, color, tipo_combustible, kilometraje_actual, estado)
             VALUES (:id, :cli, :pl, :mar, :mod, :anio, :col, :comb, :km, 1)'
        )->execute([
            ':id'   => $idVehiculo,
            ':cli'  => $idCliente,
            ':pl'   => $this->placa,
            ':mar'  => $this->marca,
            ':mod'  => $this->modelo,
            ':anio' => $this->anio,
            ':col'  => $this->color,
            ':comb' => 'Gasolina',
            ':km'   => $this->kilometraje,
        ]);

        return [$idCliente, $idVehiculo];
    }

    private function registrarMovimiento(PDO $pdo, string $idOrden, string $idVehiculo, ?string $origen, ?string $destino, string $tipo, string $motivo): void
    {
        $idMov = self::generarId('MOVP');
        $actor = $_SESSION['user']['id_usuario'] ?? null;
        $pdo->prepare(
            'INSERT INTO movimiento_puesto (id_movimiento, id_orden, id_vehiculo, id_puesto_origen, id_puesto_destino, tipo_movimiento, motivo, id_usuario_registro)
             VALUES (:id, :ord, :veh, :ori, :des, :tipo, :mot, :usr)'
        )->execute([
            ':id'   => $idMov,
            ':ord'  => $idOrden,
            ':veh'  => $idVehiculo,
            ':ori'  => $origen !== '' ? $origen : null,
            ':des'  => $destino !== '' ? $destino : null,
            ':tipo' => $tipo,
            ':mot'  => $motivo,
            ':usr'  => $actor,
        ]);
    }
}
