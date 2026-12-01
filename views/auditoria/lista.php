<?php
// views/auditoria/lista.php
declare(strict_types=1);

$movimientos = $movimientos ?? [];
// Si no hay fechas en la URL, por defecto toma el día de hoy
$desde = $_GET['desde'] ?? date('Y-m-d');
$hasta = $_GET['hasta'] ?? date('Y-m-d');
$errorFiltro = $errorFiltro ?? null;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historial de Movimientos | Tacos Roy</title>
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
            <!-- Historial Activo -->
            <a href="index.php?action=auditoria" class="flex items-center gap-4 px-4 py-3 text-black font-bold bg-[#FDE68A] border-4 border-[#4A2E1D] rounded-lg">
                <i class="fa-solid fa-clipboard-list text-xl w-6 text-center"></i> Historial
            </a>
            <a href="index.php?action=reportes" class="flex items-center gap-4 px-4 py-3 text-black font-bold hover:bg-white/40 rounded-lg transition-colors">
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
        
        <!-- Header Naranja (Con tipografía Anton) -->
        <header class="bg-[#FB8116] py-6 flex justify-between items-center px-8 shadow-sm border-b-4 border-black/10">
            <div class="flex-1"></div>
            <div class="flex justify-center items-center gap-3">
                <h1 class="text-5xl text-black flex items-center gap-3 uppercase tracking-widest" style="font-family: 'Anton', sans-serif;">
                    <i class="fa-solid fa-clipboard-list text-4xl"></i> HISTORIAL DE MOVIMIENTOS
                </h1>
            </div>
            <div class="flex-1 flex justify-end">
                <div class="bg-white border-2 border-black px-5 py-1.5 rounded-full font-bold text-black shadow-[3px_3px_0px_0px_rgba(0,0,0,1)] flex items-center gap-2">
                    <i class="fa-solid fa-user-shield text-blue-600"></i> Admin: Roy
                </div>
            </div>
        </header>

        <!-- Filtros de Búsqueda (Igual a Reportes + Filtro Insumo) -->
        <div class="flex flex-wrap items-end gap-4 p-6 bg-white border-b-2 border-gray-200">
            <form action="index.php" method="GET" class="flex flex-wrap items-end gap-4 w-full">
                <input type="hidden" name="action" value="auditoria">
                
                <div class="flex flex-col">
                    <label class="text-sm font-bold text-gray-600 mb-1 ml-2">Desde</label>
                    <div class="flex items-center gap-2 border-2 border-gray-300 rounded-full px-4 py-2 bg-white shadow-sm hover:border-gray-400 transition-colors">
                        <i class="fa-regular fa-calendar text-gray-400"></i>
                        <input type="date" name="desde" value="<?php echo htmlspecialchars($desde); ?>" class="bg-transparent text-md text-gray-700 outline-none w-full">
                    </div>
                </div>

                <div class="flex flex-col">
                    <label class="text-sm font-bold text-gray-600 mb-1 ml-2">Hasta</label>
                    <div class="flex items-center gap-2 border-2 border-gray-300 rounded-full px-4 py-2 bg-white shadow-sm hover:border-gray-400 transition-colors">
                        <i class="fa-regular fa-calendar text-gray-400"></i>
                        <input type="date" name="hasta" value="<?php echo htmlspecialchars($hasta); ?>" class="bg-transparent text-md text-gray-700 outline-none w-full">
                    </div>
                </div>

                                <!-- ✅ NUEVO: Selector de Tipo de Movimiento -->
                <div class="flex flex-col">
                    <label class="text-sm font-bold text-gray-600 mb-1 ml-2">Tipo de Movimiento</label>
                    <div class="flex items-center gap-2 border-2 border-gray-300 rounded-full px-4 py-2 bg-white shadow-sm hover:border-gray-400 transition-colors">
                        <i class="fa-solid fa-arrow-right-arrow-left text-gray-400"></i>
                        <select name="tipo_movimiento" class="bg-transparent text-md text-gray-700 outline-none w-full cursor-pointer appearance-none min-w-[150px]">
                            <option value="">Todos</option>
                            <option value="Entrada" <?php echo ($tipoMovimientoFiltro ?? '') === 'Entrada' ? 'selected' : ''; ?>>Entrada</option>
                            <option value="Salida" <?php echo ($tipoMovimientoFiltro ?? '') === 'Salida' ? 'selected' : ''; ?>>Salida</option>
                            <option value="Merma" <?php echo ($tipoMovimientoFiltro ?? '') === 'Merma' ? 'selected' : ''; ?>>Merma</option>
                            <option value="Ajuste" <?php echo ($tipoMovimientoFiltro ?? '') === 'Ajuste' ? 'selected' : ''; ?>>Ajuste</option>
                        </select>
                    </div>
                </div>

                <!-- NUEVO: Selector de Insumo -->
                <div class="flex flex-col">
                    <label class="text-sm font-bold text-gray-600 mb-1 ml-2">Insumo</label>
                    <div class="flex items-center gap-2 border-2 border-gray-300 rounded-full px-4 py-2 bg-white shadow-sm hover:border-gray-400 transition-colors">
                        <i class="fa-solid fa-boxes-stacked text-gray-400"></i>
                        <select name="insumo" class="bg-transparent text-md text-gray-700 outline-none w-full cursor-pointer appearance-none min-w-[150px]">
                            <option value="">Todos los insumos</option>
                            <?php foreach ($todosInsumos as $ins): ?>
                                <option value="<?php echo $ins['id']; ?>" <?php echo ($insumoFiltro == $ins['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($ins['nombre_insumo']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="flex gap-2">
                    <button type="submit" class="flex items-center gap-2 bg-black text-white px-6 py-2.5 rounded-lg font-bold hover:bg-gray-800 transition-colors shadow-md h-[46px]">
                        <i class="fa-solid fa-filter"></i> Filtrar
                    </button>
                    <a href="index.php?action=auditoria" class="flex items-center gap-2 bg-gray-200 text-gray-700 px-6 py-2.5 rounded-lg font-bold hover:bg-gray-300 transition-colors shadow-sm h-[46px]">
                        Limpiar
                    </a>
                </div>
            </form>
        </div>

        

        <!-- Mensaje de error de filtro -->
        <?php if ($errorFiltro): ?>
            <div class="p-6 pb-0">
                <p class="rounded-lg border border-red-300 bg-red-50 p-3 text-red-800 font-semibold">
                    <i class="fa-solid fa-circle-exclamation mr-2"></i> <?php echo htmlspecialchars($errorFiltro); ?>
                </p>
            </div>
        <?php endif; ?>

        <!-- Tabla de Movimientos -->
        <div class="flex-1 overflow-y-auto p-6">
            <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-50 border-b-2 border-gray-300">
                        <tr>
                            <th class="p-4 text-lg font-bold text-gray-700">FECHA/HORA</th>
                            <th class="p-4 text-lg font-bold text-gray-700">INSUMO</th>
                            <th class="p-4 text-lg font-bold text-gray-700">TIPO DE MOVIMIENTO</th>
                            <th class="p-4 text-lg font-bold text-gray-700">USUARIO</th>
                            <th class="p-4 text-lg font-bold text-gray-700">MOTIVO</th>
                            <th class="p-4 text-lg font-bold text-gray-700 text-right">CANTIDAD</th>
                        </tr>
                    </thead>
                        <tbody>
                            <?php if (empty($movimientos)): ?>
                                <tr>
                                    <td colspan="6" class="text-center p-10 text-gray-500 text-lg">
                                        <i class="fa-solid fa-inbox text-5xl mb-3 block text-gray-300"></i>
                                        No hay movimientos registrados en este periodo.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($movimientos as $mov): ?>
                                    <!-- FILA PRINCIPAL (AGRUPADA) -->
                                    <tr class="border-b border-gray-200 hover:bg-gray-50 transition-colors">
                                        <td class="p-4 text-gray-700">
                                            <?php echo date('d/m/Y H:i', strtotime($mov['fecha_agrupada'])); ?>
                                        </td>
                                        <td class="p-4 text-lg font-semibold text-black">
                                            <?php if ($mov['total_insumos'] > 1): ?>
                                                <span class="text-gray-500">(<?php echo $mov['total_insumos']; ?> insumos)</span>
                                            <?php else: ?>
                                                <?php echo htmlspecialchars($mov['motivo']); ?>
                                            <?php endif; ?>
                                        </td>
                                        <td class="p-4">
                                            <?php 
                                                $tipo = strtolower($mov['tipo_movimiento']);
                                                $badgeColor = 'bg-gray-100 text-gray-700';
                                                if ($tipo === 'entrada') $badgeColor = 'bg-green-100 text-green-800 border-green-300';
                                                if ($tipo === 'salida') $badgeColor = 'bg-red-100 text-red-800 border-red-300';
                                                if ($tipo === 'ajuste') $badgeColor = 'bg-yellow-100 text-yellow-800 border-yellow-300';
                                            ?>
                                            <span class="px-3 py-1 rounded-full text-sm font-bold border <?php echo $badgeColor; ?> uppercase">
                                                <?php echo htmlspecialchars($mov['tipo_movimiento']); ?>
                                            </span>
                                        </td>
                                        <td class="p-4 text-gray-700 font-semibold">
                                            <?php echo htmlspecialchars($mov['nombre_usuario'] ?? 'Desconocido'); ?>
                                        </td>
                                        <td class="p-4 text-gray-600">
                                            <?php echo htmlspecialchars($mov['motivo']); ?>
                                        </td>
                                        <td class="p-4 text-right">
                                            <?php if ($mov['total_insumos'] > 1): ?>
                                                <button onclick="toggleDetalle(<?php echo $mov['id']; ?>)" class="text-blue-600 hover:text-blue-800 font-bold">
                                                    <i class="fa-solid fa-chevron-down"></i> Ver detalle
                                                </button>
                                            <?php else: ?>
                                                <span class="text-lg font-bold text-black"><?php echo htmlspecialchars((string)$mov['cantidad_total']); ?></span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <!-- FILA DE DETALLE (OCULTA POR DEFECTO) -->
                                    <?php if ($mov['total_insumos'] > 1): ?>
                                        <tr id="detalle-<?php echo $mov['id']; ?>" class="hidden bg-gray-50">
                                            <td colspan="6" class="p-4">
                                                <table class="w-full text-sm">
                                                    <thead class="bg-gray-200">
                                                        <tr>
                                                            <th class="p-2 text-left">Insumo</th>
                                                            <th class="p-2 text-right">Cantidad</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php foreach ($mov['detalles'] as $detalle): ?>
                                                            <tr class="border-b">
                                                                <td class="p-2"><?php echo htmlspecialchars($detalle['nombre_insumo'] ?? 'Insumo eliminado'); ?></td>
                                                                <td class="p-2 text-right"><?php echo htmlspecialchars((string)$detalle['cantidad']); ?></td>
                                                            </tr>
                                                        <?php endforeach; ?>
                                                    </tbody>
                                                </table>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                </table>
            </div>
        </div>
    </main>
    <!-- ✅ SCRIPT PARA ABRIR/CERRAR EL DETALLE -->
    <script>
        function toggleDetalle(id) {
            const fila = document.getElementById('detalle-' + id);
            if (fila) {
                fila.classList.toggle('hidden');
                
                // Opcional: cambiar el ícono de flecha
                const boton = fila.previousElementSibling.querySelector('button i');
                if (boton) {
                    boton.classList.toggle('fa-chevron-down');
                    boton.classList.toggle('fa-chevron-up');
                }
            }
        }
    </script>
</body>
</html>
</body>
</html>