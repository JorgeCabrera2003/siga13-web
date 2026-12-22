<?php

declare(strict_types=1);

use App\Models\System\Cliente;
use App\Models\System\Vehiculo;

verificarSesion();
requerirPermiso('CLIE', 'puede_ver', 'No tienes permiso para acceder al módulo de Clientes.');

if (isPostRequest()) {
    $peticion = inputPost('peticion');
    verificarPermisoPeticion('CLIE', $peticion);

    try {
        $cliModel = new Cliente();
        $vehModel = new Vehiculo();

        if ($peticion === 'listar') {
            $clientes = $cliModel->Transaccion(['peticion' => 'listar'])['data'] ?? [];
            $conteosVeh = $vehModel->Transaccion(['peticion' => 'conteos_por_cliente'])['data'] ?? [];
            foreach ($clientes as &$c) {
                $c['vehiculos_count'] = (int) ($conteosVeh[(string) $c['id_cliente']] ?? 0);
            }
            unset($c);
            jsonResponse(['ok' => true, 'resultado' => 200, 'data' => $clientes]);
        }

        if (in_array($peticion, ['obtener', 'modificar', 'eliminar'], true)) {
            $cliModel->setIdCliente(inputPost('id_cliente'));
        }

        if ($peticion === 'eliminar') {
            $idCli = inputPost('id_cliente');
            $conteosVeh = $vehModel->Transaccion(['peticion' => 'conteos_por_cliente'])['data'] ?? [];
            $nVeh = (int) ($conteosVeh[$idCli] ?? 0);
            if ($nVeh > 0) {
                jsonError("Este cliente tiene {$nVeh} vehículo(s) activo(s) asociados. Gestiona o mueve sus vehículos antes de enviarlo a la papelera.", 409);
            }
        }

        if (in_array($peticion, ['registrar', 'modificar'], true)) {
            $tipoDoc = inputPost('cedula_tipo', 'V');
            $numDoc = inputPost('cedula_num');
            $cedulaCompleta = $numDoc !== ''
                ? normalizarCedulaRif($tipoDoc, $numDoc, 'Cédula / RIF')
                : normalizarCedulaRif(inputPost('cedula_rif'), '', 'Cédula / RIF');

            $cliModel->setCedulaRif($cedulaCompleta);
            $cliModel->setNombreRazonSocial(inputPost('nombre_razon_social'));
            $cliModel->setTelefonoWhatsapp(inputPost('telefono_whatsapp'));
            $cliModel->setTipo(inputPost('tipo', 'Particular'));
            $cliModel->setEsConfianzaCredito(inputPostInt('es_confianza_credito', 0));
        }

        if ($peticion === 'modificar') {
            $cliModel->setEstado(inputPostInt('estado', 1));
            $res = $cliModel->Transaccion(['peticion' => 'modificar']);
            $conteosVeh = $vehModel->Transaccion(['peticion' => 'conteos_por_cliente'])['data'] ?? [];
            $res['data']['vehiculos_count'] = (int) ($conteosVeh[(string) $res['data']['id_cliente']] ?? 0);
            registrarBitacora('CLIE', 'modificar', 'cliente', (string) $res['data']['id_cliente'], $res['data']);
            jsonResponse($res, (int) ($res['resultado'] ?? 200));
        }

        ejecutarTransaccion($cliModel, $peticion, [
            'modulo' => 'CLIE',
            'tabla'  => 'cliente',
            'pk'     => 'id_cliente',
        ]);
    } catch (Throwable $e) {
        jsonError(mensajeErrorSeguro($e), resolverCodigoHttpError($e));
    }
}

renderView('taller/clientes', [
    'activePage' => 'Cliente',
    'pageTitle'  => 'Clientes',
]);
