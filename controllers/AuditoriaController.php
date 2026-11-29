<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/database.php';

class AuditoriaController {
    public function index(): void {
        $pdo = getDatabaseConnection();
        
        // Si no vienen fechas por la URL, asignamos la fecha de HOY por defecto
        $desdeRaw = $_GET['desde'] ?? date('Y-m-d');
        $hastaRaw = $_GET['hasta'] ?? date('Y-m-d');
        
        $desde = is_string($desdeRaw) ? trim($desdeRaw) : '';
        $hasta = is_string($hastaRaw) ? trim($hastaRaw) : '';
        
        $errorFiltro = null;
        $movimientos = [];

        // Validaciones de fechas
        if (($desde !== '' && !$this->esFechaValida($desde)) || ($hasta !== '' && !$this->esFechaValida($hasta))) {
            $errorFiltro = 'Ingresa fechas válidas para aplicar el filtro.';
        } elseif ($desde !== '' && $hasta !== '' && $desde > $hasta) {
            $errorFiltro = 'La fecha inicial no puede ser posterior a la fecha final.';
        } else {
            $condiciones = [];
            $parametros = [];

            // Filtro "Desde"
            if ($desde !== '') {
                $condiciones[] = 'm.fecha >= :desde';
                $parametros[':desde'] = $desde . ' 00:00:00';
            }

            // Filtro "Hasta"
            if ($hasta !== '') {
                $condiciones[] = 'm.fecha < :hasta';
                $parametros[':hasta'] = (new DateTimeImmutable($hasta))->modify('+1 day')->format('Y-m-d 00:00:00');
            }

            $sql = 'SELECT m.fecha, m.tipo_movimiento, m.cantidad, m.motivo,
                           i.nombre_insumo,
                           CONCAT_WS(\' \', u.nombre, u.apellido) AS nombre_usuario
                    FROM movimientos m
                    LEFT JOIN insumos i ON m.id_insumo = i.id
                    LEFT JOIN usuarios u ON m.id_usuario = u.id';

            if ($condiciones !== []) {
                $sql .= ' WHERE ' . implode(' AND ', $condiciones);
            }

            $sql .= ' ORDER BY m.fecha DESC';
            $stmt = $pdo->prepare($sql);
            $stmt->execute($parametros);
            $movimientos = $stmt->fetchAll();
        }

        // Enviamos las variables $desde y $hasta a la vista
        require __DIR__ . '/../views/auditoria/lista.php';
    }

    private function esFechaValida(string $fecha): bool
    {
        $fechaAnalizada = DateTimeImmutable::createFromFormat('!Y-m-d', $fecha);
        return $fechaAnalizada !== false && $fechaAnalizada->format('Y-m-d') === $fecha;
    }
}