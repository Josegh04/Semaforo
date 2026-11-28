<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reportar falla — Bosque y Jardín</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>

<body class="pagina-inicio pagina-reportar-falla">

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
                    <li><a href="/reportar-falla" class="active">Reportar falla</a></li>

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
                    <li><a href="/reportar-falla" class="active">Reportar falla</a></li>
                    @endif
                </ul>
            </div>
        </div>
    </nav>

    <!-- ========== BANNER ========== -->
    <section class="reporte-hero">
        <div class="reporte-hero-contenido">
            <div class="reporte-hero-icono"><i class="bi bi-wrench"></i></div>
            <div>
                <h1>Reportar falla</h1>
                <p>Cuéntanos qué pasó para ayudarte lo antes posible</p>
            </div>
        </div>
    </section>

    <!-- ========== CONTENIDO ========== -->
    <main class="reporte-pagina">
        <div class="reporte-layout">

            <!-- FORMULARIO -->
            <section class="acc-main">
                <header class="acc-head">
                    <i class="bi bi-wrench"></i>
                    <h2>Formulario de reporte</h2>
                </header>

                <div class="rf-form">

                    @if (session('success'))
                    <div class="mensaje-exito">✅ {{ session('success') }}</div>
                    @endif

                    @if ($errors->any())
                    <div class="mensaje-error">
                        @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                        @endforeach
                    </div>
                    @endif

                    <p class="rf-intro">
                        Si tu equipo presenta un problema, completa el formulario y envíanos tu reporte.
                    </p>

                    <form method="POST" action="/reportar-falla" enctype="multipart/form-data">
                        @csrf

                        <div class="rf-field">
                            <label class="rf-label" for="id_producto">
                                <i class="bi bi-box-seam"></i> ¿Qué equipo es?
                            </label>

                            <div class="rf-select">
                                <select name="id_producto" id="id_producto">
                                    <option value="">No estoy seguro / No encuentro mi equipo</option>
                                    @foreach ($productos as $producto)
                                    <option value="{{ $producto->id_producto }}"
                                        data-imagen="{{ $producto->imagen ? asset('storage/'.$producto->imagen) : '' }}">
                                        {{ $producto->nombre }}
                                    </option>
                                    @endforeach
                                </select>
                                <i class="bi bi-chevron-down"></i>
                            </div>

                            <div id="imagen-producto" class="reporte-imagen-producto">
                                <img id="imagen-producto-img" alt="">
                            </div>
                        </div>

                        <div class="rf-field">
                            <label class="rf-label" for="modelo">
                                <i class="bi bi-tag-fill"></i> Si conoces el modelo
                                <span class="opt">(opcional)</span>
                            </label>
                            <input type="text" name="modelo" id="modelo" maxlength="100"
                                class="rf-input" placeholder="Ej. Husqvarna 120">
                        </div>

                        <div class="rf-field">
                            <label class="rf-label" for="descripcion">
                                <i class="bi bi-file-earmark-text-fill"></i> ¿Qué problema tiene tu equipo?
                                <span class="req">*</span>
                            </label>
                            <textarea name="descripcion" id="descripcion" rows="5" maxlength="1000" required
                                placeholder="Escribe aquí qué le pasa a tu equipo..."></textarea>
                        </div>
                        <!-- FOTOGRAFÍAS DE LA FALLA -->
                        <div class="rf-field">
                            <label class="rf-label" for="fotografias">
                                <i class="bi bi-camera-fill"></i> Fotografías de la falla
                                <span class="opt">(opcional)</span>
                            </label>

                            <input
                                type="file"
                                name="fotografias[]"
                                id="fotografias"
                                class="rf-input"
                                accept="image/jpeg,image/png"
                                multiple>

                            <small> Puedes seleccionar varias fotografías en formato JPG o PNG.</small>
                        </div>

                        <button type="submit" class="btn-enviar">
                            <i class="bi bi-send-fill"></i> Enviar reporte
                        </button>
                    </form>
                </div>
            </section>

            <!-- INFORMACIÓN ÚTIL -->
            <aside class="info-card">
                <header class="info-head">
                    <span class="info-ic"><i class="bi bi-info-lg"></i></span>
                    <h2>Información útil</h2>
                </header>

                <ul class="info-list">
                    <li><i class="bi bi-check-circle-fill"></i><span>Describe el problema de forma clara y detallada.</span></li>
                    <li><i class="bi bi-check-circle-fill"></i><span>Si conoces el modelo de tu equipo, anótalo para atenderte más rápido.</span></li>
                    <li><i class="bi bi-check-circle-fill"></i><span>Te contactaremos para darte seguimiento a tu reporte.</span></li>
                </ul>

                <div class="info-ill">
                    <div class="gear">
                        <i class="bi bi-gear-wide-connected"></i>
                        <i class="bi bi-tools"></i>
                    </div>
                    <div class="info-script">¡Estamos para ayudarte!</div>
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
    <script src="{{ asset('js/reporte.js') }}"></script>
</body>

</html>