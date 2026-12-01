<?php
// views/inventario/alertas.php
$alertas = $alertas ?? [];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Alertas de Inventario | Tacos Roy</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 flex min-h-screen">
    <?php include __DIR__ . '/../sidebar.php'; ?>

    <main class="flex-1 p-8">
        <div class="max-w-4xl mx-auto">
            <div class="flex items-center gap-4 mb-8">
                <a href="index.php?action=admin" class="text-gray-500 hover:text-black transition-colors text-2xl">
                    <i class="fa-solid fa-arrow-left"></i>
                </a>
                <h1 class="text-3xl font-bold text-gray-800 flex items-center gap-3">
                    <i class="fa-solid fa-triangle-exclamation text-red-500"></i> Alertas de Bajo Stock
                </h1>
            </div>

            <?php if (empty($alertas)): ?>
                <div class="bg-green-50 border-2 border-green-200 rounded-xl p-10 text-center">
                    <i class="fa-solid fa-check-circle text-6xl text-green-500 mb-4"></i>
                    <h2 class="text-2xl font-bold text-green-800">¡Todo en orden!</h2>
                    <p class="text-green-600">No hay insumos por debajo del límite mínimo.</p>
                </div>
            <?php else: ?>
                <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-red-50 border-b-2 border-red-200">
                            <tr>
                                <th class="p-4 text-lg font-bold text-red-700">INSUMO</th>
                                <th class="p-4 text-lg font-bold text-red-700 text-center">STOCK ACTUAL</th>
                                <th class="p-4 text-lg font-bold text-red-700 text-center">STOCK MÍNIMO</th>
                                <th class="p-4 text-lg font-bold text-red-700 text-center">ACCIÓN</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($alertas as $insumo): ?>
                                <tr class="border-b border-gray-200 hover:bg-red-50 transition-colors">
                                    <td class="p-4 font-semibold text-gray-800">
                                        <?php echo htmlspecialchars($insumo['nombre_insumo']); ?>
                                    </td>
                                    <td class="p-4 text-center">
                                        <span class="bg-red-100 text-red-800 font-bold px-3 py-1 rounded-full">
                                            <?php echo $insumo['stock_actual']; ?> <?php echo $insumo['unidad_medida']; ?>
                                        </span>
                                    </td>
                                    <td class="p-4 text-center text-gray-600">
                                        <?php echo $insumo['stock_minimo']; ?> <?php echo $insumo['unidad_medida']; ?>
                                    </td>
                                    <td class="p-4 text-center">
                                        <a href="index.php?action=inventario_editar&id=<?php echo $insumo['id']; ?>" class="bg-yellow-400 hover:bg-yellow-500 text-black font-bold px-4 py-2 rounded-lg transition-colors">
                                            <i class="fa-solid fa-arrow-up"></i> Reabastecer
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>