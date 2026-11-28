<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $producto->nombre }} — Bosque y Jardín</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>

<body class="pagina-inicio pagina-producto-detalle">

    @php
    $disponibles = max(0, $producto->stock - $producto->stock_reservado);
    $pct = $producto->descuento_porcentaje ?? 0;
    $precioFinal = $producto->precio * (1 - $pct / 100);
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
                    <li>
                        <a href="/">
                            <i class="bi bi-house-door-fill"></i> Inicio
                        </a>
                    </li>

                    <li>
                        <a href="/productos" class="active">
                            <i class="bi bi-grid"></i> Productos
                        </a>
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

    <!-- ========== BANDA SUPERIOR ========== -->
    <div class="prd-banda"></div>

    <!-- ========== CONTENIDO ========== -->
    <main class="prd-main">
        <div class="prd-contenedor">



            <!-- INFORMACIÓN PRINCIPAL -->
            <div class="prd-grid {{ $atributos->count() > 0 ? 'con-caracteristicas' : 'sin-caracteristicas' }}">

                <!-- IMAGEN Y GALERÍA -->
                <section class="prd-gal" aria-label="Galería de imágenes del producto">

                    @if ($disponibles > 0)
                    <span class="prd-badge">
                        <i class="bi bi-check-lg"></i> En stock
                    </span>
                    @else
                    <span class="prd-badge agotado">
                        <i class="bi bi-x-lg"></i> Agotado
                    </span>
                    @endif

                    @php
                    $imagenPrincipalGaleria = $producto->imagen
                    ?: ($imagenesProducto->first()->imagen ?? null);
                    @endphp

                    <!-- IMAGEN PRINCIPAL -->
                    @if ($imagenPrincipalGaleria)
                    <img
                        id="prd-imagen-principal"
                        src="{{ asset('storage/'.$imagenPrincipalGaleria) }}"
                        alt="{{ $producto->nombre }}">
                    @else
                    <div class="prd-sin-img">
                        <i class="bi bi-image"></i>
                        <span>Sin imagen</span>
                    </div>
                    @endif

                    <!-- MINIATURAS -->
                    @if ($imagenPrincipalGaleria && ($imagenesProducto->isNotEmpty() || $producto->imagen))
                    <div class="prd-miniaturas">

                        <button
                            type="button"
                            class="prd-miniatura activa"
                            onclick="cambiarImagenGaleria(this)"
                            data-imagen="{{ asset('storage/'.$imagenPrincipalGaleria) }}">
                            <img
                                src="{{ asset('storage/'.$imagenPrincipalGaleria) }}"
                                alt="Imagen principal">
                        </button>

                        @foreach ($imagenesProducto as $foto)
                        <button
                            type="button"
                            class="prd-miniatura"
                            onclick="cambiarImagenGaleria(this)"
                            data-imagen="{{ asset('storage/'.$foto->imagen) }}">
                            <img
                                src="{{ asset('storage/'.$foto->imagen) }}"
                                alt="Imagen adicional">
                        </button>
                        @endforeach

                    </div>
                    @endif

                </section>

                <!-- INFORMACIÓN -->
                <section class="prd-info" aria-label="Información del producto">

                    <div class="prd-categoria">
                        {{ $producto->categoria ?? 'Sin categoría' }}
                    </div>

                    <h1>{{ $producto->nombre }}</h1>

                    @if ($producto->marca || $producto->modelo)
                    <p class="prd-marca">

                        @if ($producto->marca)
                        <strong>Marca:</strong> {{ $producto->marca }}
                        @endif

                        @if ($producto->marca && $producto->modelo)
                        <span class="separador">•</span>
                        @endif

                        @if ($producto->modelo)
                        <strong>Modelo:</strong> {{ $producto->modelo }}
                        @endif

                    </p>
                    @endif

                    <hr>

                    <!-- PRECIO -->
                    <div class="prd-precio">

                        @if ($pct > 0)
                        <div class="prd-old-linea">
                            <del>${{ number_format($producto->precio, 2) }}</del>
                            <span class="prd-off">{{ $pct }}% de descuento</span>
                        </div>

                        <div class="prd-final">
                            ${{ number_format($precioFinal, 2) }}
                        </div>
                        @else
                        <div class="prd-final">
                            ${{ number_format($producto->precio, 2) }}
                        </div>
                        @endif

                    </div>

                    <!-- DISPONIBILIDAD -->
                    <div class="prd-stock">

                        @if ($disponibles > 0)
                        <span class="stock-disponible">
                            <i class="bi bi-check-circle-fill"></i> Disponible
                        </span>

                        <span>{{ $disponibles }} disponibles</span>
                        @else
                        <span class="stock-agotado">
                            <i class="bi bi-x-circle-fill"></i> Agotado
                        </span>
                        @endif

                    </div>

                    <!-- AGREGAR AL CARRITO -->
                    @if (session('tipo_usuario') !== 'empleado')

                    @if ($disponibles > 0)

                    @if (session('tipo_usuario') === 'cliente')

                    <form
                        method="POST"
                        action="/carrito/agregar/{{ $producto->id_producto }}"
                        class="form-agregar-carrito prd-form">

                        @csrf

                        <div class="cantidad-producto prd-cantidad">
                            <label for="cantidad">Cantidad:</label>

                            <div class="cantidad-controles">

                                <button
                                    type="button"
                                    class="cantidad-btn"
                                    onclick="cambiarCantidad(-1)"
                                    aria-label="Quitar uno">
                                    −
                                </button>

                                <input
                                    type="number"
                                    id="cantidad"
                                    name="cantidad"
                                    value="1"
                                    min="1"
                                    max="{{ $disponibles }}"
                                    readonly>

                                <button
                                    type="button"
                                    class="cantidad-btn"
                                    onclick="cambiarCantidad(1)"
                                    aria-label="Agregar uno">
                                    +
                                </button>

                            </div>
                        </div>

                        <button type="submit" class="prd-btn-cart">
                            <i class="bi bi-cart3"></i>
                            Agregar al carrito
                        </button>

                    </form>

                    @else

                    <a href="/login" class="prd-btn-cart prd-btn-link">
                        <i class="bi bi-cart3"></i>
                        Añadir al carrito
                    </a>

                    @endif

                    @else
                    <div class="prd-agotado-msg">
                        Producto agotado
                    </div>
                    @endif

                    @endif

                </section>

                <!-- CARACTERÍSTICAS -->
                @if ($atributos->count() > 0)
                <aside class="prd-feat" aria-label="Características principales">

                    <header>
                        <i class="bi bi-gear-fill"></i>
                        Características principales
                    </header>

                    <ul>
                        @foreach ($atributos as $atributo)
                        <li>
                            <i class="bi bi-check-circle-fill"></i>
                            <span>
                                {{ $atributo->nombre_atributo }}:
                                <b>{{ $atributo->valor }}</b>
                            </span>
                        </li>
                        @endforeach
                    </ul>

                </aside>
                @endif

            </div>

            <!-- DESCRIPCIÓN Y BENEFICIOS -->
            <div class="prd-bottom">

                <section class="prd-card">
                    <header class="prd-card-head">
                        <i class="bi bi-file-earmark-text-fill"></i>
                        <h2>Descripción</h2>
                    </header>

                    <div class="prd-card-body">
                        <p>
                            {{ $producto->descripcion ?? 'Este producto no tiene una descripción disponible.' }}
                        </p>
                    </div>
                </section>

                <aside class="prd-perks">
                    <div class="prd-perk">
                        <i class="bi bi-shield-fill-check"></i>
                        <span>Compra segura</span>
                    </div>

                    <div class="prd-perk">
                        <i class="bi bi-headset"></i>
                        <span>Soporte y asesoría</span>
                    </div>
                </aside>

            </div>

            <!-- ESPECIFICACIONES -->
            @if ($atributos->count() > 0)
            <section class="prd-card prd-especificaciones">

                <header class="prd-card-head">
                    <i class="bi bi-gear-fill"></i>
                    <h2>Especificaciones</h2>
                </header>

                <div class="prd-card-body">
                    <dl class="prd-spec">

                        @foreach ($atributos as $atributo)
                        <div>
                            <dt>{{ $atributo->nombre_atributo }}</dt>
                            <dd>{{ $atributo->valor }}</dd>
                        </div>
                        @endforeach

                    </dl>
                </div>

            </section>
            @endif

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
                    Boulevard Norte No. 51-B, Col. Candelaria, Comitán de Domínguez, Chiapas.
                </span>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/buscador-productos.js') }}"></script>
    <script src="{{ asset('js/carrito.js') }}"></script>
    <!-- GALERÍA DE IMÁGENES -->
    <script>
        function cambiarImagenGaleria(boton) {

            const imagenPrincipal = document.getElementById('prd-imagen-principal');
            const miniaturas = document.querySelectorAll('.prd-miniatura');

            if (!imagenPrincipal) return;

            imagenPrincipal.src = boton.dataset.imagen;

            miniaturas.forEach(miniatura => {
                miniatura.classList.remove('activa');
            });

            boton.classList.add('activa');
        }
    </script>

</body>

</html>