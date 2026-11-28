<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /* AGREGAR IVA A PEDIDOS */

        Schema::table('pedidos', function (Blueprint $table) {
            $table->decimal('subtotal', 10, 2)->default(0)->after('total');
            $table->decimal('iva', 10, 2)->default(0)->after('subtotal');
        });

        /* AGREGAR IVA A DETALLE DE PEDIDO */

        Schema::table('detalle_pedido', function (Blueprint $table) {
            $table->unsignedTinyInteger('iva_porcentaje')->default(0)->after('subtotal');
            $table->decimal('iva', 10, 2)->default(0)->after('iva_porcentaje');
        });
    }

    public function down(): void
    {
        Schema::table('detalle_pedido', function (Blueprint $table) {
            $table->dropColumn(['iva_porcentaje', 'iva']);
        });

        Schema::table('pedidos', function (Blueprint $table) {
            $table->dropColumn(['subtotal', 'iva']);
        });
    }
};
