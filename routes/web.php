<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\View;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Http\Controllers\GoogleAuthController;

/* CONTADOR DEL CARRITO - CLIENTE */

View::composer('*', function ($view) {

    $cantidadCarrito = 0;

    if (session('tipo_usuario') === 'cliente') {

        $carrito = DB::table('carrito')
            ->where('id_cliente', session('cliente_id'))
            ->first();

        if ($carrito) {

            $cantidadCarrito = DB::table('detalle_carrito')
                ->where('id_carrito', $carrito->id_carrito)
                ->sum('cantidad');
        }
    }

    $view->with('cantidadCarrito', $cantidadCarrito);
});



/* INICIO */

Route::get('/', function () {

    /* PRODUCTOS DESTACADOS */

    $productosDestacados = DB::table('productos')
        ->leftJoin(
            'categorias',
            'productos.id_categoria',
            '=',
            'categorias.id_categoria'
        )
        ->select(
            'productos.*',
            'categorias.nombre_categoria as categoria'
        )
        ->where('productos.stock', '>', 0)
        ->orderByDesc('productos.id_producto')
        ->limit(1)
        ->get();

    /* PRODUCTOS CON DESCUENTO */

    $productosOferta = DB::table('productos')
        ->leftJoin(
            'categorias',
            'productos.id_categoria',
            '=',
            'categorias.id_categoria'
        )
        ->select(
            'productos.*',
            'categorias.nombre_categoria as categoria'
        )
        ->where('productos.descuento_porcentaje', '>', 0)
        ->where('productos.stock', '>', 0)
        ->orderByDesc('productos.id_producto')
        ->get();

    return view('index', compact(
        'productosDestacados',
        'productosOferta'
    ));
});

/* PRUEBA TEMPORAL DE RENDIMIENTO */
Route::get('/prueba-rapidez', function () {
    return response('Laravel responde correctamente.');
});




/* PRODUCTOS */
Route::get('/productos', function (Illuminate\Http\Request $request) {
    /* FILTROS */
    $buscar = trim($request->input('buscar', ''));
    $categoria = $request->input('categoria', []);
    $marca = $request->input('marca', []);
    // Asegurar que los filtros sean arreglos
    $categoria = is_array($categoria)
        ? $categoria
        : ($categoria !== '' ? [$categoria] : []);
    $marca = is_array($marca)
        ? $marca
        : ($marca !== '' ? [$marca] : []);
    $precioMin = trim($request->input('precio_min', ''));
    $precioMax = trim($request->input('precio_max', ''));
    /* CONSULTA DE PRODUCTOS */
    $consulta = DB::table('productos')
        ->leftJoin(
            'categorias',
            'productos.id_categoria',
            '=',
            'categorias.id_categoria'
        )
        ->select(
            'productos.*',
            'categorias.nombre_categoria as categoria'
        );

    /* BUSCADOR */
    if ($buscar !== '') {
        $consulta->where(function ($query) use ($buscar) {
            $query->where('productos.nombre', 'LIKE', "%{$buscar}%")
                ->orWhere('productos.descripcion', 'LIKE', "%{$buscar}%")
                ->orWhere('productos.marca', 'LIKE', "%{$buscar}%")
                ->orWhere('categorias.nombre_categoria', 'LIKE', "%{$buscar}%");
        });
    }

    /* FILTRO POR CATEGORÍAS */
    if (!empty($categoria)) {
        $consulta->whereIn('productos.id_categoria', $categoria);
    }

    /* FILTRO POR MARCAS */
    if (!empty($marca)) {
        $consulta->whereIn('productos.marca', $marca);
    }

    /* FILTRO POR PRECIO MÍNIMO */
    if ($precioMin !== '' && is_numeric($precioMin)) {
        $consulta->where('productos.precio', '>=', $precioMin);
    }

    /* FILTRO POR PRECIO MÁXIMO */
    if ($precioMax !== '' && is_numeric($precioMax)) {
        $consulta->where('productos.precio', '<=', $precioMax);
    }

    /* OBTENER PRODUCTOS CON PAGINACIÓN */
    $productos = $consulta->paginate(12)->withQueryString();

    /* OBTENER CATEGORÍAS */
    $categorias = DB::table('categorias')
        ->orderBy('nombre_categoria')
        ->get();

    /* OBTENER MARCAS */
    $marcas = DB::table('productos')
        ->whereNotNull('marca')
        ->whereRaw("TRIM(marca) <> ''")
        ->select('marca')
        ->distinct()
        ->orderBy('marca')
        ->pluck('marca');

    /* RANGO GENERAL DE PRECIOS */
    $precioMinGlobal = DB::table('productos')->min('precio') ?? 0;
    $precioMaxGlobal = DB::table('productos')->max('precio') ?? 100;

    if ($precioMinGlobal == $precioMaxGlobal) {
        $precioMaxGlobal = $precioMinGlobal + 100;
    }

    /* MOSTRAR VISTA */
    return view('productos', compact(
        'productos',
        'buscar',
        'categorias',
        'marcas',
        'categoria',
        'marca',
        'precioMin',
        'precioMax',
        'precioMinGlobal',
        'precioMaxGlobal'
    ));
});



/* BUSCAR PRODUCTOS */

Route::get('/buscar-productos', function (Illuminate\Http\Request $request) {

    $buscar = trim($request->input('buscar', ''));

    if ($buscar === '') {
        return response()->json([]);
    }


    /* BUSCAR CATEGORÍAS */

    $categorias = DB::table('categorias')
        ->where(
            'nombre_categoria',
            'LIKE',
            "%{$buscar}%"
        )
        ->orderBy('nombre_categoria')
        ->pluck('nombre_categoria')
        ->map(function ($nombre) {

            return [
                'tipo' => 'categoria',
                'texto' => $nombre,
                'buscar' => $nombre
            ];
        });


    /* BUSCAR PRODUCTOS POR NOMBRE */

    $productos = DB::table('productos')
        ->where(
            'nombre',
            'LIKE',
            "%{$buscar}%"
        )
        ->select('nombre')
        ->distinct()
        ->orderBy('nombre')
        ->pluck('nombre')
        ->map(function ($nombre) {

            return [
                'tipo' => 'producto',
                'texto' => $nombre,
                'buscar' => $nombre
            ];
        });


    /* UNIR CATEGORÍAS Y PRODUCTOS */

    $sugerencias = $categorias
        ->concat($productos)
        ->take(8)
        ->values();


    return response()->json($sugerencias);
});


/* DETALLE DE PRODUCTO */

Route::get('/productos/{id}', function ($id) {

    /* OBTENER PRODUCTO */

    $producto = DB::table('productos')
        ->leftJoin(
            'categorias',
            'productos.id_categoria',
            '=',
            'categorias.id_categoria'
        )
        ->where('productos.id_producto', $id)
        ->select(
            'productos.*',
            'categorias.nombre_categoria as categoria'
        )
        ->first();


    /* VERIFICAR PRODUCTO */

    if (!$producto) {
        abort(404);
    }


    /* OBTENER ATRIBUTOS DEL PRODUCTO */

    $atributos = DB::table('producto_atributos')
        ->join(
            'atributos',
            'producto_atributos.id_atributo',
            '=',
            'atributos.id_atributo'
        )
        ->where(
            'producto_atributos.id_producto',
            $id
        )
        ->select(
            'atributos.nombre_atributo',
            'producto_atributos.valor'
        )
        ->orderBy('producto_atributos.id_producto_atributo')
        ->get();

    /* OBTENER IMÁGENES ADICIONALES */

    $imagenesProducto = DB::table('producto_imagenes')
        ->where('id_producto', $id)
        ->orderBy('orden')
        ->get();
    /* MOSTRAR PRODUCTO */

    return view(
        'producto-detalle',
        compact(
            'producto',
            'atributos',
            'imagenesProducto'
        )
    );
});

/* AGREGAR AL CARRITO */

Route::post('/carrito/agregar/{id}', function (Request $request, $id) {

    /* VERIFICAR QUE SEA CLIENTE */

    if (session('tipo_usuario') !== 'cliente') {
        return redirect('/login');
    }

    /* OBTENER PRODUCTO */

    $producto = DB::table('productos')
        ->where('id_producto', $id)
        ->first();

    if (!$producto) {
        abort(404);
    }

    /* OBTENER CANTIDAD */

    $cantidad = (int) $request->input('cantidad', 1);

    if ($cantidad < 1) {
        return back()
            ->withErrors([
                'carrito' => 'La cantidad debe ser de al menos 1 unidad.'
            ]);
    }

    /* VERIFICAR STOCK DISPONIBLE */

    $stockDisponible =
        $producto->stock -
        $producto->stock_reservado;

    if ($stockDisponible <= 0) {
        return back()
            ->withErrors([
                'carrito' => 'Este producto no tiene existencias disponibles.'
            ]);
    }

    if ($cantidad > $stockDisponible) {
        return back()
            ->withErrors([
                'carrito' => 'No puedes agregar más unidades de las disponibles.'
            ]);
    }

    /* OBTENER O CREAR CARRITO */

    $carrito = DB::table('carrito')
        ->where('id_cliente', session('cliente_id'))
        ->first();

    if (!$carrito) {

        $idCarrito = DB::table('carrito')
            ->insertGetId([
                'id_cliente' => session('cliente_id')
            ]);

        $carrito = DB::table('carrito')
            ->where('id_carrito', $idCarrito)
            ->first();
    }

    /* BUSCAR PRODUCTO EN EL CARRITO */

    $detalle = DB::table('detalle_carrito')
        ->where('id_carrito', $carrito->id_carrito)
        ->where('id_producto', $id)
        ->first();

    /* AGREGAR O AUMENTAR CANTIDAD */

    if ($detalle) {

        $nuevaCantidad = $detalle->cantidad + $cantidad;

        if ($nuevaCantidad > $stockDisponible) {
            return back()
                ->withErrors([
                    'carrito' => 'La cantidad total supera las unidades disponibles.'
                ]);
        }

        DB::table('detalle_carrito')
            ->where('id_detalle', $detalle->id_detalle)
            ->update([
                'cantidad' => $nuevaCantidad,
                'precio_total' => $producto->precio * $nuevaCantidad
            ]);
    } else {

        DB::table('detalle_carrito')
            ->insert([
                'id_carrito' => $carrito->id_carrito,
                'id_producto' => $id,
                'cantidad' => $cantidad,
                'precio_total' => $producto->precio * $cantidad
            ]);
    }

    /* CALCULAR CANTIDAD TOTAL DEL CARRITO */

    $cantidadCarrito = DB::table('detalle_carrito')
        ->where('id_carrito', $carrito->id_carrito)
        ->sum('cantidad');

    /* RESPUESTA */

    return response()->json([
        'success' => true,
        'cantidad_carrito' => $cantidadCarrito
    ]);
});



