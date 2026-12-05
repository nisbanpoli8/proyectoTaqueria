<?php
// views/comanda.php
declare(strict_types=1);

$error = $_SESSION['flash_error'] ?? '';
unset($_SESSION['flash_error']);

$idMesa = isset($idMesa) ? (int) $idMesa : 0;
$productos = $productos ?? [];
$items = $items ?? [];
$total = $total ?? 0.0;
$notas = $notas ?? '';
$usuario = $_SESSION['nombre_completo'] ?? 'Mesero';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comanda - Mesa <?php echo $idMesa; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Lilita+One&family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/comanda.css">
    <style>
        .font-brand { font-family: 'Lilita One', cursive; }
    </style>
</head>
<body class="py-4">
    <div class="container">
        
        <!-- HEADER DE LA COMANDA -->
        <header class="header-custom p-4 mb-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <?php if ($error): ?>
                    <div class="alert alert-danger mb-2 py-1 px-3"><i class="fas fa-exclamation-triangle"></i> <?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                <span class="badge bg-dark mb-2">COMANDA DE PEDIDOS</span>
                <h1 class="font-brand mb-0 text-dark">MESA <?php echo htmlspecialchars((string) $idMesa); ?></h1>
            </div>
            <div class="d-flex align-items-center gap-3 flex-wrap">
                <span class="fw-bold"><i class="fa-solid fa-user"></i> Mesero: <?php echo htmlspecialchars($usuario); ?></span>
                <a href="index.php?action=mesas" class="btn btn-outline-dark fw-bold border-2"><i class="fa-solid fa-arrow-left"></i> Volver a Mesas</a>
            </div>
        </header>

        <div class="row g-4">
            
            <!-- COLUMNA IZQUIERDA: MENÚ DE PRODUCTOS -->
            <div class="col-lg-7">
                <div class="card-custom p-4 h-100">
                    <h2 class="font-brand fs-3 mb-3"><i class="fa-solid fa-utensils"></i> MENÚ</h2>
                    
                    <div class="list-group list-group-flush">
                        <?php foreach ($productos as $producto): ?>
                            <?php 
                                // Lógica de semáforo de stock
                                $claseStock = '';
                                $badgeTexto = '';
                                $tienePocoStock = false;
                                
                                if ($producto['agotado']) {
                                    $claseStock = 'agotado';
                                    $badgeTexto = '<span class="badge bg-danger ms-2"><i class="fa-solid fa-xmark"></i> Agotado</span>';
                                } elseif ($producto['stock_disponible'] !== null) {
                                    if ($producto['stock_disponible'] <= 5) { // Límite para considerar "poco stock"
                                        $claseStock = 'poco-stock';
                                        $tienePocoStock = true;
                                        $badgeTexto = '<span class="badge bg-warning text-dark ms-2"><i class="fa-solid fa-triangle-exclamation"></i> Poco stock (' . $producto['stock_disponible'] . ')</span>';
                                    } else {
                                        $badgeTexto = '<span class="badge bg-success ms-2"><i class="fa-solid fa-check"></i> ' . $producto['stock_disponible'] . ' disp.</span>';
                                    }
                                }
                            ?>
                            <div class="product-item d-flex justify-content-between align-items-center py-3 position-relative <?php echo $claseStock; ?>">
                                <div>
                                    <h5 class="mb-1 fw-bold">
                                        <?php echo htmlspecialchars((string) $producto['nombre_producto']); ?>
                                        <?php echo $badgeTexto; ?>
                                    </h5>
                                    <p class="text-success fw-bold mb-0">$<?php echo number_format((float) $producto['precio'], 2); ?></p>
                                </div>
                                
                                <?php if (!$producto['agotado']): ?>
                                    <form method="POST" action="index.php?action=comanda_agregar" class="d-flex gap-2 align-items-center">
                                        <input type="hidden" name="id_mesa" value="<?php echo (int) $idMesa; ?>">
                                        <input type="hidden" name="id_producto" value="<?php echo (int) $producto['id']; ?>">
                                        <input type="number" name="cantidad" class="form-control text-center" style="width: 70px;" min="1" max="20" value="1" <?php echo $tienePocoStock ? 'data-poco-stock="true"' : ''; ?>>
                                        <button type="submit" class="btn btn-taco">Seleccionar</button>
                                    </form>
                                <?php else: ?>
                                    <button class="btn btn-secondary" disabled>Sin stock</button>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- COLUMNA DERECHA: RESUMEN DE COMANDA Y ACCIONES -->
            <div class="col-lg-5">
                <div class="card-custom p-4 h-100 d-flex flex-column">
                    <h2 class="font-brand fs-3 mb-3"><i class="fa-solid fa-receipt"></i> Resumen de Comanda</h2>

                    <!-- Tabla de productos seleccionados -->
                    <div class="table-responsive flex-grow-1">
                        <table class="table table-borderless align-middle mb-3">
                            <thead class="border-bottom border-2">
                                <tr>
                                    <th class="text-center">Cant.</th>
                                    <th>Producto</th>
                                    <th class="text-end">Precio</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($items === []): ?>
                                    <tr>
                                        <td colspan="4" class="text-center py-4">
                                            <div class="alert alert-warning border-2 border-warning rounded-3 mb-0">
                                                <i class="fa-solid fa-triangle-exclamation fs-2 mb-2 d-block text-warning"></i>
                                                <h5 class="fw-bold mb-1">Comanda vacía</h5>
                                                <p class="mb-0 text-muted">Aún no has seleccionado ningún producto del menú.</p>
                                            </div>
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($items as $item): ?>
                                        <tr data-price="<?php echo number_format((float) $item['precio'], 2, '.', ''); ?>">
                                            <td class="text-center" style="width: 120px;">
                                                <div class="d-flex align-items-center gap-1 justify-content-center">
                                                    <!-- Formulario Restar -->
                                                    <form method="POST" action="index.php?action=comanda_eliminar">
                                                        <input type="hidden" name="id_mesa" value="<?php echo (int) $idMesa; ?>">
                                                        <input type="hidden" name="id_producto" value="<?php echo (int) $item['id']; ?>">
                                                        <input type="hidden" name="cantidad" value="1">
                                                        <button type="submit" class="btn btn-sm btn-outline-danger border-0"><i class="fa-solid fa-minus"></i></button>
                                                    </form>
                                                    
                                                    <span class="fw-bold px-2"><?php echo (int) $item['cantidad']; ?></span>
                                                    
                                                    <!-- Formulario Sumar -->
                                                    <form method="POST" action="index.php?action=comanda_agregar">
                                                        <input type="hidden" name="id_mesa" value="<?php echo (int) $idMesa; ?>">
                                                        <input type="hidden" name="id_producto" value="<?php echo (int) $item['id']; ?>">
                                                        <input type="hidden" name="cantidad" value="1">
                                                        <button type="submit" class="btn btn-sm btn-outline-success border-0"><i class="fa-solid fa-plus"></i></button>
                                                    </form>
                                                </div>
                                            </td>
                                            <td class="fw-bold text-dark">
                                                <?php echo htmlspecialchars((string) $item['nombre']); ?>
                                            </td>
                                            <td class="text-end fw-bold">$<?php echo number_format((float) $item['subtotal'], 2); ?></td>
                                            <td class="text-end">
                                                <!-- Formulario Eliminar -->
                                                <form method="POST" action="index.php?action=comanda_eliminar">
                                                    <input type="hidden" name="id_mesa" value="<?php echo (int) $idMesa; ?>">
                                                    <input type="hidden" name="id_producto" value="<?php echo (int) $item['id']; ?>">
                                                    <input type="hidden" name="cantidad" value="999">
                                                    <button type="submit" class="btn btn-sm text-danger" title="Eliminar todo"><i class="fa-solid fa-trash"></i></button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Totales Visuales (Fuera del form de envío para evitar anidación) -->
                    <div class="bg-warning bg-opacity-10 p-3 rounded-3 mb-3 border border-warning mt-auto">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fs-5 fw-bold">Subtotal</span>
                            <strong class="fs-4 text-dark">$<?php echo number_format((float) $total, 2); ?></strong>
                        </div>
                    </div>

                    <!-- Formulario de envío -->
                    <form method="POST" action="index.php?action=comanda_enviar" class="border-top pt-3">
                        <input type="hidden" name="id_mesa" value="<?php echo (int) $idMesa; ?>">
                        
                        <div class="mb-3">
                            <label for="notas" class="form-label fw-bold">Modificaciones / notas</label>
                            <textarea id="notas" name="notas" class="form-control border-2" rows="2" placeholder="Ej. sin cebolla, poca salsa"><?php echo htmlspecialchars((string) $notas); ?></textarea>
                        </div>

                        <div class="d-flex gap-3 mt-2">
                            <a href="index.php?action=mesas" class="btn btn-outline-dark w-50 fw-bold d-flex justify-content-center align-items-center">
                                <i class="fa-solid fa-arrow-left me-2"></i> Salir
                            </a>
                            <button type="submit" class="btn btn-taco w-50 fw-bold" <?php echo empty($items) ? 'disabled' : ''; ?>>
                                <i class="fa-solid fa-fire-burner me-2"></i> Enviar a Cocina
                            </button>
                        </div>
                    </form>
                    
                    <!-- Botón Cancelar Pedido (Formulario separado para no anidar) -->
                    <div class="mt-3">
                        <form method="POST" action="index.php?action=comanda_cancelar">
                            <input type="hidden" name="id_mesa" value="<?php echo (int) $idMesa; ?>">
                            <button type="submit" class="btn btn-cancelar w-100 fw-bold" onclick="return confirm('¿Estás seguro de que deseas cancelar TODO el pedido? Se perderán los productos seleccionados.');">
                                <i class="fa-solid fa-ban me-2"></i> Cancelar Pedido Completo
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/comanda.js" defer></script>
</body>
</html>