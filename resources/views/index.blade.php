<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bosque y Jardín — Inicio</title>
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Iconos -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Fuentes -->
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- CSS del proyecto -->
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>
<body class="pagina-inicio">
    <!-- ========================================
    ENCABEZADO
======================================== -->
    <header class="topbar">
        <div class="container-xl">
            <div class="topbar-contenido">
                <!-- LOGO Y NOMBRE -->
                <a href="/" class="brand">
                    <img
                        src="{{ asset('storage/LOGOS/logo%20bosques%20y%20jardines.jpeg') }}"
                        alt="Logo Bosque y Jardín"
                        class="logo-imagen">
                    <div class="brand-texto">
                        <span class="brand-title">Bosque y Jardín</span>
                        <span class="brand-sub">Motosierras "El Semáforo"</span>
                    </div>
                </a>
                <!-- BUSCADOR -->
                <div class="search-box busqueda-productos">
                    <i class="bi bi-search"></i>
                    <input
                        type="text"
                        id="buscar-productos"
                        placeholder="Buscar productos, marcas, categorías..."
                        autocomplete="off">
                    <button type="button" aria-label="Buscar">
                        <i class="bi bi-search"></i>
                    </button>
                    <div
                        id="resultados-busqueda"
                        class="resultados-busqueda">
                    </div>
                </div>
                <!-- ACCESOS DE USUARIO -->
                <div class="topbar-accesos">
                    @if (session('tipo_usuario') === 'cliente')
                    <span class="usuario-saludo">
                        Hola, {{ session('cliente_nombre') }}
                    </span>
                    <a href="/carrito" class="cart-wrap" aria-label="Carrito">
                        <i class="bi bi-cart3"></i>
                        <span class="cart-badge">{{ $cantidadCarrito }}</span>
                    </a>
                    <form method="POST" action="/logout">
                        @csrf
                        <button type="submit" class="top-logout">
                            Cerrar sesión
                        </button>
                    </form>
                    @elseif (session('tipo_usuario') === 'empleado')
                    <span class="usuario-saludo">
                        Hola, {{ session('empleado_nombre') }}
                    </span>
                    <form method="POST" action="/logout">
                        @csrf
                        <button type="submit" class="top-logout">
                            Cerrar sesión
                        </button>
                    </form>
                    @else
                    <a href="/login" class="top-link">
                        <i class="bi bi-person-fill"></i>
                        Iniciar sesión
                    </a>
                    @endif
                </div>
            </div>
        </div>
    </header>
    <!-- ========================================
    MENÚ DE NAVEGACIÓN
