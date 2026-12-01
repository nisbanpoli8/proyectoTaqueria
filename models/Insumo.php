<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

class Insumo
{
    private PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? getDatabaseConnection();
    }

    public function listar(): array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM insumos ORDER BY id DESC');
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function obtenerPorId(int $id, bool $bloquear = false): ?array
    {
        $sql = 'SELECT * FROM insumos WHERE id = :id LIMIT 1';

        if ($bloquear) {
            $sql .= ' FOR UPDATE';
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $id]);
        $insumo = $stmt->fetch();

        return $insumo !== false ? $insumo : null;
    }

        // ✅ NUEVO: Método para actualizar TODOS los campos del insumo
    public function actualizarCompleto(
        int $id,
        string $nombre,
        string $unidadMedida,
        float $stockActual,
        float $stockMinimo
    ): bool {
        $stmt = $this->pdo->prepare(
            'UPDATE insumos
             SET nombre_insumo = :nombre,
                 unidad_medida = :unidad_medida,
                 stock_actual = :stock_actual,
                 stock_minimo = :stock_minimo
             WHERE id = :id'
        );

        return $stmt->execute([
            ':nombre' => $nombre,
            ':unidad_medida' => $unidadMedida,
            ':stock_actual' => $stockActual,
            ':stock_minimo' => $stockMinimo,
            ':id' => $id,
        ]);
    }

    public function obtenerAlertas(): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT * FROM insumos
             WHERE stock_actual <= stock_minimo
             ORDER BY stock_actual ASC, nombre_insumo ASC'
        );
        $stmt->execute();

        return $stmt->fetchAll();
    }
}