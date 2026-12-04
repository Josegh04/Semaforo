<!doctype html>
<html lang="es">

<head>

    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Mis pedidos — Bosque y Jardín</title>

    <!-- Bootstrap -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <!-- Iconos -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet">

    <!-- Fuentes -->
    <link
        href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600&family=Inter:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- CSS del proyecto -->
    <link
        rel="stylesheet"
        href="{{ asset('css/styles.css') }}">

</head>

<body class="pagina-inicio pagina-mis-pedidos">


    <!-- ========================================
         ENCABEZADO OFICIAL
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

                        <span class="brand-title">
                            Bosque y Jardín
                        </span>

                        <span class="brand-sub">
                            Motosierras "El Semáforo"
                        </span>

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

                        <span class="cart-badge">
                            {{ $cantidadCarrito ?? 0 }}
                        </span>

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
         MENÚ DE NAVEGACIÓN OFICIAL
    ======================================== -->

    <nav class="mainnav">

        <div class="container-xl">

            <div class="mainnav-contenido">

                <ul class="nav-list">

                    <li>
                        <a href="/">
                            <i class="bi bi-house-door-fill"></i>
                            Inicio
                        </a>
                    </li>

                    <li>
                        <a href="/productos">
                            Productos
                        </a>
                    </li>

                    @if (session('tipo_usuario') === 'cliente')

                    <li>
                        <a href="/mis-pedidos" class="active">
                            Mis pedidos
                        </a>
                    </li>

                    <li>
                        <a href="/reportar-falla">
                            Reportar falla
                        </a>
                    </li>

                    @elseif (session('tipo_usuario') === 'empleado')

                    @if (session('empleado_puesto') === 'Administrador')

                    <li>
                        <a href="/inventario">Inventario</a>
                    </li>

                    <li>
                        <a href="/pedidos">Pedidos</a>
                    </li>

                    <li>
                        <a href="/citas">Citas</a>
                    </li>

                    <li>
                        <a href="/reportes">Reportes</a>
                    </li>

                    @elseif (session('empleado_puesto') === 'Vendedor')

                    <li>
                        <a href="/venta">Venta actual</a>
                    </li>

                    <li>
                        <a href="/ventas">Ventas</a>
                    </li>

                    @endif

                    @else

                    <li>
                        <a href="/reportar-falla">
                            Reportar falla
                        </a>
                    </li>

                    @endif

                </ul>

            </div>

        </div>

    </nav>


    <!-- ========================================
         CONTENIDO PRINCIPAL
    ======================================== -->

    <main class="pagina-mis-pedidos">


        <!-- ========================================
             BANNER SUPERIOR
        ======================================== -->

        <section class="pedidos-hero">

            <div class="pedidos-hero-contenido">

                <div class="pedidos-hero-icono">

                    <i class="bi bi-clipboard-check"></i>

                </div>

                <div>

                    <p class="pedidos-bienvenida">
                        ¡Hola, {{ session('cliente_nombre') }}!
                    </p>

                    <h1>
                        Mis pedidos
                    </h1>

                    <p>
                        Consulta el estado de tus pedidos y revisa sus detalles.
                    </p>

                </div>

            </div>

        </section>


        <!-- ========================================
             LISTADO DE PEDIDOS
        ======================================== -->

        <section class="pedidos-contenido">

            <div class="pedidos-encabezado">

                <div>

                    <h2>
                        Mis compras
                    </h2>

                    <p>
                        Aquí puedes consultar los pedidos que has realizado.
                    </p>

                </div>

                <span class="pedidos-contador">

                    {{ $pedidos->count() }}

                    {{ $pedidos->count() === 1 ? 'pedido' : 'pedidos' }}

                </span>

            </div>


            <!-- CUANDO NO HAY PEDIDOS -->

            @if($pedidos->isEmpty())

            <div class="pedidos-vacio">

                <i class="bi bi-bag-x"></i>

                <h3>
                    Todavía no tienes pedidos
                </h3>

                <p>
                    Cuando realices una compra, aparecerá aquí.
                </p>

                <a href="/productos" class="btn-pedidos">
                    Explorar productos
                </a>

            </div>

            @else

            <!-- LISTADO DE PEDIDOS -->

            <div class="pedidos-listado">

                @foreach($pedidos as $pedido)

                <article class="pedido-card">


                    <!-- ICONO DEL PEDIDO -->

                    <div class="pedido-imagen">

                        <i class="bi bi-tree-fill"></i>

                    </div>


                    <!-- INFORMACIÓN -->

                    <div class="pedido-informacion">

                        <h3>
                            Pedido #{{ $pedido->id }}
                        </h3>

                        <p>

                            <i class="bi bi-calendar3"></i>

                            {{ \Carbon\Carbon::parse($pedido->fecha_pedido)->format('d/m/Y H:i') }}

                        </p>

                    </div>


                    <!-- ESTADO -->

                    <div class="pedido-estado">

                        <span class="pedido-estado-etiqueta">
                            Estado del pedido
                        </span>

                        <span class="pedido-estado-valor
                            @if ($pedido->estado === 'Pendiente de pago') estado-pendiente
                            @elseif ($pedido->estado === 'Pago confirmado') estado-confirmado
                            @elseif ($pedido->estado === 'Listo para recoger') estado-listo
                            @elseif ($pedido->estado === 'Entregado') estado-entregado
                            @elseif ($pedido->estado === 'Cancelado') estado-cancelado
                            @endif">
                            {{ $pedido->estado }}
                        </span>

                    </div>


                    <!-- TOTAL -->

                    <div class="pedido-total">

                        <span>
                            Total
                        </span>

                        <strong>
                            ${{ number_format($pedido->total, 2) }}
                        </strong>

                    </div>


                    <!-- BOTÓN DETALLE -->

                    <div class="pedido-accion">

                        <a
                            href="/pedido/{{ $pedido->id }}"
                            class="btn-pedido-detalle">

                            Ver detalle

                            <i class="bi bi-arrow-right"></i>

                        </a>

                    </div>

                </article>

                @endforeach

            </div>

            {{-- PAGINACIÓN --}}
            @if ($pedidos->hasPages())
            <div class="pedidos-paginacion">

                {{-- ANTERIOR --}}
                @if ($pedidos->onFirstPage())
                <span class="pagina-flecha deshabilitada">
                    <i class="bi bi-chevron-left"></i>
                </span>
                @else
                <a href="{{ $pedidos->previousPageUrl() }}" class="pagina-flecha">
                    <i class="bi bi-chevron-left"></i>
                </a>
                @endif

                {{-- NÚMEROS --}}
                @foreach ($pedidos->getUrlRange(1, $pedidos->lastPage()) as $pagina => $url)
                <a href="{{ $url }}"
                    class="pagina-numero {{ $pedidos->currentPage() == $pagina ? 'activo' : '' }}">
                    {{ $pagina }}
                </a>
                @endforeach

                {{-- SIGUIENTE --}}
                @if ($pedidos->hasMorePages())
                <a href="{{ $pedidos->nextPageUrl() }}" class="pagina-flecha">
                    <i class="bi bi-chevron-right"></i>
                </a>
                @else
                <span class="pagina-flecha deshabilitada">
                    <i class="bi bi-chevron-right"></i>
                </span>
                @endif

            </div>
            @endif
            @endif

        </section>

    </main>


    <!-- ========================================
         FOOTER OFICIAL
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

                            <span class="brand-title">
                                Bosque y Jardín
                            </span>

                            <span class="brand-sub">
                                Motosierras "El Semáforo"
                            </span>

                        </div>

                    </a>

                </div>


                <!-- ENLACES RÁPIDOS -->

                <div class="footer-columna">

                    <h6>
                        Enlaces rápidos
                    </h6>

                    <ul>

                        <li>
                            <a href="/">Inicio</a>
                        </li>

                        <li>
                            <a href="/productos">Productos</a>
                        </li>

                        <li>
                            <a href="/productos">Categorías</a>
                        </li>

                    </ul>

                </div>


                <!-- INFORMACIÓN -->

                <div class="footer-columna">

                    <h6>
                        Información
                    </h6>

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

</body>

</html>