// src/js/utils.js
export const calcularCambio = (total, monto) => Math.max(monto - total, 0);

export const formatearMoneda = (valor) =>
    `$${Number(valor).toLocaleString('es-MX', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
    })}`;