/* ========================================
   VENTAS - AGREGAR PRODUCTO
======================================== */

Route::post('/venta/agregar/{id}', function (Request $request, $id) {

    /* VERIFICAR QUE SEA VENDEDOR */

    if (
        session('tipo_usuario') !== 'empleado' ||
        session('empleado_puesto') !== 'Vendedor'
    ) {
        abort(403);
    }

    /* OBTENER PRODUCTO */

    $producto = DB::table('productos')
        ->where('id_producto', $id)
        ->first();

    if (!$producto) {
        return response()->json([
            'success' => false,
            'message' => 'El producto no existe.'
        ], 404);
    }

    /* OBTENER CANTIDAD */

    $cantidad = (int) $request->input('cantidad', 1);

    if ($cantidad < 1) {
        return response()->json([
            'success' => false,
            'message' => 'La cantidad debe ser de al menos 1 unidad.'
        ], 422);
    }

    /* VERIFICAR STOCK DISPONIBLE */

    $stockDisponible = $producto->stock - $producto->stock_reservado;

    if ($cantidad > $stockDisponible) {
        return response()->json([
            'success' => false,
            'message' => 'No hay suficientes unidades disponibles.'
        ], 422);
    }

    /* OBTENER VENTA ACTUAL */

    $ventaActual = session('venta_actual', []);

    /* AGREGAR O AUMENTAR PRODUCTO */

    if (isset($ventaActual[$id])) {

        $nuevaCantidad = $ventaActual[$id]['cantidad'] + $cantidad;

        if ($nuevaCantidad > $stockDisponible) {
            return response()->json([
                'success' => false,
                'message' => 'La cantidad total supera las unidades disponibles.'
            ], 422);
        }

        $ventaActual[$id]['cantidad'] = $nuevaCantidad;
    } else {

        $ventaActual[$id] = [
            'id_producto' => $producto->id_producto,
            'cantidad' => $cantidad
        ];
    }

    /* GUARDAR CAMBIOS */

    session(['venta_actual' => $ventaActual]);

    /* CONTAR UNIDADES DE LA VENTA */

    $cantidadVenta = array_sum(array_column($ventaActual, 'cantidad'));

    /* RESPUESTA PARA JAVASCRIPT */

    if ($request->ajax()) {

        return response()->json([
            'success' => true,
            'cantidad_venta' => $cantidadVenta,
            'message' => 'Producto agregado a la venta.'
        ]);
    }

    return redirect('/venta')
        ->with('success', 'Producto agregado a la venta.');
});


/* ========================================
   VENTAS - QUITAR PRODUCTO
======================================== */

Route::post('/venta/eliminar/{id}', function (Request $request, $id) {

    /* VERIFICAR QUE SEA VENDEDOR */

    if (
        session('tipo_usuario') !== 'empleado' ||
        session('empleado_puesto') !== 'Vendedor'
    ) {
        abort(403);
    }

    /* OBTENER VENTA ACTUAL */

    $ventaActual = session('venta_actual', []);

    /* VERIFICAR QUE EXISTA EL PRODUCTO */

    if (!isset($ventaActual[$id])) {
        return response()->json([
            'success' => false,
            'message' => 'El producto no está en la venta.'
        ], 404);
    }

    /* ELIMINAR PRODUCTO */

    unset($ventaActual[$id]);

    session(['venta_actual' => $ventaActual]);

    /* CONTAR UNIDADES RESTANTES */

    $cantidadVenta = array_sum(array_column($ventaActual, 'cantidad'));

    /* RESPUESTA PARA JAVASCRIPT */

    if ($request->ajax()) {
        return response()->json([
            'success' => true,
            'cantidad_venta' => $cantidadVenta,
            'message' => 'Producto eliminado de la venta.'
        ]);
    }

    return redirect('/venta')
        ->with('success', 'Producto eliminado de la venta.');
});

/* ========================================
   VENTAS - ACTUALIZAR CANTIDAD
======================================== */

Route::post('/venta/actualizar/{id}', function (Request $request, $id) {

    /* VERIFICAR QUE SEA VENDEDOR */

    if (
        session('tipo_usuario') !== 'empleado' ||
        session('empleado_puesto') !== 'Vendedor'
    ) {
        abort(403);
    }

    /* VERIFICAR QUE EL PRODUCTO ESTÉ EN LA VENTA */

    $ventaActual = session('venta_actual', []);

    if (!isset($ventaActual[$id])) {
        return response()->json([
            'success' => false,
            'message' => 'El producto no está en la venta.'
        ], 404);
    }

    /* OBTENER PRODUCTO Y CANTIDAD */

    $producto = DB::table('productos')
        ->where('id_producto', $id)
        ->first();

    if (!$producto) {
        return response()->json([
            'success' => false,
            'message' => 'El producto no existe.'
        ], 404);
    }

    $cantidad = (int) $request->input('cantidad');

    /* VALIDAR CANTIDAD Y STOCK DISPONIBLE */

    $stockDisponible = $producto->stock - $producto->stock_reservado;

    if ($cantidad < 1 || $cantidad > $stockDisponible) {
        return response()->json([
            'success' => false,
            'message' => 'La cantidad supera el stock disponible.'
        ], 422);
    }

    /* ACTUALIZAR CANTIDAD */

    $ventaActual[$id]['cantidad'] = $cantidad;

    session(['venta_actual' => $ventaActual]);

    return response()->json([
        'success' => true,
        'cantidad' => $cantidad,
        'message' => 'Cantidad actualizada.'
    ]);
});

/* ========================================
   VENTAS - CONFIRMAR Y REGISTRAR
======================================== */
Route::post('/venta/confirmar', function (Request $request) {
    /* VERIFICAR QUE SEA VENDEDOR */
    if (
        session('tipo_usuario') !== 'empleado' ||
        session('empleado_puesto') !== 'Vendedor'
    ) {
        abort(403);
    }
    /* VALIDAR FORMA DE PAGO */
    $formaPago = $request->input('forma_pago');
    $referenciaPago = trim($request->input('referencia_pago', ''));
    if (!in_array($formaPago, ['efectivo', 'transferencia'])) {
        return redirect('/venta')->with('error', 'Selecciona una forma de pago válida.');
    }
    if ($formaPago === 'transferencia' && $referenciaPago === '') {
        return redirect('/venta')->with('error', 'Ingresa el folio de la transferencia.');
    }
    if (strlen($referenciaPago) > 255) {
        return redirect('/venta')->with('error', 'El folio de la transferencia es demasiado largo.');
    }
    /* VALIDAR EFECTIVO RECIBIDO */
    $efectivoRecibido = null;
    if ($formaPago === 'efectivo') {
        $entradaEfectivo = $request->input('efectivo_recibido');
        if ($entradaEfectivo === null || $entradaEfectivo === '' || !is_numeric($entradaEfectivo)) {
            return redirect('/venta')->with('error', 'Ingresa el efectivo recibido.');
        }
        $efectivoRecibido = round((float) $entradaEfectivo, 2);
        if ($efectivoRecibido < 0) {
            return redirect('/venta')->with('error', 'El efectivo recibido no puede ser negativo.');
        }
    }
    /* OBTENER VENTA ACTUAL */
    $ventaActual = session('venta_actual', []);
    if (empty($ventaActual)) {
        return redirect('/venta')->with('error', 'No hay productos en la venta.');
    }
    try {
        /* REGISTRAR VENTA EN UNA TRANSACCIÓN */
        $idVenta = DB::transaction(function () use (
            $ventaActual,
            $formaPago,
            $referenciaPago,
            $efectivoRecibido
        ) {
            $detalles = [];
            $subtotalVenta = 0;
            $ivaVenta = 0;
            /* VERIFICAR STOCK Y CALCULAR IMPORTES */
            foreach ($ventaActual as $id => $detalle) {
                $producto = DB::table('productos')
                    ->where('id_producto', $id)
                    ->lockForUpdate()
                    ->first();
                if (!$producto) {
                    throw new \Exception('Uno de los productos ya no existe.');
                }
                $cantidad = (int) $detalle['cantidad'];
                $stockDisponible = $producto->stock - $producto->stock_reservado;
                if ($cantidad < 1 || $cantidad > $stockDisponible) {
                    throw new \Exception(
                        'No hay suficiente stock de ' . $producto->nombre . '.'
                    );
                }
                $precioUnitario = (float) $producto->precio;
                $descuento = (int) $producto->descuento_porcentaje;
                /* APLICAR DESCUENTO */
                $precioFinal = $precioUnitario * (1 - $descuento / 100);
                /* CALCULAR SUBTOTAL */
                $subtotal = round($precioFinal * $cantidad, 2);
                /* CALCULAR IVA */
                $ivaPorcentaje = (int) ($producto->iva_porcentaje ?? 0);
                $iva = round(
                    $subtotal * ($ivaPorcentaje / 100),
                    2
                );
                /* TOTAL DE LA LÍNEA */
                $totalProducto = $subtotal + $iva;
                $subtotalVenta += $subtotal;
                $ivaVenta += $iva;
                $detalles[] = [
                    'id_producto' => $producto->id_producto,
                    'cantidad' => $cantidad,
                    'precio_unitario' => $precioUnitario,
                    'descuento_porcentaje' => $descuento,
                    'subtotal' => $subtotal,
                    'iva_porcentaje' => $ivaPorcentaje,
                    'iva' => $iva,
                    'stock_nuevo' => $producto->stock - $cantidad,
                    'id_estado' => $producto->id_estado
                ];
            }
            /* CALCULAR TOTAL FINAL */
            $subtotalVenta = round($subtotalVenta, 2);
            $ivaVenta = round($ivaVenta, 2);
            $totalVenta = round($subtotalVenta + $ivaVenta, 2);
            /* CALCULAR CAMBIO */
            $cambio = null;
            if ($formaPago === 'efectivo') {
                if ($efectivoRecibido < $totalVenta) {
                    throw new \Exception(
                        'El efectivo recibido es menor al total de la venta.'
                    );
                }
                $cambio = round($efectivoRecibido - $totalVenta, 2);
            }
            /* GUARDAR ENCABEZADO DE LA VENTA */
            $ahora = now();
            $idVenta = DB::table('ventas')->insertGetId([
                'id_empleado' => session('empleado_id'),
                'subtotal' => $subtotalVenta,
                'iva' => $ivaVenta,
                'total' => $totalVenta,
                'forma_pago' => $formaPago,
                'referencia_pago' => $formaPago === 'transferencia'
                    ? $referenciaPago
                    : null,
                'efectivo_recibido' => $efectivoRecibido,
                'cambio' => $cambio,
                'fecha_venta' => $ahora,
                'created_at' => $ahora,
                'updated_at' => $ahora
            ]);
            /* GUARDAR DETALLES Y DESCONTAR INVENTARIO */
            foreach ($detalles as $detalle) {
                DB::table('detalle_venta')->insert([
                    'id_venta' => $idVenta,
                    'id_producto' => $detalle['id_producto'],
                    'cantidad' => $detalle['cantidad'],
                    'precio_unitario' => $detalle['precio_unitario'],
                    'descuento_porcentaje' => $detalle['descuento_porcentaje'],
                    'subtotal' => $detalle['subtotal'],
                    'iva_porcentaje' => $detalle['iva_porcentaje'],
                    'iva' => $detalle['iva'],
                    'created_at' => $ahora,
                    'updated_at' => $ahora
                ]);
                $actualizacion = [
                    'stock' => $detalle['stock_nuevo']
                ];
                /* NO MODIFICAR PRODUCTOS DESCONTINUADOS */
                if ($detalle['id_estado'] != 3) {
                    $actualizacion['id_estado'] =
                        $detalle['stock_nuevo'] > 0 ? 1 : 2;
                }
                DB::table('productos')
                    ->where('id_producto', $detalle['id_producto'])
                    ->update($actualizacion);
            }
            return $idVenta;
        });
        /* VACIAR VENTA ACTUAL SOLO SI SE REGISTRÓ CORRECTAMENTE */
        session()->forget('venta_actual');
        return redirect('/venta')->with(
            'success',
            'Venta #' . $idVenta . ' registrada correctamente.'
        );
    } catch (\Throwable $e) {
        return redirect('/venta')->with(
            'error',
            $e->getMessage()
        );
    }
});
/* ========================================
   VENTAS - MOSTRAR CARRITO ACTUAL
======================================== */

