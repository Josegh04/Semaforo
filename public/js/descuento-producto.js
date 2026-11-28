document.addEventListener('DOMContentLoaded', function () {
    const campoPrecio = document.getElementById('precio');
    const campoDescuento = document.getElementById('descuento_porcentaje');
    const vistaPrevia = document.getElementById('vista-previa-descuento');

    const precioOriginal = document.getElementById('precio-original-vista');
    const porcentajeVista = document.getElementById('porcentaje-vista');
    const precioFinal = document.getElementById('precio-final-vista');

    if (!campoPrecio || !campoDescuento || !vistaPrevia) {
        return;
    }

    function actualizarPrecio() {
        const precio = Number(campoPrecio.value);
        const descuento = Number(campoDescuento.value);

        if (!Number.isFinite(precio) || precio <= 0) {
            vistaPrevia.style.display = 'none';
            return;
        }

        const final = precio * (1 - descuento / 100);

        vistaPrevia.style.display = 'block';

        precioOriginal.textContent = precio.toLocaleString('es-MX', {
            style: 'currency',
            currency: 'MXN'
        });

        porcentajeVista.textContent = descuento + ' %';

        precioFinal.textContent = final.toLocaleString('es-MX', {
            style: 'currency',
            currency: 'MXN'
        });
    }

    campoPrecio.addEventListener('input', actualizarPrecio);
    campoDescuento.addEventListener('change', actualizarPrecio);

    actualizarPrecio();
});