======================================== -->
    <nav class="mainnav">
        <div class="container-xl">
            <div class="mainnav-contenido">
                <ul class="nav-list">
                    <li>
                        <a href="/" class="active">
                            <i class="bi bi-house-door-fill"></i>
                            Inicio
                        </a>
                    </li>
                    <li>
                        <a href="/productos">Productos</a>
                    </li>
                    @if (session('tipo_usuario') === 'cliente')
                    <li>
                        <a href="/mis-pedidos">Mis pedidos</a>
                    </li>
                    <li>
                        <a href="/reportar-falla">Reportar falla</a>
                    </li>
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
                    <li>
                        <a href="/reportar-falla">Reportar falla</a>
                    </li>
                    @endif
                </ul>
            </div>
        </div>
    </nav>
    <!-- ========================================
        CONTENIDO PRINCIPAL
    ======================================== -->
    <main>
        <!-- ========================================
            CARRUSEL PRINCIPAL
        ======================================== -->
        <section class="hero">
            <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
                <!-- INDICADORES -->
                <div class="carousel-indicators">
                    <button type="button"
                        data-bs-target="#heroCarousel"
                        data-bs-slide-to="0"
                        class="active"
                        aria-current="true"
                        aria-label="Diapositiva 1">
                    </button>
                    <button type="button"
                        data-bs-target="#heroCarousel"
                        data-bs-slide-to="1"
                        aria-label="Diapositiva 2">
                    </button>
                    <button type="button"
                        data-bs-target="#heroCarousel"
                        data-bs-slide-to="2"
                        aria-label="Diapositiva 3">
                    </button>
                </div>
                <!-- DIAPOSITIVAS -->
                <div class="carousel-inner">
                    <!-- DIAPOSITIVA 1 -->
                    <div class="carousel-item active">
                        <div class="hero-inner">
                            <div class="hero-texto">
                                <span class="badge-eq">Bosque y Jardín</span>
                                <h1>
                                    Todo para tu campo, jardín y trabajo
                                </h1>
                                <p>
                                    Encuentra maquinaria, herramientas,
                                    refacciones y accesorios para tus proyectos.
                                </p>
                                <a href="/productos" class="btn-ver">
                                    Ver productos
                                </a>
                            </div>
                            <div class="hero-img">
                                <img
                                    src="{{ asset('storage/LOGOS/marcas.jpeg') }}"
                                    alt="Marcas de Bosque y Jardín">
                            </div>
                        </div>
                    </div>
                    <!-- DIAPOSITIVA 2 -->
                    <div class="carousel-item">
                        <div class="hero-inner">
                            <div class="hero-texto">
                                <span class="badge-eq">Calidad y confianza</span>
                                <h1>
                                    Herramientas para cada trabajo
                                </h1>
                                <p>
                                    Explora nuestro catálogo y encuentra
                                    el equipo que necesitas.
                                </p>
                                <a href="/productos" class="btn-ver">
                                    Explorar catálogo
                                </a>
                            </div>
                            <div class="hero-img">
                                <img
                                    src="{{ asset('storage/LOGOS/logo%20bosques%20y%20jardines.jpeg') }}"
                                    alt="Bosque y Jardín">
                            </div>
                        </div>
                    </div>
                    <!-- DIAPOSITIVA 3 -->
                    <div class="carousel-item">
                        <div class="hero-inner">
                            <div class="hero-texto">
                                <span class="badge-eq">Estamos para ayudarte</span>
                                <h1>
                                    Cuenta con nuestro apoyo
                                </h1>
                                <p>
                                    ¿Tu equipo presenta alguna falla?
                                    Puedes reportarla desde nuestra página.
                                </p>
                                <a href="/reportar-falla" class="btn-ver">
                                    Reportar una falla
                                </a>
                            </div>
                            <div class="hero-img">
                                <img
                                    src="{{ asset('storage/LOGOS/marcas.jpeg') }}"
                                    alt="Marcas disponibles">
                            </div>
                        </div>
                    </div>
                </div>
                <!-- FLECHA ANTERIOR -->
                <button class="carousel-control-prev"
                    type="button"
                    data-bs-target="#heroCarousel"
                    data-bs-slide="prev">
                    <span class="carousel-control-prev-icon"
                        aria-hidden="true">
                    </span>
                    <span class="visually-hidden">Anterior</span>
                </button>
                <!-- FLECHA SIGUIENTE -->
                <button class="carousel-control-next"
                    type="button"
                    data-bs-target="#heroCarousel"
                    data-bs-slide="next">
                    <span class="carousel-control-next-icon"
                        aria-hidden="true">
                    </span>
                    <span class="visually-hidden">Siguiente</span>
                </button>
            </div>
        </section>
        <!-- ========================================
            BENEFICIOS
        ======================================== -->
        <section class="beneficios">
            <div class="beneficio">
                <i class="bi bi-patch-check"></i>
                <div>
                    <strong>Productos originales</strong>
                    <span>Calidad y confianza en tus herramientas.</span>
                </div>
            </div>
            <div class="beneficio">
                <i class="bi bi-cash-coin"></i>
                <div>
                    <strong>Pago en tienda</strong>
                    <span>Realiza tu pedido y paga al recogerlo.</span>
                </div>
            </div>
            <div class="beneficio">
                <i class="bi bi-tools"></i>
                <div>
                    <strong>Soporte y asesoría</strong>
                    <span>Estamos para ayudarte con tus equipos.</span>
                </div>
            </div>
        </section>
        <!-- ========================================
            CATEGORÍAS
        ======================================== -->
        <section class="inicio-seccion">
            <div class="inicio-seccion-titulo">
                <div>
                    <h2>Compra por categoría</h2>
                    <p>Encuentra rápidamente lo que necesitas.</p>
                </div>
                <a href="/productos">
                    Ver todas las categorías →
                </a>
            </div>
            <div class="inicio-categorias">
                <a href="/productos?categoria=26" class="inicio-categoria">
                    <img src="{{ asset('storage/LOGOS/categoria-motosierras.jpg') }}" alt="Motosierras">
                    <strong>Motosierras</strong>
                    <span>Ver productos</span>
                </a>
                <a href="/productos?categoria=23" class="inicio-categoria">
                    <img src="{{ asset('storage/LOGOS/categoria-desbrozadoras.jpg') }}" alt="Desbrozadoras">
                    <strong>Desbrozadoras</strong>
                    <span>Ver productos</span>
                </a>
                <a href="/productos?categoria=24" class="inicio-categoria">
                    <img src="{{ asset('storage/LOGOS/categoria-motobombas.jpg') }}" alt="Motobombas">
                    <strong>Motobombas</strong>
                    <span>Ver productos</span>
                </a>
                <a href="/productos?categoria=25" class="inicio-categoria">
                    <img src="{{ asset('storage/LOGOS/categoria-generadores.jpg') }}" alt="Generadores">
                    <strong>Generadores</strong>
                    <span>Ver productos</span>
                </a>
                <a href="/productos?categoria=27" class="inicio-categoria">
                    <img src="{{ asset('storage/LOGOS/categoria-aspersores.jpg') }}" alt="Aspersores">
                    <strong>Aspersores</strong>
                    <span>Ver productos</span>
                </a>
                <a href="/productos?categoria=35" class="inicio-categoria">
                    <img src="{{ asset('storage/LOGOS/categoria-refacciones.jpg') }}" alt="Refacciones">
                    <strong>Refacciones</strong>
                    <span>Ver productos</span>
                </a>
            </div>
        </section>
        <!-- ========================================
            PRODUCTOS CON DESCUENTO
        ======================================== -->
        <section class="inicio-seccion">
            <div class="inicio-seccion-titulo">
                <div>
                    <h2>Productos con descuento</h2>
                    <p>Aprovecha los descuentos disponibles.</p>
                </div>
                <a href="/productos?ofertas=1">
                    Ver todas las ofertas →
                </a>
            </div>
            <div class="grid products grid-3">
                @forelse($productosOferta as $producto)
                <article class="card inicio-producto">
                    <a href="{{ url('/productos/' . $producto->id_producto) }}"
                        style="text-decoration: none; color: inherit;">
                        <div class="thumb">
                            @if(!empty($producto->imagen))
                            <img
                                src="{{ asset('storage/' . $producto->imagen) }}"
                                alt="{{ $producto->nombre }}">
                            @else
                            <span>Sin imagen</span>
                            @endif
                        </div>
                        <div class="inicio-producto-contenido">
                            <span class="inicio-producto-categoria">
                                {{ $producto->categoria ?? 'Sin categoría' }}
                            </span>
                            <h3>{{ $producto->nombre }}</h3>
                            <p>
                                {{ $producto->descripcion ?: 'Consulta los detalles de este producto.' }}
                            </p>
                            <div class="inicio-producto-pie">
                                <strong class="price">
                                    <del>
                                        ${{ number_format($producto->precio, 2) }}
                                    </del>
                                    <span style="font-size: 13px; color: #d62828; margin-left: 6px;">
                                        {{ $producto->descuento_porcentaje }}% de descuento
                                    </span>
                                    <br>
                                    <span style="color: #2d6a4f;">
                                        ${{ number_format($producto->precio * (1 - $producto->descuento_porcentaje / 100), 2) }}
                                    </span>
                                </strong>
                            </div>
                        </div>
                    </a>
                    @if(session('tipo_usuario') !== 'empleado')
                    @if(($producto->stock - ($producto->stock_reservado ?? 0)) > 0)
                    @if(session('tipo_usuario') === 'cliente')
                    <form method="POST"
                        action="{{ url('/carrito/agregar/' . $producto->id_producto) }}"
                        class="form-agregar-carrito"
                        style="margin: 15px;">
                        @csrf
                        <button type="submit" class="btn" style="width: 100%;">
                            🛒 Agregar al carrito
                        </button>
                    </form>
                    @else
                    <a href="{{ url('/login') }}"
                        class="btn"
                        style="display: block; text-align: center; margin: 15px;">
                        🛒 Añadir al carrito
                    </a>
                    @endif
                    @else
                    <div class="small" style="margin: 15px; text-align: center;">
                        Producto agotado
                    </div>
                    @endif
                    @endif
                </article>
                @empty
                <p>
                    Por el momento no hay productos con descuento disponibles.
                </p>
                @endforelse
            </div>
        </section>
        <!-- ========================================
            PRODUCTOS DESTACADOS
        ======================================== -->
        <section class="inicio-seccion">
            <div class="inicio-seccion-titulo">
                <div>
                    <h2>Productos destacados</h2>
                    <p>Algunos de nuestros productos.</p>
                </div>
                <a href="/productos">
                    Ver todo el catálogo →
                </a>
            </div>
            <div class="grid products grid-3">
                @forelse($productosDestacados as $producto)
                <article class="card inicio-producto">
                    <a
                        href="{{ url('/productos/' . $producto->id_producto) }}"
                        style="text-decoration:none; color:inherit;">
                        <div class="thumb">
                            @if(!empty($producto->imagen))
                            <img
                                src="{{ asset('storage/' . $producto->imagen) }}"
                                alt="{{ $producto->nombre }}">
                            @else
                            <span>Sin imagen</span>
                            @endif
                        </div>
                        <div class="inicio-producto-contenido">
                            <span class="inicio-producto-categoria">
                                {{ $producto->categoria ?? 'Sin categoría' }}
                            </span>
                            <h3>{{ $producto->nombre }}</h3>
                            <p>
                                {{ $producto->descripcion ?: 'Consulta los detalles de este producto.' }}
                            </p>
                            <div class="inicio-producto-pie">
                                <strong class="price">
                                    @if(($producto->descuento_porcentaje ?? 0) > 0)
                                    <del>
                                        ${{ number_format($producto->precio, 2) }}
                                    </del>
                                    <span style="font-size: 13px; color: #d62828; margin-left: 6px;">
                                        {{ $producto->descuento_porcentaje }}% de descuento
                                    </span>
                                    <br>
                                    <span style="color: #2d6a4f;">
                                        ${{ number_format($producto->precio * (1 - $producto->descuento_porcentaje / 100), 2) }}
                                    </span>
                                    @else
                                    ${{ number_format($producto->precio, 2) }}
                                    @endif
                                </strong>
                            </div>
                        </div>
                    </a>
                    @if(session('tipo_usuario') !== 'empleado')
                    @if(($producto->stock - ($producto->stock_reservado ?? 0)) > 0)
                    @if(session('tipo_usuario') === 'cliente')
                    <form
                        method="POST"
                        action="{{ url('/carrito/agregar/' . $producto->id_producto) }}"
                        class="form-agregar-carrito"
                        style="margin-top:15px;">
                        @csrf
                        <button type="submit" class="btn" style="width:100%;">
                            🛒 Agregar al carrito
                        </button>
                    </form>
                    @else
                    <a
                        href="{{ url('/login') }}"
                        class="btn"
                        style="display:block; text-align:center; margin-top:15px;">
                        🛒 Añadir al carrito
                    </a>
                    @endif
                    @else
                    <div class="small" style="margin-top:15px; text-align:center;">
                        Producto agotado
                    </div>
                    @endif
                    @endif
                </article>
                @empty
                <p>Por el momento no hay productos disponibles.</p>
                @endforelse
            </div>
        </section>
        <!-- ========================================
            HORARIO Y SERVICIOS
        ======================================== -->
        <section class="inicio-servicios">
            <div class="inicio-seccion-titulo">
                <div>
                    <h2>Estamos para ayudarte</h2>
                    <p>Consulta nuestro horario y los servicios que ofrecemos.</p>
                </div>
            </div>
            <div class="inicio-servicios-contenido">
                <!-- HORARIO -->
                <div class="inicio-horarios">
                    <h3>
                        <span class="inicio-horario-icono">🕒</span>
                        Horario de atención
                    </h3>
                    <div class="inicio-horario-fila">
                        <strong>Lunes a viernes</strong>
                        <span>8:30 a. m. – 4:00 p. m.</span>
                    </div>
                    <div class="inicio-horario-fila">
                        <strong>Sábado</strong>
                        <span>8:30 a. m. – 2:00 p. m.</span>
                    </div>
                    <div class="inicio-horario-fila">
                        <strong>Domingo</strong>
                        <span class="inicio-horario-cerrado">Cerrado</span>
                    </div>
                    <p class="inicio-horario-nota">
                        Te esperamos en nuestra tienda.
                    </p>
                </div>
                <!-- SERVICIOS -->
                <div class="inicio-servicios-grid">
                    <!-- REPORTAR FALLA -->
                    <div class="inicio-servicio">
                        <div class="inicio-servicio-icono">🔧</div>
                        <div class="inicio-servicio-texto">
                            <h3>Reportar una falla</h3>
                            <p>
                                Cuéntanos qué problema presenta tu equipo
                                para que podamos revisarlo.
                            </p>
                            <a href="/reportar-falla">
                                Reportar falla →
                            </a>
                        </div>
                    </div>
                    <!-- SERVICIO Y REPARACIÓN -->
                    <div class="inicio-servicio">
                        <div class="inicio-servicio-icono">📅</div>
                        <div class="inicio-servicio-texto">
                            <h3>Servicio y reparación</h3>
                            <p>
                                Después de revisar tu reporte,
                                podemos programar una cita.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <!-- ========================================
        BANNER DE MARCAS
    ======================================== -->
    <section class="banner-inferior">
        <h2>Trabajamos con marcas de confianza</h2>
        <img
            src="{{ asset('storage/LOGOS/marcas.jpeg') }}"
            alt="Marcas de herramientas y maquinaria"
            class="banner-imagen">
        <div class="banner-desvanecido"></div>
        <div class="banner-contenido">
            <p>
                Conoce algunas de las marcas que manejamos
                en Bosque y Jardín.
            </p>
            <a href="/productos" class="btn btn-primary">
                Ver productos
            </a>
        </div>
    </section>
    <!-- ========================================
    PIE DE PÁGINA
======================================== -->
    <footer class="footer">
        <div class="container-xl">
            <div class="footer-contenido">
                <!-- MARCA -->
                <div class="footer-marca">
                    <a href="/" class="foot-brand">
                        <img
                            src="{{ asset('storage/LOGOS/logo%20bosques%20y%20jardines.jpeg') }}"
                            alt="Logo Bosque y Jardín"
                            class="footer-logo">
                        <div class="brand-texto">
                            <span class="brand-title">Bosque y Jardín</span>
                            <span class="brand-sub">Motosierras "El Semáforo"</span>
                        </div>
                    </a>
                </div>
                <!-- ENLACES RÁPIDOS -->
                <div class="footer-columna">
                    <h6>Enlaces rápidos</h6>
                    <ul>
                        <li><a href="/">Inicio</a></li>
                        <li><a href="/productos">Productos</a></li>
                        <li><a href="/productos">Categorías</a></li>
                    </ul>
                </div>
                <!-- INFORMACIÓN -->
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
            <!-- FRANJA INFERIOR -->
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
    <!-- ========================================
        JAVASCRIPT
    ======================================== -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/buscador-productos.js') }}"></script>
    <script src="{{ asset('js/carrito.js') }}"></script>
</body>
</html>