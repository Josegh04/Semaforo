
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pedidos - Bosque y Jardín</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>

<body class="pagina-inicio pagina-pedidos-empleado">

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
                            <button type="submit" class="top-logout">Cerrar sesión</button>
                        </form>

                    @elseif (session('tipo_usuario') === 'empleado')

                        <span class="usuario-saludo">
                            Hola, {{ session('empleado_nombre') }}
                        </span>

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

                    <li>
                        <a href="/productos">Productos</a>
                    </li>

                    @if (session('tipo_usuario') === 'cliente')

                        <li><a href="/mis-pedidos">Mis pedidos</a></li>
                        <li><a href="/reportar-falla">Reportar falla</a></li>

                    @elseif (session('tipo_usuario') === 'empleado')

                        @if (session('empleado_puesto') === 'Administrador')

                            <li><a href="/inventario">Inventario</a></li>
                            <li><a href="/pedidos" class="active">Pedidos</a></li>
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
    <section class="pe-hero">
        <div class="pe-hero-contenido">

            <div class="pe-hero-icono">
                <i class="bi bi-clipboard-check-fill"></i>
            </div>

            <div>
                <h1>Pedidos</h1>
                <p>Consulta y administra los pedidos realizados por los clientes</p>
            </div>

        </div>
    </section>

    <!-- ========== CONTENIDO ========== -->
    <main class="pe-main">
        <div class="pe-contenedor">

            @if ($pedidos->isEmpty())

                <section class="pe-card">
                    <div class="pe-vacio">
                        <i class="bi bi-clipboard-x"></i>
                        <h3>No hay pedidos registrados</h3>
                        <p>Cuando un cliente realice un pedido, aparecerá aquí.</p>
                    </div>
                </section>

            @else

                <section class="pe-card">

                    <header class="pe-card-head">
                        <i class="bi bi-clipboard-check"></i>
                        <h2>Lista de pedidos</h2>
                    </header>

                    <div class="pe-tabla-wrap">

                        <table class="pe-tabla">

                            <thead>
                                <tr>
                                    <th>Pedido</th>
                                    <th>Cliente</th>
                                    <th>Estado</th>
                                    <th>Total</th>
                                    <th>Fecha pedido</th>
                                    <th>Fecha entrega</th>
                                    <th>Fecha cancelación</th>
                                    <th>Acción</th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach ($pedidos as $pedido)

                                    <tr>

                                        <td class="pe-folio">
                                            #{{ $pedido->id }}
                                        </td>

                                        <td class="pe-left">
                                            {{ $pedido->cliente_nombre }}
                                            {{ $pedido->cliente_apellido }}
                                        </td>

                                        <td>
                                            <span class="pe-estado pe-estado-{{ \Illuminate\Support\Str::slug($pedido->estado) }}">
                                                {{ $pedido->estado }}
                                            </span>
                                        </td>

                                        <td>
                                            <strong>${{ number_format($pedido->total, 2) }}</strong>
                                        </td>

                                        <td>
                                            {{ \Carbon\Carbon::parse($pedido->fecha_pedido)->format('d/m/Y') }}
                                            <small>
                                                {{ \Carbon\Carbon::parse($pedido->fecha_pedido)->format('H:i') }}
                                            </small>
                                        </td>

                                        <td>
                                            @if ($pedido->fecha_entrega)

                                                {{ \Carbon\Carbon::parse($pedido->fecha_entrega)->format('d/m/Y') }}

                                                <small>
                                                    {{ \Carbon\Carbon::parse($pedido->fecha_entrega)->format('H:i') }}
                                                </small>

                                            @else

                                                <span class="pe-dash">—</span>

                                            @endif
                                        </td>

                                        <td>
                                            @if ($pedido->fecha_cancelacion)

                                                {{ \Carbon\Carbon::parse($pedido->fecha_cancelacion)->format('d/m/Y') }}

                                                <small>
                                                    {{ \Carbon\Carbon::parse($pedido->fecha_cancelacion)->format('H:i') }}
                                                </small>

                                            @else

                                                <span class="pe-dash">—</span>

                                            @endif
                                        </td>

                                        <td>
                                            <a href="/pedidos-empleado/{{ $pedido->id }}"
                                               class="pe-btn-ver">
                                                <i class="bi bi-eye-fill"></i> Ver
                                            </a>
                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                    <!-- Paginación -->
                    <div class="pe-meta">

                        @php
                            $totalPedidos = method_exists($pedidos, 'total')
                                ? $pedidos->total()
                                : count($pedidos);
                        @endphp

                        <span>
                            {{ $totalPedidos }}
                            {{ $totalPedidos === 1 ? 'pedido' : 'pedidos' }}
                        </span>

                        @if (method_exists($pedidos, 'hasPages') && $pedidos->hasPages())

                            <nav class="pe-pager" aria-label="Paginación">

                                @if (!$pedidos->onFirstPage())
                                    <a href="{{ $pedidos->previousPageUrl() }}"
                                       class="pe-pg" aria-label="Anterior">
                                        <i class="bi bi-chevron-left"></i>
                                    </a>
                                @endif

                                @foreach (range(1, $pedidos->lastPage()) as $pagina)

                                    <a href="{{ $pedidos->url($pagina) }}"
                                       class="pe-pg {{ $pagina === $pedidos->currentPage() ? 'active' : '' }}">
                                        {{ $pagina }}
                                    </a>

                                @endforeach

                                @if ($pedidos->hasMorePages())
                                    <a href="{{ $pedidos->nextPageUrl() }}"
                                       class="pe-pg" aria-label="Siguiente">
                                        <i class="bi bi-chevron-right"></i>
                                    </a>
                                @endif

                            </nav>

                        @endif

                    </div>

                </section>

                <div class="pe-nota">
                    <span class="pe-nota-ic">
                        <i class="bi bi-info-lg"></i>
                    </span>

                    <p>
                        Aquí puedes ver el estado de los pedidos y consultar su detalle.
                    </p>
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
