
<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Completar registro — Bosque y Jardín</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@500;600&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>

<body class="pagina-inicio pagina-crear-cuenta">

    <!-- ========== ENCABEZADO OFICIAL ========== -->
    <header class="topbar">
        <div class="container-xl">
            <div class="topbar-contenido">

                <a href="/" class="brand">
                    <img src="{{ asset('storage/LOGOS/logo%20bosques%20y%20jardines.jpeg') }}"
                        alt="Logo Bosque y Jardín" class="logo-imagen">

                    <div class="brand-texto">
                        <span class="brand-title">Bosque y Jardín</span>
                        <span class="brand-sub">Motosierras "El Semáforo"</span>
                    </div>
                </a>

                <div class="search-box busqueda-productos">
                    <i class="bi bi-search"></i>

                    <input type="text" id="buscar-productos"
                        placeholder="Buscar productos, marcas, categorías..."
                        autocomplete="off">

                    <button type="button" aria-label="Buscar">
                        <i class="bi bi-search"></i>
                    </button>

                    <div id="resultados-busqueda" class="resultados-busqueda"></div>
                </div>

                <div class="topbar-accesos">
                    <a href="/login" class="top-link">
                        <i class="bi bi-person-fill"></i> Iniciar sesión
                    </a>
                </div>

            </div>
        </div>
    </header>

    <!-- ========== MENÚ OFICIAL ========== -->
    <nav class="mainnav">
        <div class="container-xl">
            <div class="mainnav-contenido">
                <ul class="nav-list">

                    <li>
                        <a href="/">
                            <i class="bi bi-house-door-fill"></i> Inicio
                        </a>
                    </li>

                    <li>
                        <a href="/productos">Productos</a>
                    </li>

                    <li>
                        <a href="/reportar-falla">Reportar falla</a>
                    </li>

                </ul>
            </div>
        </div>
    </nav>

    <!-- ========== BANNER ========== -->
    <section class="cc-hero">
        <div class="cc-hero-contenido">

            <p class="cc-eyebrow">Únete a nuestra comunidad</p>

            <h1>Completa tu registro</h1>

            <p class="cc-hero-texto">
                Tu cuenta de Google se ha verificado correctamente.
                Completa tus datos para comenzar a utilizar Bosque y Jardín.
            </p>

        </div>
    </section>

    <!-- ========== CONTENIDO ========== -->
    <main class="cc-pagina">
        <div class="cc-grid">

            <!-- FORMULARIO -->
            <section class="cc-form-card">

                <header class="cc-card-head">

                    <span class="cc-head-icon">
                        <i class="bi bi-person-plus-fill"></i>
                    </span>

                    <div>
                        <h2>Información personal</h2>
                        <p>Completa los datos para crear tu cuenta.</p>
                    </div>

                </header>

                @if ($errors->any())
                    <div class="cc-alerta-error">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="/crear-cuenta/google/completar">
                    @csrf

                    <div class="cc-row">

                        <div class="cc-field">
                            <label for="nombre">Nombre *</label>

                            <input type="text"
                                id="nombre"
                                name="nombre"
                                value="{{ old('nombre', $datos['nombre'] ?? '') }}"
                                placeholder="Ej. Juan"
                                maxlength="100"
                                required>
                        </div>

                        <div class="cc-field">
                            <label for="apellido">Apellido *</label>

                            <input type="text"
                                id="apellido"
                                name="apellido"
                                value="{{ old('apellido', $datos['apellido'] ?? '') }}"
                                placeholder="Ej. Pérez"
                                maxlength="100"
                                required>
                        </div>

                    </div>

                    <div class="cc-row">

                        <div class="cc-field">
                            <label for="correo">Correo electrónico *</label>

                            <input type="email"
                                id="correo"
                                value="{{ $datos['correo'] }}"
                                readonly>
                        </div>

                        <div class="cc-field">
                            <label for="telefono">
                                Teléfono <span class="cc-opt">(opcional)</span>
                            </label>

                            <input type="tel"
                                id="telefono"
                                name="telefono"
                                value="{{ old('telefono') }}"
                                placeholder="Ej. 963 123 4567"
                                maxlength="20">
                        </div>

                    </div>

                    <!-- TÉRMINOS Y PRIVACIDAD -->
                    <div class="cc-terms">

                        <label class="cc-check">

                            <input type="checkbox"
                                name="aceptar_terminos"
                                value="1"
                                required
                                @checked(old('aceptar_terminos'))>

                            <span class="cc-box"></span>

                            <span>
                                Acepto los
                                <a href="/terminos-condiciones" target="_blank">
                                    Términos y condiciones
                                </a>
                                y confirmo que he leído el
                                <a href="/politica-privacidad" target="_blank">
                                    Aviso de privacidad
                                </a>.
                            </span>

                        </label>

                    </div>

                    <!-- CREAR CUENTA -->
                    <button type="submit" class="cc-btn-main">
                        <i class="bi bi-person-plus"></i>
                        Crear mi cuenta
                    </button>

                    <p class="cc-login-link">
                        ¿Ya tienes una cuenta?
                        <a href="/login">Iniciar sesión</a>
                    </p>

                </form>

            </section>

            <!-- VENTAJAS -->
            <aside class="cc-aside">

                <span class="cc-aside-icon">
                    <i class="bi bi-flower2"></i>
                </span>

                <h2>Crea tu cuenta,<br>compra más fácil</h2>

                <p class="cc-aside-lead">
                    Regístrate para hacer tus pedidos, consultar su estado
                    y reportar fallas de tus equipos.
                </p>

                <ul class="cc-benefits">

                    <li>
                        <span class="cc-b-icon">
                            <i class="bi bi-cart3"></i>
                        </span>

                        <div>
                            <strong>Compra fácil</strong>
                            <span>
                                Agrega tus productos al carrito y realiza
                                tu pedido en pocos pasos.
                            </span>
                        </div>
                    </li>

                    <li>
                        <span class="cc-b-icon">
                            <i class="bi bi-box-seam"></i>
                        </span>

                        <div>
                            <strong>Consulta tus pedidos</strong>
                            <span>
                                Revisa el estado y el detalle de tus compras
                                cuando quieras.
                            </span>
                        </div>
                    </li>

                    <li>
                        <span class="cc-b-icon">
                            <i class="bi bi-tag"></i>
                        </span>

                        <div>
                            <strong>Aprovecha descuentos</strong>
                            <span>
                                Mira los precios con descuento directo
                                en tu carrito.
                            </span>
                        </div>
                    </li>

                    <li>
                        <span class="cc-b-icon">
                            <i class="bi bi-wrench"></i>
                        </span>

                        <div>
                            <strong>Reporta fallas</strong>
                            <span>
                                Cuéntanos qué le pasa a tu equipo y te damos
                                seguimiento.
                            </span>
                        </div>
                    </li>

                </ul>

                <div class="cc-slogan">
                    Juntos por un mundo más verde
                </div>

            </aside>

        </div>
    </main>

    <!-- ========== FOOTER OFICIAL ========== -->
    <footer class="footer">
        <div class="container-xl">
            <div class="footer-contenido">

                <div class="footer-marca">
                    <a href="/" class="foot-brand">

                        <img src="{{ asset('storage/LOGOS/logo%20bosques%20y%20jardines.jpeg') }}"
                            alt="Logo Bosque y Jardín" class="footer-logo">

                        <div class="brand-texto">
                            <span class="brand-title">Bosque y Jardín</span>
                            <span class="brand-sub">Motosierras "El Semáforo"</span>
                        </div>

                    </a>
                </div>

                <div class="footer-columna">
                    <h6>Enlaces rápidos</h6>

                    <ul>
                        <li><a href="/">Inicio</a></li>
                        <li><a href="/productos">Productos</a></li>
                        <li><a href="/productos">Categorías</a></li>
                    </ul>
                </div>

                <div class="footer-columna">
                    <h6>Información</h6>

                    <ul>
                        <li>
                            <a href="/terminos-condiciones">
                                Términos y condiciones de venta
                            </a>
                        </li>

                        <li>
                            <a href="/politica-privacidad">
                                Política de privacidad
                            </a>
                        </li>
                    </ul>
                </div>

            </div>

            <div class="footer-bottom">

                <span>
                    © 2026 Bosque y Jardín. Todos los derechos reservados.
                </span>

                <span>
                    <i class="bi bi-geo-alt-fill"></i>
                    Boulevard Norte No. 51-B, Col. Candelaria,
                    Comitán de Domínguez, Chiapas.
                </span>

            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/buscador-productos.js') }}"></script>

</body>

</html>
