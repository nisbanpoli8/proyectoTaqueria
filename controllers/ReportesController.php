<?php
// controllers/ReportesController.php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../vendor/autoload.php';

class ReportesController
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = getDatabaseConnection();
    }

    // 1. Vista principal del reporte (lista de tickets)
    public function ventas(): void
    {
        $desde = $_GET['desde'] ?? date('Y-m-d');
        $hasta = $_GET['hasta'] ?? date('Y-m-d');

        $sql = "SELECT o.id, o.id_mesa, o.total, o.creado_en,
                       m.numero_mesa,
                       p.metodo_pago,
                       (SELECT GROUP_CONCAT(DISTINCT notas SEPARATOR ', ') 
                        FROM detalle_ordenes 
                        WHERE id_orden = o.id AND notas != '') AS notas
                FROM ordenes o
                LEFT JOIN mesas m ON m.id = o.id_mesa
                LEFT JOIN pagos p ON p.id_orden = o.id
                WHERE o.estado = 'pagado'
                  AND DATE(o.creado_en) BETWEEN :desde AND :hasta
                ORDER BY o.creado_en DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':desde' => $desde, ':hasta' => $hasta]);
        $ordenes = $stmt->fetchAll(PDO::FETCH_ASSOC);

        require __DIR__ . '/../views/reportes/ventas.php';
    }

    // 2. Corte de Caja (resumen de ingresos)
    public function corte(): void
    {
        $desde = $_GET['desde'] ?? date('Y-m-d');
        $hasta = $_GET['hasta'] ?? date('Y-m-d');

        $sql = "SELECT 
                    p.metodo_pago,
                    COUNT(DISTINCT p.id_orden) AS num_tickets,
                    SUM(p.monto_recibido) AS total_recibido,
                    SUM(p.cambio) AS total_cambio,
                    SUM(p.monto_recibido - p.cambio) AS total_neto
                FROM pagos p
                INNER JOIN ordenes o ON o.id = p.id_orden
                WHERE DATE(p.pagado_en) BETWEEN :desde AND :hasta
                GROUP BY p.metodo_pago";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':desde' => $desde, ':hasta' => $hasta]);
        $desglose = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Calcular totales generales
        $granTotalTickets = 0;
        $granTotalIngresos = 0;
        $granTotalCambio = 0;

        foreach ($desglose as $d) {
            $granTotalTickets += (int)$d['num_tickets'];
            $granTotalIngresos += (float)$d['total_recibido'];
            $granTotalCambio += (float)$d['total_cambio'];
        }

        require __DIR__ . '/../views/reportes/corte.php';
    }

    // 3. Exportar a PDF (toda la tabla del rango)
    public function exportarPdf(): void
    {
        $desde = $_GET['desde'] ?? date('Y-m-d');
        $hasta = $_GET['hasta'] ?? date('Y-m-d');

        $sql = "SELECT o.id, m.numero_mesa, p.metodo_pago, o.total, o.creado_en
                FROM ordenes o
                LEFT JOIN mesas m ON m.id = o.id_mesa
                LEFT JOIN pagos p ON p.id_orden = o.id
                WHERE o.estado = 'pagado' 
                  AND DATE(o.creado_en) BETWEEN :desde AND :hasta
                ORDER BY o.creado_en DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':desde' => $desde, ':hasta' => $hasta]);
        $ordenes = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $granTotal = 0;
        foreach ($ordenes as $o) {
            $granTotal += (float)$o['total'];
        }

        $html = '<h1 style="text-align:center;">Reporte de Ventas - Tacos Roy</h1>';
        $html .= '<p style="text-align:center;"><strong>Periodo:</strong> ' . $desde . ' al ' . $hasta . '</p>';
        $html .= '<table border="1" style="width:100%; border-collapse: collapse; font-size: 12px;">
                    <thead style="background-color: #f2f2f2;">
                        <tr>
                            <th>Orden</th>
                            <th>Mesa</th>
                            <th>Método</th>
                            <th>Total</th>
                            <th>Fecha</th>
                        </tr>
                    </thead>
                    <tbody>';
        
        foreach ($ordenes as $orden) {
            $html .= '<tr>';
            $html .= '<td>#' . $orden['id'] . '</td>';
            $html .= '<td>' . ($orden['numero_mesa'] ?? 'N/A') . '</td>';
            $html .= '<td>' . ucfirst($orden['metodo_pago'] ?? 'N/A') . '</td>';
            $html .= '<td>$' . number_format((float)$orden['total'], 2) . '</td>';
            $html .= '<td>' . $orden['creado_en'] . '</td>';
            $html .= '</tr>';
        }
        
        $html .= '</tbody>
                <tfoot>
                    <tr style="background-color: #f2f2f2; font-weight: bold;">
                        <td colspan="3" style="text-align:right;">TOTAL GENERAL:</td>
                        <td>$' . number_format($granTotal, 2) . '</td>
                        <td></td>
                    </tr>
                </tfoot>
                </table>';

        $dompdf = new \Dompdf\Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();
        $dompdf->stream("reporte_ventas_" . $desde . "_al_" . $hasta . ".pdf", ["Attachment" => true]);
        exit;
    }

    // 4. Exportar a Excel (toda la tabla del rango)
    public function exportarExcel(): void
    {
        $desde = $_GET['desde'] ?? date('Y-m-d');
        $hasta = $_GET['hasta'] ?? date('Y-m-d');

        $sql = "SELECT o.id, m.numero_mesa, p.metodo_pago, o.total, o.creado_en
                FROM ordenes o
                LEFT JOIN mesas m ON m.id = o.id_mesa
                LEFT JOIN pagos p ON p.id_orden = o.id
                WHERE o.estado = 'pagado' 
                  AND DATE(o.creado_en) BETWEEN :desde AND :hasta
                ORDER BY o.creado_en DESC";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':desde' => $desde, ':hasta' => $hasta]);
        $ordenes = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $granTotal = 0;
        foreach ($ordenes as $o) {
            $granTotal += (float)$o['total'];
        }

        $nombreArchivo = "Reporte_Ventas_" . $desde . "_al_" . $hasta . ".xls";
        header('Content-Type: application/vnd.ms-excel; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $nombreArchivo . '"');
        header('Pragma: no-cache');
        header('Expires: 0');

        echo '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">';
        echo '<head><meta http-equiv="Content-type" content="text/html; charset=utf-8" /></head>';
        echo '<body>';
        
        echo '<table border="1">';
        echo '<tr><th colspan="5" style="background-color: #E879F9; text-align: center;">REPORTE DE VENTAS</th></tr>';
        echo '<tr><td colspan="5" style="text-align: center;"><strong>Periodo:</strong> ' . htmlspecialchars($desde) . ' al ' . htmlspecialchars($hasta) . '</td></tr>';
        echo '<tr style="background-color: #f2f2f2;"><th>Orden</th><th>Mesa</th><th>Método</th><th>Total</th><th>Fecha</th></tr>';

        if (empty($ordenes)) {
            echo '<tr><td colspan="5" style="text-align: center;">No hay ventas registradas.</td></tr>';
        } else {
            foreach ($ordenes as $o) {
                echo '<tr>';
                echo '<td>#' . htmlspecialchars((string)$o['id']) . '</td>';
                echo '<td>' . htmlspecialchars($o['numero_mesa'] ?? 'N/A') . '</td>';
                echo '<td>' . htmlspecialchars(ucfirst($o['metodo_pago'] ?? 'N/A')) . '</td>';
                echo '<td style="text-align: right;">$' . number_format((float)$o['total'], 2) . '</td>';
                echo '<td>' . htmlspecialchars($o['creado_en']) . '</td>';
                echo '</tr>';
            }
        }
        
        echo '<tr style="background-color: #f2f2f2; font-weight: bold;"><td colspan="3" style="text-align: right;">TOTAL GENERAL:</td><td style="text-align: right;">$' . number_format($granTotal, 2) . '</td><td></td></tr>';
        echo '</table></body></html>';
        exit;
    }
    public function guardarCorte(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $fondoInicial = (float)($_POST['fondo_inicial'] ?? 0);
            $desde = $_POST['desde'] ?? date('Y-m-d');
            $hasta = $_POST['hasta'] ?? date('Y-m-d');
            $idUsuario = (int)($_SESSION['usuario_id'] ?? 1);

            $sql = "SELECT metodo_pago, SUM(monto_recibido) as total 
                    FROM pagos 
                    WHERE DATE(pagado_en) BETWEEN :desde AND :hasta
                    GROUP BY metodo_pago";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':desde' => $desde, ':hasta' => $hasta]);
            $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $totalTarjeta = 0;
            $totalTransferencia = 0;
            $totalEfectivoVentas = 0;

            foreach ($resultados as $r) {
                $mp = strtolower($r['metodo_pago']);
                if ($mp === 'efectivo') $totalEfectivoVentas = (float)$r['total'];
                if ($mp === 'tarjeta') $totalTarjeta = (float)$r['total'];
                if ($mp === 'transferencia') $totalTransferencia = (float)$r['total'];
            }

            $totalEfectivoEnCaja = $fondoInicial + $totalEfectivoVentas;
            $totalGeneral = $totalEfectivoEnCaja + $totalTarjeta + $totalTransferencia;

            $sqlInsert = "INSERT INTO cortes_caja (fecha, fondo_inicial, total_efectivo, total_tarjeta, total_transferencia, total_general, id_usuario) 
                          VALUES (:fecha, :fondo, :efectivo, :tarjeta, :transferencia, :general, :usuario)";
            $stmtInsert = $this->pdo->prepare($sqlInsert);
            $stmtInsert->execute([
                ':fecha' => date('Y-m-d'),
                ':fondo' => $fondoInicial,
                ':efectivo' => $totalEfectivoEnCaja,
                ':tarjeta' => $totalTarjeta,
                ':transferencia' => $totalTransferencia,
                ':general' => $totalGeneral,
                ':usuario' => $idUsuario
            ]);

            $_SESSION['flash_success'] = 'Corte de caja guardado correctamente.';
            header('Location: index.php?action=reportes&desde=' . $desde . '&hasta=' . $hasta);
            exit;
        }
    }
}