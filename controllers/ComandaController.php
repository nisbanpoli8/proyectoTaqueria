<?php

declare(strict_types=1);

require_once __DIR__ . '/../models/Producto.php';
require_once __DIR__ . '/../models/Orden.php';

class ComandaController
{
    public function index(): void
    {
        $idMesa = isset($_GET['id']) ? (int) $_GET['id'] : 0;

        if ($idMesa <= 0) {
            header('Location: index.php?action=mesas');
            exit;
        }

        $productos = (new Producto())->listar();
        $pdo = getDatabaseConnection();

        // Calcula stock disponible de cada producto
        foreach ($productos as &$prod) {
            $stmtStock = $pdo->prepare(
                "SELECT MIN(i.stock_actual / NULLIF(rd.cantidad_requerida, 0)) AS stock_disponible
                 FROM receta_detalle rd
                 INNER JOIN insumos i ON i.id = rd.id_insumo
                 WHERE rd.id_producto = :id_producto"
            );
            $stmtStock->execute([':id_producto' => $prod['id']]);
            $stock = $stmtStock->fetchColumn();

            $prod['stock_disponible'] = ($stock !== null) ? floor((float)$stock) : null;
            $prod['agotado'] = ($prod['stock_disponible'] !== null && $prod['stock_disponible'] < 1);
        }
        unset($prod);

        // Cargar la comanda de la sesión
        $comanda = $_SESSION['comanda'][$idMesa] ?? ['items' => [], 'notas' => ''];
        $items = [];
        $total = 0.0;

        foreach ($comanda['items'] as $idProducto => $item) {
            $producto = null;

            foreach ($productos as $productoActual) {
                if ((int) $productoActual['id'] === (int) $idProducto) {
                    $producto = $productoActual;
                    break;
                }
            }

            if ($producto === null) {
                continue;
            }

            $cantidad = max(1, (int) ($item['cantidad'] ?? 1));
            $precio = (float) ($producto['precio'] ?? 0);
            $subtotal = $cantidad * $precio;
            $total += $subtotal;

            $items[] = [
                'id' => (int) $idProducto,
                'nombre' => (string) $producto['nombre_producto'],
                'cantidad' => $cantidad,
                'precio' => $precio,
                'subtotal' => $subtotal,
            ];
        }

        require_once __DIR__ . '/../views/comanda.php';
    }

    public function agregarProducto(): void
    {
        $idMesa = isset($_POST['id_mesa']) ? (int) $_POST['id_mesa'] : 0;
        $idProducto = isset($_POST['id_producto']) ? (int) $_POST['id_producto'] : 0;
        $cantidad = isset($_POST['cantidad']) ? (int) $_POST['cantidad'] : 1;

        if ($idMesa <= 0 || $idProducto <= 0 || $cantidad <= 0) {
            $this->redirigirComanda($idMesa);
        }

        //Valida stock disponible antes de agregar el producto
        $pdo = getDatabaseConnection();
        $stmtReceta = $pdo->prepare(
            "SELECT rd.id_insumo, rd.cantidad_requerida, i.nombre_insumo, i.stock_actual 
             FROM receta_detalle rd
             INNER JOIN insumos i ON i.id = rd.id_insumo
             WHERE rd.id_producto = :id_producto"
        );
        $stmtReceta->execute([':id_producto' => $idProducto]);
        $receta = $stmtReceta->fetchAll(PDO::FETCH_ASSOC);

        $insumosFaltantes = [];
        foreach ($receta as $insumo) {
            $necesario = (float)$insumo['cantidad_requerida'] * $cantidad;
            if ((float)$insumo['stock_actual'] < $necesario) {
                $insumosFaltantes[] = $insumo['nombre_insumo'] . 
                    " (necesitas " . number_format($necesario, 2) . 
                    ", hay " . number_format((float)$insumo['stock_actual'], 2) . ")";
            }
        }

        if (!empty($insumosFaltantes)) {
            $_SESSION['flash_error'] = "No hay stock suficiente: " . implode(" | ", $insumosFaltantes);
            $this->redirigirComanda($idMesa);
            exit;
        }

        // Busca el producto para obtener su precio
        $productos = (new Producto())->listar();
        $productoEncontrado = null;
        foreach ($productos as $item) {
            if ((int) $item['id'] === $idProducto) {
                $productoEncontrado = $item;
                break;
            }
        }

        if ($productoEncontrado === null) {
            $this->redirigirComanda($idMesa);
        }

        if (!isset($_SESSION['comanda'])) {
            $_SESSION['comanda'] = [];
        }
        if (!isset($_SESSION['comanda'][$idMesa])) {
            $_SESSION['comanda'][$idMesa] = ['items' => [], 'notas' => ''];
        }

        $key = (string) $idProducto;
        $actual = $_SESSION['comanda'][$idMesa]['items'][$key] ?? ['cantidad' => 0, 'precio' => (float) $productoEncontrado['precio']];
        $actual['cantidad'] = (int) $actual['cantidad'] + $cantidad;
        $actual['precio'] = (float) $productoEncontrado['precio'];
        $_SESSION['comanda'][$idMesa]['items'][$key] = $actual;

        if (isset($_POST['notas'])) {
            $_SESSION['comanda'][$idMesa]['notas'] = trim((string) $_POST['notas']);
        }

        $this->redirigirComanda($idMesa);
    }

