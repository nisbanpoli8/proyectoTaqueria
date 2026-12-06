<?php
// views/caja_historial.php
declare(strict_types=1);

$ordenesPagadas = $ordenesPagadas ?? [];
$desde = $_GET['desde'] ?? date('Y-m-d');
$hasta = $_GET['hasta'] ?? date('Y-m-d');
$granTotal = $granTotal ?? 0;
$nombreCompleto = $_SESSION['nombre_completo'] ?? 'Cajero';
$rol = $_SESSION['rol'] ?? 'Cajero';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/png" href="<?= BASE_URL ?>/assets/images/logoTacosRoyTab.png">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historial de Tickets | Tacos Roy</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=Lilita+One&family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    
    <!-- CSS específico de la vista -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/caja_historial.css">
</head>
<body>

    <main class="caja-container">

        <!-- HEADER -->
        <header class="header-panel px-8 py-5">
            <div class="flex flex-wrap justify-between items-center gap-4">
                <div class="flex items-center gap-4">
                    <img src="<?= BASE_URL ?>/assets/images/logoTacosRoyH.png" alt="Logo Tacos Roy" class="w-[180px] h-auto">
                    <div>
                        <span class="brand-chip text-lg px-4 py-1.5">Taquería Tacos Roy</span>
                        <h1 class="title-header text-[3rem] leading-tight mt-1 mb-0">Historial de Tickets</h1>
                    </div>
                </div>

                <div class="flex items-center gap-4 flex-wrap">
                    <span class="user-pill">
                        <i class="fa-solid fa-cash-register"></i> 
                        <span class="fw-bold"><?= htmlspecialchars($rol) ?>:</span> <?= htmlspecialchars($nombreCompleto) ?>
                    </span>
                    <a href="<?= BASE_URL ?>/index.php?action=logout" class="header-btn header-btn-danger">
                        <i class="fa-solid fa-power-off"></i> Salir
                    </a>
                </div>
            </div>
        </header>

        <!-- Barra de estado -->
        <div class="caja-status-bar">
            <a href="<?= BASE_URL ?>/index.php?action=caja_panel" class="caja-back-link">
                <i class="fa-solid fa-arrow-left mr-1"></i> Volver a Mesas por Cobrar
            </a>
            <div class="caja-status-badges">
                <span class="caja-status-chip">
                    <i class="fa-solid fa-receipt"></i> <?= count($ordenesPagadas) ?> tickets
                </span>
                <span class="caja-status-chip caja-status-chip-success">
                    <i class="fa-solid fa-dollar-sign"></i> Total: $<?= number_format($granTotal, 2) ?>
                </span>
            </div>
        </div>

        <!-- Filtros -->
        <div class="caja-panel">
            <div class="caja-panel-header">
                <h2 class="caja-panel-title">Filtrar por fecha</h2>
            </div>
            <form action="<?= BASE_URL ?>/index.php" method="GET" class="caja-filtros-form">
                <input type="hidden" name="action" value="caja_historial">
                
                <div class="caja-filtro-grupo">
                    <i class="fa-regular fa-calendar"></i>
                    <label>Desde:</label>
                    <input type="date" name="desde" value="<?= htmlspecialchars($desde) ?>" class="caja-filtro-input">
                </div>

                <div class="caja-filtro-grupo">
                    <i class="fa-regular fa-calendar"></i>
                    <label>Hasta:</label>
                    <input type="date" name="hasta" value="<?= htmlspecialchars($hasta) ?>" class="caja-filtro-input">
                </div>

                <button type="submit" class="caja-btn-pay caja-btn-filtrar">
                    <i class="fa-solid fa-filter"></i> Filtrar
                </button>
            </form>
        </div>

        <!-- Tabla de tickets -->
        <section class="caja-panel">
            <div class="caja-panel-header">
                <h2 class="caja-panel-title">Tickets cobrados</h2>
            </div>

            <?php if (empty($ordenesPagadas)): ?>
                <div class="caja-empty-state">
                    <i class="fa-solid fa-inbox text-5xl mb-3"></i>
                    <h3 class="font-brand text-2xl">No hay tickets en este período</h3>
                    <p class="text-sm mt-1">Prueba con otro rango de fechas.</p>
                </div>
            <?php else: ?>
                <div class="caja-tabla-wrapper">
                    <table class="caja-historial-table">
                        <thead>
                            <tr>
                                <th>Ticket</th>
                                <th>Mesa</th>
                                <th>Fecha</th>
                                <th>Método</th>
                                <th class="text-right">Total</th>
                                <th class="text-right">Recibido</th>
                                <th class="text-right">Cambio</th>
                                <th class="text-center">Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($ordenesPagadas as $orden): ?>
                                <tr>
                                    <td class="font-semibold">#<?= (int) $orden['id'] ?></td>
                                    <td><?= htmlspecialchars($orden['numero_mesa'] ?? 'N/A') ?></td>
                                    <td class="text-sm"><?= date('d/m/Y H:i', strtotime($orden['creado_en'])) ?></td>
                                    <td>
                                        <span class="caja-badge caja-badge-efectivo">
                                            <?= ucfirst($orden['metodo_pago'] ?? 'efectivo') ?>
                                        </span>
                                    </td>
                                    <td class="text-right font-bold">$<?= number_format((float) $orden['total'], 2) ?></td>
                                    <td class="text-right">$<?= number_format((float) ($orden['monto_recibido'] ?? 0), 2) ?></td>
                                    <td class="text-right">$<?= number_format((float) ($orden['cambio'] ?? 0), 2) ?></td>
                                    <td class="text-center">
                                        <a href="<?= BASE_URL ?>/index.php?action=ticket&id_orden=<?= (int) $orden['id'] ?>" 
                                           class="btn-ver-ticket">
                                            <i class="fa-solid fa-print"></i> Ver
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>
    </main>

</body>
</html>