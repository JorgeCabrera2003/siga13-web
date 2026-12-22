<?php

declare(strict_types=1);

use App\Models\Security\Imagen;
use App\Models\Security\Usuario;
use App\Models\System\Trabajador;

verificarSesion();
requerirPermiso('TRAB', 'puede_ver', 'No tienes permiso para acceder al módulo de Trabajadores.');

if (isPostRequest()) {
    $peticion = inputPost('peticion');
    verificarPermisoPeticion('TRAB', $peticion);

    try {
        $trabModel = new Trabajador();
        $usuModel = new Usuario();
        $imgModel = new Imagen();

        if ($peticion === 'listar') {
            $trabajadores = $trabModel->Transaccion(['peticion' => 'listar'])['data'] ?? [];
            $vinculados = array_flip($usuModel->Transaccion(['peticion' => 'trabajadores_vinculados'])['data'] ?? []);
            $imgUrls = $imgModel->Transaccion(['peticion' => 'mapa_urls'])['data'] ?? [];

            foreach ($trabajadores as &$t) {
                $idImg = (string) ($t['id_imagen'] ?? '');
                $t['foto_url'] = $idImg !== '' ? ($imgUrls[$idImg] ?? null) : null;
                $t['tiene_usuario'] = isset($vinculados[(string) $t['id_trabajador']]);
            }
            unset($t);

            jsonResponse(['ok' => true, 'resultado' => 200, 'data' => $trabajadores]);
        }

        if ($peticion === 'obtener') {
            $trabModel->setIdTrabajador(inputPost('id_trabajador'));
            $res = $trabModel->Transaccion(['peticion' => 'obtener']);
            $row = $res['data'];
            $imgUrls = $imgModel->Transaccion(['peticion' => 'mapa_urls'])['data'] ?? [];
            $idImg = (string) ($row['id_imagen'] ?? '');
            $row['foto_url'] = $idImg !== '' ? ($imgUrls[$idImg] ?? null) : null;
            jsonResponse(['ok' => true, 'resultado' => 200, 'data' => $row]);
        }

        if ($peticion === 'eliminar') {
            $idTrab = inputPost('id_trabajador');
            $trabModel->setIdTrabajador($idTrab);
            $vinculados = array_flip($usuModel->Transaccion(['peticion' => 'trabajadores_vinculados'])['data'] ?? []);
            if (isset($vinculados[$idTrab])) {
                jsonError('Este trabajador tiene una cuenta de usuario vinculada. Desactiva o elimina primero su usuario en Seguridad.', 409);
            }

            ejecutarTransaccion($trabModel, 'eliminar', [
                'modulo' => 'TRAB',
                'tabla'  => 'trabajador',
                'pk'     => 'id_trabajador',
            ]);
        }

        if (in_array($peticion, ['registrar', 'modificar'], true)) {
            if ($peticion === 'modificar') {
                $trabModel->setIdTrabajador(inputPost('id_trabajador'));
                $trabModel->setEstado(inputPostInt('estado', 1));
            }

            $tipoDoc = inputPost('cedula_tipo', 'V');
            $numDoc = inputPost('cedula_num');
            $cedulaCompleta = $numDoc !== ''
                ? normalizarCedulaRif($tipoDoc, $numDoc, 'Cédula')
                : normalizarCedulaRif(inputPost('cedula'), '', 'Cédula');

            $trabModel->setCedula($cedulaCompleta);
            $trabModel->setNombreCompleto(inputPost('nombre_completo'));
            $trabModel->setRolOficial(inputPost('rol_oficial', 'Mecánico General'));
            $trabModel->setEspecialidadPrincipal(inputPost('especialidad_principal'));
            $trabModel->setTipoPago(inputPost('tipo_pago', '50_porciento'));
            $trabModel->setMontoFijoSemanalUsd(inputPost('monto_fijo_semanal_usd', '0'));

            $fotoUrl = null;
            if (!empty($_FILES['foto']['tmp_name'])) {
                $imgModel->setArchivo($_FILES['foto']);
                $imgModel->setCategoriaMedia('empleado', true);
                $imgModel->setTitulo('Foto de Ficha - ' . inputPost('nombre_completo', 'Empleado'));
                $imgModel->setMaxDim(800);
                $imgRes = $imgModel->Transaccion(['peticion' => 'registrar_subida']);
                $trabModel->setIdImagen((string) $imgRes['data']['id_imagen']);
                $fotoUrl = (string) ($imgRes['data']['url_acceso'] ?? '');
            }

            $res = $trabModel->Transaccion(['peticion' => $peticion]);
            $row = $res['data'];
            if ($fotoUrl !== null) {
                $row['foto_url'] = $fotoUrl;
            } elseif (!empty($row['id_imagen'])) {
                $imgUrls = $imgModel->Transaccion(['peticion' => 'mapa_urls'])['data'] ?? [];
                $row['foto_url'] = $imgUrls[(string) $row['id_imagen']] ?? null;
            } else {
                $row['foto_url'] = null;
            }

            $vinculados = array_flip($usuModel->Transaccion(['peticion' => 'trabajadores_vinculados'])['data'] ?? []);
            $row['tiene_usuario'] = isset($vinculados[(string) $row['id_trabajador']]);

            registrarBitacora('TRAB', $peticion, 'trabajador', (string) $row['id_trabajador'], ['nombre' => $row['nombre_completo'], 'rol' => $row['rol_oficial'] ?? '']);
            jsonResponse([
                'ok'        => true,
                'resultado' => $res['resultado'],
                'mensaje'   => $res['mensaje'],
                'data'      => $row,
            ], (int) $res['resultado']);
        }

        jsonError('Petición no válida.', 400);
    } catch (Throwable $e) {
        jsonError(mensajeErrorSeguro($e), resolverCodigoHttpError($e));
    }
}

renderView('seguridad/trabajadores', [
    'activePage' => 'Trabajador',
    'pageTitle'  => 'Trabajadores',
]);
