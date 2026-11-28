
<!doctype html>
<html lang="es">

<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Citas — Bosque y Jardín</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>

<body class="pagina-inicio pagina-citas">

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
                            <li><a href="/citas" class="active">Citas</a></li>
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
    <section class="ci-hero">
        <div class="ci-hero-contenido">

            <div class="ci-hero-icono">
                <i class="bi bi-calendar3"></i>
            </div>

            <div>
                <h1>Citas</h1>
                <p>Citas programadas con los clientes</p>
            </div>

        </div>
    </section>

    <!-- ========== CONTENIDO ========== -->
    <main class="ci-main">
        <div class="ci-contenedor">

            @if ($citas->count() > 0)

                <section class="ci-card">

                    <header class="ci-card-head">
                        <i class="bi bi-calendar3"></i>
                        <h2>Lista de citas</h2>
                    </header>

                    <div class="ci-tabla-wrap tabla-citas">

                        <table class="ci-tabla">

                            <thead>
                                <tr>
                                    <th>Cliente</th>
                                    <th>Teléfono</th>
                                    <th>Fecha</th>
                                    <th>Hora</th>
                                    <th>Empleado asignado</th>
                                    <th>Estado</th>
                                    <th>Acción</th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach ($citas as $cita)

                                    <tr>

                                        <td class="ci-left">
                                            {{ $cita->cliente_nombre }}
                                            {{ $cita->cliente_apellido }}
                                        </td>

                                        <td>
                                            {{ $cita->cliente_telefono }}
                                        </td>

                                        <td>
                                            {{ \Carbon\Carbon::parse($cita->fecha)->format('d/m/Y') }}
                                        </td>

                                        <td>
                                            {{ \Carbon\Carbon::parse($cita->hora)->format('h:i A') }}
                                        </td>

                                        <td>
                                            {{ $cita->empleado_nombre ?? 'Sin asignar' }}
                                        </td>

                                        <td>

                                            @if ($cita->id_estado == 1)

                                                <span class="estado-cita estado-pendiente ci-pill ci-pendiente">
                                                    <i class="bi bi-clock"></i>
                                                    Pendiente
                                                </span>

                                            @elseif ($cita->id_estado == 2)

                                                <span class="estado-cita estado-confirmada ci-pill ci-confirmada">
                                                    <i class="bi bi-check-circle-fill"></i>
                                                    Confirmada
                                                </span>

                                            @elseif ($cita->id_estado == 3)

                                                <span class="estado-cita estado-atendida ci-pill ci-atendida">
                                                    <i class="bi bi-patch-check-fill"></i>
                                                    Atendida
                                                </span>

                                            @elseif ($cita->id_estado == 4)

                                                <span class="estado-cita estado-cancelada ci-pill ci-cancelada">
                                                    <i class="bi bi-x-circle-fill"></i>
                                                    Cancelada
                                                </span>

                                            @endif

                                        </td>

                                        <td>

                                            <button type="button"
                                                    class="btn-ver-cita ci-btn-ver"
                                                    data-cliente="{{ $cita->cliente_nombre }} {{ $cita->cliente_apellido }}"
                                                    data-id="{{ $cita->id_cita }}"
                                                    data-telefono="{{ $cita->cliente_telefono }}"
                                                    data-fecha="{{ \Carbon\Carbon::parse($cita->fecha)->format('d/m/Y') }}"
                                                    data-hora="{{ \Carbon\Carbon::parse($cita->hora)->format('h:i A') }}"
                                                    data-empleado="{{ $cita->empleado_nombre ?? 'Sin asignar' }}"
                                                    data-estado="{{ $cita->id_estado }}">

                                                <i class="bi bi-eye-fill"></i>
                                                Ver

                                            </button>

                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                    <!-- INFORMACIÓN Y PAGINACIÓN -->
                    <div class="ci-meta">

                        @php
                            $totalCitas = method_exists($citas, 'total')
                                ? $citas->total()
                                : $citas->count();
                        @endphp

                        <span>
                            {{ $totalCitas }}
                            {{ $totalCitas === 1 ? 'cita' : 'citas' }}
                        </span>

                        @if (method_exists($citas, 'hasPages') && $citas->hasPages())

                            <nav class="ci-pager" aria-label="Paginación">

                                @if (!$citas->onFirstPage())

                                    <a href="{{ $citas->previousPageUrl() }}"
                                       class="ci-pg"
                                       aria-label="Anterior">

                                        <i class="bi bi-chevron-left"></i>

                                    </a>

                                @endif

                                @foreach (range(1, $citas->lastPage()) as $pagina)

                                    <a href="{{ $citas->url($pagina) }}"
                                       class="ci-pg {{ $pagina === $citas->currentPage() ? 'active' : '' }}">

                                        {{ $pagina }}

                                    </a>

                                @endforeach

                                @if ($citas->hasMorePages())

                                    <a href="{{ $citas->nextPageUrl() }}"
                                       class="ci-pg"
                                       aria-label="Siguiente">

                                        <i class="bi bi-chevron-right"></i>

                                    </a>

                                @endif

                            </nav>

                        @endif

                    </div>

                </section>

                <!-- AVISO -->
                <div class="ci-nota">

                    <span class="ci-nota-ic">
                        <i class="bi bi-info-lg"></i>
                    </span>

                    <p>
                        Mantente al tanto de las citas y brinda un mejor servicio a nuestros clientes.
                    </p>

                </div>

            @else

                <!-- SIN CITAS -->
                <section class="ci-card">

                    <div class="ci-vacio">

                        <i class="bi bi-calendar-x"></i>

                        <h3>No hay citas registradas</h3>

                        <p>Cuando se programe una cita, aparecerá aquí.</p>

                    </div>

                </section>

            @endif

        </div>
    </main>

    <!-- ========== MODAL VER CITA ========== -->
    <div id="modal-cita" class="modal-reporte">

        <div class="modal-reporte-contenido">

            <button type="button"
                    id="cerrar-modal-cita"
                    class="modal-reporte-cerrar"
                    aria-label="Cerrar">

                ✕

            </button>

            <h2>Detalle de la cita</h2>

            <div class="modal-reporte-dato">
                <strong>
                    <i class="bi bi-person-fill"></i>
                    Cliente:
                </strong>
                <span id="modal-cita-cliente"></span>
            </div>

            <div class="modal-reporte-dato">
                <strong>
                    <i class="bi bi-telephone-fill"></i>
                    Teléfono:
                </strong>
                <span id="modal-cita-telefono"></span>
            </div>

            <div class="modal-reporte-dato">
                <strong>
                    <i class="bi bi-calendar3"></i>
                    Fecha:
                </strong>
                <span id="modal-cita-fecha"></span>
            </div>

            <div class="modal-reporte-dato">
                <strong>
                    <i class="bi bi-clock-fill"></i>
                    Hora:
                </strong>
                <span id="modal-cita-hora"></span>
            </div>

            <div class="modal-reporte-dato">
                <strong>
                    <i class="bi bi-tools"></i>
                    Empleado asignado:
                </strong>
                <span id="modal-cita-empleado"></span>
            </div>

            <div class="modal-reporte-dato">

                <strong>
                    <i class="bi bi-flag-fill"></i>
                    Estado:
                </strong>

                <select id="modal-cita-estado" class="select-estado-reporte">

                    <option value="1">Pendiente</option>
                    <option value="2">Confirmada</option>
                    <option value="3">Atendida</option>
                    <option value="4">Cancelada</option>

                </select>

            </div>

            <button type="button"
                    id="guardar-estado-cita"
                    class="btn btn-primary ci-btn-guardar">

                <i class="bi bi-floppy-fill"></i>
                Guardar cambios

            </button>

        </div>

    </div>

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
                    Boulevard Norte No. 51-B, Col. Candelaria,
                    Comitán de Domínguez, Chiapas.
                </span>

            </div>

        </div>

    </footer>

    <!-- ========== SCRIPTS ========== -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/buscador-productos.js') }}"></script>
    <script src="{{ asset('js/citas.js') }}"></script>

</body>
</html>
