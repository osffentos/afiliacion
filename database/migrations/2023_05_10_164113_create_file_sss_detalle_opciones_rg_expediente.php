<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFileSssDetalleOpcionesRgExpediente extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('file_sss_detalle_opciones_rg_expediente', function (Blueprint $table) {
            $table->id();
            
            $table->unsignedBigInteger('file_id');
            $table->string('status',30)->default('pendiente');

            $table->string('obra_social');
            $table->string('cuil_titular');
            $table->string('apellido_nombre');
            $table->string('codigo_movimiento');
            $table->string('detalle_movimiento');
            $table->date('fecha_vigencia');
            $table->string('numero_expediente');
            $table->string('año_expediente');
            $table->string('tipo_disposicion');
            $table->string('disposicion');

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('file_id')->references('id')->on('file_sss_opciones');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('file_sss_detalle_opciones_rg_expediente');
    }
}
