<?php
// views/cocina.php
declare(strict_types=1);

$ordenes = $ordenes ?? [];
$mesas = $mesas ?? [];
$success = $success ?? '';
$error = $error ?? '';
$nombreCompleto = (string) ($_SESSION['nombre_completo'] ?? 'Cocinero');
$rol = (string) ($_SESSION['rol'] ?? 'Cocinero');

function escaparCocina(string $valor): string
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
    <title>Cocina | Tacos Roy</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=Lilita+One&family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="assets/css/cocina.css">
</head>
<body>

    <div id="aviso-actualizacion" class="hidden fixed bottom-5 right-5 bg-[#4A2E1D] text-[#FBBF24] px-6 py-3 rounded-xl shadow-2xl z-50 border-2 border-[#FBBF24] font-bold">
        <i class="fa-solid fa-rotate mr-2 fa-spin"></i>Actualizando...
    </div>

    <!-- HEADER -->
    <header class="header-panel px-8 py-5">
        <div class="flex flex-wrap justify-between items-center gap-4">
            <div class="flex items-center gap-4">
                <img src="assets/images/logoTacosRoyH.png" alt="Logo" class="w-[180px] h-auto">
                <div>
                    <span class="brand-chip text-lg px-4 py-1.5">Taquería Tacos Roy</span>
                    <h1 class="title-header text-[3rem] leading-tight mt-1 mb-0">Cocina</h1>
                </div>
            </div>

            <div class="flex items-center gap-4 flex-wrap">
                <span class="user-pill">
                    <i class="fa-solid fa-user-chef"></i> 
                    <span class="fw-bold"><?php echo escaparCocina($rol); ?>:</span> <?php echo escaparCocina($nombreCompleto); ?>
                </span>
                <a href="index.php?action=cocina_listos" class="header-btn header-btn-warning">
                    <i class="fa-solid fa-bell-concierge"></i> Órdenes Listas
                </a>
                <a href="index.php?action=logout" class="header-btn header-btn-danger">
                    <i class="fa-solid fa-power-off"></i> Salir
                </a>
            </div>
        </div>
    </header>

    <main class="cocina-container">

        <!-- Avisos -->
        <?php if ($success !== ''): ?>
            <div class="cocina-alert cocina-alert-success">
                <i class="fa-solid fa-circle-check mr-2"></i><?php echo escaparCocina($success); ?>
            </div>
        <?php endif; ?>
        <?php if ($error !== ''): ?>
            <div class="cocina-alert cocina-alert-danger">
                <i class="fa-solid fa-circle-exclamation mr-2"></i><?php echo escaparCocina($error); ?>
            </div>
        <?php endif; ?>

        <!-- Sección: Estado del Salón -->
        <section class="cocina-section mb-6">
            <h2 class="section-title">
                <i class="fa-solid fa-map-location-dot"></i> Mesas del Restaurante
            </h2>
                        
            <div class="cocina-mesas-grid" id="mesas-container">
                <?php foreach ($mesas as $index => $mesa): ?>
                    <?php
                    $disponibilidad = strtolower((string) ($mesa['disponibilidad'] ?? 'libre'));
                    $textos = ['libre' => 'Libre', 'ocupada' => 'Ocupada', 'reservada' => 'Por Cobrar'];
                    $iconos = ['libre' => 'fa-circle-check', 'ocupada' => 'fa-utensils', 'reservada' => 'fa-clock'];
                    $textoMesa = $textos[$disponibilidad] ?? 'Desconocida';
                    $iconoMesa = $iconos[$disponibilidad] ?? 'fa-circle-question';
                    
                    $claseOculto = $index >= 6 ? 'hidden-mesa' : '';
                    ?>
                    <div class="cocina-mesa-card cocina-mesa-<?php echo escaparCocina($disponibilidad); ?> <?php echo $claseOculto; ?>">
                        <div class="mesa-icon">
                            <i class="fa-solid <?php echo $iconoMesa; ?>"></i>
                        </div>
                        <div>
                            <div class="mesa-num"><?php echo escaparCocina((string) $mesa['numero_mesa']); ?></div>
                            <div class="mesa-info">
                                <i class="fa-solid fa-users"></i>
                                <?php echo $textoMesa; ?> · <?php echo (int) $mesa['capacidad']; ?> pax
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <?php if (count($mesas) > 6): ?>
                <div class="text-center">
                    <button id="btn-ver-mas" class="btn-ver-mas" onclick="toggleMesas()">
                        <i class="fa-solid fa-chevron-down"></i> Ver más mesas
                    </button>
                </div>
            <?php endif; ?>
        </section>

        <!-- Sección: Comandas Activas -->
        <section class="cocina-orders-section">
            <div class="flex flex-wrap justify-between items-center gap-3 mb-4">
                <h2 class="section-title mb-0">
                    <i class="fa-solid fa-fire-burner"></i> Pedidos en Preparación
                </h2>
                <span class="orders-count-badge">
                    <i class="fa-solid fa-receipt"></i> <?php echo count($ordenes); ?> pendientes
                </span>
            </div>

            <?php if ($ordenes === []): ?>
                <div class="cocina-empty-state">
                    <i class="fa-solid fa-mug-hot text-6xl text-[#4A2E1D] mb-3"></i>
                    <h3 class="font-brand text-3xl text-[#1f2937]">¡Todo al día!</h3>
                    <p class="text-[#4A2E1D] font-bold mt-1">No hay comandas pendientes por preparar.</p>
                </div>
            <?php else: ?>
                <div class="cocina-orders-grid">
                    <?php foreach ($ordenes as $orden): ?>
                        <?php
                        $preparando = ($orden['estado'] ?? '') === 'en_preparacion';
                        $detalle = is_array($orden['detalle'] ?? null) ? $orden['detalle'] : [];
                        $cantidadProductos = array_sum(array_map(fn($p) => (int) ($p['cantidad'] ?? 0), $detalle));
                        $tieneStock = $orden['tiene_stock'] ?? true;
                        $insumosFaltantes = is_array($orden['insumos_faltantes'] ?? null) ? $orden['insumos_faltantes'] : [];
                        $meseroNombre = trim((string) (($orden['mesero_nombre'] ?? '') . ' ' . ($orden['mesero_apellido'] ?? '')));
                        ?>

                        <article class="ticket-card <?php echo !$tieneStock ? 'ticket-alerta' : ($preparando ? 'ticket-preparando' : 'ticket-pendiente'); ?>">

                            <div class="ticket-header">
                                <div>
                                    <h3 class="ticket-mesa"><?php echo escaparCocina((string) $orden['numero_mesa']); ?></h3>
                                    <p class="ticket-mesero"><i class="fa-solid fa-user"></i> <?php echo escaparCocina($meseroNombre !== '' ? $meseroNombre : 'Mesero'); ?></p>
                                </div>
                                <div class="ticket-badge">
                                    <?php echo $preparando ? 'PREPARANDO' : 'PENDIENTE'; ?>
                                </div>
                            </div>

                            <div class="ticket-timeline">
                                <div class="step <?php echo !$preparando ? 'active' : 'inactive'; ?>">Pendiente</div>
                                <div class="step <?php echo $preparando ? 'active' : ''; ?>">Preparando</div>
                                <div class="step">Listo</div>
                            </div>

                            <div class="ticket-body">
                                <ul class="ticket-list">
                                    <?php foreach ($detalle as $item): ?>
                                        <li class="ticket-item">
                                            <span class="ticket-qty"><?php echo (int) ($item['cantidad'] ?? 0); ?>x</span>
                                            <span class="ticket-name"><?php echo escaparCocina((string) ($item['nombre_producto'] ?? '')); ?></span>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>

                                <?php if (!$tieneStock): ?>
                                    <div class="ticket-stock-alert">
                                        <i class="fa-solid fa-triangle-exclamation"></i>
                                        <strong>¡Faltan insumos!</strong>
                                        <?php echo escaparCocina(implode(', ', array_unique($insumosFaltantes))); ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="ticket-footer">
                                <form method="POST" action="index.php?action=cocina_actualizar_estado">
                                    <input type="hidden" name="id_orden" value="<?php echo (int) $orden['id']; ?>">
                                    <input type="hidden" name="estado" value="<?php echo $preparando ? 'listo' : 'en_preparacion'; ?>">
                                    <button type="submit" class="btn-ticket <?php echo $preparando ? 'btn-ticket-listo' : 'btn-ticket-iniciar'; ?>" <?php echo !$tieneStock ? 'disabled' : ''; ?>>
                                        <i class="fa-solid <?php echo $preparando ? 'fa-check' : 'fa-fire'; ?>"></i>
                                        <?php echo $preparando ? 'Marcar como Listo' : 'Iniciar Preparación'; ?>
                                    </button>
                                </form>
                            </div>

                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </main>

    <script>
        let mesasExpandidas = false;

        function toggleMesas() {
            const mesasOcultas = document.querySelectorAll('.hidden-mesa');
            const btn = document.getElementById('btn-ver-mas');
            
            mesasExpandidas = !mesasExpandidas;
            
            mesasOcultas.forEach(mesa => {
                if (mesasExpandidas) {
                    mesa.style.display = 'flex';
                } else {
                    mesa.style.display = 'none';
                }
            });

            if (mesasExpandidas) {
                btn.innerHTML = '<i class="fa-solid fa-chevron-up"></i> Ver menos mesas';
            } else {
                btn.innerHTML = '<i class="fa-solid fa-chevron-down"></i> Ver más mesas';
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('.hidden-mesa').forEach(mesa => {
                mesa.style.display = 'none';
            });
        });
    </script>

    <script src="assets/js/cocina.js" defer></script>
</body>
</html>