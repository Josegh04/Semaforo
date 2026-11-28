
/* ========================================
   FILTRO DE PRECIO CON DOS CONTROLES
======================================== */

document.addEventListener('DOMContentLoaded', function () {

    const contenedor = document.getElementById('rango-precio');

    if (!contenedor) return;

    const rangoMin = document.getElementById('rango-min');
    const rangoMax = document.getElementById('rango-max');

    const campoMin = document.getElementById('precio-min');
    const campoMax = document.getElementById('precio-max');

    const seleccion = document.getElementById('rango-seleccion');

    const textoMin = document.getElementById('texto-precio-min');
    const textoMax = document.getElementById('texto-precio-max');

    const formulario = contenedor.closest('form');

    const minimoGeneral = 10;
    const maximoGeneral = 50000;

    // Comprobar que existan todos los elementos necesarios
    if (
        !rangoMin || !rangoMax ||
        !campoMin || !campoMax ||
        !seleccion || !textoMin || !textoMax
    ) {
        return;
    }

    // Formato de precios
    function formatoPrecio(valor) {
        return '$' + Math.round(valor).toLocaleString('es-MX');
    }

    // Actualizar la barra y los precios mostrados
    function actualizarBarra() {

        const minimo = Number(rangoMin.value);
        const maximo = Number(rangoMax.value);

        const diferencia = maximoGeneral - minimoGeneral;

        const porcentajeMin =
            ((minimo - minimoGeneral) / diferencia) * 100;

        const porcentajeMax =
            ((maximo - minimoGeneral) / diferencia) * 100;

        seleccion.style.left = porcentajeMin + '%';

        seleccion.style.width =
            (porcentajeMax - porcentajeMin) + '%';

        textoMin.textContent = formatoPrecio(minimo);
        textoMax.textContent = formatoPrecio(maximo);

        campoMin.value = minimo;
        campoMax.value = maximo;
    }

    // Evitar que el mínimo supere al máximo
    function limitarValores(origen) {

        let minimo = Number(rangoMin.value);
        let maximo = Number(rangoMax.value);

        if (minimo > maximo) {

            if (origen === 'min') {
                minimo = maximo;
                rangoMin.value = minimo;
            } else {
                maximo = minimo;
                rangoMax.value = maximo;
            }
        }

        actualizarBarra();
    }

    // Movimiento del precio mínimo
    rangoMin.addEventListener('input', function () {
        limitarValores('min');
    });

    // Movimiento del precio máximo
    rangoMax.addEventListener('input', function () {
        limitarValores('max');
    });

    // Aplicar el filtro cuando se termina de mover una bolita
    function aplicarFiltroAutomaticamente() {

        actualizarBarra();

        if (formulario) {
            formulario.requestSubmit();
        }
    }

    rangoMin.addEventListener('change', aplicarFiltroAutomaticamente);
    rangoMax.addEventListener('change', aplicarFiltroAutomaticamente);

    // Mostrar los valores iniciales
    actualizarBarra();

});