Route::get('/venta', function () {

    /* VERIFICAR QUE SEA VENDEDOR */

    if (
        session('tipo_usuario') !== 'empleado' ||
        session('empleado_puesto') !== 'Vendedor'
    ) {
        abort(403);
    }

    /* OBTENER PRODUCTOS DE LA VENTA */

    $ventaActual = session('venta_actual', []);

    $productosVenta = [];
    $totalVenta = 0;

    foreach ($ventaActual as $id => $detalle) {

        $producto = DB::table('productos')
            ->where('id_producto', $id)
            ->first();

        if (!$producto) {
            continue;
        }

        // PRECIO CON DESCUENTO
        $precio = round(
            $producto->precio *
                (1 - $producto->descuento_porcentaje / 100),
            2
        );

        // SUBTOTAL ANTES DE IVA
        $subtotal = round(
            $precio * $detalle['cantidad'],
            2
        );

        // CALCULAR IVA
        $ivaPorcentaje = $producto->iva_porcentaje ?? 0;

        $iva = round(
            $subtotal * ($ivaPorcentaje / 100),
            2
        );

        // TOTAL DEL PRODUCTO CON IVA
        $totalProducto = $subtotal + $iva;

        $productosVenta[] = [
            'id_producto' => $producto->id_producto,
            'nombre' => $producto->nombre,
            'imagen' => $producto->imagen,
            'precio' => $producto->precio,
            'descuento_porcentaje' => $producto->descuento_porcentaje,
            'iva_porcentaje' => $ivaPorcentaje,
            'cantidad' => $detalle['cantidad'],
            'subtotal' => $subtotal,
            'iva' => $iva,
            'total' => $totalProducto,
            'stock_disponible' => $producto->stock - $producto->stock_reservado
        ];

        $totalVenta += $totalProducto;
    }

    return view('venta', compact(
        'productosVenta',
        'totalVenta'
    ));
});

/* ========================================
VENTAS - HISTORIAL
======================================== */

Route::get('/ventas', function () {

    /* VERIFICAR QUE SEA VENDEDOR */

    if (
        session('tipo_usuario') !== 'empleado' ||
        session('empleado_puesto') !== 'Vendedor'
    ) {
        abort(403);
    }

    /* OBTENER HISTORIAL DE VENTAS */

    $ventas = DB::table('ventas')
        ->join('empleados', 'ventas.id_empleado', '=', 'empleados.id_empleado')
        ->select(
            'ventas.*',
            'empleados.nombre as nombre_empleado'
        )
        ->orderBy('ventas.fecha_venta', 'desc')
        ->get();

    return view('ventas', compact('ventas'));
});


/* ========================================
   VENTAS - DETALLE
======================================== */

Route::get('/ventas/{id}', function ($id) {

    /* VERIFICAR QUE SEA VENDEDOR */

    if (
        session('tipo_usuario') !== 'empleado' ||
        session('empleado_puesto') !== 'Vendedor'
    ) {
        abort(403);
    }

    /* OBTENER INFORMACIÓN DE LA VENTA */

    $venta = DB::table('ventas')
        ->join('empleados', 'ventas.id_empleado', '=', 'empleados.id_empleado')
        ->select(
            'ventas.*',
            'empleados.nombre as nombre_empleado'
        )
        ->where('ventas.id', $id)
        ->first();

    if (!$venta) {
        abort(404);
    }
    /* OBTENER PRODUCTOS DE LA VENTA */

    $detalles = DB::table('detalle_venta')
        ->join('productos', 'detalle_venta.id_producto', '=', 'productos.id_producto')
        ->select(
            'detalle_venta.*',
            'productos.nombre as nombre_producto',
            'productos.imagen'
        )
        ->where('detalle_venta.id_venta', $id)
        ->get();

    return view('detalle-venta', compact('venta', 'detalles'));
});


/* MOSTRAR CARRITO */

Route::get('/carrito', function () {

    /* VERIFICAR QUE SEA CLIENTE */

    if (session('tipo_usuario') !== 'cliente') {
        return redirect('/login');
    }

    /* OBTENER CARRITO */

    $carrito = DB::table('carrito')
        ->where('id_cliente', session('cliente_id'))
        ->first();

    /* VALORES INICIALES */

    $subtotal = 0;
    $ivaTotal = 0;
    $total = 0;
    $cantidadCarrito = 0;

    /* SI NO TIENE CARRITO */

    if (!$carrito) {

        $detalles = collect();

        return view(
            'carrito',
            compact(
                'detalles',
                'subtotal',
                'ivaTotal',
                'total',
                'cantidadCarrito'
            )
        );
    }

    /* OBTENER PRODUCTOS DEL CARRITO */

    $detalles = DB::table('detalle_carrito')
        ->join(
            'productos',
            'detalle_carrito.id_producto',
            '=',
            'productos.id_producto'
        )
        ->where(
            'detalle_carrito.id_carrito',
            $carrito->id_carrito
        )
        ->select(
            'detalle_carrito.id_detalle',
            'detalle_carrito.id_producto',
            'detalle_carrito.cantidad',
            'detalle_carrito.precio_total',
            'productos.nombre',
            'productos.precio',
            'productos.descuento_porcentaje',
            'productos.iva_porcentaje',
            'productos.stock',
            'productos.imagen'
        )
        ->get();

    /* CALCULAR SUBTOTAL E IVA */

    foreach ($detalles as $detalle) {

        $descuento = $detalle->descuento_porcentaje ?? 0;

        $precioFinal = round(
            $detalle->precio * (1 - $descuento / 100),
            2
        );

        $subtotalProducto = round(
            $precioFinal * $detalle->cantidad,
            2
        );

        $ivaProducto = round(
            $subtotalProducto * (($detalle->iva_porcentaje ?? 0) / 100),
            2
        );

        $subtotal += $subtotalProducto;
        $ivaTotal += $ivaProducto;
    }

    /* CALCULAR TOTAL */

    $total = round($subtotal + $ivaTotal, 2);

    /* CONTAR PRODUCTOS DEL CARRITO */

    $cantidadCarrito = DB::table('detalle_carrito')
        ->where('id_carrito', $carrito->id_carrito)
        ->sum('cantidad');

    /* MOSTRAR CARRITO */

    return view(
        'carrito',
        compact(
            'detalles',
            'subtotal',
            'ivaTotal',
            'total',
            'cantidadCarrito'
        )
    );
});

/* ========================================
CARRITO - AUMENTAR CANTIDAD
======================================== */

Route::post('/carrito/aumentar/{id}', function ($id) {

    /* VERIFICAR QUE SEA CLIENTE */

    if (session('tipo_usuario') !== 'cliente') {
        return redirect('/login');
    }

    /* OBTENER DETALLE */

    $detalle = DB::table('detalle_carrito')
        ->join(
            'carrito',
            'detalle_carrito.id_carrito',
            '=',
            'carrito.id_carrito'
        )
        ->join(
            'productos',
            'detalle_carrito.id_producto',
            '=',
            'productos.id_producto'
        )
        ->where(
            'detalle_carrito.id_detalle',
            $id
        )
        ->where(
            'carrito.id_cliente',
            session('cliente_id')
        )
        ->select(
            'detalle_carrito.*',
            'productos.precio',
            'productos.descuento_porcentaje',
            'productos.stock',
            'productos.stock_reservado'
        )
        ->first();

    /* VERIFICAR DETALLE */

    if (!$detalle) {
        return back();
    }

    /* VERIFICAR STOCK DISPONIBLE */

    $stockDisponible =
        $detalle->stock -
        $detalle->stock_reservado;

    if ($detalle->cantidad >= $stockDisponible) {
        return back()
            ->withErrors([
                'carrito' => 'No puedes agregar más unidades de las disponibles.'
            ]);
    }

    /* AUMENTAR CANTIDAD */

    $nuevaCantidad = $detalle->cantidad + 1;

    /* CALCULAR PRECIO CON DESCUENTO */

    $descuento = $detalle->descuento_porcentaje ?? 0;

    $precioFinal = round(
        $detalle->precio * (1 - $descuento / 100),
        2
    );

    /* ACTUALIZAR CANTIDAD Y SUBTOTAL */

    DB::table('detalle_carrito')
        ->where('id_detalle', $id)
        ->update([
            'cantidad' => $nuevaCantidad,
            'precio_total' => round(
                $precioFinal * $nuevaCantidad,
                2
            )
        ]);

    return back();
});




