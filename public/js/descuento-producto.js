document.addEventListener('DOMContentLoaded', function () {

    const campoPrecio = document.getElementById('precio');
    const campoDescuento = document.getElementById('descuento_porcentaje');
    const campoIVA = document.getElementById('iva_porcentaje');

    const vistaPrevia = document.getElementById('vista-previa-descuento');

    const precioOriginal = document.getElementById('precio-original-vista');
    const porcentajeVista = document.getElementById('porcentaje-vista');
    const subtotalVista = document.getElementById('subtotal-vista');
    const ivaPorcentajeVista = document.getElementById('iva-porcentaje-vista');
    const ivaVista = document.getElementById('iva-vista');
    const precioFinal = document.getElementById('precio-final-vista');

    if (!campoPrecio || !campoDescuento || !vistaPrevia) {
        return;
    }

    function formatoMoneda(cantidad) {
        return cantidad.toLocaleString('es-MX', {
            style: 'currency',
            currency: 'MXN'
        });
    }

    function actualizarPrecio() {

        const precio = Number(campoPrecio.value);
        const descuento = Number(campoDescuento.value);
        const ivaPorcentaje = campoIVA ? Number(campoIVA.value) : 0;

        if (!Number.isFinite(precio) || precio <= 0) {
            vistaPrevia.style.display = 'none';
            return;
        }

        // Aplicar descuento
        const importeDescuento = precio * (descuento / 100);
        const subtotal = precio - importeDescuento;

        // Calcular IVA después del descuento
        const iva = subtotal * (ivaPorcentaje / 100);

        // Total con IVA
        const total = subtotal + iva;

        vistaPrevia.style.display = 'block';

        precioOriginal.textContent = formatoMoneda(precio);

        porcentajeVista.textContent =
            descuento + ' % (' + formatoMoneda(importeDescuento) + ')';

        subtotalVista.textContent = formatoMoneda(subtotal);

        ivaPorcentajeVista.textContent = ivaPorcentaje + ' %';

        ivaVista.textContent = formatoMoneda(iva);

        precioFinal.textContent = formatoMoneda(total);
    }

    campoPrecio.addEventListener('input', actualizarPrecio);
    campoDescuento.addEventListener('change', actualizarPrecio);

    if (campoIVA) {
        campoIVA.addEventListener('change', actualizarPrecio);
    }

    actualizarPrecio();
});