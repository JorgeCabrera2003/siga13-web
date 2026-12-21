<?php

declare(strict_types=1);

namespace App\Traits;

use InvalidArgumentException;
use PDO;
use RuntimeException;

/**
 * Trait DRY para operaciones CRUD estándar sobre una única tabla (SRP).
 */
trait CrudEntityTrait
{
    private function asegurarIdentificadorSql(string $nombre): string
    {
        if (!preg_match('/^[a-zA-Z0-9_]+$/', $nombre)) {
            throw new InvalidArgumentException("Identificador SQL inválido: {$nombre}");
        }
        return $nombre;
    }

    protected function buscarRegistroTabla(
        PDO $pdo,
        string $tabla,
        string $pk,
        string $id,
        string $etiqueta,
        bool $conSoftDelete = true
    ): array {
        $t = $this->asegurarIdentificadorSql($tabla);
        $c = $this->asegurarIdentificadorSql($pk);
        $condSoft = $conSoftDelete ? ' AND eliminado_en IS NULL' : '';

        $stmt = $pdo->prepare("SELECT * FROM `{$t}` WHERE `{$c}` = :id{$condSoft} LIMIT 1");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        if (!$row) {
            throw new RuntimeException("{$etiqueta} no encontrado.");
        }
        return $row;
    }

    protected function asegurarValorUnicoTabla(
        PDO $pdo,
        string $tabla,
        string $col,
        string $valor,
        string $pk,
        string $excluirId = '',
        string $mensajeActivo = 'Ya existe un registro con ese dato.',
        ?string $mensajePapelera = null,
        bool $conSoftDelete = true
    ): void {
        $t = $this->asegurarIdentificadorSql($tabla);
        $c = $this->asegurarIdentificadorSql($col);
        $k = $this->asegurarIdentificadorSql($pk);

        $selElim = $conSoftDelete ? ', eliminado_en' : '';
        $sql = "SELECT `{$k}`{$selElim} FROM `{$t}` WHERE LOWER(`{$c}`) = LOWER(:val)";
        $params = [':val' => $valor];
        if ($excluirId !== '') {
            $sql .= " AND `{$k}` <> :ex";
            $params[':ex'] = $excluirId;
        }

        $stmt = $pdo->prepare($sql . ' LIMIT 1');
        $stmt->execute($params);
        $dup = $stmt->fetch();
        if ($dup) {
            if ($conSoftDelete && !empty($dup['eliminado_en']) && $mensajePapelera !== null) {
                throw new RuntimeException($mensajePapelera);
            }
            throw new RuntimeException($mensajeActivo);
        }
    }

    protected function marcarEliminacionLogicaTabla(
        PDO $pdo,
        string $tabla,
        string $pk,
        string $id,
        bool $conEstado = true
    ): void {
        $t = $this->asegurarIdentificadorSql($tabla);
        $k = $this->asegurarIdentificadorSql($pk);
        $usuarioElimina = substr((string) ($_SESSION['user']['username'] ?? 'sistema'), 0, 35);
        $setEstado = $conEstado ? ', estado = 0' : '';

        $pdo->prepare(
            "UPDATE `{$t}` SET eliminado_en = NOW(), eliminado_por = :usu{$setEstado} WHERE `{$k}` = :id AND eliminado_en IS NULL"
        )->execute([
            ':id'  => $id,
            ':usu' => $usuarioElimina,
        ]);
    }
}
