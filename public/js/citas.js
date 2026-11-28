document.addEventListener('DOMContentLoaded', function () {

    /* ========================================
       MODAL VER CITA
    ======================================== */

    const modalCita =
        document.getElementById('modal-cita');

    const cerrarModalCita =
        document.getElementById('cerrar-modal-cita');

    const botonesVerCita =
        document.querySelectorAll('.btn-ver-cita');

    const guardarEstadoCita =
        document.getElementById('guardar-estado-cita');


    /* VERIFICAR ELEMENTOS */

    if (
        !modalCita ||
        !cerrarModalCita ||
        !guardarEstadoCita
    ) {
        console.error('No se encontraron los elementos del modal de citas.');
        return;
    }


    /* ========================================
       ABRIR MODAL
    ======================================== */

    botonesVerCita.forEach(function (boton) {

        boton.addEventListener('click', function () {

            window.idCitaActual = this.dataset.id;

            document.getElementById(
                'modal-cita-cliente'
            ).textContent = this.dataset.cliente;

            document.getElementById(
                'modal-cita-telefono'
            ).textContent = this.dataset.telefono;

            document.getElementById(
                'modal-cita-fecha'
            ).textContent = this.dataset.fecha;

            document.getElementById(
                'modal-cita-hora'
            ).textContent = this.dataset.hora;

            document.getElementById(
                'modal-cita-empleado'
            ).textContent = this.dataset.empleado;


            /* ========================================
               MOSTRAR ESTADO ACTUAL
            ======================================== */

            document.getElementById(
                'modal-cita-estado'
            ).value = this.dataset.estado;


            /* ABRIR MODAL */

            modalCita.style.display = 'flex';

        });

    });


    /* ========================================
       CERRAR MODAL
    ======================================== */

    cerrarModalCita.addEventListener('click', function () {

        modalCita.style.display = 'none';

    });


    /* ========================================
       CERRAR AL HACER CLIC FUERA
    ======================================== */

    modalCita.addEventListener('click', function (evento) {

        if (evento.target === modalCita) {

            modalCita.style.display = 'none';

        }

    });


    /* ========================================
       GUARDAR ESTADO DE CITA
    ======================================== */

    guardarEstadoCita.addEventListener('click', function () {

        const idCita =
            window.idCitaActual;

        const estado =
            document.getElementById(
                'modal-cita-estado'
            ).value;


        /* VERIFICAR CITA */

        if (!idCita) {

            alert('No se pudo identificar la cita.');

            return;
        }


        /* ENVIAR CAMBIO */

        fetch('/citas/estado', {

            method: 'POST',

            headers: {

                'Content-Type': 'application/json',

                'Accept': 'application/json',

                'X-CSRF-TOKEN':
                    document
                        .querySelector(
                            'meta[name="csrf-token"]'
                        )
                        .getAttribute('content')
            },

            body: JSON.stringify({

                id_cita: idCita,

                id_estado: estado

            })

        })

            .then(async function (response) {

                const data = await response.json();

                if (!response.ok) {

                    throw new Error(
                        data.message ||
                        'No se pudo actualizar el estado.'
                    );
                }

                return data;

            })

            .then(function (data) {

                if (data.success) {
                    modalCita.style.display = 'none';

                    const notificacion = document.createElement('div');
                    notificacion.className = 'ci-notificacion';
                    notificacion.textContent = '¡Estado de la cita actualizado correctamente!';

                    document.body.appendChild(notificacion);

                    setTimeout(function () {
                        notificacion.classList.add('ci-notificacion-ocultar');
                    }, 2500);

                    setTimeout(function () {
                        window.location.reload();
                    }, 3000);
                } else {

                    alert(
                        data.message ||
                        'No se pudo actualizar el estado.'
                    );

                }

            })

            .catch(function (error) {

                console.error(error);

                alert(
                    error.message ||
                    'Ocurrió un error al actualizar el estado.'
                );

            });

    });

});