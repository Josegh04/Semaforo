
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Completar registro | Bosque y Jardín</title>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>

<body>

    <main class="cc-contenedor">
        <section class="cc-formulario">

            <h1>Completa tu registro</h1>

            <p>
                Tu cuenta de Google se ha verificado correctamente.
                Solo necesitamos completar algunos datos para crear tu cuenta.
            </p>

            <form action="{{ url('/crear-cuenta/google/completar') }}" method="POST">
                @csrf

                <div class="cc-campo">
                    <label for="nombre">Nombre</label>
                    <input
                        type="text"
                        id="nombre"
                        name="nombre"
                        value="{{ old('nombre', $datos['nombre'] ?? '') }}"
                        maxlength="100"
                        required
                    >
                    @error('nombre')
                        <small>{{ $message }}</small>
                    @enderror
                </div>

                <div class="cc-campo">
                    <label for="apellido">Apellido</label>
                    <input
                        type="text"
                        id="apellido"
                        name="apellido"
                        value="{{ old('apellido', $datos['apellido'] ?? '') }}"
                        maxlength="100"
                        required
                    >
                    @error('apellido')
                        <small>{{ $message }}</small>
                    @enderror
                </div>

                <div class="cc-campo">
                    <label for="correo">Correo electrónico</label>
                    <input
                        type="email"
                        id="correo"
                        value="{{ $datos['correo'] }}"
                        readonly
                    >
                </div>

                <div class="cc-campo">
                    <label for="telefono">Teléfono (opcional)</label>
                    <input
                        type="tel"
                        id="telefono"
                        name="telefono"
                        value="{{ old('telefono') }}"
                        maxlength="20"
                    >
                    @error('telefono')
                        <small>{{ $message }}</small>
                    @enderror
                </div>

                <div class="cc-terminos">
                    <label>
                        <input
                            type="checkbox"
                            name="aceptar_terminos"
                            value="1"
                            {{ old('aceptar_terminos') ? 'checked' : '' }}
                            required
                        >
                        Acepto los
                        <a href="{{ url('/terminos') }}" target="_blank">
                            términos y condiciones
                        </a>
                        y el
                        <a href="{{ url('/privacidad') }}" target="_blank">
                            aviso de privacidad
                        </a>.
                    </label>

                    @error('aceptar_terminos')
                        <small>{{ $message }}</small>
                    @enderror
                </div>

                <button type="submit" class="cc-boton">
                    Crear mi cuenta
                </button>

            </form>

        </section>
    </main>

</body>
</html>
