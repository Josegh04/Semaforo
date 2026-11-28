document.getElementById('formCategoria').addEventListener('submit', function(e) {
    e.preventDefault(); // Evita que la página se recargue

    let formData = new FormData(this);
    let errorP = document.getElementById('mensajeError');
    let exitoP = document.getElementById('mensajeExito');

    fetch('/categorias/agregar', {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.error) {
            // Si hay error (como categoría duplicada), lo mostramos
            errorP.textContent = data.error;
            errorP.style.display = 'block';
            exitoP.style.display = 'none';
            
            // OPCIONAL: Si quieres que se borre el texto tras el error, 
            // puedes poner this.reset() aquí, pero normalmente se deja 
            // para que el usuario corrija el nombre.
        } else {
            // Si tuvo éxito
            exitoP.textContent = data.success;
            exitoP.style.display = 'block';
            errorP.style.display = 'none';
            
            // Limpiar el formulario y recargar la página
            setTimeout(() => {
                this.reset();
                cerrarModalCategoria();
                location.reload(); 
            }, 1500);
        }
    })
    .catch(err => {
        console.error("Error en la petición:", err);
    });
});

function abrirModalCategoria() {
    document.getElementById('modalCategoria').style.display = 'flex';
}

function cerrarModalCategoria() {
    // 1. Escondemos el modal
    document.getElementById('modalCategoria').style.display = 'none';
    
    // 2. Escondemos los mensajes de alerta
    document.getElementById('mensajeError').style.display = 'none';
    document.getElementById('mensajeExito').style.display = 'none';

    // 3. LIMPIEZA: Borra cualquier texto que se haya quedado escrito en el input
    document.getElementById('formCategoria').reset();
}