document.addEventListener('DOMContentLoaded', function () {

/* ========================================
ATRIBUTOS DEL PRODUCTO - EDITAR
========================================= */

const contenedorAtributos =
    document.getElementById('contenedor-atributos');

const listaAtributos =
    document.getElementById('lista-atributos');

const selectorCategoria =
    document.getElementById('selectCategoria');


if (
    !contenedorAtributos ||
    !listaAtributos ||
    !selectorCategoria
) {
    return;
}


/* ========================================
CARGAR DATOS
========================================= */

let atributosPorCategoria = {};

let valoresProducto = {};


try {

    atributosPorCategoria =
        JSON.parse(
            contenedorAtributos.dataset.atributos || '{}'
        );


    const valores =
        JSON.parse(
            contenedorAtributos.dataset.valores || '[]'
        );


    valores.forEach(function (item) {

        valoresProducto[item.id_atributo] =
            item.valor;

    });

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


    listaAtributos.innerHTML = '';


    const atributos =
        atributosPorCategoria[idCategoria];


    if (
        !atributos ||
        atributos.length === 0
    ) {

        contenedorAtributos.style.display =
            'none';

        return;
    }


    atributos.forEach(function (atributo) {

        const grupo =
            document.createElement('div');

        grupo.className =
            'form-group';


        const etiqueta =
            document.createElement('label');

        etiqueta.textContent =
            atributo.nombre_atributo;


        const campo =
            document.createElement('input');

        campo.type =
            'text';

        campo.name =
            `atributos[${atributo.id_atributo}]`;

        campo.placeholder =
            `Escribe ${atributo.nombre_atributo.toLowerCase()}`;


        /* ========================================
        CARGAR VALOR ACTUAL
        ========================================= */

        if (
            valoresProducto[
                atributo.id_atributo
            ] !== undefined
        ) {

            campo.value =
                valoresProducto[
                    atributo.id_atributo
                ];

        }


        grupo.appendChild(etiqueta);

        grupo.appendChild(campo);

        listaAtributos.appendChild(grupo);

    });


    contenedorAtributos.style.display =
        'block';

}


/* ========================================
CAMBIAR CATEGORÍA
========================================= */

selectorCategoria.addEventListener(
    'change',
    mostrarAtributos
);


/* ========================================
MOSTRAR AL CARGAR
========================================= */

mostrarAtributos();


});
