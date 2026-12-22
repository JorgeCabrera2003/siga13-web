<?php

declare(strict_types=1);

namespace App\Models\System;

use App\Core\Database;
use App\Traits\CrudEntityTrait;
use App\Traits\IdGeneratorTrait;
use App\Traits\ValidationTrait;
use InvalidArgumentException;
use PDO;
use RuntimeException;

/**
 * Modelo dueño exclusivo de la tabla siga13_sistema.cliente (SRP).
 */
final class Cliente extends Database
{
    use CrudEntityTrait;
    use IdGeneratorTrait;
    use ValidationTrait;

    private string $idCliente = '';
    private string $cedulaRif = '';
    private string $nombreRazonSocial = '';
    private string $telefonoWhatsapp = '0412-0000000';
    private string $tipo = 'Particular';
    private int $esConfianzaCredito = 0;
    private int $estado = 1;

    public function setIdCliente(string $val): void { $this->idCliente = $this->validarPatron($val, 'id', 'Cliente'); }
    public function setCedulaRif(string $val): void { $this->cedulaRif = $this->normalizarCedulaRif($val); }
    public function setNombreRazonSocial(string $val): void
    {
        $capitalizado = $this->capitalizarTexto($val, true);
        $this->nombreRazonSocial = $this->validarPatron($capitalizado, 'nombre_objeto', 'Nombre del cliente');
    }
    public function setTelefonoWhatsapp(string $val): void
    {
        $tel = $this->limpiarTexto($val);
        $this->telefonoWhatsapp = $tel !== ''
            ? $this->validarPatron($tel, 'telefono', 'Teléfono / WhatsApp', false)
            : '0412-0000000';
    }
    public function setTipo(string $val): void { $this->tipo = in_array($val, ['Particular', 'Flota'], true) ? $val : 'Particular'; }
    public function setEsConfianzaCredito(int $val): void { $this->esConfianzaCredito = $val === 1 ? 1 : 0; }
    public function setEstado(int $val): void { $this->estado = $val === 1 ? 1 : 0; }

    public function Transaccion(array $peticion): array
    {
        return match ($peticion['peticion'] ?? '') {
            'listar'             => $this->listar(),
            'listar_activos'     => $this->listarActivos(),
            'obtener'            => $this->obtenerPorId(),
            'validar_activo'     => $this->validarActivo(),
            'mapa_todos'         => $this->mapaTodos(),
            'buscar_o_registrar' => $this->buscarORegistrar(),
            'registrar'          => $this->registrar(),
            'modificar'          => $this->modificar(),
            'eliminar'           => $this->eliminar(),
            default              => ['ok' => false, 'resultado' => 400, 'mensaje' => 'Petición no válida.'],
        };
    }

    private function listar(): array
    {
        $pdo = $this->LlamarConexion('system');
        $rows = $pdo->query(
            'SELECT id_cliente, cedula_rif, nombre_razon_social, telefono_whatsapp, tipo, es_confianza_credito, estado, creado_en
             FROM cliente
             WHERE eliminado_en IS NULL
             ORDER BY estado DESC, nombre_razon_social ASC'
        )->fetchAll();
        $this->DestruirConexion();
        return ['ok' => true, 'resultado' => 200, 'data' => $rows];
    }

    private function listarActivos(): array
    {
        $pdo = $this->LlamarConexion('system');
        $rows = $pdo->query(
            'SELECT id_cliente, cedula_rif, nombre_razon_social, telefono_whatsapp, tipo, es_confianza_credito
             FROM cliente
             WHERE estado = 1 AND eliminado_en IS NULL
             ORDER BY nombre_razon_social ASC'
        )->fetchAll();
        $this->DestruirConexion();
        return ['ok' => true, 'resultado' => 200, 'data' => $rows];
    }

    private function obtenerPorId(): array
    {
        $pdo = $this->LlamarConexion('system');
        $row = $this->buscarRegistroTabla($pdo, 'cliente', 'id_cliente', $this->idCliente, 'Cliente');
        $this->DestruirConexion();
        return ['ok' => true, 'resultado' => 200, 'data' => $row];
    }

    private function validarActivo(): array
    {
        $pdo = $this->LlamarConexion('system');
        $row = $this->buscarRegistroTabla($pdo, 'cliente', 'id_cliente', $this->idCliente, 'Cliente');
        $this->DestruirConexion();
        if ((int) ($row['estado'] ?? 0) !== 1) {
            throw new RuntimeException('El cliente seleccionado se encuentra inactivo.');
        }
        return ['ok' => true, 'resultado' => 200, 'data' => $row];
    }

    private function mapaTodos(): array
    {
        $pdo = $this->LlamarConexion('system');
        $rows = $pdo->query(
            'SELECT id_cliente, cedula_rif, nombre_razon_social, telefono_whatsapp, tipo, es_confianza_credito, estado FROM cliente'
        )->fetchAll();
        $this->DestruirConexion();

        $map = [];
        foreach ($rows as $r) {
            $map[(string) $r['id_cliente']] = $r;
        }
        return ['ok' => true, 'resultado' => 200, 'data' => $map];
    }

