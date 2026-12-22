<?php

declare(strict_types=1);

namespace App\Models\System;

use App\Core\Database;
use App\Traits\ValidationTrait;
use InvalidArgumentException;
use PDO;

/**
 * Modelo centralizado de Papelera de Reciclaje (Eliminación Lógica / Soft Delete).
 */
final class Papelera extends Database
{
    use ValidationTrait;

    private const ENTIDADES = [
        'categoria_repuesto' => [
            'db'       => 'system',
            'etiqueta' => 'Grupos de Repuestos',
            'pk'       => 'id_categoria',
            'nombre'   => 'nombre_categoria',
            'detalle'  => 'COALESCE(descripcion, tipo)',
            'tiene_estado' => true,
        ],
        'imagen' => [
            'db'       => 'security',
            'etiqueta' => 'Galería Multimedia',
            'pk'       => 'id_imagen',
            'nombre'   => "COALESCE(titulo, 'Imagen sin título')",
            'detalle'  => 'categoria_media',
            'tiene_estado' => false,
        ],
        'puesto_taller' => [
            'db'       => 'system',
            'etiqueta' => 'Puestos del Galpón',
            'pk'       => 'id_puesto',
            'nombre'   => "CONCAT(codigo_puesto, ' — ', nombre_puesto)",
            'detalle'  => 'zona',
            'tiene_estado' => false,
        ],
        'metodo_pago' => [
            'db'       => 'system',
            'etiqueta' => 'Métodos de Pago',
            'pk'       => 'id_metodo_pago',
            'nombre'   => 'nombre',
            'detalle'  => 'moneda_base',
            'tiene_estado' => true,
        ],
        'rol' => [
            'db'       => 'security',
            'etiqueta' => 'Roles y Permisos',
            'pk'       => 'id_rol',
            'nombre'   => 'nombre_rol',
            'detalle'  => "COALESCE(descripcion, 'Rol del sistema')",
            'tiene_estado' => true,
        ],
        'usuario' => [
            'db'       => 'security',
            'etiqueta' => 'Usuarios del Sistema',
            'pk'       => 'id_usuario',
            'nombre'   => "CONCAT('@', username)",
            'detalle'  => 'correo',
            'tiene_estado' => true,
        ],
        'marca_vehiculo' => [
            'db'       => 'system',
            'etiqueta' => 'Marcas de Vehículos',
            'pk'       => 'id_marca',
            'nombre'   => 'nombre_marca',
            'detalle'  => "'Catálogo de marcas'",
            'tiene_estado' => true,
        ],
        'modelo_vehiculo' => [
            'db'       => 'system',
            'etiqueta' => 'Modelos de Vehículos',
            'pk'       => 'id_modelo',
            'nombre'   => 'nombre_modelo',
            'detalle'  => "'Modelo de vehículo'",
            'tiene_estado' => true,
        ],
        'cliente' => [
            'db'       => 'system',
            'etiqueta' => 'Clientes',
            'pk'       => 'id_cliente',
            'nombre'   => "(SELECT p.nombre_completo FROM persona p WHERE p.id_persona = base.id_persona LIMIT 1)",
            'detalle'  => "CONCAT(COALESCE((SELECT p.cedula_rif FROM persona p WHERE p.id_persona = base.id_persona LIMIT 1), ''), ' · ', base.tipo)",
            'tiene_estado' => true,
        ],
        'vehiculo' => [
            'db'       => 'system',
            'etiqueta' => 'Vehículos',
            'pk'       => 'id_vehiculo',
            'nombre'   => 'placa',
            'detalle'  => "CONCAT(color, ' · ', anio)",
            'tiene_estado' => true,
        ],
        'trabajador' => [
            'db'       => 'system',
            'etiqueta' => 'Trabajadores',
            'pk'       => 'id_trabajador',
            'nombre'   => "(SELECT p.nombre_completo FROM persona p WHERE p.id_persona = base.id_persona LIMIT 1)",
            'detalle'  => "CONCAT(COALESCE((SELECT p.cedula_rif FROM persona p WHERE p.id_persona = base.id_persona LIMIT 1), ''), ' · ', COALESCE((SELECT c.nombre_cargo FROM cargo_trabajador c WHERE c.id_cargo = base.id_cargo LIMIT 1), ''))",
            'tiene_estado' => true,
        ],
        'cargo_trabajador' => [
            'db'       => 'system',
            'etiqueta' => 'Cargos del Taller',
            'pk'       => 'id_cargo',
            'nombre'   => 'nombre_cargo',
            'detalle'  => "COALESCE(descripcion, IF(es_operativo_taller = 1, 'Operativo', 'Administrativo'))",
            'tiene_estado' => true,
        ],
        'especialidad_trabajador' => [
            'db'       => 'system',
            'etiqueta' => 'Especialidades Técnicas',
            'pk'       => 'id_especialidad',
            'nombre'   => 'nombre_especialidad',
            'detalle'  => "COALESCE(descripcion, 'Especialidad técnica')",
            'tiene_estado' => true,
        ],
    ];

