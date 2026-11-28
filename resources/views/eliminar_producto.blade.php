<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Eliminar productos — Bosque y Jardín</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Fuentes -->
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- CSS general -->
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>

<body class="pagina-inicio pagina-inventario">

    <!-- ========================================
         ENCABEZADO OFICIAL
    ========================================= -->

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

                <!-- BUSCADOR GENERAL -->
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

                <!-- ACCESOS -->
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


    <!-- ========================================
         MENÚ OFICIAL
    ========================================= -->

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

                            <li>
                                <a href="/inventario" class="active">Inventario</a>
                            </li>

                            <li>
                                <a href="/pedidos">Pedidos</a>
                            </li>

                            <li>
                                <a href="/citas">Citas</a>
                            </li>

                            <li>
                                <a href="/reportes">Reportes</a>
                            </li>

                        @elseif (session('empleado_puesto') === 'Vendedor')

                            <li>
                                <a href="/venta">Venta actual</a>
                            </li>

                            <li>
                                <a href="/ventas">Ventas</a>
                            </li>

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


    <!-- ========================================
         BANNER
    ========================================= -->

    <section class="inv-hero">

        <div class="inv-hero-contenido">

            <div class="inv-hero-icono">
                <i class="bi bi-trash3-fill"></i>
            </div>

            <div>
                <h1>Eliminar productos</h1>

                <p>
                    Selecciona los productos que deseas eliminar del inventario.
                </p>
            </div>

        </div>

    </section>


    <!-- ========================================
         CONTENIDO PRINCIPAL
    ========================================= -->

    <main class="inv-main">

        <div class="inv-contenedor">

            <!-- MENSAJE DE ÉXITO -->
            @if (session('success'))

                <div class="inv-alerta">
                    <i class="bi bi-check-circle-fill"></i>
                    {{ session('success') }}
                </div>

            @endif


            <!-- BÚSQUEDA Y ACCIONES -->
            <div class="elim-barra">

                <div class="elim-busqueda">
                    <i class="bi bi-search"></i>

                    <input
                        type="search"
                        id="buscarProductoEliminar"
                        placeholder="Buscar por nombre o descripción..."
                        autocomplete="off"
                        aria-label="Buscar productos para eliminar">
                </div>

                <a href="/inventario" class="elim-btn-volver">
                    <i class="bi bi-arrow-left"></i>
                    Volver al inventario
                </a>

            </div>


            <!-- TABLA DE PRODUCTOS -->
            <section class="inv-card">

                <div class="inv-card-head">

                    <div>
                        <h2>
                            <i class="bi bi-list-ul"></i>
                            Productos registrados
                        </h2>

                        <p>
                            Selecciona un producto y confirma antes de eliminarlo.
                        </p>
                    </div>

                    <span class="inv-total">
                        {{ count($productos) }}
                        {{ count($productos) === 1 ? 'producto' : 'productos' }}
                    </span>

                </div>


                <div class="elim-tabla-wrap">

                    <table class="elim-tabla">

                        <thead>
                            <tr>
                                <th>Imagen</th>
                                <th>Producto</th>
                                <th>Categoría</th>
                                <th>Estado</th>
                                <th>Stock</th>
                                <th>Acción</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse ($productos as $p)

                                <tr
                                    class="fila-producto-eliminar"
                                    data-busqueda="{{ $p->nombre }} {{ $p->descripcion ?? '' }}">

                                    <!-- IMAGEN -->
                                    <td>
                                        <div class="elim-img">

                                            @if ($p->imagen)

                                                <img
                                                    src="{{ asset('storage/'.$p->imagen) }}"
                                                    alt="{{ $p->nombre }}">

                                            @else

                                                <i class="bi bi-image"></i>

                                            @endif

                                        </div>
                                    </td>

                                    <!-- PRODUCTO -->
                                    <td>
                                        <span class="elim-nombre">
                                            {{ $p->nombre }}
                                        </span>
                                    </td>

                                    <!-- CATEGORÍA -->
                                    <td>
                                        {{ $p->categoria ?? 'Sin categoría' }}
                                    </td>

                                    <!-- ESTADO -->
                                    <td>
                                        <span class="elim-estado">
                                            {{ $p->estado ?? 'Sin estado' }}
                                        </span>
                                    </td>

                                    <!-- STOCK -->
                                    <td>
                                        <strong>{{ $p->stock }}</strong>
                                    </td>

                                    <!-- ACCIÓN -->
                                    <td>

                                        <button
                                            type="button"
                                            class="elim-btn btn-abrir-eliminar"
                                            data-id="{{ $p->id_producto }}"
                                            data-nombre="{{ $p->nombre }}">

                                            <i class="bi bi-trash-fill"></i>
                                            Eliminar

                                        </button>

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="6" class="elim-vacio">

                                        <i class="bi bi-box-seam"></i>

                                        <strong>No hay productos registrados</strong>

                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>


                <!-- MENSAJE CUANDO NO HAY COINCIDENCIAS -->
                <p id="sinResultadosEliminar" class="elim-sin-resultados">
                    <i class="bi bi-search"></i>
                    No se encontraron productos con esa búsqueda.
                </p>

            </section>


            <!-- NOTA INFORMATIVA -->
            <div class="inv-nota">

                <span class="inv-nota-ic">
                    <i class="bi bi-info-lg"></i>
                </span>

                <p>
                    Antes de eliminar un producto, verifica que hayas seleccionado el registro correcto.
                </p>

            </div>

        </div>

    </main>


    <!-- ========================================
         MODAL BOOTSTRAP DE CONFIRMACIÓN
    ========================================= -->

    <div
        class="modal fade elim-modal"
        id="modalEliminarProducto"
        tabindex="-1"
        aria-labelledby="tituloModalEliminar"
        aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content">

                <div class="modal-header">
                    <div class="elim-modal-icono">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                    </div>
                </div>

                <div class="modal-body">

                    <h2 class="modal-title" id="tituloModalEliminar">
                        ¿Eliminar producto?
                    </h2>

                    <p class="elim-modal-mensaje">
                        ¿Estás seguro de que deseas eliminar este producto?
                    </p>

                    <span
                        class="elim-modal-nombre"
                        id="nombreProductoEliminar">
                    </span>

                    <span class="elim-modal-aviso">
                        Esta acción no se puede deshacer.
                    </span>

                </div>

                <div class="modal-footer">

                    <button
                        type="button"
                        class="elim-btn-cancelar"
                        data-bs-dismiss="modal">

                        Cancelar

                    </button>

                    <form
                        method="POST"
                        id="formEliminarProducto"
                        action="">

                        @csrf

                        <button type="submit" class="elim-btn-confirmar">
                            <i class="bi bi-trash-fill"></i>
                            Sí, eliminar
                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>


    <!-- ========================================
         FOOTER OFICIAL
    ========================================= -->

    <footer class="footer">

        <div class="container-xl">

            <div class="footer-contenido">

                <!-- MARCA -->
                <div class="footer-marca">

                    <a href="/" class="foot-brand">

                        <img
                            src="{{ asset('storage/LOGOS/logo%20bosques%20y%20jardines.jpeg') }}"
                            alt="Logo Bosque y Jardín"
                            class="footer-logo">

                        <div class="brand-texto">

                            <span class="brand-title">
                                Bosque y Jardín
                            </span>

                            <span class="brand-sub">
                                Motosierras "El Semáforo"
                            </span>

                        </div>

                    </a>

                </div>


                <!-- ENLACES -->
                <div class="footer-columna">

                    <h6>Enlaces rápidos</h6>

                    <ul>
                        <li>
                            <a href="/">Inicio</a>
                        </li>

                        <li>
                            <a href="/productos">Productos</a>
                        </li>

                        <li>
                            <a href="/productos">Categorías</a>
                        </li>
                    </ul>

                </div>


                <!-- INFORMACIÓN -->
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


            <!-- PIE INFERIOR -->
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


    <!-- SCRIPTS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script src="{{ asset('js/buscador-eliminar.js') }}"></script>

</body>
</html>
