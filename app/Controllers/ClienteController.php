<?php

declare(strict_types=1);

use App\Core\Database;
use App\Models\System\Cliente;
use App\Models\System\Persona;
use App\Models\System\Vehiculo;

verificarSesion();
requerirPermiso('CLIE', 'puede_ver', 'No tienes permiso para acceder al módulo de Clientes.');

if (isPostRequest()) {
    $peticion = inputPost('peticion');
    verificarPermisoPeticion('CLIE', $peticion);

    try {
        $cliModel = new Cliente();
        $persModel = new Persona();
        $vehModel = new Vehiculo();

        if ($peticion === 'listar') {
            $clientes = $cliModel->Transaccion(['peticion' => 'listar'])['data'] ?? [];
            $persMapa = $persModel->Transaccion(['peticion' => 'mapa_todos'])['data'] ?? [];
            $conteosVeh = $vehModel->Transaccion(['peticion' => 'conteos_por_cliente'])['data'] ?? [];

            foreach ($clientes as &$c) {
                $c = hidratarClientePersona($c, $persMapa);
                $c['vehiculos_count'] = (int) ($conteosVeh[(string) $c['id_cliente']] ?? 0);
            }
            unset($c);

            usort($clientes, static fn(array $a, array $b): int => strcasecmp((string) $a['nombre_completo'], (string) $b['nombre_completo']));
            jsonResponse(['ok' => true, 'resultado' => 200, 'data' => $clientes]);
        }

        if ($peticion === 'obtener') {
            $cliModel->setIdCliente(inputPost('id_cliente'));
            $cli = $cliModel->Transaccion(['peticion' => 'obtener'])['data'];
            $persMapa = $persModel->Transaccion(['peticion' => 'mapa_todos'])['data'] ?? [];
            $cli = hidratarClientePersona($cli, $persMapa);
            jsonResponse(['ok' => true, 'resultado' => 200, 'data' => $cli]);
        }

        if ($peticion === 'eliminar') {
            $idCli = inputPost('id_cliente');
            $cliModel->setIdCliente($idCli);
            $conteosVeh = $vehModel->Transaccion(['peticion' => 'conteos_por_cliente'])['data'] ?? [];
            $nVeh = (int) ($conteosVeh[$idCli] ?? 0);
            if ($nVeh > 0) {
                jsonError("Este cliente tiene {$nVeh} vehículo(s) activo(s) asociados. Gestiona o mueve sus vehículos antes de enviarlo a la papelera.", 409);
            }
            ejecutarTransaccion($cliModel, 'eliminar', [
                'modulo' => 'CLIE',
                'tabla'  => 'cliente',
                'pk'     => 'id_cliente',
            ]);
        }

        if (in_array($peticion, ['registrar', 'modificar'], true)) {
            $tipoDoc = inputPost('cedula_tipo', 'V');
            $numDoc = inputPost('cedula_num');
            $cedulaCompleta = $numDoc !== ''
                ? normalizarCedulaRif($tipoDoc, $numDoc, 'Cédula / RIF')
                : normalizarCedulaRif(inputPost('cedula_rif'), '', 'Cédula / RIF');

            $nombreCli = inputPost('nombre_completo');
            if ($nombreCli === '') {
                $nombreCli = inputPost('nombre_razon_social');
            }
            $telCli = inputPost('telefono');
            if ($telCli === '') {
                $telCli = inputPost('telefono_whatsapp');
            }

            $persModel->setCedulaRif($cedulaCompleta);
            $persModel->setNombreCompleto($nombreCli);
            $persModel->setTelefono($telCli);

            $cliModel->setTipo(inputPost('tipo', 'Particular'));
            $cliModel->setEsConfianzaCredito(inputPostInt('es_confianza_credito', 0));
            if ($peticion === 'modificar') {
                $cliModel->setIdCliente(inputPost('id_cliente'));
                $cliModel->setEstado(inputPostInt('estado', 1));
            }

            $res = Database::ejecutarEnTransaccion('system', static function () use ($peticion, $persModel, $cliModel): array {
                if ($peticion === 'registrar') {
                    // Reutiliza Persona si la cédula/RIF ya pertenece a un trabajador u otro registro
                    $persRes = $persModel->Transaccion(['peticion' => 'guardar_por_cedula'])['data'];
                    $cliModel->setIdPersona((string) $persRes['id_persona']);
                    $cliRes = $cliModel->Transaccion(['peticion' => 'registrar']);
                    $cliRes['data'] = hidratarClientePersona($cliRes['data'], [(string) $persRes['id_persona'] => $persRes]);
                    return $cliRes;
                }

                $actual = $cliModel->Transaccion(['peticion' => 'obtener'])['data'];
                $persModel->setIdPersona((string) $actual['id_persona']);
                $persRes = $persModel->Transaccion(['peticion' => 'modificar'])['data'];
                $cliModel->setIdPersona((string) $persRes['id_persona']);
                $cliRes = $cliModel->Transaccion(['peticion' => 'modificar']);
                $cliRes['data'] = hidratarClientePersona($cliRes['data'], [(string) $persRes['id_persona'] => $persRes]);
                return $cliRes;
            });

            $conteosVeh = $vehModel->Transaccion(['peticion' => 'conteos_por_cliente'])['data'] ?? [];
            $res['data']['vehiculos_count'] = (int) ($conteosVeh[(string) $res['data']['id_cliente']] ?? 0);
            registrarBitacora('CLIE', $peticion, 'cliente', (string) $res['data']['id_cliente'], $res['data']);
            jsonResponse($res, (int) ($res['resultado'] ?? ($peticion === 'registrar' ? 201 : 200)));
        }

        jsonError('Petición no válida.', 400);
    } catch (Throwable $e) {
        jsonError(mensajeErrorSeguro($e), resolverCodigoHttpError($e));
    }
}

renderView('taller/clientes', [
    'activePage' => 'Cliente',
    'pageTitle'  => 'Clientes',
]);
