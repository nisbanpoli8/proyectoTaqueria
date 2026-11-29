<?php
// views/admin_panel.php
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración | Tacos Roy</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Enlazamos el archivo CSS externo con la ruta absoluta -->
    <link rel="stylesheet" href="/proyectos/proyectoTaqueria/public/assets/css/admin_panel.css">
</head>
<body class="flex min-h-screen bg-gray-50">

    <!-- Sidebar -->
    <?php include __DIR__ . '/sidebar.php'; ?>

    <!-- Contenido Principal -->
    <main class="flex-1 flex flex-col relative">
        
        <!-- Botón de Admin Flotante -->
        <div class="absolute top-6 right-8">
            <div class="bg-white border-2 border-black px-6 py-2 rounded-full font-bold text-black shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:shadow-none hover:translate-x-1 hover:translate-y-1 transition-all cursor-default">
                <i class="fa-solid fa-user-shield mr-2 text-blue-600"></i> Admin: Roy
            </div>
        </div>

        <!-- Título -->
        <div class="mt-16 text-center">
            <h1 class="text-5xl font-bold text-gray-800 font-brand tracking-wide uppercase">Acciones Principales</h1>
        </div>
        <div class="mt-3 text-center">            
            <p class="text-gray-500 mt-2 mb-8">Selecciona una opción para gestionar la taquería</p>
        </div>

        <!-- Cuadrícula de Tarjetas -->
        <div class="flex-1.5 flex items-center justify-center p-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 max-w-5xl w-full">
                
                <!-- Tarjeta 1: Nuevo Platillo -->
                <div class="action-card bg-tarjeta-platillo rounded-xl p-6 flex flex-col justify-between h-56 shadow-[8px_8px_0px_0px_rgba(0,0,0,0.2)]">
                    <h2 class="text-lg font-extrabold text-black text-center uppercase tracking-wider mt-2">Agregar un<br>Nuevo Platillo</h2>
                    <div class="flex justify-between items-end mt-4">
                        <i class="fa-solid fa-bell-concierge text-6xl text-black"></i>
                        <a href="index.php?action=productos_nuevo" class="card-btn bg-white px-5 py-1.5 rounded-full font-extrabold text-sm text-black hover:bg-gray-100">
                            NUEVO
                        </a>
                    </div>
                </div>

                <!-- Tarjeta 2: Nuevos Insumos -->
                <div class="action-card bg-tarjeta-insumo rounded-xl p-6 flex flex-col justify-between h-56 shadow-[8px_8px_0px_0px_rgba(0,0,0,0.2)]">
                    <h2 class="text-lg font-extrabold text-black text-center uppercase tracking-wider mt-2">Agregar Nuevos<br>Insumos</h2>
                    <div class="flex justify-between items-end mt-4">
                        <i class="fa-solid fa-boxes-stacked text-6xl text-black"></i>
                        <a href="index.php?action=inventario_nuevo" class="card-btn bg-white px-5 py-1.5 rounded-full font-extrabold text-sm text-black hover:bg-gray-100">
                            NUEVO
                        </a>
                    </div>
                </div>

                <!-- Tarjeta 3: Evaluar Almacén -->
                <div class="action-card bg-tarjeta-almacen rounded-xl p-6 flex flex-col justify-between h-56 shadow-[8px_8px_0px_0px_rgba(0,0,0,0.2)]">
                    <h2 class="text-lg font-extrabold text-black text-center uppercase tracking-wider mt-2">Evaluar<br>Almacén</h2>
                    <div class="flex justify-between items-end mt-4">
                        <i class="fa-solid fa-magnifying-glass-chart text-6xl text-black"></i>
                        <a href="index.php?action=inventario_alertas" class="card-btn bg-white px-5 py-1.5 rounded-full font-extrabold text-sm text-black hover:bg-gray-100">
                            EVALUAR
                        </a>
                    </div>
                </div>

                <!-- Tarjeta 4: Corte de Caja (Centrada en la segunda fila) -->
                <div class="action-card bg-tarjeta-caja rounded-xl p-6 flex flex-col justify-between h-56 shadow-[8px_8px_0px_0px_rgba(0,0,0,0.2)] lg:col-start-2">
                    <h2 class="text-lg font-extrabold text-black text-center uppercase tracking-wider mt-2">Generar<br>Corte de Caja</h2>
                    <div class="flex justify-between items-end mt-4">
                        <i class="fa-solid fa-cash-register text-6xl text-black"></i>
                        <a href="index.php?action=reportes" class="card-btn bg-white px-5 py-1.5 rounded-full font-extrabold text-sm text-black hover:bg-gray-100">
                            GENERAR
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </main>
</body>
</html>