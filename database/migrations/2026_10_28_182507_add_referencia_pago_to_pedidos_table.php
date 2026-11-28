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
        Schema::table('pedidos', function (Blueprint $table) {
            // REFERENCIA O FOLIO DEL PAGO
            $table->string('referencia_pago')->nullable()->after('forma_pago');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pedidos', function (Blueprint $table) {
            // ELIMINAR REFERENCIA DEL PAGO
            $table->dropColumn('referencia_pago');
        });
    }
};
