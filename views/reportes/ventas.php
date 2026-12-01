<?php
// views/reportes/ventas.php
declare(strict_types=1);

$ordenes = $ordenes ?? [];
$desde = $_GET['desde'] ?? date('Y-m-d');
$hasta = $_GET['hasta'] ?? date('Y-m-d');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reportes | Tacos Roy</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=Lilita+One&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .font-brand { font-family: 'Lilita One', cursive; }
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 flex min-h-screen">

    <!-- SIDEBAR -->
    <aside class="w-64 bg-[#FBBF24] min-h-screen flex flex-col p-4 shadow-xl z-10">
        <div class="flex flex-col items-center text-center mb-8 mt-4">
            <img src="assets/images/logoTacosRoyH.png" alt="Logo Tacos Roy" class="w-25 mb-2">
            <h1 class="text-2xl font-bold text-black font-brand">Tacos Roy</h1>
            <h2 class="text-md font-bold text-black">Admin Panel</h2>
        </div>
        <nav class="flex flex-col gap-2 flex-grow">
            <a href="index.php?action=admin" class="flex items-center gap-4 px-4 py-3 text-black font-bold hover:bg-white/40 rounded-lg transition-colors">
                <i class="fa-solid fa-house text-xl w-6 text-center"></i> Inicio
            </a>
            <a href="index.php?action=productos" class="flex items-center gap-4 px-4 py-3 text-black font-bold hover:bg-white/40 rounded-lg transition-colors">
                <i class="fa-solid fa-utensils text-xl w-6 text-center"></i> Menú
            </a>
            <a href="index.php?action=inventario" class="flex items-center gap-4 px-4 py-3 text-black font-bold hover:bg-white/40 rounded-lg transition-colors">
                <i class="fa-solid fa-boxes-stacked text-xl w-6 text-center"></i> Inventario
            </a>
            <a href="index.php?action=auditoria" class="flex items-center gap-4 px-4 py-3 text-black font-bold hover:bg-white/40 rounded-lg transition-colors">
                <i class="fa-solid fa-clipboard-list text-xl w-6 text-center"></i> Historial
            </a>
            <a href="index.php?action=reportes" class="flex items-center gap-4 px-4 py-3 text-black font-bold bg-[#FDE68A] border-4 border-[#4A2E1D] rounded-lg">
                <i class="fa-solid fa-cash-register text-xl w-6 text-center"></i> Reportes
            </a>
            <div class="flex-grow"></div>
            <a href="index.php?action=logout" class="flex items-center gap-4 px-4 py-3 text-black font-bold hover:bg-white/40 rounded-lg transition-colors">
                <i class="fa-solid fa-right-from-bracket text-xl w-6 text-center text-red-600"></i> Cerrar Sesión
            </a>
        </nav>
    </aside>

    <main class="flex-1 flex flex-col">
        <!-- Header Morado -->
        <header class="bg-[#E879F9] py-6 flex justify-between items-center px-8 shadow-sm border-b-4 border-black/10">
            <div class="flex-1"></div>
            <div class="flex justify-center items-center gap-3">
                <h1 class="text-5xl text-black flex items-center gap-3 uppercase tracking-widest" style="font-family: 'Anton', sans-serif;">
                    <i class="fa-solid fa-cash-register text-4xl"></i> REPORTES
                </h1>
            </div>
            <div class="flex-1 flex justify-end">
                <div class="bg-white border-2 border-black px-5 py-1.5 rounded-full font-bold text-black shadow-[3px_3px_0px_0px_rgba(0,0,0,1)] flex items-center gap-2">
                    <i class="fa-solid fa-user-shield text-blue-600"></i> Admin: Roy
                </div>
            </div>
        </header>

        <!-- Filtros -->
        <div class="p-6 bg-white border-b-2 border-gray-200">
            <form action="index.php" method="GET" class="flex flex-wrap items-center gap-4">
                <input type="hidden" name="action" value="reportes">
                
                <div class="flex items-center gap-2">
                    <i class="fa-regular fa-calendar text-gray-500"></i>
                    <label class="text-sm font-bold text-gray-600">Rango:</label>
                    <input type="date" name="desde" value="<?= htmlspecialchars($desde) ?>" class="border-2 border-gray-300 rounded-lg px-3 py-1.5">
                    <span class="text-sm font-bold text-gray-600">a</span>
                    <input type="date" name="hasta" value="<?= htmlspecialchars($hasta) ?>" class="border-2 border-gray-300 rounded-lg px-3 py-1.5">
                </div>

                <button type="submit" class="bg-black text-white px-6 py-2 rounded-lg font-bold hover:bg-gray-800">
                    Buscar
                </button>
            </form>
        </div>

        <!-- Tabla de Tickets -->
        <div class="flex-1 p-6 overflow-y-auto">
            <div class="flex justify-between items-center mb-4">
                <div>
                    <h2 class="text-2xl font-bold text-black">DESGLOSE DE TICKETS</h2>
                    <p class="text-lg font-semibold text-gray-700"><?= htmlspecialchars($desde) ?> - <?= htmlspecialchars($hasta) ?></p>
                </div>
                <div class="flex gap-2">
                    <a href="index.php?action=reportes_pdf&desde=<?= urlencode($desde) ?>&hasta=<?= urlencode($hasta) ?>" 
                       class="bg-red-500 text-white px-5 py-2 rounded-lg font-bold hover:bg-red-600 shadow-md">
                        <i class="fa-solid fa-file-pdf mr-2"></i> Exportar PDF
                    </a>
                    <a href="index.php?action=reportes_excel&desde=<?= urlencode($desde) ?>&hasta=<?= urlencode($hasta) ?>" 
                       class="bg-green-500 text-white px-5 py-2 rounded-lg font-bold hover:bg-green-600 shadow-md">
                        <i class="fa-solid fa-file-excel mr-2"></i> Exportar Excel
                    </a>
                </div>
            </div>
            
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <table class="w-full text-left">
                    <thead class="bg-white border-b-2 border-gray-200">
                        <tr>
                            <th class="p-4 text-sm font-bold text-gray-600 uppercase">Orden</th>
                            <th class="p-4 text-sm font-bold text-gray-600 uppercase">Notas</th>
                            <th class="p-4 text-sm font-bold text-gray-600 uppercase">Mesa</th>
                            <th class="p-4 text-sm font-bold text-gray-600 uppercase">Método</th>
                            <th class="p-4 text-sm font-bold text-gray-600 uppercase">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($ordenes)): ?>
                            <tr>
                                <td colspan="5" class="text-center p-10 text-gray-500">
                                    No hay tickets en este periodo.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($ordenes as $orden): ?>
                                <tr class="border-b border-gray-100 hover:bg-gray-50">
                                    <td class="p-4 font-semibold">#<?= htmlspecialchars((string)$orden['id']) ?></td>
                                    <td class="p-4 text-gray-600"><?= htmlspecialchars($orden['notas'] ?? '') ?></td>
                                    <td class="p-4"><?= htmlspecialchars($orden['numero_mesa'] ?? 'N/A') ?></td>
                                    <td class="p-4"><?= htmlspecialchars($orden['metodo_pago'] ?? 'N/A') ?></td>
                                    <td class="p-4 font-bold">$<?= number_format((float)$orden['total'], 2) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Botón Realizar Corte de Caja (arrastra las fechas) -->
            <div class="flex justify-end mt-6">
                <a href="index.php?action=reportes_corte&desde=<?= urlencode($desde) ?>&hasta=<?= urlencode($hasta) ?>" 
                   class="bg-purple-500 text-white px-8 py-3 rounded-lg font-bold hover:bg-purple-600 shadow-lg">
                    <i class="fa-solid fa-cash-register mr-2"></i> Realizar Corte de Caja
                </a>
            </div>
        </div>
    </main>
</body>
</html>