// public/assets/js/productos.js

document.addEventListener('DOMContentLoaded', function () {
    const buscador = document.getElementById('buscador');
    if (!buscador) return;

    buscador.addEventListener('keyup', function () {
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
});