<?php

declare(strict_types=1);

namespace App\Models\Security;

use App\Core\Database;
use App\Traits\IdGeneratorTrait;
use App\Traits\ValidationTrait;
use finfo;
use InvalidArgumentException;
use PDO;

/**
 * Gestión integral de imágenes y Galería Multimedia (subida, edición, rotación/optimización GD,
 * eliminación lógica y restauración), compatible con servicio local imgproxy (siga13-media).
 */
final class Imagen extends Database
{
    use IdGeneratorTrait;
    use ValidationTrait;

    private const MAX_BYTES = 5242880; // 5 MB
    private const ALLOWED_MIME = ['image/jpeg', 'image/png', 'image/webp'];
    private const CATEGORIAS_MEDIA = ['general', 'empleado', 'usuario', 'vehiculo', 'repuesto', 'branding'];
    private const CATEGORIA_LABELS = [
        'general'  => 'General',
        'empleado' => 'Empleado',
        'usuario'  => 'Usuario',
        'vehiculo' => 'Vehículo',
        'repuesto' => 'Repuesto',
        'branding' => 'Marca / Sistema',
    ];

    /** @var array<string, mixed> */
    private array $archivo = [];
    private string $idImagen = '';
    private string $carpeta = 'perfiles';
    private string $titulo = '';
    private string $categoriaMedia = 'general';
    private string $descripcion = '';
    private string $filtroEstado = 'activas';
    private string $accionManipular = 'rotar_der';
    private int $maxDim = 512;
    /** @var array<string, true> */
    private array $idsUsoUsuario = [];
    /** @var array<string, true> */
    private array $idsUsoEmpleado = [];