/* ========================================
CARRITO - DISMINUIR CANTIDAD
======================================== */

Route::post('/carrito/disminuir/{id}', function ($id) {

    /* VERIFICAR QUE SEA CLIENTE */

    if (session('tipo_usuario') !== 'cliente') {
        return redirect('/login');
    }

    /* OBTENER DETALLE */

    $detalle = DB::table('detalle_carrito')
        ->join(
            'carrito',
            'detalle_carrito.id_carrito',
            '=',
            'carrito.id_carrito'
        )
        ->join(
            'productos',
            'detalle_carrito.id_producto',
            '=',
            'productos.id_producto'
        )
        ->where(
            'detalle_carrito.id_detalle',
            $id
        )
        ->where(
            'carrito.id_cliente',
            session('cliente_id')
        )
        ->select(
            'detalle_carrito.*',
            'productos.precio',
            'productos.descuento_porcentaje'
        )
        ->first();

    /* VERIFICAR DETALLE */

    if (!$detalle) {
        return back();
    }

    /* DISMINUIR CANTIDAD */

    if ($detalle->cantidad > 1) {

        $nuevaCantidad = $detalle->cantidad - 1;

        /* CALCULAR PRECIO CON DESCUENTO */

        $descuento = $detalle->descuento_porcentaje ?? 0;

        $precioFinal = round(
            $detalle->precio * (1 - $descuento / 100),
            2
        );

        /* ACTUALIZAR CANTIDAD Y SUBTOTAL */

        DB::table('detalle_carrito')
            ->where('id_detalle', $id)
            ->update([
                'cantidad' => $nuevaCantidad,
                'precio_total' => round(
                    $precioFinal * $nuevaCantidad,
                    2
                )
            ]);
    } else {

        /* SI LLEGA A CERO, ELIMINAR */

        DB::table('detalle_carrito')
            ->where('id_detalle', $id)
            ->delete();
    }

    return back();
});



/* ========================================
CARRITO - ELIMINAR PRODUCTO
======================================== */

Route::post('/carrito/eliminar/{id}', function ($id) {

    /* VERIFICAR QUE SEA CLIENTE */

    if (session('tipo_usuario') !== 'cliente') {
        return redirect('/login');
    }

    /* VERIFICAR QUE EL DETALLE SEA DEL CLIENTE */

    $detalle = DB::table('detalle_carrito')
        ->join(
            'carrito',
            'detalle_carrito.id_carrito',
            '=',
            'carrito.id_carrito'
        )
        ->where(
            'detalle_carrito.id_detalle',
            $id
        )
        ->where(
            'carrito.id_cliente',
            session('cliente_id')
        )
        ->first();

    if (!$detalle) {
        return back();
    }

    /* ELIMINAR */

    DB::table('detalle_carrito')
        ->where('id_detalle', $id)
        ->delete();

    return back();
});
/* ========================================
CONFIRMAR PEDIDO
======================================== */

Route::get('/pedido/confirmar', function () {

    /* VERIFICAR QUE SEA CLIENTE */

    if (session('tipo_usuario') !== 'cliente') {
        return redirect('/login');
    }

    /* OBTENER CARRITO */

    $carrito = DB::table('carrito')
        ->where(
            'id_cliente',
            session('cliente_id')
        )
        ->first();

    if (!$carrito) {
        return redirect('/carrito')
            ->withErrors([
                'carrito' => 'Tu carrito está vacío.'
            ]);
    }

    /* VALORES INICIALES */

    $subtotal = 0;
    $ivaTotal = 0;
    $total = 0;

    /* OBTENER PRODUCTOS DEL CARRITO */

    $detalles = DB::table('detalle_carrito')
        ->join(
            'productos',
            'detalle_carrito.id_producto',
            '=',
            'productos.id_producto'
        )
        ->where(
            'detalle_carrito.id_carrito',
            $carrito->id_carrito
        )
        ->select(
            'detalle_carrito.id_detalle',
            'detalle_carrito.id_producto',
            'detalle_carrito.cantidad',
            'productos.nombre',
            'productos.imagen',
            'productos.precio',
            'productos.descuento_porcentaje',
            'productos.iva_porcentaje',
            'productos.stock',
            'productos.stock_reservado'
        )
        ->get();

    /* VERIFICAR QUE EL CARRITO TENGA PRODUCTOS */

    if ($detalles->isEmpty()) {
        return redirect('/carrito')
            ->withErrors([
                'carrito' => 'Tu carrito está vacío.'
            ]);
    }

    /* VERIFICAR STOCK DISPONIBLE */

    foreach ($detalles as $detalle) {

        $stockDisponible =
            $detalle->stock -
            $detalle->stock_reservado;

        if ($detalle->cantidad > $stockDisponible) {
            return redirect('/carrito')
                ->withErrors([
                    'carrito' =>
                    "No hay suficientes unidades disponibles de {$detalle->nombre}."
                ]);
        }
    }

    /* CALCULAR SUBTOTAL E IVA */

    foreach ($detalles as $detalle) {

        $descuento = $detalle->descuento_porcentaje ?? 0;

        $precioFinal = round(
            $detalle->precio * (1 - $descuento / 100),
            2
        );

        $subtotalProducto = round(
            $precioFinal * $detalle->cantidad,
            2
        );

        $ivaProducto = round(
            $subtotalProducto * (($detalle->iva_porcentaje ?? 0) / 100),
            2
        );

        $subtotal += $subtotalProducto;
        $ivaTotal += $ivaProducto;
    }

    /* CALCULAR TOTAL */

    $total = round($subtotal + $ivaTotal, 2);

    /* MOSTRAR CONFIRMACIÓN */

    return view(
        'confirmar-pedido',
        compact(
            'detalles',
            'subtotal',
            'ivaTotal',
            'total'
        )
    );
});

/* ========================================
CARRITO - REALIZAR PEDIDO
======================================== */

Route::post('/carrito/realizar-pedido', function () {

    /* VERIFICAR QUE SEA CLIENTE */

    if (session('tipo_usuario') !== 'cliente') {
        return redirect('/login');
    }
    /* VALIDAR FORMA DE PAGO */

    $datos = request()->validate([
        'forma_pago' => 'required|in:Efectivo,Transferencia'
    ]);

    try {

        return DB::transaction(function () use ($datos) {

            /* OBTENER Y BLOQUEAR CARRITO */

            $carrito = DB::table('carrito')
                ->where('id_cliente', session('cliente_id'))
                ->lockForUpdate()
                ->first();

            if (!$carrito) {
                return redirect('/carrito')
                    ->withErrors([
                        'carrito' => 'Tu carrito está vacío.'
                    ]);
            }

            /* OBTENER PRODUCTOS DEL CARRITO */

            $detalles = DB::table('detalle_carrito')
                ->join(
                    'productos',
                    'detalle_carrito.id_producto',
                    '=',
                    'productos.id_producto'
                )
                ->where(
                    'detalle_carrito.id_carrito',
                    $carrito->id_carrito
                )
                ->select(
                    'detalle_carrito.id_detalle',
                    'detalle_carrito.id_producto',
                    'detalle_carrito.cantidad',
                    'productos.nombre',
                    'productos.precio',
                    'productos.descuento_porcentaje',
                    'productos.iva_porcentaje'
                )
                ->lockForUpdate()
                ->get();

            /* VERIFICAR QUE HAYA PRODUCTOS */

            if ($detalles->isEmpty()) {
                return redirect('/carrito')
                    ->withErrors([
                        'carrito' => 'Tu carrito está vacío.'
                    ]);
            }

            /* VERIFICAR STOCK ACTUAL */

            foreach ($detalles as $detalle) {

                $producto = DB::table('productos')
                    ->where(
                        'id_producto',
                        $detalle->id_producto
                    )
                    ->lockForUpdate()
                    ->first();

                if (!$producto) {
                    return redirect('/carrito')
                        ->withErrors([
                            'carrito' =>
                            "El producto {$detalle->nombre} ya no está disponible."
                        ]);
                }

                $disponible =
                    $producto->stock -
                    $producto->stock_reservado;

                if (
                    $detalle->cantidad <= 0 ||
                    $detalle->cantidad > $disponible
                ) {

                    return redirect('/carrito')
                        ->withErrors([
                            'carrito' =>
                            "No hay suficientes unidades disponibles de {$detalle->nombre}. Revisa tu carrito."
                        ]);
                }
            }

            /* CALCULAR SUBTOTAL E IVA */

            $subtotalPedido = 0;
            $ivaPedido = 0;

            foreach ($detalles as $detalle) {

                $descuento = $detalle->descuento_porcentaje ?? 0;

                $precioFinal = round(
                    $detalle->precio * (1 - $descuento / 100),
                    2
                );

                $subtotalProducto = round(
                    $precioFinal * $detalle->cantidad,
                    2
                );

                $ivaPorcentaje = $detalle->iva_porcentaje ?? 0;

                $ivaProducto = round(
                    $subtotalProducto * ($ivaPorcentaje / 100),
                    2
                );

                $subtotalPedido += $subtotalProducto;
                $ivaPedido += $ivaProducto;
            }

            $subtotalPedido = round($subtotalPedido, 2);
            $ivaPedido = round($ivaPedido, 2);
            $totalPedido = round($subtotalPedido + $ivaPedido, 2);

            /* CREAR PEDIDO */

            $ahora = now();

            $idPedido = DB::table('pedidos')->insertGetId([
                'id_cliente' => session('cliente_id'),
                'id_estado' => 1,
                'subtotal' => $subtotalPedido,
                'iva' => $ivaPedido,
                'total' => $totalPedido,
                'forma_pago' => $datos['forma_pago'],
                'fecha_pedido' => $ahora,
                'fecha_limite_pago' => $ahora->copy()->addHours(24),
                'created_at' => $ahora,
                'updated_at' => $ahora,
            ]);

            /* GUARDAR DETALLES Y RESERVAR STOCK */

            foreach ($detalles as $detalle) {

                $descuento = $detalle->descuento_porcentaje ?? 0;

                $precioFinal = round(
                    $detalle->precio * (1 - $descuento / 100),
                    2
                );

                $subtotalProducto = round(
                    $precioFinal * $detalle->cantidad,
                    2
                );

                $ivaPorcentaje = $detalle->iva_porcentaje ?? 0;

                $ivaProducto = round(
                    $subtotalProducto * ($ivaPorcentaje / 100),
                    2
                );

                /* GUARDAR PRODUCTO DEL PEDIDO */

                DB::table('detalle_pedido')->insert([
                    'id_pedido' => $idPedido,
                    'id_producto' => $detalle->id_producto,
                    'cantidad' => $detalle->cantidad,
                    'precio_unitario' => $precioFinal,
                    'descuento_porcentaje' => $descuento,
                    'subtotal' => $subtotalProducto,
                    'iva_porcentaje' => $ivaPorcentaje,
                    'iva' => $ivaProducto,
                    'created_at' => $ahora,
                    'updated_at' => $ahora,
                ]);

                /* RESERVAR STOCK */

                DB::table('productos')
                    ->where(
                        'id_producto',
                        $detalle->id_producto
                    )
                    ->increment(
                        'stock_reservado',
                        $detalle->cantidad
                    );
            }

            /* VACIAR CARRITO */

            DB::table('detalle_carrito')
                ->where(
                    'id_carrito',
                    $carrito->id_carrito
                )
                ->delete();

            /* CONFIRMAR PEDIDO */

            return redirect("/pedido/$idPedido");
        });
    } catch (\Throwable $e) {

        report($e);

        return redirect('/carrito')
            ->withErrors([
                'carrito' =>
                'No se pudo completar el pedido. No se confirmaron los cambios. Intenta nuevamente.'
            ]);
    }
});

