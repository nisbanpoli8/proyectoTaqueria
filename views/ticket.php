<?php
// views/ticket.php
declare(strict_types=1);

$orden = $orden ?? null;
$detalle = $detalle ?? [];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ticket #<?= $orden['id'] ?? 'N/A' ?> | Tacos Roy</title>
    <style>
        body { font-family: 'Courier New', monospace; max-width: 400px; margin: 0 auto; padding: 20px; }
        .ticket { border: 1px dashed #000; padding: 20px; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h1 { margin: 0; font-size: 24px; }
        .header p { margin: 5px 0; font-size: 12px; }
        .info { margin-bottom: 15px; font-size: 12px; }
        .info p { margin: 3px 0; }
        table { width: 100%; border-collapse: collapse; font-size: 12px; }
        th, td { padding: 5px; text-align: left; }
        th { border-bottom: 1px solid #000; }
        td { border-bottom: 1px dotted #ccc; }
        .total { font-size: 16px; font-weight: bold; margin-top: 15px; border-top: 2px solid #000; padding-top: 10px; }
        .footer { text-align: center; margin-top: 20px; font-size: 10px; }
        
        /* Botones */
        .acciones {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 10px 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: bold;
            text-decoration: none;
            border: 2px solid #4A2E1D;
            cursor: pointer;
            transition: all 0.2s;
        }
        .btn-imprimir {
            background: #4A2E1D;
            color: #fff;
            flex: 1;
        }
        .btn-imprimir:hover {
            background: #2D1B0E;
        }
        .btn-regresar {
            background: #FBBF24;
            color: #4A2E1D;
            flex: 1;
        }
        .btn-regresar:hover {
            background: #F59E0B;
            transform: translateY(-1px);
        }
        
        @media print {
            .acciones { display: none; }
        }
    </style>
</head>
<body>

    <div class="ticket">
        <div class="header">
            <h1>TACOS ROY</h1>
            <p>¡Los mejores tacos del 1963!</p>
            <p>Ticket #<?= $orden['id'] ?? 'N/A' ?></p>
        </div>

        <div class="info">
            <p><strong>Mesa:</strong> <?= $orden['numero_mesa'] ?? 'N/A' ?></p>
            <p><strong>Fecha:</strong> <?= $orden['pagado_en'] ?? date('Y-m-d H:i:s') ?></p>
            <p><strong>Método de pago:</strong> <?= ucfirst($orden['metodo_pago'] ?? 'efectivo') ?></p>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Cant.</th>
                    <th>Producto</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($detalle as $item): ?>
                    <tr>
                        <td><?= (int) $item['cantidad'] ?>x</td>
                        <td>
                            <?= htmlspecialchars($item['nombre_producto']) ?>
                            <?php if (!empty($item['notas'])): ?>
                                <br><small><em>(<?= htmlspecialchars($item['notas']) ?>)</em></small>
                            <?php endif; ?>
                        </td>
                        <td>$<?= number_format((float) $item['subtotal'], 2) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="total">
            TOTAL: $<?= number_format((float) ($orden['total'] ?? 0), 2) ?>
        </div>

        <div class="info" style="margin-top: 10px;">
            <p><strong>Recibido:</strong> $<?= number_format((float) ($orden['monto_recibido'] ?? 0), 2) ?></p>
            <p><strong>Cambio:</strong> $<?= number_format((float) ($orden['cambio'] ?? 0), 2) ?></p>
        </div>

        <div class="footer">
            <p>¡Gracias por su compra!</p>
            <p>Vuelva pronto</p>
        </div>
    </div>

    <!-- Botones de acción -->
    <div class="acciones">
        <a href="<?= BASE_URL ?>/index.php?action=caja_historial" class="btn btn-regresar">
            ← Regresar al Historial
        </a>
        <button class="btn btn-imprimir" onclick="window.print()">
            🖨️ Imprimir
        </button>
    </div>

</body>
</html>