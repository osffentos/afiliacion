<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFileSssDetalleOpcionesMAltas extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('file_sss_detalle_opciones_m_altas', function (Blueprint $table) {
            $table->id();
            
            $table->unsignedBigInteger('file_id');
            $table->string('status',30)->default('pendiente');

            $table->string('numero_formulario');
            $table->string('obra_social_elegida');
            $table->string('cuil_titular');
            $table->string('apellido_nombre');
            $table->string('telefono_contacto');
            $table->string('telefono_laboral');
            $table->string('calle');
            $table->string('numero_puerta');
            $table->string('piso');
            $table->string('departamento');
            $table->string('codigo_postal');
            $table->string('localidad');
            $table->string('provincia');
            $table->string('obra_social_origen');
            $table->date('fecha_eleccion');
            $table->date('periodo');
            $table->date('fecha_entrerga');
            $table->string('mail');
            $table->string('categoria_mtr');
            $table->string('categoria_aut');
            $table->string('movimiento_afip');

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
        Schema::dropIfExists('file_sss_detalle_opciones_m_altas');
    }
}
