<?php
// views/inventario/lista.php
declare(strict_types=1);
$insumos = $insumos ?? [];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventario | Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Agregamos la fuente Anton y Lilita One -->
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=Lilita+One&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        .font-brand { font-family: 'Lilita One', cursive; }
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-white flex min-h-screen">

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
            <!-- Inventario Activo -->
            <a href="index.php?action=inventario" class="flex items-center gap-4 px-4 py-3 text-black font-bold bg-[#FDE68A] border-4 border-[#4A2E1D] rounded-lg">
                <i class="fa-solid fa-boxes-stacked text-xl w-6 text-center"></i> Inventario
            </a>
            <a href="index.php?action=auditoria" class="flex items-center gap-4 px-4 py-3 text-black font-bold hover:bg-white/40 rounded-lg transition-colors">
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
        
        <!-- Header Verde (Con tipografía Anton y Título Centrado) -->
        <header class="bg-[#8CE65C] py-6 flex justify-between items-center px-8 shadow-sm border-b-4 border-black/10">
            <!-- Espacio vacío a la izquierda para centrar el título en la pantalla -->
            <div class="flex-1"></div>

            <!-- Título Central (Ícono y Texto) -->
            <div class="flex justify-center items-center gap-3">
                <i class="fa-solid fa-boxes-stacked text-5xl text-black"></i>
                <h1 class="text-5xl text-black uppercase tracking-widest" style="font-family: 'Anton', sans-serif;">INVENTARIO</h1>
            </div>

            <!-- Botón Admin (Lateral Derecho) -->
            <div class="flex-1 flex justify-end">
                <div class="bg-white border-2 border-black px-5 py-1.5 rounded-full font-bold text-black shadow-[3px_3px_0px_0px_rgba(0,0,0,1)] flex items-center gap-2">
                    <i class="fa-solid fa-user-shield text-blue-600"></i> Admin: Roy
                </div>
            </div>
        </header>

        <!-- Barra de Herramientas (Diseño tipo Píldora y Botón Negro) -->
        <div class="flex flex-wrap items-center justify-between gap-4 p-4 bg-white border-b-2 border-gray-200">
            
            <!-- Buscador -->
            <div class="flex items-center gap-2 border-2 border-gray-300 rounded-full px-4 py-2 w-full md:w-1/3 bg-white shadow-sm hover:border-gray-400 transition-colors">
                <i class="fa-solid fa-magnifying-glass text-lg text-gray-400"></i>
                <input type="text" id="buscador" placeholder="Buscar insumo" class="bg-transparent text-md text-gray-700 placeholder-gray-400 outline-none w-full">
            </div>
            
            <!-- Espacio vacío para que el botón se vaya a la derecha -->
            <div class="hidden md:block w-1/3"></div>

            <!-- Botón Nuevo Insumo -->
            <div class="w-full md:w-auto flex justify-end">
                <a href="index.php?action=inventario_nuevo" class="flex items-center gap-2 bg-black text-white px-6 py-2.5 rounded-lg font-bold hover:bg-gray-800 transition-colors shadow-md w-full md:w-auto justify-center">
                    <i class="fa-solid fa-plus"></i> Nuevo Insumo
                </a>
            </div>
        </div>

        <!-- Lista de Insumos -->
        <div class="flex-1 overflow-y-auto">
            <table class="w-full text-left border-collapse" id="tablaInsumos">
                <!-- Encabezados de la tabla -->
                <thead class="bg-gray-50 border-b-2 border-gray-300">
                    <tr>
                        <th class="p-4 text-lg font-bold text-gray-700">INSUMO</th>
                        <th class="p-4 text-lg font-bold text-gray-700">STOCK ACTUAL</th>
                        <th class="p-4 text-lg font-bold text-gray-700">STOCK MÍNIMO</th>
                        <th class="p-4 text-lg font-bold text-gray-700 text-center">ESTADO</th>
                        <th class="p-4 text-lg font-bold text-gray-700 text-center">ACCIONES</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($insumos)): ?>
                        <tr><td colspan="5" class="text-center p-10 text-gray-500 text-lg">No hay insumos registrados.</td></tr>
                    <?php else: ?>
                        <?php foreach ($insumos as $insumo): ?>
                            <?php
                            // Lógica del semáforo
                            $stock = (float)$insumo['stock_actual'];
                            $minimo = (float)$insumo['stock_minimo'];
                            
                            if ($stock <= 0) {
                                $color = 'bg-red-500';
                                $texto = 'No Disponible';
                                $icono = '';
                            } elseif ($stock <= $minimo) {
                                $color = 'bg-yellow-400';
                                $texto = 'Bajo Stock';
                                $icono = 'fa-triangle-exclamation text-yellow-500 text-3xl mb-1';
                            } else {
                                $color = 'bg-green-500';
                                $texto = 'Disponible';
                                $icono = '';
                            }
                            ?>
                            <tr class="border-b border-gray-200 hover:bg-gray-50 transition-colors fila-insumo">
                                <td class="p-4">
                                    <h3 class="text-2xl font-bold text-black nombre-insumo"><?php echo htmlspecialchars($insumo['nombre_insumo']); ?></h3>
                                    <p class="text-sm text-gray-500"><?php echo htmlspecialchars($insumo['unidad_medida']); ?></p>
                                </td>
                                
                                <td class="p-4 text-lg text-black font-semibold">
                                    <?php echo $stock; ?> <?php echo $insumo['unidad_medida']; ?>
                                </td>
                                
                                <td class="p-4 text-lg text-gray-600">
                                    <?php echo $minimo; ?> <?php echo $insumo['unidad_medida']; ?>
                                </td>
                                
                                <td class="p-4 text-center">
                                    <div class="flex flex-col items-center">
                                        <?php if ($icono !== ''): ?>
                                            <i class="fa-solid <?php echo $icono; ?>"></i>
                                        <?php else: ?>
                                            <span class="w-6 h-6 <?php echo $color; ?> rounded-full mb-1"></span>
                                        <?php endif; ?>
                                        <span class="text-sm font-semibold"><?php echo $texto; ?></span>
                                    </div>
                                </td>
                                
                                <td class="p-4 text-center">
                                    <a href="index.php?action=inventario_editar&id=<?php echo $insumo['id']; ?>" class="text-3xl text-black hover:text-blue-600 transition-colors">
                                        <i class="fa-regular fa-pen-to-square"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
    
    <script>
        // Buscador
        document.getElementById('buscador').addEventListener('keyup', function() {
            let filtro = this.value.toLowerCase();
            let filas = document.querySelectorAll('.fila-insumo');
            filas.forEach(fila => {
                let nombre = fila.querySelector('.nombre-insumo').textContent.toLowerCase();
                fila.style.display = nombre.includes(filtro) ? '' : 'none';
            });
        });
    </script>
</body>
</html>