<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mi carrito — Bosque y Jardín</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Iconos -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Fuentes -->
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- CSS del proyecto -->
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>

<body class="pagina-inicio pagina-carrito">

    <!-- RAMA DECORATIVA -->
    <svg xmlns="http://www.w3.org/2000/svg" style="display:none">
        <symbol id="rama" viewBox="0 0 130 130">
            <path d="M8 128 C30 92 62 58 112 22" fill="none" stroke="#c4dccb" stroke-width="3" stroke-linecap="round" />
            <path fill="#d3e8da" d="M26 104 C6 92 6 66 22 56 C38 66 42 90 26 104Z" />
            <path fill="#d3e8da" d="M44 84 C28 66 38 44 56 40 C66 56 62 74 44 84Z" />
            <path fill="#dcece2" d="M64 66 C56 44 72 28 90 28 C94 46 84 62 64 66Z" />
            <path fill="#dcece2" d="M86 44 C86 26 100 14 118 16 C118 32 108 44 86 44Z" />
        </symbol>
    </svg>

    <!-- ENCABEZADO OFICIAL -->
    <header class="topbar">
        <div class="container-xl">
            <div class="topbar-contenido">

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

                    <div id="resultados-busqueda" class="resultados-busqueda"></div>
                </div>

                <div class="topbar-accesos">

                    @if (session('tipo_usuario') === 'cliente')

                    <span class="usuario-saludo">
                        Hola, {{ session('cliente_nombre') }}
                    </span>

                    <a href="/carrito" class="cart-wrap" aria-label="Carrito">
                        <i class="bi bi-cart3"></i>
                        <span class="cart-badge">{{ $cantidadCarrito ?? 0 }}</span>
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

    <!-- MENÚ OFICIAL -->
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
                        <a href="/productos">Productos</a>
                    </li>

                    @if (session('tipo_usuario') === 'cliente')

                    <li>
                        <a href="/carrito" class="active">
                            Carrito
                        </a>
                    </li>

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

    <!-- BANNER -->
    <section class="carrito-hero">
        <div class="carrito-hero-contenido">

            <div class="carrito-hero-icono">
                <i class="bi bi-cart3"></i>
            </div>

            <div>
                <h1>Mi carrito</h1>
                <p>Revisa tus productos antes de continuar con tu compra</p>
            </div>

        </div>
    </section>

    <!-- CONTENIDO -->
    <main class="carrito-main">
        <div class="carrito-contenedor">

            <!-- MENSAJE DE ÉXITO -->
            @if (session('success'))
            <div class="carrito-alerta exito">
                {{ session('success') }}
            </div>
            @endif

            <!-- MENSAJE DE ERROR -->
            @if ($errors->has('carrito'))
            <div class="carrito-alerta error">
                {{ $errors->first('carrito') }}
            </div>
            @endif

            @if ($detalles->count() === 0)

            <!-- CARRITO VACÍO -->
            <section class="cart-card">

                <div class="cart-empty">
                    <i class="bi bi-cart-x"></i>

                    <h3>Tu carrito está vacío</h3>

                    <p>
                        Agrega productos para continuar con tu compra.
                    </p>

                    <a href="/productos" class="btn-seguir">
                        Ver productos
                    </a>
                </div>

            </section>

            @else

            @php
            $subtotalSinDescuento = 0;

            foreach ($detalles as $d) {
            $subtotalSinDescuento += $d->precio * $d->cantidad;
            }

            /* CALCULAR DESCUENTO TOTAL */

            $descuentoTotal = max(0, $subtotalSinDescuento - $subtotal);

            /* CONTAR UNIDADES */

            $cantidadUnidades = $detalles->sum('cantidad');
            @endphp

            <div class="cart-layout">

                <!-- LISTA DE PRODUCTOS -->
                <section class="cart-card">

                    <header class="cart-card-head">
                        <i class="bi bi-cart3"></i>

                        <h2>
                            Productos en tu carrito ({{ $cantidadUnidades }})
                        </h2>
                    </header>

                    <div class="cart-lista">

                        @foreach ($detalles as $detalle)

                        @php
                        $pct = $detalle->descuento_porcentaje ?? 0;

                        /* PRECIO CON DESCUENTO */

                        $precioUni = round(
                        $detalle->precio * (1 - $pct / 100),
                        2
                        );

                        /* SUBTOTAL DEL PRODUCTO SIN IVA */

                        $subtotalProducto = round(
                        $precioUni * $detalle->cantidad,
                        2
                        );

                        /* CALCULAR IVA */

                        $ivaPorcentaje = $detalle->iva_porcentaje ?? 0;

                        $ivaProducto = round(
                        $subtotalProducto * ($ivaPorcentaje / 100),
                        2
                        );

                        /* TOTAL DEL PRODUCTO CON IVA */

                        $totalProducto = round(
                        $subtotalProducto + $ivaProducto,
                        2
                        );

                        /* PRECIO ORIGINAL */

                        $original = $detalle->precio * $detalle->cantidad;
                        @endphp

                        <article class="ci">

                            <!-- IMAGEN -->
                            <div class="ci-img">

                                @if ($detalle->imagen)

                                <img
                                    src="{{ asset('storage/'.$detalle->imagen) }}"
                                    alt="{{ $detalle->nombre }}">

                                @else

                                <i class="bi bi-image"></i>

                                @endif

                            </div>

                            <!-- INFORMACIÓN -->
                            <div class="ci-info">

                                <h3>{{ $detalle->nombre }}</h3>

                            </div>
                            <!-- PRECIO -->
                            <div class="ci-price">

                                <!-- SUBTOTAL DEL PRODUCTO -->
                                <strong class="ci-total">
                                    ${{ number_format($subtotalProducto, 2) }}
                                </strong>

                                @if ($detalle->cantidad > 1)
                                <small class="ci-unit">
                                    ${{ number_format($precioUni, 2) }} c/u
                                </small>
                                @endif

                                <!-- DESCUENTO -->
                                @if ($pct > 0)

                                <div class="ci-old">

                                    <s>
                                        ${{ number_format($original, 2) }}
                                    </s>

                                    <span class="ci-off">
                                        -{{ $pct }}%
                                    </span>

                                </div>

                                @endif

                                <!-- IVA -->
                                <small>
                                    IVA ({{ $ivaPorcentaje }}%):
                                    ${{ number_format($ivaProducto, 2) }}
                                </small>

                                <!-- TOTAL CON IVA -->
                                <small>
                                    Total con IVA:
                                    ${{ number_format($totalProducto, 2) }}
                                </small>

                            </div>

                            <!-- CANTIDAD -->
                            <div class="ci-qty" role="group" aria-label="Cantidad">

                                <form
                                    method="POST"
                                    action="/carrito/disminuir/{{ $detalle->id_detalle }}">

                                    @csrf

                                    <button
                                        type="submit"
                                        aria-label="Quitar uno"
                                        {{ $detalle->cantidad <= 1 ? 'disabled' : '' }}>

                                        <i class="bi bi-dash-lg"></i>

                                    </button>

                                </form>

                                <span class="q-val">
                                    {{ $detalle->cantidad }}
                                </span>

                                <form
                                    method="POST"
                                    action="/carrito/aumentar/{{ $detalle->id_detalle }}">

                                    @csrf

                                    <button
                                        type="submit"
                                        aria-label="Agregar uno">

                                        <i class="bi bi-plus-lg"></i>

                                    </button>

                                </form>

                            </div>

                            <!-- ELIMINAR -->
                            <form
                                class="ci-form-eliminar"
                                method="POST"
                                action="/carrito/eliminar/{{ $detalle->id_detalle }}">

                                @csrf

                                <button
                                    type="submit"
                                    class="ci-del"
                                    aria-label="Eliminar producto">

                                    <i class="bi bi-trash-fill"></i>

                                </button>

                            </form>

                        </article>

                        @endforeach

                    </div>

                </section>

                <!-- RESUMEN -->
                <aside class="sum-card">

                    <header class="sum-head">
                        <i class="bi bi-journal-text"></i>
                        <h2>Resumen de tu pedido</h2>
                    </header>

                    <div class="sum-body">

                        <!-- SUBTOTAL ORIGINAL -->
                        <div class="sum-row">
                            <span>Subtotal:</span>
                            <span>
                                ${{ number_format($subtotalSinDescuento, 2) }}
                            </span>
                        </div>

                        <!-- DESCUENTO -->
                        <div class="sum-row">
                            <span>Descuento:</span>
                            <span class="desc">
                                {{ $descuentoTotal > 0 ? '-' : '' }}${{ number_format($descuentoTotal, 2) }}
                            </span>
                        </div>

                        <!-- SUBTOTAL CON DESCUENTO -->
                        <div class="sum-row">
                            <span>Subtotal con descuento:</span>
                            <span>
                                ${{ number_format($subtotal, 2) }}
                            </span>
                        </div>

                        <!-- IVA -->
                        <div class="sum-row">
                            <span>IVA:</span>
                            <span>
                                ${{ number_format($ivaTotal, 2) }}
                            </span>
                        </div>

                        <hr>

                        <!-- TOTAL -->
                        <div class="sum-row total">
                            <span>Total:</span>
                            <span>
                                ${{ number_format($total, 2) }}
                            </span>
                        </div>

                        <a href="/pedido/confirmar" class="btn-continuar">
                            <i class="bi bi-check-circle"></i>
                            Realizar pedido
                            <i class="bi bi-chevron-right"></i>
                        </a>

                    </div>

                </aside>

            </div>

            <!-- SEGUIR COMPRANDO -->
            <a href="/productos" class="btn-seguir mt-seguir">
                <i class="bi bi-arrow-left"></i>
                Seguir comprando
            </a>

            @endif

            <!-- BENEFICIOS -->
            <section class="vent" aria-label="Beneficios">

                <svg class="vent-leaf l" aria-hidden="true">
                    <use href="#rama" />
                </svg>

                <svg class="vent-leaf r" aria-hidden="true">
                    <use href="#rama" />
                </svg>

                <div class="vent-item">
                    <i class="bi bi-shield-check"></i>

                    <div>
                        <strong>Compra segura</strong>
                        <span>Tus datos protegidos</span>
                    </div>
                </div>

                <div class="vent-item">
                    <i class="bi bi-headset"></i>

                    <div>
                        <strong>Soporte y asesoría</strong>
                        <span>Estamos para ayudarte</span>
                    </div>
                </div>

                <div class="vent-item">
                    <i class="bi bi-flower2"></i>

                    <div>
                        <strong>Productos de calidad</strong>
                        <span>Para tu bosque y jardín</span>
                    </div>
                </div>

            </section>

        </div>
    </main>

    <!-- FOOTER OFICIAL -->
    <footer class="footer">

        <div class="container-xl">

            <div class="footer-contenido">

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

    <!-- SCRIPTS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script src="{{ asset('js/buscador-productos.js') }}"></script>

</body>

</html>