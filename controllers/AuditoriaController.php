<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/database.php';

class AuditoriaController {
    public function index(): void {
        $pdo = getDatabaseConnection();
        
        $desdeRaw = $_GET['desde'] ?? date('Y-m-d');
        $hastaRaw = $_GET['hasta'] ?? date('Y-m-d');
        $insumoRaw = $_GET['insumo'] ?? '';
        $tipoMovimientoRaw = $_GET['tipo_movimiento'] ?? '';
        
        $desde = is_string($desdeRaw) ? trim($desdeRaw) : '';
        $hasta = is_string($hastaRaw) ? trim($hastaRaw) : '';
        $insumoFiltro = is_string($insumoRaw) ? trim($insumoRaw) : '';
        $tipoMovimientoFiltro = is_string($tipoMovimientoRaw) ? trim($tipoMovimientoRaw) : '';
        
        $errorFiltro = null;
        $movimientos = [];

        if (($desde !== '' && !$this->esFechaValida($desde)) || ($hasta !== '' && !$this->esFechaValida($hasta))) {
            $errorFiltro = 'Ingresa fechas válidas para aplicar el filtro.';
        } elseif ($desde !== '' && $hasta !== '' && $desde > $hasta) {
            $errorFiltro = 'La fecha inicial no puede ser posterior a la fecha final.';
        } else {
            $condiciones = [];
            $parametros = [];

            if ($desde !== '') {
                $condiciones[] = 'm.fecha >= :desde';
                $parametros[':desde'] = $desde . ' 00:00:00';
            }

            if ($hasta !== '') {
                $condiciones[] = 'm.fecha < :hasta';
                $parametros[':hasta'] = (new DateTimeImmutable($hasta))->modify('+1 day')->format('Y-m-d 00:00:00');
            }

            if ($insumoFiltro !== '') {
                $condiciones[] = 'm.id_insumo = :id_insumo';
                $parametros[':id_insumo'] = (int)$insumoFiltro;
            }

            if ($tipoMovimientoFiltro !== '') {
                $condiciones[] = 'm.tipo_movimiento = :tipo_movimiento';
                $parametros[':tipo_movimiento'] = $tipoMovimientoFiltro;
            }

            $where = $condiciones !== [] ? ' WHERE ' . implode(' AND ', $condiciones) : '';

            // Agrupamos por motivo y fecha (minuto)
            $sql = 'SELECT 
                        MIN(m.id) AS id,
                        DATE_FORMAT(m.fecha, "%Y-%m-%d %H:%i") AS fecha_agrupada,
                        m.motivo,
                        m.tipo_movimiento,
                        CONCAT_WS(" ", u.nombre, u.apellido) AS nombre_usuario,
                        COUNT(*) AS total_insumos,
                        SUM(m.cantidad) AS cantidad_total
                    FROM movimientos m
                    LEFT JOIN usuarios u ON m.id_usuario = u.id
                    ' . $where . '
                    GROUP BY DATE_FORMAT(m.fecha, "%Y-%m-%d %H:%i"), m.motivo, m.tipo_movimiento, u.nombre, u.apellido
                    ORDER BY MIN(m.fecha) DESC';

            $stmt = $pdo->prepare($sql);
            $stmt->execute($parametros);
            $movimientos = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Cargar los detalles de cada grupo
            foreach ($movimientos as &$mov) {
                $mov['detalles'] = [];
                
                if (strpos($mov['motivo'], 'Venta') !== false || $mov['total_insumos'] > 1) {
                    $stmtDetalle = $pdo->prepare(
                        "SELECT i.nombre_insumo, m.cantidad
                         FROM movimientos m
                         LEFT JOIN insumos i ON i.id = m.id_insumo
                         WHERE DATE_FORMAT(m.fecha, '%Y-%m-%d %H:%i') = :fecha
                           AND m.motivo = :motivo
                           AND m.tipo_movimiento = :tipo"
                    );
                    $stmtDetalle->execute([
                        ':fecha' => $mov['fecha_agrupada'],
                        ':motivo' => $mov['motivo'],
                        ':tipo' => $mov['tipo_movimiento']
                    ]);
                    $mov['detalles'] = $stmtDetalle->fetchAll(PDO::FETCH_ASSOC);
                }
            }
            unset($mov);
        }

        // Traemos la lista de insumos para llenar el <select> de la vista
        $stmtInsumos = $pdo->query("SELECT id, nombre_insumo FROM insumos ORDER BY nombre_insumo ASC");
        $todosInsumos = $stmtInsumos->fetchAll();

        require __DIR__ . '/../views/auditoria/lista.php';
    }

    private function esFechaValida(string $fecha): bool
    {
        $fechaAnalizada = DateTimeImmutable::createFromFormat('!Y-m-d', $fecha);
        return $fechaAnalizada !== false && $fechaAnalizada->format('Y-m-d') === $fecha;
    }
}