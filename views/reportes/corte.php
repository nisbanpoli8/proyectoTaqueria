<?php
// views/reportes/corte.php
declare(strict_types=1);

$desglose = $desglose ?? [];
$granTotalTickets = $granTotalTickets ?? 0;
$granTotalIngresos = $granTotalIngresos ?? 0;
$granTotalCambio = $granTotalCambio ?? 0;

$desde = $_GET['desde'] ?? date('Y-m-d');
$hasta = $_GET['hasta'] ?? date('Y-m-d');
$turno = $_GET['turno'] ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Corte de Caja | Tacos Roy</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=Lilita+One&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .font-brand { font-family: 'Lilita One', cursive; }
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 flex min-h-screen">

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
        <header class="bg-[#E879F9] py-6 flex justify-between items-center px-8 shadow-sm border-b-4 border-black/10">
            <div class="flex-1"></div>
            <div class="flex justify-center items-center gap-3">
                <h1 class="text-5xl text-black flex items-center gap-3 uppercase tracking-widest" style="font-family: 'Anton', sans-serif;">
                    <i class="fa-solid fa-cash-register text-4xl"></i> CORTE DE CAJA
                </h1>
            </div>
            <div class="flex-1 flex justify-end">
                <div class="bg-white border-2 border-black px-5 py-1.5 rounded-full font-bold text-black shadow-[3px_3px_0px_0px_rgba(0,0,0,1)] flex items-center gap-2">
                    <i class="fa-solid fa-user-shield text-blue-600"></i> Admin: Roy
                </div>
            </div>
        </header>

        <div class="flex-1 p-8">
            <div class="max-w-4xl mx-auto">
                <div class="bg-white rounded-xl shadow-lg p-8">
                    <div class="flex justify-between items-center mb-6 pb-4 border-b-2 border-gray-200">
                        <div>
                            <h2 class="text-2xl font-bold text-black">RESUMEN DE INGRESOS</h2>
                            <p class="text-gray-600"><?= htmlspecialchars($desde) ?> al <?= htmlspecialchars($hasta) ?></p>
                            <?php if ($turno): ?>
                                <p class="text-gray-600">Turno: <?= htmlspecialchars(ucfirst($turno)) ?></p>
                            <?php endif; ?>
                        </div>
                        <div class="text-right">
                            <a href="index.php?action=reportes&desde=<?= $desde ?>&hasta=<?= $hasta ?>&turno=<?= $turno ?>" class="text-purple-600 font-bold hover:text-purple-800">
                                <i class="fa-solid fa-arrow-left"></i> Volver a Reportes
                            </a>
                        </div>
                    </div>

                    <?php if (empty($desglose)): ?>
                        <p class="text-center text-gray-500 text-lg py-10">
                            <i class="fa-solid fa-inbox text-5xl mb-3 block text-gray-300"></i>
                            No hay pagos registrados en este periodo.
                        </p>
                    <?php else: ?>
                        <table class="w-full text-left mb-6">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="p-4 font-bold text-gray-700">Método de Pago</th>
                                    <th class="p-4 font-bold text-gray-700 text-center">Tickets</th>
                                    <th class="p-4 font-bold text-gray-700 text-right">Total Recibido</th>
                                    <th class="p-4 font-bold text-gray-700 text-right">Cambio</th>
                                    <th class="p-4 font-bold text-gray-700 text-right">Neto</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($desglose as $d): ?>
                                    <tr class="border-b border-gray-200">
                                        <td class="p-4 font-semibold capitalize"><?= htmlspecialchars($d['metodo_pago']) ?></td>
                                        <td class="p-4 text-center"><?= $d['num_tickets'] ?></td>
                                        <td class="p-4 text-right">$<?= number_format((float)$d['total_recibido'], 2) ?></td>
                                        <td class="p-4 text-right">$<?= number_format((float)$d['total_cambio'], 2) ?></td>
                                        <td class="p-4 text-right font-bold">$<?= number_format((float)$d['total_neto'], 2) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>

                        <div class="bg-purple-50 border-2 border-purple-200 rounded-lg p-6">
                            <div class="grid grid-cols-3 gap-4 text-center">
                                <div>
                                    <p class="text-gray-600 text-sm">Total Tickets</p>
                                    <p class="text-3xl font-bold text-purple-700"><?= $granTotalTickets ?></p>
                                </div>
                                <div>
                                    <p class="text-gray-600 text-sm">Total Recibido</p>
                                    <p class="text-3xl font-bold text-purple-700">$<?= number_format($granTotalIngresos, 2) ?></p>
                                </div>
                                <div>
                                    <p class="text-gray-600 text-sm">Total Neto</p>
                                    <p class="text-3xl font-bold text-green-600">$<?= number_format($granTotalIngresos - $granTotalCambio, 2) ?></p>
                                </div>
                            </div>
                        </div>

                        <div class="flex justify-end mt-6">
                            <button onclick="window.print()" class="bg-gray-800 text-white px-6 py-3 rounded-lg font-bold hover:bg-gray-900 mr-2">
                                <i class="fa-solid fa-print mr-2"></i> Imprimir
                            </button>
                            <a href="index.php?action=reportes" class="bg-gray-300 text-gray-700 px-6 py-3 rounded-lg font-bold hover:bg-gray-400">
                                Regresar
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>

</body>
</html>