<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Términos y condiciones — Bosque y Jardín</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>

<body class="pagina-inicio pagina-terminos">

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

    <!-- ========== PORTADA ========== -->
    <section class="tc-hero">
        <div class="tc-hero-contenido">

            <span class="tc-hero-label">Información de compra</span>

            <h1>Términos y condiciones</h1>

            <p>
                Aquí te explicamos cómo funcionan los pedidos, los pagos y los reportes de fallas
                en nuestro sitio.
            </p>

            <div class="tc-fecha">Última actualización: noviembre de 2026</div>

        </div>
    </section>

    <!-- ========== CONTENIDO ========== -->
    <main class="tc-main">
        <div class="tc-contenedor">

            <section class="tc-card">

                <header class="tc-card-head">

                    <span class="tc-card-icono">
                        <i class="bi bi-file-earmark-text-fill"></i>
                    </span>

                    <div>
                        <span class="tc-label-verde">Bosque y Jardín</span>
                        <h2>Términos y condiciones</h2>
                        <p>Cómo comprar y usar nuestros servicios</p>
                    </div>

                </header>

                <div class="tc-contenido">

                    <p class="tc-intro">
                        Bienvenido a Bosque y Jardín, Motosierras "El Semáforo". En este sitio puedes ver
                        nuestros productos, hacer pedidos para recogerlos en tienda y avisarnos si tu equipo
                        tiene una falla. Al usarlo, aceptas lo que se explica aquí.
                    </p>

                    <!-- 1. PRODUCTOS -->
                    <article class="tc-seccion">
                        <h3><span>1</span> Sobre los productos</h3>

                        <p>
                            Mostramos los productos que tenemos en tienda, con su nombre, marca, modelo,
                            características, precio y disponibilidad. Las fotos son ilustrativas, así que el
                            producto real puede verse un poco distinto. Podemos actualizar la información
                            cuando sea necesario.
                        </p>
                    </article>

                    <!-- 2. PRECIOS -->
                    <article class="tc-seccion">
                        <h3><span>2</span> Precios y descuentos</h3>

                        <p>
                            Todos los precios están en pesos mexicanos (MXN). Si un producto tiene descuento,
                            verás el porcentaje y el precio final.
                        </p>

                        <p>
                            El precio que ves al hacer tu pedido es el que se toma como referencia, y antes de
                            registrar tu pago confirmaremos los datos contigo.
                        </p>
                    </article>

                    <!-- 3. CUENTA -->
                    <article class="tc-seccion">
                        <h3><span>3</span> Tu cuenta</h3>

                        <p>
                            Para hacer pedidos necesitas una cuenta. Pedimos que tus datos sean reales y estén
                            actualizados.
                        </p>

                        <p>
                            Cuida tus datos de acceso y evita compartirlos con otras personas.
                            Si notas algún uso no autorizado de tu cuenta, comunícate con el establecimiento.
                        </p>
                    </article>

                    <!-- 4. PEDIDOS -->
                    <article class="tc-seccion">
                        <h3><span>4</span> Cómo funcionan los pedidos</h3>

                        <p>
                            Agregas productos al carrito, ajustas las cantidades y confirmas tu pedido.
                            Al confirmarlo, el sistema reserva temporalmente las piezas solicitadas,
                            de acuerdo con la disponibilidad del inventario.
                        </p>

                        <p class="tc-ojo">
                            <i class="bi bi-exclamation-circle-fill"></i>
                            <span>
                                Hacer el pedido no es lo mismo que pagarlo. Tu pedido queda como
                                "pendiente de pago" hasta que pagues en la tienda y nosotros lo registremos.
                            </span>
                        </p>

                        <p>
                            La disponibilidad depende de lo que haya en inventario.
                        </p>
                    </article>

                    <!-- 5. PAGO Y ENTREGA -->
                    <article class="tc-seccion">
                        <h3><span>5</span> Pago y entrega</h3>

                        <p>
                            Por ahora el pago se hace directamente en la tienda. Después de confirmar tu pedido
                            tienes <strong>24 horas</strong> para pagar.
                        </p>

                        <p>
                            Cuando realizas el pago, el personal registra la operación y actualiza el estado
                            de tu pedido. Una vez que el pedido esté listo para recoger, podrás acudir a
                            Bosque y Jardín para recibir tus productos.
                        </p>

                        <p>
                            Al registrar una venta podemos entregarte un ticket con el folio, los productos,
                            las cantidades y el total. El número de pedido que te da el sitio no sustituye
                            a ese ticket.
                        </p>
                    </article>

                    <!-- 6. CANCELACIONES -->
                    <article class="tc-seccion">
                        <h3><span>6</span> Cancelar un pedido</h3>

                        <p>
                            Puedes cancelar un pedido mientras siga pendiente de pago. Al cancelarlo,
                            las piezas que apartamos vuelven a estar disponibles.
                        </p>

                        <p>
                            Si transcurren las 24 horas sin que se registre el pago, el establecimiento
                            podrá cancelar el pedido y liberar los productos reservados. Si tu pedido
                            ya está pagado y quieres realizar algún cambio, habla directamente con
                            el personal de la tienda.
                        </p>
                    </article>

                    <!-- 7. REPORTES -->
                    <article class="tc-seccion">
                        <h3><span>7</span> Reportar una falla</h3>

                        <p>
                            Si tu equipo presenta un problema, puedes avisarnos desde el sitio indicando
                            qué equipo es y qué le pasa. Nosotros revisamos tu reporte y, si hace falta,
                            nos comunicamos contigo. Si es necesario revisar el equipo, el personal
                            puede agendar una cita.
                        </p>

                        <p>
                            Enviar un reporte no significa que la reparación ya esté autorizada,
                            ni que tenga un costo definido. Eso se confirma contigo en la tienda.
                        </p>
                    </article>

                    <!-- 8. GARANTÍAS -->
                    <article class="tc-seccion">
                        <h3><span>8</span> Garantías, cambios y devoluciones</h3>

                        <p>
                            Dependen de cada producto, de las políticas de la tienda y de la ley de
                            protección al consumidor. Si tienes un problema con algo que compraste,
                            acércate a la tienda y te explicamos cómo proceder.
                        </p>

                        <p>
                            Nada de lo escrito aquí limita los derechos que la ley te da como consumidor.
                        </p>
                    </article>

                    <!-- 9. MODIFICACIONES -->
                    <article class="tc-seccion">
                        <h3><span>9</span> Cambios en el sitio y en estos términos</h3>

                        <p>
                            Podemos modificar productos, precios, disponibilidad y el funcionamiento del sitio.
                            También podemos actualizar estos términos, y cuando lo hagamos cambiaremos la fecha
                            de "Última actualización".
                        </p>
                    </article>

                    <!-- 10. CONTACTO -->
                    <article class="tc-seccion">
                        <h3><span>10</span> Contacto</h3>

                        <p>
                            Para dudas sobre productos, pedidos, pagos o reportes, visítanos:
                        </p>

                        <div class="tc-contacto">

                            <strong>Bosque y Jardín, Motosierras "El Semáforo"</strong>

                            <p>
                                <i class="bi bi-geo-alt-fill"></i>
                                Boulevard Norte No. 51-B, Col. Candelaria<br>
                                Comitán de Domínguez, Chiapas, México
                            </p>

                        </div>
                    </article>

                </div>

                <div class="tc-card-pie">
                    <a href="/">
                        <i class="bi bi-arrow-left"></i> Regresar a la tienda
                    </a>
                </div>

            </section>

            <!-- MENSAJE FINAL -->
            <section class="tc-final">

                <span class="tc-final-ic">
                    <i class="bi bi-flower2"></i>
                </span>

                <h2>Gracias por elegir Bosque y Jardín</h2>

                <p>
                    Queremos que comprar con nosotros sea claro, sencillo y de confianza.
                </p>

                <a href="/productos">Explorar productos</a>

            </section>

        </div>
    </main>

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

</body>

</html>