<?php

declare(strict_types=1);

namespace App\Traits;

/**
 * Trait para generación de identificadores con nomenclatura sin AUTO_INCREMENT.
 * Formato: PREFIJO + CLAVE + FECHA (YmdHis) + MILISEGUNDOS (4 dígitos).
 */
trait IdGeneratorTrait
{
    public const PREFIJOS_ENTIDAD = [
        'MIGR' => 'migraciones',
        'ROL'  => 'rol',
        'MOD'  => 'modulo',
        'IMG'  => 'imagen',
        'PERM' => 'permiso',
        'USUA' => 'usuario',
        'SESI' => 'sesion',
        'NOTI' => 'notificacion',
        'RECU' => 'recuperacion_clave',
        'BITA' => 'bitacora',
        'BCV'  => 'tasa_bcv',
        'MPAG' => 'metodo_pago',
        'CATR' => 'categoria_repuesto',
        'PUES' => 'puesto_taller',
        'SERV' => 'catalogo_servicio',
        'CLIE' => 'cliente',
        'TRAB' => 'trabajador',
        'ALIE' => 'aliado_externo',
        'PROV' => 'proveedor',
        'EQUI' => 'equipo_herramienta_taller',
        'VEHI' => 'vehiculo',
        'ORDE' => 'orden_trabajo',
        'REPU' => 'repuesto',
        'VENT' => 'venta_mostrador',
        'PAGO' => 'pago_transaccion',
    ];

    public static function generarId(string $prefijo, ?string $clave = null, int $contador = 0): string
    {
        $prefijo = preg_replace('/[^A-Za-z0-9]/', '', $prefijo) ?? '';
        $prefijo = strtoupper(substr(trim($prefijo), 0, 5));

        $msRaw = number_format(microtime(true) * 1000, 0, '', '');
        $milisegundo = ((int) substr($msRaw, -4) + $contador) % 10000;
        $msStr = str_pad((string) $milisegundo, 4, '0', STR_PAD_LEFT);

        if ($clave === null || trim($clave) === '') {
            $clave = substr($msRaw, -5);
        } else {
            $clave = preg_replace('/[^A-Za-z0-9]/', '', $clave) ?? '';
            $clave = strtoupper(substr(trim($clave), 0, 5));
        }

        $fecha = date('YmdHis');
        return $prefijo . $clave . $fecha . $msStr;
    }
}
