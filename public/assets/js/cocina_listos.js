/* public/assets/js/cocina_listos.js */

document.addEventListener('DOMContentLoaded', () => {
    const refreshBtn = document.getElementById('refresh-now');
    const lastUpdatedEl = document.getElementById('last-updated');
    const flashSuccess = document.getElementById('flash-success');

    const formatearHora = () => {
        const ahora = new Date();
        return ahora.toLocaleTimeString('es-MX', {
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit'
        });
    };

    const actualizarEtiquetaHora = () => {
        if (lastUpdatedEl) {
            lastUpdatedEl.textContent = `Actualizado: ${formatearHora()}`;
        }
    };

    actualizarEtiquetaHora();

    if (refreshBtn) {
        refreshBtn.addEventListener('click', () => {
            const icon = refreshBtn.querySelector('.fa-rotate');
            if (icon) {
                icon.classList.add('fa-spin');
            }
            refreshBtn.disabled = true;
            window.location.reload();
        });
    }

    if (flashSuccess) {
        setTimeout(() => {
            flashSuccess.style.transition = 'opacity 0.35s ease';
            flashSuccess.style.opacity = '0';
            setTimeout(() => {
                flashSuccess.remove();
            }, 350);
        }, 4000);
    }
});