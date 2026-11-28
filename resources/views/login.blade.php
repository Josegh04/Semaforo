<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Iniciar sesión — Bosque y Jardín</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@500;600&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>

<body class="pagina-inicio pagina-login">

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
                        placeholder="Buscar productos, marcas, categorías..." autocomplete="off">
                    <button type="button" aria-label="Buscar"><i class="bi bi-search"></i></button>
                    <div id="resultados-busqueda" class="resultados-busqueda"></div>
                </div>

                <div class="topbar-accesos">
                    @if (session('tipo_usuario') === 'cliente')
                    <span class="usuario-saludo">Hola, {{ session('cliente_nombre') }}</span>
                    <a href="/carrito" class="cart-wrap" aria-label="Carrito">
                        <i class="bi bi-cart3"></i>
                        <span class="cart-badge">{{ $cantidadCarrito ?? 0 }}</span>
                    </a>
                    <form method="POST" action="/logout">
                        @csrf
                        <button type="submit" class="top-logout">Cerrar sesión</button>
                    </form>
                    @elseif (session('tipo_usuario') === 'empleado')
                    <span class="usuario-saludo">Hola, {{ session('empleado_nombre') }}</span>
                    <form method="POST" action="/logout">
                        @csrf
                        <button type="submit" class="top-logout">Cerrar sesión</button>
                    </form>
                    @else
                    <a href="/login" class="top-link">
                        <i class="bi bi-person-fill"></i> Iniciar sesión
                    </a>
                    @endif
                </div>

            </div>
        </div>
    </header>

    <!-- ========== MENÚ OFICIAL ========== -->
    <nav class="mainnav">
        <div class="container-xl">
            <div class="mainnav-contenido">
                <ul class="nav-list">
                    <li><a href="/"><i class="bi bi-house-door-fill"></i> Inicio</a></li>
                    <li><a href="/productos">Productos</a></li>

                    @if (session('tipo_usuario') === 'cliente')
                    <li><a href="/mis-pedidos">Mis pedidos</a></li>
                    <li><a href="/reportar-falla">Reportar falla</a></li>

                    @elseif (session('tipo_usuario') === 'empleado')
                    @if (session('empleado_puesto') === 'Administrador')
                    <li><a href="/inventario">Inventario</a></li>
                    <li><a href="/pedidos">Pedidos</a></li>
                    <li><a href="/citas">Citas</a></li>
                    <li><a href="/reportes">Reportes</a></li>
                    @elseif (session('empleado_puesto') === 'Vendedor')
                    <li><a href="/venta">Venta actual</a></li>
                    <li><a href="/ventas">Ventas</a></li>
                    @endif

                    @else
                    <li><a href="/reportar-falla">Reportar falla</a></li>
                    @endif
                </ul>
            </div>
        </div>
    </nav>

    <!-- ========== BANNER ========== -->
    <section class="lg-hero">
        <div class="lg-hero-contenido">
            <p class="lg-eyebrow">Bienvenido de nuevo</p>
            <h1>Inicia sesión</h1>
            <p class="lg-hero-texto">
                Accede a tu cuenta para hacer tus pedidos, consultar su estado y reportar fallas de tus equipos.
            </p>
        </div>
    </section>

    <!-- ========== CONTENIDO ========== -->
    <main class="lg-pagina">
        <div class="lg-grid">

            <!-- FORMULARIO -->
            <section class="lg-form-card">

                <header class="lg-card-head">
                    <span class="lg-avatar"><i class="bi bi-person-fill"></i></span>
                    <div>
                        <h2>Iniciar sesión</h2>
                        <p>Ingresa con tu correo y contraseña.</p>
                    </div>
                </header>

                @if (session('error'))
                <div class="lg-alerta-error">
                    <ul>
                        <li>{{ session('error') }}</li>
                    </ul>
                </div>
                @endif

                @if ($errors->any())
                <div class="lg-alerta-error">
                    <ul>
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form method="POST" action="/login">
                    @csrf

                    <div class="lg-field">
                        <label for="correo">Correo electrónico</label>
                        <div class="lg-input-icon">
                            <i class="bi bi-envelope lg-left"></i>
                            <input type="email" id="correo" name="correo"
                                value="{{ old('correo') }}" placeholder="ejemplo@correo.com"
                                required autocomplete="email">
                        </div>
                    </div>

                    <div class="lg-field">
                        <label for="contraseña">Contraseña</label>
                        <div class="lg-input-icon">
                            <i class="bi bi-lock lg-left"></i>
                            <input type="password" id="contraseña" name="contraseña"
                                placeholder="Tu contraseña"
                                required autocomplete="current-password">
                            <button type="button" id="mostrarPassword"
                                class="lg-eye" aria-label="Mostrar contraseña">
                                <i class="bi bi-eye-slash"></i>
                            </button>
                        </div>
                    </div>


                    <button type="submit" class="lg-btn-main">
                        <i class="bi bi-box-arrow-in-right"></i> Iniciar sesión
                    </button>

                    <div style="display:flex; align-items:center; gap:12px; margin:22px 0;">
                        <span style="flex:1; height:1px; background:#ddd;"></span>
                        <span style="color:#777; font-size:13px;">O inicia sesión con</span>
                        <span style="flex:1; height:1px; background:#ddd;"></span>
                    </div>
                    <!-- INICIAR SESIÓN CON GOOGLE -->
                    <a href="{{ url('/auth/google/redirect') }}"
                        class="btn btn-outline-dark w-100 d-flex align-items-center justify-content-center gap-2"
                        style="padding:12px; border-radius:10px; font-weight:600;">

                        <i class="bi bi-google"></i>
                        Continuar con Google
                    </a>



                    <div class="lg-no-account">

                        <i class="bi bi-person-plus"></i>
                        <div class="lg-na-text">
                            <strong>¿Aún no tienes cuenta?</strong>
                            <span>Crea tu cuenta para hacer pedidos y reportar fallas.</span>
                        </div>
                        <a href="/crear-cuenta" class="lg-na-link">
                            Crear cuenta <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </form>
            </section>

            <!-- VENTAJAS -->
            <aside class="lg-aside">
                <span class="lg-aside-icon"><i class="bi bi-flower2"></i></span>
                <h2>Tu cuenta,<br>todo en un solo lugar</h2>
                <p class="lg-aside-lead">
                    Inicia sesión para hacer tus pedidos, consultar su estado y reportar fallas de tus equipos.
                </p>

                <ul class="lg-benefits">
                    <li>
                        <span class="lg-b-icon"><i class="bi bi-box-seam"></i></span>
                        <div>
                            <strong>Consulta tus pedidos</strong>
                            <span>Revisa el estado y el detalle de tus compras.</span>
                        </div>
                    </li>
                    <li>
                        <span class="lg-b-icon"><i class="bi bi-cart3"></i></span>
                        <div>
                            <strong>Compra fácil</strong>
                            <span>Agrega productos al carrito y pide en pocos pasos.</span>
                        </div>
                    </li>
                    <li>
                        <span class="lg-b-icon"><i class="bi bi-tag"></i></span>
                        <div>
                            <strong>Aprovecha descuentos</strong>
                            <span>Mira los precios con descuento en tu carrito.</span>
                        </div>
                    </li>
                    <li>
                        <span class="lg-b-icon"><i class="bi bi-wrench"></i></span>
                        <div>
                            <strong>Reporta fallas</strong>
                            <span>Cuéntanos qué le pasa a tu equipo.</span>
                        </div>
                    </li>
                </ul>

                <div class="lg-slogan">Juntos por un mundo más verde</div>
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
                        <li><a href="/terminos-condiciones">Términos y condiciones de venta</a></li>
                        <li><a href="/politica-privacidad">Política de privacidad</a></li>
                    </ul>
                </div>

            </div>

            <div class="footer-bottom">
                <span>© 2026 Bosque y Jardín. Todos los derechos reservados.</span>
                <span>
                    <i class="bi bi-geo-alt-fill"></i>
                    Boulevard Norte No. 51-B, Col. Candelaria, Comitán de Domínguez, Chiapas.
                </span>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/buscador-productos.js') }}"></script>
    <script src="{{ asset('js/login.js') }}"></script>
</body>

</html>