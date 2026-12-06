<?php
// controllers/CajaController.php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Orden.php';
require_once __DIR__ . '/../models/Mesa.php';

class CajaController
{
    public function lista(): void
    {
        $pdo = getDatabaseConnection();
        $stmt = $pdo->query("SELECT id, numero_mesa, capacidad FROM mesas WHERE disponibilidad = 'reservada'");
        $mesasPendientes = $stmt->fetchAll();

        require __DIR__ . '/../views/caja_lista.php';
    }

    public function index(): void
    {
        $idMesa = (int) ($_GET['id_mesa'] ?? 0);

        if ($idMesa <= 0) {
            header('Location: index.php?action=mesas');
            exit;
        }

        $ordenModel = new Orden();
        $orden = $ordenModel->obtenerActivaPorMesa($idMesa);

        if ($orden === null) {
            $detalle = [];
            $subtotal = 0.0;
            $total = 0.0;
            $idOrden = 0;
        } else {
            $idOrden = (int) $orden['id'];
            $detalle = $ordenModel->obtenerDetalle($idOrden);
            $subtotal = 0.0;

            foreach ($detalle as $producto) {
                $subtotal += (float) ($producto['subtotal'] ?? 0.0);
            }

            $total = max($subtotal, (float) ($orden['total'] ?? 0.0));
        }

        $id_mesa = $idMesa;
        $id_orden = $idOrden;

        require __DIR__ . '/../views/caja.php';
    }

    public function procesarPago(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=mesas');
            exit;
        }

        $idOrden = (int) ($_POST['id_orden'] ?? 0);
        $idMesa = (int) ($_POST['id_mesa'] ?? 0);
        $metodoPagoTexto = strtolower(trim((string) ($_POST['metodo_pago'] ?? '')));
        $montoRecibido = (float) ($_POST['monto_recibido'] ?? 0);
        $total = (float) ($_POST['total'] ?? 0);
        $metodosPermitidos = ['efectivo', 'tarjeta', 'transferencia'];

        // Validaciones...
        if ($montoRecibido > 1000 || $montoRecibido < $total || $idOrden <= 0 || $idMesa <= 0 || !in_array($metodoPagoTexto, $metodosPermitidos, true)) {
            $_SESSION['flash_error'] = 'Datos de pago no válidos.';
            header('Location: index.php?action=caja&id_mesa=' . $idMesa);
            exit;
        }
        
        $pdo = getDatabaseConnection();

