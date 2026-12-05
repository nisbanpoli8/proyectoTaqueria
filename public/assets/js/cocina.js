// public/assets/js/cocina.js
// Lógica exclusiva del módulo de Cocina (toggle de mesas)

document.addEventListener('DOMContentLoaded', () => {
    // ============================================
    // 1. OCULTAR MESAS A PARTIR DE LA 7
    // ============================================
    const mesasOcultas = document.querySelectorAll('.hidden-mesa');
    mesasOcultas.forEach(mesa => {
        mesa.style.display = 'none';
    });

    // ============================================
    // 2. TOGGLE MESAS (Ver más / Ver menos)
    // ============================================
    const btnVerMas = document.getElementById('btn-ver-mas');
    if (!btnVerMas) return; // Si no hay botón, salir

    let mesasExpandidas = false;

    const toggleMesas = () => {
        mesasExpandidas = !mesasExpandidas;

        mesasOcultas.forEach(mesa => {
            mesa.style.display = mesasExpandidas ? 'flex' : 'none';
        });

        btnVerMas.innerHTML = mesasExpandidas
            ? '<i class="fa-solid fa-chevron-up"></i> Ver menos mesas'
            : '<i class="fa-solid fa-chevron-down"></i> Ver más mesas';
    };

    // Asignar el evento al botón
    btnVerMas.addEventListener('click', toggleMesas);
});