    /** @param array<string, mixed> $file */
    public function setArchivo(array $file): void
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || empty($file['tmp_name'])) {
            throw new InvalidArgumentException('Debes seleccionar una imagen válida.');
        }
        $size = (int) ($file['size'] ?? 0);
        if ($size <= 0 || $size > self::MAX_BYTES) {
            throw new InvalidArgumentException('La foto debe pesar menos de 5 MB.');
        }
        $this->archivo = $file;
    }

    public function setIdImagen(string $val): void { $this->idImagen = $this->validarPatron($val, 'id', 'ID de Imagen'); }

    public function setCarpeta(string $val): void
    {
        $clean = preg_replace('/[^a-z0-9_-]/', '', strtolower(trim($val))) ?? 'perfiles';
        $this->carpeta = $clean !== '' ? $clean : 'perfiles';
    }

    public function setTitulo(string $val): void
    {
        $this->titulo = $this->validarPatron($val, 'nombre_objeto', 'Título de imagen', false);
    }

    public function setCategoriaMedia(string $val, bool $autoCarpeta = false): void
    {
        $val = strtolower(trim($val));
        $alias = match ($val) {
            'perfil' => 'usuario',
            'taller' => 'branding',
            'otro'   => 'general',
            default  => $val,
        };
        $this->categoriaMedia = in_array($alias, self::CATEGORIAS_MEDIA, true) ? $alias : 'general';
        if ($autoCarpeta) {
            $this->carpeta = match ($this->categoriaMedia) {
                'vehiculo' => 'vehiculos',
                'repuesto' => 'repuestos',
                'empleado' => 'empleados',
                'usuario'  => 'perfiles',
                'branding' => 'branding',
                default    => 'general',
            };
        }
    }

    public function setDescripcion(string $val): void
    {
        $this->descripcion = $this->validarPatron($val, 'descripcion', 'Descripción', false);
    }

    public function setFiltroEstado(string $val): void
    {
        $this->filtroEstado = in_array($val, ['activas', 'papelera', 'todas'], true) ? $val : 'activas';
    }

    public function setAccionManipular(string $val): void
    {
        $this->accionManipular = in_array($val, ['rotar_der', 'rotar_izq', 'optimizar'], true) ? $val : 'rotar_der';
    }

    public function setMaxDim(int $val): void
    {
        $this->maxDim = max(256, min(1600, $val));
    }

    /** @param array<int, string> $ids */
    public function setIdsUsoUsuario(array $ids): void
    {
        $this->idsUsoUsuario = array_fill_keys(array_map('strval', $ids), true);
    }

    /** @param array<int, string> $ids */
    public function setIdsUsoEmpleado(array $ids): void
    {
        $this->idsUsoEmpleado = array_fill_keys(array_map('strval', $ids), true);
    }

    public function Transaccion(array $peticion): array
    {
        return match ($peticion['peticion'] ?? '') {
            'listar'              => $this->listar(),
            'obtener'             => $this->obtenerPorId(),
            'mapa_urls'           => $this->mapaUrls(),
            'registrar_subida'    => $this->registrarSubida(),
            'modificar'           => $this->modificar(),
            'manipular'           => $this->manipular(),
            'eliminar'            => $this->eliminar(),
            'restaurar'           => $this->restaurar(),
            'eliminar_definitivo' => $this->eliminarDefinitivo(),
            default               => ['ok' => false, 'resultado' => 400, 'mensaje' => 'Petición no válida.'],
        };
    }

    private function listar(): array
    {
        $pdo = $this->LlamarConexion('security');
        $where = match ($this->filtroEstado) {
            'papelera' => 'WHERE eliminado_en IS NOT NULL',
            'todas'    => '',
            default    => 'WHERE eliminado_en IS NULL',
        };

        $rows = $pdo->query(
            "SELECT id_imagen, titulo, categoria_media, descripcion, proveedor_almacenamiento, url_acceso, mime_type, peso_bytes, fecha_subida, eliminado_en, eliminado_por
             FROM imagen {$where}
             ORDER BY fecha_subida DESC"
        )->fetchAll();

        foreach ($rows as &$r) {
            $idImg = (string) $r['id_imagen'];
            $r['en_uso_usuario'] = isset($this->idsUsoUsuario[$idImg]) ? 1 : 0;
            $r['en_uso_empleado'] = isset($this->idsUsoEmpleado[$idImg]) ? 1 : 0;
            $r = $this->enriquecerUrls($r);
        }

        $this->DestruirConexion();
        return ['ok' => true, 'resultado' => 200, 'data' => $rows];
    }

    private function mapaUrls(): array
    {
        $pdo = $this->LlamarConexion('security');
        $rows = $pdo->query('SELECT id_imagen, url_acceso FROM imagen WHERE eliminado_en IS NULL')->fetchAll();
        $this->DestruirConexion();

        $map = [];
        foreach ($rows as $r) {
            $map[(string) $r['id_imagen']] = (string) $r['url_acceso'];
        }
        return ['ok' => true, 'resultado' => 200, 'data' => $map];
    }

    private function obtenerPorId(): array
    {
        $pdo = $this->LlamarConexion('security');
        $row = $this->buscarRegistro($pdo, $this->idImagen, false);
        $this->DestruirConexion();
        return ['ok' => true, 'resultado' => 200, 'data' => $this->enriquecerUrls($row)];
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

        [$binario, $ext, $outMime, $newW, $newH] = $this->procesarImagenGd($tmpPath, $mime, $this->maxDim);
        $hash = hash('sha256', $binario);
        $pesoOrig = (int) ($this->archivo['size'] ?? filesize($tmpPath) ?: strlen($binario));
        $pesoFinal = strlen($binario);

        return $this->conTransaccion('security', function (PDO $pdo) use ($binario, $ext, $outMime, $newW, $newH, $hash, $pesoOrig, $pesoFinal): array {
            $stmtDup = $pdo->prepare('SELECT * FROM imagen WHERE hash_sha256 = :h LIMIT 1');
            $stmtDup->execute([':h' => $hash]);
            $existente = $stmtDup->fetch();

            if ($existente && !empty($existente['url_acceso'])) {
                $rutaFisica = BASE_PATH . DS . 'public' . DS . str_replace('/', DS, (string) $existente['url_acceso']);
                if (is_file($rutaFisica)) {
                    if ($existente['eliminado_en'] !== null) {
                        $pdo->prepare('UPDATE imagen SET eliminado_en = NULL, eliminado_por = NULL WHERE id_imagen = :id')
                            ->execute([':id' => $existente['id_imagen']]);
                        $existente['eliminado_en'] = null;
                    }
                    return [
                        'ok'        => true,
                        'resultado' => 200,
                        'mensaje'   => 'Imagen registrada correctamente.',
                        'data'      => $this->enriquecerUrls($existente),
                    ];
                }
            }

            $tituloAuto = $this->titulo !== ''
                ? $this->titulo
                : $this->limpiarTituloArchivo((string) ($this->archivo['name'] ?? 'Imagen'));

            $idImagen = self::generarId('IMG');
            $relDir = "uploads/{$this->carpeta}";
            $absDir = BASE_PATH . DS . 'public' . DS . 'uploads' . DS . $this->carpeta;
            if (!is_dir($absDir)) {
                mkdir($absDir, 0775, true);
            }

            $filename = $this->construirNombreArchivo($this->categoriaMedia, $tituloAuto, $idImagen, $ext);
            $absFile = $absDir . DS . $filename;
            $urlRelativa = "{$relDir}/{$filename}";

            if (file_put_contents($absFile, $binario) === false) {
                throw new InvalidArgumentException('No se pudo guardar la imagen en el servidor.');
            }

            try {
                $descAuto = $this->descripcion !== ''
                    ? $this->descripcion
                    : $this->generarNotaAutomatica($this->categoriaMedia, $newW, $newH, $pesoOrig, $pesoFinal);

                $pdo->prepare(
                    'INSERT INTO imagen (id_imagen, titulo, categoria_media, descripcion, proveedor_almacenamiento, url_acceso, mime_type, peso_bytes, hash_sha256)
                     VALUES (:id, :tit, :cat, :desc, :prov, :url, :mime, :peso, :hash)'
                )->execute([
                    ':id'   => $idImagen,
                    ':tit'  => substr($tituloAuto, 0, 100),
                    ':cat'  => $this->categoriaMedia,
                    ':desc' => $descAuto,
                    ':prov' => 'local',
                    ':url'  => $urlRelativa,
                    ':mime' => $outMime,
                    ':peso' => $pesoFinal,
                    ':hash' => $hash,
                ]);

                $row = $this->buscarRegistro($pdo, $idImagen, false);
                return [
                    'ok'        => true,
                    'resultado' => 201,
                    'mensaje'   => 'Imagen subida a la galería correctamente.',
                    'data'      => $this->enriquecerUrls($row),
                ];
            } catch (\Throwable $e) {
                @unlink($absFile);
                throw $e;
            }
        });
    }

    private function modificar(): array
    {
        $res = $this->conTransaccion('security', function (PDO $pdo): array {
            $actual = $this->buscarRegistro($pdo, $this->idImagen, true);

            $nuevaUrl = $actual['url_acceso'];
            $nuevoMime = $actual['mime_type'];
            $nuevoPeso = (int) $actual['peso_bytes'];
            $nuevoHash = $actual['hash_sha256'];
            $oldAbs = '';
            $newAbs = '';

            // Si el usuario adjuntó un nuevo archivo, reemplaza el archivo físico manteniendo el id_imagen
            if (!empty($this->archivo['tmp_name'])) {
                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $mime = (string) $finfo->file((string) $this->archivo['tmp_name']);
                if (!in_array($mime, self::ALLOWED_MIME, true)) {
                    throw new InvalidArgumentException('Solo se permiten imágenes JPG, PNG o WebP.');
                }
                [$binario, $ext, $nuevoMime] = $this->procesarImagenGd((string) $this->archivo['tmp_name'], $mime, $this->maxDim);
                $nuevoPeso = strlen($binario);
                $nuevoHash = hash('sha256', $binario);

                $stmtDup = $pdo->prepare('SELECT id_imagen, titulo, url_acceso FROM imagen WHERE hash_sha256 = :h AND id_imagen <> :id LIMIT 1');
                $stmtDup->execute([':h' => $nuevoHash, ':id' => $this->idImagen]);
                if ($dup = $stmtDup->fetch()) {
                    throw new InvalidArgumentException("Esa imagen ya existe en la galería con el título '" . ($dup['titulo'] ?: 'Sin título') . "'. Reutilízala sin duplicar el archivo.");
                }

                $relDir = dirname((string) $actual['url_acceso']);
                $titParaNombre = $this->titulo !== '' ? $this->titulo : (string) ($actual['titulo'] ?? 'imagen');
                $fname = $this->construirNombreArchivo($this->categoriaMedia, $titParaNombre, $this->idImagen, $ext);
                $newRel = ($relDir !== '.' ? $relDir : 'uploads/galeria') . "/{$fname}";
                $newAbs = BASE_PATH . DS . 'public' . DS . str_replace('/', DS, $newRel);
                if (!is_dir(dirname($newAbs))) {
                    mkdir(dirname($newAbs), 0775, true);
                }
                if (file_put_contents($newAbs, $binario) === false) {
                    throw new InvalidArgumentException('No se pudo guardar el nuevo archivo de imagen.');
                }

                $oldAbs = BASE_PATH . DS . 'public' . DS . str_replace('/', DS, (string) $actual['url_acceso']);
                $nuevaUrl = $newRel;
            }

            try {
                $pdo->prepare(
                    'UPDATE imagen
                     SET titulo = :tit, categoria_media = :cat, descripcion = :desc,
                         url_acceso = :url, mime_type = :mime, peso_bytes = :peso, hash_sha256 = :hash
                     WHERE id_imagen = :id'
                )->execute([
                    ':id'   => $this->idImagen,
                    ':tit'  => $this->titulo !== '' ? $this->titulo : $actual['titulo'],
                    ':cat'  => $this->categoriaMedia,
                    ':desc' => $this->descripcion !== '' ? $this->descripcion : null,
                    ':url'  => $nuevaUrl,
                    ':mime' => $nuevoMime,
                    ':peso' => $nuevoPeso,
                    ':hash' => $nuevoHash,
                ]);

                $row = $this->buscarRegistro($pdo, $this->idImagen, true);
                return ['row' => $row, 'oldAbs' => $oldAbs, 'newAbs' => $newAbs];
            } catch (\Throwable $e) {
                if ($newAbs !== '' && $newAbs !== $oldAbs && is_file($newAbs)) {
                    @unlink($newAbs);
                }
                throw $e;
            }
        });

        if ($res['oldAbs'] !== '' && $res['oldAbs'] !== $res['newAbs'] && is_file($res['oldAbs'])) {
            @unlink($res['oldAbs']);
        }

        return [
            'ok'        => true,
            'resultado' => 200,
            'mensaje'   => 'Imagen actualizada correctamente.',
            'data'      => $this->enriquecerUrls($res['row']),
        ];
    }

    private function manipular(): array
    {
        if (!extension_loaded('gd')) {
            throw new InvalidArgumentException('La extensión GD no está disponible para editar la imagen.');
        }

        return $this->conTransaccion('security', function (PDO $pdo): array {
            $actual = $this->buscarRegistro($pdo, $this->idImagen, true);
            $absPath = BASE_PATH . DS . 'public' . DS . str_replace('/', DS, (string) $actual['url_acceso']);

            if (!is_file($absPath)) {
                throw new InvalidArgumentException('El archivo de imagen no existe en disco.');
            }

            $src = match ($actual['mime_type']) {
                'image/png'  => @imagecreatefrompng($absPath),
                'image/webp' => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($absPath) : false,
                default      => @imagecreatefromjpeg($absPath),
            };
            if (!$src) {
                throw new InvalidArgumentException('No se pudo abrir la imagen para procesarla.');
            }

            $dst = match ($this->accionManipular) {
                'rotar_der' => imagerotate($src, -90, 0),
                'rotar_izq' => imagerotate($src, 90, 0),
                default     => $src,
            };
            if (!$dst) {
                imagedestroy($src);
                throw new InvalidArgumentException('No se pudo transformar la imagen.');
            }

            ob_start();
            if (function_exists('imagewebp')) {
                imagewebp($dst, null, 82);
                $outMime = 'image/webp';
            } else {
                imagejpeg($dst, null, 82);
                $outMime = 'image/jpeg';
            }
            $binario = (string) ob_get_clean();
            if ($dst !== $src) {
                imagedestroy($dst);
            }
            imagedestroy($src);

            $hash = hash('sha256', $binario);
            $stmtDup = $pdo->prepare('SELECT titulo FROM imagen WHERE hash_sha256 = :h AND id_imagen <> :id LIMIT 1');
            $stmtDup->execute([':h' => $hash, ':id' => $this->idImagen]);
            if ($dup = $stmtDup->fetch()) {
                throw new InvalidArgumentException("El resultado coincide exactamente con '" . ($dup['titulo'] ?: 'otra imagen') . "' en galería; se evitó duplicar archivos.");
            }
            file_put_contents($absPath, $binario);
            $pdo->prepare('UPDATE imagen SET mime_type = :m, peso_bytes = :p, hash_sha256 = :h WHERE id_imagen = :id')
                ->execute([':m' => $outMime, ':p' => strlen($binario), ':h' => $hash, ':id' => $this->idImagen]);

            $row = $this->buscarRegistro($pdo, $this->idImagen, true);
            return [
                'ok'        => true,
                'resultado' => 200,
                'mensaje'   => $this->accionManipular === 'optimizar' ? 'Imagen optimizada correctamente.' : 'Imagen rotada correctamente.',
                'data'      => $this->enriquecerUrls($row),
            ];
        });
    }

    private function eliminar(): array
    {
        return $this->conTransaccion('security', function (PDO $pdo): array {
            $row = $this->buscarRegistro($pdo, $this->idImagen, true);
            if ($motivo = $this->obtenerMotivoBloqueo($pdo, $row)) {
                throw new InvalidArgumentException("No puedes enviar esta imagen a la papelera: {$motivo}.");
            }
            $usuario = $_SESSION['user']['username'] ?? 'sistema';

            $pdo->prepare('UPDATE imagen SET eliminado_en = NOW(), eliminado_por = :u WHERE id_imagen = :id')
                ->execute([':u' => substr((string) $usuario, 0, 35), ':id' => $this->idImagen]);

            return [
                'ok'        => true,
                'resultado' => 200,
                'mensaje'   => 'Imagen "' . ($row['titulo'] ?: 'Sin título') . '" enviada a la papelera.',
                'data'      => ['id_imagen' => $this->idImagen],
            ];
        });
    }

    private function restaurar(): array
    {
        return $this->conTransaccion('security', function (PDO $pdo): array {
            $stmt = $pdo->prepare('SELECT * FROM imagen WHERE id_imagen = :id AND eliminado_en IS NOT NULL LIMIT 1');
            $stmt->execute([':id' => $this->idImagen]);
            $row = $stmt->fetch();
            if (!$row) {
                throw new InvalidArgumentException('La imagen no está en la papelera.');
            }

            $pdo->prepare('UPDATE imagen SET eliminado_en = NULL, eliminado_por = NULL WHERE id_imagen = :id')
                ->execute([':id' => $this->idImagen]);

            $restored = $this->buscarRegistro($pdo, $this->idImagen, true);
            return [
                'ok'        => true,
                'resultado' => 200,
                'mensaje'   => 'Imagen restaurada a la galería.',
                'data'      => $this->enriquecerUrls($restored),
            ];
        });
    }

    private function eliminarDefinitivo(): array
    {
        $absPath = $this->conTransaccion('security', function (PDO $pdo): string {
            $row = $this->buscarRegistro($pdo, $this->idImagen, false);
            if ($motivo = $this->obtenerMotivoBloqueo($pdo, $row)) {
                throw new InvalidArgumentException("No se puede borrar esta imagen: {$motivo}.");
            }

            try {
                $pdo->prepare('DELETE FROM imagen WHERE id_imagen = :id')->execute([':id' => $this->idImagen]);
            } catch (\Throwable) {
                throw new InvalidArgumentException('No se puede borrar definitivamente porque está vinculada a un usuario o empleado.');
            }

            return BASE_PATH . DS . 'public' . DS . str_replace('/', DS, (string) $row['url_acceso']);
        });

        if (is_file($absPath)) {
            @unlink($absPath);
        }
        return ['ok' => true, 'resultado' => 200, 'mensaje' => 'Imagen eliminada definitivamente.', 'data' => ['id_imagen' => $this->idImagen]];
    }

    private function buscarRegistro(PDO $pdo, string $id, bool $soloActivas): array
    {
        $cond = $soloActivas ? 'AND eliminado_en IS NULL' : '';
        $stmt = $pdo->prepare("SELECT * FROM imagen WHERE id_imagen = :id {$cond} LIMIT 1");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        if (!$row) {
            throw new \RuntimeException('Imagen no encontrada.');
        }
        $row['en_uso_usuario'] = isset($this->idsUsoUsuario[(string) $row['id_imagen']]) ? 1 : 0;
        $row['en_uso_empleado'] = isset($this->idsUsoEmpleado[(string) $row['id_imagen']]) ? 1 : 0;
        return $row;
    }

    private function obtenerMotivoBloqueo(PDO $pdo, array $row): ?string
    {
        if (!empty($row['en_uso_usuario'])) {
            return 'está asignada como foto de perfil de un usuario';
        }
        if (!empty($row['en_uso_empleado'])) {
            return 'está asignada en la ficha de un empleado';
        }
        if (($row['categoria_media'] ?? '') === 'branding') {
            return 'es una imagen oficial de marca protegida por el sistema';
        }
        return null;
    }

    private function enriquecerUrls(array $row): array
    {
        $rel = ltrim((string) ($row['url_acceso'] ?? ''), '/');
        $ver = '?v=' . strtotime((string) ($row['fecha_subida'] ?? 'now')) . '_' . (int) ($row['peso_bytes'] ?? 0);
        $directUrl = BASE_URL . $rel . $ver;
        $row['url_completa'] = $directUrl;

        $motivo = null;
        if (!empty($row['en_uso_usuario'])) {
            $motivo = 'En uso en perfil de usuario';
        } elseif (!empty($row['en_uso_empleado'])) {
            $motivo = 'En uso en ficha de empleado';
        } elseif (($row['categoria_media'] ?? '') === 'branding') {
            $motivo = 'Imagen oficial del sistema';
        }
        $row['bloqueada'] = $motivo !== null;
        $row['motivo_bloqueo'] = $motivo ?? '';

        // URLs vía microservicio Docker siga13-media (imgproxy) para web, móvil e IA
        $mediaPort = self::env('MEDIA_EXTERNAL_PORT', '8082');
        if (str_starts_with($rel, 'uploads/')) {
            $subPath = substr($rel, strlen('uploads/'));
            $host = explode(':', (string) ($_SERVER['HTTP_HOST'] ?? 'localhost'))[0];
            $row['thumb_url'] = "http://{$host}:{$mediaPort}/unsafe/rs:fill:420:280/q:82/plain/local:///{$subPath}{$ver}";
            $row['ia_url']    = "http://{$host}:{$mediaPort}/unsafe/rs:fit:1024:1024/f:webp/q:88/plain/local:///{$subPath}{$ver}";
        } else {
            $row['thumb_url'] = $directUrl;
            $row['ia_url']    = $directUrl;
        }
        return $row;
    }

    private function limpiarTituloArchivo(string $nombreArchivo): string
    {
        $base = pathinfo($nombreArchivo, PATHINFO_FILENAME);
        $limpio = trim((string) preg_replace('/[-_]+/', ' ', $base));
        return $limpio !== '' ? mb_convert_case($limpio, MB_CASE_TITLE, 'UTF-8') : 'Imagen Taller';
    }

    private function construirNombreArchivo(string $categoria, string $titulo, string $idImagen, string $ext): string
    {
        $slug = strtolower(trim($titulo));
        $slug = str_replace(['á', 'é', 'í', 'ó', 'ú', 'ñ'], ['a', 'e', 'i', 'o', 'u', 'n'], $slug);
        $slug = trim((string) preg_replace('/[^a-z0-9]+/', '-', $slug), '-');
        $slug = substr($slug !== '' ? $slug : 'archivo', 0, 32);
        return "{$categoria}_{$slug}_{$idImagen}.{$ext}";
    }

    private function generarNotaAutomatica(string $categoria, int $w, int $h, int $origBytes, int $finalBytes): string
    {
        $area = self::CATEGORIA_LABELS[$categoria] ?? 'General';
        $ahorro = ($origBytes > 0 && $finalBytes < $origBytes)
            ? ' · Ahorro ' . round((1 - ($finalBytes / $origBytes)) * 100) . '%'
            : '';
        $dims = ($w > 0 && $h > 0) ? "{$w}x{$h} px" : 'Optimizada';
        return substr("Área: {$area} · {$dims} · Formato WebP automático{$ahorro}.", 0, 200);
    }

    /**
     * @return array{0: string, 1: string, 2: string, 3: int, 4: int}
     */
    private function procesarImagenGd(string $tmpPath, string $mime, int $maxDim = 512): array
    {
        if (!extension_loaded('gd')) {
            $raw = file_get_contents($tmpPath);
            $ext = match ($mime) {
                'image/png'  => 'png',
                'image/webp' => 'webp',
                default      => 'jpg',
            };
            return [$raw !== false ? $raw : '', $ext, $mime, 0, 0];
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
        return [$binario, $ext, $outMime, $newW, $newH];
    }
}
