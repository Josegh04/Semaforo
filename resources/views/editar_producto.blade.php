<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Editar producto — Bosque y Jardín</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>

<body class="pagina-inicio pagina-agregar-producto">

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

                    <li>
                        <a href="/inventario" class="active">Inventario</a>
                    </li>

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

    <!-- ========== BANNER ========== -->
    <section class="ap-hero">
        <div class="ap-hero-contenido">

            <div class="ap-hero-icono">
                <i class="bi bi-pencil-square"></i>
            </div>

            <div>
                <h1>Editar producto</h1>
                <p>Actualiza la información del producto en el inventario</p>
            </div>

        </div>
    </section>

    <!-- ========== CONTENIDO ========== -->
    <main class="ap-main">
        <div class="ap-contenedor">

            <!-- Mensaje de éxito -->
            @if (session('success'))
            <div class="ap-alerta exito mensaje-exito">
                {{ session('success') }}
            </div>
            @endif

            <!-- Mensajes de validación -->
            @if ($errors->any())
            <div class="ap-alerta error mensaje-error">
                <ul>
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <!-- FORMULARIO -->
            <form
                method="POST"
                action="/inventario/editar/{{ $producto->id_producto }}"
                enctype="multipart/form-data">

                @csrf

                <div class="ap-grid">


                    <!-- ===== IMÁGENES DEL PRODUCTO ===== -->
                    <section class="ap-card">

                        <header class="ap-head">
                            <i class="bi bi-camera-fill"></i>
                            <h2>Imágenes del producto</h2>
                        </header>

                        <div class="ap-body">

                            <label class="ap-label">Imágenes actuales</label>

                            <div class="ap-imagenes-actuales">

                                @if ($producto->imagen)
                                <div class="ap-imagen-actual">

                                    <img
                                        src="{{ asset('storage/' . $producto->imagen) }}"
                                        alt="{{ $producto->nombre }}">

                                    <label>
                                        <input
                                            type="checkbox"
                                            name="eliminar_imagen_principal"
                                            value="1">
                                        Eliminar imagen principal
                                    </label>

                                </div>
                                @endif

                                @foreach ($imagenesProducto as $foto)
                                <div class="ap-imagen-actual">

                                    <img
                                        src="{{ asset('storage/' . $foto->imagen) }}"
                                        alt="{{ $producto->nombre }}">

                                    <label>
                                        <input
                                            type="checkbox"
                                            name="eliminar_imagenes[]"
                                            value="{{ $foto->id }}">
                                        Eliminar esta imagen
                                    </label>

                                </div>
                                @endforeach

                                @if (!$producto->imagen && $imagenesProducto->isEmpty())
                                <p>Este producto todavía no tiene imágenes.</p>
                                @endif

                            </div>

                            <label for="imagenes" class="ap-label">
                                Agregar nuevas imágenes
                            </label>

                            <input
                                type="file"
                                id="imagenes"
                                name="imagenes[]"
                                class="ap-file"
                                accept=".jpg,.jpeg,.png,image/jpeg,image/png"
                                multiple>

                            <div id="preview-imagenes" class="ap-preview-imagenes">
                                <div id="mensaje-preview-imagen">
                                    <i class="bi bi-images"></i>
                                    <p>Las nuevas imágenes seleccionadas aparecerán aquí</p>
                                </div>
                            </div>

                            <p class="ap-help">
                                Puedes conservar las imágenes actuales, eliminar las que no necesites
                                o agregar nuevas. Formatos permitidos: JPG y PNG.
                            </p>

                        </div>
                    </section>


                    <!-- ===== INFORMACIÓN DEL PRODUCTO ===== -->
                    <section class="ap-card">

                        <header class="ap-head">
                            <i class="bi bi-tag-fill"></i>
                            <h2>Información del producto</h2>
                        </header>

                        <div class="ap-body">

                            <!-- Nombre y marca -->
                            <div class="ap-row">

                                <div class="ap-field">
                                    <label for="nombre">
                                        Nombre del producto <b>*</b>
                                    </label>

                                    <input
                                        type="text"
                                        id="nombre"
                                        name="nombre"
                                        value="{{ old('nombre', $producto->nombre) }}"
                                        placeholder="Ej. Motosierra STIHL MS 382"
                                        required>
                                </div>

                                <div class="ap-field">
                                    <label for="marca">Marca</label>

                                    <input
                                        type="text"
                                        id="marca"
                                        name="marca"
                                        value="{{ old('marca', $producto->marca) }}"
                                        placeholder="Ej. STIHL">
                                </div>

                            </div>

                            <!-- Modelo y categoría -->
                            <div class="ap-row">

                                <div class="ap-field">
                                    <label for="modelo">Modelo</label>

                                    <input
                                        type="text"
                                        id="modelo"
                                        name="modelo"
                                        value="{{ old('modelo', $producto->modelo) }}"
                                        placeholder="Ej. MS 382">
                                </div>

                                <div class="ap-field">
                                    <label for="selectCategoria">
                                        Categoría <b>*</b>
                                    </label>

                                    <div style="display:flex; gap:10px; align-items:center;">

                                        <div class="ap-select" style="flex:1; min-width:0;">
                                            <select
                                                name="id_categoria"
                                                id="selectCategoria"
                                                required>

                                                @foreach ($categorias as $cat)
                                                <option
                                                    value="{{ $cat->id_categoria }}"
                                                    {{ old('id_categoria', $producto->id_categoria) == $cat->id_categoria ? 'selected' : '' }}>
                                                    {{ $cat->nombre_categoria }}
                                                </option>
                                                @endforeach

                                            </select>

                                            <i class="bi bi-chevron-down"></i>
                                        </div>

                                        <button
                                            type="button"
                                            class="ap-btn-agregar-categoria"
                                            onclick="abrirModalCategoria()"
                                            title="Agregar nueva categoría">
                                            <i class="bi bi-plus-lg"></i>
                                        </button>

                                    </div>
                                </div>

                            </div>

                            <!-- Precio y descuento -->
                            <div class="ap-row">

                                <div class="ap-field">
                                    <label for="precio">
                                        Precio (MXN) <b>*</b>
                                    </label>

                                    <div class="ap-igroup">
                                        <span class="ap-addon">$</span>

                                        <input
                                            type="number"
                                            id="precio"
                                            name="precio"
                                            step="0.01"
                                            min="1"
                                            value="{{ old('precio', $producto->precio) }}"
                                            placeholder="Ej. 8500.00"
                                            required>
                                    </div>
                                </div>

                                <div class="ap-field">
                                    <label for="descuento_porcentaje">
                                        Descuento <b>*</b>
                                    </label>

                                    <div class="ap-select">
                                        <select
                                            id="descuento_porcentaje"
                                            name="descuento_porcentaje"
                                            required>

                                            <option value="0"
                                                {{ old('descuento_porcentaje', $producto->descuento_porcentaje ?? 0) == 0 ? 'selected' : '' }}>
                                                Sin descuento (0 %)
                                            </option>

                                            @foreach ([5, 10, 15, 20, 25, 30, 35, 40] as $porcentaje)
                                            <option
                                                value="{{ $porcentaje }}"
                                                {{ old('descuento_porcentaje', $producto->descuento_porcentaje ?? 0) == $porcentaje ? 'selected' : '' }}>
                                                {{ $porcentaje }} % de descuento
                                            </option>
                                            @endforeach

                                        </select>

                                        <i class="bi bi-chevron-down"></i>
                                    </div>

                                    <small class="ap-small">
                                        Puedes elegir un descuento del 5 % al 40 %.
                                    </small>
                                </div>

                            </div>
                            <!-- IVA DEL PRODUCTO -->
                            <div class="ap-row">

                                <div class="ap-field">
                                    <label for="iva_porcentaje">
                                        IVA del producto <b>*</b>
                                    </label>

                                    <div class="ap-select">
                                        <select id="iva_porcentaje" name="iva_porcentaje" required>

                                            <option value="0"
                                                {{ old('iva_porcentaje', $producto->iva_porcentaje ?? 0) == 0 ? 'selected' : '' }}>
                                                Sin IVA (0 %)
                                            </option>

                                            <option value="16"
                                                {{ old('iva_porcentaje', $producto->iva_porcentaje ?? 0) == 16 ? 'selected' : '' }}>
                                                IVA 16 %
                                            </option>

                                        </select>

                                        <i class="bi bi-chevron-down"></i>
                                    </div>
                                </div>

                            </div>
                            <!-- VISTA PREVIA DE PRECIO, DESCUENTO E IVA -->
                            <div class="ap-row">

                                <div
                                    class="ap-preview-desc"
                                    id="vista-previa-descuento"
                                    style="display:none;">

                                    <label>Vista previa del precio</label>

                                    <p>
                                        Precio original:
                                        <span id="precio-original-vista">$0.00</span>
                                    </p>

                                    <p>
                                        Descuento aplicado:
                                        <span id="porcentaje-vista">0 %</span>
                                    </p>

                                    <p>
                                        Subtotal:
                                        <span id="subtotal-vista">$0.00</span>
                                    </p>

                                    <p>
                                        IVA aplicado:
                                        <span id="iva-porcentaje-vista">0 %</span>
                                    </p>

                                    <p>
                                        Importe del IVA:
                                        <span id="iva-vista">$0.00</span>
                                    </p>

                                    <h3>
                                        Total:
                                        <span id="precio-final-vista">$0.00</span>
                                    </h3>

                                </div>

                            </div>

                            <!-- Stock y estado -->
                            <div class="ap-row">

                                <div class="ap-field">
                                    <label for="stock">
                                        Stock (existencia) <b>*</b>
                                    </label>

                                    <div class="ap-igroup">
                                        <span class="ap-addon">
                                            <i class="bi bi-box-seam"></i>
                                        </span>

                                        <input
                                            type="number"
                                            id="stock"
                                            name="stock"
                                            min="0"
                                            value="{{ old('stock', $producto->stock) }}"
                                            placeholder="Ej. 10"
                                            required>
                                    </div>
                                </div>

                                <div class="ap-field">
                                    <label for="id_estado">
                                        Estado del producto
                                    </label>

                                    <div class="ap-select">
                                        <select id="id_estado" name="id_estado">

                                            @foreach ($estados as $e)
                                            <option
                                                value="{{ $e->id_estado }}"
                                                {{ old('id_estado', $producto->id_estado) == $e->id_estado ? 'selected' : '' }}>
                                                {{ $e->nombre_estado }}
                                            </option>
                                            @endforeach

                                        </select>

                                        <i class="bi bi-chevron-down"></i>
                                    </div>
                                </div>

                            </div>

                            <!-- Descripción -->
                            <div class="ap-barra">
                                <i class="bi bi-card-list"></i>
                                Descripción
                            </div>

                            <textarea
                                id="descripcion"
                                name="descripcion"
                                rows="4"
                                class="ap-textarea"
                                placeholder="Describe las características y beneficios del producto..."
                                required>{{ old('descripcion', $producto->descripcion) }}</textarea>

                            <!-- ATRIBUTOS DINÁMICOS -->
                            <div
                                id="contenedor-atributos"
                                data-atributos="{{ json_encode($atributosPorCategoria) }}"
                                data-valores="{{ json_encode($atributosProducto) }}"
                                style="display:none;">

                                <div class="ap-barra">
                                    <i class="bi bi-gear-fill"></i>
                                    Detalles del producto
                                </div>

                                <div id="lista-atributos" class="form-row ap-atributos"></div>

                            </div>

                        </div>
                    </section>

                </div>

                <!-- BOTONES -->
                <div class="ap-actions">

                    <a href="/inventario" class="ap-btn-cancelar boton">
                        <i class="bi bi-arrow-left"></i>
                        Cancelar
                    </a>

                    <button type="submit" class="ap-btn-guardar boton">
                        <i class="bi bi-floppy-fill"></i>
                        Guardar cambios
                    </button>

                </div>

            </form>

        </div>
    </main>

    <!-- ========== MODAL AGREGAR CATEGORÍA ========== -->
    <div id="modalCategoria" class="modalCategoria">

        <div class="modalContenido card">

            <h2 class="h2" style="margin-top:0; font-size:1.2rem;">
                Nueva Categoría
            </h2>

            <p
                id="mensajeError"
                class="alert-error"
                style="display:none; padding:10px; margin-bottom:10px;">
            </p>

            <p
                id="mensajeExito"
                class="alert-success"
                style="display:none; padding:10px; margin-bottom:10px;">
            </p>

            <form id="formCategoria" class="form-producto">

                @csrf

                <div class="form-group">

                    <label>Nombre</label>

                    <input
                        type="text"
                        name="nombre_categoria"
                        required
                        placeholder=""
                        autocomplete="off">

                </div>

                <div
                    class="form-actions"
                    style="margin-top:20px; display:flex; gap:10px;">

                    <button type="submit" class="btn">
                        Guardar
                    </button>

                    <button
                        type="button"
                        class="btn"
                        onclick="cerrarModalCategoria()">
                        Cancelar
                    </button>

                </div>

            </form>

        </div>
    </div>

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

    <!-- DATOS PARA JAVASCRIPT DE CATEGORÍAS -->
    <script>
        var abrirModal = "false";

        var mensajeErrorSession =
            "{{ session('error') ?? '' }}";

        var mensajeExitoSession =
            "{{ session('success') ?? '' }}";
    </script>

    <!-- SCRIPTS EXISTENTES -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/buscador-productos.js') }}"></script>
    <script src="{{ asset('js/editar-atributos-producto.js') }}"></script>
    <script src="{{ asset('js/categoria.js') }}"></script>
    <script src="{{ asset('js/descuento-producto.js') }}"></script>

    <!-- VISTA PREVIA DE IMÁGENES -->
    <script>
        document.getElementById('imagenes').addEventListener('change', function(event) {

            const archivos = Array.from(event.target.files);
            const contenedor = document.getElementById('preview-imagenes');
            const mensaje = document.getElementById('mensaje-preview-imagen');

            contenedor.querySelectorAll('.preview-imagen-item').forEach(item => item.remove());

            if (archivos.length === 0) {
                mensaje.style.display = 'block';
                return;
            }

            for (const archivo of archivos) {
                if (!archivo.type.startsWith('image/')) {
                    alert('Selecciona únicamente archivos de imagen válidos.');
                    event.target.value = '';
                    contenedor.querySelectorAll('.preview-imagen-item').forEach(item => item.remove());
                    mensaje.style.display = 'block';
                    return;
                }
            }

            mensaje.style.display = 'none';

            archivos.forEach(archivo => {

                const lector = new FileReader();

                lector.onload = function(e) {

                    const elemento = document.createElement('div');
                    elemento.classList.add('preview-imagen-item');

                    const imagen = document.createElement('img');
                    imagen.src = e.target.result;
                    imagen.alt = archivo.name;

                    elemento.appendChild(imagen);
                    contenedor.appendChild(elemento);
                };

                lector.readAsDataURL(archivo);
            });

        });
    </script>
</body>

</html>