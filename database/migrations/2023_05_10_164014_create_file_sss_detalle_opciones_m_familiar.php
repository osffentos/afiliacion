<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFileSssDetalleOpcionesMFamiliar extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('file_sss_detalle_opciones_m_familiar', function (Blueprint $table) {
            $table->id();
            
            $table->unsignedBigInteger('file_id');
            $table->string('status',30)->default('pendiente');

            $table->string('obra_social');
            $table->string('cuit_titular');
            $table->string('tipo_documento_adherente');
            $table->string('numero_documento');
            $table->string('apellido_adherente');
            $table->string('nombre_adherente');
            $table->string('parentesco_adherente');
            $table->date('fecha_incorporacion_adherente');
            $table->string('categoria_mtr');
            $table->string('categoria_aut');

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
        Schema::dropIfExists('file_sss_detalle_opciones_m_familiar');
    }
}
