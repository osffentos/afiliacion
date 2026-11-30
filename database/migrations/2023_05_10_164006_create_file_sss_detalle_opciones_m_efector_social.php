<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFileSssDetalleOpcionesMEfectorSocial extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('file_sss_detalle_opciones_m_efector_social', function (Blueprint $table) {
            $table->id();
            
            $table->unsignedBigInteger('file_id');
            $table->string('status',30)->default('pendiente');

            $table->string('cuil_titular');
            $table->string('obra_social_elegida');
            $table->string('apellido_nombre');
            $table->string('calle');
            $table->string('numero');
            $table->string('piso');
            $table->string('departamento');
            $table->string('localidad');
            $table->string('codigo_postal');
            $table->string('provincia');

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
        Schema::dropIfExists('file_sss_detalle_opciones_m_efector_social');
    }
}