        try {
            $pdo->beginTransaction();

            // 1. Registrar el pago
            $sqlPago = 'INSERT INTO pagos (id_orden, metodo_pago, monto_recibido, cambio) VALUES (:id_orden, :metodo_pago, :monto_recibido, :cambio)';
            $stmtPago = $pdo->prepare($sqlPago);
            $stmtPago->execute([
                ':id_orden' => $idOrden,
                ':metodo_pago' => $metodoPagoTexto,
                ':monto_recibido' => $montoRecibido,
                ':cambio' => max($montoRecibido - $total, 0.0)
            ]);

            // 2. Actualizar orden a PAGADO
            $stmtEstado = $pdo->prepare("UPDATE ordenes SET estado = 'pagado' WHERE id = :id");
            $stmtEstado->execute([':id' => $idOrden]);

            // 3. Descontar inventario y generar el detalle formateado
            // Consulta para obtener id_producto, nombre del producto y cantidad
            $sqlVentas = "SELECT d.id_producto, p.nombre_producto, d.cantidad 
                          FROM detalle_ordenes d 
                          INNER JOIN productos p ON p.id = d.id_producto
                          WHERE d.id_orden = :id_orden";
            $stmtVentas = $pdo->prepare($sqlVentas);
            $stmtVentas->execute([':id_orden' => $idOrden]);
            $productosVendidos = $stmtVentas->fetchAll(PDO::FETCH_ASSOC);

            // Agrupamos los productos para armar el texto del motivo
            $resumenProductos = [];
            foreach ($productosVendidos as $prod) {
                $cant = (int)$prod['cantidad'];
                $nom = $prod['nombre_producto'];
                $resumenProductos[] = "{$cant} {$nom}";
            }
            $textoDetalle = implode(', ', $resumenProductos);
            $motivoBitacora = 'Venta (' . $textoDetalle . ') - Comanda #' . $idOrden;

            $idUsuario = (int)($_SESSION['usuario_id'] ?? 1);

            // Procesar el descuento de insumos
            foreach ($productosVendidos as $prod) {
                $sqlReceta = "SELECT id_insumo, cantidad_requerida FROM receta_detalle WHERE id_producto = :id_producto";
                $stmtReceta = $pdo->prepare($sqlReceta);
                $stmtReceta->execute([':id_producto' => $prod['id_producto']]);
                $insumosReceta = $stmtReceta->fetchAll(PDO::FETCH_ASSOC);

                foreach ($insumosReceta as $insumo) {
                    $cantidadARestar = $insumo['cantidad_requerida'] * $prod['cantidad'];
                    
                    $stmtUpdate = $pdo->prepare("UPDATE insumos SET stock_actual = GREATEST(stock_actual - :cantidad, 0) WHERE id = :id_insumo");
                    $stmtUpdate->execute([':cantidad' => $cantidadARestar, ':id_insumo' => $insumo['id_insumo']]);

                    $stmtStock = $pdo->prepare("SELECT stock_actual FROM insumos WHERE id = :id");
                    $stmtStock->execute([':id' => $insumo['id_insumo']]);
                    $nuevoStock = $stmtStock->fetchColumn();

                    $stmtBitacora = $pdo->prepare("INSERT INTO movimientos (id_usuario, id_insumo, tipo_movimiento, cantidad, stock_resultante, motivo, fecha) 
                                                   VALUES (:id_usuario, :id_insumo, 'salida', :cantidad, :stock_resultante, :motivo, NOW())");
                    $stmtBitacora->execute([
                        ':id_usuario' => $idUsuario,
                        ':id_insumo' => $insumo['id_insumo'],
                        ':cantidad' => $cantidadARestar,
                        ':stock_resultante' => $nuevoStock,
                        ':motivo' => $motivoBitacora
                    ]);
                }
            }

            // 4. Liberar mesa
            $stmtMesa = $pdo->prepare("UPDATE mesas SET disponibilidad = 'libre' WHERE id = :id");
            $stmtMesa->execute([':id' => $idMesa]);

            $pdo->commit();
            $_SESSION['flash_success'] = 'Pago procesado correctamente.';
            header('Location: index.php?action=caja_panel');
            exit;

        } catch (Throwable $e) {
            $pdo->rollBack();
            die("Error al procesar el pago: " . $e->getMessage());
        }
    }
    public function ticket(): void
    {
        $pdo = getDatabaseConnection();
        $idOrden = isset($_GET['id_orden']) ? (int) $_GET['id_orden'] : 0;

        if ($idOrden > 0) {
            // Buscar la orden específica
            $stmt = $pdo->prepare(
                "SELECT o.*, m.numero_mesa, p.metodo_pago, p.monto_recibido, p.cambio, p.pagado_en
                 FROM ordenes o
                 LEFT JOIN mesas m ON m.id = o.id_mesa
                 LEFT JOIN pagos p ON p.id_orden = o.id
                 WHERE o.id = :id_orden AND o.estado = 'pagado'
                 LIMIT 1"
            );
            $stmt->execute([':id_orden' => $idOrden]);
            $orden = $stmt->fetch(PDO::FETCH_ASSOC);
        } else {
            // Última orden pagada
            $stmt = $pdo->query(
                "SELECT o.*, m.numero_mesa, p.metodo_pago, p.monto_recibido, p.cambio, p.pagado_en
                 FROM ordenes o
                 LEFT JOIN mesas m ON m.id = o.id_mesa
                 LEFT JOIN pagos p ON p.id_orden = o.id
                 WHERE o.estado = 'pagado'
                 ORDER BY o.creado_en DESC
                 LIMIT 1"
            );
            $orden = $stmt->fetch(PDO::FETCH_ASSOC);
        }

        if (!$orden) {
            echo "<h1>No hay tickets recientes.</h1>";
            echo "<p><a href='index.php?action=caja_panel'>Volver a Caja</a></p>";
            return;
        }

        // Obtener el detalle
        $stmtDetalle = $pdo->prepare(
            "SELECT d.cantidad, d.precio_unitario, d.subtotal, d.notas, p.nombre_producto
             FROM detalle_ordenes d
             INNER JOIN productos p ON p.id = d.id_producto
             WHERE d.id_orden = :id_orden"
        );
        $stmtDetalle->execute([':id_orden' => $orden['id']]);
        $detalle = $stmtDetalle->fetchAll(PDO::FETCH_ASSOC);

        require __DIR__ . '/../views/ticket.php';
    }
        public function historial(): void
    {
        $pdo = getDatabaseConnection();
        
        // Obtener el rango de fechas (por defecto, hoy)
        $desde = $_GET['desde'] ?? date('Y-m-d');
        $hasta = $_GET['hasta'] ?? date('Y-m-d');

        // Consultar las órdenes pagadas en el rango
        $sql = "SELECT o.id, o.id_mesa, o.total, o.creado_en,
                       m.numero_mesa,
                       p.metodo_pago, p.monto_recibido, p.cambio, p.pagado_en
                FROM ordenes o
                LEFT JOIN mesas m ON m.id = o.id_mesa
                LEFT JOIN pagos p ON p.id_orden = o.id
                WHERE o.estado = 'pagado'
                  AND DATE(o.creado_en) BETWEEN :desde AND :hasta
                ORDER BY o.creado_en DESC";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([':desde' => $desde, ':hasta' => $hasta]);
        $ordenesPagadas = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Calcular totales generales
        $granTotal = 0;
        foreach ($ordenesPagadas as $o) {
            $granTotal += (float) $o['total'];
        }

        require __DIR__ . '/../views/caja_historial.php';
    }
}