    private function buscarORegistrar(): array
    {
        return $this->conTransaccion('system', function (PDO $pdo): array {
            $stmt = $pdo->prepare('SELECT id_cliente, eliminado_en FROM cliente WHERE UPPER(cedula_rif) = UPPER(:ced) LIMIT 1');
            $stmt->execute([':ced' => $this->cedulaRif]);
            if ($c = $stmt->fetch()) {
                if (!empty($c['eliminado_en'])) {
                    throw new RuntimeException('Ese cliente está en la Papelera de Reciclaje. Restáuralo desde ahí antes de usarlo.');
                }
                return ['ok' => true, 'resultado' => 200, 'data' => ['id_cliente' => (string) $c['id_cliente']]];
            }

            $id = self::generarId('CLIE');
            $pdo->prepare(
                'INSERT INTO cliente (id_cliente, cedula_rif, nombre_razon_social, telefono_whatsapp, tipo, es_confianza_credito, estado)
                 VALUES (:id, :ced, :nom, :tel, :tipo, :cred, 1)'
            )->execute([
                ':id'   => $id,
                ':ced'  => $this->cedulaRif,
                ':nom'  => $this->nombreRazonSocial,
                ':tel'  => $this->telefonoWhatsapp,
                ':tipo' => $this->tipo,
                ':cred' => $this->esConfianzaCredito,
            ]);

            return ['ok' => true, 'resultado' => 201, 'data' => ['id_cliente' => $id]];
        });
    }

    private function registrar(): array
    {
        return $this->conTransaccion('system', function (PDO $pdo): array {
            $this->asegurarValorUnicoTabla(
                $pdo, 'cliente', 'cedula_rif', $this->cedulaRif, 'id_cliente', '',
                'Ya existe un cliente registrado con esa cédula o RIF.',
                'Ese cliente está en la Papelera de Reciclaje. Restáuralo desde Papelera en lugar de crearlo de nuevo.'
            );

            $this->idCliente = self::generarId('CLIE');
            $pdo->prepare(
                'INSERT INTO cliente (id_cliente, cedula_rif, nombre_razon_social, telefono_whatsapp, tipo, es_confianza_credito, estado)
                 VALUES (:id, :ced, :nom, :tel, :tipo, :cred, 1)'
            )->execute([
                ':id'   => $this->idCliente,
                ':ced'  => $this->cedulaRif,
                ':nom'  => $this->nombreRazonSocial,
                ':tel'  => $this->telefonoWhatsapp,
                ':tipo' => $this->tipo,
                ':cred' => $this->esConfianzaCredito,
            ]);

            $row = $this->buscarRegistroTabla($pdo, 'cliente', 'id_cliente', $this->idCliente, 'Cliente');
            return ['ok' => true, 'resultado' => 201, 'mensaje' => 'Cliente registrado correctamente.', 'data' => $row];
        });
    }

    private function modificar(): array
    {
        return $this->conTransaccion('system', function (PDO $pdo): array {
            $this->buscarRegistroTabla($pdo, 'cliente', 'id_cliente', $this->idCliente, 'Cliente');
            $this->asegurarValorUnicoTabla(
                $pdo, 'cliente', 'cedula_rif', $this->cedulaRif, 'id_cliente', $this->idCliente,
                'Ya existe otro cliente con esa cédula o RIF.',
                'Esa cédula o RIF pertenece a un cliente en Papelera.'
            );

            $pdo->prepare(
                'UPDATE cliente
                 SET cedula_rif = :ced,
                     nombre_razon_social = :nom,
                     telefono_whatsapp = :tel,
                     tipo = :tipo,
                     es_confianza_credito = :cred,
                     estado = :est
                 WHERE id_cliente = :id'
            )->execute([
                ':ced'  => $this->cedulaRif,
                ':nom'  => $this->nombreRazonSocial,
                ':tel'  => $this->telefonoWhatsapp,
                ':tipo' => $this->tipo,
                ':cred' => $this->esConfianzaCredito,
                ':est'  => $this->estado,
                ':id'   => $this->idCliente,
            ]);

            $row = $this->buscarRegistroTabla($pdo, 'cliente', 'id_cliente', $this->idCliente, 'Cliente');
            return ['ok' => true, 'resultado' => 200, 'mensaje' => 'Datos del cliente actualizados.', 'data' => $row];
        });
    }

    private function eliminar(): array
    {
        return $this->conTransaccion('system', function (PDO $pdo): array {
            $actual = $this->buscarRegistroTabla($pdo, 'cliente', 'id_cliente', $this->idCliente, 'Cliente');
            $this->marcarEliminacionLogicaTabla($pdo, 'cliente', 'id_cliente', $this->idCliente);
            return [
                'ok'        => true,
                'resultado' => 200,
                'mensaje'   => 'Cliente enviado a la papelera.',
                'data'      => ['id_cliente' => $this->idCliente, 'nombre_razon_social' => $actual['nombre_razon_social']],
            ];
        });
    }
}
