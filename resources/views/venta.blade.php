<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Venta actual — Bosque y Jardín</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>

<body class="pagina-inicio pagina-venta-actual">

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
                    <li>
                        <a href="/">
                            <i class="bi bi-house-door-fill"></i> Inicio
                        </a>
                    </li>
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
                    <li><a href="/venta" class="active">Venta actual</a></li>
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
    <section class="vt-hero">
        <div class="vt-hero-contenido">
            <div class="vt-hero-icono">
                <i class="bi bi-cart3"></i>
            </div>
            <div>
                <h1>Venta actual</h1>
                <p>Revisa los productos antes de confirmar el cobro</p>
            </div>
        </div>
    </section>

    <!-- ========== CONTENIDO ========== -->
    <main class="vt-main">
        <div class="vt-contenedor">

            @if (session('success'))
            <div class="vt-alerta exito">
                {{ session('success') }}
            </div>
            @endif

            @if (session('error'))
            <div class="vt-alerta error">
                {{ session('error') }}
            </div>
            @endif

            @if (count($productosVenta) === 0)

            <section class="vt-card">
                <div class="vt-vacio">
                    <i class="bi bi-cart-x"></i>
                    <h3>No hay productos en la venta</h3>
                    <p>Agrega productos desde el catálogo para comenzar.</p>
                    <a href="/productos" class="vt-btn-principal">
                        Ir a productos
                    </a>
                </div>
            </section>

            @else

            <div class="vt-layout">

                <!-- PRODUCTOS -->
                <div class="vt-izq">

                    <section class="vt-card">
                        <header class="vt-card-head">
                            <i class="bi bi-cart3"></i>
                            <h2>Productos de la venta</h2>
                        </header>

                        <div class="vt-tabla-wrap">
                            <table class="vt-tabla">
                                <thead>
                                    <tr>
                                        <th>Imagen</th>
                                        <th>Producto</th>
                                        <th>Precio</th>
                                        <th>Cantidad</th>
                                        <th>Subtotal</th>
                                        <th>IVA</th>
                                        <th>Total</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($productosVenta as $p)
                                    <tr class="fila-venta"
                                        data-id="{{ $p['id_producto'] }}"
                                        data-precio-unitario="{{ $p['precio'] * (1 - $p['descuento_porcentaje'] / 100) }}"
                                        data-iva-porcentaje="{{ $p['iva_porcentaje'] }}">

                                        <td>
                                            <div class="vt-img">
                                                @if (!empty($p['imagen'] ?? null))
                                                <img src="{{ asset('storage/'.$p['imagen']) }}"
                                                    alt="{{ $p['nombre'] }}">
                                                @else
                                                <i class="bi bi-image"></i>
                                                @endif
                                            </div>
                                        </td>

                                        <td class="vt-left">
                                            <span class="vt-pn">{{ $p['nombre'] }}</span>
                                        </td>

                                        <td>
                                            @if ($p['descuento_porcentaje'] > 0)
                                            <del class="vt-old">
                                                ${{ number_format($p['precio'], 2) }}
                                            </del>

                                            <span class="vt-off">
                                                {{ $p['descuento_porcentaje'] }}% de descuento
                                            </span>

                                            <strong>
                                                ${{ number_format($p['precio'] * (1 - $p['descuento_porcentaje'] / 100), 2) }}
                                            </strong>
                                            @else
                                            <strong>
                                                ${{ number_format($p['precio'], 2) }}
                                            </strong>
                                            @endif
                                        </td>

                                        <td>
                                            <div class="control-cantidad-venta">
                                                <button type="button"
                                                    class="btn-cantidad-venta"
                                                    data-cambio="-1"
                                                    data-id="{{ $p['id_producto'] }}"
                                                    aria-label="Quitar uno">
                                                    −
                                                </button>

                                                <input type="number"
                                                    class="cantidad-venta"
                                                    value="{{ $p['cantidad'] }}"
                                                    min="1"
                                                    max="{{ $p['stock_disponible'] }}"
                                                    readonly>

                                                <button type="button"
                                                    class="btn-cantidad-venta"
                                                    data-cambio="1"
                                                    data-id="{{ $p['id_producto'] }}"
                                                    aria-label="Agregar uno">
                                                    +
                                                </button>
                                            </div>
                                        </td>

                                        <td class="subtotal-venta">
                                            ${{ number_format($p['subtotal'], 2) }}
                                        </td>

                                        <td class="iva-venta">
                                            {{ $p['iva_porcentaje'] }} %
                                            <br>
                                            ${{ number_format($p['iva'], 2) }}
                                        </td>

                                        <td class="total-producto-venta">
                                            ${{ number_format($p['total'], 2) }}
                                        </td>

                                        <td>
                                            <form method="POST"
                                                action="/venta/eliminar/{{ $p['id_producto'] }}"
                                                class="form-eliminar-venta">
                                                @csrf

                                                <button type="submit" class="vt-btn-quitar">
                                                    <i class="bi bi-trash-fill"></i>
                                                    Quitar
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </section>

                    <div class="vt-nota">
                        <span class="vt-nota-ic">
                            <i class="bi bi-info-lg"></i>
                        </span>
                        <div>
                            <strong>Información importante</strong>
                            <p>Verifica los productos y el total antes de confirmar la venta.</p>
                        </div>
                    </div>

                    <a href="/productos" class="vt-btn-seguir">
                        <i class="bi bi-arrow-left"></i>
                        Seguir agregando productos
                    </a>

                </div>

                <!-- RESUMEN Y CONFIRMACIÓN -->
                <aside class="vt-resumen">

                    <header class="vt-resumen-head">
                        <i class="bi bi-journal-text"></i>
                        <h2>Resumen de venta</h2>
                    </header>

                    <div class="vt-resumen-body">

                        <div class="vt-fila">
                            <span>Subtotal:</span>
                            <span id="subtotal-venta">
                                ${{ number_format(array_sum(array_column($productosVenta, 'subtotal')), 2) }}
                            </span>
                        </div>

                        <div class="vt-fila">
                            <span>IVA:</span>
                            <span id="iva-venta">
                                ${{ number_format(array_sum(array_column($productosVenta, 'iva')), 2) }}
                            </span>
                        </div>

                        <div class="vt-fila total">
                            <span>Total:</span>
                            <span id="total-venta">
                                ${{ number_format($totalVenta, 2) }}
                            </span>
                        </div>

                        <hr>


                        <form method="POST" action="/venta/confirmar">
                            @csrf
                            <label for="forma_pago" class="vt-label">
                                Forma de pago
                            </label>
                            <select name="forma_pago"
                                id="forma_pago"
                                class="vt-select"
                                required>
                                <option value="">Selecciona una forma de pago</option>
                                <option value="efectivo">Efectivo</option>
                                <option value="transferencia">Transferencia</option>
                            </select>
                            <div id="contenedor-efectivo" class="vt-referencia" hidden>
                                <label for="efectivo_recibido" class="vt-label">
                                    Efectivo recibido
                                </label>
                                <input type="number"
                                    name="efectivo_recibido"
                                    id="efectivo_recibido"
                                    class="vt-input"
                                    min="0"
                                    step="0.01"
                                    placeholder="Ingresa el importe recibido">
                                <div id="mensaje-cambio" class="vt-nota" hidden>
                                    <span class="vt-nota-ic">
                                        <i class="bi bi-cash-coin"></i>
                                    </span>
                                    <div>
                                        <strong>Cambio:</strong>
                                        <p id="cambio-calculado">$0.00</p>
                                    </div>
                                </div>
                            </div>
                            <div id="contenedor-referencia" class="vt-referencia" hidden>
                                <label for="referencia_pago" class="vt-label">
                                    Folio de la operación
                                </label>
                                <input type="text"
                                    name="referencia_pago"
                                    id="referencia_pago"
                                    class="vt-input"
                                    maxlength="255"
                                    placeholder="Ingresa el folio de la operación">
                            </div>
                            <button type="submit" class="vt-btn-confirmar">
                                <i class="bi bi-check-circle"></i>
                                Confirmar venta
                                <i class="bi bi-chevron-right"></i>
                            </button>
                        </form>
                    </div>
                </aside>

            </div>

            @endif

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

    @if (session('tipo_usuario') === 'empleado' && session('empleado_puesto') === 'Vendedor')
    <script src="{{ asset('js/ventas.js') }}"></script>
    @endif

</body>

</html>