    public function eliminarProducto(): void
    {
        $idMesa = isset($_POST['id_mesa']) ? (int) $_POST['id_mesa'] : 0;
        $idProducto = isset($_POST['id_producto']) ? (int) $_POST['id_producto'] : 0;
        $cantidad = isset($_POST['cantidad']) ? (int) $_POST['cantidad'] : 1;

        if ($idMesa <= 0 || $idProducto <= 0) {
            $this->redirigirComanda($idMesa);
        }

        if (!isset($_SESSION['comanda'][$idMesa]['items'])) {
            $this->redirigirComanda($idMesa);
        }

        $key = (string) $idProducto;
        $itemActual = $_SESSION['comanda'][$idMesa]['items'][$key] ?? null;

        if ($itemActual === null) {
            $this->redirigirComanda($idMesa);
        }

        $nuevaCantidad = max(0, (int) $itemActual['cantidad'] - ($cantidad > 0 ? $cantidad : 1));

        if ($nuevaCantidad <= 0) {
            unset($_SESSION['comanda'][$idMesa]['items'][$key]);
        } else {
            $_SESSION['comanda'][$idMesa]['items'][$key]['cantidad'] = $nuevaCantidad;
        }

        $this->redirigirComanda($idMesa);
    }

    public function cancelar(): void
    {
        $idMesa = (int)($_POST['id_mesa'] ?? $_GET['id'] ?? 0);

        if ($idMesa > 0) {
            // 1. Limpiar la sesión de la comanda
            unset($_SESSION['comanda'][$idMesa]);

            // 2. Actualizar el estado de la mesa a Libre en la BD (sin comensales)
            $pdo = getDatabaseConnection();
            $stmt = $pdo->prepare("UPDATE mesas SET disponibilidad = 'libre' WHERE id = :id");
            $stmt->execute([':id' => $idMesa]);
            
            $_SESSION['flash_success'] = 'Pedido cancelado y mesa liberada.';
        }

        header('Location: index.php?action=mesas');
        exit;
    }


    public function enviarACocina(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=mesas');
            exit;
        }

        $idMesa = (int)($_POST['id_mesa'] ?? 0);
        $notas = trim($_POST['notas'] ?? '');

        if ($idMesa <= 0) {
            header('Location: index.php?action=mesas');
            exit;
        }

        // VALIDACIÓN: Verificar si hay productos en la sesión de la comanda
        $items = $_SESSION['comanda'][$idMesa] ?? [];
        
        if (empty($items)) {
            $_SESSION['flash_error'] = 'No hay productos seleccionados en la comanda. Agrega al menos un producto antes de enviar.';
            header('Location: index.php?action=comanda&id=' . $idMesa);
            exit;
        }

        $productos = (new Producto())->listar();
        $orden = new Orden();
        $idOrden = $orden->crear($idMesa, (int) ($_SESSION['usuario_id'] ?? 0), 'comedor', 'pendiente');
        $observaciones = trim((string) ($_POST['notas'] ?? $_SESSION['comanda'][$idMesa]['notas'] ?? ''));

        foreach ($_SESSION['comanda'][$idMesa]['items'] as $idProducto => $item) {
            $precio = 0.0;

            foreach ($productos as $producto) {
                if ((int) $producto['id'] === (int) $idProducto) {
                    $precio = (float) $producto['precio'];
                    break;
                }
            }

            if ($precio <= 0 || (int) $item['cantidad'] <= 0) {
                continue;
            }

            $orden->agregarDetalle(
                $idOrden,
                (int) $idProducto,
                (int) $item['cantidad'],
                $precio,
                $observaciones
            );
        }

        $orden->calcularTotal($idOrden);
        unset($_SESSION['comanda'][$idMesa]);
        $_SESSION['mesas_estado'][$idMesa] = 'ocupada';
        $_SESSION['flash_success'] = 'Comanda enviada a la cocina.';

        header('Location: index.php?action=mesas');
        exit;
    }

    private function redirigirComanda(int $idMesa): void
    {
        if ($idMesa > 0) {
            header('Location: index.php?action=comanda&id=' . $idMesa);
        } else {
            header('Location: index.php?action=mesas');
        }

        exit;
    }
}