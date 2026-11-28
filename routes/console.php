<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schedule;
/* ========================================
CANCELAR PEDIDOS VENCIDOS
======================================== */

Artisan::command('pedidos:cancelar-vencidos', function () {

    $pedidos = DB::table('pedidos')
        ->where('id_estado', 1)
        ->where('fecha_limite_pago', '<=', now())
        ->get();

    foreach ($pedidos as $pedido) {

        $detalles = DB::table('detalle_pedido')
            ->where('id_pedido', $pedido->id)
            ->get();

        foreach ($detalles as $detalle) {

            DB::table('productos')
                ->where('id_producto', $detalle->id_producto)
                ->decrement(
                    'stock_reservado',
                    $detalle->cantidad
                );
        }

        DB::table('pedidos')
            ->where('id', $pedido->id)
            ->update([
                'id_estado' => 5,
                'fecha_cancelacion' => now(),
                'updated_at' => now(),
            ]);
    }

    $this->info(
        $pedidos->count() .
            ' pedido(s) vencido(s) cancelado(s).'
    );
})->purpose('Cancela pedidos pendientes de pago después de 24 horas');

/* ========================================
PROGRAMAR CANCELACIÓN AUTOMÁTICA
======================================== */

Schedule::command('pedidos:cancelar-vencidos')
    ->everyFiveMinutes();

/* ========================================
COMANDO DE PRUEBA DE LARAVEL
======================================== */

Artisan::command('inspire', function () {

    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');
