document.addEventListener('DOMContentLoaded', function () {

    const modal = document.getElementById('modal-reporte');
    const cerrar = document.getElementById('cerrar-modal-reporte');
    const botones = document.querySelectorAll('.btn-ver-reporte');
    const estadoModal = document.getElementById('modal-estado');
    const guardarEstado = document.getElementById('guardar-estado-reporte');

    let idReporteActual = null;

    /* ========================================
       MODAL VER REPORTE
    ======================================== */

    function actualizarColorEstado() {

        estadoModal.classList.remove(
            'estado-pendiente',
            'estado-revision',
            'estado-atendido'
        );

        if (estadoModal.value === '1') {
            estadoModal.classList.add('estado-pendiente');

        } else if (estadoModal.value === '2') {
            estadoModal.classList.add('estado-revision');

        } else if (estadoModal.value === '3') {
            estadoModal.classList.add('estado-atendido');
        }
    }

    estadoModal.addEventListener('change', actualizarColorEstado);

    botones.forEach(function (boton) {

        boton.addEventListener('click', function () {

            idReporteActual = this.dataset.id;

            window.idReporteActual = idReporteActual;

            document.getElementById('modal-cliente').textContent =
                this.dataset.cliente;

            document.getElementById('modal-telefono').textContent =
                this.dataset.telefono;

            document.getElementById('modal-producto').textContent =
                this.dataset.producto;

            const imagenModal =
                document.getElementById('modal-imagen');

            if (this.dataset.imagen) {

                imagenModal.src = this.dataset.imagen;
                imagenModal.style.display = 'block';

            } else {

                imagenModal.src = '';
                imagenModal.style.display = 'none';
            }

            /* ========================================
               MOSTRAR FOTOGRAFÍAS DE LA FALLA
            ======================================== */

            const contenedorFotografias =
                document.getElementById('modal-fotografias');

            contenedorFotografias.innerHTML = '';
            contenedorFotografias.style.display = 'none';

            fetch('/reportes/' + idReporteActual + '/imagenes')
                .then(response => {

                    if (!response.ok) {
                        throw new Error('No se pudieron cargar las fotografías.');
                    }

                    return response.json();
                })
                .then(imagenes => {

                    if (imagenes.length > 0) {

                        contenedorFotografias.style.display = 'flex';

                        imagenes.forEach(imagen => {

                            const foto = document.createElement('img');

                            foto.src = imagen.url;
                            foto.alt = 'Fotografía de la falla';

                            contenedorFotografias.appendChild(foto);
                        });
                    }
                })
                .catch(error => {

                    console.error('Error al cargar las fotografías:', error);
                });

            document.getElementById('modal-descripcion').textContent =
                this.dataset.descripcion;

            document.getElementById('modal-fecha').textContent =
                this.dataset.fecha;

            if (this.dataset.estado === 'Pendiente') {

                estadoModal.value = '1';

            } else if (this.dataset.estado === 'En revisión') {

                estadoModal.value = '2';

            } else if (this.dataset.estado === 'Atendido') {

                estadoModal.value = '3';
            }

            actualizarColorEstado();

            modal.style.display = 'flex';
        });
    });


    /* ========================================
       CERRAR MODAL REPORTE
    ======================================== */

    cerrar.addEventListener('click', function () {

        modal.style.display = 'none';

    });

    modal.addEventListener('click', function (evento) {

        if (evento.target === modal) {

            modal.style.display = 'none';

        }

    });


    /* ========================================
       GUARDAR ESTADO DEL REPORTE
    ======================================== */

    guardarEstado.addEventListener('click', function () {

        if (!idReporteActual) {

            alert('No se pudo identificar el reporte.');

            return;
        }

        fetch('/reportes/estado', {

            method: 'POST',

            headers: {

                'Content-Type': 'application/json',

                'X-CSRF-TOKEN':
                    document
                        .querySelector('meta[name="csrf-token"]')
                        .getAttribute('content')
            },

            body: JSON.stringify({

                id_reporte: idReporteActual,

                id_estado: estadoModal.value

            })
        })

            .then(response => response.json())

            .then(data => {

                if (data.success) {

                    alert('Estado actualizado correctamente.');

                    modal.style.display = 'none';

                    window.location.reload();

                } else {

                    alert(
                        data.message ||
                        'No se pudo actualizar el estado.'
                    );
                }
            })

            .catch(error => {

                console.error(error);

                alert(
                    'Ocurrió un error al actualizar el estado.'
                );
            });
    });


    /* ========================================
       AGENDAR CITA DESDE REPORTE
    ======================================== */

    const botonAgendarCita =
        document.getElementById('agendar-cita-reporte');

    const modalAgendarCita =
        document.getElementById('modal-agendar-cita');

    const cerrarModalAgendarCita =
        document.getElementById('cerrar-modal-agendar-cita');

    const guardarCita =
        document.getElementById('guardar-cita');


    /* VERIFICAR ELEMENTOS */

    if (
        !botonAgendarCita ||
        !modalAgendarCita ||
        !cerrarModalAgendarCita ||
        !guardarCita
    ) {
        return;
    }


    /* ========================================
       ABRIR MODAL AGENDAR CITA
    ======================================== */

    botonAgendarCita.addEventListener('click', function () {

        if (!idReporteActual) {

            alert('No se pudo identificar el reporte.');

            return;
        }

        document.getElementById('cita-cliente').textContent =
            document.getElementById('modal-cliente').textContent;

        document.getElementById('cita-telefono').textContent =
            document.getElementById('modal-telefono').textContent;

        document.getElementById('cita-producto').textContent =
            document.getElementById('modal-producto').textContent;

        document.getElementById('cita-descripcion').textContent =
            document.getElementById('modal-descripcion').textContent;


        /* NO CERRAMOS EL MODAL DEL REPORTE */

        /* ABRIR MODAL DE AGENDAR CITA ENCIMA */

        modalAgendarCita.style.display = 'flex';

    });


    /* ========================================
       CERRAR MODAL AGENDAR CITA
    ======================================== */

    cerrarModalAgendarCita.addEventListener('click', function () {

        modalAgendarCita.style.display = 'none';

    });


    /* ========================================
       CERRAR AL HACER CLIC FUERA
    ======================================== */

    modalAgendarCita.addEventListener('click', function (evento) {

        if (evento.target === modalAgendarCita) {

            modalAgendarCita.style.display = 'none';

        }

    });


    /* ========================================
       GUARDAR CITA
    ======================================== */

    guardarCita.addEventListener('click', function () {

        const fecha =
            document.getElementById('cita-fecha').value;

        const hora =
            document.getElementById('cita-hora').value;


        /* VERIFICAR DATOS */

        if (!idReporteActual) {

            alert('No se pudo identificar el reporte.');

            return;
        }

        if (!fecha) {

            alert('Selecciona una fecha para la cita.');

            return;
        }

        if (!hora) {

            alert('Selecciona una hora para la cita.');

            return;
        }


        /* ENVIAR CITA */

        fetch('/citas/crear', {

            method: 'POST',

            headers: {

                'Content-Type': 'application/json',

                'X-CSRF-TOKEN':
                    document
                        .querySelector('meta[name="csrf-token"]')
                        .getAttribute('content')
            },

            body: JSON.stringify({

                id_reporte: idReporteActual,

                fecha: fecha,

                hora: hora

            })
        })

            .then(response => response.json())

            .then(data => {

                if (data.success) {

                    alert('Cita creada correctamente.');

                    modalAgendarCita.style.display = 'none';

                    document.getElementById('cita-fecha').value = '';

                    document.getElementById('cita-hora').value = '';

                    window.location.href = '/citas';

                } else {

                    alert(
                        data.message ||
                        'No se pudo crear la cita.'
                    );
                }
            })

            .catch(error => {

                console.error(error);

                alert(
                    'Ocurrió un error al crear la cita.'
                );
            });

    });

});
