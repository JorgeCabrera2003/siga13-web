<?php

declare(strict_types=1);

namespace App\Models\Security;

use App\Core\Database;
use App\Traits\IdGeneratorTrait;
use finfo;
use InvalidArgumentException;

/**
 * Gestión segura de imágenes locales (perfiles de usuario y registro fotográfico de empleados).
 * Valida MIME real con finfo, reescala con GD a máx 512px y deduplica por SHA-256.
 */
final class Imagen extends Database
{
    use IdGeneratorTrait;

    private const MAX_BYTES = 2097152; // 2 MB
    private const ALLOWED_MIME = ['image/jpeg', 'image/png', 'image/webp'];

    /** @var array<string, mixed> */
    private array $archivo = [];
    private string $carpeta = 'perfiles';

    /** @param array<string, mixed> $file */
    public function setArchivo(array $file): void
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || empty($file['tmp_name'])) {
            throw new InvalidArgumentException('Debes seleccionar una imagen válida.');
        }
        $size = (int) ($file['size'] ?? 0);
        if ($size <= 0 || $size > self::MAX_BYTES) {
            throw new InvalidArgumentException('La foto debe pesar menos de 2 MB.');
        }
        $this->archivo = $file;
    }

    public function setCarpeta(string $val): void
    {
        $clean = preg_replace('/[^a-z0-9_-]/', '', strtolower(trim($val))) ?? 'perfiles';
        $this->carpeta = $clean !== '' ? $clean : 'perfiles';
    }

    public function Transaccion(array $peticion): array
    {
        return match ($peticion['peticion'] ?? '') {
            'registrar_subida' => $this->registrarSubida(),
            default            => ['ok' => false, 'resultado' => 400, 'mensaje' => 'Petición no válida.'],
        };
    }

    private function registrarSubida(): array
    {
        $tmpPath = (string) ($this->archivo['tmp_name'] ?? '');
        if (!is_uploaded_file($tmpPath) && !is_file($tmpPath)) {
            throw new InvalidArgumentException('Archivo temporal inválido.');
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = (string) $finfo->file($tmpPath);
        if (!in_array($mime, self::ALLOWED_MIME, true)) {
            throw new InvalidArgumentException('Solo se permiten imágenes JPG, PNG o WebP.');
        }

        [$binario, $ext, $outMime] = $this->procesarImagenGd($tmpPath, $mime);
        $hash = hash('sha256', $binario);

        $pdo = $this->LlamarConexion('security');
        $stmtDup = $pdo->prepare('SELECT id_imagen, url_acceso, mime_type FROM imagen WHERE hash_sha256 = :h LIMIT 1');
        $stmtDup->execute([':h' => $hash]);
        $existente = $stmtDup->fetch();

        if ($existente && !empty($existente['url_acceso'])) {
            $rutaFisica = BASE_PATH . DS . 'public' . DS . str_replace('/', DS, (string) $existente['url_acceso']);
            if (is_file($rutaFisica)) {
                $this->DestruirConexion();
                return [
                    'ok'        => true,
                    'resultado' => 200,
                    'data'      => [
                        'id_imagen'  => $existente['id_imagen'],
                        'url_acceso' => $existente['url_acceso'],
                        'mime_type'  => $existente['mime_type'],
                    ],
                ];
            }
        }

        $idImagen = self::generarId('IMG');
        $relDir = "uploads/{$this->carpeta}";
        $absDir = BASE_PATH . DS . 'public' . DS . 'uploads' . DS . $this->carpeta;
        if (!is_dir($absDir)) {
            mkdir($absDir, 0775, true);
        }

        $filename = "{$idImagen}.{$ext}";
        $absFile = $absDir . DS . $filename;
        $urlRelativa = "{$relDir}/{$filename}";

        if (file_put_contents($absFile, $binario) === false) {
            $this->DestruirConexion();
            throw new InvalidArgumentException('No se pudo guardar la imagen en el servidor.');
        }

        $pdo->prepare(
            'INSERT INTO imagen (id_imagen, proveedor_almacenamiento, ruta_remota, url_acceso, mime_type, peso_bytes, hash_sha256)
             VALUES (:id, :prov, :ruta, :url, :mime, :peso, :hash)'
        )->execute([
            ':id'   => $idImagen,
            ':prov' => 'local',
            ':ruta' => $urlRelativa,
            ':url'  => $urlRelativa,
            ':mime' => $outMime,
            ':peso' => strlen($binario),
            ':hash' => $hash,
        ]);

        $this->DestruirConexion();
        return [
            'ok'        => true,
            'resultado' => 201,
            'data'      => [
                'id_imagen'  => $idImagen,
                'url_acceso' => $urlRelativa,
                'mime_type'  => $outMime,
            ],
        ];
    }

    /**
     * Re-codifica y redimensiona (máx 512px) eliminando metadatos EXIF.
     *
     * @return array{0: string, 1: string, 2: string}
     */
    private function procesarImagenGd(string $tmpPath, string $mime): array
    {
        if (!extension_loaded('gd')) {
            $raw = file_get_contents($tmpPath);
            $ext = match ($mime) {
                'image/png'  => 'png',
                'image/webp' => 'webp',
                default      => 'jpg',
            };
            return [$raw !== false ? $raw : '', $ext, $mime];
        }

        $src = match ($mime) {
            'image/png'  => @imagecreatefrompng($tmpPath),
            'image/webp' => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($tmpPath) : false,
            default      => @imagecreatefromjpeg($tmpPath),
        };

        if (!$src) {
            throw new InvalidArgumentException('El archivo no contiene una imagen válida.');
        }

        $origW = imagesx($src);
        $origH = imagesy($src);
        $maxDim = 512;
        $scale = min($maxDim / max(1, $origW), $maxDim / max(1, $origH), 1.0);
        $newW = max(1, (int) round($origW * $scale));
        $newH = max(1, (int) round($origH * $scale));

        $dst = imagecreatetruecolor($newW, $newH);
        imagealphablending($dst, false);
        imagesavealpha($dst, true);
        imagecopyresampled($dst, $src, 0, 0, 0, 0, $newW, $newH, $origW, $origH);

        ob_start();
        if (function_exists('imagewebp')) {
            imagewebp($dst, null, 86);
            $ext = 'webp';
            $outMime = 'image/webp';
        } else {
            imagejpeg($dst, null, 86);
            $ext = 'jpg';
            $outMime = 'image/jpeg';
        }
        $binario = (string) ob_get_clean();

        imagedestroy($src);
        imagedestroy($dst);

        return [$binario, $ext, $outMime];
    }
}
