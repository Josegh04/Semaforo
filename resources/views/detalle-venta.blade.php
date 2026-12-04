<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle de venta #{{ $venta->id }} — Bosque y Jardín</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Fuentes -->
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- CSS general -->
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>

<body class="pagina-inicio pagina-detalle-venta">

    @php
    // SUBTOTAL ORIGINAL ANTES DE DESCUENTOS
    $subtotalOriginal = 0;

    foreach ($detalles as $d) {
    $subtotalOriginal +=
    (float) $d->precio_unitario * (int) $d->cantidad;
    }

    // SUBTOTAL DESPUÉS DE DESCUENTOS
    $subtotal = (float) ($venta->subtotal ?? 0);

    // DESCUENTOS APLICADOS
    $descuentos = max(0, $subtotalOriginal - $subtotal);

    // IVA TOTAL DE LA VENTA
    $ivaTotal = (float) ($venta->iva ?? 0);
    @endphp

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
    <section class="dv-hero">
        <div class="dv-hero-contenido">

            <div class="dv-hero-icono">
                <i class="bi bi-file-earmark-text"></i>
            </div>

            <div>
                <h1>Detalle de venta #{{ $venta->id }}</h1>
                <p>Consulta la información completa de esta venta</p>
            </div>

        </div>
    </section>

    <!-- ========== CONTENIDO ========== -->
    <main class="dv-main-pagina">
        <div class="dv-contenedor">


            <!-- ========== TICKET PARA IMPRESIÓN (oculto en pantalla) ========== -->
            <div id="ticket-impresion">

                <!-- ENCABEZADO DEL NEGOCIO -->
                <div class="tk-head">

                    <img src="{{ asset('storage/LOGOS/logo%20bosques%20y%20jardines.jpeg') }}"
                        alt="Logo Bosque y Jardín" class="tk-logo">

                    <p class="tk-nombre">Bosque y Jardín</p>
                    <p class="tk-sub">Motosierras "El Semáforo"</p>
                    <p class="tk-dir">
                        JAIME RAMIREZ GOMEZ<br>
                        RFC: RAGJ700421LX7<br>
                        BLVD. NORTE NO. 51 B<br>
                        COMITÁN DE DOMÍNGUEZ, CHIAPAS<br>
                        C.P. 30060<br>
                        Correo: jaimeelohim7@gmail.com<br>
                        Tel: 9636882082
                    </p>

                </div>

                <hr class="tk-linea-doble">

                <p class="tk-titulo">Comprobante de venta</p>

                <hr class="tk-linea">

                <!-- DATOS DE LA VENTA -->
                <div class="tk-dato">
                    <span>Folio:</span>
                    <span>#{{ $venta->id }}</span>
                </div>

                <div class="tk-dato">
                    <span>Fecha:</span>
                    <span>{{ \Carbon\Carbon::parse($venta->fecha_venta)->format('d/m/Y H:i') }}</span>
                </div>

                <div class="tk-dato">
                    <span>Atendió:</span>
                    <span>{{ $venta->nombre_empleado }}</span>
                </div>

                <div class="tk-dato">
                    <span>Pago:</span>
                    <span>{{ ucfirst($venta->forma_pago) }}</span>
                </div>

                @if($venta->referencia_pago)
                <div class="tk-dato">
                    <span>Referencia:</span>
                    <span>{{ $venta->referencia_pago }}</span>
                </div>
                @endif

                <hr class="tk-linea">

                <!-- ENCABEZADOS DE PRODUCTOS -->
                <div class="tk-cabecera">
                    <span>Producto</span>
                    <span>Importe</span>
                </div>

                <!-- PRODUCTOS -->
                @foreach($detalles as $detalle)

                @php
                $descTk = (float) ($detalle->descuento_porcentaje ?? 0);
                $finalTk = (float) $detalle->precio_unitario * (1 - $descTk / 100);
                @endphp

                <div class="tk-producto">

                    <p class="tk-prod-nombre">
                        {{ $detalle->nombre_producto }}
                    </p>

                    <div class="tk-prod-linea">
                        <span>
                            {{ $detalle->cantidad }} x ${{ number_format($finalTk, 2) }}
                        </span>

                        <span>
                            ${{ number_format($detalle->subtotal, 2) }}
                        </span>
                    </div>

                    <p class="tk-prod-desc">
                        IVA ({{ $detalle->iva_porcentaje }}%):
                        ${{ number_format($detalle->iva, 2) }}
                    </p>

                    @if($descTk > 0)
                    <p class="tk-prod-desc">
                        Precio original ${{ number_format($detalle->precio_unitario, 2) }}
                        ({{ $descTk }}% de descuento)
                    </p>
                    @endif

                </div>

                @endforeach

                <hr class="tk-linea">
                <!-- TOTALES -->

                <div class="tk-fila">
                    <span>Subtotal:</span>
                    <span>${{ number_format($subtotal, 2) }}</span>
                </div>

                @if($descuentos > 0)
                <div class="tk-fila">
                    <span>Descuentos:</span>
                    <span>-${{ number_format($descuentos, 2) }}</span>
                </div>
                @endif

                <div class="tk-fila">
                    <span>IVA:</span>
                    <span>${{ number_format($ivaTotal, 2) }}</span>
                </div>

                <hr class="tk-linea-doble">

                <div class="tk-total">
                    <span>TOTAL:</span>
                    <span>${{ number_format($venta->total, 2) }}</span>
                </div>
                @if($venta->forma_pago === 'efectivo')
                <div class="tk-fila">
                    <span>Efectivo recibido:</span>
                    <span>${{ number_format($venta->efectivo_recibido ?? 0, 2) }}</span>
                </div>
                <div class="tk-fila">
                    <span>Cambio:</span>
                    <span>${{ number_format($venta->cambio ?? 0, 2) }}</span>
                </div>
                @endif

                <hr class="tk-linea-doble">

                <!-- PIE DEL TICKET -->
                <p class="tk-gracias">¡Gracias por su compra!</p>

                <p class="tk-pie">
                    Conserve este comprobante para<br>
                    cualquier aclaración.
                </p>

                <p class="tk-fin">- - - - - - - - - - - -</p>

            </div>


            <!-- ========== DATOS GENERALES ========== -->
            <section class="dv-bar" aria-label="Datos de la venta">

                <div class="dv-bar-item">
                    <span class="dv-ic solid">
                        <i class="bi bi-hash"></i>
                    </span>

                    <div>
                        <span class="dv-lbl">Folio de venta</span>
                        <strong class="big">#{{ $venta->id }}</strong>
                    </div>
                </div>

                <div class="dv-bar-item">
                    <span class="dv-ic">
                        <i class="bi bi-calendar3"></i>
                    </span>

                    <div>
                        <span class="dv-lbl">Fecha</span>

                        <strong>
                            {{ \Carbon\Carbon::parse($venta->fecha_venta)->format('d/m/Y') }}
                        </strong>

                        <small>
                            {{ \Carbon\Carbon::parse($venta->fecha_venta)->format('H:i') }}
                            h
                        </small>
                    </div>
                </div>

                <div class="dv-bar-item">
                    <span class="dv-ic solid">
                        <i class="bi bi-person-fill"></i>
                    </span>

                    <div>
                        <span class="dv-lbl">Empleado</span>
                        <strong>{{ $venta->nombre_empleado }}</strong>
                    </div>
                </div>

                <div class="dv-bar-item">
                    <span class="dv-ic">
                        <i class="bi bi-credit-card-2-front-fill"></i>
                    </span>

                    <div>
                        <span class="dv-lbl">Forma de pago</span>
                        <strong>{{ ucfirst($venta->forma_pago) }}</strong>

                        @if($venta->referencia_pago)
                        <small>Ref: {{ $venta->referencia_pago }}</small>
                        @endif
                    </div>
                </div>

            </section>

            <div class="dv-layout">

                <!-- ========== PRODUCTOS VENDIDOS ========== -->
                <div class="dv-izq">

                    <section class="dv-tabla-card">

                        <header class="dv-tabla-head">
                            <i class="bi bi-box-seam"></i>
                            <h2>Productos vendidos</h2>
                        </header>

                        <div class="dv-tabla-wrap">

                            <table class="dv-tabla">
                                <thead>
                                    <tr>
                                        <th>Imagen</th>
                                        <th>Producto</th>
                                        <th>Cantidad</th>
                                        <th>Precio original</th>
                                        <th>Descuento</th>
                                        <th>Precio final</th>
                                        <th>Subtotal</th>
                                        <th>IVA</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach($detalles as $detalle)

                                    @php
                                    $descuento = (float) ($detalle->descuento_porcentaje ?? 0);
                                    $precioFinal = (float) $detalle->precio_unitario * (1 - $descuento / 100);
                                    @endphp

                                    <tr>
                                        <td>
                                            <div class="dv-img">

                                                @if(!empty($detalle->imagen ?? null))

                                                <img src="{{ asset('storage/' . $detalle->imagen) }}"
                                                    alt="{{ $detalle->nombre_producto }}">

                                                @else

                                                <i class="bi bi-image"></i>

                                                @endif

                                            </div>
                                        </td>

                                        <td class="dv-left">
                                            <span class="dv-pn">
                                                {{ $detalle->nombre_producto }}
                                            </span>
                                        </td>

                                        <td>{{ $detalle->cantidad }}</td>

                                        <td>
                                            ${{ number_format($detalle->precio_unitario, 2) }}
                                        </td>

                                        <td>{{ $descuento }}%</td>

                                        <td>
                                            ${{ number_format($precioFinal, 2) }}
                                        </td>
                                        <td>
                                            <strong>${{ number_format($detalle->subtotal, 2) }}</strong>
                                        </td>

                                        <td>
                                            <strong>{{ $detalle->iva_porcentaje }}%</strong>
                                            <br>
                                            ${{ number_format($detalle->iva, 2) }}
                                        </td>
                                    </tr>

                                    @endforeach
                                </tbody>
                            </table>

                        </div>
                    </section>

                    <!-- AVISO -->
                    <div class="dv-nota">

                        <span class="dv-nota-ic">
                            <i class="bi bi-info-lg"></i>
                        </span>

                        <div>
                            <strong>Esta venta fue registrada correctamente.</strong>
                            <p>Puedes imprimir el ticket o regresar al historial.</p>
                        </div>

                    </div>

                    <!-- VOLVER -->
                    <a href="/ventas" class="dv-btn-volver">
                        <i class="bi bi-arrow-left"></i>
                        Volver al historial
                    </a>

                </div>

                <!-- ========== RESUMEN ========== -->
                <div class="dv-der">

                    <aside class="dv-resumen">

                        <header class="dv-resumen-head">
                            <i class="bi bi-journal-text"></i>
                            <h2>Resumen de la venta</h2>
                        </header>

                        <div class="dv-resumen-body">

                            <div class="dv-fila">
                                <span>Subtotal original:</span>
                                <span>
                                    ${{ number_format($subtotalOriginal, 2) }}
                                </span>
                            </div>

                            <div class="dv-fila">
                                <span>Descuentos:</span>
                                <span class="g">
                                    {{ $descuentos > 0 ? '-' : '' }}${{ number_format($descuentos, 2) }}
                                </span>
                            </div>

                            <div class="dv-fila">
                                <span>Subtotal:</span>
                                <span>
                                    ${{ number_format($subtotal, 2) }}
                                </span>
                            </div>

                            <div class="dv-fila">
                                <span>IVA:</span>
                                <span>
                                    ${{ number_format($ivaTotal, 2) }}
                                </span>
                            </div>

                            <hr>

                            <div class="dv-fila total">
                                <span>Total:</span>
                                <span>
                                    ${{ number_format($venta->total, 2) }}
                                </span>
                            </div>

                        </div>
                    </aside>

                    <!-- IMPRIMIR TICKET -->
                    <button type="button"
                        class="dv-btn-ticket"
                        onclick="window.print()">

                        <i class="bi bi-printer-fill"></i>
                        Imprimir ticket

                    </button>

                </div>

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
                        <li><a href="/terminos-condiciones">Términos y condiciones de venta</a></li>
                        <li><a href="/politica-privacidad">Política de privacidad</a></li>
                    </ul>
                </div>

            </div>

            <div class="footer-bottom">

                <span>
                    © 2026 Bosque y Jardín. Todos los derechos reservados.
                </span>

                <span>
                    <i class="bi bi-geo-alt-fill"></i>
                    Boulevard Norte No. 51-B, Col. Candelaria, Comitán de Domínguez, Chiapas.
                </span>

            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/buscador-productos.js') }}"></script>

</body>

</html>