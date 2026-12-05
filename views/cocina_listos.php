<?php
// views/cocina_listos.php
declare(strict_types=1);

$ordenes = $ordenes ?? [];
$success = $success ?? '';
$error = $error ?? '';
$nombreCompleto = (string) ($_SESSION['nombre_completo'] ?? 'Cocinero');
$rol = (string) ($_SESSION['rol'] ?? 'Cocinero');

function escaparCocinaListos(string $valor): string
{
    return htmlspecialchars($valor, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/png" href="assets/images/logoTacosRoyTab.png">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Órdenes Listas | Tacos Roy</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=Lilita+One&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="assets/css/cocina_listos.css">
</head>
<body>

    <!-- HEADER -->
    <header class="listos-header">
        <div class="listos-header-inner">
            <div class="listos-brand-group">
                <img src="assets/images/logoTacosRoyH.png" alt="Logo Tacos Roy" class="w-[180px] h-auto">
                <div>
                    <span class="brand-chip text-lg px-4 py-1.5">Taquería Tacos Roy</span>
                    <h1 class="title-header text-[3rem] leading-tight mt-1 mb-0">Órdenes Listas</h1>
                </div>
            </div>

            <div class="listos-controls">
                <!-- Rol y Nombre -->
                <span class="user-pill">
                    <i class="fa-solid fa-user-chef"></i> 
                    <span class="fw-bold"><?php echo escaparCocinaListos($rol); ?>:</span> <?php echo escaparCocinaListos($nombreCompleto); ?>
                </span>
                <!-- Botón Salir -->
                <a href="index.php?action=logout" class="header-btn header-btn-danger">
                    <i class="fa-solid fa-power-off" aria-hidden="true"></i>
                    <span>Salir</span>
                </a>
            </div>
        </div>
    </header>

    <main class="listos-container">

        <!-- Avisos -->
        <?php if ($success !== ''): ?>
            <div id="flash-success" role="status" class="listos-alert listos-alert-success">
                <i class="fa-solid fa-circle-check mr-2" aria-hidden="true"></i><?php echo escaparCocinaListos($success); ?>
            </div>
        <?php endif; ?>

        <?php if ($error !== ''): ?>
            <div role="alert" class="listos-alert listos-alert-danger">
                <i class="fa-solid fa-circle-exclamation mr-2" aria-hidden="true"></i><?php echo escaparCocinaListos($error); ?>
            </div>
        <?php endif; ?>

        <!-- Sección de órdenes listas -->
        <section class="listos-section">
            <div class="listos-section-header">
                <h2 class="section-title">
                    <i class="fa-solid fa-bell-concierge" aria-hidden="true"></i> Listas para Entregar
                </h2>
                <span class="listos-count-badge">
                    <i class="fa-solid fa-utensils" aria-hidden="true"></i>
                    <?php echo count($ordenes); ?> <?php echo count($ordenes) === 1 ? 'orden lista' : 'órdenes listas'; ?>
                </span>
            </div>

            <?php if ($ordenes === []): ?>
                <div class="listos-empty-state">
                    <i class="fa-solid fa-bell-concierge mb-3 text-6xl text-[#15803D]" aria-hidden="true"></i>
                    <h3 class="font-brand text-3xl text-[#4A2E1D]">No hay órdenes listas</h3>
                    <p class="mt-2 font-semibold text-[#78350F]">Las comandas marcadas como listas aparecerán aquí.</p>
                </div>
            <?php else: ?>
                <div class="listos-grid">
                    <?php foreach ($ordenes as $orden): ?>
                        <?php
                        $detalle = is_array($orden['detalle'] ?? null) ? $orden['detalle'] : [];
                        $meseroNombre = trim((string) (($orden['mesero_nombre'] ?? '') . ' ' . ($orden['mesero_apellido'] ?? '')));
                        $horaCreacion = !empty($orden['creado_en']) ? date('H:i', strtotime((string) $orden['creado_en'])) : '--:--';
                        ?>
                        <article class="listo-card">
                            <div class="listo-card-header">
                                <div>
                                    <h3 class="listo-mesa"><?php echo escaparCocinaListos((string) ($orden['numero_mesa'] ?? '')); ?></h3>
                                    <p class="listo-mesero">
                                        <i class="fa-solid fa-user mr-1" aria-hidden="true"></i>
                                        <?php echo escaparCocinaListos($meseroNombre !== '' ? $meseroNombre : 'Mesero'); ?>
                                    </p>
                                </div>
                                <span class="listo-badge">Lista</span>
                            </div>

                            <ul class="listo-items">
                                <?php foreach ($detalle as $producto): ?>
                                    <li class="listo-item">
                                        <span class="listo-qty"><?php echo (int) ($producto['cantidad'] ?? 0); ?>x</span>
                                        <div class="listo-item-info">
                                            <span class="listo-item-name"><?php echo escaparCocinaListos((string) ($producto['nombre_producto'] ?? '')); ?></span>
                                            <?php if (trim((string) ($producto['notas'] ?? '')) !== ''): ?>
                                                <span class="listo-item-note">
                                                    <i class="fa-solid fa-note-sticky mr-1" aria-hidden="true"></i><?php echo escaparCocinaListos((string) $producto['notas']); ?>
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                    </li>
                                <?php endforeach; ?>
                            </ul>

                            <div class="listo-meta">
                                <span><i class="fa-regular fa-clock mr-1" aria-hidden="true"></i><?php echo $horaCreacion; ?></span>
                                <span>Orden #<?php echo (int) ($orden['id'] ?? 0); ?></span>
                            </div>

                            <form method="POST" action="index.php?action=cocina_actualizar_estado" class="listo-card-footer">
                                <input type="hidden" name="id_orden" value="<?php echo (int) ($orden['id'] ?? 0); ?>">
                                <input type="hidden" name="estado" value="servido">
                                <button type="submit" class="btn-servido">
                                    <i class="fa-solid fa-check-double" aria-hidden="true"></i>
                                    <span>Marcar como servido</span>
                                </button>
                            </form>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <!-- Botón Regresar (al final de la sección) -->
            <div class="listos-footer">
                <a href="index.php?action=cocina" class="btn-regresar">
                    <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
                    <span>Regresar a Comandas</span>
                </a>
            </div>
        </section>
    </main>

    <script src="assets/js/cocina_listos.js" defer></script>
</body>
</html>