document.addEventListener('DOMContentLoaded', function () {
    const buscador = document.getElementById('buscarProducto');
    const filas = document.querySelectorAll('.tabla-inventario tbody tr');

    if (!buscador) {
        return;
    }

    buscador.addEventListener('input', function () {
        const texto = this.value.toLocaleLowerCase('es').trim();

        filas.forEach(function (fila) {
            const contenido = fila.textContent.toLocaleLowerCase('es');

            fila.style.display = contenido.includes(texto) ? '' : 'none';
        });
    });
});
