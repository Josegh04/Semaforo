<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // AGREGAR SUBTOTAL E IVA A VENTAS
        Schema::table('ventas', function (Blueprint $table) {
            $table->decimal('subtotal', 10, 2)->after('total');
            $table->decimal('iva', 10, 2)->after('subtotal');
        });

        // AGREGAR IVA A CADA PRODUCTO VENDIDO
        Schema::table('detalle_venta', function (Blueprint $table) {
            $table->unsignedTinyInteger('iva_porcentaje')
                ->default(0)
                ->after('descuento_porcentaje');

            $table->decimal('iva', 10, 2)
                ->default(0)
                ->after('iva_porcentaje');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('detalle_venta', function (Blueprint $table) {
            $table->dropColumn(['iva_porcentaje', 'iva']);
        });

        Schema::table('ventas', function (Blueprint $table) {
            $table->dropColumn(['subtotal', 'iva']);
        });
    }
};
