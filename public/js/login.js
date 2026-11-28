const password = document.getElementById('contraseña');
const boton = document.getElementById('mostrarPassword');

if (password && boton) {

    boton.addEventListener('click', function () {

        if (password.type === 'password') {
            password.type = 'text';
            boton.textContent = '🙈';
        } else {
            password.type = 'password';
            boton.textContent = '👁️';
        }

    });

}