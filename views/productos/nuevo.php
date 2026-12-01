<?php
// views/productos/nuevo.php
$error = $_SESSION['flash_error'] ?? null;
unset($_SESSION['flash_error']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo Producto | Tacos Roy</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=Lilita+One&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .font-brand { font-family: 'Lilita One', cursive; }
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 flex min-h-screen">

    <!-- SIDEBAR (Idéntico al de la vista principal) -->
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

    <!-- CONTENIDO PRINCIPAL -->
    <main class="flex-1 flex flex-col">
        
        <!-- Header Azul (Idéntico al de Menú) -->
        <header class="bg-[#5CE1E6] py-6 flex justify-between items-center px-8 shadow-sm border-b-4 border-black/10">
            <div class="flex-1"></div>
            <div class="flex justify-center items-center gap-3">
                <h1 class="text-5xl text-black flex items-center gap-3 uppercase tracking-widest" style="font-family: 'Anton', sans-serif;">
                    <i class="fa-solid fa-burger text-4xl"></i> NUEVO PLATILLO
                </h1>
            </div>
            <div class="flex-1 flex justify-end">
                <div class="bg-white border-2 border-black px-5 py-1.5 rounded-full font-bold text-black shadow-[3px_3px_0px_0px_rgba(0,0,0,1)] flex items-center gap-2">
                    <i class="fa-solid fa-user-shield text-blue-600"></i> Admin: Roy
                </div>
            </div>
        </header>

        <!-- Formulario -->
        <div class="flex-1 p-10 overflow-y-auto">
            <div class="max-w-2xl mx-auto bg-white p-8 rounded-xl shadow-lg border border-gray-100">
                
                <?php if ($error): ?>
                    <p class="mb-4 rounded-lg border border-red-300 bg-red-50 p-3 text-red-800 font-semibold">
                        <i class="fa-solid fa-circle-exclamation mr-2"></i> <?php echo htmlspecialchars($error); ?>
                    </p>
                <?php endif; ?>
                
                <form action="index.php?action=productos_guardar" method="POST" class="space-y-5">
                    <div>
                        <label class="block font-bold mb-2 text-gray-700">Nombre del Producto *</label>
                        <input type="text" name="nombre" required class="w-full p-3 border-2 border-gray-300 rounded-lg focus:border-[#5CE1E6] focus:outline-none transition-colors">
                    </div>

                    <div>
                        <label class="block font-bold mb-2 text-gray-700">Categoría *</label>
                        <select name="idCategoria" required class="w-full p-3 border-2 border-gray-300 rounded-lg focus:border-[#5CE1E6] focus:outline-none bg-white">
                            <option value="">Selecciona una categoría</option>
                            <?php foreach ($categorias as $cat): ?>
                                <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['nombre_categoria']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div>
                        <label class="block font-bold mb-2 text-gray-700">Precio *</label>
                        <div class="relative">
                            <span class="absolute left-4 top-3 text-gray-500 font-bold">$</span>
                            <input type="number" step="0.01" name="precio" required class="w-full pl-8 p-3 border-2 border-gray-300 rounded-lg focus:border-[#5CE1E6] focus:outline-none transition-colors">
                        </div>
                    </div>

                    <div>
                        <label class="block font-bold mb-2 text-gray-700">Descripción</label>
                        <textarea name="descripcion" rows="3" class="w-full p-3 border-2 border-gray-300 rounded-lg focus:border-[#5CE1E6] focus:outline-none transition-colors"></textarea>
                    </div>
                    
                    <div>
                        <label class="block font-bold mb-2 text-gray-700">Asignar Receta (Insumos)</label>
                        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200 max-h-60 overflow-y-auto">
                            <p class="text-sm text-gray-500 mb-3">Indica la cantidad de insumo que lleva este platillo. Deja en 0 si no lo lleva.</p>
                            <?php foreach ($todosInsumos as $insumo): ?>
                                <div class="flex items-center gap-4 mb-2">
                                    <label class="flex-1 font-semibold text-gray-700 text-sm"><?php echo htmlspecialchars($insumo['nombre_insumo']); ?> (<?php echo htmlspecialchars($insumo['unidad_medida']); ?>)</label>
                                    <input type="number" step="0.01" min="0" name="insumos[<?php echo $insumo['id']; ?>]" value="0" class="w-24 p-1 border border-gray-300 rounded text-center">
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    
                    <div class="flex items-center gap-3 bg-gray-50 p-3 rounded-lg border border-gray-200">
                        <input type="checkbox" name="disponible" id="disponible" checked class="w-5 h-5 accent-[#5CE1E6] cursor-pointer">
                        <label for="disponible" class="font-bold text-gray-700 cursor-pointer">Producto Disponible</label>
                    </div>

                    <div class="flex gap-4 pt-4 border-t border-gray-100">
                        <button type="submit" class="flex-1 bg-[#5CE1E6] text-black px-6 py-3 rounded-lg font-bold hover:bg-[#4BC9CE] transition-colors shadow-sm">
                            <i class="fa-solid fa-floppy-disk mr-2"></i> Guardar Producto
                        </button>
                        <a href="index.php?action=productos" class="flex-1 bg-gray-200 text-gray-700 text-center px-6 py-3 rounded-lg font-bold hover:bg-gray-300 transition-colors">
                            Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </main>
</body>
</html>