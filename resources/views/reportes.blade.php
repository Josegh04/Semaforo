<!doctype html>
<html lang="es">

<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reportes de fallas — Bosque y Jardín</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>

<body class="pagina-inicio pagina-reportes">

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
                    <li><a href="/reportes" class="active">Reportes</a></li>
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
    <section class="rp-hero">
        <div class="rp-hero-contenido">
            <div class="rp-hero-icono">
                <i class="bi bi-exclamation-triangle-fill"></i>
            </div>
            <div>
                <h1>Reportes de fallas</h1>
                <p>Reportes enviados por los clientes</p>
            </div>
        </div>
    </section>

    <!-- ========== CONTENIDO ========== -->
    <main class="rp-main">
        <div class="rp-contenedor">

            @if ($reportes->count() > 0)

            <section class="rp-card">

                <header class="rp-card-head">
                    <i class="bi bi-tools"></i>
                    <h2>Lista de reportes</h2>
                </header>
                {{-- BUSCADOR DE REPORTES --}}
                <form method="GET" action="/reportes" class="rp-busqueda">

                    <i class="bi bi-search"></i>

                    <input
                        type="search"
                        name="buscar"
                        value="{{ request('buscar') }}"
                        placeholder="Buscar por cliente, teléfono, equipo o problema..."
                        autocomplete="off"
                        aria-label="Buscar reportes">

                    @if (request()->filled('buscar'))
                    <a href="/reportes" class="rp-busqueda-limpiar" aria-label="Limpiar búsqueda">
                        <i class="bi bi-x-lg"></i>
                    </a>
                    @endif

                </form>

                <div class="rp-tabla-wrap tabla-reportes">
                    <table class="rp-tabla">
                        <thead>
                            <tr>
                                <th>Cliente</th>
                                <th>Equipo</th>
                                <th>Problema</th>
                                <th>Fecha</th>
                                <th>Estado</th>
                                <th>Acción</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($reportes as $reporte)
                            <tr>
                                <td class="rp-left">
                                    {{ $reporte->cliente_nombre }}
                                    {{ $reporte->cliente_apellido }}
                                </td>

                                <td class="rp-left">
                                    {{ $reporte->producto_nombre ?? 'No especificado' }}
                                </td>

                                <td class="rp-left">
                                    {{ \Illuminate\Support\Str::limit($reporte->descripcion, 50) }}
                                </td>

                                <td>
                                    {{ \Carbon\Carbon::parse($reporte->fecha)->format('d/m/Y') }}
                                    <small>
                                        {{ \Carbon\Carbon::parse($reporte->fecha)->format('h:i A') }}
                                    </small>
                                </td>

                                <td>
                                    @if ($reporte->id_estado == 1)
                                    <span class="estado-reporte estado-pendiente rp-pill rp-pendiente">
                                        <i class="bi bi-clock"></i> Pendiente
                                    </span>
                                    @elseif ($reporte->id_estado == 2)
                                    <span class="estado-reporte estado-revision rp-pill rp-revision">
                                        <i class="bi bi-tools"></i> En revisión
                                    </span>
                                    @elseif ($reporte->id_estado == 3)
                                    <span class="estado-reporte estado-atendido rp-pill rp-atendido">
                                        <i class="bi bi-check-circle-fill"></i> Atendido
                                    </span>
                                    @else
                                    <span class="rp-pill">
                                        Estado no disponible
                                    </span>
                                    @endif
                                </td>

                                <td>
                                    <button
                                        type="button"
                                        class="btn-ver-reporte rp-btn-ver"
                                        data-id="{{ $reporte->id_reporte }}"
                                        data-cliente="{{ $reporte->cliente_nombre }} {{ $reporte->cliente_apellido }}"
                                        data-telefono="{{ $reporte->cliente_telefono }}"
                                        data-producto="{{ $reporte->producto_nombre ?? 'No especificado' }}"
                                        data-imagen="{{ $reporte->producto_imagen ? asset('storage/'.$reporte->producto_imagen) : '' }}"
                                        data-descripcion="{{ $reporte->descripcion }}"
                                        data-fecha="{{ \Carbon\Carbon::parse($reporte->fecha)->format('d/m/Y h:i A') }}"
                                        data-estado="{{ $reporte->estado }}">
                                        <i class="bi bi-eye-fill"></i> Ver
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="rp-meta">
                    @php
                    $totalReportes = method_exists($reportes, 'total')
                    ? $reportes->total()
                    : $reportes->count();
                    @endphp

                    <span>
                        {{ $totalReportes }}
                        {{ $totalReportes === 1 ? 'reporte' : 'reportes' }}
                    </span>

                    @if (method_exists($reportes, 'hasPages') && $reportes->hasPages())
                    <nav class="rp-pager" aria-label="Paginación">

                        @if (!$reportes->onFirstPage())
                        <a href="{{ $reportes->previousPageUrl() }}"
                            class="rp-pg" aria-label="Anterior">
                            <i class="bi bi-chevron-left"></i>
                        </a>
                        @endif

                        @foreach (range(1, $reportes->lastPage()) as $pagina)
                        <a href="{{ $reportes->url($pagina) }}"
                            class="rp-pg {{ $pagina === $reportes->currentPage() ? 'active' : '' }}">
                            {{ $pagina }}
                        </a>
                        @endforeach

                        @if ($reportes->hasMorePages())
                        <a href="{{ $reportes->nextPageUrl() }}"
                            class="rp-pg" aria-label="Siguiente">
                            <i class="bi bi-chevron-right"></i>
                        </a>
                        @endif

                    </nav>
                    @endif
                </div>

            </section>

            @else

            <section class="rp-card">
                <div class="rp-vacio">
                    <i class="bi bi-clipboard-x"></i>
                    <h3>No hay reportes registrados</h3>
                    <p>Cuando un cliente reporte una falla, aparecerá aquí.</p>
                </div>
            </section>

            @endif

        </div>
    </main>
    <!-- ========== VENTANA DEL REPORTE ========== -->
    <div id="modal-reporte" class="modal-reporte">

        <div class="modal-reporte-contenido">

            <!-- ENCABEZADO -->
            <div class="rp-modal-encabezado">
                <div>
                    <span class="rp-modal-subtitulo">ATENCIÓN AL CLIENTE</span>
                    <h2>Detalle del reporte</h2>
                </div>

                <button type="button" id="cerrar-modal-reporte"
                    class="modal-reporte-cerrar" aria-label="Cerrar">
                    ✕
                </button>
            </div>

            <!-- DATOS DEL CLIENTE -->
            <section class="rp-modal-seccion">
                <h3><i class="bi bi-person-circle"></i> Información del cliente</h3>

                <div class="rp-modal-info-grid">
                    <div class="modal-reporte-dato">
                        <strong>Cliente</strong>
                        <span id="modal-cliente"></span>
                    </div>

                    <div class="modal-reporte-dato">
                        <strong>Teléfono</strong>
                        <span id="modal-telefono"></span>
                    </div>
                </div>
            </section>

            <!-- EQUIPO REPORTADO -->
            <section class="rp-modal-seccion">
                <h3><i class="bi bi-tools"></i> Equipo reportado</h3>

                <div class="rp-modal-equipo">
                    <div class="modal-reporte-imagen">
                        <img id="modal-imagen" src=""
                            alt="Imagen del producto reportado">
                    </div>

                    <div class="rp-modal-equipo-nombre">
                        <span>Producto</span>
                        <strong id="modal-producto"></strong>
                    </div>
                </div>
            </section>

            <!-- DESCRIPCIÓN DE LA FALLA -->
            <section class="rp-modal-seccion rp-modal-problema">
                <h3><i class="bi bi-exclamation-triangle-fill"></i> Descripción de la falla</h3>

                <p id="modal-descripcion"></p>
            </section>

            <!-- FOTOGRAFÍAS DEL CLIENTE -->
            <section class="rp-modal-seccion rp-modal-evidencias">
                <h3><i class="bi bi-camera-fill"></i> Fotografías de la falla</h3>

                <div id="modal-fotografias"
                    class="modal-reporte-fotografias"
                    style="display: none;">
                </div>

                <p id="modal-sin-fotografias" class="rp-modal-sin-fotos"
                    style="display: none;">
                    El cliente no adjuntó fotografías.
                </p>
            </section>

            <!-- FECHA Y ESTADO -->
            <section class="rp-modal-seccion">
                <h3><i class="bi bi-clipboard-check"></i> Seguimiento del reporte</h3>

                <div class="rp-modal-info-grid">

                    <div class="modal-reporte-dato">
                        <strong>Fecha del reporte</strong>
                        <span id="modal-fecha"></span>
                    </div>

                    <div class="modal-reporte-dato rp-modal-estado">
                        <strong>Estado</strong>

                        <select id="modal-estado" class="select-estado-reporte">
                            <option value="1">Pendiente</option>
                            <option value="2">En revisión</option>
                            <option value="3">Atendido</option>
                        </select>
                    </div>

                </div>
            </section>

            <!-- BOTONES -->
            <div class="rp-modal-botones">

                <button type="button" id="guardar-estado-reporte"
                    class="btn btn-primary rp-btn-modal">
                    <i class="bi bi-floppy-fill"></i> Guardar cambios
                </button>

                <button type="button" id="agendar-cita-reporte"
                    class="btn btn-primary rp-btn-modal rp-btn-modal-out">
                    <i class="bi bi-calendar-plus-fill"></i> Agendar cita
                </button>

            </div>

        </div>
    </div>

    <!-- ========== MODAL AGENDAR CITA ========== -->
    <div id="modal-agendar-cita" class="modal-reporte">

        <div class="modal-reporte-contenido">

            <button type="button" id="cerrar-modal-agendar-cita"
                class="modal-reporte-cerrar" aria-label="Cerrar">
                ✕
            </button>

            <h2>Agendar cita</h2>

            <div class="modal-reporte-dato">
                <strong><i class="bi bi-person-fill"></i> Cliente:</strong>
                <span id="cita-cliente"></span>
            </div>

            <div class="modal-reporte-dato">
                <strong><i class="bi bi-telephone-fill"></i> Teléfono:</strong>
                <span id="cita-telefono"></span>
            </div>

            <div class="modal-reporte-dato">
                <strong><i class="bi bi-tools"></i> Equipo:</strong>
                <span id="cita-producto"></span>
            </div>

            <div class="modal-reporte-dato">
                <strong><i class="bi bi-file-earmark-text-fill"></i> Problema:</strong>
                <p id="cita-descripcion"></p>
            </div>

            <div class="modal-reporte-dato rp-campo">
                <label for="cita-fecha">
                    <i class="bi bi-calendar3"></i> Fecha de la cita
                </label>
                <input type="date" id="cita-fecha" name="fecha" required>
            </div>

            <div class="modal-reporte-dato rp-campo">
                <label for="cita-hora">
                    <i class="bi bi-clock-fill"></i> Hora de la cita
                </label>
                <input type="time" id="cita-hora" name="hora" required>
            </div>

            <div class="rp-modal-botones">
                <button type="button" id="guardar-cita"
                    class="btn btn-primary rp-btn-modal">
                    <i class="bi bi-floppy-fill"></i> Guardar cita
                </button>
            </div>

        </div>
    </div>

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
    <script src="{{ asset('js/reportes.js') }}"></script>
    <script src="{{ asset('js/citas.js') }}"></script>

</body>

</html>