/* ========================================
MOSTRAR PEDIDO
======================================== */

Route::get('/pedido/{id}', function ($id) {

    /* VERIFICAR QUE SEA CLIENTE */
    if (session('tipo_usuario') !== 'cliente') {
        return redirect('/login');
    }

    /* OBTENER PEDIDO */
    $pedido = DB::table('pedidos')
        ->join(
            'catalogo_estado_pedido',
            'pedidos.id_estado',
            '=',
            'catalogo_estado_pedido.id_estado'
        )
        ->where(
            'pedidos.id',
            $id
        )
        ->where(
            'pedidos.id_cliente',
            session('cliente_id')
        )
        ->select(
            'pedidos.*',
            'catalogo_estado_pedido.nombre_estado as estado'
        )
        ->first();

    /* VERIFICAR PEDIDO */
    if (!$pedido) {
        abort(404);
    }

    /* OBTENER PRODUCTOS DEL PEDIDO */
    $detalles = DB::table('detalle_pedido')
        ->join(
            'productos',
            'detalle_pedido.id_producto',
            '=',
            'productos.id_producto'
        )
        ->where(
            'detalle_pedido.id_pedido',
            $pedido->id
        )
        ->select(
            'detalle_pedido.*',
            'productos.nombre',
            'productos.imagen'
        )
        ->get();

    /* MOSTRAR PEDIDO */
    return view(
        'pedido',
        compact(
            'pedido',
            'detalles'
        )
    );
});

/* PDF - INSTRUCCIONES DE TRANSFERENCIA */

Route::get('/pedido/{id}/transferencia', function ($id) {

    /* VERIFICAR QUE SEA CLIENTE */
    if (session('tipo_usuario') !== 'cliente') {
        return redirect('/login');
    }

    /* OBTENER PEDIDO DEL CLIENTE */
    $pedido = DB::table('pedidos')
        ->where('id', $id)
        ->where('id_cliente', session('cliente_id'))
        ->where('forma_pago', 'Transferencia')
        ->where('id_estado', 1)
        ->first();

    /* VERIFICAR PEDIDO */
    if (!$pedido) {
        abort(404);
    }

    $pdf = Pdf::loadView(
        'transferencia',
        compact('pedido')
    );

    return $pdf->download(
        'instrucciones-transferencia-pedido-' . $pedido->id . '.pdf'
    );
});

/* ========================================
MIS PEDIDOS - CLIENTE
======================================== */

Route::get('/mis-pedidos', function () {

    /* VERIFICAR QUE SEA CLIENTE */

    if (session('tipo_usuario') !== 'cliente') {
        return redirect('/login');
    }

    /* OBTENER PEDIDOS DEL CLIENTE */

    $pedidos = DB::table('pedidos')
        ->join(
            'catalogo_estado_pedido',
            'pedidos.id_estado',
            '=',
            'catalogo_estado_pedido.id_estado'
        )
        ->where(
            'pedidos.id_cliente',
            session('cliente_id')
        )
        ->select(
            'pedidos.*',
            'catalogo_estado_pedido.nombre_estado as estado'
        )
        ->orderBy(
            'pedidos.fecha_pedido',
            'desc'
        )
        ->paginate(5);

    return view(
        'mis-pedidos',
        compact('pedidos')
    );
});
/* INVENTARIO */
Route::get('/inventario', function () {
    if (session('tipo_usuario') !== 'empleado') {
        return redirect('/login');
    }
    $productos = DB::table('productos')
        ->leftJoin('catalogo_estado_producto', 'productos.id_estado', '=', 'catalogo_estado_producto.id_estado')
        ->leftJoin('categorias', 'productos.id_categoria', '=', 'categorias.id_categoria')
        ->select(
            'productos.*',
            'catalogo_estado_producto.nombre_estado as estado',
            'categorias.nombre_categoria as categoria'
        )
        ->paginate(12);
    return view('inventario', compact('productos'));
});
/* FORM AGREGAR PRODUCTO */
Route::get('/inventario/agregar', function () {
    if (session('tipo_usuario') !== 'empleado') {
        return redirect('/login');
    }
    /* OBTENER CATEGORÍAS */
    $categorias = DB::table('categorias')
        ->orderBy('nombre_categoria')
        ->get();
    /* OBTENER ATRIBUTOS DE CADA CATEGORÍA */
    $atributosPorCategoria = DB::table('categoria_atributos')
        ->join(
            'atributos',
            'categoria_atributos.id_atributo',
            '=',
            'atributos.id_atributo'
        )
        ->select(
            'categoria_atributos.id_categoria',
            'atributos.id_atributo',
            'atributos.nombre_atributo'
        )
        ->orderBy('atributos.nombre_atributo')
        ->get()
        ->groupBy('id_categoria');


    return view(
        'agregar_producto',
        compact(
            'categorias',
            'atributosPorCategoria'
        )
    );
});

/* GUARDAR PRODUCTO */

Route::post('/inventario/agregar', function (Request $request) {

    if (session('tipo_usuario') !== 'empleado') {
        return redirect('/login');
    }

    $request->validate([
        'nombre' => 'required|string|max:255',
        'marca' => 'nullable|string|max:100',
        'modelo' => 'nullable|string|max:100',
        'descripcion' => 'required|string|max:255',
        'precio' => 'required|numeric|min:1',
        'descuento_porcentaje' => 'required|integer|in:0,5,10,15,20,25,30,35,40',
        'iva_porcentaje' => 'required|integer|in:0,16',
        'stock' => 'required|integer|min:0',
        'id_categoria' => 'required',
        'id_estado' => 'required',
        'imagenes' => 'nullable|array',
        'imagenes.*' => 'image|mimes:jpg,jpeg,png|max:2048'
    ]);


    /* ========================================
    DETERMINAR ESTADO
    ========================================= */

    $stock = $request->stock;
    $estado_manual = $request->id_estado;

    if ($estado_manual == 3) {

        $estado = 3;
    } else {

        $estado = ($stock > 0) ? 1 : 2;
    }


    /* ========================================
GUARDAR IMÁGENES
========================================= */

    $imagenesGuardadas = [];

    if ($request->hasFile('imagenes')) {

        foreach ($request->file('imagenes') as $archivo) {

            $ruta = $archivo->store('productos', 'public');

            $imagenesGuardadas[] = $ruta;
        }
    }

    /* PRIMERA IMAGEN COMO PRINCIPAL */

    $imagen = $imagenesGuardadas[0] ?? null;

    /* ========================================
    GUARDAR PRODUCTO
    ========================================= */

    $idProducto = DB::table('productos')->insertGetId([
        'nombre' => $request->nombre,
        'marca' => $request->marca,
        'modelo' => $request->modelo,
        'descripcion' => $request->descripcion,
        'precio' => $request->precio,
        'descuento_porcentaje' => $request->descuento_porcentaje,
        'iva_porcentaje' => $request->iva_porcentaje,
        'stock' => $stock,
        'id_categoria' => $request->id_categoria,
        'id_estado' => $estado,
        'imagen' => $imagen
    ]);

    /* ========================================
    GUARDAR IMÁGENES ADICIONALES
    ========================================= */

    foreach (array_slice($imagenesGuardadas, 1) as $indice => $ruta) {

        DB::table('producto_imagenes')->insert([
            'id_producto' => $idProducto,
            'imagen' => $ruta,
            'orden' => $indice + 1
        ]);
    }

    /* ========================================
    GUARDAR ATRIBUTOS DEL PRODUCTO
    ========================================= */

    if ($request->has('atributos')) {

        foreach ($request->atributos as $idAtributo => $valor) {

            $valor = trim($valor);

            if ($valor !== '') {

                DB::table('producto_atributos')->insert([

                    'id_producto' => $idProducto,

                    'id_atributo' => $idAtributo,

                    'valor' => $valor

                ]);
            }
        }
    }


    /* ========================================
    REGRESAR
    ========================================= */

    return redirect('/inventario/agregar')
        ->with(
            'success',
            'Producto agregado correctamente.'
        );
});

/* FORM EDITAR */

Route::get('/inventario/editar/{id}', function ($id) {

    if (session('tipo_usuario') !== 'empleado') {
        return redirect('/login');
    }

    /* OBTENER PRODUCTO */

    $producto = DB::table('productos')
        ->where('id_producto', $id)
        ->first();

    if (!$producto) {
        abort(404);
    }

    /* OBTENER CATEGORÍAS */

    $categorias = DB::table('categorias')
        ->orderBy('nombre_categoria')
        ->get();

    /* OBTENER ESTADOS */

    $estados = DB::table('catalogo_estado_producto')
        ->get();

    /* OBTENER ATRIBUTOS DE CADA CATEGORÍA */

    $atributosPorCategoria = DB::table('categoria_atributos')
        ->join(
            'atributos',
            'categoria_atributos.id_atributo',
            '=',
            'atributos.id_atributo'
        )
        ->select(
            'categoria_atributos.id_categoria',
            'atributos.id_atributo',
            'atributos.nombre_atributo'
        )
        ->orderBy('atributos.nombre_atributo')
        ->get()
        ->groupBy('id_categoria');

    /* OBTENER ATRIBUTOS DEL PRODUCTO */

    $atributosProducto = DB::table('producto_atributos')
        ->where('id_producto', $id)
        ->select(
            'id_atributo',
            'valor'
        )
        ->get();
    /* OBTENER IMÁGENES ADICIONALES */

    $imagenesProducto = DB::table('producto_imagenes')
        ->where('id_producto', $id)
        ->orderBy('orden')
        ->get();

    /* MOSTRAR FORMULARIO */

    return view(
        'editar_producto',
        compact(
            'producto',
            'categorias',
            'estados',
            'atributosPorCategoria',
            'atributosProducto',
            'imagenesProducto'
        )
    );
});

