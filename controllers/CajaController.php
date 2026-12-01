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

        // Validaciones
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

            // 3. Descontar inventario (USANDO EL NOMBRE CORRECTO DE LA TABLA: detalle_ordenes)
            $sqlVentas = "SELECT d.id_producto, d.cantidad FROM detalle_ordenes d WHERE d.id_orden = :id_orden";
            $stmtVentas = $pdo->prepare($sqlVentas);
            $stmtVentas->execute([':id_orden' => $idOrden]);
            $productosVendidos = $stmtVentas->fetchAll(PDO::FETCH_ASSOC);

            $idUsuario = (int)($_SESSION['usuario_id'] ?? 1);

            foreach ($productosVendidos as $prod) {
                $sqlReceta = "SELECT id_insumo, cantidad_requerida FROM receta_detalle WHERE id_producto = :id_producto";
                $stmtReceta = $pdo->prepare($sqlReceta);
                $stmtReceta->execute([':id_producto' => $prod['id_producto']]);
                $insumosReceta = $stmtReceta->fetchAll(PDO::FETCH_ASSOC);

                foreach ($insumosReceta as $insumo) {
                    $cantidadARestar = $insumo['cantidad_requerida'] * $prod['cantidad'];
                    
                    // Actualizar stock
                    $stmtUpdate = $pdo->prepare("UPDATE insumos SET stock_actual = stock_actual - :cantidad WHERE id = :id_insumo");
                    $stmtUpdate->execute([':cantidad' => $cantidadARestar, ':id_insumo' => $insumo['id_insumo']]);

                    // Obtener nuevo stock
                    $stmtStock = $pdo->prepare("SELECT stock_actual FROM insumos WHERE id = :id");
                    $stmtStock->execute([':id' => $insumo['id_insumo']]);
                    $nuevoStock = $stmtStock->fetchColumn();

                    // Bitácora
                    $stmtBitacora = $pdo->prepare("INSERT INTO movimientos (id_usuario, id_insumo, tipo_movimiento, cantidad, stock_resultante, motivo, fecha) 
                                                   VALUES (:id_usuario, :id_insumo, 'salida', :cantidad, :stock_resultante, 'Venta', NOW())");
                    $stmtBitacora->execute([
                        ':id_usuario' => $idUsuario,
                        ':id_insumo' => $insumo['id_insumo'],
                        ':cantidad' => $cantidadARestar,
                        ':stock_resultante' => $nuevoStock
                    ]);
                }
            }

            // 4. Liberar mesa
            $stmtMesa = $pdo->prepare("UPDATE mesas SET disponibilidad = 'libre' WHERE id = :id");
            $stmtMesa->execute([':id' => $idMesa]);

            // Dentro de procesarPago(), después de liberar la mesa:
            $stmtProductos = $pdo->prepare(
                "SELECT d.id_producto, d.cantidad 
                FROM detalle_ordenes d 
                WHERE d.id_orden = :id_orden"
            );
            $stmtProductos->execute([':id_orden' => $idOrden]);
            $productosVendidos = $stmtProductos->fetchAll();

            $stmtReceta = $pdo->prepare(
                "SELECT id_insumo, cantidad_requerida 
                FROM receta_detalle 
                WHERE id_producto = :id_producto"
            );

            $stmtMovimiento = $pdo->prepare(
                "INSERT INTO movimientos (id_usuario, id_insumo, tipo_movimiento, cantidad, stock_resultante, motivo, fecha) 
                VALUES (:id_usuario, :id_insumo, 'Salida', :cantidad, 0, :motivo, NOW())"
            );

            foreach ($productosVendidos as $prod) {
                $stmtReceta->execute([':id_producto' => $prod['id_producto']]);
                $insumos = $stmtReceta->fetchAll();
                
                foreach ($insumos as $ins) {
                    $cantidadConsumida = $ins['cantidad_requerida'] * $prod['cantidad'];
                    
                    $stmtMovimiento->execute([
                        ':id_usuario' => $_SESSION['usuario_id'],
                        ':id_insumo' => $ins['id_insumo'],
                        ':cantidad' => $cantidadConsumida,
                        ':motivo' => 'Venta - Comanda #' . $idOrden, // ✅ Motivo con el # de comanda
                    ]);
                }
            }

            // Confirmar la transacción
            $pdo->commit();
            $_SESSION['flash_success'] = 'Pago procesado correctamente.';
            header('Location: index.php?action=caja_panel');
            exit;

        } catch (Throwable $e) {
            $pdo->rollBack();
            echo "<div style='background: #ffcccc; padding: 20px; border: 2px solid red; font-family: sans-serif;'>";
            echo "<h2>⚠️ Error al procesar el pago:</h2>";
            echo "<p>" . $e->getMessage() . "</p>";
            echo "<p><strong>Línea:</strong> " . $e->getLine() . "</p>";
            echo "</div>";
            exit;
        }
    }
}