
document.addEventListener('DOMContentLoaded', function () {

    /* ========================================
       AGREGAR PRODUCTOS A LA VENTA
    ======================================== */

    const formularios = document.querySelectorAll('.form-agregar-venta');

    formularios.forEach(function (formulario) {

        formulario.addEventListener('submit', async function (evento) {

            evento.preventDefault();

            const url = formulario.action;
            const datos = new FormData(formulario);
            const boton = formulario.querySelector('button[type="submit"]');

            if (boton) {
                boton.disabled = true;
            }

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

                    mostrarAvisoVenta(resultado.cantidad_venta);

                } else {

                    alert(resultado.message || 'No se pudo agregar el producto.');

                }

            } catch (error) {

                console.error(error);

                alert('Ocurrió un error al agregar el producto.');

            } finally {

                if (boton) {
                    boton.disabled = false;
                }

            }

        });

    });


    /* ========================================
       ELIMINAR PRODUCTOS DE LA VENTA
    ======================================== */

    const formulariosEliminar = document.querySelectorAll('.form-eliminar-venta');

    formulariosEliminar.forEach(function (formulario) {

        formulario.addEventListener('submit', async function (evento) {

            evento.preventDefault();

            if (!confirm('¿Deseas quitar este producto de la venta?')) {
                return;
            }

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

                if (respuesta.ok && resultado.success) {
                    location.reload();
                } else {
                    alert(resultado.message || 'No se pudo quitar el producto.');
                }

            } catch (error) {

                console.error(error);
                alert('Ocurrió un error al quitar el producto.');

            }

        });

    });


    /* ========================================
       CAMBIAR CANTIDAD DE PRODUCTOS
    ======================================== */

    const botonesCantidad = document.querySelectorAll('.btn-cantidad-venta');

    botonesCantidad.forEach(function (boton) {

        boton.addEventListener('click', async function () {

            const fila = boton.closest('.fila-venta');
            const input = fila.querySelector('.cantidad-venta');

            const id = fila.dataset.id;
            const precioUnitario = parseFloat(fila.dataset.precioUnitario);

            const cantidadAnterior = parseInt(input.value);
            const cambio = parseInt(boton.dataset.cambio);

            const nuevaCantidad = cantidadAnterior + cambio;
            const minimo = parseInt(input.min);
            const maximo = parseInt(input.max);

            if (nuevaCantidad < minimo || nuevaCantidad > maximo) {
                return;
            }

            boton.disabled = true;

            try {

                const datos = new FormData();
                datos.append('cantidad', nuevaCantidad);
                datos.append('_token', document.querySelector('input[name="_token"]').value);

                const respuesta = await fetch(`/venta/actualizar/${id}`, {
                    method: 'POST',
                    body: datos,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                const resultado = await respuesta.json();

                if (respuesta.ok && resultado.success) {

                    input.value = resultado.cantidad;

                    // ACTUALIZAR SUBTOTAL
                    const subtotal = precioUnitario * resultado.cantidad;

                    fila.querySelector('.subtotal-venta').textContent =
                        '$' + subtotal.toLocaleString('es-MX', {
                            minimumFractionDigits: 2,
                            maximumFractionDigits: 2
                        });

                    // ACTUALIZAR TOTAL
                    let total = 0;

                    document.querySelectorAll('.fila-venta').forEach(function (filaActual) {

                        const precio = parseFloat(filaActual.dataset.precioUnitario);
                        const cantidad = parseInt(filaActual.querySelector('.cantidad-venta').value);

                        total += precio * cantidad;

                    });

                    document.getElementById('total-venta').textContent =
                        '$' + total.toLocaleString('es-MX', {
                            minimumFractionDigits: 2,
                            maximumFractionDigits: 2
                        });

                } else {

                    alert(resultado.message || 'No se pudo actualizar la cantidad.');

                }

            } catch (error) {

                console.error(error);
                alert('Ocurrió un error al actualizar la cantidad.');

            } finally {

                boton.disabled = false;

            }

        });

    });

});
/* ========================================
FORMA DE PAGO DE LA VENTA
======================================== */

const formaPago = document.getElementById('forma_pago');
const contenedorReferencia = document.getElementById('contenedor-referencia');
const referenciaPago = document.getElementById('referencia_pago');

if (formaPago && contenedorReferencia && referenciaPago) {

    formaPago.addEventListener('change', function () {

        if (formaPago.value === 'transferencia') {

            contenedorReferencia.hidden = false;
            referenciaPago.required = true;

        } else {

            contenedorReferencia.hidden = true;
            referenciaPago.required = false;
            referenciaPago.value = '';

        }

    });

}
/* ========================================
MOSTRAR AVISO DE VENTA
======================================== */

function mostrarAvisoVenta(cantidadVenta) {

    let aviso = document.getElementById('aviso-venta');

    if (!aviso) {

        aviso = document.createElement('div');

        aviso.id = 'aviso-venta';

        aviso.innerHTML = `
            <div class="aviso-carrito-contenido">

                <button
                    type="button"
                    class="aviso-carrito-cerrar"
                    onclick="cerrarAvisoVenta()"
                >
                    ×
                </button>

                <div class="aviso-carrito-titulo">
                    🛒 Añadido a la venta
                </div>

                <div class="aviso-carrito-mensaje">
                    Tienes <strong>${cantidadVenta}</strong>
                    ${cantidadVenta === 1 ? 'artículo' : 'artículos'} en tu venta.
                </div>

                <div class="aviso-carrito-acciones">

                    <button
                        type="button"
                        class="btn"
                        onclick="cerrarAvisoVenta()"
                    >
                        Continuar agregando
                    </button>

                    <a href="/venta" class="btn">
                        Ver venta
                    </a>

                </div>

            </div>
        `;

        document.body.appendChild(aviso);

    }

    const mensaje = aviso.querySelector('.aviso-carrito-mensaje');

    mensaje.innerHTML = `
        Tienes <strong>${cantidadVenta}</strong>
        ${cantidadVenta === 1 ? 'artículo' : 'artículos'} en tu venta.
    `;

    aviso.classList.add('mostrar');

}


/* ========================================
   CERRAR AVISO
======================================== */

function cerrarAvisoVenta() {

    const aviso = document.getElementById('aviso-venta');

    if (aviso) {
        aviso.classList.remove('mostrar');
    }

}
