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
        Schema::create('reporte_imagenes', function (Blueprint $table) {
            $table->id();
            $table->integer('id_reporte');
            $table->string('imagen', 255);
            $table->timestamps();

            $table->foreign('id_reporte')
                ->references('id_reporte')
                ->on('reportes')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reporte_imagenes');
    }
};