/* GUARDAR CAMBIOS */

Route::post('/inventario/editar/{id}', function (Request $request, $id) {

    if (session('tipo_usuario') !== 'empleado') {
        return redirect('/login');
    }

    /* VALIDAR DATOS */

    $request->validate([
        'nombre' => 'required|string|max:255',
        'marca' => 'nullable|string|max:100',
        'modelo' => 'nullable|string|max:100',
        'descripcion' => 'required|string|max:255',
        'precio' => 'required|numeric|min:1',
        'descuento_porcentaje' => 'required|integer|in:0,5,10,15,20,25,30,35,40',
        'iva_porcentaje' => 'required|integer|in:0,16',
        'stock' => 'required|integer|min:0',
        'id_categoria' => 'required',
        'id_estado' => 'required',

        'imagenes' => 'nullable|array',
        'imagenes.*' => 'image|mimes:jpg,jpeg,png|max:2048',

        'eliminar_imagen_principal' => 'nullable|boolean',
        'eliminar_imagenes' => 'nullable|array',
        'eliminar_imagenes.*' => 'integer'
    ]);


    /* DETERMINAR ESTADO */

    $stock = $request->stock;

    $estado_manual = $request->id_estado;


    if ($estado_manual == 3) {

        $estado = 3;
    } else {

        $estado = ($stock > 0) ? 1 : 2;
    }


    /* DATOS DEL PRODUCTO */

    $datos = [
        'nombre' => $request->nombre,
        'marca' => $request->marca,
        'modelo' => $request->modelo,
        'descripcion' => $request->descripcion,
        'precio' => $request->precio,
        'descuento_porcentaje' => $request->descuento_porcentaje,
        'iva_porcentaje' => $request->iva_porcentaje,
        'stock' => $stock,
        'id_categoria' => $request->id_categoria,
        'id_estado' => $estado
    ];



    /* ========================================
       ACTUALIZAR IMÁGENES DEL PRODUCTO
    ========================================= */

    $productoViejo = DB::table('productos')
        ->where('id_producto', $id)
        ->first();

    $imagenPrincipal = $productoViejo->imagen ?? null;


    /* ELIMINAR IMAGEN PRINCIPAL */
    if ($request->boolean('eliminar_imagen_principal')) {
        if ($imagenPrincipal) {
            Storage::disk('public')->delete($imagenPrincipal);
        }
        $imagenPrincipal = null;
        $datos['imagen'] = null;
    }
    /* ELIMINAR IMÁGENES ADICIONALES SELECCIONADAS */
    if ($request->has('eliminar_imagenes')) {
        $imagenesEliminar = DB::table('producto_imagenes')
            ->where('id_producto', $id)
            ->whereIn('id', $request->eliminar_imagenes)
            ->get();
        foreach ($imagenesEliminar as $foto) {
            Storage::disk('public')->delete($foto->imagen);
        }
        DB::table('producto_imagenes')
            ->where('id_producto', $id)
            ->whereIn('id', $request->eliminar_imagenes)
            ->delete();
    }
    /* OBTENER IMÁGENES ADICIONALES RESTANTES */
    $imagenesRestantes = DB::table('producto_imagenes')
        ->where('id_producto', $id)
        ->orderBy('orden')
        ->get();
    /* ASIGNAR UNA IMAGEN PRINCIPAL SI NO EXISTE */
    if (!$imagenPrincipal && $imagenesRestantes->isNotEmpty()) {
        $primeraImagen = $imagenesRestantes->first();
        $imagenPrincipal = $primeraImagen->imagen;
        $datos['imagen'] = $imagenPrincipal;
        DB::table('producto_imagenes')
            ->where('id', $primeraImagen->id)
            ->delete();
    }
    /* GUARDAR NUEVAS IMÁGENES */
    if ($request->hasFile('imagenes')) {
        $orden = DB::table('producto_imagenes')
            ->where('id_producto', $id)
            ->max('orden') ?? 0;
        foreach ($request->file('imagenes') as $archivo) {
            $ruta = $archivo->store('productos', 'public');
            /* PRIMERA IMAGEN COMO PRINCIPAL */
            if (!$imagenPrincipal) {
                $imagenPrincipal = $ruta;
                $datos['imagen'] = $ruta;
            } else {
                $orden++;
                DB::table('producto_imagenes')->insert([
                    'id_producto' => $id,
                    'imagen' => $ruta,
                    'orden' => $orden
                ]);
            }
        }
    }
    /* ACTUALIZAR PRODUCTO */
    DB::table('productos')
        ->where('id_producto', $id)
        ->update($datos);
    /* ELIMINAR ATRIBUTOS ANTERIORES */
    DB::table('producto_atributos')
        ->where('id_producto', $id)
        ->delete();
    /* GUARDAR NUEVOS ATRIBUTOS */
    if ($request->has('atributos')) {
        foreach ($request->atributos as $idAtributo => $valor) {
            $valor = trim($valor);
            if ($valor !== '') {
                DB::table('producto_atributos')
                    ->insert([
                        'id_producto' => $id,
                        'id_atributo' => $idAtributo,
                        'valor' => $valor
                    ]);
            }
        }
    }
    /* REGRESAR */
    return redirect("/inventario/editar/$id")
        ->with(
            'success',
            'Producto actualizado correctamente.'
        );
});
/* LISTA ELIMINAR */
Route::get('/inventario/eliminar', function () {
    if (session('tipo_usuario') !== 'empleado') {
        return redirect('/login');
    }
    $productos = DB::table('productos')
        ->leftJoin(
            'catalogo_estado_producto',
            'productos.id_estado',
            '=',
            'catalogo_estado_producto.id_estado'
        )
        ->leftJoin(
            'categorias',
            'productos.id_categoria',
            '=',
            'categorias.id_categoria'
        )
        ->select(
            'productos.*',
            'catalogo_estado_producto.nombre_estado as estado',
            'categorias.nombre_categoria as categoria'
        )
        ->orderBy('productos.nombre')
        ->paginate(12);
    return view('eliminar_producto', compact('productos'));
});
/* CONFIRMAR ELIMINAR */
Route::post('/inventario/eliminar/{id}', function ($id) {
    if (session('tipo_usuario') !== 'empleado') {
        return redirect('/login');
    }
    $producto = DB::table('productos')
        ->where('id_producto', $id)
        ->first();
    if ($producto && $producto->imagen) {
        Storage::disk('public')->delete($producto->imagen);
    }
    DB::table('productos')
        ->where('id_producto', $id)
        ->delete();
    return redirect('/inventario/eliminar')
        ->with('success', 'Producto eliminado correctamente.');
});
/* ========================================
PEDIDOS - EMPLEADO
======================================== */
Route::get('/pedidos', function () {
    /* VERIFICAR QUE SEA EMPLEADO */
    if (session('tipo_usuario') !== 'empleado') {
        return redirect('/login');
    }
    /* CONSULTA DE PEDIDOS */
    $consulta = DB::table('pedidos')
        ->join(
            'clientes',
            'pedidos.id_cliente',
            '=',
            'clientes.id_cliente'
        )
        ->join(
            'catalogo_estado_pedido',
            'pedidos.id_estado',
            '=',
            'catalogo_estado_pedido.id_estado'
        )
        ->select(
            'pedidos.*',
            'clientes.nombre as cliente_nombre',
            'clientes.apellido as cliente_apellido',
            'catalogo_estado_pedido.nombre_estado as estado'
        );
    /* BUSCADOR */
    if (request()->filled('buscar')) {
        $buscar = trim(request('buscar'));
        $consulta->where(function ($q) use ($buscar) {
            $q->where('clientes.nombre', 'like', "%{$buscar}%")
                ->orWhere('clientes.apellido', 'like', "%{$buscar}%")
                ->orWhereRaw(
                    "CONCAT(clientes.nombre, ' ', clientes.apellido) LIKE ?",
                    ["%{$buscar}%"]
                );
            if (ctype_digit($buscar)) {
                $q->orWhere('pedidos.id', $buscar);
            }
        });
    }
    /* OBTENER PEDIDOS CON PAGINACIÓN */
    $pedidos = $consulta
        ->orderBy('pedidos.fecha_pedido', 'desc')
        ->paginate(12)
        ->withQueryString();
    return view(
        'pedidos-empleado',
        compact('pedidos')
    );
});
/* ========================================
DETALLE PEDIDO - EMPLEADO
======================================== */

Route::get('/pedidos-empleado/{id}', function ($id) {

    /* VERIFICAR QUE SEA EMPLEADO */

    if (session('tipo_usuario') !== 'empleado') {
        return redirect('/login');
    }

    /* OBTENER PEDIDO */

    $pedido = DB::table('pedidos')
        ->join(
            'clientes',
            'pedidos.id_cliente',
            '=',
            'clientes.id_cliente'
        )
        ->join(
            'catalogo_estado_pedido',
            'pedidos.id_estado',
            '=',
            'catalogo_estado_pedido.id_estado'
        )
        ->where(
            'pedidos.id',
            $id
        )
        ->select(
            'pedidos.*',
            'clientes.nombre as cliente_nombre',
            'clientes.apellido as cliente_apellido',
            'clientes.correo as cliente_correo',
            'clientes.telefono as cliente_telefono',
            'catalogo_estado_pedido.nombre_estado as estado'
        )
        ->first();

    /* VERIFICAR QUE EXISTA */

    if (!$pedido) {
        abort(404);
    }

    /* OBTENER PRODUCTOS DEL PEDIDO */

    $detalles = DB::table('detalle_pedido')
        ->join(
            'productos',
            'detalle_pedido.id_producto',
            '=',
            'productos.id_producto'
        )
        ->where(
            'detalle_pedido.id_pedido',
            $pedido->id
        )
        ->select(
            'detalle_pedido.*',
            'productos.nombre',
            'productos.imagen'
        )
        ->get();

    return view(
        'pedido-empleado',
        compact(
            'pedido',
            'detalles'
        )
    );
});

/* ========================================
CAMBIAR ESTADO - PEDIDO EMPLEADO
======================================== */

