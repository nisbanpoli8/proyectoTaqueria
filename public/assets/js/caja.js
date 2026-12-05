// public/assets/js/caja.js
// Lógica exclusiva del módulo de Caja (cobro y cálculo de cambio)

document.addEventListener('DOMContentLoaded', () => {
    // Buscar el formulario de procesar pago
    const form = document.querySelector('form[action="index.php?action=caja_procesar_pago"]');
    if (!form) return; // Si no estamos en la vista de caja, salir

    const totalInput = form.querySelector('input[name="total"]');
    const montoInput = document.getElementById('monto_recibido');
    const cambioValor = document.getElementById('cambio-valor');
    const btnSubmit = form.querySelector('button[type="submit"]');

    // Si falta algún elemento crítico, salir
    if (!totalInput || !montoInput || !cambioValor || !btnSubmit) return;

    // Función para formatear moneda mexicana
    const formatearMoneda = (valor) => `$${Number(valor).toLocaleString('es-MX', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
    })}`;

    // Función que calcula el cambio y valida el monto
    const calcularCambio = () => {
        const total = Number.parseFloat(totalInput.value || '0');
        const montoRecibido = Number.parseFloat(montoInput.value || '0');

        // Calcular cambio (nunca menor a 0)
        const cambio = Math.max(montoRecibido - total, 0);
        cambioValor.textContent = formatearMoneda(cambio);

        // Validación: monto menor al total o mayor a $1000
        if (montoRecibido < total || montoRecibido > 1000) {
            btnSubmit.disabled = true;
            btnSubmit.style.opacity = '0.5';
            btnSubmit.style.cursor = 'not-allowed';
            montoInput.classList.add('border-red-500');
        } else {
            btnSubmit.disabled = false;
            btnSubmit.style.opacity = '1';
            btnSubmit.style.cursor = 'pointer';
            montoInput.classList.remove('border-red-500');
        }
    };

    // Escuchar cambios en el input del monto
    montoInput.addEventListener('input', calcularCambio);

    // Calcular al cargar la página
    calcularCambio();

    // Ocultar el mensaje de éxito después de 4 segundos (si existe)
    const mensajeExito = document.getElementById('mensaje-exito');
    if (mensajeExito) {
        setTimeout(() => {
            mensajeExito.style.transition = 'opacity 0.5s ease';
            mensajeExito.style.opacity = '0';
            setTimeout(() => mensajeExito.remove(), 500);
        }, 4000);
    }
});