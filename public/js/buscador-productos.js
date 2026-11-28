/* ========================================
BUSCADOR DE PRODUCTOS
======================================== */

const buscadorProductos = document.getElementById('buscar-productos');
const resultadosBusqueda = document.getElementById('resultados-busqueda');

if (buscadorProductos && resultadosBusqueda) {

    buscadorProductos.addEventListener('input', async function () {

        const texto = this.value.trim();

        resultadosBusqueda.innerHTML = '';

        if (texto === '') {
            resultadosBusqueda.style.display = 'none';
            return;
        }

        try {

            const respuesta = await fetch(
                `/buscar-productos?buscar=${encodeURIComponent(texto)}`
            );

            const sugerencias = await respuesta.json();


            /* SIN RESULTADOS */

            if (sugerencias.length === 0) {

                const sinResultados = document.createElement('div');

                sinResultados.className = 'sin-resultados-busqueda';

                sinResultados.textContent =
                    `No encontramos resultados para "${texto}".`;

                resultadosBusqueda.appendChild(sinResultados);

                resultadosBusqueda.style.display = 'block';

                return;
            }


            /* TÍTULO */

            const titulo = document.createElement('div');

            titulo.className = 'titulo-recomendaciones';

            titulo.textContent = 'Recomendaciones';

            resultadosBusqueda.appendChild(titulo);


            /* MOSTRAR SUGERENCIAS */

            sugerencias.forEach(sugerencia => {

                const enlace = document.createElement('a');

                enlace.href =
                    `/productos?buscar=${encodeURIComponent(sugerencia.buscar)}`;

                enlace.className = 'resultado-busqueda-item';


                /* TEXTO */

                const textoSugerencia = document.createElement('span');

                textoSugerencia.className =
                    'resultado-busqueda-nombre';

                textoSugerencia.textContent =
                    sugerencia.texto;


                /* TIPO */

                const tipoSugerencia = document.createElement('span');

                tipoSugerencia.className =
                    'resultado-busqueda-tipo';

                tipoSugerencia.textContent =
                    sugerencia.tipo === 'categoria'
                        ? 'Categoría'
                        : 'Producto';


                enlace.appendChild(textoSugerencia);

                enlace.appendChild(tipoSugerencia);

                resultadosBusqueda.appendChild(enlace);

            });


            resultadosBusqueda.style.display = 'block';

        } catch (error) {

            console.error(
                'Error al buscar productos:',
                error
            );

        }

    });


    /* CERRAR RESULTADOS AL HACER CLIC FUERA */

    document.addEventListener('click', function (evento) {

        if (!evento.target.closest('.busqueda-productos')) {

            resultadosBusqueda.style.display = 'none';

        }

    });

}