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
        Schema::create('pedidos', function (Blueprint $table) {
            $table->id();

            $table->integer('id_cliente');
            $table->foreign('id_cliente')
                ->references('id_cliente')
                ->on('clientes')
                ->onDelete('cascade');

            $table->foreignId('id_estado')
                ->constrained('catalogo_estado_pedido', 'id_estado');

            $table->decimal('total', 10, 2);

            $table->string('forma_pago', 50)
                ->default('Pago en tienda');

            $table->dateTime('fecha_pedido')
                ->useCurrent();

            $table->dateTime('fecha_limite_pago');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pedidos');
    }
};