Route::post('/pedidos-empleado/{id}/estado', function ($id) {

    /* VERIFICAR QUE SEA EMPLEADO */

    if (session('tipo_usuario') !== 'empleado') {
        return redirect('/login');
    }

    /* OBTENER ACCIÓN */

    $accion = request('accion');

    DB::transaction(function () use ($id, $accion) {

        /* OBTENER PEDIDO */

        $pedido = DB::table('pedidos')
            ->where('id', $id)
            ->lockForUpdate()
            ->first();

        if (!$pedido) {
            abort(404);
        }


        /* CONFIRMAR PAGO */
        if ($accion === 'confirmar' && $pedido->id_estado === 1) {

            // OBTENER FORMA DE PAGO Y REFERENCIA
            $formaPago = request('forma_pago');
            $referenciaPago = trim((string) request('referencia_pago'));


            // VALIDAR DATOS DEL PAGO
            if (!in_array($formaPago, ['efectivo', 'transferencia', 'tarjeta'], true)) {
                return redirect()
                    ->back()
                    ->withInput()
                    ->with('error', 'Selecciona una forma de pago válida.');
            }

            // LA TRANSFERENCIA Y LA TARJETA REQUIEREN REFERENCIA
            if (
                in_array($formaPago, ['transferencia', 'tarjeta'], true)
                && $referenciaPago === ''
            ) {
                return redirect()
                    ->back()
                    ->withInput()
                    ->with('error', 'Debes ingresar la referencia o folio del pago.');
            }


            // GUARDAR PAGO Y ACTUALIZAR ESTADO
            DB::table('pedidos')
                ->where('id', $id)
                ->update([
                    'forma_pago' => $formaPago,
                    'referencia_pago' => $referenciaPago !== '' ? $referenciaPago : null,
                    'id_estado' => 2,
                    'updated_at' => now(),
                ]);
        }


        /* LISTO PARA RECOGER */ elseif (
            $accion === 'listo'
            && $pedido->id_estado === 2
        ) {

            DB::table('pedidos')
                ->where('id', $id)
                ->update([
                    'id_estado' => 3,
                    'updated_at' => now(),
                ]);
        }

        /* ENTREGAR PEDIDO */ elseif (
            $accion === 'entregar'
            && $pedido->id_estado === 3
        ) {

            /* OBTENER PRODUCTOS DEL PEDIDO */

            $detalles = DB::table('detalle_pedido')
                ->where('id_pedido', $id)
                ->get();

            /* DESCONTAR INVENTARIO */

            foreach ($detalles as $detalle) {

                $producto = DB::table('productos')
                    ->where('id_producto', $detalle->id_producto)
                    ->lockForUpdate()
                    ->first();

                if (!$producto) {
                    throw new \Exception(
                        'Uno de los productos del pedido ya no existe.'
                    );
                }

                if (
                    $producto->stock < $detalle->cantidad
                    ||
                    $producto->stock_reservado < $detalle->cantidad
                ) {
                    throw new \Exception(
                        'No hay suficiente inventario para entregar este pedido.'
                    );
                }

                DB::table('productos')
                    ->where('id_producto', $detalle->id_producto)
                    ->update([
                        'stock' =>
                        $producto->stock - $detalle->cantidad,

                        'stock_reservado' =>
                        $producto->stock_reservado - $detalle->cantidad,

                        'id_estado' => ($producto->stock - $detalle->cantidad) > 0
                            ? 1
                            : 2,
                    ]);
            }

            /* MARCAR PEDIDO COMO ENTREGADO */

            DB::table('pedidos')
                ->where('id', $id)
                ->update([
                    'id_estado' => 4,
                    'fecha_entrega' => now(),
                    'updated_at' => now(),
                ]);
        }

        /* CANCELAR PEDIDO */ elseif (
            $accion === 'cancelar'
            && $pedido->id_estado === 1
        ) {

            /* OBTENER PRODUCTOS DEL PEDIDO */

            $detalles = DB::table('detalle_pedido')
                ->where('id_pedido', $id)
                ->get();

            /* LIBERAR RESERVAS */

            foreach ($detalles as $detalle) {

                DB::table('productos')
                    ->where('id_producto', $detalle->id_producto)
                    ->decrement(
                        'stock_reservado',
                        $detalle->cantidad
                    );
            }

            /* MARCAR PEDIDO COMO CANCELADO */

            DB::table('pedidos')
                ->where('id', $id)
                ->update([
                    'id_estado' => 5,
                    'fecha_cancelacion' => now(),
                    'updated_at' => now(),
                ]);
        }
    });

    return redirect("/pedidos-empleado/$id");
});

/* =============================== */
/* CATEGORIAS */
/* =============================== */
/* AGREGAR CATEGORIA */

Route::get('/categorias/agregar', function () {

    if (session('tipo_usuario') !== 'empleado') {
        return redirect('/login');
    }

    return view('agregar_categoria');
});

Route::post('/categorias/agregar', function (Request $request) {

    if (session('tipo_usuario') !== 'empleado') {
        return redirect('/login');
    }

    $request->validate([

        'nombre_categoria' => 'required|max:100'

    ]);

    $nombre = ucfirst(strtolower(trim($request->nombre_categoria)));

    $existe = DB::table('categorias')
        ->where('nombre_categoria', $nombre)
        ->exists();

    if ($existe) {

        return response()->json(['error' => 'Esa categoría ya existe']);
    }

    DB::table('categorias')->insert([

        'nombre_categoria' => $nombre

    ]);

    return response()->json([

        'success' => 'Categoría agregada'

    ]);
});


/* ==========================================
   GOOGLE - INICIO DE SESIÓN Y REGISTRO
========================================== */

// REDIRIGIR A GOOGLE
Route::get('/auth/google/redirect', [
    GoogleAuthController::class,
    'redirect'
]);

// RECIBIR RESPUESTA DE GOOGLE
Route::get('/auth/google/callback', [
    GoogleAuthController::class,
    'callback'
]);

// MOSTRAR FORMULARIO PARA COMPLETAR REGISTRO
Route::get('/crear-cuenta/google/completar', function () {

    $datos = session('google_registro_pendiente');

    if (!$datos) {
        return redirect('/crear-cuenta');
    }

    return view('completar_google', compact('datos'));
});

// GUARDAR NUEVO CLIENTE REGISTRADO CON GOOGLE
Route::post('/crear-cuenta/google/completar', function (Request $request) {

    $datos = session('google_registro_pendiente');

    if (!$datos) {
        return redirect('/crear-cuenta');
    }

    $request->validate([
        'nombre' => 'required|string|max:100',
        'apellido' => 'required|string|max:100',
        'telefono' => 'nullable|string|max:20',
        'aceptar_terminos' => 'required|accepted',
    ]);

    $correo = strtolower(trim($datos['correo']));

    // COMPROBAR QUE EL CORREO NO ESTÉ REGISTRADO
    $existe = DB::table('clientes')
        ->whereRaw('LOWER(correo) = ?', [$correo])
        ->exists();

    if ($existe) {
        session()->forget('google_registro_pendiente');

        return redirect('/login')->with(
            'error',
            'Este correo ya tiene una cuenta registrada. Inicia sesión.'
        );
    }

    // REGISTRAR CLIENTE
    $idCliente = DB::table('clientes')->insertGetId([
        'nombre' => $request->nombre,
        'apellido' => $request->apellido,
        'correo' => $correo,
        'telefono' => $request->telefono,
        'contraseña' => Hash::make(
            \Illuminate\Support\Str::random(64)
        ),
    ]);

    // INICIAR SESIÓN DEL NUEVO CLIENTE
    $request->session()->regenerate();

    session([
        'tipo_usuario' => 'cliente',
        'cliente_id' => $idCliente,
        'cliente_nombre' => $request->nombre,
    ]);

    session()->forget('google_registro_pendiente');

    return redirect('/');
});


// CREAR CUENTA

Route::get('/crear-cuenta', function () {
    return view('crear_cuenta');
});

Route::post('/crear-cuenta', function (Request $request) {

    $request->validate([
        'nombre' => 'required|string|max:100',
        'apellido' => 'required|string|max:100',
        'correo' => 'required|email|max:150|unique:clientes,correo',
        'telefono' => 'nullable|string|max:20',
        'contraseña' => 'required|string|min:8|max:255',
        'aceptar_terminos' => 'required|accepted',
    ]);

    DB::table('clientes')->insert([
        'nombre' => $request->nombre,
        'apellido' => $request->apellido,
        'correo' => $request->correo,
        'telefono' => $request->telefono,
        'contraseña' => Hash::make($request->contraseña),
    ]);

    return redirect('/login')
        ->with('success', 'Cuenta creada correctamente. Ahora puedes iniciar sesión.');
});
// LOGIN
/* LOGIN */

Route::get('/login', function () {

    return view('login');
});

