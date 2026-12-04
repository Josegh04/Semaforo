<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pedido realizado — Bosque y Jardín</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>
<body class="pagina-inicio pagina-pedido-realizado">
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
                    <input type="text"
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
    <!-- ========== MENÚ OFICIAL ========== -->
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
    <!-- ========== BANDA SUPERIOR ========== -->
    <div class="pr-banda"></div>
    <!-- ========== CONTENIDO ========== -->
    <main class="pr-main">
        <div class="pr-contenedor">
            <!-- ÉXITO -->
            <div class="pr-ok">
                <svg class="pr-ok-ic" viewBox="0 0 190 100" aria-hidden="true">
                    <g stroke="#2f9e4f" stroke-width="4" stroke-linecap="round" fill="none">
                        <path d="M28 20 L40 28" />
                        <path d="M20 46 L36 46" />
                        <path d="M28 72 L40 64" />
                        <path d="M162 20 L150 28" />
                        <path d="M170 46 L154 46" />
                        <path d="M162 72 L150 64" />
                    </g>
                    <circle cx="95" cy="46" r="48" fill="#3da35d" />
                    <path d="M72 47 L89 64 L121 30"
                        fill="none"
                        stroke="#fff"
                        stroke-width="9"
                        stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
                <h1>Pedido realizado</h1>
                <p>Tu pedido se registró correctamente.</p>
            </div>
            <!-- DATOS DEL PEDIDO -->
            <section class="pr-bar" aria-label="Datos del pedido">
                <div class="pr-bar-item">
                    <i class="bi bi-clipboard-check-fill"></i>
                    <div>
                        <span class="pr-lbl">Pedido</span>
                        <strong class="big">#{{ $pedido->id }}</strong>
                    </div>
                </div>
                <div class="pr-bar-item">
                    <i class="bi bi-calendar3"></i>
                    <div>
                        <span class="pr-lbl">Fecha del pedido</span>
                        <strong>
                            {{ \Carbon\Carbon::parse($pedido->fecha_pedido)->format('d/m/Y') }}
                        </strong>
                        <strong>
                            {{ \Carbon\Carbon::parse($pedido->fecha_pedido)->format('H:i') }}
                        </strong>
                    </div>
                </div>
                <div class="pr-bar-item">
                    <i class="bi bi-credit-card-2-front-fill"></i>
                    <div>
                        <span class="pr-lbl">Forma de pago</span>
                        <strong>{{ $pedido->forma_pago }}</strong>
                    </div>
                </div>
                <div class="pr-bar-item">
                    <i class="bi bi-hourglass-split"></i>
                    <div>
                        <span class="pr-lbl">Fecha límite de pago</span>
                        @if ($pedido->fecha_limite_pago)
                        <strong>
                            {{ \Carbon\Carbon::parse($pedido->fecha_limite_pago)->format('d/m/Y') }}
                        </strong>
                        <strong>
                            {{ \Carbon\Carbon::parse($pedido->fecha_limite_pago)->format('H:i') }}
                        </strong>
                        @else
                        <strong>—</strong>
                        @endif
                    </div>
                </div>
                <div class="pr-bar-item pr-bar-estado">
                    <span class="pr-lbl">Estado</span>
                    <span class="pr-pill pr-est-{{ \Illuminate\Support\Str::slug($pedido->estado) }}">
                        {{ $pedido->estado }}
                    </span>
                </div>
            </section>
            <!-- RESUMEN DE PRODUCTOS -->
            <section class="pr-card">
                <header class="pr-card-head">
                    <i class="bi bi-cart3"></i>
                    <h2>Productos del pedido</h2>
                </header>
                <div class="pr-tabla-wrap">
                    <table class="pr-tabla">
                        <thead>
                            <tr>
                                <th>Imagen</th>
                                <th>Producto</th>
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
                            /* PORCENTAJE DE IVA */
                            $ivaPorcentaje = $detalle->iva_porcentaje ?? 0;
                            /* IVA DEL PRODUCTO */
                            $ivaProducto = $detalle->iva ?? 0;
                            /* TOTAL DEL PRODUCTO CON IVA */
                            $totalProducto = round($detalle->subtotal + $ivaProducto, 2);
                            @endphp
                            <tr>
                                <td>
                                    <div class="pr-img">
                                        @if (!empty($detalle->imagen ?? null))
                                        <img src="{{ asset('storage/'.$detalle->imagen) }}"
                                            alt="{{ $detalle->nombre }}">
                                        @else
                                        <i class="bi bi-image"></i>
                                        @endif
                                    </div>
                                </td>
                                <td class="pr-left">
                                    <span class="pr-pn">
                                        {{ $detalle->nombre }}
                                    </span>
                                </td>
                                <td>
                                    {{ $detalle->cantidad }}
                                </td>
                                <td>
                                    @if ($pct > 0)
                                    <del class="pr-old">
                                        ${{ number_format($detalle->precio_unitario / (1 - $pct / 100), 2) }}
                                    </del>
                                    <strong class="pr-final">
                                        ${{ number_format($detalle->precio_unitario, 2) }}
                                    </strong>
                                    <span class="pr-off">
                                        {{ $pct }}% de descuento
                                    </span>
                                    @else
                                    ${{ number_format($detalle->precio_unitario, 2) }}
                                    @endif
                                </td>
                                <!-- SUBTOTAL -->
                                <td>
                                    <strong>
                                        ${{ number_format($detalle->subtotal, 2) }}
                                    </strong>
                                </td>
                                <!-- IVA -->
                                <td>
                                    <span>
                                        {{ $ivaPorcentaje }}%
                                    </span>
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
                <!-- RESUMEN DEL PEDIDO -->
                <div class="pr-resumen-totales">
                    <div class="pr-resumen-fila">
                        <span>Subtotal</span>
                        <strong>${{ number_format($pedido->subtotal, 2) }}</strong>
                    </div>
                    <div class="pr-resumen-fila">
                        <span>IVA</span>
                        <strong>${{ number_format($pedido->iva, 2) }}</strong>
                    </div>
                    <div class="pr-resumen-total">
                        <span>Total del pedido</span>
                        <strong>${{ number_format($pedido->total, 2) }}</strong>
                    </div>
                </div>
            </section>
            <!-- AVISO DE PAGO PENDIENTE -->
            @if ((int) $pedido->id_estado === 1)
            <div class="pr-nota">
                <div class="pr-nota-encabezado">
                    <span class="pr-nota-ic">
                        <i class="bi bi-clock-history"></i>
                    </span>
                    <div>
                        <strong>Pago pendiente</strong>
                        <span class="pr-nota-subtitulo">Tu pedido está reservado temporalmente</span>
                    </div>
                </div>
                <div class="pr-nota-contenido">
                    <p>
                        @if ($pedido->forma_pago === 'Transferencia')
                        Realiza la transferencia dentro de las próximas
                        24 horas para conservar la reserva de tus productos.
                        @else
                        Realiza el pago en la tienda dentro de las próximas
                        24 horas para conservar la reserva de tus productos.
                        @endif
                    </p>
                    <div class="pr-nota-advertencia">
                        <i class="bi bi-info-circle-fill"></i>
                        <span>
                            Si el pago no se realiza dentro del plazo, el pedido
                            podrá cancelarse y los productos volverán a estar disponibles.
                        </span>
                    </div>
                    @if ($pedido->forma_pago === 'Transferencia')
                    <div class="pr-transferencia">
                        <div class="pr-transferencia-info">
                            <i class="bi bi-file-earmark-pdf-fill"></i>
                            <div>
                                <strong>¿Vas a pagar por transferencia?</strong>
                                <span>Consulta los datos bancarios y las instrucciones de pago.</span>
                            </div>
                        </div>
                        <a href="/pedido/{{ $pedido->id }}/transferencia"
                            class="pr-btn-transferencia"
                            target="_blank">
                            <i class="bi bi-download"></i>
                            Descargar instrucciones
                        </a>
                    </div>
                    @endif
                </div>
            </div>
            @endif
            <!-- BOTONES -->
            <div class="pr-cta">
                <a href="/productos" class="pr-btn-out">
                    <i class="bi bi-grid"></i>
                    Seguir comprando
                </a>
                <a href="/mis-pedidos" class="pr-btn-main">
                    <i class="bi bi-clipboard-check-fill"></i>
                    Ver mis pedidos
                </a>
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/buscador-productos.js') }}"></script>
</body>
</html>
