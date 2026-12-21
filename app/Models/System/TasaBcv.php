<?php

declare(strict_types=1);

namespace App\Models\System;

use App\Core\Database;
use App\Traits\IdGeneratorTrait;
use DateTimeImmutable;
use DateTimeZone;
use InvalidArgumentException;
use PDO;

/**
 * Gestión de tasas de cambio oficiales en Venezuela:
 *  - Dólar Oficial BCV (ve.dolarapi.com/v1/dolares)
 *  - Dólar USDT Binance P2P (criptoya.com/api/usdt/ves/1)
 * Actualización automática 2 veces al día en horarios oficiales (09:05 a.m. y 05:05 p.m. VET).
 */
final class TasaBcv extends Database
{
    use IdGeneratorTrait;

    private const TZ_VET = 'America/Caracas';
    private const API_DOLARAPI = 'https://ve.dolarapi.com/v1/dolares';
    private const API_USDT     = 'https://criptoya.com/api/usdt/ves/1';

    private float $tasaBcv = 0.0;
    private ?float $tasaUsdt = null;
    private ?float $tasaParalelo = null;
    private string $fechaVigencia = '';
    private string $fuente = 'Manual Taller';

    public function setTasaBcv(float $val): void
    {
        if ($val <= 0) {
            throw new InvalidArgumentException('La tasa BCV debe ser mayor a cero.');
        }
        $this->tasaBcv = round($val, 4);
    }

    public function setTasaUsdt(?float $val): void
    {
        if ($val !== null && $val <= 0) {
            throw new InvalidArgumentException('La tasa USDT debe ser mayor a cero.');
        }
        $this->tasaUsdt = $val !== null ? round($val, 4) : null;
    }

