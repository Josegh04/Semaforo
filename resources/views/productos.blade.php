<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Productos | Bosque y Jardín</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Iconos -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Fuentes -->
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- CSS general -->
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>

<body class="pagina-inicio pagina-productos">

    <!-- ENCABEZADO -->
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

                <!-- BUSCADOR -->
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

                <!-- ACCESOS DE USUARIO -->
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

    <!-- MENÚ DE NAVEGACIÓN -->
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
                        <a href="/productos" class="active">Productos</a>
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
                    <li><a href="/ventas">Ventas</a></li>

                    @endif

                    @else

                    <li><a href="/reportar-falla">Reportar falla</a></li>

                    @endif

                </ul>

            </div>
        </div>
    </nav>

    <!-- ========================================
     BANNER SUPERIOR DE PRODUCTOS
======================================== -->
    <section class="shop-hero">
        <div class="container-xl">
            <div class="shop-hero-grid">

                <div class="shop-hero-text">
                    <span class="badge-tienda">Nuestra tienda</span>

                    <h1>
                        Todos los productos
                        <span>en un solo lugar</span>
                    </h1>

                    <p>
                        Encuentra motosierras, desbrozadoras, podadoras y más.
                        <br>
                        Calidad, precio y el respaldo de Bosque y Jardín.
                    </p>
                </div>

                <div class="shop-hero-img">
                    <img
                        src="{{ asset('storage/LOGOS/productos.jpeg') }}"
                        alt="Marcas de herramientas y maquinaria">
                </div>

            </div>
        </div>
    </section>


    <!-- CONTENIDO DE PRODUCTOS -->
    <main class="container productos-contenedor">

        <section class="card section productos-seccion">

            <h2 class="h2">Productos</h2>

            <div class="productos-layout">

                <!-- FILTROS -->
                <aside class="filtros-productos">

                    <div class="filtros-titulo">
                        <h3>Filtrar por</h3>
                    </div>

                    <form method="GET" action="/productos" class="form-filtros">

                        <!-- CONSERVAR BÚSQUEDA -->
                        @if($buscar !== '')
                        <input type="hidden" name="buscar" value="{{ $buscar }}">
                        @endif

                        <!-- PRECIO -->
                        <div class="filtro-bloque">

                            <h4>Precio</h4>

                            <!-- VALORES QUE SE ENVÍAN AL FILTRO -->
                            <input
                                type="hidden"
                                id="precio-min"
                                name="precio_min"
                                value="{{ $precioMin !== '' ? $precioMin : 10 }}">

                            <input
                                type="hidden"
                                id="precio-max"
                                name="precio_max"
                                value="{{ $precioMax !== '' ? $precioMax : 50000 }}">

                            <!-- BARRA DE PRECIO CON DOS CONTROLES -->
                            <div
                                class="rango-precio"
                                id="rango-precio"
                                data-min="10"
                                data-max="50000">

                                <div class="rango-precio-pista"></div>

                                <div
                                    class="rango-precio-seleccion"
                                    id="rango-seleccion">
                                </div>

                                <input
                                    type="range"
                                    id="rango-min"
                                    min="10"
                                    max="50000"
                                    step="10"
                                    value="{{ $precioMin !== '' && is_numeric($precioMin) ? $precioMin : 10 }}"
                                    aria-label="Precio mínimo">

                                <input
                                    type="range"
                                    id="rango-max"
                                    min="10"
                                    max="50000"
                                    step="10"
                                    value="{{ $precioMax !== '' && is_numeric($precioMax) ? $precioMax : 50000 }}"
                                    aria-label="Precio máximo">

                            </div>

                            <!-- PRECIOS SELECCIONADOS -->
                            <div class="rango-precio-etiquetas">
                                <span id="texto-precio-min">
                                    ${{ number_format($precioMin !== '' ? $precioMin : 10, 0) }}
                                </span>

                                <span id="texto-precio-max">
                                    ${{ number_format($precioMax !== '' ? $precioMax : 50000, 0) }}
                                </span>
                            </div>

                            <div class="rango-precio-limites">
                                <span>$10</span>
                                <span>$50,000</span>
                            </div>

                        </div>
                        <!-- CATEGORÍAS -->
                        <div class="filtro-bloque">

                            <h4>Categorías</h4>

                            <div class="filtro-opciones">

                                @foreach($categorias as $categoriaItem)

                                <label class="filtro-opcion">

                                    <input
                                        type="checkbox"
                                        name="categoria[]"
                                        value="{{ $categoriaItem->id_categoria }}"
                                        @checked(in_array(
                                        (string) $categoriaItem->id_categoria,
                                    array_map('strval', $categoria),
                                    true
                                    ))>

                                    <span>{{ $categoriaItem->nombre_categoria }}</span>

                                </label>

                                @endforeach

                            </div>
                        </div>

                        <!-- MARCAS -->
                        <div class="filtro-bloque">

                            <h4>Marcas</h4>

                            <div class="filtro-opciones">

                                @foreach($marcas as $marcaItem)

                                <label class="filtro-opcion">

                                    <input
                                        type="checkbox"
                                        name="marca[]"
                                        value="{{ $marcaItem }}"
                                        @checked(in_array($marcaItem, $marca, true))>

                                    <span>{{ $marcaItem }}</span>

                                </label>

                                @endforeach

                            </div>
                        </div>

                        <!-- BOTONES -->
                        <div class="filtros-botones">

                            <button type="submit" class="btn">
                                Aplicar filtros
                            </button>

                            <a href="/productos" class="btn-filtro-limpiar">
                                Limpiar filtros
                            </a>

                        </div>

                    </form>
                </aside>

                <!-- CATÁLOGO -->
                <div class="catalogo-productos">

                    @if($productos->count() === 0)

                    <div class="productos-sin-resultados">

                        <div class="productos-sin-resultados-icono">
                            <i class="bi bi-search"></i>
                        </div>

                        <h3>No hay productos disponibles</h3>

                        <p>
                            No encontramos productos que coincidan con los filtros seleccionados.
                        </p>

                        <a href="/productos" class="btn">
                            Ver todos los productos
                        </a>

                    </div>

                    @else

                    <div class="grid grid-3 products">

                        @foreach($productos as $p)

                        <article class="card">

                            <!-- PRODUCTO CLICABLE -->
                            <a
                                href="/productos/{{ $p->id_producto }}"
                                class="producto-enlace">

                                <!-- IMAGEN DEL PRODUCTO -->
                                <div class="thumb">

                                    @if($p->imagen)

                                    <img
                                        src="{{ asset('storage/'.$p->imagen) }}"
                                        alt="{{ $p->nombre }}">

                                    @else

                                    <span>Sin imagen</span>

                                    @endif

                                </div>

                                <!-- NOMBRE -->
                                <h4>{{ $p->nombre }}</h4>

                                <!-- MARCA -->
                                <p class="small">
                                    <strong>Marca:</strong>
                                    {{ $p->marca ?? 'Sin definir' }}
                                </p>

                                <!-- CATEGORÍA -->
                                <p class="small">
                                    <strong>Categoría:</strong>
                                    {{ $p->categoria ?? 'Sin definir' }}
                                </p>

                                <!-- PRECIO Y STOCK -->
                                <div class="kv">

                                    <div class="price">

                                        @if(($p->descuento_porcentaje ?? 0) > 0)

                                        <del>
                                            ${{ number_format($p->precio, 2) }}
                                        </del>

                                        <span class="etiqueta-descuento">
                                            {{ $p->descuento_porcentaje }}% de descuento
                                        </span>

                                        <span class="precio-descuento">
                                            ${{ number_format(
                                                            $p->precio * (1 - $p->descuento_porcentaje / 100),
                                                            2
                                                        ) }}
                                        </span>

                                        @else

                                        ${{ number_format($p->precio, 2) }}

                                        @endif

                                    </div>

                                    <div class="small">
                                        Disponibles:
                                        {{ $p->stock - $p->stock_reservado }}
                                    </div>

                                </div>

                            </a>

                            <!-- BOTONES DE COMPRA Y VENTA -->
                            @if(
                            session('tipo_usuario') === 'empleado' &&
                            session('empleado_puesto') === 'Vendedor'
                            )

                            @if(($p->stock - $p->stock_reservado) > 0)

                            <form
                                method="POST"
                                action="/venta/agregar/{{ $p->id_producto }}"
                                class="form-agregar-venta">

                                @csrf

                                <button type="submit" class="btn btn-producto-accion">
                                    <i class="bi bi-cart-plus"></i>
                                    Agregar a venta
                                </button>

                            </form>

                            @else

                            <div class="producto-agotado">
                                Producto agotado
                            </div>

                            @endif

                            @elseif(session('tipo_usuario') !== 'empleado')

                            @if(($p->stock - $p->stock_reservado) > 0)

                            @if(session('tipo_usuario') === 'cliente')

                            <form
                                method="POST"
                                action="/carrito/agregar/{{ $p->id_producto }}"
                                class="form-agregar-carrito">

                                @csrf

                                <button type="submit" class="btn btn-producto-accion">
                                    <i class="bi bi-cart3"></i>
                                    Añadir al carrito
                                </button>

                            </form>

                            @else

                            <a
                                href="/login"
                                class="btn btn-producto-accion boton-login-producto">

                                <i class="bi bi-cart3"></i>
                                Añadir al carrito

                            </a>

                            @endif

                            @else

                            <div class="producto-agotado">
                                Producto agotado
                            </div>

                            @endif

                            @endif

                        </article>

                        @endforeach

                    </div>

                    {{-- PAGINACIÓN DE PRODUCTOS --}}
                    <div class="paginacion-productos">
                        {{ $productos->links() }}
                    </div>

                    @endif

                </div>

            </div>

        </section>

    </main>

    <!-- PIE DE PÁGINA -->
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
                            <span class="brand-title">Bosque y Jardín</span>
                            <span class="brand-sub">Motosierras "El Semáforo"</span>
                        </div>

                    </a>

                </div>

                <!-- ENLACES RÁPIDOS -->
                <div class="footer-columna">

                    <h6>Enlaces rápidos</h6>

                    <ul>
                        <li><a href="/">Inicio</a></li>
                        <li><a href="/productos">Productos</a></li>
                        <li><a href="/productos">Categorías</a></li>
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

            <!-- FRANJA INFERIOR -->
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

    <!-- JAVASCRIPT -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- BUSCADOR -->
    <script src="{{ asset('js/buscador-productos.js') }}"></script>

    <!-- FILTRO DE PRECIO -->
    <script src="{{ asset('js/filtros-productos.js') }}"></script>

    <!-- CARRITO -->
    <script src="{{ asset('js/carrito.js') }}"></script>

    <!-- VENTAS - VENDEDOR -->
    @if(session('tipo_usuario') === 'empleado' && session('empleado_puesto') === 'Vendedor')
    <script src="{{ asset('js/ventas.js') }}"></script>
    @endif

</body>

</html>