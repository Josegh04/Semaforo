// reporte.js

document.addEventListener("DOMContentLoaded", function () {

    const selectProducto = document.getElementById('id_producto');
    const contenedorImagen = document.getElementById('imagen-producto');
    const imagenProducto = document.getElementById('imagen-producto-img');

    if (!selectProducto) {
        return;
    }

    selectProducto.addEventListener('change', function () {

        const opcion = this.options[this.selectedIndex];
        const imagen = opcion.dataset.imagen;

        if (imagen) {

            imagenProducto.src = imagen;
            contenedorImagen.style.display = 'block';

        } else {

            imagenProducto.src = '';
            contenedorImagen.style.display = 'none';

        }

    });

});