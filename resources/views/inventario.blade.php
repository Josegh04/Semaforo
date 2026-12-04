<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Inventario — Bosque y Jardín</title>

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
                        <a href="/productos">
                            Productos
                        </a>
                    </li>

                    @if (session('tipo_usuario') === 'cliente')

                    <li>
                        <a href="/mis-pedidos">
                            Mis pedidos
                        </a>
                    </li>

                    <li>
                        <a href="/reportar-falla">
                            Reportar falla
                        </a>
                    </li>

                    @elseif (session('tipo_usuario') === 'empleado')

                    @if (session('empleado_puesto') === 'Administrador')

                    <li>
                        <a href="/inventario" class="active">
                            Inventario
                        </a>
                    </li>

                    <li>
                        <a href="/pedidos">
                            Pedidos
                        </a>
                    </li>

                    <li>
                        <a href="/citas">
                            Citas
                        </a>
                    </li>

                    <li>
                        <a href="/reportes">
                            Reportes
                        </a>
                    </li>

                    @elseif (session('empleado_puesto') === 'Vendedor')

                    <li>
                        <a href="/venta">
                            Venta actual
                        </a>
                    </li>

                    <li>
                        <a href="/ventas">
                            Ventas
                        </a>
                    </li>

                    @endif

                    @else

                    <li>
                        <a href="/reportar-falla">
                            Reportar falla
                        </a>
                    </li>

                    @endif

                </ul>

            </div>
        </div>
    </nav>


    <!-- ========================================
         BANNER DE INVENTARIO
    ========================================= -->

    <section class="inv-hero">

        <div class="inv-hero-contenido">

            <div class="inv-hero-icono">
                <i class="bi bi-box-seam"></i>
            </div>

            <div>

                <h1>Inventario</h1>

                <p>
                    Administra los productos registrados en el sistema.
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


            <!-- ========================================
                 BARRA DE BÚSQUEDA Y ACCIONES
            ========================================= -->

            <div class="inv-barra">


                <!-- BUSCADOR DE INVENTARIO -->

                <div class="inv-busqueda">

                    <i class="bi bi-search"></i>

                    <input
                        type="search"
                        id="buscarProducto"
                        placeholder="Buscar por nombre, categoría o estado..."
                        autocomplete="off"
                        aria-label="Buscar productos en el inventario">

                </div>


                <!-- BOTONES -->

                <div class="inv-acciones">

                    <a href="/inventario/agregar" class="inv-btn-agregar">

                        <i class="bi bi-plus-lg"></i>

                        Agregar producto

                    </a>


                    <a href="/inventario/eliminar" class="inv-btn-eliminar">

                        <i class="bi bi-trash-fill"></i>

                        Eliminar producto

                    </a>

                </div>

            </div>


            <!-- ========================================
                 TABLA DE PRODUCTOS
            ========================================= -->

            <section class="inv-card">


                <!-- ENCABEZADO DE TABLA -->

                <div class="inv-card-head">

                    <div>

                        <h2>
                            <i class="bi bi-list-ul"></i>
                            Productos registrados
                        </h2>

                        <p>
                            Consulta y actualiza la información de los productos.
                        </p>

                    </div>

                    <span class="inv-total">
                        {{ $productos->total() }}
                        {{ $productos->total() === 1 ? 'producto' : 'productos' }}
                    </span>

                </div>


                <!-- CONTENEDOR DE TABLA -->

                <div class="tabla-inventario inv-tabla-wrap">

                    <table class="inv-tabla">

                        <thead>

                            <tr>

                                <th>Imagen</th>

                                <th>Producto</th>

                                <th>Categoría</th>

                                <th>Precio</th>

                                <th>Descuento</th>
                                <th>IVA</th>
                                <th>Estado</th>

                                <th>Stock</th>

                                <th>Acción</th>

                            </tr>

                        </thead>


                        <tbody>

                            @forelse ($productos as $p)

                            <tr>


                                <!-- IMAGEN -->

                                <td>

                                    <div class="inv-img">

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

                                <td class="inv-left">

                                    <span class="inv-nombre">
                                        {{ $p->nombre }}
                                    </span>

                                </td>


                                <!-- CATEGORÍA -->

                                <td>
                                    {{ $p->categoria }}
                                </td>


                                <!-- PRECIO -->

                                <td>

                                    <strong>
                                        ${{ number_format($p->precio, 2) }}
                                    </strong>

                                </td>


                                <!-- DESCUENTO -->

                                <td>

                                    @if (($p->descuento_porcentaje ?? 0) > 0)

                                    <span class="inv-desc">
                                        {{ $p->descuento_porcentaje }}% de descuento
                                    </span>

                                    @else

                                    <span class="inv-sin">
                                        Sin descuento
                                    </span>

                                    @endif

                                </td>
                                <!-- IVA -->

                                <td>

                                    @if (($p->iva_porcentaje ?? 0) > 0)

                                    <span class="inv-desc">
                                        {{ $p->iva_porcentaje }} % de IVA
                                    </span>

                                    @else

                                    <span class="inv-sin">
                                        Sin IVA (0 %)
                                    </span>

                                    @endif

                                </td>


                                <!-- ESTADO -->

                                <td>

                                    <span class="inv-estado inv-estado-{{ \Illuminate\Support\Str::slug($p->estado) }}">
                                        {{ $p->estado }}
                                    </span>

                                </td>


                                <!-- STOCK -->

                                <td>

                                    <strong>
                                        {{ $p->stock }}
                                    </strong>

                                </td>


                                <!-- ACCIÓN -->

                                <td>

                                    <a
                                        href="/inventario/editar/{{ $p->id_producto }}"
                                        class="inv-btn-editar">

                                        <i class="bi bi-pencil-fill"></i>

                                        Actualizar

                                    </a>

                                </td>


                            </tr>

                            @empty

                            <tr>

                                <td colspan="9" class="inv-vacio">

                                    <i class="bi bi-box-seam"></i>

                                    <strong>
                                        No hay productos registrados
                                    </strong>

                                    <span>
                                        Agrega un producto para comenzar a administrar el inventario.
                                    </span>

                                </td>

                            </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                {{-- PAGINACIÓN DE INVENTARIO --}}
                <div class="paginacion-productos">
                    {{ $productos->links() }}
                </div>

            </section>

            <!-- ========================================
     NOTA INFORMATIVA
========================================= -->

            <div class="inv-nota">

                <span class="inv-nota-ic">
                    <i class="bi bi-info-lg"></i>
                </span>

                <p>
                    Mantén actualizado tu inventario para ofrecer siempre los productos disponibles.
                </p>

            </div>


        </div>

    </main>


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


    <!-- ========================================
         SCRIPTS
    ========================================= -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script src="{{ asset('js/buscador-productos.js') }}"></script>

    <script src="{{ asset('js/buscador-inventario.js') }}"></script>

</body>

</html>