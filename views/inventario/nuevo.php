<?php
// views/inventario/nuevo.php
$error = $_SESSION['flash_error'] ?? null;
unset($_SESSION['flash_error']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo Insumo | Tacos Roy</title>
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
        
        <!-- Header Verde -->
        <header class="bg-[#8CE65C] py-6 flex justify-between items-center px-8 shadow-sm border-b-4 border-black/10">
            <div class="flex-1"></div>
            <div class="flex justify-center items-center gap-3">
                <h1 class="text-5xl text-black flex items-center gap-3 uppercase tracking-widest" style="font-family: 'Anton', sans-serif;">
                    <i class="fa-solid fa-boxes-packing text-4xl"></i> NUEVO INSUMO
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
                
                <?php if ($error !== null): ?>
                    <p class="mb-4 rounded-lg border border-red-300 bg-red-50 p-3 text-red-800 font-semibold">
                        <i class="fa-solid fa-circle-exclamation mr-2"></i> <?php echo htmlspecialchars((string)$error); ?>
                    </p>
                <?php endif; ?>

                <form action="index.php?action=inventario_guardar" method="POST" class="space-y-5">
                    
                    <div>
                        <label for="nombre" class="block font-bold mb-2 text-gray-700">Nombre del Insumo *</label>
                        <input id="nombre" name="nombre" type="text" required placeholder="Ej. Cebolla morada" class="w-full p-3 border-2 border-gray-300 rounded-lg focus:border-[#8CE65C] focus:outline-none transition-colors">
                    </div>

                    <div>
                        <label for="unidad_medida" class="block font-bold mb-2 text-gray-700">Unidad de Medida *</label>
                        <select id="unidad_medida" name="unidad_medida" required class="w-full p-3 border-2 border-gray-300 rounded-lg focus:border-[#8CE65C] focus:outline-none bg-white">
                            <option value="">Selecciona una unidad</option>
                            <option value="Kg">Kilogramos (Kg)</option>
                            <option value="L">Litros (L)</option>
                            <option value="Pza">Piezas (Pza)</option>
                            <option value="Paquete">Paquete</option>
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="stock_inicial" class="block font-bold mb-2 text-gray-700">Stock Inicial *</label>
                            <input id="stock_inicial" name="stock_inicial" type="number" step="0.01" min="0" required value="0" class="w-full p-3 border-2 border-gray-300 rounded-lg focus:border-[#8CE65C] focus:outline-none transition-colors">
                        </div>
                        <div>
                            <label for="stock_minimo" class="block font-bold mb-2 text-gray-700">Stock Mínimo *</label>
                            <input id="stock_minimo" name="stock_minimo" type="number" step="0.01" min="0" required value="0" class="w-full p-3 border-2 border-gray-300 rounded-lg focus:border-[#8CE65C] focus:outline-none transition-colors">
                        </div>
                    </div>

                    <div class="flex gap-4 pt-4 border-t border-gray-100">
                        <button type="submit" class="flex-1 bg-[#8CE65C] text-black px-6 py-3 rounded-lg font-bold hover:bg-[#7BC94F] transition-colors shadow-sm">
                            <i class="fa-solid fa-floppy-disk mr-2"></i> Guardar Insumo
                        </button>
                        <a href="index.php?action=inventario" class="flex-1 bg-gray-200 text-gray-700 text-center px-6 py-3 rounded-lg font-bold hover:bg-gray-300 transition-colors">
                            Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </main>
</body>
</html>