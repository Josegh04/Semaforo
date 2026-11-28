document.addEventListener('DOMContentLoaded', function () {

    /* ========================================
       ATRIBUTOS DEL PRODUCTO
    ========================================= */

    const contenedorAtributos =
        document.getElementById('contenedor-atributos');

    const listaAtributos =
        document.getElementById('lista-atributos');

    const selectorCategoria =
        document.getElementById('id_categoria');


    /* ========================================
       VERIFICAR ELEMENTOS
    ========================================= */

    if (
        !contenedorAtributos ||
        !listaAtributos ||
        !selectorCategoria
    ) {
        return;
    }


    /* ========================================
       OBTENER ATRIBUTOS DESDE BLADE
    ========================================= */

    let atributosPorCategoria = {};

    try {

        atributosPorCategoria =
            JSON.parse(
                contenedorAtributos.dataset.atributos || '{}'
            );

    } catch (error) {

        console.error(
            'No se pudieron cargar los atributos:',
            error
        );

        return;
    }


    /* ========================================
       MOSTRAR ATRIBUTOS
    ========================================= */

    function mostrarAtributos() {

        const idCategoria =
            selectorCategoria.value;


        /* Limpiar campos anteriores */

        listaAtributos.innerHTML = '';


        /* Buscar atributos de la categoría */

        const atributos =
            atributosPorCategoria[idCategoria];


        /* Si no hay atributos */

        if (
            !atributos ||
            atributos.length === 0
        ) {

            contenedorAtributos.style.display =
                'none';

            return;
        }


        /* ========================================
           CREAR CAMPOS
        ========================================= */

        atributos.forEach(function (atributo) {

            const grupo =
                document.createElement('div');

            grupo.className =
                'form-group';


            /* Etiqueta */

            const etiqueta =
                document.createElement('label');

            etiqueta.textContent =
                atributo.nombre_atributo;


            /* Campo */

            const campo =
                document.createElement('input');

            campo.type =
                'text';

            campo.name =
                `atributos[${atributo.id_atributo}]`;

            campo.placeholder =
                `Escribe ${atributo.nombre_atributo.toLowerCase()}`;


            /* Agregar al grupo */

            grupo.appendChild(etiqueta);

            grupo.appendChild(campo);


            /* Agregar a la lista */

            listaAtributos.appendChild(grupo);

        });


        /* Mostrar sección */

        contenedorAtributos.style.display =
            'block';

    }


    /* ========================================
    CUANDO CAMBIA LA CATEGORÍA
    ========================================= */

    selectorCategoria.addEventListener(
        'change',
        mostrarAtributos
    );


    /* ========================================
    MOSTRAR AL CARGAR LA PÁGINA
    ========================================= */

    mostrarAtributos();

});