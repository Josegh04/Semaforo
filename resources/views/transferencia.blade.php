<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Instrucciones de transferencia</title>
    <style>
        @page {
            margin: 35px;
        }
        body {
            font-family: DejaVu Sans, sans-serif;
            color: #263b30;
            font-size: 11px;
            line-height: 1.6;
            background-color: #ffffff;
        }
        .encabezado {
            text-align: center;
            background-color: #176b38;
            color: #ffffff;
            padding: 25px 15px;
            margin-bottom: 25px;
            border-radius: 8px;
        }
        .encabezado h1 {
            color: #ffffff;
            margin: 0 0 5px;
            font-size: 25px;
            font-weight: bold;
        }
        .subtitulo {
            color: #e1f1e6;
            font-size: 11px;
        }
        .titulo {
            color: #176b38;
            font-size: 15px;
            margin-top: 24px;
            margin-bottom: 10px;
            padding-bottom: 7px;
            border-bottom: 2px solid #dcebe0;
        }
        .datos {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }
        .datos td {
            padding: 11px;
            border-bottom: 1px solid #e4ebe6;
            font-size: 11px;
        }
        .etiqueta {
            background-color: #f2f7f3;
            color: #52665a;
            font-weight: bold;
            width: 38%;
        }
        .importe {
            background-color: #e5f3e9;
            color: #176b38;
            font-size: 19px;
            font-weight: bold;
        }
        .aviso {
            margin-top: 25px;
            padding: 15px;
            background-color: #fff8e8;
            border: 1px solid #ecd99e;
            border-left: 5px solid #d6a52b;
            color: #66501d;
            font-size: 10px;
            line-height: 1.7;
        }
        ol {
            padding-left: 23px;
            margin-top: 10px;
        }
        ol li {
            padding: 4px 0;
            color: #405448;
        }
        .pie {
            margin-top: 30px;
            padding-top: 15px;
            border-top: 1px solid #dce6df;
            text-align: center;
            color: #718078;
            font-size: 10px;
        }
        .datos-bancarios {
            border: 1px solid #d5e7da;
            background-color: #f7fbf8;
        }
        .datos-bancarios td {
            padding: 13px;
        }
        .datos-bancarios .clabe {
            background-color: #e5f3e9;
            color: #176b38;
            font-size: 16px;
            font-weight: bold;
            letter-spacing: 1px;
        }
        .datos-bancarios .concepto {
            color: #176b38;
            font-weight: bold;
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
            <td class="importe">${{ number_format($pedido->total, 2) }} MXN</td>
        </tr>
    </table>
    <h2 class="titulo">Datos para realizar la transferencia</h2>
    <table class="datos datos-bancarios">
        <tr>
            <td class="etiqueta">Beneficiario</td>
            <td>JAIME RAMIREZ GOMEZ</td>
        </tr>
        <tr>
            <td class="etiqueta">Banco</td>
            <td>BBVA México (Bancomer)</td>
        </tr>
        <tr>
            <td class="etiqueta">CLABE interbancaria</td>
            <td class="clabe">012109004729095618</td>
        </tr>
        <tr>
            <td class="etiqueta">Concepto</td>
            <td class="concepto">Pedido #{{ $pedido->id }}</td>
        </tr>
    </table>
    <h2 class="titulo">Instrucciones</h2>
    <ol>
        <li>Abre la aplicación de tu banco.</li>
        <li>Selecciona la opción para realizar una transferencia.</li>
        <li>Ingresa la CLABE interbancaria indicada en este documento.</li>
        <li>Verifica que el beneficiario sea JAIME RAMIREZ GOMEZ.</li>
        <li>Escribe el monto exacto indicado en este documento.</li>
        <li>Si tu aplicación solicita un concepto, escribe el número de pedido.</li>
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
