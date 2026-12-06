// public/assets/js/caja_historial.js

document.addEventListener('DOMContentLoaded', () => {
    // Auto-enviar el formulario cuando cambia una fecha (opcional)
    const inputsFecha = document.querySelectorAll('.caja-filtro-input');
    const form = document.querySelector('.caja-filtros-form');

    if (form && inputsFecha.length > 0) {
        inputsFecha.forEach(input => {
            input.addEventListener('change', () => {
                form.submit();
            });
        });
    }
});