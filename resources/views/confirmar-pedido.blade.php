<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmar pedido — Bosque y Jardín</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>

<body class="pagina-inicio pagina-confirmar-pedido">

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
                    <button type="button" aria-label="Buscar">
                        <i class="bi bi-search"></i>
                    </button>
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
    <section class="cp-hero">
        <div class="cp-hero-contenido">
            <div class="cp-hero-icono">
                <i class="bi bi-cart-check"></i>
            </div>

            <div>
                <h1>Confirmar pedido</h1>
                <p>Revisa los productos y confirma tu pedido</p>
            </div>
        </div>
    </section>

    <!-- ========== CONTENIDO ========== -->
    <main class="cp-main confirmar-pedido">
        <div class="cp-contenedor">

            <!-- PRODUCTOS -->
            <section class="cp-card">
                <header class="cp-card-head">
                    <i class="bi bi-box-seam"></i>
                    <h2>Productos</h2>
                </header>

                <div class="cp-tabla-wrap">
                    <table class="cp-tabla">
                        <thead>
                            <tr>
                                <th colspan="2">Producto</th>
                                <th>Cantidad</th>
                                <th>Precio unitario</th>
                                <th>Subtotal</th>
                                <th>IVA</th>
                                <th>Total</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($detalles as $detalle)
                            @php
                            $pct = $detalle->descuento_porcentaje ?? 0;

                            /* PRECIO CON DESCUENTO */

                            $precioFinal = round(
                            $detalle->precio * (1 - $pct / 100),
                            2
                            );

                            /* SUBTOTAL DEL PRODUCTO */

                            $subtotalProducto = round(
                            $precioFinal * $detalle->cantidad,
                            2
                            );

                            /* CALCULAR IVA */

                            $ivaPorcentaje = $detalle->iva_porcentaje ?? 0;

                            $ivaProducto = round(
                            $subtotalProducto * ($ivaPorcentaje / 100),
                            2
                            );

                            /* TOTAL CON IVA */

                            $totalProducto = round(
                            $subtotalProducto + $ivaProducto,
                            2
                            );
                            @endphp

                            <tr>
                                <td class="cp-td-img">
                                    <div class="cp-img">
                                        @if (!empty($detalle->imagen ?? null))
                                        <img src="{{ asset('storage/' . $detalle->imagen) }}"
                                            alt="{{ $detalle->nombre }}">
                                        @else
                                        <i class="bi bi-image"></i>
                                        @endif
                                    </div>
                                </td>

                                <td class="cp-left">
                                    <span class="cp-pn">{{ $detalle->nombre }}</span>
                                </td>

                                <td>{{ $detalle->cantidad }}</td>

                                <td>
                                    @if ($pct > 0)
                                    <del class="cp-old">
                                        ${{ number_format($detalle->precio, 2) }}
                                    </del>

                                    <strong>
                                        ${{ number_format($precioFinal, 2) }}
                                    </strong>

                                    <span class="cp-off">
                                        {{ $pct }}% de descuento
                                    </span>
                                    @else
                                    ${{ number_format($detalle->precio, 2) }}
                                    @endif
                                </td>

                                <!-- SUBTOTAL -->
                                <td>
                                    <strong>
                                        ${{ number_format($subtotalProducto, 2) }}
                                    </strong>
                                </td>

                                <!-- IVA -->
                                <td>
                                    <span>{{ $ivaPorcentaje }}%</span>
                                    <strong>
                                        ${{ number_format($ivaProducto, 2) }}
                                    </strong>
                                </td>

                                <!-- TOTAL CON IVA -->
                                <td>
                                    <strong>
                                        ${{ number_format($totalProducto, 2) }}
                                    </strong>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- INFORMACIÓN Y TOTAL -->
            <div class="cp-grid">

                <!-- INFORMACIÓN DEL PEDIDO -->
                <section class="cp-panel">
                    <header class="cp-panel-head">
                        <i class="bi bi-info-circle-fill"></i>
                        <h2>Información del pedido</h2>
                    </header>

                    <div class="cp-panel-body">

                        <div class="cp-kv">
                            <i class="bi bi-credit-card-2-front-fill"></i>

                            <div>
                                <strong>Forma de pago</strong>

                                <div class="mt-2">
                                    <label class="d-block mb-2">
                                        <input type="radio"
                                            name="forma_pago"
                                            value="Efectivo"
                                            required
                                            checked
                                            form="form-pedido">

                                        <strong>Efectivo</strong>

                                        <span class="d-block">
                                            Realiza el pago directamente en la tienda.
                                        </span>
                                    </label>

                                    <label class="d-block">
                                        <input type="radio"
                                            name="forma_pago"
                                            value="Transferencia"
                                            required
                                            form="form-pedido">

                                        <strong>Transferencia</strong>

                                        <span class="d-block">
                                            Realiza el pago mediante transferencia bancaria.
                                        </span>
                                    </label>
                                </div>
                            </div>
                        </div>
                </section>

                <!-- RESUMEN -->
                <section class="cp-panel">
                    <header class="cp-panel-head">
                        <i class="bi bi-tag-fill"></i>
                        <h2>Resumen</h2>
                    </header>

                    <div class="cp-resumen-body">

                        <div class="cp-kv">
                            <strong>Subtotal:</strong>
                            <span>${{ number_format($subtotal, 2) }}</span>
                        </div>

                        <div class="cp-kv">
                            <strong>IVA:</strong>
                            <span>${{ number_format($ivaTotal, 2) }}</span>
                        </div>

                        <div class="cp-total">
                            <span>Total a pagar:</span>
                            <strong>${{ number_format($total, 2) }}</strong>
                        </div>

                    </div>
                </section>

            </div>

            <!-- AVISO -->
            <div class="cp-nota">
                <span class="cp-nota-ic">
                    <i class="bi bi-info-lg"></i>
                </span>

                <div>
                    <strong>Información importante</strong>

                    <p>Tus productos se reservarán cuando confirmes el pedido.</p>

                    <p id="aviso-pago">
                        Tendrás 24 horas para realizar el pago en la tienda.
                    </p>

                    <p>
                        Si el pago no se realiza dentro del plazo, el pedido podrá
                        cancelarse y los productos volverán a estar disponibles.
                    </p>
                </div>
            </div>
    </main>

    <!-- ========== FOOTER OFICIAL ========== -->
    <footer class="footer">
        <div class="container-xl">
            <div class="footer-contenido">

                <div class="footer-marca">
                    <!-- ACCIONES -->
                    <div class="cp-cta">

                        <a href="/carrito" class="cp-btn-out">
                            <i class="bi bi-chevron-left"></i>
                            Volver al carrito
                        </a>

                        <form method="POST"
                            action="/carrito/realizar-pedido"
                            id="form-pedido">

                            @csrf

                            <button type="submit" class="cp-btn-main">
                                <i class="bi bi-check-lg"></i>
                                Confirmar pedido
                            </button>

                        </form>

                    </div>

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
                            <span>© 2026 Bosque y Jardín. Todos los derechos reservados.</span>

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
                <script>
                    /* CAMBIAR AVISO SEGÚN LA FORMA DE PAGO */

                    const opcionesPago = document.querySelectorAll('input[name="forma_pago"]');
                    const avisoPago = document.getElementById('aviso-pago');

                    opcionesPago.forEach(opcion => {
                        opcion.addEventListener('change', function() {

                            if (this.value === 'Transferencia') {
                                avisoPago.textContent =
                                    'Tendrás 24 horas para realizar la transferencia bancaria.';
                            } else {
                                avisoPago.textContent =
                                    'Tendrás 24 horas para realizar el pago en la tienda.';
                            }

                        });
                    });
                </script>
</body>

</html>