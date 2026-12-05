<?php
// views/caja_lista.php
declare(strict_types=1);

$nombreCompleto = $_SESSION['nombre_completo'] ?? 'Cajero';
$rol = $_SESSION['rol'] ?? 'Cajero';
$mesasPendientes = $mesasPendientes ?? [];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/png" href="assets/images/logoTacosRoyTab.png">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comandas por Cobrar | Tacos Roy</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=Lilita+One&family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="assets/css/caja_lista.css">
</head>
<body>

    <!-- HEADER -->
    <header class="header-panel px-8 py-5">
        <div class="flex flex-wrap justify-between items-center gap-4">
            <div class="flex items-center gap-4">
                <img src="assets/images/logoTacosRoyH.png" alt="Logo Tacos Roy" class="w-[180px] h-auto">
                <div>
                    <span class="brand-chip text-lg px-4 py-1.5">Taquería Tacos Roy</span>
                    <h1 class="title-header text-[3rem] leading-tight mt-1 mb-0">Caja</h1>
                </div>
            </div>

            <div class="flex items-center gap-4 flex-wrap">
                <span class="user-pill">
                    <i class="fa-solid fa-cash-register"></i> 
                    <span class="fw-bold"><?php echo htmlspecialchars($rol); ?>:</span> <?php echo htmlspecialchars($nombreCompleto); ?>
                </span>
                <a href="index.php?action=logout" class="header-btn header-btn-danger">
                    <i class="fa-solid fa-power-off"></i> Salir
                </a>
            </div>
        </div>
    </header>

    <main class="caja-container">
        
        <!-- Aviso de Éxito -->
        <?php if (isset($_SESSION['flash_success'])): ?>
            <div id="mensaje-exito" class="caja-alert caja-alert-success">
                <div class="flex items-center gap-3 mb-3">
                    <i class="fa-solid fa-circle-check text-2xl"></i>
                    <span class="font-bold"><?php echo htmlspecialchars($_SESSION['flash_success']); ?></span>
                </div>
                <a href="index.php?action=ticket" target="_blank" class="btn-ticket-print">
                    <i class="fa-solid fa-print"></i> Imprimir Último Ticket
                </a>
                <?php unset($_SESSION['flash_success']); ?>
            </div>
        <?php endif; ?>

        <!-- Título de la sección -->
        <div class="caja-section-header">
            <h2 class="section-title">
                <i class="fa-solid fa-receipt"></i> Mesas por Cobrar
            </h2>
            <span class="caja-count-badge">
                <i class="fa-solid fa-clock"></i> <?php echo count($mesasPendientes); ?> pendientes
            </span>
        </div>

        <!-- Cuadrícula de Mesas Pendientes -->
        <div class="caja-mesas-grid">
            <?php if (empty($mesasPendientes)): ?>
                <div class="caja-empty-state">
                    <i class="fa-solid fa-mug-hot text-6xl text-[#4A2E1D] mb-3"></i>
                    <h3 class="font-brand text-3xl text-[#4A2E1D]">¡Todo al día!</h3>
                    <p class="text-[#4A2E1D] font-bold mt-1">No hay mesas pendientes de cobro.</p>
                </div>
            <?php else: ?>
                <?php foreach ($mesasPendientes as $mesa): ?>
                    <article class="caja-card">
                        <!-- Encabezado de la tarjeta -->
                        <div class="caja-card-header">
                            <h3 class="caja-card-title"><?php echo htmlspecialchars((string)$mesa['numero_mesa']); ?></h3>
                            <span class="caja-card-pill">
                                <i class="fa-solid fa-users"></i> <?php echo (int)$mesa['capacidad']; ?> pax
                            </span>
                        </div>

                        <!-- Cuerpo / Estado -->
                        <div class="caja-card-body">
                            <div class="flex items-center gap-2 mb-2">
                                <span class="status-dot dot-reservada"></span>
                                <span class="fw-bold text-sm text-[#78350F]">Cuenta solicitada</span>
                            </div>
                            <p class="text-xs text-gray-600">Lista para procesar el pago.</p>
                        </div>

                        <!-- Botón de acción -->
                        <div class="caja-card-footer">
                            <a href="index.php?action=caja&id_mesa=<?php echo (int)$mesa['id']; ?>" class="btn-cobrar">
                                <i class="fa-solid fa-cash-register"></i> Cobrar
                            </a>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </main>

    <script src="assets/js/caja_lista.js" defer></script>
</body>
</html>