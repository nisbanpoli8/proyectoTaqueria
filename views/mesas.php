<?php
declare(strict_types=1);
$mesas = $mesas ?? [];
$filtros = $filtros ?? ['todas' => 0, 'libres' => 0, 'ocupadas' => 0, 'cuenta' => 0];
$vista = $vista ?? 'todas';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mesas | Tacos Roy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=Lilita+One&family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    
    <!-- Enlace a nuestro CSS separado -->
    <link rel="stylesheet" href="assets/css/mesas.css">
</head>
<body class="py-5">

    <div class="container" style="max-width: 1200px;">
        
                <!-- AVISO DE ERROR (Para cuando no hay productos) -->
        <?php if (isset($_SESSION['flash_error'])): ?>
            <div class="alert alert-danger border-4 border-danger d-flex align-items-center gap-3 shadow-lg rounded-4 mb-4" role="alert">
                <i class="fa-solid fa-triangle-exclamation fs-3"></i>
                <div>
                    <h5 class="fw-bold mb-0">¡Atención!</h5>
                    <span><?php echo htmlspecialchars($_SESSION['flash_error']); ?></span>
                </div>
            </div>
            <?php unset($_SESSION['flash_error']); ?>
        <?php endif; ?>

        <!-- AVISO DE ÉXITO -->
        <?php if (isset($_SESSION['flash_success'])): ?>
            <div class="alert alert-success border-4 border-success d-flex align-items-center gap-3 shadow-lg rounded-4 mb-4" role="alert">
                <i class="fa-solid fa-circle-check fs-3"></i>
                <div>
                    <h5 class="fw-bold mb-0">¡Éxito!</h5>
                    <span><?php echo htmlspecialchars($_SESSION['flash_success']); ?></span>
                </div>
            </div>
            <?php unset($_SESSION['flash_success']); ?>
        <?php endif; ?>

        <!-- HEADER -->
        <header class="header-panel d-flex justify-content-between align-items-center mb-5 p-4 flex-wrap gap-3">
            <div class="d-flex align-items-center gap-3">
                <img src="assets/images/logoTacosRoyH.png" alt="Logo" style="width: 80px;">
                <div>
                    <span class="brand-chip">Taquería Tacos Roy</span>
                    <h1 class="title-header mb-0 mt-2">Comanda de Mesas</h1>
                </div>
            </div>
            <div class="d-flex align-items-center gap-3 flex-wrap">
                <span class="user-pill"><i class="fa-solid fa-user"></i> Mesero: <?php echo htmlspecialchars($_SESSION['nombre_completo'] ?? 'Usuario'); ?></span>
                <a href="index.php?action=logout" class="btn btn-danger fw-bold border-2">Cerrar Sesión</a>
            </div>
        </header>

        <!-- FILTROS -->
        <div class="d-flex flex-wrap gap-3 mb-5 justify-content-center">
            <button type="button" class="filter-btn active" data-filter="todas">
                Todas <span class="badge bg-dark ms-2"><?php echo (int) $filtros['todas']; ?></span>
            </button>
            <button type="button" class="filter-btn" data-filter="libre">
                Libres <span class="badge bg-dark ms-2"><?php echo (int) $filtros['libres']; ?></span>
            </button>
            <button type="button" class="filter-btn" data-filter="ocupada">
                Ocupadas <span class="badge bg-dark ms-2"><?php echo (int) $filtros['ocupadas']; ?></span>
            </button>
            <button type="button" class="filter-btn" data-filter="reservada">
                Pendiente Pago <span class="badge bg-dark ms-2"><?php echo (int) $filtros['cuenta']; ?></span>
            </button>
        </div>

        <!-- CUADRÍCULA DE MESAS -->
        <div class="row g-4">
            <?php foreach ($mesas as $mesa): ?>
                <?php
                $estado = strtoupper((string) ($mesa['estado'] ?? 'LIBRE'));
                $mostrarComensales = (int) ($mesa['comensales'] ?? 0);
                ?>
                <div class="col-12 col-md-6 col-lg-4 mesa-card-wrapper" data-status="<?php echo strtolower($estado); ?>">
                    <div class="mesa-card status-<?php echo strtolower($estado); ?> p-4">
                        
                        <!-- Encabezado de la tarjeta -->
                        <div class="d-flex justify-content-between align-items-start mb-3 border-bottom border-2 border-dark pb-2">
                            <div class="mesa-numero">
                                <?php echo htmlspecialchars((string) $mesa['numero_mesa']); ?>
                                <?php if ($estado !== 'LIBRE'): ?>
                                    <span class="fs-5 text-muted" style="font-family: 'Poppins', sans-serif;">(<?php echo $mostrarComensales; ?>)</span>
                                <?php endif; ?>
                            </div>
                            <div class="text-end">
                                <span class="fw-bold" style="font-size: 0.9rem;">
                                    <span class="status-dot dot-<?php echo strtolower($estado); ?>"></span>
                                    <?php echo $estado === 'RESERVADA' ? 'Por Cobrar' : ($estado === 'OCUPADA' ? 'Ocupada' : 'Libre'); ?>
                                </span>
                            </div>
                        </div>

                        <!-- Cuerpo de la tarjeta -->
                        <div class="mb-4">
                            <p class="mb-1 fw-bold text-muted"><i class="fa-solid fa-users"></i> Capacidad: <?php echo (int) $mesa['capacidad']; ?> personas</p>
                            <p class="mb-0 fw-bold text-dark">
                                <?php if ($estado === 'LIBRE'): ?>
                                    <i class="fa-solid fa-check-circle text-success"></i> Disponible para ocupar
                                <?php else: ?>
                                    <i class="fa-solid fa-utensils text-primary"></i> Pedido activo
                                <?php endif; ?>
                            </p>
                        </div>

                        <!-- Botones de acción -->
                        <div class="mt-auto">
                            <?php if ($estado === 'LIBRE'): ?>
                                <button type="button" class="btn btn-primary btn-accion w-100 py-2 btn-ocupacion"
                                    data-id="<?php echo (int) $mesa['id']; ?>"
                                    data-numero="<?php echo htmlspecialchars((string) $mesa['numero_mesa']); ?>"
                                    data-capacidad="<?php echo (int) $mesa['capacidad']; ?>">
                                    <i class="fa-solid fa-chair"></i> Ocupar Mesa
                                </button>
                            <?php elseif ($estado === 'OCUPADA'): ?>
                                <a href="index.php?action=comanda&id=<?php echo (int) $mesa['id']; ?>" class="btn btn-primary btn-accion w-100 py-2 mb-2">
                                    <i class="fa-solid fa-clipboard-list"></i> Ver Comanda
                                </a>
                                <a href="index.php?action=mesas_solicitar_cuenta&id=<?php echo (int) $mesa['id']; ?>" class="btn btn-warning btn-accion w-100 py-2">
                                    <i class="fa-solid fa-receipt"></i> Solicitar Cuenta
                                </a>
                            <?php else: ?>
                                <a href="index.php?action=caja&id_mesa=<?php echo (int) $mesa['id']; ?>" class="btn btn-success btn-accion w-100 py-2">
                                    <i class="fa-solid fa-cash-register"></i> Cobrar Ticket
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- MODAL -->
    <div class="modal fade" id="mesaModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-4 border-dark rounded-4">
                <div class="modal-header bg-warning border-bottom-4 border-dark">
                    <h5 class="modal-title fw-bold text-dark font-anton" id="mesaModalTitle" style="font-size: 1.8rem;">Mesa</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="mesaModalBody"></div>
                <div class="modal-footer border-top-0" id="modalFooter"></div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/mesas.js?v=4" defer></script>
</body>
</html>