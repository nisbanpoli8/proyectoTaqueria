<?php

declare(strict_types=1);

require_once __DIR__ . '/../models/Mesa.php';
require_once __DIR__ . '/../models/Orden.php';

class CocinaController
{
    public function index(): void
    {
        $pdo = getDatabaseConnection();
        
        // Obtener comandas pendientes
        $stmt = $pdo->query(
            "SELECT o.id, o.id_mesa, m.numero_mesa, o.creado_en, o.estado,
                    u.nombre AS mesero_nombre, u.apellido AS mesero_apellido
             FROM ordenes o
             INNER JOIN mesas m ON m.id = o.id_mesa
             INNER JOIN usuarios u ON u.id = o.id_usuario
             WHERE o.estado IN ('pendiente', 'en_preparacion')
             ORDER BY o.creado_en ASC"
        );
        $ordenes = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Para cada orden, cargar detalle y verificar stock (Solo visual, no descuenta)
        foreach ($ordenes as &$orden) {
            $stmtDetalle = $pdo->prepare(
                "SELECT d.id_producto, d.cantidad, p.nombre_producto
                 FROM detalle_ordenes d
                 INNER JOIN productos p ON p.id = d.id_producto
                 WHERE d.id_orden = :id_orden"
            );
            $stmtDetalle->execute([':id_orden' => $orden['id']]);
            $orden['detalle'] = $stmtDetalle->fetchAll(PDO::FETCH_ASSOC);

            $orden['tiene_stock'] = true;
            $orden['insumos_faltantes'] = [];

            foreach ($orden['detalle'] as $det) {
                $stmtReceta = $pdo->prepare(
                    "SELECT rd.id_insumo, rd.cantidad_requerida, i.nombre_insumo, i.stock_actual
                     FROM receta_detalle rd
                     INNER JOIN insumos i ON i.id = rd.id_insumo
                     WHERE rd.id_producto = :id_producto"
                );
                $stmtReceta->execute([':id_producto' => $det['id_producto']]);
                $receta = $stmtReceta->fetchAll(PDO::FETCH_ASSOC);

                foreach ($receta as $ins) {
                    $necesario = (float)$ins['cantidad_requerida'] * $det['cantidad'];
                    if ((float)$ins['stock_actual'] < $necesario) {
                        $orden['tiene_stock'] = false;
                        $orden['insumos_faltantes'][] = $ins['nombre_insumo'];
                    }
                }
            }
        }
        unset($orden);

        // Cargar mesas
        $mesas = (new Mesa())->obtenerTodas();

        require __DIR__ . '/../views/cocina.php';
    }

    public function actualizarEstado(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $idOrden = (int)($_POST['id_orden'] ?? 0);
            $nuevoEstado = trim($_POST['estado'] ?? '');
            $pdo = getDatabaseConnection();

            $estadosPermitidos = ['en_preparacion', 'listo', 'servido'];
            if (!in_array($nuevoEstado, $estadosPermitidos, true)) {
                $_SESSION['flash_error'] = 'Estado no válido.';
                header('Location: index.php?action=cocina');
                exit;
            }

            try {
                // Solo actualizamos el estado. NO tocamos el inventario aquí.
                $stmt = $pdo->prepare("UPDATE ordenes SET estado = :estado WHERE id = :id");
                $stmt->execute([':estado' => $nuevoEstado, ':id' => $idOrden]);

                $_SESSION['flash_success'] = 'Estado de la comanda actualizado. El inventario se descontará al cobrar en Caja.';
            } catch (Throwable $e) {
                $_SESSION['flash_error'] = 'Error al actualizar estado: ' . $e->getMessage();
            }

            header('Location: index.php?action=cocina');
            exit;
        }
    }

    public function listos(): void
    {
        $ordenModel = new Orden();
        $ordenes = $this->agregarDetalles($ordenModel->listarListos(), $ordenModel);
        $success = (string) ($_SESSION['flash_success'] ?? '');
        $error = (string) ($_SESSION['flash_error'] ?? '');
        unset($_SESSION['flash_success'], $_SESSION['flash_error']);

        require __DIR__ . '/../views/cocina_listos.php';
    }

    private function agregarDetalles(array $ordenes, Orden $ordenModel): array
    {
        foreach ($ordenes as &$orden) {
            $orden['detalle'] = $ordenModel->obtenerDetalle((int) $orden['id']);
        }
        unset($orden);

        return $ordenes;
    }
}