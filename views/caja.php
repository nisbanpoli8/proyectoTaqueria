<?php
// views/caja.php
declare(strict_types=1);

$nombreCompleto = $_SESSION['nombre_completo'] ?? 'Cajero';
$rol = $_SESSION['rol'] ?? 'Cajero';
$orden = $orden ?? null;
$detalle = $detalle ?? [];
$subtotal = isset($subtotal) ? (float) $subtotal : 0.0;
$total = isset($total) ? (float) $total : 0.0;
$idMesa = (int) ($id_mesa ?? 0);
$idOrden = (int) ($id_orden ?? 0);
$hayOrdenActiva = $orden !== null && $idOrden > 0;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/png" href="<?= BASE_URL ?>/assets/images/logoTacosRoyTab.png">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Caja | Tacos Roy</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=Lilita+One&family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

    <!-- ✅ Ruta con BASE_URL -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/caja.css">
</head>
<body>

    <!-- Aviso de error (monto insuficiente o mayor a 1000) -->
    <?php if (isset($_SESSION['flash_error'])): ?>
        <div class="caja-container">
            <div class="caja-alert caja-alert-danger">
                <i class="fa-solid fa-circle-exclamation mr-2"></i>
                <?php echo htmlspecialchars($_SESSION['flash_error']); unset($_SESSION['flash_error']); ?>
            </div>
        </div>
    <?php endif; ?>

    <main class="caja-container">

        <!-- HEADER -->
        <header class="header-panel px-8 py-5">
            <div class="flex flex-wrap justify-between items-center gap-4">
                <div class="flex items-center gap-4">
                    <!-- ✅ Ruta con BASE_URL -->
                    <img src="<?= BASE_URL ?>/assets/images/logoTacosRoyH.png" alt="Logo Tacos Roy" class="w-[180px] h-auto">
                    <div>
                        <span class="brand-chip text-lg px-4 py-1.5">Taquería Tacos Roy</span>
                        <h1 class="title-header text-[3rem] leading-tight mt-1 mb-0">Panel de Caja</h1>
                    </div>
                </div>

                <div class="flex items-center gap-4 flex-wrap">
                    <span class="user-pill">
                        <i class="fa-solid fa-cash-register"></i> 
                        <span class="fw-bold"><?php echo htmlspecialchars($rol, ENT_QUOTES, 'UTF-8'); ?>:</span> <?php echo htmlspecialchars($nombreCompleto, ENT_QUOTES, 'UTF-8'); ?>
                    </span>
                    <a href="<?= BASE_URL ?>/index.php?action=logout" class="header-btn header-btn-danger">
                        <i class="fa-solid fa-power-off"></i> Salir
                    </a>
                </div>
            </div>
        </header>

        <!-- Barra de estado -->
        <div class="caja-status-bar">
            <span class="caja-status-chip">
                <i class="fa-solid fa-file-invoice-dollar"></i> Cuenta en revisión
            </span>
            <a href="<?= BASE_URL ?>/index.php?action=caja_panel" class="caja-back-link">
                <i class="fa-solid fa-arrow-left mr-1"></i> Volver a Mesas por Cobrar
            </a>
        </div>

        <!-- Contenido principal -->
        <div class="caja-layout">

            <!-- Columna izquierda: Desglose -->
            <section class="caja-panel">
                <div class="caja-panel-header">
                    <h2 class="caja-panel-title">Desglose de la comanda</h2>
                    <span class="caja-mesa-badge">Mesa <?php echo htmlspecialchars((string) $idMesa, ENT_QUOTES, 'UTF-8'); ?></span>
                </div>

                <?php if (!$hayOrdenActiva): ?>
                    <div class="caja-empty-state">
                        <i class="fa-solid fa-mug-hot text-5xl mb-3 text-[#4A2E1D]"></i>
                        <h3 class="font-brand text-2xl text-[#4A2E1D]">No hay una orden activa</h3>
                        <p class="text-sm text-[#78350F] mt-1">Esta mesa no tiene una comanda pendiente de pago.</p>
                    </div>
                <?php else: ?>
                    <div class="caja-items-list">
                        <?php foreach ($detalle as $producto): ?>
                            <div class="caja-item">
                                <div>
                                    <p class="caja-item-name"><?php echo htmlspecialchars((string) ($producto['nombre_producto'] ?? 'Producto'), ENT_QUOTES, 'UTF-8'); ?></p>
                                    <p class="caja-item-info">
                                        <?php echo (int) ($producto['cantidad'] ?? 0); ?> × $<?php echo number_format((float) ($producto['precio_unitario'] ?? 0.0), 2, '.', ','); ?>
                                    </p>
                                </div>
                                <p class="caja-item-subtotal">$<?php echo number_format((float) ($producto['subtotal'] ?? 0.0), 2, '.', ','); ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="caja-totals">
                        <div class="caja-total-row">
                            <span>Subtotal</span>
                            <span>$<?php echo number_format($subtotal, 2, '.', ','); ?></span>
                        </div>
                        <div class="caja-total-row caja-total-final">
                            <span>Total</span>
                            <span>$<?php echo number_format($total, 2, '.', ','); ?></span>
                        </div>
                    </div>
                <?php endif; ?>
            </section>

            <!-- Columna derecha: Pago -->
            <aside class="caja-panel caja-panel-payment">
                <div class="caja-panel-header">
                    <h2 class="caja-panel-title">Pago</h2>
                </div>
                <p class="caja-payment-subtitle">Resumen del cobro y método de pago.</p>

                <?php if ($hayOrdenActiva): ?>
                    <form action="<?= BASE_URL ?>/index.php?action=caja_procesar_pago" method="POST" class="caja-form" data-total="<?php echo number_format($total, 2, '.', ''); ?>">
                        <input type="hidden" name="id_orden" value="<?php echo $idOrden; ?>">
                        <input type="hidden" name="id_mesa" value="<?php echo $idMesa; ?>">
                        <input type="hidden" name="total" value="<?php echo number_format($total, 2, '.', ''); ?>">

                        <div class="caja-field">
                            <label class="caja-label">Método de pago</label>
                            <label class="caja-radio-option">
                                <span class="flex items-center gap-3">
                                    <input type="radio" name="metodo_pago" value="efectivo" class="h-4 w-4" checked>
                                    <span class="font-medium">Efectivo</span>
                                </span>
                                <i class="fa-solid fa-money-bill-wave text-green-600"></i>
                            </label>
                        </div>

                        <div class="caja-field">
                            <label for="monto_recibido" class="caja-label">Monto recibido</label>
                            <input id="monto_recibido" name="monto_recibido" type="number" min="0" max="1000" step="0.01"
                                   value="<?php echo number_format($total, 2, '.', ''); ?>"
                                   class="caja-input" placeholder="0.00">
                            <p class="caja-help">Monto máximo permitido: $1,000.00</p>
                        </div>

                        <div class="caja-cambio-box">
                            <p class="caja-cambio-label">Cambio</p>
                            <p id="cambio-valor" class="caja-cambio-value">$<?php echo number_format(0, 2, '.', ','); ?></p>
                        </div>

                        <button type="submit" class="caja-btn-pay">
                            <i class="fa-solid fa-cash-register mr-2"></i> Procesar Pago
                        </button>
                    </form>
                <?php else: ?>
                    <div class="caja-empty-state">
                        <p class="font-semibold text-[#4A2E1D]">No se puede cobrar hasta que exista una orden activa.</p>
                    </div>
                <?php endif; ?>
            </aside>
        </div>
    </main>

    <!-- ✅ Ruta con BASE_URL -->
    <script src="<?= BASE_URL ?>/assets/js/caja.js" defer></script>
</body>
</html>