Route::post('/login', function (Request $request) {

    $request->validate([

        'correo' => 'required|email',

        'contraseña' => 'required',

    ]);

    // ==========================================
    // 1. BUSCAR PRIMERO EN CLIENTES
    // ==========================================

    $cliente = DB::table('clientes')
        ->where('correo', $request->correo)
        ->first();

    if ($cliente && Hash::check($request->contraseña, $cliente->contraseña)) {

        // Limpiar cualquier sesión anterior

        $request->session()->forget([
            'empleado_id',
            'empleado_nombre',
            'empleado_puesto',
        ]);

        // Crear sesión del cliente

        session([
            'tipo_usuario' => 'cliente',
            'cliente_id' => $cliente->id_cliente,
            'cliente_nombre' => $cliente->nombre,
        ]);

        return redirect('/');
    }

    // ==========================================
    // 2. SI NO ES CLIENTE, BUSCAR EN EMPLEADOS
    // ==========================================

    $empleado = DB::table('empleados')
        ->where('correo', $request->correo)
        ->first();

    if ($empleado && Hash::check($request->contraseña, $empleado->contraseña)) {

        // Limpiar cualquier sesión anterior

        $request->session()->forget([
            'cliente_id',
            'cliente_nombre',
        ]);

        // Crear sesión del empleado

        session([
            'tipo_usuario' => 'empleado',
            'empleado_id' => $empleado->id_empleado,
            'empleado_nombre' => $empleado->nombre,
            'empleado_puesto' => $empleado->puesto,
        ]);
        return redirect('/');
    }
    // ==========================================
    // 3. SI NO EXISTE EN NINGUNA TABLA
    // ==========================================
    return back()
        ->withErrors(['correo' => 'Correo o contraseña incorrectos.'])
        ->withInput();
});
// CERRAR SESIÓN
Route::post('/logout', function (Request $request) {
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/login');
});
/* PANEL PRINCIPAL */
Route::get('/panel', function () {
    if (session('tipo_usuario') !== 'empleado') {
        return redirect('/login');
    }
    return view('panel');
});
/* REPORTAR FALLA - FORMULARIO */
Route::get('/reportar-falla', function () {
    if (session('tipo_usuario') !== 'cliente') {
        return redirect('/login');
    }
    $productos = DB::table('productos')
        ->where('id_estado', '!=', 3)
        ->get();
    return view('reportar_falla', compact('productos'));
});
/* GUARDAR REPORTE DE FALLA */
Route::post('/reportar-falla', function (Request $request) {
    if (session('tipo_usuario') !== 'cliente') {
        return redirect('/login');
    }
    $request->validate([
        'descripcion' => 'required|string|max:1000',
        'id_producto' => 'nullable|integer',
        'modelo' => 'nullable|string|max:100',
        'fotografias' => 'nullable|array',
        'fotografias.*' => 'image|mimes:jpg,jpeg,png|max:2048',
    ]);
    // GUARDAR REPORTE
    $idReporte = DB::table('reportes')->insertGetId([
        'id_cliente' => session('cliente_id'),
        'id_producto' => $request->id_producto ?: null,
        'descripcion' => $request->descripcion,
        'id_estado' => 1,
    ]);
    // GUARDAR FOTOGRAFÍAS
    if ($request->hasFile('fotografias')) {
        foreach ($request->file('fotografias') as $fotografia) {
            $rutaImagen = $fotografia->store('reportes', 'public');
            DB::table('reporte_imagenes')->insert([
                'id_reporte' => $idReporte,
                'imagen' => $rutaImagen,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
    return redirect('/reportar-falla')
        ->with('success', 'Reporte enviado correctamente.');
});
/* REPORTES - EMPLEADO */
Route::get('/reportes', function () {
    if (session('tipo_usuario') !== 'empleado') {
        return redirect('/login');
    }
    /* CONSULTA DE REPORTES */
    $consulta = DB::table('reportes')
        ->leftJoin('clientes', 'reportes.id_cliente', '=', 'clientes.id_cliente')
        ->leftJoin('productos', 'reportes.id_producto', '=', 'productos.id_producto')
        ->leftJoin('catalogo_estado_reporte', 'reportes.id_estado', '=', 'catalogo_estado_reporte.id_estado')
        ->select(
            'reportes.*',
            'clientes.nombre as cliente_nombre',
            'clientes.apellido as cliente_apellido',
            'clientes.telefono as cliente_telefono',
            'productos.nombre as producto_nombre',
            'productos.imagen as producto_imagen',
            'catalogo_estado_reporte.nombre_estado as estado'
        );
    /* BUSCADOR */
    if (request()->filled('buscar')) {
        $buscar = trim(request('buscar'));
        $consulta->where(function ($q) use ($buscar) {
            $q->where('clientes.nombre', 'like', "%{$buscar}%")
                ->orWhere('clientes.apellido', 'like', "%{$buscar}%")
                ->orWhereRaw(
                    "CONCAT(clientes.nombre, ' ', clientes.apellido) LIKE ?",
                    ["%{$buscar}%"]
                )
                ->orWhere('clientes.telefono', 'like', "%{$buscar}%")
                ->orWhere('productos.nombre', 'like', "%{$buscar}%")
                ->orWhere('reportes.descripcion', 'like', "%{$buscar}%");
            if (ctype_digit($buscar)) {
                $q->orWhere('reportes.id_reporte', $buscar);
            }
        });
    }
    /* REPORTES CON PAGINACIÓN */
    $reportes = $consulta
        ->orderByRaw("FIELD(reportes.id_estado, 1, 2, 3)")
        ->orderBy('reportes.fecha', 'asc')
        ->paginate(12)
        ->withQueryString();
    /* OBTENER FOTOGRAFÍAS DE LOS REPORTES */
    $imagenesReportes = DB::table('reporte_imagenes')
        ->orderBy('id')
        ->get()
        ->groupBy('id_reporte');
    return view('reportes', compact('reportes', 'imagenesReportes'));
});
/* OBTENER FOTOGRAFÍAS DE UN REPORTE */
Route::get('/reportes/{id}/imagenes', function ($id) {
    if (session('tipo_usuario') !== 'empleado') {
        return response()->json([], 403);
    }
    $imagenes = DB::table('reporte_imagenes')
        ->where('id_reporte', $id)
        ->orderBy('id')
        ->get()
        ->map(function ($imagen) {
            return [
                'url' => asset('storage/' . $imagen->imagen)
            ];
        });
    return response()->json($imagenes);
});
Route::post('/reportes/estado', function (Illuminate\Http\Request $request) {
    if (session('tipo_usuario') !== 'empleado') {
        return response()->json([
            'success' => false,
            'message' => 'No autorizado.'
        ], 403);
    }
    $request->validate([
        'id_reporte' => 'required|integer',
        'id_estado' => 'required|integer|in:1,2,3',
    ]);
    DB::table('reportes')
        ->where('id_reporte', $request->id_reporte)
        ->update([
            'id_estado' => $request->id_estado,
        ]);
    return response()->json([
        'success' => true,
        'message' => 'Estado actualizado correctamente.'
    ]);
});
/* REPORTES - EMPLEADO */
/* CITAS - EMPLEADO */
Route::get('/citas', function () {
    /* VERIFICAR QUE SEA EMPLEADO */
    if (session('tipo_usuario') !== 'empleado') {
        return redirect('/login');
    }
    /* CONSULTA DE CITAS */
    $consulta = DB::table('citas')
        ->leftJoin(
            'clientes',
            'citas.id_cliente',
            '=',
            'clientes.id_cliente'
        )
        ->leftJoin(
            'empleados',
            'citas.id_empleado_asignado',
            '=',
            'empleados.id_empleado'
        )
        ->select(
            'citas.*',
            'clientes.nombre as cliente_nombre',
            'clientes.apellido as cliente_apellido',
            'clientes.telefono as cliente_telefono',
            'empleados.nombre as empleado_nombre'
        );
    /* BUSCADOR */
    if (request()->filled('buscar')) {
        $buscar = trim(request('buscar'));
        $consulta->where(function ($q) use ($buscar) {
            $q->where('clientes.nombre', 'like', "%{$buscar}%")
                ->orWhere('clientes.apellido', 'like', "%{$buscar}%")
                ->orWhereRaw(
                    "CONCAT(clientes.nombre, ' ', clientes.apellido) LIKE ?",
                    ["%{$buscar}%"]
                )
                ->orWhere('clientes.telefono', 'like', "%{$buscar}%")
                ->orWhere('empleados.nombre', 'like', "%{$buscar}%");
            if (ctype_digit($buscar)) {
                $q->orWhere('citas.id_cita', $buscar);
            }
        });
    }
    /* OBTENER CITAS CON PAGINACIÓN */
    $citas = $consulta
        ->orderBy('citas.fecha', 'asc')
        ->orderBy('citas.hora', 'asc')
        ->paginate(12)
        ->withQueryString();
    return view('citas', compact('citas'));
});
/* CREAR CITA DESDE REPORTE */

Route::post('/citas/crear', function (Request $request) {

    /* VERIFICAR QUE SEA EMPLEADO */

    if (session('tipo_usuario') !== 'empleado') {
        return response()->json([
            'success' => false,
            'message' => 'No autorizado.'
        ], 403);
    }

    /* VALIDAR DATOS */

    $request->validate([
        'id_reporte' => 'required|integer',
        'fecha' => 'required|date',
        'hora' => 'required',
    ]);

    /* OBTENER REPORTE */

    $reporte = DB::table('reportes')
        ->where('id_reporte', $request->id_reporte)
        ->first();

    if (!$reporte) {
        return response()->json([
            'success' => false,
            'message' => 'No se encontró el reporte.'
        ], 404);
    }

    /* CREAR CITA */

    DB::table('citas')->insert([
        'id_cliente' => $reporte->id_cliente,
        'id_reporte' => $reporte->id_reporte,
        'id_empleado_asignado' => session('empleado_id'),
        'fecha' => $request->fecha,
        'hora' => $request->hora,
        'id_estado' => 1,
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Cita creada correctamente.'
    ]);
});
/* CAMBIAR ESTADO DE CITA */

Route::post('/citas/estado', function (Request $request) {

    /* VERIFICAR QUE SEA EMPLEADO */

    if (session('tipo_usuario') !== 'empleado') {
        return response()->json([
            'success' => false,
            'message' => 'No autorizado.'
        ], 403);
    }

    /* VALIDAR DATOS */

    $request->validate([
        'id_cita' => 'required|integer',
        'id_estado' => 'required|integer|in:1,2,3,4',
    ]);

    /* VERIFICAR QUE EXISTA LA CITA */

    $cita = DB::table('citas')
        ->where('id_cita', $request->id_cita)
        ->first();

    if (!$cita) {
        return response()->json([
            'success' => false,
            'message' => 'No se encontró la cita.'
        ], 404);
    }

    /* ACTUALIZAR ESTADO */

    DB::table('citas')
        ->where('id_cita', $request->id_cita)
        ->update([
            'id_estado' => $request->id_estado,
        ]);

    return response()->json([
        'success' => true,
        'message' => 'Estado de la cita actualizado correctamente.'
    ]);
});

/* POLITICA DE PRIVACIDAD */
Route::get('/politica-privacidad', function () {
    return view('politica-privacidad');
});

/* TERMINOS Y CONDICIONES */
Route::get('/terminos-condiciones', function () {
    return view('terminos-condiciones');
});




/*tareas esto es aparte del proyecto recordar */

/*  Tarea 3 U3: Laboratorio de Intercambio de Datos actividad extra ajena a proyecto recuerda */
Route::get('/saludo/{nombre}', function ($nombre) {
    $nombreMayuscula = strtoupper($nombre);
    return view('prueba', ['nombre' => $nombreMayuscula]);
});

/*Tarea 4 U3: Laboratorio de Resiliencia */

use App\Http\Controllers\ErrorControladoController;

Route::get('/prueba-error', [ErrorControladoController::class, 'prueba']);

/*Tarea 4 U4: Laboratorio de Seguridad de API */

use App\Http\Controllers\ApiLoginController;

/* LABORATORIO SEGURIDAD API */

Route::post('/api/login', [ApiLoginController::class, 'login'])
    ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class]);

Route::get('/api/perfil', [ApiLoginController::class, 'perfil'])
    ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class]);
