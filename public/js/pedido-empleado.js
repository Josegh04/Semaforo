
/* ========================================
   PEDIDO EMPLEADO - FORMA DE PAGO
======================================== */

document.addEventListener('DOMContentLoaded', function () {

    const formaPago = document.getElementById('forma_pago');
    const contenedorReferencia = document.getElementById('contenedor-referencia');
    const etiquetaReferencia = document.getElementById('etiqueta-referencia');
    const referenciaPago = document.getElementById('referencia_pago');

    // COMPROBAR QUE EXISTAN LOS ELEMENTOS
    if (
        !formaPago ||
        !contenedorReferencia ||
        !etiquetaReferencia ||
        !referenciaPago
    ) {
        return;
    }

    // ACTUALIZAR CAMPO SEGUN LA FORMA DE PAGO
    function actualizarReferencia() {

        const forma = formaPago.value;

        if (forma === 'transferencia') {

            // MOSTRAR FOLIO DE TRANSFERENCIA
            contenedorReferencia.hidden = false;
            etiquetaReferencia.textContent = 'Folio de la transferencia:';
            referenciaPago.placeholder = 'Ingresa el folio de la transferencia';
            referenciaPago.required = true;

        } else if (forma === 'tarjeta') {

            // MOSTRAR FOLIO DE TERMINAL O COMPROBANTE
            contenedorReferencia.hidden = false;
            etiquetaReferencia.textContent = 'Folio del comprobante o terminal:';
            referenciaPago.placeholder = 'Ingresa el folio de la operación';
            referenciaPago.required = true;

        } else {

            // EFECTIVO: NO REQUIERE REFERENCIA
            contenedorReferencia.hidden = true;
            referenciaPago.required = false;
            referenciaPago.value = '';

        }
    }

    // ACTUALIZAR CUANDO CAMBIE LA FORMA DE PAGO
    formaPago.addEventListener('change', actualizarReferencia);

    // ESTADO INICIAL DEL FORMULARIO
    actualizarReferencia();

});
