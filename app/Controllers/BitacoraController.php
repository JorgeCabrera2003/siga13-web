<?php

declare(strict_types=1);

use App\Models\Security\Bitacora;
use App\Models\Security\Modulo;
use App\Models\Security\Rol;
use App\Models\Security\Usuario;
use App\Models\System\Persona;
use App\Models\System\Trabajador;

verificarSesion();
requerirPermiso('BITA', 'puede_ver', 'No tienes permiso para acceder a la Bitácora y Auditoría.');

if (isPostRequest()) {
    $peticion = inputPost('peticion');

    try {
        $bitaModel = new Bitacora();
        $modModel = new Modulo();
        $usuModel = new Usuario();
        $rolModel = new Rol();

        if ($peticion === 'listar') {
            $modulosPorCod = $modModel->Transaccion(['peticion' => 'mapa_por_codigos'])['data'] ?? [];
            $codMod = strtoupper(trim(inputPost('codigo_modulo')));
            if ($codMod !== '' && isset($modulosPorCod[$codMod])) {
                $bitaModel->setIdModulo((string) $modulosPorCod[$codMod]['id_modulo']);
            } elseif ($codMod !== '') {
                $bitaModel->setIdModulo('MOD-INEXISTENTE');
            }

            $bitaModel->setAccion(inputPost('accion'));
            $bitaModel->setFechaDesde(inputPost('fecha_desde'));
            $bitaModel->setFechaHasta(inputPost('fecha_hasta'));
            $res = $bitaModel->Transaccion(['peticion' => 'listar']);

            $usuMapa = $usuModel->Transaccion(['peticion' => 'mapa_todos'])['data'] ?? [];
            $trabMapa = hidratarMapaTrabajadores(
                (new Trabajador())->Transaccion(['peticion' => 'mapa_todos'])['data'] ?? [],
                (new Persona())->Transaccion(['peticion' => 'mapa_todos'])['data'] ?? []
            );
            $rolMapa = $rolModel->Transaccion(['peticion' => 'mapa_todos'])['data'] ?? [];
            $modMapa = $modModel->Transaccion(['peticion' => 'mapa_por_ids'])['data'] ?? [];

            foreach ($res['data']['items'] as &$item) {
                $u = $usuMapa[(string) $item['id_usuario']] ?? [];
                $t = $trabMapa[(string) ($u['id_trabajador'] ?? '')] ?? [];
                $r = $rolMapa[(string) ($u['id_rol'] ?? '')] ?? [];
                $m = $modMapa[(string) $item['id_modulo']] ?? [];
                $item['username'] = $u['username'] ?? 'sistema';
                $item['nombre_completo'] = $t['nombre_completo'] ?? ($u['username'] ?? 'Sistema');
                $item['nombre_rol'] = $r['nombre_rol'] ?? '';
                $item['codigo_modulo'] = $m['codigo_modulo'] ?? '';
                $item['nombre_modulo'] = $m['nombre_modulo'] ?? 'Módulo';
            }
            unset($item);

            $res['data']['modulos'] = array_values(array_map(
                static fn(array $m): array => ['codigo_modulo' => $m['codigo_modulo'], 'nombre_modulo' => $m['nombre_modulo']],
                $modulosPorCod
            ));

            jsonResponse($res, 200);
        }

        if ($peticion === 'obtener') {
            $bitaModel->setIdBitacora(inputPost('id_bitacora'));
            $res = $bitaModel->Transaccion(['peticion' => 'obtener']);
            $ev = $res['data'];

            $usuMapa = $usuModel->Transaccion(['peticion' => 'mapa_todos'])['data'] ?? [];
            $trabMapa = hidratarMapaTrabajadores(
                (new Trabajador())->Transaccion(['peticion' => 'mapa_todos'])['data'] ?? [],
                (new Persona())->Transaccion(['peticion' => 'mapa_todos'])['data'] ?? []
            );
            $rolMapa = $rolModel->Transaccion(['peticion' => 'mapa_todos'])['data'] ?? [];
            $modMapa = $modModel->Transaccion(['peticion' => 'mapa_por_ids'])['data'] ?? [];

            $u = $usuMapa[(string) $ev['id_usuario']] ?? [];
            $t = $trabMapa[(string) ($u['id_trabajador'] ?? '')] ?? [];
            $r = $rolMapa[(string) ($u['id_rol'] ?? '')] ?? [];
            $m = $modMapa[(string) $ev['id_modulo']] ?? [];

            $ev['username'] = $u['username'] ?? 'sistema';
            $ev['nombre_completo'] = $t['nombre_completo'] ?? ($u['username'] ?? 'Sistema');
            $ev['correo'] = $u['correo'] ?? '';
            $ev['nombre_rol'] = $r['nombre_rol'] ?? '';
            $ev['codigo_modulo'] = $m['codigo_modulo'] ?? '';
            $ev['nombre_modulo'] = $m['nombre_modulo'] ?? 'Módulo';

            jsonResponse(['ok' => true, 'resultado' => 200, 'data' => $ev]);
        }

        jsonError('Petición no válida.', 400);
    } catch (Throwable $e) {
        jsonError(mensajeErrorSeguro($e), resolverCodigoHttpError($e));
    }
}

renderView('seguridad/bitacora', [
    'activePage' => 'Bitacora',
    'pageTitle'  => 'Bitácora y Auditoría',
]);