    public function setFechaVigencia(string $val): void
    {
        $val = trim($val);
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $val)) {
            throw new InvalidArgumentException('La fecha de vigencia debe tener formato AAAA-MM-DD.');
        }
        $this->fechaVigencia = $val;
    }

    public function setFuente(string $val): void
    {
        $clean = trim(strip_tags($val));
        $this->fuente = $clean !== '' ? substr($clean, 0, 80) : 'Manual Taller';
    }

    public function Transaccion(array $peticion): array
    {
        return match ($peticion['peticion'] ?? '') {
            'vigente'          => $this->obtenerVigente((bool) ($peticion['auto_sync'] ?? true)),
            'listar'           => $this->listar(),
            'sincronizar_api'  => $this->sincronizarDesdeApi(),
            'registrar_manual' => $this->registrarManual(),
            default            => ['ok' => false, 'resultado' => 400, 'mensaje' => 'Petición no válida.'],
        };
    }

    private function obtenerVigente(bool $autoSync = true): array
    {
        $pdo = $this->LlamarConexion('system');
        $row = $pdo->query(
            'SELECT id_tasa, fecha_vigencia, tasa_bs_por_usd, tasa_usdt, tasa_paralelo, fuente, ventana_actualizacion, creado_en, actualizado_en
             FROM tasa_bcv
             ORDER BY fecha_vigencia DESC
             LIMIT 1'
        )->fetch();
        $this->DestruirConexion();

        if ($autoSync && $this->debeSincronizarVentana($row ?: null)) {
            try {
                $sync = $this->sincronizarDesdeApi(4);
                if (!empty($sync['ok']) && !empty($sync['data'])) {
                    return ['ok' => true, 'resultado' => 200, 'data' => $sync['data']];
                }
            } catch (\Throwable) {
                // Modo offline-ready: si no hay internet, conserva la última tasa guardada
            }
        }

        if (!$row) {
            $row = [
                'id_tasa'               => '',
                'fecha_vigencia'        => (new DateTimeImmutable('now', new DateTimeZone(self::TZ_VET)))->format('Y-m-d'),
                'tasa_bs_por_usd'       => 0,
                'tasa_usdt'             => null,
                'tasa_paralelo'         => null,
                'fuente'                => 'Sin datos',
                'ventana_actualizacion' => 'MANUAL',
                'actualizado_en'        => null,
            ];
        }

        return ['ok' => true, 'resultado' => 200, 'data' => $row];
    }

    private function listar(): array
    {
        $pdo = $this->LlamarConexion('system');
        $rows = $pdo->query(
            'SELECT id_historico, id_tasa, fecha_vigencia, hora_registro, tasa_bcv AS tasa_bs_por_usd, tasa_usdt, tasa_paralelo, brecha_pct, ventana_actualizacion, fuente
             FROM tasa_cambio_historico
             ORDER BY hora_registro DESC, creado_en DESC
             LIMIT 180'
        )->fetchAll();
        $this->DestruirConexion();

        return ['ok' => true, 'resultado' => 200, 'data' => $rows];
    }

    private function sincronizarDesdeApi(int $timeout = 8): array
    {
        $ahora = new DateTimeImmutable('now', new DateTimeZone(self::TZ_VET));
        $hoy = $ahora->format('Y-m-d');
        $ventana = $this->ventanaActual($ahora);

        $dolarData = $this->fetchJson(self::API_DOLARAPI, $timeout);
        if (!is_array($dolarData) || empty($dolarData)) {
            throw new InvalidArgumentException('No se pudo obtener respuesta de la API oficial DolarApi Venezuela.');
        }

        $bcv = 0.0;
        $paralelo = null;
        foreach ($dolarData as $item) {
            $fuente = strtolower((string) ($item['fuente'] ?? ''));
            $prom = (float) ($item['promedio'] ?? 0);
            if ($fuente === 'oficial' && $prom > 0) {
                $bcv = round($prom, 4);
            } elseif ($fuente === 'paralelo' && $prom > 0) {
                $paralelo = round($prom, 4);
            }
        }

        if ($bcv <= 0) {
            throw new InvalidArgumentException('La API no devolvió un valor válido para la tasa oficial BCV.');
        }

        $usdt = null;
        try {
            $criptoData = $this->fetchJson(self::API_USDT, $timeout);
            $binance = $criptoData['binancep2p'] ?? null;
            if (is_array($binance)) {
                $ask = (float) ($binance['ask'] ?? 0);
                $bid = (float) ($binance['bid'] ?? 0);
                if ($ask > 0 && $bid > 0) {
                    $usdt = round(($ask + $bid) / 2, 4);
                } elseif ($ask > 0 || $bid > 0) {
                    $usdt = round(max($ask, $bid), 4);
                }
            }
        } catch (\Throwable) {
            // Si CriptoYa falla momentáneamente, usamos paralelo como respaldo opcional o null
            $usdt = $paralelo;
        }

        $pdo = $this->LlamarConexion('system');
        $idNuevo = self::generarId('BCV');
        $fuenteLabel = $usdt !== null ? 'DolarApi BCV + Binance USDT' : 'DolarApi BCV Oficial';
        $tsNow = $ahora->format('Y-m-d H:i:s');

        $pdo->prepare(
            'INSERT INTO tasa_bcv (id_tasa, fecha_vigencia, tasa_bs_por_usd, tasa_usdt, tasa_paralelo, fuente, ventana_actualizacion, actualizado_en)
             VALUES (:id, :fecha, :bcv, :usdt, :par, :fuente, :ventana, :act)
             ON DUPLICATE KEY UPDATE
                tasa_bs_por_usd = VALUES(tasa_bs_por_usd),
                tasa_usdt = COALESCE(VALUES(tasa_usdt), tasa_usdt),
                tasa_paralelo = COALESCE(VALUES(tasa_paralelo), tasa_paralelo),
                fuente = VALUES(fuente),
                ventana_actualizacion = VALUES(ventana_actualizacion),
                actualizado_en = VALUES(actualizado_en)'
        )->execute([
            ':id'      => $idNuevo,
            ':fecha'   => $hoy,
            ':bcv'     => $bcv,
            ':usdt'    => $usdt,
            ':par'     => $paralelo,
            ':fuente'  => $fuenteLabel,
            ':ventana' => $ventana,
            ':act'     => $tsNow,
        ]);

        $stmt = $pdo->prepare(
            'SELECT id_tasa, fecha_vigencia, tasa_bs_por_usd, tasa_usdt, tasa_paralelo, fuente, ventana_actualizacion, creado_en, actualizado_en
             FROM tasa_bcv WHERE fecha_vigencia = :fecha LIMIT 1'
        );
        $stmt->execute([':fecha' => $hoy]);
        $row = $stmt->fetch();
        if ($row) {
            $this->registrarSnapshotHistorico($pdo, $row, $tsNow);
        }
        $this->DestruirConexion();

        return [
            'ok'        => true,
            'resultado' => 200,
            'mensaje'   => "Tasas actualizadas: BCV Bs " . number_format($bcv, 2, ',', '.') . ($usdt ? " · USDT Bs " . number_format($usdt, 2, ',', '.') : ''),
            'data'      => $row,
        ];
    }

    private function registrarManual(): array
    {
        if ($this->tasaBcv <= 0) {
            throw new InvalidArgumentException('Indica un monto válido para el dólar BCV.');
        }

        $ahora = new DateTimeImmutable('now', new DateTimeZone(self::TZ_VET));
        $fecha = $this->fechaVigencia !== '' ? $this->fechaVigencia : $ahora->format('Y-m-d');
        $tsNow = $ahora->format('Y-m-d H:i:s');

        $pdo = $this->LlamarConexion('system');
        $idNuevo = self::generarId('BCV');

        $pdo->prepare(
            'INSERT INTO tasa_bcv (id_tasa, fecha_vigencia, tasa_bs_por_usd, tasa_usdt, fuente, ventana_actualizacion, actualizado_en)
             VALUES (:id, :fecha, :bcv, :usdt, :fuente, :ventana, :act)
             ON DUPLICATE KEY UPDATE
                tasa_bs_por_usd = VALUES(tasa_bs_por_usd),
                tasa_usdt = COALESCE(VALUES(tasa_usdt), tasa_usdt),
                fuente = VALUES(fuente),
                ventana_actualizacion = VALUES(ventana_actualizacion),
                actualizado_en = VALUES(actualizado_en)'
        )->execute([
            ':id'      => $idNuevo,
            ':fecha'   => $fecha,
            ':bcv'     => $this->tasaBcv,
            ':usdt'    => $this->tasaUsdt,
            ':fuente'  => $this->fuente,
            ':ventana' => 'MANUAL',
            ':act'     => $tsNow,
        ]);

        $stmt = $pdo->prepare(
            'SELECT id_tasa, fecha_vigencia, tasa_bs_por_usd, tasa_usdt, tasa_paralelo, fuente, ventana_actualizacion, creado_en, actualizado_en
             FROM tasa_bcv WHERE fecha_vigencia = :fecha LIMIT 1'
        );
        $stmt->execute([':fecha' => $fecha]);
        $row = $stmt->fetch();
        if ($row) {
            $this->registrarSnapshotHistorico($pdo, $row, $tsNow);
        }
        $this->DestruirConexion();

        return [
            'ok'        => true,
            'resultado' => 200,
            'mensaje'   => 'Tasa guardada correctamente.',
            'data'      => $row,
        ];
    }

    private function registrarSnapshotHistorico(PDO $pdo, array $row, string $horaRegistro): void
    {
        $bcv = (float) ($row['tasa_bs_por_usd'] ?? 0);
        $usdt = $row['tasa_usdt'] !== null ? (float) $row['tasa_usdt'] : null;
        $brecha = ($bcv > 0 && $usdt !== null && $usdt > 0)
            ? round((($usdt - $bcv) / $bcv) * 100, 2)
            : null;

        $idHist = self::generarId('TCH');
        $pdo->prepare(
            'INSERT INTO tasa_cambio_historico (id_historico, id_tasa, fecha_vigencia, hora_registro, tasa_bcv, tasa_usdt, tasa_paralelo, brecha_pct, ventana_actualizacion, fuente)
             VALUES (:idh, :idt, :fecha, :hora, :bcv, :usdt, :par, :brecha, :ventana, :fuente)'
        )->execute([
            ':idh'     => $idHist,
            ':idt'     => $row['id_tasa'],
            ':fecha'   => $row['fecha_vigencia'],
            ':hora'    => $horaRegistro,
            ':bcv'     => $bcv,
            ':usdt'    => $usdt,
            ':par'     => $row['tasa_paralelo'] ?? null,
            ':brecha'  => $brecha,
            ':ventana' => $row['ventana_actualizacion'] ?? 'MANUAL',
            ':fuente'  => $row['fuente'] ?? 'Manual Taller',
        ]);
    }

    private function ventanaActual(DateTimeImmutable $ahora): string
    {
        $hm = (int) $ahora->format('Hi');
        return $hm >= 1705 ? 'TARDE' : 'MANANA';
    }

    private function debeSincronizarVentana(?array $ultima): bool
    {
        $ahora = new DateTimeImmutable('now', new DateTimeZone(self::TZ_VET));
        $hoy = $ahora->format('Y-m-d');
        $hm = (int) $ahora->format('Hi');

        if (!$ultima || ($ultima['fecha_vigencia'] ?? '') < $hoy) {
            return true;
        }

        $vent = (string) ($ultima['ventana_actualizacion'] ?? 'MANUAL');
        $sinUsdt = empty($ultima['tasa_usdt']);
        if ($sinUsdt) {
            return true;
        }
        if ($hm >= 1705 && $vent !== 'TARDE' && $vent !== 'MANUAL') {
            return true;
        }
        if ($hm >= 905 && $hm < 1705 && $vent === 'MANUAL' && empty($ultima['actualizado_en'])) {
            return true;
        }

        return false;
    }

    /**
     * @return array<mixed>
     */
    private function fetchJson(string $url, int $timeout): array
    {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => $timeout,
            CURLOPT_CONNECTTIMEOUT => min(4, $timeout),
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_USERAGENT      => 'SIGA13-Auto2013/1.0',
        ]);
        $body = curl_exec($ch);
        $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $err = curl_error($ch);
        curl_close($ch);

        if ($body === false || $code >= 400 || $code === 0) {
            throw new InvalidArgumentException("Error al consultar {$url}: HTTP {$code} {$err}");
        }

        $decoded = json_decode((string) $body, true);
        return is_array($decoded) ? $decoded : [];
    }
}