    private string $entidad = '';
    private string $idRegistro = '';

    public function setEntidad(string $val): void
    {
        $val = trim($val);
        if (!isset(self::ENTIDADES[$val])) {
            throw new InvalidArgumentException('Tipo de elemento no válido en la papelera.');
        }
        $this->entidad = $val;
    }

    public function setIdRegistro(string $val): void
    {
        $this->idRegistro = $this->validarPatron($val, 'id', 'Identificador del elemento');
    }

    public function Transaccion(array $peticion): array
    {
        return match ($peticion['peticion'] ?? '') {
            'listar'              => $this->listar(),
            'restaurar'           => $this->restaurar(),
            'eliminar_definitivo' => $this->eliminarDefinitivo(),
            default               => ['ok' => false, 'resultado' => 400, 'mensaje' => 'Petición no válida.'],
        };
    }

    private function listar(): array
    {
        $items = [];

        foreach (self::ENTIDADES as $tabla => $cfg) {
            $pdo = $this->LlamarConexion($cfg['db']);
            $sql = "SELECT '{$tabla}' AS entidad,
                           '{$cfg['etiqueta']}' AS modulo_nombre,
                           `{$cfg['pk']}` AS id_registro,
                           {$cfg['nombre']} AS nombre_elemento,
                           {$cfg['detalle']} AS detalle_elemento,
                           eliminado_por,
                           eliminado_en
                    FROM `{$tabla}` AS base
                    WHERE base.eliminado_en IS NOT NULL
                    ORDER BY base.eliminado_en DESC";
            foreach ($pdo->query($sql)->fetchAll() as $row) {
                $items[] = $row;
            }
        }

        usort($items, static fn(array $a, array $b): int => strcmp((string) $b['eliminado_en'], (string) $a['eliminado_en']));
        $this->DestruirConexion();
        return ['ok' => true, 'resultado' => 200, 'data' => $items];
    }

    private function restaurar(): array
    {
        $cfg = self::ENTIDADES[$this->entidad];
        return $this->conTransaccion($cfg['db'], function (PDO $pdo) use ($cfg): array {
            $row = $this->buscarEnPapelera($pdo, $this->entidad, $cfg['pk'], $this->idRegistro);

            $setEstado = $cfg['tiene_estado'] ? ', estado = 1' : '';
            $pdo->prepare(
                "UPDATE `{$this->entidad}` SET eliminado_en = NULL, eliminado_por = NULL{$setEstado} WHERE `{$cfg['pk']}` = :id"
            )->execute([':id' => $this->idRegistro]);

            return [
                'ok'        => true,
                'resultado' => 200,
                'mensaje'   => 'Elemento restaurado correctamente.',
                'data'      => ['entidad' => $this->entidad, 'id_registro' => $this->idRegistro, 'nombre' => $row[$cfg['pk']]],
            ];
        });
    }

    private function eliminarDefinitivo(): array
    {
        $cfg = self::ENTIDADES[$this->entidad];
        $absBorrar = $this->conTransaccion($cfg['db'], function (PDO $pdo) use ($cfg): ?string {
            $row = $this->buscarEnPapelera($pdo, $this->entidad, $cfg['pk'], $this->idRegistro);

            try {
                $pdo->prepare("DELETE FROM `{$this->entidad}` WHERE `{$cfg['pk']}` = :id AND eliminado_en IS NOT NULL")
                    ->execute([':id' => $this->idRegistro]);
            } catch (\Throwable) {
                throw new InvalidArgumentException('No se puede borrar definitivamente porque está vinculada a historial u otros registros del sistema.');
            }

            if ($this->entidad === 'imagen' && !empty($row['url_acceso'])) {
                return BASE_PATH . DS . 'public' . DS . str_replace('/', DS, (string) $row['url_acceso']);
            }
            return null;
        });

        if ($absBorrar !== null && is_file($absBorrar)) {
            @unlink($absBorrar);
        }

        return [
            'ok'        => true,
            'resultado' => 200,
            'mensaje'   => 'Elemento eliminado definitivamente.',
            'data'      => ['entidad' => $this->entidad, 'id_registro' => $this->idRegistro],
        ];
    }

    private function buscarEnPapelera(PDO $pdo, string $tabla, string $pk, string $id): array
    {
        $stmt = $pdo->prepare("SELECT * FROM `{$tabla}` WHERE `{$pk}` = :id AND eliminado_en IS NOT NULL LIMIT 1");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        if (!$row) {
            throw new InvalidArgumentException('El elemento ya no se encuentra en la papelera.');
        }
        return $row;
    }
}
