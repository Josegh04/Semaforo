
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Política de privacidad - Bosque y Jardín</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>

<body class="pagina-inicio pagina-privacidad">

    <!-- ENCABEZADO OFICIAL -->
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

    <!-- MENÚ OFICIAL: MISMA ESTRUCTURA QUE TÉRMINOS Y CONDICIONES -->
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
                            <li><a href="/pedidos-empleado">Pedidos</a></li>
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

    <!-- CONTENIDO -->
    <main class="pv-main">

        <!-- PORTADA -->
        <section class="pv-hero">
            <div class="pv-hero-contenido">

                <span class="pv-hero-label">INFORMACIÓN LEGAL</span>

                <h1>Política de privacidad</h1>

                <p>
                    Conoce cómo Bosque y Jardín recopila, utiliza y protege
                    los datos personales que proporcionas al utilizar SemaWeb.
                </p>

                <div class="pv-hero-date">
                    Última actualización: noviembre de 2026
                </div>

            </div>
        </section>

        <div class="pv-contenedor">

            <!-- DOCUMENTO -->
            <section class="pv-documento">

                <div class="pv-documento-header">

                    <div class="pv-documento-icono">
                        <i class="bi bi-shield-lock"></i>
                    </div>

                    <div>
                        <span class="pv-etiqueta">BOSQUE Y JARDÍN</span>
                        <h2>Política de privacidad</h2>
                        <p>Protección de datos personales</p>
                    </div>

                </div>

                <div class="pv-documento-contenido">

                    <p class="pv-introduccion">
                        En Bosque y Jardín nos importa la privacidad de nuestros
                        clientes. Por eso, en este documento explicamos qué
                        información podemos recopilar al utilizar SemaWeb,
                        para qué la utilizamos y cómo puedes solicitar información
                        o realizar cambios relacionados con tus datos personales.
                    </p>

                    <!-- 1 -->
                    <article class="pv-seccion">
                        <h3><span>1</span> Responsable de los datos personales</h3>

                        <p>
                            El establecimiento Bosque y Jardín, conocido también
                            como Motosierras "El Semáforo", es el responsable del
                            tratamiento de los datos personales recopilados a través
                            de SemaWeb.
                        </p>

                        <p>
                            Para cualquier duda o solicitud relacionada con el
                            manejo de tus datos personales, puedes acudir a nuestro
                            establecimiento en la dirección indicada en el apartado
                            de contacto.
                        </p>
                    </article>

                    <!-- 2 -->
                    <article class="pv-seccion">
                        <h3><span>2</span> Información que recopilamos</h3>

                        <p>
                            Dependiendo de las funciones que utilices en SemaWeb,
                            podemos recopilar los siguientes datos:
                        </p>

                        <ul>
                            <li>Nombre y apellidos del cliente.</li>
                            <li>Correo electrónico.</li>
                            <li>Número de teléfono, cuando sea proporcionado.</li>
                            <li>Información relacionada con los pedidos y compras.</li>
                            <li>Forma de pago y referencias de pago, cuando correspondan.</li>
                            <li>Descripción y fotografías que se adjunten en reportes de fallas.</li>
                            <li>Fecha y hora de las citas solicitadas.</li>
                        </ul>

                        <p>
                            SemaWeb solicita la información necesaria para permitir
                            el funcionamiento de sus servicios. No solicitamos
                            intencionalmente datos personales sensibles para realizar
                            las operaciones habituales del sitio.
                        </p>
                    </article>

                    <!-- 3 -->
                    <article class="pv-seccion">
                        <h3><span>3</span> Uso de la información</h3>

                        <p>
                            Los datos personales proporcionados se utilizan
                            únicamente para las actividades relacionadas con
                            el funcionamiento de SemaWeb y la atención al cliente,
                            por ejemplo:
                        </p>

                        <ul>
                            <li>Crear y administrar cuentas de clientes.</li>
                            <li>Identificar al cliente cuando inicia sesión.</li>
                            <li>Registrar y dar seguimiento a los pedidos.</li>
                            <li>Consultar el historial de compras.</li>
                            <li>Registrar información relacionada con los pagos.</li>
                            <li>Atender reportes de fallas de maquinaria y herramientas.</li>
                            <li>Organizar y dar seguimiento a las citas solicitadas.</li>
                            <li>Contactar al cliente cuando sea necesario para atender sus solicitudes.</li>
                        </ul>
                    </article>

                    <!-- 4 -->
                    <article class="pv-seccion">
                        <h3><span>4</span> Protección de la información</h3>

                        <p>
                            Bosque y Jardín busca proteger los datos personales
                            de sus clientes mediante medidas de seguridad
                            administrativas y técnicas destinadas a evitar
                            el acceso, uso o divulgación no autorizados.
                        </p>

                        <p>
                            El acceso a la información se limita al personal
                            autorizado que la necesita para realizar actividades
                            relacionadas con la atención de pedidos, reportes,
                            citas y demás funciones de la tienda.
                        </p>
                    </article>

                    <!-- 5 -->
                    <article class="pv-seccion">
                        <h3><span>5</span> Compartición de información</h3>

                        <p>
                            Bosque y Jardín no vende los datos personales de sus
                            clientes. La información podrá compartirse únicamente
                            cuando sea necesario para prestar un servicio solicitado,
                            cumplir una obligación legal o atender un requerimiento
                            de una autoridad competente.
                        </p>

                        <p>
                            Cuando sea necesario realizar alguna transferencia
                            de datos personales que requiera autorización, se
                            solicitará el consentimiento correspondiente.
                        </p>
                    </article>

                    <!-- 6 -->
                    <article class="pv-seccion">
                        <h3><span>6</span> Derechos sobre los datos personales</h3>

                        <p>
                            Como titular de tus datos personales, puedes ejercer
                            los derechos ARCO:
                        </p>

                        <ul>
                            <li><strong>Acceso:</strong> conocer qué datos personales tenemos y cómo los utilizamos.</li>
                            <li><strong>Rectificación:</strong> solicitar la corrección de datos incorrectos o incompletos.</li>
                            <li><strong>Cancelación:</strong> solicitar que tus datos sean eliminados cuando legalmente corresponda.</li>
                            <li><strong>Oposición:</strong> solicitar que dejemos de utilizar tus datos para determinadas finalidades, cuando proceda.</li>
                        </ul>

                        <p>
                            Para presentar una solicitud, puedes acudir directamente
                            a Bosque y Jardín y proporcionar la información necesaria
                            para identificarte, indicar el derecho que deseas ejercer
                            y describir tu solicitud.
                        </p>

                        <p>
                            La atención de estas solicitudes se realizará conforme
                            a los procedimientos y plazos establecidos por la
                            legislación aplicable.
                        </p>
                    </article>

                    <!-- 7 -->
                    <article class="pv-seccion">
                        <h3><span>7</span> Conservación de la información</h3>

                        <p>
                            Los datos personales se conservarán durante el tiempo
                            necesario para cumplir con las finalidades para las
                            que fueron recopilados y atender las obligaciones
                            legales que correspondan.
                        </p>

                        <p>
                            Cuando la información ya no sea necesaria y no exista
                            una obligación que justifique conservarla, se podrá
                            proceder a su eliminación conforme a las disposiciones
                            aplicables.
                        </p>
                    </article>

                    <!-- 8 -->
                    <article class="pv-seccion">
                        <h3><span>8</span> Cambios en esta política</h3>

                        <p>
                            Esta política puede actualizarse cuando existan
                            cambios en el funcionamiento de SemaWeb, en los
                            servicios ofrecidos o en la forma en que se manejan
                            los datos personales.
                        </p>

                        <p>
                            Las modificaciones se publicarán en esta misma página.
                            Te recomendamos consultarla periódicamente para
                            conocer cualquier actualización.
                        </p>
                    </article>

                    <!-- 9 -->
                    <article class="pv-seccion">
                        <h3><span>9</span> Contacto</h3>

                        <p>
                            Si tienes dudas sobre esta política o deseas realizar
                            una solicitud relacionada con tus datos personales,
                            puedes acudir a nuestro establecimiento:
                        </p>

                        <div class="pv-contacto">
                            <strong>Bosque y Jardín</strong>
                            <span>Motosierras "El Semáforo"</span>

                            <p>
                                <i class="bi bi-geo-alt-fill"></i>
                                Boulevard Norte No. 51-B, Col. Candelaria,
                                Comitán de Domínguez, Chiapas.
                            </p>
                        </div>
                    </article>

                </div>

                <!-- REGRESAR -->
                <div class="pv-documento-footer">
                    <a href="/">
                        <i class="bi bi-arrow-left"></i>
                        Regresar a la tienda
                    </a>
                </div>

            </section>

            <!-- MENSAJE FINAL -->
            <section class="pv-mensaje-final">

                <div class="pv-final-icono">
                    <i class="bi bi-shield-check"></i>
                </div>

                <h2>Tu confianza es importante para nosotros</h2>

                <p>
                    En Bosque y Jardín nos comprometemos a tratar con cuidado
                    la información que compartes al utilizar SemaWeb.
                </p>

                <a href="/">
                    Volver al inicio
                    <i class="bi bi-arrow-right"></i>
                </a>

            </section>

        </div>
    </main>

    <!-- FOOTER OFICIAL -->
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
                    Boulevard Norte No. 51-B, Col. Candelaria,
                    Comitán de Domínguez, Chiapas.
                </span>
            </div>

        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/buscador-productos.js') }}"></script>

</body>
</html>
