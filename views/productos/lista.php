<?php
// views/productos/lista.php
declare(strict_types=1);

$productos = $productos ?? [];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menú | Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Lilita+One&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=Lilita+One&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .font-brand { font-family: 'Lilita One', cursive; }
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-white flex min-h-screen">

    <!-- ================= SIDEBAR ================= -->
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
            <!-- Menú Activo -->
            <a href="index.php?action=productos" class="flex items-center gap-4 px-4 py-3 text-black font-bold bg-[#FDE68A] border-4 border-[#4A2E1D] rounded-lg">
                <i class="fa-solid fa-utensils text-xl w-6 text-center"></i> Menú
            </a>
            <a href="index.php?action=inventario" class="flex items-center gap-4 px-4 py-3 text-black font-bold hover:bg-white/40 rounded-lg transition-colors">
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

    <!-- ================= CONTENIDO PRINCIPAL ================= -->
    <main class="flex-1 flex flex-col">
        
        <!-- Header Azul -->
        <header class="bg-[#5CE1E6] py-6 flex justify-between items-center px-8 shadow-sm border-b-4 border-black/10">
            <!-- Espacio vacío a la izquierda para centrar el título -->
            <div class="flex-1"></div>

            <!-- Título Central -->
            <div class="flex justify-center items-center gap-3">
                <h1 class="text-5xl text-black flex items-center gap-3 uppercase tracking-widest" style="font-family: 'Anton', sans-serif;">
                    <i class="fa-solid fa-utensils text-4xl"></i> MENU
                </h1>
            </div>

            <!-- Botón Admin (Lateral Derecho) -->
            <div class="flex-1 flex justify-end">
                <div class="bg-white border-2 border-black px-5 py-1.5 rounded-full font-bold text-black shadow-[3px_3px_0px_0px_rgba(0,0,0,1)] flex items-center gap-2">
                    <i class="fa-solid fa-user-shield text-blue-600"></i> Admin: Roy
                </div>
            </div>
        </header>

        <!-- Barra de Herramientas (Buscador, Filtro, Nuevo) -->
         <div class="flex flex-wrap items-center justify-between gap-4 p-4 bg-white border-b-2 border-gray-200">
            
            <!-- Buscador (Estilo Píldora) -->
            <div class="flex items-center gap-2 border-2 border-gray-300 rounded-full px-4 py-2 w-full md:w-1/3 bg-white shadow-sm hover:border-gray-400 transition-colors">
                <i class="fa-solid fa-magnifying-glass text-lg text-gray-400"></i>
                <input type="text" id="buscador" placeholder="Buscar producto" class="bg-transparent text-md text-gray-700 placeholder-gray-400 outline-none w-full">
            </div>
            
            <!-- Filtro de Categoría (Estilo Píldora) -->
            <div class="flex items-center gap-2 border-2 border-gray-300 rounded-full px-4 py-2 w-full md:w-1/3 bg-white shadow-sm hover:border-gray-400 transition-colors">
                <i class="fa-solid fa-filter text-lg text-gray-400"></i>
                <select onchange="window.location.href='index.php?action=productos&categoria=' + this.value" class="bg-transparent text-md font-bold text-black outline-none w-full text-center cursor-pointer appearance-none">
                    <option value="0">Todas las Categorías</option>
                    <?php foreach ($categorias as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>" <?php echo (isset($_GET['categoria']) && $_GET['categoria'] == $cat['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($cat['nombre_categoria']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <!-- Flechita personalizada para el select -->
                <i class="fa-solid fa-chevron-down text-black text-sm ml-2"></i>
            </div>

            <!-- Botón Nuevo Producto (Estilo Botón Negro) -->
            <div class="w-full md:w-auto flex justify-end">
                <a href="index.php?action=productos_nuevo" class="flex items-center gap-2 bg-black text-white px-6 py-2.5 rounded-lg font-bold hover:bg-gray-800 transition-colors shadow-md w-full md:w-auto justify-center">
                    <i class="fa-solid fa-plus"></i> Nuevo Producto
                </a>
            </div>
        </div>

        <!-- Lista de Platillos -->
        <div class="flex-1 overflow-y-auto">
            <table class="w-full text-left border-collapse" id="tablaProductos">
                
                <!-- Encabezados de la tabla -->
                <thead class="bg-gray-50 border-b-2 border-gray-300">
                    <tr>
                        <!-- Columna de imagen vacía -->
                        <th class="p-4 w-40 border-r-2 border-gray-300"></th>
                        <th class="p-4 text-lg font-bold text-gray-700 w-1/4">PRODUCTO</th>
                        <th class="p-4 text-lg font-bold text-gray-700">CATEGORÍA</th>
                        <th class="p-4 text-lg font-bold text-gray-700">DESCRIPCIÓN</th>
                        <th class="p-4 text-lg font-bold text-gray-700 text-center">ESTADO</th>
                        <th class="p-4 text-lg font-bold text-gray-700 text-center">ACCIONES</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (empty($productos)): ?>
                        <tr>
                            <td colspan="6" class="text-center p-10 text-gray-500 text-lg">No hay productos registrados aún.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($productos as $prod): ?>
                            <tr class="border-b-2 border-gray-300 hover:bg-gray-50 transition-colors fila-producto">
                                <td class="p-4 w-40 border-r-2 border-gray-300 text-center">

                                    <?php 
                                        // Convertimos el nombre del producto a un formato de archivo: minúsculas y guiones bajos
                                        $nombre_archivo = strtolower(htmlspecialchars($prod['nombre_producto']));
                                        // Reemplazamos espacios por guiones bajos y quitamos caracteres raros
                                        $nombre_archivo = str_replace(' ', '_', $nombre_archivo);
                                        $nombre_archivo = preg_replace('/[^a-z0-9_]/', '', $nombre_archivo);
                                        
                                        // Ruta de la imagen
                                        $ruta_imagen = "/proyectos/proyectoTaqueria/public/assets/images/productos/" . $nombre_archivo . ".jpg";
                                        
                                        // Verificamos si la imagen existe físicamente en la carpeta
                                        $ruta_fisica = __DIR__ . "/../../public/assets/images/productos/" . $nombre_archivo . ".jpg";

                                        if (file_exists($ruta_fisica)): 
                                    ?>
                                        <img src="<?php echo $ruta_imagen; ?>" alt="<?php echo htmlspecialchars($prod['nombre_producto']); ?>" class="w-32 h-32 object-cover rounded-lg mx-auto shadow-sm">
                                    <?php else: ?>
                                        <!-- Icono por defecto si no hay imagen -->
                                        <div class="w-32 h-32 bg-gray-100 rounded-lg flex items-center justify-center mx-auto text-gray-400">
                                            <i class="fa-solid fa-utensils text-2xl"></i>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td class="p-4 w-1/4">
                                    <h3 class="text-2xl font-bold text-black nombre-producto"><?php echo htmlspecialchars($prod['nombre_producto']); ?></h3>
                                    <p class="text-lg font-bold text-blue-500">Precio: $<?php echo number_format((float)$prod['precio'], 2); ?></p>
                                </td>
                                
                                <td class="p-4 text-lg text-black"><?php echo htmlspecialchars($prod['nombre_categoria'] ?? 'Sin categoría'); ?></td>
                                
                                <td class="p-4 text-lg text-gray-600"><?php echo htmlspecialchars($prod['descripcion']); ?></td>
                                
                                <td class="p-4 text-center">
                                    <div class="flex flex-col items-center">
                                        <?php if ($prod['disponible']): ?>
                                            <span class="w-6 h-6 bg-green-400 rounded-full mb-1"></span>
                                            <span class="text-sm">Disponible</span>
                                        <?php else: ?>
                                            <span class="w-6 h-6 bg-red-400 rounded-full mb-1"></span>
                                            <span class="text-sm">Agotado</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                
                                <td class="p-4 text-center w-24">
                                    <div class="flex items-center justify-center gap-4">
                                        <!-- Botón Editar -->
                                        <a href="index.php?action=productos_editar&id=<?php echo $prod['id']; ?>" class="text-2xl text-blue-600 hover:text-blue-800 transition-colors">
                                            <i class="fa-regular fa-pen-to-square"></i>
                                        </a>
                                        
                                        <!-- Botón Eliminar -->
                                        <a href="index.php?action=productos_eliminar&id=<?php echo $prod['id']; ?>" 
                                           onclick="return confirm('¿Estás seguro de que deseas eliminar este producto del menú? Esta acción no se puede deshacer.');" 
                                           class="text-2xl text-red-600 hover:text-red-800 transition-colors">
                                            <i class="fa-regular fa-trash-can"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </main>

    <!-- Script para el Buscador -->
    <script>
        document.getElementById('buscador').addEventListener('keyup', function() {
            let filtro = this.value.toLowerCase();
            let filas = document.querySelectorAll('.fila-producto');
            
            filas.forEach(fila => {
                let nombre = fila.querySelector('.nombre-producto').textContent.toLowerCase();
                if (nombre.includes(filtro)) {
                    fila.style.display = '';
                } else {
                    fila.style.display = 'none';
                }
            });
        });
    </script>
</body>
</html>