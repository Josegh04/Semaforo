document.addEventListener('DOMContentLoaded', function () {

    /* AGREGAR AL CARRITO */

    const formularios = document.querySelectorAll('.form-agregar-carrito');

    formularios.forEach(function (formulario) {

        formulario.addEventListener('submit', async function (evento) {

            evento.preventDefault();

            const url = formulario.action;
            const datos = new FormData(formulario);

            try {

                const respuesta = await fetch(url, {
                    method: 'POST',
                    body: datos,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                const resultado = await respuesta.json();


                if (resultado.success) {

                    // ACTUALIZAR CONTADOR DEL MENÚ
                    const contador = document.querySelector('.cart-badge');

                    if (contador) {
                        contador.textContent = resultado.cantidad_carrito;
                    }

                    // MOSTRAR AVISO
                    mostrarAvisoCarrito(resultado.cantidad_carrito);

                } else {


                    alert('No se pudo agregar el producto.');

                }

            } catch (error) {

                console.error(error);

                alert('Ocurrió un error al agregar el producto.');

            }

        });

    });

});

/* MOSTRAR AVISO DEL CARRITO */

function mostrarAvisoCarrito(cantidadCarrito) {

    let aviso = document.getElementById('aviso-carrito');

    if (!aviso) {

        aviso = document.createElement('div');

        aviso.id = 'aviso-carrito';

        aviso.innerHTML = `
            <div class="aviso-carrito-contenido">

                <button
                    type="button"
                    class="aviso-carrito-cerrar"
                    onclick="cerrarAvisoCarrito()"
                >
                    ×
                </button>

                <div class="aviso-carrito-titulo">
                    🛒 Añadido al carrito
                </div>


                <div class="aviso-carrito-mensaje">
                    Tienes <strong>${cantidadCarrito}</strong> ${cantidadCarrito === 1 ? 'artículo' : 'artículos'} en tu carrito.
                </div>


                <div class="aviso-carrito-acciones">

                    <button
                        type="button"
                        class="btn"
                        onclick="cerrarAvisoCarrito()"
                    >
                        Continuar comprando
                    </button>

                    <a
                        href="/carrito"
                        class="btn"
                    >
                        Ver carrito
                    </a>

                </div>

            </div>
        `;

        document.body.appendChild(aviso);

    }

    // ACTUALIZAR EL MENSAJE CADA VEZ QUE SE AGREGA
    const mensaje = aviso.querySelector('.aviso-carrito-mensaje');

    if (mensaje) {
        mensaje.innerHTML = `Tienes <strong>${cantidadCarrito}</strong> ${Number(cantidadCarrito) === 1 ? 'artículo' : 'artículos'} en tu carrito.`;
    }

    aviso.classList.add('mostrar');

}


/* CERRAR AVISO */

function cerrarAvisoCarrito() {

    const aviso = document.getElementById('aviso-carrito');

    if (aviso) {

        aviso.classList.remove('mostrar');

    }

}

/* CAMBIAR CANTIDAD DEL PRODUCTO */

function cambiarCantidad(cambio) {

    const input = document.getElementById('cantidad');

    if (!input) {
        return;
    }

    const minimo = parseInt(input.min);
    const maximo = parseInt(input.max);
    const actual = parseInt(input.value);

    let nuevaCantidad = actual + cambio;

    if (nuevaCantidad < minimo) {
        nuevaCantidad = minimo;
    }

    if (nuevaCantidad > maximo) {
        nuevaCantidad = maximo;
    }

    input.value = nuevaCantidad;
}

