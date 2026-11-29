<?php
// views/reportes/ventas.php
declare(strict_types=1);

// Valores por defecto para las fechas
$desde = $_GET['desde'] ?? date('Y-m-d');
$hasta = $_GET['hasta'] ?? date('Y-m-d');
$granTotal = $granTotal ?? 0;
$reportePagos = $reportePagos ?? [];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte de Ventas | Tacos Roy</title>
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
            <!-- Reportes Activo -->
            <a href="index.php?action=reportes" class="flex items-center gap-4 px-4 py-3 text-black font-bold bg-[#FDE68A] border-4 border-[#4A2E1D] rounded-lg">
                <i class="fa-solid fa-cash-register text-xl w-6 text-center"></i> Reportes
            </a>
            <div class="flex-grow"></div>
            <a href="index.php?action=logout" class="flex items-center gap-4 px-4 py-3 text-black font-bold hover:bg-white/40 rounded-lg transition-colors">
                <i class="fa-solid fa-right-from-bracket text-xl w-6 text-center text-red-600"></i> Cerrar Sesión
            </a>
        </nav>
    </aside>

    <!-- CONTENIDO PRINCIPAL -->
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

        <!-- Contenido del Reporte -->
        <div class="flex-1 p-8 overflow-y-auto">
            <div class="max-w-5xl mx-auto">
                
                <!-- Título y Botón de Exportar -->
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
                    <div>
                        <h2 class="text-3xl font-bold text-gray-800">Corte de Caja</h2>
                        <p class="text-gray-500">Ingresos agrupados por método de pago.</p>
                    </div>
                    <!-- Botón PDF pasando las fechas actuales -->
                    <a href="index.php?action=reportes_pdf&desde=<?php echo $desde; ?>&hasta=<?php echo $hasta; ?>" class="bg-red-600 text-white px-6 py-2.5 rounded-lg font-bold hover:bg-red-700 transition-colors shadow-md flex items-center gap-2">
                        <i class="fa-solid fa-file-pdf"></i> Exportar PDF
                    </a>
                </div>

                <!-- Barra de Filtros de Fecha -->
                <form action="index.php" method="GET" class="flex flex-wrap items-end gap-4 bg-white p-4 rounded-xl shadow-sm border border-gray-200 mb-8">
                    <input type="hidden" name="action" value="reportes">
                    
                    <div class="flex flex-col">
                        <label class="text-sm font-bold text-gray-600 mb-1 ml-2">Desde</label>
                        <div class="flex items-center gap-2 border-2 border-gray-300 rounded-full px-4 py-2 bg-white hover:border-gray-400 transition-colors">
                            <i class="fa-regular fa-calendar text-gray-400"></i>
                            <input type="date" name="desde" value="<?php echo htmlspecialchars($desde); ?>" class="bg-transparent text-md text-gray-700 outline-none w-full">
                        </div>
                    </div>

                    <div class="flex flex-col">
                        <label class="text-sm font-bold text-gray-600 mb-1 ml-2">Hasta</label>
                        <div class="flex items-center gap-2 border-2 border-gray-300 rounded-full px-4 py-2 bg-white hover:border-gray-400 transition-colors">
                            <i class="fa-regular fa-calendar text-gray-400"></i>
                            <input type="date" name="hasta" value="<?php echo htmlspecialchars($hasta); ?>" class="bg-transparent text-md text-gray-700 outline-none w-full">
                        </div>
                    </div>

                    <button type="submit" class="flex items-center gap-2 bg-black text-white px-6 py-2.5 rounded-lg font-bold hover:bg-gray-800 transition-colors shadow-md h-[46px]">
                        <i class="fa-solid fa-magnifying-glass"></i> Buscar
                    </button>
                </form>

                <!-- Tabla de Resultados -->
                <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-gray-50 border-b-2 border-gray-300">
                            <tr>
                                <th class="p-4 text-lg font-bold text-gray-700">MÉTODO DE PAGO</th>
                                <th class="p-4 text-lg font-bold text-gray-700 text-center">NÚMERO DE VENTAS</th>
                                <th class="p-4 text-lg font-bold text-gray-700 text-right">INGRESOS</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($reportePagos)): ?>
                                <tr>
                                    <td colspan="3" class="p-10 text-center text-gray-500 text-lg">
                                        <i class="fa-solid fa-receipt text-5xl mb-3 block text-gray-300"></i>
                                        No hay ventas registradas en este periodo.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($reportePagos as $pago): ?>
                                    <tr class="border-b border-gray-200 hover:bg-gray-50 transition-colors">
                                        <td class="p-4 text-lg font-semibold text-gray-800 capitalize">
                                            <?php if (strtolower($pago['metodo_pago']) === 'efectivo'): ?>
                                                <i class="fa-solid fa-money-bill-wave text-green-500 mr-2"></i>
                                            <?php elseif (strtolower($pago['metodo_pago']) === 'tarjeta'): ?>
                                                <i class="fa-solid fa-credit-card text-blue-500 mr-2"></i>
                                            <?php else: ?>
                                                <i class="fa-solid fa-money-check-dollar text-purple-500 mr-2"></i>
                                            <?php endif; ?>
                                            <?php echo htmlspecialchars($pago['metodo_pago']); ?>
                                        </td>
                                        <td class="p-4 text-lg text-gray-600 text-center">
                                            <?php echo $pago['cantidad_transacciones']; ?>
                                        </td>
                                        <td class="p-4 text-lg font-bold text-gray-800 text-right">
                                            $<?php echo number_format((float)$pago['total'], 2); ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                        <tfoot class="bg-gray-100">
                            <tr>
                                <td colspan="2" class="p-4 font-bold text-right text-gray-700 uppercase tracking-wider">Total General:</td>
                                <td class="p-4 text-right font-bold text-2xl text-green-700">
                                    $<?php echo number_format($granTotal, 2); ?>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

            </div>
        </div>
    </main>
</body>
</html>