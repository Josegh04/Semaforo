
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ventas', function (Blueprint $table) {
            $table->id();

            // EMPLEADO QUE REALIZO LA VENTA
            $table->integer('id_empleado');

            // DATOS DE LA VENTA
            $table->decimal('total', 10, 2);
            $table->string('forma_pago', 50);
            $table->dateTime('fecha_venta')->useCurrent();

            $table->timestamps();

            // RELACION CON EMPLEADOS
            $table->foreign('id_empleado')
                ->references('id_empleado')
                ->on('empleados');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ventas');
    }
};
