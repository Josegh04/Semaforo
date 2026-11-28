
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historial de ventas — Bosque y Jardín</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>

<body class="pagina-inicio pagina-historial-ventas">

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
                            <li><a href="/ventas" class="active">Ventas</a></li>
                        @endif

                    @else
                        <li><a href="/reportar-falla">Reportar falla</a></li>
                    @endif
                </ul>
            </div>
        </div>
    </nav>

    <!-- ========== BANNER ========== -->
    <section class="hv-hero">
        <div class="hv-hero-contenido">
            <div class="hv-hero-icono"><i class="bi bi-cart3"></i></div>
            <div>
                <h1>Historial de ventas</h1>
                <p>Consulta las ventas que se han realizado en el establecimiento</p>
            </div>
        </div>
    </section>

    <!-- ========== CONTENIDO ========== -->
    <main class="hv-main">
        <div class="hv-contenedor">

            @if (count($ventas) === 0)

                <section class="hv-card">
                    <div class="hv-vacio">
                        <i class="bi bi-receipt"></i>
                        <h3>No hay ventas registradas</h3>
                        <p>Cuando registres una venta, aparecerá aquí.</p>
                        <a href="/venta" class="hv-btn-principal">Ir a venta actual</a>
                    </div>
                </section>

            @else

                <section class="hv-card">

                    <div class="hv-tabla-wrap">
                        <table class="hv-tabla">
                            <thead>
                                <tr>
                                    <th>Folio</th>
                                    <th>Fecha y hora</th>
                                    <th>Empleado</th>
                                    <th>Forma de pago</th>
                                    <th>Total</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($ventas as $venta)
                                    @php
                                        $pago = mb_strtolower(trim($venta->forma_pago ?? ''));

                                        if ($pago === 'efectivo') {
                                            $iconoPago = 'bi-cash';
                                            $clasePago = 'pay-ef';
                                        } elseif ($pago === 'transferencia') {
                                            $iconoPago = 'bi-bank';
                                            $clasePago = 'pay-tr';
                                        } else {
                                            $iconoPago = 'bi-credit-card-2-front-fill';
                                            $clasePago = 'pay-otro';
                                        }
                                    @endphp

                                    <tr>
                                        <td class="hv-folio">#{{ $venta->id }}</td>

                                        <td>
                                            {{ \Carbon\Carbon::parse($venta->fecha_venta)->format('d/m/Y') }}
                                            <small>{{ \Carbon\Carbon::parse($venta->fecha_venta)->format('H:i') }}</small>
                                        </td>

                                        <td>{{ $venta->nombre_empleado }}</td>

                                        <td>
                                            <span class="hv-pago {{ $clasePago }}">
                                                <i class="bi {{ $iconoPago }}"></i>
                                                {{ ucfirst($venta->forma_pago) }}
                                            </span>
                                        </td>

                                        <td><strong>${{ number_format($venta->total, 2) }}</strong></td>

                                        <td>
                                            <a href="/ventas/{{ $venta->id }}" class="hv-btn-det">
                                                <i class="bi bi-eye-fill"></i> Ver detalle
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                </section>

                <div class="hv-meta">
                    @php
                        $totalVentas = method_exists($ventas, 'total') ? $ventas->total() : count($ventas);
                    @endphp

                    <span>{{ $totalVentas }} {{ $totalVentas === 1 ? 'venta' : 'ventas' }}</span>

                    @if (method_exists($ventas, 'hasPages') && $ventas->hasPages())
                        <nav class="hv-pager" aria-label="Paginación">
                            @if (!$ventas->onFirstPage())
                                <a href="{{ $ventas->previousPageUrl() }}" class="hv-pg" aria-label="Anterior">
                                    <i class="bi bi-chevron-left"></i>
                                </a>
                            @endif

                            @foreach (range(1, $ventas->lastPage()) as $pagina)
                                <a href="{{ $ventas->url($pagina) }}"
                                   class="hv-pg {{ $pagina === $ventas->currentPage() ? 'active' : '' }}">
                                    {{ $pagina }}
                                </a>
                            @endforeach

                            @if ($ventas->hasMorePages())
                                <a href="{{ $ventas->nextPageUrl() }}" class="hv-pg" aria-label="Siguiente">
                                    <i class="bi bi-chevron-right"></i>
                                </a>
                            @endif
                        </nav>
                    @endif
                </div>

                <div class="hv-nota">
                    <span class="hv-nota-ic"><i class="bi bi-info-lg"></i></span>
                    <p>Aquí puedes consultar el historial de las ventas y abrir su detalle para imprimir el ticket.</p>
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
</body>

</html>
