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
            const ivaPorcentaje = parseFloat(fila.dataset.ivaPorcentaje) || 0;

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
                    const subtotal = Math.round(
                        precioUnitario * resultado.cantidad * 100
                    ) / 100;

                    // CALCULAR IVA
                    const iva = Math.round(
                        subtotal * (ivaPorcentaje / 100) * 100
                    ) / 100;

                    // CALCULAR TOTAL DEL PRODUCTO
                    const totalProducto = subtotal + iva;

                    // MOSTRAR SUBTOTAL
                    fila.querySelector('.subtotal-venta').textContent =
                        '$' + subtotal.toLocaleString('es-MX', {
                            minimumFractionDigits: 2,
                            maximumFractionDigits: 2
                        });

                    // MOSTRAR IVA
                    fila.querySelector('.iva-venta').innerHTML =
                        ivaPorcentaje + ' %<br>$' +
                        iva.toLocaleString('es-MX', {
                            minimumFractionDigits: 2,
                            maximumFractionDigits: 2
                        });

                    // MOSTRAR TOTAL DEL PRODUCTO
                    fila.querySelector('.total-producto-venta').textContent =
                        '$' + totalProducto.toLocaleString('es-MX', {
                            minimumFractionDigits: 2,
                            maximumFractionDigits: 2
                        });

                    // RECALCULAR RESUMEN GENERAL
                    let subtotalGeneral = 0;
                    let ivaGeneral = 0;
                    let totalGeneral = 0;

                    document.querySelectorAll('.fila-venta').forEach(function (filaActual) {

                        const precio = parseFloat(filaActual.dataset.precioUnitario);
                        const ivaPorcentajeActual =
                            parseFloat(filaActual.dataset.ivaPorcentaje) || 0;

                        const cantidad = parseInt(
                            filaActual.querySelector('.cantidad-venta').value
                        );

                        const subtotalActual = Math.round(
                            precio * cantidad * 100
                        ) / 100;

                        const ivaActual = Math.round(
                            subtotalActual * (ivaPorcentajeActual / 100) * 100
                        ) / 100;

                        subtotalGeneral += subtotalActual;
                        ivaGeneral += ivaActual;
                        totalGeneral += subtotalActual + ivaActual;

                    });

                    // ACTUALIZAR SUBTOTAL GENERAL
                    document.getElementById('subtotal-venta').textContent =
                        '$' + subtotalGeneral.toLocaleString('es-MX', {
                            minimumFractionDigits: 2,
                            maximumFractionDigits: 2
                        });

                    // ACTUALIZAR IVA GENERAL
                    document.getElementById('iva-venta').textContent =
                        '$' + ivaGeneral.toLocaleString('es-MX', {
                            minimumFractionDigits: 2,
                            maximumFractionDigits: 2
                        });

                    // ACTUALIZAR TOTAL GENERAL
                    document.getElementById('total-venta').textContent =
                        '$' + totalGeneral.toLocaleString('es-MX', {
                            minimumFractionDigits: 2,
                            maximumFractionDigits: 2
                        });
                    actualizarCambio();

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
const contenedorEfectivo = document.getElementById('contenedor-efectivo');
const efectivoRecibido = document.getElementById('efectivo_recibido');
const mensajeCambio = document.getElementById('mensaje-cambio');
const cambioCalculado = document.getElementById('cambio-calculado');

function actualizarCambio() {
    if (!efectivoRecibido || !mensajeCambio || !cambioCalculado) {
        return;
    }
    const totalTexto = document.getElementById('total-venta')?.textContent || '0';
    const totalVenta = parseFloat(totalTexto.replace(/[^0-9.-]/g, '')) || 0;
    const efectivo = parseFloat(efectivoRecibido.value);
    if (efectivoRecibido.value === '' || isNaN(efectivo) || efectivo < totalVenta) {
        mensajeCambio.hidden = true;
        return;
    }
    const cambio = Math.round((efectivo - totalVenta) * 100) / 100;
    cambioCalculado.textContent = '$' + cambio.toLocaleString('es-MX', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    });
    mensajeCambio.hidden = false;
}
if (formaPago) {
    formaPago.addEventListener('change', function () {
        if (formaPago.value === 'transferencia') {
            if (contenedorReferencia) {
                contenedorReferencia.hidden = false;
            }
            if (referenciaPago) {
                referenciaPago.required = true;
            }
            if (contenedorEfectivo) {
                contenedorEfectivo.hidden = true;
            }
            if (efectivoRecibido) {
                efectivoRecibido.required = false;
                efectivoRecibido.value = '';
            }
            if (mensajeCambio) {
                mensajeCambio.hidden = true;
            }
        } else if (formaPago.value === 'efectivo') {
            if (contenedorReferencia) {
                contenedorReferencia.hidden = true;
            }
            if (referenciaPago) {
                referenciaPago.required = false;
                referenciaPago.value = '';
            }
            if (contenedorEfectivo) {
                contenedorEfectivo.hidden = false;
            }
            if (efectivoRecibido) {
                efectivoRecibido.required = true;
            }
            actualizarCambio();
        } else {
            if (contenedorReferencia) {
                contenedorReferencia.hidden = true;
            }
            if (referenciaPago) {
                referenciaPago.required = false;
                referenciaPago.value = '';
            }
            if (contenedorEfectivo) {
                contenedorEfectivo.hidden = true;
            }
            if (efectivoRecibido) {
                efectivoRecibido.required = false;
                efectivoRecibido.value = '';
            }
            if (mensajeCambio) {
                mensajeCambio.hidden = true;
            }
        }
    });
}
if (efectivoRecibido) {
    efectivoRecibido.addEventListener('input', actualizarCambio);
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
