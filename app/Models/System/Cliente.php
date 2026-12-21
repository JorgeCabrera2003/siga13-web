<?php

declare(strict_types=1);

namespace App\Models\System;

use App\Core\Database;
use App\Traits\CrudEntityTrait;
use App\Traits\IdGeneratorTrait;
use App\Traits\ValidationTrait;
use PDO;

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

    public function setIdCliente(string $val): void { $this->idCliente = $this->validarPatron($val, 'id', 'Cliente'); }
    public function setCedulaRif(string $val): void { $this->cedulaRif = strtoupper($this->validarPatron($val, 'cedula_rif', 'Cédula / RIF')); }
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

    public function Transaccion(array $peticion): array
    {
        return match ($peticion['peticion'] ?? '') {
            'obtener'            => $this->obtenerPorId(),
            'mapa_todos'         => $this->mapaTodos(),
            'buscar_o_registrar' => $this->buscarORegistrar(),
            default              => ['ok' => false, 'resultado' => 400, 'mensaje' => 'Petición no válida.'],
        };
    }

    private function obtenerPorId(): array
    {
        $pdo = $this->LlamarConexion('system');
        $row = $this->buscarRegistroTabla($pdo, 'cliente', 'id_cliente', $this->idCliente, 'Cliente');
        $this->DestruirConexion();
        return ['ok' => true, 'resultado' => 200, 'data' => $row];
    }

    private function mapaTodos(): array
    {
        $pdo = $this->LlamarConexion('system');
        $rows = $pdo->query(
            'SELECT id_cliente, cedula_rif, nombre_razon_social, telefono_whatsapp, tipo, estado FROM cliente'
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
            $stmt = $pdo->prepare('SELECT id_cliente FROM cliente WHERE cedula_rif = :ced LIMIT 1');
            $stmt->execute([':ced' => $this->cedulaRif]);
            if ($c = $stmt->fetch()) {
                return ['ok' => true, 'resultado' => 200, 'data' => ['id_cliente' => (string) $c['id_cliente']]];
            }

            $id = self::generarId('CLIE');
            $pdo->prepare(
                'INSERT INTO cliente (id_cliente, cedula_rif, nombre_razon_social, telefono_whatsapp, tipo, estado)
                 VALUES (:id, :ced, :nom, :tel, :tipo, 1)'
            )->execute([
                ':id'   => $id,
                ':ced'  => $this->cedulaRif,
                ':nom'  => $this->nombreRazonSocial,
                ':tel'  => $this->telefonoWhatsapp,
                ':tipo' => $this->tipo,
            ]);

            return ['ok' => true, 'resultado' => 201, 'data' => ['id_cliente' => $id]];
        });
    }
}
