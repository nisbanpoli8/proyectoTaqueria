<?php
// controllers/ProductoController.php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

class ProductoController
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = getDatabaseConnection();
    }

    public function index(): void
    {
        $categoria_id = isset($_GET['categoria']) ? (int)$_GET['categoria'] : 0;
        $sql = "SELECT p.*, c.nombre_categoria FROM productos p LEFT JOIN categorias c ON p.id_categoria = c.id";
        
        if ($categoria_id > 0) {
            $sql .= " WHERE p.id_categoria = :id_categoria";
        }
        $sql .= " ORDER BY p.id DESC";
        
        $stmt = $this->pdo->prepare($sql);
        if ($categoria_id > 0) {
            $stmt->execute([':id_categoria' => $categoria_id]);
        } else {
            $stmt->execute();
        }
        $productos = $stmt->fetchAll();

        $stmtCat = $this->pdo->query("SELECT * FROM categorias");
        $categorias = $stmtCat->fetchAll();

        require __DIR__ . '/../views/productos/lista.php';
    }

    public function nuevo(): void
    {
        $stmtCat = $this->pdo->query("SELECT * FROM categorias");
        $categorias = $stmtCat->fetchAll();
        
        $stmtInsumos = $this->pdo->query("SELECT id, nombre_insumo, unidad_medida FROM insumos ORDER BY nombre_insumo ASC");
        $todosInsumos = $stmtInsumos->fetchAll(PDO::FETCH_ASSOC);

        require __DIR__ . '/../views/productos/nuevo.php';
    }

    public function guardar(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre = trim($_POST['nombre'] ?? '');
            $idCategoria = (int)($_POST['idCategoria'] ?? 0);
            $precio = (float)($_POST['precio'] ?? 0);
            $descripcion = $_POST['descripcion'] ?? '';
            $disponible = isset($_POST['disponible']) ? 1 : 0;

            if (empty($nombre) || $idCategoria <= 0 || $precio <= 0) {
                $_SESSION['flash_error'] = 'Todos los campos obligatorios deben estar llenos.';
                header('Location: index.php?action=productos_nuevo');
                exit;
            }

            $stmtCheck = $this->pdo->prepare("SELECT id FROM productos WHERE LOWER(nombre_producto) = LOWER(:nombre)");
            $stmtCheck->execute([':nombre' => $nombre]);
            if ($stmtCheck->fetch()) {
                $_SESSION['flash_error'] = 'Ya existe un producto con ese nombre.';
                header('Location: index.php?action=productos_nuevo');
                exit;
            }

            try {
                $this->pdo->beginTransaction();
                $sql = "INSERT INTO productos (nombre_producto, id_categoria, precio, descripcion, disponible) VALUES (:nombre, :idCategoria, :precio, :descripcion, :disponible)";
                $stmt = $this->pdo->prepare($sql);
                $stmt->execute([
                    ':nombre' => $nombre, ':idCategoria' => $idCategoria, ':precio' => $precio, ':descripcion' => $descripcion, ':disponible' => $disponible
                ]);

                $idProducto = (int)$this->pdo->lastInsertId();

                if (isset($_POST['insumos']) && is_array($_POST['insumos'])) {
                    $sqlReceta = "INSERT INTO receta_detalle (id_producto, id_insumo, cantidad_requerida) VALUES (:id_producto, :id_insumo, :cantidad)";
                    $stmtReceta = $this->pdo->prepare($sqlReceta);
                    foreach ($_POST['insumos'] as $idInsumo => $cantidad) {
                        if ((float)$cantidad > 0) {
                            $stmtReceta->execute([':id_producto' => $idProducto, ':id_insumo' => (int)$idInsumo, ':cantidad' => (float)$cantidad]);
                        }
                    }
                }
                $this->pdo->commit();
                $_SESSION['flash_success'] = 'Producto registrado correctamente.';
                header('Location: index.php?action=productos');
                exit;
            } catch (Throwable $e) {
                $this->pdo->rollBack();
                die("<h1>Error de SQL al Guardar:</h1><p>" . $e->getMessage() . "</p>");
            }
        }
    }

    public function editar($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM productos WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $producto = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$producto) {
            header('Location: index.php?action=productos');
            exit;
        }

        $stmtCat = $this->pdo->query("SELECT * FROM categorias");
        $categorias = $stmtCat->fetchAll(PDO::FETCH_ASSOC);

        $stmtInsumos = $this->pdo->query("SELECT id, nombre_insumo, unidad_medida FROM insumos ORDER BY nombre_insumo ASC");
        $todosInsumos = $stmtInsumos->fetchAll(PDO::FETCH_ASSOC);

        // Verificamos si la tabla existe antes de consultar
        $recetaActual = [];
        try {
            $stmtReceta = $this->pdo->prepare("SELECT id_insumo, cantidad_requerida FROM receta_detalle WHERE id_producto = :id");
            $stmtReceta->execute([':id' => $id]);
            $recetaActual = $stmtReceta->fetchAll(PDO::FETCH_KEY_PAIR); 
        } catch (Throwable $e) {
            // Si la tabla no existe, simplemente no cargamos la receta
            $recetaActual = [];
        }

        require_once __DIR__ . '/../views/productos/editar.php';
    }

    public function actualizar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int)($_POST['id'] ?? 0); 
            
            if ($id <= 0) {
                die("Error: El ID no se recibió. Revisa tu formulario.");
            }

            $nombre = trim($_POST['nombre'] ?? '');
            $idCategoria = (int)($_POST['idCategoria'] ?? 0);
            $precio = (float)($_POST['precio'] ?? 0);
            $descripcion = $_POST['descripcion'] ?? '';
            $disponible = isset($_POST['disponible']) ? 1 : 0;

            // ✅ VALIDACIÓN: Evitar precios negativos o en cero
            if ($precio <= 0) {
                $_SESSION['flash_error'] = 'El precio del producto debe ser mayor a cero.';
                header('Location: index.php?action=productos_editar&id=' . $id);
                exit;
            }

            // ✅ VALIDACIÓN: Evitar campos vacíos
            if (empty($nombre) || $idCategoria <= 0) {
                $_SESSION['flash_error'] = 'El nombre y la categoría son obligatorios.';
                header('Location: index.php?action=productos_editar&id=' . $id);
                exit;
            }

            try {
                $this->pdo->beginTransaction();

                $sql = "UPDATE productos SET nombre_producto = :nombre, id_categoria = :idCategoria, precio = :precio, descripcion = :descripcion, disponible = :disponible WHERE id = :id";
                $stmt = $this->pdo->prepare($sql);
                $stmt->execute([
                    ':nombre' => $nombre, ':idCategoria' => $idCategoria, ':precio' => $precio, ':descripcion' => $descripcion, ':disponible' => $disponible, ':id' => $id
                ]);

                // Borrar y volver a insertar receta
                $this->pdo->prepare("DELETE FROM receta_detalle WHERE id_producto = :id")->execute([':id' => $id]);

                if (isset($_POST['insumos']) && is_array($_POST['insumos'])) {
                    $sqlReceta = "INSERT INTO receta_detalle (id_producto, id_insumo, cantidad_requerida) VALUES (:id_producto, :id_insumo, :cantidad)";
                    $stmtReceta = $this->pdo->prepare($sqlReceta);
                    foreach ($_POST['insumos'] as $idInsumo => $cantidad) {
                        if ((float)$cantidad > 0) {
                            $stmtReceta->execute([':id_producto' => $id, ':id_insumo' => (int)$idInsumo, ':cantidad' => (float)$cantidad]);
                        }
                    }
                }

                $this->pdo->commit();
                $_SESSION['flash_success'] = 'Producto actualizado correctamente.';
                header('Location: index.php?action=productos');
                exit;

            } catch (Throwable $e) {
                $this->pdo->rollBack();
                die("<h1>Error de SQL al Actualizar:</h1><p>" . $e->getMessage() . "</p>");
            }
        }
    }
}