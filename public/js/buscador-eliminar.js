document.addEventListener('DOMContentLoaded', function () {

    // ========================================
    // BUSCADOR DE PRODUCTOS
    // ========================================

    const buscador = document.getElementById('buscarProductoEliminar');
    const filas = document.querySelectorAll('.fila-producto-eliminar');
    const mensaje = document.getElementById('sinResultadosEliminar');

    if (buscador) {
        buscador.addEventListener('input', function () {

            const texto = this.value.toLocaleLowerCase('es').trim();
            let encontrados = 0;

            filas.forEach(function (fila) {

                const contenido = (
                    fila.textContent + ' ' + (fila.dataset.busqueda || '')
                ).toLocaleLowerCase('es');

                const coincide = contenido.includes(texto);

                fila.style.display = coincide ? '' : 'none';

                if (coincide) {
                    encontrados++;
                }
            });

            if (mensaje) {
                mensaje.style.display = encontrados === 0 ? 'block' : 'none';
            }
        });
    }


    // ========================================
    // CONFIRMAR ELIMINACIÓN CON BOOTSTRAP
    // ========================================

    const modalElemento = document.getElementById('modalEliminarProducto');
    const formulario = document.getElementById('formEliminarProducto');
    const nombreProducto = document.getElementById('nombreProductoEliminar');

    if (!modalElemento || !formulario || !nombreProducto) {
        return;
    }

    const modalEliminar = new bootstrap.Modal(modalElemento);

    const botonesEliminar = document.querySelectorAll('.btn-abrir-eliminar');

    botonesEliminar.forEach(function (boton) {

        boton.addEventListener('click', function () {

            const idProducto = this.dataset.id;
            const nombre = this.dataset.nombre;

            nombreProducto.textContent = nombre;

            formulario.action = '/inventario/eliminar/' + idProducto;

            modalEliminar.show();
        });
    });

});
