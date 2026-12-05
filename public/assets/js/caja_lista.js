// public/assets/js/caja_lista.js

document.addEventListener('DOMContentLoaded', () => {
    // Ocultar el mensaje de éxito después de 5 segundos
    const msj = document.getElementById('mensaje-exito');

    if (msj) {
        setTimeout(() => {
            msj.style.transition = "opacity 0.5s ease";
            msj.style.opacity = "0";
            setTimeout(() => msj.remove(), 500);
        }, 5000);
    }
});