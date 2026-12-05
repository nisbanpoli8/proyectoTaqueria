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
    <link rel="icon" type="image/png" href="assets/images/logoTacosRoyTab.png">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Caja | Taquería Tacos Roy</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Lilita+One&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Enlazamos nuestro archivo CSS externo -->
    <link rel="stylesheet" href="/proyectos/proyectoTaqueria/public/assets/css/caja.css">
</head>
<body class="py-8 text-[#3D2314]">
    
    <!-- ✅ AVISO DE ERROR (Monto insuficiente o mayor a 1000) -->
    <?php if (isset($_SESSION['flash_error'])): ?>
        <div class="max-w-7xl mx-auto px-4 mb-4">
            <div class="bg-red-100 border-4 border-red-500 text-red-900 px-4 py-3 rounded-xl font-bold text-center">
                <i class="fa-solid fa-circle-exclamation mr-2"></i>
                <?php 
                    echo htmlspecialchars($_SESSION['flash_error']); 
                    unset($_SESSION['flash_error']); 
                ?>
            </div>
        </div>
    <?php endif; ?>

    <div class="mx-auto max-w-7xl px-4">
        <!-- HEADER -->
        <header class="mb-8 rounded-3xl border-4 border-[#4A2E1D] bg-[#FFFBEB] p-4 shadow-xl">
            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <div class="flex items-center gap-4">
                    <div>
                        <img src="assets/images/logoTacosRoyH.png" alt="Logo Tacos Roy" class="w-16">
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#78350F]">Taquería Tacos Roy</p>
                        <h1 class="text-3xl text-[#4A2E1D]" style="font-family: 'Lilita One', cursive;">Panel de Caja</h1>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <div class="rounded-full border-2 border-[#4A2E1D] bg-white px-3 py-2 text-sm font-semibold text-[#4A2E1D]">
                        <?php echo htmlspecialchars($rol, ENT_QUOTES, 'UTF-8'); ?>: <?php echo htmlspecialchars($nombreCompleto, ENT_QUOTES, 'UTF-8'); ?>
                    </div>
                    <a href="index.php?action=logout" class="inline-flex items-center justify-center rounded-xl border-2 border-[#4A2E1D] bg-red-500 px-4 py-2 text-sm font-semibold text-white transition hover:bg-red-600">
                        <i class="fa-solid fa-right-from-bracket mr-2"></i> Cerrar Sesión
                    </a>
                </div>
            </div>
        </header>

        <div class="mb-6 flex items-center justify-between gap-3">
            <div class="rounded-full border-2 border-[#FBBF24] bg-[#FEF3C7] px-4 py-2 text-sm font-medium text-[#4A2E1D]">
                Cuenta en revisión
            </div>
            <a href="index.php?action=caja_panel" class="inline-flex items-center justify-center rounded-xl border-2 border-[#4A2E1D] bg-white px-4 py-2 text-sm font-semibold text-[#4A2E1D] transition hover:bg-[#FEF3C7]">
                <i class="fa-solid fa-arrow-left mr-2"></i> Volver a Comandas por cobrar
            </a>
        </div>

        <!-- CONTENIDO PRINCIPAL -->
        <div class="grid gap-6 lg:grid-cols-[1.4fr_0.9fr]">
            
            <!-- Desglose de la Comanda -->
            <section class="rounded-3xl border-4 border-[#4A2E1D] bg-[#FFFBEB] p-5 shadow-xl">
                <div class="mb-5 flex items-center justify-between">
                    <h2 class="text-2xl text-[#4A2E1D]" style="font-family: 'Lilita One', cursive;">Desglose de la comanda</h2>
                    <span class="rounded-full bg-[#4A2E1D] px-3 py-1 text-xs font-bold uppercase tracking-[0.2em] text-white">
                        Mesa <?php echo htmlspecialchars((string) $idMesa, ENT_QUOTES, 'UTF-8'); ?>
                    </span>
                </div>

                <?php if (!$hayOrdenActiva): ?>
                    <div class="rounded-2xl border-2 border-dashed border-[#4A2E1D]/40 bg-white p-6 text-center">
                        <p class="text-2xl text-[#4A2E1D]" style="font-family: 'Lilita One', cursive;">No hay una orden activa</p>
                        <p class="mt-2 text-sm text-[#78350F]">Esta mesa no tiene una comanda pendiente de pago.</p>
                    </div>
                <?php else: ?>
                    <div class="space-y-4">
                        <?php foreach ($detalle as $producto): ?>
                            <div class="flex items-center justify-between rounded-2xl border border-[#4A2E1D]/20 bg-white p-3">
                                <div>
                                    <p class="font-semibold text-[#4A2E1D]"><?php echo htmlspecialchars((string) ($producto['nombre_producto'] ?? 'Producto'), ENT_QUOTES, 'UTF-8'); ?></p>
                                    <p class="text-sm text-[#78350F]">
                                        <?php echo (int) ($producto['cantidad'] ?? 0); ?> · $<?php echo number_format((float) ($producto['precio_unitario'] ?? 0.0), 2, '.', ','); ?>
                                    </p>
                                </div>
                                <p class="font-bold text-[#4A2E1D]">$<?php echo number_format((float) ($producto['subtotal'] ?? 0.0), 2, '.', ','); ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="mt-6 space-y-3 border-t border-[#4A2E1D]/20 pt-5">
                        <div class="flex items-center justify-between text-[#78350F]">
                            <span>Subtotal</span>
                            <span>$<?php echo number_format($subtotal, 2, '.', ','); ?></span>
                        </div>
                        <div class="flex items-center justify-between border-t border-[#4A2E1D]/20 pt-3 text-lg font-bold text-[#4A2E1D]">
                            <span>Total</span>
                            <span>$<?php echo number_format($total, 2, '.', ','); ?></span>
                        </div>
                    </div>
                <?php endif; ?>
            </section>

            <!-- Panel de Pago -->
            <aside class="rounded-3xl border-4 border-[#4A2E1D] bg-white p-5 shadow-xl">
                <div class="mb-5">
                    <h2 class="text-2xl text-[#4A2E1D]" style="font-family: 'Lilita One', cursive;">Pago</h2>
                    <p class="text-sm text-[#78350F]">Resumen del cobro y método de pago.</p>
                </div>

                <?php if ($hayOrdenActiva): ?>
                    <form action="index.php?action=caja_procesar_pago" method="POST" class="space-y-5" data-total="<?php echo number_format($total, 2, '.', ''); ?>">
                        <input type="hidden" name="id_orden" value="<?php echo $idOrden; ?>">
                        <input type="hidden" name="id_mesa" value="<?php echo $idMesa; ?>">
                        <input type="hidden" name="total" value="<?php echo number_format($total, 2, '.', ''); ?>">

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-[#4A2E1D]">Método de pago</label>
                            <div class="space-y-3">
                                <label class="flex cursor-pointer items-center justify-between rounded-2xl border border-[#4A2E1D]/20 bg-[#FFFBEB] p-3">
                                    <span class="flex items-center gap-3">
                                        <input type="radio" name="metodo_pago" value="efectivo" class="h-4 w-4 text-[#4A2E1D]" checked>
                                        <span class="font-medium text-[#4A2E1D]">Efectivo</span>
                                    </span>
                                    <i class="fa-solid fa-money-bill-wave text-green-600"></i>
                                </label>
                            </div>
                        </div>
                        
                        <div>
                            <label for="monto_recibido" class="mb-2 block text-sm font-semibold text-[#4A2E1D]">Monto recibido</label>
                            <input id="monto_recibido" name="monto_recibido" type="number" min="0" max="1000" step="0.01" 
                            value="<?php echo number_format($total, 2, '.', ''); ?>" 
                            class="w-full rounded-2xl border-2 px-4 py-3 text-base text-[#4A2E1D] outline-none transition focus:border-[#4A2E1D]" 
                            placeholder="0.00">
                            <p class="text-xs text-gray-500 mt-1">El monto máximo permitido es de $1,000.00</p>
                        </div>

                        <div class="rounded-2xl border-2 border-[#4A2E1D] bg-[#FEF3C7] p-4">
                            <p class="text-sm uppercase tracking-[0.2em] text-[#78350F]">Cambio</p>
                            <p id="cambio-valor" class="mt-2 text-3xl text-[#4A2E1D]" style="font-family: 'Lilita One', cursive;">$<?php echo number_format(0, 2, '.', ','); ?></p>
                        </div>

                        <button type="submit" class="inline-flex w-full items-center justify-center rounded-xl border-2 border-[#4A2E1D] bg-[#FBBF24] px-4 py-3 text-base font-bold uppercase tracking-wide text-[#4A2E1D] transition hover:bg-[#F59E0B] disabled:opacity-50 disabled:cursor-not-allowed">
                            <i class="fa-solid fa-cash-register mr-2"></i> Procesar Pago
                        </button>
                    </form>
                <?php else: ?>
                    <div class="rounded-2xl border-2 border-dashed border-[#4A2E1D]/40 bg-[#FEF3C7] p-6 text-center">
                        <p class="font-semibold text-[#4A2E1D]">No se puede cobrar hasta que exista una orden activa.</p>
                    </div>
                <?php endif; ?>
            </aside>
        </div>
    </div>

    <!-- Enlazamos nuestro archivo JS externo -->
    <script src="/proyectos/proyectoTaqueria/public/assets/js/caja.js" defer></script>
</body>
</html>