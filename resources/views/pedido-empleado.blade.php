
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pedido #{{ $pedido->id }} - Bosque y Jardín</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>

<body class="pagina-inicio pagina-pedido-empleado">

    <!-- ========== ENCABEZADO OFICIAL ========== -->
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

    <!-- ========== CONTENIDO ========== -->
    <main class="pd-main pedido-detalle">
        <div class="pd-contenedor">

            <!-- ENCABEZADO DEL PEDIDO -->
            <header class="pd-head">

                <i class="bi bi-clipboard-check-fill"></i>

                <div>
                    <h1>Pedido #{{ $pedido->id }}</h1>
                    <p>Información del pedido realizado por el cliente.</p>
                </div>

                <span class="pd-pill pd-est-{{ \Illuminate\Support\Str::slug($pedido->estado) }}">
                    {{ $pedido->estado }}
                </span>

            </header>

            <!-- INFORMACIÓN DEL CLIENTE Y DEL PEDIDO -->
            <div class="pd-grid">

                <!-- CLIENTE -->
                <section class="pd-card">

                    <header class="pd-card-head">
                        <i class="bi bi-person-fill"></i>
                        <h2>Información del cliente</h2>
                    </header>

                    <div class="pd-card-body">

                        <div class="pd-kv">
                            <i class="bi bi-person-fill"></i>
                            <span class="k">Nombre:</span>
                            <span class="v">
                                {{ $pedido->cliente_nombre }}
                                {{ $pedido->cliente_apellido }}
                            </span>
                        </div>

                        <div class="pd-kv">
                            <i class="bi bi-envelope-fill"></i>
                            <span class="k">Correo:</span>
                            <span class="v">{{ $pedido->cliente_correo }}</span>
                        </div>

                        <div class="pd-kv">
                            <i class="bi bi-telephone-fill"></i>
                            <span class="k">Teléfono:</span>
                            <span class="v">
                                {{ $pedido->cliente_telefono ?? 'No registrado' }}
                            </span>
                        </div>

                    </div>
                </section>

                <!-- PEDIDO -->
                <section class="pd-card">

                    <header class="pd-card-head">
                        <i class="bi bi-calendar3"></i>
                        <h2>Información del pedido</h2>
                    </header>

                    <div class="pd-card-body">

                        <div class="pd-kv">
                            <i class="bi bi-calendar3"></i>
                            <span class="k">Fecha:</span>
                            <span class="v">
                                {{ \Carbon\Carbon::parse($pedido->fecha_pedido)->format('d/m/Y H:i') }}
                            </span>
                        </div>

                        <div class="pd-kv">
                            <i class="bi bi-hourglass-split"></i>
                            <span class="k">Fecha límite de pago:</span>
                            <span class="v">
                                @if ($pedido->fecha_limite_pago)
                                    {{ \Carbon\Carbon::parse($pedido->fecha_limite_pago)->format('d/m/Y H:i') }}
                                @else
                                    —
                                @endif
                            </span>
                        </div>

                        <div class="pd-kv">
                            <i class="bi bi-truck"></i>
                            <span class="k">Fecha de entrega:</span>
                            <span class="v">
                                @if ($pedido->fecha_entrega)
                                    {{ \Carbon\Carbon::parse($pedido->fecha_entrega)->format('d/m/Y H:i') }}
                                @else
                                    Aún no entregado
                                @endif
                            </span>
                        </div>

                        <div class="pd-kv">
                            <i class="bi bi-credit-card-2-front-fill"></i>
                            <span class="k">Forma de pago:</span>
                            <span class="v">{{ $pedido->forma_pago ?? '—' }}</span>
                        </div>

                        @if (!empty($pedido->referencia_pago))

                            <div class="pd-kv">
                                <i class="bi bi-tag-fill"></i>
                                <span class="k">Referencia del pago:</span>
                                <span class="v">{{ $pedido->referencia_pago }}</span>
                            </div>

                        @endif

                    </div>
                </section>

            </div>

            <!-- PRODUCTOS -->
            <section class="pd-tabla-card pedido-productos">

                <header class="pd-tabla-head">
                    <i class="bi bi-box-seam"></i>
                    <h2>Productos</h2>
                </header>

                <div class="pd-tabla-wrap">

                    <table class="pd-tabla">

                        <thead>
                            <tr>
                                <th>Imagen</th>
                                <th>Producto</th>
                                <th>Cantidad</th>
                                <th>Precio unitario</th>
                                <th>Descuento</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach ($detalles as $detalle)

                                @php
                                    $descuento = $detalle->descuento_porcentaje ?? 0;
                                    $precioFinal = $detalle->precio_unitario;

                                    $precioOriginal = $descuento > 0
                                        ? $precioFinal / (1 - $descuento / 100)
                                        : $precioFinal;
                                @endphp

                                <tr>

                                    <td>
                                        <div class="pd-img">

                                            @if (!empty($detalle->imagen))
                                                <img
                                                    src="{{ asset('storage/'.$detalle->imagen) }}"
                                                    alt="{{ $detalle->nombre }}">
                                            @else
                                                <i class="bi bi-image"></i>
                                            @endif

                                        </div>
                                    </td>

                                    <td class="pd-left">
                                        <span class="pd-pn">{{ $detalle->nombre }}</span>
                                    </td>

                                    <td>{{ $detalle->cantidad }}</td>

                                    <td>

                                        @if ($descuento > 0)

                                            <del class="pd-old">
                                                ${{ number_format($precioOriginal, 2) }}
                                            </del>

                                            <strong class="pd-final">
                                                ${{ number_format($precioFinal, 2) }}
                                            </strong>

                                        @else

                                            <strong>
                                                ${{ number_format($precioFinal, 2) }}
                                            </strong>

                                        @endif

                                    </td>

                                    <td>
                                        {{ $descuento > 0 ? $descuento.'%' : '0%' }}
                                    </td>

                                    <td>
                                        <strong>
                                            ${{ number_format($detalle->subtotal, 2) }}
                                        </strong>
                                    </td>

                                </tr>

                            @endforeach

                        </tbody>
                    </table>
                </div>
            </section>

            <!-- TOTAL Y ACCIONES -->
            <div class="pd-bottom">

                <!-- TOTAL -->
                <section class="pd-total pedido-total">

                    <span class="pd-total-ic">
                        <i class="bi bi-info-lg"></i>
                    </span>

                    <div>
                        <span class="pd-total-lbl">Total del pedido</span>

                        <strong>
                            ${{ number_format($pedido->total, 2) }}
                        </strong>
                    </div>

                </section>

                <!-- ACCIONES -->
                <section class="pd-acciones pedido-acciones">

                    <h2>
                        <i class="bi bi-arrow-repeat"></i>
                        Acciones del pedido
                    </h2>

                    @if (session('error'))
                        <div class="pd-alerta alerta-error">
                            {{ session('error') }}
                        </div>
                    @endif

                    <!-- PENDIENTE DE PAGO -->
                    @if ($pedido->id_estado === 1)

                        <form
                            method="POST"
                            action="/pedidos-empleado/{{ $pedido->id }}/estado"
                            class="form-pago pd-form-pago">

                            @csrf

                            <input type="hidden" name="accion" value="confirmar">

                            <label for="forma_pago" class="pd-label">
                                Forma de pago
                            </label>

                            <div class="pd-select">

                                <select name="forma_pago" id="forma_pago" required>
                                    <option value="">Selecciona una forma de pago</option>
                                    <option value="efectivo">Efectivo</option>
                                    <option value="transferencia">Transferencia</option>
                                    <option value="tarjeta">Tarjeta</option>
                                </select>

                                <i class="bi bi-chevron-down"></i>

                            </div>

                            <div id="contenedor-referencia" hidden>

                                <label
                                    for="referencia_pago"
                                    id="etiqueta-referencia"
                                    class="pd-label">

                                    Folio de la operación:

                                </label>

                                <input
                                    type="text"
                                    name="referencia_pago"
                                    id="referencia_pago"
                                    class="pd-input"
                                    maxlength="255"
                                    placeholder="Ingresa el folio de la operación">

                            </div>

                            <button type="submit" class="pd-btn pd-btn-ok">
                                <i class="bi bi-credit-card-2-front-fill"></i>
                                Confirmar pago
                            </button>

                        </form>

                        <form
                            method="POST"
                            action="/pedidos-empleado/{{ $pedido->id }}/estado"
                            class="pd-form-simple">

                            @csrf

                            <input type="hidden" name="accion" value="cancelar">

                            <button type="submit" class="pd-btn pd-btn-cancelar">
                                <i class="bi bi-x-lg"></i>
                                Cancelar pedido
                            </button>

                        </form>

                    @endif

                    <!-- PAGO CONFIRMADO -->
                    @if ($pedido->id_estado === 2)

                        <form
                            method="POST"
                            action="/pedidos-empleado/{{ $pedido->id }}/estado"
                            class="pd-form-simple">

                            @csrf

                            <input type="hidden" name="accion" value="listo">

                            <button type="submit" class="pd-btn pd-btn-ok">
                                <i class="bi bi-box-seam"></i>
                                Marcar listo para recoger
                            </button>

                        </form>

                    @endif

                    <!-- LISTO PARA RECOGER -->
                    @if ($pedido->id_estado === 3)

                        <form
                            method="POST"
                            action="/pedidos-empleado/{{ $pedido->id }}/estado"
                            class="pd-form-simple">

                            @csrf

                            <input type="hidden" name="accion" value="entregar">

                            <button type="submit" class="pd-btn pd-btn-ok">
                                <i class="bi bi-check-lg"></i>
                                Marcar como entregado
                            </button>

                        </form>

                    @endif

                    <!-- VOLVER -->
                    <a href="/pedidos" class="pd-btn pd-btn-volver">
                        <i class="bi bi-arrow-left"></i>
                        Volver a pedidos
                    </a>

                </section>

            </div>

        </div>
    </main>

    <!-- ========== FOOTER OFICIAL ========== -->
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
                        <li><a href="/terminos-condiciones">Términos y condiciones de venta</a></li>
                        <li><a href="/politica-privacidad">Política de privacidad</a></li>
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
    <script src="{{ asset('js/pedido-empleado.js') }}"></script>

</body>
</html>
