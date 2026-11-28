
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Instrucciones de transferencia</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            color: #333;
            font-size: 12px;
            line-height: 1.6;
        }

        .encabezado {
            text-align: center;
            border-bottom: 3px solid #287447;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }

        .encabezado h1 {
            color: #287447;
            margin-bottom: 5px;
            font-size: 23px;
        }

        .subtitulo {
            color: #666;
            font-size: 12px;
        }

        .titulo {
            color: #287447;
            font-size: 16px;
            margin-top: 25px;
            margin-bottom: 10px;
        }

        .datos {
            width: 100%;
            border-collapse: collapse;
        }

        .datos td {
            padding: 9px;
            border: 1px solid #ddd;
        }

        .etiqueta {
            background-color: #f2f6f3;
            font-weight: bold;
            width: 38%;
        }

        .importe {
            background-color: #eaf4ed;
            color: #287447;
            font-size: 18px;
            font-weight: bold;
        }

        .aviso {
            margin-top: 25px;
            padding: 12px;
            background-color: #fff8e6;
            border: 1px solid #e8d49a;
        }

        .pie {
            margin-top: 35px;
            text-align: center;
            color: #777;
            font-size: 10px;
        }
    </style>
</head>

<body>

    <div class="encabezado">
        <h1>Bosque y Jardín</h1>
        <div class="subtitulo">
            Instrucciones para realizar tu transferencia
        </div>
    </div>

    <h2 class="titulo">Información del pedido</h2>

    <table class="datos">
        <tr>
            <td class="etiqueta">Número de pedido</td>
            <td>#{{ $pedido->id }}</td>
        </tr>

        <tr>
            <td class="etiqueta">Fecha del pedido</td>
            <td>{{ \Carbon\Carbon::parse($pedido->fecha_pedido)->format('d/m/Y H:i') }}</td>
        </tr>

        <tr>
            <td class="etiqueta">Fecha límite de pago</td>
            <td>{{ \Carbon\Carbon::parse($pedido->fecha_limite_pago)->format('d/m/Y H:i') }}</td>
        </tr>

        <tr>
            <td class="etiqueta">Total a transferir</td>
            <td class="importe">
                ${{ number_format($pedido->total, 2) }} MXN
            </td>
        </tr>
    </table>

    <h2 class="titulo">Datos para realizar la transferencia</h2>

    <table class="datos">
        <tr>
            <td class="etiqueta">Beneficiario</td>
            <td>Dato pendiente de proporcionar</td>
        </tr>

        <tr>
            <td class="etiqueta">Banco</td>
            <td>Dato pendiente de proporcionar</td>
        </tr>

        <tr>
            <td class="etiqueta">CLABE o cuenta</td>
            <td>Dato pendiente de proporcionar</td>
        </tr>

        <tr>
            <td class="etiqueta">Concepto o referencia</td>
            <td>Pedido #{{ $pedido->id }}</td>
        </tr>
    </table>

    <h2 class="titulo">Instrucciones</h2>

    <ol>
        <li>Abre la aplicación de tu banco.</li>
        <li>Selecciona la opción para realizar una transferencia.</li>
        <li>Ingresa los datos bancarios del negocio.</li>
        <li>Escribe el monto exacto indicado en este documento.</li>
        <li>Utiliza el número de pedido como referencia.</li>
        <li>Conserva tu comprobante de transferencia.</li>
    </ol>

    <div class="aviso">
        <strong>Importante:</strong>
        Descargar este documento no confirma el pago.
        Tu pedido permanecerá pendiente hasta que el negocio
        verifique y confirme la transferencia.

        Recuerda realizar el pago dentro del plazo indicado
        para conservar la reserva de tus productos.
    </div>

    <div class="pie">
        Bosque y Jardín - Motosierras El Semáforo
        <br>
        Gracias por tu compra.
    </div>

</body>
</html>
