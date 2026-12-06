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
    
    <!-- Fuentes unificadas (Anton para títulos, Lilita One para brand, Poppins para texto) -->
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=Lilita+One&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        .font-brand { font-family: 'Lilita One', cursive; }
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-white flex min-h-screen">

    <!-- ================= SIDEBAR ================= -->
    <?php include __DIR__ . '/../sidebar.php'; ?>

    <!-- ================= CONTENIDO PRINCIPAL ================= -->
    <main class="flex-1 flex flex-col">
        
        <!-- Header Azul -->
        <header class="bg-[#5CE1E6] py-6 flex justify-between items-center px-8 shadow-sm border-b-4 border-black/10">
            <div class="flex-1"></div>
            <div class="flex justify-center items-center gap-3">
                <h1 class="text-5xl text-black flex items-center gap-3 uppercase tracking-widest" style="font-family: 'Anton', sans-serif;">
                    <i class="fa-solid fa-utensils text-4xl"></i> MENU
                </h1>
            </div>
            <div class="flex-1 flex justify-end">
                <div class="bg-white border-2 border-black px-5 py-1.5 rounded-full font-bold text-black shadow-[3px_3px_0px_0px_rgba(0,0,0,1)] flex items-center gap-2">
                    <i class="fa-solid fa-user-shield text-blue-600"></i> Admin: Roy
                </div>
            </div>
        </header>

        <!-- Barra de Herramientas -->
        <div class="flex flex-wrap items-center justify-between gap-4 p-4 bg-white border-b-2 border-gray-200">
            <!-- Buscador -->
            <div class="flex items-center gap-2 border-2 border-gray-300 rounded-full px-4 py-2 w-full md:w-1/3 bg-white shadow-sm hover:border-gray-400 transition-colors">
                <i class="fa-solid fa-magnifying-glass text-lg text-gray-400"></i>
                <input type="text" id="buscador" placeholder="Buscar producto" class="bg-transparent text-md text-gray-700 placeholder-gray-400 outline-none w-full">
            </div>
            
            <!-- Filtro de Categoría -->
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
                <i class="fa-solid fa-chevron-down text-black text-sm ml-2"></i>
            </div>

            <!-- Botón Nuevo Producto -->
            <div class="w-full md:w-auto flex justify-end">
                <a href="index.php?action=productos_nuevo" class="flex items-center gap-2 bg-black text-white px-6 py-2.5 rounded-lg font-bold hover:bg-gray-800 transition-colors shadow-md w-full md:w-auto justify-center">
                    <i class="fa-solid fa-plus"></i> Nuevo Producto
                </a>
            </div>
        </div>

        <!-- Lista de Platillos -->
        <div class="flex-1 overflow-y-auto">
            <table class="w-full text-left border-collapse" id="tablaProductos">
                <thead class="bg-gray-50 border-b-2 border-gray-300">
                    <tr>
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
                                        // ... (Tu lógica de imágenes se mantiene igual) ...
                                        $nombre_archivo = strtolower(htmlspecialchars($prod['nombre_producto']));
                                        $nombre_archivo = str_replace(' ', '_', $nombre_archivo);
                                        $nombre_archivo = preg_replace('/[^a-z0-9_]/', '', $nombre_archivo);
                                        $ruta_imagen = "/proyectos/proyectoTaqueria/public/assets/images/productos/" . $nombre_archivo . ".jpg";
                                        $ruta_fisica = __DIR__ . "/../../public/assets/images/productos/" . $nombre_archivo . ".jpg";

                                        if (file_exists($ruta_fisica)): 
                                    ?>
                                        <img src="<?php echo $ruta_imagen; ?>" alt="<?php echo htmlspecialchars($prod['nombre_producto']); ?>" class="w-32 h-32 object-cover rounded-lg mx-auto shadow-sm">
                                    <?php else: ?>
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
                                        <a href="index.php?action=productos_editar&id=<?php echo $prod['id']; ?>" class="text-2xl text-blue-600 hover:text-blue-800 transition-colors">
                                            <i class="fa-regular fa-pen-to-square"></i>
                                        </a>
                                        <a href="index.php?action=productos_eliminar&id=<?php echo $prod['id']; ?>" 
                                           onclick="return confirm('¿Estás seguro de que deseas eliminar este producto del menú?');" 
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

    <!-- Script para el Buscador (Separado en archivo JS) -->
    <script src="/proyectos/proyectoTaqueria/public/assets/js/productos.js" defer></script>
</body>
</html>